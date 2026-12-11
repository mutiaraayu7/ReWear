<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .dashboard-page { min-height: 75vh; padding: 55px 8%; background: var(--background); }
        .dashboard-heading { margin-bottom: 28px; }
        .dashboard-heading h1 { font-family: 'Playfair Display', serif; font-size: 36px; }
        .dashboard-heading p, .activity-card p { color: var(--muted); }
        .dashboard-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin: 28px 0 42px; }
        .dashboard-stat, .activity-card { background: white; border: 1px solid var(--border); border-radius: 13px; padding: 22px; }
        .dashboard-stat span { color: var(--muted); font-size: 13px; }
        .dashboard-stat strong { display: block; color: var(--primary); font-size: 28px; margin-top: 6px; }
        .activity-section { margin: 30px 0; }
        .activity-section h2 { font-family: 'Playfair Display', serif; margin-bottom: 15px; }
        .activity-card { margin-bottom: 12px; }
        .activity-card h3 { margin-bottom: 9px; }
        .activity-card p { margin: 5px 0; }
        .activity-actions { display: flex; gap: 12px; align-items: center; margin-top: 15px; }
        .empty-activity { color: var(--muted); padding: 18px 0; }
        .dashboard-notice { margin-bottom: 18px; padding: 13px 16px; border-radius: 9px; background: #eaf8f0; color: #23764b; }
        .dashboard-errors { margin-bottom: 18px; padding: 13px 16px; border-radius: 9px; background: #fff0f0; color: #a83232; }
        .dashboard-item { display: flex; align-items: center; gap: 18px; }
        .dashboard-item img { width: 100px; height: 100px; flex: 0 0 100px; object-fit: cover; border-radius: 9px; background: var(--background); }
        .dashboard-item-info { flex: 1; }
        .dashboard-item-actions { display: flex; align-items: center; gap: 10px; margin-top: 14px; }
        .btn-deal, .btn-delete { border: 0; border-radius: 8px; padding: 11px 16px; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-deal { background: #eaf8f0; color: #23764b; }
        .btn-delete { background: #fff0f0; color: #a83232; }
        .btn-deal:hover { background: #d8f1e2; }
        .btn-delete:hover { background: #ffe0e0; }
        .deal-error { margin: 0 0 18px; color: #a83232; }
        @media (max-width: 700px) {
            .dashboard-page { padding: 40px 6%; }
            .dashboard-stats { grid-template-columns: 1fr; }
            .activity-actions { flex-wrap: wrap; }
            .dashboard-item { align-items: flex-start; }
            .dashboard-item img { width: 72px; height: 72px; flex-basis: 72px; }
            .dashboard-item-actions { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
@include('partials.navbar')

<main class="dashboard-page">
    @if (session('success'))
        <p class="dashboard-notice" role="status">{{ session('success') }}</p>
    @endif
    @if ($errors->has('deal'))
        <p class="deal-error" role="alert">{{ $errors->first('deal') }}</p>
    @endif

    <section class="dashboard-heading">
        <p class="eyebrow">AKTIVITAS KAMU</p>
        <h1>Halo, {{ $pengguna->nama }}</h1>
        <p>Pantau pengajuan tukar tambah barangmu.</p>
    </section>

    <section class="dashboard-stats" aria-label="Ringkasan pengajuan">
        <div class="dashboard-stat"><span>Total Pengajuan</span><strong>{{ $totalPengajuan }}</strong></div>
        <div class="dashboard-stat"><span>Menunggu</span><strong>{{ $pengajuanMenunggu }}</strong></div>
        <div class="dashboard-stat"><span>Disetujui</span><strong>{{ $pengajuanDisetujui }}</strong></div>
    </section>

    <section class="activity-section">
        <h2>Barang yang Kamu Unggah</h2>
        @forelse ($barangSaya as $itemBarang)
            <article class="activity-card dashboard-item">
                <img src="{{ $itemBarang->foto_url }}" alt="{{ $itemBarang->nama_barang }}">
                <div class="dashboard-item-info">
                    <h3>{{ $itemBarang->nama_barang }}</h3>
                    <p>{{ $itemBarang->kategori?->nama_kategori ?? 'Tanpa kategori' }} · {{ $itemBarang->kondisi ?: 'Kondisi belum diisi' }}</p>
                    <div class="dashboard-item-actions">
                        <a class="btn-primary" href="{{ route('barang.show', $itemBarang) }}">Lihat Barang</a>
                        <form action="{{ route('barang.destroy', $itemBarang) }}" method="POST" onsubmit="return confirm('Hapus unggahan ini dari katalog?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" type="submit">Hapus Unggahan</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="empty-activity">Kamu belum mengunggah barang yang tersedia.</p>
        @endforelse
    </section>

    <section class="activity-section">
        <h2>Pengajuan untuk Barangmu</h2>
        @forelse ($pengajuanMasuk as $itemPengajuan)
            <article class="activity-card">
                <h3>{{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                <p>Pengaju: {{ $itemPengajuan->pengguna?->nama ?? 'Pengguna ReWear' }}</p>
                <p>Barang yang ditawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                <p>Status: {{ $itemPengajuan->status_pengajuan ?? 'Menunggu' }}</p>
                <div class="activity-actions">
                    <a class="btn-primary" href="{{ route('pengajuan.chat.show', $itemPengajuan) }}">Buka Chat</a>
                    @if ($itemPengajuan->status_pengajuan === 'Menunggu')
                        <form action="{{ route('pengajuan.deal', $itemPengajuan) }}" method="POST" onsubmit="return confirm('Setujui pengajuan tukar tambah ini?')">
                            @csrf
                            <button class="btn-deal" type="submit">Deal</button>
                        </form>
                    @endif
                    @if ($itemPengajuan->transaksi)
                        <a class="btn-primary" href="{{ route('transaksi.show', $itemPengajuan->transaksi) }}">Lihat Transaksi</a>
                    @elseif ($itemPengajuan->status_pengajuan === 'Disetujui')
                        <p>Deal disetujui. Pengaju akan melanjutkan checkout untuk membuat transaksi.</p>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty-activity">Belum ada pengajuan untuk barangmu.</p>
        @endforelse
    </section>

    <section class="activity-section">
        <h2>Riwayat Pengajuan</h2>
        @forelse ($pengajuan as $itemPengajuan)
            <article class="activity-card">
                <h3>{{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                <p>Barang yang ditawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                <p>Status: {{ $itemPengajuan->status_pengajuan ?? 'Menunggu' }}</p>
                <div class="activity-actions">
                    <a class="btn-primary" href="{{ route('pengajuan.chat.show', $itemPengajuan) }}">Buka Chat</a>
                    @if ($itemPengajuan->transaksi)
                        <span>Status transaksi: {{ $itemPengajuan->transaksi->status_transaksi }}</span>
                    @elseif ($itemPengajuan->status_pengajuan === 'Disetujui')
                        <a class="btn-primary" href="{{ route('transaksi.checkout', $itemPengajuan) }}">Checkout &amp; Buat Transaksi</a>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty-activity">Belum ada pengajuan. <a href="{{ route('catalog') }}">Jelajahi katalog</a>.</p>
        @endforelse
    </section>
</main>
<footer class="footer"><p>© {{ now()->year }} ReWear. Barang Lama, Cerita Baru.</p></footer>
</body>
</html>
