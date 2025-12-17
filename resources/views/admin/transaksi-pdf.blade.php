<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Struk - {{ $order_id_midtrans }}</title>
  <style>
    body { 
      font-family: 'Arial', sans-serif; 
      color: #111; 
      font-size: 12px; 
      margin: 0;
      padding: 0;
    }

    .container {
      width: 70%;
      margin: 0 auto;
    }

    .header {
      text-align: center;
      margin-bottom: 10px;
    }

    .header .logo {
      font-weight: 700;
      font-size: 20px;
      color: #f44336;
    }

    .header .sub-logo {
      font-size: 12px;
      color: #888;
      margin-top: 5px;
    }

    .section {
      margin-bottom: 10px;
    }

    .section .title {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .section .details {
      font-size: 12px;
      line-height: 1.6;
    }

    .section table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 5px;
    }

    .section th, .section td {
      padding: 6px 8px;
      border-bottom: 1px solid #ccc;
      text-align: left;
      vertical-align: top;
    }

    .section th {
      background-color: #f2f2f2;
    }

    .section td.text-right {
      text-align: right;
    }

    .total {
      font-weight: 700;
      font-size: 14px;
    }

    .footer {
      text-align: center;
      font-size: 11px;
      color: #888;
      margin-top: 20px;
    }

    .payment-status {
      text-align: center;
      font-weight: bold;
      color: green;
      font-size: 14px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="logo">Lentera Desain Center</div>
      <div class="sub-logo">Penyedia Jasa Layanan Cetak</div>
    </div>

    <div class="section">
    <div class="title">No. Order: {{ $order_id_midtrans }}</div>
    <div class="details">
        <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($waktu_transaksi ?? now())->format('d M Y H:i') }}<br>
        @php
        $isUserDisplayed = false;
        @endphp

        @foreach($per_pesanan as $p)
        @if(!$isUserDisplayed)
            <strong>Pelanggan:</strong> {{ $p['user'] ?? '-' }}<br>
            <strong>Alamat:</strong> {{ $p['alamat'] ?? '-' }}<br>
            <strong>Kontak:</strong> {{ $p['email'] ?? '-' }}<br> <!-- Tampilkan email -->
            @php
            $isUserDisplayed = true;
            @endphp
        @endif
        @endforeach
    </div>
    </div>

    <div class="section">
      <div class="title">Rincian Pesanan</div>
      <table>
        <thead>
          <tr>
            <th >Pesanan</th>
            <th class="text-center">Jumlah</th>
            <th class="text-center">Harga</th>
            <th class="text-center">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($per_pesanan as $p)
            @php $firstRow = true; @endphp
            @foreach($p['rows'] as $row)
              <tr>
                @if($firstRow)
                  <td rowspan="{{ count($p['rows']) }}">
                    @if(!empty($p['layanan']))
                      <div>{{ $p['layanan'] }}</div>
                    @endif
                  </td>
                  @php $firstRow = false; @endphp
                @endif
                <td class="text-center">{{ $row['qty'] ?? 1 }}</td>
                <td class="text-center">Rp {{ number_format($row['harga'] ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">Rp {{ number_format($row['subtotal'] ?? $row['jumlah'] ?? 0, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="section" style="margin-top: 10px;">
      <div class="text-right">
        <div class="muted">Jumlah yang dibayar:</div>
        <div class="total">Rp {{ number_format($total_amount ?? 0, 0, ',', '.') }}</div>
      </div>
    </div>

    <div class="payment-status">
      LUNAS
    </div>

    <div class="footer">
      Terima kasih telah bertransaksi di Lentera Design Center.
    </div>
  </div>
</body>
</html>
