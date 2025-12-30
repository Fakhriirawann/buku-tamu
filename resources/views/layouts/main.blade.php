<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $website->nama ?? 'BUKUTAMU.ID' }}</title>
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            /* PALET WARNA ORANYE WEDDING */
            --primary-orange: #C2410C; 
            --accent-orange: #EA580C;
            --soft-cream: #FFF7ED;
            --dark-brown: #431407;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--soft-cream);
            color: var(--dark-brown);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- NAVBAR STYLING --- */
        .navbar-wedding {
            background-color: #fff;
            border-bottom: 1px solid rgba(194, 65, 12, 0.1);
            padding: 0.8rem 0;
            box-shadow: 0 4px 20px rgba(194, 65, 12, 0.03);
        }

        .navbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--dark-brown) !important;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand img {
            height: 45px; /* Tinggi logo disesuaikan */
            width: auto;
            object-fit: contain;
        }

        .navbar-brand span {
            font-family: 'Lato', sans-serif; /* Ganti ke font tegas untuk .ID */
            color: var(--primary-orange);
            font-weight: 700;
            font-size: 1.6rem;
        }

        .nav-link {
            font-family: 'Lato', sans-serif;
            font-weight: 400;
            color: var(--dark-brown) !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-orange) !important;
        }

        .btn-nav-login {
            background-color: transparent;
            border: 1px solid var(--primary-orange);
            color: var(--primary-orange);
            border-radius: 50px;
            padding: 8px 30px;
            font-family: 'Cormorant Garamond', serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-nav-login:hover {
            background-color: var(--primary-orange);
            color: #fff;
            box-shadow: 0 5px 15px rgba(194, 65, 12, 0.2);
        }

        /* --- FOOTER STYLING --- */
        footer {
            background-color: #2e1005;
            color: #fff;
            padding: 4rem 0 2rem;
            margin-top: auto;
            border-top: 4px solid var(--primary-orange);
        }
        
        .footer-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .footer-brand span { font-family: 'Lato', sans-serif; color: var(--accent-orange); font-weight: bold; }

        .footer-title {
            font-family: 'Cormorant Garamond', serif;
            color: var(--accent-orange);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .footer-link {
            color: #d6d3d1;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: 0.3s;
            font-size: 0.9rem;
        }
        .footer-link:hover { color: var(--accent-orange); padding-left: 5px; }

        .social-link {
            width: 40px; height: 40px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center; justify-content: center;
            color: var(--accent-orange);
            margin-right: 10px;
            transition: 0.3s;
            text-decoration: none;
        }
        .social-link:hover { background: var(--primary-orange); color: #fff; border-color: var(--primary-orange); }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-wedding fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                {{-- LOGO LOGIC: Tampilkan logo jika ada --}}
                @if(isset($website) && !empty($website->logo))
                    <img src="{{ asset('img/' . $website->logo) }}" alt="Logo">
                @endif
                
                {{-- NAMA APLIKASI --}}
                BUKUTAMU<span>.ID</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#event-list">Events</a></li>
                    <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('ajukan.create') ? 'active' : '' }}" href="{{ route('ajukan.create') }}">
        Ajukan Rencana Pernikahan
    </a>
</li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item ms-3">
                                <a href="{{ url('/dashboard') }}" class="btn-nav-login">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item ms-3">
                                <a href="{{ route('login') }}" class="btn-nav-login">Log in</a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    {{-- Spacer --}}
    <div style="height: 80px;"></div>

    {{-- KONTEN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        @if(isset($website) && !empty($website->logo))
                            <img src="{{ asset('img/' . $website->logo) }}" alt="Logo" style="height: 40px;">
                        @endif
                        BUKUTAMU<span>.ID</span>
                    </div>
                    <p class="text-white-50 small">
                        Platform buku tamu digital dan manajemen event pernikahan yang elegan, modern, dan terpercaya.
                    </p>
                    <div class="mt-4">
                        <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1">
                    <h5 class="footer-title">Quick Links</h5>
                    <a href="#" class="footer-link">About Us</a>
                    <a href="#" class="footer-link">Our Services</a>
                    <a href="#" class="footer-link">Portfolio</a>
                    <a href="#" class="footer-link">Contact</a>
                </div>
                <div class="col-lg-2">
                    <h5 class="footer-title">Support</h5>
                    <a href="#" class="footer-link">FAQ</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms & Condition</a>
                </div>
                <div class="col-lg-3">
                    <h5 class="footer-title">Contact Us</h5>
                    <p class="text-white-50 small mb-2"><i class="bi bi-geo-alt me-2 text-warning"></i>{{ $website->alamat ?? '-' }}</p>
                    <p class="text-white-50 small mb-2"><i class="bi bi-envelope me-2 text-warning"></i> hello@bukutamu.id</p>
                    <p class="text-white-50 small"><i class="bi bi-telephone me-2 text-warning"></i></i>{{ $website->telepon ?? '-' }}</p>
                </div>
            </div>
            <div class="border-top border-secondary mt-5 pt-4 text-center">
                <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} BUKUTAMU.ID. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>