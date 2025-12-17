@extends('admin.layouts.app')

@section('title', 'Pesanan Pending - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">

            <div class="mb-6 border-b pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                        Pesanan Pending
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Menampilkan semua pesanan yang masih berstatus <span class="font-semibold text-yellow-700">pending</span> dan belum selesai diproses.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.pesanan.pending') }}" class="mt-4 sm:mt-0">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari pesanan..."
                        class="border px-4 py-2 rounded-lg w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </form>
            </div>

            <div class="mt-6 bg-gray-50 border rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-100 border-b">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Pesanan Pending</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 border-b">ID Pesanan</th>
                                <th class="px-6 py-3 border-b">Customer</th>
                                <th class="px-6 py-3 border-b">Layanan</th>
                                <th class="px-6 py-3 border-b">Tanggal</th>
                                <th class="px-6 py-3 border-b text-center">Status Pembayaran</th>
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
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $pesanan->status_pembayaran === 'sudah dibayar' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($pesanan->status_pembayaran) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($pesanan->status_pesanan === 'selesai') bg-green-100 text-green-700
                                        @elseif($pesanan->status_pesanan === 'pending') bg-yellow-100 text-yellow-700
                                        @elseif($pesanan->status_pesanan === 'dalam pengerjaan') bg-blue-100 text-blue-700
                                        @else bg-gray-100 text-gray-600 @endif">
                                        {{ ucfirst($pesanan->status_pesanan) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-800 whitespace-nowrap text-right">
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex flex-wrap justify-end items-center gap-2">
                                            @if ($pesanan->status_pembayaran === 'sudah dibayar' && $pesanan->status_pesanan !== 'selesai')
                                                <form action="{{ route('admin.pesanan.ubahStatus', $pesanan->id_pesanan) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1 rounded-md bg-yellow-500 text-white hover:bg-yellow-600 text-xs">
                                                        Update Status
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('admin.pesanan.edit', $pesanan->id_pesanan) }}"
                                                class="px-3 py-1 rounded-md bg-indigo-600 text-white hover:bg-indigo-700 text-xs">
                                                Detail / Edit
                                            </a>

                                            <form action="{{ route('admin.pesanan.destroy', $pesanan->id_pesanan) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 rounded-md bg-red-600 text-white hover:bg-red-700 text-xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                            </tr>   
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada pesanan pending.</td>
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

<div id="statusModal" 
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold text-gray-800">Konfirmasi Perubahan Status</h2>
        <p id="statusMessage" class="mt-2 text-gray-600"></p>

        <div class="mt-6 flex justify-end space-x-4">
            <button type="button" 
                    onclick="closeStatusModal()" 
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">
                Batal
            </button>

            <button id="confirmStatusBtn" 
                    type="button" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 cursor-pointer">
                Lanjutkan
            </button>
        </div>
    </div>
</div>
<script>
let selectedForm = null;

document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form[action*="ubah-status"]');

    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            selectedForm = form;

            const row = form.closest('tr');
            const idPesanan = row.querySelector('td:first-child').textContent.trim();
            const statusPesananSpan = row.querySelector('td:nth-child(6) span');
            const statusText = statusPesananSpan.textContent.trim().toLowerCase();

            let pesan = '';
            if (statusText === 'pending') {
                pesan = `Pesanan dengan kode <b>${idPesanan}</b> akan diubah menjadi <b>Dalam Pengerjaan</b>.<br><br>
                        Pesan yang dikirim ke user:<br>
                        <span class="italic text-gray-700">"Pesanan anda dengan kode pesanan ${idPesanan} sudah dalam tahap pengerjaan."</span>`;
            } else if (statusText === 'dalam pengerjaan') {
                pesan = `Pesanan dengan kode <b>${idPesanan}</b> akan diubah menjadi <b>Selesai</b>.<br><br>
                        Pesan yang dikirim ke user:<br>
                        <span class="italic text-gray-700">"Pesanan anda dengan kode pesanan ${idPesanan} sudah selesai dikerjakan."</span>`;
            } else {
                alert('Pesanan sudah selesai dan tidak dapat diubah lagi.');
                return;
            }

            document.getElementById('statusMessage').innerHTML = pesan;
            openStatusModal();
        });
    });

    document.getElementById('confirmStatusBtn').addEventListener('click', function () {
        if (selectedForm) selectedForm.submit();
        closeStatusModal();
    });
});

function openStatusModal() {
    document.getElementById('statusModal').classList.remove('hidden');
}

function closeStatusModal() {
    document.getElementById('statusModal').classList.add('hidden');
}
</script>
@endsection
