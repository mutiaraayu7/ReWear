<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(): View
    {
        $pengaduan = auth()->user()?->pengaduan()->latest()->get() ?? collect();

        return view('bantuan', ['pengaduan' => $pengaduan]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => [
                'required',
                'in:Masalah Akun,Masalah Transaksi,Masalah Pengiriman,Barang Tidak Sesuai,Lainnya',
            ],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
        ], [
            'kategori.in' => 'Kategori pengaduan tidak valid.',
        ]);

        $request->user()->pengaduan()->create($validated);

        return redirect()
            ->route('help')
            ->with('success', 'Pengaduan berhasil dikirim dan tersimpan.');
    }
}
