<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .wishlist-page { padding: 55px 8%; min-height: 70vh; background: var(--background); }
        .wishlist-heading { margin-bottom: 30px; }
        .wishlist-heading h1 { font-family: 'Playfair Display', serif; font-size: 38px; }
        .wishlist-heading p { color: var(--muted); }
        .wishlist-image { width: 100%; height: 240px; object-fit: cover; display: block; }
        .wishlist-remove { border: 1px solid var(--border); background: white; color: var(--pink); border-radius: 7px; padding: 8px 11px; cursor: pointer; }
        .wishlist-empty { grid-column: 1 / -1; text-align: center; padding: 45px; background: white; border-radius: 13px; }
        .wishlist-empty p { color: var(--muted); margin: 10px 0 18px; }
        @media (max-width: 700px) { .wishlist-page { padding: 40px 6%; } }
    </style>
</head>
<body>
@include('partials.navbar')

<main class="wishlist-page">
    <section class="wishlist-heading">
        <p class="eyebrow">KOLEKSI SAYA</p>
        <h1>Wishlist Saya</h1>
        <p>Barang yang kamu simpan untuk dilihat kembali.</p>
    </section>
    <section class="product-grid" aria-label="Barang di wishlist">
        @forelse ($barang as $itemBarang)
            <article class="product-card">
                <img class="wishlist-image" src="{{ $itemBarang->foto_url }}" alt="{{ $itemBarang->nama_barang }}">
                <div class="product-info">
                    <span class="product-category">{{ $itemBarang->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                    <h3>{{ $itemBarang->nama_barang }}</h3>
                    <p class="condition">{{ $itemBarang->kondisi ?: 'Kondisi belum diisi' }}</p>
                    <div class="product-bottom">
                        <span>{{ number_format((float) $itemBarang->nilai_barang, 0, ',', '.') }} poin</span>
                        <a href="{{ route('barang.show', $itemBarang) }}">Detail</a>
                    </div>
                    <form action="{{ route('wishlist.destroy', $itemBarang) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="wishlist-remove" type="submit">Hapus dari wishlist</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="wishlist-empty">
                <h2>Wishlist kamu masih kosong</h2>
                <p>Temukan barang menarik untuk ditukar.</p>
                <a href="{{ route('catalog') }}" class="btn-primary">Jelajahi Katalog</a>
            </div>
        @endforelse
    </section>
</main>
</body>
</html>
