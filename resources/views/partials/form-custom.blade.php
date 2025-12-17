@php
$customForm = optional($layanan->formLayanans)->firstWhere('nama_form', 'custom');

$files = [];

if ($customForm) {
    $options = $customForm->options;

    // Pastikan hasil cast JSON terbaca benar
    if (is_string($options)) {
        $decoded = json_decode($options, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $options = $decoded;
        }
    }

    // Ambil daftar file dari hasil decode
    if (is_array($options) && isset($options['files'])) {
        $files = $options['files'];
    }
}
@endphp

<div>
    <p class="text-gray-600 text-sm mb-1 italic">Tidak punya file/desain?</p>
    <div class="flex items-center space-x-2 mb-4">
        <input type="checkbox" id="custom" name="custom" value="1"
            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400">
        <label for="custom" class="text-gray-800 font-semibold text-base">
            Pesan dengan desain custom
        </label>
    </div>

    <div id="custom-options" class="hidden mt-4 space-y-4">
        <h3 class="text-sm font-semibold text-gray-700">Pilih salah satu desain custom:</h3>
        
        @if(count($files))
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($files as $file)
                    @php
                        $imgUrl = is_array($file) && isset($file['url'])
                            ? $file['url']
                            : asset('uploads/custom/' . (is_array($file) ? $file['name'] : $file));
                        $imgName = is_array($file) ? ($file['name'] ?? 'Desain') : $file;
                    @endphp

                    <label class="relative cursor-pointer group">
                        <input type="radio" name="selected_custom" 
                            value="{{ $imgName }}"
                            class="absolute top-2 left-2 h-4 w-4 text-indigo-600 focus:ring-indigo-500 z-10">

                        <!-- Gambar tidak bisa diklik untuk zoom -->
                        <div class="border border-gray-300 rounded-xl overflow-hidden shadow-sm group-hover:shadow-md transition relative">
                            <img src="{{ $imgUrl }}" 
                                alt="Desain Custom"
                                class="w-full h-36 object-cover select-none pointer-events-none">

                            <!-- Icon zoom (hanya ini yang bisa di-klik) -->
                            <button type="button" 
                                onclick="openZoom('{{ $imgUrl }}')" 
                                class="absolute bottom-2 right-2 bg-black/50 text-white rounded-full p-1 
                                       opacity-0 group-hover:opacity-100 transition cursor-pointer">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            </button>
                        </div>

                        <p class="text-xs text-center mt-2 font-medium text-gray-700">
                            {{ pathinfo($imgName, PATHINFO_FILENAME) }}
                        </p>
                    </label>
                @endforeach
            </div>
        @else
            <div class="text-gray-500 italic text-sm">Belum ada desain custom tersedia.</div>
        @endif
    </div>
</div>

<!-- === Modal zoom preview === -->
<style>
  #zoomModal { display: none; }
  #zoomModal.active { display: flex; }

  #zoomImage {
    max-width: 90vw;
    max-height: 90vh;
    object-fit: contain;
    transition: transform 0.3s ease;
    cursor: zoom-in;
  }

  #zoomModal .overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.75);
    backdrop-filter: blur(2px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 50;
  }

  #zoomModal .close-btn {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(255,255,255,0.85);
    border: none;
    border-radius: 9999px;
    padding: 0.5rem;
    cursor: pointer;
    transition: 0.2s;
  }
  #zoomModal .close-btn:hover { background: white; }
</style>

<div id="zoomModal">
  <div class="overlay">
    <button type="button" class="close-btn" onclick="closeZoom(event)">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <img id="zoomImage" src="" alt="Preview">
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('custom');
    const customOptions = document.getElementById('custom-options');
    checkbox.addEventListener('change', function () {
        customOptions.classList.toggle('hidden', !this.checked);
    });
});

let isZoomed = false;

function openZoom(url) {
  const modal = document.getElementById('zoomModal');
  const image = document.getElementById('zoomImage');
  image.src = url;
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
  isZoomed = false;
  image.style.transform = 'scale(1)';
  image.style.cursor = 'zoom-in';
}

function closeZoom(e) {
  e?.preventDefault();
  const modal = document.getElementById('zoomModal');
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

// Klik di luar gambar untuk menutup
document.addEventListener('click', function (e) {
  const modal = document.getElementById('zoomModal');
  if (!modal.classList.contains('active')) return;
  const overlay = modal.querySelector('.overlay');
  if (e.target === overlay) closeZoom(e);
});

// ESC untuk menutup modal
document.addEventListener('keydown', function (e) {
  const modal = document.getElementById('zoomModal');
  if (e.key === 'Escape' && modal.classList.contains('active')) closeZoom(e);
});

// Double-click untuk zoom in/out manual
document.addEventListener('DOMContentLoaded', function () {
  const image = document.getElementById('zoomImage');
  image.addEventListener('dblclick', function () {
    if (!isZoomed) {
      image.style.transform = 'scale(1.8)';
      image.style.cursor = 'zoom-out';
    } else {
      image.style.transform = 'scale(1)';
      image.style.cursor = 'zoom-in';
    }
    isZoomed = !isZoomed;
  });
});
</script>
