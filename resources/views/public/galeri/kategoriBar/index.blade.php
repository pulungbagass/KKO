@extends('index')

@section('title', 'Galeri - ' . $kategoriAktif)

@section('content')

    <main class="bg-gradient-to-b from-neutral-100 to-white min-h-screen mb-10">
        <section id="galeri" class="py-16 bg-gradient-to-b from-white via-sky-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <div class="inline-block px-5 py-2 rounded-full bg-white border border-sky-200 shadow-sm mb-4">
                        <span class="text-sm font-medium text-sky-600 tracking-wide">📸 Dokumentasi Kegiatan</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-serif font-bold text-sky-800 tracking-tight mb-4">
                        Galeri KKO PAUD Kota Semarang
                    </h2>
                    <p class="text-sky-600 max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
                        Dokumentasi momen berharga dan inspiratif dari berbagai kegiatan KKO PAUD Semarang yang membangun
                        semangat kolaborasi dan kreativitas.
                    </p>
                </div>
            </div>
        </section>


        <!-- Kategori Horizontal -->
        <div id="kategoriBar"
            class="flex flex-nowrap overflow-x-scroll hide-scrollbar space-x-4 p-4 sticky top-16 z-10 bg-white/50 backdrop-blur-lg rounded-xl shadow-lg ring-1 ring-neutral-300 transition-all duration-1000 ">
            <a href="{{ route('nav.galeri') }}"
                class="flex items-center gap-2 px-5 py-2 bg-indigo-50 text-neutral-700 font-semibold rounded-full hover:bg-indigo-100 transition ring-1 ring-indigo-200 text-sm md:text-base whitespace-nowrap">
                <!-- SVG Home Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path
                        d="M10.707 1.293a1 1 0 00-1.414 0l-8 8A1 1 0 002 10h1v7a1 1 0 001 1h4a1 1 0 001-1v-4h2v4a1 1 0 001 1h4a1 1 0 001-1v-7h1a1 1 0 00.707-1.707l-8-8z" />
                </svg>
            </a>
            <!-- Loop kategori dari database -->
            @foreach ($kategoriList as $kategori)
                <a href="{{ route('kategori.show', ['kategori' => $kategori]) }}"
                    class="px-5 py-2 rounded-full text-sm md:text-base whitespace-nowrap font-semibold transition
               {{ $kategoriAktif === $kategori ? 'bg-indigo-600 text-white ring-indigo-600' : 'bg-gray-50 text-neutral-700 hover:bg-gray-100 ring-gray-200' }}">
                    {{ $kategori }}
                </a>
            @endforeach

        </div>

        <section class="my-10">
            <div class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-neutral-800 mb-2">
                    {{ $kategoriAktif }}
                </h1>
                @if (Route::currentRouteName() !== 'nav.galeri')
                    <p class="text-sm text-neutral-500 max-w-xl mx-auto">
                        {{ $deskripsi }}
                    </p>
                @endif

            </div>
        </section>

        <section class="w-full max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 xl:columns-5 gap-6 p-6">
                @foreach ($galeriList as $galeri)
                    @foreach ($galeri->gambar as $gambar)
                        <div x-data="{ loaded: false }" x-init="const observer = new IntersectionObserver((entries) => {
                            entries.forEach(entry => {
                                if (entry.isIntersecting) {
                                    loaded = true;
                                    observer.disconnect();
                                }
                            });
                        });
                        observer.observe($el.querySelector('img'));"
                            class="relative group mb-6 break-inside-avoid rounded-xl overflow-hidden shadow-xl ring-1 ring-neutral-300 transform transition duration-300 hover:scale-[1.015] hover:ring-2 hover:ring-gray-300">

                            {{-- Skeleton Placeholder --}}
                            <div x-show="!loaded"
                                class="absolute inset-0 bg-gray-200 animate-pulse z-0 transition-opacity duration-300">
                            </div>

                            {{-- Gambar --}}
                            <img src="{{ asset('storage/' . $gambar->path) }}" alt="Gambar" loading="lazy"
                                class="w-full h-auto object-cover transition-opacity duration-500"
                                :class="{ 'opacity-0': !loaded, 'opacity-100': loaded }" />

                            {{-- Tombol Download --}}
                            <a href="{{ asset('storage/' . $gambar->path) }}" download
                                class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 bg-white/80 hover:bg-white text-gray-700 p-2 rounded-full shadow-md z-20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v6m0 0l-3-3m3 3l3-3M12 4v8" />
                                </svg>
                            </a>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </section>

    </main>
    <!-- Floating Session Button -->
    <a href="{{ route('dashboard') }}"
        class="fixed bottom-6 right-6 z-50 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg transition duration-300 ease-in-out">

        <!-- Ikon Plus SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
    </a>
@endsection
