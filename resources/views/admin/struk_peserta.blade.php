<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket - {{ $nama }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        /* --- VARS & RESET --- */
        :root {
            --brand-color: #ff6f00; /* Warna Oranye Utama */
            --brand-dark: #c43e00;
        }
        body {
            /* Background Gradient Oranye seperti di desain */
            background: linear-gradient(135deg, #FF5F6D 0%, #FFC371 100%);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        /* --- CONTAINER STRUK MODERN --- */
        .receipt-card {
            background: #fff;
            width: 100%;
            max-width: 380px; /* Lebar ideal untuk tampilan mobile/struk modern */
            border-radius: 25px; /* Sudut sangat membulat */
            box-shadow: 0 15px 35px rgba(0,0,0,0.2), 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
        }

        /* --- HEADER BRANDING --- */
        .receipt-header {
            background: var(--brand-color);
            /* Background gradient opsional untuk header */
            background: linear-gradient(to right, #ff8f00, #ff6f00);
            padding: 25px 20px;
            text-align: center;
            color: white;
        }
        .brand-logo {
            /* Sesuaikan ukuran logo */
            width: 80px; 
            height: auto;
            margin-bottom: 10px;
            /* HAPUS FILTER INI AGAR WARNA ASLI MUNCUL */
            /* filter: brightness(0) invert(1); */ 
            
            /* Tambahkan background putih sedikit agar logo 'b' terlihat jelas */
            background-color: white;
            padding: 5px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .event-name {
            font-weight: 800;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }
        .event-date {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 5px;
        }

        /* --- BODY CONTENT --- */
        .receipt-body {
            padding: 30px 25px;
        }

        /* Nama Peserta Besar */
        .participant-name {
            font-size: 22px;
            font-weight: 800;
            text-align: center;
            color: var(--brand-color);
            text-transform: uppercase;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        /* Baris Detail Key-Value */
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 8px;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: #777; font-weight: 500; }
        .detail-value { font-weight: 700; color: #333; text-align: right; }
        
        /* Highlight Status */
        .status-badge {
            background: var(--brand-color);
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            text-transform: uppercase;
        }

        /* Divider Oranye Tebal */
        .thick-divider {
            height: 4px;
            background: var(--brand-color);
            margin: 20px 0;
            border-radius: 2px;
            opacity: 0.3;
        }

        /* --- QR SECTION --- */
        .qr-section {
            text-align: center;
            margin-top: 10px;
        }
        .qr-code-img {
            width: 160px;
            height: 160px;
            padding: 10px;
            border: 2px dashed var(--brand-color); /* Bingkai putus-putus oranye */
            border-radius: 15px;
        }
        .ticket-code {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-color);
            letter-spacing: 3px;
            margin-top: 15px;
            font-family: monospace;
        }

        /* --- FOOTER --- */
        .receipt-footer {
            background: #f9f9f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #eee;
        }
        .thank-you {
            font-weight: 700;
            color: var(--brand-color);
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        /* --- PRINT SETTINGS --- */
        @media print {
            body { background: none; padding: 0; align-items: flex-start; }
            .receipt-card {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                width: 100%;
            }
            /* Memastikan background warna tercetak */
            .receipt-header, .status-badge, .thick-divider {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page { margin: 0; size: auto; }
        }
    </style>
</head>
<body>

    <div class="receipt-card">
        <div class="receipt-header">
            <img src="{{ asset('img/logo.jpg') }}" alt="Logo" class="brand-logo">
            <h1 class="event-name">{{ Str::limit(Str::upper($peserta->event_nama), 30) }}</h1>
            <div class="event-date">{{ \Carbon\Carbon::parse($peserta->event_tanggal)->isoFormat('D MMMM Y') }}</div>
        </div>

        <div class="receipt-body">
            <div class="participant-name">{{ $nama }}</div>

            <div class="detail-row">
                <span class="detail-label">Kategori</span>
                <span class="detail-value">{{ $peserta->kategori }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status Kehadiran</span>
                <span class="detail-value"><span class="status-badge">HADIR</span></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Waktu Check-In</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($peserta->jam_kedatangan)->format('H:i') }} WIB</span>
            </div>
            @if($peserta->tamuyangdibawa > 0)
            <div class="detail-row">
                <span class="detail-label">Tamu Tambahan</span>
                <span class="detail-value">+{{ $peserta->tamuyangdibawa }} Orang</span>
            </div>
            @endif

            <div class="thick-divider"></div>

            <div class="qr-section">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&color=ff6f00&data={{ $peserta->kode }}" alt="QR Code" class="qr-code-img">
                <div class="ticket-code">{{ $peserta->kode }}</div>
            </div>
        </div>

        <div class="receipt-footer">
            <div class="thank-you">TERIMA KASIH</div>
            <div>Harap simpan bukti kehadiran ini.</div>
            <div style="margin-top: 10px; font-size: 10px;">Dicetak pada: {{ date('d/m/Y H:i') }}</div>
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 800);
        }
    </script>
</body>
</html>