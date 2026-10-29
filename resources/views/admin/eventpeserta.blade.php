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
        /* ... css yang sudah ada ... */

        /* --- FIX PAGINATION DATATABLES --- */
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 15px;
            text-align: right;
        }
        
        /* Tombol Pagination Standar */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-block;
            padding: 6px 12px;
            margin-left: 2px;
            border-radius: 4px;
            background: #fff;
            color: #ea580c !important; /* Warna Oranye */
            border: 1px solid #ddd;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
        }

        /* Tombol Aktif (Halaman Saat Ini) */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: linear-gradient(135deg, #ea580c, #c2410c) !important;
            color: #fff !important;
            border-color: #ea580c !important;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(234, 88, 12, 0.3);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
            background: #fff7ed !important; /* Oranye Pucat */
            color: #c2410c !important;
            border-color: #ea580c;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
            color: #aaa !important;
            background: #f9f9f9 !important;
            border-color: #eee !important;
            cursor: not-allowed;
            box-shadow: none;
        }
        .dataTables_wrapper .dataTables_info {
            padding-top: 15px;
            color: #666;
            font-size: 14px;
        }
        /* --- FIX WARNA TEKS PAGINATION --- */
    
    /* 1. Paksa warna teks tombol biasa menjadi HITAM/GELAP */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        color: white !important; 
        font-weight: bold !important;
        font-size: 14px !important; 
    }

    /* 2. Paksa warna teks tombol AKTIF (Kotak Oranye) menjadi PUTIH */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: #ffffff !important; /* Teks Putih */
        background: #ea580c !important; /* Background Oranye */
        border: 1px solid #ea580c !important;
    }

    /* 3. Pastikan tidak ada style lain yang menyembunyikan */
    .dataTables_wrapper .dataTables_paginate .paginate_button a {
        color: inherit !important;
        text-decoration: none !important;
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
<!-- scann qr + foto pisah -->
 @section('scripts')
    {{-- CSS CUSTOM --}}
    <style>
        #reader {
            width: 100%;
            min-height: 350px;
            background-color: #000;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            display: none; /* Default hidden */
        }
        #reader video {
            object-fit: cover;
            width: 100% !important;
            height: 100% !important;
            border-radius: 8px;
        }
        .scanner-active-input {
            border: 3px solid #ea580c !important; /* Warna Oranye */
            background-color: #fff7ed !important;
            font-weight: bold;
            text-align: center;
            font-size: 18px;
            padding: 15px;
        }
        /* Overlay pesan saat verifikasi wajah */
        #verif-overlay {
            position: absolute;
            top: 0; left: 0; right: 0;
            background: rgba(234, 88, 12, 0.8);
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            z-index: 10;
            display: none;
        }
    </style>

    <audio id="scanSound">
        <source src="{{ asset('sounds/beep.mp3') }}" type="audio/mpeg">
    </audio>

    {{-- Script Scanner Local --}}
    <script src="{{ asset('js/html5-qrcode.min.js') }}"></script>

    <script>
        // --- CONFIG GLOBAL ---
        var tablePeserta;
        var currentEventId = "{{ $idevent }}"; 
        
        @php
            $currentEvent = $events->where('id', $idevent)->first();
            $isWajibSelfie = $currentEvent ? $currentEvent->wajib_selfie : 0;
        @endphp
        var isWajibSelfie = {{ $isWajibSelfie }};
        var isProcessing = false;
        var audioBeep = new Audio("{{ asset('sounds/beep.mp3') }}");

        $(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // Cek Library
            if (typeof Html5Qrcode === 'undefined') {
                console.warn("Library lokal tidak ditemukan, mencoba CDN...");
                $.getScript("https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js");
            }

            // --- DATATABLE SETUP ---
            var ajaxUrl = (currentEventId != 0) ? "{{ url('admin/eventpeserta') }}/" + currentEventId : "{{ route('admin.peserta.index') }}";
            if ($.fn.DataTable.isDataTable('#tablePeserta')) { $('#tablePeserta').DataTable().destroy(); }
            
           tablePeserta = $('#tablePeserta').DataTable({
                processing: true, 
                serverSide: true, 
                retrieve: true,
                // --- TAMBAHAN PENTING DI SINI ---
                // 'l' = Length (Show entries), 'f' = Filter, 'r' = Processing, 
                // 't' = Table, 'i' = Info, 'p' = Pagination
                dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
                // --------------------------------
                ajax: { url: ajaxUrl, cache: false },
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "→",
                        previous: "←"
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { 
                        data: 'foto', name: 'foto', orderable: false, searchable: false,
                        render: function(data) {
                            if(data && data.includes('img')) return data.replace('<img', '<img onerror="this.style.display=\'none\'"');
                            return '<span class="badge bg-secondary">No Foto</span>';
                        }
                    },
                    { data: 'email', name: 'email' },
                    { data: 'telepon', name: 'telepon' },
                    { data: 'event_nama', name: 'event_nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'status', name: 'status' },
                    { data: 'jam_kedatangan', name: 'jam_kedatangan', render: function(d){return d?d:'-'} },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            window.reloadStatistik = function() {
                if(currentEventId != 0){
                    $.get("{{ url('admin/event-stats') }}/" + currentEventId, function(data) {
                        $('#stat-registrasi').text(data.totalRegistrasi);
                        $('#stat-hadir').text(data.totalHadir);
                        $('#stat-tamu').text(data.totalTamu);
                        $('#stat-total').text(data.totalUndangan);
                    });
                } else { location.reload(); }
            }

            $(document).on('click', '.btnHapus', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var nama = $(this).data('nama') || 'Peserta ini';
                if (confirm('Yakin ingin menghapus ' + nama + '?')) {
                    $.ajax({
                        url: "{{ url('admin/peserta') }}/" + id, type: 'DELETE',
                        success: function() { tablePeserta.ajax.reload(null, false); reloadStatistik(); },
                        error: function() { alert('Gagal hapus.'); }
                    });
                }
            });

            // ============================================================
            // 🧠 LOGIKA SCANNER CERDAS (SCAN DULU -> BARU FOTO)
            // ============================================================
            let html5QrCode;
            let savedMethod = localStorage.getItem("scanMethod") || "camera-back";
            $("#scanMethod").val(savedMethod);

            // --- 1. Event Buka Modal ---
            $('#btnScanQR').on('click', function() {
                $('#modalScanQR').modal('show');
                isProcessing = false;
                // Reset UI
                $('#verif-overlay').hide();
                $('.modal-title').text('Scan QR Code');
            });

            // --- 2. Saat Modal Tampil ---
            $('#modalScanQR').on('shown.bs.modal', function () {
                setTimeout(() => { startScanPhase($('#scanMethod').val()); }, 300);
            });

            // --- 3. Saat Modal Tutup ---
            $('#modalScanQR').on('hidden.bs.modal', async function () {
                stopCameraEngine();
                $('#manualScanner').val('');
                isProcessing = false;
            });

            // --- 4. Ganti Metode Scan ---
            $('#scanMethod').on('change', function() {
                let method = $(this).val();
                localStorage.setItem("scanMethod", method);
                startScanPhase(method);
            });

            // --- FUNGSI STOP KAMERA ---
            async function stopCameraEngine() {
                if (html5QrCode) {
                    try { await html5QrCode.stop(); html5QrCode.clear(); } catch (e) {}
                }
            }

            // ============================================================
            // 🚀 FASE 1: SCANNING (IDENTIFIKASI QR)
            // ============================================================
            async function startScanPhase(method) {
                await stopCameraEngine(); // Reset dulu

                if (method === 'scanner') {
                    // --- MODE USB: KAMERA MATI ---
                    $('#reader').hide();
                    $('#scannerInput').show();
                    $('#manualScanner').val('').addClass('scanner-active-input').focus();
                    console.log("Mode USB: Kamera Dimatikan. Menunggu Input...");
                } else {
                    // --- MODE KAMERA: KAMERA NYALA BUAT SCAN ---
                    $('#scannerInput').hide();
                    $('#reader').show();
                    startCameraEngine(method, 'scan');
                }
            }

            // ============================================================
            // 📸 FASE 2: VERIFIKASI WAJAH (SETELAH QR DAPAT)
            // ============================================================
            async function startVerificationPhase(kode) {
                console.log("QR Ditemukan: " + kode + ". Memulai Verifikasi Wajah...");
                
                // 1. Matikan Scanner QR (Jika sebelumnya pakai kamera belakang)
                await stopCameraEngine();

                // 2. Ubah UI Modal
                $('.modal-title').text('📸 Verifikasi Wajah (Selfie)');
                $('#scannerInput').hide();
                $('#reader').show(); // Pastikan area kamera muncul
                $('#verif-overlay').text("Mohon Menghadap Kamera...").show();

                // 3. Nyalakan KAMERA DEPAN (Wajib)
                // Kita beri jeda sedikit agar user siap
                setTimeout(() => {
                    startCameraEngine('camera-front', 'verify', kode);
                }, 500);
            }

            // ============================================================
            // ⚙️ ENGINE KAMERA (Satu Fungsi untuk Semua)
            // ============================================================
            function startCameraEngine(method, mode, kodePeserta = null) {
                if (typeof Html5Qrcode === 'undefined') return;

                html5QrCode = new Html5Qrcode("reader");
                const facingMode = (method === 'camera-front') ? 'user' : 'environment';
                
                // Config berdasarkan mode
                let config = { fps: 10, qrbox: { width: 250, height: 250 } };
                
                // Callback jika QR terdeteksi (Hanya aktif di mode 'scan')
                let qrCallback = (decodedText) => {
                    if (mode === 'scan') {
                        handleQrFound(decodedText);
                    }
                };

                html5QrCode.start({ facingMode: facingMode }, config, qrCallback, () => {})
                .then(() => {
                    // Jika mode VERIFY, kita langsung ambil foto setelah kamera stabil
                    if (mode === 'verify') {
                        setTimeout(() => {
                            captureAndSend(kodePeserta);
                        }, 1500); // Tunggu 1.5 detik agar user siap
                    }
                })
                .catch((err) => {
                    console.error("Camera Error:", err);
                    alert("Gagal membuka kamera untuk verifikasi. Pastikan izin diberikan.");
                });
            }

            // --- HANDLER: SAAT QR DITEMUKAN (DARI USB / KAMERA) ---
            function handleQrFound(kode) {
                if(isProcessing) return;
                isProcessing = true;

                // Play Sound
                try { audioBeep.play().catch(e=>{}); } catch(e){}

                // LOGIC PENENTU:
                if (isWajibSelfie) {
                    // Jika Wajib Selfie -> Masuk Fase 2 (Verifikasi)
                    // Jangan kirim data dulu!
                    isProcessing = false; // Reset agar bisa proses fase berikutnya
                    startVerificationPhase(kode);
                } else {
                    // Jika TIDAK Wajib Selfie -> Langsung Kirim
                    // Stop kamera jika sedang nyala
                    stopCameraEngine().then(() => {
                        $('#modalScanQR').modal('hide');
                        sendCheckInData(kode, null);
                    });
                }
            }

            // --- HANDLER: AMBIL FOTO & KIRIM (FASE VERIFIKASI) ---
            function captureAndSend(kode) {
                try {
                    let videoElement = document.querySelector("#reader video");
                    if(videoElement) {
                        let canvas = document.createElement("canvas");
                        canvas.width = videoElement.videoWidth;
                        canvas.height = videoElement.videoHeight;
                        canvas.getContext('2d').drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                        let imageBase64 = canvas.toDataURL('image/png');

                        // Stop Kamera & Kirim
                        stopCameraEngine().then(() => {
                            $('#modalScanQR').modal('hide');
                            sendCheckInData(kode, imageBase64);
                        });
                    }
                } catch(e) {
                    alert("Gagal mengambil foto verifikasi.");
                }
            }

            // --- KIRIM DATA KE SERVER ---
            function sendCheckInData(kode, image) {
                let url = "{{ route('admin.checkin.ajax') }}";
                let data = { kode: kode };

                if (isWajibSelfie) {
                    url = "{{ route('admin.verifikasi.wajah') }}";
                    data = { kode: kode, image: image };
                }

                // Tampilkan Loading
                const Toast = Swal.mixin({
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 3000
                });
                // Jika tidak ada Swal, pakai alert biasa nanti
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: data,
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            tablePeserta.ajax.reload(null, false);
                            reloadStatistik();
                        } else {
                            alert("⚠️ " + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert("Error: " + xhr.statusText);
                    },
                    complete: function() {
                        isProcessing = false;
                    }
                });
            }

            // --- LISTENER INPUT USB ---
            $('#manualScanner').on('keydown', function(e) { 
                if (e.key === 'Enter' || e.keyCode === 13) { 
                    e.preventDefault(); 
                    let kode = $(this).val().trim();
                    if(kode) {
                        handleQrFound(kode); // Panggil Handler QR
                    }
                } 
            });
            
            // Auto Focus input USB
            $('#manualScanner').on('blur', function() {
                if($('#scanMethod').val() === 'scanner' && $('#modalScanQR').is(':visible') && !$('#reader').is(':visible')) {
                    setTimeout(() => $(this).focus(), 100);
                }
            });
        });
    </script>
    
    {{-- Script Generate Tiket (Tetap Sama) --}}
    <script>
        async function generateTiket(btn) {
           try {
                let nama = btn.getAttribute('data-nama');
                let event = btn.getAttribute('data-event');
                let kode = btn.getAttribute('data-kode');
                let qrUrl = btn.getAttribute('data-qr');
                let waLink = btn.getAttribute('data-wa');
                let logoUrl = "{{ !empty($website->logo) ? asset('img/' . $website->logo) : asset('img/logo.png') }}";
                
                const imgLogo = new Image(); imgLogo.crossOrigin = "Anonymous"; imgLogo.src = logoUrl;
                imgLogo.onload = () => { loadQrCode(imgLogo); };
                imgLogo.onerror = () => { loadQrCode(null); };

                function loadQrCode(logoImage) {
                    const imgQr = new Image(); imgQr.crossOrigin = "Anonymous"; imgQr.src = qrUrl;
                    imgQr.onload = () => { drawCanvas(logoImage, imgQr); };
                    imgQr.onerror = () => { alert("Gagal memuat QR Code."); };
                }

                function drawCanvas(logoImage, qrImage) {
                    const canvas = document.createElement('canvas'); const ctx = canvas.getContext('2d');
                    canvas.width = 1000; canvas.height = 1500;
                    ctx.fillStyle = "#FFFFFF"; ctx.fillRect(0, 0, canvas.width, canvas.height);

                    ctx.save(); ctx.translate(500, 750); ctx.rotate(-30 * Math.PI / 180);
                    ctx.font = "bold 130px Arial"; ctx.fillStyle = "rgba(0, 0, 0, 0.04)"; ctx.textAlign = "center";
                    ctx.fillText("E-PASS TICKET", 0, 0); ctx.restore();

                    let startY = 50;
                    if (logoImage) {
                        const logoW = 150; const logoH = 150 * (logoImage.height / logoImage.width);
                        ctx.drawImage(logoImage, (1000 - logoW) / 2, startY, logoW, logoH); startY += logoH + 40;
                    }
                    ctx.fillStyle = "#101426"; ctx.font = "bold 60px Arial"; ctx.textAlign = "center";
                    if (event.length > 25) ctx.font = "bold 50px Arial";
                    ctx.fillText(event, 500, startY + 50);

                    ctx.beginPath(); ctx.moveTo(100, startY + 90); ctx.lineTo(900, startY + 90);
                    ctx.strokeStyle = "#ea580c"; ctx.lineWidth = 6; ctx.stroke();

                    let contentY = startY + 180;
                    ctx.fillStyle = "#555"; ctx.font = "40px Arial"; ctx.fillText("Nama Peserta:", 500, contentY);
                    ctx.fillStyle = "#000"; ctx.font = "bold 60px Arial"; ctx.fillText(nama, 500, contentY + 70);
                    
                    contentY += 160;
                    ctx.fillStyle = "#555"; ctx.font = "40px Arial"; ctx.fillText("Kode Tiket:", 500, contentY);
                    ctx.fillStyle = "#ea580c"; ctx.font = "bold 80px Courier New"; ctx.fillText(kode, 500, contentY + 80);

                    let qrY = contentY + 150;
                    ctx.fillStyle = "#FFF"; ctx.fillRect(240, qrY - 10, 520, 520);
                    ctx.drawImage(qrImage, 250, qrY, 500, 500);

                    let footerY = 1400;
                    ctx.fillStyle = "#7f8c8d"; ctx.font = "italic 30px Arial";
                    ctx.fillText("Tiket ini sah. Tunjukkan QR Code saat registrasi.", 500, footerY);

                    canvas.toBlob(async (blob) => {
                        try {
                            await navigator.clipboard.write([new ClipboardItem({ "image/png": blob })]);
                            alert("✅ TIKET DISALIN! Paste di WA.");
                            window.open(waLink, '_blank');
                        } catch (err) { window.open(waLink, '_blank'); }
                    }, 'image/png');
                }
           } catch(e) { alert("Error"); }
        }
    </script>
