
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:#f4f7fa;color:#263442}
        .sidebar{width:250px;background:white;position:fixed;inset:0 auto 0 0;padding:27px 18px;border-right:1px solid #edf0f3;z-index:10}
        .logo{font-size:25px;font-weight:800;color:#028EC5;text-decoration:none;padding:0 12px}
        .logo span{color:#D63694}
        .admin-label{font-size:10px;color:#a0aab4;font-weight:700;letter-spacing:1.5px;margin:38px 12px 13px}
        .nav a{display:flex;align-items:center;gap:13px;padding:13px 14px;text-decoration:none;color:#71808e;font-size:13px;font-weight:600;border-radius:9px;margin-bottom:5px}
        .nav a i{width:18px;font-size:15px}
        .nav a.active,.nav a:hover{background:#eaf7fc;color:#028EC5}
        .sidebar-bottom{position:absolute;bottom:22px;left:18px;right:18px}
        .sidebar-bottom a{display:flex;gap:12px;align-items:center;padding:12px;color:#71808e;text-decoration:none;font-size:13px;font-weight:600}
        .main{margin-left:250px;padding:30px 35px}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
        .topbar h1{font-size:25px}
        .topbar p{font-size:13px;color:#8a97a4;margin-top:5px}
        .admin-profile{display:flex;align-items:center;gap:11px;background:white;padding:9px 14px;border-radius:12px}
        .avatar{width:38px;height:38px;border-radius:50%;background:#e6f5fb;color:#028EC5;display:grid;place-items:center}
        .admin-profile strong{font-size:13px}
        .admin-profile small{display:block;color:#94a0aa;font-size:11px;margin-top:3px}
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:17px;margin-bottom:25px}
        .stat{background:white;border-radius:14px;padding:20px;box-shadow:0 3px 15px #18344d06}
        .stat-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:17px}
        .stat-icon{width:42px;height:42px;border-radius:11px;background:#eaf7fc;color:#028EC5;display:grid;place-items:center;font-size:17px}
        .stat small{color:#8d99a5;font-size:12px}
        .stat h2{font-size:25px;margin-bottom:5px}
        .stat p{font-size:11px;color:#a0aab4}
        .content-grid{display:grid;grid-template-columns:1.5fr 1fr;gap:20px}
        .panel{background:white;border-radius:14px;padding:22px;margin-bottom:20px;box-shadow:0 3px 15px #18344d06}
        .panel-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
        .panel-heading h3{font-size:15px}
        .panel-heading a{font-size:12px;color:#028EC5;text-decoration:none;font-weight:700}
        table{width:100%;border-collapse:collapse;text-align:left}
        th{font-size:11px;color:#9aa5af;font-weight:600;padding:12px 8px;border-bottom:1px solid #edf0f3}
        td{font-size:12px;padding:15px 8px;border-bottom:1px solid #f0f2f4}
        tr:last-child td{border:0}
        .status{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700;background:#fff4df;color:#b7791f;white-space:nowrap}
        .status.done{background:#e9f7ef;color:#268454}
        .status.review{background:#fcecf5;color:#c02c83}
        .activity{display:flex;gap:12px;padding:13px 0;border-bottom:1px solid #f0f2f4}
        .activity:last-child{border:0}
        .activity-icon{width:35px;height:35px;border-radius:10px;background:#eaf7fc;color:#028EC5;display:grid;place-items:center;flex-shrink:0}
        .activity strong{font-size:12px;display:block;margin-bottom:4px}
        .activity p{font-size:11px;color:#96a1ab}
        .quick-links{display:grid;grid-template-columns:1fr 1fr;gap:10px}
        .quick-links a{padding:15px;border:1px solid #edf0f3;border-radius:10px;text-decoration:none;color:#526273;font-size:12px;font-weight:600}
        .quick-links i{color:#028EC5;margin-right:7px}
        @media(max-width:1100px){.stats{grid-template-columns:repeat(2,1fr)}.content-grid{grid-template-columns:1fr}}
        @media(max-width:700px){.sidebar{width:65px;padding:22px 8px}.logo{font-size:0;padding:0 8px}.logo:before{content:'R';font-size:24px}.admin-label{font-size:0;margin:30px 5px 12px}.nav a{justify-content:center;padding:13px 5px;font-size:0}.nav a i{font-size:17px}.sidebar-bottom a{justify-content:center;font-size:0}.main{margin-left:65px;padding:22px 14px}.topbar{align-items:flex-start;gap:10px}.topbar h1{font-size:20px}.admin-profile{padding:7px}.admin-profile div:last-child{display:none}.stats{gap:10px}.stat{padding:14px}.stat h2{font-size:21px}.panel{padding:15px;overflow-x:auto}table{min-width:460px}}
    </style>
</head>
<body>

<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="logo">Re<span>Wear.</span></a>
    <div class="admin-label">MENU UTAMA</div>
    <nav class="nav">
        <a href="{{ route('admin.dashboard') }}" class="active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="{{ route('admin.barang') }}"><i class="fa-solid fa-box"></i> Manajemen Barang</a>
        <a href="{{ route('admin.transaksi') }}"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="{{ route('admin.pengguna') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ route('admin.pengaduan') }}"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ route('admin.donasi') }}"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan aktivitas dan pengelolaan ReWear.</p>
        </div>
        <div class="admin-profile">
            <div class="avatar"><i class="fa-solid fa-user-shield"></i></div>
            <div><strong>Administrator</strong><small>Admin ReWear</small></div>
        </div>
    </div>

    <section class="stats">
        <div class="stat">
            <div class="stat-head"><div class="stat-icon"><i class="fa-solid fa-users"></i></div><small>Pengguna</small></div>
            <h2>{{ $totalPengguna }}</h2><p>Total pengguna terdaftar</p>
        </div>
        <div class="stat">
            <div class="stat-head"><div class="stat-icon"><i class="fa-solid fa-box"></i></div><small>Barang</small></div>
            <h2>{{ $totalBarang }}</h2><p>Total barang di katalog</p>
        </div>
        <div class="stat">
            <div class="stat-head"><div class="stat-icon"><i class="fa-solid fa-receipt"></i></div><small>Transaksi</small></div>
            <h2>{{ $totalTransaksi }}</h2><p>Total transaksi tercatat</p>
        </div>
        <div class="stat">
            <div class="stat-head"><div class="stat-icon"><i class="fa-solid fa-headset"></i></div><small>Pengaduan</small></div>
            <h2>{{ $totalPengaduan }}</h2><p>Laporan yang masuk</p>
        </div>
    </section>

    <div class="content-grid">
        <section>
            <div class="panel">
                <div class="panel-heading">
                    <h3>Transaksi Terbaru</h3>
                    <a href="{{ route('admin.transaksi') }}">Lihat Semua</a>
                </div>
                <table>
                    <thead><tr><th>ID TRANSAKSI</th><th>PENGGUNA</th><th>TOTAL</th><th>STATUS</th></tr></thead>
                    <tbody>
                        @forelse ($transaksiTerbaru as $transaksi)
                            <tr>
                                <td>#{{ $transaksi->id_transaksi }}</td>
                                <td>{{ $transaksi->pengajuan?->pengguna?->nama ?? '-' }}</td>
                                <td>Rp{{ number_format((float) $transaksi->total_bayar, 0, ',', '.') }}</td>
                                <td><span class="status done">{{ $transaksi->status_transaksi }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:#9aa5af;padding:30px">Belum ada transaksi tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="panel-heading">
                    <h3>Pengelolaan Cepat</h3>
                </div>
                <div class="quick-links">
                    <a href="{{ route('admin.barang') }}"><i class="fa-solid fa-box"></i> Kelola Barang</a>
                    <a href="{{ route('admin.transaksi') }}"><i class="fa-solid fa-receipt"></i> Kelola Transaksi</a>
                    <a href="{{ route('admin.pengguna') }}"><i class="fa-solid fa-users"></i> Kelola Pengguna</a>
                    <a href="{{ route('admin.pengaduan') }}"><i class="fa-solid fa-headset"></i> Periksa Pengaduan</a>
                </div>
            </div>
        </section>

        <aside>
            <div class="panel">
                <div class="panel-heading"><h3>Aktivitas Terbaru</h3></div>
                <div class="empty" style="text-align:center;color:#9aa5af;padding:25px 5px;font-size:12px">
                    Belum ada aktivitas yang tercatat.
                </div>
            </div>
            <div class="panel">
                <div class="panel-heading"><h3>Informasi Sistem</h3></div>
                <div class="activity">
                    <div class="activity-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div><strong>Pengelolaan Admin</strong><p>Kelola aktivitas website melalui panel ini.</p></div>
                </div>
                <div class="activity">
                    <div class="activity-icon"><i class="fa-solid fa-heart"></i></div>
                    <div><strong>Program Donasi</strong><p>Pantau alokasi donasi dari transaksi yang memenuhi ketentuan.</p></div>
                </div>
            </div>
        </aside>
    </div>
</main>

</body>
</html>
