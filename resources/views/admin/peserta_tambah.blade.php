@extends('admin.template')

@section('content')
    <div class="white-box">
        <h3 class="box-title">Tambah Tamu</h3>

        <form action="{{ route('admin.peserta.tambah.simpan') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Event <span class="text-danger">*</span></label>
                <select name="idevent" id="idevent" class="form-control" required>
                    <option value="">-- Pilih Event --</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->nama }} ({{ $event->tanggal }})</option>
                    @endforeach
                </select>
            </div>

            <div id="dynamicFields" style="display:none;">
                <!-- Fields akan dimuat secara dinamis berdasarkan event yang dipilih -->
            </div>

            <div class="mb-3" id="tamuFields" style="display:none;">
                <label class="form-label">Jumlah Tamu yang Dibawa</label>
                <input type="number" name="tamuyangdibawa" class="form-control" min="0" value="0">
            </div>

            <div class="mb-3" id="kategoriFields" style="display:none;">
                <label for="form-label">Kategori Tamu</label>
                <select name="kategori" id="kategori" class="form-control">
                    <option value="" selected disabled>--Pilih Kategori Tamu--</option>
                    <option value="Reguler">Reguler</option>
                    <option value="VIP">VIP</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" id="btnSubmit" disabled>
                <i class="fas fa-save"></i> Simpan Tamu
            </button>
            <a href="{{ route('admin.peserta.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script>
        $(function() {
            $('#idevent').on('change', function() {
                const idevent = $(this).val();
                
                if (!idevent) {
                    $('#dynamicFields').hide().html('');
                    $('#tamuFields').hide();
                    $('#kategoriFields').hide();
                    $('#btnSubmit').prop('disabled', true);
                    return;
                }

                // Load fields dari event yang dipilih
                $.ajax({
                    url: "{{ route('admin.peserta.event-fields', '') }}/" + idevent,
                    method: 'GET',
                    success: function(res) {
                        let html = '';
                        
                        res.fields.forEach(function(field) {
                            const name = 'field_' + field.id;
                            const required = field.required ? 'required' : '';
                            const requiredStar = field.required ? '<span class="text-danger">*</span>' : '';
                            
                            html += '<div class="mb-3">';
                            html += '<label class="form-label">' + field.label + ' ' + requiredStar + '</label>';
                            
                            if (field.type === 'text') {
                                html += '<input type="text" name="' + name + '" class="form-control" ' + required + '>';
                            } else if (field.type === 'textarea') {
                                html += '<textarea name="' + name + '" class="form-control" ' + required + '></textarea>';
                            } else if (field.type === 'select') {
                                const options = field.options ? field.options.split(',') : [];
                                html += '<select name="' + name + '" class="form-control" ' + required + '>';
                                html += '<option value="">-- Pilih --</option>';
                                options.forEach(function(opt) {
                                    html += '<option value="' + opt.trim() + '">' + opt.trim() + '</option>';
                                });
                                html += '</select>';
                            } else if (field.type === 'radio') {
                                const options = field.options ? field.options.split(',') : [];
                                options.forEach(function(opt) {
                                    html += '<div class="form-check form-check-inline">';
                                    html += '<input class="form-check-input" type="radio" name="' + name + '" value="' + opt.trim() + '" ' + required + '>';
                                    html += '<label class="form-check-label">' + opt.trim() + '</label>';
                                    html += '</div>';
                                });
                            } else if (field.type === 'checkbox') {
                                const options = field.options ? field.options.split(',') : [];
                                options.forEach(function(opt) {
                                    html += '<div class="form-check">';
                                    html += '<input class="form-check-input" type="checkbox" name="' + name + '[]" value="' + opt.trim() + '">';
                                    html += '<label class="form-check-label">' + opt.trim() + '</label>';
                                    html += '</div>';
                                });
                            } else if (field.type === 'date') {
                                html += '<input type="date" name="' + name + '" class="form-control" ' + required + '>';
                            } else if (field.type === 'number') {
                                html += '<input type="number" name="' + name + '" class="form-control" ' + required + '>';
                            }
                            
                            html += '</div>';
                        });

                        $('#dynamicFields').html(html).show();
                        $('#tamuFields').show();
                        $('#kategoriFields').show();
                        $('#btnSubmit').prop('disabled', false);
                    },
                    error: function() {
                        alert('Gagal memuat field event. Silakan coba lagi.');
                    }
                });
            });
        });
    </script>
@endsection

