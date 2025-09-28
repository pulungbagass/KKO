@extends('index')

@section('title', 'Galeri')

@section('content')

    @include('public.galeri.kategoriBar.index')
    <!-- Konten Masonry -->
    {{-- <section class="w-full max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 ">
        <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4  xl:columns-4 gap-6 p-6 ">
            <!-- Card Template -->
            <div
                class="mb-6 break-inside-avoid rounded-xl overflow-hidden shadow-xl ring-1 ring-neutral-300 transform transition duration-300 hover:scale-[1.015] hover:ring-2 hover:ring-amber-400">
                <img src="/img/WSAI/DSCF7726.jpg" alt="1" class="w-full h-auto object-cover" />
            </div>

            </div>
        </div>
    </section>
    <!-- Toggle Button -->
    <div class="flex justify-center items-center mb-20">
        <button id="toggleButton" onclick="toggleText()"
            class="text-blue-600 hover:underline mt-4 block cursor-pointer border border-blue-600 px-4 py-2 rounded-lg">
            See More Picture...
        </button>
    </div> --}}
    </main>

    <!-- Floating Session Button -->
        <a href="{{ route('dashboard') }}"
            class="fixed bottom-6 right-6 z-50 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg transition duration-300 ease-in-out">

            <!-- Ikon Plus SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
        </a>
@endsection
