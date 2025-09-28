@extends('index')

@section('title', 'Add Galeri')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        @include('tamplate.adminNav')

        <div class="max-w-3xl mx-auto bg-white mt-10 p-8 rounded-xl shadow-lg" x-data="galeriForm(@json($kategoriList))">
            {!! \App\Helpers\Flasher::render() !!}
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">🖼️ Tambah Galeri</h2>

            <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Kategori --}}
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="kategori" id="kategori" x-model="kategoriInput" @input="filterKategori"
                        placeholder="ex: Kegiatan" list="kategori-suggestions"
                        class="w-full p-2 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required maxlength="255" autocomplete="off">
                    <datalist id="kategori-suggestions">
                        <template x-for="item in filteredKategori" :key="item">
                            <option :value="item"></option>
                        </template>
                    </datalist>
                    @error('kategori')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                        class="w-full p-2 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div x-data="gambarPreview">
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>
                    <input type="file" name="gambar[]" id="gambar" multiple accept=".jpg,.jpeg,.png" x-ref="input"
                        @change="handleFiles($event)"
                        class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0 file:text-sm file:font-semibold
                          file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 5MB per file.</p>
                    @error('gambar')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    @error('gambar.*')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Preview --}}
                    <template x-if="files.length">
                        <div class="mt-4 grid grid-cols-2 md:grid-cols-3 gap-4">
                            <template x-for="(file, index) in files" :key="file.name + index">
                                <div class="relative group">
                                    <img :src="URL.createObjectURL(file)"
                                        class="rounded-lg shadow-md object-cover h-32 w-full" alt="Preview">
                                    <p class="text-xs text-center mt-1 truncate" x-text="file.name"></p>

                                    {{-- Tombol Hapus --}}
                                    <button type="button" @click="remove(index)"
                                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition opacity-0 group-hover:opacity-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                {{-- Submit --}}
                <div class="pt-4">
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        💾 Simpan Galeri
                    </button>
                </div>
            </form>
        </div>

        <script>
            function galeriForm(kategoriList) {
                return {
                    kategoriInput: '',
                    filteredKategori: kategoriList,
                    filterKategori() {
                        const keyword = this.kategoriInput.toLowerCase();
                        this.filteredKategori = kategoriList.filter(k => k.toLowerCase().includes(keyword));
                    }
                }
            }

            const gambarPreview = {
                files: [],
                handleFiles(event) {
                    this.files = Array.from(event.target.files);
                },
                remove(index) {
                    this.files.splice(index, 1);
                    // Optional: reset input if needed
                    if (this.files.length === 0) {
                        this.$refs.input.value = '';
                    }
                }
            }
        </script>


    </section>
@endsection
