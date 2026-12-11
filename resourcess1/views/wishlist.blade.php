@extends('layouts.app')

@section('title', 'Wishlist - ReWear')

@section('content')
    <main class="wishlist-container">
        <div class="wishlist-heading">
            <span class="section-label">KOLEKSI SAYA</span>
            <h1>Wishlist Saya</h1>
            <p>Barang yang disimpan di sesi browser ini.</p>
        </div>

        <div class="product-grid">
            @forelse ($barang as $itemBarang)
                @include('partials.product-card', ['barang' => $itemBarang])
            @empty
                <div class="empty-wishlist">
                    <h2>Wishlist kamu masih kosong</h2>
                    <p>Temukan barang menarik untuk ditukar.</p>
                    <a href="{{ route('catalog') }}" class="btn-primary">Jelajahi Katalog</a>
                </div>
            @endforelse
        </div>
    </main>
@endsection
