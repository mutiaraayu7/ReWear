
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ReWear</title>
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

        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 950px;
            width: 100%;
            min-height: 570px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(2, 142, 197, 0.12);
        }

        .login-banner {
            background: linear-gradient(145deg, #028EC5, #00628f);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before,
        .login-banner::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
        }

        .login-banner::before {
            width: 300px;
            height: 300px;
            right: -120px;
            top: -100px;
        }

        .login-banner::after {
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

        .login-form {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            font-size: 29px;
            color: #172b3a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #8996a1;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #263746;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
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

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            margin-bottom: 25px;
            color: #71808c;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        a {
            color: #028EC5;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-login {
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
        }

        .btn-login:hover {
            background: #0076a7;
            transform: translateY(-2px);
        }

        .register-text {
            text-align: center;
            font-size: 13px;
            color: #7c8994;
            margin-top: 25px;
        }

        .register-text a {
            color: #D63694;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }

        @media(max-width: 750px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .login-banner {
                min-height: 230px;
                padding: 30px;
            }

            .banner-content h1 {
                font-size: 27px;
                margin-top: 30px;
            }

            .banner-bottom {
                display: none;
            }

            .login-form {
                padding: 35px 28px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">

    <section class="login-banner">
        <div class="brand">Re<span>Wear.</span></div>

        <div class="banner-content">
            <h1>Welcome Back<br>to ReWear!</h1>
            <p>
                Temukan barang pre-loved favoritmu,
                tukarkan barang yang sudah tidak terpakai,
                dan berikan kesempatan baru untuk setiap barang.
            </p>
        </div>

        <div class="banner-bottom">
            Give Your Items a New Life.
        </div>
    </section>

    <section class="login-form">
        <h2>Login</h2>
        <p class="subtitle">Masuk ke akun ReWear kamu untuk melanjutkan.</p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email kamu"
                    value="{{ old('email') }}"
                    required
                >
                @error('email') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
                @error('password') <p role="alert">{{ $message }}</p> @enderror
                @error('login') <p role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>

                <a href="#">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login">
                Masuk Sekarang
            </button>
        </form>

        <p class="register-text">
            Belum punya akun?
            <a href="{{ route('daftar') }}">Daftar sekarang</a>
        </p>

        <div class="back-home">
            <a href="{{ url('/') }}">← Kembali ke Beranda</a>
        </div>
    </section>

</div>

</body>
</html>
