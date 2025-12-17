@extends('admin.layouts.app')

@section('title', 'Riwayat Pembayaran - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            <div class="mb-6 border-b pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                        Riwayat Pembayaran
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Lihat semua transaksi pembayaran user dan detailnya.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="mt-4 sm:mt-0">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="Cari transaksi..."
                        class="border px-4 py-2 rounded-lg w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </form>
            </div>

            <div class="mt-6 bg-gray-50 border rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-100 border-b">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Transaksi Pembayaran</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 border-b">Order ID Midtrans</th>
                                <th class="px-6 py-3 border-b">Tanggal</th>
                                <th class="px-6 py-3 border-b">Metode</th>
                                <th class="px-6 py-3 border-b text-center">Status</th>
                                <th class="px-6 py-3 border-b">Total Pembayaran</th>
                                <th class="px-6 py-3 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pembayarans as $p)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $p->order_id_midtrans }}</td>
                                <td class="px-6 py-4">{{ date('d/m/Y H:i', strtotime($p->waktu_transaksi)) }}</td>
                                <td class="px-6 py-4">{{ ucfirst($p->tipe_pembayaran) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($p->status == 'settlement') bg-green-100 text-green-700
                                        @elseif($p->status == 'pending') bg-yellow-100 text-yellow-700
                                        @else bg-red-100 text-red-700 @endif">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    Rp{{ number_format($p->total_jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.pembayaran.show', $p->order_id_midtrans) }}"
                                        class="px-3 py-1 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t">
                    {{ $pembayarans->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
