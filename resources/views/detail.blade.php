<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $barang->nama_barang }} - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .detail-page { max-width: 1120px; margin: 48px auto; padding: 0 25px; }
        .detail-back { display: inline-block; color: var(--primary); font-weight: 700; margin-bottom: 22px; }
        .detail-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 42px; align-items: start; }
        .detail-photo { width: 100%; max-height: 540px; object-fit: cover; border-radius: 16px; background: var(--background); }
        .detail-information h1 { font-family: 'Playfair Display', serif; font-size: 38px; margin: 10px 0 18px; }
        .detail-information p { color: var(--muted); margin: 10px 0; }
        .detail-value { color: var(--pink) !important; font-size: 21px; font-weight: 800; }
        .detail-description { margin: 26px 0; }
        .trade-form { margin-top: 18px; padding: 22px; background: var(--background); border-radius: 12px; }
        .trade-form label { display: block; margin: 13px 0 7px; font-weight: 700; }
        .trade-form select, .trade-form input { width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; }
        .detail-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
        .trade-status { margin-top: 18px; padding: 14px 16px; background: var(--background); border-radius: 10px; }
        .trade-status p { margin: 4px 0; }
        .item-activity { max-width: 1120px; margin: 0 auto 55px; padding: 0 25px; }
        .item-activity-grid { display: grid; gap: 12px; }
        .item-activity-disclosure { margin-top: 14px; padding: 16px 18px; background: white; border: 1px solid var(--border); border-radius: 12px; }
        .item-activity-disclosure summary { cursor: pointer; font-weight: 700; }
        .item-request-card { display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 16px; padding: 18px; background: white; border: 1px solid var(--border); border-radius: 12px; }
        .item-request-card p { color: var(--muted); margin-top: 4px; }
        .item-request-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .item-request-status { color: var(--primary); font-size: 12px; font-weight: 800; }
        .btn-deal { border: 0; border-radius: 8px; padding: 11px 16px; background: #eaf8f0; color: #23764b; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        @media (max-width: 700px) { .detail-layout { grid-template-columns: 1fr; } .detail-information h1 { font-size: 30px; } }
    </style>
</head>
<body>
@include('partials.navbar')

<main class="detail-page">
    <a href="{{ route('catalog') }}" class="detail-back">← Kembali ke katalog</a>
    <section class="detail-layout">
        <img class="detail-photo" src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}">
        <div class="detail-information">
            <span class="product-category">{{ $barang->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
            <h1>{{ $barang->nama_barang }}</h1>
            <p>Pemilik: {{ $barang->pengguna?->nama ?? 'Pengguna ReWear' }}</p>
            <p>Kondisi: {{ $barang->kondisi ?: 'Belum diisi' }}</p>
            <p>Jumlah tersedia: {{ $barang->jumlah }}</p>
            <p class="detail-value">{{ number_format((float) $barang->nilai_barang, 0, ',', '.') }} poin</p>
            <div class="detail-description">
                <h2>Deskripsi Barang</h2>
                <p>{{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
            </div>

            @if (! auth()->check() || (int) $barang->id_pengguna !== (int) auth()->user()->id_pengguna)
                <div class="detail-actions">
                    @auth
                        @if ($directChats->isNotEmpty())
                            <a class="btn-primary" href="{{ route('chat.show', $directChats->first()) }}">Chat Pemilik</a>
                        @else
                            <form action="{{ route('barang.chat.store', $barang) }}" method="POST">
                                @csrf
                                <button class="btn-primary" type="submit" style="border:0;cursor:pointer">Chat Pemilik</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Chat Pemilik</a>
                    @endauth
                </div>
            @endif

            @auth
                @if ((int) $barang->id_pengguna !== (int) auth()->user()->id_pengguna && $pengajuanSaya->isNotEmpty())
                    @php($pengajuanAktif = $pengajuanSaya->first())
                    <div class="trade-status">
                        <strong>Pengajuan: {{ $pengajuanAktif->status_pengajuan }}</strong>
                        <p>Barang yang kamu tawarkan: {{ $pengajuanAktif->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                        @if ($pengajuanAktif->status_pengajuan === 'Disetujui' && ! $pengajuanAktif->transaksi)
                            <a class="btn-primary" href="{{ route('transaksi.checkout', $pengajuanAktif) }}">Checkout &amp; Buat Transaksi</a>
                        @elseif ($pengajuanAktif->transaksi)
                            <a class="btn-primary" href="{{ route('transaksi.show', $pengajuanAktif->transaksi) }}">Lihat Transaksi</a>
                        @endif
                    </div>
                @elseif ((int) $barang->id_pengguna !== (int) auth()->user()->id_pengguna && $barangSaya->isNotEmpty())
                    <form action="{{ route('pengajuan.store', $barang) }}" method="POST" class="trade-form">
                        @csrf
                        <h2>Ajukan Tukar Tambah</h2>
                        <label for="id_barang_ditawarkan">Pilih barang yang ditawarkan</label>
                        <select id="id_barang_ditawarkan" name="id_barang_ditawarkan" required>
                            <option value="">Pilih barang</option>
                            @foreach ($barangSaya as $barangMilikSaya)
                                <option value="{{ $barangMilikSaya->id_barang }}">{{ $barangMilikSaya->nama_barang }}</option>
                            @endforeach
                        </select>
                        <label for="uang_tambahan">Uang tambahan (opsional)</label>
                        <input id="uang_tambahan" name="uang_tambahan" type="number" min="0" step="0.01" value="0">
                        <button class="btn-primary" type="submit">Kirim Pengajuan</button>
                    </form>
                @else
                    @if ((int) $barang->id_pengguna !== (int) auth()->user()->id_pengguna)
                        <p>Tambahkan barang milikmu terlebih dahulu untuk mengajukan pertukaran.</p>
                        <a href="{{ route('barang.create') }}" class="btn-primary">Upload Barang</a>
                    @endif
                @endif
            @endauth
        </div>
    </section>

    @auth
        @if (
            (int) $barang->id_pengguna === (int) auth()->user()->id_pengguna
            && ($pengajuanMasuk->isNotEmpty() || $directChats->isNotEmpty())
        )
            <section class="item-activity" aria-labelledby="incoming-request-title">
                @if ($pengajuanMasuk->isNotEmpty())
                    <details class="item-activity-disclosure">
                        <summary id="incoming-request-title">Lihat {{ $pengajuanMasuk->count() }} pengajuan untuk barang ini</summary>
                        <div class="item-activity-grid" style="margin-top:14px">
                            @foreach ($pengajuanMasuk as $itemPengajuan)
                                <article class="item-request-card">
                                    <div>
                                        <h3>{{ $itemPengajuan->pengguna?->nama ?? 'Pengguna ReWear' }}</h3>
                                        <p>Menawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                                        @if ((float) $itemPengajuan->uang_tambahan > 0)
                                            <p>Uang tambahan: Rp{{ number_format((float) $itemPengajuan->uang_tambahan, 0, ',', '.') }}</p>
                                        @endif
                                    </div>
                                    <div class="item-request-actions">
                                        <span class="item-request-status">{{ $itemPengajuan->status_pengajuan }}</span>
                                        <a class="btn-primary" href="{{ route('pengajuan.chat.show', $itemPengajuan) }}">Buka Chat</a>
                                        @if ($itemPengajuan->status_pengajuan === 'Menunggu')
                                            <form action="{{ route('pengajuan.deal', $itemPengajuan) }}" method="POST" onsubmit="return confirm('Setujui pengajuan ini?')">
                                                @csrf
                                                <button class="btn-deal" type="submit">Terima Deal</button>
                                            </form>
                                        @elseif ($itemPengajuan->transaksi)
                                            <a class="btn-primary" href="{{ route('transaksi.show', $itemPengajuan->transaksi) }}">Lihat Transaksi</a>
                                        @elseif ($itemPengajuan->status_pengajuan === 'Disetujui')
                                            <span class="item-request-status">Pengaju akan melanjutkan checkout.</span>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </details>
                @endif
                @if ($directChats->isNotEmpty())
                    <details class="item-activity-disclosure">
                        <summary>Lihat {{ $directChats->count() }} chat langsung tentang barang ini</summary>
                        <div class="item-activity-grid" style="margin-top:14px">
                            @foreach ($directChats as $directChat)
                                <article class="item-request-card">
                                    <div>
                                        <h3>{{ $directChat->penggunaPemulai?->nama ?? 'Pengguna ReWear' }}</h3>
                                        <p>{{ $directChat->pesanChat->first()?->isi_pesan ?? 'Belum ada pesan.' }}</p>
                                    </div>
                                    <a class="btn-primary" href="{{ route('chat.show', $directChat) }}">Buka Chat</a>
                                </article>
                            @endforeach
                        </div>
                    </details>
                @endif
            </section>
        @endif
    @endauth
</main>
</body>
</html>
