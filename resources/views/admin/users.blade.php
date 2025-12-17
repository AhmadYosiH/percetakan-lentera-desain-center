@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna - L.D.C')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="bg-white shadow-xl rounded-xl p-8">
            <div class="mb-6 border-b pb-4">
                <h1 class="text-3xl font-extrabold text-gray-800 leading-tight tracking-tight">
                    Manajemen Pengguna
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola data pengguna yang terdaftar dan ubah status aktif atau blokir sesuai kebutuhan.
                </p>
            </div>

            <div class="mt-6 bg-gray-50 border rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-100 border-b">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Semua Pengguna</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 border-b">ID</th>
                                <th class="px-6 py-3 border-b">Nama</th>
                                <th class="px-6 py-3 border-b">Email</th>
                                <th class="px-6 py-3 border-b">Terverifikasi</th>
                                <th class="px-6 py-3 border-b">Kontak</th>
                                <th class="px-6 py-3 border-b">Alamat</th>
                                <th class="px-6 py-3 border-b">Status</th>
                                <th class="px-6 py-3 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $user->id_user }}</td>
                                <td class="px-6 py-4">{{ $user->name }}</td>
                                <td class="px-6 py-4">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        {{ $user->email_verified_at ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $user->email_verified_at ? 'Ya' : 'Tidak' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $user->kontak }}</td>
                                <td class="px-6 py-4">{{ $user->alamat ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $user->status == 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $user->status == 0 ? 'Aktif' : 'Diblokir' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center h-full">
                                        <button 
                                            class="px-3 py-1 rounded-lg bg-blue-500 text-white hover:bg-blue-600 text-xs"
                                            onclick="openEditModal({{ $user->id_user }}, '{{ $user->name }}', '{{ $user->kontak }}', '{{ $user->alamat }}', {{ $user->status }})">
                                            Edit
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500">Belum ada pengguna</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

{{-- Modal Edit Pengguna --}}
<div id="editUserModal" 
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold text-gray-800">Edit Pengguna</h2>
        
        <form id="editUserForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mt-4">
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="name" id="editName" required class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium">Nomor HP</label>
                <input type="text" name="kontak" id="editKontak" required class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium">Alamat</label>
                <input type="text" name="alamat" id="editAlamat" required class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium">Status</label>
                <select name="status" id="editStatus" class="mt-1 w-full border rounded-lg px-3 py-2">
                    <option value="0">Aktif</option>
                    <option value="1">Diblokir</option>
                </select>
            </div>

            <div class="mt-6 flex justify-end space-x-4">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, kontak, alamat, status) {
        document.getElementById('editUserModal').classList.remove('hidden');
        document.getElementById('editName').value = name;
        document.getElementById('editKontak').value = kontak;
        document.getElementById('editAlamat').value = alamat;
        document.getElementById('editStatus').value = status;
        document.getElementById('editUserForm').action = "/dashboard/users/" + id;
    }

    function closeEditModal() {
        document.getElementById('editUserModal').classList.add('hidden');
    }
</script>
@endsection
