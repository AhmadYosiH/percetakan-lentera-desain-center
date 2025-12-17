<!-- Navbar -->
<nav class="bg-white shadow-md fixed top-0 left-0 w-full z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center">
                <img src="{{ asset('uploads/logo-navbar.png') }}" alt="Logo Lentera" class="h-10">
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-6">
                <a href="{{ route('home') }}" 
                   class="text-gray-700 hover:text-indigo-600 {{ request()->routeIs('home') ? 'font-semibold text-indigo-600' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('layanan') }}" 
                   class="text-gray-700 hover:text-indigo-600 {{ request()->routeIs('layanan') ? 'font-semibold text-indigo-600' : '' }}">
                    Layanan
                </a>
                <a href="{{ route('kontak') }}" class="text-gray-700 hover:text-indigo-600">Kontak</a>
            </div>

            <!-- Desktop User / Auth Section -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <!-- Notifikasi -->
                    <button id="notifikasiButton" type="button" class="relative p-2 text-gray-600 hover:text-indigo-600 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 
                                8.967 0 0118 9.75V9a6 6 0 10-12 0v.75a8.967 
                                8.967 0 01-2.311 6.022c1.733.64 
                                3.56 1.085 5.454 1.31m5.714 0a24.255 
                                24.255 0 01-5.714 0m5.714 0a3 
                                3 0 11-5.714 0" />
                        </svg>
                        <span id="notifBadge" class="hidden absolute top-1 right-1 bg-red-500 text-white text-xs w-3 h-3 rounded-full"></span>
                    </button>

                    <div id="notifikasiDropdown" 
                        class="hidden absolute right-25 top-14 w-80 bg-white border border-gray-200 rounded-xl shadow-xl z-[9999] overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 bg-indigo-50 border-b">
                            <h3 class="text-sm font-semibold text-indigo-700">🔔 Notifikasi Terbaru</h3>
                        </div>
                        <div id="notifikasiList" class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                            <p class="text-center text-gray-500 text-sm py-4">Memuat...</p>
                        </div>
                    </div>

                    <!-- Keranjang -->
                    <a href="{{ route('user.keranjang') }}" 
                    class="relative p-2 text-gray-600 hover:text-indigo-600 focus:outline-none cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" 
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" 
                                d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 
                                1.437m0 0L6.75 14.25h10.5l1.644-7.978a1.125 
                                1.125 0 00-1.106-1.347H5.106m0 0l-.383-1.437M6.75 
                                14.25a2.25 2.25 0 104.5 0m-4.5 0h4.5m0 
                                0a2.25 2.25 0 104.5 0m-4.5 0h4.5" />
                        </svg>
                    </a>

                    <!-- Profile -->
                    <div class="relative">
                        <button id="profileDropdownButton" class="flex items-center focus:outline-none cursor-pointer">
                            <img class="w-9 h-9 rounded-full border-2 border-indigo-600" 
                                 src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" 
                                 alt="Profile">
                        </button>

                        <div id="profileDropdownMenu" 
                             class="hidden absolute right-0 mt-2 w-48 bg-white border rounded-md shadow-lg py-1">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profil</a>
                            @if(Auth::user()->role_id == 2)
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Dashboard
                                </a>
                            @endif 
                            <button type="button" 
                                    onclick="openLogoutModal()" 
                                    class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 cursor-pointer">
                                Logout
                            </button>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Sign In
                    </a>
                @endauth
            </div>

            <!-- Mobile Buttons -->
            <div class="md:hidden flex items-center space-x-2">
                @auth
                    <!-- Profile Icon Mobile -->
                    <div class="relative">
                        <button id="profileDropdownButtonMobile" class="flex items-center focus:outline-none">
                            <img class="w-9 h-9 rounded-full border-2 border-indigo-600"
                                 src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                                 alt="Profile">
                        </button>
                        <div id="profileDropdownMenuMobile"
                             class="hidden absolute right-0 mt-2 w-48 bg-white border rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profil</a>
                            @if(Auth::user()->role_id == 2)
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Dashboard</a>
                            @endif
                            <button type="button" onclick="openLogoutModal()" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 cursor-pointer">Logout</button>
                        </div>
                    </div>
                @endauth
                <!-- Hamburger Menu -->
                <button id="mobileMenuButton" class="text-gray-700 text-2xl font-semibold">☰</button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div id="mobileMenu" class="hidden md:hidden flex flex-col space-y-2 px-4 py-4 bg-white border-t shadow-lg rounded-b-lg transition-all duration-300 mt-2">
        <a href="{{ route('home') }}" class="text-gray-700 font-medium py-2 px-3 rounded hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Beranda</a>
        <a href="{{ route('layanan') }}" class="text-gray-700 font-medium py-2 px-3 rounded hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Layanan</a>
        <a href="{{ route('kontak') }}" class="text-gray-700 font-medium py-2 px-3 rounded hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Kontak</a>
        @auth
            <a href="{{ route('user.keranjang') }}" class="text-gray-700 font-medium py-2 px-3 rounded hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Keranjang</a>
        @endauth
    </div>
