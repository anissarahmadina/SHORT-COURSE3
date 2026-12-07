<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - PalcomTech Learning</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #3b4271;
            --navy-dark: #2a2f55;
            --blue: #1d4ed8;
            --orange: #f59e0b;
            --orange-dark: #d98a00;
            --text: #1f2547;
            --muted: #6b7280;
            --border: #dfe4f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background:
                radial-gradient(circle at 10% 10%, #dbe8ff 0, transparent 40%),
                radial-gradient(circle at 90% 90%, #ffe9c2 0, transparent 40%),
                #f4f7ff;
        }

        .wrapper {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            width: 100%;
            max-width: 980px;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(42, 47, 85, .18);
        }

        /* ===== Panel kiri ===== */
        .brand {
            position: relative;
            padding: 48px 44px;
            color: #fff;
            background: linear-gradient(145deg, var(--navy) 0%, var(--blue) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .brand::before, .brand::after {
            content: "";
            position: absolute;
            border-radius: 50%;
        }
        .brand::before {
            width: 260px; height: 260px;
            right: -90px; bottom: -90px;
            background: var(--orange);
            opacity: .9;
        }
        .brand::after {
            width: 120px; height: 120px;
            right: 70px; top: -40px;
            background: rgba(255, 255, 255, .12);
        }
        .brand > * { position: relative; z-index: 1; }

        .logo { display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 18px; color: inherit; text-decoration: none; }
        .logo img { height: 34px; width: 34px; object-fit: contain; border-radius: 6px; }
        .logo span b { color: var(--orange); }

        .headline { font-size: 34px; line-height: 1.2; font-weight: 800; margin: 40px 0 16px; }
        .headline em { font-style: normal; color: var(--orange); }
        .sub { font-size: 14px; line-height: 1.7; opacity: .9; max-width: 340px; }

        .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 28px; max-width: 320px; }
        .chips span {
            font-size: 12px; font-weight: 600;
            padding: 7px 14px; border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .25);
        }

        /* ===== Panel kanan ===== */
        .form-side { padding: 56px 48px; display: flex; flex-direction: column; justify-content: center; }
        .form-side h2 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .form-side p.desc { color: var(--muted); font-size: 14px; margin-bottom: 28px; }

        .alert {
            background: #fef2f2; color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 11px 14px; border-radius: 12px;
            font-size: 13px; margin-bottom: 18px;
        }

        .field { margin-bottom: 18px; }
        .field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; }
        .input-wrap { position: relative; }
        .input-wrap input {
            width: 100%;
            padding: 13px 16px;
            font: inherit; font-size: 14px; color: var(--text);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            background: #f9fafe;
            transition: .2s;
        }
        .input-wrap input:focus {
            outline: none;
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(29, 78, 216, .12);
        }
        .input-wrap input.invalid { border-color: #ef4444; }
        .toggle {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: 0; cursor: pointer;
            font: inherit; font-size: 12px; font-weight: 700; color: var(--blue);
        }
        .has-toggle input { padding-right: 64px; }

        .row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .check { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--muted); cursor: pointer; }
        .check input { accent-color: var(--blue); width: 16px; height: 16px; }

        .btn {
            width: 100%;
            padding: 14px;
            font: inherit; font-size: 15px; font-weight: 700;
            color: #fff;
            background: var(--orange);
            border: 0; border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(245, 158, 11, .35);
            transition: .2s;
        }
        .btn:hover { background: var(--orange-dark); transform: translateY(-1px); }

        .back-home {
            display: block; margin-top: 18px; text-align: center;
            font-size: 13px; font-weight: 700; color: var(--blue);
            text-decoration: none; transition: .2s;
        }
        .back-home:hover { color: var(--orange-dark); transform: translateX(-3px); }

        .foot { margin-top: 26px; text-align: center; font-size: 12px; color: var(--muted); }

        @media (max-width: 820px) {
            .wrapper { grid-template-columns: 1fr; max-width: 460px; }
            .brand { padding: 32px 28px; }
            .headline { font-size: 24px; margin: 24px 0 10px; }
            .chips { display: none; }
            .form-side { padding: 36px 28px; }
        }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- Panel kiri --}}
    <div class="brand">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('assets/images/logo-palcomtech.png') }}" alt="Logo" onerror="this.style.display='none'">
            <span>LKP <b>PalComTech</b></span>
        </a>

        <div>
            <h1 class="headline">Kelola Materi <em>Belajar</em> dengan Mudah</h1>
            <p class="sub">Panel admin PalcomTech Learning. Unggah materi, atur kategori, dan amankan akses peserta dengan password.</p>
            <div class="chips">
                <span>Materi Terproteksi</span>
                <span>Kategori Rapi</span>
                <span>LMS Terintegrasi</span>
            </div>
        </div>

        <div></div>
    </div>

    {{-- Panel kanan --}}
    <div class="form-side">
        <h2>Selamat Datang</h2>
        <p class="desc">Masuk untuk mengelola PalcomTech Learning.</p>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="admin@palcomtech.test"
                           class="{{ $errors->has('email') ? 'invalid' : '' }}" required autofocus>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap has-toggle">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <button type="button" class="toggle" onclick="togglePassword()" id="toggleBtn">Lihat</button>
                </div>
            </div>

            <div class="row">
                <label class="check">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
            </div>

            <button class="btn">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="back-home">&larr; Kembali ke Beranda</a>

        <div class="foot">&copy; {{ date('Y') }} LKP PalComTech. All rights reserved.</div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const btn = document.getElementById('toggleBtn');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.textContent = show ? 'Sembunyikan' : 'Lihat';
    }
</script>
</body>
</html>