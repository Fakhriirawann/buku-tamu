@extends('admin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            @if (hasPermission('produk', 'create'))
                <a href="#tambah" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                    Produk</a>
            @endif
            <div class="white-box">
                <h3 class="box-title">Produk</h3>
                <div class="table-responsive">
                    <table id="dataTables" class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $w)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td class="text-wrap">{{ $w->kategori->namakategori }}</td>
                                    <td class="text-wrap">{{ $w->namaproduk }}</td>
                                    <td class="text-wrap">{{ rupiah($w->harga) }}</td>
                                    <td>
                                        @if (hasPermission('produk', 'update'))
                                            <a href="#edit" type="button" data-bs-toggle="modal"
                                                class="btn btn-warning btn-sm" data-id="{{ $w->idproduk }}"
                                                data-namaproduk="{{ $w->namaproduk }}"
                                                data-idkategori="{{ $w->idkategori }}" data-harga="{{ $w->harga }}"><i
                                                    class="fas fa-edit"></i></a>
                                        @endif

                                        @if (hasPermission('produk', 'delete'))
                                            <form id="delete-form-{{ $w->idproduk }}"
                                                action="{{ route('superadmin.produk.destroy', $w->idproduk) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm text-white"
                                                    onclick="confirmDelete({{ $w->idproduk }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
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
            <form action="{{ route('superadmin.produk.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahLabel">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="idkategori" class="form-label">Kategori</label>
                        <select name="idkategori" id="idkategori" class="form-control">
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach ($kategori as $data)
                                <option value="{{ $data->idkategori }}">{{ $data->namakategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="namaproduk" class="form-label">Nama Produk</label>
                        <input type="text" name="namaproduk" id="namaproduk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="text" name="harga" id="harga" class="form-control" required>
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
                        <h5 class="modal-title" id="editLabel">Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="idkategori" class="form-label">Kategori</label>
                            <select name="idkategori" id="edit-idkategori" class="form-control">
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach ($kategori as $data)
                                    <option value="{{ $data->idkategori }}">{{ $data->namakategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit-namaproduk" class="form-label">Nama Produk</label>
                            <input type="text" name="namaproduk" id="edit-namaproduk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-harga" class="form-label">Harga</label>
                            <input type="text" name="harga" id="edit-harga" class="form-control" required>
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
    <script src="https://cdn.jsdelivr.net/npm/autonumeric@4.10.5/dist/autoNumeric.min.js"></script>
    <script>
        new AutoNumeric('#harga', {
            digitGroupSeparator: '.',
            decimalCharacter: ',',
            decimalPlaces: 0,
            unformatOnSubmit: true,
            modifyValueOnWheel: false
        });

        const autoHargaEdit = new AutoNumeric('#edit-harga', {
            digitGroupSeparator: '.',
            decimalCharacter: ',',
            decimalPlaces: 0,
            unformatOnSubmit: false,
            modifyValueOnWheel: false
        });

        document.addEventListener('DOMContentLoaded', function() {
            const editModal = document.getElementById('edit');
            const formEdit = document.getElementById('form-edit');

            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                const id = button.getAttribute('data-id');
                const namaproduk = button.getAttribute('data-namaproduk');
                const harga = button.getAttribute('data-harga');
                const idkategori = button.getAttribute('data-idkategori');

                formEdit.action = "{{ url('admin/produk') }}/" + id;
                editModal.querySelector('#edit-id').value = id;
                editModal.querySelector('#edit-namaproduk').value = namaproduk;
                editModal.querySelector('#edit-idkategori').value = idkategori;

                autoHargaEdit.set(harga);
            });

            formEdit.addEventListener('submit', function(e) {
                const numericValue = autoHargaEdit.getNumericString();
                document.querySelector('#edit-harga').value = numericValue;
            });
        });
    </script>
@endsection
