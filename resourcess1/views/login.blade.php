@extends('layouts.app')

@section('title', 'Login - ReWear')

@section('content')
    <section class="auth-container">
        <div class="auth-left">
            <div class="auth-content">
                <span class="auth-label">WELCOME BACK</span>
                <h1>Selamat Datang Kembali!</h1>
                <p>Masuk ke ReWear untuk mengelola barang dan pengajuan tukar tambah.</p>
            </div>
        </div>

        <div class="auth-right">
            <div class="login-form">
                <h2>Login</h2>
                <p class="form-description">Masukkan email dan password akunmu.</p>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    @error('login')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="100" required>
                        @error('email') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        @error('password') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-auth">Login</button>
                </form>

                <p class="register-text">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sekarang</a></p>
            </div>
        </div>
    </section>
@endsection
