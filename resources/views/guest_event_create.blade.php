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
    .wedding-form-bg {
        min-height: 100vh;
        width: 100%;
        background: url('{{ asset('img/hero-banner.jpg') }}') no-repeat center center/cover;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        position: relative;
    }

    .wedding-form-bg::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(67, 20, 7, 0.3);
        z-index: 1;
    }

    /* --- GLASS FORM CARD --- */
    .glass-form-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 800px;
        background-color: var(--cream-transparent);
        backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
        border: 2px solid rgba(212, 175, 55, 0.5);
        border-radius: 12px;
        padding: 3rem;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    /* --- ORNAMEN SUDUT --- */
    .corner-ornament {
        position: absolute;
        width: 60px;
        height: 60px;
        opacity: 0.6;
        pointer-events: none;
    }
    .top-left { top: 0; left: 0; }
    .top-right { top: 0; right: 0; transform: scaleX(-1); }
    .bottom-left { bottom: 0; left: 0; transform: scaleY(-1); }
    .bottom-right { bottom: 0; right: 0; transform: scale(-1); }

    /* --- TYPOGRAPHY --- */
    .script-header {
        font-family: 'Great Vibes', cursive;
        font-size: 3rem;
        color: var(--terracotta);
        text-align: center;
        margin-bottom: 0.5rem;
    }
    .serif-subheader {
        font-family: 'Cormorant Garamond', serif;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--gold);
        text-align: center;
        font-weight: 700;
        margin-bottom: 2rem;
        border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        padding-bottom: 1rem;
    }

    .section-title {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        color: var(--terracotta);
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1rem;
        border-left: 3px solid var(--gold);
        padding-left: 10px;
    }

    /* --- FORM ELEMENTS --- */
    .form-label {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--dark);
    }

    .form-control, .form-select {
        background-color: var(--input-bg);
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        padding: 12px;
        font-family: 'Lato', sans-serif;
        color: var(--dark);
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        outline: none;
    }

    .form-text {
        font-family: 'Lato', sans-serif;
        font-style: italic;
        color: #6B7280;
        font-size: 0.85rem;
    }

    /* --- BUTTON --- */
    .btn-wedding {
        background-color: var(--terracotta);
        color: white;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 15px;
        border-radius: 50px;
        border: 1px solid var(--terracotta);
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(194, 65, 12, 0.3);
    }
    .btn-wedding:hover {
        background-color: #9A3412;
        transform: translateY(-2px);
        color: white;
    }

    /* --- PREVIEW IMAGE --- */
    /* Shared styles */
    #preview-poster, #preview-logo {
        width: 100%;
        border-radius: 8px;
        display: none;
        margin-top: 15px;
        border: 2px dashed var(--gold);
        padding: 5px;
        background: #fff;
    }

    /* Specific styles */
    #preview-poster {
        height: 250px;
        object-fit: cover; /* Poster memenuhi kotak */
    }

    #preview-logo {
        height: 150px;
        object-fit: contain; /* Logo tidak boleh terpotong */
    }

    .form-check-input:checked {
        background-color: var(--terracotta);
        border-color: var(--terracotta);
    }
</style>

{{-- SVG Ornamen (Hidden) --}}
<svg style="display: none;">
    <symbol id="corner-art" viewBox="0 0 100 100">
        <path fill="var(--gold)" d="M0,0 v30 q0,10 10,10 h20 q10,0 10,-10 v-20 q0,-10 -10,-10 z M5,5 h20 q5,0 5,5 v20 q0,5 -5,5 h-20 q-5,0 -5,-5 v-20 q0,-5 5,-5"/>
        <path fill="none" stroke="var(--gold)" stroke-width="2" d="M90,10 q-10,0 -15,5 t-5,15 v60 M10,90 q0,-10 5,-15 t15,-5 h60"/>
    </symbol>
</svg>

