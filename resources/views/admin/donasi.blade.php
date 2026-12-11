
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Donasi - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:#f4f7fa;color:#263442}
        .sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:white;padding:27px 18px;border-right:1px solid #edf0f3}
        .logo{font-size:25px;font-weight:800;color:#028EC5;text-decoration:none;padding:0 12px}
        .logo span{color:#D63694}
        .label{font-size:10px;color:#a0aab4;font-weight:700;letter-spacing:1.5px;margin:38px 12px 13px}
        .nav a{display:flex;gap:13px;align-items:center;padding:13px 14px;text-decoration:none;color:#71808e;font-size:13px;font-weight:600;border-radius:9px;margin-bottom:5px}
        .nav a i{width:18px}
        .nav a.active,.nav a:hover{background:#eaf7fc;color:#028EC5}
        .bottom{position:absolute;bottom:22px;left:18px;right:18px}
        .bottom a{color:#71808e;text-decoration:none;font-size:13px;display:block;padding:12px}
        main{margin-left:245px;padding:32px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:27px}
        h1{font-size:25px}
        .top p{font-size:13px;color:#8a97a4;margin-top:5px}
        .admin{background:white;padding:10px 15px;border-radius:11px;font-size:13px;font-weight:700}
        .admin i{color:#028EC5;margin-right:8px}
        .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:22px}
        .stat{background:white;padding:20px;border-radius:13px}
        .stat p{font-size:12px;color:#8995a2;margin-bottom:10px}
        .stat h2{font-size:24px}
        .stat small{font-size:11px;color:#98a3ad;display:block;margin-top:7px}
        .content{display:grid;grid-template-columns:1.3fr 1fr;gap:18px;margin-bottom:20px}
        .panel{background:white;border-radius:14px;padding:22px}
        .panel h3{font-size:16px;margin-bottom:18px}
        .progress-info{display:flex;justify-content:space-between;font-size:12px;margin-bottom:10px}
        .progress{height:10px;background:#edf1f4;border-radius:20px;overflow:hidden}
        .progress div{height:100%;width:0;background:#028EC5;border-radius:20px}
        .policy{background:#eaf7fc;padding:15px;border-radius:10px;font-size:12px;line-height:1.7;color:#486575;margin-top:18px}
        .policy strong{color:#028EC5}
        .panel-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:17px}
        .panel-top h3{margin:0}
        input,select{padding:10px 12px;border:1px solid #e1e7ed;border-radius:8px;font:inherit;font-size:12px;outline:none;background:white}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:650px}
        th{text-align:left;padding:13px 10px;color:#98a3ad;font-size:10px;border-bottom:1px solid #edf0f3}
        td{padding:14px 10px;border-bottom:1px solid #f0f2f4;font-size:12px}
        .amount{font-weight:700;color:#028EC5}
        .status{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700}
        .verified{background:#e9f7ef;color:#268454}
        .waiting{background:#fff4e5;color:#bd7b20}
        .cancelled{background:#fff0f3;color:#cf4162}
        .action{border:0;background:#eaf7fc;color:#028EC5;padding:8px 10px;border-radius:7px;cursor:pointer;font-size:11px;font-weight:700}
        .empty{text-align:center;padding:25px;color:#98a3ad;font-size:13px}
        @media(max-width:850px){.content{grid-template-columns:1fr}}
        @media(max-width:750px){.sidebar{width:65px;padding:22px 8px}.logo{font-size:0;padding:0 8px}.logo:before{content:'R';font-size:24px}.label{font-size:0}.nav a{justify-content:center;padding:13px 5px;font-size:0}.nav a i{font-size:17px}.bottom a{font-size:0;text-align:center}main{margin-left:65px;padding:22px 13px}.top h1{font-size:20px}.admin{font-size:0}.admin i{font-size:16px}.stats{grid-template-columns:1fr;gap:10px}.panel{padding:15px}}
    </style>
</head>
<body>
<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="logo">Re<span>Wear.</span></a>
    <div class="label">MENU UTAMA</div>
    <nav class="nav">
        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="{{ route('admin.barang') }}"><i class="fa-solid fa-box"></i> Manajemen Barang</a>
        <a href="{{ route('admin.transaksi') }}"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="{{ route('admin.pengguna') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ route('admin.pengaduan') }}"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ route('admin.donasi') }}" class="active"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Donasi</h1><p>Pantau dana terkumpul dan verifikasi penyalurannya.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <section class="stats">
        <div class="stat"><p>Total Dana Terkumpul</p><h2>Rp{{ number_format($totalDana, 0, ',', '.') }}</h2><small>Dana yang tercatat</small></div>
        <div class="stat"><p>Total Dana Disalurkan</p><h2>Rp{{ number_format($danaDisalurkan, 0, ',', '.') }}</h2><small>Penyaluran terverifikasi</small></div>
        <div class="stat"><p>Menunggu Verifikasi</p><h2>Rp{{ number_format($danaMenunggu, 0, ',', '.') }}</h2><small>Catatan yang belum diverifikasi</small></div>
    </section>

    <section class="content">
        <div class="panel">
            <h3>Ringkasan Dana Donasi</h3>
            @php($persentase = min(($danaDisalurkan / 10000000) * 100, 100))
            <div class="progress-info"><span>Target penyaluran</span><strong>{{ number_format($persentase, 1, ',', '.') }}%</strong></div>
            <div class="progress"><div style="width:{{ $persentase }}%"></div></div>
            <div class="progress-info" style="margin-top:13px"><span>Dana disalurkan</span><strong>Rp{{ number_format($danaDisalurkan, 0, ',', '.') }}</strong></div>
            <div class="progress-info"><span>Target dana</span><strong>Rp10.000.000</strong></div>
            <div class="policy"><strong>Kebijakan Donasi ReWear</strong><br>5% dari uang tambahan, biaya pengiriman, dan biaya proteksi dialokasikan untuk donasi saat transaksi selesai. Dana baru dihitung tersalurkan setelah admin mencatat penerima dan bukti.</div>
        </div>
        <div class="panel">
            <h3>Informasi Penyaluran</h3>
            <p style="font-size:13px;color:#8995a2;line-height:1.8">Setiap penyaluran dana perlu dilengkapi informasi penerima, tanggal, nominal, dan bukti penyaluran agar dapat diperiksa oleh tim ReWear.</p>
            <div style="margin-top:18px;padding:15px;background:#f7f9fb;border-radius:10px">
                <p style="font-size:11px;color:#8995a2;margin-bottom:7px">Status pencatatan</p>
                <strong style="font-size:14px">{{ $danaMenunggu > 0 ? 'Dana menunggu bukti penyaluran' : 'Belum ada dana menunggu penyaluran' }}</strong>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-top">
            <h3>Riwayat Donasi</h3>
            <form method="GET" action="{{ route('admin.donasi') }}" style="display:flex;gap:9px;flex-wrap:wrap">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari penerima atau ID...">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                    <option value="Terverifikasi" @selected(request('status') === 'Terverifikasi')>Terverifikasi</option>
                    <option value="Dibatalkan" @selected(request('status') === 'Dibatalkan')>Dibatalkan</option>
                </select>
            </form>
        </div>
        @if (session('success'))
            <p style="margin-bottom:14px;color:#268454">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div style="margin-bottom:14px;color:#b42318">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID DONASI</th><th>PENERIMA</th><th>TANGGAL</th><th>NOMINAL</th><th>STATUS</th><th>AKSI</th></tr></thead>
                <tbody id="donationList">
                    @forelse ($donasi as $item)
                        <tr>
                            <td class="amount">DNS-{{ str_pad((string) $item->id_donasi, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $item->penerima ?: '-' }}</td>
                            <td>{{ $item->tanggal_donasi?->format('d M Y') ?: '-' }}</td>
                            <td>Rp{{ number_format((float) $item->jumlah_donasi, 0, ',', '.') }}</td>
                            <td><span class="status {{ $item->status_donasi === 'Terverifikasi' ? 'verified' : ($item->status_donasi === 'Dibatalkan' ? 'cancelled' : 'waiting') }}">{{ $item->status_donasi }}</span></td>
                            <td>
                                @if ($item->status_donasi === 'Terverifikasi')
                                    <span>{{ $item->penerima }}</span>
                                    <a href="{{ $item->bukti_donasi_url }}" target="_blank" rel="noopener">Lihat bukti</a>
                                @elseif ($item->status_donasi === 'Dibatalkan')
                                    <span>-</span>
                                @elseif ($item->transaksi?->status_transaksi === 'Selesai')
                                    <form method="POST" action="{{ route('admin.donasi.status', $item) }}" enctype="multipart/form-data" style="display:grid;gap:6px">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Terverifikasi">
                                        <input type="text" name="penerima" value="{{ old('penerima', $item->penerima) }}" placeholder="Nama penerima" required>
                                        <input type="file" name="bukti_donasi" accept=".jpg,.jpeg,.png,.pdf" required>
                                        <button class="action" type="submit">Catat Penyaluran</button>
                                    </form>
                                @else
                                    <span>Menunggu transaksi selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Riwayat donasi tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="empty" id="empty" style="display:none">Riwayat donasi tidak ditemukan.</div>
    </section>
</main>

</body>
</html>
