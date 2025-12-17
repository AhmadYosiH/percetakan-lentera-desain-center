@extends('admin.layouts.app')

@section('title', 'Tambah Layanan - Admin')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')
    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto py-10 px-6 space-y-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 space-y-8">
                <header class="flex items-center justify-between border-b border-gray-200 pb-5">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Tambah Layanan Baru</h1>
                        <p class="text-gray-500 text-sm mt-1">Isi data layanan di bawah ini untuk menambahkan layanan baru ke sistem</p>
                    </div>
                    <a href="{{ route('admin.layanan.index') }}" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-gray-700 to-gray-800 text-white rounded-xl hover:from-gray-800 hover:to-gray-900 transition-all shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali</span>
                    </a>
                </header>
                
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <strong class="font-semibold">Terjadi Kesalahan:</strong>
                        <ul class="list-disc list-inside text-sm mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.layanan.store') }}" method="POST" id="layananForm" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-info-circle text-indigo-500"></i>
                                Informasi Dasar
                            </h2>
                            <span class="text-xs text-gray-500 italic">Data utama layanan</span>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="nama_layanan" class="block text-sm font-medium text-gray-700">
                                    Nama Layanan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_layanan" id="nama_layanan" required
                                    value="{{ old('nama_layanan') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-800 
                                    focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 hover:border-gray-400 transition">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="jenis_perhitungan" class="block text-sm font-medium text-gray-700">
                                    Jenis Perhitungan
                                </label>
                                <select name="jenis_perhitungan" id="jenis_perhitungan"
                                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2.5 text-gray-800 
                                    focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 hover:border-gray-400 transition">
                                    <option value="per_item" {{ old('jenis_perhitungan') == 'per_item' ? 'selected' : '' }}>Per Item</option>
                                    <option value="per_ukuran" {{ old('jenis_perhitungan') == 'per_ukuran' ? 'selected' : '' }}>Per Ukuran</option>
                                </select>
                            </div>
                        </div>

                        <!-- Input Deskripsi -->
                        <div class="space-y-2">
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700">
                                Deskripsi Layanan <span class="text-red-500">*</span>
                            </label>

                            {{-- Hidden input untuk Trix --}}
                            <input id="deskripsi" type="hidden" name="deskripsi" value="{{ old('deskripsi') }}">
                            <trix-editor input="deskripsi" class="bg-white border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"></trix-editor>

                            <p class="text-xs text-gray-500">
                                Gunakan fitur di atas untuk menambahkan format seperti 
                                <b>tebal</b>, <i>miring</i>, atau <u>garis bawah</u>.
                                Jelaskan bahan, ukuran, dan estimasi waktu pengerjaan layanan.
                            </p>
                        </div>

                        <div class="space-y-3 pt-4 border-t border-gray-100">
                            <label class="block text-sm font-medium text-gray-700">Gambar Layanan</label>

                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <label for="gambar"
                                    class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg cursor-pointer transition duration-150 ease-in-out">
                                    <i class="fa-solid fa-upload mr-2"></i> Pilih File Baru
                                </label>
                                <span id="file_name" class="text-sm text-gray-500">Belum ada file dipilih</span>
                            </div>

                            <input id="gambar" name="gambar" type="file" accept="image/*" class="hidden"
                                onchange="document.getElementById('file_name').textContent = this.files.length ? this.files[0].name : 'Belum ada file dipilih';">

                            <p class="text-xs text-gray-500 mt-1">Ukuran maksimal 2MB (jpg, jpeg, png, webp).</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-2 mb-4">
                            <i class="fa-solid fa-info-circle text-indigo-500 mr-1"></i>
                            Detail Jenis Layanan
                        </h2>

                        <div id="layanan-detail-container" class="space-y-5">
                        </div>

                        <div class="flex justify-end pt-6">
                            <button type="button" id="add-detail"
                                class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                                <i class="fa-solid fa-plus"></i>
                                Tambah Detail Jenis
                            </button>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-clipboard-list text-indigo-500"></i>
                                Form Tambahan Layanan
                            </h2>
                            <span class="text-xs text-gray-500 italic">Form input tambahan untuk pelanggan</span>
                        </div>

                        <div id="formsContainer" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        </div>

                        <div class="flex justify-end pt-5 border-t border-gray-100">
                            <button type="button" id="addFormBtn"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
                                <i class="fa-solid fa-plus"></i> Tambah Form
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-200">
                        <button type="submit"
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                            Tambahkan Layanan
                        </button>
                    </div>
                </form>
                <!-- Modal Konfirmasi Tambahkan Layanan -->
                <div id="konfirmasiTambahModal" 
                    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                        <h2 class="text-lg font-semibold text-gray-800">Konfirmasi Tambah Layanan</h2>
                        <p class="mt-2 text-gray-600">Apakah Anda yakin ingin menambahkan layanan ini?</p>

                        <div class="mt-6 flex justify-end space-x-4">
                            <button type="button" 
                                    onclick="closeTambahModal()" 
                                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">
                                Batal
                            </button>

                            <button type="button" 
                                    onclick="submitTambahForm()" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 cursor-pointer">
                                Tambahkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = @json($forms);
    const container = document.getElementById('formsContainer');
    const addBtn = document.getElementById('addFormBtn');
    const detailContainer = document.getElementById('layanan-detail-container');
    const addDetailBtn = document.getElementById('add-detail');
    let formCount = 0;
    let detailCount = 0;

    // === Fungsi membuat form item baru ===
    function createFormItem(index, oldData = null) {
        const div = document.createElement('div');
        div.className = "form-item bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md hover:bg-gray-100 transition-all duration-150";
        const oldNamaForm = oldData?.nama_form ?? '';
        const oldTipe = oldData?.tipe_form ?? '';
        div.innerHTML = `
            <input type="hidden" name="forms[${index}][urutan]" value="${index + 1}">
            <div class="flex items-center justify-between mb-3">
                <label class="text-sm font-semibold text-gray-700">Pilih Form</label>
                <button type="button" class="remove-form text-red-600 hover:text-red-800 text-sm font-medium flex items-center gap-1 transition-all hover:scale-105" title="Hapus Form">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Hapus
                </button>
            </div>

            <select name="forms[${index}][nama_form]"
                class="form-select w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition">
                <option value="">-- Pilih Form --</option>
                ${forms.map(form => `
                    <option value="${form.nama_form.toLowerCase().replace(/\s+/g, '_')}" data-tipe="${form.tipe_form}" 
                        ${oldNamaForm === form.nama_form.toLowerCase().replace(/\s+/g, '_') ? 'selected' : ''}>
                        ${form.nama_form} (${form.tipe_form.toUpperCase()})
                    </option>
                `).join('')}
            </select>

            <input type="hidden" name="forms[${index}][tipe_form]" class="form-tipe" value="${oldTipe}">
            <div class="options-area hidden mt-3"></div>

            <div class="mt-3 text-xs text-gray-500 flex items-center gap-1">
                <i class="fa-solid fa-circle-info text-indigo-400"></i>
                <span>Form ini akan muncul saat pelanggan memesan layanan.</span>
            </div>
        `;
        return div;
    }

    // === Tambah form baru ===
    addBtn.addEventListener('click', function () {
        const newItem = createFormItem(formCount++);
        container.appendChild(newItem);
    });

    // === Hapus form ===
    container.addEventListener('click', e => {
        if (e.target.closest('.remove-form')) {
            const formItem = e.target.closest('.form-item');
            formItem.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => formItem.remove(), 200);
        }
    });

    // === Saat user pilih form ===
    container.addEventListener('change', e => {
        if (e.target.classList.contains('form-select')) {
            const selected = e.target.options[e.target.selectedIndex];
            const tipe = selected.dataset.tipe || 'text';
            const parent = e.target.closest('.form-item');
            const tipeInput = parent.querySelector('.form-tipe');
            const optionsArea = parent.querySelector('.options-area');
            const index = Array.from(container.querySelectorAll('.form-item')).indexOf(parent);
            const nama = selected.textContent.toLowerCase();

            tipeInput.value = tipe;
            optionsArea.innerHTML = '';

            // === Opsi tambahan ===
            if (nama.includes('custom')) {
                optionsArea.classList.remove('hidden');
                optionsArea.innerHTML = `
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Beberapa File</label>
                    <input type="file" name="forms[${index}][files][]" multiple
                        class="custom-file-input block w-full text-sm text-gray-800 border border-gray-300 rounded-lg cursor-pointer bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition">
                    <div class="preview-container grid grid-cols-2 sm:grid-cols-3 gap-3 mt-3"></div>
                    <p class="text-xs text-gray-500 mt-1">Kamu bisa memilih beberapa file. Urutan upload akan otomatis disimpan.</p>
                `;
            } else if (nama.includes('jumlah')) {
                optionsArea.classList.remove('hidden');
                optionsArea.innerHTML = `
                    <label class="block font-medium">Jumlah Minimum</label>
                    <div class="flex items-center gap-3 mb-3">
                        <input type="number" name="forms[${index}][min]" placeholder="Min" min="1" value="1"
                            class="option-min w-full rounded-lg border border-gray-300 bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 hover:border-gray-400 transition">
                        <input type="hidden" name="forms[${index}][default]" class="option-default" value="1">
                    </div>

                    <label class="block font-medium">Satuan Jumlah</label>
                    <select name="forms[${index}][satuan_jumlah]" 
                        class="border border-gray-300 rounded-lg mt-1 w-full focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <option value="pcs">Per Pcs</option>
                        <option value="rim">Per Rim</option>
                        <option value="lusin">Per Lusin</option>
                    </select>
                `;
            } else if (nama.includes('ukuran')) {
                optionsArea.classList.remove('hidden');
                optionsArea.innerHTML = `
                    <label class="block font-medium">Satuan Ukuran</label>
                    <select name="forms[${index}][satuan]" class="border border-gray-300 rounded-lg mt-1 w-full focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <option value="cm">Centimeter (cm)</option>
                        <option value="m">Meter (m)</option>
                        <option value="inch">Inci (inch)</option>
                    </select>
                `;
            } else {
                optionsArea.classList.add('hidden');
            }
        }
    });

    // === Validasi ukuran file ===
    container.addEventListener('change', function (e) {
        if (e.target.classList.contains('custom-file-input')) {
            const maxSize = 2 * 1024 * 1024;
            const files = Array.from(e.target.files);
            const tooLarge = files.filter(f => f.size > maxSize);
            if (tooLarge.length > 0) {
                alert(`Beberapa file melebihi batas 2MB:\n${tooLarge.map(f => f.name).join(', ')}`);
                e.target.value = "";
                return;
            }
        }
    });

    // === Detail Layanan ===
    addDetailBtn.addEventListener('click', function () {
        const div = document.createElement('div');
        div.className = "relative border border-gray-300 shadow-sm rounded-xl p-5 bg-gray-50 hover:shadow-md transition group mb-4";
        div.innerHTML = `
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Detail</label>
                    <input type="text" name="details[${detailCount}][nama_detail]" placeholder="Contoh: Flexi China"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="details[${detailCount}][harga]" placeholder="0"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Tersedia</label>
                    <select name="details[${detailCount}][tersedia]"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="1" selected>Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
        `;
        detailContainer.appendChild(div);
        detailCount++;
    });

    // === Render ulang data lama (old input) ===
    const oldDetails = @json(old('details', []));
    const oldForms = @json(old('forms', []));

    oldDetails.forEach((detail, i) => {
        const div = document.createElement('div');
        div.className = "relative border border-gray-300 shadow-sm rounded-xl p-5 bg-gray-50 hover:shadow-md transition group mb-4";
        div.innerHTML = `
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Detail</label>
                    <input type="text" name="details[${i}][nama_detail]" value="${detail.nama_detail ?? ''}" placeholder="Contoh: Flexi China"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="details[${i}][harga]" value="${detail.harga ?? ''}" placeholder="0"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Tersedia</label>
                    <select name="details[${i}][tersedia]" class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2">
                        <option value="1" ${detail.tersedia == 1 ? 'selected' : ''}>Aktif</option>
                        <option value="0" ${detail.tersedia == 0 ? 'selected' : ''}>Nonaktif</option>
                    </select>
                </div>
            </div>
        `;
        detailContainer.appendChild(div);
        detailCount++;
    });

    oldForms.forEach((form, i) => {
        const newItem = createFormItem(i, form);
        container.appendChild(newItem);
        formCount++;
    });

    // === Pop-up Konfirmasi Tambahkan Layanan ===
    const form = document.getElementById('layananForm');
    const tambahModal = document.getElementById('konfirmasiTambahModal');
    let isConfirmed = false;

    form.addEventListener('submit', function (e) {
        if (!isConfirmed) {
            e.preventDefault();
            openTambahModal();
        }
    });

    window.openTambahModal = function() {
        tambahModal.classList.remove('hidden');
    }

    window.closeTambahModal = function() {
        tambahModal.classList.add('hidden');
    }

    window.submitTambahForm = function() {
        isConfirmed = true;
        tambahModal.classList.add('hidden');
        form.submit();
    }

});
</script>
@endsection
