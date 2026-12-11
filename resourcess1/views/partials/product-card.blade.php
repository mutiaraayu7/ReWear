<article class="product-card">
    <div class="product-image">
        <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}">
        @php($wishlistIds = session('wishlist', []))
        @if (in_array((int) $barang->id_barang, array_map('intval', $wishlistIds), true))
            <form action="{{ route('wishlist.destroy', $barang) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="wishlist-btn" type="submit" aria-label="Hapus dari wishlist">
                    <i data-lucide="heart"></i>
                </button>
            </form>
        @else
            <form action="{{ route('wishlist.store', $barang) }}" method="POST">
                @csrf
                <button class="wishlist-btn" type="submit" aria-label="Tambah ke wishlist">
                    <i data-lucide="heart"></i>
                </button>
            </form>
        @endif
        <span class="product-condition">{{ $barang->kondisi ?: 'Kondisi belum diisi' }}</span>
    </div>

    <div class="product-info">
        <span class="product-category">{{ $barang->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
        <h3>{{ $barang->nama_barang }}</h3>
        <p>{{ $barang->pengguna?->nama ?? 'Pengguna ReWear' }}</p>
        <div class="product-footer">
            <span>{{ number_format((float) $barang->nilai_barang, 0, ',', '.') }} poin</span>
            <a href="{{ route('barang.show', $barang) }}" class="btn-detail">Detail</a>
        </div>
    </div>
</article>
