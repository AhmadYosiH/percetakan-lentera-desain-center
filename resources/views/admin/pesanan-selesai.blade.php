@extends('admin.layouts.app')

@section('title', 'Pesanan Selesai - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            <div class="mb-6 border-b pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                        Pesanan Selesai
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Menampilkan semua pesanan yang telah selesai dikerjakan dan ditandai sebagai selesai.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.pesanan.selesai') }}" class="mt-4 sm:mt-0">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari pesanan..."
                        class="border px-4 py-2 rounded-lg w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </form>
            </div>

            <div class="mt-6 bg-gray-50 border rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-100 border-b">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Pesanan Selesai</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 border-b">ID Pesanan</th>
                                <th class="px-6 py-3 border-b">Customer</th>
                                <th class="px-6 py-3 border-b">Layanan</th>
                                <th class="px-6 py-3 border-b">Tanggal</th>
                                <th class="px-6 py-3 border-b text-center">Status Pesanan</th>
                                <th class="px-6 py-3 border-b">Total Harga</th>
                                <th class="px-6 py-3 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pesanans as $pesanan)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $pesanan->id_pesanan }}</td>
                                <td class="px-6 py-4">{{ $pesanan->user->name ?? 'Anonymous' }}</td>
                                <td class="px-6 py-4">{{ $pesanan->layanan->nama_layanan ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $pesanan->created_at ? $pesanan->created_at->format('d/m/Y') : '-' }}</td>

                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        {{ ucfirst($pesanan->status_pesanan) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-800">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>

                                <td class="px-6 py-4 text-center flex justify-center gap-2">
                                    <a href="{{ route('admin.pesanan.edit', $pesanan->id_pesanan) }}"
                                        class="px-3 py-1 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-xs">
                                        Detail
                                    </a>

                                    <form action="{{ route('admin.pesanan.destroy', $pesanan->id_pesanan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 rounded-lg bg-red-600 text-white hover:bg-red-700 text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada pesanan selesai.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t">
                    {{ $pesanans->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
