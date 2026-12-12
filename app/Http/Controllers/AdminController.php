<?php

namespace App\Http\Controllers;

use App\Exceptions\ProviderIntegrationException;
use App\Models\Barang;
use App\Models\Donasi;
use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use App\Models\Pengiriman;
use App\Models\Transaksi;
use App\Services\BiteshipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(private BiteshipService $biteship) {}

    public function dashboard(): View
    {
        $transaksiTerbaru = Transaksi::query()
            ->with(['pengajuan.pengguna', 'pengajuan.barangDiminta.pengguna'])
            ->orderByDesc('id_transaksi')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalPengguna' => Pengguna::query()->count(),
            'totalBarang' => Barang::query()->count(),
            'totalTransaksi' => Transaksi::query()->count(),
            'totalPengaduan' => Pengaduan::query()->count(),
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }

    public function pengguna(Request $request): View
    {
        $pengguna = Pengguna::query()
            ->when($request->string('q')->toString(), function ($query, $q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('nama', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })
            ->when(
                in_array($request->string('status')->toString(), ['Aktif', 'Nonaktif'], true),
                fn ($query) => $query->where('status', $request->string('status')->toString())
            )
            ->orderByDesc('id_pengguna')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pengguna', [
            'pengguna' => $pengguna,
            'totalPengguna' => Pengguna::query()->count(),
            'penggunaAktif' => Pengguna::query()->where('status', 'Aktif')->count(),
            'penggunaNonaktif' => Pengguna::query()->where('status', 'Nonaktif')->count(),
        ]);
    }

    public function updatePenggunaStatus(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        abort_if($pengguna->isAdmin(), 403);
        $pengguna->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function barang(Request $request): View
    {
        $barang = Barang::query()
            ->with(['pengguna', 'kategori'])
            ->when($request->string('q')->toString(), fn ($query, $q) => $query->where('nama_barang', 'like', '%'.$q.'%'))
            ->when($request->string('kategori')->toString(), fn ($query, $kategori) => $query->whereHas('kategori', fn ($category) => $category->where('nama_kategori', $kategori)))
            ->orderByDesc('id_barang')
            ->paginate(20)
            ->withQueryString();

        return view('admin.barang', [
            'barang' => $barang,
            'kategori' => Kategori::query()->orderBy('nama_kategori')->get(),
            'totalBarang' => Barang::query()->count(),
            'barangAktif' => Barang::query()->where('status_barang', 'Tersedia')->count(),
            'barangDihapus' => Barang::query()->where('status_barang', 'Dihapus')->count(),
        ]);
    }

    public function destroyBarang(Barang $barang): RedirectResponse
    {
        DB::transaction(function () use ($barang): void {
            $barangTerkunci = Barang::query()
                ->lockForUpdate()
                ->findOrFail($barang->id_barang);

            abort_unless(
                $barangTerkunci->status_barang === 'Tersedia',
                422,
                'Barang yang sedang dalam transaksi tidak dapat dihapus.'
            );
            $barangTerkunci->update(['status_barang' => 'Dihapus']);
        });

        return back()->with('success', 'Barang berhasil dihapus dari katalog.');
    }

    public function transaksi(Request $request): View
    {
        $transaksi = Transaksi::query()
            ->with(['pengajuan.pengguna', 'pengajuan.barangDiminta.pengguna', 'pengiriman'])
            ->when($request->string('q')->toString(), function ($query, $q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('id_transaksi', 'like', '%'.$q.'%')
                        ->orWhereHas('pengajuan.pengguna', fn ($pengguna) => $pengguna->where('nama', 'like', '%'.$q.'%'));
                });
            })
            ->when(
                in_array($request->string('status')->toString(), ['Diproses', 'Selesai', 'Dibatalkan'], true),
                fn ($query) => $query->where('status_transaksi', $request->string('status')->toString())
            )
            ->orderByDesc('id_transaksi')
            ->paginate(20)
            ->withQueryString();

        return view('admin.transaksi', [
            'transaksi' => $transaksi,
            'totalTransaksi' => Transaksi::query()->count(),
            'transaksiDiproses' => Transaksi::query()->where('status_transaksi', 'Diproses')->count(),
            'transaksiSelesai' => Transaksi::query()->where('status_transaksi', 'Selesai')->count(),
            'totalPengajuan' => PengajuanTukarTambah::query()->count(),
        ]);
    }

    public function updateTransaksiStatus(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diproses,Selesai,Dibatalkan'],
        ]);

        DB::transaction(function () use ($transaksi, $validated): void {
            $transaksi = Transaksi::query()
                ->lockForUpdate()
                ->with(['pengajuan.barangDitawarkan', 'pengajuan.barangDiminta', 'donasi'])
                ->findOrFail($transaksi->id_transaksi);

            $status = $validated['status'];
            $statusSebelumnya = $transaksi->status_transaksi;
            if ($status === $statusSebelumnya) {
                return;
            }

            abort_if(
                $statusSebelumnya === 'Selesai' && $status !== 'Selesai',
                422,
                'Transaksi yang sudah selesai tidak dapat dibuka kembali.'
            );
            abort_if(
                $statusSebelumnya === 'Dibatalkan' && $status === 'Selesai',
                422,
                'Transaksi yang dibatalkan harus diproses kembali sebelum diselesaikan.'
            );
            abort_if(
                $transaksi->donasi?->status_donasi === 'Terverifikasi' && $status !== 'Selesai',
                422,
                'Transaksi tidak dapat diubah setelah donasinya tercatat sebagai tersalurkan.'
            );
            abort_if(
                $status === 'Dibatalkan'
                    && in_array($transaksi->status_pembayaran, ['Dibayar', 'Menunggu Pembayaran', 'Memproses'], true),
                422,
                'Transaksi dengan pembayaran aktif atau berhasil tidak dapat dibatalkan tanpa proses refund.'
            );
            abort_if(
                $status === 'Selesai'
                    && ! in_array($transaksi->status_pembayaran, ['Dibayar', 'Historis'], true),
                422,
                'Transaksi hanya dapat diselesaikan setelah pembayaran terkonfirmasi.'
            );
            abort_if(
                $status === 'Diproses'
                    && $statusSebelumnya === 'Dibatalkan'
                    && $transaksi->status_pembayaran === 'Dibayar',
                422,
                'Transaksi yang sudah dibayar tidak dapat dibuka kembali setelah dibatalkan; proses refund atau rekonsiliasi terlebih dahulu.'
            );

            $barangIds = [
                $transaksi->pengajuan?->id_barang_diminta,
                $transaksi->pengajuan?->id_barang_ditawarkan,
            ];
            $barangTerkunci = Barang::query()
                ->whereIn('id_barang', $barangIds)
                ->orderBy('id_barang')
                ->lockForUpdate()
                ->get();

            abort_unless($barangTerkunci->count() === 2, 422, 'Barang transaksi tidak dapat ditemukan.');
            abort_unless(
                $status !== 'Diproses'
                    || $statusSebelumnya !== 'Dibatalkan'
                    || $barangTerkunci->every(fn (Barang $barang): bool => $barang->status_barang === 'Tersedia'),
                422,
                'Transaksi tidak dapat dibuka kembali karena salah satu barang sudah tidak tersedia.'
            );

            if ($status === 'Selesai' && $transaksi->status_pembayaran === 'Dibayar') {
                abort_unless(
                    $transaksi->pengiriman->count() === 2
                        && $transaksi->pengiriman->every(fn (Pengiriman $pengiriman): bool => $pengiriman->status_pengiriman === 'Terkirim'),
                    422,
                    'Kedua paket harus berstatus terkirim sebelum transaksi diselesaikan.'
                );
            }

            $transaksi->update([
                'status_transaksi' => $status,
                'tanggal_selesai' => $status === 'Selesai' ? now() : null,
            ]);

            $transaksi->pengajuan?->update([
                'status_pengajuan' => $status,
            ]);

            if ($status === 'Selesai') {
                if ($statusSebelumnya === 'Dibatalkan') {
                    $transaksi->donasi?->update([
                        'status_donasi' => 'Menunggu',
                        'tanggal_donasi' => null,
                    ]);
                }

                $barangTerkunci->each(fn (Barang $barang) => $barang->update(['status_barang' => 'Ditukar']));
            } elseif ($status === 'Dibatalkan') {
                $transaksi->donasi?->update([
                    'status_donasi' => 'Dibatalkan',
                    'tanggal_donasi' => null,
                ]);
                $barangTerkunci->each(fn (Barang $barang) => $barang->update(['status_barang' => 'Tersedia']));
            } else {
                if ($statusSebelumnya === 'Dibatalkan') {
                    $transaksi->donasi?->update([
                        'status_donasi' => 'Menunggu',
                        'tanggal_donasi' => null,
                    ]);
                }
                $barangTerkunci->each(fn (Barang $barang) => $barang->update(['status_barang' => 'Dalam Transaksi']));
            }
        });

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function retryPengiriman(Pengiriman $pengiriman): RedirectResponse
    {
        $pengiriman->load('transaksi');
        abort_unless(
            $pengiriman->transaksi?->status_pembayaran === 'Dibayar'
                && $pengiriman->transaksi?->status_transaksi === 'Diproses',
            422,
            'Pengiriman hanya dapat diproses setelah pembayaran berhasil.'
        );
        abort_if($pengiriman->biteship_order_id !== null, 422, 'Order kurir sudah dibuat.');

        try {
            $this->biteship->createOrder($pengiriman);
        } catch (ProviderIntegrationException $exception) {
            $pengiriman->update(['status_pengiriman' => 'Perlu Tindakan']);
            Log::error('Admin retry of Biteship order failed.', [
                'transaksi_id' => $pengiriman->id_transaksi,
                'pengiriman_id' => $pengiriman->id_pengiriman,
                'reason' => $exception->getMessage(),
            ]);

            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Order kurir berhasil dibuat.');
    }

    public function donasi(Request $request): View
    {
        $donasi = Donasi::query()
            ->with('transaksi')
            ->when($request->string('q')->toString(), function ($query, $q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('penerima', 'like', '%'.$q.'%')
                        ->orWhere('id_donasi', 'like', '%'.$q.'%');
                });
            })
            ->when(
                in_array($request->string('status')->toString(), ['Menunggu', 'Terverifikasi', 'Dibatalkan'], true),
                fn ($query) => $query->where('status_donasi', $request->string('status')->toString())
            )
            ->orderByDesc('id_donasi')
            ->get();

        $donasiTransaksiSelesai = Donasi::query()
            ->where('status_donasi', '!=', 'Dibatalkan')
            ->whereHas('transaksi', fn ($query) => $query->where('status_transaksi', 'Selesai'));
        $totalDana = (float) (clone $donasiTransaksiSelesai)->sum('jumlah_donasi');
        $danaDisalurkan = (float) Donasi::query()
            ->where('status_donasi', 'Terverifikasi')
            ->whereNotNull('penerima')
            ->where('penerima', '!=', '')
            ->whereNotNull('bukti_donasi')
            ->where('bukti_donasi', '!=', '')
            ->whereHas('transaksi', fn ($query) => $query->where('status_transaksi', 'Selesai'))
            ->sum('jumlah_donasi');

        return view('admin.donasi', [
            'donasi' => $donasi,
            'totalDana' => $totalDana,
            'danaDisalurkan' => $danaDisalurkan,
            'danaMenunggu' => $totalDana - $danaDisalurkan,
        ]);
    }

    public function updateDonasiStatus(Request $request, Donasi $donasi): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Terverifikasi'],
            'penerima' => ['required_if:status,Terverifikasi', 'nullable', 'string', 'max:150'],
            'bukti_donasi' => ['required_if:status,Terverifikasi', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $donasi->loadMissing('transaksi');
        abort_if($donasi->status_donasi === 'Terverifikasi', 422, 'Donasi yang sudah disalurkan tidak dapat diubah.');
        abort_unless(
            $validated['status'] !== 'Terverifikasi'
                || $donasi->transaksi?->status_transaksi === 'Selesai',
            422,
            'Donasi hanya dapat disalurkan setelah transaksinya selesai.'
        );

        $donasiData = [
            'status_donasi' => $validated['status'],
            'tanggal_donasi' => $validated['status'] === 'Terverifikasi' ? now() : null,
        ];

        if (filled($validated['penerima'] ?? null)) {
            $donasiData['penerima'] = $validated['penerima'];
        }

        if ($request->hasFile('bukti_donasi')) {
            $donasiData['bukti_donasi'] = $request->file('bukti_donasi')
                ->store('donasi', 'public');
        }

        $donasi->update($donasiData);

        return back()->with('success', 'Status donasi berhasil diperbarui.');
    }

    public function pengaduan(Request $request): View
    {
        $pengaduan = Pengaduan::query()
            ->with('pengguna')
            ->when($request->string('q')->toString(), function ($query, $q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('judul', 'like', '%'.$q.'%')
                        ->orWhere('id_pengaduan', 'like', '%'.$q.'%')
                        ->orWhereHas('pengguna', fn ($pengguna) => $pengguna->where('nama', 'like', '%'.$q.'%'));
                });
            })
            ->when(
                in_array($request->string('status')->toString(), ['Menunggu', 'Diproses', 'Selesai'], true),
                fn ($query) => $query->where('status_pengaduan', $request->string('status')->toString())
            )
            ->orderByDesc('id_pengaduan')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pengaduan', [
            'pengaduan' => $pengaduan,
            'totalPengaduan' => Pengaduan::query()->count(),
            'pengaduanMenunggu' => Pengaduan::query()->where('status_pengaduan', 'Menunggu')->count(),
            'pengaduanSelesai' => Pengaduan::query()->where('status_pengaduan', 'Selesai')->count(),
        ]);
    }

    public function updatePengaduanStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pengaduan' => ['required', 'in:Menunggu,Diproses,Selesai'],
        ]);

        $pengaduan->update($validated);

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
