<!DOCTYPE html>
<html>

<head>
    <title>Print QRCode</title>

    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
        }

        body {
            font-family: Arial, sans-serif;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .item {
            width: 30%;
            text-align: center;
            border: 1px solid #ddd;
            padding: 10px;
            page-break-inside: avoid;
        }

        img {
            width: 100%;
            max-width: 200px;
        }

        .name {
            margin-top: 8px;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>

<body onload="window.print()">

    <h2>Daftar QRCode Peserta</h2>

    <div class="grid">
        @foreach ($pesertas as $p)
            <div class="item">
                <img src="{{ $p['image'] }}">
                <div class="name">{{ $p['nama'] }}</div>
                <div>{{ $p['filename'] }}</div>
            </div>
        @endforeach
    </div>

</body>

</html>
