@extends('index')

@section('title', 'Home')

@section('content')
    <!-- 🏠 Home Section -->
    <section id="home" class="section flex flex-col items-center justify-center px-6">

        <!-- Carousel slider images -->
        <div id="controls-carousel" class="relative w-full mt-6" data-carousel="static">
            <!-- Carousel wrapper -->
            <div class="relative h-70 overflow-hidden rounded-lg md:h-100">
                <!-- Item -->
                <div data-carousel-item class="hidden relative h-96 opacity-100 transition-opacity duration-700 ease-in-out"
                    data-carousel-item>
                    <img src="{{ asset('/img/foto1.JPG') }}"
                        class="absolute top-1/2 left-1/2 w-fit -translate-x-1/2 -translate-y-1/2 object-contain"
                        alt="..." />
                </div>
                <!-- Item -->
                <div data-carousel-item class="hidden relative h-96 opacity-100 transition-opacity duration-700 ease-in-out"
                    data-carousel-item>
                    <img src="{{ asset('/img/foto2.JPG') }}"
                        class="absolute top-1/2 left-1/2 w-fit -translate-x-1/2 -translate-y-1/2 object-contain"
                        alt="..." />
                </div>
                <!-- Item -->
                <div data-carousel-item class="hidden relative h-96 opacity-100 transition-opacity duration-700 ease-in-out"
                    data-carousel-item>
                    <img src="{{ asset('/img/foto3.JPG') }}"
                        class="absolute top-1/2 left-1/2 w-fit -translate-x-1/2 -translate-y-1/2 object-contain"
                        alt="..." />
                </div>
            </div>

            <!-- Slider controls -->
            <!-- Slider controls (visible on hover, hidden on mobile) -->
            <button type="button"
                class="hidden md:flex group-hover:flex absolute top-1/2 left-4 -translate-y-1/2 z-30 items-center justify-center w-10 h-10 rounded-full bg-white shadow-md hover:bg-blue-100 transition duration-200 focus:outline-none"
                data-carousel-prev>
                <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 1 1 5l4 4" />
                </svg>
                <span class="sr-only">Previous</span>
            </button>

            <button type="button"
                class="hidden md:flex group-hover:flex absolute top-1/2 right-4 -translate-y-1/2 z-30 items-center justify-center w-10 h-10 rounded-full bg-white shadow-md hover:bg-blue-100 transition duration-200 focus:outline-none"
                data-carousel-next>
                <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
                <span class="sr-only">Next</span>
            </button>
        </div>


        <!-- Flasher Section -->
        <div class="w-full max-w-3xl mx-auto  px-4 py-3 text-sm font-medium">
            {!! \App\Helpers\Flasher::render() !!}
        </div>

        <!-- Judul Utama -->
        <div class="judul w-full text-center mb-12 px-4 py-8 bg-sky-50 rounded-xl shadow-md">
            <h1
                class="text-3xl md:text-5xl font-heading text-sky-900 mb-3 md:mb-5 underline decoration-sky-400 decoration-2">
                Selamat Datang di KKO PAUD KOTA Semarang
            </h1>
            <p class="text-base md:text-xl text-sky-500 font-sans tracking-wide">
                Kelompok Kerja Operator PAUD KOTA Semarang
            </p>
        </div>



        <!-- Konten Utama -->
        <div
            class="content flex flex-col mb-7 md:flex-row items-start md:items-center justify-center gap-8 w-full max-w-6xl">
            <!-- 📝 Intro (Kiri) -->

            <div class="intro md:w-2/3 w-full">
                <h2 class="text-4xl font-heading font-semibold text-center md:text-left mb-5 text-sky-800">
                    Viveno Susilo S.E
                </h2>

                <div
                    class="text-left text-base md:text-lg leading-relaxed indent-8 bg-sky-50 p-6 rounded-xl shadow-md text-sky-800">
                    {{-- isi --}}
                    <p class="mb-4">
                        Assalamu’alaikum warahmatullahi wabarakatuh, Salam Sejahtera bagi kita semua, Namo Buddhaya,
                        Om Swastiastu Om,
                        Salam Kebajikan,
                        Puji syukur kepada Tuhan yang maha kuasa atas segala rahmat dan berkat-NYA kepada kita
                        semua pengurus dan anggota KKO PAUD sehingga kita masih dapat berbagi, masih terus bekerja
                        cerdas demi kemajuan kita semua.
                    </p>

                    <!-- Scrollable hidden text -->
                    <div id="moreText"
                        class="hidden mt-4 max-h-[28rem] overflow-y-auto pr-2 scrollbar-hide rounded-lg bg-white p-4 border border-sky-200 shadow-sm text-sky-800">
                        {{-- isi --}}
                        <p class="space-y-4 text-sm md:text-base leading-relaxed">
                            Perkembangan dunia internet sangat pesat dan menjadi salah satu indikator kemajuan teknologi
                            informasi dan komunikasi di Indonesia. Hal ini terbukti dengan semakin meratanya akses internet
                            hingga ke pelosok desa. Internet sebagai media informasi super cepat sepertinya telah menjadi
                            salah satu kebutuhan pokok informasi bagi siapapun tanpa terkecuali.
                            <br><br>
                            Segala hal yang berbau teknologi menjadi senjata bagi Revolusi Industri 4.0.; Mengapa ? Revolusi
                            ini mengasumsikan adanya perubahan cara dari yang tradisional menuju modern. Singkatnya, segala
                            sesuatu yang kita kerjakan sangat bergantung pada teknologi dan algoritmanya masing-masing.
                            Semua orang dituntut untuk dapat mahir menggunakan teknologi.
                            <br><br>
                            Berkenaan dengan itu, sebagai organisasi yang memberikan perhatian penuh terhadap aspek
                            peningkatan Kompetensi TIK pada setiap kegiatan guru, Operator Sekolah,KS meluncurkan Website:
                            guna memenuhi kebutuhan akan informasi yang terkait dengan Dapodik, NISN, E-raport, NUPTK,
                            SIMPKB dan semua informasi seputar dunia pendidikan serta menjadi sarana komunikasi yang efektif
                            di era digital dan internet.
                            <br><br>
                            Harapan kami, dengan diluncurkannya website ini, KKO PAUD dapat menjadi sumber informasi yang
                            berkaitan dengan hal diatas. Melalui team IT yang ada di dalam KKO PAUD akan berusaha untuk
                            selalu update secara berkala sehingga pengguna dan masyarakat luas dapat melihat perkembangan
                            digitalisasi pendidikan.
                            <br><br>
                            Dukungan, masukan dan saran dari pengurus dan anggota KKO PAUD serta pengunjung website sangat
                            kami harapkan untuk menjadi bahan evaluasi bagi kami supaya terus menerus memberikan yang
                            terbaik di masa
                            mendatang.
                        </p>
                    </div>

                    <!-- Button -->
                    <button id="toggleButton" onclick="toggleText()"
                        class="mt-4 inline-block text-sky-600 hover:text-sky-800 hover:underline font-medium transition">
                        Lihat Lengkap...
                    </button>
                </div>
            </div>


            <!-- 🖼️ Logo (Kanan) -->
            <!-- 🖼️ Logo (Kanan) -->
            <div class="logo ml-25 md:w-1/3 flex justify-center items-center">
                <img src="{{ asset('img/pakVino.JPG') }}" alt="KKO Semarang Logo" loading="eager" fetchpriority="high"
                    decoding="async" class="w-56 h-auto border border-sky-200 rounded-xl shadow-md object-cover" />
            </div>
        </div>

        <?php
        $menuItems = [
            [
                'title' => 'DAPODIK',
                'url' => 'https://dapo.kemendikdasmen.go.id/',
                'logo' => '/img/Logo Dapodik PNG Transparan.png',
                'type' => 'img',
            ],
            [
                'title' => 'PTK DATADIK',
                'url' => 'https://sso.datadik.kemdikbud.go.id/app/4031C604-124C-4057-8631-99E0152C4C70',
                'logo' => '/img/Logo Dapodik PNG Transparan.png',
                'type' => 'img',
            ],
            [
                'title' => 'DP VERVAL',
                'url' => 'https://sso.data.kemdikbud.go.id/sys/login?appkey=348310f2-0262-4f5d-b7d1-41f92ecdca93',
                'label' => 'PD',
                'type' => 'text',
            ],
            [
                'title' => 'SP VERVAL',
                'url' => 'https://sso.data.kemdikbud.go.id/sys/login?appkey=D89692DC-6E26-4DAD-A174-A11B54DEC0BB',
                'label' => 'SP',
                'type' => 'text',
            ],
            [
                'title' => 'RUMAH BELAJAR',
                'url' => 'https://rumah.pendidikan.go.id/#/homepage',
                'logo' => '/img/rumah pendidikan.png',
                'type' => 'img',
            ],
            [
                'title' => 'GTK KEMENDIKBUD',
                'url' => 'https://gtk.belajar.kemendikdasmen.go.id/',
                'logo' => '/img/kemendikbut.png',
                'type' => 'img',
            ],
            [
                'title' => 'LINKTREE GTK',
                'url' => 'https://linktr.ee/gtk_kemdikbud',
                'logo' => '/img/linktree-logo-icon.webp',
                'type' => 'img',
            ],
            [
                'title' => 'SP DATADIK',
                'url' => 'https://sp.datadik.kemendikdasmen.go.id/',
                'logo' => '/img/Logo Dapodik PNG Transparan.png',
                'type' => 'img',
            ],
        ];
        ?>


        <!-- 📦 Menu Grid -->
        <div class="w-full py-10 bg-sky-50 rounded-xl shadow-md">
            <div class="max-w-6xl mx-auto px-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 justify-items-center">
                    <!-- 🔹 Menu Item -->
                    @foreach ($menuItems as $item)
                        <a href="{{ $item['url'] }}" target="_blank"
                            class="group flex flex-col w-40 items-center bg-sky-50 hover:bg-white p-5 rounded-xl border border-transparent shadow-sm transition-all duration-300 ease-in-out
           hover:-translate-y-1 hover:shadow-2xl hover:border-sky-300 transform-gpu will-change-transform">
                            @if ($item['type'] === 'img')
                                <img src="{{ $item['logo'] }}" alt="{{ $item['title'] }}"
                                    class="w-16 h-16 mb-3 object-contain transition-transform duration-300 group-hover:scale-105" />
                            @else
                                <h1
                                    class="w-16 h-16 pt-2 mb-3 text-center text-2xl font-bold text-sky-600 border-b-2 border-sky-400">
                                    {{ $item['label'] }}
                                </h1>
                            @endif
                            <h3 class="text-center text-sm font-medium text-sky-700 group-hover:text-sky-900 tracking-wide">
                                {{ $item['title'] }}
                            </h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

    </section>
    <section
        class="flex flex-col text-white min-h-screen items-center justify-center p-6 md:p-12 lg:p-16 gap-6">
        @include('public.galeri.song.index')
    </section>
@endsection
