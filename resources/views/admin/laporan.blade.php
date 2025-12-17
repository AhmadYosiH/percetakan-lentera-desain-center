@extends('admin.layouts.app')

@section('title', 'Laporan - Admin')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            
            <div class="mb-6 border-b pb-4">
                <h1 class="text-3xl font-extrabold text-gray-800">Laporan Periode</h1>
                <p class="mt-1 text-sm text-gray-500">Pilih rentang tanggal untuk melihat laporan pesanan.</p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm mb-6">
                <form action="{{ route('admin.laporan.cari') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-end">
                    <div class="sm:col-span-2 grid grid-cols-2 gap-6">
                        <div>
                            <label for="from" class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                            <input 
                                type="date" 
                                name="from" 
                                id="from" 
                                value="{{ $from }}" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition"
                            >
                        </div>
                        <div>
                            <label for="to" class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                            <input 
                                type="date" 
                                name="to" 
                                id="to" 
                                value="{{ $to }}" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition"
                            >
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="inline-flex items-center justify-center bg-indigo-600 text-white font-medium px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition min-w-[160px]"
                        >
                            Tampilkan Laporan
                        </button>
                    </div>
                </form>
        </div>

            @if($pesanan && count($pesanan) > 0)
                <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden">
                    
                    <div class="px-6 py-4 bg-gray-100 border-b flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">Hasil Laporan</h2>
                        @if($from && $to)
                            <div class="flex items-center gap-3">
                                <p class="text-sm text-gray-500">
                                    Periode: <span class="font-medium text-gray-700">{{ $from }} s.d. {{ $to }}</span>
                                </p>
                                <a href="{{ route('admin.laporan.cetak', ['from' => $from, 'to' => $to]) }}"
                                    target="_blank"
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                                    <i class="fa-solid fa-print mr-1"></i> Cetak PDF
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border border-gray-200">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3 border-b">No</th>
                                    <th class="px-6 py-3 border-b">Nama Pelanggan</th>
                                    <th class="px-6 py-3 border-b">Layanan</th>
                                    <th class="px-6 py-3 border-b">Tanggal Pesan</th>
                                    <th class="px-6 py-3 border-b text-center">Status</th>
                                    <th class="px-6 py-3 border-b text-right">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($pesanan as $i => $p)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $i + 1 }}</td>
                                    <td class="px-6 py-4">{{ $p->user->name ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $p->layanan->nama_layanan ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $p->created_at->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            {{ $p->status_pesanan == 'selesai' ? 'bg-green-100 text-green-700' :
                                            ($p->status_pesanan == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                                            {{ ucfirst($p->status_pesanan) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">Rp{{ number_format($p->harga ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 text-right bg-gray-50 border-t">
                        <p class="text-sm text-gray-600">Total Pesanan Selesai: <span class="font-semibold text-gray-800">{{ $total }}</span></p>
                        <p class="text-sm text-gray-600 mt-1">Total Pemasukkan: <span class="font-semibold text-gray-800">Rp{{ number_format($pendapatan, 0, ',', '.') }}</span></p>
                    </div>
                </div>
            @elseif($from && $to)
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                    Tidak ada data pada periode <span class="font-medium">{{ $from }} s.d. {{ $to }}</span>.
                </div>
            @endif

        </div>
    </main>
</div>
@endsection
