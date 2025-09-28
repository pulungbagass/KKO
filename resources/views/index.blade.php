
    {{-- Heading global --}}
    @include('tamplate.heading')

    {{-- Konten halaman --}}
    <main class="mt-16">
        @yield('content')
    </main class="mb-16">

    {{-- Footer Global --}}
    @include('tamplate.footer')