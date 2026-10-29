@extends('layouts.main')

@section('content')
    {{-- CSS Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        /* --- FONT & COLOR SETUP --- */
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Lato:wght@300;400;600;700&display=swap');

        :root {
            --main-orange: #C2410C;
            --accent-orange: #EA580C;
            --gold: #D4AF37;
            --gold-light: #FDF6E2;
            --light-orange: #FFF7ED;
            --text-dark: #431407;
            --text-muted: #7C2D12;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(212, 175, 55, 0.35);
        }

        body {
            background-color: var(--light-orange);
            font-family: 'Lato', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- 1. LUXURY HERO SECTION --- */
        .hero-masterpiece {
            position: relative;
            background: radial-gradient(circle at 10% 20%, rgba(254, 215, 170, 0.5) 0%, rgba(255, 247, 237, 0.95) 55%, #FFF7ED 100%);
            padding: 5rem 0 4rem;
            overflow: hidden;
        }

        /* Ambient Glow Blobs */
        .hero-glow-1 {
            position: absolute;
            top: -100px;
            left: -100px;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(234, 88, 12, 0.15) 0%, rgba(234, 88, 12, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        .hero-glow-2 {
            position: absolute;
            bottom: -80px;
            right: 5%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.18) 0%, rgba(212, 175, 55, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        /* Tag Pill */
        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--glass-border);
            border-radius: 50px;
            font-size: 0.82rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--main-orange);
            box-shadow: 0 4px 15px rgba(194, 65, 12, 0.08);
            margin-bottom: 1.5rem;
            backdrop-filter: blur(8px);
        }

        .accent-script {
            font-family: 'Great Vibes', cursive;
            color: var(--main-orange);
            font-size: 3rem;
            line-height: 1.1;
            display: block;
            margin-bottom: 0.3rem;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.6rem;
            font-weight: 700;
            line-height: 1.15;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            letter-spacing: -0.5px;
        }

        .hero-title .highlight-gold {
            color: var(--main-orange);
            font-style: italic;
            position: relative;
        }

        .hero-desc {
            font-size: 1.15rem;
            line-height: 1.8;
            color: #5c301c;
            font-weight: 400;
            margin-bottom: 2.2rem;
            max-width: 560px;
        }

        /* Hero Buttons */
        .btn-cta-primary {
            background: linear-gradient(135deg, var(--main-orange), var(--accent-orange));
            color: #ffffff !important;
            border-radius: 50px;
            padding: 14px 36px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(194, 65, 12, 0.35);
            transition: all 0.35s ease;
            border: none;
        }

        .btn-cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(194, 65, 12, 0.45);
            background: linear-gradient(135deg, #9A3412, var(--main-orange));
        }

        .btn-cta-secondary {
            background: #ffffff;
            color: var(--text-dark) !important;
            border: 1.5px solid #FED7AA;
            border-radius: 50px;
            padding: 14px 32px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.35s ease;
            box-shadow: 0 4px 15px rgba(194, 65, 12, 0.05);
        }

        .btn-cta-secondary:hover {
            background: var(--light-orange);
            border-color: var(--main-orange);
            color: var(--main-orange) !important;
            transform: translateY(-3px);
        }

        /* Hero Stats */
        .hero-stats-row {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(194, 65, 12, 0.15);
            display: flex;
            gap: 2.5rem;
            flex-wrap: wrap;
        }

        .hero-stat-item {
            display: flex;
            flex-direction: column;
        }

        .hero-stat-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--main-orange);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.85rem;
            color: #7C2D12;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }

        /* --- 2. MULTI-PHOTO SHOWCASE (ARTISTIC COMPOSITION) --- */
        .hero-photo-showcase {
            position: relative;
            min-height: 520px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        /* Main Arched Photo */
        .main-arch-card {
            position: relative;
            width: 320px;
            height: 460px;
            border-radius: 160px 160px 24px 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px -15px rgba(67, 20, 7, 0.35);
            border: 4px solid #FFFFFF;
            outline: 2px solid var(--gold);
            outline-offset: 4px;
            z-index: 3;
            transition: transform 0.5s ease;
        }

        .main-arch-card:hover {
            transform: scale(1.02);
        }

        .main-arch-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Floating Accent Photo 1 (Table Decor) */
        .floating-card-decor {
            position: absolute;
            bottom: 10px;
            right: 15px;
            width: 190px;
            height: 220px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(67, 20, 7, 0.25);
            border: 3px solid #FFFFFF;
            z-index: 4;
            animation: floatSlow 5s ease-in-out infinite alternate;
        }

        .floating-card-decor img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .decor-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(67, 20, 7, 0.85), transparent);
            color: #ffffff;
            padding: 20px 10px 8px;
            font-size: 0.75rem;
            text-align: center;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Floating Accent Photo 2 (Wedding Rings) */
        .floating-card-rings {
            position: absolute;
            top: 25px;
            left: 20px;
            width: 170px;
            height: 190px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(67, 20, 7, 0.22);
            border: 3px solid #FFFFFF;
            z-index: 4;
            animation: floatReverse 6s ease-in-out infinite alternate;
        }

        .floating-card-rings img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Floating Interactive Badges */
        .floating-chip-qr {
            position: absolute;
            top: 65%;
            left: -15px;
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 50px;
            box-shadow: 0 12px 30px rgba(194, 65, 12, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #FED7AA;
            z-index: 5;
            animation: floatSlow 4s ease-in-out infinite alternate;
        }

        .pulse-indicator {
            width: 10px;
            height: 10px;
            background-color: #10B981;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulseGreen 1.8s infinite;
        }

        @keyframes pulseGreen {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .floating-chip-qr span {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .floating-chip-rsvp {
            position: absolute;
            top: 15px;
            right: 0;
            background: #ffffff;
            padding: 8px 16px;
            border-radius: 50px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--gold);
            z-index: 5;
            animation: floatReverse 4.5s ease-in-out infinite alternate;
        }

        .floating-chip-rsvp span {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--main-orange);
            white-space: nowrap;
        }

        /* Keyframes */
        @keyframes floatSlow {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-12px); }
        }

        @keyframes floatReverse {
            0% { transform: translateY(0px); }
            100% { transform: translateY(12px); }
        }

        /* --- OPTIONAL BANNER SLIDER (JIKA ADA BANNER ADMIN) --- */
        .banner-slider-section {
            padding: 2rem 0;
            background: #ffffff;
            border-top: 1px solid rgba(194, 65, 12, 0.08);
            border-bottom: 1px solid rgba(194, 65, 12, 0.08);
        }

        .banner-slide-item {
            height: 380px;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }

        .banner-slide-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* --- 3. SEARCH BOX --- */
        .search-section {
            padding: 3.5rem 0;
            background: var(--light-orange);
            position: relative;
            z-index: 5;
        }

        .search-card {
            background: #ffffff;
            padding: 2.2rem 2.5rem;
            border-radius: 24px;
            box-shadow: 0 15px 40px rgba(194, 65, 12, 0.08);
            border: 1.5px solid rgba(254, 215, 170, 0.7);
        }

        .search-input-group {
            background: #FFF7ED;
            border: 1.5px solid #FED7AA;
            border-radius: 50px;
            padding: 4px 6px 4px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }

        .search-input-group:focus-within {
            border-color: var(--main-orange);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(194, 65, 12, 0.12);
        }

        .search-input-group input {
            border: none;
            background: transparent;
            font-size: 1.05rem;
            color: var(--text-dark);
            outline: none;
            width: 100%;
            padding: 10px 0;
        }

        /* --- 4. EVENT CARD --- */
        .event-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(194, 65, 12, 0.06);
            overflow: hidden;
            height: 100%;
            transition: all 0.35s ease;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(254, 215, 170, 0.5);
        }

        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(194, 65, 12, 0.15);
            border-color: #FED7AA;
        }

        .event-img-wrapper {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .event-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-img-wrapper img {
            transform: scale(1.06);
        }

        .date-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--main-orange);
            padding: 8px 14px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
            font-family: 'Cormorant Garamond', serif;
            backdrop-filter: blur(5px);
        }

        .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, var(--main-orange), var(--accent-orange));
            color: #ffffff;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(194, 65, 12, 0.35);
        }

        .card-body {
            padding: 2rem !important;
            text-align: center;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .event-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .hero-masterpiece { padding: 3rem 0; text-align: center; }
            .hero-title { font-size: 2.8rem; }
            .accent-script { font-size: 2.4rem; }
            .hero-desc { margin-left: auto; margin-right: auto; }
            .hero-stats-row { justify-content: center; gap: 1.5rem; }
            .hero-photo-showcase { margin-top: 3.5rem; min-height: 460px; }
            .main-arch-card { width: 260px; height: 380px; }
            .floating-card-decor { width: 140px; height: 170px; right: 0; bottom: 0; }
            .floating-card-rings { width: 130px; height: 150px; left: 0; top: 0; }
        }

        @media (max-width: 576px) {
            .hero-title { font-size: 2.2rem; }
            .accent-script { font-size: 2rem; }
            .hero-desc { font-size: 1rem; }
            .btn-cta-primary, .btn-cta-secondary { width: 100%; justify-content: center; }
            .main-arch-card { width: 220px; height: 320px; }
            .floating-card-decor { width: 110px; height: 140px; }
            .floating-card-rings { width: 100px; height: 120px; }
            .floating-chip-qr, .floating-chip-rsvp { display: none; }
        }
    </style>

    {{-- =========================================================================
         BAGIAN 1: LUXURY HERO SECTION (MULTI-PHOTO ARTISTIC SHOWCASE)
         ========================================================================= --}}
    <section class="hero-masterpiece">
        <div class="hero-glow-1"></div>
        <div class="hero-glow-2"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                
                {{-- KOLOM KIRI: TEKS, CALL TO ACTION & METRIK --}}
                <div class="col-lg-6">
                    <div class="hero-badge-pill">
                        <i class="bi bi-stars text-warning"></i>
                        <span>Platform Buku Tamu & RSVP Digital #1</span>
                    </div>

                    <span class="accent-script">Momen Sakral Penuh Makna</span>
                    
                    <h1 class="hero-title">
                        Buku Tamu Digital yang <span class="highlight-gold">Elegan & Modern</span>
                    </h1>

                    <p class="hero-desc">
                        Sambut para tamu undangan tercinta dengan sentuhan digital masa kini. Dilengkapi kode QR instan, verifikasi kehadiran real-time, buku kenangan online, dan sambutan hangat tanpa antrean panjang.
                    </p>

                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <a href="{{ route('ajukan.create') }}" class="btn-cta-primary">
                            <i class="bi bi-heart-fill"></i>
                            <span>Ajukan Undangan</span>
                        </a>
                        <a href="#event-list" class="btn-cta-secondary">
                            <i class="bi bi-search"></i>
                            <span>Cari Undangan</span>
                        </a>
                    </div>

                    {{-- STATISTIK TRUST & KUALITAS --}}
                    <div class="hero-stats-row">
                        <div class="hero-stat-item">
                            <div class="hero-stat-num">500+</div>
                            <div class="hero-stat-label">Pernikahan Sukses</div>
                        </div>
                        <div class="hero-stat-item">
                            <div class="hero-stat-num">100K+</div>
                            <div class="hero-stat-label">Tamu Terlayani</div>
                        </div>
                        <div class="hero-stat-item">
                            <div class="hero-stat-num">⚡ 1 Detik</div>
                            <div class="hero-stat-label">Scan QR Instan</div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: KOMPOSISI SENI MULTI-FOTO PERNIKAHAN --}}
                <div class="col-lg-6">
                    <div class="hero-photo-showcase">
                        
                        {{-- Floating Chip Top: RSVP --}}
                        <div class="floating-chip-rsvp">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>RSVP Real-Time Aktif</span>
                        </div>

                        {{-- FOTO PENDAMPING KIRI ATAS: CINCIN & DETAIL PERNIKAHAN --}}
                        <div class="floating-card-rings">
                            <img src="{{ asset('img/wedding-rings.jpg') }}" alt="Cincin Pernikahan">
                        </div>

                        {{-- FOTO UTAMA TENGAH: MEMPELAI DENGAN BINGKAI LENGKUNG MEWAH --}}
                        <div class="main-arch-card">
                            <img src="{{ asset('img/wedding-couple.jpg') }}" alt="Mempelai Pernikahan Bahagia">
                        </div>

                        {{-- FOTO PENDAMPING KANAN BAWAH: DEKORASI MEJA PERNIKAHAN --}}
                        <div class="floating-card-decor">
                            <img src="{{ asset('img/wedding-decor.jpg') }}" alt="Dekorasi Meja Pernikahan">
                            <div class="decor-caption">Table Decor & Ambience</div>
                        </div>

                        {{-- Floating Chip Bottom: QR Checkin --}}
                        <div class="floating-chip-qr">
                            <div class="pulse-indicator"></div>
                            <i class="bi bi-qr-code-scan text-primary"></i>
                            <span>Check-In Mandiri Cepat</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =========================================================================
         BANNER CAROUSEL (DITAMPILKAN JIKA ADMIN TELAH MENGUNGGAH BANNER KHUSUS)
         ========================================================================= --}}
    @if(isset($banner) && $banner->count() > 0)
    <section class="banner-slider-section">
        <div class="container">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($banner as $b)
                        <div class="swiper-slide">
                            <div class="banner-slide-item">
                                <img src="{{ asset('uploads/galeri/' . $b->gambar) }}" alt="{{ $b->judul ?? 'Banner' }}">
                                @if($b->judul)
                                    <div class="hero-caption-container">
                                        <div class="hero-caption">
                                            <span class="accent-script">Featured Event</span>
                                            <h2 class="hero-title">{{ $b->judul }}</h2>
                                            @if($b->keterangan)
                                                <p class="hero-desc d-none d-md-block">{{ $b->keterangan }}</p>
                                            @endif
                                            <div class="mt-3">
                                                <a href="#event-list" class="btn-cta-primary py-2 px-4">Lihat Koleksi</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>
    @endif

    {{-- =========================================================================
         BAGIAN 2: PENCARIAN UNDANGAN (SEARCH SECTION)
         ========================================================================= --}}
    <div class="search-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-4">
                        <span class="accent-script" style="color: var(--main-orange); font-size: 2.2rem;">Find Invitation</span>
                        <h2 class="display-6 fw-bold" style="font-family: 'Cormorant Garamond', serif;">Cari Undangan Anda</h2>
                        <p class="text-muted small">Temukan undangan digital pernikahan kerabat atau sahabat Anda</p>
                    </div>

                    <div class="search-card">
                        <form action="{{ url('/') }}#event-list" method="GET">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-9">
                                    <div class="search-input-group">
                                        <i class="bi bi-search text-muted fs-5 me-2"></i>
                                        <input type="text" name="cari" list="mempelaiOptions" placeholder="Ketik nama mempelai atau acara..." value="{{ request('cari') }}" autocomplete="off">
                                    </div>
                                    <datalist id="mempelaiOptions">
                                        @if(isset($mempelaiList))
                                            @foreach($mempelaiList as $namaEvent)
                                                <option value="{{ $namaEvent }}">
                                            @endforeach
                                        @endif
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn-cta-primary w-100 justify-content-center" type="submit">
                                        <span>Cari Sekarang</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         BAGIAN 3: DAFTAR UNDANGAN TERBARU
         ========================================================================= --}}
    <div class="container pb-5 pt-3" id="event-list">
        <div class="text-center mb-5">
             <span class="accent-script" style="color: var(--main-orange); font-size: 2.2rem;">Our Collections</span>
             <h2 class="display-6 fw-bold" style="font-family: 'Cormorant Garamond', serif;">Daftar Undangan Terbaru</h2>
             <div style="color: var(--gold); font-size: 1.3rem;"><i class="bi bi-flower1"></i></div>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse ($events as $event)
                <div class="col-md-6 col-lg-4">
                    <div class="card event-card">
                        <div class="event-img-wrapper">
                            <div class="date-badge">
                                <div class="fs-4 fw-bold" style="line-height: 1;">{{ \Carbon\Carbon::parse($event->tanggal)->format('d') }}</div>
                                <small class="text-uppercase fw-bold" style="letter-spacing: 1px; font-size: 0.75rem;">{{ \Carbon\Carbon::parse($event->tanggal)->format('M') }}</small>
                            </div>
                            <div class="category-badge">{{ $event->kategori ?? 'Wedding' }}</div>
                            @if($event->background)
                                <img src="{{ asset('storage/' . $event->background) }}" alt="{{ $event->nama }}">
                            @else
                                <img src="{{ asset('img/hero-banner.jpg') }}" alt="{{ $event->nama }}">
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="event-title">{{ $event->nama }}</h5>
                            <div style="color: var(--main-orange); margin: 6px 0; font-size: 1.1rem;"><i class="bi bi-flower1"></i></div>
                            <div class="mb-2 text-muted small text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                <i class="bi bi-calendar3 me-1 text-warning"></i>
                                {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}
                            </div>
                            @if(!empty($event->lokasi))
                                <div class="mb-3 text-muted small text-truncate">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i> {{ $event->lokasi }}
                                </div>
                            @endif
                            <div class="mt-auto pt-2">
                                <a href="{{ url('event/' . $event->id) }}" class="btn btn-outline-dark rounded-pill px-4 py-2 stretched-link w-100" style="border-color: #FED7AA; color: #C2410C; font-weight: 700; letter-spacing: 0.5px;">
                                    Buka Undangan <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="py-5 bg-white rounded-4 border p-4 shadow-sm" style="max-width: 500px; margin: auto;">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                        <h4 class="mt-3 fw-bold" style="font-family: 'Cormorant Garamond', serif;">Belum Ada Undangan</h4>
                        <p class="text-muted small">Jadilah yang pertama untuk mendaftarkan momen pernikahan Anda bersama kami.</p>
                        <a href="{{ route('ajukan.create') }}" class="btn-cta-primary mt-2">Ajukan Undangan Sekarang</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- SCRIPTS SWIPER --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        if (document.querySelector('.mySwiper')) {
            var swiper = new Swiper(".mySwiper", {
                loop: true,
                effect: "fade",
                speed: 1000,
                autoplay: { delay: 4000, disableOnInteraction: false },
                pagination: { el: ".swiper-pagination", clickable: true },
                navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            });
        }
    </script>
@endsection