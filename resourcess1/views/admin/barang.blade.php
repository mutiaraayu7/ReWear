
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Barang - ReWear</title>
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
        .summary{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:22px}
        .summary-card{background:white;padding:19px;border-radius:13px}
        .summary-card p{font-size:12px;color:#8995a2;margin-bottom:9px}
        .summary-card h2{font-size:24px}
        .panel{background:white;border-radius:14px;padding:22px}
        .panel-top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px;flex-wrap:wrap}
        .panel-top h3{font-size:16px}
        .filters{display:flex;gap:10px;flex-wrap:wrap}
        input,select{padding:11px 13px;border:1px solid #e1e7ed;border-radius:8px;font:inherit;font-size:12px;outline:none;background:white}
        input:focus,select:focus{border-color:#028EC5}
        table{width:100%;border-collapse:collapse;min-width:700px}
        .table-wrap{overflow-x:auto}
        th{text-align:left;padding:13px 10px;color:#98a3ad;font-size:10px;border-bottom:1px solid #edf0f3}
        td{padding:14px 10px;border-bottom:1px solid #f0f2f4;font-size:12px}
        .item{display:flex;align-items:center;gap:11px;min-width:175px}
        .item img{width:48px;height:48px;object-fit:cover;border-radius:8px}
        .item strong{display:block;font-size:12px}
        .item small{display:block;color:#9aa5af;margin-top:4px}
        .pill{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700;background:#e9f7ef;color:#268454}
        .actions{display:flex;gap:7px}
        .actions button{width:30px;height:30px;border:0;border-radius:7px;cursor:pointer;background:#eaf7fc;color:#028EC5}
        .actions .delete{background:#fff0f3;color:#d63665}
        .empty{text-align:center;padding:30px;color:#98a3ad;font-size:13px}
        @media(max-width:750px){.sidebar{width:65px;padding:22px 8px}.logo{font-size:0;padding:0 8px}.logo:before{content:'R';font-size:24px}.label{font-size:0}.nav a{justify-content:center;padding:13px 5px;font-size:0}.nav a i{font-size:17px}.bottom a{font-size:0;text-align:center}main{margin-left:65px;padding:22px 13px}.summary{grid-template-columns:1fr}.top h1{font-size:20px}.admin{font-size:0}.admin i{font-size:16px}}
    </style>
</head>
<body>
<aside class="sidebar">
    <a href="{{ url('/admin') }}" class="logo">Re<span>Wear.</span></a>
    <div class="label">MENU UTAMA</div>
    <nav class="nav">
        <a href="{{ url('/admin') }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="{{ url('/admin/barang') }}" class="active"><i class="fa-solid fa-box"></i> Manajemen Barang</a>
        <a href="{{ url('/admin/transaksi') }}"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="{{ url('/admin/pengguna') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ url('/admin/pengaduan') }}"><i class="fa-solid fa-headset"></i> Pengaduan</a>
        <a href="{{ url('/admin/donasi') }}"><i class="fa-solid fa-hand-holding-heart"></i> Donasi</a>
    </nav>
    <div class="bottom"><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a></div>
</aside>

<main>
    <div class="top">
        <div><h1>Manajemen Barang</h1><p>Kelola dan pantau barang yang diunggah pengguna.</p></div>
        <div class="admin"><i class="fa-solid fa-user-shield"></i> Administrator</div>
    </div>

    <div class="summary">
        <div class="summary-card"><p>Total Barang</p><h2 id="total">0</h2></div>
        <div class="summary-card"><p>Barang Aktif</p><h2 id="active">0</h2></div>
        <div class="summary-card"><p>Barang Dihapus</p><h2 id="deleted">0</h2></div>
    </div>

    <section class="panel">
        <div class="panel-top">
            <h3>Daftar Barang</h3>
            <div class="filters">
                <input type="search" id="search" placeholder="Cari nama barang...">
                <select id="category">
                    <option value="">Semua Kategori</option>
                    <option>Pakaian</option>
                    <option>Sepatu</option>
                    <option>Tas</option>
                    <option>Aksesori</option>
                </select>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>BARANG</th><th>PEMILIK</th><th>KATEGORI</th><th>HARGA</th><th>STATUS</th><th>AKSI</th></tr>
                </thead>
                <tbody id="productList">
                    <tr data-name="jaket denim" data-category="Pakaian">
                        <td><div class="item"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=150" alt="Jaket denim"><div><strong>Jaket Denim</strong><small>Kondisi sangat baik</small></div></div></td>
                        <td>Pengguna 01</td><td>Pakaian</td><td>Rp185.000</td><td><span class="pill">Aktif</span></td>
                        <td><div class="actions"><button onclick="viewItem('Jaket Denim')" title="Lihat"><i class="fa-solid fa-eye"></i></button><button class="delete" onclick="removeItem(this)" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td>
                    </tr>
                    <tr data-name="sneakers putih" data-category="Sepatu">
                        <td><div class="item"><img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=150" alt="Sneakers"><div><strong>Sneakers Putih</strong><small>Kondisi baik</small></div></div></td>
                        <td>Pengguna 02</td><td>Sepatu</td><td>Rp250.000</td><td><span class="pill">Aktif</span></td>
                        <td><div class="actions"><button onclick="viewItem('Sneakers Putih')" title="Lihat"><i class="fa-solid fa-eye"></i></button><button class="delete" onclick="removeItem(this)" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td>
                    </tr>
                    <tr data-name="tas selempang" data-category="Tas">
                        <td><div class="item"><img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=150" alt="Tas selempang"><div><strong>Tas Selempang</strong><small>Kondisi sangat baik</small></div></div></td>
                        <td>Pengguna 03</td><td>Tas</td><td>Rp120.000</td><td><span class="pill">Aktif</span></td>
                        <td><div class="actions"><button onclick="viewItem('Tas Selempang')" title="Lihat"><i class="fa-solid fa-eye"></i></button><button class="delete" onclick="removeItem(this)" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div id="empty" class="empty" style="display:none">Barang tidak ditemukan.</div>
    </section>
</main>

<script>
    const list = document.getElementById('productList');
    let deletedCount = 0;

    function updateStats(){
        const rows = [...list.querySelectorAll('tr')];
        document.getElementById('total').textContent = rows.length;
        document.getElementById('active').textContent = rows.length;
        document.getElementById('deleted').textContent = deletedCount;
        document.getElementById('empty').style.display = rows.length ? 'none' : 'block';
    }

    function filterItems(){
        const keyword = document.getElementById('search').value.toLowerCase();
        const category = document.getElementById('category').value;
        let visible = 0;

        list.querySelectorAll('tr').forEach(row => {
            const match = row.dataset.name.includes(keyword) &&
                (!category || row.dataset.category === category);
            row.style.display = match ? '' : 'none';
            if(match) visible++;
        });

        document.getElementById('empty').style.display = visible ? 'none' : 'block';
    }

    function viewItem(name){
        alert('Detail barang: ' + name);
    }

    function removeItem(button){
        if(confirm('Apakah kamu yakin ingin menghapus barang ini?')){
            button.closest('tr').remove();
            deletedCount++;
            updateStats();
            filterItems();
        }
    }

    document.getElementById('search').addEventListener('input', filterItems);
    document.getElementById('category').addEventListener('change', filterItems);
    updateStats();
</script>
</body>
</html>
