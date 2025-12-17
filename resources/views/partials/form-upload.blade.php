<div id="upload-section">
    <label class="block font-medium text-gray-700 mb-2">Upload File</label>

    <div class="flex flex-col sm:flex-row sm:items-start sm:space-x-3 space-y-2 sm:space-y-0">
        <label for="upload_file"
            class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg cursor-pointer transition duration-150 ease-in-out w-max">
            Pilih File
        </label>

        <div class="max-w-full sm:max-w-[60%] overflow-y-auto text-sm text-gray-700 bg-gray-100 px-3 py-2 rounded-md border border-gray-300">
            <ul id="file_list" class="list-disc pl-5 space-y-1">
                <li class="text-gray-500">Belum ada file dipilih</li>
            </ul>
        </div>
    </div>

    <input id="upload_file" name="upload_file[]" type="file" class="hidden" multiple
        accept=".jpg,.jpeg,.png,.pdf"
        onchange="validateAndListFiles(this)" />

    <p id="upload_note" class="text-sm text-gray-500 mt-2">
        Silakan unggah 1 atau lebih file desain Anda dalam format JPG, PNG, atau PDF (maks. 5MB per file).
    </p>
</div>

<script>
let selectedFiles = [];

function validateAndListFiles(input) {
    const maxSizeMB = 5;
    const fileList = document.getElementById('file_list');
    selectedFiles = [];

    if (!input.files.length) {
        fileList.innerHTML = '<li class="text-gray-500">Belum ada file dipilih</li>';
        return;
    }

    const files = Array.from(input.files);
    const oversized = files.filter(f => f.size > maxSizeMB * 1024 * 1024);

    if (oversized.length > 0) {
        alert(`File "${oversized[0].name}" melebihi batas ${maxSizeMB}MB. Silakan pilih file yang lebih kecil.`);
        input.value = '';
        fileList.innerHTML = '<li class="text-gray-500">Belum ada file dipilih</li>';
        return;
    }

    selectedFiles = files;
    renderFileList();
}

function renderFileList() {
    const fileList = document.getElementById('file_list');
    fileList.innerHTML = '';

    if (selectedFiles.length === 0) {
        fileList.innerHTML = '<li class="text-gray-500">Belum ada file dipilih</li>';
        return;
    }

    selectedFiles.forEach((file, index) => {
        const li = document.createElement('li');
        li.className = 'relative';

        const wrapper = document.createElement('div');
        wrapper.className = 'pr-6';

        const nameSpan = document.createElement('span');
        nameSpan.textContent = file.name;
        nameSpan.className = 'block';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.innerHTML = '×';
        removeBtn.className = 'absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 text-lg';
        removeBtn.onclick = function () {
            selectedFiles.splice(index, 1);
            renderFileList();
        };

        wrapper.appendChild(nameSpan);
        li.appendChild(wrapper);
        li.appendChild(removeBtn);
        fileList.appendChild(li);
    });
}

document.addEventListener("DOMContentLoaded", function () {
    const customCheckbox = document.getElementById("custom");
    const uploadNote = document.getElementById("upload_note");

    if (customCheckbox && uploadNote) {
        customCheckbox.addEventListener("change", function () {
            if (this.checked) {
                uploadNote.textContent = "Anda memilih desain custom — silakan upload gambar pendukung seperti logo, ikon, atau referensi desain jika ada.";
                uploadNote.classList.add("text-indigo-600", "font-medium");
            } else {
                uploadNote.textContent = "Silakan unggah 1 atau lebih file desain Anda dalam format JPG, PNG, atau PDF (maks. 5MB per file).";
                uploadNote.classList.remove("text-indigo-600", "font-medium");
            }
        });
    }
});
</script>
