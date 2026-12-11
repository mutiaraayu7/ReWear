<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .profile-page { max-width: 760px; margin: 50px auto; padding: 0 24px; }
        .profile-heading { margin-bottom: 25px; }
        .profile-heading h1 { font-family: 'Playfair Display', serif; font-size: 36px; }
        .profile-heading p { color: var(--muted); }
        .profile-form { display: grid; gap: 12px; padding: 28px; border: 1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow); }
        .profile-form label { margin-top: 8px; font-size: 13px; font-weight: 700; }
        .profile-form textarea { resize: vertical; }
        .profile-form button { border: 0; cursor: pointer; justify-self: start; margin-top: 12px; }
        .profile-error { color: #b42318; font-size: 13px; }
    </style>
</head>
<body>
@include('partials.navbar')

<main class="profile-page">
    <div class="profile-heading">
        <p class="eyebrow">AKUN REWEAR</p>
        <h1>Profil Saya</h1>
        <p>Kelola informasi akun dan alamatmu.</p>
    </div>
    <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
        @csrf
        @method('PATCH')
        <label for="nama">Nama Lengkap</label>
        <input id="nama" name="nama" type="text" maxlength="100" value="{{ old('nama', $pengguna->nama) }}" required>
        @error('nama') <p class="profile-error">{{ $message }}</p> @enderror
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="100" value="{{ old('email', $pengguna->email) }}" required>
        @error('email') <p class="profile-error">{{ $message }}</p> @enderror
        <label for="no_hp">Nomor HP</label>
        <input id="no_hp" name="no_hp" type="tel" maxlength="20" value="{{ old('no_hp', $pengguna->no_hp) }}">
        @error('no_hp') <p class="profile-error">{{ $message }}</p> @enderror
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4">{{ old('alamat', $pengguna->alamat) }}</textarea>
        @error('alamat') <p class="profile-error">{{ $message }}</p> @enderror
        <label for="kode_pos">Kode Pos</label>
        <input id="kode_pos" name="kode_pos" type="text" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" value="{{ old('kode_pos', $pengguna->kode_pos) }}">
        @error('kode_pos') <p class="profile-error">{{ $message }}</p> @enderror
        <button class="btn-primary" type="submit">Simpan Perubahan</button>
    </form>
</main>
</body>
</html>
