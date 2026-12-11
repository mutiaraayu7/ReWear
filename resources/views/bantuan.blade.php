
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Bantuan - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:#f5f8fb;color:#263442}
        header{background:white;padding:18px 7%;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 12px #00000008}
        .logo{font-size:25px;font-weight:800;color:#028EC5;text-decoration:none}
        .logo span{color:#D63694}
        .back{text-decoration:none;color:#526273;font-size:14px;font-weight:600}
        main{max-width:1000px;margin:35px auto;padding:0 20px 50px}
        .hero{text-align:center;background:linear-gradient(120deg,#028EC5,#36a9d4);padding:45px 20px;border-radius:20px;color:white;margin-bottom:28px}
        .hero h1{font-size:29px;margin-bottom:10px}
        .hero p{font-size:14px;opacity:.9;margin-bottom:22px}
        .search{max-width:550px;margin:auto;position:relative}
        .search input{width:100%;padding:15px 45px 15px 17px;border:0;border-radius:10px;outline:none;font:inherit}
        .search i{position:absolute;right:17px;top:17px;color:#028EC5}
        .section-title{font-size:19px;margin:28px 0 16px}
        .categories{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
        .category{background:white;border-radius:14px;padding:20px 12px;text-align:center;border:1px solid #edf0f3;cursor:pointer;transition:.2s}
        .category:hover,.category.active{border-color:#028EC5;background:#edf8fd}
        .category i{font-size:23px;color:#028EC5;margin-bottom:12px}
        .category h3{font-size:13px}
        .faq{background:white;border-radius:13px;margin-bottom:10px;border:1px solid #edf0f3;overflow:hidden}
        .question{padding:17px;display:flex;justify-content:space-between;gap:15px;cursor:pointer;font-size:14px;font-weight:700}
        .question i{color:#028EC5}
        .answer{display:none;padding:0 17px 17px;color:#788795;font-size:13px;line-height:1.7}
        .faq.open .answer{display:block}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .field{margin-bottom:15px}
        .field label{display:block;font-size:13px;font-weight:700;margin-bottom:8px}
        .field input,.field select,.field textarea{width:100%;padding:12px;border:1px solid #e0e7ed;border-radius:9px;font:inherit;font-size:13px;outline:none}
        .field textarea{height:115px;resize:vertical}
        .field input:focus,.field select:focus,.field textarea:focus{border-color:#028EC5}
        .submit{border:0;background:#028EC5;color:white;padding:13px 22px;border-radius:9px;font-weight:700;cursor:pointer;font:inherit}
        .submit:hover{background:#0278a8}
        .report{background:white;border-radius:14px;padding:22px;margin-top:28px}
        .report-item{display:flex;justify-content:space-between;gap:12px;padding:14px 0;border-bottom:1px solid #edf0f3;font-size:13px}
        .report-item:last-child{border:0}
        .report-status{font-weight:700;color:#b7791f}
        .report-status.process{color:#028EC5}
        .report-status.done{color:#268454}
        .empty{text-align:center;color:#8995a2;padding:22px;font-size:13px}
        @media(max-width:650px){.categories{grid-template-columns:repeat(2,1fr)}.form-grid{grid-template-columns:1fr}.hero h1{font-size:23px}.report-item{flex-direction:column}}
    </style>
</head>
<body>

@include('partials.navbar')

<main>
    <section class="hero">
        <h1>Ada yang bisa kami bantu?</h1>
        <p>Temukan jawaban atau sampaikan kendala yang kamu alami.</p>
        <div class="search">
            <input type="text" id="searchFaq" placeholder="Cari pertanyaan atau kendala...">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
    </section>

    <h2 class="section-title">Kategori Bantuan</h2>
    <div class="categories">
        <div class="category active" data-category="semua"><i class="fa-solid fa-layer-group"></i><h3>Semua</h3></div>
        <div class="category" data-category="akun"><i class="fa-solid fa-user"></i><h3>Akun</h3></div>
        <div class="category" data-category="transaksi"><i class="fa-solid fa-receipt"></i><h3>Transaksi</h3></div>
        <div class="category" data-category="pengiriman"><i class="fa-solid fa-truck"></i><h3>Pengiriman</h3></div>
    </div>

    <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
    <div id="faqList">
        <div class="faq" data-category="akun">
            <div class="question">Bagaimana cara mengubah informasi profil? <i class="fa-solid fa-chevron-down"></i></div>
            <div class="answer">Buka halaman Profil, pilih tombol Edit Profil, ubah informasi yang diperlukan, lalu simpan perubahan.</div>
        </div>
        <div class="faq" data-category="transaksi">
            <div class="question">Bagaimana cara mengajukan tukar tambah? <i class="fa-solid fa-chevron-down"></i></div>
            <div class="answer">Buka fitur Smart Swap, isi informasi barang yang ditawarkan dan barang yang diinginkan, kemudian ajukan permintaan.</div>
        </div>
        <div class="faq" data-category="transaksi">
            <div class="question">Bagaimana cara melihat status transaksi? <i class="fa-solid fa-chevron-down"></i></div>
            <div class="answer">Buka menu Transaksi untuk melihat perkembangan dan status setiap transaksi.</div>
        </div>
        <div class="faq" data-category="pengiriman">
            <div class="question">Di mana saya bisa melihat informasi pengiriman? <i class="fa-solid fa-chevron-down"></i></div>
            <div class="answer">Saat ini ReWear belum terhubung ke layanan kurir. Ongkir dicatat saat checkout dan status transaksi diperbarui admin.</div>
        </div>
        <div class="faq" data-category="akun">
            <div class="question">Bagaimana jika saya mengalami masalah akun? <i class="fa-solid fa-chevron-down"></i></div>
            <div class="answer">Kirimkan laporan melalui formulir pengaduan di halaman ini agar kendala dapat ditindaklanjuti.</div>
        </div>
    </div>

    <h2 class="section-title">Kirim Pengaduan</h2>
    <div class="card" style="background:white;padding:23px;border-radius:15px">
        @if (session('success'))
            <p role="status" style="background:#e8f7ef;color:#23764b;padding:12px;border-radius:9px;margin-bottom:15px;font-size:13px">
                {{ session('success') }}
            </p>
        @endif
        @if ($errors->any())
            <div role="alert" style="background:#fff1f0;color:#b42318;padding:12px;border-radius:9px;margin-bottom:15px;font-size:13px">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @auth
        <p style="font-size:13px;color:#667583;margin-bottom:16px">Pengaduan akan dikirim atas nama {{ auth()->user()->nama }}.</p>
        <form method="POST" action="{{ route('pengaduan.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="kategori">Kategori Masalah</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">Pilih kategori</option>
                        @foreach (['Masalah Akun', 'Masalah Transaksi', 'Masalah Pengiriman', 'Barang Tidak Sesuai', 'Lainnya'] as $kategori)
                            <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label for="judul">Subjek Pengaduan</label>
                <input id="judul" name="judul" type="text" value="{{ old('judul') }}" maxlength="150" placeholder="Tuliskan judul masalah" required>
            </div>
            <div class="field">
                <label for="deskripsi">Deskripsi Masalah</label>
                <textarea id="deskripsi" name="deskripsi" maxlength="5000" placeholder="Jelaskan kendala yang kamu alami..." required>{{ old('deskripsi') }}</textarea>
            </div>
            <button class="submit" type="submit"><i class="fa-solid fa-paper-plane"></i> Kirim Pengaduan</button>
        </form>
        @else
            <p style="font-size:13px;color:#667583">
                Silakan <a href="{{ route('login') }}">masuk</a> untuk mengirim dan melihat riwayat pengaduan.
            </p>
        @endauth
    </div>

    <div class="report">
        <h3>Riwayat Pengaduan</h3>
        @forelse ($pengaduan as $laporan)
            <div class="report-item">
                <div>
                    <strong>{{ $laporan->judul }}</strong>
                    <p style="color:#8995a2;margin-top:5px">
                        {{ $laporan->kategori }} · {{ $laporan->created_at->format('d M Y H:i') }}
                    </p>
                    <p style="color:#667583;margin-top:7px;line-height:1.6">{{ $laporan->deskripsi }}</p>
                </div>
                <span class="report-status {{ $laporan->status_pengaduan === 'Selesai' ? 'done' : ($laporan->status_pengaduan === 'Diproses' ? 'process' : '') }}">
                    {{ $laporan->status_pengaduan }}
                </span>
            </div>
        @empty
            <div class="empty">Belum ada pengaduan yang dikirim.</div>
        @endforelse
    </div>
</main>

<script>
    const categories = document.querySelectorAll('.category');
    const faqs = document.querySelectorAll('.faq');
    const searchInput = document.getElementById('searchFaq');

    function filterFaq() {
        const active = document.querySelector('.category.active').dataset.category;
        const keyword = searchInput.value.toLowerCase();

        faqs.forEach(faq => {
            const matchesCategory = active === 'semua' || faq.dataset.category === active;
            const matchesKeyword = faq.innerText.toLowerCase().includes(keyword);
            faq.style.display = matchesCategory && matchesKeyword ? 'block' : 'none';
        });
    }

    categories.forEach(category => {
        category.addEventListener('click', () => {
            categories.forEach(item => item.classList.remove('active'));
            category.classList.add('active');
            filterFaq();
        });
    });

    searchInput.addEventListener('input', filterFaq);

    document.querySelectorAll('.question').forEach(question => {
        question.addEventListener('click', () => {
            question.parentElement.classList.toggle('open');
        });
    });

</script>

</body>
</html>
