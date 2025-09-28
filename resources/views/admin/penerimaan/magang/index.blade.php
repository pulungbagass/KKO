@extends('index')

@section('title', 'Data Penerimaan Magang')

@section('content')
    {!! \App\Helpers\Flasher::render() !!}

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        {{-- Navigasi Admin --}}
        @include('tamplate.adminNav')

        <div class="min-h-screen bg-neutral-50 flex flex-col md:flex-row">

            {{-- Sidebar --}}
            <x-sidebar-menu :items="sidebarMenuData()" />

            <main class="flex-grow px-4 py-6 md:py-10 md:px-6">
                <div class="w-full max-w-4xl mx-auto bg-white rounded-xl shadow-md ring-1 ring-gray-300 p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Data Mahasiswa Magang</h2>

                    {!! \App\Helpers\Flasher::render() !!}

                    {{-- Dropdown Limit --}}
                    <div class="mb-4 flex justify-between items-center flex-wrap gap-4">
                        {{-- Dropdown Limit --}}
                        <form method="GET" class="flex items-center gap-2">
                            <label for="limit" class="text-sm font-medium text-gray-700">Tampilkan:</label>
                            <select name="limit" id="limit" onchange="this.form.submit()"
                                class="px-3 py-1 text-sm border rounded text-gray-700 bg-white shadow-sm">
                                @foreach ([25, 50, 100, 'all'] as $opt)
                                    <option value="{{ $opt === 'all' ? $pendaftar->total() : $opt }}"
                                        {{ $limit == ($opt === 'all' ? $pendaftar->total() : $opt) ? 'selected' : '' }}>
                                        {{ $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        {{-- Search Box --}}
                        <form method="GET" class="flex items-center gap-2 ">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari email..."
                                autocomplete="off"
                                class="px-3 py-2 text-sm border rounded w-64 shadow-sm focus:outline-none focus:ring focus:border-indigo-300" />

                            <button type="submit"
                                class="p-2 bg-indigo-600 rounded hover:bg-indigo-700 transition text-white">
                                {{-- Lensa Pembesar SVG --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                                </svg>
                            </button>
                        </form>
                    </div>



                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto border-collapse text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700 font-semibold">
                                <tr>
                                    <th class="px-4 py-2 border-b">Nama Lengkap</th>
                                    <th class="px-4 py-2 border-b">Universitas / Sekolah</th>
                                    <th class="px-4 py-2 border-b">Email</th>
                                    <th class="px-4 py-2 border-b text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600">
                                @foreach ($pendaftar as $mhs)
                                    <tr class="hover:bg-gray-50" x-data="{ showConfirm: false, showVerify: false, showReject: false }">
                                        {{-- Data Mahasiswa --}}
                                        <td class="px-4 py-2 border-b">{{ $mhs->nama }}</td>
                                        <td class="px-4 py-2 border-b">{{ $mhs->univ }}</td>
                                        <td class="px-4 py-2 border-b">{{ $mhs->email }}</td>
                                        <td class="px-4 py-2 border-b text-center space-x-2">
                                            {{-- Tombol Detail & Delete --}}
                                            <div class="flex flex-col md:flex-row md:flex-wrap gap-3">
                                                <!-- Tombol Detail -->
                                                @auth
                                                    @if (auth()->user()->role === 'SPadmin')
                                                        {{-- Tombol Detail --}}
                                                        <a href="{{ route('pendaftar.detail', $mhs->id) }}"
                                                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Detail
                                                        </a>

                                                        {{-- Tombol Verifikasi --}}
                                                        <button @click="showVerify = true"
                                                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-green-700 bg-green-100 rounded-md hover:bg-green-200 transition"
                                                            title="Verifikasi">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            Terima
                                                        </button>

                                                        {{-- Tombol Tolak --}}
                                                        <button @click="showReject = true"
                                                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-700 bg-red-100 rounded-md hover:bg-red-200 transition"
                                                            title="Tolak">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                            Tolak
                                                        </button>

                                                        {{-- Tombol Delete --}}
                                                        <button @click="showConfirm = true"
                                                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-md hover:bg-red-600 transition"
                                                            title="Hapus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M20 12H4" />
                                                            </svg>
                                                            Delete
                                                        </button>
                                                    @else
                                                        <div class="text-sm text-red-600 font-medium">
                                                            Pesan untuk <br> <span class="font-bold">SUPER ADMIN</span>
                                                        </div>
                                                    @endif
                                                @endauth


                                                <!-- Modal Konfirmasi Delete -->
                                                <div x-show="showConfirm"
                                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
                                                    x-transition:enter="transition ease-out duration-200"
                                                    x-transition:enter-start="opacity-0 scale-95"
                                                    x-transition:enter-end="opacity-100 scale-100"
                                                    x-transition:leave="transition ease-in duration-150"
                                                    x-transition:leave-start="opacity-100 scale-100"
                                                    x-transition:leave-end="opacity-0 scale-95" style="display: none;">

                                                    <div
                                                        class="bg-white rounded-lg shadow-xl border border-gray-300 w-full max-w-sm p-6 relative">
                                                        <h3
                                                            class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                                            {{-- Ikon Warning Segitiga --}}
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5 text-yellow-500" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.518 11.591c.75 1.335-.213 2.99-1.743 2.99H3.482c-1.53 0-2.493-1.655-1.743-2.99L8.257 3.1zM11 13a1 1 0 10-2 0 1 1 0 002 0zm-1-2a1 1 0 01-1-1V8a1 1 0 112 0v2a1 1 0 01-1 1z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                            Konfirmasi Penghapusan
                                                        </h3>

                                                        <p class="text-sm text-gray-600 mb-6">
                                                            Yakin ingin <b class="text-red-600">hapus</b> data <span
                                                                class="font-semibold text-gray-800">{{ $mhs->nama }}</span>?
                                                        </p>

                                                        <div class="flex justify-end space-x-3">
                                                            <button @click="showConfirm = false"
                                                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition">
                                                                Batal
                                                            </button>

                                                            <form action="{{ route('pendaftar.delete', $mhs->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600 transition">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </div>

                                                        <button @click="showConfirm = false"
                                                            class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>


                                                <!-- Modal Konfirmasi -->
                                                <div x-show="showVerify"
                                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
                                                    style="display: none;">
                                                    <div
                                                        class="bg-white rounded-lg shadow-xl border border-gray-300 w-full max-w-sm p-6 relative">
                                                        <h3
                                                            class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5 text-green-500" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            Konfirmasi Verifikasi
                                                        </h3>

                                                        <p class="text-sm text-gray-600 mb-6">
                                                            Yakin ingin <b class="text-green-600">verifikasi</b> data <span
                                                                class="font-semibold text-gray-800">{{ $mhs->nama }}</span>?
                                                        </p>

                                                        <div class="flex justify-end space-x-3">
                                                            <button @click="showVerify = false"
                                                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition">Batal</button>

                                                            <form method="POST"
                                                                action="{{ route('pendaftar.status', ['id' => $mhs->id, 'status' => 'terverifikasi']) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit"
                                                                    class="px-4 py-2 text-sm font-medium text-white bg-green-500 rounded hover:bg-green-600 transition">
                                                                    Verifikasi
                                                                </button>
                                                            </form>

                                                        </div>

                                                        <button @click="showVerify = false"
                                                            class="absolute top-3 right-3 flex items-center gap-1 text-gray-400 hover:text-green-500 transition text-sm font-medium">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>

                                                    </div>
                                                </div>


                                                <!-- Modal Konfirmasi Delete -->
                                                <div x-show="showReject"
                                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
                                                    style="display: none;">
                                                    <div
                                                        class="bg-white rounded-lg shadow-xl border border-gray-300 w-full max-w-sm p-6 relative">
                                                        <h3
                                                            class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-5 w-5 text-red-500" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                            Konfirmasi Penolakan
                                                        </h3>

                                                        <p class="text-sm text-gray-600 mb-6">
                                                            Yakin ingin <b class="text-red-600">menolak</b> data <span
                                                                class="font-semibold text-gray-800">{{ $mhs->nama }}</span>?
                                                        </p>

                                                        <div class="flex justify-end space-x-3">
                                                            <button @click="showReject = false"
                                                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition">Batal</button>

                                                            <form method="POST"
                                                                action="{{ route('pendaftar.status', ['id' => $mhs->id, 'status' => 'ditolak']) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit"
                                                                    class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600 transition">Tolak</button>
                                                            </form>
                                                        </div>

                                                        <button @click="showReject = false"
                                                            class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6 flex justify-between items-center text-sm text-gray-700">
                        <div>
                            Menampilkan {{ $pendaftar->firstItem() }} - {{ $pendaftar->lastItem() }} dari
                            {{ $pendaftar->total() }} data
                        </div>
                        <div class="space-x-1">
                            {{ $pendaftar->appends(['limit' => $limit])->links() }}
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </section>
@endsection
