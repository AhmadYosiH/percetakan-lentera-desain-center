@php
    $options = is_array($form->options) ? $form->options : json_decode($form->options ?? '{}', true);

    $min = isset($options['min']) ? (int) $options['min'] : 1;
    $default = isset($options['default']) ? (int) $options['default'] : 1;
    $satuan_jumlah = $options['satuan_jumlah'] ?? 'pcs'; // default fallback
@endphp

<div>
    <label class="block font-medium text-gray-700 mb-1">Jumlah</label>

    <div class="flex items-center gap-3">
        <input
            type="number"
            name="jumlah"
            id="jumlah"
            value="{{ old('jumlah', $default) }}"
            min="{{ $min }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">

        {{-- Keterangan satuan jumlah --}}
        <span class="text-gray-600 text-sm whitespace-nowrap">
            {{ __('Dihitung dalam: ') }} 
            <strong>{{ strtoupper($satuan_jumlah) }}</strong>
        </span>
    </div>

    <p class="text-xs text-gray-500 mt-1">
        Jumlah minimal: {{ $min }} {{ $satuan_jumlah }}.
    </p>
</div>
