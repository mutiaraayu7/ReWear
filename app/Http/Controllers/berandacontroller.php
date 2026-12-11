<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\View\View;

class berandacontroller
{
    public function tampilBeranda(): View
    {
        $kategori = Kategori::query()
            ->withCount('barang')
            ->orderBy('nama_kategori')
            ->get();

        $barang = Barang::query()
            ->with(['kategori', 'pengguna'])
            ->where('status_barang', 'Tersedia')
            ->orderByDesc('id_barang')
            ->limit(4)
            ->get();

        return view('welcome', compact('barang', 'kategori'));
    }
}
