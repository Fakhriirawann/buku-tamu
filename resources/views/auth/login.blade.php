<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Admin E-PASS</title>
    
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <style>
        :root {
            --navy-bg: #101426;       /* Background Utama */
            --lime-accent: #8CC63F;   /* Warna Aksen Hijau Neon */
            --green-dark: #2E7D32;    /* Hijau Gelap */
            --glass-bg: rgba(255, 255, 255, 0.03); /* Transparansi Kaca */
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--navy-bg);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            color: #fff;
        }

        /* --- BACKGROUND DECORATION --- */
        .glow-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            z-index: 0;
        }
        .glow-1 {
            top: -10%; left: -10%;
            width: 500px; height: 500px;
            background: var(--lime-accent);
        }
        .glow-2 {
            bottom: -10%; right: -10%;
            width: 400px; height: 400px;
            background: var(--green-dark);
        }

        /* --- LOGIN CARD --- */
        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .brand-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-logo img {
            height: 50px;
            margin-bottom: 15px;
        }

        .brand-text {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: white;
            letter-spacing: 0.5px;
        }

        .brand-text span {
            color: var(--lime-accent);
        }

        .brand-slogan {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 5px;
            font-weight: 400;
        }

        /* --- FORM ELEMENTS --- */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.5rem;
        }

        .input-group-text {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-right: none;
            color: rgba(255, 255, 255, 0.5);
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-left: none;
            color: white;
            padding: 12px 15px;
            border-radius: 0 12px 12px 0;
            font-size: 0.95rem;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.3);
            border-color: var(--lime-accent);
            box-shadow: none;
            color: white;
        }
        
        .form-control:focus + .input-group-text, 
        .input-group:focus-within .input-group-text {
            border-color: var(--lime-accent);
            color: var(--lime-accent);
        }

        /* --- BUTTON --- */
        .btn-login {
            background: linear-gradient(135deg, var(--lime-accent), var(--green-dark));
            border: none;
            color: white;
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(140, 198, 63, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(140, 198, 63, 0.5);
            background: linear-gradient(135deg, var(--green-dark), var(--lime-accent));
            color: white;
        }

        .form-check-input {
            background-color: transparent;
            border-color: rgba(255, 255, 255, 0.3);
        }
        .form-check-input:checked {
            background-color: var(--lime-accent);
            border-color: var(--lime-accent);
        }

        .forgot-link {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .forgot-link:hover {
            color: var(--lime-accent);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff8fa3;
            font-size: 0.9rem;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="glow-circle glow-1"></div>
    <div class="glow-circle glow-2"></div>

    <div class="login-card">
        <div class="brand-section">
            @if(!empty($website->logo))
                <div class="brand-logo">
                    <img src="{{ asset('img/' . $website->logo) }}" alt="Logo">
                </div>
            @else
                <div class="brand-text">
                    E-<span>PASS</span>
                </div>
            @endif
            <div class="brand-slogan">Admin Portal Login</div>
        </div>

        <x-auth-session-status class="mb-4 text-success small" :status="session('status')" />

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <i class="bi bi-exclamation-circle me-2"></i> Username atau password salah.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email / Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input id="email" type="text" name="email" class="form-control" placeholder="Masukkan akun anda" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input id="password" type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="form-check">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label for="remember_me" class="form-check-label text-white-50 small" style="padding-top: 2px;">Ingat Saya</label>
                </div>
                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                MASUK <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
        
        <div class="text-center mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none small hover-lime">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>