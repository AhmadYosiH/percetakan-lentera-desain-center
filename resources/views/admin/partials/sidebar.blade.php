<aside class="w-64 bg-white shadow-md fixed inset-y-0 left-0 flex flex-col justify-between z-40">
    <div>
        <div class="h-16 flex items-center justify-center border-b bg-indigo-50">
            <span class="text-xl font-bold text-indigo-700 tracking-wide">Admin Panel</span>
        </div>

        <nav class="px-4 py-6 space-y-6 text-sm">
            {{-- BERANDA --}}
            <div>
                <p class="text-xs text-gray-500 uppercase mb-2">Beranda</p>
                <a href="{{ route('dashboard') }}"
                    class="block px-3 py-2 rounded-md font-medium transition
                        {{ Route::currentRouteName() === 'dashboard'
                            ? 'bg-indigo-50 text-indigo-700 font-semibold'
                            : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                    Dashboard
                </a>
            </div>

            {{-- MANAJEMEN LAYANAN --}}
            <div>
                <p class="text-xs text-gray-500 uppercase mb-2">Manajemen Layanan</p>
                    <div class="space-y-1">
                        {{-- Semua Layanan --}}
                        <a href="{{ route('admin.layanan.index') }}"
                            class="block px-3 py-2 rounded-md transition
                                {{ Str::startsWith(Route::currentRouteName(), 'admin.layanan')
                                    ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                    : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                            Semua Layanan
                        </a>

                        <a href="{{ route('admin.history.index') }}"
                            class="block px-3 py-2 rounded-md transition
                                {{ Str::startsWith(Route::currentRouteName(), 'admin.history')
                                    ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                    : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                            Riwayat Perubahan Harga
                        </a>
                    </div>
            </div>

            {{-- MANAJEMEN PESANAN --}}
            <div>
                <p class="text-xs text-gray-500 uppercase mb-2">Manajemen Pesanan</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.pesanan.index') }}"
                        class="block px-3 py-2 rounded-md transition
                            {{ Route::currentRouteName() === 'admin.pesanan.index'
                                ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        Semua Pesanan
                    </a>

                    <a href="{{ route('admin.pesanan.pending') }}"
                        class="block px-3 py-2 rounded-md transition
                            {{ Route::currentRouteName() === 'admin.pesanan.pending'
                                ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        Pending
                    </a>

                    <a href="{{ route('admin.pesanan.dalamPengerjaan') }}"
                        class="block px-3 py-2 rounded-md transition
                            {{ Route::currentRouteName() === 'admin.pesanan.dalamPengerjaan'
                                ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        Dalam Pengerjaan
                    </a>

                    <a href="{{ route('admin.pesanan.selesai') }}"
                        class="block px-3 py-2 rounded-md transition
                            {{ Route::currentRouteName() === 'admin.pesanan.selesai'
                                ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        Selesai
                    </a>

                    <a href="{{ route('admin.pembayaran.index') }}"
                        class="block px-3 py-2 rounded-md transition
                            {{ Route::currentRouteName() === 'admin.pembayaran.index'
                                ? 'bg-indigo-50 text-indigo-700 font-semibold'
                                : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        Riwayat Pembayaran
                    </a>
                </div>
            </div>

            {{-- MANAJEMEN PENGGUNA --}}
            <div>
                <p class="text-xs text-gray-500 uppercase mb-2">Manajemen Pengguna</p>
                <a href="{{ route('admin.users.index') }}"
                    class="block px-3 py-2 rounded-md transition
                        {{ Str::startsWith(Route::currentRouteName(), 'admin.users')
                            ? 'bg-indigo-50 text-indigo-700 font-semibold'
                            : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                    Semua User
                </a>
            </div>

            {{-- LAPORAN --}}
            <div>
                <p class="text-xs text-gray-500 uppercase mb-2">Laporan</p>
                <a href="{{ route('admin.laporan.index') }}"
                    class="block px-3 py-2 rounded-md transition
                        {{ Route::is('admin.laporan.*')
                            ? 'bg-indigo-50 text-indigo-700 font-semibold'
                            : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                    Laporan Data
                </a>

                <a href="{{ route('admin.laporan_transaksi.index') }}"
                    class="block px-3 py-2 rounded-md transition mt-1
                        {{ Route::is('admin.laporan_transaksi.*')
                            ? 'bg-indigo-50 text-indigo-700 font-semibold'
                            : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                    Laporan Transaksi
                </a>
            </div>
        </nav>
    </div>

    {{-- USER FOOTER --}}
    <div class="p-4 border-t bg-gray-50 flex items-center space-x-3">
        @if(Auth::user()->profile_photo_path)
            <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Profile" class="w-10 h-10 rounded-full object-cover">
        @else
            <img class="w-9 h-9 rounded-full border-2 border-indigo-600"
                src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                alt="Profile">
        @endif
        <div>
            <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-500">{{ Auth::user()->role ?? 'Administrator' }}</p>
        </div>
    </div>
</aside>
