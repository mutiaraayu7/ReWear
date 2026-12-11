
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - ReWear</title>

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
            background: #f5f9fb;
            color: #263238;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #028EC5;
        }

        .logo span {
            color: #D63694;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: #68777e;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #028EC5;
        }

        .container {
            max-width: 1200px;
            width: 90%;
            margin: 35px auto;
        }

        .heading {
            margin-bottom: 22px;
        }

        .heading h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .heading p {
            color: #89959a;
            font-size: 13px;
        }

        .chat-wrapper {
            height: 650px;
            background: white;
            border-radius: 18px;
            display: grid;
            grid-template-columns: 320px 1fr;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        .chat-sidebar {
            border-right: 1px solid #edf0f2;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 22px;
            border-bottom: 1px solid #edf0f2;
        }

        .sidebar-header h2 {
            font-size: 18px;
            margin-bottom: 16px;
        }

        .search-box {
            background: #f5f8fa;
            border-radius: 9px;
            padding: 11px 13px;
            display: flex;
            gap: 10px;
            align-items: center;
            color: #99a5aa;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-family: inherit;
            font-size: 12px;
        }

        .conversation-list {
            overflow-y: auto;
        }

        .conversation {
            padding: 17px 20px;
            display: flex;
            gap: 12px;
            align-items: center;
            cursor: pointer;
            border-bottom: 1px solid #f2f4f5;
            transition: .2s;
        }

        .conversation:hover,
        .conversation.active {
            background: #edf9fd;
        }

        .avatar {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 50%;
            background: #e4f5fb;
            color: #028EC5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
        }

        .conversation-info {
            min-width: 0;
            flex: 1;
        }

        .conversation-top {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin-bottom: 5px;
        }

        .conversation-top h3 {
            font-size: 13px;
        }

        .conversation-top span {
            font-size: 10px;
            color: #a0aaae;
        }

        .conversation-info p {
            font-size: 11px;
            color: #89959a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .chat-header {
            padding: 17px 24px;
            border-bottom: 1px solid #edf0f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .user-info h3 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .online {
            color: #2ba66b;
            font-size: 10px;
        }

        .header-actions {
            color: #8d9aa0;
            display: flex;
            gap: 18px;
        }

        .product-info {
            margin: 16px 22px 0;
            padding: 12px;
            border: 1px solid #e9eef0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .product-info img {
            width: 55px;
            height: 55px;
            border-radius: 9px;
            object-fit: cover;
        }

        .product-info h4 {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .product-info p {
            font-size: 11px;
            color: #028EC5;
            font-weight: 700;
        }

        .messages {
            flex: 1;
            padding: 22px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .date-divider {
            text-align: center;
            color: #a0aaae;
            font-size: 10px;
            margin: 3px 0;
        }

        .message {
            max-width: 70%;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .message.received {
            align-self: flex-start;
        }

        .message.sent {
            align-self: flex-end;
        }

        .bubble {
            padding: 12px 15px;
            font-size: 12px;
            line-height: 1.7;
            border-radius: 13px;
        }

        .received .bubble {
            background: #f0f4f6;
            border-bottom-left-radius: 3px;
        }

        .sent .bubble {
            background: #028EC5;
            color: white;
            border-bottom-right-radius: 3px;
        }

        .message small {
            font-size: 9px;
            color: #a0aaae;
        }

        .sent small {
            text-align: right;
        }

        .offer-card {
            background: #fff4fa;
            border: 1px solid #f4d5e7;
            border-radius: 12px;
            padding: 14px;
            max-width: 250px;
        }

        .offer-card h4 {
            font-size: 12px;
            color: #b52c7d;
            margin-bottom: 7px;
        }

        .offer-card p {
            font-size: 11px;
            line-height: 1.7;
            color: #79556b;
        }

        .offer-card button {
            border: none;
            background: #D63694;
            color: white;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 10px;
            cursor: pointer;
        }

        .chat-input-area {
            padding: 17px 22px;
            border-top: 1px solid #edf0f2;
        }

        .input-tools {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f5f8fa;
            border-radius: 11px;
            padding: 7px 10px;
        }

        .input-tools input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 12px;
            padding: 8px 3px;
        }

        .input-tools button {
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 9px;
            background: #028EC5;
            color: white;
            cursor: pointer;
        }

        .input-tools button:hover {
            background: #0276a5;
        }

        .chat-note {
            font-size: 10px;
            color: #a0aaae;
            margin-top: 10px;
        }

        @media(max-width: 750px) {
            .navbar {
                height: auto;
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px;
            }

            .container {
                width: 94%;
                margin: 22px auto;
            }

            .chat-wrapper {
                grid-template-columns: 1fr;
                height: 700px;
            }

            .chat-sidebar {
                display: none;
            }

            .chat-header {
                padding: 14px;
            }

            .product-info {
                margin: 12px;
            }

            .messages {
                padding: 14px;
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
    </div>
</nav>

<main class="container">

    <div class="heading">
        <h1>Pesan</h1>
        <p>Diskusikan penawaran dan temukan kesepakatan terbaik.</p>
    </div>

    <section class="chat-wrapper">

        <aside class="chat-sidebar">
            <div class="sidebar-header">
                <h2>Pesan Masuk</h2>

                <div class="search-box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchChat" placeholder="Cari percakapan...">
                </div>
            </div>

            <div class="conversation-list" id="conversationList">

                <div class="conversation active"
                     data-name="Pengguna 01"
                     data-message="Apakah barangnya masih tersedia?">
                    <div class="avatar">01</div>
                    <div class="conversation-info">
                        <div class="conversation-top">
                            <h3>Pengguna 01</h3>
                            <span>10.30</span>
                        </div>
                        <p>Apakah barangnya masih tersedia?</p>
                    </div>
                </div>

                <div class="conversation"
                     data-name="Pengguna 02"
                     data-message="Saya tertarik dengan barang Anda.">
                    <div class="avatar">02</div>
                    <div class="conversation-info">
                        <div class="conversation-top">
                            <h3>Pengguna 02</h3>
                            <span>Kemarin</span>
                        </div>
                        <p>Saya tertarik dengan barang Anda.</p>
                    </div>
                </div>

                <div class="conversation"
                     data-name="Pengguna 03"
                     data-message="Bisa tukar tambah?">
                    <div class="avatar">03</div>
                    <div class="conversation-info">
                        <div class="conversation-top">
                            <h3>Pengguna 03</h3>
                            <span>Senin</span>
                        </div>
                        <p>Bisa tukar tambah?</p>
                    </div>
                </div>

            </div>
        </aside>

        <section class="chat-main">

            <header class="chat-header">
                <div class="user-info">
                    <div class="avatar" id="activeAvatar">01</div>
                    <div>
                        <h3 id="activeName">Pengguna 01</h3>
                        <span class="online">● Aktif</span>
                    </div>
                </div>

                <div class="header-actions">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </div>
            </header>

            <div class="product-info">
                <img
                    src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200"
                    alt="Jaket denim"
                >
                <div>
                    <h4>Jaket Denim</h4>
                    <p>Estimasi nilai Rp150.000</p>
                </div>
            </div>

            <div class="messages" id="messages">
                <div class="date-divider">Hari ini</div>

                <div class="message received">
                    <div class="bubble">
                        Halo, apakah jaket denim ini masih tersedia?
                    </div>
                    <small>10.25</small>
                </div>

                <div class="message sent">
                    <div class="bubble">
                        Halo! Iya, barangnya masih tersedia.
                    </div>
                    <small>10.27 · Terkirim</small>
                </div>

                <div class="message received">
                    <div class="bubble">
                        Apakah bisa ditukar dengan sneakers?
                    </div>
                    <small>10.30</small>
                </div>
            </div>

            <div class="chat-input-area">
                <form id="chatForm">
                    <div class="input-tools">
                        <input
                            type="text"
                            id="messageInput"
                            placeholder="Tulis pesan..."
                            autocomplete="off"
                        >
                        <button type="submit" aria-label="Kirim pesan">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>

                <p class="chat-note">
                    Pastikan kesepakatan tukar tambah sudah jelas sebelum menyetujui transaksi.
                </p>
            </div>

        </section>

    </section>

</main>

<script>
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const messages = document.getElementById('messages');
    const searchChat = document.getElementById('searchChat');
    const conversations = document.querySelectorAll('.conversation');

    chatForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const text = messageInput.value.trim();

        if (text === '') return;

        const message = document.createElement('div');
        message.className = 'message sent';

        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = text;

        const time = document.createElement('small');
        time.textContent = 'Baru saja · Terkirim';

        message.appendChild(bubble);
        message.appendChild(time);

        messages.appendChild(message);

        messageInput.value = '';
        messages.scrollTop = messages.scrollHeight;
    });

    conversations.forEach(function(conversation) {
        conversation.addEventListener('click', function() {
            conversations.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            const name = this.dataset.name;
            const avatar = this.querySelector('.avatar').textContent;

            document.getElementById('activeName').textContent = name;
            document.getElementById('activeAvatar').textContent = avatar;
        });
    });

    searchChat.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();

        conversations.forEach(function(conversation) {
            const name = conversation.dataset.name.toLowerCase();
            conversation.style.display = name.includes(keyword) ? 'flex' : 'none';
        });
    });
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - ReWear</title>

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
            background: #f5f9fb;
            color: #263238;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #028EC5;
        }

        .logo span {
            color: #D63694;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: #68777e;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #028EC5;
        }

        .container {
            max-width: 1200px;
            width: 90%;
            margin: 35px auto;
        }

        .heading {
            margin-bottom: 22px;
        }

        .heading h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .heading p {
            color: #89959a;
            font-size: 13px;
        }

        .chat-wrapper {
            height: 650px;
            background: white;
            border-radius: 18px;
            display: grid;
            grid-template-columns: 320px 1fr;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        .chat-sidebar {
            border-right: 1px solid #edf0f2;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 22px;
            border-bottom: 1px solid #edf0f2;
        }

        .sidebar-header h2 {
            font-size: 18px;
            margin-bottom: 16px;
        }

        .search-box {
            background: #f5f8fa;
            border-radius: 9px;
            padding: 11px 13px;
            display: flex;
            gap: 10px;
            align-items: center;
            color: #99a5aa;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-family: inherit;
            font-size: 12px;
        }

        .conversation-list {
            overflow-y: auto;
        }

        .conversation {
            padding: 17px 20px;
            display: flex;
            gap: 12px;
            align-items: center;
            cursor: pointer;
            border-bottom: 1px solid #f2f4f5;
            transition: .2s;
        }

        .conversation:hover,
        .conversation.active {
            background: #edf9fd;
        }

        .avatar {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 50%;
            background: #e4f5fb;
            color: #028EC5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
        }

        .conversation-info {
            min-width: 0;
            flex: 1;
        }

        .conversation-top {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin-bottom: 5px;
        }

        .conversation-top h3 {
            font-size: 13px;
        }

        .conversation-top span {
            font-size: 10px;
            color: #a0aaae;
        }

        .conversation-info p {
            font-size: 11px;
            color: #89959a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .chat-header {
            padding: 17px 24px;
            border-bottom: 1px solid #edf0f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .user-info h3 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .online {
            color: #2ba66b;
            font-size: 10px;
        }

        .header-actions {
            color: #8d9aa0;
            display: flex;
            gap: 18px;
        }

        .product-info {
            margin: 16px 22px 0;
            padding: 12px;
            border: 1px solid #e9eef0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .product-info img {
            width: 55px;
            height: 55px;
            border-radius: 9px;
            object-fit: cover;
        }

        .product-info h4 {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .product-info p {
            font-size: 11px;
            color: #028EC5;
            font-weight: 700;
        }

        .messages {
            flex: 1;
            padding: 22px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .date-divider {
            text-align: center;
            color: #a0aaae;
            font-size: 10px;
            margin: 3px 0;
        }

        .message {
            max-width: 70%;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .message.received {
            align-self: flex-start;
        }

        .message.sent {
            align-self: flex-end;
        }

        .bubble {
            padding: 12px 15px;
            font-size: 12px;
            line-height: 1.7;
            border-radius: 13px;
        }

        .received .bubble {
            background: #f0f4f6;
            border-bottom-left-radius: 3px;
        }

        .sent .bubble {
            background: #028EC5;
            color: white;
            border-bottom-right-radius: 3px;
        }

        .message small {
            font-size: 9px;
            color: #a0aaae;
        }

        .sent small {
            text-align: right;
        }

        .offer-card {
            background: #fff4fa;
            border: 1px solid #f4d5e7;
            border-radius: 12px;
            padding: 14px;
            max-width: 250px;
        }

        .offer-card h4 {
            font-size: 12px;
            color: #b52c7d;
            margin-bottom: 7px;
        }

        .offer-card p {
            font-size: 11px;
            line-height: 1.7;
            color: #79556b;
        }

        .offer-card button {
            border: none;
            background: #D63694;
            color: white;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 10px;
            cursor: pointer;
        }

        .chat-input-area {
            padding: 17px 22px;
            border-top: 1px solid #edf0f2;
        }

        .input-tools {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f5f8fa;
            border-radius: 11px;
            padding: 7px 10px;
        }

        .input-tools input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 12px;
            padding: 8px 3px;
        }

        .input-tools button {
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 9px;
            background: #028EC5;
            color: white;
            cursor: pointer;
        }

        .input-tools button:hover {
            background: #0276a5;
        }

        .chat-note {
            font-size: 10px;
            color: #a0aaae;
            margin-top: 10px;
        }

        @media(max-width: 750px) {
            .navbar {
                height: auto;
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px;
            }

            .container {
                width: 94%;
                margin: 22px auto;
            }

            .chat-wrapper {
                grid-template-columns: 1fr;
                height: 700px;
            }

            .chat-sidebar {
                display: none;
            }

            .chat-header {
                padding: 14px;
            }

            .product-info {
                margin: 12px;
            }

            .messages {
                padding: 14px;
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
    </div>
</nav>

<main class="container">

    <div class="heading">
        <h1>Pesan</h1>
        <p>Diskusikan penawaran dan temukan kesepakatan terbaik.</p>
    </div>

    <section class="chat-wrapper">

        <aside class="chat-sidebar">
            <div class="sidebar-header">
                <h2>Pesan Masuk</h2>

                <div class="search-box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchChat" placeholder="Cari percakapan...">
                </div>
            </div>

            <div class="conversation-list" id="conversationList">

                <div class="conversation active"
                     data-name="Pengguna 01"
                     data-message="Apakah barangnya masih tersedia?">
                    <div class="avatar">01</div>
                    <div class="conversation-info">
                        <div class="conversation-top">
                            <h3>Pengguna 01</h3>
                            <span>10.30</span>
                        </div>
                        <p>Apakah barangnya masih tersedia?</p>
                    </div>
                </div>

                <div class="conversation"
                     data-name="Pengguna 02"
                     data-message="Saya tertarik dengan barang Anda.">
                    <div class="avatar">02</div>
                    <div class="conversation-info">
                        <div class="conversation-top">
                            <h3>Pengguna 02</h3>
                            <span>Kemarin</span>
                        </div>
                        <p>Saya tertarik dengan barang Anda.</p>
                    </div>
                </div>

                <div class="conversation"
                     data-name="Pengguna 03"
                     data-message="Bisa tukar tambah?">
                    <div class="avatar">03</div>
                    <div class="conversation-info">
                        <div class="conversation-top">
                            <h3>Pengguna 03</h3>
                            <span>Senin</span>
                        </div>
                        <p>Bisa tukar tambah?</p>
                    </div>
                </div>

            </div>
        </aside>

        <section class="chat-main">

            <header class="chat-header">
                <div class="user-info">
                    <div class="avatar" id="activeAvatar">01</div>
                    <div>
                        <h3 id="activeName">Pengguna 01</h3>
                        <span class="online">● Percakapan demo</span>
                    </div>
                </div>

                <div class="header-actions">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </div>
            </header>

            <div class="product-info">
                <img
                    src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200"
                    alt="Jaket denim"
                >
                <div>
                    <h4>Jaket Denim</h4>
                    <p>Estimasi nilai Rp150.000</p>
                </div>
            </div>

            <div class="messages" id="messages">
                <div class="date-divider">Hari ini</div>

                <div class="message received">
                    <div class="bubble">
                        Halo, apakah jaket denim ini masih tersedia?
                    </div>
                    <small>10.25</small>
                </div>

                <div class="message sent">
                    <div class="bubble">
                        Halo! Iya, barangnya masih tersedia.
                    </div>
                    <small>10.27 · Terkirim</small>
                </div>

                <div class="message received">
                    <div class="bubble">
                        Apakah bisa ditukar dengan sneakers?
                    </div>
                    <small>10.30</small>
                </div>
            </div>

            <div class="chat-input-area">
                <form id="chatForm">
                    <div class="input-tools">
                        <input
                            type="text"
                            id="messageInput"
                            placeholder="Tulis pesan..."
                            autocomplete="off"
                        >
                        <button type="submit" aria-label="Kirim pesan">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>

                <p class="chat-note">
                    Pastikan kesepakatan tukar tambah sudah jelas sebelum menyetujui transaksi.
                </p>
            </div>

        </section>

    </section>

</main>

<script>
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const messages = document.getElementById('messages');
    const searchChat = document.getElementById('searchChat');
    const conversations = document.querySelectorAll('.conversation');

    chatForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const text = messageInput.value.trim();

        if (text === '') return;

        const message = document.createElement('div');
        message.className = 'message sent';

        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = text;

        const time = document.createElement('small');
        time.textContent = 'Baru saja · Terkirim';

        message.appendChild(bubble);
        message.appendChild(time);

        messages.appendChild(message);

        messageInput.value = '';
        messages.scrollTop = messages.scrollHeight;
    });

    conversations.forEach(function(conversation) {
        conversation.addEventListener('click', function() {
            conversations.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            const name = this.dataset.name;
            const avatar = this.querySelector('.avatar').textContent;

            document.getElementById('activeName').textContent = name;
            document.getElementById('activeAvatar').textContent = avatar;
        });
    });

    searchChat.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();

        conversations.forEach(function(conversation) {
            const name = conversation.dataset.name.toLowerCase();
            conversation.style.display = name.includes(keyword) ? 'flex' : 'none';
        });
    });
</script>

</body>
</html>
