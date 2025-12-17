@extends('layouts.app')

@section('title', 'Pemesanan - L.D.C')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12">
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        <h2 class="text-3xl font-bold text-indigo-700 mb-8 text-center">
            Pesan {{ $layanan->nama_layanan }}
        </h2>

        <form id="formPesanan" action="{{ route('pesanan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            {{-- Gunakan id_layanan sebagai hidden input --}}
            <input type="hidden" name="layanan_id" value="{{ $layanan->id_layanan }}">

            {{-- FORM DINAMIS --}}
            <div id="form-dinamis" class="space-y-5">
                @foreach ($layanan->formLayanans as $index => $form)
                    <div class="relative group bg-gray-50 hover:bg-gray-100 transition-all duration-200 rounded-xl p-5 shadow-sm border border-gray-200">
                        @includeIf('partials.form-' . $form->nama_form, [
                            'options' => $form->options,
                            'required' => $form->required,
                            'tipe_form' => $form->tipe_form,
                            'satuan' => $form->options['satuan'] ?? null,
                        ])
                    </div>

                    {{-- 🔹 Garis pemisah antar form --}}
                    @if(!$loop->last)
                        <div class="flex items-center justify-center my-4">
                            <div class="h-px w-3/4 bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                        </div>
                    @endif
                @endforeach

                {{-- TOTAL HARGA --}}
                <div class="bg-indigo-50 p-5 rounded-xl shadow-inner flex justify-between items-center">
                    <p class="text-lg font-semibold text-indigo-800">Total Harga:</p>
                    <p class="text-2xl font-bold text-indigo-600">Rp <span id="totalHarga">0</span></p>
                    <input type="hidden" name="total_harga" id="inputTotalHarga">
                </div>

                {{-- Keterangan --}}
                <ul class="mt-3 text-sm text-left text-gray-600 italic list-disc pl-5 space-y-2">
                    <li>
                        Alamat yang digunakan pada pesan antar adalah 
                        <span class="font-semibold text-indigo-700">alamat yang tertera pada akun kamu.</span>
                    </li>
                    <li>
                        Biaya pengiriman akan ditanggungkan ke  
                        <span class="font-semibold text-indigo-700">pemesan.</span>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                        <li>
                            Jika alamat pengiriman berjarak kurang dari 
                            <span class="font-semibold text-indigo-700">10 KM dari lokasi toko</span>, pengiriman 
                            <span class="font-semibold text-indigo-700">gratis.</span>
                        </li>
                        <li>
                            Jika alamat berjarak antara 
                            <span class="font-semibold text-indigo-700">10–15 KM dari lokasi toko</span>, 
                            akan dikenakan biaya tambahan sebesar 
                            <span class="font-semibold text-indigo-700">Rp 18.000.</span>
                        </li>
                        <li>
                            Pengiriman tidak tersedia untuk alamat yang berjarak lebih dari 
                            <span class="font-semibold text-indigo-700">15 KM dari lokasi toko.</span>
                        </li>
                        </ul>
                    </li>
                    </ul>

                    <p class="mt-2 text-xs text-gray-500 italic">
                    *Jarak dihitung dari titik lokasi toko menuju alamat tujuan pengiriman.*
                    </p>


                {{-- BUTTON --}}
                <div class="text-center">
                    <button type="button" onclick="openConfirmModal()" class="w-full sm:w-auto px-6 py-3 bg-indigo-600 text-white text-lg rounded-xl font-semibold shadow-md hover:bg-indigo-700 hover:scale-[1.02] transition duration-200">
                        Masukkan ke Keranjang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL KONFIRMASI --}}
<div id="confirmModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold text-gray-800">Konfirmasi Pemesanan</h2>
        <p class="mt-2 text-gray-600">Apakah Anda yakin ingin memasukkannya ke keranjang?</p>

        <div class="mt-6 flex justify-end space-x-4">
            <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="submitPesanan()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 cursor-pointer">
                Ya, Masukkan ke Keranjang
            </button>
        </div>
    </div>
</div>

<script>
const layananDetails = @json($layanan->layananDetails ?? []);

