@extends('admin.layouts.app')

@section('title', 'Edit Layanan - Admin')

@section('content')

<div class="flex">
    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto py-10 px-6 space-y-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 space-y-8">
                <header class="flex items-center justify-between border-b border-gray-200 pb-5">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Edit Layanan</h1>
                        <p class="text-gray-500 text-sm mt-1">Perbarui data layanan di bawah ini</p>
                    </div>
                    <a href="{{ route('admin.layanan.index') }}" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-gray-700 to-gray-800 text-white rounded-xl hover:from-gray-800 hover:to-gray-900 transition-all shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali</span>
                    </a>
                </header>

                <form action="{{ route('admin.layanan.update', $layanan->id_layanan) }}" method="POST" id="layananForm" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-info-circle text-indigo-500"></i>
                                Informasi Dasar
                            </h2>
                            <span class="text-xs text-gray-500 italic">Data utama layanan</span>
                        </div>

                        <!-- Nama Layanan -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="nama_layanan" class="block text-sm font-medium text-gray-700">
                                    Nama Layanan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_layanan" id="nama_layanan" required
                                    value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
                                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-gray-800 
                                    focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 hover:border-gray-400 transition">
                            </div>
                        </div>

                        <!-- Jenis Perhitungan -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="jenis_perhitungan" class="block text-sm font-medium text-gray-700">
                                    Jenis Perhitungan
                                </label>
                                <select name="jenis_perhitungan" id="jenis_perhitungan"
                                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2.5 text-gray-800 
                                    focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 hover:border-gray-400 transition">
                                    <option value="per_item" {{ $layanan->jenis_perhitungan == 'per_item' ? 'selected' : '' }}>Per Item</option>
                                    <option value="per_ukuran" {{ $layanan->jenis_perhitungan == 'per_ukuran' ? 'selected' : '' }}>Per Ukuran</option>
                                </select>
                            </div>
                        </div>

                        <!-- Deskripsi Layanan -->
                        <div class="space-y-2">
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700">
                                Deskripsi Layanan <span class="text-red-500">*</span>
                            </label>
                            <input id="deskripsi" type="hidden" name="deskripsi" value="{{ old('deskripsi', $layanan->deskripsi ?? '') }}">
                            <trix-editor input="deskripsi"></trix-editor>
                            <p class="text-xs text-gray-500">Gunakan fitur di atas untuk menambahkan format seperti <b>tebal</b>, <i>miring</i>, atau <u>garis bawah</u>.</p>
                        </div>

                        <!-- Gambar Layanan -->
                        <div class="space-y-3 pt-4 border-t border-gray-100">
                            <label class="block text-sm font-medium text-gray-700">Gambar Layanan</label>

                            @if($layanan->gambar)
                                <div class="flex items-start gap-4">
                                    <img src="{{ asset('uploads/layanan/' . $layanan->gambar) }}" 
                                        alt="Gambar Layanan" 
                                        class="w-28 h-auto rounded-lg border shadow-sm object-cover">
                                    <div>
                                        <p class="text-sm text-gray-700">Gambar saat ini</p>
                                        <p class="text-xs text-gray-500">Ukuran maksimal 2MB (jpg, jpeg, png, webp)</p>
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <label for="gambar"
                                    class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg cursor-pointer transition duration-150 ease-in-out">
                                    <i class="fa-solid fa-upload mr-2"></i> Pilih File Baru
                                </label>
                                <span id="file_name" class="text-sm text-gray-500">Belum ada file dipilih</span>
                            </div>

                            <input id="gambar" name="gambar" type="file" accept="image/*" class="hidden"
                                onchange="document.getElementById('file_name').textContent = this.files.length ? this.files[0].name : 'Belum ada file dipilih';">

                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-2 mb-4">
                            <i class="fa-solid fa-info-circle text-indigo-500"></i>
                            Detail Jenis Layanan
                        </h2>

                        <div id="layanan-detail-container" class="space-y-5">
                            @foreach ($layanan_details as $index => $detail)
                                <div class="relative border border-gray-300 shadow-sm rounded-xl p-5 bg-gray-50 hover:shadow-md transition group">

                                    <div class="flex justify-between items-center mb-3">
                                        <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                                            <i class="fa-solid fa-bars"></i>
                                            Detail #{{ $index + 1 }}
                                        </h3>
                                        
                                        @if($detail->tersedia)
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>

                                    <div class="grid md:grid-cols-3 gap-4">
                                        <input type="hidden" name="details[{{ $index }}][id]" value="{{ $detail->id_detail }}">

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Nama Detail</label>
                                            <input type="text" name="details[{{ $index }}][nama_detail]" value="{{ $detail->nama_detail }}"
                                                class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                                            <input type="number" name="details[{{ $index }}][harga]" value="{{ $detail->harga }}" required
                                                class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Status Tersedia</label>
                                            <select name="details[{{ $index }}][tersedia]"
                                                class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                <option value="1" {{ $detail->tersedia == 1 ? 'selected' : '' }}>Aktif</option>
                                                <option value="0" {{ $detail->tersedia == 0 ? 'selected' : '' }}>Nonaktif</option>
                                            </select>
                                        </div>

                                        <button type="button"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center gap-1 remove-detail transition-all hover:scale-105"
                                            title="Hapus detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach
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
                                Form  Layanan
                            </h2>
                            <span class="text-xs text-gray-500 italic">Form input untuk pelanggan</span>
                        </div>

                        <div id="formsContainer" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($layanan_forms as $index => $form)
                                @php
                                    if ($form->nama_form === 'Ukuran') {
                                        $form->tipe_form = 'text';
                                    }
                                @endphp
                                <div class="form-item bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md hover:bg-gray-100 transition-all duration-150">
                                    <div class="flex items-center justify-between mb-3">
                                        <label class="text-sm font-semibold text-gray-700">Pilih Form</label>
                                        <button type="button"
                                            class="remove-form text-red-600 hover:text-red-800 text-sm font-medium flex items-center gap-1 transition-all hover:scale-105"
                                            title="Hapus Form">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>

                                    <select name="forms[{{ $index }}][nama_form]"
                                        class="form-select w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition">
                                        <option value="">-- Pilih Form --</option>
                                        @foreach ($forms as $f)
                                            <option value="{{ strtolower(str_replace(' ', '_', $f['nama_form'])) }}"
                                                data-tipe="{{ $f['tipe_form'] }}"
                                                {{ strtolower(str_replace(' ', '_', $f['nama_form'])) == $form->nama_form ? 'selected' : '' }}>
                                                {{ $f['nama_form'] }} ({{ strtoupper($f['tipe_form']) }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <input type="hidden" name="forms[{{ $index }}][id]" value="{{ $form->id }}">
                                    <input type="hidden" name="forms[{{ $index }}][tipe_form]" value="{{ $form->tipe_form }}">

                                    <div class="options-area mt-3 
                                        {{ in_array($form->tipe_form, ['number', 'ukuran', 'custom']) ? '' : 'hidden' }}">
                                        
                                        {{-- JUMLAH --}}
                                        @if ($form->tipe_form === 'number')
                                            @php
                                                $options = is_array($form->options) ? $form->options : json_decode($form->options, true);
                                            @endphp

                                            <label class="block font-medium">Jumlah Minimum</label>
                                            <div class="flex items-center gap-3 mb-3">
                                                <input type="number"
                                                    class="w-full rounded-lg border border-gray-300 bg-white
                                                            focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                                            hover:border-gray-400 transition option-min"
                                                    name="forms[{{ $index }}][min]" placeholder="Min" min="1"
                                                    value="{{ $options['min'] ?? 1 }}">
                                                <input type="hidden" name="forms[{{ $index }}][default]" class="option-default"
                                                    value="{{ $options['default'] ?? $options['min'] ?? 1 }}">
                                            </div>

                                            <label class="block font-medium">Satuan Jumlah</label>
                                            <select name="forms[{{ $index }}][satuan_jumlah]"
                                                class="border border-gray-300 rounded-lg mt-1 w-full focus:ring-indigo-500 focus:border-indigo-500 transition">
                                                <option value="pcs" {{ ($options['satuan_jumlah'] ?? '') === 'pcs' ? 'selected' : '' }}>Per Pcs</option>
                                                <option value="rim" {{ ($options['satuan_jumlah'] ?? '') === 'rim' ? 'selected' : '' }}>Per Rim</option>
                                                <option value="lusin" {{ ($options['satuan_jumlah'] ?? '') === 'lusin' ? 'selected' : '' }}>Per Lusin</option>
                                            </select>

                                        {{-- UKURAN --}}
                                        @elseif (trim(strtolower($form->nama_form)) === 'ukuran')
                                            @php
                                                $options = is_array($form->options) ? $form->options : json_decode($form->options, true);
                                            @endphp
                                            <label class="block font-medium">Satuan Ukuran</label>
                                            <select 
                                                name="forms[{{ $index }}][satuan]" 
                                                class="border border-gray-300 bg-white rounded-lg mt-1 w-full focus:ring-indigo-500 focus:border-indigo-500 transition">
                                                <option value="cm" {{ ($options['satuan'] ?? '') === 'cm' ? 'selected' : '' }}>Centimeter (cm)</option>
                                                <option value="m" {{ ($options['satuan'] ?? '') === 'm' ? 'selected' : '' }}>Meter (m)</option>
                                                <option value="inch" {{ ($options['satuan'] ?? '') === 'inch' ? 'selected' : '' }}>Inci (inch)</option>
                                            </select>
                                            <p class="text-xs text-gray-500 mt-1">Pilih satuan untuk ukuran.</p>

                                        {{-- CUSTOM UPLOAD --}}
                                        @elseif ($form->tipe_form === 'custom')
                                            @php
                                                $options = is_array($form->options) ? $form->options : json_decode($form->options, true);
                                                $files = $options['files'] ?? [];
                                            @endphp
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                Upload Beberapa File (Custom)
                                            </label>
                                            <input type="file" name="forms[{{ $index }}][files][]" multiple
                                                class="block w-full text-sm text-gray-800 border border-gray-300 rounded-lg cursor-pointer bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition">

                                            @if (!empty($files))
                                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-3 uploaded-files" data-form-index="{{ $index }}">
                                                    @foreach ($files as $file)
                                                        <div class="relative group">
                                                            <img src="{{ asset('uploads/custom/' . $file) }}" 
                                                                alt="{{ $file }}" 
                                                                class="rounded-lg border border-gray-200 shadow-sm w-full object-cover">

                                                            {{-- Tombol Hapus --}}
                                                            <button type="button"
                                                                    class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition delete-file-btn"
                                                                    data-file="{{ $file }}"
                                                                    title="Hapus File">
                                                                <i class="fa-solid fa-xmark text-xs"></i>
                                                            </button>

                                                            {{-- Untuk menandai file yang akan dihapus --}}
                                                            <input type="hidden" name="forms[{{ $index }}][keep_files][]" value="{{ $file }}" class="keep-file-input">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <p class="text-xs text-gray-500 mt-2">File lama di atas dapat dihapus dengan klik ikon silang.</p>
                                            @endif
                                        @endif
                                    </div>

                                    <input type="hidden" name="forms[{{ $index }}][urutan]" value="{{ $form->urutan ?? ($index + 1) }}">

                                    <div class="mt-3 text-xs text-gray-500 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-info text-indigo-400"></i>
                                        <span>Form ini akan muncul saat pelanggan memesan layanan.</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end pt-5 border-t border-gray-100">
                            <button type="button" id="addFormBtn"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
                                <i class="fa-solid fa-plus"></i> 
                                Tambah Form
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-200">
                        <button type="submit"
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
                <div id="konfirmasiEditModal" 
                    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                        <h2 class="text-lg font-semibold text-gray-800">Konfirmasi Simpan Perubahan</h2>
                        <p class="mt-2 text-gray-600">Apakah Anda yakin ingin menyimpan perubahan pada layanan ini?</p>

                        <div class="mt-6 flex justify-end space-x-4">
                            <button type="button" 
                                    onclick="closeEditModal()" 
                                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">
                                Batal
                            </button>

                            <button type="button" 
                                    onclick="submitEditForm()" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 cursor-pointer">
                                Simpan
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
    let formCount = {{ count($layanan_forms) }};

    // === Fungsi buat form baru ===
    function createFormItem(index) {
        const div = document.createElement('div');
        div.className = "form-item bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md hover:bg-gray-100 transition-all duration-150";
        div.innerHTML = `
            <div class="flex items-center justify-between mb-3">
                <label class="text-sm font-semibold text-gray-700">Pilih Form</label>
                <button type="button"
                    class="remove-form text-red-600 hover:text-red-800 text-sm font-medium flex items-center gap-1 transition-all hover:scale-105"
                    title="Hapus Form">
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
                    <option value="${form.nama_form.toLowerCase().replace(/\s+/g, '_')}"
                            data-tipe="${form.tipe_form}">
                        ${form.nama_form} (${form.tipe_form.toUpperCase()})
                    </option>
                `).join('')}
            </select>

            <input type="hidden" name="forms[${index}][tipe_form]" class="form-tipe">
            <div class="options-area hidden mt-3"></div>
            <input type="hidden" name="forms[${index}][urutan]" value="${index + 1}">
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
        updateFormOrder();
    });

    // === Hapus form ===
    container.addEventListener('click', function (e) {
        if (e.target.closest('.remove-form')) {
            const formItem = e.target.closest('.form-item');
            formItem.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => {
                formItem.remove();
                updateFormOrder();
            }, 200);
        }
    });

    // === Saat pilih form ===
    container.addEventListener('change', function (e) {
        if (e.target.classList.contains('form-select')) {
            const selectedValue = e.target.value.trim();
            if (!selectedValue) return;

            const allSelects = Array.from(container.querySelectorAll('.form-select'));
            const duplicate = allSelects.some(sel => sel !== e.target && sel.value === selectedValue);
            if (duplicate) {
                alert(`Form "${e.target.options[e.target.selectedIndex].textContent.trim()}" sudah dipilih!`);
                e.target.value = "";
                return;
            }

            const selected = e.target.options[e.target.selectedIndex];
            const tipe = selected.dataset.tipe || 'text';
            const parent = e.target.closest('.form-item');
            const tipeInput = parent.querySelector('.form-tipe');
            const optionsArea = parent.querySelector('.options-area');
            const index = Array.from(container.querySelectorAll('.form-item')).indexOf(parent);

            tipeInput.value = tipe;
            optionsArea.innerHTML = '';

            if (selected.textContent.includes('Jumlah')) {
                optionsArea.classList.remove('hidden');
                optionsArea.innerHTML = `
                    <label class="block font-medium">Jumlah Minimum</label>
                    <div class="flex items-center gap-3 mb-3">
                        <input type="number"
                            class="w-full rounded-lg border border-gray-300 bg-white
                                focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                hover:border-gray-400 transition option-min"
                            name="forms[${index}][min]" placeholder="Min" min="1" value="1">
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
            } else if (selected.textContent.includes('Ukuran')) {
                tipeInput.value = 'ukuran';
                optionsArea.classList.remove('hidden');
                optionsArea.innerHTML = `
                    <label class="block font-medium">Satuan Ukuran</label>
                    <select class="border-gray-300 rounded-lg" name="forms[${index}][satuan]">
                        <option value="cm">Centimeter</option>
                        <option value="m">Meter</option>
                        <option value="inch">Inci</option>
                    </select>
                `;
            } else if (selected.textContent.toLowerCase().includes('custom')) {
                tipeInput.value = 'custom';
                optionsArea.classList.remove('hidden');
                optionsArea.innerHTML = `
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Beberapa File (Custom)</label>
                    <input type="file" name="forms[${index}][files][]" multiple
                        class="custom-file-input block w-full text-sm text-gray-800 border border-gray-300 rounded-lg cursor-pointer bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition">
                    <div class="preview-container grid grid-cols-2 sm:grid-cols-3 gap-3 mt-3"></div>
                    <p class="text-xs text-gray-500 mt-1">Maks 2MB per file.</p>
                `;
            } else {
                optionsArea.classList.add('hidden');
            }
        }
    });

    // === Validasi ukuran file custom ===
    container.addEventListener('change', function (e) {
        if (e.target.classList.contains('custom-file-input')) {
            const maxSize = 2 * 1024 * 1024;
            const files = Array.from(e.target.files);
            const previewContainer = e.target.closest('.options-area').querySelector('.preview-container');
            previewContainer.innerHTML = '';

            const tooLarge = files.filter(f => f.size > maxSize);
            if (tooLarge.length > 0) {
                alert(`Beberapa file melebihi batas 2MB:\n${tooLarge.map(f => f.name).join(', ')}`);
                e.target.value = "";
                return;
            }

            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = e2 => {
                    const div = document.createElement('div');
                    div.className = 'relative group';
                    div.innerHTML = `
                        <img src="${e2.target.result}" alt="${file.name}" class="rounded-lg border border-gray-200 shadow-sm w-full object-cover">
                        <button type="button"
                            class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition delete-preview"
                            title="Hapus File"><i class="fa-solid fa-xmark text-xs"></i></button>
                    `;
                    previewContainer.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    });

    container.addEventListener('click', e => {
        const btn = e.target.closest('.delete-preview');
        if (btn) btn.closest('.relative').remove();
    });

    // === SortableJS untuk drag urutan ===
    new Sortable(container, {
        animation: 150,
        handle: '.form-item',
        ghostClass: 'bg-indigo-100',
        onEnd: updateFormOrder
    });

    function updateFormOrder() {
        const items = container.querySelectorAll('.form-item');
        items.forEach((item, idx) => {
            const urut = item.querySelector('input[name$="[urutan]"]');
            if (urut) urut.value = idx + 1;
        });
    }

    // === Bagian detail layanan ===
    const detailContainer = document.getElementById('layanan-detail-container');
    const addDetailBtn = document.getElementById('add-detail');
    let detailCount = {{ count($layanan->layananDetails) }};

    function createDetailItem(index) {
        const div = document.createElement('div');
        div.className = "relative border border-gray-300 shadow-sm rounded-xl p-5 bg-gray-50 hover:shadow-md transition group mb-4";
        div.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-bars"></i>
                    Detail Layanan Baru
                </h3>
            </div>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Detail</label>
                    <input type="text" name="details[${index}][nama_detail]" placeholder="Contoh: Flexi China"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="details[${index}][harga]" placeholder="0"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Tersedia</label>
                    <select name="details[${index}][tersedia]"
                        class="border mt-1 w-full rounded-lg border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="1" selected>Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <button type="button" class="absolute top-4 right-4 text-red-600 hover:text-red-800 text-sm font-medium flex items-center gap-1 remove-detail" title="Hapus detail">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Hapus
            </button>
        `;
        return div;
    }

    addDetailBtn.addEventListener('click', function () {
        const newDetail = createDetailItem(detailCount++);
        detailContainer.appendChild(newDetail);
    });

    detailContainer.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-detail');
        if (removeBtn) removeBtn.closest('.relative').remove();
    });
    // === Pop-up Konfirmasi Simpan Perubahan ===
    const form = document.getElementById('layananForm');
    const editModal = document.getElementById('konfirmasiEditModal');
    let isConfirmed = false;

    form.addEventListener('submit', function (e) {
        if (!isConfirmed) {
            e.preventDefault();
            openEditModal();
        }
    });

    window.openEditModal = function () {
        editModal.classList.remove('hidden');
    };

    window.closeEditModal = function () {
        editModal.classList.add('hidden');
    };

    window.submitEditForm = function () {
        isConfirmed = true;
        editModal.classList.add('hidden');
        form.submit();
    };
});
</script>
@endsection
