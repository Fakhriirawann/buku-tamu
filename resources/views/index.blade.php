@extends('layouts.main')
@section('content')
    <!-- ✅ Carousel Start -->
    <div class="container-fluid header-carousel px-0 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($banner as $i => $b)
                    <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                        <div class="ratio ratio-16x9">
                            <img class="w-100 h-100 object-fit-cover" src="{{ asset('uploads/galeri/' . $b->gambar) }}"
                                alt="Image {{ $b->judul }}">
                        </div>
                        <div class="carousel-caption d-flex align-items-center justify-content-center">
                            <div class="bg-dark bg-opacity-50 p-4 rounded-4">
                                <h1 class="display-5 text-white fw-bold mb-3">{{ $b->judul }}</h1>
                                <p class="mb-0 text-white">{{ $b->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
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
    <!-- ✅ Carousel End -->


    <!-- 🧠 Event Section -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">🎯 Daftar Event Terbaru</h2>
            <p class="text-muted">Ikuti event menarik yang sedang berlangsung!</p>
        </div>

        <div class="row g-4">
            @forelse ($events as $event)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="ratio ratio-16x9">
                            <img src="{{ asset('storage/' . $event->background) }}"
                                class="card-img-top object-fit-cover rounded-top-4" alt="{{ $event->nama }}">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold mb-2">{{ $event->nama }}</h5>
                            <p class="text-muted small mb-3">
                                <i
                                    class="fa fa-calendar me-2"></i>{{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d F Y') }}
                            </p>
                            <p class="text-secondary flex-grow-1">{!! Str::limit($event->deskripsi, 100) !!}</p>
                            <a href="{{ url('event/' . $event->id) }}" class="btn btn-primary mt-auto w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada event yang tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

<style>
    /* ✅ Pastikan tinggi semua carousel konsisten */
    .header-carousel .carousel-item {
        height: 70vh;
        min-height: 400px;
    }

    .header-carousel img {
        object-fit: cover;
        height: 100%;
        width: 100%;
    }

    .carousel-caption {
        bottom: 0;
    }
</style>
