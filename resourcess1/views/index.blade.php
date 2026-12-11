@extends('layouts.app')

@section('title', 'ReWear - Barang Lama, Cerita Baru')

@section('content')
    <main>
        <section class="hero container">
            <div class="hero-content">
                <div class="hero-label">Sustainable Lifestyle Platform</div>
                <h1>Barang Lama,<br><span>Cerita Baru.</span></h1>
                <p>
                    Temukan barang yang masih layak pakai, tawarkan barangmu,
                    lalu ajukan tukar tambah dengan pengguna lain.
                </p>
                <div class="hero-buttons">
                    <a href="{{ route('catalog') }}" class="btn-primary">Jelajahi Barang</a>
                    @auth
                        <a href="{{ route('barang.create') }}" class="btn-secondary">Upload Barang</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">Masuk untuk Upload</a>
                    @endauth
                </div>
            </div>
            <div class="hero-visual">
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1000" alt="Koleksi pakaian">
            </div>
        </section>

        <section class="search-section container">
            <form class="search-wrapper" action="{{ route('catalog') }}" method="GET">
                <label class="sr-only" for="searchInput">Cari barang</label>
                <input id="searchInput" type="search" name="q" placeholder="Cari nama barang..." value="{{ request('q') }}">
                <button type="submit">Cari Barang</button>
            </form>
        </section>

        <section class="category-section container">
            <div class="section-heading">
                <div>
                    <span class="section-label">KATEGORI</span>
                    <h2>Jelajahi Kategori</h2>
                </div>
            </div>
            <div class="category-grid">
                @forelse ($kategori as $itemKategori)
                    <a href="{{ route('catalog', ['kategori' => $itemKategori->id_kategori]) }}" class="category-card">
                        <h3>{{ $itemKategori->nama_kategori }}</h3>
                        <p>{{ $itemKategori->barang_count }} barang tersedia</p>
                    </a>
                @empty
                    <p>Belum ada kategori barang.</p>
                @endforelse
            </div>
        </section>

        <section class="product-section container">
            <div class="section-heading product-heading">
                <div>
                    <span class="section-label">BARANG TERBARU</span>
                    <h2>Temukan Barang</h2>
                </div>
                <a href="{{ route('catalog') }}" class="view-all">Lihat Semua</a>
            </div>
            <div class="product-grid">
                @forelse ($barang as $itemBarang)
                    @include('partials.product-card', ['barang' => $itemBarang])
                @empty
                    <p>Belum ada barang yang tersedia.</p>
                @endforelse
            </div>
        </section>

        <section class="donation-section container">
            <h2>Berbagi Kebaikan</h2>
            <p>Lihat catatan donasi yang tercatat dari transaksi ReWear.</p>
            <a href="{{ route('donation') }}" class="btn-primary">Lihat Transparansi Donasi</a>
        </section>
    </main>
@endsection
