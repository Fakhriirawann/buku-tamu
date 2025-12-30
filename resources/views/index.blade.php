@extends('layouts.main')

@section('content')
    {{-- CSS Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        /* --- FONT & COLOR SETUP --- */
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lato:wght@300;400&family=Great+Vibes&display=swap');

        :root {
            --main-orange: #C2410C;
            --light-orange: #FFF7ED;
            --text-dark: #431407;
            --text-muted: #7C2D12;
            --swiper-theme-color: #fff;
        }

        body {
            background-color: var(--light-orange);
            font-family: 'Lato', sans-serif;
            color: var(--text-dark);
        }

        /* --- 1. SWIPER / HERO SECTION --- */
        .swiper { width: 100%; height: 80vh; min-height: 450px; }
        @media (max-width: 768px) { .swiper { height: 40vh; min-height: 250px; } }
        
        .swiper-slide { position: relative; overflow: hidden; background-color: #000; }
        
        /* PERBAIKAN DI SINI: MENGHAPUS TRANSITION & TRANSFORM AGAR GAMBAR DIAM */
        .swiper-slide img { 
            display: block; 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            /* Tidak ada transition atau transform */
        }
        
        .img-darken { filter: brightness(0.60); }

        /* --- NAVIGATION BUTTONS --- */
        .swiper-button-next, .swiper-button-prev { background-color: rgba(255, 255, 255, 0.2); backdrop-filter: blur(5px); width: 50px; height: 50px; border-radius: 50%; color: #fff; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.3); }
        .swiper-button-next::after, .swiper-button-prev::after { font-size: 20px; font-weight: bold; }
        .swiper-button-next:hover, .swiper-button-prev:hover { background-color: var(--main-orange); border-color: var(--main-orange); transform: scale(1.1); box-shadow: 0 0 15px rgba(194, 65, 12, 0.5); }
        @media (max-width: 768px) { .swiper-button-next, .swiper-button-prev { display: none; } }

        /* --- CAPTION / CARD --- */
        .hero-caption-container { position: absolute; top: 0; left: 0; right: 0; bottom: 0; display: flex; align-items: center; justify-content: center; z-index: 10; }
        .hero-caption { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 16px; padding: 3rem; max-width: 700px; width: 90%; text-align: center; color: #fff; box-shadow: 0 15px 40px rgba(0,0,0,0.3); animation: fadeUp 0.8s ease-out; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .accent-script { font-family: 'Great Vibes', cursive; color: #FFEDD5; font-size: 2.8rem; line-height: 1.2; display: block; margin-bottom: 5px; }
        .hero-title { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem; text-shadow: 0 4px 15px rgba(0,0,0,0.4); }
        .hero-desc { font-size: 1.1rem; margin-bottom: 2rem; color: #f8f8f8; font-weight: 300; }
        .btn-banner { background-color: var(--main-orange); color: white; border-radius: 50px; padding: 12px 40px; font-family: 'Cormorant Garamond', serif; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; transition: all 0.3s; border: none; }
        .btn-banner:hover { background-color: #9A3412; color: white; transform: translateY(-3px); }

        /* --- 2. SEARCH BOX --- */
        .search-section { padding: 3rem 0; background: var(--light-orange); position: relative; z-index: 5; }
        .search-card { background: #fff; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(194, 65, 12, 0.08); border: 1px solid rgba(194, 65, 12, 0.1); }
        .swiper-pagination-bullet-active { background-color: var(--main-orange) !important; }

        /* --- 3. EVENT CARD --- */
        .event-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(194, 65, 12, 0.08);
            overflow: hidden;
            height: 100%;
            transition: all 0.3s ease;
            background: white;
            display: flex;
            flex-direction: column;
        }
        .event-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(194, 65, 12, 0.18); }
        .event-img-wrapper { position: relative; height: 250px; overflow: hidden; }
        .event-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .event-card:hover .event-img-wrapper img { transform: scale(1.05); } /* Zoom hanya untuk card event kecil di bawah */
        
        .date-badge { position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.95); color: var(--main-orange); padding: 8px 12px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-family: 'Cormorant Garamond', serif; }
        
        .category-badge {
            position: absolute; top: 15px; left: 15px; background: var(--main-orange); color: #fff;
            padding: 6px 18px; border-radius: 50px; font-size: 0.8rem; text-transform: uppercase;
            letter-spacing: 1px; font-weight: 600; box-shadow: 0 4px 10px rgba(194, 65, 12, 0.3);
        }
        .card-body { padding: 2rem !important; text-align: center; display: flex; flex-direction: column; flex-grow: 1; }
        .event-title { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 700; color: var(--text-dark); margin-bottom: 0.5rem; }
    </style>

    {{-- BAGIAN 1: HERO SLIDER --}}
    <div class="container-fluid p-0">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                @forelse ($banner as $b)
                    <div class="swiper-slide">
                        <img src="{{ asset('uploads/galeri/' . $b->gambar) }}" 
                             class="{{ ($b->judul) ? 'img-darken' : '' }}" 
                             alt="Banner Event">

                        @if($b->judul)
                            <div class="hero-caption-container">
                                <div class="hero-caption">
                                    <span class="accent-script">Save The Date</span>
                                    <h1 class="hero-title">{{ $b->judul }}</h1>
                                    @if($b->keterangan)
                                        <p class="hero-desc d-none d-md-block">{{ $b->keterangan }}</p>
                                    @endif
                                    <div class="mt-4">
                                        <a href="#event-list" class="btn-banner">Lihat Koleksi</a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="swiper-slide">
                        <img src="{{ asset('img/hero-banner.jpg') }}" class="img-darken" alt="Default">
                        <div class="hero-caption-container">
                            <div class="hero-caption">
                                <span class="accent-script">Welcome to</span>
                                <h1 class="hero-title">BUKUTAMU.ID</h1>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    {{-- BAGIAN 2: PENCARIAN --}}
    <div class="search-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-4">
                        <span class="accent-script" style="color: var(--main-orange); font-size: 2rem;">Find Invitation</span>
                        <h2 class="display-6 fw-bold">Cari Undangan Anda</h2>
                    </div>
                    <div class="search-card">
                        <form action="{{ url('/') }}#event-list" method="GET">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-9">
                                    <label class="fw-bold mb-2" style="color: var(--text-dark)">Nama Mempelai / Event</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-4" style="border-color: #FED7AA;"><i class="bi bi-search text-muted"></i></span>
                                        <input type="text" name="cari" list="mempelaiOptions" class="form-control border-start-0 rounded-end-pill py-3" placeholder="Ketik nama..." value="{{ request('cari') }}" autocomplete="off" style="border-color: #FED7AA; box-shadow: none;">
                                    </div>
                                    <datalist id="mempelaiOptions">
                                        @if(isset($mempelaiList)) @foreach($mempelaiList as $namaEvent) <option value="{{ $namaEvent }}"> @endforeach @endif
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-banner w-100 py-3" type="submit" style="border-radius: 50px; box-shadow: none;">Cari</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BAGIAN 3: LIST EVENT --}}
    <div class="container pb-5" id="event-list">
        <div class="text-center mb-5">
             <span class="accent-script" style="color: var(--main-orange);">Our Collections</span>
             <h2 class="display-6 fw-bold" style="font-family: 'Cormorant Garamond', serif;">Daftar Undangan Terbaru</h2>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse ($events as $event)
                <div class="col-md-6 col-lg-4">
                    <div class="card event-card">
                        <div class="event-img-wrapper">
                            <div class="date-badge">
                                <div class="fs-3 fw-bold" style="line-height: 1;">{{ \Carbon\Carbon::parse($event->tanggal)->format('d') }}</div>
                                <small class="text-uppercase" style="letter-spacing: 1px;">{{ \Carbon\Carbon::parse($event->tanggal)->format('M') }}</small>
                            </div>
                            <div class="category-badge">Wedding</div>
                            @if($event->background)
                                <img src="{{ asset('storage/' . $event->background) }}" alt="{{ $event->nama }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light" style="background-color: #FFEDD5;">
                                    <i class="bi bi-heart-fill" style="font-size: 4rem; color: var(--main-orange); opacity: 0.5;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="event-title">{{ $event->nama }}</h5>
                            <div style="color: var(--main-orange); margin: 10px 0; font-size: 1.2rem;"><i class="bi bi-flower1"></i></div>
                            <div class="mb-3 text-muted small text-uppercase" style="letter-spacing: 1px; font-weight: 500;">
                                {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}
                            </div>
                            <div class="mt-auto">
                                <a href="{{ url('event/' . $event->id) }}" class="btn btn-outline-dark rounded-pill px-4 py-2 stretched-link" style="border-color: #FED7AA; color: #C2410C; font-weight: 600;">Lihat Undangan</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Tidak ada data event ditemukan.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- SCRIPTS SWIPER --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            effect: "fade", /* Fade antar slide tetap aktif agar transisi halus */
            speed: 1000,
            autoplay: { delay: 3000, disableOnInteraction: false },
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        });
    </script>
@endsection