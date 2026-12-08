<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Museum Kartini</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            min-height: 100vh;
            display: flex;
            background: var(--museum-brown);
            overflow: hidden;
            position: relative;
        }

        /* Decorative geometric background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse at 15% 50%, rgba(201,151,58,.15) 0%, transparent 60%),
                radial-gradient(ellipse at 85% 20%, rgba(201,151,58,.1) 0%, transparent 50%);
            z-index: 0;
        }

        .login-grid {
            display: grid;
            grid-template-columns: 1fr 460px;
            width: 100vw;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Left panel – decorative */
        .login-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 4rem;
            position: relative;
        }

        .login-left-deco {
            position: absolute;
            width: 320px; height: 320px;
            border: 2px solid rgba(201,151,58,.15);
            border-radius: 50%;
            bottom: -80px; left: -80px;
        }

        .login-left-deco2 {
            position: absolute;
            width: 200px; height: 200px;
            border: 1px solid rgba(201,151,58,.1);
            border-radius: 50%;
            top: 60px; right: 80px;
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .login-brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--museum-gold), var(--museum-gold-light));
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem;
            color: var(--museum-brown);
            box-shadow: 0 8px 24px rgba(201,151,58,.4);
        }

        .login-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--museum-gold-light);
            line-height: 1.1;
        }

        .login-brand-sub {
            font-size: .78rem;
            color: rgba(255,255,255,.5);
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .login-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 2.6rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .login-tagline .highlight {
            background: linear-gradient(135deg, var(--museum-gold), var(--museum-gold-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-desc {
            font-size: 1rem;
            color: rgba(255,255,255,.55);
            line-height: 1.7;
            max-width: 400px;
            margin-bottom: 3rem;
        }

        .login-features {
            display: flex;
            flex-direction: column;
            gap: .85rem;
        }

        .login-feature {
            display: flex;
            align-items: center;
            gap: .85rem;
            color: rgba(255,255,255,.7);
            font-size: .9rem;
        }

        .login-feature-icon {
            width: 36px; height: 36px;
            background: rgba(201,151,58,.15);
            border: 1px solid rgba(201,151,58,.25);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--museum-gold);
            font-size: .9rem;
            flex-shrink: 0;
        }

        /* Right panel – form */
        .login-right {
            background: var(--museum-cream);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 2.75rem;
            position: relative;
            box-shadow: -24px 0 80px rgba(0,0,0,.2);
        }

        .login-form-header {
            margin-bottom: 2rem;
            text-align: left;
        }

        .login-form-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--museum-brown);
            margin-bottom: .4rem;
        }

        .login-form-sub {
            color: var(--museum-text-muted);
            font-size: .875rem;
        }

        .login-divider {
            width: 48px; height: 3px;
            background: linear-gradient(90deg, var(--museum-gold), var(--museum-gold-light));
            border-radius: 2px;
            margin: .75rem 0 1.75rem;
        }

        .login-label {
            font-size: .82rem;
            font-weight: 600;
            color: var(--museum-text);
            margin-bottom: .4rem;
            display: block;
        }

        .login-input-wrap {
            position: relative;
        }

        .login-input-icon {
            position: absolute;
            left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: var(--museum-text-muted);
            font-size: .9rem;
            pointer-events: none;
        }

        .login-input {
            width: 100%;
            padding: .7rem 1rem .7rem 2.75rem;
            border: 1.5px solid var(--museum-border);
            border-radius: var(--radius-sm);
            font-size: .9rem;
            color: var(--museum-text);
            background: #fff;
            transition: all .2s;
            outline: none;
        }

        .login-input:focus {
            border-color: var(--museum-gold);
            box-shadow: 0 0 0 3px rgba(201,151,58,.15);
        }

        .login-input.is-invalid { border-color: #dc2626; }

        .login-btn {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, var(--museum-brown), var(--museum-brown-light));
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .25s;
            display: flex; align-items: center; justify-content: center;
            gap: .6rem;
            margin-top: 1.5rem;
            letter-spacing: .02em;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, var(--museum-brown-light), #a0603d);
            box-shadow: 0 6px 20px rgba(61,31,14,.35);
            transform: translateY(-1px);
        }

        .login-btn:active { transform: translateY(0); }

        .login-footer-text {
            text-align: center;
            margin-top: 2rem;
            font-size: .78rem;
            color: var(--museum-text-muted);
        }

        /* Error alert */
        .login-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            border-radius: var(--radius-sm);
            padding: .75rem 1rem;
            font-size: .85rem;
            color: #991b1b;
            margin-bottom: 1.25rem;
            display: flex; align-items: flex-start; gap: .5rem;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-grid { grid-template-columns: 1fr; }
            .login-left { display: none; }
            .login-right { min-height: 100vh; padding: 2.5rem 1.75rem; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="login-grid">

    <!-- LEFT — Decorative -->
    <div class="login-left">
        <div class="login-left-deco"></div>
        <div class="login-left-deco2"></div>

        <div class="login-brand">
            <div class="login-brand-icon">
                <i class="fas fa-landmark"></i>
            </div>
            <div>
                <div class="login-brand-name">Museum Kartini</div>
                <div class="login-brand-sub">Sistem Informasi Manajemen</div>
            </div>
        </div>

        <h1 class="login-tagline">
            Kelola Museum<br>
            dengan <span class="highlight">Lebih Cerdas</span>
        </h1>
        <p class="login-desc">
            Platform administrasi modern untuk mengelola kunjungan, koleksi,
            peminjaman ruang, dan data peminjam Museum Kartini secara terpusat.
        </p>

        <div class="login-features">
            <div class="login-feature">
                <div class="login-feature-icon"><i class="fas fa-chart-line"></i></div>
                Pantau statistik kunjungan harian secara real-time
            </div>
            <div class="login-feature">
                <div class="login-feature-icon"><i class="fas fa-monument"></i></div>
                Kelola koleksi museum & status pameran
            </div>
            <div class="login-feature">
                <div class="login-feature-icon"><i class="fas fa-users"></i></div>
                Database peminjam & riwayat peminjaman terintegrasi
            </div>
            <div class="login-feature">
                <div class="login-feature-icon"><i class="fas fa-file-excel"></i></div>
                Ekspor & impor data dengan format Excel
            </div>
        </div>
    </div>

    <!-- RIGHT — Login Form -->
    <div class="login-right">

        <div class="login-form-header">
            <h2 class="login-form-title">Selamat Datang</h2>
            <p class="login-form-sub">Masuk untuk mengakses panel administrasi</p>
            <div class="login-divider"></div>
        </div>

        {{-- Error messages --}}
        @if ($errors->any())
            <div class="login-alert">
                <i class="fas fa-exclamation-circle mt-1"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="login-alert">
                <i class="fas fa-exclamation-circle mt-1"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="login-label">
                    Alamat Email
                </label>
                <div class="login-input-wrap">
                    <i class="fas fa-envelope login-input-icon"></i>
                    <input type="email"
                        class="login-input @error('email') is-invalid @enderror"
                        id="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@museum.com"
                        required autofocus autocomplete="email">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="login-label">
                    Kata Sandi
                </label>
                <div class="login-input-wrap">
                    <i class="fas fa-lock login-input-icon"></i>
                    <input type="password"
                        class="login-input @error('password') is-invalid @enderror"
                        id="password" name="password"
                        placeholder="••••••••"
                        required autocomplete="current-password">
                    <button type="button"
                        onclick="togglePassword()"
                        style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--museum-text-muted);cursor:pointer;padding:0;font-size:.9rem"
                        tabindex="-1">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.85rem;color:var(--museum-text-muted)">
                <input type="checkbox" name="remember" style="accent-color:var(--museum-gold);width:15px;height:15px">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i>
                Masuk ke Dashboard
            </button>
        </form>

        <div class="login-footer-text">
            &copy; {{ date('Y') }} Museum Kartini — Sistem Informasi Manajemen
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const pwd  = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (pwd.type === 'password') {
            pwd.type  = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            pwd.type  = 'password';
            icon.className = 'fas fa-eye';
        }
    }
</script>

</body>
</html>
