@extends('layouts.app')

@section('title', 'Profil Saya - Lentera')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg shadow-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Profil Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 relative">
        <!-- Avatar + Info -->
        <div class="flex items-center space-x-6 border-b pb-6 mb-6">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=6366F1&color=fff&size=128"
                 alt="Avatar"
                 class="w-28 h-28 rounded-full border-4 border-indigo-500 shadow-md">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
                <p class="text-gray-500">Kelola informasi profil Anda</p>
            </div>
        </div>

        <!-- Mode Lihat -->
        <div id="view-mode">
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Informasi Profil</h3>
            <div class="space-y-3 text-gray-700">
                <p><span class="font-semibold"><i class="fa-solid fa-user mr-2"></i>Nama:</span> {{ Auth::user()->name }}</p>
                <p><span class="font-semibold"><i class="fa-solid fa-envelope mr-2"></i>Email:</span> {{ Auth::user()->email }}</p>
                <p><span class="font-semibold"><i class="fa-solid fa-address-book mr-2"></i>Kontak:</span> {{ Auth::user()->kontak }}</p>
                <p><span class="font-semibold"><i class="fa-solid fa-map-marker-alt mr-2"></i>Alamat:</span> 
                    {{ Auth::user()->alamat ?? '-' }}
                </p>
            </div>
            <div class="flex justify-end mt-6">
                <button onclick="toggleEdit()"
                    class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg shadow hover:opacity-90 transition">
                    Edit Profil
                </button>
            </div>
        </div>

        <!-- Mode Edit -->
        <div id="edit-mode" class="hidden">
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Edit Profil</h3>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" required
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-indigo-300 focus:border-indigo-500">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-indigo-300 focus:border-indigo-500">
                </div>

                <!-- Kontak -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kontak</label>
                    <input type="text" name="kontak" value="{{ Auth::user()->kontak }}" required
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-indigo-300 focus:border-indigo-500">
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-indigo-300 focus:border-indigo-500"
                        placeholder="Masukkan alamat lengkap">{{ Auth::user()->alamat }}</textarea>
                </div>

                <hr class="my-4">

                <!-- Ubah Password -->
                <div class="mt-6">
                    <h3 class="text-xl font-semibold text-gray-700 mb-1">Ubah Password</h3>
                    <span class="block text-xs text-gray-500 mb-4">
                        Tidak perlu memasukkan atau mengubah password jika Anda hanya ingin memperbarui profil.
                    </span>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password Lama</label>
                            <input type="password" name="old_password"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-red-300 focus:border-red-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password Baru</label>
                            <input type="password" name="new_password"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-red-300 focus:border-red-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-red-300 focus:border-red-500">
                        </div>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="flex justify-between mt-6">
                    <button type="button" onclick="toggleEdit()"
                        class="px-6 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg shadow hover:opacity-90 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleEdit() {
        document.getElementById("view-mode").classList.toggle("hidden");
        document.getElementById("edit-mode").classList.toggle("hidden");
    }
</script>
@endsection
