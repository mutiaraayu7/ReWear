
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReWear - Give Your Items a New Life</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @php
        $categoryImages = [
            'buku' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=600',
            'elektronik' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=600',
            'fashion' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600',
            'rumah' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=600',
            'sepatu' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600',
            'tas' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600',
        ];
    @endphp

    @include('partials.navbar')

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">PRE-LOVED, RE-LOVED</p>

            <h1>Give Your Items<br>
                <span>A New Life.</span>
            </h1>

            <p class="hero-description">
                Temukan barang berkualitas, tukarkan barang yang
                kamu miliki, dan berikan kesempatan kedua untuk
                setiap barang.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('catalog') }}" class="btn-primary">Jelajahi Barang</a>
                @auth
                    <a href="{{ route('barang.create') }}" class="btn-secondary">Upload Barang</a>
                @else
                    <a href="{{ route('daftar') }}" class="btn-secondary">Mulai Berbagi</a>
                @endauth
            </div>

            <div class="hero-info">
                <div>
                    <h3>Re-use</h3>
                    <p>Gunakan kembali</p>
                </div>
                <div>
                    <h3>Re-love</h3>
                    <p>Berikan kesempatan</p>
                </div>
                <div>
                    <h3>Re-wear</h3>
                    <p>Mulai perubahan</p>
                </div>
            </div>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1000"
                alt="Fashion collection">
            <div class="image-caption">
                <span>SECOND LIFE, NEW STYLE.</span>
            </div>
        </div>
    </section>

    <!-- KATEGORI -->
    <section class="category-section" id="kategori">
        <div class="section-heading">
            <div>
                <p class="eyebrow">EXPLORE COLLECTION</p>
                <h2>Temukan Kategori</h2>
            </div>
            <a href="#produk" class="text-link">Lihat Semua →</a>
        </div>

        <div class="category-grid">
            @forelse ($kategori as $itemKategori)
                <a href="{{ route('catalog', ['kategori' => $itemKategori->id_kategori]) }}" class="category-card">
                    @php($categoryImage = $categoryImages[strtolower($itemKategori->nama_kategori)] ?? $categoryImages['fashion'])
                    <img src="{{ $categoryImage }}" alt="{{ $itemKategori->nama_kategori }}">
                    <span>{{ $itemKategori->nama_kategori }}</span>
                </a>
            @empty
                <p>Belum ada kategori barang.</p>
            @endforelse
        </div>
    </section>

    <!-- PRODUK -->
    <section class="product-section" id="produk">
        <div class="section-heading">
            <div>
                <p class="eyebrow">CURATED FOR YOU</p>
                <h2>Barang Pilihan</h2>
            </div>
            <a href="{{ route('catalog') }}" class="text-link">Jelajahi Semua →</a>
        </div>

        <div class="product-grid">
            @forelse ($barang as $itemBarang)
                <article class="product-card">
                    <img src="{{ $itemBarang->foto_url }}" alt="{{ $itemBarang->nama_barang }}">
                    <div class="product-info">
                        <p class="product-category">{{ $itemBarang->kategori?->nama_kategori ?? 'Tanpa kategori' }}</p>
                        <h3>{{ $itemBarang->nama_barang }}</h3>
                        <p class="condition">Kondisi: {{ $itemBarang->kondisi ?: 'Belum diisi' }}</p>
                        <div class="product-bottom">
                            <span>Rp{{ number_format((float) $itemBarang->nilai_barang, 0, ',', '.') }}</span>
                            <a href="{{ route('barang.show', $itemBarang) }}">Lihat Detail →</a>
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada barang yang tersedia.</p>
            @endforelse
        </div>
    </section>

    <!-- TENTANG -->
    <section class="about-section" id="tentang">
        <div class="about-content">
            <p class="eyebrow">A BETTER WAY TO SHOP</p>
            <h2>Barang Lama,<br>Kesempatan Baru.</h2>
            <p>
                ReWear hadir untuk menghubungkan orang-orang
                yang ingin memberikan kehidupan baru bagi barang
                yang sudah tidak digunakan.
            </p>
            <a href="{{ route('catalog') }}" class="btn-light">Mulai Jelajahi</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div>
            <a href="{{ route('beranda') }}" class="logo footer-logo">Re<span>Wear.</span></a>
            <p>Give Your Items a New Life.</p>
        </div>

        <p class="copyright">
            © 2026 ReWear. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