<div class="wedding-form-bg">
    <div class="glass-form-card animate__animated animate__fadeInUp">
        
        {{-- Ornamen Sudut --}}
        <svg class="corner-ornament top-left"><use href="#corner-art"/></svg>
        <svg class="corner-ornament top-right"><use href="#corner-art"/></svg>
        <svg class="corner-ornament bottom-left"><use href="#corner-art"/></svg>
        <svg class="corner-ornament bottom-right"><use href="#corner-art"/></svg>

        {{-- Header Form --}}
        <div class="text-center mb-4">
            <h1 class="script-header">Ajukan Rencana Pernikahan Anda</h1>
            <p class="serif-subheader">Formulir Pendaftaran Event BukuTamu.ID</p>
            <p class="text-muted small fst-italic">Silakan lengkapi data di bawah ini untuk memulai momen spesial Anda.</p>
        </div>

        {{-- Form Mulai --}}
        <form action="{{ route('ajukan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- Bagian 1: Data Pengaju --}}
            <div class="mb-5">
                <h4 class="section-title">Informasi Pengaju</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_pengaju" class="form-control" placeholder="Nama Lengkap Anda" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Aktif</label>
                        <input type="email" name="email_pengaju" class="form-control" placeholder="email@contoh.com" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="number" name="wa_pengaju" class="form-control" placeholder="08xxxxxxxxxx" required>
                        <div class="form-text"><i class="bi bi-whatsapp me-1 text-success"></i> Kami akan menghubungi Anda melalui nomor ini untuk konfirmasi.</div>
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Detail Event --}}
            <div class="mb-5">
                <h4 class="section-title">Detail Acara / Event</h4>
                
                <div class="mb-3">
                    <label class="form-label">Nama Event</label>
                    <input type="text" name="nama_event" class="form-control" placeholder="Contoh: The Wedding of Romeo & Juliet" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kategori Event</label>
                        <select name="kategori" class="form-select">
                            <option value="Pernikahan">Pernikahan</option>
                            <option value="Seminar">Seminar</option>
                            <option value="Workshop">Workshop</option>
                            <option value="Musik">Musik / Konser</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Acara</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Nama Gedung / Hotel / Alamat Lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi & Pesan</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan detail acara atau pesan khusus..." required></textarea>
                </div>
            </div>

            {{-- Bagian 3: Upload & Pengaturan --}}
            <div class="mb-5">
                <h4 class="section-title">Media & Pengaturan</h4>
                
                {{-- Input 1: Logo Pernikahan (BARU) --}}
                <div class="mb-4">
                    <label class="form-label">Upload Logo Wedding / Mempelai (Opsional)</label>
                    <div class="p-3 bg-white border rounded text-center" style="border-style: dashed !important; border-color: var(--gold) !important;">
                        <input type="file" name="logo" class="form-control mb-2" id="logoInput" accept="image/*">
                        <div class="form-text">Format: JPG/PNG (Disarankan Transparan). Ukuran Maksimal 2MB.</div>
                        <img id="preview-logo" src="#" alt="Preview Logo">
                    </div>
                </div>

                {{-- Input 2: Poster / Banner --}}
                <div class="mb-4">
                    <label class="form-label">Upload Background / Banner</label>
                    <div class="p-3 bg-white border rounded text-center" style="border-style: dashed !important; border-color: var(--gold) !important;">
                        <input type="file" name="poster" class="form-control mb-2" id="posterInput" accept="image/*">
                        <div class="form-text">Format: JPG/PNG. Ukuran Maksimal 2MB.</div>
                        <img id="preview-poster" src="#" alt="Preview Poster">
                    </div>
                </div>

                <div class="card border-0 shadow-sm" style="background-color: rgba(255,255,255,0.7);">
                    <div class="card-body d-flex align-items-start">
                        <div class="form-check form-switch pt-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="wajibSelfie" name="wajib_selfie" value="1" style="width: 3em; height: 1.5em; cursor: pointer;">
                        </div>
                        <div class="ms-3">
                            <label class="form-check-label fw-bold text-dark" for="wajibSelfie" style="cursor: pointer;">Aktifkan Wajib Selfie (Face Recognition)?</label>
                            <p class="small text-muted mb-0">Jika diaktifkan, tamu wajib melakukan verifikasi wajah (selfie) saat proses check-in di lokasi acara.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn btn-wedding">
                    Kirim Pengajuan Event
                </button>
                <a href="{{ url('/') }}" class="d-inline-block mt-3 text-decoration-none" style="color: var(--terracotta); font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    // Preview Poster (Cover)
    document.getElementById('posterInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('preview-poster');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    };

    // Preview Logo (Contain/Utuh)
    document.getElementById('logoInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('preview-logo');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    };
</script>
@endsection