<div id="telp-section">
    <label class="block font-medium text-gray-700 mb-2">No. Telp</label>

    <div id="telp-inputs" class="space-y-2">
        @php
            // Ambil data lama jika ada, kalau tidak ada buat satu input kosong
            $oldTelp = old('no_telp', ['']);
        @endphp

        @foreach ($oldTelp as $index => $telp)
            <div class="relative">
                <input
                    type="text"
                    name="no_telp[]"
                    value="{{ $telp }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="Contoh: 08123456789">

                @if ($index > 0)
                    <button type="button"
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 text-lg"
                        onclick="this.closest('.relative').remove()">×</button>
                @endif
            </div>
        @endforeach
    </div>

    <button type="button" onclick="addTelpField()"
        class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium">
        + Tambah No. Telp
    </button>

    <p class="text-sm text-gray-500 mt-2">Anda dapat menambahkan lebih dari satu nomor telepon.</p>
</div>

<script>
function addTelpField() {
    const container = document.getElementById('telp-inputs');

    const wrapper = document.createElement('div');
    wrapper.className = 'relative';

    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'no_telp[]';
    input.placeholder = 'Masukkan nomor tambahan';
    input.className = 'w-full border border-gray-300 rounded-lg px-3 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-indigo-400';

    const button = document.createElement('button');
    button.type = 'button';
    button.innerHTML = '×';
    button.className = 'absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 text-lg';
    button.onclick = function () {
        wrapper.remove();
    };

    wrapper.appendChild(input);
    wrapper.appendChild(button);
    container.appendChild(wrapper);
}
</script>
