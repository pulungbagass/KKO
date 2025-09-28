@extends('index')

@section('title', 'Aplikasi ARKAS')

@section('content')
    <section
        class="select-none mt-25 mb-40 px-6 py-10 bg-pink-100 border border-pink-300 rounded-lg shadow-md max-w-7xl  sm:mx-10 xl:mx-auto">
        <div class="flex flex-col md:flex-row  gap-8">

            <!-- KIRI: Logo, Info, Tombol Unduh -->
            <div class="flex-1 flex flex-col justify-between">
                <!-- Logo -->
                <div class="flex space-x-4 mb-6">
                    <img src="/img/kemendikbut.png" alt="Logo Dummy 1" class="w-16 h-16 object-contain" />
                    <img src="/img/ARKASAPPLOGO.png" alt="Logo Dummy 2" class="w-16 h-16 object-contain" />
                    <img src="/img/arkas2.png" alt="Logo Dummy 3" class="w-40 h-16 object-contain" />
                </div>

                <!-- Info Versi -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-pink-800 mb-2">ARKAS</h1>
                    <p class="text-base text-pink-700">Versi Aplikasi: <strong>4.2.9</strong></p>
                    <p class="text-base text-pink-700">Tanggal Rilis: <strong>24 Maret 2025</strong></p>
                    <p class="text-base text-pink-700">Sistem Operasi: <strong>Windows 8 / 10 / 11</strong></p>
                </div>

                <!-- Tombol Unduh dan Modal -->
                <div x-data="{ panduanDiunduh: false, showModal: false }" class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 relative">
                    <!-- Tombol Unduh Panduan -->
                    <a href="/download/Buku Panduan ARKAS 4 versi 4.2.8.pdf" download @click="panduanDiunduh = true"
                        class="block text-center bg-white border border-pink-300 text-blue-600  font-semibold py-2 px-4 rounded hover:bg-pink-50 transition">
                        📘 Unduh Buku Panduan
                    </a>

                    <!-- Tombol ARKAS 64 Bit -->
                    <a href="/download/Arkas-Setup-4.2.9-x64.exe"
                        :class="panduanDiunduh ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'"
                        @click.prevent="panduanDiunduh ? window.location.href = '/download/Arkas-Setup-4.2.9-x64.exe' : showModal = true"
                        class="block text-center bg-white border border-pink-300 text-blue-600  font-semibold py-2 px-4 rounded hover:bg-pink-50 transition">
                        💻 Unduh ARKAS 64 Bit
                    </a>

                    <!-- Tombol ARKAS 32 Bit -->
                    <a href="/download/Arkas-Setup-4.2.9.exe"
                        :class="panduanDiunduh ? 'cursor-pointer' : 'cursor-not-allowed opacity-50'"
                        @click.prevent="panduanDiunduh ? window.location.href = '/download/Arkas-Setup-4.2.9.exe' : showModal = true"
                        class="block text-center bg-white border border-pink-300 text-blue-600  font-semibold py-2 px-4 rounded hover:bg-pink-50 transition">
                        🖥️ Unduh ARKAS 32 Bit
                    </a>

                    <!-- Modal Soft Alert -->
                    <div x-show="showModal" x-transition
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                        <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm w-full text-center">
                            <h2 class="text-lg font-semibold text-pink-600 mb-2">Unduhan Ditolak</h2>
                            <p class="text-gray-700 mb-4">
                                Silakan unduh <span class="font-semibold text-blue-600">Buku Panduan</span> terlebih dahulu
                                sebelum mengunduh aplikasi ARKAS.
                            </p>
                            <button @click="showModal = false"
                                class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600 transition">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Link Tambahan -->
                <p class="text-center  font-medium">
                    Cek
                    <a href="#" onclick="toggleModal()" class="text-blue-600 underline">di sini</a>
                    untuk mencari tahu versi aplikasi yang cocok untuk perangkat Anda
                </p>
            </div>

            <!-- KANAN: Catatan Rilis -->
            <div class="flex-1 bg-white rounded-lg shadow-inner">
                <h2 class="bg-pink-900 rounded-t-lg px-7 py-7 text-white text-xl font-semibold mb-4">
                    Catatan Rilis Versi 4.2.9
                </h2>
                <ul class="p-10 list-disc list-inside space-y-3 text-base">
                    <li>Penambahan notifikasi <em>"Silakan perbarui aplikasi"</em> ketika melakukan aksi berbasis internet
                    </li>
                    <li>Penyesuaian tercatat PM pada output laporan BOS TA 2025 sesuai PMK No.13 Tahun 2024 & KMK No.91
                        Tahun 2024</li>
                    <li>Penambahan Tipe Laporan Buku Kas Umum (Tahunan) pada output laporan penatausahaan</li>
                </ul>
                <!-- Link Update Terbaru ARKAS -->
                <div class="mt-6 bg-white border border-pink-300 rounded-lg shadow-sm p-4 text-center">
                    <h3 class="text-lg font-semibold text-pink-700 mb-2">🔔 Update Terbaru ARKAS</h3>
                    <p class="text-sm text-gray-700 mb-3">Kunjungi halaman berikut untuk mendapatkan versi terbaru aplikasi
                        ARKAS dan informasi pembaruan resmi:</p>
                    <a href="https://arkas.kemendikdasmen.go.id/download/arkas4" target="_blank"
                        class="inline-block bg-pink-500 text-white font-medium px-4 py-2 rounded hover:bg-pink-600 transition">
                        🔗 Buka Halaman Update ARKAS
                    </a>
                </div>
            </div>
        </div>

        <!-- Modal Overlay -->
        <div id="modalOverlay"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 border border-pink-300 text-neutral-800 relative">
                <h2 class="text-lg font-bold text-pink-700 mb-4">Cara Cek Detail Sistem Operasi Perangkat</h2>
                <ol class="list-decimal list-inside space-y-2 text-sm">
                    <li>Klik logo Windows yang ada pada perangkat Anda atau tekan tombol Windows pada keyboard</li>
                    <li>Pilih <strong>Pengaturan (Settings)</strong></li>
                    <li>Pilih <strong>Sistem (System)</strong></li>
                    <li>Pilih <strong>Tentang (About)</strong></li>
                    <li>Lihat versi prosesor perangkat Anda apakah <strong>32 bit</strong> atau <strong>64 bit</strong> pada
                        bagian <em>Device Specifications</em></li>
                    <li>Lihat versi Windows yang terinstall pada perangkat Anda pada bagian <em>Windows Specifications</em>
                    </li>
                </ol>
                <button onclick="toggleModal()"
                    class="absolute top-2 right-2 text-pink-600 hover:text-pink-800 text-sm font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 cursor-pointer" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </section>


    <script>
        // Fungsi untuk toggle modal
        function toggleModal() {
            const modal = document.getElementById('modalOverlay');
            modal.classList.toggle('hidden');
        }
    </script>
@endsection
