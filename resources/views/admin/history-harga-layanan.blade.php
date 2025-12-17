@extends('admin.layouts.app')

@section('title', 'Riwayat Perubahan Harga - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            {{-- Header --}}
            <div class="mb-6 border-b pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                        Riwayat Perubahan Harga
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Lihat semua perubahan harga yang pernah terjadi pada setiap layanan dan variannya.
                    </p>
                </div>

                {{-- 🔍 Form Pencarian --}}
                <form method="GET" action="{{ route('admin.history.index') }}" class="mt-4 sm:mt-0">
                    <input type="text" 
                        name="search" 
                        value="{{ $search ?? '' }}"
                        placeholder="Cari layanan atau detail..."
                        class="border px-4 py-2 rounded-lg w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </form>
            </div>

            {{-- Tabel Riwayat --}}
            <div class="mt-6">
                <div class="bg-gray-50 border rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-100 border-b">
                        <h2 class="text-lg font-semibold text-gray-800">Daftar Riwayat Perubahan Harga</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3 border-b">#</th>
                                    <th class="px-6 py-3 border-b">Nama Layanan</th>
                                    <th class="px-6 py-3 border-b">Detail / Jenis</th>
                                    <th class="px-6 py-3 border-b text-right">Harga Lama</th>
                                    <th class="px-6 py-3 border-b text-right">Harga Baru</th>
                                    <th class="px-6 py-3 border-b">Tanggal Perubahan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($histories as $history)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4">{{ $history->layanan->nama_layanan ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $history->detail->nama_detail ?? '-' }}</td>
                                    <td class="px-6 py-4 text-right text-gray-600">
                                        Rp {{ number_format($history->harga_lama, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-semibold text-gray-800">
                                        Rp {{ number_format($history->harga_baru, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $history->updated_at->format('d M Y, H:i') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        Belum ada riwayat perubahan harga.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if(method_exists($histories, 'links'))
                    <div class="mt-4">
                        {{ $histories->appends(['search' => request('search')])->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
