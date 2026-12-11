<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ReWear')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    @include('partials.navbar')

    @if (session('success'))
        <div class="container" role="status">
            <p class="form-success">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="container" role="alert">
            <ul class="form-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

    <footer class="footer">
        <p>© {{ now()->year }} ReWear. Barang Lama, Cerita Baru.</p>
    </footer>

    <script>
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
