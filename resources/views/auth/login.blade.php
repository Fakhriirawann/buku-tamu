<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | BUKUTAMU.ID</title>
    
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <style>
        :root {
            /* Orange Terracotta Palette */
            --bg-color: #FFF7ED;       
            --card-bg: #FFFFFF;
            --primary-orange: #C2410C; 
            --gradient-start: #EA580C; 
            --gradient-end: #C2410C;   
            --text-dark: #431407;      
            --text-muted: #9A3412;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(#FDBA74 1px, transparent 1px);
            background-size: 20px 20px;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
            overflow: hidden;
        }

        /* --- DECORATION --- */
        .decoration-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.5;
            z-index: 0;
        }
        .deco-1 { top: -10%; left: -10%; width: 450px; height: 450px; background: #FED7AA; }
        .deco-2 { bottom: -10%; right: -10%; width: 350px; height: 350px; background: #FFEDD5; }

        /* --- LOGIN CARD --- */
        .login-card {
            background: var(--card-bg);
            border: 1px solid rgba(194, 65, 12, 0.1); 
            border-radius: 20px;
            padding: 3rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            box-shadow: 0 20px 50px rgba(194, 65, 12, 0.1);
        }

        .brand-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo img {
            height: 70px; /* Logo sedikit lebih besar di halaman login */
            margin-bottom: 10px;
            object-fit: contain;
        }

        .brand-text {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 2.2rem;
            color: var(--text-dark);
            letter-spacing: 1px;
        }
        
        .brand-text span {
            font-family: 'Lato', sans-serif;
            color: var(--primary-orange);
            font-weight: 800;
        }

        .brand-slogan {
            font-family: 'Lato', sans-serif;
            font-size: 0.85rem;
            color: var(--text-muted);
            letter-spacing: 1px;
            margin-top: 5px;
        }

        /* --- FORM ELEMENTS --- */
        .form-label { font-size: 0.85rem; font-weight: 600; color: var(--text-dark); text-transform: uppercase; }
        .input-group-text { background: #FFF7ED; border: 1px solid #FFEDD5; border-right: none; color: var(--primary-orange); }
        .form-control { background: #FFF7ED; border: 1px solid #FFEDD5; border-left: none; color: var(--text-dark); padding: 12px 15px; font-size: 0.95rem; }
        .form-control:focus { background: #fff; border-color: var(--primary-orange); box-shadow: 0 0 0 0.2rem rgba(194, 65, 12, 0.1); color: var(--text-dark); }
        .form-control:focus + .input-group-text, .input-group:focus-within .input-group-text { border-color: var(--primary-orange); background: #fff; }

        /* --- BUTTON --- */
        .btn-login {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            border: none;
            color: white;
            width: 100%;
            padding: 14px;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(234, 88, 12, 0.3);
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(234, 88, 12, 0.4); filter: brightness(1.1); }
        .forgot-link { color: var(--text-muted); font-size: 0.85rem; text-decoration: none; font-style: italic; }
        .forgot-link:hover { color: var(--primary-orange); text-decoration: underline; }
        .back-link { color: var(--text-muted); font-family: 'Cormorant Garamond', serif; font-style: italic; }
        .back-link:hover { color: var(--primary-orange); }
        .alert-danger { background-color: #FEF2F2; border-color: #FECACA; color: #B91C1C; font-size: 0.9rem; border-radius: 10px; }
    </style>
</head>
<body>

    <div class="decoration-circle deco-1"></div>
    <div class="decoration-circle deco-2"></div>

    <div class="login-card">
        <div class="brand-section">
            {{-- LOGO AREA --}}
            @if(!empty($website->logo))
                <div class="brand-logo">
                    <img src="{{ asset('img/' . $website->logo) }}" alt="Logo">
                </div>
            @endif
            
            <div class="brand-text">
                BUKUTAMU<span>.ID</span>
            </div>
            <div class="brand-slogan">Admin & Event Portal</div>
        </div>

        <x-auth-session-status class="mb-4 text-success small" :status="session('status')" />

        @if ($errors->any())
            <div class="alert alert-danger mb-4 text-center border-0 shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i> Username atau password salah.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input id="email" type="text" name="email" class="form-control" placeholder="akun@example.com" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input id="password" type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="form-check">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label for="remember_me" class="form-check-label text-muted small">Ingat Saya</label>
                </div>
                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                Masuk Sekarang
            </button>
        </form>
        
        <div class="text-center mt-4 pt-3 border-top" style="border-color: rgba(194, 65, 12, 0.1) !important;">
            <a href="{{ url('/') }}" class="text-decoration-none small back-link">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>