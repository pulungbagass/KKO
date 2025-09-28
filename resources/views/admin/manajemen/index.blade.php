@extends('index')

@section('title', 'Manajemen')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        {{-- Navigasi Admin --}}
        @include('tamplate.adminNav')

        <div class="min-h-screen bg-neutral-50 flex flex-col md:flex-row">
            {{-- Flash Message --}}
            
            {{-- Sidebar Menu --}}
            <x-sidebar-menu :items="sidebarMenuData()" />
            
            {{-- Konten Utama --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
                {!! \App\Helpers\Flasher::render() !!}
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Manajemen Sistem</h1>

                {{-- Statistik --}}
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-10">
                    <div class="bg-white shadow rounded-lg p-4">
                        <p class="text-sm font-semibold text-gray-500">Total User</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $jumlahUser }}</p>
                    </div>
                    <div class="bg-white shadow rounded-lg p-4">
                        <p class="text-sm font-semibold text-gray-500">Total Admin</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $jumlahAdmin }}</p>
                    </div>
                    <div class="bg-white shadow rounded-lg p-4">
                        <p class="text-sm font-semibold text-gray-500">Super Admin</p>
                        <p class="text-2xl font-bold text-red-600">{{ $jumlahSuperAdmin }}</p>
                    </div>
                    <div class="bg-white shadow rounded-lg p-4">
                        <p class="text-sm font-semibold text-gray-500">Event Aktif</p>
                        <p class="text-2xl font-bold text-green-600">{{ $jumlahEvent }}</p>
                    </div>
                    <div class="bg-white shadow rounded-lg p-4">
                        <p class="text-sm font-semibold text-gray-500">Galeri Terbaru</p>
                        <p class="text-2xl font-bold text-pink-600">{{ $jumlahGambar }}</p>
                    </div>
                </div>

                {{-- Navigasi Aksi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-10">
                    <a href="{{ route('manager.user') }}"
                        class="block bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 rounded-lg p-4 transition">
                        <p class="text-lg font-semibold text-indigo-700">Kelola User</p>
                        <p class="text-sm text-gray-600">Lihat, ubah role, dan suspend akun.</p>
                    </a>

                    <a href="{{ route('data.event') }}"
                        class="block bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 transition">
                        <p class="text-lg font-semibold text-green-700">Kelola Event</p>
                        <p class="text-sm text-gray-600">Tambah, edit, dan hapus event komunitas.</p>
                    </a>

                    <a href="{{ route('galeri.data') }}"
                        class="block bg-pink-50 hover:bg-pink-100 border border-pink-200 rounded-lg p-4 transition">
                        <p class="text-lg font-semibold text-pink-700">Kelola Galeri</p>
                        <p class="text-sm text-gray-600">Upload dan moderasi foto kegiatan.</p>
                    </a>
                </div>

                {{-- Log Aktivitas User --}}
                <section class="mt-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-700">Log Aktivitas User</h2>

                        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                            <form method="GET" action="{{ route('manager.index') }}" class="flex items-center gap-3">
                                <div>
                                    <label for="limit" class="text-sm text-gray-600">Tampilkan:</label>
                                    <select name="limit" id="limit" onchange="this.form.submit()"
                                        class="text-sm border-gray-300 rounded px-2 py-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ request('limit') == 100 ? 'selected' : '' }}>100</option>
                                        <option value="all" {{ request('limit') == 'all' ? 'selected' : '' }}>All
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label for="bulan" class="text-sm text-gray-600">Bulan:</label>
                                    <select name="bulan" id="bulan" onchange="this.form.submit()"
                                        class="text-sm border-gray-300 rounded px-2 py-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Semua</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}"
                                                {{ request('bulan') == $i ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </form>
                        </div>



                        <div x-data="{ open: false }">
                            <button @click="open = true"
                                class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded shadow transition">
                                Hapus Semua Log
                            </button>

                            <!-- Modal -->
                            <div x-show="open" x-transition
                                class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm bg-white/30">
                                <div @click.away="open = false"
                                    class="bg-white rounded-lg shadow-lg max-w-sm w-full p-6 border border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi Penghapusan</h3>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Yakin ingin menghapus <strong>semua log aktivitas user</strong>? Tindakan ini tidak
                                        dapat dibatalkan.
                                    </p>

                                    <div class="flex justify-end space-x-3">
                                        <button @click="open = false"
                                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded">
                                            Batal
                                        </button>

                                        <form action="{{ route('log.clear') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded">
                                                Ya, Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="space-y-2">
                        @forelse($logs as $log)
                            <li
                                class="bg-white border border-gray-200 rounded-lg shadow-sm px-4 py-3 flex justify-between items-center text-sm font-medium text-gray-700 tracking-wide text-center">
                                <span class="w-1/5 text-gray-900">{{ $log->user->name }}</span>
                                <span class="w-1/5 text-gray-600">{{ $log->user->role }}</span>
                                <span class="w-1/5 text-gray-600">{{ $log->logged_at->format('d-m') }}</span>
                                <span class="w-1/5 text-gray-600">{{ $log->logged_at->format('H:i') }}</span>
                                <span class="w-1/5 text-gray-800 font-semibold">{{ strtoupper($log->action) }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500">Belum ada aktivitas login/logout.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>
    </section>
@endsection
