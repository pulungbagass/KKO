@extends('index')

@section('title', 'Detail | Magang')

@php
    switch ($statusMagang) {
        case 'Belum Mulai Magang':
            $statusColor = 'text-yellow-600';
            break;
        case 'Sedang Magang':
            $statusColor = 'text-green-600';
            break;
        case 'Lulus':
            $statusColor = 'text-gray-600';
            break;
        default:
            $statusColor = 'text-gray-700';
            break;
    }
@endphp

@section('content')
    {!! \App\Helpers\Flasher::render() !!}

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        {{-- Navigasi Admin --}}
        @include('tamplate.adminNav')

        <div class="min-h-screen bg-neutral-50 flex flex-col md:flex-row">


            {{-- Panel Konten --}}
            <div
                class="md:w-200 w-120 mx-auto mt-10 relative mb-20 bg-white shadow-md rounded-lg border border-gray-300 overflow-hidden">

                {{-- Tombol Close --}}
                <button onclick="window.history.back()"
                    class="absolute top-3 right-3 text-white hover:text-red-500 transition duration-200 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                {{-- Header --}}
                <div class="bg-indigo-600 text-white px-6 py-4">
                    <h2 class="text-lg font-semibold">Detail Mahasiswa Magang</h2>
                    <p class="text-sm opacity-90">{{ $pendaftar->nama }}</p>
                </div>

                {{-- Informasi Mahasiswa --}}
                <div class="px-6 py-5 text-sm text-gray-800 grid grid-cols-2 sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Universitas</span>
                        <p>{{ $pendaftar->univ }}</p>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Jurusan</span>
                        <p>{{ $pendaftar->jurusan }}</p>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Semester</span>
                        <p>{{ $pendaftar->smester }}</p>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Email</span>
                        <p>{{ $pendaftar->email }}</p>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Tanggal Mulai</span>
                        <p>{{ $pendaftar->tanggal_mulai }}</p>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Tanggal Selesai</span>
                        <p>{{ $pendaftar->tanggal_selesai }}</p>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Status Mahasiswa</span>
                        <p class="text-sm font-medium {{ $statusColor }}">{{ $statusMagang }}</p>
                    </div>

                    <div>
                        <span class="block font-semibold text-gray-600 mb-1">Durasi Magang</span>
                        <p class="text-sm text-gray-700">{{ $durasiMagang }} hari</p>
                    </div>



                    <button onclick="window.open('{{ $waLink }}', '_blank')"
                        class="flex w-50 items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-500 rounded hover:bg-green-600 transition">

                        {{-- WhatsApp Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M20.52 3.48A11.94 11.94 0 0012 0C5.37 0 .01 5.37.01 12a11.94 11.94 0 001.64 6.06L0 24l6.18-1.62A11.94 11.94 0 0012 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.19-3.48-8.52zM12 22a9.94 9.94 0 01-5.3-1.5l-.38-.23-3.68.96.98-3.58-.25-.37A9.94 9.94 0 012 12c0-5.52 4.48-10 10-10s10 4.48 10 10-4.48 10-10 10zm5.2-7.6c-.28-.14-1.65-.81-1.9-.9-.25-.09-.43-.14-.61.14-.18.28-.7.9-.86 1.08-.16.18-.32.2-.6.07-.28-.14-1.18-.43-2.25-1.37-.83-.74-1.39-1.65-1.55-1.93-.16-.28-.02-.43.12-.57.12-.12.28-.32.42-.48.14-.16.18-.28.28-.46.09-.18.05-.34-.02-.48-.07-.14-.61-1.47-.84-2.02-.22-.53-.45-.46-.61-.46h-.52c-.18 0-.48.07-.73.34-.25.28-.96.94-.96 2.3s.99 2.66 1.13 2.84c.14.18 1.95 2.98 4.73 4.18.66.28 1.17.45 1.57.58.66.21 1.26.18 1.73.11.53-.08 1.65-.67 1.88-1.32.23-.65.23-1.21.16-1.32-.07-.11-.25-.18-.53-.32z" />
                        </svg>

                        <span>{{ $pendaftar->no_wa }}</span>
                    </button>

                </div>

                {{-- Mood Mahasiswa --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-gray-700">Motivasi Mahasiswa</span>
                        <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-medium">
                            {{ $pendaftar->mood }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
