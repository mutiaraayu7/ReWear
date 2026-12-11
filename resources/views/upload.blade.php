
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Barang - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif; }
        body { background: #f6fafc; color: #172b3a; }
        a { text-decoration: none; color: inherit; }

        .navbar {
            height: 75px; background: white; display: flex;
            align-items: center; justify-content: space-between;
            padding: 0 7%; box-shadow: 0 2px 15px rgba(0,0,0,.04);
        }
        .logo { font-size: 25px; font-weight: 800; color: #028EC5; }
        .logo span { color: #D63694; }
        .nav-menu { display: flex; gap: 28px; font-size: 13px; font-weight: 600; color: #637583; }
        .nav-menu a:hover { color: #028EC5; }
        .nav-button { background: #028EC5; color: white; padding: 11px 19px; border-radius: 9px; font-size: 12px; font-weight: 700; }

        .page-header { padding: 45px 7% 25px; }
        .page-header span { color: #D63694; font-size: 11px; font-weight: 800; letter-spacing: 2px; }
        .page-header h1 { font-size: 31px; margin: 10px 0; }
        .page-header p { color: #82909a; font-size: 13px; }

        .upload-container {
            max-width: 1050px; margin: 0 auto 70px;
            padding: 0 25px; display: grid;
            grid-template-columns: 1fr 310px; gap: 25px;
        }
        .form-card, .info-card {
            background: white; border-radius: 16px;
            padding: 28px; box-shadow: 0 5px 25px rgba(0,0,0,.035);
        }
        .form-card h2 { font-size: 18px; margin-bottom: 8px; }
        .form-description { color: #8996a1; font-size: 12px; margin-bottom: 25px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 9px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 13px 14px; border: 1px solid #dfe8ed;
            border-radius: 9px; outline: none; background: white;
            font-size: 12px; color: #344956;
        }
        .form-group textarea { height: 110px; resize: vertical; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #028EC5; box-shadow: 0 0 0 3px rgba(2,142,197,.08);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

        .upload-area {
            border: 2px dashed #b9dce9; background: #f5fbfe;
            border-radius: 12px; min-height: 190px;
            display: flex; align-items: center; justify-content: center;
            flex-direction: column; cursor: pointer; overflow: hidden;
            text-align: center; padding: 20px; position: relative;
        }
        .upload-area:hover { border-color: #028EC5; background: #eef9fd; }
        .upload-icon { font-size: 35px; margin-bottom: 10px; }
        .upload-area strong { font-size: 13px; color: #028EC5; }
        .upload-area p { color: #8996a1; font-size: 11px; margin-top: 7px; }
        .upload-area img { max-width: 100%; max-height: 250px; object-fit: contain; display: none; }
        .upload-area input { display: none; }

        .info-card h3 { font-size: 16px; margin-bottom: 17px; }
        .info-item { display: flex; gap: 12px; margin-bottom: 20px; }
        .info-icon {
            min-width: 35px; height: 35px; border-radius: 9px;
            background: #eaf7fc; color: #028EC5;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .info-item h4 { font-size: 12px; margin-bottom: 5px; }
        .info-item p { font-size: 11px; line-height: 1.6; color: #8996a1; }

        .notice {
            background: #fff4fa; border-radius: 10px;
            padding: 15px; color: #a23b78; font-size: 11px; line-height: 1.7;
        }
        .form-actions { display: flex; gap: 12px; margin-top: 25px; }
        .btn-submit, .btn-cancel {
            padding: 14px 20px; border-radius: 9px;
            font-size: 12px; font-weight: 800; cursor: pointer;
        }
        .btn-submit { background: #028EC5; border: 1px solid #028EC5; color: white; flex: 1; }
        .btn-cancel { background: white; border: 1px solid #dce6ec; color: #71808c; }
        .btn-submit:hover { background: #0076a7; }

        footer { background: #102d40; color: white; padding: 28px 7%; text-align: center; font-size: 12px; }

        @media(max-width: 800px) {
            .upload-container { grid-template-columns: 1fr; }
            .nav-menu { display: none; }
        }
        @media(max-width: 550px) {
            .page-header { padding-left: 5%; padding-right: 5%; }
            .form-card, .info-card { padding: 20px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .form-actions { flex-direction: column; }
        }
    </style>
</head>
<body>

@include('partials.navbar')

<header class="page-header">
    <span>SHARE YOUR ITEMS</span>
    <h1>Tambah Barang Kamu</h1>
    <p>Berikan kesempatan baru untuk barang yang sudah tidak kamu gunakan.</p>
</header>

<main class="upload-container">

    <section class="form-card">
        <h2>Informasi Barang</h2>
        <p class="form-description">Lengkapi informasi barang yang ingin kamu tawarkan.</p>

        <form id="uploadForm" action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Foto Barang</label>

                <label class="upload-area" for="itemImage">
                    <div id="uploadPlaceholder">
                        <div class="upload-icon">📷</div>
                        <strong>Klik untuk memilih foto</strong>
                        <p>Format JPG, PNG atau WEBP. Maksimal 2 MB.</p>
                    </div>

                    <img id="imagePreview" alt="Preview foto barang">
                    <input type="file" id="itemImage" name="foto_barang" accept="image/png,image/jpeg,image/webp">
                </label>
                @error('foto_barang') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="itemName">Nama Barang</label>
                <input type="text" id="itemName" name="nama_barang" maxlength="150" value="{{ old('nama_barang') }}" placeholder="Contoh: Jaket Denim" required>
                @error('nama_barang') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <select id="category" name="id_kategori" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategori as $itemKategori)
                            <option value="{{ $itemKategori->id_kategori }}" @selected(old('id_kategori') == $itemKategori->id_kategori)>
                                {{ $itemKategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori') <p role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="condition">Kondisi Barang</label>
                    <select id="condition" name="kondisi" required>
                        <option value="">Pilih kondisi</option>
                        <option>Baru</option>
                        <option>Sangat Baik</option>
                        <option>Baik</option>
                        <option>Cukup Baik</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Barang</label>
                <textarea id="description" name="deskripsi" placeholder="Jelaskan kondisi, ukuran, warna, dan informasi lainnya..." required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="value">Estimasi Nilai Barang (Rp)</label>
                    <input type="number" id="value" name="nilai_barang" min="0" step="0.01" value="{{ old('nilai_barang') }}" placeholder="Contoh: 150000" required>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Barang</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" step="1" value="{{ old('jumlah', 1) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="window.location.href='{{ route('catalog') }}'">
                    Batal
                </button>

                <button type="submit" class="btn-submit">
                    Publikasikan Barang
                </button>
            </div>

        </form>
    </section>

    <aside class="info-card">
        <h3>Tips Upload Barang</h3>

        <div class="info-item">
            <div class="info-icon">📸</div>
            <div>
                <h4>Gunakan Foto Jelas</h4>
                <p>Ambil foto barang dari beberapa sudut agar calon pengguna bisa melihat kondisinya.</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">📝</div>
            <div>
                <h4>Deskripsi Jujur</h4>
                <p>Jelaskan kondisi barang secara lengkap, termasuk kekurangan jika ada.</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">💰</div>
            <div>
                <h4>Nilai yang Wajar</h4>
                <p>Berikan estimasi nilai yang masuk akal sesuai kondisi dan harga barang.</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">🤝</div>
            <div>
                <h4>Transaksi Aman</h4>
                <p>Pastikan informasi barang sesuai dengan kondisi sebenarnya.</p>
            </div>
        </div>

        <div class="notice">
            <strong>Perhatian!</strong><br>
            Barang yang kamu publikasikan nantinya akan ditampilkan di katalog ReWear setelah terhubung dengan backend.
        </div>
    </aside>

</main>

<footer>
    © 2026 ReWear. Give Your Items a New Life.
</footer>

<script>
    const imageInput = document.getElementById('itemImage');
    const imagePreview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB!');
            this.value = '';
            return;
        }

        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = 'block';
        placeholder.style.display = 'none';
    });

</script>

</body>
</html>
