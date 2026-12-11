@extends('layouts.app')

@section('title', 'Katalog Barang - ReWear')

@section('content')
    <main class="catalog-container">
        <section class="catalog-header">
            <span class="section-label">REWEAR MARKETPLACE</span>
            <h1>Temukan Barang Favoritmu</h1>
            <p>Telusuri barang yang tersedia untuk ditukar.</p>
        </section>

        <form class="catalog-search" action="{{ route('catalog') }}" method="GET">
            <label class="sr-only" for="catalogSearch">Cari nama barang</label>
            <input id="catalogSearch" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama barang...">
            <select name="kategori" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $itemKategori)
                    <option value="{{ $itemKategori->id_kategori }}" @selected((string) ($filters['kategori'] ?? '') === (string) $itemKategori->id_kategori)>
                        {{ $itemKategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Terapkan</button>
        </form>

        <div class="catalog-heading">
            <h2>Barang Tersedia</h2>
            <span>{{ $barang->total() }} barang ditemukan</span>
        </div>

        <div class="product-grid">
            @forelse ($barang as $itemBarang)
                @include('partials.product-card', ['barang' => $itemBarang])
            @empty
                <p>Barang tidak ditemukan.</p>
            @endforelse
        </div>

        <div class="pagination-links">{{ $barang->links() }}</div>
    </main>
@endsection
