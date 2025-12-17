@extends('admin.layouts.app')

@section('title', 'Manajemen Layanan - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            <div class="mb-6 border-b pb-4 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                        Manajemen Layanan
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Kelola daftar layanan yang tersedia dan ubah status aktif/nonaktif sesuai kebutuhan.
                    </p>
                </div>

                <a href="{{ route('admin.layanan.create') }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg 
                        shadow hover:bg-green-700 transition duration-200">
                    <i class="fa-solid fa-plus mr-2"></i>
                    Tambah Layanan
                </a>
            </div>

            <div class="mt-6">
                <div class="bg-gray-50 border rounded-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-100 border-b">
                        <h2 class="text-lg font-semibold text-gray-800">Daftar Semua Layanan</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3 border-b">ID</th>
                                    <th class="px-6 py-3 border-b">Nama Layanan</th>
                                    <th class="px-6 py-3 border-b">Status</th>
                                    <th class="px-6 py-3 border-b text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($layanans as $layanan)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $layanan->id_layanan }}</td>
                                    <td class="px-6 py-4">{{ $layanan->nama_layanan }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $layanan->tersedia ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $layanan->tersedia ? 'Tersedia' : 'Tidak' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center flex justify-center gap-2">
                                        <button type="button"
                                            onclick="openStatusModal('{{ route('admin.layanan.toggle', $layanan->id_layanan) }}', {{ $layanan->tersedia ? 'true' : 'false' }})"
                                            class="px-3 py-1 rounded-lg text-white text-xs font-medium cursor-pointer
                                            {{ $layanan->tersedia ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }}">
                                            {{ $layanan->tersedia ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>

                                        <a href="{{ route('admin.layanan.edit', $layanan->id_layanan) }}"
                                            class="px-3 py-1 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-xs font-medium cursor-pointer">
                                            Edit
                                        </a>

                                        <button type="button"
                                            onclick="openDeleteModal('{{ route('admin.layanan.destroy', $layanan->id_layanan) }}')"
                                            class="px-3 py-1 rounded-lg bg-red-600 text-white hover:bg-red-700 text-xs font-medium cursor-pointer">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada layanan tersedia</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<div id="statusModal" 
     class="hidden fixed inset-0 z-50 flex items-center justify-center 
            bg-black/30 backdrop-blur-sm">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold text-gray-800" id="statusModalTitle">
            Konfirmasi
        </h2>
        <p class="mt-2 text-gray-600" id="statusModalMessage">
            Apakah Anda yakin ingin mengubah status layanan ini?
        </p>

        <div class="mt-6 flex justify-end space-x-4">
            <button type="button" 
                    onclick="closeStatusModal()" 
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">
                Batal
            </button>

            <form id="statusModalForm" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 cursor-pointer" 
                        id="statusModalButton">
                    Konfirmasi
                </button>
            </form>
        </div>
    </div>
</div>

<div id="deleteModal" 
     class="hidden fixed inset-0 z-50 flex items-center justify-center 
            bg-black/30 backdrop-blur-sm">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold text-gray-800">Konfirmasi Hapus</h2>
        <p class="mt-2 text-gray-600">
            Apakah Anda yakin ingin menghapus layanan ini? Tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="mt-6 flex justify-end space-x-4">
            <button type="button" 
                    onclick="closeDeleteModal()" 
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">
                Batal
            </button>

            <form id="deleteModalForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 cursor-pointer">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openStatusModal(actionUrl, isActive) {
    document.getElementById('statusModalForm').action = actionUrl;

    const title = document.getElementById('statusModalTitle');
    const message = document.getElementById('statusModalMessage');
    const button = document.getElementById('statusModalButton');

    if (isActive) {
        title.textContent = "Konfirmasi Nonaktifkan";
        message.textContent = "Apakah Anda yakin ingin menonaktifkan layanan ini?";
        button.textContent = "Nonaktifkan";
        button.classList.remove('bg-green-600','hover:bg-green-700');
        button.classList.add('bg-red-600','hover:bg-red-700');
    } else {
        title.textContent = "Konfirmasi Aktifkan";
        message.textContent = "Apakah Anda yakin ingin mengaktifkan layanan ini?";
        button.textContent = "Aktifkan";
        button.classList.remove('bg-red-600','hover:bg-red-700');
        button.classList.add('bg-green-600','hover:bg-green-700');
    }

    document.getElementById('statusModal').classList.remove('hidden');
}

function closeStatusModal() {
    document.getElementById('statusModal').classList.add('hidden');
}

function openDeleteModal(actionUrl) {
    document.getElementById('deleteModalForm').action = actionUrl;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
@endsection
