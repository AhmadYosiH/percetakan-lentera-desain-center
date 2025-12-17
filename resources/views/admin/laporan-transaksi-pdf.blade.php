<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Lentera Desain Center</title>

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
        }

        .kop-surat td {
            border: none;
            vertical-align: middle;
        }

        .kop-surat .logo {
            width: 100px;
            text-align: center;
        }

        .kop-surat .logo img {
            width: 90px;
            height: auto;
        }

        .kop-surat .text {
            text-align: center;
        }

        .kop-surat .text h1 {
            font-size: 18px;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-surat .text p {
            margin: 3px 0;
            font-size: 12px;
        }

        /* ====== JUDUL ====== */
        h2 {
            text-align: center;
            font-size: 14px;
            margin-top: 5px;
            color: #000;
        }

        /* ====== TABEL ====== */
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
            background: #f4f4f4;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 11px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* ====== SUMMARY ====== */
        .summary {
            margin-top: 20px;
            text-align: right;
        }

        /* ====== TANDA TANGAN ====== */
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

    <h2>Laporan Transaksi</h2>
    <p><strong>Periode:</strong> {{ $from }} s.d. {{ $to }}</p>

    <!-- TABEL TRANSAKSI -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Order ID</th>
                <th>Nama</th>
                <th>Pesanan (IDs)</th>
                <th>Tanggal</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($transaksis as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->order_id_midtrans }}</td>
                    <td>{{ $t->nama_display ?? '-' }}</td>
                    <td>{{ $t->pesanan_ids }}</td>
                    <td>
                        {{ 
                            ($t->waktu_transaksi instanceof \Carbon\Carbon)
                            ? $t->waktu_transaksi->format('d/m/Y H:i')
                            : \Carbon\Carbon::parse($t->waktu_transaksi)->format('d/m/Y H:i')
                        }}
                    </td>
                    <td class="text-right">Rp{{ number_format($t->total_amount ?? 0, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="5" class="text-right"><strong>Total Pemasukkan</strong></td>
                <td class="text-right"><strong>Rp{{ number_format($pendapatan ?? 0, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <!-- FOOTER SUMMARY -->
    <div class="summary">
        <p><strong>Jumlah Transaksi:</strong> {{ count($transaksis) }}</p>
    </div>

    <!-- TANDA TANGAN -->
    <div class="signature">
        <p>Kandangan, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <p><strong>Lentera Desain Center</strong></p>
        <br><br><br>
        <p>(...........................................)</p>
    </div>

</body>
</html>
