@extends('index')

@section('title', 'Register')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        {{-- Konten Register --}}
        <main x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" class="flex-grow flex items-center justify-center px-4">

            <div x-show="show" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="max-w-md w-full bg-white border border-gray-200 rounded-lg shadow-md p-6">

                {!! \App\Helpers\Flasher::render() !!}

                <h2 class="text-xl font-semibold text-gray-800 mb-4">Register</h2>

                <form method="POST" action="{{ route('register') }}" class="space-y-4 pt-5">
                    @csrf

                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Lengkap"
                        class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" />

                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email"
                        class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" />

                    <input type="password" name="password" required placeholder="Password"
                        class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" />

                    <input type="password" name="password_confirmation" required placeholder="Konfirmasi Password"
                        class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-yellow-500" />

                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 rounded-md transition">
                        Daftar
                    </button>
                </form>

                <p class="mt-4 text-sm text-gray-600 text-center">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-yellow-600 font-medium">Login</a>
                </p>
            </div>
        </main>
    </section>

@endsection
