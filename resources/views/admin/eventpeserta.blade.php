@extends('admin.template')

@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
            min-height: 350px;
        }
        /* Style Tab Navigasi */
        .nav-tabs .nav-link {
            color: #555;
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            padding: 10px 20px;
        }
        .nav-tabs .nav-link:hover {
            color: #8CC63F;
        }
        .nav-tabs .nav-link.active {
            color: #8CC63F;
            border-bottom: 3px solid #8CC63F;
            background: transparent;
        }
    </style>

    {{-- 1. DASHBOARD STATISTIK --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-primary mb-1">Sudah Registrasi</h5>
                {{-- ID: stat-registrasi (Penting untuk AJAX) --}}
                <h2 class="fw-bold" id="stat-registrasi">{{ $jumlahRegistrasi }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-success mb-1">Hadir</h5>
                {{-- ID: stat-hadir --}}
                <h2 class="fw-bold" id="stat-hadir">{{ $jumlahHadir }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-warning mb-1">Tamu yang Dibawa</h5>
                <h2 class="fw-bold" id="stat-tamu">{{ $totalTamu }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-info mb-1">Total Undangan</h5>
                <h2 class="fw-bold" id="stat-total">{{ $totalUndangan }}</h2>
            </div>
        </div>
    </div>

    <div class="white-box">
        {{-- 2. TAB NAVIGASI EVENT --}}
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link {{ ($idevent == 0) ? 'active' : '' }}" href="{{ route('admin.peserta.index') }}">
                    Semua Event
                </a>
            </li>
            @foreach($events as $evt)
                <li class="nav-item">
                    {{-- Link ke Route Spesifik Event --}}
                    <a class="nav-link {{ ($idevent == $evt->id) ? 'active' : '' }}" href="{{ url('admin/eventpeserta/' . $evt->id) }}">
                        {{ $evt->nama }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- 3. HEADER & TOMBOL --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="box-title">
                Daftar Peserta 
                @if($idevent != 0)
                    - <span class="text-success">{{ $events->where('id', $idevent)->first()->nama ?? '' }}</span>
                @endif
            </h3>

            <div class="btn-group" role="group">
                <a href="{{ route('admin.peserta.export', ['idevent' => $idevent != 0 ? $idevent : null]) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>

                @if($idevent != 0)
                    <button class="btn btn-success btn-sm" id="btnScanQR">
                        <i class="fas fa-qrcode"></i> Scan QR
                    </button>

                    <a href="{{ url('admin/eventpesertatambah/' . $idevent) }}" class="btn btn-primary btn-sm" id="btnTambah">
                        <i class="fas fa-plus"></i> Tambah Peserta
                    </a>
                @endif
            </div>
        </div>

        {{-- 4. TABEL --}}
        <div class="table-responsive">
            <table id="tablePeserta" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Nama</th>
                        <th>Foto</th>
                        <th>Email</th>
                        <th>No Telepon</th> 
                        <th>Event</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Jam Kedatangan</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- 5. MODAL SCAN QR --}}
    <div class="modal fade" id="modalScanQR" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Scan QR Code</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <select id="scanMethod" class="form-select">
                            <option value="camera-back">Kamera Belakang</option>
                            <option value="camera-front">Kamera Depan</option>
                            <option value="scanner">USB Scanner</option>
                        </select>
                    </div>
                    <div id="reader" style="width:100%;"></div>
                    <div id="scannerInput" style="display:none;" class="mt-3">
                        <input type="text" id="manualScanner" class="form-control" placeholder="Input manual / USB Scanner">
                        <button type="button" id="btnProcessScanner" class="btn btn-primary mt-2">Proses</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        var tablePeserta;
        var currentEventId = "{{ $idevent }}"; 

        $(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // Menentukan URL Ajax (Per Event vs Semua)
            var ajaxUrl = (currentEventId != 0) 
                ? "{{ url('admin/eventpeserta') }}/" + currentEventId 
                : "{{ route('admin.peserta.index') }}";

            // Hancurkan tabel lama
            if ($.fn.DataTable.isDataTable('#tablePeserta')) {
                $('#tablePeserta').DataTable().destroy();
            }

            // Inisialisasi DataTable
            tablePeserta = $('#tablePeserta').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                ajax: {
                    url: ajaxUrl,
                    cache: false 
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { data: 'foto', name: 'foto', orderable: false, searchable: false },
                    { data: 'email', name: 'email' },
                    { data: 'telepon', name: 'telepon' },
                    { data: 'event_nama', name: 'event_nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'status', name: 'status' },
                    { data: 'jam_kedatangan', name: 'jam_kedatangan', render: function(d){return d?d:'-'} },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            // --- FUNGSI UPDATE DASHBOARD (AJAX) ---
            window.reloadStatistik = function() {
                // Jika sedang di tab event tertentu, ambil statistik khusus event itu
                if(currentEventId != 0){
                    $.get("{{ url('admin/event-stats') }}/" + currentEventId, function(data) {
                        $('#stat-registrasi').text(data.totalRegistrasi);
                        $('#stat-hadir').text(data.totalHadir);
                        $('#stat-tamu').text(data.totalTamu);
                        $('#stat-total').text(data.totalUndangan);
                    });
                } else {
                    // Jika di tab "Semua Event", reload halaman saja (opsi paling aman)
                    location.reload(); 
                }
            }

            // --- HAPUS DATA ---
            $(document).on('click', '.btnHapus', function() {
                var id = $(this).data('id');
                // Ambil nama dari kolom ke-2 (index 1)
                var nama = $(this).closest('tr').find('td:eq(1)').text();

                if (confirm('Yakin ingin menghapus peserta ' + nama + '?')) {
                    $.ajax({
                        url: "{{ url('admin/peserta') }}/" + id,
                        type: 'DELETE',
                        success: function(response) {
                            // 1. Reload Tabel
                            tablePeserta.ajax.reload(null, false); 
                            // 2. Reload Angka Dashboard
                            reloadStatistik(); 
                        },
                        error: function(xhr) {
                            alert('Gagal menghapus data.');
                        }
                    });
                }
            });

            // --- LOGIKA SCAN QR ---
            let html5QrCode;
            let savedMethod = localStorage.getItem("scanMethod") || "camera-back";
            $("#scanMethod").val(savedMethod);

            $('#btnScanQR').on('click', async function() {
                $('#modalScanQR').modal('show');
                await switchScanMethod($('#scanMethod').val());
            });

            $('#scanMethod').on('change', async function() {
                const method = $(this).val();
                localStorage.setItem("scanMethod", method);
                await switchScanMethod(method);
            });

            async function switchScanMethod(method) {
                if (html5QrCode) { try { await html5QrCode.stop(); await html5QrCode.clear(); } catch (e) {} }
                
                if (method === 'camera-back' || method === 'camera-front') {
                    $('#reader').show(); $('#scannerInput').hide();
                    startCamera(method);
                } else {
                    $('#reader').hide(); $('#scannerInput').show(); $('#manualScanner').focus();
                }
            }

            function startCamera(method) {
                setTimeout(async () => {
                    if (!html5QrCode) html5QrCode = new Html5Qrcode("reader");
                    const facingMode = method === 'camera-front' ? 'user' : 'environment';
                    
                    html5QrCode.start({ facingMode: facingMode }, { fps: 10, qrbox: { width: 250, height: 250 } },
                        (decodedText) => {
                            html5QrCode.stop().then(async () => {
                                await html5QrCode.clear();
                                $('#modalScanQR').modal('hide');
                                window.location.href = `/admin/eventhadir/${decodedText}`;
                            });
                        },
                        (err) => {}
                    ).catch(async err => {
                        if (method === 'camera-front') {
                            alert('Kamera depan error, ganti ke belakang.');
                            $('#scanMethod').val('camera-back').trigger('change');
                        }
                    });
                }, 400);
            }

            $('#manualScanner').on('keypress', function(e) { if (e.which === 13) { e.preventDefault(); processScannerCode(); } });
            $('#btnProcessScanner').on('click', function(e) { e.preventDefault(); processScannerCode(); });
            function processScannerCode() {
                const kode = $('#manualScanner').val().trim();
                if (!kode) { alert('Masukkan kode QR!'); return; }
                $('#modalScanQR').modal('hide');
                window.location.href = `/admin/eventhadir/${kode}`;
            }
            $('#modalScanQR').on('hidden.bs.modal', async function() {
                if (html5QrCode) { try { await html5QrCode.stop(); await html5QrCode.clear(); } catch (e) {} }
                $('#manualScanner').val('');
            });
        });
    </script>

    {{-- Script Generate Tiket (Sama seperti sebelumnya) --}}
    <script>
        async function generateTiket(btn) {
            try {
                let nama = btn.getAttribute('data-nama');
                let event = btn.getAttribute('data-event');
                let kode = btn.getAttribute('data-kode');
                let qrUrl = btn.getAttribute('data-qr');
                let waLink = btn.getAttribute('data-wa');
                
                let logoUrl = "{{ asset('img/logo.png') }}";

                alert(`Sedang memproses tiket ${nama}...\nMohon tunggu sejenak.`);

                const imgLogo = new Image();
                imgLogo.crossOrigin = "Anonymous";
                imgLogo.src = logoUrl;

                imgLogo.onload = () => { loadQrCode(imgLogo); };
                imgLogo.onerror = () => { loadQrCode(null); };

                function loadQrCode(logoImage) {
                    const imgQr = new Image();
                    imgQr.crossOrigin = "Anonymous";
                    imgQr.src = qrUrl;

                    imgQr.onload = () => { drawCanvas(logoImage, imgQr); };
                    imgQr.onerror = () => { alert("Gagal memuat QR Code."); };
                }

                function drawCanvas(logoImage, qrImage) {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    
                    canvas.width = 1000;
                    canvas.height = 1500;
                    ctx.imageSmoothingEnabled = false;       
                    ctx.fillStyle = "#FFFFFF";
                    ctx.fillRect(0, 0, canvas.width, canvas.height);

                    // Watermark
                    ctx.save();
                    ctx.translate(canvas.width / 2, canvas.height / 2);
                    ctx.rotate(-30 * Math.PI / 180);
                    ctx.font = "bold 130px Arial";
                    ctx.fillStyle = "rgba(0, 0, 0, 0.04)";
                    ctx.textAlign = "center";
                    ctx.fillText("E-PASS TICKET", 0, 0);
                    ctx.restore();

                    // Header Logo
                    let startY = 50;
                    if (logoImage) {
                        const logoW = 150;
                        const logoH = 150 * (logoImage.height / logoImage.width);
                        ctx.drawImage(logoImage, (canvas.width - logoW) / 2, startY, logoW, logoH);
                        startY += logoH + 40;
                    }

                    // Header Teks
                    ctx.fillStyle = "#101426";
                    ctx.font = "bold 60px Arial"; 
                    ctx.textAlign = "center";
                    if (event.length > 25) ctx.font = "bold 50px Arial";
                    ctx.fillText(event, canvas.width / 2, startY + 50);

                    ctx.beginPath();
                    ctx.moveTo(100, startY + 90);
                    ctx.lineTo(900, startY + 90);
                    ctx.strokeStyle = "#8CC63F";
                    ctx.lineWidth = 6;
                    ctx.stroke();

                    // Data Peserta
                    let contentY = startY + 180;
                    ctx.fillStyle = "#555555"; ctx.font = "40px Arial";
                    ctx.fillText("Nama Peserta:", canvas.width / 2, contentY);
                    ctx.fillStyle = "#000000"; ctx.font = "bold 60px Arial";
                    ctx.fillText(nama, canvas.width / 2, contentY + 70);

                    contentY += 160;
                    ctx.fillStyle = "#555555"; ctx.font = "40px Arial";
                    ctx.fillText("Kode Tiket:", canvas.width / 2, contentY);
                    ctx.fillStyle = "#e74c3c"; ctx.font = "bold 80px Courier New";
                    ctx.fillText(kode, canvas.width / 2, contentY + 80);

                    // QR Code
                    let qrY = contentY + 150;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.fillRect((canvas.width - 520) / 2, qrY - 10, 520, 520);
                    ctx.drawImage(qrImage, (canvas.width - 500) / 2, qrY, 500, 500);

                    // Footer
                    let footerY = canvas.height - 100;
                    ctx.fillStyle = "#7f8c8d"; ctx.font = "italic 30px Arial";
                    ctx.fillText("Tiket ini sah. Tunjukkan QR Code saat registrasi.", canvas.width / 2, footerY);

                    // Copy
                    canvas.toBlob(async (blob) => {
                        try {
                            const item = new ClipboardItem({ "image/png": blob });
                            await navigator.clipboard.write([item]);
                            alert("✅ Gambar TIKET berhasil disalin!\nSilakan TEKAN CTRL+V di kolom chat WhatsApp.");
                            window.open(waLink, '_blank');
                        } catch (err) {
                            window.open(waLink, '_blank');
                        }
                    }, 'image/png');
                }
            } catch (err) {
                alert("Terjadi kesalahan script.");
            }
        }
    </script>
@endsection