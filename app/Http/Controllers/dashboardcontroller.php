<?php

namespace App\Http\Controllers;

use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class dashboardcontroller
{
    public function tampilDashboard(Request $request): View
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        $pengajuan = PengajuanTukarTambah::query()
            ->with(['barangDitawarkan', 'barangDiminta', 'transaksi'])
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('id_pengajuan')
            ->get();

        $pengajuanMasuk = PengajuanTukarTambah::query()
            ->with(['pengguna', 'barangDitawarkan', 'barangDiminta'])
            ->whereHas(
                'barangDiminta',
                fn ($query) => $query->where('id_pengguna', $pengguna->id_pengguna)
            )
            ->where('id_pengguna', '!=', $pengguna->id_pengguna)
            ->orderByDesc('id_pengajuan')
            ->get();

        $barangSaya = $pengguna->barang()
            ->with('kategori')
            ->where('status_barang', 'Tersedia')
            ->orderByDesc('id_barang')
            ->get();

        return view('dashboard', [
            'pengguna' => $pengguna,
            'barangSaya' => $barangSaya,
            'pengajuan' => $pengajuan,
            'pengajuanMasuk' => $pengajuanMasuk,
            'totalPengajuan' => $pengajuan->count(),
            'pengajuanMenunggu' => $pengajuan->where('status_pengajuan', 'Menunggu')->count(),
            'pengajuanDisetujui' => $pengajuan->where('status_pengajuan', 'Disetujui')->count(),
        ]);
    }

    public function deal(Request $request, PengajuanTukarTambah $pengajuan): RedirectResponse
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        $isApproved = DB::transaction(function () use ($pengajuan, $pengguna): bool {
            $pengajuan = PengajuanTukarTambah::query()
                ->lockForUpdate()
                ->findOrFail($pengajuan->id_pengajuan);
            $pengajuan->load('barangDiminta');

            abort_unless(
                (int) ($pengajuan->barangDiminta?->id_pengguna ?? 0) === (int) $pengguna->id_pengguna,
                404
            );

            if ($pengajuan->status_pengajuan !== 'Menunggu') {
                return false;
            }

            $pengajuan->update(['status_pengajuan' => 'Disetujui']);

            return true;
        });

        if (! $isApproved) {
            return redirect()
                ->route('dashboard')
                ->withErrors(['deal' => 'Pengajuan ini sudah ditangani dan tidak lagi menunggu.']);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Deal berhasil disetujui.');
    }
}
