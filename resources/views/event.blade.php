@extends('layouts.main')

@section('content')
<style>
    /* --- FONT IMPORT --- */
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap');

    :root {
        --gold: #D4AF37;
        --terracotta: #C2410C;
        /* UBAH DI SINI: Opacity diturunkan jadi 0.8 agar background terlihat */
        --cream-transparent: rgba(255, 247, 237, 0.8); 
        --dark: #431407;
        --input-bg: rgba(255, 255, 255, 0.6);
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
        /* Menggunakan background event jika ada, jika tidak pakai default */
        background: url('{{ $event->background ? asset('storage/' . $event->background) : asset('img/hero-banner.jpg') }}') no-repeat center center/cover;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 15px;
        position: relative;
    }

    /* Overlay lebih tipis agar background lebih jelas */
    .wedding-bg::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(40, 10, 0, 0.3); 
        z-index: 1;
    }

    /* --- GLASS CARD CONTAINER --- */
    .glass-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 900px;
        background-color: var(--cream-transparent);
        /* Blur dikurangi sedikit agar background lebih 'terasa' */
        backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
        border: 2px solid rgba(212, 175, 55, 0.5);
        border-radius: 16px;
        padding: 0;
        box-shadow: 0 30px 60px rgba(0,0,0,0.25);
        overflow: hidden;
    }

    /* --- LAYOUT GRID --- */
    .card-grid {
        display: flex;
        flex-wrap: wrap;
    }

    .card-left {
        flex: 1;
        padding: 3rem;
        /* Border pemisah dibuat lebih transparan */
        border-right: 1px solid rgba(212, 175, 55, 0.3);
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
        min-width: 300px;
    }

    .card-right {
        flex: 1.2;
        padding: 3rem;
        /* Background sisi kanan dibuat sedikit lebih terang dari sisi kiri */
        background-color: rgba(255, 255, 255, 0.2); 
        min-width: 320px;
    }

    /* --- ORNAMEN SUDUT --- */
    .corner-ornament {
        position: absolute;
        width: 70px;
        height: 70px;
        opacity: 0.8;
        pointer-events: none;
        z-index: 20;
    }
    .top-left { top: 0; left: 0; }
    .top-right { top: 0; right: 0; transform: scaleX(-1); }
    .bottom-left { bottom: 0; left: 0; transform: scaleY(-1); }
    .bottom-right { bottom: 0; right: 0; transform: scale(-1); }

    /* --- TYPOGRAPHY --- */
    .script-title {
        font-family: 'Great Vibes', cursive;
        font-size: 2.5rem;
        color: var(--terracotta);
        margin-bottom: 5px;
        line-height: 1.2;
        text-shadow: 0 1px 1px rgba(255,255,255,0.5);
    }
    
    .event-name {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 2rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--dark);
        margin-bottom: 20px;
        line-height: 1.1;
    }

    .event-meta {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        color: #431407; /* Warna diperjelas karena bg transparan */
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 600;
    }

    .divider-icon {
        color: var(--gold);
        font-size: 1.5rem;
        margin: 20px 0;
    }

    .rsvp-header {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--terracotta);
        border-bottom: 2px solid var(--gold);
        padding-bottom: 10px;
        margin-bottom: 25px;
        text-align: center;
    }

    /* --- FORM ELEMENTS --- */
    .form-label {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700; /* Dipertebal agar jelas di bg transparan */
        font-size: 1rem;
        color: var(--dark);
        margin-bottom: 4px;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    .form-control, .form-select {
        background-color: var(--input-bg);
        border: 1px solid rgba(212, 175, 55, 0.4);
        border-radius: 6px;
        padding: 10px 15px;
        font-family: 'Lato', sans-serif;
        color: var(--dark);
        transition: all 0.3s;
        font-weight: 500;
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: var(--terracotta);
        box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.1);
        outline: none;
    }

    .btn-rsvp {
        background-color: var(--terracotta);
        color: white;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 12px;
        border-radius: 50px;
        border: 1px solid var(--terracotta);
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(194, 65, 12, 0.3);
        margin-top: 20px;
    }
    .btn-rsvp:hover {
        background-color: #9A3412;
        transform: translateY(-2px);
        color: white;
    }

    /* --- RESPONSIVE --- */
    @media (max-width: 768px) {
        .card-grid { flex-direction: column; }
        .card-left { border-right: none; border-bottom: 1px solid rgba(212, 175, 55, 0.3); padding: 2rem; }
        .card-right { padding: 2rem; }
    }
</style>

