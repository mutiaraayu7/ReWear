
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - ReWear</title>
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
        .panel-top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px;flex-wrap:wrap}
        .panel-top h3{font-size:16px}
        .filters{display:flex;gap:10px;flex-wrap:wrap}
        input,select{padding:11px 13px;border:1px solid #e1e7ed;border-radius:8px;font:inherit;font-size:12px;outline:none;background:white}
        input:focus,select:focus{border-color:#028EC5}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:750px}
        th{text-align:left;padding:13px 10px;color:#98a3ad;font-size:10px;border-bottom:1px solid #edf0f3}
        td{padding:15px 10px;border-bottom:1px solid #f0f2f4;font-size:12px}
        .user{display:flex;align-items:center;gap:10px}
        .avatar{width:37px;height:37px;border-radius:50%;background:#eaf7fc;color:#028EC5;display:grid;place-items:center}
        .user strong{display:block;font-size:12px}
        .user small{display:block;color:#98a3ad;margin-top:3px}
        .pill{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700}
        .active-status{background:#e9f7ef;color:#268454}
        .inactive-status{background:#fff0f3;color:#cf4162}
        .actions{display:flex;gap:7px}
        .actions button{border:0;border-radius:7px;padding:8px 10px;cursor:pointer;font-size:11px;font-weight:700}
        .detail{background:#eaf7fc;color:#028EC5}
        .toggle{background:#fff0f3;color:#cf4162}
        .toggle.activate{background:#e9f7ef;color:#268454}
        .empty{text-align:center;padding:30px;color:#98a3ad;font-size:13px}
        .modal{display:none;position:fixed;inset:0;background:#18263580;z-index:20;align-items:center;justify-content:center;padding:15px}
        .modal.show{display:flex}
        .modal-box{background:white;width:100%;max-width:400px;padding:24px;border-radius:15px}
        .modal-head{display:flex;justify-content:space-between;margin-bottom:20px}
        .modal-head h3{font-size:17px}
        .close{border:0;background:none;font-size:20px;cursor:pointer;color:#8995a2}
        .detail-row{padding:12px 0;border-bottom:1px solid #edf0f3;font-size:13px;display:flex;justify-content:space-between;gap:10px}
        .detail-row span:first-child{color:#8995a2}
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
        <a href="{{ url('/admin/pengguna') }}" class="active"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ url('/admin/pengaduan') }}"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ url('/admin/donasi') }}"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Pengguna</h1><p>Kelola informasi dan status akun pengguna ReWear.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <section class="stats">
        <div class="stat"><p>Total Pengguna</p><h2 id="total">4</h2></div>
        <div class="stat"><p>Akun Aktif</p><h2 id="active">3</h2></div>
        <div class="stat"><p>Akun Nonaktif</p><h2 id="inactive">1</h2></div>
    </section>

    <section class="panel">
        <div class="panel-top">
            <h3>Daftar Pengguna</h3>
            <div class="filters">
                <input type="search" id="search" placeholder="Cari nama atau email...">
                <select id="filter">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>PENGGUNA</th><th>EMAIL</th><th>TANGGAL BERGABUNG</th><th>STATUS</th><th>AKSI</th></tr>
                </thead>
                <tbody id="userList">
                    <tr data-name="pengguna 01" data-email="pengguna01@email.com" data-status="Aktif">
                        <td><div class="user"><div class="avatar"><i class="fa-solid fa-user"></i></div><strong>Pengguna 01</strong></div></td>
                        <td>pengguna01@email.com</td><td>12 November 2026</td>
                        <td><span class="pill active-status">Aktif</span></td>
                        <td><div class="actions"><button class="detail" onclick="showDetail(this)">Detail</button><button class="toggle" onclick="toggleStatus(this)">Nonaktifkan</button></div></td>
                    </tr>
                    <tr data-name="pengguna 02" data-email="pengguna02@email.com" data-status="Aktif">
                        <td><div class="user"><div class="avatar"><i class="fa-solid fa-user"></i></div><strong>Pengguna 02</strong></div></td>
                        <td>pengguna02@email.com</td><td>15 November 2026</td>
                        <td><span class="pill active-status">Aktif</span></td>
                        <td><div class="actions"><button class="detail" onclick="showDetail(this)">Detail</button><button class="toggle" onclick="toggleStatus(this)">Nonaktifkan</button></div></td>
                    </tr>
                    <tr data-name="pengguna 03" data-email="pengguna03@email.com" data-status="Nonaktif">
                        <td><div class="user"><div class="avatar"><i class="fa-solid fa-user"></i></div><strong>Pengguna 03</strong></div></td>
                        <td>pengguna03@email.com</td><td>20 November 2026</td>
                        <td><span class="pill inactive-status">Nonaktif</span></td>
                        <td><div class="actions"><button class="detail" onclick="showDetail(this)">Detail</button><button class="toggle activate" onclick="toggleStatus(this)">Aktifkan</button></div></td>
                    </tr>
                    <tr data-name="pengguna 04" data-email="pengguna04@email.com" data-status="Aktif">
                        <td><div class="user"><div class="avatar"><i class="fa-solid fa-user"></i></div><strong>Pengguna 04</strong></div></td>
                        <td>pengguna04@email.com</td><td>25 November 2026</td>
                        <td><span class="pill active-status">Aktif</span></td>
                        <td><div class="actions"><button class="detail" onclick="showDetail(this)">Detail</button><button class="toggle" onclick="toggleStatus(this)">Nonaktifkan</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="empty" id="empty" style="display:none">Pengguna tidak ditemukan.</div>
    </section>
</main>

<div class="modal" id="detailModal">
    <div class="modal-box">
        <div class="modal-head"><h3>Detail Pengguna</h3><button class="close" onclick="closeDetail()">&times;</button></div>
        <div class="detail-row"><span>Nama</span><strong id="detailName"></strong></div>
        <div class="detail-row"><span>Email</span><strong id="detailEmail"></strong></div>
        <div class="detail-row"><span>Bergabung</span><strong id="detailDate"></strong></div>
        <div class="detail-row"><span>Status Akun</span><strong id="detailStatus"></strong></div>
    </div>
</div>

<script>
    function updateStats(){
        const rows = [...document.querySelectorAll('#userList tr')];
        document.getElementById('total').textContent = rows.length;
        document.getElementById('active').textContent = rows.filter(r => r.dataset.status === 'Aktif').length;
        document.getElementById('inactive').textContent = rows.filter(r => r.dataset.status === 'Nonaktif').length;
    }

    function filterUsers(){
        const keyword = document.getElementById('search').value.toLowerCase();
        const status = document.getElementById('filter').value;
        let visible = 0;

        document.querySelectorAll('#userList tr').forEach(row => {
            const matches = (row.dataset.name.includes(keyword) || row.dataset.email.includes(keyword)) &&
                (!status || row.dataset.status === status);
            row.style.display = matches ? '' : 'none';
            if(matches) visible++;
        });

        document.getElementById('empty').style.display = visible ? 'none' : 'block';
    }

    function toggleStatus(button){
        const row = button.closest('tr');
        const next = row.dataset.status === 'Aktif' ? 'Nonaktif' : 'Aktif';

        if(!confirm(`Ubah status akun menjadi ${next}?`)) return;

        row.dataset.status = next;
        const badge = row.querySelector('.pill');
        badge.textContent = next;
        badge.className = 'pill ' + (next === 'Aktif' ? 'active-status' : 'inactive-status');
        button.textContent = next === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan';
        button.className = 'toggle' + (next === 'Aktif' ? '' : ' activate');

        updateStats();
        filterUsers();
    }

    function showDetail(button){
        const row = button.closest('tr');
        document.getElementById('detailName').textContent = row.dataset.name;
        document.getElementById('detailEmail').textContent = row.dataset.email;
        document.getElementById('detailDate').textContent = row.cells[2].textContent;
        document.getElementById('detailStatus').textContent = row.dataset.status;
        document.getElementById('detailModal').classList.add('show');
    }

    function closeDetail(){
        document.getElementById('detailModal').classList.remove('show');
    }

    document.getElementById('search').addEventListener('input', filterUsers);
    document.getElementById('filter').addEventListener('change', filterUsers);
    updateStats();
</script>
</body>
</html>
