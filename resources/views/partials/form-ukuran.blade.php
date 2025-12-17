@php
    $satuan = $satuan ?? 'cm';

    $oldUkuran = old('ukuran');
    $ukuranPanjang = '';
    $ukuranLebar = '';

    if ($oldUkuran && str_contains($oldUkuran, 'x')) {
        [$ukuranPanjang, $ukuranLebar] = array_map('trim', explode('x', str_replace($satuan, '', $oldUkuran)));
    }
@endphp

<div>
        <label class="block font-medium text-gray-700 mb-2">Ukuran ({{ $satuan }})</label>
        <div class="flex items-center space-x-2">
            <input
                type="number"
                step="0.1"
                name="ukuran_panjang"
                id="ukuran_panjang"
                placeholder="Panjang"
                value="{{ old('ukuran_panjang', $ukuranPanjang) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            <span class="text-gray-600 font-semibold">×</span>
            <input
                type="number"
                step="0.1"
                name="ukuran_lebar"
                id="ukuran_lebar"
                placeholder="Lebar"
                value="{{ old('ukuran_lebar', $ukuranLebar) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>

        <p class="text-sm text-gray-500 mt-1">Contoh: 2 × 3 {{ $satuan }}</p>
        <p id="hargaDasar" class="text-sm text-indigo-600 font-semibold mt-1"></p>

    <input type="hidden" name="ukuran" id="ukuran" value="{{ old('ukuran') }}">
</div>

<script>
document.addEventListener("input", function() {
    const panjang = document.getElementById("ukuran_panjang")?.value;
    const lebar = document.getElementById("ukuran_lebar")?.value;
    const ukuranField = document.getElementById("ukuran");

    if (ukuranField) {
        ukuranField.value = panjang && lebar
            ? `${panjang} x ${lebar} {{ $satuan }}`
            : "";
    }
});
</script>
