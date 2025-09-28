@extends('index')

@section('title', 'Edit Galeri')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        @include('tamplate.adminNav')

        <div x-data="{ editMode: false }" class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md space-y-6">
            {!! \App\Helpers\Flasher::render() !!}
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ $judul }}</h2>

                <button onclick="window.history.back()"
                    class="inline-flex items-center cursor-pointer justify-center w-8 h-8 bg-gray-200 text-gray-600 rounded-full hover:bg-gray-300 focus:outline-none"
                    title="Kembali">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>


            {{-- Form --}}
            <form id="galeriForm" action="{{ route('galeri.update', $galeri->id) }}" method="POST"
                enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Kategori --}}
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" data-original="{{ $galeri->kategori }}" name="kategori" id="kategori"
                        value="{{ $galeri->kategori }}" disabled
                        class="w-full p-2 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-100 cursor-not-allowed">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea data-original="{{ $galeri->deskripsi }}" name="deskripsi" id="deskripsi" rows="4" disabled
                        class="w-full p-2 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-100 cursor-not-allowed">{{ $galeri->deskripsi }}</textarea>
                </div>

                {{-- Gambar Preview --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini</label>
                    <div id="previewContainer" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach ($galeri->gambar as $index => $gambar)
                            <div
                                class="preview-item relative bg-white rounded-lg shadow-md overflow-hidden ring-1 ring-neutral-300">
                                <img src="{{ asset('storage/' . $gambar->path) }}" alt="Gambar"
                                    class="object-cover h-32 w-full transition duration-300 hover:scale-105">

                                <div class="px-2 py-1 bg-white text-xs text-center truncate border-t border-gray-200">
                                    {{ basename($gambar->path) }}
                                </div>

                                {{-- Tombol Hapus Preview --}}
                                <button type="button"
                                    class="remove-preview absolute top-2 right-2 bg-red-600 text-white rounded-full px-2 py-1 text-xs shadow hover:bg-red-700 hidden"
                                    data-index="{{ $index }}">
                                    ❌
                                </button>

                                {{-- Hidden input untuk tracking gambar yang masih aktif --}}
                                <input type="hidden" name="gambar_aktif[]" value="{{ $gambar->id }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Upload Gambar Baru --}}
                <div id="uploadSection" class="hidden">
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Tambah Gambar Baru</label>
                    <input type="file" name="gambar[]" multiple accept=".jpg,.jpeg,.png"
                        class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
        file:rounded-md file:border-0 file:text-sm file:font-semibold
        file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 5MB per file.</p>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex gap-4 pt-4">
                    <button type="button" id="editToggle"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        ✏️ Edit
                    </button>

                    <div id="editActions" class="hidden flex gap-4">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            ✅ Update
                        </button>
                        <button type="button" id="cancelEdit"
                            class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                            ❌ Batal
                        </button>
                    </div>
                </div>
            </form>


            <script>
                // DOM references
                const editToggle = document.getElementById('editToggle');
                const cancelEdit = document.getElementById('cancelEdit');
                const editActions = document.getElementById('editActions');
                const kategoriInput = document.getElementById('kategori');
                const deskripsiInput = document.getElementById('deskripsi');
                const uploadSection = document.getElementById('uploadSection');
                const previewContainer = document.getElementById('previewContainer');

                // Simpan nilai asli input
                const originalKategori = kategoriInput.value;
                const originalDeskripsi = deskripsiInput.value;

                // Simpan HTML asli preview gambar
                const originalPreviewHTML = previewContainer.innerHTML;

                // Fungsi toggle mode edit
                function toggleEdit(state) {
                    kategoriInput.disabled = !state;
                    deskripsiInput.disabled = !state;

                    kategoriInput.classList.toggle('cursor-not-allowed', !state);
                    deskripsiInput.classList.toggle('cursor-not-allowed', !state);

                    uploadSection.classList.toggle('hidden', !state);
                    editActions.classList.toggle('hidden', !state);
                    editToggle.classList.toggle('hidden', state);

                    // Tampilkan atau sembunyikan tombol hapus gambar
                    document.querySelectorAll('.remove-preview').forEach(btn => {
                        btn.classList.toggle('hidden', !state);
                    });
                }

                // Fungsi bind ulang tombol hapus gambar
                function bindDeleteButtons() {
                    document.querySelectorAll('.remove-preview').forEach(button => {
                        button.addEventListener('click', function() {
                            const previewItem = this.closest('.preview-item');
                            previewItem.remove();
                        });
                    });
                }

                // Aktifkan mode edit
                editToggle.addEventListener('click', () => toggleEdit(true));

                // Batalkan edit dan reset semua
                cancelEdit.addEventListener('click', () => {
                    // Reset input ke nilai awal
                    kategoriInput.value = originalKategori;
                    deskripsiInput.value = originalDeskripsi;

                    // Reset preview gambar
                    previewContainer.innerHTML = originalPreviewHTML;

                    // Re-bind tombol hapus
                    bindDeleteButtons();

                    // Nonaktifkan mode edit
                    toggleEdit(false);
                });

                // Bind awal tombol hapus
                bindDeleteButtons();
            </script>

        </div>
    </section>
@endsection
