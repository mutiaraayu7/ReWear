<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .chat-list-page { max-width:900px;min-height:70vh;margin:45px auto;padding:0 24px }
        .chat-list-heading { margin-bottom:24px }
        .chat-list-heading h1 { font-family:'Playfair Display',serif;font-size:36px }
        .chat-list-card { display:flex;justify-content:space-between;gap:18px;align-items:center;padding:18px;margin-bottom:12px;background:white;border:1px solid var(--border);border-radius:13px }
        .chat-list-card p { color:var(--muted);margin-top:5px }
        .chat-list-empty { padding:45px;text-align:center;background:white;border:1px solid var(--border);border-radius:13px;color:var(--muted) }
    </style>
</head>
<body>
@include('partials.navbar')
<main class="chat-list-page">
    <section class="chat-list-heading">
        <p class="eyebrow">PESAN</p>
        <h1>Chat Pengajuan</h1>
    </section>
    @foreach ($directChats as $directChat)
        @php
            $lawan = (int) $directChat->id_pengguna_pemulai === (int) $pengguna->id_pengguna
                ? $directChat->barang?->pengguna
                : $directChat->penggunaPemulai;
            $pesanTerakhir = $directChat->pesanChat->first();
        @endphp
        <article class="chat-list-card">
            <div>
                <h3>{{ $lawan?->nama ?? 'Pengguna ReWear' }}</h3>
                <p>Chat tentang {{ $directChat->barang?->nama_barang ?? 'barang tidak tersedia' }}</p>
                <p>{{ $pesanTerakhir?->isi_pesan ?? 'Belum ada pesan. Mulai percakapan.' }}</p>
            </div>
            <a class="btn-primary" href="{{ route('chat.show', $directChat) }}">Buka Chat</a>
        </article>
    @endforeach
    @forelse ($percakapan as $itemPengajuan)
        @php
            $lawan = (int) $itemPengajuan->id_pengguna === (int) $pengguna->id_pengguna
                ? $itemPengajuan->barangDiminta?->pengguna
                : $itemPengajuan->pengguna;
            $pesanTerakhir = $itemPengajuan->chat?->pesanChat->first();
        @endphp
        <article class="chat-list-card">
            <div>
                <h3>{{ $lawan?->nama ?? 'Pengguna ReWear' }}</h3>
                <p>{{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang ditawarkan' }} ↔ {{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang diminta' }}</p>
                <p>{{ $pesanTerakhir?->isi_pesan ?? 'Belum ada pesan. Mulai percakapan.' }}</p>
            </div>
            <a class="btn-primary" href="{{ route('pengajuan.chat.show', $itemPengajuan) }}">Buka Chat</a>
        </article>
    @empty
        <div class="chat-list-empty">
            <h2>Belum ada percakapan</h2>
            <p>Kirim pengajuan atau tunggu pengajuan masuk untuk memulai chat.</p>
            <a href="{{ route('pengajuan.index') }}" class="btn-primary" style="display:inline-block;margin-top:16px">Lihat Pengajuan</a>
        </div>
    @endforelse
</main>
</body>
</html>
