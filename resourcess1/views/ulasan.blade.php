
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan & Rating - ReWear</title>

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
            background: white;
            min-height: 75px;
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
            gap: 18px;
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
            margin: 40px auto 70px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #89959a;
            font-size: 13px;
        }

        .rating-overview {
            background: white;
            border: 1px solid #edf1f3;
            border-radius: 16px;
            padding: 27px;
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 35px;
            margin-bottom: 25px;
        }

        .rating-score {
            text-align: center;
            border-right: 1px solid #edf1f3;
            padding-right: 25px;
        }

        .rating-score h2 {
            font-size: 48px;
            color: #263238;
        }

        .stars {
            color: #f5ad35;
            font-size: 16px;
            margin: 8px 0;
        }

        .rating-score p {
            color: #89959a;
            font-size: 11px;
        }

        .rating-bars {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 12px;
        }

        .rating-row {
            display: grid;
            grid-template-columns: 35px 1fr 30px;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            color: #68777e;
        }

        .bar {
            height: 8px;
            background: #edf1f3;
            border-radius: 10px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #f5ad35;
            border-radius: 10px;
        }

        .review-layout {
            display: grid;
            grid-template-columns: 1fr 330px;
            gap: 22px;
            align-items: start;
        }

        .review-section,
        .review-form {
            background: white;
            border: 1px solid #edf1f3;
            border-radius: 15px;
            padding: 23px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .filter-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .filter-btn {
            border: 1px solid #e4ebee;
            background: white;
            color: #68777e;
            padding: 8px 13px;
            border-radius: 20px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .filter-btn.active {
            background: #028EC5;
            border-color: #028EC5;
            color: white;
        }

        .review-card {
            padding: 20px 0;
            border-top: 1px solid #edf1f3;
        }

        .review-user {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #e5f5fb;
            color: #028EC5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        .user-info h4 {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .user-info p {
            color: #9aa5aa;
            font-size: 10px;
        }

        .review-stars {
            color: #f5ad35;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .review-product {
            color: #028EC5;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .review-text {
            font-size: 12px;
            line-height: 1.8;
            color: #68777e;
        }

        .review-form h2 {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .review-form > p {
            color: #89959a;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #e2e9ec;
            border-radius: 8px;
            padding: 11px;
            outline: none;
            font-family: inherit;
            font-size: 11px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #028EC5;
        }

        .form-group textarea {
            min-height: 105px;
            resize: vertical;
        }

        .star-picker {
            display: flex;
            gap: 9px;
            margin-top: 8px;
        }

        .star-picker button {
            background: none;
            border: none;
            font-size: 25px;
            color: #d7dfe2;
            cursor: pointer;
        }

        .star-picker button.selected {
            color: #f5ad35;
        }

        .submit-btn {
            width: 100%;
            background: #028EC5;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #0276a5;
        }

        .empty-review {
            display: none;
            text-align: center;
            padding: 35px 10px;
            color: #89959a;
            font-size: 12px;
        }

        .empty-review i {
            font-size: 30px;
            margin-bottom: 12px;
            color: #b9cbd2;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9aa5aa;
            font-size: 12px;
        }

        @media(max-width: 850px) {
            .navbar {
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .review-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 550px) {
            .container {
                width: 92%;
                margin-top: 28px;
            }

            .rating-overview {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .rating-score {
                border-right: none;
                border-bottom: 1px solid #edf1f3;
                padding: 0 0 20px;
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

    <div class="page-heading">
        <h1>Ulasan & Rating</h1>
        <p>Lihat penilaian dan bagikan pengalaman transaksi kamu di ReWear.</p>
    </div>

    <section class="rating-overview">
        <div class="rating-score">
            <h2 id="averageRating">0.0</h2>
            <div class="stars">★★★★★</div>
            <p id="totalReviews">Belum ada ulasan</p>
        </div>

        <div class="rating-bars" id="ratingBars">
            <div class="rating-row">
                <span>5 Bintang</span>
                <div class="bar"><div class="bar-fill" style="width:0%"></div></div>
                <span>0</span>
            </div>
            <div class="rating-row">
                <span>4 Bintang</span>
                <div class="bar"><div class="bar-fill" style="width:0%"></div></div>
                <span>0</span>
            </div>
            <div class="rating-row">
                <span>3 Bintang</span>
                <div class="bar"><div class="bar-fill" style="width:0%"></div></div>
                <span>0</span>
            </div>
            <div class="rating-row">
                <span>2 Bintang</span>
                <div class="bar"><div class="bar-fill" style="width:0%"></div></div>
                <span>0</span>
            </div>
            <div class="rating-row">
                <span>1 Bintang</span>
                <div class="bar"><div class="bar-fill" style="width:0%"></div></div>
                <span>0</span>
            </div>
        </div>
    </section>

    <section class="review-layout">

        <div class="review-section">
            <h2 class="section-title">Ulasan Pengguna</h2>

            <div class="filter-list">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="5">5 Bintang</button>
                <button class="filter-btn" data-filter="4">4 Bintang</button>
                <button class="filter-btn" data-filter="3">3 Bintang</button>
                <button class="filter-btn" data-filter="2">2 Bintang</button>
                <button class="filter-btn" data-filter="1">1 Bintang</button>
            </div>

            <div id="reviewList"></div>

            <div class="empty-review" id="emptyReview">
                <i class="fa-regular fa-comment-dots"></i>
                <p>Belum ada ulasan untuk penilaian ini.</p>
            </div>
        </div>

        <aside class="review-form">
            <h2>Berikan Ulasan</h2>
            <p>Bagikan pengalaman setelah menyelesaikan transaksi di ReWear.</p>

            <form id="reviewForm">

                <div class="form-group">
                    <label>Nama Pengguna</label>
                    <input type="text" id="reviewName" placeholder="Nama kamu" required>
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" id="reviewProduct" placeholder="Nama barang" required>
                </div>

                <div class="form-group">
                    <label>Rating</label>
                    <div class="star-picker" id="starPicker">
                        <button type="button" data-value="1">★</button>
                        <button type="button" data-value="2">★</button>
                        <button type="button" data-value="3">★</button>
                        <button type="button" data-value="4">★</button>
                        <button type="button" data-value="5">★</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ulasan</label>
                    <textarea id="reviewMessage" placeholder="Ceritakan pengalaman transaksi kamu..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">Kirim Ulasan</button>

            </form>
        </aside>

    </section>

</main>

<footer class="footer">
    © 2026 ReWear. Give Your Items a New Life.
</footer>

<script>
    let reviews = [];
    let selectedRating = 0;
    let activeFilter = 'all';

    const reviewList = document.getElementById('reviewList');
    const emptyReview = document.getElementById('emptyReview');

    document.querySelectorAll('#starPicker button').forEach(button => {
        button.addEventListener('click', () => {
            selectedRating = Number(button.dataset.value);

            document.querySelectorAll('#starPicker button').forEach(star => {
                star.classList.toggle(
                    'selected',
                    Number(star.dataset.value) <= selectedRating
                );
            });
        });
    });

    function renderReviews() {
        reviewList.innerHTML = '';

        const filtered = reviews.filter(review =>
            activeFilter === 'all' || review.rating === Number(activeFilter)
        );

        emptyReview.style.display = filtered.length ? 'none' : 'block';

        filtered.forEach(review => {
            const card = document.createElement('article');
            card.className = 'review-card';

            const user = document.createElement('div');
            user.className = 'review-user';

            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            avatar.textContent = review.name.charAt(0).toUpperCase();

            const info = document.createElement('div');
            info.className = 'user-info';

            const name = document.createElement('h4');
            name.textContent = review.name;

            const date = document.createElement('p');
            date.textContent = review.date;

            info.append(name, date);
            user.append(avatar, info);

            const stars = document.createElement('div');
            stars.className = 'review-stars';
            stars.textContent = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);

            const product = document.createElement('p');
            product.className = 'review-product';
            product.textContent = 'Barang: ' + review.product;

            const message = document.createElement('p');
            message.className = 'review-text';
            message.textContent = review.message;

            card.append(user, stars, product, message);
            reviewList.appendChild(card);
        });

        updateRating();
    }

    function updateRating() {
        const total = reviews.length;
        const average = total
            ? reviews.reduce((sum, item) => sum + item.rating, 0) / total
            : 0;

        document.getElementById('averageRating').textContent = average.toFixed(1);
        document.getElementById('totalReviews').textContent =
            total + ' ulasan';

        document.querySelectorAll('.rating-row').forEach((row, index) => {
            const rating = 5 - index;
            const count = reviews.filter(item => item.rating === rating).length;
            const percentage = total ? (count / total) * 100 : 0;

            row.querySelector('.bar-fill').style.width = percentage + '%';
            row.querySelector('span:last-child').textContent = count;
        });
    }

    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;

            document.querySelectorAll('.filter-btn').forEach(item =>
                item.classList.remove('active')
            );

            button.classList.add('active');
            renderReviews();
        });
    });

    document.getElementById('reviewForm').addEventListener('submit', event => {
        event.preventDefault();

        if (selectedRating === 0) {
            alert('Silakan pilih rating terlebih dahulu.');
            return;
        }

        reviews.unshift({
            name: document.getElementById('reviewName').value.trim(),
            product: document.getElementById('reviewProduct').value.trim(),
            rating: selectedRating,
            message: document.getElementById('reviewMessage').value.trim(),
            date: new Date().toLocaleDateString('id-ID')
        });

        event.target.reset();
        selectedRating = 0;

        document.querySelectorAll('#starPicker button').forEach(star =>
            star.classList.remove('selected')
        );

        activeFilter = 'all';

        document.querySelectorAll('.filter-btn').forEach(button => {
            button.classList.toggle('active', button.dataset.filter === 'all');
        });

        renderReviews();
        alert('Ulasan berhasil ditambahkan.');
    });

    renderReviews();
</script>

</body>
</html>
