@extends('layouts.main')
@section('content')
    <style>
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .success-background {
            width: 100vw;
            min-height: 100vh;
            background: url('{{ asset('storage/' . $event->background) }}') center/cover no-repeat;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 0;
        }

        .success-content {
            position: relative;
            z-index: 1;
            width: 90%;
            max-width: 600px;
        }
    </style>

    <div class="success-background">
        <div class="overlay"></div>
        <div class="success-content">
            <div class="card border-0 shadow-lg rounded-4 bg-white">
                <div class="card-body p-5 text-center">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>

                    <!-- Success Message -->
                    <h2 class="fw-bold text-success mb-3">Registrasi Berhasil!</h2>
                    <p class="text-muted mb-4">
                        Terima kasih <strong>{{ $nama }}</strong>, pendaftaran Anda untuk event 
                        <strong>{{ $eventNama }}</strong> telah berhasil.
                    </p>

                    <!-- QR Code -->
                    @if($qrcode)
                    <div class="mb-4 p-4 bg-light rounded">
                        <h5 class="mb-3">Kode Tiket Anda</h5>
                        <div class="mb-2">
                            <strong class="text-primary" style="font-size: 24px; letter-spacing: 2px;">{{ $kode }}</strong>
                        </div>
                        <div class="mb-3">
                            <img src="{{ $qrcode }}" alt="QR Code" class="img-fluid" style="max-width: 250px;">
                        </div>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-info-circle"></i> Simpan QR Code ini untuk check-in di lokasi acara
                        </p>
                    </div>
                    @endif

                    <!-- Info -->
                    <div class="alert alert-info">
                        <i class="fas fa-envelope"></i> 
                        Tiket PDF telah dikirim ke email Anda. Silakan cek inbox atau spam folder.
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        <a href="{{ url('/event/' . $event->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Form
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-secondary">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Clear session setelah ditampilkan
        setTimeout(function() {
            // Session akan di-clear oleh server setelah beberapa waktu
        }, 5000);
    </script>
@endsection

