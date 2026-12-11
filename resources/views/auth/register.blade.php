
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'DM Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5fbff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .register-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1000px;
            width: 100%;
            min-height: 620px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(2, 142, 197, 0.12);
        }

        .register-banner {
            background: linear-gradient(145deg, #028EC5, #00628f);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .register-banner::before,
        .register-banner::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
        }

        .register-banner::before {
            width: 300px;
            height: 300px;
            right: -120px;
            top: -100px;
        }

        .register-banner::after {
            width: 220px;
            height: 220px;
            left: -100px;
            bottom: -80px;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .brand span {
            color: #ffb5df;
        }

        .banner-content {
            position: relative;
            z-index: 1;
        }

        .banner-content h1 {
            font-size: 38px;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .banner-content p {
            line-height: 1.8;
            color: #e2f5ff;
            font-size: 14px;
        }

        .banner-bottom {
            font-size: 12px;
            color: #d7f1ff;
            position: relative;
            z-index: 1;
        }

        .register-form {
            padding: 45px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-form h2 {
            font-size: 29px;
            color: #172b3a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #8996a1;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            color: #263746;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dce6ec;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #028EC5;
            box-shadow: 0 0 0 3px rgba(2,142,197,.1);
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #028EC5;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .btn-register:hover {
            background: #0076a7;
            transform: translateY(-2px);
        }

        .login-text {
            text-align: center;
            font-size: 13px;
            color: #7c8994;
            margin-top: 22px;
        }

        .login-text a {
            color: #D63694;
            text-decoration: none;
            font-weight: 700;
        }

        .back-home {
            text-align: center;
            margin-top: 17px;
            font-size: 12px;
        }

        .back-home a {
            color: #028EC5;
            text-decoration: none;
            font-weight: 600;
        }

        @media(max-width: 750px) {
            .register-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .register-banner {
                min-height: 220px;
                padding: 30px;
            }

            .banner-content h1 {
                font-size: 27px;
                margin-top: 25px;
            }

            .banner-bottom {
                display: none;
            }

            .register-form {
                padding: 35px 28px;
            }
        }
    </style>
</head>
<body>

<div class="register-container">

    <section class="register-banner">
        <div class="brand">Re<span>Wear.</span></div>

        <div class="banner-content">
            <h1>Join the<br>ReWear Community!</h1>
            <p>
                Mulai perjalananmu untuk menggunakan kembali barang,
                menemukan barang menarik, dan ikut menciptakan
                lingkungan yang lebih berkelanjutan.
            </p>
        </div>

        <div class="banner-bottom">
            Give Your Items a New Life.
        </div>
    </section>

    <section class="register-form">
        <h2>Buat Akun</h2>
        <p class="subtitle">Daftar sekarang dan mulai gunakan ReWear.</p>

        <form action="{{ route('daftar.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="nama" maxlength="100" value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap" required>
                @error('nama') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}" placeholder="Masukkan email aktif" required>
                @error('email') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Nomor HP</label>
                <input type="tel" id="phone" name="no_hp" maxlength="20" value="{{ old('no_hp') }}"
                    placeholder="Contoh: 08xxxxxxxxxx">
                @error('no_hp') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Minimal 8 karakter" minlength="8" required>
                @error('password') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password" minlength="8" required>
            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>
        </form>

        <p class="login-text">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>

        <div class="back-home">
            <a href="{{ url('/') }}">← Kembali ke Beranda</a>
        </div>
    </section>

</div>

</body>
</html>
