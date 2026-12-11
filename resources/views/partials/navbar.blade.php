<header class="navbar rewear-navbar">
    <a href="{{ route('beranda') }}" class="logo">Re<span>Wear.</span></a>

    <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="{{ route('beranda') }}" @class(['is-active' => request()->routeIs('beranda')])>Beranda</a>
        <a href="{{ route('catalog') }}" @class(['is-active' => request()->routeIs('catalog', 'barang.show')])>Katalog</a>
        <a href="{{ route('donation') }}" @class(['is-active' => request()->routeIs('donation')])>Donasi</a>
        <a href="{{ route('wishlist') }}" @class(['is-active' => request()->routeIs('wishlist')])>Wishlist</a>
        <a href="{{ route('help') }}" @class(['is-active' => request()->routeIs('help')])>Bantuan</a>
    </nav>

    <div class="nav-actions">
        @auth
            <a href="{{ route('dashboard') }}" class="login">Dashboard</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="login">Admin</a>
            @endif
            <details class="rewear-account-menu">
                <summary>Akun</summary>
                <div class="rewear-account-menu-panel">
                    <a href="{{ route('pengajuan.index') }}">Pengajuan</a>
                    <a href="{{ route('chat.index') }}">Chat</a>
                    <a href="{{ route('transaksi') }}">Transaksi</a>
                    <a href="{{ route('profile.edit') }}">Profil</a>
                    <a href="{{ route('barang.create') }}">Upload Barang</a>
                    @include('partials.logout-form', ['buttonClass' => 'login'])
                </div>
            </details>
        @else
            <a href="{{ route('login') }}" class="login">Masuk</a>
            <a href="{{ route('daftar') }}" class="register">Daftar</a>
        @endauth
    </div>
</header>
