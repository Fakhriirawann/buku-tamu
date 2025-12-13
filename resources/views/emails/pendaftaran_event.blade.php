<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Event {{ $event->nama }}</title>
</head>

<body style="font-family: Arial, sans-serif; line-height:1.6; color:#333;">
    <h2 style="color:#2c3e50;">Terima kasih telah mendaftar di <strong>{{ $event->nama }}</strong></h2>

    <p><strong>Tanggal Event:</strong> {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d F Y') }}</p>

    <p>Berikut data pendaftaran Anda:</p>
    <ul>
        @foreach ($data as $label => $value)
            <li><strong>{{ $label }}:</strong> {{ $value }}</li>
        @endforeach
    </ul>


    <p>Salam hangat,<br><strong>{{ config('app.name') }}</strong></p>
</body>

</html>
