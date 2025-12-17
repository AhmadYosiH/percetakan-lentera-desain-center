@extends('layouts.app')

@section('title', 'Keranjang - L.D.C')

@section('content')
<div class="container mx-auto px-4 py-10">
    {{-- Navigasi Tab --}}
    <div class="flex space-x-4 mb-8">
        <a href="{{ route('user.keranjang') }}" 
           class="px-6 py-2.5 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-600 to-blue-500 shadow hover:shadow-md transition-all duration-200">
            Keranjang
        </a>
        <a href="{{ route('user.history') }}" 
           class="px-6 py-2.5 rounded-xl font-semibold border border-gray-300 text-gray-700 hover:bg-gray-100 transition-all duration-200">
            Status Pesanan
        </a>
    </div>

    {{-- Judul Halaman --}}
    <h2 class="text-3xl font-bold mb-8 text-gray-800">🛒 Keranjang Kamu</h2>

    @if ($pesanans->isEmpty())
        <div class="text-center py-16 bg-gray-50 rounded-2xl shadow-inner">
            <p class="text-gray-500 text-lg">Belum ada pesanan di keranjang kamu</p>
            <a href="{{ route('layanan') }}" 
               class="inline-block mt-6 px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                Lihat Layanan
            </a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row lg:space-x-8">
            {{-- Daftar Pesanan --}}
            <div class="flex-1 bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <div class="grid grid-cols-5 font-semibold text-gray-700 border-b pb-3 mb-4">
                    <p>Produk</p>
                    <p class="text-center">Jumlah</p>
                    <p class="text-center">Harga</p>
                    <p class="text-center">Total Harga</p>
                    <p class="text-center">Aksi</p>
                </div>

                @foreach ($pesanans as $pesanan)
                    <div class="grid grid-cols-5 items-center py-4 border-b hover:bg-gray-50 rounded-lg transition">
                        {{-- Produk --}}
                        <div class="flex items-center space-x-4">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $pesanan->layanan->nama_layanan }}</p>
                            </div>
                        </div>

                        {{-- Jumlah --}}
                        <div class="text-center font-medium text-gray-800">
                            {{ $pesanan->jumlah }}
                        </div>

                        {{-- Harga per item --}}
                        <div class="text-center font-semibold">
                            Rp{{ number_format($pesanan->harga, 0, ',', '.') }}
                        </div>

                        {{-- Total harga --}}
                        <div class="text-center font-semibold">
                            Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </div>

                        {{-- Aksi --}}
                        <div class="flex justify-center gap-2">
                            <button type="button"
                                    onclick="openDetailModal({{ $pesanan->id_pesanan }})"
                                    class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 transition">
                                Detail
                            </button>
                            <form action="{{ route('user.destroy', $pesanan->id_pesanan) }}" method="POST" 
                                onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-white bg-red-500 rounded-lg shadow-sm hover:bg-red-600 active:bg-red-700 transition-all duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V4h6v3m2 0v13a2 2 0 01-2 2H8a2 2 0 01-2-2V7h12z" />
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Pembayaran --}}
            <div class="mt-8 lg:mt-0 w-full lg:w-96 bg-white rounded-2xl shadow-lg border border-gray-100 p-6 h-fit">
                <div class="flex justify-between items-center mb-4">
                    <p class="text-lg font-semibold text-gray-700">Total Harga:</p>
                    <p class="text-2xl font-bold text-blue-600">
                        Rp{{ number_format($totalHarga, 0, ',', '.') }}
                    </p>
                </div>

                <form action="{{ route('user.bayar') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="cursor-pointer w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                        BAYAR SEKARANG
                    </button>
                </form>

                @auth
                    @if (auth()->user()->role_id == 2)
                        <a href="{{ route('admin.bayar_di_tempat') }}"
                        class="block w-full mt-3 text-center bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 text-white py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                            BAYAR DI TEMPAT
                        </a>
                    @endif
                @endauth

                <p class="text-sm text-gray-500 mt-3 text-center">
                    Semua pesanan akan diproses setelah pembayaran berhasil 🧾
                </p>
            </div>
        </div>
    @endif
</div>

{{-- Modal Detail Pesanan --}}
<div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm hidden">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[80vh] overflow-y-auto p-6 relative">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Detail Pesanan</h3>
        <div id="detailContent" class="text-gray-700 space-y-3">
            <!-- Konten akan dimuat via AJAX -->
        </div>
        <button onclick="closeDetailModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-xl font-bold">
            &times;
        </button>
    </div>
</div>

