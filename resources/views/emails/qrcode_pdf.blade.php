<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket {{ $event->nama }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            text-align: center;
        }

        .card {
            border: 2px solid #000;
            border-radius: 10px;
            padding: 20px;
            width: 80%;
            margin: auto;
        }

        img {
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>{{ $event->nama }}</h2>
        <p>{!! $event->deskripsi !!}</p>
        <hr>
        <h3>Kode Tiket: {{ $kode }}</h3>
        <img src="{{ $qrcodeBase64 }}" width="200" alt="QR Code"> {{-- ✅ gunakan base64 --}}
        <hr>
        <h4>Data Pendaftaran:</h4>
        <ul style="text-align:left; display:inline-block;">
            @foreach ($dataJawaban as $label => $jawaban)
                <li><strong>{{ $label }}:</strong> {{ $jawaban }}</li>
            @endforeach
        </ul>
        <p><i>Tunjukkan tiket ini saat registrasi di lokasi acara.</i></p>
    </div>
</body>

</html>
