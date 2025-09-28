@extends('index')

@section('title', 'Acara - ' . $event->judul)

@section('content')
    <section class="bg-white py-12 px-6 md:px-12">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <!-- Gambar -->
            <div class="flex flex-col items-center text-center space-y-6">
                <div class="w-full max-w-md rounded-xl overflow-hidden shadow-md">
                    <img src="{{ asset('storage/' . $event->gambar) }}?v={{ time() }}" alt="{{ $event->judul }}"
                        class="w-full h-[60vh] object-contain object-center bg-neutral-100">
                </div>

                <button onclick="window.history.back()"
                    class="inline-flex items-center cursor-pointer justify-center gap-2 bg-neutral-800 text-white px-6 py-2 rounded-md hover:bg-neutral-900 transition text-sm font-medium">
                    ← Kembali ke Event
                </button>
            </div>

            <!-- Konten Detail -->
            <div class="w-full space-y-6">
                <!-- Judul & Tagline -->
                <div>
                    <h1 class="text-3xl font-bold text-neutral-800 leading-tight mb-2">{{ $event->judul }}</h1>
                    <p class="text-lg italic text-neutral-600">"{{ $event->tagline }}"</p>
                </div>

                <!-- Informasi Utama -->
                <div class="space-y-4 text-sm md:text-base text-neutral-700">
                    <p><span class="font-semibold text-neutral-800">📌 Jenis Acara:</span> {{ $event->jenis_acara }}</p>
                    <p>
                        <span class="font-semibold text-neutral-800">🕒 Waktu:</span>
                        {{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }} –
                        {{ \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') }} WIB
                    </p>
                    <p>
                        <span class="font-semibold text-neutral-800">📅 Tanggal:</span>
                        {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('d F Y') }}
                        @if ($event->tanggal_selesai)
                            – {{ \Carbon\Carbon::parse($event->tanggal_selesai)->translatedFormat('d F Y') }}
                        @endif
                    </p>
                    <p><span class="font-semibold text-neutral-800">📍 Lokasi:</span> {{ $event->lokasi }}</p>
                </div>

                <!-- Deskripsi -->
                <div class="text-sm md:text-base text-neutral-700 leading-relaxed">
                    <p><span class="font-semibold text-neutral-800">📝 Deskripsi:</span></p>
                    <div class="mt-2 whitespace-pre-line">{!! nl2br(e($event->deskripsi)) !!}</div>

                    @if (!empty($event->aktivitas_lomba))
                        <ul class="list-disc list-inside mt-4 space-y-1">
                            @foreach ($event->aktivitas_lomba as $aktivitas)
                                <li>{{ $aktivitas }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Link Juknis & Pendaftaran -->
                <div class="space-y-2 text-sm md:text-base">
                    <p>
                        <span class="font-semibold text-neutral-800">📎 Info & Juknis:</span>
                        <a href="{{ $event->link_juknis }}" target="_blank"
                            class="text-blue-600 underline hover:text-blue-800 transition">Informasi lengkap →</a>
                    </p>
                    <p>
                        <span class="font-semibold text-neutral-800">📝 Pendaftaran:</span>
                        <a href="{{ $event->link_pendaftaran }}" target="_blank"
                            class="text-blue-600 underline hover:text-blue-800 transition">{{ $event->link_pendaftaran }}</a>
                    </p>
                </div>

                <!-- Benefit -->
                @if (!empty($event->benefit))
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-neutral-800 mb-2">🎁 Benefit Juara</h3>
                        <ul class="list-disc list-inside text-neutral-700 space-y-1">
                            @foreach ($event->benefit as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
