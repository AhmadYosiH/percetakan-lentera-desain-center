@extends('layouts.app')

@section('title', 'Homepage - Lentera.D.C')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
      <div class="bg-gray-200 h-64 rounded-lg flex items-center justify-center overflow-hidden">
        <img src="{{ asset('uploads/hero.png') }}" alt="Hero Image" class="h-full w-full object-cover rounded-lg">
      </div>
    <div>
      <h1 class="text-3xl font-bold text-gray-800">Selamat datang di Lentera Desain Center</h1>
      <p class="mt-4 text-gray-600">
        Kami hadir untuk memenuhi kebutuhan percetakan Anda dengan layanan cepat, berkualitas, 
        dan harga bersaing. Dari cetak dokumen hingga desain kreatif, kami siap membantu mewujudkan ide Anda.
      </p>

      @auth
        <!-- Jika sudah login -->
        <a href="{{ url('/layanan') }}" 
           class="mt-6 inline-block px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
          Pesan Sekarang
        </a>
      @else
        <!-- Jika belum login -->
        <a href="{{ route('login') }}" 
           class="mt-6 inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
          Masuk Sekarang
        </a>
      @endauth
    </div>
  </div>

  <div id="services" class="mt-16">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Layanan Andalan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @forelse ($layananAndalan as $layanan)
        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition duration-300">
            <div class="h-48 w-full bg-gray-100 flex items-center justify-center overflow-hidden">
                @if($layanan->gambar)
                    <img src="{{ asset('uploads/layanan/' . $layanan->gambar) }}" 
                        alt="{{ $layanan->nama_layanan }}" 
                        class="h-full w-full object-cover">
                @endif
            </div>
            <div class="p-5 flex flex-col items-center">
                <h3 class="text-lg font-semibold text-gray-800">{{ $layanan->nama_layanan }}</h3>
            </div>
        </div>
      @empty
          <p class="text-gray-500">Belum ada layanan populer bulan ini.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
