@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12">
            <a href="#tambah" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+ Label</a>
            <div class="white-box">
                <h3 class="box-title">Label Event</h3>
                <div class="table-responsive">
                    <table class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Label</th>
                                <th>Tipe</th>
                                <th>Options</th>
                                <th>Required</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($eventlabel as $w)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{ $w->label }}</td>
                                    <td>{{ $w->type }}</td>
                                    <td>{{ $w->options }}</td>
                                    <td>{{ $w->required ? 'Ya' : 'Tidak' }}</td>
                                    <td>
                                        <a href="#edit" type="button" data-bs-toggle="modal"
                                            class="btn btn-warning btn-sm" data-id="{{ $w->id }}"
                                            data-label="{{ $w->label }}" data-type="{{ $w->type }}"
                                            data-options="{{ $w->options }}" data-required="{{ $w->required }}">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form id="delete-form-{{ $w->id }}"
                                            action="{{ url('admin/eventlabelhapus/' . $w->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm text-white"
                                                onclick="confirmDelete({{ $w->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($eventlabel->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada label.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambah" data-bs-backdrop="static" tabindex="-1" aria-labelledby="tambahLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ url('admin/eventlabelsimpan') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="idevent" value="{{ $idevent }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahLabel">Tambah Label</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted fst-italic">Nama dan Email tidak perlu diinput karena sudah otomatis.</p>

                    <div class="mb-3">
                        <label class="form-label">Label</label>
                        <input type="text" name="label" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="type" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="select">Select</option>
                            <option value="date">Date</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Options (pisahkan dengan koma)</label>
                        <input type="text" name="options" class="form-control" placeholder="cth: A,B,C">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="required" value="1" id="requiredTambah">
                        <label class="form-check-label" for="requiredTambah">Wajib diisi</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="edit" tabindex="-1" data-bs-backdrop="static" aria-labelledby="editLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form id="form-edit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editLabel">Edit Label</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        <div class="mb-3">
                            <label class="form-label">Label</label>
                            <input type="text" name="label" id="edit-label" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe</label>
                            <select name="type" id="edit-type" class="form-select" required>
                                <option value="text">Text</option>
                                <option value="textarea">Textarea</option>
                                <option value="select">Select</option>
                                <option value="date">Date</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Options (pisahkan dengan koma)</label>
                            <input type="text" name="options" id="edit-options" class="form-control">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="required" id="edit-required"
                                value="1">
                            <label class="form-check-label" for="edit-required">Wajib diisi</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const editModal = document.getElementById('edit');
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const label = button.getAttribute('data-label');
            const type = button.getAttribute('data-type');
            const options = button.getAttribute('data-options');
            const required = button.getAttribute('data-required') == 1;

            const form = document.getElementById('form-edit');
            form.action = "{{ url('admin/eventlabelupdate') }}/" + id;

            editModal.querySelector('#edit-id').value = id;
            editModal.querySelector('#edit-label').value = label;
            editModal.querySelector('#edit-type').value = type;
            editModal.querySelector('#edit-options').value = options;
            editModal.querySelector('#edit-required').checked = required;
        });

        function confirmDelete(id) {
            if (confirm('Yakin ingin menghapus label ini?')) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
    </script>
@endsection
