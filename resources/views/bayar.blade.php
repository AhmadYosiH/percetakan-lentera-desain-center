@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 text-center">
    <h2 class="text-2xl font-bold mb-6">Konfirmasi Pembayaran</h2>

    {{-- Daftar Pesanan --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-8 max-w-3xl mx-auto">
        <h3 class="text-lg font-semibold mb-4 text-left">Pesanan yang Akan Dibayar</h3>
        @if ($pesanans->isEmpty())
            <p class="text-gray-500">Tidak ada pesanan yang belum dibayar.</p>
        @else
            <table class="w-full border-collapse border border-gray-300 text-left">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-3 py-2 text-center">#</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Layanan</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Jumlah</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Harga</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanans as $index => $pesanan)
                        <tr>
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $pesanan->layanan->nama_layanan ?? '-' }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $pesanan->jumlah}}</td>
                            <td class="border border-gray-300 px-3 py-2 text-right">Rp {{ number_format($pesanan->harga, 0, ',', '.') }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right mt-4 font-semibold text-lg">
                Total Pembayaran:
                <span class="text-blue-600">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
            </div>
        @endif
    </div>

    {{-- Tombol Bayar --}}
    @if (!$pesanans->isEmpty())
        <button id="pay-button"
            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
            Bayar Sekarang
        </button>
    @endif

    <div class="space-y-3 pt-2 mt-3">
        <a href="{{ route('user.keranjang') }}"
                class="px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                    Kembali ke Keranjang
                </a>
    </div>

    {{-- Midtrans Snap.js --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    <script>
        const snapToken = '{{ $snapToken }}';

        document.getElementById('pay-button')?.addEventListener('click', function () {
            if (!snapToken) {
                showNotif('error', 'Token pembayaran tidak valid.');
                return;
            }

            snap.pay(snapToken, {
                onSuccess: function(result) {
                    showNotif('success', 'Pembayaran berhasil! Tolong tunggu sampai halaman ini berpindah otomatis');

                    fetch('/midtrans/callback', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(result)
                    }).then(response => {
                        if (response.ok) {
                            setTimeout(() => {
                                window.location.href = "{{ route('user.history') }}";
                            }, 2000);
                        } else {
                            showNotif('error', 'Gagal menyimpan transaksi ke server.');
                        }
                    });
                },
                onPending: function(result) {
                    showNotif('pending', 'Pembayaran Anda sedang diproses.');
                },
                onError: function(result) {
                    showNotif('error', 'Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: function() {
                    showNotif('cancel', 'Anda menutup pembayaran sebelum menyelesaikannya.');
                }
            });
        });
    </script>
</div>
@endsection
