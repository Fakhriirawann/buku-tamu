@extends('layouts.main')
@section('content')
    <style>
        /* --- HERO CAROUSEL --- */
        .hero-carousel .carousel-item {
            height: 90vh;
            min-height: 600px;
            position: relative;
        }

        .hero-carousel img {
            object-fit: cover;
            height: 100%;
            width: 100%;
            filter: brightness(0.5);
        }

        .hero-caption {
            background: rgba(16, 20, 38, 0.7); /* Glassmorphism Dark Navy */
            backdrop-filter: blur(10px);
            border: 1px solid rgba(140, 198, 63, 0.3);
            border-radius: 30px;
            padding: 3rem;
            max-width: 850px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        /* Tombol Login di Hero */
        .btn-login-hero {
            border: 2px solid #fff;
            color: #fff;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 700;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-login-hero:hover {
            background: #fff;
            color: var(--navy-bg);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }

        /* --- EVENT CARD --- */
        .event-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .event-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 240px;
            background-color: var(--navy-bg); /* Fallback color */
        }

        .event-img-wrapper img {
            transition: transform 0.6s ease;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-card:hover .event-img-wrapper img {
            transform: scale(1.1);
        }

        /* --- DEFAULT IMAGE PLACEHOLDER --- */
        .event-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--navy-bg), #232946);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .event-placeholder::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 15px 15px;
            opacity: 0.5;
        }

        .event-placeholder i {
            font-size: 6rem;
            color: var(--lime-accent);
            opacity: 0.8;
            transform: rotate(-15deg);
            transition: transform 0.5s ease;
            text-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .event-card:hover .event-placeholder i {
            transform: rotate(0deg) scale(1.1);
            color: #fff;
        }

        /* Badge Tanggal */
        .event-date-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(16, 20, 38, 0.9);
            border: 1px solid var(--lime-accent);
            border-radius: 12px;
            padding: 8px 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            font-weight: bold;
            color: var(--lime-accent);
            z-index: 5;
            backdrop-filter: blur(4px);
        }

        /* Badge Kategori Baru */
        .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--lime-accent);
            color: var(--navy-bg);
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 0.8rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            z-index: 5;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .event-title {
            font-weight: 800;
            color: var(--navy-bg);
            margin-bottom: 12px;
            line-height: 1.4;
            font-size: 1.35rem;
        }

        .event-desc {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Styling Filter */
        .filter-container {
            max-width: 400px;
            margin: 0 auto;
            position: relative;
        }
        .form-select-custom {
            border: 2px solid #eee;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            color: #555;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .form-select-custom:hover, .form-select-custom:focus {
            border-color: var(--lime-accent);
            background-color: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            outline: none;
        }
    </style>

    <div class="container-fluid p-0 mb-5 hero-carousel">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @forelse ($banner as $i => $b)
                    <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                        <img class="w-100" src="{{ asset('uploads/galeri/' . $b->gambar) }}" alt="Image {{ $b->judul }}">
                        <div class="carousel-caption d-flex align-items-center justify-content-center h-100">
                            <div class="hero-caption text-center animate__animated animate__fadeInUp">
                                <span class="badge bg-transparent border border-light mb-3 px-3 py-2 text-uppercase tracking-wider rounded-pill text-light">Featured Event</span>
                                <h1 class="display-3 text-white fw-bold mb-4" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">{{ $b->judul }}</h1>
                                <p class="fs-5 text-light mb-5 d-none d-md-block">{{ $b->keterangan }}</p>
                                
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="#event-list" class="btn btn-primary rounded-pill py-3 px-5 fw-bold shadow-lg">
                                        Lihat Event <i class="bi bi-arrow-down-circle ms-2"></i>
                                    </a>
                                    
                                    @guest
                                        <a href="{{ route('login') }}" class="btn-login-hero">
                                            Login Akun <i class="bi bi-box-arrow-in-right ms-2"></i>
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <div class="w-100 bg-dark" style="height: 100vh;"></div>
                        <div class="carousel-caption d-flex align-items-center justify-content-center h-100">
                            <div class="hero-caption text-center">
                                <h1 class="display-4 text-white fw-bold">Selamat Datang di E-PASS</h1>
                                <p class="text-white-50">Platform Event Terpercaya</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            @if (count($banner) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            @endif
        </div>
    </div>

    <div class="container py-5" id="event-list">
        <div class="text-center mb-4 wow fadeInUp" data-wow-delay="0.1s">
            <h5 style="color: var(--lime-accent);" class="text-uppercase fw-bold mb-2">Jelajahi Event</h5>
            <h2 class="display-5 fw-bold mb-0" style="color: var(--navy-bg);">Event Terbaru</h2>
            <div class="mt-3" style="width: 80px; height: 5px; background: var(--lime-accent); margin: 0 auto; border-radius: 50px;"></div>
        </div>

        {{-- 🔥 FILTER KATEGORI (BARU) 🔥 --}}
        <div class="filter-container mb-5 wow fadeInUp" data-wow-delay="0.2s">
            <form action="{{ url('/') }}#event-list" method="GET">
                <div class="input-group">
                    <select name="kategori" class="form-select form-select-custom text-center" onchange="this.form.submit()">
                        <option value="">📂 Tampilkan Semua Kategori</option>
                        @if(isset($kategoriList))
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->kategori }}" {{ (isset($selectedKategori) && $selectedKategori == $kat->kategori) ? 'selected' : '' }}>
                                    {{ $kat->kategori }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </form>
        </div>

        <div class="row g-4">
            @forelse ($events as $event)
                <div class="col-12 col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="0.{{ $loop->iteration }}s">
                    <div class="card event-card">
                        <div class="event-img-wrapper">
                            {{-- Badge Tanggal --}}
                            <div class="event-date-badge">
                                <div style="font-size: 1.4rem; line-height: 1;">{{ \Carbon\Carbon::parse($event->tanggal)->format('d') }}</div>
                                <div style="font-size: 0.8rem; text-transform: uppercase;">{{ \Carbon\Carbon::parse($event->tanggal)->format('M') }}</div>
                            </div>
                            
                            {{-- Badge Kategori (Jika Ada) --}}
                            @if($event->kategori)
                                <div class="category-badge">
                                    {{ $event->kategori }}
                                </div>
                            @endif

                            {{-- Gambar Event / Default Placeholder --}}
                            @if($event->background)
                                <img src="{{ asset('storage/' . $event->background) }}" alt="{{ $event->nama }}">
                            @else
                                <div class="event-placeholder">
                                    <i class="bi bi-ticket-perforated-fill"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-body p-4 d-flex flex-column h-100">
                            <h5 class="event-title">{{ $event->nama }}</h5>
                            
                            <div class="mb-3 text-muted small d-flex align-items-center">
                                <i class="bi bi-calendar-event me-2" style="color: var(--lime-accent);"></i> 
                                {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}
                            </div>
                            
                            <div class="event-desc flex-grow-1">
                                {!! Str::limit(strip_tags($event->deskripsi), 120) !!}
                            </div>
                            
                            <a href="{{ url('event/' . $event->id) }}" class="btn btn-primary w-100 rounded-pill fw-bold mt-3 stretched-link">
                                Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 wow fadeInUp">
                    <div class="bg-white rounded-4 p-5 shadow-sm border border-light mx-auto" style="max-width: 600px;">
                        <div class="mb-3">
                            <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="text-dark fw-bold">Tidak ada event ditemukan</h4>
                        <p class="text-muted">Untuk kategori: <strong>{{ $selectedKategori ?? 'yang dipilih' }}</strong></p>
                        
                        {{-- Tombol Reset --}}
                        @if(request('kategori'))
                            <a href="{{ url('/') }}#event-list" class="btn btn-outline-primary rounded-pill mt-3 px-4">
                                <i class="bi bi-arrow-counterclockwise me-2"></i> Tampilkan Semua Event
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection