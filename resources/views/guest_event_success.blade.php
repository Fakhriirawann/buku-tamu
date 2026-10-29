@extends('layouts.main')

@section('content')
<style>
    /* --- FONT IMPORT --- */
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap');

    :root {
        --gold: #D4AF37;
        --terracotta: #C2410C;
        --cream-transparent: rgba(255, 247, 237, 0.9);
        --dark: #431407;
    }

    html, body {
        width: 100%;
        min-height: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Lato', sans-serif;
        color: var(--dark);
    }

    /* --- BACKGROUND HERO --- */
    .wedding-bg {
        min-height: 100vh;
        width: 100%;
        background: url('{{ asset('img/bg-pengajuan.jpg') }}') no-repeat center center/cover;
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
        background: radial-gradient(circle at center, rgba(67, 20, 7, 0.4) 0%, rgba(46, 16, 5, 0.65) 100%);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 1;
    }

    /* --- GLASS CARD --- */
    .glass-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 600px;
        background-color: var(--cream-transparent);
        backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
        border: 2px solid rgba(212, 175, 55, 0.5);
        border-radius: 12px;
        padding: 3rem 2rem;
        text-align: center;
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
    }

    /* --- ORNAMEN SUDUT --- */
    .corner-ornament {
        position: absolute;
        width: 70px;
        height: 70px;
        opacity: 0.6;
        pointer-events: none;
    }
    .top-left { top: 0; left: 0; }
    .top-right { top: 0; right: 0; transform: scaleX(-1); }
    .bottom-left { bottom: 0; left: 0; transform: scaleY(-1); }
    .bottom-right { bottom: 0; right: 0; transform: scale(-1); }

    /* --- TYPOGRAPHY & ELEMENTS --- */
    .success-icon {
        width: 80px; height: 80px;
        background: #fff;
        border-radius: 50%;
        border: 2px solid var(--gold);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--terracotta);
        font-size: 40px;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .script-title {
        font-family: 'Great Vibes', cursive;
        font-size: 3.5rem;
        color: var(--terracotta);
        line-height: 1.2;
        margin-bottom: 0.5rem;
    }

    .serif-subtitle {
        font-family: 'Cormorant Garamond', serif;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 700;
        color: var(--gold);
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    .info-box {
        background: rgba(255, 255, 255, 0.6);
        border: 1px dashed var(--gold);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .btn-wedding {
        background-color: var(--terracotta);
        color: white;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 12px 30px;
        border-radius: 50px;
        border: 1px solid var(--terracotta);
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(194, 65, 12, 0.3);
    }
    .btn-wedding:hover {
        background-color: #9A3412;
        transform: translateY(-2px);
        color: white;
    }
</style>

{{-- SVG Ornamen (Hidden) --}}
<svg style="display: none;">
    <symbol id="corner-art" viewBox="0 0 100 100">
        <path fill="var(--gold)" d="M0,0 v30 q0,10 10,10 h20 q10,0 10,-10 v-20 q0,-10 -10,-10 z M5,5 h20 q5,0 5,5 v20 q0,5 -5,5 h-20 q-5,0 -5,-5 v-20 q0,-5 5,-5"/>
        <path fill="none" stroke="var(--gold)" stroke-width="2" d="M90,10 q-10,0 -15,5 t-5,15 v60 M10,90 q0,-10 5,-15 t15,-5 h60"/>
    </symbol>
</svg>

<div class="wedding-bg">
    <div class="glass-card animate__animated animate__fadeInUp">
        
        {{-- Ornamen Sudut --}}
        <svg class="corner-ornament top-left"><use href="#corner-art"/></svg>
        <svg class="corner-ornament top-right"><use href="#corner-art"/></svg>
        <svg class="corner-ornament bottom-left"><use href="#corner-art"/></svg>
        <svg class="corner-ornament bottom-right"><use href="#corner-art"/></svg>

        {{-- Icon Success --}}
        <div class="success-icon animate__animated animate__bounceIn delay-1s">
            <i class="bi bi-check-lg"></i>
        </div>

        {{-- Pesan Sukses --}}
        <h1 class="script-title">Terima Kasih</h1>
        <p class="serif-subtitle">Pengajuan Event Berhasil!</p>

        {{-- Detail Info --}}
        <div class="info-box">
            <p class="mb-2" style="font-size: 1.1rem; color: var(--dark);">
                Halo, <strong>{{ session('nama_pengaju') ?? 'Kakak' }}</strong>!
            </p>
            <p class="text-muted small mb-0">
                Pengajuan untuk event <strong>"{{ session('nama_event') ?? 'Event Anda' }}"</strong> telah kami terima. 
                <br><br>
                Tim kami akan segera memverifikasi data Anda dan menghubungi via 
                <span class="text-success fw-bold"><i class="bi bi-whatsapp"></i> WhatsApp</span> 
                untuk proses selanjutnya.
            </p>
        </div>

        {{-- Tombol --}}
        <a href="{{ url('/') }}" class="btn-wedding">
            <i class="bi bi-house-heart me-2"></i> Kembali ke Beranda
        </a>

    </div>
</div>
@endsection