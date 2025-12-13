<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Struk Peserta</title>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            justify-content: center;
            /* horizontal center */
            align-items: center;
            /* vertical center */
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .struk {
            width: 58mm;
            padding: 5px;
            text-align: center;
            border: 1px solid #000;
        }

        .qr-img {
            width: 120px;
            display: block;
            margin: 5px auto;
        }

        hr {
            border: 0;
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        @media print {
            body {
                display: block;
            }

            .struk {
                border: none;
                /* hilangkan border saat print */
                margin: 0 auto;
            }
        }
    </style>
</head>

<body>
    <div class="struk">
        <strong>{{ $peserta->nama }}</strong><br>
        Kategori: {{ $peserta->kategori }}<br>
        Status: {{ $peserta->status }}<br>
        Jam Kedatangan: {{ $peserta->jam_kedatangan ?? '-' }}<br>
        Kode: {{ $peserta->kode }}
        <hr>
        <img src="{{ $peserta->qrcodeUrl }}" class="qr-img">
        <hr>
        Terima kasih telah hadir
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>
