<?php

namespace App\Http\Controllers;

use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        $pengajuanKeluar = PengajuanTukarTambah::query()
            ->with(['barangDitawarkan', 'barangDiminta.pengguna', 'transaksi'])
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('id_pengajuan')
            ->get();

        $pengajuanMasuk = PengajuanTukarTambah::query()
            ->with(['pengguna', 'barangDitawarkan', 'barangDiminta', 'transaksi'])
            ->whereHas(
                'barangDiminta',
                fn ($query) => $query->where('id_pengguna', $pengguna->id_pengguna)
            )
            ->where('id_pengguna', '!=', $pengguna->id_pengguna)
            ->orderByDesc('id_pengajuan')
            ->get();

        return view('pengajuan', compact('pengguna', 'pengajuanKeluar', 'pengajuanMasuk'));
    }
}
