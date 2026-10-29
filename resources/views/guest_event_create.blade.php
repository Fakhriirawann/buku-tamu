@extends('layouts.main')

@section('content')
<style>
    /* --- FONT IMPORT --- */
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Lato:wght@300;400;600;700&display=swap');

    :root {
        --gold: #D4AF37;
        --gold-light: #FBF6E9;
        --terracotta: #C2410C;
        --terracotta-dark: #9A3412;
        --dark: #431407;
        --soft-cream: #FFF7ED;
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
        background: url('{{ asset('img/bg-pengajuan.jpg') }}') no-repeat center center/cover;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 15px;
        position: relative;
    }

    .wedding-form-bg::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: radial-gradient(circle at center, rgba(67, 20, 7, 0.4) 0%, rgba(46, 16, 5, 0.65) 100%);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 1;
    }

    /* --- GLASS FORM CARD --- */
    .glass-form-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 860px;
        background-color: rgba(255, 255, 255, 0.96);
        border: 2px solid var(--gold);
        outline: 1px solid rgba(212, 175, 55, 0.4);
        outline-offset: 5px;
        border-radius: 20px;
        padding: 3.5rem 3rem;
        box-shadow: 0 35px 80px rgba(0, 0, 0, 0.35);
    }

    /* --- ORNAMEN SUDUT --- */
    .corner-ornament {
        position: absolute;
        width: 65px;
        height: 65px;
        opacity: 0.75;
        pointer-events: none;
    }
    .top-left { top: 12px; left: 12px; }
    .top-right { top: 12px; right: 12px; transform: scaleX(-1); }
    .bottom-left { bottom: 12px; left: 12px; transform: scaleY(-1); }
    .bottom-right { bottom: 12px; right: 12px; transform: scale(-1); }

    /* --- TYPOGRAPHY --- */
    .script-header {
        font-family: 'Great Vibes', cursive;
        font-size: 3.4rem;
        color: var(--terracotta);
        text-align: center;
        margin-bottom: 0.2rem;
        line-height: 1.2;
    }

    .serif-subheader {
        font-family: 'Cormorant Garamond', serif;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        color: var(--dark);
        text-align: center;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.8rem;
    }

    .divider-gold {
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--gold), transparent);
        margin: 0 auto 2.5rem;
    }

    /* Form Section Box */
    .form-section-box {
        background: var(--soft-cream);
        border: 1px solid #FED7AA;
        border-radius: 16px;
        padding: 1.8rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .form-section-box:hover {
        border-color: var(--gold);
        box-shadow: 0 8px 25px rgba(194, 65, 12, 0.05);
    }

    .section-title {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        color: var(--terracotta);
        font-size: 1.3rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.3rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--terracotta);
        color: #ffffff;
        border-radius: 50%;
        font-size: 0.9rem;
        font-weight: 700;
    }

    /* --- FORM ELEMENTS --- */
    .form-label {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 1.15rem;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .form-control, .form-select {
        background-color: #ffffff;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        padding: 12px 16px;
        font-family: 'Lato', sans-serif;
        font-size: 0.95rem;
        color: var(--dark);
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        background-color: #ffffff;
        border-color: var(--terracotta);
        box-shadow: 0 0 0 4px rgba(194, 65, 12, 0.12);
        outline: none;
    }

    .upload-box {
        background: #ffffff;
        border: 2px dashed #FED7AA;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
    }

    .upload-box:hover {
        border-color: var(--terracotta);
        background: #FFFDF8;
    }

    /* Preview styles */
    #preview-poster, #preview-logo {
        width: 100%;
        border-radius: 10px;
        display: none;
        margin-top: 15px;
        border: 2px solid var(--gold);
        padding: 4px;
        background: #ffffff;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    #preview-poster {
        max-height: 280px;
        object-fit: cover;
    }

    #preview-logo {
        max-height: 160px;
        object-fit: contain;
    }

    /* Switch */
    .form-check-input:checked {
        background-color: var(--terracotta);
        border-color: var(--terracotta);
    }

    /* --- BUTTON --- */
    .btn-wedding-submit {
        background: linear-gradient(135deg, var(--terracotta), var(--terracotta-dark));
        color: white;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 1.25rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 16px 30px;
        border-radius: 50px;
        border: none;
        width: 100%;
        transition: all 0.35s ease;
        box-shadow: 0 10px 30px rgba(194, 65, 12, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .btn-wedding-submit:hover {
        background: linear-gradient(135deg, var(--terracotta-dark), #7C2D12);
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(194, 65, 12, 0.45);
        color: white;
    }

    @media (max-width: 768px) {
        .glass-form-card { padding: 2.5rem 1.5rem; }
        .script-header { font-size: 2.6rem; }
        .form-section-box { padding: 1.2rem; }
        .corner-ornament { width: 40px; height: 40px; }
    }
</style>

{{-- SVG Ornamen Sudut Mewah --}}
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
            <h1 class="script-header">Ajukan Rencana Pernikahan</h1>
            <p class="serif-subheader">Formulir Pendaftaran Undangan & Buku Tamu Digital</p>
            <div class="divider-gold"></div>
            <p class="text-muted small fst-italic">Lengkapi rincian acara Anda untuk mewujudkan resepsi pernikahan yang tertata rapi, modern, dan berkesan.</p>
        </div>

        {{-- Form Mulai --}}
        <form action="{{ route('ajukan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- Bagian 1: Data Pengaju --}}
            <div class="form-section-box">
                <h4 class="section-title">
                    <span class="section-number">1</span>
                    <span>Informasi Pemohon</span>
                </h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap Pemohon</label>
                        <input type="text" name="nama_pengaju" class="form-control" placeholder="Contoh: Sarah Angelina" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Aktif</label>
                        <input type="email" name="email_pengaju" class="form-control" placeholder="sarah@gmail.com" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-success"><i class="bi bi-whatsapp"></i></span>
                            <input type="number" name="wa_pengaju" class="form-control border-start-0" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="form-text small mt-1 text-muted"><i class="bi bi-info-circle me-1"></i> Tim kami akan mengirimkan konfirmasi dan link pengelolaan melalui nomor WhatsApp ini.</div>
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Detail Event --}}
            <div class="form-section-box">
                <h4 class="section-title">
                    <span class="section-number">2</span>
                    <span>Rincian Acara Pernikahan</span>
                </h4>
                
                <div class="mb-3">
                    <label class="form-label">Judul Undangan / Nama Pasangan</label>
                    <input type="text" name="nama_event" class="form-control" placeholder="Contoh: The Wedding of Romeo & Juliet" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kategori Acara</label>
                        <select name="kategori" class="form-select">
                            <option value="Pernikahan" selected>Pernikahan (Wedding)</option>
                            <option value="Akad Nikah">Akad Nikah / Pemberkatan</option>
                            <option value="Lamaran">Lamaran / Engagement</option>
                            <option value="Syukuran">Syukuran / Resepsi</option>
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
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Grand Ballroom Hotel Mulia, Jakarta" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi & Catatan Khusus</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan ucapan selamat datang, dress code, atau pesan khusus bagi para tamu..." required></textarea>
                </div>
            </div>

            {{-- Bagian 3: Upload & Pengaturan --}}
            <div class="form-section-box">
                <h4 class="section-title">
                    <span class="section-number">3</span>
                    <span>Media & Pengaturan Kehadiran</span>
                </h4>
                
                {{-- Input 1: Logo Pernikahan --}}
                <div class="mb-4">
                    <label class="form-label">Logo / Inisial Mempelai (Opsional)</label>
                    <div class="upload-box">
                        <i class="bi bi-image text-muted fs-3 mb-2 d-block"></i>
                        <input type="file" name="logo" class="form-control mb-2" id="logoInput" accept="image/*">
                        <div class="text-muted small">Format: JPG/PNG transparan. Maksimal 2MB.</div>
                        <img id="preview-logo" src="#" alt="Preview Logo">
                    </div>
                </div>

                {{-- Input 2: Poster / Background --}}
                <div class="mb-4">
                    <label class="form-label">Foto Banner / Background Undangan</label>
                    <div class="upload-box">
                        <i class="bi bi-cloud-arrow-up text-muted fs-3 mb-2 d-block"></i>
                        <input type="file" name="poster" class="form-control mb-2" id="posterInput" accept="image/*">
                        <div class="text-muted small">Pilih foto prewedding atau latar beresolusi tinggi. Maksimal 2MB.</div>
                        <img id="preview-poster" src="#" alt="Preview Poster">
                    </div>
                </div>

                {{-- Fitur Selfie --}}
                <div class="card border-0 p-3" style="background-color: #ffffff; border-radius: 12px; border: 1px solid #FED7AA !important;">
                    <div class="d-flex align-items-start">
                        <div class="form-check form-switch pt-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="wajibSelfie" name="wajib_selfie" value="1" style="width: 3em; height: 1.5em; cursor: pointer;">
                        </div>
                        <div class="ms-3">
                            <label class="form-check-label fw-bold text-dark" for="wajibSelfie" style="cursor: pointer;">
                                Aktifkan Verifikasi Wajah (Selfie Check-in)?
                            </label>
                            <p class="small text-muted mb-0">Jika diaktifkan, penerima tamu/usher dapat memverifikasi kehadiran tamu dengan foto selfie saat check-in.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn-wedding-submit">
                    <i class="bi bi-send-fill"></i>
                    <span>Kirim Pengajuan Undangan</span>
                </button>
                <div class="mt-3">
                    <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--terracotta); font-family: 'Cormorant Garamond', serif; font-weight: 700; font-size: 1.1rem;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>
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