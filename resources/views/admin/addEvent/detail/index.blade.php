@extends('index')

@section('title', 'Detail | Magang')

@section('content')
    {!! \App\Helpers\Flasher::render() !!}

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        {{-- Navigasi Admin --}}
        @include('tamplate.adminNav')

        @php
            $isEditable = false; // default mode
        @endphp

        <div x-data="{ editMode: false }"
            class="max-w-4xl mx-auto mt-16 px-6 py-10 bg-gradient-to-br from-white via-sky-50 to-white shadow-xl rounded-2xl border border-sky-100 space-y-8">

            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <h2 class="text-2xl font-serif font-bold text-sky-800 tracking-tight">📅 Detail Event</h2>
                <div class="flex flex-wrap gap-2">
                    <button x-show="!editMode" @click="editMode = true"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm font-medium">
                        Edit
                    </button>
                    <button x-show="editMode" form="eventForm" type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm font-medium">
                        Update
                    </button>
                    <button x-show="editMode" @click="editMode = false"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition text-sm font-medium">
                        Batal
                    </button>
                    <button onclick="window.history.back();"
                        class="px-4 py-2 bg-red-100 text-red-600 rounded-md hover:bg-red-200 transition text-sm font-medium">
                        Kembali
                    </button>
                </div>
            </div>

            <!-- Form -->
            <form id="eventForm" method="POST" action="{{ route('events.update', $event->id) }}"
                enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Grid 2 Kolom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form.input label="Judul" name="judul" :value="$event->judul" x-bind:disabled="!editMode" />
                    <x-form.input label="Tagline" name="tagline" :value="$event->tagline" x-bind:disabled="!editMode" />
                    <x-form.input label="Jenis Acara" name="jenis_acara" :value="$event->jenis_acara" x-bind:disabled="!editMode" />
                    <x-form.input label="Lokasi" name="lokasi" :value="$event->lokasi" x-bind:disabled="!editMode" />
                    <x-form.input type="date" label="Tanggal Mulai" name="tanggal_mulai" :value="$event->tanggal_mulai"
                        x-bind:disabled="!editMode" />
                    <x-form.input type="date" label="Tanggal Selesai" name="tanggal_selesai" :value="$event->tanggal_selesai"
                        x-bind:disabled="!editMode" />
                    <x-form.input type="time" label="Waktu Mulai" name="waktu_mulai" :value="$event->waktu_mulai"
                        x-bind:disabled="!editMode" />
                    <x-form.input type="time" label="Waktu Selesai" name="waktu_selesai" :value="$event->waktu_selesai"
                        x-bind:disabled="!editMode" />
                </div>

                <!-- Deskripsi -->
                <x-form.textarea label="Deskripsi" name="deskripsi" :value="$event->deskripsi" x-bind:disabled="!editMode" />

                <!-- Link & Gambar -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form.input type="url" label="Link Pendaftaran" name="link_pendaftaran" :value="$event->link_pendaftaran"
                        x-bind:disabled="!editMode" />
                    <x-form.input type="url" label="Link Juknis" name="link_juknis" :value="$event->link_juknis"
                        x-bind:disabled="!editMode" />
                </div>

                <!-- Gambar -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-sky-800">Gambar Event</label>
                    @if ($event->gambar)
                        <img src="{{ asset('storage/' . $event->gambar) }}?v={{ time() }}" alt="Gambar Event"
                            class="w-40 h-28 object-cover rounded-md border border-sky-200 shadow-sm" />
                    @endif
                    <input type="file" name="gambar" x-bind:disabled="!editMode"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed" />
                </div>

                <!-- Aktivitas & Benefit -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form.textarea label="Aktivitas Lomba (pisahkan dengan koma ',')" name="aktivitas_lomba"
                        :value="implode(', ', $event->aktivitas_lomba ?? [])" x-bind:disabled="!editMode" />

                    <x-form.textarea label="Benefit (pisahkan dengan koma ',')" name="benefit" :value="implode(', ', $event->benefit ?? [])"
                        x-bind:disabled="!editMode" />
                </div>

            </form>
        </div>

    </section>
@endsection
