@extends('layouts.app')

@section('title', 'Kontak - Lentera Desain Center')

@section('content')
<section class="bg-gray-50 flex flex-col items-center justify-start pt-12 pb-16 px-6">
    <!-- Judul -->
    <div class="text-center max-w-2xl">
        <h1 class="text-4xl md:text-5xl font-extrabold text-indigo-700 mb-4">Hubungi Kami</h1>
        <p class="text-gray-600 text-lg leading-relaxed">
            Tim <span class="font-semibold text-indigo-600">Lentera Desain Center</span> siap membantu kebutuhan percetakan Anda. <br>
            Jangan ragu untuk menghubungi kami melalui informasi berikut.
        </p>
    </div>

    <!-- Card Kontak -->
    <div class="w-full max-w-3xl mt-10 bg-white rounded-2xl shadow-md border border-gray-100 p-10 md:p-12">
        <div class="text-center border-b border-gray-200 pb-6 mb-8">
            <h2 class="text-2xl font-semibold text-gray-800">Informasi Kontak</h2>
            <p class="text-gray-500 mt-2 text-sm">Kami senang mendengar dari Anda kapan saja</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 text-gray-700 text-base">
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">Alamat</h3>
                <p>Jl. Aluh Idut No.2, Kandangan Utara, Kec. Kandangan, Kabupaten Hulu Sungai Selatan, Kalimantan Selatan 71211</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">Email</h3>
                <a href="mailto:info@lentera.com" class="text-indigo-600 hover:underline">lentera.design.center@gmail.com</a>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">Telepon</h3>
                <a href="tel:085245203060" class="text-indigo-600 hover:underline">0852-4520-3060</a>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-1">WhatsApp</h3>
                <a href="https://wa.me/6285245203060" target="_blank" class="text-indigo-600 hover:underline">Chat Sekarang</a>
            </div>
        </div>
    </div>

    <!-- Google Map Mini -->
    <div class="w-full max-w-3xl mt-10 rounded-xl overflow-hidden shadow-md">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.733389683781!2d114.820650!3d-2.755890!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de5f3d3e5e9f3e3%3A0x5e6e3e3e3e3e3e3e!2sJl.%20Aluh%20Idut%20No.2%2C%20Kandangan%20Utara%2C%20Hulu%20Sungai%20Selatan!5e0!3m2!1sid!2sid!4v1700000000000"
            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>
@endsection
