
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alamat Pengiriman - ReWear</title>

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
            background: #f6fafc;
            color: #263238;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            min-height: 75px;
            background: white;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .logo {
            color: #028EC5;
            font-size: 25px;
            font-weight: 800;
        }

        .logo span {
            color: #D63694;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-links a {
            color: #68777e;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #028EC5;
        }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 42px auto 70px;
        }

        .heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 27px;
        }

        .heading h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .heading p {
            color: #89959a;
            font-size: 13px;
        }

        .primary-btn {
            border: none;
            background: #028EC5;
            color: white;
            padding: 13px 18px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .primary-btn:hover {
            background: #0276a5;
        }

        .primary-btn i {
            margin-right: 7px;
        }

        .address-summary {
            background: linear-gradient(120deg, #028EC5, #39acd3);
            color: white;
            border-radius: 17px;
            padding: 25px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .address-summary h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .address-summary p {
            color: #e8f8ff;
            font-size: 12px;
            line-height: 1.7;
        }

        .summary-icon {
            font-size: 48px;
            opacity: .85;
            padding: 10px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 18px;
        }

        .section-heading span {
            font-size: 11px;
            color: #89959a;
        }

        .address-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .address-card {
            background: white;
            border: 1px solid #e9eff2;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(0,0,0,.035);
            position: relative;
        }

        .address-card.main-address {
            border: 1.5px solid #028EC5;
        }

        .address-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
        }

        .address-label {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .address-label i {
            color: #028EC5;
            font-size: 15px;
        }

        .address-label h3 {
            font-size: 14px;
        }

        .main-badge {
            background: #e8f7fc;
            color: #028EC5;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .address-person {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .address-phone {
            color: #89959a;
            font-size: 11px;
            margin-bottom: 12px;
        }

        .address-detail {
            color: #66757b;
            font-size: 12px;
            line-height: 1.8;
            min-height: 65px;
        }

        .address-actions {
            display: flex;
            gap: 14px;
            border-top: 1px solid #edf0f2;
            padding-top: 15px;
            margin-top: 17px;
        }

        .address-actions button {
            border: none;
            background: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .edit-btn {
            color: #028EC5;
        }

        .delete-btn {
            color: #D63694;
        }

        .set-main-btn {
            color: #68777e;
        }

        .empty-state {
            display: none;
            background: white;
            border-radius: 15px;
            padding: 55px 20px;
            text-align: center;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 38px;
            color: #b9cbd2;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #89959a;
            font-size: 12px;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(25, 43, 52, .5);
            z-index: 10;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 17px;
            padding: 27px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .modal-header h2 {
            font-size: 19px;
        }

        .close-btn {
            border: none;
            background: none;
            color: #89959a;
            font-size: 20px;
            cursor: pointer;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 11px;
            font-weight: 700;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            border: 1px solid #e2e9ec;
            border-radius: 8px;
            padding: 11px 12px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            background: white;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #028EC5;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .main-checkbox {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            color: #66757b;
            margin-top: 17px;
        }

        .main-checkbox input {
            accent-color: #028EC5;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 23px;
        }

        .cancel-btn {
            background: #f0f4f6;
            color: #66757b;
            border: none;
            padding: 12px 17px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9aa5aa;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .navbar {
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .address-list {
                grid-template-columns: 1fr;
            }

            .container {
                width: 92%;
                margin-top: 28px;
            }
        }

        @media(max-width: 520px) {
            .heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .address-summary {
                padding: 22px;
            }

            .summary-icon {
                display: none;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ url('/') }}" class="logo">Re<span>Wear</span></a>

    <div class="nav-links">
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('catalog') }}">Katalog</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('transaksi') }}">Transaksi</a>
        <a href="{{ route('wishlist') }}">Wishlist</a>
        <a href="{{ route('profile') }}">Profil</a>
        <a href="{{ route('donasi') }}">Donasi</a>
        <a href="{{ route('chat') }}">Pesan</a>
        <a href="{{ route('notifikasi') }}">Notifikasi</a>
    </div>
</nav>

<main class="container">

    <div class="heading">
        <div>
            <h1>Alamat Pengiriman</h1>
            <p>Atur alamat untuk mempermudah proses pengiriman barang.</p>
        </div>

        <button class="primary-btn" id="addAddress">
            <i class="fa-solid fa-plus"></i> Tambah Alamat
        </button>
    </div>

    <section class="address-summary">
        <div>
            <h2>Kelola Alamat Kamu</h2>
            <p>Simpan alamat tujuan agar proses transaksi dan pengiriman ReWear menjadi lebih mudah.</p>
        </div>

        <div class="summary-icon">
            <i class="fa-solid fa-location-dot"></i>
        </div>
    </section>

    <div class="section-heading">
        <h2>Daftar Alamat</h2>
        <span id="addressCount">1 alamat tersimpan</span>
    </div>

    <section class="address-list" id="addressList">

        <div class="empty-state" id="emptyState">
            <i class="fa-solid fa-map-location-dot"></i>
            <h3>Belum Ada Alamat</h3>
            <p>Tambahkan alamat pengiriman untuk mempermudah transaksi.</p>
        </div>

    </section>

</main>

<div class="modal" id="addressModal">
    <div class="modal-content">

        <div class="modal-header">
            <h2 id="modalTitle">Tambah Alamat Baru</h2>
            <button class="close-btn" id="closeModal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="addressForm">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Penerima</label>
                    <input type="text" id="recipient" required placeholder="Nama lengkap">
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="tel" id="phone" required placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label>Label Alamat</label>
                    <select id="label" required>
                        <option value="">Pilih label</option>
                        <option value="Rumah">Rumah</option>
                        <option value="Kantor">Kantor</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Provinsi</label>
                    <input type="text" id="province" required placeholder="Nama provinsi">
                </div>

                <div class="form-group">
                    <label>Kota / Kabupaten</label>
                    <input type="text" id="city" required placeholder="Nama kota">
                </div>

                <div class="form-group">
                    <label>Kecamatan</label>
                    <input type="text" id="district" required placeholder="Nama kecamatan">
                </div>

                <div class="form-group">
                    <label>Kode Pos</label>
                    <input type="text" id="postal" required maxlength="5" inputmode="numeric" placeholder="Kode pos">
                </div>

                <div class="form-group full">
                    <label>Alamat Lengkap</label>
                    <textarea id="detail" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, dan patokan"></textarea>
                </div>

            </div>

            <label class="main-checkbox">
                <input type="checkbox" id="isMain">
                Jadikan alamat utama
            </label>

            <div class="form-actions">
                <button type="button" class="cancel-btn" id="cancelModal">Batal</button>
                <button type="submit" class="primary-btn">Simpan Alamat</button>
            </div>

        </form>
    </div>
</div>

<footer class="footer">
    © 2026 ReWear. Give Your Items a New Life.
</footer>

<script>
    const addressList = document.getElementById('addressList');
    const modal = document.getElementById('addressModal');
    const form = document.getElementById('addressForm');
    const emptyState = document.getElementById('emptyState');

    let addresses = [];
    let editingId = null;

    function openModal() {
        modal.classList.add('show');
    }

    function closeModal() {
        modal.classList.remove('show');
        form.reset();
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Tambah Alamat Baru';
    }

    function renderAddresses() {
        addressList.querySelectorAll('.address-card').forEach(card => card.remove());

        document.getElementById('addressCount').textContent =
            addresses.length + ' alamat tersimpan';

        emptyState.style.display = addresses.length === 0 ? 'block' : 'none';

        addresses.forEach(address => {
            const card = document.createElement('article');
            card.className = 'address-card' + (address.main ? ' main-address' : '');

            const top = document.createElement('div');
            top.className = 'address-top';

            const label = document.createElement('div');
            label.className = 'address-label';

            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-location-dot';

            const labelTitle = document.createElement('h3');
            labelTitle.textContent = address.label;

            label.append(icon, labelTitle);
            top.appendChild(label);

            if (address.main) {
                const badge = document.createElement('span');
                badge.className = 'main-badge';
                badge.textContent = 'ALAMAT UTAMA';
                top.appendChild(badge);
            }

            const person = document.createElement('p');
            person.className = 'address-person';
            person.textContent = address.recipient;

            const phone = document.createElement('p');
            phone.className = 'address-phone';
            phone.textContent = address.phone;

            const detail = document.createElement('p');
            detail.className = 'address-detail';
            detail.textContent = [
                address.detail,
                address.district,
                address.city,
                address.province,
                address.postal
            ].join(', ');

            const actions = document.createElement('div');
            actions.className = 'address-actions';

            const edit = document.createElement('button');
            edit.className = 'edit-btn';
            edit.innerHTML = '<i class="fa-solid fa-pen"></i> Edit';
            edit.addEventListener('click', () => editAddress(address.id));

            const remove = document.createElement('button');
            remove.className = 'delete-btn';
            remove.innerHTML = '<i class="fa-solid fa-trash"></i> Hapus';
            remove.addEventListener('click', () => deleteAddress(address.id));

            actions.append(edit, remove);

            if (!address.main) {
                const setMain = document.createElement('button');
                setMain.className = 'set-main-btn';
                setMain.textContent = 'Jadikan Utama';
                setMain.addEventListener('click', () => setMainAddress(address.id));
                actions.appendChild(setMain);
            }

            card.append(top, person, phone, detail, actions);
            addressList.appendChild(card);
        });
    }

    function editAddress(id) {
        const address = addresses.find(item => item.id === id);
        if (!address) return;

        editingId = id;

        document.getElementById('recipient').value = address.recipient;
        document.getElementById('phone').value = address.phone;
        document.getElementById('label').value = address.label;
        document.getElementById('province').value = address.province;
        document.getElementById('city').value = address.city;
        document.getElementById('district').value = address.district;
        document.getElementById('postal').value = address.postal;
        document.getElementById('detail').value = address.detail;
        document.getElementById('isMain').checked = address.main;

        document.getElementById('modalTitle').textContent = 'Edit Alamat';
        openModal();
    }

    function deleteAddress(id) {
        if (!confirm('Yakin ingin menghapus alamat ini?')) return;

        addresses = addresses.filter(item => item.id !== id);

        if (addresses.length && !addresses.some(item => item.main)) {
            addresses[0].main = true;
        }

        renderAddresses();
    }

    function setMainAddress(id) {
        addresses = addresses.map(item => ({
            ...item,
            main: item.id === id
        }));

        renderAddresses();
    }

    document.getElementById('addAddress').addEventListener('click', () => {
        form.reset();
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Tambah Alamat Baru';
        openModal();
    });

    document.getElementById('closeModal').addEventListener('click', closeModal);
    document.getElementById('cancelModal').addEventListener('click', closeModal);

    modal.addEventListener('click', event => {
        if (event.target === modal) closeModal();
    });

    form.addEventListener('submit', event => {
        event.preventDefault();

        const address = {
            id: editingId || Date.now(),
            recipient: document.getElementById('recipient').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            label: document.getElementById('label').value,
            province: document.getElementById('province').value.trim(),
            city: document.getElementById('city').value.trim(),
            district: document.getElementById('district').value.trim(),
            postal: document.getElementById('postal').value.trim(),
            detail: document.getElementById('detail').value.trim(),
            main: document.getElementById('isMain').checked
        };

        if (!/^\d{5}$/.test(address.postal)) {
            alert('Kode pos harus terdiri dari 5 angka.');
            return;
        }

        if (address.main) {
            addresses.forEach(item => item.main = false);
        }

        if (editingId) {
            addresses = addresses.map(item => item.id === editingId ? address : item);
        } else {
            if (addresses.length === 0) address.main = true;
            addresses.push(address);
        }

        renderAddresses();
        closeModal();
    });

    renderAddresses();
</script>

</body>
</html>
