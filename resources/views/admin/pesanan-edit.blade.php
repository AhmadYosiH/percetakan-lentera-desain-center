@extends('admin.layouts.app')

@section('title', 'Edit Detail Pesanan - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 bg-gray-50 min-h-screen p-10">
        <div class="max-w-6xl mx-auto space-y-10">

            {{-- === HEADER === --}}
            <header class="flex items-center justify-between border-b border-gray-200 pb-5">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Detail & Edit Pesanan</h1>
                    <p class="text-gray-500 text-sm mt-1">Kelola dan perbarui data pesanan pelanggan secara cepat dan efisien</p>
                </div>
                <a href="{{ route('admin.pesanan.index') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-gray-700 to-gray-800 text-white rounded-xl hover:from-gray-800 hover:to-gray-900 transition-all shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Kembali</span>
                </a>
            </header>

            {{-- === INFORMASI PESANAN === --}}
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 text-white px-6 py-5">
                    <h2 class="text-lg font-semibold">Informasi Pesanan</h2>
                    <p class="text-xs text-indigo-100 mt-1">Detail umum dari pesanan yang sedang diproses</p>
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-8 gap-y-4 text-sm text-gray-700">
                    <div>
                        <span class="block text-gray-500 font-medium text-sm">ID Pesanan</span>
                        <div class="mt-1 text-gray-800 font-semibold">{{ $pesanan->id_pesanan }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Customer</span>
                        <div class="mt-1 text-gray-800">{{ $pesanan->user->name ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Layanan</span>
                        <div class="mt-1 text-gray-800">{{ $pesanan->layanan->nama_layanan ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Jumlah Pesanan</span>
                        <div class="mt-1 text-gray-800">{{ $pesanan->jumlah }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Harga</span>
                        <div class="mt-1 text-gray-800">Rp {{ number_format($pesanan->harga, 0, ',', '.') }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Total Harga</span>
                        <div class="mt-1 text-gray-800 font-semibold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Tanggal Pesanan</span>
                        <div class="mt-1 text-gray-800">{{ $pesanan->created_at->format('d M Y, H:i') }}</div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Status Pembayaran</span>
                        <div class="mt-1">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                @if($pesanan->status_pembayaran == 'sudah dibayar') bg-green-100 text-green-700
                                @elseif($pesanan->status_pembayaran == 'belum dibayar') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-600 @endif">
                                {{ ucfirst($pesanan->status_pembayaran) }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="block text-gray-500 font-medium text-sm">Status Pesanan</span>
                        <div class="mt-1">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                @if($pesanan->status_pesanan == 'selesai') bg-green-100 text-green-700
                                @elseif($pesanan->status_pesanan == 'pending') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-600 @endif">
                                {{ ucfirst($pesanan->status_pesanan) }}
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- === DETAIL PESANAN === --}}
            @php 
                $details = $pesanan->detail()->get();
                $isPesananSelesai = $pesanan->status_pesanan == 'selesai';
            @endphp
            @forelse ($details as $detail)
                <section class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-all overflow-hidden">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Detail Pesanan dari {{ $pesanan->user->name }}</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Diperbarui {{ $detail->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.pesanan.updateDetail', $detail->id_detail) }}" 
                          method="POST" enctype="multipart/form-data" 
                          class="px-6 py-6 space-y-8">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($detail->getAttributes() as $key => $value)
                                @if (!is_null($value) && !in_array($key, ['id_detail', 'pesanan_id', 'created_at', 'updated_at']))
                                    <div class="space-y-1">
                                        <label class="block text-sm font-medium text-gray-700">
                                            {{ ucwords(str_replace('_', ' ', $key)) }}
                                        </label>

                                        {{-- === TEXTAREA FIELD === --}}
                                        @if (in_array($key, ['keterangan', 'alamat']))
                                            <textarea name="{{ $key }}" rows="3" required
                                                      class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                                      @if($isPesananSelesai) disabled @endif>{{ $value }}</textarea>

                                        {{-- === SELECT FIELD === --}}
                                        @elseif (in_array($key, ['custom', 'pesan_antar']))
                                            <select name="{{ $key }}" required
                                                    class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                                    @if($isPesananSelesai) disabled @endif>
                                                <option value="0" {{ $value == 0 ? 'selected' : '' }}>Tidak</option>
                                                <option value="1" {{ $value == 1 ? 'selected' : '' }}>Ya</option>
                                            </select>

                                        {{-- === DEFAULT INPUT === --}}
                                        @else
                                            <input type="text" name="{{ $key }}" value="{{ $value }}" required
                                                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                                   @if($isPesananSelesai) disabled @endif>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        @if(!$isPesananSelesai)
                            <div class="flex justify-end pt-4 border-t border-gray-100">
                                <button type="button" onclick="confirmSave(this.form)"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-medium shadow-sm transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Simpan Perubahan</span>
                                </button>
                            </div>
                        @endif
                    </form>
                </section>
            @empty
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-xl text-yellow-800 text-sm">
                    Tidak ada detail pesanan untuk pesanan ini.
                </div>
            @endforelse
        </div>
    </main>
</div>

{{-- === ZOOM MODAL === --}}
<style>
#zoomModal { display: none; }
#zoomModal.active { display: flex; }
#zoomModal .overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.75);
    backdrop-filter: blur(2px);
    display: flex; align-items: center; justify-content: center;
    z-index: 50;
}
#zoomImage {
    max-width: 90vw; max-height: 90vh;
    object-fit: contain; transition: transform 0.3s ease;
    cursor: zoom-in;
}
#zoomModal .close-btn {
    position: absolute; top: 1rem; right: 1rem;
    background: rgba(255,255,255,0.85);
    border: none; border-radius: 9999px; padding: 0.5rem;
    cursor: pointer; transition: 0.2s;
}
#zoomModal .close-btn:hover { background: white; }
</style>

<div id="zoomModal">
    <div class="overlay">
        <button type="button" class="close-btn" onclick="closeZoom(event)">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img id="zoomImage" src="" alt="Preview">
    </div>
</div>

{{-- === SCRIPT === --}}
<script>
let isZoomed = false;

function openZoom(url) {
  const modal = document.getElementById('zoomModal');
  const image = document.getElementById('zoomImage');
  image.src = url;
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
  isZoomed = false;
  image.style.transform = 'scale(1)';
  image.style.cursor = 'zoom-in';
}

function closeZoom(e) {
  e?.preventDefault();
  const modal = document.getElementById('zoomModal');
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

document.addEventListener('click', function (e) {
  const modal = document.getElementById('zoomModal');
  if (!modal.classList.contains('active')) return;
  const overlay = modal.querySelector('.overlay');
  if (e.target === overlay) closeZoom(e);
});

document.addEventListener('keydown', function (e) {
  const modal = document.getElementById('zoomModal');
  if (e.key === 'Escape' && modal.classList.contains('active')) closeZoom(e);
});

document.addEventListener('DOMContentLoaded', function () {
  const image = document.getElementById('zoomImage');
  image.addEventListener('dblclick', function () {
    if (!isZoomed) {
      image.style.transform = 'scale(1.8)';
      image.style.cursor = 'zoom-out';
    } else {
      image.style.transform = 'scale(1)';
      image.style.cursor = 'zoom-in';
    }
    isZoomed = !isZoomed;
  });
});

// === FORM VALIDATION (agar required benar-benar aktif) ===
function confirmSave(form) {
    if (form.checkValidity()) {
        if (confirm('Apakah Anda yakin ingin menyimpan perubahan pada detail pesanan ini?')) {
            form.submit();
        }
    } else {
        form.reportValidity(); // tampilkan error pada field yang kosong
    }
}
</script>
@endsection
