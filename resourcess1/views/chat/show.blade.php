@extends('layouts.app')

@section('title', 'Chat Tukar Tambah - ReWear')

@section('content')
    <main class="chat-page">
        <div class="chat-page-heading">
            <a href="{{ route('dashboard') }}" class="chat-back-link">
                <i data-lucide="arrow-left" aria-hidden="true"></i>
                Kembali ke dashboard
            </a>
            <span class="chat-page-label">REWEAR · RUANG NEGOSIASI</span>
        </div>

        <section class="chat-panel" aria-label="Percakapan tukar tambah">
            <header class="chat-header">
                <span class="chat-header-avatar">
                    <i data-lucide="user-round" aria-hidden="true"></i>
                </span>
                <div class="chat-header-user">
                    <span>Negosiasi dengan</span>
                    <h1>{{ $lawanChat?->nama ?? 'Pengguna ReWear' }}</h1>
                </div>
                <div class="chat-request-status">
                    <span>Pengajuan #{{ $pengajuan->id_pengajuan }}</span>
                    <strong>{{ $pengajuan->status_pengajuan ?? 'Menunggu' }}</strong>
                </div>
            </header>

            <div class="chat-trade-summary">
                <div class="chat-summary-item">
                    <span>Barang yang diminta</span>
                    <strong>{{ $pengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</strong>
                </div>
                <span class="chat-summary-arrow" aria-hidden="true">
                    <i data-lucide="arrow-left-right"></i>
                </span>
                <div class="chat-summary-item">
                    <span>Barang yang ditawarkan</span>
                    <strong>{{ $pengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</strong>
                </div>
                <div class="chat-summary-cash">
                    <span>Uang tambahan</span>
                    <strong>Rp{{ number_format((float) $pengajuan->uang_tambahan, 0, ',', '.') }}</strong>
                </div>
            </div>

            <section id="chat-messages" class="chat-messages" aria-label="Riwayat pesan">
                @forelse ($pesan as $itemPesan)
                    @php($isPesanSaya = (int) $itemPesan->id_pengguna === (int) $pengguna->id_pengguna)
                    <article class="chat-row {{ $isPesanSaya ? 'chat-row--own' : 'chat-row--other' }}">
                        <span class="chat-avatar" aria-hidden="true">
                            <i data-lucide="user-round"></i>
                        </span>
                        <div class="chat-message-body">
                            @unless ($isPesanSaya)
                                <span class="chat-sender">{{ $itemPesan->pengguna?->nama ?? 'Pengguna ReWear' }}</span>
                            @endunless
                            <div class="chat-bubble">
                                <p>{{ $itemPesan->isi_pesan }}</p>
                                <time>{{ $itemPesan->waktu_kirim?->format('H:i') ?? 'Baru saja' }}</time>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="chat-empty-state">
                        <span class="chat-empty-icon">
                            <i data-lucide="messages-square" aria-hidden="true"></i>
                        </span>
                        <strong>Belum ada pesan</strong>
                        <p>Mulai negosiasi dengan menyapa dan membahas barang yang ingin ditukar.</p>
                    </div>
                @endforelse
            </section>

            <form action="{{ route('pengajuan.chat.store', $pengajuan) }}" method="POST" class="chat-compose">
                @csrf
                <label for="isi_pesan" class="sr-only">Tulis pesan</label>
                <div class="chat-compose-row">
                    <textarea id="isi_pesan" name="isi_pesan" rows="1" maxlength="2000" placeholder="Tulis pesan..." required>{{ old('isi_pesan') }}</textarea>
                    <button type="submit" class="chat-send-button" aria-label="Kirim pesan">
                        <span>Kirim</span>
                        <i data-lucide="send" aria-hidden="true"></i>
                    </button>
                </div>
                @error('isi_pesan')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                <p class="chat-compose-hint">Jaga komunikasi tetap sopan dan bahas detail pertukaran dengan jelas.</p>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        const chatMessages = document.getElementById('chat-messages');

        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
@endpush
