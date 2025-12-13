@extends('superadmin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="#tambahPengguna" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                Pengguna</a>
            <div class="white-box">
                <h3 class="box-title">Pengguna</h3>
                <div class="table-responsive">
                    <table id="dataTables" class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengguna as $w)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{ $w->name }}</td>
                                    <td>{{ $w->username }} </td>
                                    <td>{{ $w->email }} </td>
                                    <td>
                                        <a href="#detailModal" type="button" data-bs-toggle="modal"
                                            class="btn btn-primary btn-sm" data-id="{{ $w->id }}"
                                            data-nama="{{ $w->name }}" data-username="{{ $w->username }}"
                                            data-email="{{ $w->email }}"
                                            data-permissions='@json($w->permissions)'>
                                            <i class="fas fa-edit"></i>
                                        </a>


                                        <form id="delete-form-{{ $w->id }}"
                                            action="{{ route('superadmin.pengguna.destroy', $w->id) }}" method="POST"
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Tambah Pengguna -->
    <div class="modal fade" id="tambahPengguna" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('superadmin.pengguna.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">

                        {{-- Data User --}}
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" name="name" id="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" id="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                        </div>

                        <hr>

                        {{-- Hak Akses --}}
                        <h6 class="fw-bold">Hak Akses Menu</h6>
                        <div id="menuPermissionsTambah">
                            @foreach ($menus as $menu)
                                <div class="mb-2">
                                    <strong class="text-capitalize mb-2">{{ $menu->nama }}</strong>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach ($permissions as $perm)
                                            <div class="form-check">
                                                <input class="form-check-input perm-checkbox" type="checkbox"
                                                    name="permissions[{{ $menu->id }}][]" value="{{ $perm->id }}"
                                                    id="perm_tambah_{{ $menu->id }}_{{ $perm->id }}">
                                                <label class="form-check-label"
                                                    for="perm_tambah_{{ $menu->id }}_{{ $perm->id }}">
                                                    {{ ucfirst($perm->nama) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Modal Detail/Edit -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEdit" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Detail & Edit Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">

                        {{-- Data User --}}
                        <input type="hidden" name="id" id="userId">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" name="name" id="edit-nama">
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" id="edit-username">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="edit-email">
                        </div>

                        <hr>

                        {{-- Hak Akses --}}
                        <h6 class="fw-bold">Hak Akses Menu</h6>
                        <div id="menuPermissions">
                            @foreach ($menus as $menu)
                                <div class="mb-2">
                                    <strong class="text-capitalize mb-2">{{ $menu->nama }}</strong>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach ($permissions as $perm)
                                            <div class="form-check">
                                                <input class="form-check-input perm-checkbox" type="checkbox"
                                                    name="permissions[{{ $menu->id }}][]"
                                                    value="{{ $perm->id }}"
                                                    id="perm_{{ $menu->id }}_{{ $perm->id }}">
                                                <label class="form-check-label"
                                                    for="perm_{{ $menu->id }}_{{ $perm->id }}">
                                                    {{ ucfirst($perm->nama) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const detailModal = document.getElementById("detailModal");
            detailModal.addEventListener("show.bs.modal", function(event) {
                const button = event.relatedTarget;

                // Ambil data dari tombol
                const id = button.getAttribute("data-id");
                const nama = button.getAttribute("data-nama");
                const username = button.getAttribute("data-username");
                const email = button.getAttribute("data-email");
                const permissions = JSON.parse(button.getAttribute("data-permissions"));

                // Isi form
                document.getElementById("userId").value = id;
                document.getElementById("edit-nama").value = nama;
                document.getElementById("edit-username").value = username;
                document.getElementById("edit-email").value = email;

                // Atur action form
                const form = document.getElementById("formEdit");
                form.action = "{{ url('superadmin/pengguna') }}/" + id;

                // Reset semua checkbox
                document.querySelectorAll("#menuPermissions input[type=checkbox]").forEach(cb => cb
                    .checked = false);

                // Centang sesuai data
                permissions.forEach(p => {
                    const checkbox = document.querySelector(
                        `#perm_${p.menu_permission.menu_id}_${p.menu_permission.permission_id}`);
                    if (checkbox) checkbox.checked = true;
                });
            });
        });
    </script>
@endsection
