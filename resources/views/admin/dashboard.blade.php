@extends('admin.template')
@section('content')
    <style>
        /* --- FONT IMPORT --- */
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Lato:wght@300;400;700&display=swap');

        /* --- DASHBOARD SPECIFIC STYLES --- */
        .text-wedding-primary { color: #C2410C !important; } /* Terracotta */
        .text-wedding-dark { color: #431407 !important; }    /* Dark Brown */
        .text-wedding-muted { color: #7C2D12 !important; }   /* Muted Brown */

        .stat-card {
            border: 1px solid rgba(194, 65, 12, 0.1); /* Halus Border Orange */
            border-radius: 16px;
            background: #FFFFFF;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(194, 65, 12, 0.1) !important;
            border-color: rgba(194, 65, 12, 0.3);
        }

        /* Dekorasi Icon Besar di Background */
        .stat-icon-bg {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            color: #C2410C;
            opacity: 0.05; /* Sangat transparan agar tidak mengganggu teks */
            transform: rotate(-10deg);
        }

        .stat-val {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 700;
            line-height: 1;
            color: #431407; /* Pastikan angka berwarna gelap */
        }

        .stat-label {
            font-family: 'Lato', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #7C2D12; /* Warna label agak gelap */
        }

        /* Tombol Link Kecil */
        .stat-link {
            font-size: 0.85rem;
            color: #C2410C;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: gap 0.2s;
        }
        .stat-link:hover {
            color: #9A3412;
            gap: 5px; /* Efek panah bergerak */
        }

        .badge-date {
            background-color: #FFF7ED;
            color: #C2410C;
            border: 1px solid #FED7AA;
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 500;
        }
    </style>

    {{-- HEADER SECTION --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h2 class="mb-1 fw-bold text-wedding-dark" style="font-family: 'Cormorant Garamond', serif;">Halo, {{ $user->name }}!</h2>
            <p class="text-wedding-muted mb-0">Selamat datang kembali di panel admin pernikahan.</p>
        </div>
        <div class="col-md-4 text-end mt-3 mt-md-0">
            <span class="badge-date">
                <i class="far fa-clock me-1"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="row">
        {{-- CARD 1: TOTAL EVENT --}}
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label mb-2">Total Wedding</div>
                            <div class="stat-val mb-3">{{ $totalEvent ?? '0' }}</div>
                            <a href="{{ route('admin.event.index') }}" class="stat-link">
                                Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                        <div class="icon-circle bg-orange-50 text-wedding-primary p-3 rounded-circle">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                    </div>
                    {{-- Icon Background Dekoratif --}}
                    <i class="fas fa-calendar-alt stat-icon-bg"></i>
                </div>
            </div>
        </div>

        {{-- CARD 2: PESERTA --}}
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label mb-2">Total Peserta</div>
                            <div class="stat-val mb-3">{{ $totalPeserta ?? '0' }}</div>
                            <a href="{{ route('admin.peserta.index') }}" class="stat-link">
                                Lihat Data <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                        <div class="icon-circle bg-orange-50 text-wedding-primary p-3 rounded-circle">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                    {{-- Icon Background Dekoratif --}}
                    <i class="fas fa-users stat-icon-bg"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- OPTIONAL: SECTION TAMBAHAN (ACTIVITY/QUICK ACTION) --}}
    <div class="row">
        <div class="col-12">
            <div class="card stat-card p-4">
                <h4 class="text-wedding-dark font-serif fw-bold mb-3">Akses Cepat</h4>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('admin.event.index') }}" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-plus me-2"></i> Buat Event Baru
                    </a>
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="fas fa-images me-2"></i> Upload Galeri
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection