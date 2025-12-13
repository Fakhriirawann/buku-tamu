@extends('admin.template')

@section('content')
    <style>
        .table-responsive { overflow-x: auto; min-height: 350px; }
        
        /* Style Video Selfie */
        #selfieVideo { 
            width: 100%; 
            border-radius: 10px; 
            border: 2px solid #ccc;
            background-color: #000;
            /* Default tidak dicerminkan, nanti diatur via JS */
            transform: scaleX(1); 
        }
        /* Class khusus untuk efek cermin (kamera depan) */
        .video-mirror {
            transform: scaleX(-1) !important;
        }
        #canvasSelfie { display: none; } 
    </style>

    <div class="row mb-4">
        <div class="col-md-3"><div class="card text-center shadow-sm border-primary h-100"><div class="card-body"><h5 class="text-muted">Sudah Registrasi</h5><h3 class="fw-bold text-primary" id="statRegistrasi">{{ $totalRegistrasi }}</h3></div></div></div>
        <div class="col-md-3"><div class="card text-center shadow-sm border-success h-100"><div class="card-body"><h5 class="text-muted">Hadir</h5><h3 class="fw-bold text-success" id="statHadir">{{ $totalHadir }}</h3></div></div></div>
        <div class="col-md-3"><div class="card text-center shadow-sm border-warning h-100"><div class="card-body"><h5 class="text-muted">Tamu yang Dibawa</h5><h3 class="fw-bold text-warning" id="statTamu">{{ $totalTamu }}</h3></div></div></div>
        <div class="col-md-3"><div class="card text-center shadow-sm border-secondary h-100"><div class="card-body"><h5 class="text-muted">Total Undangan</h5><h3 class="fw-bold text-dark" id="statUndangan">{{ $totalUndangan }}</h3></div></div></div>
    </div>

    <div class="white-box">
        <ul class="nav nav-tabs mb-3" id="eventTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all">Semua Event</button></li>
            @foreach ($events as $event)
                <li class="nav-item"><button class="nav-link" id="event-{{ $event->id }}-tab" data-bs-toggle="tab" data-bs-target="#event-{{ $event->id }}" data-event-id="{{ $event->id }}">{{ $event->nama }}</button></li>
            @endforeach
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="all">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="box-title">Daftar Peserta - Semua Event</h3>
                    <div class="btn-group">
                        <button class="btn btn-success btn-sm" id="btnScanQR"><i class="fas fa-qrcode"></i> Scan QR</button>
                        <button class="btn btn-info btn-sm" id="btnCariTamu"><i class="fas fa-search"></i> Cari Tamu</button>
                        <a href="{{ route('admin.peserta.export') }}" class="btn btn-warning btn-sm"><i class="fas fa-file-excel"></i> Export Excel</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="tablePeserta" class="table table-bordered table-striped w-100">
                        <thead><tr><th>No</th><th>Nama</th><th>Foto</th><th>Email</th><th>No Telepon</th><th>Event</th><th>Tanggal</th><th>Status</th><th>Jam</th><th>Aksi</th></tr></thead>
                    </table>
                </div>
            </div>

            @foreach ($events as $event)
                <div class="tab-pane fade" id="event-{{ $event->id }}">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="box-title">Daftar Peserta - {{ $event->nama }}</h3>
                        <div class="btn-group">
                            <a href="{{ route('admin.peserta.export', ['idevent' => $event->id]) }}" class="btn btn-warning btn-sm"><i class="fas fa-file-excel"></i> Export Excel</a>
                            <button class="btn btn-success btn-sm btnScanQREvent" data-event-id="{{ $event->id }}" data-selfie="{{ $event->wajib_selfie }}"> <i class="fas fa-qrcode"></i> Scan QR</button>
                            <a href="{{ route('admin.eventpesertatambah', $event->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Tamu</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped w-100 table-dynamic-event" data-url="{{ url('admin/eventpeserta/' . $event->id) }}">
                            <thead><tr><th>No</th><th>Nama</th><th>Foto</th><th>Email</th><th>No Telepon</th><th>Tanggal</th><th>Status</th><th>Jam</th><th>Aksi</th></tr></thead>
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
                    <h5 class="modal-title">Langkah 1: Scan QR Code</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <select id="scanMethod" class="form-select mb-3">
                        <option value="camera-back">Kamera Belakang</option>
                        <option value="camera-front">Kamera Depan</option>
                        <option value="scanner">USB Scanner / Manual</option>
                    </select>
                    <div id="reader" style="width:100%;"></div>
                    <div id="scannerInput" style="display:none;" class="mt-3">
                        <input type="text" id="manualScanner" class="form-control" placeholder="Klik disini & Scan...">
                        <button type="button" id="btnProcessScanner" class="btn btn-primary mt-2">Proses</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalSelfie" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Langkah 2: Verifikasi Wajah</h5>
                </div>
                <div class="modal-body text-center">
                    
                    <div class="mb-2 text-start">
                        <label class="form-label small fw-bold">Pilih Sumber Kamera:</label>
                        <select id="pilihKameraSelfie" class="form-select mb-3">
                            <option value="user">Kamera Depan (Default)</option>
                            <option value="environment">Kamera Belakang</option>
                        </select>
                    </div>

                    <div class="mb-3 position-relative">
                        <video id="selfieVideo" autoplay playsinline class="video-mirror"></video>
                        <canvas id="canvasSelfie"></canvas> 
                    </div>

                    <input type="hidden" id="hasilScanKode">

                    <button class="btn btn-primary btn-lg w-100" id="btnAmbilFoto">
                        <i class="fas fa-camera"></i> Ambil Foto & Check-In
                    </button>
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
                            <tbody id="searchResultsBody"></tbody>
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
        // --- 1. GENERATE TIKET WA ---
        async function generateTiket(btn) {
            try {
                let nama = btn.getAttribute('data-nama');
                let event = btn.getAttribute('data-event');
                let kode = btn.getAttribute('data-kode');
                let qrUrl = btn.getAttribute('data-qr');
                let waLink = btn.getAttribute('data-wa');

                alert(`Sedang memproses tiket ${nama}...\nMohon tunggu.`);

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = 1000; canvas.height = 1400;
                ctx.imageSmoothingEnabled = false;       

                ctx.fillStyle = "#FFFFFF"; ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = "#2c3e50"; ctx.font = "bold 65px Arial"; ctx.textAlign = "center";
                ctx.fillText(event, canvas.width / 2, 120);
                ctx.beginPath(); ctx.moveTo(100, 160); ctx.lineTo(900, 160);
                ctx.strokeStyle = "#2c3e50"; ctx.lineWidth = 8; ctx.stroke();
                ctx.fillStyle = "#555555"; ctx.font = "40px Arial";
                ctx.fillText("Nama Peserta:", canvas.width / 2, 250);
                ctx.fillStyle = "#000000"; ctx.font = "bold 60px Arial";
                ctx.fillText(nama, canvas.width / 2, 320);
                ctx.fillStyle = "#555555"; ctx.font = "40px Arial";
                ctx.fillText("Kode Tiket:", canvas.width / 2, 420);
                ctx.fillStyle = "#e74c3c"; ctx.font = "bold 80px Courier New";
                ctx.fillText(kode, canvas.width / 2, 500);

                const imgQr = new Image(); imgQr.crossOrigin = "Anonymous"; imgQr.src = qrUrl;
                imgQr.onload = () => {
                    ctx.fillStyle = "#FFFFFF"; ctx.fillRect((canvas.width - 520) / 2, 590, 520, 520);
                    ctx.drawImage(imgQr, (canvas.width - 500) / 2, 600, 500, 500);
                    ctx.fillStyle = "#7f8c8d"; ctx.font = "italic 30px Arial";
                    ctx.fillText("Tiket ini sah. Harap tunjukkan saat registrasi.", canvas.width / 2, 1200);
                    canvas.toBlob(async (blob) => {
                        try {
                            await navigator.clipboard.write([new ClipboardItem({ "image/png": blob })]);
                            window.open(waLink, '_blank');
                        } catch (err) {
                            alert("Browser blokir clipboard."); window.open(waLink, '_blank');
                        }
                    }, 'image/png');
                };
            } catch (err) { alert("Error render tiket."); }
        }
    </script>

    <script>
        $(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

            // --- CONFIG DATATABLES (SAMA SEPERTI SEBELUMNYA) ---
            $('#tablePeserta').DataTable({
                processing: true, serverSide: true, ajax: "{{ route('admin.peserta.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { data: 'foto', name: 'foto', orderable: false, searchable: false },
                    { data: 'email', name: 'email' },
                    { data: 'telepon', name: 'telepon' },
                    { data: 'event_nama', name: 'event_nama' },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'status', name: 'status' },
                    { data: 'jam_kedatangan', name: 'jam_kedatangan' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                ]
            });

            $('.table-dynamic-event').each(function() {
                let url = $(this).data('url');
                $(this).DataTable({
                    processing: true, serverSide: true, ajax: url,
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'nama', name: 'nama' },
                        { data: 'foto', name: 'foto', orderable: false, searchable: false },
                        { data: 'email', name: 'email' },
                        { data: 'telepon', name: 'telepon' },
                        { data: 'tanggal', name: 'tanggal' },
                        { data: 'status', name: 'status' },
                        { data: 'jam_kedatangan', name: 'jam_kedatangan' },
                        { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
                    ]
                });
            });

            // --- 3. LOGIKA SCAN QR ---
            let html5QrCode;
            let savedMethod = localStorage.getItem("scanMethod") || "camera-back";
            let currentSelfieMode = 1; 
            $("#scanMethod").val(savedMethod);

            $('#btnScanQR').on('click', async function() {
                currentSelfieMode = 1; 
                $('#modalScanQR').modal('show');
                await startScanner(savedMethod);
            });

            $(document).on('click', '.btnScanQREvent', async function() {
                currentSelfieMode = $(this).data('selfie'); 
                $('#modalScanQR').modal('show');
                await startScanner(savedMethod);
            });

            $('#scanMethod').on('change', async function() {
                savedMethod = $(this).val(); localStorage.setItem("scanMethod", savedMethod);
                await startScanner(savedMethod);
            });

            async function startScanner(method) {
                if (html5QrCode) { try { await html5QrCode.stop(); await html5QrCode.clear(); } catch(e){} }
                if (method === 'scanner') {
                    $('#reader').hide(); $('#scannerInput').show(); $('#manualScanner').focus();
                } else {
                    $('#reader').show(); $('#scannerInput').hide();
                    html5QrCode = new Html5Qrcode("reader");
                    const facingMode = (method === 'camera-front') ? "user" : "environment";
                    html5QrCode.start({ facingMode: facingMode }, { fps: 10, qrbox: { width: 250, height: 250 } },
                        (decodedText) => { handleScanSuccess(decodedText); }, (err) => {}
                    ).catch(err => {
                        if(method === 'camera-front') { alert("Kamera error."); $('#scanMethod').val('camera-back').trigger('change'); }
                    });
                }
            }

            function handleScanSuccess(kode) {
                if(html5QrCode) { html5QrCode.stop().then(() => html5QrCode.clear()).catch(()=>{}); }
                $('#modalScanQR').modal('hide');

                if (currentSelfieMode == 1 || currentSelfieMode == "1") {
                    $('#hasilScanKode').val(kode);
                    $('#modalSelfie').modal('show');
                    
                    // ✅ PANGGIL FUNGSI DETEKSI KAMERA & START
                    initSelfieCamera(); 
                } else {
                    processDirectCheckIn(kode);
                }
            }

            function processDirectCheckIn(kode) {
                let check = confirm("Kode QR Terbaca: " + kode + "\nProses Check-In?");
                if(!check) return;
                $.ajax({
                    url: "{{ route('admin.peserta.checkin.ajax') }}", type: "POST", data: { kode: kode },
                    success: function(res) { alert(res.message); location.reload(); },
                    error: function(err) { alert("Gagal Check-In."); }
                });
            }

            // --- 4. LOGIKA SELFIE KAMERA LANJUTAN (PILIH DEVICE) ---
            let selfieStream;
            
            async function initSelfieCamera() {
                // 1. List Kamera yang tersedia
                const select = document.getElementById('pilihKameraSelfie');
                
                // Jangan isi ulang jika sudah ada list device (kecuali 2 opsi default)
                if (select.options.length <= 2) {
                    try {
                        const devices = await navigator.mediaDevices.enumerateDevices();
                        const videoDevices = devices.filter(device => device.kind === 'videoinput');
                        
                        videoDevices.forEach(device => {
                            const option = document.createElement('option');
                            option.value = device.deviceId;
                            option.text = device.label || `Kamera ${select.length + 1}`;
                            select.appendChild(option);
                        });
                    } catch(err) {
                        console.log("Gagal list device: ", err);
                    }
                }

                // 2. Jalankan kamera berdasarkan pilihan saat ini
                startSelfieStream(select.value);
            }

            // Listener Ganti Kamera
            $('#pilihKameraSelfie').on('change', function() {
                startSelfieStream($(this).val());
            });

            async function startSelfieStream(modeOrDeviceId) {
                const video = document.getElementById('selfieVideo');
                
                // Stop stream lama
                if (selfieStream) {
                    selfieStream.getTracks().forEach(track => track.stop());
                }

                let constraints = {};
                
                // Cek apakah user memilih mode (user/environment) atau Device ID spesifik
                if (modeOrDeviceId === 'user' || modeOrDeviceId === 'environment') {
                    constraints = { video: { facingMode: modeOrDeviceId } };
                } else {
                    constraints = { video: { deviceId: { exact: modeOrDeviceId } } };
                }

                // Efek Cermin hanya untuk kamera depan ('user')
                if (modeOrDeviceId === 'user') {
                    video.classList.add('video-mirror');
                } else {
                    video.classList.remove('video-mirror');
                }

                try {
                    selfieStream = await navigator.mediaDevices.getUserMedia(constraints);
                    video.srcObject = selfieStream;
                } catch (err) {
                    alert("Gagal mengakses kamera: " + err.message);
                }
            }

            $('#btnAmbilFoto').click(function() {
                const video = document.getElementById('selfieVideo');
                const canvas = document.getElementById('canvasSelfie');
                const kode = $('#hasilScanKode').val();

                canvas.width = video.videoWidth; canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');

                // Jika efek cermin aktif, kita harus balik gambarnya di canvas juga
                if (video.classList.contains('video-mirror')) {
                    ctx.translate(canvas.width, 0);
                    ctx.scale(-1, 1);
                }

                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const imageBase64 = canvas.toDataURL('image/png');

                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

                $.ajax({
                    url: "{{ route('admin.peserta.verifikasi') }}", type: "POST", data: { kode: kode, image: imageBase64 },
                    success: function(res) {
                        if(res.status === 'success') { alert(res.message); location.reload(); } 
                        else { alert(res.message); location.reload(); }
                    },
                    error: function(err) { alert("Gagal proses selfie."); location.reload(); }
                });
            });

            $('#modalSelfie').on('hidden.bs.modal', function () {
                if (selfieStream) { selfieStream.getTracks().forEach(track => track.stop()); }
            });

            // Handle Input Manual
            $('#manualScanner').on('keypress', function(e) { if(e.which === 13) handleScanSuccess($(this).val()); });
            $('#btnProcessScanner').click(function() { handleScanSuccess($('#manualScanner').val()); });
            $('#modalScanQR').on('hidden.bs.modal', async function () {
                if(html5QrCode) { try { await html5QrCode.stop(); await html5QrCode.clear(); } catch(e){} }
            });

            // LAINNYA
            $('#btnCariTamu').click(function() { $('#modalCariTamu').modal('show'); });
            let timeoutSearch;
            $('#searchTamuInput').on('keyup', function() {
                clearTimeout(timeoutSearch);
                let keyword = $(this).val();
                if(keyword.length < 2) { $('#searchResultsBody').html('<tr><td colspan="5" class="text-center">Ketik min 2 huruf...</td></tr>'); return; }
                timeoutSearch = setTimeout(function() {
                    $.get("{{ route('admin.peserta.search') }}", { keyword: keyword }, function(res) {
                        let rows = '';
                        if(res.data.length > 0) {
                            res.data.forEach(item => {
                                let statusBadge = item.status === 'Hadir' ? 'bg-success' : 'bg-warning';
                                rows += `<tr><td>${item.nama}</td><td>${item.email}</td><td>${item.event_nama}</td><td><span class="badge ${statusBadge}">${item.status}</span></td><td><a href="/admin/pesertadetail/${item.id}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>`;
                            });
                        } else { rows = '<tr><td colspan="5" class="text-center text-danger">Tidak ditemukan.</td></tr>'; }
                        $('#searchResultsBody').html(rows);
                    });
                }, 500);
            });

            $(document).on('click', '.btnHapus', function() {
                if (confirm('Hapus peserta?')) {
                    const id = $(this).data('id');
                    $.ajax({
                        url: "{{ url('admin/peserta') }}/" + id, type: 'DELETE',
                        success: function(res) { alert(res.success); $('#tablePeserta').DataTable().ajax.reload(); },
                        error: function() { alert('Gagal.'); }
                    });
                }
            });
        });
    </script>
@endsection