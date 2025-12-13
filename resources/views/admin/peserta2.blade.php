@extends('admin.template')

@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
            min-height: 350px; /* Memberi ruang agar dropdown tidak terpotong */
        }
        .dataTables_wrapper .dataTables_processing {
            z-index: 1000;
            background-color: rgba(255,255,255,0.8);
        }
    </style>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-primary h-100">
                <div class="card-body">
                    <h5 class="text-muted">Sudah Registrasi</h5>
                    <h3 class="fw-bold text-primary" id="statRegistrasi">{{ $totalRegistrasi }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-success h-100">
                <div class="card-body">
                    <h5 class="text-muted">Hadir</h5>
                    <h3 class="fw-bold text-success" id="statHadir">{{ $totalHadir }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-warning h-100">
                <div class="card-body">
                    <h5 class="text-muted">Tamu yang Dibawa</h5>
                    <h3 class="fw-bold text-warning" id="statTamu">{{ $totalTamu }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-secondary h-100">
                <div class="card-body">
                    <h5 class="text-muted">Total Undangan</h5>
                    <h3 class="fw-bold text-dark" id="statUndangan">{{ $totalUndangan }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="white-box">
        <ul class="nav nav-tabs mb-3" id="eventTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                    Semua Event
                </button>
            </li>
            @foreach ($events as $event)
                <li class="nav-item">
                    <button class="nav-link" id="event-{{ $event->id }}-tab" data-bs-toggle="tab" 
                            data-bs-target="#event-{{ $event->id }}" 
                            data-event-id="{{ $event->id }}" type="button">
                        {{ $event->nama }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content" id="eventTabsContent">
            
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="box-title">Daftar Peserta - Semua Event</h3>
                    <div class="btn-group">
                        <button class="btn btn-success btn-sm" id="btnScanQR">
                            <i class="fas fa-qrcode"></i> Scan QR
                        </button>
                        <button class="btn btn-info btn-sm" id="btnCariTamu">
                            <i class="fas fa-search"></i> Cari Tamu
                        </button>
                        <a href="{{ route('admin.peserta.export') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tablePeserta" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No Telepon</th> <th>Event</th>
                                <th>Tanggal Daftar</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Jam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            @foreach ($events as $event)
                <div class="tab-pane fade" id="event-{{ $event->id }}" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="box-title">Daftar Peserta - {{ $event->nama }}</h3>
                        <div class="btn-group">
                            <a href="{{ route('admin.peserta.export', ['idevent' => $event->id]) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                            <button class="btn btn-success btn-sm btnScanQREvent" data-event-id="{{ $event->id }}">
                                <i class="fas fa-qrcode"></i> Scan QR
                            </button>
                            <a href="{{ route('admin.eventpesertatambah', $event->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Tamu
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped w-100 table-dynamic-event" 
                               id="tableEvent{{ $event->id }}"
                               data-url="{{ url('admin/eventpeserta/' . $event->id) }}">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No Telepon</th> <th>Tanggal Daftar</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Jam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="modal fade" id="modalScanQR" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Scan QR Code</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <select id="scanMethod" class="form-select">
                            <option value="camera-back">Kamera Belakang</option>
                            <option value="camera-front">Kamera Depan</option>
                            <option value="scanner">USB Scanner / Input Manual</option>
                        </select>
                    </div>
                    <div id="reader" style="width:100%;"></div>
                    <div id="scannerInput" style="display:none;" class="mt-3">
                        <input type="text" id="manualScanner" class="form-control" placeholder="Klik disini & Scan dengan Alat...">
                        <button type="button" id="btnProcessScanner" class="btn btn-primary mt-2">Proses</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCariTamu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
           <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Cari Data Tamu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="searchTamuInput" class="form-control mb-3" placeholder="Ketik Nama atau Email...">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="bg-light">
                                    <th>Nama</th><th>Email</th><th>Event</th><th>Status</th><th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="searchResultsBody">
                                <tr><td colspan="5" class="text-center text-muted">Silakan ketik kata kunci...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
           </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        // --- 1. FUNGSI COPY GAMBAR KE WA (TRIK) ---
        async function copyImageAndOpenWA(imageUrl, waLink) {
            try {
                // Beri feedback ke user
                alert("Gambar Tiket sedang disalin... \n\nSetelah WhatsApp terbuka, silakan klik kanan 'Paste' atau tekan 'CTRL + V' di kolom chat.");
                
                // Fetch gambar
                const response = await fetch(imageUrl);
                const blob = await response.blob();
                
                // Konversi ke PNG di Canvas (Wajib untuk kompatibilitas Clipboard)
                const img = new Image();
                img.crossOrigin = "Anonymous"; // Penting untuk gambar dari server lain/localhost
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = "#FFFFFF"; // Background putih
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0);
                    
                    canvas.toBlob(async (pngBlob) => {
                        try {
                            // Tulis ke Clipboard
                            await navigator.clipboard.write([
                                new ClipboardItem({ [pngBlob.type]: pngBlob })
                            ]);
                            // Buka WA
                            window.open(waLink, '_blank');
                        } catch (writeErr) {
                            console.error(writeErr);
                            alert("Browser memblokir akses clipboard. Silakan download gambar manual.");
                            window.open(waLink, '_blank');
                        }
                    }, 'image/png');
                };
                img.src = URL.createObjectURL(blob);
            } catch (err) {
                console.error(err);
                alert("Gagal menyalin gambar. Pastikan Anda menggunakan HTTPS atau Localhost.");
                window.open(waLink, '_blank');
            }
        }
    </script>

    <script>
        $(function() {
            // Setup CSRF Token untuk semua AJAX Request
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // --- 2. KONFIGURASI DATATABLES ---
            
            // A. Tabel Utama (Semua Event)
            $('#tablePeserta').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.peserta.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { data: 'email', name: 'email' },
                    { data: 'telepon', name: 'telepon' }, // ✅ Kolom Telepon
                    { data: 'event_nama', name: 'event_nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'kategori', name: 'kategori' },
                    { data: 'status', name: 'status' },
                    { data: 'jam_kedatangan', name: 'jam_kedatangan' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            // B. Tabel Per Event (Looping via jQuery Class - Anti Error VS Code)
            $('.table-dynamic-event').each(function() {
                let url = $(this).data('url'); // Ambil URL dari atribut data-url
                
                $(this).DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: url,
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'nama', name: 'nama' },
                        { data: 'email', name: 'email' },
                        { data: 'telepon', name: 'telepon' }, // ✅ Kolom Telepon
                        { data: 'tanggal', name: 'tanggal' },
                        { data: 'kategori', name: 'kategori' },
                        { data: 'status', name: 'status' },
                        { data: 'jam_kedatangan', name: 'jam_kedatangan' },
                        { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                    ]
                });
            });

            // --- 3. LOGIKA UPDATE STATISTIK SAAT GANTI TAB ---
            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                let targetId = $(e.target).attr('id');
                
                // Jika tab "Semua Event", reload halaman atau biarkan statis (sesuai kebutuhan)
                if(targetId === 'all-tab') return;

                let eventId = $(e.target).data('event-id');
                if(eventId) {
                    $.get("/admin/event-stats/" + eventId, function(data) {
                        $('#statRegistrasi').text(data.totalRegistrasi);
                        $('#statHadir').text(data.totalHadir);
                        $('#statTamu').text(data.totalTamu);
                        $('#statUndangan').text(data.totalUndangan);
                    });
                }
            });

            // --- 4. LOGIKA SCAN QR ---
            let html5QrCode;
            let savedMethod = localStorage.getItem("scanMethod") || "camera-back";
            $("#scanMethod").val(savedMethod);

            // Buka Modal Scan
            $('#btnScanQR, .btnScanQREvent').on('click', async function() {
                $('#modalScanQR').modal('show');
                await startScanner(savedMethod);
            });

            // Ganti Metode Scan (Kamera Depan/Belakang/USB)
            $('#scanMethod').on('change', async function() {
                savedMethod = $(this).val();
                localStorage.setItem("scanMethod", savedMethod);
                await startScanner(savedMethod);
            });

            async function startScanner(method) {
                // Stop scanner jika sedang jalan
                if (html5QrCode) {
                    try { await html5QrCode.stop(); await html5QrCode.clear(); } catch(e){}
                }

                if (method === 'scanner') {
                    $('#reader').hide();
                    $('#scannerInput').show();
                    $('#manualScanner').focus();
                } else {
                    $('#reader').show();
                    $('#scannerInput').hide();
                    
                    html5QrCode = new Html5Qrcode("reader");
                    const facingMode = (method === 'camera-front') ? "user" : "environment";
                    
                    html5QrCode.start(
                        { facingMode: facingMode },
                        { fps: 10, qrbox: { width: 250, height: 250 } },
                        (decodedText) => {
                            // Sukses Scan
                            handleScanSuccess(decodedText);
                        },
                        (errorMessage) => {
                            // Scanning... (abaikan error frame by frame)
                        }
                    ).catch(err => {
                        console.log("Kamera Error: ", err);
                        if(method === 'camera-front') {
                            alert("Kamera depan tidak tersedia.");
                            $('#scanMethod').val('camera-back').trigger('change');
                        }
                    });
                }
            }

            // Handle Hasil Scan
            function handleScanSuccess(kode) {
                if(html5QrCode) {
                    html5QrCode.stop().then(() => {
                        $('#modalScanQR').modal('hide');
                        window.location.href = `/admin/eventhadir/${kode}`;
                    }).catch(err => {
                        $('#modalScanQR').modal('hide');
                        window.location.href = `/admin/eventhadir/${kode}`;
                    });
                } else {
                    $('#modalScanQR').modal('hide');
                    window.location.href = `/admin/eventhadir/${kode}`;
                }
            }

            // Handle Input Manual / USB Scanner
            $('#manualScanner').on('keypress', function(e) {
                if(e.which === 13) { // Enter key
                    let kode = $(this).val();
                    if(kode) handleScanSuccess(kode);
                }
            });
            $('#btnProcessScanner').click(function() {
                let kode = $('#manualScanner').val();
                if(kode) handleScanSuccess(kode);
            });

            // Matikan kamera saat modal tutup
            $('#modalScanQR').on('hidden.bs.modal', async function () {
                if(html5QrCode) {
                    try { await html5QrCode.stop(); await html5QrCode.clear(); } catch(e){}
                }
            });


            // --- 5. LOGIKA SEARCH TAMU ---
            $('#btnCariTamu').click(function() { $('#modalCariTamu').modal('show'); });
            
            let timeoutSearch;
            $('#searchTamuInput').on('keyup', function() {
                clearTimeout(timeoutSearch);
                let keyword = $(this).val();
                
                if(keyword.length < 2) {
                    $('#searchResultsBody').html('<tr><td colspan="5" class="text-center">Ketik minimal 2 huruf...</td></tr>');
                    return;
                }

                timeoutSearch = setTimeout(function() {
                    $.get("{{ route('admin.peserta.search') }}", { keyword: keyword }, function(res) {
                        let rows = '';
                        if(res.data.length > 0) {
                            res.data.forEach(item => {
                                let statusBadge = item.status === 'Hadir' ? 'bg-success' : 'bg-warning';
                                let btnCheckin = item.status !== 'Hadir' ? 
                                    `<a href="/admin/eventhadir/${item.kode}" class="btn btn-sm btn-success">Check In</a>` : '';
                                
                                rows += `<tr>
                                    <td>${item.nama}</td>
                                    <td>${item.email}</td>
                                    <td>${item.event_nama}</td>
                                    <td><span class="badge ${statusBadge}">${item.status}</span></td>
                                    <td>
                                        ${btnCheckin}
                                        <a href="/admin/pesertadetail/${item.id}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                    </td>
                                </tr>`;
                            });
                        } else {
                            rows = '<tr><td colspan="5" class="text-center text-danger">Tidak ditemukan.</td></tr>';
                        }
                        $('#searchResultsBody').html(rows);
                    });
                }, 500);
            });

            // --- 6. LOGIKA HAPUS DATA ---
            $(document).on('click', '.btnHapus', function() {
                if (confirm('Yakin ingin menghapus peserta ini?')) {
                    const id = $(this).data('id');
                    $.ajax({
                        url: "{{ url('admin/peserta') }}/" + id,
                        type: 'DELETE',
                        success: function(res) {
                            alert(res.success);
                            // Reload semua tabel yang ada di halaman
                            $('#tablePeserta').DataTable().ajax.reload();
                            $('.table-dynamic-event').each(function(){
                                $(this).DataTable().ajax.reload();
                            });
                        },
                        error: function() { alert('Gagal menghapus data.'); }
                    });
                }
            });
        });
    </script>
@endsection