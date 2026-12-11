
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

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="/" class="logo">Re<span>Wear.</span></a>

        <nav class="nav-menu">
            <a href="/">Beranda</a>
            <a href="#kategori">Kategori</a>
            <a href="#produk">Jelajahi</a>
            <a href="#tentang">Tentang Kami</a>
        </nav>

        <div class="nav-actions">
            <a href="#" class="login">Masuk</a>
            <a href="#" class="register">Daftar</a>
        </div>
    </header>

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
                <a href="#produk" class="btn-primary">Jelajahi Barang</a>
                <a href="#tentang" class="btn-secondary">Pelajari Lebih Lanjut</a>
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
            <a href="#produk" class="category-card">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600" alt="Fashion">
                <span>Fashion</span>
            </a>

            <a href="#produk" class="category-card">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" alt="Sepatu">
                <span>Sepatu</span>
            </a>

            <a href="#produk" class="category-card">
                <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600" alt="Tas">
                <span>Tas</span>
            </a>

            <a href="#produk" class="category-card">
                <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=600" alt="Buku">
                <span>Buku</span>
            </a>
        </div>
    </section>

    <!-- PRODUK -->
    <section class="product-section" id="produk">
        <div class="section-heading">
            <div>
                <p class="eyebrow">CURATED FOR YOU</p>
                <h2>Barang Pilihan</h2>
            </div>
            <a href="#" class="text-link">Jelajahi Semua →</a>
        </div>

        <div class="product-grid">
            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=600" alt="Kaos">
                <div class="product-info">
                    <p class="product-category">Fashion</p>
                    <h3>Basic Oversized T-Shirt</h3>
                    <p class="condition">Kondisi: Sangat Baik</p>
                    <div class="product-bottom">
                        <span>Rp75.000</span>
                        <a href="#">Lihat Detail →</a>
                    </div>
                </div>
            </article>

            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" alt="Sneakers">
                <div class="product-info">
                    <p class="product-category">Sepatu</p>
                    <h3>Classic Sneakers</h3>
                    <p class="condition">Kondisi: Baik</p>
                    <div class="product-bottom">
                        <span>Rp180.000</span>
                        <a href="#">Lihat Detail →</a>
                    </div>
                </div>
            </article>

            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600" alt="Tas">
                <div class="product-info">
                    <p class="product-category">Aksesoris</p>
                    <h3>Everyday Shoulder Bag</h3>
                    <p class="condition">Kondisi: Sangat Baik</p>
                    <div class="product-bottom">
                        <span>Rp120.000</span>
                        <a href="#">Lihat Detail →</a>
                    </div>
                </div>
            </article>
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
            <a href="#produk" class="btn-light">Mulai Jelajahi</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div>
            <a href="/" class="logo footer-logo">Re<span>Wear.</span></a>
            <p>Give Your Items a New Life.</p>
        </div>

        <p class="copyright">
            © 2026 ReWear. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
