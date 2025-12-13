@extends('admin.template')

@section('content')
    <div class="white-box">
        <div class="text-center">
            <!-- Popup Selamat Datang -->
            <div class="alert alert-success mb-4" role="alert">
                <h2 class="mb-0">Selamat Datang, {{ $nama }}!</h2>
            </div>

            <form action="{{ route('admin.eventhadir.save', $kode) }}" method="POST" id="formTamu">
                @csrf
                <div class="mb-4">
                    <label for="tamuyangdibawa" class="form-label fs-5">
                        <strong>Berapa jumlah tamu yang dibawa?</strong>
                    </label>
                    <input type="number" 
                           name="tamuyangdibawa" 
                           id="tamuyangdibawa" 
                           class="form-control form-control-lg text-center" 
                           min="0" 
                           value="0" 
                           required
                           style="max-width: 200px; margin: 0 auto;">
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check"></i> Konfirmasi
                    </button>
                    <a href="{{ route('admin.peserta.index') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto focus pada input
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('tamuyangdibawa').focus();
        });
    </script>
@endsection

