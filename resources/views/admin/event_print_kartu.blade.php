<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .kartu-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2mm;
            /* jarak antar kartu */
        }

        .kartu {
            width: 57mm;
            /* lebar kartu */
            height: 30mm;
            /* tinggi kartu */
            border: 1px solid #000;
            box-sizing: border-box;
            padding: 2mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-size: 10px;
            page-break-inside: avoid;
        }

        .kartu .header {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .kartu .info {
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            margin-bottom: 2px;
        }

        .qr-img {
            width: 25mm;
            /* sesuaikan QR */
            height: 25mm;
            margin: 0 auto;
        }

        @media print {
            body {
                margin: 0;
            }

            .kartu-container {
                gap: 1mm;
            }

            .kartu {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="kartu-container">
        @foreach ($pesertas as $peserta)
            <div class="kartu">
                <div class="header">{{ $peserta->nama }}</div>
                <div class="info">
                    <span>{{ $peserta->kategori }}</span>
                    <span>Status: {{ $peserta->status }}</span>
                </div>
                <div class="info">
                    <span>Jam: {{ $peserta->jam_kedatangan ?? '-' }}</span>
                    <span>Kode: {{ $peserta->kode }}</span>
                </div>
                {{-- <img src="{{ $peserta->qrcodeUrl }}" class="qr-img"> --}}
            </div>
        @endforeach
    </div>

    <script>
        window.onload = function() {
            window.print();
            setTimeout(() => {
                window.close();
            }, 200);
        }
    </script>
</body>

</html>
