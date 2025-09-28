@extends('index')

@section('title', 'Add Event')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between mb-10">
        @include('tamplate.adminNav')
        {!! \App\Helpers\Flasher::render() !!}

        <form action="{{ route('addevent') }}" method="POST" enctype="multipart/form-data"
            class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md space-y-6 border border-neutral-200 mt-10">
            @csrf

            <h2 class="text-2xl font-semibold text-neutral-800 border-b pb-2">📝 Formulir Acara</h2>

            <!-- Judul & Tagline -->
            <div class="space-y-4">
                <div>
                    <label for="judul" class="block text-sm font-medium text-neutral-800">Judul Acara <span
                        class="text-red-500">*</span></label>
                    <input type="text" name="judul" id="judul" required
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                </div>
                <div>
                    <label for="tagline" class="block text-sm font-medium text-neutral-800">Tagline</label>
                    <input type="text" name="tagline" id="tagline"
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md text-sm italic focus:ring-2 focus:ring-neutral-500">
                </div>
            </div>

            <!-- Jenis & Waktu -->
            <div class="space-y-4">
                <div>
                    <label for="jenis_acara" class="block text-sm font-medium text-neutral-800">Jenis Acara <span
                        class="text-red-500">*</span></label>
                    <input type="text" name="jenis_acara" id="jenis_acara" required
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="waktu_mulai" class="block text-sm font-medium text-neutral-800">Waktu Mulai <span
                        class="text-red-500">*</span></label>
                        <input type="time" name="waktu_mulai" id="waktu_mulai" required
                            class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                    </div>
                    <div>
                        <label for="waktu_selesai" class="block text-sm font-medium text-neutral-800">Waktu Selesai</label>
                        <input type="time" name="waktu_selesai" id="waktu_selesai"
                            class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                    </div>
                </div>
            </div>

            <!-- Tanggal -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-neutral-800">Tanggal Mulai <span
                        class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" required
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                </div>
                <div>
                    <label for="tanggal_selesai" class="block text-sm font-medium text-neutral-800">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                </div>
            </div>

            <!-- Lokasi -->
            <div>
                <label for="lokasi" class="block text-sm font-medium text-neutral-800">Lokasi Acara <span
                        class="text-red-500">*</span></label>
                <input type="text" name="lokasi" id="lokasi" required
                    class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-neutral-800">Deskripsi Acara <span
                        class="text-red-500">*</span></label>
                <textarea name="deskripsi" id="deskripsi" rows="5" required
                    class="w-full px-4 py-2 border border-neutral-300 rounded-md text-sm focus:ring-2 focus:ring-neutral-500"></textarea>
            </div>

            <!-- Aktivitas Lomba -->
            <div x-data="{ aktivitas: [''] }" class="mb-6">
                <label class="block text-sm font-semibold text-neutral-800 mb-2">Aktivitas Acara <span
                        class="text-red-500">*</span></label>

                <template x-for="(item, index) in aktivitas" :key="index">
                    <div class="relative">
                        <input type="text" name="aktivitas_lomba[]" x-model="aktivitas[index]"
                            placeholder="Contoh: Membuat Poster Digital"
                            class="w-full mb-2 px-4 py-2 pr-10 border border-neutral-300 rounded-md focus:ring-2 focus:ring-sky-500" />

                        <!-- Tombol Hapus -->
                        <button type="button" @click="aktivitas.splice(index, 1)" x-show="aktivitas.length > 1"
                            class="absolute top-2 right-2 text-neutral-400 hover:text-red-500 transition"
                            title="Hapus aktivitas">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </template>

                <!-- Tombol Tambah -->
                <button type="button" @click="aktivitas.push('')"
                    class="mt-2 inline-flex items-center gap-2 px-3 py-2 bg-sky-100 text-sky-700 rounded-md border border-sky-300 hover:bg-sky-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Aktivitas
                </button>
            </div>



            <!-- Link -->
            <div class="space-y-4">
                <div>
                    <label for="link_juknis" class="block text-sm font-medium text-neutral-800">Link Juknis (Google
                        Drive) <span
                        class="text-red-500">*</span></label>
                    <input type="url" name="link_juknis" id="link_juknis"
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                </div>
                <div>
                    <label for="link_pendaftaran" class="block text-sm font-medium text-neutral-800">Link
                        Pendaftaran <span
                        class="text-red-500">*</span></label>
                    <input type="url" name="link_pendaftaran" id="link_pendaftaran" required
                        class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
                </div>
            </div>

            <!-- Benefit Juara -->
            <div x-data="{ benefit: [''] }" class="mb-6">
                <label class="block text-sm font-semibold text-neutral-800 mb-2">Benefit Juara <span
                        class="text-red-500">*</span></label>

                <template x-for="(item, index) in benefit" :key="index">
                    <div class="relative">
                        <input type="text" name="benefit[]" x-model="benefit[index]"
                            placeholder="Contoh: Sertifikat Juara"
                            class="w-full mb-2 px-4 py-2 pr-10 border border-neutral-300 rounded-md focus:ring-2 focus:ring-sky-500" />

                        <!-- Tombol Hapus -->
                        <button type="button" @click="benefit.splice(index, 1)" x-show="benefit.length > 1"
                            class="absolute top-2 right-2 text-neutral-400 hover:text-red-500 transition"
                            title="Hapus benefit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </template>

                <!-- Tombol Tambah -->
                <button type="button" @click="benefit.push('')"
                    class="mt-2 inline-flex items-center gap-2 px-3 py-2 bg-sky-100 text-sky-700 rounded-md border border-sky-300 hover:bg-sky-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Benefit
                </button>
            </div>


            <!-- Gambar -->
            <div>
                <label for="gambar" class="block text-sm font-medium text-neutral-800">Gambar Acara <span
                        class="text-red-500">*</span></label>
                <input type="file" name="gambar" id="gambar" accept="image/*"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-md focus:ring-2 focus:ring-neutral-500">
            </div>

            <!-- Tombol -->
            <div class="pt-4">
                <button type="submit"
                    class="bg-neutral-800 hover:bg-neutral-900 text-white px-6 py-2 rounded-md transition duration-200">
                    Simpan Acara
                </button>
            </div>
        </form>
    </section>

@endsection
