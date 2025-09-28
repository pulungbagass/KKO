@extends('index')

@section('title', 'Kontak')

@section('content')
    {!! \App\Helpers\Flasher::render() !!}

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg px-4 py-2 ring-1 ring-red-100 mb-4">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section
        class="min-h-screen flex flex-col items-center justify-center px-4 py-10 bg-gradient-to-br from-sky-50 to-white">
        <div class="w-full max-w-md bg-white border border-slate-200 rounded-xl shadow-lg p-6 space-y-6">
            <h1 class="text-xl font-bold text-slate-800 text-center">Cek Status Pendaftaran</h1>

            <form method="POST" action="{{ route('status.check') }}" class="space-y-4">
                @csrf
                <label for="email" class="block text-sm font-medium text-slate-700">Masukkan Email</label>
                <input type="email" name="email" id="email" required value="{{ old('email', $email ?? '') }}"
                    class="w-full px-4 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500" />
                <button type="submit"
                    class="w-full px-4 py-2 bg-sky-600 text-white rounded-md hover:bg-sky-700 transition font-semibold">
                    Cek Status
                </button>
            </form>
        </div>

        @if (!empty($showResult))
            <div class="w-full max-w-4xl mt-10 flex justify-center">
                @if ($magang || $anggota)
                    <div
                        class="grid gap-6 w-full
                @if ($magang && $anggota) grid-cols-1 md:grid-cols-2
                @else grid-cols-1 justify-items-center @endif">

                        @if ($magang)
                            <!-- Card Magang -->
                            <div class="bg-white border-l-4 border-green-500 rounded-lg shadow-md p-6 w-full max-w-md">
                                <h3 class="text-lg font-semibold text-slate-800 mb-2">Status Magang</h3>
                                <p class="text-sm text-slate-600">Nama: <strong>{{ $magang->nama }}</strong></p>
                                <p class="text-sm text-slate-600">Status: <span
                                        class="font-semibold text-green-600">{{ $magang->status }}</span></p>
                            </div>
                        @endif

                        @if ($anggota)
                            <!-- Card Anggota KKO -->
                            <div class="bg-white border-l-4 border-indigo-500 rounded-lg shadow-md p-6 w-full max-w-md">
                                <h3 class="text-lg font-semibold text-slate-800 mb-2">Status Anggota KKO</h3>
                                <p class="text-sm text-slate-600">Nama: <strong>{{ $anggota->nama }}</strong></p>
                                <p class="text-sm text-slate-600">Status: <span
                                        class="font-semibold text-indigo-600">{{ $anggota->status }}</span></p>
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Kondisi Tidak Ada Data -->
                    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6 w-full max-w-md text-center">
                        <h3 class="text-lg font-semibold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
                        <p class="text-sm text-slate-600">Belum ada data magang atau anggota KKO yang terdaftar untuk
                            pengguna ini.</p>
                    </div>
                @endif
            </div>
        @endif

    </section>


@endsection