@endsection
<!-- // --- scan qr + foto bareng --- -->
<!-- @section('scripts')
    {{-- CSS CUSTOM --}}
    <style>
        #reader {
            width: 100%;
            min-height: 350px;
            background-color: #000;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }
        #reader video {
            object-fit: cover;
            width: 100% !important;
            height: 100% !important;
            border-radius: 8px;
        }
        .scanner-active-input {
            border: 3px solid #8CC63F !important;
            background-color: #f0fff4 !important;
            font-weight: bold;
            text-align: center;
        }
    </style>

    {{-- 🔥 PERBAIKAN: Memanggil Script dari Local agar tidak diblokir Edge --}}
    <script src="{{ asset('js/html5-qrcode.min.js') }}"></script>

    <script>
        // --- CEK LIBRARY LOADED ---
        if (typeof Html5Qrcode === 'undefined') {
            // Fallback jika file lokal belum didownload, coba pakai CDN lain
            console.warn("File lokal tidak ditemukan, mencoba CDN cadangan...");
            let script = document.createElement('script');
            script.src = "https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js";
            document.head.appendChild(script);
        }

        // --- CONFIG GLOBAL ---
        var tablePeserta;
        var currentEventId = "{{ $idevent }}"; 
        
        @php
            $currentEvent = $events->where('id', $idevent)->first();
            $isWajibSelfie = $currentEvent ? $currentEvent->wajib_selfie : 0;
        @endphp
        var isWajibSelfie = {{ $isWajibSelfie }};
        var isProcessing = false;

        $(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // --- DATATABLE SETUP ---
            var ajaxUrl = (currentEventId != 0) ? "{{ url('admin/eventpeserta') }}/" + currentEventId : "{{ route('admin.peserta.index') }}";
            if ($.fn.DataTable.isDataTable('#tablePeserta')) { $('#tablePeserta').DataTable().destroy(); }
            
            tablePeserta = $('#tablePeserta').DataTable({
                processing: true, serverSide: true, retrieve: true, ajax: { url: ajaxUrl, cache: false },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { 
                        data: 'foto', name: 'foto', orderable: false, searchable: false,
                        render: function(data) {
                            if(data && data.includes('img')) {
                                return data.replace('<img', '<img onerror="this.style.display=\'none\'"');
                            }
                            return '<span class="badge bg-secondary">No Foto</span>';
                        }
                    },
                    { data: 'email', name: 'email' },
                    { data: 'telepon', name: 'telepon' },
                    { data: 'event_nama', name: 'event_nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'status', name: 'status' },
                    { data: 'jam_kedatangan', name: 'jam_kedatangan', render: function(d){return d?d:'-'} },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            window.reloadStatistik = function() {
                if(currentEventId != 0){
                    $.get("{{ url('admin/event-stats') }}/" + currentEventId, function(data) {
                        $('#stat-registrasi').text(data.totalRegistrasi);
                        $('#stat-hadir').text(data.totalHadir);
                        $('#stat-tamu').text(data.totalTamu);
                        $('#stat-total').text(data.totalUndangan);
                    });
                } else { location.reload(); }
            }

            $(document).on('click', '.btnHapus', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var nama = $(this).data('nama') || 'Peserta ini';
                if (confirm('Yakin ingin menghapus ' + nama + '?')) {
                    $.ajax({
                        url: "{{ url('admin/peserta') }}/" + id, type: 'DELETE',
                        success: function() { tablePeserta.ajax.reload(null, false); reloadStatistik(); },
                        error: function() { alert('Gagal hapus.'); }
                    });
                }
            });

            // ============================================================
            // 📷 LOGIKA SCANNER & KAMERA (WAJIB FOTO) 📷
            // ============================================================
            let html5QrCode;
            let savedMethod = localStorage.getItem("scanMethod") || "camera-back";
            $("#scanMethod").val(savedMethod);

            $('#btnScanQR').on('click', function() {
                $('#modalScanQR').modal('show');
                isProcessing = false;
            });

            $('#modalScanQR').on('shown.bs.modal', function () {
                // Beri jeda sedikit agar library siap
                setTimeout(() => {
                    initScanner($('#scanMethod').val());
                }, 300);
            });

            $('#modalScanQR').on('hidden.bs.modal', async function () {
                if (html5QrCode) { try { await html5QrCode.stop(); html5QrCode.clear(); } catch (e) {} }
                $('#manualScanner').val('');
                isProcessing = false;
            });

            $('#scanMethod').on('change', function() {
                let method = $(this).val();
                localStorage.setItem("scanMethod", method);
                initScanner(method);
            });

            async function initScanner(method) {
                if (html5QrCode) { try { await html5QrCode.stop(); html5QrCode.clear(); } catch (e) {} }

                if (method === 'scanner') {
                    // MODE USB + KAMERA SELFIE
                    $('#scannerInput').show();
                    $('#manualScanner').addClass('scanner-active-input').focus();
                    $('#reader').show(); 
                    startCamera('camera-front', false); // False = hanya foto, scan QR pakai USB
                } else {
                    // MODE KAMERA FULL
                    $('#scannerInput').hide();
                    $('#reader').show();
                    startCamera(method, true); // True = Scan QR via kamera
                }
            }

            function startCamera(method, isScanningQrEnabled) {
                // Validasi Library Loaded
                if (typeof Html5Qrcode === 'undefined') {
                    alert("Library Scanner belum termuat. Pastikan file 'public/js/html5-qrcode.min.js' sudah ada.");
                    return;
                }

                html5QrCode = new Html5Qrcode("reader");
                const facingMode = (method === 'camera-front' || method === 'scanner') ? 'user' : 'environment';

                html5QrCode.start(
                    { facingMode: facingMode }, 
                    { fps: 10, qrbox: { width: 250, height: 250 } },
                    (decodedText) => {
                        // SUKSES SCAN KAMERA
                        if(!isScanningQrEnabled) return;
                        handleSuccessScan(decodedText);
                    },
                    (errorMessage) => { }
                ).catch((err) => {
                    console.error("Camera Error:", err);
                    // Jangan alert terus menerus, cukup console log
                });
            }

            function handleSuccessScan(kode) {
                if(isProcessing) return;
                isProcessing = true;

                try { document.getElementById("scanSound").play().catch(e => {}); } catch(e){}

                // Capture Foto
                let imageBase64 = capturePhoto();

                // Stop & Kirim
                html5QrCode.stop().then(() => {
                    $('#modalScanQR').modal('hide');
                    sendCheckInData(kode, imageBase64);
                }).catch(() => {
                    $('#modalScanQR').modal('hide');
                    sendCheckInData(kode, imageBase64);
                });
            }

            function capturePhoto() {
                try {
                    let videoElement = document.querySelector("#reader video");
                    if(videoElement) {
                        let canvas = document.createElement("canvas");
                        canvas.width = videoElement.videoWidth;
                        canvas.height = videoElement.videoHeight;
                        canvas.getContext('2d').drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                        return canvas.toDataURL('image/png');
                    }
                } catch(e) {}
                return null;
            }

            function sendCheckInData(kode, image) {
                let url = "{{ route('admin.checkin.ajax') }}";
                let data = { kode: kode };

                if (isWajibSelfie) {
                    if (!image) {
                        alert("⚠️ EROR: Gagal mengambil foto bukti! Kamera wajib menyala.");
                        isProcessing = false;
                        return;
                    }
                    url = "{{ route('admin.verifikasi.wajah') }}";
                    data = { kode: kode, image: image };
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    data: data,
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            tablePeserta.ajax.reload(null, false);
                            reloadStatistik();
                        } else {
                            alert("⚠️ " + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert("Error: " + xhr.statusText);
                    },
                    complete: function() {
                        isProcessing = false;
                    }
                });
            }

            // --- USB SCANNER EVENTS ---
            $('#manualScanner').on('keydown', function(e) { 
                if (e.key === 'Enter' || e.keyCode === 13) { 
                    e.preventDefault(); 
                    let kode = $(this).val().trim();
                    if(kode && !isProcessing) {
                        handleSuccessScan(kode);
                    }
                } 
            });
            
            $('#manualScanner').on('blur', function() {
                if($('#scanMethod').val() === 'scanner' && $('#modalScanQR').is(':visible')) {
                    setTimeout(() => $(this).focus(), 100);
                }
            });
        });
    </script>
    
    {{-- Script Generate Tiket (Biarkan seperti sebelumnya) --}}
    <script>
        async function generateTiket(btn) {
           try {
                let nama = btn.getAttribute('data-nama');
                let event = btn.getAttribute('data-event');
                let kode = btn.getAttribute('data-kode');
                let qrUrl = btn.getAttribute('data-qr');
                let waLink = btn.getAttribute('data-wa');
                let logoUrl = "{{ !empty($website->logo) ? asset('img/' . $website->logo) : asset('img/logo.png') }}";
                
                const imgLogo = new Image(); imgLogo.crossOrigin = "Anonymous"; imgLogo.src = logoUrl;
                imgLogo.onload = () => { loadQrCode(imgLogo); };
                imgLogo.onerror = () => { loadQrCode(null); };

                function loadQrCode(logoImage) {
                    const imgQr = new Image(); imgQr.crossOrigin = "Anonymous"; imgQr.src = qrUrl;
                    imgQr.onload = () => { drawCanvas(logoImage, imgQr); };
                    imgQr.onerror = () => { alert("Gagal memuat QR Code."); };
                }

                function drawCanvas(logoImage, qrImage) {
                    const canvas = document.createElement('canvas'); const ctx = canvas.getContext('2d');
                    canvas.width = 1000; canvas.height = 1500;
                    ctx.fillStyle = "#FFFFFF"; ctx.fillRect(0, 0, canvas.width, canvas.height);

                    ctx.save(); ctx.translate(500, 750); ctx.rotate(-30 * Math.PI / 180);
                    ctx.font = "bold 130px Arial"; ctx.fillStyle = "rgba(0, 0, 0, 0.04)"; ctx.textAlign = "center";
                    ctx.fillText("E-PASS TICKET", 0, 0); ctx.restore();

                    let startY = 50;
                    if (logoImage) {
                        const logoW = 150; const logoH = 150 * (logoImage.height / logoImage.width);
                        ctx.drawImage(logoImage, (1000 - logoW) / 2, startY, logoW, logoH); startY += logoH + 40;
                    }
                    ctx.fillStyle = "#101426"; ctx.font = "bold 60px Arial"; ctx.textAlign = "center";
                    if (event.length > 25) ctx.font = "bold 50px Arial";
                    ctx.fillText(event, 500, startY + 50);

                    ctx.beginPath(); ctx.moveTo(100, startY + 90); ctx.lineTo(900, startY + 90);
                    ctx.strokeStyle = "#8CC63F"; ctx.lineWidth = 6; ctx.stroke();

                    let contentY = startY + 180;
                    ctx.fillStyle = "#555"; ctx.font = "40px Arial"; ctx.fillText("Nama Peserta:", 500, contentY);
                    ctx.fillStyle = "#000"; ctx.font = "bold 60px Arial"; ctx.fillText(nama, 500, contentY + 70);
                    
                    contentY += 160;
                    ctx.fillStyle = "#555"; ctx.font = "40px Arial"; ctx.fillText("Kode Tiket:", 500, contentY);
                    ctx.fillStyle = "#e74c3c"; ctx.font = "bold 80px Courier New"; ctx.fillText(kode, 500, contentY + 80);

                    let qrY = contentY + 150;
                    ctx.fillStyle = "#FFF"; ctx.fillRect(240, qrY - 10, 520, 520);
                    ctx.drawImage(qrImage, 250, qrY, 500, 500);

                    let footerY = 1400;
                    ctx.fillStyle = "#7f8c8d"; ctx.font = "italic 30px Arial";
                    ctx.fillText("Tiket ini sah. Tunjukkan QR Code saat registrasi.", 500, footerY);

                    canvas.toBlob(async (blob) => {
                        try {
                            await navigator.clipboard.write([new ClipboardItem({ "image/png": blob })]);
                            alert("✅ TIKET DISALIN! Paste di WA.");
                            window.open(waLink, '_blank');
                        } catch (err) { window.open(waLink, '_blank'); }
                    }, 'image/png');
                }
           } catch(e) { alert("Error"); }
        }
    </script>
@endsection -->