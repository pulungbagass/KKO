@extends('index')

@section('title', 'Profile KKO')

@section('content')

    <section class="bg-white min-h-screen py-5 px-6 md:px-12">
        <div class="max-w-5xl mx-auto space-y-12">
            <!-- Apa Itu -->
            <div class="text-center md:text-left space-y-4">
                <h2 class="text-3xl font-bold text-neutral-800">📚 Apa Itu KKO PAUD?</h2>
                <p class="text-base text-neutral-600 leading-relaxed">
                    KKO PAUD Kota Semarang adalah wadah <span class="font-medium text-sky-700">Kelompok Kerja Operator
                        PAUD</span> yang bertugas mendukung pendataan, pelaporan, dan administrasi pendidikan usia dini
                    dengan pemanfaatan teknologi informasi. Kami juga berkomitmen meningkatkan kapasitas dan profesionalisme
                    operator dalam bidang TIK.
                </p>
            </div>

            <!-- Card Visi, Misi, Tujuan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Visi -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <h3 class="text-lg font-bold text-neutral-800 mb-3">🎯 Visi Kami</h3>
                    <p class="text-sm text-neutral-700 leading-relaxed">
                        Mewujudkan Kelompok Kerja Operator PAUD yang <span class="font-semibold text-sky-700">Handal, Solid,
                            dan Berkualitas</span> dalam pengelolaan administrasi sekolah berbasis IPTEK.
                    </p>
                </div>

                <!-- Misi -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <h3 class="text-lg font-bold text-neutral-800 mb-3">🚀 Misi Kami</h3>
                    <ul class="list-disc list-inside text-sm text-neutral-700 space-y-2 text-left">
                        <li>Meningkatkan profesionalisme SDM operator sekolah dalam bidang TIK</li>
                        <li>Membangun jaringan komunikasi dan informasi</li>
                        <li>Menjamin mitra kerja dengan pemangku kepentingan</li>
                        <li>Penyampaian informasi secara cepat, tepat, akurat, dan dapat dipercaya</li>
                        <li>Meningkatkan validitas data dan persaudaraan dalam bekerja: baik, jujur, amanah, dan solidaritas
                        </li>
                        <li>Mewujudkan satu nusa, satu bangsa, satu bahasa, dan satu data yang berkualitas</li>
                    </ul>
                </div>

                <!-- Tujuan -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <h3 class="text-lg font-bold text-neutral-800 mb-3">🎯 Tujuan Kami</h3>
                    <ul class="list-disc list-inside text-sm text-neutral-700 space-y-2 text-left">
                        <li>Menjembatani antara pihak sekolah dengan instansi yang terkait</li>
                        <li>Meningkatkan kinerja operator sekolah dalam bidang administrasi sekolah</li>
                        <li>Menyajikan data yang valid serta dapat dipercaya</li>
                        <li>Memperkenalkan keberadaan sekolah</li>
                        <li>Mempercepat penyajian data sekolah</li>
                    </ul>
                </div>
            </div>

            <!-- CTA -->
            <div class="pt-6 text-center">
                <p class="text-sm text-slate-600">
                    <span class="font-semibold ">Daftar dan bergabung bersama kami</span>
                    <a href="{{ route('nav.kontak') }}"
                        class="text-indigo-600 font-semibold underline hover:text-indigo-800 ml-1">
                        Gabung Sekarang!
                    </a>
                </p>
            </div>
        </div>
    </section>

    <span class="block h-px bg-gradient-to-r xl:mx-20 sm:mx-7 mx-5 from-sky-200 via-sky-300 to-sky-200 my-12"></span>



    <section id="struktur-organisasi" class="mt-16 py-12 px-4 bg-white">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-sky-700 mb-12 tracking-wide">Struktur Organisasi</h2>

            <!-- Grid Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Pembina -->
                <div class="flex flex-col items-center">
                    <div
                        class="w-32 h-40 overflow-hidden rounded-lg border-4 border-sky-300 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <img src="/img/pengurus/Dyah.jpg" alt="Dyah Ratna Harimurti" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mt-4">Pembina</h3>
                    <p class="text-sm text-sky-600">Dyah Ratna Harimurti, S.Sos., M.AP.</p>
                </div>

                <!-- Ketua Umum -->
                <div class="flex flex-col items-center">
                    <div
                        class="w-32 h-40 overflow-hidden rounded-lg border-4 border-sky-300 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <img src="/img/pengurus/viveno.jpg" alt="Viveno Susilo" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mt-4">Ketua Umum</h3>
                    <p class="text-sm text-sky-600">Viveno Susilo, S.E.</p>
                </div>

                <!-- Ketua Harian -->
                <div class="flex flex-col items-center">
                    <div
                        class="w-32 h-40 overflow-hidden rounded-lg border-4 border-sky-300 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <img src="/img/pengurus/murgiyanti.jpg" alt="Murgiyanti" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mt-4">Ketua Harian</h3>
                    <p class="text-sm text-sky-600">Murgiyanti, S.Pd., M.Pd.</p>
                </div>
            </div>

            <!-- Sekretaris & Bendahara -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-16">
                <!-- Sekretaris -->
                <div class="bg-sky-50 rounded-lg p-6  transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <h4 class="text-lg font-semibold text-slate-800 mb-4 text-center">Sekretaris</h4>
                    <div class="flex justify-center gap-4 mb-4">
                        <img src="/img/pengurus/dewi.jpg" alt="Dewi"
                            class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm hover:scale-105 transition">
                        <img src="/img/pengurus/arwan.jpg" alt="Arwan"
                            class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm hover:scale-105 transition">
                    </div>
                    <ul class="text-sm text-sky-600 text-center space-y-1">
                        <li>Dewi Sulistyowati, S.Pd</li>
                        <li>Arwan Setyo Edi</li>
                    </ul>
                </div>

                <!-- Bendahara -->
                <div class="bg-sky-50 rounded-lg p-6 transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <h4 class="text-lg font-semibold text-slate-800 mb-4 text-center">Bendahara</h4>
                    <div class="flex justify-center gap-4 mb-4">
                        <img src="/img/pengurus/ridhokhah.jpg" alt="Ridhokhah"
                            class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm hover:scale-105 transition">
                        <img src="/img/pengurus/dhanu.jpg" alt="Dhanu"
                            class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm hover:scale-105 transition">
                    </div>
                    <ul class="text-sm text-sky-600 text-center space-y-1">
                        <li>Ridhokhah, S.Pd</li>
                        <li>Dhanu Anggoro</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>



    <section id="departemen-organisasi" class="mt-20 py-10 px-4 bg-sky-50">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-2xl font-bold text-sky-700 mb-10 tracking-wide">Bidang-Bidang</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

                <!-- Departemen TIK -->
                <div
                    class="bg-white rounded-lg border border-sky-200 p-6  transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">TIK</h3>
                    <div class="space-y-4">
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/wisnu_wijaya.JPG" alt="Wisnu Wijaya"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Wisnu Wijaya, S.Ak</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/novi.jpg" alt="Novi Prastopo"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Novi Prastopo</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/aslamiyah.jpg" alt="Aslamiyah"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Aslamiyah, S.HI</p>
                        </div>
                    </div>
                </div>

                <!-- Departemen Organisasi -->
                <div
                    class="bg-white rounded-lg border border-sky-200 p-6  transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Organisasi</h3>
                    <div class="space-y-4">
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/muhammadainun.JPG" alt="Muhammad Aiun"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Muhammad Aiun Na’im, S.Pd</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/sriwidodo.JPG" alt="Sriwidodo"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Sriwidodo</p>
                        </div>
                    </div>
                </div>

                <!-- Departemen Humas -->
                <div
                    class="bg-white rounded-lg border border-sky-200 p-6  transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Humas</h3>
                    <div class="space-y-4">
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/budi_rahayu.JPG" alt="Budi Rahayu"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Budi Rahayu, S.E</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/herni .JPG" alt="Herni"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Herni, S.Pd</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/indah.JPG" alt="Indah Roostiorini"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Indah Roostiorini, A.Md</p>
                        </div>
                    </div>
                </div>

                <!-- Departemen Sosial, Ekonomi & Kemasyarakatan -->
                <div
                    class="bg-white rounded-lg border border-sky-200 p-6  transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Sosial, Ekonomi & Kemasyarakatan</h3>
                    <div class="space-y-4">
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/niken.JPG" alt="Niken Lestari"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Niken Lestari, S.Pd</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/suyati.jpg" alt="Suyati"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Suyati, S.Pd</p>
                        </div>
                    </div>
                </div>

                <!-- Departemen Pendidikan & Pelatihan -->
                <div
                    class="bg-white rounded-lg border border-sky-200 p-6  transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Pendidikan & Pelatihan</h3>
                    <div class="space-y-4">
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/khlara.jpg" alt="Khlara Martina"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Khlara Martina Sagana, S.Psi</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <img src="/img/pengurus/susi.JPG" alt="Susi Dewi"
                                class="w-24 h-32 object-cover rounded-md border-2 border-sky-300 shadow-sm transition-transform duration-300 hover:scale-105">
                            <p class="mt-2 text-sky-600 text-sm">Susi Dewi, S.Pd</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
