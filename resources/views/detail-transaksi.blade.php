<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .detail-transaction-page { max-width: 1000px; margin: 45px auto; padding: 0 24px 50px; }
        .detail-transaction-grid { display:grid;grid-template-columns:1.5fr 1fr;gap:20px;margin-top:22px }
        .detail-transaction-card { padding:22px;background:white;border:1px solid var(--border);border-radius:14px;margin-bottom:16px }
        .detail-transaction-card h2 { font-size:18px;margin-bottom:14px }
        .detail-transaction-product { display:flex;gap:16px;align-items:center }
        .detail-transaction-product img { width:110px;height:110px;object-fit:cover;border-radius:10px }
        .detail-transaction-row { display:flex;justify-content:space-between;gap:14px;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px }
        .detail-transaction-row span:first-child { color:var(--muted) }
        @media(max-width:700px){.detail-transaction-grid{grid-template-columns:1fr}.detail-transaction-product img{width:82px;height:82px}}
    </style>
</head>
<body>
@include('partials.navbar')
<main class="detail-transaction-page">
    @php($pengajuan = $transaksi->pengajuan)
    <p class="eyebrow">ID RW-{{ str_pad((string) $transaksi->id_transaksi, 6, '0', STR_PAD_LEFT) }}</p>
    <h1 style="font-family:'Playfair Display',serif">Detail Transaksi</h1>
    <div class="detail-transaction-grid">
        <section>
            <div class="detail-transaction-card">
                <h2>Barang yang Ditukar</h2>
                <div class="detail-transaction-product">
                    <img src="{{ $pengajuan->barangDiminta?->foto_url }}" alt="{{ $pengajuan->barangDiminta?->nama_barang }}">
                    <div>
                        <h3>{{ $pengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                        <p style="color:var(--muted);margin-top:6px">Ditawarkan: {{ $pengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                    </div>
                </div>
            </div>
            <div class="detail-transaction-card">
                <h2>Rincian Pembayaran</h2>
                <div class="detail-transaction-row"><span>Uang tambahan</span><strong>Rp{{ number_format((float) $transaksi->uang_tambahan, 0, ',', '.') }}</strong></div>
                <div class="detail-transaction-row"><span>Ongkir dua arah</span><strong>Rp{{ number_format((float) $transaksi->biaya_pengiriman, 0, ',', '.') }}</strong></div>
                <div class="detail-transaction-row"><span>Biaya proteksi</span><strong>Rp{{ number_format((float) $transaksi->biaya_proteksi, 0, ',', '.') }}</strong></div>
                <div class="detail-transaction-row"><span>Donasi</span><strong>Rp{{ number_format((float) $transaksi->jumlah_donasi, 0, ',', '.') }}</strong></div>
                <div class="detail-transaction-row"><span>Total</span><strong style="color:var(--primary)">Rp{{ number_format((float) $transaksi->total_bayar, 0, ',', '.') }}</strong></div>
            </div>
            <div class="detail-transaction-card">
                <h2>Status Pembayaran</h2>
                <p style="font-weight:800">{{ $transaksi->status_pembayaran }}</p>
                @if (session('error'))
                    <p role="alert" style="margin-top:10px;color:#b42318">{{ session('error') }}</p>
                @endif
                @if ((int) $pengajuan->id_pengguna === (int) $pengguna->id_pengguna && in_array($transaksi->status_pembayaran, ['Belum Dibayar', 'Gagal', 'Kadaluarsa', 'Menunggu Pembayaran'], true) && $transaksi->status_transaksi === 'Diproses')
                    <form action="{{ route('transaksi.payment', $transaksi) }}" method="POST" style="margin-top:14px">
                        @csrf
                        <button class="btn-primary" type="submit" style="border:0">Bayar / Lanjutkan Pembayaran</button>
                    </form>
                @endif
            </div>
            <div class="detail-transaction-card">
                <h2>Pengiriman Dua Arah</h2>
                @foreach ($transaksi->pengiriman as $pengiriman)
                    <div style="padding:12px 0;border-bottom:1px solid var(--border)">
                        <strong>{{ $pengiriman->arah_pengiriman === 'barang_diminta' ? 'Barang diminta' : 'Barang ditawarkan' }}</strong>
                        <p style="margin-top:6px">{{ $pengiriman->nama_barang }} · {{ number_format($pengiriman->berat_gram) }} gram</p>
                        <p>{{ strtoupper($pengiriman->courier_company) }} {{ strtoupper($pengiriman->courier_type) }} · Rp{{ number_format($pengiriman->biaya_pengiriman, 0, ',', '.') }}</p>
                        <p>Status: {{ $pengiriman->status_pengiriman }}</p>
                        @if ($pengiriman->waybill_id)
                            <p>Resi: {{ $pengiriman->waybill_id }}</p>
                        @elseif ($pengiriman->tracking_id)
                            <p>Tracking: {{ $pengiriman->tracking_id }}</p>
                        @endif
                        @if ($pengiriman->harga_aktual !== null && (int) $pengiriman->harga_aktual !== (int) $pengiriman->biaya_pengiriman)
                            <p style="color:#b54708">Ongkir aktual Biteship: Rp{{ number_format($pengiriman->harga_aktual, 0, ',', '.') }}. Perbedaan perlu ditinjau admin.</p>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="detail-transaction-card">
                <h2>Alamat penerima</h2>
                <p>{{ $transaksi->alamat_pengiriman }}</p>
            </div>
        </section>
        <aside>
            <div class="detail-transaction-card">
                <h2>Status Transaksi</h2>
                <p style="color:var(--primary);font-weight:800">{{ $transaksi->status_transaksi }}</p>
            </div>
            <div class="detail-transaction-card">
                <h2>Hubungi Pengguna</h2>
                <p style="color:var(--muted);margin-bottom:12px">Gunakan chat untuk koordinasi dengan peserta transaksi.</p>
                <a class="btn-primary" href="{{ route('pengajuan.chat.show', $pengajuan) }}">Buka Chat</a>
            </div>
        </aside>
    </div>
</main>
</body>
</html>
