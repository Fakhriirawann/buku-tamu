@extends('admin.template')

@section('content')
    <div class="white-box">
        <h3 class="box-title">Tambah Peserta - {{ $event->nama }}</h3>

        <form action="{{ url('admin/eventpesertasimpan/' . $event->id) }}" method="POST" id="form-peserta">
            @csrf

            {{-- 🔹 TOKEN UNIK untuk cegah double submit --}}
            <input type="hidden" name="submit_token" value="{{ uniqid('submit_', true) }}">

            <div id="peserta-container">
                <!-- Row pertama peserta -->
                <div class="peserta-row mb-3 border p-3 position-relative">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-row"
                        style="display:none;">
                        <i class="fas fa-trash"></i>
                    </button>

                    @foreach ($fields as $field)
                        <div class="mb-2">
                            <label class="form-label">{{ $field->label }}
                                @if ($field->required)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>

                            @php $name = 'field_' . $field->id . '[]'; @endphp

                            @if ($field->type == 'text')
                                <input type="text" name="{{ $name }}" class="form-control"
                                    {{ $field->required ? 'required' : '' }}>
                            @elseif ($field->type == 'textarea')
                                <textarea name="{{ $name }}" class="form-control" {{ $field->required ? 'required' : '' }}></textarea>
                            @elseif ($field->type == 'select')
                                @php $options = explode(',', $field->options); @endphp
                                <select name="{{ $name }}" class="form-control"
                                    {{ $field->required ? 'required' : '' }}>
                                    <option value="">-- Pilih --</option>
                                    @foreach ($options as $opt)
                                        <option value="{{ trim($opt) }}">{{ trim($opt) }}</option>
                                    @endforeach
                                </select>
                            @elseif ($field->type == 'radio')
                                @php $options = explode(',', $field->options); @endphp
                                @foreach ($options as $opt)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $name }}"
                                            value="{{ trim($opt) }}" {{ $field->required ? 'required' : '' }}>
                                        <label class="form-check-label">{{ trim($opt) }}</label>
                                    </div>
                                @endforeach
                            @elseif ($field->type == 'checkbox')
                                @php $options = explode(',', $field->options); @endphp
                                @foreach ($options as $opt)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="{{ $name }}[]"
                                            value="{{ trim($opt) }}">
                                        <label class="form-check-label">{{ trim($opt) }}</label>
                                    </div>
                                @endforeach
                            @elseif ($field->type == 'date')
                                <input type="date" name="{{ $name }}" class="form-control"
                                    {{ $field->required ? 'required' : '' }}>
                            @elseif ($field->type == 'number')
                                <input type="number" name="{{ $name }}" class="form-control"
                                    {{ $field->required ? 'required' : '' }}>
                            @endif
                        </div>
                    @endforeach

                    <div class="mb-2">
                        <label class="form-label">Jumlah Tamu yang Dibawa</label>
                        <input type="number" name="tamuyangdibawa[]" class="form-control" min="0" value="0">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Kategori Tamu</label>
                        <select name="kategori[]" class="form-control">
                            <option value="Reguler">Reguler</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>
                </div>
            </div>

            <button type="button" id="add-row" class="btn btn-success mb-3">
                <i class="fas fa-plus"></i> Tambah Peserta
            </button>

            <br>

            <button type="submit" id="submit-btn" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Semua Peserta
            </button>
            <a href="{{ url('admin/eventpeserta/' . $event->id) }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('peserta-container');
            const addBtn = document.getElementById('add-row');
            const form = document.getElementById('form-peserta');
            const submitBtn = document.getElementById('submit-btn');
            let isSubmitting = false;

            // 🔹 PROTEKSI: Disable button setelah submit
            form.addEventListener('submit', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return false;
                }

                isSubmitting = true;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan data...';

                // Disable juga tombol tambah
                addBtn.disabled = true;
            });

            addBtn.addEventListener('click', function() {
                const firstRow = container.querySelector('.peserta-row');
                const newRow = firstRow.cloneNode(true);

                // Kosongkan semua input/textarea/select di row baru
                newRow.querySelectorAll('input, textarea, select').forEach(el => {
                    if (el.type === 'checkbox' || el.type === 'radio') {
                        el.checked = false;
                    } else {
                        el.value = '';
                    }
                });

                // Tampilkan tombol hapus
                newRow.querySelector('.remove-row').style.display = 'block';

                container.appendChild(newRow);
            });

            // Event delegation untuk hapus row
            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row') || e.target.closest('.remove-row')) {
                    const btn = e.target.closest('.remove-row');
                    btn.parentElement.remove();
                }
            });
        });
    </script>
@endsection
