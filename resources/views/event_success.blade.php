@extends('layouts.main')

@section('content')
<style>
    /* --- FONT IMPORT --- */
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap');

    :root {
        --gold: #D4AF37;
        --gold-light: #F3E5AB;
        --terracotta: #C2410C;
        --cream-transparent: rgba(255, 247, 237, 0.85);
        --dark: #431407;
        --ticket-bg: #FFFCF5;
    }

    html, body {
        width: 100%;
        min-height: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Lato', sans-serif;
        color: var(--dark);
        overflow-x: hidden;
    }

    /* --- BACKGROUND HERO --- */
    .wedding-bg {
        min-height: 100vh;
        width: 100%;
        background: url('{{ $event->background ? asset('storage/' . $event->background) : asset('img/hero-banner.jpg') }}') no-repeat center center/cover;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        position: relative;
    }

    .wedding-bg::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(40, 10, 0, 0.35); /* Overlay */
        z-index: 1;
    }

    /* --- GLASS CARD UTAMA --- */
    .glass-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 500px;
        background-color: var(--cream-transparent);
        backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(212, 175, 55, 0.4);
        border-radius: 20px;
        padding: 3rem 2rem;
        text-align: center;
        box-shadow: 0 30px 60px rgba(0,0,0,0.25);
    }

    /* --- TYPOGRAPHY --- */
    .script-title {
        font-family: 'Great Vibes', cursive;
        font-size: 3.5rem;
        color: var(--terracotta);
        margin-bottom: 0;
        line-height: 1.2;
        text-shadow: 0 2px 2px rgba(255,255,255,0.8);
    }

    .serif-subtitle {
        font-family: 'Cormorant Garamond', serif;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--gold);
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }

    .guest-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--dark);
        border-bottom: 1px solid rgba(194, 65, 12, 0.2);
        display: inline-block;
        padding-bottom: 5px;
        margin-bottom: 10px;
    }

    /* --- PREMIUM TICKET DESIGN --- */
    .premium-ticket {
        background-color: var(--ticket-bg);
        border: 2px solid var(--gold);
        border-radius: 12px;
        margin-top: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.15);
        transition: transform 0.3s;
    }

    .premium-ticket:hover {
        transform: translateY(-5px);
    }

    /* Garis Emas Atas Bawah Tiket */
    .premium-ticket::before, .premium-ticket::after {
        content: '';
        position: absolute;
        left: 0; right: 0;
        height: 5px;
        background: repeating-linear-gradient(
            45deg,
            var(--gold),
            var(--gold) 10px,
            #FFF 10px,
            #FFF 20px
        );
    }
    .premium-ticket::before { top: 0; }
    .premium-ticket::after { bottom: 0; }

    /* Efek Lubang Sobekan (Perforation) */
    .ticket-rip {
        position: relative;
        height: 20px;
        background: var(--ticket-bg);
        margin: 20px -2px; /* Melebar dikit keluar border */
    }
    .ticket-rip::before {
        content: "--------------------------------------------------";
        position: absolute;
        top: 50%; left: 0; right: 0;
        transform: translateY(-50%);
        color: var(--gold);
        font-weight: bold;
        letter-spacing: 4px;
        overflow: hidden;
        white-space: nowrap;
        opacity: 0.5;
        text-align: center;
    }
    .ticket-rip::after {
        /* Lingkaran kiri kanan */
        content: '';
        position: absolute;
        top: 50%; left: -10px;
        width: 20px; height: 20px;
        background-color: var(--terracotta); /* Warna background body */
        border-radius: 50%;
        box-shadow: 20px 0 0 0 var(--terracotta) inset; /* Trick untuk lubang kanan */
        transform: translateY(-50%);
        z-index: 2;
    }
    /* Tambahan lubang kanan manual */
    .hole-right {
        position: absolute;
        top: 50%; right: -12px; /* Sesuaikan posisi */
        width: 24px; height: 24px;
        background-color: rgba(67, 20, 7, 0.2); /* Warna overlay background */
        border-radius: 50%;
        transform: translateY(-50%);
        z-index: 2;
        box-shadow: inset 2px 2px 5px rgba(0,0,0,0.2); /* Efek kedalaman */
    }
    .hole-left {
        position: absolute;
        top: 50%; left: -12px;
        width: 24px; height: 24px;
        background-color: rgba(67, 20, 7, 0.2);
        border-radius: 50%;
        transform: translateY(-50%);
        z-index: 2;
        box-shadow: inset -2px 2px 5px rgba(0,0,0,0.2);
    }

    .ticket-content {
        padding: 30px 20px;
    }

    .qr-box {
        background: #fff;
        padding: 10px;
        display: inline-block;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .ticket-code {
        font-family: 'Courier New', monospace;
        font-weight: 800;
        font-size: 1.5rem;
        letter-spacing: 3px;
        color: var(--dark);
        margin-top: 15px;
    }

    /* --- BUTTONS --- */
    .btn-action {
        background-color: var(--terracotta);
        color: white;
        border-radius: 50px;
        padding: 12px 25px;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(194, 65, 12, 0.3);
        margin: 5px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-action:hover {
        background-color: #A0360A;
        transform: translateY(-2px);
        color: white;
    }
    
    .btn-outline {
        background: transparent;
        color: var(--terracotta);
        border: 1px solid var(--terracotta);
    }
    .btn-outline:hover {
        background: var(--terracotta);
        color: white;
    }

    /* --- ANIMASI --- */
    .animate-pop {
        animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
        transform: scale(0.5);
    }
    @keyframes popIn {
        to { opacity: 1; transform: scale(1); }
    }
</style>

<div class="wedding-bg">
    <div class="glass-card animate__animated animate__fadeInUp">
        
        {{-- Header Sukses --}}
        <div class="mb-2">
            <div class="icon-check mb-3">
                <i class="fas fa-check-circle text-success" style="font-size: 3rem; background: #fff; border-radius: 50%; box-shadow: 0 0 20px rgba(140, 198, 63, 0.4);"></i>
            </div>
            <h1 class="script-title">Registration Confirmed</h1>
            <p class="serif-subheader">You are officially on the list!</p>
        </div>

        {{-- Nama Tamu --}}
        <div class="guest-info mb-4">
            <span class="small text-muted fst-italic">Special Invite For</span><br>
            <span class="guest-name">{{ $nama }}</span>
        </div>

        {{-- TIKET DIGITAL (QR CODE) --}}
        @if($qrcode)
        <div class="premium-ticket animate-pop" style="animation-delay: 0.3s;">
            {{-- Lubang Tiket Kiri Kanan --}}
            <div class="ticket-rip">
                <div class="hole-left"></div>
                <div class="hole-right"></div>
            </div>

            <div class="ticket-content">
                <p class="serif-subheader mb-2" style="color: var(--terracotta);">Your Digital Pass</p>
                
                {{-- QR Code Image --}}
                <div class="qr-box shadow-sm">
                    <img src="{{ $qrcode }}" alt="QR Code" class="img-fluid" style="width: 160px; height: 160px;">
                </div>

                {{-- Kode Tiket --}}
                <div class="ticket-code">{{ $kode }}</div>
                
                <p class="small text-muted mt-2 mb-0 fst-italic">
                    <i class="fas fa-info-circle me-1 text-warning"></i> Tunjukkan QR ini di pintu masuk.
                </p>
            </div>
        </div>
        @endif

        {{-- Pesan Tambahan --}}
        <div class="mt-4 mb-4">
            <p class="small text-muted">
                <i class="fas fa-envelope-open-text me-1"></i> 
                Tiket PDF juga telah dikirim ke email Anda.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex justify-content-center flex-wrap">
            <button onclick="window.print()" class="btn-action">
                <i class="fas fa-download me-2"></i> Simpan / Cetak
            </button>
            <a href="{{ url('/') }}" class="btn-action btn-outline">
                <i class="fas fa-home me-2"></i> Beranda
            </a>
        </div>

    </div>
</div>

{{-- Script Print Otomatis (Opsional) --}}
<script>
    // Opsional: Style khusus saat Print agar hanya tiket yang tercetak rapi
    const style = document.createElement('style');
    style.innerHTML = `
        @media print {
            body * { visibility: hidden; }
            .premium-ticket, .premium-ticket * { visibility: visible; }
            .premium-ticket { position: absolute; left: 0; top: 0; width: 100%; margin: 0; box-shadow: none; border: 2px solid #000; }
            .glass-card { background: none; border: none; box-shadow: none; }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection