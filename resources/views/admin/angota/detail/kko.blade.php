@extends('index')

@section('title', 'Detail | Anggota')

@section('content')
    {!! \App\Helpers\Flasher::render() !!}

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between my-16">

        {{-- Navigasi Admin --}}
        @include('tamplate.adminNav')

        <section class="max-w-3xl mx-auto mt-12 px-6 py-8 bg-white rounded-xl shadow-md border border-gray-200">
            <h2 class="text-xl font-bold text-slate-800 mb-6 border-b pb-2">🧾 Detail Anggota</h2>

            <div class="space-y-6 text-sm text-slate-700">

                <!-- Nama -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">Nama Lengkap</span>
                    <p class="italic text-sky-700">{{ $anggota->nama ?? '-' }}</p>
                </div>

                <!-- Jabatan -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">Jabatan</span>
                    <p class="font-semibold text-sky-800">{{ $anggota->jabatan ?? '-' }}</p>
                </div>

                <!-- Tempat & Tanggal Lahir -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <span class="block text-slate-900 font-bold text-base mb-1">📍 Tempat Lahir</span>
                        <p class="italic">{{ $anggota->tempat_lahir ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="block text-slate-900 font-bold text-base mb-1">📅 Tanggal Lahir</span>
                        <p class="italic">
                            {{ $anggota->tanggal_lahir ? \Carbon\Carbon::parse($anggota->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">Alamat</span>
                    <p>{{ $anggota->alamat ?? '-' }}</p>
                </div>

                <!-- Kecamatan & Kelurahan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <span class="block text-slate-900 font-bold text-base mb-1">Kecamatan</span>
                        <p>{{ $anggota->kecamatan ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="block text-slate-900 font-bold text-base mb-1">Kelurahan</span>
                        <p>{{ $anggota->kelurahan ?? '-' }}</p>
                    </div>
                </div>

                <!-- Pendidikan -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">Pendidikan Terakhir</span>
                    <p class="font-medium">{{ $anggota->pendidikan ?? '-' }}</p>
                </div>

                <!-- Email -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">Email</span>
                    <p class="text-sky-700 font-medium">{{ $anggota->email ?? '-' }}</p>
                </div>

                <!-- No Telepon / WhatsApp -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">📞 Kontak WhatsApp</span>
                    @php
                        $nomor = ltrim($anggota->noTlpn ?? '', '0');
                        $waLink = $nomor ? 'https://wa.me/62' . $nomor : null;
                    @endphp

                    @if ($waLink)
                        <a href="{{ $waLink }}" target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition text-sm font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-.59 1.41l-1.3 1.3a16.02 16.02 0 006.59 6.59l1.3-1.3A2 2 0 0115 14h2a2 2 0 012 2v2a2 2 0 01-2 2h-.5C9.6 20 4 14.4 4 7.5V7a2 2 0 01-1-2z" />
                            </svg>
                            WhatsApp: 0{{ $nomor }}
                        </a>
                    @else
                        <p class="italic text-red-500">Nomor tidak tersedia</p>
                    @endif
                </div>

                <!-- Status Verifikasi -->
                <div>
                    <span class="block text-slate-900 font-bold text-base mb-1">📄 Status Verifikasi</span>
                    @php
                        $status = $anggota->status ?? 'pending';
                        $statusColor = match ($status) {
                            'terverifikasi' => 'bg-green-100 text-green-700 ring-green-300',
                            'pending' => 'bg-yellow-100 text-yellow-700 ring-yellow-300',
                            'ditolak' => 'bg-red-100 text-red-700 ring-red-300',
                            default => 'bg-gray-100 text-gray-700 ring-gray-300',
                        };
                    @endphp
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ring-1 {{ $statusColor }}">
                        {{ ucfirst($status) }}
                    </span>
                </div>

            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end pt-6 space-x-2">
                {{-- <a href="{{ route('editAnggota', $anggota->id) }}"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm font-semibold">
                    Edit
                </a> --}}
                <button onclick="window.history.back();"
                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition text-sm">
                    Kembali
                </button>
            </div>
        </section>

        </div>
    </section>
@endsection
