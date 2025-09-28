@extends('index')

@section('title', 'Acara Sedang Berlangsung')

@section('content')
    <div class="min-h-full">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
                <h2 class="text-2xl font-bold text-sky-800 font-heading">⏳ Semua Event yang Akan Datang</h2>
                <div class="flex items-center gap-4">
                    <p class="text-cyan-500"><i>{{ $today->translatedFormat('d F Y') }}</i></p>
                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 transition">
                        ← Kembali
                    </a>
                </div>
            </div>

            @if ($events->isEmpty())
                <div class="w-full h-24 flex items-center justify-center bg-gray-50 rounded-lg">
                    <span class="text-sm italic text-gray-500">(belum ada event yang sedang berlangsung)</span>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($events as $event)
                        <div
                            class="group bg-white rounded-xl border border-sky-100 shadow-sm transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-md hover:border-gray-300">
                            {{-- Gambar --}}
                            <div class="relative w-full p-3">
                                <div class="overflow-hidden rounded-lg">
                                    @if ($event->gambar)
                                        <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}"
                                            class="w-full h-40 object-cover rounded-lg transition-transform duration-500 group-hover:scale-105 group-hover:rounded-none" />
                                    @else
                                        <div
                                            class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 text-sm italic rounded-lg">
                                            Tidak ada gambar
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="flex items-center justify-between px-4 pb-4">
                                <div>
                                    <h3 class="text-base font-serif font-semibold text-sky-800 mb-1">
                                        {{ Str::limit($event->judul, 35) }}
                                    </h3>
                                    <p class="text-sky-600 text-xs leading-relaxed">
                                        📍 {{ $event->lokasi }}<br>
                                        📆
                                        @php
                                            $tanggalMulai = \Carbon\Carbon::parse($event->tanggal_mulai);
                                            $tanggalSelesai = $event->tanggal_selesai
                                                ? \Carbon\Carbon::parse($event->tanggal_selesai)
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
@endsection
