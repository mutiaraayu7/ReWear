
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Saya - ReWear</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background: #f5f9fb;
            color: #172b3a;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .navbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            border-bottom: 1px solid #edf1f3;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #028EC5;
        }

        .logo span {
            color: #D63694;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .nav-links a {
            font-size: 12px;
            font-weight: 600;
            color: #71808c;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #028EC5;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-heading p {
            font-size: 13px;
            color: #8996a1;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 13px;
            border: 1px solid #edf1f3;
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(2, 142, 197, .08);
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 13px;
            font-size: 17px;
        }

        .blue {
            background: #eaf7fc;
            color: #028EC5;
        }

        .pink {
            background: #fff0f8;
            color: #D63694;
        }

        .orange {
            background: #fff5e8;
            color: #d58b26;
        }

        .green {
            background: #e9f8ef;
            color: #29945b;
        }

        .summary-card h2 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .summary-card p {
            font-size: 11px;
            color: #8996a1;
        }

        .transaction-panel {
            background: white;
            border-radius: 14px;
            border: 1px solid #edf1f3;
            padding: 25px;
        }

        .panel-heading {
            margin-bottom: 22px;
        }

        .panel-heading h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .panel-heading p {
            color: #8996a1;
            font-size: 11px;
        }

        .tabs {
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #edf1f3;
            margin-bottom: 20px;
            overflow-x: auto;
        }

        .tab {
            background: none;
            border: none;
            padding: 0 0 14px;
            font-size: 12px;
            font-weight: 700;
            color: #8996a1;
            cursor: pointer;
            white-space: nowrap;
            border-bottom: 2px solid transparent;
        }

        .tab.active {
            color: #028EC5;
            border-color: #028EC5;
        }

        .transaction-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px 0;
            border-bottom: 1px solid #f0f3f5;
        }

        .transaction-card:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 85px;
            height: 85px;
            border-radius: 10px;
            overflow: hidden;
            background: #eaf7fc;
            flex-shrink: 0;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .transaction-info {
            flex: 1;
            min-width: 0;
        }

        .transaction-info h3 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .transaction-info p {
            font-size: 11px;
            color: #8996a1;
            margin-bottom: 5px;
        }

        .transaction-meta {
            font-size: 10px;
            color: #a0abb3;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending {
            background: #fff5df;
            color: #b17a19;
        }

        .accepted {
            background: #e9f8ef;
            color: #29945b;
        }

        .rejected {
            background: #fff0f0;
            color: #d15d5d;
        }

        .completed {
            background: #eaf7fc;
            color: #028EC5;
        }

        .detail-btn {
            border: 1px solid #028EC5;
            color: #028EC5;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
            background: white;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
        }

        .detail-btn:hover {
            background: #028EC5;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            display: none;
        }

        .empty-state i {
            font-size: 42px;
            color: #028EC5;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 12px;
            color: #8996a1;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #9aa7af;
            font-size: 11px;
        }

        @media(max-width: 750px) {
            .navbar {
                padding: 0 20px;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 10px;
            }

            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .transaction-panel {
                padding: 17px;
            }

            .transaction-card {
                flex-wrap: wrap;
                gap: 12px;
            }

            .item-image {
                width: 65px;
                height: 65px;
            }

            .transaction-info {
                min-width: 150px;
            }

            .transaction-card .status {
                margin-left: 77px;
            }
        }

        @media(max-width: 430px) {
            .nav-links a:nth-child(2) {
                display: none;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .transaction-card .detail-btn {
                margin-left: auto;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ url('/') }}" class="logo">Re<span>Wear.</span></a>

    <nav class="nav-links">
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('catalog') }}">Katalog</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('transaksi') }}" class="active">Transaksi</a>
    </nav>
</header>