{{-- SVG Ornamen --}}
<svg style="display: none;">
    <symbol id="corner-art" viewBox="0 0 100 100">
        <path fill="var(--gold)" d="M0,0 v30 q0,10 10,10 h20 q10,0 10,-10 v-20 q0,-10 -10,-10 z M5,5 h20 q5,0 5,5 v20 q0,5 -5,5 h-20 q-5,0 -5,-5 v-20 q0,-5 5,-5"/>
        <path fill="none" stroke="var(--gold)" stroke-width="2" d="M90,10 q-10,0 -15,5 t-5,15 v60 M10,90 q0,-10 5,-15 t15,-5 h60"/>
    </symbol>
</svg>

<div class="wedding-bg">
    <div class="glass-card animate__animated animate__zoomIn">
        
        {{-- Ornamen Sudut --}}
        <svg class="corner-ornament top-left"><use href="#corner-art"/></svg>
        <svg class="corner-ornament top-right"><use href="#corner-art"/></svg>
        <svg class="corner-ornament bottom-left"><use href="#corner-art"/></svg>
        <svg class="corner-ornament bottom-right"><use href="#corner-art"/></svg>

        <div class="card-grid">
            
            {{-- KIRI: DETAIL EVENT --}}
            <div class="card-left">
                @if($event->logo)
                    <img src="{{ asset('storage/' . $event->logo) }}" class="rounded-circle shadow-sm mx-auto mb-3" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid var(--gold);">
                @endif

                <div class="script-title">You Are Invited</div>
                <h1 class="event-name">{{ $event->nama }}</h1>
                
                <div class="divider-icon"><i class="bi bi-flower1"></i></div>

                <div class="event-meta">
                    <i class="bi bi-calendar-event text-gold"></i>
                    {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}
                </div>
                <div class="event-meta">
                    <i class="bi bi-geo-alt-fill text-gold"></i>
                    {{ $event->lokasi ?? 'Lokasi Event' }}
                </div>

                <div class="mt-4 text-muted fst-italic" style="font-size: 0.95rem; line-height: 1.6; font-weight: 500;">
                    {!! $event->deskripsi !!}
                </div>

                @if($event->wajib_selfie)
                    <div class="mt-4 p-3 rounded" style="background: rgba(255, 255, 255, 0.4); border: 1px dashed var(--terracotta);">
                        <i class="bi bi-camera-fill text-terracotta fs-4 d-block mb-1"></i>
                        <small class="text-terracotta fw-bold">Wajib Selfie Check-in</small>
                    </div>
                @endif
            </div>

            {{-- KANAN: FORM REGISTRASI --}}
            <div class="card-right">
                <h2 class="rsvp-header">R.S.V.P</h2>
                
                {{-- Notifikasi --}}
                @if(session('error'))
                    <div class="alert alert-danger small py-2">{{ session('error') }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success small py-2">{{ session('success') }}</div>
                @endif

                <form action="{{ url('eventdaftar/' . $event->id) }}" method="POST">
                    @csrf
                    
                    {{-- Loop Field Dinamis --}}
                    @foreach ($fields as $field)
                        <div class="mb-3">
                            <label class="form-label">
                                {{ $field->label }} @if($field->required) <span class="text-danger">*</span> @endif
                            </label>

                            @if ($field->type == 'text')
                                <input type="text" name="field_{{ $field->id }}" class="form-control" {{ $field->required ? 'required' : '' }}>
                            
                            @elseif ($field->type == 'number')
                                <input type="number" name="field_{{ $field->id }}" class="form-control" {{ $field->required ? 'required' : '' }}>
                            
                            @elseif ($field->type == 'email')
                                <input type="email" name="field_{{ $field->id }}" class="form-control" {{ $field->required ? 'required' : '' }}>
                            
                            @elseif ($field->type == 'date')
                                <input type="date" name="field_{{ $field->id }}" class="form-control" {{ $field->required ? 'required' : '' }}>
                            
                            @elseif ($field->type == 'select')
                                <select name="field_{{ $field->id }}" class="form-select" {{ $field->required ? 'required' : '' }}>
                                    <option value="">— Pilih —</option>
                                    @if($field->options)
                                        @foreach (explode(',', $field->options) as $option)
                                            <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            
                            @elseif ($field->type == 'textarea')
                                <textarea name="field_{{ $field->id }}" class="form-control" rows="2" {{ $field->required ? 'required' : '' }}></textarea>
                            @endif
                        </div>
                    @endforeach

                    <input type="hidden" name="kategori" value="Reguler">
                    <input type="hidden" name="tamuyangdibawa" value="0">

                    <button type="submit" class="btn-rsvp">
                        Konfirmasi Kehadiran
                    </button>
                    
                    <p class="text-center mt-3 mb-0" style="font-size: 0.75rem; color: #555;">
                        <i class="bi bi-lock-fill"></i> Data Anda aman dan terjaga.
                    </p>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection