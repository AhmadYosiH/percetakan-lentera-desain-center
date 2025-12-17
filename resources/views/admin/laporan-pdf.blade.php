<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan - Lentera Desain Center</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 40px;
        }

        /* ====== KOP SURAT ====== */
        .kop-surat {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .kop-surat table {
            width: 100%;
            border: none;
        }

        .kop-surat td {
            vertical-align: middle;
            border: none;
        }

        .kop-surat .logo {
            width: 100px;
            text-align: center;
        }

        .kop-surat .logo img {
            width: 90px; /* bisa ubah sesuai kebutuhan */
            height: auto;
        }

        .kop-surat .text {
            text-align: center;
        }

        .kop-surat .text h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kop-surat .text p {
            margin: 3px 0;
            font-size: 12px;
            color: #000000;
        }

        /* ====== ISI LAPORAN ====== */
        h2 {
            text-align: center;
            font-size: 14px;
            margin-top: 5px;
            color: #000000;
        }

        p {
            margin: 4px 0;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 11.5px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px 6px;
        }

        th {
            background-color: #f4f4f4;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .summary {
            margin-top: 20px;
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            text-align: right;
        }

        .signature {
            margin-top: 60px;
            text-align: right;
            font-size: 12px;
        }

    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <table>
            <tr>
                <td class="logo">
                    <img src="{{ public_path('uploads/logo-navbar.png') }}" alt="Logo Lentera Desain Center">
                </td>
                <td class="text">
                    <h1>LENTERA DESAIN CENTER</h1>
                    <p>Jl. Aluh Idut No.2, Kandangan, Kalimantan Selatan</p>
                    <p>Telepon: 085245203060 | Email: lentera.design.center@gmail.com</p>
                </td>
            </tr>
        </table>
    </div>

    <h2>Laporan Pesanan</h2>

    <p><strong>Periode:</strong> {{ $from }} s.d. {{ $to }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Layanan</th>
                <th>Tanggal Pesan</th>
                <th class="text-center">Status</th>
                <th class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->user->name ?? '-' }}</td>
                    <td>{{ $p->layanan->nama_layanan ?? '-' }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">{{ ucfirst($p->status_pesanan) }}</td>
                    <td class="text-right">Rp{{ number_format($p->harga ?? 0, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total Pesanan Selesai:</strong> {{ $total }}</p>
        <p><strong>Total Pemasukkan:</strong> Rp{{ number_format($pendapatan, 0, ',', '.') }}</p>
    </div>

    <div class="signature">
        <p>Kandangan, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <p><strong>Lentera Desain Center</strong></p>
        <br><br><br>
        <p>(...........................................)</p>
    </div>

</body>
</html>
