<?php

namespace App\Http\Controllers;

use App\Exceptions\ProviderIntegrationException;
use App\Models\Barang;
use App\Models\Donasi;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use App\Models\Pengiriman;
use App\Models\Transaksi;
use App\Services\BiteshipService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    private const BIAYA_PROTEKSI = 5000;

    private const PERSENTASE_DONASI = 5;

    public function __construct(
        private BiteshipService $biteship,
        private MidtransService $midtrans,
    ) {}

    public function index(Request $request): View
    {
        $pengguna = $this->pengguna($request);

        $transaksi = Transaksi::query()
            ->with([
                'pengajuan.pengguna',
                'pengajuan.barangDitawarkan',
                'pengajuan.barangDiminta.pengguna',
                'pengiriman',
                'pembayaran',
            ])
            ->whereHas('pengajuan', function ($query) use ($pengguna): void {
                $query->where('id_pengguna', $pengguna->id_pengguna)
                    ->orWhereHas(
                        'barangDiminta',
                        fn ($barangQuery) => $barangQuery->where('id_pengguna', $pengguna->id_pengguna)
                    );
            })
            ->orderByDesc('id_transaksi')
            ->get();

        return view('transaksi', compact('transaksi'));
    }

    public function show(Request $request, Transaksi $transaksi): View
    {
        $pengguna = $this->pengguna($request);
        $transaksi->load([
            'pengajuan.pengguna',
            'pengajuan.barangDitawarkan',
            'pengajuan.barangDiminta.pengguna',
            'pengiriman',
            'pembayaran',
        ]);
        $this->authorizeParticipant($pengguna, $transaksi->pengajuan);

        return view('detail-transaksi', compact('transaksi', 'pengguna'));
    }

    public function checkout(Request $request, PengajuanTukarTambah $pengajuan): View
    {
        $pengguna = $this->pengguna($request);
        $this->authorizeCheckoutPayer($pengguna, $pengajuan);
        abort_unless($pengajuan->status_pengajuan === 'Disetujui', 404);
        abort_if($pengajuan->transaksi()->exists(), 404);

        $pengajuan->load(['barangDitawarkan', 'barangDiminta.pengguna']);
        $checkoutRates = $request->session()->get($this->checkoutRatesKey($pengguna, $pengajuan));

        if (! is_array($checkoutRates) || ($checkoutRates['expires_at'] ?? 0) < now()->timestamp) {
            $checkoutRates = null;
        }

        return view('checkout', compact('pengajuan', 'pengguna', 'checkoutRates'));
    }

    public function quote(Request $request, PengajuanTukarTambah $pengajuan): RedirectResponse
    {
        $pengguna = $this->pengguna($request);
        $this->authorizeCheckoutPayer($pengguna, $pengajuan);
        abort_unless($pengajuan->status_pengajuan === 'Disetujui', 404);
        abort_if($pengajuan->transaksi()->exists(), 404);

        $validated = $request->validate([
            'alamat_pengiriman' => ['required', 'string', 'max:2000'],
            'no_hp_pengiriman' => ['required', 'string', 'max:30'],
            'kode_pos_pengiriman' => ['required', 'regex:/^\d{5}$/'],
            'berat_barang_diminta' => ['required', 'integer', 'min:100', 'max:30000'],
            'berat_barang_ditawarkan' => ['required', 'integer', 'min:100', 'max:30000'],
        ]);

        $pengajuan->load(['barangDitawarkan', 'barangDiminta.pengguna']);
        $pemilikBarangDiminta = $pengajuan->barangDiminta?->pengguna;

        if (
            ! $pemilikBarangDiminta instanceof Pengguna
            || blank($pemilikBarangDiminta->no_hp)
            || blank($pemilikBarangDiminta->alamat)
            || blank($pemilikBarangDiminta->kode_pos)
        ) {
            return back()
                ->withInput()
                ->withErrors(['pengiriman' => 'Pemilik barang yang diminta harus melengkapi nomor HP, alamat, dan kode pos di profilnya.']);
        }

        $ownerSnapshot = [
            'name' => $pemilikBarangDiminta->nama,
            'phone' => $pemilikBarangDiminta->no_hp,
            'address' => $pemilikBarangDiminta->alamat,
            'postal_code' => $pemilikBarangDiminta->kode_pos,
        ];
        $payerSnapshot = [
            'name' => $pengguna->nama,
            'phone' => $validated['no_hp_pengiriman'],
            'address' => $validated['alamat_pengiriman'],
            'postal_code' => $validated['kode_pos_pengiriman'],
        ];

        try {
            $ratesBarangDiminta = $this->biteship->quoteRates([
                'origin_postal_code' => $ownerSnapshot['postal_code'],
                'destination_postal_code' => $payerSnapshot['postal_code'],
                'courier_value' => (int) round((float) $pengajuan->barangDiminta->nilai_barang),
                'weight_gram' => (int) $validated['berat_barang_diminta'],
                'item_name' => $pengajuan->barangDiminta->nama_barang,
                'item_description' => $pengajuan->barangDiminta->deskripsi,
            ]);
            $ratesBarangDitawarkan = $this->biteship->quoteRates([
                'origin_postal_code' => $payerSnapshot['postal_code'],
                'destination_postal_code' => $ownerSnapshot['postal_code'],
                'courier_value' => (int) round((float) $pengajuan->barangDitawarkan->nilai_barang),
                'weight_gram' => (int) $validated['berat_barang_ditawarkan'],
                'item_name' => $pengajuan->barangDitawarkan->nama_barang,
                'item_description' => $pengajuan->barangDitawarkan->deskripsi,
            ]);
        } catch (ProviderIntegrationException $exception) {
            Log::warning('Biteship rate lookup failed.', [
                'pengajuan_id' => $pengajuan->id_pengajuan,
                'reason' => $exception->getMessage(),
            ]);

            return back()->withInput()->withErrors(['pengiriman' => $exception->getMessage()]);
        }

        $request->session()->put($this->checkoutRatesKey($pengguna, $pengajuan), [
            'pengguna_id' => $pengguna->id_pengguna,
            'pengajuan_id' => $pengajuan->id_pengajuan,
            'expires_at' => now()->addMinutes(10)->timestamp,
            'input' => $validated,
            'owner' => $ownerSnapshot,
            'payer' => $payerSnapshot,
            'rates' => [
                'barang_diminta' => $ratesBarangDiminta,
                'barang_ditawarkan' => $ratesBarangDitawarkan,
            ],
        ]);

        return redirect()
            ->route('transaksi.checkout', $pengajuan)
            ->with('success', 'Pilih kurir untuk kedua paket sebelum melanjutkan pembayaran.');
    }

    public function store(Request $request, PengajuanTukarTambah $pengajuan): RedirectResponse
    {
        $pengguna = $this->pengguna($request);
        $this->authorizeCheckoutPayer($pengguna, $pengajuan);
        abort_unless($pengajuan->status_pengajuan === 'Disetujui', 404);

        $validated = $request->validate([
            'kurir_barang_diminta' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]{64}$/'],
            'kurir_barang_ditawarkan' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]{64}$/'],
        ]);

        $sessionKey = $this->checkoutRatesKey($pengguna, $pengajuan);
        $checkoutRates = $request->session()->get($sessionKey);

        if (
            ! is_array($checkoutRates)
            || (int) ($checkoutRates['pengguna_id'] ?? 0) !== (int) $pengguna->id_pengguna
            || (int) ($checkoutRates['pengajuan_id'] ?? 0) !== (int) $pengajuan->id_pengajuan
            || (int) ($checkoutRates['expires_at'] ?? 0) < now()->timestamp
        ) {
            return redirect()
                ->route('transaksi.checkout', $pengajuan)
                ->withErrors(['pengiriman' => 'Pilihan ongkir sudah tidak berlaku. Silakan hitung ulang ongkir kedua paket.']);
        }

        $rateBarangDiminta = $this->findRate(
            $checkoutRates['rates']['barang_diminta'] ?? [],
            $validated['kurir_barang_diminta'],
        );
        $rateBarangDitawarkan = $this->findRate(
            $checkoutRates['rates']['barang_ditawarkan'] ?? [],
            $validated['kurir_barang_ditawarkan'],
        );

        if ($rateBarangDiminta === null || $rateBarangDitawarkan === null) {
            return redirect()
                ->route('transaksi.checkout', $pengajuan)
                ->withErrors(['pengiriman' => 'Pilihan kurir tidak valid. Silakan hitung ulang ongkir.']);
        }

        $totalOngkir = $rateBarangDiminta['price'] + $rateBarangDitawarkan['price'];

        $transaksi = DB::transaction(function () use (
            $pengajuan,
            $checkoutRates,
            $rateBarangDiminta,
            $rateBarangDitawarkan,
            $totalOngkir,
        ): Transaksi {
            $lockedPengajuan = PengajuanTukarTambah::query()
                ->with(['barangDitawarkan.pengguna', 'barangDiminta.pengguna'])
                ->lockForUpdate()
                ->findOrFail($pengajuan->id_pengajuan);

            abort_unless($lockedPengajuan->status_pengajuan === 'Disetujui', 404);
            abort_if($lockedPengajuan->transaksi()->exists(), 404);

            $barangIds = [
                $lockedPengajuan->id_barang_diminta,
                $lockedPengajuan->id_barang_ditawarkan,
            ];
            $barangTerkunci = Barang::query()
                ->whereIn('id_barang', $barangIds)
                ->orderBy('id_barang')
                ->lockForUpdate()
                ->get();

            abort_unless(
                $barangTerkunci->count() === 2
                    && $barangTerkunci->every(fn (Barang $barang): bool => $barang->status_barang === 'Tersedia'),
                409,
                'Salah satu barang sudah tidak tersedia untuk ditukar.'
            );

            $rincianPembayaran = $this->hitungRincianPembayaran($lockedPengajuan, $totalOngkir);
            $transaksi = $lockedPengajuan->transaksi()->create(array_merge($rincianPembayaran, [
                'alamat_pengiriman' => $checkoutRates['payer']['address'],
                'status_transaksi' => 'Diproses',
                'status_pembayaran' => 'Belum Dibayar',
            ]));

            Donasi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'persentase_donasi' => $rincianPembayaran['persentase_donasi'],
                'jumlah_donasi' => $rincianPembayaran['jumlah_donasi'],
                'tanggal_donasi' => null,
                'status_donasi' => 'Menunggu',
            ]);

            $this->createShipment(
                $transaksi,
                'barang_diminta',
                $lockedPengajuan->barangDiminta,
                (int) $checkoutRates['input']['berat_barang_diminta'],
                $rateBarangDiminta,
                $checkoutRates['owner'],
                $checkoutRates['payer'],
            );
            $this->createShipment(
                $transaksi,
                'barang_ditawarkan',
                $lockedPengajuan->barangDitawarkan,
                (int) $checkoutRates['input']['berat_barang_ditawarkan'],
                $rateBarangDitawarkan,
                $checkoutRates['payer'],
                $checkoutRates['owner'],
            );

            $lockedPengajuan->update(['status_pengajuan' => 'Diproses']);
            $barangTerkunci->each(fn (Barang $barang) => $barang->update(['status_barang' => 'Dalam Transaksi']));

            return $transaksi;
        });

        $request->session()->forget($sessionKey);

        return $this->processPayment($transaksi, $this->pengguna($request));
    }

    public function startPayment(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $pengguna = $this->pengguna($request);
        $transaksi->load('pengajuan');
        $this->authorizeCheckoutPayer($pengguna, $transaksi->pengajuan);

        abort_unless($transaksi->status_transaksi === 'Diproses', 404);
        abort_unless(
            in_array($transaksi->status_pembayaran, ['Belum Dibayar', 'Gagal', 'Kadaluarsa', 'Menunggu Pembayaran'], true),
            404,
        );

        return $this->processPayment($transaksi, $pengguna);
    }

    private function processPayment(Transaksi $transaksi, Pengguna $pengguna): RedirectResponse
    {
        if ($transaksi->status_pembayaran === 'Menunggu Pembayaran') {
            $pendingPayment = $transaksi->pembayaran()
                ->where('status_pembayaran', 'Menunggu Pembayaran')
                ->whereNotNull('redirect_url')
                ->latest('id_pembayaran')
                ->first();

            if ($pendingPayment !== null) {
                return redirect()->away($pendingPayment->redirect_url);
            }
        }

        $payment = $transaksi->pembayaran()->create([
            'midtrans_order_id' => 'RW'.$transaksi->id_transaksi.'-'.Str::lower(Str::random(12)),
            'status_pembayaran' => 'Memproses',
        ]);

        try {
            $snap = $this->midtrans->createSnap($payment, $transaksi, $pengguna);
        } catch (ProviderIntegrationException $exception) {
            $payment->update(['status_pembayaran' => 'Gagal']);
            Log::warning('Midtrans Snap creation failed.', [
                'transaksi_id' => $transaksi->id_transaksi,
                'payment_id' => $payment->id_pembayaran,
                'reason' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('error', $exception->getMessage());
        }

        $payment->update([
            'snap_token' => $snap['token'],
            'redirect_url' => $snap['redirect_url'],
            'status_pembayaran' => 'Menunggu Pembayaran',
        ]);
        $transaksi->update(['status_pembayaran' => 'Menunggu Pembayaran']);

        return redirect()->away($snap['redirect_url']);
    }

    private function pengguna(Request $request): Pengguna
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        return $pengguna;
    }

    private function authorizeParticipant(Pengguna $pengguna, PengajuanTukarTambah $pengajuan): void
    {
        $pengajuan->loadMissing('barangDiminta');

        $isPengaju = (int) $pengajuan->id_pengguna === (int) $pengguna->id_pengguna;
        $isPemilikBarangDiminta = (int) ($pengajuan->barangDiminta?->id_pengguna ?? 0)
            === (int) $pengguna->id_pengguna;

        abort_unless($isPengaju || $isPemilikBarangDiminta, 404);
    }

    private function authorizeCheckoutPayer(Pengguna $pengguna, PengajuanTukarTambah $pengajuan): void
    {
        abort_unless((int) $pengajuan->id_pengguna === (int) $pengguna->id_pengguna, 404);
    }

    private function checkoutRatesKey(Pengguna $pengguna, PengajuanTukarTambah $pengajuan): string
    {
        return 'checkout_rates.'.$pengguna->id_pengguna.'.'.$pengajuan->id_pengajuan;
    }

    /**
     * @param  array<int, array{key: string, price: int}>  $rates
     * @return array{key: string, company: string, type: string, collection_method: string, name: string, price: int, duration: string}|null
     */
    private function findRate(array $rates, string $key): ?array
    {
        foreach ($rates as $rate) {
            if (is_array($rate) && ($rate['key'] ?? null) === $key) {
                return $rate;
            }
        }

        return null;
    }

    /**
     * @param  array{key: string, company: string, type: string, collection_method: string, name: string, price: int, duration: string}  $rate
     * @param  array{name: string, phone: string, address: string, postal_code: string}  $origin
     * @param  array{name: string, phone: string, address: string, postal_code: string}  $destination
     */
    private function createShipment(
        Transaksi $transaksi,
        string $direction,
        Barang $barang,
        int $weight,
        array $rate,
        array $origin,
        array $destination,
    ): void {
        Pengiriman::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'arah_pengiriman' => $direction,
            'reference_id' => 'RW-'.$transaksi->id_transaksi.'-'.$direction,
            'courier_company' => $rate['company'],
            'courier_type' => $rate['type'],
            'origin_collection_method' => $rate['collection_method'],
            'berat_gram' => $weight,
            'nilai_barang' => max(0, (int) round((float) $barang->nilai_barang)),
            'biaya_pengiriman' => $rate['price'],
            'nama_barang' => $barang->nama_barang,
            'deskripsi_barang' => $barang->deskripsi,
            'origin_contact_name' => $origin['name'],
            'origin_contact_phone' => $origin['phone'],
            'origin_address' => $origin['address'],
            'origin_postal_code' => $origin['postal_code'],
            'destination_contact_name' => $destination['name'],
            'destination_contact_phone' => $destination['phone'],
            'destination_address' => $destination['address'],
            'destination_postal_code' => $destination['postal_code'],
            'status_pengiriman' => 'Menunggu Pembayaran',
        ]);
    }

    /**
     * @return array{
     *     uang_tambahan: float,
     *     biaya_pengiriman: float,
     *     biaya_proteksi: float,
     *     persentase_donasi: float,
     *     jumlah_donasi: float,
     *     total_bayar: float
     * }
     */
    private function hitungRincianPembayaran(PengajuanTukarTambah $pengajuan, int $biayaPengiriman): array
    {
        $uangTambahan = (float) round((float) $pengajuan->uang_tambahan);
        $persentaseDonasi = (float) self::PERSENTASE_DONASI;
        $biayaProteksi = (float) self::BIAYA_PROTEKSI;
        $totalSebelumDonasi = $uangTambahan + $biayaPengiriman + $biayaProteksi;
        $jumlahDonasi = (float) round($totalSebelumDonasi * ($persentaseDonasi / 100));

        return [
            'uang_tambahan' => $uangTambahan,
            'biaya_pengiriman' => (float) $biayaPengiriman,
            'biaya_proteksi' => $biayaProteksi,
            'persentase_donasi' => $persentaseDonasi,
            'jumlah_donasi' => $jumlahDonasi,
            'total_bayar' => $totalSebelumDonasi + $jumlahDonasi,
        ];
    }
}
