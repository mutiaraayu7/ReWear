
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - ReWear</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #f5f8fb; color: #263442; }
        header { background: white; padding: 18px 7%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 12px #00000008; }
        .logo { font-size: 25px; font-weight: 800; color: #028EC5; text-decoration: none; }
        .logo span { color: #D63694; }
        header a.back { color: #526273; text-decoration: none; font-size: 14px; font-weight: 600; }
        main { max-width: 1050px; margin: 35px auto; padding: 0 20px 50px; }
        .heading { margin-bottom: 24px; }
        .heading h1 { font-size: 27px; margin-bottom: 7px; }
        .heading p { color: #8794a2; font-size: 14px; }
        .layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 22px; align-items: start; }
        .card { background: white; border-radius: 16px; padding: 23px; margin-bottom: 20px; box-shadow: 0 4px 18px #18344d08; }
        .card h3 { font-size: 16px; margin-bottom: 19px; }
        .transaction-top { display: flex; justify-content: space-between; gap: 12px; align-items: center; flex-wrap: wrap; }
        .trx-id { font-size: 13px; color: #82909e; }
        .status { background: #fff3df; color: #b7791f; padding: 7px 12px; border-radius: 30px; font-size: 11px; font-weight: 700; }
        .product { display: flex; gap: 17px; align-items: center; margin-top: 22px; }
        .product img { width: 105px; height: 105px; border-radius: 12px; object-fit: cover; }
        .product h2 { font-size: 17px; margin-bottom: 6px; }
        .product p { color: #8995a2; font-size: 13px; margin-bottom: 8px; }
        .price { color: #028EC5; font-weight: 800; font-size: 16px; }
        .info-row { display: flex; justify-content: space-between; gap: 15px; padding: 12px 0; border-bottom: 1px solid #edf0f3; font-size: 13px; }
        .info-row:last-child { border: none; }
        .info-row span:first-child { color: #8995a2; }
        .info-row strong { text-align: right; }
        .person { display: flex; align-items: center; gap: 12px; margin-bottom: 17px; }
        .avatar { width: 42px; height: 42px; border-radius: 50%; background: #e5f5fc; color: #028EC5; display: grid; place-items: center; font-size: 17px; }
        .person strong { font-size: 14px; }
        .person p { color: #8995a2; font-size: 12px; margin-top: 3px; }
        .timeline { position: relative; padding-left: 27px; }
        .step { position: relative; padding-bottom: 24px; }
        .step:last-child { padding-bottom: 0; }
        .step::before { content: ''; position: absolute; left: -21px; top: 5px; width: 11px; height: 11px; border-radius: 50%; background: #d9e1e8; border: 3px solid white; box-shadow: 0 0 0 1px #d9e1e8; }
        .step::after { content: ''; position: absolute; left: -16px; top: 19px; width: 1px; height: calc(100% - 12px); background: #e4eaf0; }
        .step:last-child::after { display: none; }
        .step.done::before { background: #028EC5; box-shadow: 0 0 0 1px #028EC5; }
        .step strong { font-size: 13px; display: block; margin-bottom: 4px; }
        .step p { color: #8995a2; font-size: 12px; }
        .help { color: #028EC5; text-decoration: none; font-size: 13px; font-weight: 700; }
        .notice { background: #edf8fd; border-radius: 12px; padding: 14px; color: #28718f; font-size: 12px; line-height: 1.6; }
        @media(max-width: 750px) {
            .layout { grid-template-columns: 1fr; }
            main { margin-top: 25px; }
            .heading h1 { font-size: 23px; }
        }
    </style>
</head>
<body>

<header>
    <a href="{{ url('/') }}" class="logo">Re<span>Wear.</span></a>
    <a href="{{ url('/transaksi') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Transaksi</a>
</header>

<main>
    <div class="heading">
        <h1>Detail Transaksi</h1>
        <p>Informasi lengkap mengenai transaksi kamu.</p>
    </div>

    <div class="layout">
        <section>
            <div class="card">
                <div class="transaction-top">
                    <div>
                        <div class="trx-id">ID Transaksi</div>
                        <strong>#RW-2026-00128</strong>
                    </div>
                    <span class="status">Menunggu Persetujuan</span>
                </div>

                <div class="product">
                    <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400" alt="Jaket denim">
                    <div>
                        <h2>Jaket Denim</h2>
                        <p>Kategori: Pakaian</p>
                        <div class="price">Rp185.000</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Rincian Pembayaran</h3>
                <div class="info-row"><span>Harga barang</span><strong>Rp185.000</strong></div>
                <div class="info-row"><span>Biaya layanan</span><strong>Rp5.000</strong></div>
                <div class="info-row"><span>Ongkos kirim</span><strong>Rp15.000</strong></div>
                <div class="info-row"><strong>Total pembayaran</strong><strong style="color:#028EC5">Rp205.000</strong></div>
            </div>

            <div class="card">
                <h3>Informasi Pengiriman</h3>
                <div class="info-row"><span>Kurir</span><strong>Jasa pengiriman</strong></div>
                <div class="info-row"><span>Nomor resi</span><strong>Belum tersedia</strong></div>
                <div class="info-row"><span>Alamat tujuan</span><strong>Menunggu konfirmasi</strong></div>
            </div>
        </section>

        <aside>
            <div class="card">
                <h3>Status Transaksi</h3>
                <div class="timeline">
                    <div class="step done">
                        <strong>Transaksi dibuat</strong>
                        <p>Pesanan berhasil diajukan</p>
                    </div>
                    <div class="step">
                        <strong>Menunggu persetujuan</strong>
                        <p>Menunggu konfirmasi dari penjual</p>
                    </div>
                    <div class="step">
                        <strong>Diproses</strong>
                        <p>Barang sedang disiapkan</p>
                    </div>
                    <div class="step">
                        <strong>Dikirim</strong>
                        <p>Barang dalam perjalanan</p>
                    </div>
                    <div class="step">
                        <strong>Selesai</strong>
                        <p>Transaksi telah selesai</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Informasi Pengguna</h3>
                <div class="person">
                    <div class="avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <strong>Pengguna 01</strong>
                        <p>Penjual</p>
                    </div>
                </div>
                <div class="person">
                    <div class="avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <strong>Pengguna 02</strong>
                        <p>Pembeli</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Butuh Bantuan?</h3>
                <div class="notice">Jika mengalami kendala pada transaksi, silakan hubungi pusat bantuan ReWear.</div>
                <p style="margin-top:16px"><a href="{{ url('/chat') }}" class="help">Hubungi Pengguna <i class="fa-solid fa-arrow-right"></i></a></p>
            </div>
        </aside>
    </div>
</main>

</body>
</html>
