
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi - ReWear</title>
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
        .summary{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px}
        .summary-card{background:white;padding:18px;border-radius:13px}
        .summary-card p{font-size:12px;color:#8995a2;margin-bottom:9px}
        .summary-card h2{font-size:23px}
        .panel{background:white;border-radius:14px;padding:22px}
        .panel-top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px;flex-wrap:wrap}
        .panel-top h3{font-size:16px}
        .filters{display:flex;gap:10px;flex-wrap:wrap}
        input,select{padding:11px 13px;border:1px solid #e1e7ed;border-radius:8px;font:inherit;font-size:12px;outline:none;background:white}
        input:focus,select:focus{border-color:#028EC5}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:750px}
        th{text-align:left;padding:13px 10px;color:#98a3ad;font-size:10px;border-bottom:1px solid #edf0f3}
        td{padding:15px 10px;border-bottom:1px solid #f0f2f4;font-size:12px}
        .id{font-weight:700;color:#028EC5}
        .status{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700;white-space:nowrap}
        .waiting{background:#fff4df;color:#b7791f}
        .approved{background:#eaf7fc;color:#028EC5}
        .processing{background:#fcecf5;color:#c02c83}
        .finished{background:#e9f7ef;color:#268454}
        .rejected{background:#fff0f3;color:#cf4162}
        .action{border:0;background:#eaf7fc;color:#028EC5;padding:8px 10px;border-radius:7px;cursor:pointer;font:inherit;font-size:11px;font-weight:700}
        .empty{text-align:center;padding:30px;color:#98a3ad;font-size:13px}
        .modal{display:none;position:fixed;inset:0;background:#18263580;z-index:20;align-items:center;justify-content:center;padding:15px}
        .modal.show{display:flex}
        .modal-box{background:white;width:100%;max-width:420px;padding:24px;border-radius:15px}
        .modal-head{display:flex;justify-content:space-between;margin-bottom:20px}
        .modal-head h3{font-size:17px}
        .close{border:0;background:none;font-size:20px;cursor:pointer;color:#8995a2}
        .field{margin-bottom:15px}
        .field label{display:block;font-size:12px;font-weight:700;margin-bottom:8px}
        .field select{width:100%}
        .save{width:100%;padding:12px;border:0;border-radius:8px;background:#028EC5;color:white;font-weight:700;cursor:pointer}
        @media(max-width:1000px){.summary{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:750px){.sidebar{width:65px;padding:22px 8px}.logo{font-size:0;padding:0 8px}.logo:before{content:'R';font-size:24px}.label{font-size:0}.nav a{justify-content:center;padding:13px 5px;font-size:0}.nav a i{font-size:17px}.bottom a{font-size:0;text-align:center}main{margin-left:65px;padding:22px 13px}.top h1{font-size:20px}.admin{font-size:0}.admin i{font-size:16px}.summary{gap:10px}.summary-card{padding:14px}.summary-card h2{font-size:20px}.panel{padding:15px}}
    </style>
</head>
<body>

<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="logo">Re<span>Wear.</span></a>
    <div class="label">MENU UTAMA</div>
    <nav class="nav">
        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="{{ route('admin.barang') }}"><i class="fa-solid fa-box"></i> Manajemen Barang</a>
        <a href="{{ route('admin.transaksi') }}" class="active"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="{{ route('admin.pengguna') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ route('admin.pengaduan') }}"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ route('admin.donasi') }}"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Transaksi</h1><p>Pantau dan kelola seluruh transaksi pengguna.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <section class="summary">
        <div class="summary-card"><p>Total Transaksi</p><h2>{{ $totalTransaksi }}</h2></div>
        <div class="summary-card"><p>Sedang Diproses</p><h2>{{ $transaksiDiproses }}</h2></div>
        <div class="summary-card"><p>Selesai</p><h2>{{ $transaksiSelesai }}</h2></div>
        <div class="summary-card"><p>Permintaan Tukar Tambah</p><h2>{{ $totalTransaksi }}</h2></div>
    </section>

    <section class="panel">
        <div class="panel-top">
            <h3>Daftar Transaksi</h3>
            <form class="filters" method="GET" action="{{ route('admin.transaksi') }}">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari ID atau pengguna...">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Diproses" @selected(request('status') === 'Diproses')>Diproses</option>
                    <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
                    <option value="Dibatalkan" @selected(request('status') === 'Dibatalkan')>Dibatalkan</option>
                </select>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>ID TRANSAKSI</th><th>PEMBELI</th><th>PENJUAL</th><th>TOTAL</th><th>STATUS</th><th>AKSI</th></tr>
                </thead>
                <tbody id="transactionList">
                    @forelse ($transaksi as $item)
                        <tr>
                            <td class="id">#RW-{{ str_pad((string) $item->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $item->pengajuan?->pengguna?->nama ?? '-' }}</td>
                            <td>{{ $item->pengajuan?->barangDiminta?->pengguna?->nama ?? '-' }}</td>
                            <td>Rp{{ number_format((float) $item->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                <span class="status {{ $item->status_transaksi === 'Selesai' ? 'finished' : ($item->status_transaksi === 'Dibatalkan' ? 'rejected' : 'processing') }}">{{ $item->status_transaksi }}</span>
                                <small style="display:block;margin-top:4px">Pembayaran: {{ $item->status_pembayaran }}</small>
                                @foreach ($item->pengiriman as $pengiriman)
                                    @if ($pengiriman->status_pengiriman === 'Perlu Tindakan' && ! $pengiriman->biteship_order_id)
                                        <form method="POST" action="{{ route('admin.pengiriman.retry', $pengiriman) }}" style="margin-top:6px">
                                            @csrf
                                            <button class="action" type="submit">Coba order {{ $pengiriman->arah_pengiriman === 'barang_diminta' ? 'barang diminta' : 'barang ditawarkan' }}</button>
                                        </form>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.transaksi.status', $item) }}" style="display:flex;gap:6px">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="max-width:130px">
                                        <option value="Diproses" @selected($item->status_transaksi === 'Diproses')>Diproses</option>
                                        <option value="Selesai" @selected($item->status_transaksi === 'Selesai')>Selesai</option>
                                        <option value="Dibatalkan" @selected($item->status_transaksi === 'Dibatalkan')>Dibatalkan</option>
                                    </select>
                                    <button class="action" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Transaksi tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="empty" id="empty" style="display:none">Transaksi tidak ditemukan.</div>
    </section>
</main>

<div class="modal" id="statusModal">
    <div class="modal-box">
        <div class="modal-head"><h3>Ubah Status Transaksi</h3><button class="close" onclick="closeModal()">&times;</button></div>
        <div class="field">
            <label>ID Transaksi</label>
            <input id="transactionId" readonly style="width:100%">
        </div>
        <div class="field">
            <label>Status Baru</label>
            <select id="newStatus">
                <option>Menunggu Persetujuan</option>
                <option>Disetujui</option>
                <option>Diproses</option>
                <option>Selesai</option>
                <option>Ditolak</option>
            </select>
        </div>
        <button class="save" onclick="saveStatus()">Simpan Perubahan</button>
    </div>
</div>

</body>
</html>
