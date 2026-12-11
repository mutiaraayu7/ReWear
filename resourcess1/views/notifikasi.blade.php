
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - ReWear</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f6fafc;
            color: #263238;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            min-height: 75px;
            background: white;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .logo {
            color: #028EC5;
            font-size: 25px;
            font-weight: 800;
        }

        .logo span {
            color: #D63694;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 23px;
        }

        .nav-links a {
            color: #68777e;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #028EC5;
        }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 42px auto 70px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #89959a;
            font-size: 13px;
        }

        .mark-read {
            border: none;
            background: #e9f7fc;
            color: #028EC5;
            padding: 11px 16px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .mark-read:hover {
            background: #d8f0f9;
        }

        .notification-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 22px;
        }

        .filter-card,
        .notification-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.04);
        }

        .filter-card {
            padding: 22px 16px;
            height: fit-content;
        }

        .filter-card h3 {
            font-size: 15px;
            margin: 0 10px 16px;
        }

        .filter-option {
            width: 100%;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 11px;
            border-radius: 9px;
            color: #718087;
            font-family: inherit;
            font-size: 12px;
            text-align: left;
            cursor: pointer;
            margin-bottom: 4px;
        }

        .filter-option span {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .filter-option.active,
        .filter-option:hover {
            background: #eaf8fd;
            color: #028EC5;
            font-weight: 700;
        }

        .filter-option .count {
            font-size: 10px;
            background: #f1f4f5;
            padding: 4px 7px;
            border-radius: 20px;
        }

        .notification-card {
            overflow: hidden;
        }

        .notification-header {
            padding: 21px 24px;
            border-bottom: 1px solid #edf0f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notification-header h2 {
            font-size: 16px;
        }

        .notification-header span {
            font-size: 11px;
            color: #89959a;
        }

        .notification-item {
            display: flex;
            gap: 15px;
            padding: 20px 24px;
            border-bottom: 1px solid #f0f2f3;
            position: relative;
            transition: .2s;
        }

        .notification-item:hover {
            background: #fbfdfe;
        }

        .notification-item.unread {
            background: #f4fbfe;
        }

        .notification-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .blue {
            background: #e6f6fc;
            color: #028EC5;
        }

        .pink {
            background: #fff0f8;
            color: #D63694;
        }

        .green {
            background: #eaf8f0;
            color: #29965d;
        }

        .orange {
            background: #fff4e8;
            color: #e99535;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content h3 {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .notification-content p {
            font-size: 12px;
            color: #7f8d93;
            line-height: 1.7;
        }

        .notification-content small {
            display: block;
            font-size: 10px;
            color: #a2adb1;
            margin-top: 8px;
        }

        .unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #028EC5;
            position: absolute;
            right: 22px;
            top: 25px;
        }

        .notification-item.read .unread-dot {
            display: none;
        }

        .empty-state {
            display: none;
            text-align: center;
            padding: 65px 20px;
        }

        .empty-state i {
            color: #b9cbd2;
            font-size: 38px;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #89959a;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9aa5aa;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .navbar {
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px;
            }

            .container {
                width: 92%;
                margin-top: 28px;
            }

            .notification-layout {
                grid-template-columns: 1fr;
            }

            .filter-card {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 5px;
            }

            .filter-card h3 {
                width: 100%;
            }

            .filter-option {
                width: auto;
            }
        }

        @media(max-width: 500px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .notification-item {
                padding: 17px;
            }

            .notification-header {
                padding: 18px;
            }

            .notification-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ url('/') }}" class="logo">Re<span>Wear</span></a>

    <div class="nav-links">
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('catalog') }}">Katalog</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('transaksi') }}">Transaksi</a>
        <a href="{{ route('wishlist') }}">Wishlist</a>
        <a href="{{ route('profile') }}">Profil</a>
        <a href="{{ route('donasi') }}">Donasi</a>
        <a href="{{ route('chat') }}">Pesan</a>
        <a href="{{ route('notifikasi') }}" class="active">Notifikasi</a>
    </div>
