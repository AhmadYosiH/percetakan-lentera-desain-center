<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email</title>
    @vite('resources/css/app.css')
</head>
<body class="h-screen flex">
    <div class="w-1/2 bg-gray-100 hidden md:flex items-center justify-center">
        <img src="{{ asset('uploads/logo.png') }}" alt="Logo" class="max-h-[700px] object-contain drop-shadow-lg ml-24">
    </div>

    <div class="bg-gray-100 w-full md:w-1/2 flex items-center justify-center">
        <div class="max-w-md w-full p-8 bg-white rounded-xl shadow-lg">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">VERIFIKASI EMAIL</h2>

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

            <form id="otpForm" method="POST" action="{{ route('otp.verify') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" name="email" required 
                            class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                            value="{{ old('email', session('email')) }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode OTP</label>
                        <input type="text" id="kode_otp" name="kode_otp" required maxlength="6"
                        placeholder="Masukkan 6 digit kode" class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                </div>

                <div>
                    <button type="submit" 
                            class="w-full py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Verifikasi Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                <p>Belum menerima kode?</p>
                <form id="resendForm" action="{{ route('otp.resend') }}" method="POST" class="flex justify-center mt-2">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email', session('email')) }}">
                    <button type="submit" id="resendBtn"
                        class="text-blue-600 font-semibold hover:underline disabled:text-gray-400 disabled:cursor-not-allowed">
                        Kirim ulang
                    </button>
                </form>
            </div>
        </div>
    </div>

<script>
    document.getElementById('otpForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value.trim();
        const otp = document.getElementById('kode_otp').value.trim();

        let message = "";
        let isValid = true;

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            message = "Format email tidak valid.";
            isValid = false;
        } else if (!/^\d{6}$/.test(otp)) {
            message = "Kode OTP harus terdiri dari 6 digit angka.";
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            alert("Kesalahan: " + message);
            return false;
        }
    });

    const notifications = document.querySelectorAll('.notification');
    notifications.forEach(notif => {
        setTimeout(() => {
            notif.style.transition = 'opacity 0.5s';
            notif.style.opacity = 0;
            setTimeout(() => notif.remove(), 500);
        }, 5000);
    });

    const resendBtn = document.getElementById('resendBtn');
    const resendForm = document.getElementById('resendForm');
    const resendEmail = resendForm.querySelector('input[name="email"]');
    const emailInput = document.getElementById('email');

    if (resendForm && resendBtn) {
        resendForm.addEventListener('submit', (e) => {
            // isi otomatis email sebelum kirim
            resendEmail.value = emailInput.value.trim();

            if (!resendEmail.value) {
                e.preventDefault();
                alert("Harap isi email terlebih dahulu sebelum mengirim ulang kode.");
                return;
            }

            resendBtn.disabled = true;
            resendBtn.textContent = "Mengirim...";

            setTimeout(() => {
                resendBtn.disabled = false;
                resendBtn.textContent = "Kirim ulang";
            }, 60000);
        });
    }
</script>
</body>
</html>
