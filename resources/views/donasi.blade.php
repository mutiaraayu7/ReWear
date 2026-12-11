
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
            background: #f7fbfd;
            color: #263238;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            height: 76px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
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
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            color: #59666d;
        }

        .nav-links a.active,
        .nav-links a:hover {
            color: #028EC5;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 40px auto 70px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 32px;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: #7b898f;
            font-size: 14px;
            line-height: 1.7;
        }

        .hero {
            background: linear-gradient(120deg, #028EC5, #43b5dc);
            border-radius: 22px;
            padding: 42px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.17);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .hero h2 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 13px;
        }

        .hero p {
            font-size: 14px;
            line-height: 1.8;
            color: #e8f8ff;
        }

        .hero-icon {
            font-size: 95px;
            opacity: .9;
            padding: 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border-radius: 17px;
            padding: 24px;
            box-shadow: 0 5px 22px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f7fc;
            color: #028EC5;
            font-size: 18px;
            margin-bottom: 17px;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: #fff0f8;
            color: #D63694;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: #eaf8f0;
            color: #29965d;
        }

        .stat-card p {
            color: #89959a;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card h3 {
            font-size: 23px;
        }

        .section-title {
            margin-bottom: 18px;
        }

        .section-title h2 {
            font-size: 21px;
            margin-bottom: 7px;
        }

        .section-title p {
            color: #89959a;
            font-size: 13px;
        }

        .donation-content {
            display: grid;
            grid-template-columns: 1.3fr .7fr;
            gap: 22px;
            margin-bottom: 35px;
        }

        .donation-card,
        .info-card {
            background: white;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 5px 22px rgba(0,0,0,.04);
        }

        .donation-card h3,
        .info-card h3 {
            font-size: 17px;
            margin-bottom: 12px;
        }

        .donation-card p,
        .info-card p {
            color: #7b898f;
            font-size: 13px;
            line-height: 1.8;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 25px;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .progress-bar {
            height: 11px;
            background: #e9f0f3;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #028EC5, #D63694);
            border-radius: 20px;
        }

        .donation-note {
            margin-top: 15px;
            font-size: 12px;
            color: #9aa5aa;
        }

        .info-icon {
            width: 43px;
            height: 43px;
            background: #fff0f8;
            color: #D63694;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .history {
            background: white;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 5px 22px rgba(0,0,0,.04);
            margin-bottom: 35px;
        }

        .history-empty {
            text-align: center;
            padding: 35px 15px;
        }

        .history-empty i {
            font-size: 35px;
            color: #b7cbd3;
            margin-bottom: 14px;
        }

        .history-empty h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .history-empty p {
            color: #89959a;
            font-size: 13px;
        }

        .cta {
            background: #fff0f8;
            border: 1px solid #f8d5e9;
            padding: 28px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .cta h3 {
            color: #b8297e;
            margin-bottom: 8px;
            font-size: 19px;
        }

        .cta p {
            color: #8e6680;
            font-size: 13px;
            line-height: 1.7;
        }

        .cta a {
            background: #D63694;
            color: white;
            padding: 13px 22px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9aa5aa;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .navbar {
                height: auto;
                padding: 20px 6%;
                flex-direction: column;
                gap: 17px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                width: 90%;
                margin-top: 28px;
            }

            .hero {
                padding: 28px;
            }

            .hero h2 {
                font-size: 24px;
            }

            .hero-icon {
                display: none;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .donation-content {
                grid-template-columns: 1fr;
            }

            .cta {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <main class="container">

        <div class="page-heading">
            <h1>Donasi ReWear</h1>
            <p>Setiap transaksi dapat memberikan dampak positif bagi orang lain dan lingkungan.</p>
        </div>

        <section class="hero">
            <div class="hero-content">
                <span class="hero-label">ReWear Impact</span>
                <h2>Berbagi Kebaikan,<br>Menciptakan Perubahan.</h2>
                <p>
                    Melalui ReWear, sebagian nilai dari transaksi dapat dialokasikan
                    untuk kegiatan sosial. Bersama-sama, kita bisa memberikan manfaat
                    yang lebih luas.
                </p>
            </div>

            <div class="hero-icon">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>
        </section>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <p>Total Donasi Terkumpul</p>
                <h3>Rp{{ number_format($totalDonasi, 0, ',', '.') }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <p>Total Penyaluran</p>
                <h3>Rp{{ number_format($totalDisalurkan, 0, ',', '.') }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p>Program Donasi</p>
                <h3>0 Program</h3>
            </div>

        </section>

        <div class="section-title">
            <h2>Transparansi Donasi</h2>
            <p>Informasi dana donasi yang terkumpul dan target penyalurannya.</p>
        </div>

        <section class="donation-content">

            <div class="donation-card">
                <h3>Target Donasi</h3>
                <p>
                    Dana donasi berasal dari alokasi 5% dari uang tambahan,
                    biaya pengiriman, dan biaya proteksi transaksi.
                </p>

                <div class="progress-info">
                    <span>Terkumpul: Rp{{ number_format($totalDonasi, 0, ',', '.') }}</span>
                    <span>Target: Rp{{ number_format($targetDonasi, 0, ',', '.') }}</span>
                </div>

                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $persentaseTarget }}%"></div>
                </div>

                <div class="donation-note">
                    Data donasi akan diperbarui sesuai transaksi yang tercatat.
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <i class="fa-solid fa-shield-heart"></i>
                </div>

                <h3>Donasi Transparan</h3>
                <p>
                    ReWear berkomitmen menampilkan informasi dana yang terkumpul,
                    tujuan penyaluran, tanggal penyaluran, serta bukti kegiatan
                    agar pengguna dapat mengetahui penggunaan dana.
                </p>
            </div>

        </section>

        <div class="section-title">
            <h2>Riwayat Penyaluran</h2>
            <p>Catatan penyaluran dengan penerima dan bukti yang telah diverifikasi.</p>
        </div>

        <section class="history">
            @forelse ($donasi as $itemDonasi)
                <article class="history-empty" style="text-align:left">
                    <h3>{{ $itemDonasi->penerima ?: 'Penerima belum ditetapkan' }}</h3>
                    <p>Rp{{ number_format((float) $itemDonasi->jumlah_donasi, 0, ',', '.') }} · {{ $itemDonasi->tanggal_donasi?->format('d M Y') ?? 'Tanggal belum tersedia' }}</p>
                    <p>Status: Tersalurkan</p>
                    <a href="{{ $itemDonasi->bukti_donasi_url }}" target="_blank" rel="noopener">Lihat bukti penyaluran</a>
                </article>
            @empty
                <div class="history-empty">
                    <i class="fa-solid fa-receipt"></i>
                    <h3>Belum Ada Riwayat Penyaluran</h3>
                    <p>Riwayat penyaluran donasi akan ditampilkan di halaman ini.</p>
                </div>
            @endforelse
        </section>

        <section class="cta">
            <div>
                <h3>Setiap Transaksi Punya Arti</h3>
                <p>
                    Temukan barang yang kamu butuhkan sekaligus ikut mendukung
                    program sosial melalui ReWear.
                </p>
            </div>

            <a href="{{ route('catalog') }}">Jelajahi Katalog</a>
        </section>

    </main>

    <footer class="footer">
        © 2026 ReWear. Give Your Items a New Life.
    </footer>

</body>
</html>