<main class="container">

    <section class="page-heading">
        <h1>Transaksi Saya</h1>
        <p>Pantau semua penawaran dan aktivitas tukar tambah barang kamu.</p>
    </section>

    <section class="summary">

        <div class="summary-card">
            <div class="summary-icon blue">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <h2>3</h2>
            <p>Total Penawaran</p>
        </div>

        <div class="summary-card">
            <div class="summary-icon orange">
                <i class="fa-solid fa-clock"></i>
            </div>
            <h2>1</h2>
            <p>Menunggu</p>
        </div>

        <div class="summary-card">
            <div class="summary-icon pink">
                <i class="fa-solid fa-handshake"></i>
            </div>
            <h2>1</h2>
            <p>Diterima</p>
        </div>

        <div class="summary-card">
            <div class="summary-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h2>1</h2>
            <p>Selesai</p>
        </div>

    </section>

    <section class="transaction-panel">

        <div class="panel-heading">
            <h2>Riwayat Penawaran</h2>
            <p>Daftar aktivitas tukar tambah barang kamu.</p>
        </div>

        <div class="tabs">
            <button class="tab active" data-filter="semua">Semua</button>
            <button class="tab" data-filter="masuk">Penawaran Masuk</button>
            <button class="tab" data-filter="keluar">Penawaran Saya</button>
            <button class="tab" data-filter="menunggu">Menunggu</button>
            <button class="tab" data-filter="diterima">Diterima</button>
            <button class="tab" data-filter="selesai">Selesai</button>
        </div>

        <div id="transactionList">

            <article class="transaction-card" data-type="masuk" data-status="menunggu">

                <div class="item-image">
                    <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400"
                         alt="Jaket Denim">
                </div>

                <div class="transaction-info">
                    <h3>Jaket Denim</h3>
                    <p>Penawaran masuk dari Pengguna 01</p>
                    <p>Ditawarkan: Hoodie Hitam</p>
                    <div class="transaction-meta">ID: RW-001 · 02 Desember 2026</div>
                </div>

                <span class="status pending">Menunggu</span>

                <button class="detail-btn"
                    onclick="showDetail('Jaket Denim', 'Hoodie Hitam', 'Menunggu')">
                    Detail
                </button>

            </article>

            <article class="transaction-card" data-type="keluar" data-status="diterima">

                <div class="item-image">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400"
                         alt="Sneakers Merah">
                </div>

                <div class="transaction-info">
                    <h3>Sneakers Merah</h3>
                    <p>Penawaran saya kepada Pengguna 02</p>
                    <p>Ditawarkan: Sepatu Putih</p>
                    <div class="transaction-meta">ID: RW-002 · 01 Desember 2026</div>
                </div>

                <span class="status accepted">Diterima</span>

                <button class="detail-btn"
                    onclick="showDetail('Sneakers Merah', 'Sepatu Putih', 'Diterima')">
                    Detail
                </button>

            </article>

            <article class="transaction-card" data-type="keluar" data-status="selesai">

                <div class="item-image">
                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400"
                         alt="Tas Selempang">
                </div>

                <div class="transaction-info">
                    <h3>Tas Selempang</h3>
                    <p>Penawaran saya kepada Pengguna 03</p>
                    <p>Ditawarkan: Tas Ransel</p>
                    <div class="transaction-meta">ID: RW-003 · 28 November 2026</div>
                </div>

                <span class="status completed">Selesai</span>

                <button class="detail-btn"
                    onclick="showDetail('Tas Selempang', 'Tas Ransel', 'Selesai')">
                    Detail
                </button>

            </article>

        </div>

        <div class="empty-state" id="emptyState">
            <i class="fa-regular fa-folder-open"></i>
            <h3>Belum ada transaksi</h3>
            <p>Transaksi dengan kategori ini belum tersedia.</p>
        </div>

    </section>

</main>

<footer>
    © 2026 ReWear. Give Your Items a New Life.
</footer>

<script>
    const tabs = document.querySelectorAll('.tab');
    const cards = document.querySelectorAll('.transaction-card');
    const emptyState = document.getElementById('emptyState');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {

            tabs.forEach(item => item.classList.remove('active'));
            tab.classList.add('active');

            const filter = tab.dataset.filter;
            let visible = 0;

            cards.forEach(card => {

                const show =
                    filter === 'semua' ||
                    (filter === 'masuk' && card.dataset.type === 'masuk') ||
                    (filter === 'keluar' && card.dataset.type === 'keluar') ||
                    (filter === card.dataset.status);

                card.style.display = show ? 'flex' : 'none';

                if (show) visible++;
            });

            emptyState.style.display = visible === 0 ? 'block' : 'none';
        });
    });

    function showDetail(item, offer, status) {
        alert(
            'Detail Transaksi\n\n' +
            'Barang: ' + item + '\n' +
            'Barang tawaran: ' + offer + '\n' +
            'Status: ' + status +
            '\n\nData ini masih berupa contoh frontend.'
        );
    }
</script>

</body>
</html>
