<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'kategori' => ['nullable', 'integer', 'exists:kategori,id_kategori'],
        ]);

        $barang = Barang::query()
            ->with(['kategori', 'pengguna'])
            ->where('status_barang', 'Tersedia')
            ->when(
                filled($filters['q'] ?? null),
                fn ($query) => $query->where('nama_barang', 'like', '%'.$filters['q'].'%')
            )
            ->when(
                filled($filters['kategori'] ?? null),
                fn ($query) => $query->where('id_kategori', $filters['kategori'])
            )
            ->orderByDesc('id_barang')
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::query()->orderBy('nama_kategori')->get();

        return view('catalog', compact('barang', 'kategori', 'filters'));
    }
}
