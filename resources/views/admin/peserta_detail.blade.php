@extends('admin.template')

@section('content')
    <div class="white-box">
        <h3 class="box-title mb-3">Detail Peserta</h3>

        <div class="mb-4">
            <p><strong>Event:</strong> {{ $peserta->event_nama }}</p>
            <p><strong>Tanggal Event:</strong> {{ \Carbon\Carbon::parse($peserta->event_tanggal)->format('d M Y') }}</p>
            <p><strong>Tanggal Daftar:</strong> {{ \Carbon\Carbon::parse($peserta->tanggal)->format('d M Y') }}</p>
            <p><strong>Kategori:</strong> {{ $peserta->kategori }}</p>
            <p><strong>Status:</strong> {{ $peserta->status }}</p>
            @if ($peserta->jam_kedatangan)
                <p><strong>Jam Kedatangan:</strong> <span class="badge bg-success">{{ $peserta->jam_kedatangan }}</span></p>
            @endif
            <p><strong>Kode Unik:</strong> <span class="badge bg-primary">{{ $peserta->kode }}</span></p>

            @if ($peserta->qrcode)
                <div class="mt-3">
                    <strong>QR Code:</strong><br>
                    <img id="qrImg" src="{{ $peserta->qrcodeUrl }}" alt="QR Code" width="200" class="border p-2">
                    <br>
                    <button onclick="downloadQrAsJpg()" class="btn btn-success mt-2">Download QR JPG</button>
                </div>
            @endif
        </div>

        <hr>

        <h5>Jawaban Peserta:</h5>
        @if ($jawaban->isEmpty())
            <p class="text-muted">Belum ada jawaban.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Jawaban</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jawaban as $j)
                        <tr>
                            <td>{{ $j->label }}</td>
                            <td>{{ $j->jawaban }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>Jumlah Tamu Yang Dibawa</td>
                        <td>{{ $peserta->tamuyangdibawa }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>

    <script>
        function downloadQrAsJpg() {
            const svgUrl = document.getElementById('qrImg').src;
            const fileName = "{{ preg_replace('/[^\w\- ]+/u', '', $peserta->nama) }}-qr.jpg";

            fetch(svgUrl)
                .then(res => res.text())
                .then(svgText => {
                    const svgBlob = new Blob([svgText], {
                        type: 'image/svg+xml'
                    });
                    const url = URL.createObjectURL(svgBlob);

                    const img = new Image();
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        canvas.width = img.width;
                        canvas.height = img.height;

                        const ctx = canvas.getContext('2d');
                        ctx.fillStyle = "#FFFFFF"; // latar putih untuk JPG
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                        ctx.drawImage(img, 0, 0);

                        canvas.toBlob(blob => {
                            const a = document.createElement('a');
                            a.href = URL.createObjectURL(blob);
                            a.download = fileName;
                            a.click();
                        }, 'image/jpeg', 1.0);

                        URL.revokeObjectURL(url);
                    };
                    img.src = url;
                });
        }
    </script>
@endsection
