<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function index(): View
    {
        $targetDonasi = 5000000;
        $donasiTransaksiSelesai = Donasi::query()
            ->where('status_donasi', '!=', 'Dibatalkan')
            ->whereHas('transaksi', fn ($query) => $query->where('status_transaksi', 'Selesai'));
        $totalDonasi = (float) (clone $donasiTransaksiSelesai)->sum('jumlah_donasi');
        $totalDisalurkan = (float) Donasi::query()
            ->where('status_donasi', 'Terverifikasi')
            ->whereNotNull('penerima')
            ->where('penerima', '!=', '')
            ->whereNotNull('bukti_donasi')
            ->where('bukti_donasi', '!=', '')
            ->whereHas('transaksi', fn ($query) => $query->where('status_transaksi', 'Selesai'))
            ->sum('jumlah_donasi');
        $donasiBulanIni = (float) Donasi::query()
            ->whereHas('transaksi', fn ($query) => $query
                ->where('status_transaksi', 'Selesai')
                ->whereMonth('tanggal_selesai', now()->month)
                ->whereYear('tanggal_selesai', now()->year))
            ->sum('jumlah_donasi');
        $persentaseTarget = min(100, (int) round(($totalDonasi / $targetDonasi) * 100));
        $donasi = Donasi::query()
            ->where('status_donasi', 'Terverifikasi')
            ->whereNotNull('penerima')
            ->where('penerima', '!=', '')
            ->whereNotNull('bukti_donasi')
            ->where('bukti_donasi', '!=', '')
            ->whereHas('transaksi', fn ($query) => $query->where('status_transaksi', 'Selesai'))
            ->with('transaksi')
            ->orderByDesc('tanggal_donasi')
            ->limit(20)
            ->get();

        return view('donasi', compact(
            'donasi',
            'donasiBulanIni',
            'persentaseTarget',
            'targetDonasi',
            'totalDonasi',
            'totalDisalurkan',
        ));
    }
}
