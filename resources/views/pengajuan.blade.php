<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Tukar Tambah - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pengajuan-page { max-width: 1000px; min-height:70vh; margin:45px auto; padding:0 24px }
        .pengajuan-heading { margin-bottom:24px }
        .pengajuan-heading h1 { font-family:'Playfair Display',serif;font-size:36px }
        .pengajuan-section { margin-top:32px }
        .pengajuan-card { display:flex;justify-content:space-between;gap:18px;align-items:center;padding:18px;margin-bottom:12px;background:white;border:1px solid var(--border);border-radius:13px }
        .pengajuan-card p { color:var(--muted);margin-top:5px }
        .pengajuan-actions { display:flex;align-items:center;gap:10px;flex-wrap:wrap }
        .pengajuan-status { padding:7px 11px;border-radius:20px;background:#eaf7fc;color:var(--primary);font-size:12px;font-weight:800 }
        .pengajuan-empty { padding:24px;background:white;border:1px solid var(--border);border-radius:13px;color:var(--muted) }
        @media(max-width:650px){.pengajuan-card{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
@include('partials.navbar')
<main class="pengajuan-page">
    @if (session('success'))
        <p role="status" style="margin-bottom:18px;padding:13px 16px;border-radius:9px;background:#eaf8f0;color:#23764b">{{ session('success') }}</p>
    @endif
    <section class="pengajuan-heading">
        <p class="eyebrow">TUKAR TAMBAH</p>
        <h1>Pengajuan Saya</h1>
    </section>

    <section class="pengajuan-section">
        <h2>Pengajuan Masuk</h2>
        @forelse ($pengajuanMasuk as $itemPengajuan)
            <article class="pengajuan-card">
                <div>
                    <h3>{{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                    <p>Pengaju: {{ $itemPengajuan->pengguna?->nama ?? 'Pengguna ReWear' }}</p>
                    <p>Ditawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                </div>
                <div class="pengajuan-actions">
                    <span class="pengajuan-status">{{ $itemPengajuan->status_pengajuan }}</span>
                    <a class="btn-primary" href="{{ route('pengajuan.chat.show', $itemPengajuan) }}">Chat</a>
                    @if ($itemPengajuan->status_pengajuan === 'Menunggu')
                        <form action="{{ route('pengajuan.deal', $itemPengajuan) }}" method="POST" onsubmit="return confirm('Setujui pengajuan ini?')">
                            @csrf
                            <button type="submit" class="btn-primary" style="border:0">Terima Deal</button>
                        </form>
                    @elseif ($itemPengajuan->transaksi)
                        <a class="btn-primary" href="{{ route('transaksi.show', $itemPengajuan->transaksi) }}">Lihat Transaksi</a>
                    @elseif ($itemPengajuan->status_pengajuan === 'Disetujui' && ! $itemPengajuan->transaksi)
                        <span class="pengajuan-status">Pengaju akan melanjutkan checkout</span>
                    @endif
                </div>
            </article>
        @empty
            <p class="pengajuan-empty">Belum ada pengajuan masuk untuk barangmu.</p>
        @endforelse
    </section>

    <section class="pengajuan-section">
        <h2>Pengajuan yang Saya Kirim</h2>
        @forelse ($pengajuanKeluar as $itemPengajuan)
            <article class="pengajuan-card">
                <div>
                    <h3>{{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                    <p>Barang ditawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                    <p>Pemilik: {{ $itemPengajuan->barangDiminta?->pengguna?->nama ?? 'Pengguna ReWear' }}</p>
                </div>
                <div class="pengajuan-actions">
                    <span class="pengajuan-status">{{ $itemPengajuan->status_pengajuan }}</span>
                    <a class="btn-primary" href="{{ route('pengajuan.chat.show', $itemPengajuan) }}">Chat</a>
                    @if ($itemPengajuan->status_pengajuan === 'Disetujui' && ! $itemPengajuan->transaksi)
                        <a class="btn-primary" href="{{ route('transaksi.checkout', $itemPengajuan) }}">Checkout &amp; Buat Transaksi</a>
                    @elseif ($itemPengajuan->transaksi)
                        <a class="btn-primary" href="{{ route('transaksi.show', $itemPengajuan->transaksi) }}">Lihat Transaksi</a>
                    @endif
                </div>
            </article>
        @empty
            <p class="pengajuan-empty">Belum ada pengajuan yang kamu kirim.</p>
        @endforelse
    </section>
</main>
</body>
</html>
