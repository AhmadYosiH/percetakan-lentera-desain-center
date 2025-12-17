@extends('layouts.app')

@section('title', 'Kirim Notifikasi')

@section('content')
<div class="max-w-lg mx-auto mt-20 bg-white shadow-md rounded-lg p-6">
    <h1 class="text-xl font-semibold mb-4">Apakah ingin mengirimkan notifikasi?</h1>

    <form action="{{ route('admin.pesanan.notifikasi.kirim', $pesanan->id_pesanan) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-2 font-medium">Isi Notifikasi (opsional)</label>
            <textarea name="isi_notifikasi" class="w-full border rounded-lg p-2" rows="3"></textarea>
        </div>

        <div class="flex justify-between">
            <button type="submit" name="pilihan" value="ya"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">
                Ya, kirim notifikasi
            </button>

            <button type="submit" name="pilihan" value="tidak"
                class="bg-gray-400 hover:bg-gray-500 text-white font-semibold px-4 py-2 rounded-lg">
                Tidak, hanya simpan perubahan
            </button>
        </div>
    </form>
</div>
@endsection
