<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'E-PASS' }} | Smart Entry</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <link href="{{ asset('assets/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/css/intlTelInput.css" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    {{-- CUSTOM CSS: Professional Theme --}}
    <style>
        :root {
            --navy-bg: #101426;       
            --lime-accent: #8CC63F;   
            --green-dark: #2E7D32;    
            --white-text: #ffffff;
            --glass-bg: rgba(16, 20, 38, 0.95); /* Sedikit lebih gelap agar tulisan jelas */
            --border-glass: rgba(255, 255, 255, 0.1);
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; color: #333; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; font-weight: 700; }

        /* --- NAVBAR & TOPBAR --- */
        .topbar-clean {
            background-color: #0b0e1b;
            border-bottom: 1px solid var(--border-glass);
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
            padding: 8px 0;
        }
        .topbar-clean i { color: var(--lime-accent); margin-right: 6px; }

        .navbar-glass {
            background-color: var(--glass-bg) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border-glass);
            padding: 12px 0; /* Padding vertikal dirapikan */
            transition: all 0.4s ease;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand { display: flex; align-items: center; }
        .navbar-brand img { max-height: 45px; width: auto; margin-right: 10px; }
        .brand-divider { height: 30px; width: 1px; background-color: rgba(255,255,255,0.2); margin: 0 15px; }
        .brand-text-group { display: flex; flex-direction: column; justify-content: center; line-height: 1.1; }
        .brand-title { font-family: 'Outfit', sans-serif; font-weight: 800; color: white; font-size: 1.3rem; }
        .brand-slogan { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--lime-accent); font-size: 0.7rem; letter-spacing: 1px; text-transform: uppercase; font-weight: 600; }

        .navbar-light .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            font-size: 0.95rem;
            margin: 0 10px;
            padding: 10px 5px;
            position: relative;
            transition: color 0.3s;
        }
        .navbar-light .navbar-nav .nav-link:hover, .navbar-light .navbar-nav .nav-link.active { color: white !important; }
        .navbar-light .navbar-nav .nav-link::before { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background-color: var(--lime-accent); transition: width 0.3s ease-in-out; }
        .navbar-light .navbar-nav .nav-link:hover::before, .navbar-light .navbar-nav .nav-link.active::before { width: 100%; }

        /* Tombol di Navbar */
        .navbar-btn-group { display: flex; align-items: center; gap: 10px; }
        .btn-nav-action {
            background: rgba(255, 255, 255, 0.1); color: white !important; border: 1px solid rgba(255,255,255,0.25);
            border-radius: 50px; padding: 8px 20px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease;
            display: flex; align-items: center; gap: 8px; text-decoration: none; white-space: nowrap;
        }
        .btn-nav-action:hover { background: var(--lime-accent); border-color: var(--lime-accent); color: var(--navy-bg) !important; transform: translateY(-2px); }
        .btn-dashboard-nav { border: 2px solid var(--lime-accent); color: var(--lime-accent); font-weight: 700; border-radius: 50px; padding: 8px 20px; white-space: nowrap; }
        .btn-dashboard-nav:hover { background: var(--lime-accent); color: var(--navy-bg); }

        /* Footer & Others */
        .footer { background: var(--navy-bg) !important; color: #94a3b8; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer h1, .footer h5 { color: white; }
        .footer .btn-social { background: rgba(255,255,255,0.05); color: white; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; transition: 0.3s; }
        .footer .btn-social:hover { background: var(--lime-accent); color: var(--navy-bg); border-color: var(--lime-accent); }
        .copyright { background: #0b0e1b; border-top: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; }
        .copyright a { color: var(--lime-accent); text-decoration: none; }
        .back-to-top, .whatsapp-float { display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border-radius: 12px; text-decoration: none; transition: 0.3s; z-index: 99; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .back-to-top { position: fixed; bottom: 20px; right: 20px; background: var(--navy-bg); color: white; border: 1px solid rgba(255,255,255,0.1); opacity: 0; visibility: hidden; transform: translateY(10px); }
        .back-to-top:hover { background: var(--lime-accent); color: var(--navy-bg); border-color: var(--lime-accent); }
        .back-to-top.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .whatsapp-float { position: fixed; bottom: 80px; right: 20px; background: #25D366; color: white; }
        .whatsapp-float:hover { transform: scale(1.05); color: white; }
        #spinner { background-color: var(--navy-bg) !important; }
        .spinner-border { color: var(--lime-accent) !important; }

        @media (max-width: 991.98px) {
            .navbar-collapse { background: var(--navy-bg); padding: 15px; border-radius: 15px; margin-top: 15px; border: 1px solid var(--border-glass); }
            .navbar-btn-group { flex-direction: column; align-items: stretch; margin-top: 15px; }
            .btn-nav-action, .btn-dashboard-nav { justify-content: center; }
            .brand-divider { display: none; }
        }
    </style>
    @yield('styles')
</head>

<body>
    <div id="spinner" class="show position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center" style="z-index: 9999;">
        <div class="spinner-border" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>

    @if (!Request::is('event/*'))
        <div class="container-fluid topbar-clean d-none d-lg-flex">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="me-4"><i class="bi bi-geo-alt-fill"></i>{{ $website->alamat ?? 'Lokasi Event' }}</span>
                        <span><i class="bi bi-envelope-fill"></i>{{ $website->email ?? 'info@epass.com' }}</span>
                    </div>
                    <div><small class="fw-bold text-uppercase tracking-wider">Official Ticketing Partner</small></div>
                </div>
            </div>
        </div>

        <div class="container-fluid p-0 sticky-top">
            <nav class="navbar navbar-expand-lg navbar-light navbar-glass">
                <div class="container">
                    <a href="{{ url('/') }}" class="navbar-brand">
                        @if(!empty($website->logo))
                            <img src="{{ asset('img/' . $website->logo) }}" alt="E-PASS Logo">
                        @else
                            <h2 class="m-0 fw-bold text-white" style="font-family: 'Outfit';">E-<span style="color: var(--lime-accent);">PASS</span></h2>
                        @endif
                        <div class="brand-divider d-none d-lg-block"></div>
                        <div class="brand-text-group d-none d-lg-flex">
                            <span class="brand-title">E-PASS</span>
                            <span class="brand-slogan">Smart Entry for Your Events</span>
                        </div>
                    </a>
                    
                    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="bi bi-list fs-1 text-white"></span>
                    </button>
                    
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0 align-items-center">
                            <a href="{{ url('/') }}" class="nav-item nav-link {{ ($active ?? 'home') == 'home' ? 'active' : '' }}">Beranda</a>
                            <a href="{{ route('ajukan.create') }}" class="nav-item nav-link btn-ajukan shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Ajukan Event
                    </a>
                            <a href="{{ url('/chatbot') }}" class="nav-item nav-link {{ ($active ?? '') == 'chatbot' ? 'active' : '' }}">
                                <i class="bi bi-robot me-1"></i> Chatbot
                            </a>
                            @guest
                            <a href="{{ route('login') }}" class="nav-item nav-link fw-bold d-lg-none" style="color: var(--lime-accent) !important;">Masuk</a>
                            @endguest
                        </div>
                        
                        <div class="navbar-btn-group ms-lg-4">
                            @auth
                                <a href="{{ Auth::user()->role == 'superadmin' ? route('superadmin') : route('admin') }}" class="btn btn-dashboard-nav">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="nav-item nav-link fw-bold d-none d-lg-block me-3" style="color: var(--lime-accent) !important;">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                                </a>
                            @endauth
                            <a href="{{ url('/') }}#event-list" class="btn-nav-action">
                                <span>Cari Event</span><i class="bi bi-search"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    @endif

    @yield('content')

    @if (!Request::is('event/*'))
        <div class="container-fluid footer pt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex align-items-center mb-4">
                            @if(!empty($website->logo)) <img src="{{ asset('img/' . $website->logo) }}" alt="E-PASS" style="height: 40px;" class="me-3"> @endif
                            <h3 class="text-white m-0 fw-bold">E-<span style="color: var(--lime-accent);">PASS</span></h3>
                        </div>
                        <p class="mb-4">{{ $website->deskripsi ?? 'Solusi manajemen event modern.' }}</p>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <h5 class="mb-4 text-white">Hubungi Kami</h5>
                        <p class="mb-2"><i class="bi bi-geo-alt-fill me-3" style="color: var(--lime-accent);"></i>{{ $website->alamat ?? '-' }}</p>
                        <p class="mb-2"><i class="bi bi-telephone-fill me-3" style="color: var(--lime-accent);"></i>{{ $website->telepon ?? '-' }}</p>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <h5 class="mb-4 text-white">Navigasi</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2 text-decoration-none" href="{{ url('/') }}"><i class="bi bi-chevron-right me-2 small"></i>Beranda</a>
                            <a class="text-secondary mb-2 text-decoration-none" href="{{ url('/chatbot') }}"><i class="bi bi-chevron-right me-2 small"></i>Bantuan Chatbot</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid copyright py-4"><div class="container text-center"><div class="row justify-content-center"><div class="col-md-6">&copy; {{ date('Y') }} <a href="#">E-PASS</a>, All Rights Reserved.</div></div></div></div>
        </div>
    @endif

    {{-- ✅ PERBAIKAN TOMBOL WHATSAPP: Syntax href diperbaiki dan nomor di-hardcode --}}
    <a href="https://wa.me/6281935917677?text=Halo%20Admin%20E-PASS,%20saya%20ingin%20bertanya%20tentang%20event." target="_blank" class="whatsapp-float">
        <i class="bi bi-whatsapp fs-4"></i>
    </a>
    
    <a href="#" class="back-to-top"><i class="bi bi-arrow-up fs-5"></i></a>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ config('midtrans.snap_js') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/intlTelInput.min.js"></script>
    
    {{-- SCRIPT SWEETALERT AMAN (DATA ATTRIBUTES) --}}
    <div id="flash-data" data-error="{{ session('error') }}" data-success="{{ session('success') }}" data-validation="{{ json_encode($errors->all()) }}" style="display: none;"></div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const flashData = document.getElementById('flash-data');
            let sessionError = flashData.getAttribute('data-error');
            let sessionSuccess = flashData.getAttribute('data-success');
            let validationRaw = flashData.getAttribute('data-validation');
            let validationErrors = []; try { validationErrors = JSON.parse(validationRaw); } catch (e) { validationErrors = []; }

            if (sessionError) Swal.fire({ icon: 'error', title: 'Oops...', text: sessionError, showConfirmButton: true, confirmButtonColor: '#101426' });
            if (sessionSuccess) Swal.fire({ icon: 'success', title: 'Berhasil', text: sessionSuccess, showConfirmButton: true, confirmButtonColor: '#8CC63F' });
            if (validationErrors && validationErrors.length > 0) {
                let errorHtml = '<ul style="text-align: left;">'; validationErrors.forEach(function(msg) { errorHtml += '<li>' + msg + '</li>'; }); errorHtml += '</ul>';
                Swal.fire({ icon: 'warning', title: 'Perhatian', html: errorHtml, confirmButtonColor: '#101426' });
            }
            const backToTop = document.querySelector(".back-to-top");
            if(backToTop){ window.addEventListener("scroll", () => { if (window.scrollY > 100) backToTop.classList.add("show"); else backToTop.classList.remove("show"); });
                backToTop.addEventListener("click", (e) => { e.preventDefault(); window.scrollTo({ top: 0, behavior: "smooth" }); }); }
        });
    </script>
    @yield('scripts')
</body>
</html>