@extends('layouts.main')

@section('content')
<style>
    /* Styling Khusus Halaman Pengajuan */
    .hero-pengajuan {
        background: linear-gradient(135deg, #101426 0%, #0b0e1b 100%);
        padding: 80px 0 60px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .hero-pengajuan::before {
        content: '';
        position: absolute;
        top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(140, 198, 63, 0.1) 0%, transparent 60%);
        z-index: 0;
    }
    .form-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        position: relative;
        z-index: 10;
        margin-top: -50px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }
    .form-header {
        background: #f8f9fa;
        padding: 25px 40px;
        border-bottom: 1px solid #eee;
    }
    .form-label {
        font-weight: 700;
        color: #101426;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        background-color: #f8f9fa;
        transition: all 0.3s;
    }
    .form-control:focus {
        background-color: #fff;
        border-color: #8CC63F;
        box-shadow: 0 0 0 4px rgba(140, 198, 63, 0.1);
    }
    .btn-submit {
        background: #8CC63F;
        color: white;
        font-weight: 800;
        padding: 15px;
        border-radius: 50px;
        border: none;
        box-shadow: 0 10px 20px rgba(140, 198, 63, 0.3);
        transition: 0.3s;
    }
    .btn-submit:hover {
        background: #7ab32f;
        transform: translateY(-3px);
    }
    /* Preview Gambar */
    #preview-poster {
        max-width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px;
        display: none;
        margin-top: 10px;
        border: 2px dashed #ddd;
    }
</style>

<div class="hero-pengajuan text-center">
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="display-5 fw-bold mb-2">Ajukan Event Anda</h1>
        <p class="text-white-50">Isi formulir di bawah ini untuk mendaftarkan event ke dalam sistem E-PASS.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card animate__animated animate__fadeInUp">
                <div class="form-header">
                    <h5 class="m-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-success"></i>Formulir Pengajuan</h5>
                </div>
                <div class="card-body p-4 p-md-5">
                    {{-- Form Upload (WAJIB ADA enctype) --}}
                    <form action="{{ route('ajukan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        {{-- Data Diri --}}
                        <h6 class="text-success fw-bold mb-3 border-bottom pb-2">DATA PENGAJU</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_pengaju" class="form-control" placeholder="Nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email_pengaju" class="form-control" placeholder="email@contoh.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="number" name="wa_pengaju" class="form-control" placeholder="08..." required>
                                <div class="form-text">Kami akan menghubungi Anda melalui nomor ini.</div>
                            </div>
                        </div>

                        {{-- Data Event --}}
                        <h6 class="text-success fw-bold mb-3 border-bottom pb-2 mt-4">DETAIL EVENT</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Event</label>
                            <input type="text" name="nama_event" class="form-control" placeholder="Contoh: Seminar Teknologi 2025" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Musik">Musik</option>
                                    <option value="Seminar">Seminar</option>
                                    <option value="Workshop">Workshop</option>
                                    <option value="Olahraga">Olahraga</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Pelaksanaan</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Nama Gedung / Tempat" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Event</label>
                            <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail acara..." required></textarea>
                        </div>

                        {{-- Upload Poster --}}
                        <div class="mb-4">
                            <label class="form-label">Poster / Banner Event</label>
                            <input type="file" name="poster" class="form-control" id="posterInput" accept="image/*">
                            <div class="form-text">Format: JPG/PNG. Maksimal 2MB.</div>
                            <img id="preview-poster" src="#" alt="Preview Poster">
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-submit btn-lg">
                                <i class="bi bi-send-fill me-2"></i> KIRIM PENGAJUAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script Preview Gambar
    document.getElementById('posterInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('preview-poster');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    };
</script>
@endsection