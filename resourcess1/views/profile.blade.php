@extends('layouts.app')

@section('title', 'Profil Saya - ReWear')

@section('content')
    <main class="profile-container">
        <h1>Profil Saya</h1>
        <p class="profile-subtitle">Kelola informasi akun dan alamatmu.</p>

        <form action="{{ route('profile.update') }}" method="POST" class="profile-card">
            @csrf
            @method('PATCH')

            <label for="nama">Nama Lengkap</label>
            <input id="nama" name="nama" type="text" maxlength="100" value="{{ old('nama', $pengguna->nama) }}" required>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="100" value="{{ old('email', $pengguna->email) }}" required>
            @error('email') <p class="form-error">{{ $message }}</p> @enderror

            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp" type="tel" maxlength="20" value="{{ old('no_hp', $pengguna->no_hp) }}">
            @error('no_hp') <p class="form-error">{{ $message }}</p> @enderror

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4">{{ old('alamat', $pengguna->alamat) }}</textarea>
            @error('alamat') <p class="form-error">{{ $message }}</p> @enderror

            <button type="submit" class="profile-save">Simpan Perubahan</button>
        </form>
    </main>
@endsection
