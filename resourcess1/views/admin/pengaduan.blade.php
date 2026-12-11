
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengaduan - ReWear</title>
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
        table{width:100%;border-collapse:collapse;min-width:760px}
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
    <a href="{{ url('/admin') }}" class="logo">Re<span>Wear.</span></a>
    <div class="label">MENU UTAMA</div>
    <nav class="nav">
        <a href="{{ url('/admin') }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="{{ url('/admin/barang') }}"><i class="fa-solid fa-box"></i> Manajemen Barang</a>
        <a href="{{ url('/admin/transaksi') }}"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="{{ url('/admin/pengguna') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ url('/admin/pengaduan') }}" class="active"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ url('/admin/donasi') }}"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Pengaduan</h1><p>Periksa dan tindak lanjuti laporan dari pengguna ReWear.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <section class="stats">
        <div class="stat"><p>Total Pengaduan</p><h2 id="total">4</h2></div>
        <div class="stat"><p>Menunggu Penanganan</p><h2 id="pendingCount">2</h2></div>
        <div class="stat"><p>Selesai Ditangani</p><h2 id="doneCount">1</h2></div>
    </section>

    <section class="panel">
        <div class="panel-top">
            <h3>Daftar Pengaduan</h3>
            <div class="filters">
                <input type="search" id="search" placeholder="Cari ID atau pengguna...">
                <select id="filter">
                    <option value="">Semua Status</option>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID LAPORAN</th><th>PENGGUNA</th><th>KATEGORI</th><th>TANGGAL</th><th>STATUS</th><th>AKSI</th></tr></thead>
                <tbody id="reportList">
                    <tr data-id="RPT-001" data-user="Pengguna 01" data-category="Masalah Transaksi" data-date="02 Desember 2026" data-status="Menunggu" data-description="Pengguna melaporkan transaksi yang belum mendapatkan tanggapan dari pihak lain.">
                        <td class="id">RPT-001</td><td>Pengguna 01</td><td><span class="category">Masalah Transaksi</span></td><td>02 Des 2026</td><td><span class="status pending">Menunggu</span></td><td><button class="action" onclick="openReport(this)">Periksa</button></td>
                    </tr>
                    <tr data-id="RPT-002" data-user="Pengguna 02" data-category="Masalah Akun" data-date="03 Desember 2026" data-status="Diproses" data-description="Pengguna mengalami kendala saat memperbarui informasi profil akun.">
                        <td class="id">RPT-002</td><td>Pengguna 02</td><td><span class="category">Masalah Akun</span></td><td>03 Des 2026</td><td><span class="status process">Diproses</span></td><td><button class="action" onclick="openReport(this)">Periksa</button></td>
                    </tr>
                    <tr data-id="RPT-003" data-user="Pengguna 03" data-category="Barang" data-date="04 Desember 2026" data-status="Selesai" data-description="Pengguna melaporkan informasi barang yang tidak sesuai dengan kondisi yang ditampilkan.">
                        <td class="id">RPT-003</td><td>Pengguna 03</td><td><span class="category">Barang</span></td><td>04 Des 2026</td><td><span class="status done">Selesai</span></td><td><button class="action" onclick="openReport(this)">Periksa</button></td>
                    </tr>
                    <tr data-id="RPT-004" data-user="Pengguna 04" data-category="Pengguna Lain" data-date="05 Desember 2026" data-status="Menunggu" data-description="Pengguna menyampaikan laporan terkait aktivitas akun lain yang dianggap mengganggu transaksi.">
                        <td class="id">RPT-004</td><td>Pengguna 04</td><td><span class="category">Pengguna Lain</span></td><td>05 Des 2026</td><td><span class="status pending">Menunggu</span></td><td><button class="action" onclick="openReport(this)">Periksa</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="empty" id="empty" style="display:none">Pengaduan tidak ditemukan.</div>
    </section>
</main>

<div class="modal" id="reportModal">
    <div class="modal-box">
        <div class="modal-head"><h3>Detail Pengaduan</h3><button class="close" onclick="closeReport()">&times;</button></div>
        <div class="field"><label>ID Laporan</label><p id="reportId"></p></div>
        <div class="field"><label>Nama Pengguna</label><p id="reportUser"></p></div>
        <div class="field"><label>Kategori</label><p id="reportCategory"></p></div>
        <div class="field"><label>Tanggal Laporan</label><p id="reportDate"></p></div>
        <div class="field"><label>Deskripsi</label><p id="reportDescription"></p></div>
        <div class="field">
            <label>Ubah Status Penanganan</label>
            <select id="reportStatus">
                <option value="Menunggu">Menunggu</option>
                <option value="Diproses">Diproses</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>
        <button class="save" onclick="saveStatus()">Simpan Perubahan</button>
    </div>
</div>

<script>
    let selectedRow = null;

    function updateStats(){
        const rows = [...document.querySelectorAll('#reportList tr')];
        document.getElementById('total').textContent = rows.length;
        document.getElementById('pendingCount').textContent = rows.filter(r => r.dataset.status === 'Menunggu').length;
        document.getElementById('doneCount').textContent = rows.filter(r => r.dataset.status === 'Selesai').length;
    }

    function filterReports(){
        const keyword = document.getElementById('search').value.toLowerCase();
        const status = document.getElementById('filter').value;
        let visible = 0;

        document.querySelectorAll('#reportList tr').forEach(row => {
            const matches = (row.dataset.id.toLowerCase().includes(keyword) || row.dataset.user.toLowerCase().includes(keyword)) &&
                (!status || row.dataset.status === status);
            row.style.display = matches ? '' : 'none';
            if(matches) visible++;
        });

        document.getElementById('empty').style.display = visible ? 'none' : 'block';
    }

    function openReport(button){
        selectedRow = button.closest('tr');
        document.getElementById('reportId').textContent = selectedRow.dataset.id;
        document.getElementById('reportUser').textContent = selectedRow.dataset.user;
        document.getElementById('reportCategory').textContent = selectedRow.dataset.category;
        document.getElementById('reportDate').textContent = selectedRow.dataset.date;
        document.getElementById('reportDescription').textContent = selectedRow.dataset.description;
        document.getElementById('reportStatus').value = selectedRow.dataset.status;
        document.getElementById('reportModal').classList.add('show');
    }

    function saveStatus(){
        if(!selectedRow) return;
        const status = document.getElementById('reportStatus').value;
        selectedRow.dataset.status = status;

        const badge = selectedRow.querySelector('.status');
        badge.textContent = status;
        badge.className = 'status ' + (status === 'Menunggu' ? 'pending' : status === 'Diproses' ? 'process' : 'done');

        updateStats();
        filterReports();
        closeReport();
    }

    function closeReport(){
        document.getElementById('reportModal').classList.remove('show');
        selectedRow = null;
    }

    document.getElementById('search').addEventListener('input', filterReports);
    document.getElementById('filter').addEventListener('change', filterReports);
    updateStats();
</script>
</body>
</html>
