@extends('layouts.app')

@section('title', 'Bayar di Tempat - Semua Pesanan')

@section('content')
<div class="container mx-auto py-10 text-center">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Bayar di Tempat</h2>

    {{-- Alert --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Pesanan --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-8 max-w-4xl mx-auto">
        <h3 class="text-lg font-semibold mb-4 text-left">Pesanan Belum Dibayar</h3>
        @if ($pesanans->isEmpty())
            <p class="text-gray-500">Tidak ada pesanan yang belum dibayar.</p>
        @else
            <table class="w-full border-collapse border border-gray-300 text-left text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="border border-gray-300 px-3 py-2 text-center">#</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Layanan</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Jumlah</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Harga</th>
                        <th class="border border-gray-300 px-3 py-2 text-center">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanans as $index => $p)
                        <tr>
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $p->layanan->nama_layanan ?? '-' }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $p->jumlah }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-right">Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-right font-semibold">Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right mt-4 font-semibold text-lg">
                Total Semua Pesanan: 
                <span class="text-blue-600">Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
            </div>
        @endif
    </div>

    {{-- Form Pembayaran --}}
    @if (!$pesanans->isEmpty())
        <form action="{{ route('admin.bayar_di_tempat.proses') }}" method="POST" 
            class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg p-8 border border-gray-100 space-y-6">
            @csrf

            {{-- Judul Form --}}
            <div class="text-center mb-2">
                <h3 class="text-xl font-semibold text-gray-800">Form Pembayaran di Tempat</h3>
                <p class="text-gray-500 text-sm mt-1">Isi data pembayaran dan pastikan nominal sudah benar</p>
            </div>

            {{-- Input Nama Pembayar --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nama Pembayar
                </label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan nama pembayar" required>
            </div>

            {{-- Input Jumlah Uang Dibayar --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Jumlah Uang Dibayar
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-500">Rp</span>
                    <input type="text" id="jumlah_uang" name="jumlah_uang"
                        class="w-full border border-gray-300 rounded-lg pl-8 pr-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        placeholder="" required>
                </div>
            </div>

            {{-- Total Harga --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Total Harga Semua Pesanan
                </label>
                <input type="text" id="total_harga" 
                    class="w-full border border-gray-200 rounded-lg bg-gray-100 px-3 py-2 font-medium text-gray-700" 
                    readonly 
                    value="Rp{{ number_format($totalHarga, 0, ',', '.') }}">
            </div>

            {{-- Kembalian --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Kembalian
                </label>
                <input type="text" id="kembalian" 
                    class="w-full border border-gray-200 rounded-lg bg-gray-100 px-3 py-2 font-medium text-gray-700"
                    readonly 
                    placeholder="Rp-">
            </div>

            {{-- Tombol Aksi --}}
            <div class="space-y-3 pt-2">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 
                        text-white py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                    Proses Pembayaran Semua Pesanan
                </button>

                <a href="{{ route('user.keranjang') }}"
                class="block w-full text-center py-3 rounded-xl font-semibold border border-gray-300 text-gray-700 hover:bg-gray-100 transition-all duration-200">
                    Kembali ke Keranjang
                </a>
            </div>
        </form>
    @endif
</div>

<script>
const totalHarga = {{ $totalHarga }};
const inputUang = document.getElementById('jumlah_uang');
const inputKembalian = document.getElementById('kembalian');

// Fungsi ubah string seperti "158.900" atau "158900" jadi angka
function parseRupiah(value) {
    if (!value) return 0;
    return parseInt(value.replace(/\./g, '').replace(/[^0-9]/g, '')) || 0;
}

// Format angka hasil kembalian ke bentuk ribuan
function formatRupiah(angka) {
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Event saat input berubah
inputUang.addEventListener('input', () => {
    const dibayar = parseRupiah(inputUang.value);
    const kembalian = dibayar - totalHarga;

    inputKembalian.value = kembalian >= 0
        ? `Rp${formatRupiah(kembalian)}`
        : 'Uang kurang';
});
</script>
@endsection
