@extends('admin.layouts.app')

@section('title', 'Detail Transaksi - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-2xl p-8">
            {{-- Header --}}
            <div class="flex items-center justify-between border-b pb-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Detail Transaksi</h1>
                    <p class="text-sm text-gray-500 mt-1">Informasi lengkap transaksi pembayaran pengguna</p>
                </div>
                <a href="{{ route('admin.pembayaran.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-gray-700 to-gray-800 text-white rounded-xl hover:from-gray-800 hover:to-gray-900 transition-all shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali</span>
                </a>
            </div>

            {{-- Info Ringkas --}}
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                {{-- Total Pembayaran --}}
                <div class="p-4 bg-indigo-50 rounded-xl text-center">
                    <p class="text-xs text-gray-500 uppercase">Total Pembayaran</p>
                    <p class="text-xl font-semibold text-gray-800 mt-1">
                        Rp {{ number_format($totalJumlah ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Status Transaksi --}}
                <div class="p-4 bg-green-50 rounded-xl text-center">
                    <p class="text-xs text-gray-500 uppercase">Status Transaksi</p>
                    <span class="inline-block mt-1 px-3 py-1 text-sm font-semibold rounded-full
                        @if($pembayaranUtama->status == 'settlement') bg-green-200 text-green-800
                        @elseif($pembayaranUtama->status == 'pending') bg-yellow-200 text-yellow-800
                        @else bg-red-200 text-red-800 @endif">
                        {{ ucfirst($pembayaranUtama->status) }}
                    </span>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="p-4 bg-gray-50 rounded-xl text-center">
                    <p class="text-xs text-gray-500 uppercase">Metode Pembayaran</p>
                    <p class="text-lg font-semibold text-gray-800 mt-1">
                        {{ ucfirst($pembayaranUtama->tipe_pembayaran) }}
                    </p>
                </div>
            </div>

            {{-- Detail Utama --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Informasi Transaksi --}}
                <div class="space-y-3">
                    <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-indigo-600"></i> Data Transaksi
                    </h2>

                    <div class="bg-gray-50 rounded-xl p-5 space-y-3 text-sm shadow-sm border border-gray-100">
                        <p><span class="font-semibold text-gray-700">ID Transaksi:</span> {{ $pembayaranUtama->id_transaksi }}</p>
                        <p><span class="font-semibold text-gray-700">Order ID (Midtrans):</span> {{ $pembayaranUtama->order_id_midtrans ?? '-' }}</p>
                        <p><span class="font-semibold text-gray-700">Tanggal Transaksi:</span> 
                            {{ $pembayaranUtama->waktu_transaksi ? date('d/m/Y H:i', strtotime($pembayaranUtama->waktu_transaksi)) : '-' }}
                        </p>
                        <p><span class="font-semibold text-gray-700">Dibuat Pada:</span> {{ $pembayaranUtama->created_at->format('d/m/Y H:i') }}</p>
                        <p><span class="font-semibold text-gray-700">Terakhir Diperbarui:</span> {{ $pembayaranUtama->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                {{-- Informasi Pesanan --}}
                <div class="space-y-3">
                    <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-indigo-600"></i> Data Pesanan
                    </h2>

                    @if($transaksis->isNotEmpty())
                        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 shadow-sm space-y-4">
                            {{-- Loop setiap pesanan sebagai card --}}
                            @foreach($transaksis as $trx)
                                <div class="border border-gray-200 rounded-xl bg-white shadow-sm hover:shadow-md transition p-4">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b pb-3 mb-3">
                                        <div>
                                            <p class="text-sm text-gray-500">ID Pesanan</p>
                                            <p class="text-base font-semibold text-gray-800">#{{ $trx->pesanan->id_pesanan }}</p>
                                        </div>
                                        <div class="mt-2 sm:mt-0">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                                @if($trx->pesanan->status_pesanan == 'selesai') bg-green-100 text-green-700
                                                @elseif($trx->pesanan->status_pesanan == 'pending') bg-yellow-100 text-yellow-700
                                                @else bg-blue-100 text-blue-700 @endif">
                                                {{ ucfirst($trx->pesanan->status_pesanan) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-6 text-sm">
                                        <p><span class="font-medium text-gray-600">Nama Customer:</span><br> {{ $trx->pesanan->user->name ?? '-' }}</p>
                                        <p><span class="font-medium text-gray-600">Layanan:</span><br> {{ $trx->pesanan->layanan->nama_layanan ?? '-' }}</p>
                                        <p><span class="font-medium text-gray-600">Jumlah:</span><br> {{ $trx->pesanan->jumlah ?? 1 }}</p>
                                        <p><span class="font-medium text-gray-600">Total Harga:</span><br> 
                                            <span class="font-semibold text-indigo-700">Rp{{ number_format($trx->pesanan->total_harga, 0, ',', '.') }}</span>
                                        </p>
                                    </div>
                                </div>
                            @endforeach

                            {{-- Total keseluruhan --}}
                            <div class="flex justify-between items-center pt-4 border-t">
                                <p class="text-sm font-semibold text-gray-700">Total Keseluruhan:</p>
                                <p class="text-lg font-bold text-indigo-700">
                                    Rp{{ number_format($totalJumlah, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="p-4 bg-red-50 rounded-lg text-sm text-red-600 border border-red-200">
                            Pesanan terkait tidak ditemukan.
                        </div>
                    @endif
                </div>
                <a href="{{ route('admin.transaksi.export', $pembayaranUtama->order_id_midtrans) }}" 
                    target="_blank" 
                    class="inline-flex items-center px-4 py-2 rounded-lg 
                            bg-gray-600 hover:bg-gray-700 text-white font-medium 
                            transition-all shadow-sm hover:shadow">
                        <i class="fa-solid fa-file-pdf mr-2"></i>
                        Download PDF
                </a>
            </div>

            {{-- Footer --}}
            <div class="mt-10 flex justify-end border-t pt-6">
            </div>
        </div>
    </main>
</div>
@endsection
