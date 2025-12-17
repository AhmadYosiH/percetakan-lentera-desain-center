<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex flex-col md:flex-row">
    <div class="w-1/2 bg-gray-100 hidden md:flex items-center justify-center">
        <img src="{{ asset('uploads/logo.png') }}" alt="Logo" class="max-h-[700px] object-contain drop-shadow-lg ml-24">
    </div>

    <div class="bg-gray-100 w-full md:w-1/2 flex items-center justify-center py-12">
        <div class="max-w-md w-full p-8 bg-white rounded-xl shadow-lg">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">REGISTER</h2>

            <div id="alertBox" class="hidden mb-4 p-4 rounded-lg border text-sm"></div>

            <form id="registerForm" method="POST" action="{{ route('register.post') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" id="name" name="name" required 
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" required 
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Kontak</label>
                    <input type="text" id="kontak" name="kontak" required 
                        placeholder="Nomor HP / WhatsApp (contoh: 08xxxxxxxxxx)"
                        class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea id="alamat" name="alamat" required rows="3" placeholder="Contoh: Jl. A. Yani No.10, Kandangan" class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"></textarea>
                    <p class="mt-1 text-xs text-gray-500">Alamat ini akan digunakan sebagai tujuan pengiriman pesanan Anda.</p>
                </div>

                <!-- Baris Sandi & Konfirmasi Sandi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="password" name="password" required minlength="6"
                            class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                    </div>

                <div class="md:col-span-2">
                    <button type="submit" 
                            class="w-full py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <p class="text-center text-sm text-gray-600 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">
                    Login
                </a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const kontak = document.getElementById('kontak').value.trim();
            const alamat = document.getElementById('alamat').value.trim();
            const password = document.getElementById('password').value.trim();
            const confirmPassword = document.getElementById('password_confirmation').value.trim();
            const alertBox = document.getElementById('alertBox');

            let message = "";
            let isValid = true;

            if (name.length < 3) {
                message = "Nama harus diisi minimal 3 karakter.";
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                message = "Format email tidak valid.";
                isValid = false;
            } else if (!/^08[0-9]{8,11}$/.test(kontak)) {
                message = "Nomor kontak harus dimulai dengan 08 dan terdiri dari 10-13 digit.";
                isValid = false;
            } else if (alamat.length < 5) {
                message = "Alamat harus diisi dengan jelas (minimal 5 karakter).";
                isValid = false;
            } else if (password.length < 6) {
                message = "Kata sandi minimal 6 karakter.";
                isValid = false;
            } else if (password !== confirmPassword) {
                message = "Konfirmasi kata sandi tidak sesuai.";
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                alertBox.className = "mb-4 p-4 rounded-lg border border-red-400 bg-red-100 text-red-700";
                alertBox.innerHTML = `<strong class="font-semibold">Kesalahan!</strong> ${message}`;
                alertBox.classList.remove("hidden");
                return false;
            }

            alertBox.classList.add("hidden");
        });
    </script>
</body>
</html>
