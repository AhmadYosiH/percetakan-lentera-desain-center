@if ($layanan->layananDetails->isNotEmpty())
    @php
        $availableDetails = $layanan->layananDetails->where('tersedia', 1);
    @endphp

    <div>
        <label class="block font-medium text-gray-700 mb-1">Pilih Jenis</label>
        <select name="jenis" id="jenis"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            @foreach ($availableDetails as $d)
                <option value="{{ trim($d->nama_detail) }}" data-harga="{{ $d->harga }}">
                    {{ $d->nama_detail }} - Rp{{ number_format($d->harga, 0, ',', '.') }}
                </option>
            @endforeach
        </select>

        @if ($availableDetails->count() === 1)
            <p class="text-sm text-gray-500 mt-1">
                Hanya ada 1 jenis/bahan untuk layanan ini.
            </p>
        @endif
    </div>
@endif
