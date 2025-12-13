@extends('admin.template')

@section('content')
    <div class="container-fluid mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>QR Peserta Event #{{ $eventId }}</h2>
            <button id="downloadBtn" onclick="downloadAllQrAsJpg({{ $eventId }})" class="btn btn-primary">
                Download Semua QR JPG
            </button>
        </div>

        <div id="loading" class="mb-3" style="display:none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <span class="ms-2">Mengonversi dan membuat ZIP, mohon tunggu...</span>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTables">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>QR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peserta as $p)
                                <tr>
                                    <td>{{ $p->nama }}</td>
                                    <td>
                                        <img src="{{ $p->qrcodeUrl }}" width="100" class="img-thumbnail">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <meta name="csrf-token" content="{{ csrf_token() }}">

    </div>

    <script>
        async function downloadAllQrAsJpg(eventId) {
            const pesertaList = @json($peserta);
            const downloadBtn = document.getElementById('downloadBtn');
            const loadingDiv = document.getElementById('loading');

            downloadBtn.disabled = true;
            loadingDiv.style.display = 'flex';

            const zipFiles = [];

            for (const p of pesertaList) {
                const res = await fetch(p.qrcodeUrl);
                const svgText = await res.text();

                const svgBlob = new Blob([svgText], {
                    type: 'image/svg+xml'
                });
                const url = URL.createObjectURL(svgBlob);

                const img = new Image();
                await new Promise(resolve => {
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        canvas.width = img.width;
                        canvas.height = img.height;

                        const ctx = canvas.getContext('2d');
                        ctx.fillStyle = "#FFFFFF";
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                        ctx.drawImage(img, 0, 0);

                        canvas.toBlob(blob => {
                            zipFiles.push({
                                blob: blob,
                                filename: p.nama.replace(/[^\w\- ]+/g, '').replace(/ /g,
                                    '-') + '-qr.jpg'
                            });
                            resolve();
                        }, 'image/jpeg', 1.0);
                    };
                    img.src = url;
                });
                URL.revokeObjectURL(url);
            }

            const formData = new FormData();
            zipFiles.forEach((f, i) => formData.append('files[' + i + ']', f.blob, f.filename));
            formData.append('eventId', eventId);

            try {
                const res = await fetch('{{ url('admin/event/download-qrcode') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const blob = await res.blob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'qrcode-event-' + eventId + '.zip';
                a.click();
                URL.revokeObjectURL(url);
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat membuat ZIP.');
            } finally {
                downloadBtn.disabled = false;
                loadingDiv.style.display = 'none';
            }
        }
    </script>
@endsection
