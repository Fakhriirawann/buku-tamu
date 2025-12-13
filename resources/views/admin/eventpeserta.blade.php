@extends('admin.template')

@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
            min-height: 350px; /* Supaya dropdown tidak terpotong */
        }
    </style>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-primary mb-1">Sudah Registrasi</h5>
                <h2 class="fw-bold">{{ $jumlahRegistrasi }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-success mb-1">Hadir</h5>
                <h2 class="fw-bold">{{ $jumlahHadir }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-warning mb-1">Tamu yang Dibawa</h5>
                <h2 class="fw-bold">{{ $totalTamu }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white-box text-center p-3 shadow-sm">
                <h5 class="text-info mb-1">Total Undangan</h5>
                <h2 class="fw-bold">{{ $totalUndangan }}</h2>
            </div>
        </div>
    </div>

    <div class="white-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="box-title">Daftar Peserta</h3>

            <div class="btn-group" role="group">
                {{-- Export Excel --}}
                <a href="{{ route('admin.peserta.export', ['idevent' => $idevent]) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>

                {{-- Scan QR --}}
                <button class="btn btn-success btn-sm" id="btnScanQR">
                    <i class="fas fa-qrcode"></i> Scan QR
                </button>

                {{-- Tambah Peserta --}}
                <a href="{{ url('admin/eventpesertatambah/' . $idevent) }}" class="btn btn-primary btn-sm" id="btnTambah">
                    <i class="fas fa-plus"></i> Tambah Peserta
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tablePeserta" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No Telepon</th> <th>Event</th>
                        <th>Tanggal Daftar</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Jam Kedatangan</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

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
        // --- 1. FUNGSI COPY GAMBAR KE WA ---
        async function copyImageAndOpenWA(imageUrl, waLink) {
            try {
                alert("Gambar sedang disalin... Tekan CTRL+V di WhatsApp untuk paste.");
                const response = await fetch(imageUrl);
                const blob = await response.blob();
                
                const img = new Image();
                img.crossOrigin = "Anonymous";
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width; canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = "#FFFFFF"; ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0);
                    canvas.toBlob(async (pngBlob) => {
                        await navigator.clipboard.write([new ClipboardItem({[pngBlob.type]: pngBlob})]);
                        window.open(waLink, '_blank');
                    }, 'image/png');
                };
                img.src = URL.createObjectURL(blob);
            } catch (err) {
                alert("Gagal menyalin gambar otomatis.");
                window.open(waLink, '_blank');
            }
        }

        $(function() {
            // Setup CSRF
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // --- 2. CONFIG DATATABLE ---
            const table = $('#tablePeserta').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url('admin/eventpeserta/' . $idevent) }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { data: 'email', name: 'email' },
                    { data: 'telepon', name: 'telepon' }, // ✅ Added Here
                    { data: 'event_nama', name: 'event_nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'kategori', name: 'kategori' },
                    { data: 'status', name: 'status' },
                    { data: 'jam_kedatangan', name: 'jam_kedatangan', render: function(d){return d?d:'-'} },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            // --- 3. HAPUS DATA ---
            $(document).on('click', '.btnHapus', function() {
                if (confirm('Yakin ingin menghapus peserta ini?')) {
                    const id = $(this).data('id');
                    $.ajax({
                        url: "{{ url('admin/peserta') }}/" + id,
                        type: 'DELETE',
                        success: function(res) {
                            alert(res.success);
                            table.ajax.reload();
                        },
                        error: function() {
                            alert('Terjadi kesalahan saat menghapus.');
                        }
                    });
                }
            });

            // --- 4. LOGIKA SCAN QR ---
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
    <script>
        // --- FUNGSI GENERATE TIKET (VERSI PIXEL PERFECT / SUPER TAJAM) ---
        async function generateTiket(btn) {
            try {
                // 1. Ambil Data
                let nama = btn.getAttribute('data-nama');
                let event = btn.getAttribute('data-event');
                let kode = btn.getAttribute('data-kode');
                let qrUrl = btn.getAttribute('data-qr');
                let waLink = btn.getAttribute('data-wa');

                alert(`Sedang memproses tiket ${nama}...\nMohon tunggu.`);

                // 2. Setup Canvas
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                
                canvas.width = 1000;
                canvas.height = 1400;

                // --- 🔴 KUNCI PERBAIKAN: MATIKAN SMOOTHING 🔴 ---
                // Ini agar QR Code tetap tajam/kasar saat diperbesar, tidak blur.
                ctx.imageSmoothingEnabled = false;       
                ctx.webkitImageSmoothingEnabled = false; 
                ctx.mozImageSmoothingEnabled = false;

                // 3. Background Putih Mutlak
                ctx.fillStyle = "#FFFFFF";
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                // --- DESIGN LAYOUT ---
                
                // Header (Event)
                ctx.fillStyle = "#2c3e50"; // Dark Blue
                ctx.font = "bold 65px Arial"; 
                ctx.textAlign = "center";
                ctx.fillText(event, canvas.width / 2, 120);

                // Garis
                ctx.beginPath();
                ctx.moveTo(100, 160);
                ctx.lineTo(900, 160);
                ctx.strokeStyle = "#2c3e50";
                ctx.lineWidth = 8;
                ctx.stroke();

                // Data Peserta
                ctx.fillStyle = "#555555"; 
                ctx.font = "40px Arial";
                ctx.fillText("Nama Peserta:", canvas.width / 2, 250);
                
                ctx.fillStyle = "#000000"; 
                ctx.font = "bold 60px Arial";
                ctx.fillText(nama, canvas.width / 2, 320);

                ctx.fillStyle = "#555555"; 
                ctx.font = "40px Arial";
                ctx.fillText("Kode Tiket:", canvas.width / 2, 420);
                
                ctx.fillStyle = "#e74c3c"; // Merah
                ctx.font = "bold 80px Courier New"; // Font Monospace biar tegas
                ctx.fillText(kode, canvas.width / 2, 500);

                // --- GAMBAR QR CODE ---
                const imgQr = new Image();
                imgQr.crossOrigin = "Anonymous";
                imgQr.src = qrUrl;

                imgQr.onload = () => {
                    // Kotak Putih Pelindung QR (Quiet Zone)
                    // Kita gambar kotak putih di belakang QR biar kontras aman
                    ctx.fillStyle = "#FFFFFF";
                    ctx.fillRect((canvas.width - 520) / 2, 590, 520, 520);

                    // Gambar QR Code (Skala Besar)
                    // Ukuran 500x500
                    ctx.drawImage(imgQr, (canvas.width - 500) / 2, 600, 500, 500);

                    // --- FOOTER ---
                    ctx.fillStyle = "#7f8c8d";
                    ctx.font = "italic 30px Arial";
                    ctx.fillText("Tiket ini sah. Harap tunjukkan saat registrasi.", canvas.width / 2, 1200);
                    
                    ctx.fillStyle = "#000000";
                    ctx.font = "bold 25px Arial";
                    ctx.fillText("Dibuat pada: " + new Date().toLocaleDateString('id-ID'), canvas.width / 2, 1300);

                    // 4. Konversi & Copy
                    canvas.toBlob(async (blob) => {
                        try {
                            const item = new ClipboardItem({ "image/png": blob });
                            await navigator.clipboard.write([item]);
                            
                            // Buka WA setelah sukses copy
                            window.open(waLink, '_blank');
                            
                        } catch (err) {
                            console.error(err);
                            alert("Gagal copy otomatis. Browser memblokir akses clipboard.");
                            window.open(waLink, '_blank');
                        }
                    }, 'image/png'); // Tanpa kompresi (default PNG)
                };

                imgQr.onerror = () => {
                    alert("Gagal memuat QR Code. Pastikan server gambar aktif.");
                };

            } catch (err) {
                console.error(err);
                alert("Terjadi kesalahan script.");
            }
        }
    </script>
@endsection