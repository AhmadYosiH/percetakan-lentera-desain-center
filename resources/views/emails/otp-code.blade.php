<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Email</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f6fa;
            margin: 0;
            padding: 0;
        }
        .wrapper {
            background: #ffffff;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2b6cb0;
            text-align: center;
        }
        .otp {
            font-size: 36px;
            font-weight: bold;
            color: #2b6cb0;
            text-align: center;
            letter-spacing: 4px;
            margin: 20px 0;
        }
        p {
            color: #333;
            line-height: 1.6;
        }
        .footer {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Lentera Design Center</h2>

        <p>Halo, {{ $user->name ?? $user->email }},</p>

        <p>Berikut adalah kode verifikasi email Anda:</p>

        <div class="otp">{{ $otp }}</div>

        <p>Kode ini berlaku selama <strong>10 menit</strong>. Jangan berikan kode ini kepada siapa pun.</p>

        <p>Terima kasih,<br>Lentera Design Center</p>

        <div class="footer">
            &copy; {{ date('Y') }} Lentera Design Center. Semua hak dilindungi.
        </div>
    </div>
</body>
</html>
