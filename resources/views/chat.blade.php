<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Tukar Tambah - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .chat-page { max-width: 1000px; margin: 42px auto; padding: 0 24px; }
        .chat-back { display: inline-block; color: var(--primary); font-weight: 700; margin-bottom: 18px; }
        .chat-panel { overflow: hidden; border: 1px solid var(--border); border-radius: 16px; background: white; box-shadow: var(--shadow); }
        .chat-header { display: flex; align-items: center; gap: 14px; padding: 22px 26px; border-bottom: 1px solid var(--border); }
        .chat-avatar { width: 44px; height: 44px; flex: 0 0 44px; display: grid; place-items: center; border-radius: 50%; background: #eaf7fc; color: var(--primary); font-weight: 800; }
        .chat-header h1 { font-size: 17px; }
        .chat-header p, .chat-status { color: var(--muted); font-size: 12px; }
        .chat-status { margin-left: auto; text-align: right; }
        .chat-status strong { display: block; color: var(--primary); margin-top: 4px; }
        .chat-summary { display: grid; grid-template-columns: 1fr auto 1fr auto; align-items: center; gap: 16px; padding: 18px 26px; background: var(--background); }
        .chat-summary span { display: block; color: var(--muted); font-size: 11px; margin-bottom: 5px; }
        .chat-summary strong { font-size: 13px; }
        .chat-messages { display: flex; flex-direction: column; gap: 15px; min-height: 260px; max-height: 460px; overflow-y: auto; padding: 24px 26px; }
        .chat-row { display: flex; align-items: flex-end; gap: 10px; }
        .chat-row--own { flex-direction: row-reverse; }
        .chat-bubble { max-width: min(75%, 520px); padding: 12px 15px; border-radius: 14px 14px 14px 3px; background: var(--background); }
        .chat-row--own .chat-bubble { border-radius: 14px 14px 3px 14px; background: #eaf7fc; }
        .chat-bubble p { overflow-wrap: anywhere; }
        .chat-bubble time { display: block; margin-top: 6px; color: var(--muted); font-size: 10px; text-align: right; }
        .chat-empty { margin: auto; color: var(--muted); text-align: center; padding: 30px 12px; }
        .chat-compose { padding: 18px 26px; border-top: 1px solid var(--border); }
        .chat-compose-row { display: flex; align-items: flex-end; gap: 12px; }
        .chat-compose textarea { flex: 1; min-height: 46px; max-height: 140px; padding: 12px; border: 1px solid var(--border); border-radius: 10px; resize: vertical; font: inherit; }
        .chat-compose button { border: 0; cursor: pointer; }
        .chat-error { color: #b42318; margin-top: 8px; font-size: 12px; }
        @media (max-width: 650px) {
            .chat-summary { grid-template-columns: 1fr; gap: 10px; }
            .chat-summary-arrow { display: none; }
            .chat-header, .chat-messages, .chat-compose { padding-left: 16px; padding-right: 16px; }
            .chat-status { font-size: 10px; }
            .chat-bubble { max-width: 85%; }
        }
    </style>
</head>
<body>
@include('partials.navbar')

<main class="chat-page">
    @if ($isDirectChat)
        <a href="{{ route('barang.show', $directBarang) }}" class="chat-back">← Kembali ke barang</a>
    @else
        <a href="{{ route('dashboard') }}" class="chat-back">← Kembali ke dashboard</a>
    @endif
    <section class="chat-panel" aria-label="{{ $isDirectChat ? 'Chat dengan pemilik barang' : 'Percakapan tukar tambah' }}">
        <header class="chat-header">
            <span class="chat-avatar" aria-hidden="true">{{ mb_substr($lawanChat?->nama ?? 'R', 0, 1) }}</span>
            <div>
                <p>{{ $isDirectChat ? 'Chat tentang barang' : 'Negosiasi dengan' }}</p>
                <h1>{{ $lawanChat?->nama ?? 'Pengguna ReWear' }}</h1>
            </div>
            <div class="chat-status">
                @if ($isDirectChat)
                    <span>Chat pemilik</span>
                    <strong>{{ $directBarang->nama_barang }}</strong>
                @else
                    <span>Pengajuan #{{ $pengajuan->id_pengajuan }}</span>
                    <strong>{{ $pengajuan->status_pengajuan ?? 'Menunggu' }}</strong>
                @endif
            </div>
        </header>

        <div class="chat-summary">
            @if ($isDirectChat)
                <div><span>Barang</span><strong>{{ $directBarang->nama_barang }}</strong></div>
                <div><span>Pemilik barang</span><strong>{{ $directBarang->pengguna?->nama ?? 'Pengguna ReWear' }}</strong></div>
            @else
                <div><span>Barang yang diminta</span><strong>{{ $pengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</strong></div>
                <span class="chat-summary-arrow" aria-hidden="true">↔</span>
                <div><span>Barang yang ditawarkan</span><strong>{{ $pengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</strong></div>
                <div><span>Uang tambahan</span><strong>Rp{{ number_format((float) $pengajuan->uang_tambahan, 0, ',', '.') }}</strong></div>
            @endif
        </div>

        <section id="chat-messages" class="chat-messages" aria-label="Riwayat pesan">
            @forelse ($pesan as $itemPesan)
                @php($isPesanSaya = (int) $itemPesan->id_pengguna === (int) $pengguna->id_pengguna)
                <article class="chat-row {{ $isPesanSaya ? 'chat-row--own' : '' }}">
                    @unless ($isPesanSaya)
                        <span class="chat-avatar" aria-hidden="true">{{ mb_substr($itemPesan->pengguna?->nama ?? 'R', 0, 1) }}</span>
                    @endunless
                    <div class="chat-bubble">
                        <p>{{ $itemPesan->isi_pesan }}</p>
                        <time>{{ $itemPesan->waktu_kirim?->format('H:i') ?? 'Baru saja' }}</time>
                    </div>
                </article>
            @empty
                <p class="chat-empty">Belum ada pesan. Mulai percakapan tentang pertukaran barang ini.</p>
            @endforelse
        </section>

        <form action="{{ $isDirectChat ? route('chat.store', $chat) : route('pengajuan.chat.store', $pengajuan) }}" method="POST" class="chat-compose">
            @csrf
            <label class="sr-only" for="isi_pesan">Tulis pesan</label>
            <div class="chat-compose-row">
                <textarea id="isi_pesan" name="isi_pesan" rows="1" maxlength="2000" placeholder="Tulis pesan..." required>{{ old('isi_pesan') }}</textarea>
                <button class="btn-primary" type="submit">Kirim</button>
            </div>
            @error('isi_pesan') <p class="chat-error">{{ $message }}</p> @enderror
        </form>
    </section>
</main>
<script>
    const messages = document.getElementById('chat-messages');
    if (messages) {
        messages.scrollTop = messages.scrollHeight;
    }
</script>
</body>
</html>
