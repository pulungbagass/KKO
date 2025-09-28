<main class="bg-gradient-to-b from-neutral-100 to-white min-h-screen">
    <section id="dashboard" class="py-16 bg-gradient-to-b from-sky-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="inline-block px-6 py-2 rounded-full bg-white border border-sky-200 shadow-sm mb-4">
                    <span class="text-sm font-medium text-sky-600 tracking-wide">📊 Admin Panel</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-sky-800 tracking-tight mb-4">
                    Dashboard Admin
                </h2>
                <p class="text-sky-600 max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
                    Kelola data magang, event, galeri, dan aktivitas komunitas secara efisien dan terstruktur.
                </p>
            </div>
        </div>
    </section>


    <!-- Wrapper Flex -->
    <div class="flex items-center justify-between sticky top-16 z-10 sm:mx-10 lg:mx-16">

        <!-- Kategori Navigasi Scrollable -->
        <nav id="kategoriBar"
            class="flex flex-nowrap overflow-x-auto hide-scrollbar space-x-4 p-4 bg-white/50 backdrop-blur-lg rounded-xl shadow-lg ring-1 ring-neutral-300 transition-all duration-300 w-full">

            <!-- Home -->
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 px-5 py-2 rounded-full transition text-sm md:text-base whitespace-nowrap
        {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 ring-2 ring-indigo-300 font-bold' : 'bg-indigo-50 text-neutral-700 ring-1 ring-indigo-200 hover:bg-indigo-100 font-semibold' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path
                        d="M10.707 1.293a1 1 0 00-1.414 0l-8 8A1 1 0 002 10h1v7a1 1 0 001 1h4a1 1 0 001-1v-4h2v4a1 1 0 001 1h4a1 1 0 001-1v-7h1a1 1 0 00.707-1.707l-8-8z" />
                </svg>
            </a>

            <!-- Data Magang -->
            <a href="{{ route('data') }}"
                class="px-5 py-2 rounded-full transition text-sm md:text-base whitespace-nowrap
        {{ request()->routeIs('data') ? 'bg-blue-100 text-blue-700 ring-2 ring-blue-300 font-bold' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200 hover:bg-blue-100 font-semibold' }}">
                Data
            </a>

            <!-- Event Management -->
            <a href="{{ route('addevent.form') }}"
                class="px-5 py-2 rounded-full transition text-sm md:text-base whitespace-nowrap
        {{ request()->routeIs('addevent.form') ? 'bg-blue-100 text-blue-700 ring-2 ring-blue-300 font-bold' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200 hover:bg-blue-100 font-semibold' }}">
                + Acara
            </a>

            <!-- Galeri Upload -->
            <a href="{{ route('galeri.create') }}"
                class="px-5 py-2 rounded-full transition text-sm md:text-base whitespace-nowrap
        {{ request()->routeIs('galeri.create') ? 'bg-blue-100 text-blue-700 ring-2 ring-blue-300 font-bold' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200 hover:bg-blue-100 font-semibold' }}">
                Upload Galeri
            </a>

            <!-- User Management -->
            @auth
                @if (Auth::user()->role === 'SPadmin')
                    <a href="{{ route('manager.index') }}"
                        class="px-5 py-2 rounded-full transition text-sm md:text-base whitespace-nowrap
        {{ request()->routeIs('manager.index') ? 'bg-blue-100 text-blue-700 ring-2 ring-blue-300 font-bold' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200 hover:bg-blue-100 font-semibold' }}">
                        Manajemen
                    </a>
                @endif
            @endauth
        </nav>

        <!-- Tombol Logout -->
        {{-- <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="hover:border m-2 p-2 bg-red-50 text-red-700 rounded-full hover:bg-red-100 transition ring-1 ring-red-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
            </button>
        </form> --}}

    </div>