</nav>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>Notifikasi</h1>
            <p>Jangan lewatkan informasi terbaru dari aktivitas ReWear kamu.</p>
        </div>

        <button class="mark-read" id="markAllRead">
            <i class="fa-solid fa-check-double"></i>
            Tandai Semua Dibaca
        </button>
    </div>

    <section class="notification-layout">

        <aside class="filter-card">
            <h3>Filter Notifikasi</h3>

            <button class="filter-option active" data-filter="all">
                <span><i class="fa-solid fa-inbox"></i> Semua</span>
                <span class="count">5</span>
            </button>

            <button class="filter-option" data-filter="transaksi">
                <span><i class="fa-solid fa-arrows-rotate"></i> Transaksi</span>
            </button>

            <button class="filter-option" data-filter="penawaran">
                <span><i class="fa-solid fa-handshake"></i> Penawaran</span>
            </button>

            <button class="filter-option" data-filter="pesan">
                <span><i class="fa-solid fa-message"></i> Pesan</span>
            </button>

            <button class="filter-option" data-filter="sistem">
                <span><i class="fa-solid fa-bell"></i> Informasi</span>
            </button>
        </aside>

        <section class="notification-card">

            <div class="notification-header">
                <h2>Aktivitas Terbaru</h2>
                <span id="unreadCount">3 belum dibaca</span>
            </div>

            <div id="notificationList">

                <article class="notification-item unread" data-category="penawaran">
                    <div class="notification-icon pink">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <div class="notification-content">
                        <h3>Penawaran Tukar Tambah Masuk</h3>
                        <p>Pengguna 01 mengajukan penawaran untuk barang yang kamu unggah. Periksa detail penawarannya.</p>
                        <small>Beberapa menit yang lalu</small>
                    </div>
                    <span class="unread-dot"></span>
                </article>

                <article class="notification-item unread" data-category="transaksi">
                    <div class="notification-icon green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="notification-content">
                        <h3>Penawaran Disetujui</h3>
                        <p>Penawaran tukar tambah kamu telah disetujui oleh pemilik barang.</p>
                        <small>1 jam yang lalu</small>
                    </div>
                    <span class="unread-dot"></span>
                </article>

                <article class="notification-item unread" data-category="pesan">
                    <div class="notification-icon blue">
                        <i class="fa-solid fa-message"></i>
                    </div>
                    <div class="notification-content">
                        <h3>Pesan Baru</h3>
                        <p>Pengguna 02 mengirimkan pesan mengenai kondisi barang yang kamu tawarkan.</p>
                        <small>3 jam yang lalu</small>
                    </div>
                    <span class="unread-dot"></span>
                </article>

                <article class="notification-item read" data-category="sistem">
                    <div class="notification-icon orange">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div class="notification-content">
                        <h3>Selamat Datang di ReWear</h3>
                        <p>Lengkapi profil dan mulai jelajahi berbagai barang yang tersedia di katalog ReWear.</p>
                        <small>Kemarin</small>
                    </div>
                    <span class="unread-dot"></span>
                </article>

                <article class="notification-item read" data-category="transaksi">
                    <div class="notification-icon blue">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div class="notification-content">
                        <h3>Status Transaksi Diperbarui</h3>
                        <p>Informasi transaksi kamu telah diperbarui. Buka halaman transaksi untuk melihat detailnya.</p>
                        <small>2 hari yang lalu</small>
                    </div>
                    <span class="unread-dot"></span>
                </article>

            </div>

            <div class="empty-state" id="emptyState">
                <i class="fa-regular fa-bell-slash"></i>
                <h3>Tidak Ada Notifikasi</h3>
                <p>Belum ada aktivitas pada kategori ini.</p>
            </div>

        </section>

    </section>

</main>

<footer class="footer">
    © 2026 ReWear. Give Your Items a New Life.
</footer>

<script>
    const filterButtons = document.querySelectorAll('.filter-option');
    const notificationItems = document.querySelectorAll('.notification-item');
    const emptyState = document.getElementById('emptyState');
    const notificationList = document.getElementById('notificationList');
    const unreadCount = document.getElementById('unreadCount');

    function updateUnreadCount() {
        const unread = document.querySelectorAll('.notification-item.unread').length;
        unreadCount.textContent = unread + ' belum dibaca';
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let visibleCount = 0;

            notificationItems.forEach(item => {
                const match = filter === 'all' || item.dataset.category === filter;
                item.style.display = match ? 'flex' : 'none';

                if (match) visibleCount++;
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            notificationList.style.display = visibleCount === 0 ? 'none' : 'block';
        });
    });

    document.getElementById('markAllRead').addEventListener('click', function() {
        notificationItems.forEach(item => {
            item.classList.remove('unread');
            item.classList.add('read');
        });

        updateUnreadCount();
    });

    notificationItems.forEach(item => {
        item.addEventListener('click', function() {
            this.classList.remove('unread');
            this.classList.add('read');
            updateUnreadCount();
        });
    });

    updateUnreadCount();
</script>

</body>
</html>