</nav>

<!-- Logout Modal -->
<div id="logoutModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold text-gray-800">Konfirmasi Logout</h2>
        <p class="mt-2 text-gray-600">Apakah Anda yakin ingin keluar?</p>
        <div class="mt-6 flex justify-end space-x-4">
            <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">Batal</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 cursor-pointer">Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    // Mobile Menu Toggle
    const mobileMenuButton = document.getElementById("mobileMenuButton");
    const mobileMenu = document.getElementById("mobileMenu");
    if (mobileMenuButton) {
        mobileMenuButton.addEventListener("click", () => mobileMenu.classList.toggle("hidden"));
    }

    // Profile Dropdown Desktop
    const profileBtn = document.getElementById("profileDropdownButton");
    const profileMenu = document.getElementById("profileDropdownMenu");
    if (profileBtn) {
        profileBtn.addEventListener("click", () => profileMenu.classList.toggle("hidden"));
    }

    // Profile Dropdown Mobile
    const profileBtnMobile = document.getElementById("profileDropdownButtonMobile");
    const profileMenuMobile = document.getElementById("profileDropdownMenuMobile");
    if (profileBtnMobile) {
        profileBtnMobile.addEventListener("click", (e) => {
            e.stopPropagation();
            profileMenuMobile.classList.toggle("hidden");
        });
        document.addEventListener("click", (e) => {
            if (!profileMenuMobile.contains(e.target) && !profileBtnMobile.contains(e.target)) {
                profileMenuMobile.classList.add("hidden");
            }
        });
    }

    // Notifikasi
    const notifBadge = document.getElementById("notifBadge");
    const notifButton = document.getElementById("notifikasiButton");
    const notifDropdown = document.getElementById("notifikasiDropdown");
    const notifList = document.getElementById("notifikasiList");

    function checkNotifikasi() {
        fetch("{{ route('notifikasi.unread') }}")
            .then(res => res.json())
            .then(data => {
                if (data.unread > 0) notifBadge.classList.remove("hidden");
                else notifBadge.classList.add("hidden");
            })
            .catch(err => console.error("Error cek notifikasi:", err));
    }

    checkNotifikasi();
    setInterval(checkNotifikasi, 15000);

    if (notifButton) {
        notifButton.addEventListener("click", () => {
            notifDropdown.classList.toggle("hidden");
            if (!notifDropdown.classList.contains("hidden")) {
                notifList.innerHTML = `<p class="text-center text-gray-500 text-sm py-3">Memuat...</p>`;
                fetch("{{ route('notifikasi.data') }}")
                    .then(res => res.json())
                    .then(data => {
                        if (!Array.isArray(data) || data.length === 0) {
                            notifList.innerHTML = `<p class="text-center text-gray-500 text-sm py-3">Belum ada notifikasi.</p>`;
                        } else {
                            notifList.innerHTML = data.map(item => `
                                <div class="px-4 py-2 border-b hover:bg-gray-50">
                                    <p class="text-gray-700 text-sm">${item.isi_notifikasi}</p>
                                    <span class="text-xs text-gray-400">${item.waktu_kirim}</span>
                                </div>
                            `).join('');
                        }
                        return fetch("{{ route('notifikasi.read') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Content-Type": "application/json"
                            },
                        });
                    })
                    .then(() => notifBadge.classList.add("hidden"))
                    .catch(err => {
                        console.error("Error ambil notifikasi:", err);
                        notifList.innerHTML = `<p class="text-center text-red-500 text-sm py-3">Gagal memuat notifikasi.</p>`;
                    });
            }
        });
    }

    // Tutup dropdown jika klik di luar notifikasi
    document.addEventListener("click", (e) => {
        if (notifDropdown && !notifDropdown.contains(e.target) && notifButton && !notifButton.contains(e.target)) {
            notifDropdown.classList.add("hidden");
        }
    });
});

// Logout Modal
function openLogoutModal() { document.getElementById("logoutModal").classList.remove("hidden"); }
function closeLogoutModal() { document.getElementById("logoutModal").classList.add("hidden"); }
</script>
