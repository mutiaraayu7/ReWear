<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Saya - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .transaction-page { max-width: 1100px; min-height: 70vh; margin: 45px auto; padding: 0 24px; }
        .transaction-heading { margin-bottom: 24px; }
        .transaction-heading h1 { font-family: 'Playfair Display', serif; font-size: 36px; }
        .transaction-card { display:grid;grid-template-columns:110px 1fr auto;gap:18px;align-items:center;padding:18px;margin-bottom:14px;background:white;border:1px solid var(--border);border-radius:13px }
        .transaction-card img { width:110px;height:110px;object-fit:cover;border-radius:10px }
        .transaction-info p { color:var(--muted);margin:5px 0 }
        .transaction-status { padding:8px 12px;border-radius:20px;background:#eaf7fc;color:var(--primary);font-size:12px;font-weight:800 }
        .transaction-empty { padding:50px;text-align:center;background:white;border:1px solid var(--border);border-radius:13px;color:var(--muted) }
        @media(max-width:650px){.transaction-card{grid-template-columns:74px 1fr}.transaction-card img{width:74px;height:74px}.transaction-status{grid-column:2}}
    </style>
</head>
<body>
@include('partials.navbar')
<main class="transaction-page">
    @if (session('success'))
        <p class="dashboard-notice" role="status" style="margin-bottom:18px;padding:13px 16px;border-radius:9px;background:#eaf8f0;color:#23764b">{{ session('success') }}</p>
    @endif
    <section class="transaction-heading">
        <p class="eyebrow">AKTIVITAS TRANSAKSI</p>
        <h1>Transaksi Saya</h1>
        <p style="color:var(--muted)">Pantau transaksi tukar tambah yang sudah dibuat.</p>
    </section>
    @forelse ($transaksi as $itemTransaksi)
        @php($pengajuan = $itemTransaksi->pengajuan)
        <article class="transaction-card">
            <img src="{{ $pengajuan->barangDiminta?->foto_url }}" alt="{{ $pengajuan->barangDiminta?->nama_barang }}">
            <div class="transaction-info">
                <h3>{{ $pengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                <p>Ditawarkan: {{ $pengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                <p>Uang tambahan: Rp{{ number_format((float) $itemTransaksi->uang_tambahan, 0, ',', '.') }}</p>
                <p>Total pembayaran: Rp{{ number_format((float) $itemTransaksi->total_bayar, 0, ',', '.') }}</p>
            </div>
            <div>
                <span class="transaction-status">{{ $itemTransaksi->status_transaksi }}</span>
                <div style="margin-top:12px">
                    <a class="btn-primary" href="{{ route('transaksi.show', $itemTransaksi) }}">Detail</a>
                </div>
            </div>
        </article>
    @empty
        <div class="transaction-empty">
            <h2>Belum ada transaksi</h2>
            <p>Setujui pengajuan dan selesaikan checkout untuk membuat transaksi.</p>
            <a href="{{ route('dashboard') }}" class="btn-primary" style="display:inline-block;margin-top:16px">Buka Dashboard</a>
        </div>
    @endforelse
</main>
</body>
</html>
