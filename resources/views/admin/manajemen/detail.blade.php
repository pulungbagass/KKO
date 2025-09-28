@extends('index')

@section('title', 'Data')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        {{-- Navigasi Admin --}}
        @include('tamplate.adminNav')

        <div class="min-h-screen bg-neutral-50 flex flex-col md:flex-row">

            {{-- Sidebar --}}
            <x-sidebar-menu :items="sidebarMenuData()" />

            {{-- Panel Konten --}}
            <main class="flex-grow px-4 py-6 md:py-10 md:px-6">

                {!! \App\Helpers\Flasher::render() !!}

                <section class="max-w-3xl mx-auto py-8 px-4">
                    <h1 class="text-2xl font-bold text-gray-800 mb-6">Detail User</h1>

                    <div class="bg-white shadow rounded-lg p-6 space-y-4">
                        {{-- Foto Profil --}}
                        <div class="flex items-center gap-4">
                            <img src="{{ !empty($user->profile_photo_url) ? $user->profile_photo_url : asset('img/kemendikbut.png') }}"
                                alt="Foto Profil" class="w-20 h-20 rounded-full object-cover border border-gray-300" />
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800">{{ $user->name }}</h2>
                                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            </div>
                        </div>

                        {{-- Form Role --}}
                        <form method="POST" action="{{ route('user.updateRole', $user->id) }}" x-data="{ editMode: false }">
                            @csrf
                            @method('PATCH')

                            <div class="mt-6">
                                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Status
                                    Role</label>
                                <select name="role" id="role" :disabled="!editMode"
                                    class="px-3 py-2 border rounded w-full text-sm bg-white shadow-sm text-gray-700 disabled:bg-gray-100 disabled:text-gray-500">
                                    @foreach (['user', 'admin', 'SPadmin'] as $status)
                                        <option value="{{ $status }}" {{ $user->role === $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="mt-4 flex gap-2">
                                <template x-if="!editMode">
                                    <button type="button" @click="editMode = true"
                                        class="px-4 py-2 text-sm font-medium text-white bg-yellow-500 rounded hover:bg-yellow-600 transition">
                                        Edit
                                    </button>
                                </template>
                                <button onclick="window.history.back();"
                                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition text-sm">
                                    Kembali
                                </button>

                                <template x-if="editMode">
                                    <div class="flex gap-2">
                                        <button type="submit"
                                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                            Update
                                        </button>
                                        <button type="button" @click="editMode = false"
                                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition">
                                            Batal
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </form>
                    </div>
                </section>
            </main>
        </div>
    </section>
@endsection
