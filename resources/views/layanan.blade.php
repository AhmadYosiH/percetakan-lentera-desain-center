@extends('layouts.app')

@section('title', 'Layanan - L.D.C')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Judul -->
    <h2 class="text-3xl font-extrabold text-gray-800 text-center mb-12">
        Layanan Kami
    </h2>

    <!-- Grid Layanan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        
        <!-- Card Layanan -->
        @foreach ($layanans as $layanan)
        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition duration-300">
            <div class="h-48 w-full bg-gray-100 flex items-center justify-center">
                @if($layanan->gambar)
                    <img src="{{ asset('uploads/layanan/' . $layanan->gambar) }}" 
                        alt="{{ $layanan->nama_layanan }}" 
                        class="object-cover h-full w-full">
                @endif
            </div>
            <div class="p-5 flex flex-col items-center">
                <h3 class="text-lg font-semibold text-gray-800">{{ $layanan->nama_layanan }}</h3>
                
                @if($layanan->harga_terendah)
                    <p class="text-sm text-gray-600 mt-1">
                        Mulai dari <span class="font-semibold text-gray-800">
                            Rp{{ number_format($layanan->harga_terendah, 0, ',', '.') }}
                        </span>
                    </p>
                @endif
                <!-- Tombol Detail -->
                <button 
                    onclick="openModal('{{ $layanan->id_layanan }}')" 
                    class="mt-3 inline-block px-4 py-2 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                    Detail
                </button>

                @if($layanan->tersedia)
                    @auth
                    <a href="{{ route('pesanan.create', ['id' => $layanan->id_layanan]) }}"
                        class="mt-2 inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
                        Pesan Sekarang
                    </a>
                    @else
                    <a href="{{ route('login') }}"
                        class="mt-2 inline-block px-4 py-2 bg-gray-200 text-gray-700 rounded-lg shadow hover:bg-gray-300 transition">
                        Login untuk Pesan
                    </a>
                    @endauth
                @else
                    <button disabled
                            class="mt-2 inline-block px-4 py-2 bg-gray-400 text-white rounded-lg shadow cursor-not-allowed">
                        Tidak Tersedia
                    </button>
                @endif
            </div>
        </div>

        <!-- Modal Deskripsi -->
        <div id="modal-{{ $layanan->id_layanan }}" 
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
                <!-- Tombol Close -->
                <button onclick="closeModal('{{ $layanan->id_layanan }}')" 
                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl font-bold leading-none">
                    &times;
                </button>

                <h3 class="text-2xl font-semibold text-gray-800 mb-4 text-center">{{ $layanan->nama_layanan }}</h3>

                <!-- Render Markdown / Linebreaks -->
                <div class="text-gray-600 text-sm leading-relaxed prose max-w-none mb-6">
                    {!! Str::markdown($layanan->deskripsi ?? '') !!}
                </div>

                <div class="flex justify-end">
                    <button onclick="closeModal('{{ $layanan->id_layanan }}')" 
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>

<!-- Script Modal -->
<script>
function openModal(id) {
    const modal = document.getElementById('modal-' + id);
    modal.classList.remove('hidden');
    modal.classList.add('animate-fadeIn');
}

function closeModal(id) {
    const modal = document.getElementById('modal-' + id);
    modal.classList.add('hidden');
    modal.classList.remove('animate-fadeIn');
}
</script>

<!-- Animasi opsional (fade-in lembut) -->
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.98); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
  animation: fadeIn 0.25s ease-out;
}
</style>
@endsection
