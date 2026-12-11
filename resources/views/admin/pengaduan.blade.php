
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengaduan - ReWear</title>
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
        .stat{background:white;padding:19px;border-radius:13px}
        .stat p{font-size:12px;color:#8995a2;margin-bottom:9px}
        .stat h2{font-size:24px}
        .panel{background:white;border-radius:14px;padding:22px}
        .panel-top{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}
        .panel-top h3{font-size:16px}
        .filters{display:flex;gap:10px;flex-wrap:wrap}
        input,select,textarea{padding:11px 13px;border:1px solid #e1e7ed;border-radius:8px;font:inherit;font-size:12px;outline:none;background:white}
        input:focus,select:focus,textarea:focus{border-color:#028EC5}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:980px}
        th{text-align:left;padding:13px 10px;color:#98a3ad;font-size:10px;border-bottom:1px solid #edf0f3}
        td{padding:15px 10px;border-bottom:1px solid #f0f2f4;font-size:12px}
        .id{font-weight:700;color:#028EC5}
        .category{background:#f0f5f8;padding:6px 9px;border-radius:20px;font-size:10px}
        .status{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700}
        .pending{background:#fff4e5;color:#bd7b20}
        .process{background:#eaf7fc;color:#028EC5}
        .done{background:#e9f7ef;color:#268454}
        .action{border:0;background:#eaf7fc;color:#028EC5;padding:8px 11px;border-radius:7px;cursor:pointer;font-size:11px;font-weight:700}
        .empty{text-align:center;padding:30px;color:#98a3ad;font-size:13px}
        .modal{display:none;position:fixed;inset:0;background:#18263580;z-index:20;align-items:center;justify-content:center;padding:15px}
        .modal.show{display:flex}
        .modal-box{background:white;width:100%;max-width:470px;padding:24px;border-radius:15px;max-height:90vh;overflow:auto}
        .modal-head{display:flex;justify-content:space-between;margin-bottom:20px}
        .modal-head h3{font-size:17px}
        .close{border:0;background:none;font-size:20px;cursor:pointer;color:#8995a2}
        .field{margin-bottom:15px}
        .field label{display:block;font-size:12px;font-weight:700;margin-bottom:7px}
        .field p{font-size:13px;color:#667583;line-height:1.6}
        .field select{width:100%}
        .save{width:100%;border:0;background:#028EC5;color:white;padding:12px;border-radius:8px;font-weight:700;cursor:pointer}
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
        <a href="{{ route('admin.pengaduan') }}" class="active"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ route('admin.donasi') }}"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Pengaduan</h1><p>Periksa dan tindak lanjuti laporan dari pengguna ReWear.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <section class="stats">
        <div class="stat"><p>Total Pengaduan</p><h2>{{ $totalPengaduan }}</h2></div>
        <div class="stat"><p>Menunggu Penanganan</p><h2>{{ $pengaduanMenunggu }}</h2></div>
        <div class="stat"><p>Selesai Ditangani</p><h2>{{ $pengaduanSelesai }}</h2></div>
    </section>

    <section class="panel">
        <div class="panel-top">
            <h3>Daftar Pengaduan</h3>
            <form class="filters" method="GET" action="{{ route('admin.pengaduan') }}">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari ID, judul, atau pengguna...">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                    <option value="Diproses" @selected(request('status') === 'Diproses')>Diproses</option>
                    <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
                </select>
                <button class="action" type="submit">Cari</button>
            </form>
        </div>
        @if (session('success'))
            <p role="status" style="margin-bottom:14px;color:#268454">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div role="alert" style="margin-bottom:14px;color:#b42318">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID LAPORAN</th><th>PENGGUNA</th><th>JUDUL &amp; DESKRIPSI</th><th>KATEGORI</th><th>TANGGAL</th><th>STATUS</th><th>AKSI</th></tr></thead>
                <tbody>
                    @forelse ($pengaduan as $laporan)
                        <tr>
                            <td class="id">RPT-{{ str_pad((string) $laporan->id_pengaduan, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $laporan->pengguna?->nama ?? '-' }}</td>
                            <td>
                                <strong>{{ $laporan->judul }}</strong>
                                <details style="margin-top:7px">
                                    <summary style="cursor:pointer;color:#028EC5">Baca deskripsi</summary>
                                    <p style="margin-top:7px;line-height:1.6">{{ $laporan->deskripsi }}</p>
                                </details>
                            </td>
                            <td><span class="category">{{ $laporan->kategori }}</span></td>
                            <td>{{ $laporan->created_at->format('d M Y H:i') }}</td>
                            <td><span class="status {{ $laporan->status_pengaduan === 'Selesai' ? 'done' : ($laporan->status_pengaduan === 'Diproses' ? 'process' : 'pending') }}">{{ $laporan->status_pengaduan }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.pengaduan.status', $laporan) }}" style="display:grid;gap:7px">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_pengaduan" aria-label="Status pengaduan {{ $laporan->id_pengaduan }}">
                                        @foreach (['Menunggu', 'Diproses', 'Selesai'] as $status)
                                            <option value="{{ $status }}" @selected($laporan->status_pengaduan === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button class="action" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Belum ada pengaduan yang tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:18px">{{ $pengaduan->links() }}</div>
    </section>
</main>

</body>
</html>
