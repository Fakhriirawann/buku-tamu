@extends('superadmin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="#tambah" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                Kategori</a>
            <div class="white-box">
                <h3 class="box-title">Kategori</h3>
                <div class="table-responsive">
                    <table id="dataTables" class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori as $w)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td class="text-wrap">{{ $w->namakategori }}</td>
                                    <td>
                                        <a href="#edit" type="button" data-bs-toggle="modal"
                                            class="btn btn-warning btn-sm" data-id="{{ $w->idkategori }}"
                                            data-namakategori="{{ $w->namakategori }}"><i class="fas fa-edit"></i></a>
                                        <form id="delete-form-{{ $w->idkategori }}"
                                            action="{{ route('superadmin.kategori.destroy', $w->idkategori) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm text-white"
                                                onclick="confirmDelete({{ $w->idkategori }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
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
            <form action="{{ route('superadmin.kategori.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="namakategori" class="form-label">Nama Kategori</label>
                        <input type="text" name="namakategori" id="namakategori" class="form-control" required>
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
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editLabel">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit-namakategori" class="form-label">Nama Kategori</label>
                            <input type="text" name="namakategori" id="edit-namakategori" class="form-control" required>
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
            const namakategori = button.getAttribute('data-namakategori');

            const form = document.getElementById('form-edit');
            form.action = "{{ url('superadmin/kategori') }}/" + id;

            editModal.querySelector('#edit-id').value = id;
            editModal.querySelector('#edit-namakategori').value = namakategori;

        });
    </script>
@endsection
