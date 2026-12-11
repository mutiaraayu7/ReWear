<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">ReWear.</a>

    <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="{{ route('beranda') }}">Beranda</a>
        <a href="{{ route('catalog') }}">Katalog</a>
        <a href="{{ route('donation') }}">Transparansi Donasi</a>
    </nav>

    <div class="nav-actions">
        <a href="{{ route('wishlist') }}" class="nav-icon" aria-label="Wishlist">
            <i data-lucide="heart" aria-hidden="true"></i>
        </a>

        @auth
            <a href="{{ route('profile.edit') }}" class="nav-profile">
                <i data-lucide="user-round" aria-hidden="true"></i>
                <span>{{ auth()->user()->nama }}</span>
            </a>
            <a href="{{ route('dashboard') }}" class="nav-dashboard">
                <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                @csrf
                <button type="submit" class="nav-logout">
                    <i data-lucide="log-out" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-login">Masuk</a>
            <a href="{{ route('daftar') }}" class="nav-register">
                <i data-lucide="user-round-plus" aria-hidden="true"></i>
                <span>Daftar</span>
            </a>
        @endauth
    </div>
</header>
