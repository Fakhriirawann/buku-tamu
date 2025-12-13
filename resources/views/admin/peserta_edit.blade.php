@extends('admin.template')

@section('content')
<div class="white-box">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="box-title">Edit Peserta - {{ $peserta->event_nama }}</h3>
        <a href="{{ route('admin.peserta.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.peserta.update', $peserta->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <input type="hidden" name="idevent" value="{{ $peserta->idevent }}">

        <div class="row">
            {{-- KOLOM KIRI: DATA UTAMA --}}
            <div class="col-md-6">
                <h4 class="mb-3 text-primary">Data Status & Kategori</h4>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Status Kehadiran</label>
                    <select name="status" class="form-select">
                        <option value="Sudah Registrasi" {{ $peserta->status == 'Sudah Registrasi' ? 'selected' : '' }}>Sudah Registrasi</option>
                        <option value="Hadir" {{ $peserta->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="Reguler" {{ $peserta->kategori == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="VIP" {{ $peserta->kategori == 'VIP' ? 'selected' : '' }}>VIP</option>
                        <option value="VVIP" {{ $peserta->kategori == 'VVIP' ? 'selected' : '' }}>VVIP</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tamu yang Dibawa (Pendamping)</label>
                    <input type="number" name="tamuyangdibawa" class="form-control" value="{{ $peserta->tamuyangdibawa }}">
                </div>
            </div>

            {{-- KOLOM KANAN: FIELD DINAMIS (NAMA, EMAIL, HP, DLL) --}}
            <div class="col-md-6">
                <h4 class="mb-3 text-primary">Data Diri (Form Event)</h4>
                
                @foreach($fields as $field)
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ $field->label }}</label>
                        
                        @php
                            // Ambil jawaban lama jika ada
                            $val = $jawaban[$field->id] ?? ''; 
                        @endphp

                        @if($field->type == 'textarea')
                            <textarea name="field_{{ $field->id }}" class="form-control" rows="3">{{ $val }}</textarea>
                        @elseif($field->type == 'select')
                            {{-- Jika Anda punya opsi di tabel field, bisa diloop disini. Asumsi input text biasa dulu --}}
                            <input type="text" name="field_{{ $field->id }}" class="form-control" value="{{ $val }}">
                        @else
                            <input type="{{ $field->type ?? 'text' }}" name="field_{{ $field->id }}" class="form-control" value="{{ $val }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <hr>
        <div class="text-end">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection