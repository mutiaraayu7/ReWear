@extends('layouts.app')

@section('title', 'Tambah Barang - ReWear')

@section('content')
    <main class="profile-container">
        <h1>Tambah Barang</h1>
        <p class="profile-subtitle">Daftarkan barang yang tersedia untuk ditukar.</p>

        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="profile-card">
            @csrf

            <label for="nama_barang">Nama barang</label>
            <input id="nama_barang" name="nama_barang" type="text" maxlength="150" value="{{ old('nama_barang') }}" required>
            @error('nama_barang') <p class="form-error">{{ $message }}</p> @enderror

            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" required>
                <option value="">Pilih kategori</option>
                @foreach ($kategori as $itemKategori)
                    <option value="{{ $itemKategori->id_kategori }}" @selected(old('id_kategori') == $itemKategori->id_kategori)>
                        {{ $itemKategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('id_kategori') <p class="form-error">{{ $message }}</p> @enderror

            <label for="kondisi">Kondisi</label>
            <input id="kondisi" name="kondisi" type="text" maxlength="50" value="{{ old('kondisi') }}">

            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>

            <label for="nilai_barang">Nilai barang</label>
            <input id="nilai_barang" name="nilai_barang" type="number" min="0" step="0.01" value="{{ old('nilai_barang', 0) }}">

            <label for="jumlah">Jumlah</label>
            <input id="jumlah" name="jumlah" type="number" min="1" step="1" value="{{ old('jumlah', 1) }}">

            <label for="foto_barang">Foto (maks. 2 MB)</label>
            <input id="foto_barang" name="foto_barang" type="file" accept="image/*">
            @error('foto_barang') <p class="form-error">{{ $message }}</p> @enderror

            <button type="submit" class="btn-auth">Simpan Barang</button>
        </form>
    </main>
@endsection
