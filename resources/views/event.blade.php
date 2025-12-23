@extends('layouts.main')

@section('content')
    <style>
        /* --- CSS STATIS (Aman dari Error Editor) --- */
        .event-header {
            position: relative;
            height: 60vh;
            min-height: 400px;
            background-color: #101426;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        .event-header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(16, 20, 38, 0.75); /* Overlay Gelap */
            backdrop-filter: blur(5px);
            z-index: 1;
        }

        .event-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 20px;
        }

        .card-form {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #fff;
            margin-top: -100px; /* Efek menumpuk ke header */
            position: relative;
            z-index: 10;
        }

        .form-header {
            background: var(--navy-bg, #101426);
            color: white;
            padding: 20px 30px;
            border-bottom: 5px solid var(--lime-accent, #8CC63F);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--lime-accent, #8CC63F);
            box-shadow: 0 0 0 0.25rem rgba(140, 198, 63, 0.25);
        }

        .btn-register {
            background-color: var(--lime-accent, #8CC63F);
            color: white;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 50px;
            border: none;
            transition: all 0.3s;
        }

        .btn-register:hover {
            background-color: #7ab32f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(140, 198, 63, 0.4);
        }

        /* Perbaikan Warning 'background-clip' */
        .text-gradient {
            background: linear-gradient(to right, #8CC63F, #20c997);
            -webkit-background-clip: text;
            background-clip: text; /* Standard property added */
            -webkit-text-fill-color: transparent;
        }
    </style>

    <div class="event-header" 
         style="background-image: url('{{ $event->background ? asset('storage/' . $event->background) : '' }}'); background-size: cover; background-position: center;">
        
        <div class="event-content animate__animated animate__fadeIn">
            @if($event->logo)
                <img src="{{ asset('storage/' . $event->logo) }}" alt="Logo Event" class="mb-4 shadow-lg rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #8CC63F;">
            @endif
            
            {{-- ✅ PERBAIKAN: Tambahkan class 'text-white' dan style text-shadow agar kontras --}}
            <h1 class="display-4 fw-bold mb-3 text-white" style="text-shadow: 0 4px 10px rgba(0,0,0,0.8);">
                {{ $event->nama }}
            </h1>
            
            {{-- ✅ PERBAIKAN: Tambahkan class 'text-white' pada detail tanggal & lokasi --}}
            <p class="fs-5 mb-4 text-white" style="text-shadow: 0 2px 5px rgba(0,0,0,0.8); opacity: 0.9;">
                <i class="bi bi-calendar-check me-2 text-warning"></i> {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}
                <span class="mx-3">|</span>
                <i class="bi bi-geo-alt-fill me-2 text-danger"></i> {{ $event->lokasi ?? 'Lokasi Event' }}
            </p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row justify-content-center">
            
            {{-- Bagian Kiri: Deskripsi --}}
            <div class="col-lg-7 mb-4">
                <div class="bg-white p-5 rounded-4 shadow-sm h-100" style="margin-top: -50px; position: relative; z-index: 5;">
                    <h3 class="fw-bold mb-4 text-dark border-start border-5 border-success ps-3">Tentang Event</h3>
                    <div class="text-secondary" style="line-height: 1.8; font-size: 1.05rem;">
                        {!! $event->deskripsi !!}
                    </div>

                    @if($event->wajib_selfie)
                        <div class="alert alert-info mt-4 d-flex align-items-center">
                            <i class="bi bi-camera-fill fs-3 me-3"></i>
                            <div>
                                <strong>Wajib Selfie!</strong><br>
                                Event ini mewajibkan verifikasi wajah saat check-in di lokasi.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Bagian Kanan: Form Registrasi --}}
            <div class="col-lg-5">
                <div class="card card-form">
                    <div class="form-header text-center">
                        <h4 class="m-0 fw-bold text-white"><i class="bi bi-ticket-perforated me-2"></i>Registrasi Peserta</h4>
                        <small>Isi data diri Anda dengan benar</small>
                    </div>

                    <div class="card-body p-4">
                        {{-- Notifikasi Error/Success --}}
                        @if(session('error'))
                            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                        @endif

                        <form action="{{ url('eventdaftar/' . $event->id) }}" method="POST">
                            @csrf
                            
                            {{-- Field Dinamis dari Database --}}
                            @foreach ($fields as $field)
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted small text-uppercase ls-1">
                                        {{ $field->label }} 
                                        @if($field->required) <span class="text-danger">*</span> @endif
                                    </label>

                                    @if ($field->type == 'text')
                                        <input type="text" name="field_{{ $field->id }}" class="form-control form-control-lg bg-light fs-6" 
                                               {{ $field->required ? 'required' : '' }}>
                                    
                                    @elseif ($field->type == 'number')
                                        <input type="number" name="field_{{ $field->id }}" class="form-control form-control-lg bg-light fs-6" 
                                               {{ $field->required ? 'required' : '' }}>
                                    
                                    @elseif ($field->type == 'email')
                                        <input type="email" name="field_{{ $field->id }}" class="form-control form-control-lg bg-light fs-6" 
                                               {{ $field->required ? 'required' : '' }}>
                                    
                                    @elseif ($field->type == 'date')
                                        <input type="date" name="field_{{ $field->id }}" class="form-control form-control-lg bg-light fs-6" 
                                               {{ $field->required ? 'required' : '' }}>
                                    
                                    @elseif ($field->type == 'select')
                                        <select name="field_{{ $field->id }}" class="form-select form-select-lg bg-light fs-6" 
                                                {{ $field->required ? 'required' : '' }}>
                                            <option value="">-- Pilih {{ $field->label }} --</option>
                                            @if($field->options)
                                                @foreach (explode(',', $field->options) as $option)
                                                    <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    
                                    @elseif ($field->type == 'textarea')
                                        <textarea name="field_{{ $field->id }}" class="form-control bg-light" rows="3" 
                                                  {{ $field->required ? 'required' : '' }}></textarea>
                                    @endif
                                </div>
                            @endforeach

                            {{-- Input Tambahan: Kategori & Tamu (Hidden/Default jika tidak dipakai) --}}
                            <input type="hidden" name="kategori" value="Reguler">
                            <input type="hidden" name="tamuyangdibawa" value="0">

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-register shadow">
                                    <i class="bi bi-send-fill me-2"></i> Daftar Sekarang
                                </button>
                            </div>
                            
                            <p class="text-center text-muted small mt-3">
                                <i class="bi bi-shield-lock"></i> Data Anda aman dan terenkripsi.
                            </p>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection