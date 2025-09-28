<?php
$activeClassDs = 'bg-sky-500 text-white border-1 border-sky-400 hover:bg-sky-600 hover:text-white';
$activeClassMb = 'underline ';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Cache-Control" content="no-store">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('img/KKO LOGO 640px.ico') }}" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>KKO PAUD | @yield('title')</title>
</head>
<!-- select-none -->

<body class="bg-white text-gray-900 ">
    <header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-lg bg-white/30 shadow-md">
        <div
            class="max-w-7xl mx-auto pt-1 px-4 sm:px-6 lg:px-8 flex flex-row md:flex-row items-center justify-between h-16">
            <!-- Logo & Title -->
            <a href="{{ route('nav.index') }}" class="flex items-center space-x-3 mx-auto md:mx-0 ">
                <img src="{{ asset('img/KKO LOGO 640px.png') }}" alt="Logo" class="h-13 w-13 object-contain" />
                <span class="text-lg font-semibold">KKO PAUD KOTA SEMARANG</span>
            </a>

            <!-- Desktop Navigation -->
            <nav role="navigation" aria-label="Main Navigation"
                class="hidden md:flex md:flex-row md:gap-2 text-sm font-medium tracking-normal" id="menu-nav"
                id="menu-nav">

                <div x-data="{ activeDropdown: null, hideTimeout: null }" class="flex items-center gap-1 md:gap-2">
                    {{-- Link Utama --}}
                    <a href="{{ route('nav.index') }}"
                        class="menu-item px-2 py-1 transition-colors duration-300 rounded-sm hover:text-blue-500 {{ $judul === 'Beranda' ? $activeClassDs : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('nav.acara') }}"
                        class="menu-item px-2 py-1 transition-colors duration-300 rounded-sm hover:text-blue-500 {{ $judul === 'Acara' ? $activeClassDs : '' }}">
                        Kegiatan
                    </a>
                    <a href="{{ route('nav.galeri') }}"
                        class="menu-item px-2 py-1 transition-colors duration-300 rounded-sm hover:text-blue-500 {{ $judul === 'Galeri' ? $activeClassDs : '' }}">
                        Galeri
                    </a>
                    <a href="{{ route('nav.profileKKO') }}"
                        class="menu-item px-2 py-1 transition-colors duration-300 rounded-sm hover:text-blue-500 {{ $judul === 'Profile KKO' ? $activeClassDs : '' }}">
                        Profile
                    </a>
                    @auth

                        {{-- Dropdown: formulir --}}
                        <div class="relative" @mouseenter="clearTimeout(hideTimeout)"
                            @mouseleave="hideTimeout = setTimeout(() => activeDropdown === 'formulir' ? activeDropdown = null : null, 500)">

                            <!-- Trigger -->
                            <div @click="activeDropdown = activeDropdown === 'formulir' ? null : 'formulir'"
                                class="menu-item px-2 py-1 cursor-pointer transition-colors duration-300 rounded-sm hover:text-blue-500
            {{ in_array($judul, ['Anggota_KKO', 'Formulir']) ? $activeClassDs : '' }}">
                                Formulir
                            </div>

                            <!-- Dropdown -->
                            <div x-show="activeDropdown === 'formulir'" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:leave="transition ease-in duration-300"
                                class="absolute top-full left-0 mt-2 flex flex-col bg-sky-50 shadow-md rounded-md border border-sky-300 z-50 min-w-[180px]">

                                <a href="{{ route('addangota.form') }}"
                                    class="px-4 py-2 text-sm text-sky-700 hover:bg-sky-100">Anggota KKO</a>

                                <a href="{{ route('nav.formulir') }}"
                                    class="px-4 py-2 text-sm text-sky-700 hover:bg-sky-100">Pendaftaran Magang</a>
                            </div>
                        </div>
                    @endauth


                    {{-- Dropdown: Unduhan --}}

                    {{-- Dropdown: Informasi ARKAS --}}
                    <div class="relative" @mouseenter="clearTimeout(hideTimeout)"
                        @mouseleave="hideTimeout = setTimeout(() => activeDropdown === 'arkas' ? activeDropdown = null : null, 500)">
                        <div @click="activeDropdown = activeDropdown === 'arkas' ? null : 'arkas'"
                            class="menu-item px-2 py-1 cursor-pointer transition-colors duration-300 rounded-sm hover:text-blue-500
            {{ in_array($judul, ['Arkas', 'Kontak']) ? $activeClassDs : '' }}">
                            Informasi
                        </div>

                        <div x-show="activeDropdown === 'arkas'" x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:leave="transition ease-in duration-300"
                            class="absolute top-full left-0 mt-2 flex flex-col bg-sky-50 shadow-md rounded-md border border-sky-300 z-50 min-w-[160px]">
                            <a href="{{ route('nav.arkas') }}"
                                class="px-4 py-2 text-sm text-sky-700 hover:bg-sky-100">App Arkas</a>
                            <a href="{{ route('nav.kontak') }}"
                                class="px-4 py-2 text-sm text-sky-700 hover:bg-sky-100">Kontak</a>
                        </div>
                    </div>


                    {{-- Profile / Auth --}}
                    <div class="hidden md:flex items-center gap-4 ml-auto">
                        @auth
                            <div class="relative" @mouseenter="clearTimeout(hideTimeout)"
                                @mouseleave="hideTimeout = setTimeout(() => activeDropdown === 'profile' ? activeDropdown = null : null, 500)">
                                <div @click="activeDropdown = activeDropdown === 'profile' ? null : 'profile'"
                                    class="flex items-center gap-2 cursor-pointer transition-colors duration-300 hover:text-blue-500">
                                    <img src="{{ !empty($user->profile_photo_url) ? $user->profile_photo_url : asset('img/kemendikbut.png') }}"
                                        class="h-8 w-8 rounded-full" />
                                    <span class="text-sm font-semibold">{{ Auth::user()->name }}</span>
                                </div>

                                <div x-show="activeDropdown === 'profile'" x-cloak
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:leave="transition ease-in duration-300"
                                    class="absolute top-full right-0 mt-2 flex flex-col bg-white shadow-md rounded-sm border border-blue-200 z-50 min-w-[160px]">
                                    <a href="{{ route('profile') }}"
                                        class="px-4 py-2 text-sm text-blue-700 hover:bg-blue-50">Profile Account</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="text-left w-full px-4 py-2 text-sm text-blue-700 hover:bg-blue-50">Logout</button>
                                    </form>
                                </div>
                            </div>
                        @endauth

                        @guest
                            <div class="px-4 py-1 space-x-4">
                                <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-blue-500 ">Masuk</a>
                                <a href="{{ route('register') }}"
                                    class="text-sm font-semibold hover:text-blue-500 ">Daftar</a>
                            </div>
                        @endguest
                    </div>
                </div>
            </nav>


            <!-- Mobile Toggle Button -->
            <button id="mobile-menu-toggle" class="md:hidden z-50 text-yellow-700 focus:outline-none">
                <svg id="hamburger-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 block" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>


            <!-- Mobile Fullscreen Menu -->
            <div id="mobile-menu"
                class="fixed inset-0 top-0 left-0 w-full h-screen bg-white/90 z-40 flex flex-col items-center justify-center space-y-6 text-lg font-semibold text-yellow-700 hidden transition-all duration-500 text-center">

                <!-- Link Utama -->
                <a href="/"
                    class="hover:text-yellow-500 transition {{ $judul === 'Beranda' ? $activeClassMb : '' }}">Beranda</a>
                <a href="{{ route('nav.acara') }}"
                    class="hover:text-yellow-500 transition {{ $judul === 'Acara' ? $activeClassMb : '' }}">Kegiatan</a>
                <a href="{{ route('nav.galeri') }}"
                    class="hover:text-yellow-500 transition {{ $judul === 'Galeri' ? $activeClassMb : '' }}">Galeri</a>
                <a href="{{ route('nav.profileKKO') }}"
                    class="menu-item px-2 py-1 transition-colors duration-300 rounded-sm hover:text-blue-500 {{ $judul === 'Profile KKO' ? $activeClassDs : '' }}">
                    Profile
                </a>

                @auth
                    <!-- Formulir drop down -->
                    <div class="flex flex-col items-center">
                        <button data-dropdown-target="formulirDropdown"
                            class="hover:text-yellow-500 transition
                            {{ in_array($judul, ['Arkas', 'Arkas-Informasi']) ? $activeClassMb : '' }}">
                            Formulir
                        </button>
                        <div id="formulirDropdown"
                            class="hidden flex-col space-x-20 mt-2 w-full px-4 transition-all duration-500 ease-in-out">
                            <a href="{{ route('nav.formulir') }}"
                                class="hover:text-yellow-500 transition {{ $judul === 'Formulir' ? $activeClassMb : '' }}">
                                Formulir
                            </a>
                            <a href="{{ route('nav.kontak') }}"
                                class="text-yellow-600 hover:text-yellow-500 w-full text-center py-2 hover:border-b">Kontak</a>
                        </div>
                    </div>
                @endauth

                <!-- INFORMASI ARKAS Dropdown -->
                <div class="flex flex-col items-center">
                    <button data-dropdown-target="arkasDropdown"
                        class="hover:text-yellow-500 transition
                            {{ in_array($judul, ['Arkas', 'Arkas-Informasi']) ? $activeClassMb : '' }}">
                        Informasi
                    </button>
                    <div id="arkasDropdown"
                        class="hidden flex-col space-x-20 mt-2 w-full px-4 transition-all duration-500 ease-in-out">
                        <a href="{{ route('nav.arkas') }}"
                            class="text-yellow-600 hover:text-yellow-500 w-full text-center py-2 hover:border-b">Apps
                            ARKAS</a>
                        <a href="{{ route('nav.kontak') }}"
                            class="text-yellow-600 hover:text-yellow-500 w-full text-center py-2 hover:border-b">Kontak</a>
                    </div>
                </div>
                @auth
                    <div class="flex flex-col items-center space-y-2">
                        <img src="{{ !empty($user->profile_photo_url) ? $user->profile_photo_url : asset('img/kemendikbut.png') }}"
                            class="h-10 w-10 rounded-full" />
                        <span>{{ Auth::user()->name }}</span>
                        <a href="{{ route('profile') }}" class="hover:text-yellow-500">Profile Account</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-yellow-500">Logout</button>
                        </form>
                    </div>
                @endauth

                @guest
                    <div class="w-full flex flex-col space-y-2">
                        <a href="{{ route('login') }}" class="hover:text-yellow-500">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:text-yellow-500">Daftar</a>
                    </div>
                @endguest
            </div>
        </div>
    </header>

    <body>
        <script>
            function toggleDropdown(id) {
                const el = document.getElementById(id);
                el.classList.toggle('hidden');
            }
        </script>
