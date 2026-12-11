@extends('layouts.app')

@section('title', 'Dashboard - ReWear')

@section('content')
    <main class="dashboard-container">
        <div class="dashboard-heading">
            <span class="section-label">AKTIVITAS KAMU</span>
            <h1>Dashboard {{ $pengguna->nama }}</h1>
            <p>Pantau pengajuan tukar tambah barangmu.</p>
        </div>

        <div class="transaction-stats">
            <div class="stat-card"><span>Total Pengajuan</span><h2>{{ $totalPengajuan }}</h2></div>
            <div class="stat-card"><span>Menunggu</span><h2>{{ $pengajuanMenunggu }}</h2></div>
            <div class="stat-card"><span>Disetujui</span><h2>{{ $pengajuanDisetujui }}</h2></div>
        </div>

        <section class="transaction-section">
            <div class="transaction-title">
                <h2>Pengajuan untuk Barangmu</h2>
            </div>

            @forelse ($pengajuanMasuk as $itemPengajuan)
                <article class="transaction-card">
                    <h3>{{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                    <p>Pengaju: {{ $itemPengajuan->pengguna?->nama ?? 'Pengguna ReWear' }}</p>
                    <p>Barang yang ditawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                    <p>Uang tambahan: Rp{{ number_format((float) $itemPengajuan->uang_tambahan, 0, ',', '.') }}</p>
                    <p>Status: {{ $itemPengajuan->status_pengajuan ?? 'Menunggu' }}</p>
                    <a href="{{ route('pengajuan.chat.show', $itemPengajuan) }}" class="btn-primary">Chat dengan Pengaju</a>
                </article>
            @empty
                <div class="empty-transactions">
                    <p>Belum ada pengajuan untuk barangmu.</p>
                </div>
            @endforelse
        </section>

        <section class="transaction-section">
            <div class="transaction-title">
                <h2>Riwayat Pengajuan</h2>
                <a href="{{ route('barang.create') }}" class="btn-primary">Tambah Barang</a>
            </div>

            @forelse ($pengajuan as $itemPengajuan)
                <article class="transaction-card">
                    <h3>{{ $itemPengajuan->barangDiminta?->nama_barang ?? 'Barang tidak tersedia' }}</h3>
                    <p>Barang yang ditawarkan: {{ $itemPengajuan->barangDitawarkan?->nama_barang ?? 'Barang tidak tersedia' }}</p>
                    <p>Uang tambahan: Rp{{ number_format((float) $itemPengajuan->uang_tambahan, 0, ',', '.') }}</p>
                    <p>Status: {{ $itemPengajuan->status_pengajuan ?? 'Menunggu' }}</p>
                    @if ($itemPengajuan->transaksi)
                        <p>Status transaksi: {{ $itemPengajuan->transaksi->status_transaksi }}</p>
                    @endif
                    <a href="{{ route('pengajuan.chat.show', $itemPengajuan) }}" class="btn-primary">Buka Chat</a>
                </article>
            @empty
                <div class="empty-transactions">
                    <h3>Belum ada pengajuan</h3>
                    <p>Jelajahi katalog untuk menemukan barang yang ingin ditukar.</p>
                    <a href="{{ route('catalog') }}" class="btn-primary">Cari Barang</a>
                </div>
            @endforelse
        </section>
    </main>
@endsection