<script>
function openDetailModal(id) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('detailContent');
    content.innerHTML = '<p class="text-gray-500">Memuat detail pesanan...</p>';
    modal.classList.remove('hidden');

    fetch(`/keranjang/detail/${id}`)
        .then(res => {
            if (!res.ok) throw new Error('Gagal mengambil data');
            return res.json();
        })
        .then(data => {
            let html = `
                <div class="space-y-2">
                    <p><span class="font-semibold text-gray-800">Layanan:</span> ${data.layanan}</p>
                    <p><span class="font-semibold text-gray-800">Jumlah:</span> ${data.jumlah}</p>
                    <p><span class="font-semibold text-gray-800">Harga per item:</span> 
                        <span class="font-medium">Rp${data.harga.toLocaleString('id-ID')}</span>
                    </p>
                    <p><span class="font-semibold text-gray-800">Total Harga:</span> 
                        <span class="font-semibold">Rp${data.total_harga.toLocaleString('id-ID')}</span>
                    </p>
                    <p><span class="font-semibold text-gray-800">Status Pembayaran:</span> 
                        <span class="px-2 py-0.5 rounded text-sm ${data.status_pembayaran === 'sudah dibayar' 
                            ? 'bg-green-100 text-green-700' 
                            : 'bg-yellow-100 text-yellow-700'}">
                            ${data.status_pembayaran}
                        </span>
                    </p>
                    <p><span class="font-semibold text-gray-800">Status Pesanan:</span> 
                        <span class="px-2 py-0.5 rounded text-sm ${data.status_pesanan === 'selesai' 
                            ? 'bg-green-100 text-green-700' 
                            : 'bg-yellow-100 text-yellow-700'}">
                            ${data.status_pesanan}
                        </span>
                    </p>
                </div>
            `;

            // === Detail tambahan ===
            if (data.detail && data.detail.length > 0) {
                html += `<hr class="my-4 border-gray-200">
                         <h4 class="font-semibold text-gray-800 mb-2">Detail Tambahan:</h4>
                         <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4">`;

                data.detail.forEach(item => {
                    for (const [key, value] of Object.entries(item)) {
                        const label = key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                        let displayValue = value;

                        if (key === 'upload_file' && value) {
                            // === Daftar file upload ===
                            try {
                                const files = JSON.parse(value);
                                if (Array.isArray(files) && files.length > 0) {
                                    const listItems = files.map(f => {
                                        const fileName = f.split('/').pop();
                                        return `<li><a href="/storage/${f}" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline text-sm">${fileName}</a></li>`;
                                    }).join('');
                                    displayValue = `
                                        <div>
                                            <p class="text-sm text-gray-600 font-medium mb-1">Lihat File:</p>
                                            <ul class="list-disc pl-5 space-y-0.5">
                                                ${listItems}
                                            </ul>
                                        </div>`;
                                } else {
                                    displayValue = '<span class="text-gray-500 text-sm italic">Tidak ada file yang diupload</span>';
                                }
                            } catch {
                                const fileName = value.split('/').pop();
                                displayValue = `
                                    <div>
                                        <p class="text-sm text-gray-600 font-medium mb-1">Lihat File:</p>
                                        <ul class="list-disc pl-5">
                                            <li><a href="/storage/${value}" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline text-sm">${fileName}</a></li>
                                        </ul>
                                    </div>`;
                            }

                        } else if (key === 'custom_file' && value) {
                            // === Preview untuk custom file ===
                            const imagePath = `/uploads/custom/${value}`;
                            displayValue = `
                                <div class="space-y-1">
                                    <p class="text-sm text-gray-600 font-medium mb-1">Preview:</p>
                                    <img src="${imagePath}" alt="Custom File" 
                                         class="rounded-lg border border-gray-300 shadow-sm max-h-48 cursor-pointer transition hover:shadow-md"
                                         onclick="openImageZoom('${imagePath}')">
                                    <p class="text-sm text-gray-500 mt-1">${value}</p>
                                </div>`;

                        } else if (key === 'pesan_antar') {
                            displayValue = value == 1 ? 'Ya' : 'Tidak';
                        } else if (key === 'custom') {
                            displayValue = value == 1 ? 'Ya' : 'Tidak';
                        } else if (value === null || value === '') {
                            displayValue = '-';
                        }

                        html += `
                            <div>
                                <p class="text-sm text-gray-500">${label}</p>
                                <p class="font-medium">${displayValue}</p>
                            </div>`;
                    }
                });

                html += `</div>`;
            } else {
                html += `<p class="text-sm text-gray-500 mt-2">Tidak ada detail tambahan untuk pesanan ini.</p>`;
            }

            content.innerHTML = html;
        })
        .catch(err => {
            content.innerHTML = '<p class="text-red-600">Gagal memuat detail pesanan.</p>';
            console.error(err);
        });
}

// Tutup modal detail
function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// ESC untuk tutup
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeDetailModal();
});

// === Modal zoom gambar ===
function openImageZoom(url) {
    const zoom = document.createElement('div');
    zoom.className = 'fixed inset-0 bg-black/80 flex items-center justify-center z-50';
    zoom.innerHTML = `
        <div class="relative">
            <img src="${url}" alt="Preview" class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-lg object-contain">
            <button onclick="this.parentElement.parentElement.remove()" 
                class="absolute top-3 right-3 bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>`;
    document.body.appendChild(zoom);
}
</script>
@endsection
