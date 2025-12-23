@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="white-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="box-title">Daftar Event</h3>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="fas fa-plus"></i> Tambah Event
                    </button>
                </div>

                <div class="table-responsive">
                    <table id="tableEvent" class="table table-striped table-bordered w-100">
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Nama Event</th>
                                <th>Tanggal</th>
                                <th>Fitur Selfie</th> <th>Logo</th>
                                <th>Background</th>
                                <th>Deskripsi</th>
                                <th>Link Pendaftaran</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Event Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambah" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3 p-3 border rounded bg-light">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="wajib_selfie" name="wajib_selfie" value="1" checked>
                                <label class="form-check-label fw-bold" for="wajib_selfie">Aktifkan Wajib Selfie?</label>
                            </div>
                            <small class="text-muted">Jika aktif, peserta wajib foto wajah setelah scan QR. Jika mati, langsung check-in.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Logo</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Background</label>
                                <input type="file" name="background" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="form-group mb-3">
    <label>Kategori Event</label>
    <select name="kategori" id="kategori" class="form-control">
        <option value="Musik">Musik</option>
        <option value="Seminar">Seminar</option>
        <option value="Olahraga">Olahraga</option>
        <option value="Workshop">Workshop</option>
        <option value="Workshop">Wedding</option>
        <option value="Workshop">Gathering</option>
        <option value="Lainnya">Lainnya</option>
    </select>
    {{-- Atau bisa pakai Input Text biasa jika mau bebas ketik --}}
    {{-- <input type="text" name="kategori" id="kategori" class="form-control" placeholder="Contoh: Musik"> --}}
</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-dark">Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                                <input type="text" name="nama" id="edit_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="edit_tanggal" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3 p-3 border rounded bg-light">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="edit_wajib_selfie" name="wajib_selfie" value="1">
                                <label class="form-check-label fw-bold" for="edit_wajib_selfie">Aktifkan Wajib Selfie?</label>
                            </div>
                            <small class="text-muted">Ubah pengaturan ini untuk mengaktifkan/menonaktifkan kamera saat scan QR.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ganti Logo (Opsional)</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ganti Background (Opsional)</label>
                                <input type="file" name="background" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="form-group mb-3">
    <label>Kategori Event</label>
    <select name="kategori" id="kategori" class="form-control">
        <option value="Musik">Musik</option>
        <option value="Seminar">Seminar</option>
        <option value="Olahraga">Olahraga</option>
        <option value="Workshop">Workshop</option>
        <option value="Lainnya">Lainnya</option>
    </select>
    {{-- Atau bisa pakai Input Text biasa jika mau bebas ketik --}}
    {{-- <input type="text" name="kategori" id="kategori" class="form-control" placeholder="Contoh: Musik"> --}}
</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Fungsi Copy Link
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Link berhasil disalin!');
            }, function(err) {
                alert('Gagal menyalin link.');
            });
        }

        $(document).ready(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // --- 1. DATATABLES ---
            var table = $('#tableEvent').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.event.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    
                    // ✅ KOLOM FITUR SELFIE (Render Badge)
                    { 
                        data: 'wajib_selfie', 
                        name: 'wajib_selfie',
                        render: function(data) {
                            return data == 1 
                                ? '<span class="badge bg-success"><i class="fas fa-camera"></i> Wajib</span>' 
                                : '<span class="badge bg-secondary"><i class="fas fa-ban"></i> Off</span>';
                        }
                    },

                    { data: 'logo', name: 'logo', orderable: false, searchable: false },
                    { data: 'background', name: 'background', orderable: false, searchable: false },
                    { data: 'deskripsi', name: 'deskripsi' },
                    { data: 'link_pendaftaran', name: 'link_pendaftaran' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            // --- 2. TAMBAH EVENT ---
            $('#formTambah').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                
                $.ajax({
                    url: "{{ route('admin.event.store') }}",
                    type: "POST",
                    data: formData,
                    contentType: false, processData: false,
                    success: function(res) {
                        $('#modalTambah').modal('hide');
                        $('#formTambah')[0].reset();
                        table.ajax.reload();
                        alert('Event berhasil ditambahkan!');
                    },
                    error: function(err) {
                        alert('Gagal menyimpan data.');
                    }
                });
            });

            // --- 3. LOGIKA TOMBOL EDIT ---
            $(document).on('click', '.btnEdit', function() {
                var id = $(this).data('id');
                var nama = $(this).data('nama');
                var tanggal = $(this).data('tanggal');
                var deskripsi = $(this).data('deskripsi');
                
                // ✅ Ambil Data Selfie dari Tombol
                var selfie = $(this).data('selfie'); 

                $('#edit_id').val(id);
                $('#edit_nama').val(nama);
                $('#edit_tanggal').val(tanggal);
                $('#edit_deskripsi').val(deskripsi);

                // ✅ Set Switch Sesuai Data
                if (selfie == 1) {
                    $('#edit_wajib_selfie').prop('checked', true);
                } else {
                    $('#edit_wajib_selfie').prop('checked', false);
                }

                $('#modalEdit').modal('show');
            });

            // --- 4. UPDATE EVENT ---
            $('#formEdit').on('submit', function(e) {
                e.preventDefault();
                var id = $('#edit_id').val();
                var formData = new FormData(this);

                $.ajax({
                    url: "/admin/event/" + id, // Pastikan route update sesuai
                    type: "POST", // Menggunakan POST dengan _method PUT (sudah ada di form)
                    data: formData,
                    contentType: false, processData: false,
                    success: function(res) {
                        $('#modalEdit').modal('hide');
                        table.ajax.reload();
                        alert('Event berhasil diperbarui!');
                    },
                    error: function(err) {
                        alert('Gagal mengupdate data.');
                    }
                });
            });

            // --- 5. HAPUS EVENT ---
            $(document).on('click', '.btnHapus', function() {
                var id = $(this).data('id');
                if (confirm("Yakin ingin menghapus event ini? Semua data peserta akan ikut terhapus!")) {
                    $.ajax({
                        url: "/admin/event/" + id,
                        type: "DELETE",
                        success: function(res) {
                            table.ajax.reload();
                            alert(res.success);
                        },
                        error: function(err) {
                            alert('Gagal menghapus data.');
                        }
                    });
                }
            });
        });
    </script>
@endsection