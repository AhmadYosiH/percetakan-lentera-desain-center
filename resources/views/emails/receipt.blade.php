<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk Pembayaran - Lentera Design Center</title>
  <style>
    /* Untuk Gmail mobile & web yang mendukung style di head */
    @media only screen and (max-width: 600px) {
      .container {
        width: 100% !important;
        padding: 15px !important;
      }
      .content {
        padding: 15px !important;
      }
      table {
        font-size: 13px !important;
      }
      .btn {
        display: block !important;
        width: 100% !important;
      }
      h2 {
        font-size: 20px !important;
      }
    }
  </style>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: 'Segoe UI', Arial, sans-serif;">
  <div class="container" style="max-width:650px; margin:auto; background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 3px 10px rgba(0,0,0,0.08);">

    <!-- Header -->
    <div style="background-color:#2563eb; color:#ffffff; text-align:center; padding:25px 20px;">
      <h2 style="margin:0;">Pembayaran Berhasil 🎉</h2>
      <p style="margin:5px 0 0; font-size:14px;">Terima kasih telah bertransaksi di Lentera Design Center</p>
    </div>

    <!-- Body -->
    <div class="content" style="padding:25px;">
      <p>Halo <strong>{{ $user->name }}</strong>,</p>
      <p>Pembayaran Anda telah kami terima dengan rincian sebagai berikut:</p>

      <h3 style="color:#2563eb; border-bottom:2px solid #e5e7eb; padding-bottom:5px;">Detail Pesanan</h3>

      <!-- Pengiriman -->
      <div style="margin-top:10px; padding:12px; background:#fbfcfe; border:1px solid #eef2ff; border-radius:6px;">
        <p style="margin:0 0 6px; font-weight:600;">Pengiriman ke alamat:</p>
        <p style="margin:0; color:#374151; font-size:14px;">
          {{ $user->alamat ?? 'Alamat belum diisi. Silakan lengkapi di profil Anda.' }}
        </p>
      </div>

      <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse; margin-top:15px; font-size:14px; width:100%;">
        <thead>
          <tr style="background-color:#f9fafb; border-bottom:1px solid #e5e7eb;">
            <th align="left">Layanan</th>
            <th align="center">Jumlah</th>
            <th align="right">Harga Satuan</th>
            <th align="right">Total Harga</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pesanans as $p)
          <tr style="border-bottom:1px solid #f1f5f9;">
            <td>{{ $p->layanan->nama_layanan ?? 'Layanan' }}</td>
            <td align="center">{{ $p->jumlah ?? 1 }}</td>
            <td align="right">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
            <td align="right">Rp {{ number_format(($p->harga * ($p->jumlah ?? 1)), 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <!-- Total -->
      <div style="margin-top:25px; text-align:right;">
        <p style="font-size:14px; margin:5px 0;">Subtotal: <strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong></p>
        <p style="font-size:16px; margin-top:10px; background:#f1f5f9; display:inline-block; padding:8px 15px; border-radius:6px;">
          <strong>Total Pembayaran: Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>
        </p>
      </div>

      <!-- Info Transaksi -->
      <div style="margin-top:20px; border-top:1px solid #e5e7eb; padding-top:10px;">
        <p style="font-size:13px; color:#6b7280;">ID Transaksi: <strong>{{ $orderId }}</strong></p>
        <p style="font-size:13px; color:#6b7280;">Tanggal Transaksi: <strong>{{ now()->format('d M Y H:i') }}</strong></p>
      </div>

      <!-- Tombol -->
      <div style="margin-top:30px; text-align:center;">
        <a href="{{ url('/history') }}" class="btn"
           style="background-color:#2563eb; color:#ffffff; text-decoration:none; padding:12px 20px; border-radius:6px; font-weight:600; display:inline-block;">
           Lihat Riwayat Pesanan
        </a>
        <p style="margin-top:20px; color:#6b7280; font-size:13px;">
          Terima kasih telah mempercayakan layanan kami 🙏<br>
          <strong>Lentera Design Center</strong>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
