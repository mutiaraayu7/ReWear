@extends('layouts.app')

@section('title', 'Transparansi Donasi - ReWear')

@section('content')
    <main class="donation-container">
        <section class="donation-hero">
            <span class="donation-label">TRANSPARANSI DONASI</span>
            <h1>Berbagi Kebaikan Bersama ReWear</h1>
            <p>Halaman ini menampilkan donasi yang sudah tercatat dari transaksi.</p>
        </section>

        <section class="donation-summary">
            <div class="donation-summary-card">
                <p>Total Donasi Bulan Ini</p>
                <h2>Rp{{ number_format($donasiBulanIni, 0, ',', '.') }}</h2>
            </div>
            <div class="donation-summary-card">
                <p>Total Donasi Tercatat</p>
                <h2>Rp{{ number_format($totalDonasi, 0, ',', '.') }}</h2>
            </div>
            <div class="donation-summary-card">
                <p>Target Donasi</p>
                <h2>Rp{{ number_format($targetDonasi, 0, ',', '.') }}</h2>
            </div>
        </section>

        <section class="donation-progress-card">
            <h2>Perkembangan Donasi</h2>
            <p>{{ $persentaseTarget }}% dari target tercatat</p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $persentaseTarget }}%"></div>
            </div>
        </section>

        <section class="donation-history-section">
            <h2>Riwayat Donasi</h2>
            @forelse ($donasi as $itemDonasi)
                <article class="donation-history-item">
                    <strong>{{ $itemDonasi->penerima ?: 'Penerima donasi' }}</strong>
                    <span>Rp{{ number_format((float) $itemDonasi->jumlah_donasi, 0, ',', '.') }}</span>
                    <span>{{ $itemDonasi->status_donasi ?? 'Menunggu' }}</span>
                    <time>{{ $itemDonasi->tanggal_donasi?->format('d M Y') ?? 'Tanggal belum tersedia' }}</time>
                </article>
            @empty
                <p>Belum ada catatan donasi.</p>
            @endforelse
        </section>
    </main>
@endsection
