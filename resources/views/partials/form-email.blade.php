<div id="email-section">
    <label class="block font-medium text-gray-700 mb-2">Email</label>

    <div id="email-inputs" class="space-y-2">
        @php
            // Ambil nilai lama (jika form gagal validasi)
            $oldEmails = old('email', ['']);
        @endphp

        @foreach ($oldEmails as $index => $email)
            <div class="relative">
                <input
                    type="email"
                    name="email[]"
                    value="{{ $email }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="Masukkan alamat email">

                {{-- Tombol hapus hanya muncul jika bukan input pertama --}}
                @if ($index > 0)
                    <button type="button"
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 text-lg"
                        onclick="this.closest('.relative').remove()">×</button>
                @endif
            </div>
        @endforeach
    </div>

    <button type="button" onclick="addEmailField()"
        class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium">
        + Tambah Email
    </button>

    <p class="text-sm text-gray-500 mt-2">Anda dapat menambahkan lebih dari satu email.</p>
</div>

<script>
function addEmailField() {
    const container = document.getElementById('email-inputs');
    
    const wrapper = document.createElement('div');
    wrapper.className = 'relative';

    const input = document.createElement('input');
    input.type = 'email';
    input.name = 'email[]';
    input.placeholder = 'Masukkan email tambahan';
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
