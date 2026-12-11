<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Barang - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .catalog-page { padding: 55px 8%; background: var(--background); min-height: 70vh; }
        .catalog-heading { margin-bottom: 28px; }
        .catalog-heading h1 { font-family: 'Playfair Display', serif; font-size: 38px; }
        .catalog-heading p { color: var(--muted); margin-top: 8px; }
        .catalog-search { display: flex; gap: 12px; margin-bottom: 28px; }
        .catalog-search input, .catalog-search select, .profile-form input, .profile-form textarea {
            width: 100%; padding: 13px 15px; border: 1px solid var(--border);
            border-radius: 9px; background: var(--white); color: var(--dark);
        }
        .catalog-search button { border: 0; cursor: pointer; }
        .catalog-search select { max-width: 240px; }
        .catalog-result { margin-bottom: 18px; color: var(--muted); }
        .catalog-card-image { position: relative; }
        .catalog-card-image img { width: 100%; height: 240px; object-fit: cover; display: block; }
        .catalog-empty { grid-column: 1 / -1; padding: 45px; text-align: center; color: var(--muted); }
        .pagination-links { margin-top: 28px; }
        @media (max-width: 700px) {
            .catalog-page { padding: 40px 6%; }
            .catalog-search { flex-direction: column; }
            .catalog-search select { max-width: none; }
        }
    </style>
</head>
<body>
@include('partials.navbar')

<main class="catalog-page">
    <div class="catalog-heading">
        <p class="eyebrow">EXPLORE REWEAR</p>
        <h1>Temukan Barang Favoritmu</h1>
        <p>Jelajahi barang pre-loved dan temukan kesempatan baru untuk setiap barang.</p>
    </div>

    <form class="catalog-search" action="{{ route('catalog') }}" method="GET">
        <label class="sr-only" for="catalog-search">Cari nama barang</label>
        <input id="catalog-search" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama barang...">
        <label class="sr-only" for="catalog-category">Pilih kategori</label>
        <select id="catalog-category" name="kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $itemKategori)
                <option value="{{ $itemKategori->id_kategori }}" @selected((string) ($filters['kategori'] ?? '') === (string) $itemKategori->id_kategori)>
                    {{ $itemKategori->nama_kategori }}
                </option>
            @endforeach
        </select>
        <button class="btn-primary" type="submit">Cari Barang</button>
    </form>

    <p class="catalog-result">{{ $barang->total() }} barang ditemukan</p>
    <section class="product-grid" aria-label="Daftar barang">
        @forelse ($barang as $itemBarang)
            <article class="product-card">
                <div class="catalog-card-image">
                    <img src="{{ $itemBarang->foto_url }}" alt="{{ $itemBarang->nama_barang }}">
                </div>
                <div class="product-info">
                    <span class="product-category">{{ $itemBarang->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                    <h3>{{ $itemBarang->nama_barang }}</h3>
                    <p class="condition">{{ $itemBarang->kondisi ?: 'Kondisi belum diisi' }}</p>
                    <div class="product-bottom">
                        <span>{{ number_format((float) $itemBarang->nilai_barang, 0, ',', '.') }} poin</span>
                        <a href="{{ route('barang.show', $itemBarang) }}">Lihat Detail</a>
                    </div>
                    <form action="{{ route('wishlist.store', $itemBarang) }}" method="POST" style="margin-top:12px">
                        @csrf
                        <button type="submit" class="wishlist-remove" style="border:1px solid var(--border);background:white;color:var(--pink);border-radius:7px;padding:8px 11px;cursor:pointer">
                            Tambah ke Wishlist
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <p class="catalog-empty">Barang tidak ditemukan. Coba kata kunci lain.</p>
        @endforelse
    </section>
    <div class="pagination-links">{{ $barang->links() }}</div>
</main>

<footer class="footer"><p>© {{ now()->year }} ReWear. Give Your Items a New Life.</p></footer>
</body>
</html>
