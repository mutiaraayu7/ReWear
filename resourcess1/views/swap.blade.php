
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Swap - ReWear</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f6fafc;
            color: #263238;
        }

        a { text-decoration: none; color: inherit; }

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

        .logo span { color: #D63694; }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .nav-links a {
            color: #68777e;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active { color: #028EC5; }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 40px auto 70px;
        }

        .page-heading { margin-bottom: 25px; }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #89959a;
            font-size: 13px;
        }

        .intro {
            background: linear-gradient(120deg, #028EC5, #39acd3);
            color: white;
            border-radius: 16px;
            padding: 25px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 27px;
        }

        .intro h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .intro p {
            color: #e8f8ff;
            font-size: 12px;
            line-height: 1.7;
        }

        .intro-icon {
            font-size: 45px;
            opacity: .85;
        }

        .swap-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 22px;
            align-items: start;
        }

        .main-panel,
        .summary-panel {
            background: white;
            border: 1px solid #edf1f3;
            border-radius: 15px;
            padding: 24px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .section-desc {
            color: #89959a;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .item-box {
            border: 1px solid #e6edef;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .item-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .item-number {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #e8f7fc;
            color: #028EC5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
        }

        .item-heading h3 { font-size: 13px; }

        .item-heading p {
            font-size: 10px;
            color: #89959a;
            margin-top: 3px;
        }

        .form-group { margin-bottom: 14px; }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #e2e9ec;
            border-radius: 8px;
            padding: 11px 12px;
            font-family: inherit;
            font-size: 11px;
            outline: none;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #028EC5;
        }

        .form-group textarea {
            min-height: 90px;
            resize: vertical;
        }

        .image-upload {
            border: 1.5px dashed #cbdde4;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            background: #fbfdfe;
        }

        .image-upload i {
            font-size: 23px;
            color: #028EC5;
            margin-bottom: 8px;
        }

        .image-upload p {
            font-size: 11px;
            color: #68777e;
        }

        .image-upload span {
            display: block;
            color: #9aa5aa;
            font-size: 10px;
            margin-top: 5px;
        }

        .image-upload input { display: none; }

        .preview-image {
            display: none;
            max-width: 100%;
            max-height: 170px;
            object-fit: contain;
            border-radius: 8px;
            margin: 12px auto 0;
        }

        .swap-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 5px 0 20px;
            color: #028EC5;
            font-size: 12px;
            font-weight: 800;
        }

        .swap-divider::before,
        .swap-divider::after {
            content: "";
            height: 1px;
            background: #e6edef;
            flex: 1;
        }

        .money-option {
            background: #f7fbfd;
            border: 1px solid #e7eff2;
            border-radius: 11px;
            padding: 17px;
            margin-bottom: 18px;
        }

        .money-option label {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .money-option input[type="checkbox"] {
            accent-color: #028EC5;
            width: 15px;
            height: 15px;
        }

        .money-input {
            display: none;
            margin-top: 14px;
        }

        .money-input.show { display: block; }

        .money-input input {
            width: 100%;
            padding: 11px;
            border: 1px solid #e2e9ec;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
        }

        .summary-panel {
            position: sticky;
            top: 20px;
        }

        .summary-panel h2 {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #edf1f3;
            font-size: 11px;
        }

        .summary-item span { color: #89959a; }

        .summary-item strong {
            text-align: right;
            max-width: 60%;
            overflow-wrap: anywhere;
        }

        .summary-money {
            background: #f8f2fa;
            border-radius: 10px;
            padding: 15px;
            margin: 17px 0;
        }

        .summary-money p {
            color: #89959a;
            font-size: 10px;
            margin-bottom: 6px;
        }

        .summary-money h3 {
            color: #D63694;
            font-size: 20px;
        }

        .summary-note {
            color: #89959a;
            font-size: 10px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .submit-btn {
            width: 100%;
            background: #028EC5;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 14px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-btn:hover { background: #0276a5; }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9aa5aa;
            font-size: 12px;
        }

        @media(max-width: 900px) {
            .swap-layout { grid-template-columns: 1fr; }
            .summary-panel { position: static; }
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
        }

        @media(max-width: 550px) {
            .container { width: 92%; margin-top: 28px; }
            .intro-icon { display: none; }
            .main-panel, .summary-panel { padding: 18px; }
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

    <div class="page-heading">
        <h1>Smart Swap</h1>
        <p>Ajukan pertukaran barang dengan proses yang mudah dan transparan.</p>
    </div>

    <section class="intro">
        <div>
            <h2>Tukar Barang, Beri Nilai Baru</h2>
            <p>Pilih barang yang ingin kamu tukarkan, tentukan barang incaran, dan tambahkan penawaran uang jika diperlukan.</p>
        </div>
        <div class="intro-icon">
            <i class="fa-solid fa-arrows-rotate"></i>
        </div>
    </section>

    <form id="swapForm">
        <div class="swap-layout">

            <div class="main-panel">

                <h2 class="section-title">Buat Pengajuan Tukar Tambah</h2>
                <p class="section-desc">Lengkapi informasi barang yang akan kamu tawarkan dan barang yang ingin kamu dapatkan.</p>

                <div class="item-box">
                    <div class="item-heading">
                        <div class="item-number">01</div>
                        <div>
                            <h3>Barang yang Kamu Tawarkan</h3>
                            <p>Pilih barang milikmu untuk ditukarkan.</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" id="offeredName" placeholder="Misalnya: Sneakers putih" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori Barang</label>
                        <select id="offeredCategory" required>
                            <option value="">Pilih kategori</option>
                            <option>Pakaian</option>
                            <option>Sepatu</option>
                            <option>Tas</option>
                            <option>Aksesori</option>
                            <option>Elektronik</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kondisi Barang</label>
                        <select id="offeredCondition" required>
                            <option value="">Pilih kondisi</option>
                            <option>Baru</option>
                            <option>Sangat Baik</option>
                            <option>Baik</option>
                            <option>Cukup Baik</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Perkiraan Nilai Barang (Rp)</label>
                        <input type="number" id="offeredPrice" min="0" placeholder="Masukkan nilai barang" required>
                    </div>

                    <div class="form-group">
                        <label>Foto Barang</label>
                        <label class="image-upload" for="offeredImage">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p>Pilih foto barang</p>
                            <span>Format JPG, PNG, atau WEBP</span>
                            <input type="file" id="offeredImage" accept="image/png,image/jpeg,image/webp" required>
                            <img class="preview-image" id="offeredPreview" alt="Foto barang yang ditawarkan">
                        </label>
                    </div>
                </div>

                <div class="swap-divider">
                    <i class="fa-solid fa-arrows-rotate"></i>
                    PERTUKARAN BARANG
                </div>

                <div class="item-box">
                    <div class="item-heading">
                        <div class="item-number">02</div>
                        <div>
                            <h3>Barang yang Kamu Inginkan</h3>
                            <p>Tentukan barang yang ingin kamu dapatkan.</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" id="wantedName" placeholder="Masukkan nama barang incaran" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori Barang</label>
                        <select id="wantedCategory" required>
                            <option value="">Pilih kategori</option>
                            <option>Pakaian</option>
                            <option>Sepatu</option>
                            <option>Tas</option>
                            <option>Aksesori</option>
                            <option>Elektronik</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Link Barang dari Katalog (Opsional)</label>
                        <input type="url" id="wantedLink" placeholder="https://...">
                    </div>
                </div>

                <div class="money-option">
                    <label>
                        <input type="checkbox" id="useMoney">
                        Saya bersedia menambahkan uang
                    </label>

                    <div class="money-input" id="moneyInput">
                        <div class="form-group">
                            <label>Nominal Tambahan (Rp)</label>
                            <input type="number" id="moneyAmount" min="1" placeholder="Masukkan nominal">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Pesan untuk Pemilik Barang</label>
                    <textarea id="swapMessage" placeholder="Tuliskan penawaran atau informasi tambahan..." required></textarea>
                </div>

            </div>

            <aside class="summary-panel">
                <h2>Ringkasan Penawaran</h2>

                <div class="summary-item">
                    <span>Barang ditawarkan</span>
                    <strong id="summaryOffered">Belum diisi</strong>
                </div>

                <div class="summary-item">
                    <span>Barang diinginkan</span>
                    <strong id="summaryWanted">Belum diisi</strong>
                </div>

                <div class="summary-item">
                    <span>Nilai barang kamu</span>
                    <strong id="summaryPrice">Rp0</strong>
                </div>

                <div class="summary-money">
                    <p>Tambahan uang yang ditawarkan</p>
                    <h3 id="summaryMoney">Rp0</h3>
                </div>

                <p class="summary-note">
                    Pengajuan akan dikirim kepada pemilik barang untuk ditinjau. Pertukaran belum disetujui sampai kedua pihak mencapai kesepakatan.
                </p>

                <button type="submit" class="submit-btn">
                    <i class="fa-solid fa-paper-plane"></i> Ajukan Tukar Tambah
                </button>
            </aside>

        </div>
    </form>

</main>

<footer class="footer">
    © 2026 ReWear. Give Your Items a New Life.
</footer>

<script>
    const rupiah = value => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(Number(value) || 0);

    const fields = [
        'offeredName',
        'wantedName',
        'offeredPrice',
        'moneyAmount'
    ];

    function updateSummary() {
        document.getElementById('summaryOffered').textContent =
            document.getElementById('offeredName').value || 'Belum diisi';

        document.getElementById('summaryWanted').textContent =
            document.getElementById('wantedName').value || 'Belum diisi';

        document.getElementById('summaryPrice').textContent =
            rupiah(document.getElementById('offeredPrice').value);

        document.getElementById('summaryMoney').textContent =
            document.getElementById('useMoney').checked
                ? rupiah(document.getElementById('moneyAmount').value)
                : 'Rp0';
    }

    fields.forEach(id => {
        document.getElementById(id).addEventListener('input', updateSummary);
    });

    document.getElementById('useMoney').addEventListener('change', event => {
        document.getElementById('moneyInput').classList.toggle(
            'show',
            event.target.checked
        );

        if (!event.target.checked) {
            document.getElementById('moneyAmount').value = '';
        }

        updateSummary();
    });

    function previewImage(inputId, previewId) {
        document.getElementById(inputId).addEventListener('change', event => {
            const file = event.target.files[0];
            const preview = document.getElementById(previewId);

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                alert('Gunakan file JPG, PNG, atau WEBP.');
                event.target.value = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                event.target.value = '';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        });
    }

    previewImage('offeredImage', 'offeredPreview');

    document.getElementById('swapForm').addEventListener('submit', event => {
        event.preventDefault();

        const money = document.getElementById('useMoney').checked;
        const amount = Number(document.getElementById('moneyAmount').value);

        if (money && (!amount || amount < 1)) {
            alert('Masukkan nominal tambahan uang yang valid.');
            return;
        }

        const confirmed = confirm(
            'Kirim pengajuan tukar tambah ini?'
        );

        if (confirmed) {
            alert(
                'Pengajuan berhasil disiapkan. Hubungkan fitur ini ke backend agar dapat dikirim dan disimpan.'
            );
        }
    });

    updateSummary();
</script>

</body>
</html>