document.addEventListener("DOMContentLoaded", function () {
    const layanan = "{{ $layanan->nama_layanan }}";
    const jumlahInput = document.getElementById("jumlah");
    const ukuranInput = document.getElementById("ukuran");
    const totalHargaEl = document.getElementById("totalHarga");
    const inputTotalHarga = document.getElementById("inputTotalHarga");
    const panjang = document.getElementById("ukuran_panjang");
    const lebar = document.getElementById("ukuran_lebar");
    const customCheckbox = document.getElementById("custom");
    const uploadInput = document.getElementById("upload_file");
    const form = document.getElementById("formPesanan") || document.getElementById("form-pemesanan");
    const jenisSelect = document.getElementById("jenis");
    const hargaLabel = document.getElementById("hargaDasar");

    // ONGKIR tetap
    const ONGKIR = 25000;
    const pesanAntarCheckbox = document.getElementById("pesan-antar");
    const ongkirInput = document.getElementById("ongkir");
    const ongkirDisplay = document.getElementById("ongkirDisplay");

    function updateHargaDasar() {
        const selectedOption = jenisSelect?.options[jenisSelect.selectedIndex];
        const harga = selectedOption?.dataset.harga;
        if (hargaLabel && harga) {
            hargaLabel.textContent = `Harga dasar: Rp ${parseInt(harga).toLocaleString('id-ID')} / m²`;
        } else if (hargaLabel) {
            hargaLabel.textContent = "";
        }
    }

    function updateUkuran() {
        const p = panjang?.value.trim();
        const l = lebar?.value.trim();
        if (ukuranInput) {
            ukuranInput.value = (p && l) ? `${p}x${l}` : "";
        }
        hitungHarga();
    }

    function hitungHarga() {
        let harga = 0;
        let jumlah = jumlahInput ? parseInt(jumlahInput.value) || 1 : 1;
        const jenis = jenisSelect?.value?.trim() || null;
        const jenisPerhitungan = "{{ $layanan->jenis_perhitungan }}";

        let hargaDetail = 0;

        if (jenis) {
            const detail = layananDetails.find(d => d.nama_detail.trim() === jenis);
            if (detail && detail.harga) {
                hargaDetail = typeof detail.harga === "string"
                    ? parseFloat(detail.harga.replace(/,/g, ''))
                    : parseFloat(detail.harga);
            }
        }

        if (!hargaDetail) {
            totalHargaEl.textContent = "Harga belum tersedia";
            inputTotalHarga.value = 0;
            // reset ongkir display & input agar konsisten
            if (ongkirInput) ongkirInput.value = 0;
            if (ongkirDisplay) ongkirDisplay.textContent = `Ongkir: Rp 0`;
            return;
        }

        if (jenisPerhitungan === "per_ukuran") {
            if (panjang && lebar && panjang.value && lebar.value) {
                let meter = parseFloat(panjang.value) * parseFloat(lebar.value);
                harga = meter * hargaDetail * jumlah;
            } else {
                // jika ukuran belum lengkap, anggap harga 0 agar tidak menampilkan angka salah
                harga = 0;
            }
        } else {
            harga = hargaDetail * jumlah;
        }

        // tambahkan ongkir jika checkbox dicentang
        let ongkirToAdd = 0;
        if (pesanAntarCheckbox && pesanAntarCheckbox.checked) {
            ongkirToAdd = ONGKIR;
        }

        const hargaTotalFinal = harga + ongkirToAdd;

        totalHargaEl.textContent = hargaTotalFinal.toLocaleString("id-ID");
        inputTotalHarga.value = hargaTotalFinal;

        // update hidden ongkir dan tampilan ongkir
        if (ongkirInput) ongkirInput.value = ongkirToAdd;
        if (ongkirDisplay) ongkirDisplay.textContent = `Ongkir: Rp ${ongkirToAdd.toLocaleString("id-ID")}`;
    }

    // EVENT LISTENERS
    if (jumlahInput) jumlahInput.addEventListener("input", hitungHarga);
    if (panjang) panjang.addEventListener("input", updateUkuran);
    if (lebar) lebar.addEventListener("input", updateUkuran);
    if (jenisSelect) {
        jenisSelect.addEventListener("change", () => {
            updateHargaDasar();
            hitungHarga();
        });
    }

    if (pesanAntarCheckbox) {
        pesanAntarCheckbox.addEventListener("change", () => {
            const hiddenPesanAntar = document.querySelector('input[name="pesan-antar"][type="hidden"]');
            if (hiddenPesanAntar) hiddenPesanAntar.value = pesanAntarCheckbox.checked ? "1" : "0";

            hitungHarga();
        });
    }

    updateHargaDasar();
    hitungHarga();

    // MODAL KONFIRMASI (tetap)
    window.openConfirmModal = () => document.getElementById("confirmModal")?.classList.remove("hidden");
    window.closeConfirmModal = () => document.getElementById("confirmModal")?.classList.add("hidden");

    // VALIDASI FORM (tetap)
    window.submitPesanan = () => {
        if (!form) return;
        closeConfirmModal();

        let valid = true;
        let firstErrorField = null;

        form.querySelectorAll(".error-text").forEach(el => el.remove());

        const fields = form.querySelectorAll("input, textarea, select");
        fields.forEach(field => {
            const isVisible = field.offsetParent !== null;
            const name = field.getAttribute("name");
            const value = field.value.trim();

            if (!isVisible || field.type === "hidden" || name === "total_harga") return;
            if (name === "upload_file" && customCheckbox?.checked) return;

            if (!value) {
                valid = false;

                const error = document.createElement("p");
                error.textContent = "Field ini wajib diisi.";
                error.className = "error-text text-sm text-red-500 mt-1";

                if (!field.nextElementSibling || !field.nextElementSibling.classList.contains("error-text")) {
                    field.insertAdjacentElement("afterend", error);
                }

                field.classList.add("border-red-500", "focus:ring-red-400");
                if (!firstErrorField) firstErrorField = field;
            } else {
                field.classList.remove("border-red-500", "focus:ring-red-400");
            }
        });

        if (!valid) {
            showNotif('error', 'Mohon lengkapi semua form sebelum menambahkan ke keranjang.');
            if (firstErrorField) firstErrorField.focus();
            return;
        }

        form.submit();
    };
});
</script>
@endsection
