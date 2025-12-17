@extends('admin.layouts.app')

@section('title', 'Dashboard - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            <div class="mb-8 border-b pb-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                            Dashboard
                        </h1>
                        <p class="mt-1 text-sm text-gray-500">
                            Selamat datang kembali, <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>.<br>
                            Ini adalah ringkasan aktivitas dan data penting bulan ini.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 border rounded-lg p-4 text-center hover:shadow transition">
                    <p class="text-gray-500 mb-1">Total Pesanan (30 Hari Terakhir)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $total_pesanan }}</p>
                </div>
                <div class="bg-gray-50 border rounded-lg p-4 text-center hover:shadow transition">
                    <p class="text-gray-500 mb-1">Pendapatan Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($pendapatan_bulan_ini, 0, ',', '.') }}</p>
                </div>
                <div class="bg-gray-50 border rounded-lg p-4 text-center hover:shadow transition">
                    <p class="text-gray-500 mb-1">Pesanan Pending (30 Hari Terakhir)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pesanan_pending }}</p>
                </div>
                <div class="bg-gray-50 border rounded-lg p-4 text-center hover:shadow transition">
                    <p class="text-gray-500 mb-1">Pesanan Selesai (30 Hari Terakhir)</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pesanan_selesai }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-10">
                <div class="lg:col-span-2 bg-gray-50 border rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Pesanan Terbaru (1 Minggu Terakhir)</h2>
                    <ul class="space-y-4">
                        @forelse ($pesanan_terbaru as $pesanan)
                            <li class="border-b pb-3">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-semibold text-gray-800">#{{ $pesanan->id_pesanan }} - {{ $pesanan->user->name }} - {{ $pesanan->layanan->nama_layanan }} - {{ $pesanan->jumlah }} buah</p>
                                        <p class="text-sm text-gray-500">{{ $pesanan->created_at->format('d M Y H:i') }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($pesanan->status_pesanan == 'selesai') bg-green-100 text-green-700
                                        @elseif($pesanan->status_pesanan == 'pending') bg-yellow-100 text-yellow-700
                                        @else bg-blue-100 text-blue-700 @endif">
                                        {{ ucfirst($pesanan->status_pesanan) }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            <p class="text-gray-500">Belum ada pesanan terbaru.</p>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-gray-50 border rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Layanan Terpopuler (Bulan Ini)</h2>
                    <ul class="space-y-4">
                        @forelse ($layanan_terpopuler as $layanan)
                            <li class="border-b pb-3">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $layanan->nama_layanan }}</p>
                                        <p class="text-sm text-gray-500">ID: {{ $layanan->id_layanan }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        {{ $layanan->tersedia ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $layanan->tersedia ? 'Tersedia' : 'Tidak tersedia' }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            <p class="text-gray-500">Belum ada data layanan.</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
