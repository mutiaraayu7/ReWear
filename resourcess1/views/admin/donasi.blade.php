
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Donasi - ReWear</title>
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
        .action{border:0;background:#eaf7fc;color:#028EC5;padding:8px 10px;border-radius:7px;cursor:pointer;font-size:11px;font-weight:700}
        .empty{text-align:center;padding:25px;color:#98a3ad;font-size:13px}
        @media(max-width:850px){.content{grid-template-columns:1fr}}
        @media(max-width:750px){.sidebar{width:65px;padding:22px 8px}.logo{font-size:0;padding:0 8px}.logo:before{content:'R';font-size:24px}.label{font-size:0}.nav a{justify-content:center;padding:13px 5px;font-size:0}.nav a i{font-size:17px}.bottom a{font-size:0;text-align:center}main{margin-left:65px;padding:22px 13px}.top h1{font-size:20px}.admin{font-size:0}.admin i{font-size:16px}.stats{grid-template-columns:1fr;gap:10px}.panel{padding:15px}}
    </style>
</head>
<body>
<aside class="sidebar">
    <a href="{{ url('/admin') }}" class="logo">Re<span>Wear.</span></a>
    <div class="label">MENU UTAMA</div>
    <nav class="nav">
        <a href="{{ url('/admin') }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="{{ url('/admin/barang') }}"><i class="fa-solid fa-box"></i> Manajemen Barang</a>
        <a href="{{ url('/admin/transaksi') }}"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="{{ url('/admin/pengguna') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ url('/admin/pengaduan') }}"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ url('/admin/donasi') }}" class="active"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Donasi</h1><p>Pantau alokasi dana dan catatan penyaluran donasi ReWear.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <section class="stats">
        <div class="stat"><p>Total Dana Terkumpul</p><h2 id="totalFunds">Rp0</h2><small>Dana yang tercatat</small></div>
        <div class="stat"><p>Total Dana Disalurkan</p><h2 id="distributed">Rp0</h2><small>Penyaluran terverifikasi</small></div>
        <div class="stat"><p>Menunggu Verifikasi</p><h2 id="waiting">Rp0</h2><small>Catatan yang belum diverifikasi</small></div>
    </section>

    <section class="content">
        <div class="panel">
            <h3>Ringkasan Dana Donasi</h3>
            <div class="progress-info"><span>Target penyaluran</span><strong id="progressText">0%</strong></div>
            <div class="progress"><div id="progressBar"></div></div>
            <div class="progress-info" style="margin-top:13px"><span>Dana disalurkan</span><strong id="distributedText">Rp0</strong></div>
            <div class="progress-info"><span>Target dana</span><strong>Rp10.000.000</strong></div>
            <div class="policy"><strong>Kebijakan Donasi ReWear</strong><br>5% dari setiap pembelian yang memenuhi ketentuan dialokasikan untuk program donasi. Dana dan penyalurannya perlu dicatat secara transparan.</div>
        </div>
        <div class="panel">
            <h3>Informasi Penyaluran</h3>
            <p style="font-size:13px;color:#8995a2;line-height:1.8">Setiap penyaluran dana perlu dilengkapi informasi penerima, tanggal, nominal, dan bukti penyaluran agar dapat diperiksa oleh tim ReWear.</p>
            <div style="margin-top:18px;padding:15px;background:#f7f9fb;border-radius:10px">
                <p style="font-size:11px;color:#8995a2;margin-bottom:7px">Status pencatatan</p>
                <strong style="font-size:14px">Menunggu data transaksi</strong>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-top">
            <h3>Riwayat Donasi</h3>
            <div style="display:flex;gap:9px;flex-wrap:wrap">
                <input type="search" id="search" placeholder="Cari penerima atau ID...">
                <select id="filter">
                    <option value="">Semua Status</option>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Terverifikasi">Terverifikasi</option>
                </select>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID DONASI</th><th>PENERIMA</th><th>TANGGAL</th><th>NOMINAL</th><th>STATUS</th><th>AKSI</th></tr></thead>
                <tbody id="donationList">
                    <tr data-id="DNS-001" data-recipient="Program Pendidikan" data-date="01 Desember 2026" data-amount="250000" data-status="Menunggu">
                        <td class="amount">DNS-001</td><td>Program Pendidikan</td><td>01 Des 2026</td><td>Rp250.000</td><td><span class="status waiting">Menunggu</span></td><td><button class="action" onclick="verifyDonation(this)">Verifikasi</button></td>
                    </tr>
                    <tr data-id="DNS-002" data-recipient="Bantuan Sosial" data-date="03 Desember 2026" data-amount="150000" data-status="Terverifikasi">
                        <td class="amount">DNS-002</td><td>Bantuan Sosial</td><td>03 Des 2026</td><td>Rp150.000</td><td><span class="status verified">Terverifikasi</span></td><td><button class="action" onclick="showDonation(this)">Detail</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="empty" id="empty" style="display:none">Riwayat donasi tidak ditemukan.</div>
    </section>
</main>

<script>
    function formatRupiah(value){
        return 'Rp' + Number(value).toLocaleString('id-ID');
    }

    function updateSummary(){
        const rows = [...document.querySelectorAll('#donationList tr')];
        const total = rows.reduce((sum,row) => sum + Number(row.dataset.amount),0);
        const distributed = rows.filter(row => row.dataset.status === 'Terverifikasi')
            .reduce((sum,row) => sum + Number(row.dataset.amount),0);
        const waiting = total - distributed;
        const percentage = Math.min((distributed / 10000000) * 100,100);

        document.getElementById('totalFunds').textContent = formatRupiah(total);
        document.getElementById('distributed').textContent = formatRupiah(distributed);
        document.getElementById('waiting').textContent = formatRupiah(waiting);
        document.getElementById('distributedText').textContent = formatRupiah(distributed);
        document.getElementById('progressText').textContent = percentage.toFixed(1) + '%';
        document.getElementById('progressBar').style.width = percentage + '%';
    }

    function filterDonations(){
        const keyword = document.getElementById('search').value.toLowerCase();
        const status = document.getElementById('filter').value;
        let visible = 0;

        document.querySelectorAll('#donationList tr').forEach(row => {
            const matches = (row.dataset.id.toLowerCase().includes(keyword) || row.dataset.recipient.toLowerCase().includes(keyword)) &&
                (!status || row.dataset.status === status);
            row.style.display = matches ? '' : 'none';
            if(matches) visible++;
        });

        document.getElementById('empty').style.display = visible ? 'none' : 'block';
    }

    function verifyDonation(button){
        const row = button.closest('tr');
        if(row.dataset.status === 'Terverifikasi'){
            showDonation(button);
            return;
        }

        if(!confirm('Verifikasi pencatatan donasi ini?')) return;

        row.dataset.status = 'Terverifikasi';
        row.querySelector('.status').textContent = 'Terverifikasi';
        row.querySelector('.status').className = 'status verified';
        button.textContent = 'Detail';
        button.setAttribute('onclick','showDonation(this)');

        updateSummary();
        filterDonations();
    }

    function showDonation(button){
        const row = button.closest('tr');
        alert(
            'ID Donasi: ' + row.dataset.id +
            '\nPenerima: ' + row.dataset.recipient +
            '\nTanggal: ' + row.dataset.date +
            '\nNominal: ' + formatRupiah(row.dataset.amount) +
            '\nStatus: ' + row.dataset.status
        );
    }

    document.getElementById('search').addEventListener('input',filterDonations);
    document.getElementById('filter').addEventListener('change',filterDonations);
    updateSummary();
</script>
</body>
</html>
