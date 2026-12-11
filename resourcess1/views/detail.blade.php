@extends('layouts.app')

@section('title', $barang->nama_barang.' - ReWear')

@section('content')
    <main class="detail-container">
        <a href="{{ route('catalog') }}" class="back-link detail-back-link">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
            Kembali ke katalog
        </a>

        <section class="detail-layout">
            <div class="detail-gallery">
                <div class="detail-image">
                    <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}" loading="lazy">
                    <span class="detail-image-badge">
                        <i data-lucide="recycle" aria-hidden="true"></i>
                        Pilihan preloved
                    </span>
                </div>
                <p class="detail-image-caption">Barang layak pakai, siap menemukan pemilik baru.</p>
            </div>

            <div class="detail-information">
                <div class="detail-info-top">
                    <span class="detail-category">{{ $barang->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                    <span class="detail-availability"><span></span>Tersedia</span>
                </div>
                <p class="detail-eyebrow">GIVE THINGS A SECOND LIFE</p>
                <h1>{{ $barang->nama_barang }}</h1>

                <div class="detail-owner">
                    <span class="detail-owner-icon"><i data-lucide="user-round" aria-hidden="true"></i></span>
                    <span>
                        <small>Ditawarkan oleh</small>
                        <strong>{{ $barang->pengguna?->nama ?? 'Pengguna ReWear' }}</strong>
                    </span>
                </div>

                <div class="detail-specs">
                    <div class="detail-spec">
                        <span>Kondisi</span>
                        <strong>{{ $barang->kondisi ?: 'Belum diisi' }}</strong>
                    </div>
                    <div class="detail-spec">
                        <span>Jumlah</span>
                        <strong>{{ $barang->jumlah }} unit</strong>
                    </div>
                    <div class="detail-spec">
                        <span>Nilai tukar</span>
                        <strong>{{ number_format((float) $barang->nilai_barang, 0, ',', '.') }} poin</strong>
                    </div>
                </div>

                <div class="detail-description">
                    <h2>Tentang barang ini</h2>
                    <p>{{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                </div>

                @auth
                    @if ((int) $barang->id_pengguna === (int) auth()->user()->id_pengguna)
                        <a href="{{ route('barang.create') }}" class="btn-primary detail-cta">
                            <i data-lucide="plus" aria-hidden="true"></i>
                            Tambah Barang Lain
                        </a>
                    @elseif ($barangSaya->isNotEmpty())
                        <section class="trade-form-section">
                            <div class="detail-form-heading">
                                <span class="detail-form-icon"><i data-lucide="repeat-2" aria-hidden="true"></i></span>
                                <div>
                                    <h2>Ajukan Tukar Tambah</h2>
                                    <p>Pilih barangmu dan mulai proses barter.</p>
                                </div>
                            </div>
                            <form action="{{ route('pengajuan.store', $barang) }}" method="POST" class="trade-form">
                                @csrf
                                <div class="form-group">
                                    <label for="id_barang_ditawarkan">Pilih barang yang kamu tawarkan</label>
                                    <select id="id_barang_ditawarkan" name="id_barang_ditawarkan" required>
                                        <option value="">Pilih barang</option>
                                        @foreach ($barangSaya as $barangMilikSaya)
                                            <option value="{{ $barangMilikSaya->id_barang }}" @selected(old('id_barang_ditawarkan') == $barangMilikSaya->id_barang)>
                                                {{ $barangMilikSaya->nama_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_barang_ditawarkan')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="uang_tambahan">Uang tambahan (opsional)</label>
                                    <input id="uang_tambahan" name="uang_tambahan" type="number" min="0" step="0.01" value="{{ old('uang_tambahan', 0) }}">
                                    @error('uang_tambahan')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="btn-auth">Kirim Pengajuan</button>
                            </form>
                        </section>
                    @else
                        <div class="detail-action-note">
                            <p>Tambahkan barang milikmu terlebih dahulu untuk mengajukan pertukaran.</p>
                            <a href="{{ route('barang.create') }}" class="btn-primary detail-cta">
                                <i data-lucide="plus" aria-hidden="true"></i>
                                Upload Barang
                            </a>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-primary detail-cta">
                        <i data-lucide="repeat-2" aria-hidden="true"></i>
                        Masuk untuk Mengajukan Pertukaran
                    </a>
                @endauth
            </div>
        </section>
    </main>
@endsection
