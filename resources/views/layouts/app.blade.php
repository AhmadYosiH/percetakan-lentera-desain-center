<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lentera')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex flex-col min-h-screen bg-gray-50">
    @include('partials.navbar')

    <div id="notif-container"
         class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 space-y-3 w-full max-w-md"></div>

    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        function showNotif(type, message) {
            const container = document.getElementById('notif-container');
            const notif = document.createElement('div');

            let bgColor = '';
            switch (type) {
                case 'success': bgColor = 'bg-green-100 border-green-600 text-green-700'; break;
                case 'error': bgColor = 'bg-red-100 border-red-600 text-red-700'; break;
                case 'pending': bgColor = 'bg-yellow-100 border-yellow-600 text-yellow-800'; break;
                case 'cancel': bgColor = 'bg-gray-100 border-gray-600 text-gray-700'; break;
                default: bgColor = 'bg-blue-100 border-blue-600 text-blue-700';
            }

            notif.className = `border-l-4 ${bgColor} px-4 py-3 rounded shadow-md animate-fade-in`;
            notif.innerHTML = `<p class="font-bold capitalize">${type}</p><p>${message}</p>`;
            container.appendChild(notif);

            setTimeout(() => {
                notif.classList.add('opacity-0', 'transition', 'duration-500');
                setTimeout(() => notif.remove(), 500);
            }, 4000);
        }

        @if(session('success'))
            showNotif('success', "{{ session('success') }}");
        @endif
        @if(session('error'))
            showNotif('error', "{{ session('error') }}");
        @endif
        @if(session('info'))
            showNotif('pending', "{{ session('info') }}");
        @endif
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
    </style>
</body>
</html>
