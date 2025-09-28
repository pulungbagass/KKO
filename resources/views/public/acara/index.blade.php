@extends('index')

@section('title', 'Acara')

@section('content')
    @php
        use Illuminate\Support\Str;
        use Carbon\Carbon;
        $today = Carbon::today();

        $filteredEvents = $events
            ->filter(function ($event) use ($today) {
                $start = Carbon::parse($event->tanggal_mulai);
                $end = $event->tanggal_selesai ? Carbon::parse($event->tanggal_selesai) : null;

                // Event 1 hari (tanpa tanggal selesai) hanya tampil jika tanggal mulai = hari ini
                if (is_null($end)) {
                    return $start->isSameDay($today);
                }

                // Event dengan tanggal selesai, tampil jika hari ini berada di rentang
                return $start->lte($today) && $end->gte($today);
            })
            ->take(3);

        $upcomingEvents = $events
            ->filter(function ($event) use ($today) {
                $start = Carbon::parse($event->tanggal_mulai);
                return $start->gt($today);
            })
            ->take(3);

        $pastEvents = $events
            ->filter(function ($event) use ($today) {
                $start = Carbon::parse($event->tanggal_mulai);
                $end = $event->tanggal_selesai ? Carbon::parse($event->tanggal_selesai) : null;

                // Jika ada tanggal selesai, patokannya tanggal selesai
                if (!is_null($end)) {
                    return $end->lt($today);
                }

                // Jika tidak ada tanggal selesai, patokannya tanggal mulai
                return $start->lt($today);
            })
            ->take(3);

    @endphp
    <main class="flex-grow">
        <section class="bg-gradient-to-r  pt-10 pb-16">
            <div class="max-w-7xl mx-auto px-6 text-center mb-16">
                <div class="text-center md:text-left mb-12">
                    <h1
                        class="text-4xl md:text-5xl font-heading font-semibold text-sky-800 tracking-tight mb-3 relative inline-block">
                        <span class="inline-block pr-2">📅</span>
                        <span class="underline decoration-amber-400 decoration-2 underline-offset-4">
                            Agenda Kegiatan KKO PAUD
                        </span>
                    </h1>
                    <p class="text-sky-600 text-base md:text-lg max-w-2xl leading-relaxed">
                        Kumpulan event inspiratif yang membentuk masa depan pendidikan PAUD secara kolaboratif dan
                        berkelanjutan.
                    </p>
                </div>

                <!-- === Sedang Berlangsung === -->
                <div class="mb-20">
                    <div class="mb-6 flex items-center justify-between">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <h2 class="text-2xl font-bold text-sky-800 font-heading">🔥 Sedang Berlangsung</h2>
                            <p class="text-cyan-500"><i>{{ $today->translatedFormat('d F Y') }}</i></p>
                        </div>
                        <a href="{{ route('event.berlangsung') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-amber-600 hover:text-amber-700 transition">
                            Lihat Semua
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="w-full pb-4">
                        @if ($filteredEvents->isEmpty())
                            <div class="w-full h-24 flex items-center justify-center bg-gray-50 rounded-lg">
                                <span class="text-sm italic text-gray-500">(Tunggu Saja Untuk acara
                                    selanjutnya)</span>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($filteredEvents as $event)
                                    <div
                                        class="group bg-white rounded-xl border border-sky-100 shadow-sm transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-md hover:border-gray-300">

                                        <!-- Gambar -->
                                        <div class="relative w-full p-3">
                                            <div class="overflow-hidden rounded-lg">
                                                @if ($event->gambar)
                                                    <img src="{{ asset('storage/' . $event->gambar) }}?v={{ time() }}"
                                                        alt="{{ $event->judul }}"
                                                        class="w-full h-40 object-cover rounded-lg transition-transform duration-500 group-hover:scale-105 group-hover:rounded-none" />
                                                @else
                                                    <div
                                                        class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 text-sm italic rounded-lg">
                                                        Tidak ada gambar
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Informasi Acara -->
                                        <div class="flex items-center justify-between px-4 pb-4">
                                            <div class="text-left">
                                                <h3 class="text-base font-serif font-semibold text-sky-800 mb-1">
                                                    {{ Str::limit($event->judul, 35) }}
                                                </h3>
                                                <p class="text-sky-600 text-xs leading-relaxed">
                                                    📍 {{ $event->lokasi }}<br>
                                                    📆
                                                    @php
                                                        $tanggalMulai = Carbon::parse($event->tanggal_mulai);
                                                        $tanggalSelesai = $event->tanggal_selesai
                                                            ? Carbon::parse($event->tanggal_selesai)
                                                            : null;
                                                    @endphp

                                                    @if ($tanggalSelesai)
                                                        {{ $tanggalMulai->format('d') }} -
                                                        {{ $tanggalSelesai->translatedFormat('d F Y') }}
                                                    @else
                                                        {{ $tanggalMulai->translatedFormat('d F Y') }}
                                                    @endif
                                                </p>
                                            </div>

                                            <!-- Tombol Detail -->
                                            <a href="{{ route('nav.acara.detail', $event->id) }}"
                                                class="bg-sky-700 text-white px-3 py-1.5 rounded-full text-xs font-medium hover:bg-sky-800 transition">
                                                Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>



                <!-- === Akan Datang === -->
                <div class="mb-20">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-sky-800 font-heading">⏳ Akan Datang</h2>
                        <a href="{{ route('event.akanDatang') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-amber-600 hover:text-amber-700 transition">
                            Lihat Semua
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <!-- Card -->
                    <div class="w-full pb-4">
                        @if ($upcomingEvents->isEmpty())
                            <div class="w-full h-24 flex items-center justify-center bg-gray-50 rounded-lg">
                                <span class="text-sm italic text-gray-500">(Belum ada acara mendatang)</span>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($upcomingEvents as $event)
                                    <div
                                        class="group bg-white rounded-xl border border-sky-100 shadow-sm transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-md hover:border-gray-300">

                                        <!-- Gambar -->
                                        <div class="relative w-full p-3">
                                            <div class="overflow-hidden rounded-lg">
                                                @if ($event->gambar)
                                                    <img src="{{ asset('storage/' . $event->gambar) }}?v={{ time() }}"
                                                        alt="{{ $event->judul }}"
                                                        class="w-full h-40 object-cover rounded-lg transition-transform duration-500 group-hover:scale-105 group-hover:rounded-none" />
                                                @else
                                                    <div
                                                        class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 text-sm italic rounded-lg">
                                                        Tidak ada gambar
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Informasi Acara -->
                                        <div class="flex items-center justify-between px-4 pb-4">
                                            <div class="text-left">
                                                <h3 class="text-base font-serif font-semibold text-sky-800 mb-1">
                                                    {{ Str::limit($event->judul, 35) }}
                                                </h3>
                                                <p class="text-sky-600 text-xs leading-relaxed">
                                                    📍 {{ $event->lokasi }}<br>
                                                    📆
                                                    @php
                                                        $tanggalMulai = Carbon::parse($event->tanggal_mulai);
                                                        $tanggalSelesai = $event->tanggal_selesai
                                                            ? Carbon::parse($event->tanggal_selesai)
                                                            : null;
                                                    @endphp

                                                    @if ($tanggalSelesai)
                                                        {{ $tanggalMulai->format('d') }} -
                                                        {{ $tanggalSelesai->translatedFormat('d F Y') }}
                                                    @else
                                                        {{ $tanggalMulai->translatedFormat('d F Y') }}
                                                    @endif
                                                </p>
                                            </div>

                                            <!-- Tombol Detail -->
                                            <a href="{{ route('nav.acara.detail', $event->id) }}"
                                                class="bg-sky-700 text-white px-3 py-1.5 rounded-full text-xs font-medium hover:bg-sky-800 transition">
                                                Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- === Sudah Selesai === -->
                <div>
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-sky-800 font-heading">✅ Sudah Selesai</h2>
                        <a href="{{ route('event.sudahSelesai') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-amber-600 hover:text-amber-700 transition">
                            Lihat Semua
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <div class="w-full pb-4">

                        @if ($pastEvents->isEmpty())
                            <div class="w-full h-24 flex items-center justify-center bg-gray-50 rounded-lg">
                                <span class="text-sm italic text-gray-500">(Belum ada acara yang selesai)</span>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                                <!-- Card -->
                                @foreach ($pastEvents as $event)
                                    <div
                                        class="group bg-white rounded-xl border border-sky-100 shadow-sm transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-md hover:border-gray-300">

                                        <!-- Gambar -->
                                        <div class="relative w-full p-3">
                                            <div class="overflow-hidden rounded-lg">
                                                @if ($event->gambar)
                                                    <img src="{{ asset('storage/' . $event->gambar) }}?v={{ time() }}"
                                                        alt="{{ $event->judul }}"
                                                        class="w-full h-40 object-cover rounded-lg transition-transform duration-500 group-hover:scale-105 group-hover:rounded-none" />
                                                @else
                                                    <div
                                                        class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 text-sm italic rounded-lg">
                                                        Tidak ada gambar
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Informasi Acara -->
                                        <div class="flex items-center justify-between px-4 pb-4">
                                            <div class="text-left">
                                                <h3 class="text-base font-serif font-semibold text-sky-800 mb-1">
                                                    {{ Str::limit($event->judul, 35) }}
                                                </h3>
                                                <p class="text-sky-600 text-xs leading-relaxed">
                                                    📍 {{ $event->lokasi }}<br>
                                                    📆
                                                    @php
                                                        $tanggalMulai = Carbon::parse($event->tanggal_mulai);
                                                        $tanggalSelesai = $event->tanggal_selesai
                                                            ? Carbon::parse($event->tanggal_selesai)
                                                            : null;
                                                    @endphp

                                                    @if ($tanggalSelesai)
                                                        {{ $tanggalMulai->format('d') }} -
                                                        {{ $tanggalSelesai->translatedFormat('d F Y') }}
                                                    @else
                                                        {{ $tanggalMulai->translatedFormat('d F Y') }}
                                                    @endif
                                                </p>
                                            </div>

                                            <!-- Tombol Detail -->
                                            <a href="{{ route('nav.acara.detail', $event->id) }}"
                                                class="bg-sky-700 text-white px-3 py-1.5 rounded-full text-xs font-medium hover:bg-sky-800 transition">
                                                Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- Floating Session Button -->
        @php
            $role = auth()->user()->role ?? null;
        @endphp

        @if (in_array($role, ['admi', 'SPadmin']))
            <a href="{{ route('dashboard') }}"
                class="fixed bottom-6 right-6 z-50 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg transition duration-300 ease-in-out">

                <!-- Ikon Plus SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </a>
        @endif

    </main>
@endsection
