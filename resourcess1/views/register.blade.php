@extends('layouts.app')

@section('title', 'Daftar - ReWear')

@section('content')
    <section class="auth-container">
        <div class="auth-left">
            <div class="auth-content">
                <span class="auth-label">JOIN OUR COMMUNITY</span>
                <h1>Mulai Perjalanan Bersama ReWear!</h1>
                <p>Buat akun untuk menawarkan barang dan mengajukan tukar tambah.</p>
            </div>
        </div>

        <div class="auth-right">
            <div class="login-form">
                <h2>Buat Akun</h2>
                <p class="form-description">Isi data di bawah untuk mendaftar.</p>

                <form action="{{ route('daftar.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" maxlength="100" value="{{ old('nama') }}" autocomplete="name" required>
                        @error('nama') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" maxlength="100" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                        @error('password') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn-auth">Daftar Sekarang</button>
                </form>

                <p class="register-text">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
            </div>
        </div>
    </section>
@endsection
