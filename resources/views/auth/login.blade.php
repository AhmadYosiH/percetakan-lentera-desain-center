<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>
<body class="h-screen flex">
    <div class="w-1/2 bg-gray-100 hidden md:flex items-center justify-center">
        <img src="{{ asset('uploads/logo.png') }}" alt="Logo" class="max-h-[700px] object-contain drop-shadow-lg ml-24">
    </div>

    <div class="bg-gray-100 w-full md:w-1/2 flex items-center justify-center">
        <div class="max-w-md w-full p-8 bg-white rounded-xl shadow-lg">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">LOGIN</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg border border-red-400 bg-red-100 text-red-700 text-sm notification">
                <strong class="font-semibold">Kesalahan!</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 p-4 rounded-lg border border-green-400 bg-green-100 text-green-700 text-sm notification">
                <strong class="font-semibold">Berhasil!</strong> {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-4 p-4 rounded-lg border border-blue-400 bg-blue-100 text-blue-700 text-sm notification">
                {{ session('info') }}
            </div>
        @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" required 
                           class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                           value="{{ old('email') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" required 
                           class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                </div>

                <div>
                    <button type="submit" 
                            class="w-full py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Masuk
                    </button>
                </div>
            </form>

            <p class="text-center text-sm text-gray-600 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </div>
</body>
<script>
    const notifications = document.querySelectorAll('.notification');

    notifications.forEach((notif) => {
        setTimeout(() => {
            notif.style.transition = 'opacity 0.5s';
            notif.style.opacity = 0;

            setTimeout(() => notif.remove(), 500);
        }, 5000);
    });
</script>
</html>
