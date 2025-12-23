@extends('admin.template')
@section('content')
    <style>
        .stat-card {
            border-radius: 15px;
            overflow: hidden;
            border: none;
            transition: transform 0.3s;
            position: relative;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 3.5rem;
            opacity: 0.1;
            color: #000;
        }
        .stat-val {
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
        }
        /* Card Colors */
        .bg-gradient-primary { background: linear-gradient(135deg, #101426, #1b213b); color: white; }
        .bg-gradient-success { background: linear-gradient(135deg, #8CC63F, #2E7D32); color: white; }
    </style>

    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h2 class="mb-0">Halo, {{ $user->name }}!</h2>
            <p class="text-muted">Selamat datang kembali di panel admin.</p>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-light text-dark border p-2">
                <i class="far fa-clock me-1"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card stat-card bg-gradient-primary shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-white-50 text-uppercase fw-bold fs-6">Total Event</h5>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-val text-white">{{ $totalEvent }}</span>
                    </div>
                    <i class="fas fa-calendar-alt stat-icon text-white"></i>
                    <div class="mt-3">
                        <a href="{{ route('admin.event.index') }}" class="text-white text-decoration-none small">
                            Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card stat-card bg-gradient-success shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-white-50 text-uppercase fw-bold fs-6">Total Peserta Terdaftar</h5>
                    <div class="d-flex align-items-center mt-2">
                        <span class="stat-val text-white">{{ $totalPeserta }}</span>
                    </div>
                    <i class="fas fa-users stat-icon text-white"></i>
                    <div class="mt-3">
                        <a href="{{ route('admin.peserta.index') }}" class="text-white text-decoration-none small">
                            Lihat Data <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection