@extends('layouts.app')

@section('title', 'Status & Riwayat - L.D.C')

@section('content')
<div class="container mx-auto px-4 py-10">
    {{-- Navigasi Tab --}}
    <div class="flex space-x-4 mb-8">
        <a href="{{ route('user.keranjang') }}" 
           class="px-6 py-2.5 rounded-xl font-semibold border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
            Keranjang
        </a>
        <a href="{{ route('user.history') }}" 
           class="px-6 py-2.5 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-600 to-blue-500 shadow hover:shadow-md transition">
            Status Pesanan
        </a>
    </div>

    {{-- Judul --}}
    <h2 class="text-3xl font-bold mb-6 text-gray-800">📦 Status & Riwayat Pesanan</h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Pesanan Aktif --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Status Pesanan Kamu</h3>

            @forelse ($pesananAktif as $pesanan)
                <div class="flex items-center justify-between py-3 border-b">
                    <div>
                        {{-- Tambahkan ID Pesanan --}}
                        <p class="text-xs text-gray-400 mb-0.5">ID: {{ $pesanan->id_pesanan }}</p>
                        <p class="font-semibold text-gray-800">{{ $pesanan->layanan->nama_layanan }}</p>
                        <p class="text-sm text-gray-500">
                            Tanggal: {{ $pesanan->created_at->format('d M Y') }}
                            <span class="text-gray-400"> • Diperbarui: {{ $pesanan->updated_at->diffForHumans() }}</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-medium">
                            {{ ucfirst($pesanan->status_pesanan) }}
                        </span>
                        <button type="button"
                                onclick="openDetailModal({{ $pesanan->id_pesanan }})"
                                class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 transition">
                            Detail
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Tidak ada pesanan aktif saat ini.</p>
            @endforelse
        </div>

        {{-- Riwayat Pesanan --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Riwayat Pesanan</h3>

            @forelse ($riwayatPesanan as $pesanan)
                <div class="flex items-center justify-between py-3 border-b">
                    <div>
                        {{-- Tambahkan ID Pesanan --}}
                        <p class="text-xs text-gray-400 mb-0.5">ID: {{ $pesanan->id_pesanan }}</p>
                        <p class="font-semibold text-gray-800">{{ $pesanan->layanan->nama_layanan }}</p>
                        <p class="text-sm text-gray-500">
                            Tanggal: {{ $pesanan->created_at->format('d M Y') }}
                            <span class="text-gray-400"> • Diperbarui: {{ $pesanan->updated_at->diffForHumans() }}</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                            Selesai
                        </span>
                        <button type="button"
                                onclick="openDetailModal({{ $pesanan->id_pesanan }})"
                                class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 transition">
                            Detail
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Belum ada riwayat pesanan.</p>
            @endforelse
        </div>
    </div>

    {{-- Card: Riwayat Transaksi --}}
    <div class="mt-8 bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-700">📜 Riwayat Transaksi</h3>

        @if(isset($transaksiGrouped) && $transaksiGrouped->count() > 0)
            <div class="space-y-3">
                @foreach($transaksiGrouped as $tx)
                    <div class="flex items-center justify-between py-3 border rounded-lg px-4">
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">
                                ID Pesanan: {{ implode(', ', $tx->pesanan_ids ?? ['-']) }}
                            </p>

                            <p class="font-semibold text-gray-800">Order MID: {{ $tx->order_id_midtrans }}</p>

                            <p class="text-sm text-gray-500">
                                Total: <span class="font-medium">Rp {{ number_format($tx->total_amount ?? 0, 0, ',', '.') }}</span>

                                @if(!empty($tx->layanan_names))
                                    &middot; {{ implode(' • ', $tx->layanan_names) }}
                                @endif
                            </p>
                        </div>
                        <div class="text-right space-y-2">
                            <p class="text-sm text-gray-500 mb-1">
                                {{ \Carbon\Carbon::parse($tx->waktu_transaksi ?? now())->format('d M Y H:i') }}
                            </p>

                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('history.receipt', ['orderId' => $tx->order_id_midtrans]) }}" target="_blank"
                                class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 transition">
                                Lihat / Unduh
                                </a>

                                <span class="px-3 py-1 rounded-full text-sm font-medium {{ in_array($tx->status, ['settlement','sukses','success']) ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst($tx->status ?? '-') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Belum ada transaksi untuk akun ini.</p>
        @endif
    </div>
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
                    <p><span class="font-semibold text-gray-800">Harga:</span> 
                        <span class="font-medium">Rp${data.harga.toLocaleString('id-ID')}</span>
                    </p>
                    <p><span class="font-semibold text-gray-800">Total Harga:</span> 
                        <span class="font-medium">Rp${data.total_harga.toLocaleString('id-ID')}</span>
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
                html += `
                    <hr class="my-4 border-gray-200">
                    <h4 class="font-semibold text-gray-800 mb-2">Detail Tambahan:</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4">
                `;

                data.detail.forEach(item => {
                    for (const [key, value] of Object.entries(item)) {
                        const label = key.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                        let displayValue = value;

                        // === Preview Custom File ===
                        if (key === 'custom_file' && value) {
                            const imgPath = `/uploads/custom/${value}`;
                            displayValue = `
                                <div class="space-y-1">
                                    <p class="text-sm text-gray-600 font-medium mb-1">Preview Custom File:</p>
                                    <img src="${imgPath}" 
                                         alt="Custom File" 
                                         class="rounded-lg border border-gray-300 shadow-sm max-h-48 cursor-pointer transition hover:shadow-md"
                                         onclick="openImageZoom('${imgPath}')">
                                    <p class="text-sm text-gray-500 mt-1">${value}</p>
                                </div>
                            `;

                        // === Upload file (bisa banyak) ===
                        } else if (key === 'upload_file' && value) {
                            try {
                                const files = JSON.parse(value);
                                if (Array.isArray(files) && files.length > 0) {
                                    const listItems = files.map(f => {
                                        const fileName = f.split('/').pop();
                                        return `<li>
                                                    <a href="/storage/${f}" target="_blank" 
                                                       class="text-indigo-600 hover:text-indigo-800 underline text-sm">
                                                        ${fileName}
                                                    </a>
                                                </li>`;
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
                                            <li>
                                                <a href="/storage/${value}" target="_blank" 
                                                   class="text-indigo-600 hover:text-indigo-800 underline text-sm">
                                                    ${fileName}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>`;
                            }

                        // === Checkbox fields ===
                        } else if (['pesan_antar', 'custom'].includes(key)) {
                            displayValue = value == 1 ? 'Ya' : 'Tidak';

                        // === Kosong/null ===
                        } else if (value === null || value === '') {
                            displayValue = '-';
                        }

                        html += `
                            <div>
                                <p class="text-sm text-gray-500">${label}</p>
                                <p class="font-medium">${displayValue}</p>
                            </div>
                        `;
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

// === Tutup modal utama ===
function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeDetailModal();
});

// === Modal zoom gambar ===
function openImageZoom(url) {
    const zoom = document.createElement('div');
    zoom.className = 'fixed inset-0 bg-black/80 flex items-center justify-center z-50';
    zoom.innerHTML = `
        <div class="relative">
            <img src="${url}" alt="Preview" 
                 class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-lg object-contain">
            <button onclick="this.parentElement.parentElement.remove()" 
                class="absolute top-3 right-3 bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>`;
    document.body.appendChild(zoom);
}
</script>
@endsection
