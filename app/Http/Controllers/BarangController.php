<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Chat;
use App\Models\Kategori;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function create(): View
    {
        $kategori = Kategori::query()->orderBy('nama_kategori')->get();

        return view('upload', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        $validated = $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'kondisi' => ['nullable', 'string', 'max:50'],
            'nilai_barang' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
            'foto_barang' => ['nullable', 'image', 'max:2048'],
        ]);

        $barangData = [
            'id_kategori' => $validated['id_kategori'],
            'nama_barang' => $validated['nama_barang'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kondisi' => $validated['kondisi'] ?? null,
            'nilai_barang' => $validated['nilai_barang'] ?? 0,
            'jumlah' => $validated['jumlah'] ?? 1,
            'status_barang' => 'Tersedia',
        ];

        if ($request->hasFile('foto_barang')) {
            $barangData['foto_barang'] = $request->file('foto_barang')->storePublicly('barang', 'public');
        }

        $barang = $pengguna->barang()->create($barangData);

        return redirect()
            ->route('barang.show', $barang)
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function destroy(Request $request, Barang $barang): RedirectResponse
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        DB::transaction(function () use ($barang, $pengguna): void {
            $barangTerkunci = Barang::query()
                ->lockForUpdate()
                ->findOrFail($barang->id_barang);

            abort_unless((int) $barangTerkunci->id_pengguna === (int) $pengguna->id_pengguna, 404);
            abort_unless($barangTerkunci->status_barang === 'Tersedia', 404);

            $barangTerkunci->update(['status_barang' => 'Dihapus']);
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Unggahan berhasil dihapus dari katalog.');
    }

    public function show(Request $request, Barang $barang): View
    {
        abort_unless($barang->status_barang === 'Tersedia', 404);

        $barang->load(['kategori', 'pengguna']);
        $pengguna = $request->user();
        $barangSaya = $pengguna instanceof Pengguna
            ? $pengguna->barang()
                ->where('status_barang', 'Tersedia')
                ->orderByDesc('id_barang')
                ->get()
            : collect();

        $pengajuanMasuk = collect();
        $pengajuanSaya = collect();
        $directChats = collect();

        if ($pengguna instanceof Pengguna) {
            $pengajuanMasuk = PengajuanTukarTambah::query()
                ->with(['pengguna', 'barangDitawarkan'])
                ->where('id_barang_diminta', $barang->id_barang)
                ->orderByDesc('id_pengajuan')
                ->get();

            $pengajuanSaya = PengajuanTukarTambah::query()
                ->with(['pengguna', 'barangDitawarkan', 'barangDiminta.pengguna', 'transaksi'])
                ->where('id_pengguna', $pengguna->id_pengguna)
                ->where('id_barang_diminta', $barang->id_barang)
                ->orderByDesc('id_pengajuan')
                ->get();

            $directChats = Chat::query()
                ->with(['penggunaPemulai', 'pesanChat' => fn ($query) => $query
                    ->with('pengguna')
                    ->orderByDesc('waktu_kirim')
                    ->orderByDesc('id_pesan')
                    ->limit(1)])
                ->whereNull('id_pengajuan')
                ->where('id_barang', $barang->id_barang)
                ->when(
                    (int) $barang->id_pengguna !== (int) $pengguna->id_pengguna,
                    fn ($query) => $query->where('id_pengguna_pemulai', $pengguna->id_pengguna)
                )
                ->orderByDesc('id_chat')
                ->get();
        }

        return view('detail', compact(
            'barang',
            'barangSaya',
            'pengajuanMasuk',
            'pengajuanSaya',
            'directChats',
        ));
    }

    public function storePengajuan(Request $request, Barang $barang): RedirectResponse
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);
        abort_unless($barang->status_barang === 'Tersedia', 404);
        abort_if((int) $barang->id_pengguna === (int) $pengguna->id_pengguna, 403);

        $validated = $request->validate([
            'id_barang_ditawarkan' => [
                'required',
                'integer',
                Rule::exists('barang', 'id_barang')
                    ->where('id_pengguna', $pengguna->id_pengguna)
                    ->where('status_barang', 'Tersedia'),
            ],
            'uang_tambahan' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);

        PengajuanTukarTambah::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'id_barang_ditawarkan' => $validated['id_barang_ditawarkan'],
            'id_barang_diminta' => $barang->id_barang,
            'uang_tambahan' => $validated['uang_tambahan'] ?? 0,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pengajuan tukar tambah berhasil dikirim.');
    }
}
