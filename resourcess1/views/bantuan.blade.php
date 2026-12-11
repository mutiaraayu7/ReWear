
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Bantuan - ReWear</title>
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
        .empty{text-align:center;color:#8995a2;padding:22px;font-size:13px}
        .toast{display:none;background:#e8f7ef;color:#23764b;padding:12px;border-radius:9px;margin-bottom:15px;font-size:13px}
        @media(max-width:650px){.categories{grid-template-columns:repeat(2,1fr)}.form-grid{grid-template-columns:1fr}.hero h1{font-size:23px}.report-item{flex-direction:column}}
    </style>
</head>
<body>

<header>
    <a href="{{ url('/') }}" class="logo">Re<span>Wear.</span></a>
    <a href="{{ url('/dashboard') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</header>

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
            <div class="answer">Informasi pengiriman dapat dilihat melalui halaman Detail Transaksi setelah informasi pengiriman tersedia.</div>
        </div>
        <div class="faq" data-category="akun">
            <div class="question">Bagaimana jika saya mengalami masalah akun? <i class="fa-solid fa-chevron-down"></i></div>
            <div class="answer">Kirimkan laporan melalui formulir pengaduan di halaman ini agar kendala dapat ditindaklanjuti.</div>
        </div>
    </div>

    <h2 class="section-title">Kirim Pengaduan</h2>
    <div class="card" style="background:white;padding:23px;border-radius:15px">
        <div class="toast" id="successMessage">Pengaduan berhasil ditambahkan ke daftar laporan.</div>
        <form id="reportForm">
            <div class="form-grid">
                <div class="field">
                    <label>Nama Pengguna</label>
                    <input type="text" placeholder="Masukkan nama pengguna" required>
                </div>
                <div class="field">
                    <label>Kategori Masalah</label>
                    <select required>
                        <option value="">Pilih kategori</option>
                        <option>Masalah Akun</option>
                        <option>Masalah Transaksi</option>
                        <option>Masalah Pengiriman</option>
                        <option>Barang Tidak Sesuai</option>
                        <option>Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label>Subjek Pengaduan</label>
                <input type="text" placeholder="Tuliskan judul masalah" required>
            </div>
            <div class="field">
                <label>Deskripsi Masalah</label>
                <textarea placeholder="Jelaskan kendala yang kamu alami..." required></textarea>
            </div>
            <button class="submit" type="submit"><i class="fa-solid fa-paper-plane"></i> Kirim Pengaduan</button>
        </form>
    </div>

    <div class="report">
        <h3>Riwayat Pengaduan</h3>
        <div id="reportList" class="empty">Belum ada pengaduan yang dikirim.</div>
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

    const reports = [];

    document.getElementById('reportForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const fields = this.querySelectorAll('input, select, textarea');
        const name = fields[0].value.trim();
        const category = fields[1].value;
        const subject = fields[2].value.trim();

        reports.unshift({
            name,
            category,
            subject,
            date: new Date().toLocaleDateString('id-ID')
        });

        document.getElementById('reportList').className = '';
        document.getElementById('reportList').innerHTML = reports.map(report => `
            <div class="report-item">
                <div>
                    <strong>${escapeHTML(report.subject)}</strong>
                    <p style="color:#8995a2;margin-top:5px">${escapeHTML(report.category)} · ${escapeHTML(report.date)}</p>
                </div>
                <span style="color:#b7791f;font-weight:700">Menunggu Tindak Lanjut</span>
            </div>
        `).join('');

        document.getElementById('successMessage').style.display = 'block';
        this.reset();
    });

    function escapeHTML(value) {
        return value.replace(/[&<>"']/g, char => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;',
            '"':'&quot;', "'":'&#39;'
        }[char]));
    }
</script>

</body>
</html>
