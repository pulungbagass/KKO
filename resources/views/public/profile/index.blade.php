@extends('index')

@section('title', 'Profile')

@section('content')

    <div x-data="{ editMode: false, previewUrl: null, originalName: '{{ $user->name }}', name: '{{ $user->name }}' }"
        class="max-w-3xl mx-auto my-20 px-6 py-10 min-h-screen bg-gradient-to-br from-white via-sky-50 to-white shadow-xl rounded-2xl border border-sky-100">

        <div class="flex flex-col items-center gap-6">
            {!! \App\Helpers\Flasher::render() !!}

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                class="w-full max-w-md space-y-6">
                @csrf
                @method('PUT')

                {{-- Foto Profil --}}
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <!-- Gambar Profil Saat Ini -->
                    <div class="flex flex-col items-center gap-3">
                        <img src="{{ !empty($user->profile_photo_url) ? $user->profile_photo_url : asset('img/kemendikbut.png') }}"
                            alt="Profile" class="h-24 w-24 rounded-full object-cover border-4 border-sky-300 shadow-md" />

                        <!-- Tombol Ganti -->
                        <label class="cursor-pointer">
                            <input type="file" name="profile_photo" accept="image/*" x-ref="profileInput"
                                x-on:change="previewUrl = URL.createObjectURL($event.target.files[0])"
                                x-bind:disabled="!editMode" class="hidden" />
                            <div
                                class="bg-white border border-sky-300 text-sky-600 text-xs px-3 py-1 rounded-full shadow hover:bg-sky-100 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                Ganti Foto
                            </div>
                        </label>
                    </div>

                    <!-- Preview Gambar -->
                    <template x-if="previewUrl">
                        <div class="flex flex-col items-center gap-2">
                            <span class="text-sm font-medium text-sky-700">Preview</span>
                            <img :src="previewUrl" alt="Preview"
                                class="h-24 w-24 rounded-full object-cover border-4 border-sky-300 shadow-md" />
                        </div>
                    </template>
                </div>

                {{-- Nama --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-sky-800 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" x-model="name" x-bind:disabled="!editMode"
                        class="w-full px-4 py-2 rounded-md border border-sky-200 shadow-sm focus:ring-2 focus:ring-sky-500 text-sm disabled:bg-gray-100 disabled:cursor-not-allowed" />
                </div>

                {{-- Email & Role --}}
                <div class="text-sm text-sky-600 space-y-1">
                    <p><span class="font-medium text-sky-800">📧 Email:</span> {{ $user->email }}</p>
                    <p><span class="font-medium text-sky-800">🔐 Role:</span>
                        <span class="font-semibold text-amber-600">{{ $user->role }}</span>
                    </p>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex justify-between items-center pt-6">
                    @auth
                        @if (Auth::user()->role === 'admin' || Auth::user()->role === 'SPadmin')
                            <a href="{{ route('dashboard') }}"
                                class="px-4 py-2 bg-sky-600 text-white rounded-md hover:bg-sky-700 transition text-sm font-medium">
                                Dashboard
                            </a>
                        @endif
                    @endauth


                    <template x-if="!editMode">
                        <button type="button" @click="editMode = true"
                            class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition text-sm font-medium">
                            Edit
                        </button>
                    </template>

                    <template x-if="editMode">
                        <div class="flex gap-2">
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm font-medium">
                                Simpan
                            </button>
                            <button type="button"
                                @click="
                                editMode = false;
                                previewUrl = null;
                                $refs.profileInput.value = null;
                                name = originalName;
                            "
                                class="px-4 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition text-sm font-medium">
                                Batal
                            </button>
                        </div>
                    </template>
                </div>
            </form>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="w-full max-w-md pt-4">
                @csrf
                <button type="submit"
                    class="w-full py-2 px-4 bg-red-500 text-white rounded-md hover:bg-red-600 transition text-sm font-medium">
                    Logout
                </button>
            </form>
        </div>
    </div>
@endsection
