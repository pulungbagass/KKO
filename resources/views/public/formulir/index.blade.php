@extends('index')

@section('title', 'Formulir')

@section('content')
    <main class="min-h-screen mt-20 ">
        <section
            class="max-w-4xl mx-auto p-6 bg-gray-100 rounded-lg  mb-20 shadow-md pt-10 mt-10 pb-10 border border-gray-300">
            <h1 class="text-2xl font-semibold mb-10 text-center">Formulir Pendaftaran MAGANG KKO</h1>
            <!-- Wrapper Alert -->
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



            <form action="{{ route('pendaftaran.store') }}" method="POST"
                class="space-y-6 bg-slate-50 p-6 rounded-xl border border-slate-200 shadow-sm">
                @csrf

                <h2 class="text-lg font-semibold text-slate-700 mb-4">📝 Formulir Pendaftaran Magang</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-slate-700">Nama Lengkap
                            Mahasiswa</label>
                        <input type="text" id="nama" name="nama" required placeholder="ex : Isi Nama Lengkap"
                            value="{{ old('nama') }}"
                            class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                    </div>

                    <div>
                        <label for="univ" class="block text-sm font-medium text-slate-700">Nama Perguruan Tinggi /
                            Sekolah</label>
                        <input type="text" id="univ" name="univ" required placeholder="ex: Universitas / Sekolah"
                            value="{{ old('univ') }}"
                            class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                    </div>

                    <div>
                        <label for="smester" class="block text-sm font-medium text-slate-700">Semester</label>
                        <input type="number" id="smester" name="smester" required placeholder="ex: 4 - 14"
                            value="{{ old('smester') }}"
                            class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                    </div>

                    <div>
                        <label for="jurusan" class="block text-sm font-medium text-slate-700">Jurusan</label>
                        <input type="text" id="jurusan" name="jurusan" required value="{{ old('jurusan') }}"
                            class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Magang</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tanggal_mulai" class="block text-xs text-slate-600">Mulai</label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" required
                                value="{{ old('tanggal_mulai') }}"
                                class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                        </div>
                        <div>
                            <label for="tanggal_selesai" class="block text-xs text-slate-600">Selesai</label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" required
                                value="{{ old('tanggal_selesai') }}"
                                class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" id="email" name="email" required placeholder="ex : -@gmail.com"
                            value="{{ old('email') }}"
                            class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                    </div>

                    <div>
                        <label for="no_wa" class="block text-sm font-medium text-slate-700">Nomor WhatsApp</label>
                        <input type="text" id="no_wa" name="no_wa" required placeholder="ex : 082223334445"
                            value="{{ old('no_wa') }}"
                            class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                    </div>
                </div>

                <div>
                    <label for="mood" class="block text-sm font-medium text-slate-700">Motivasi Bergabung dengan
                        KKO</label>
                    <textarea id="mood" name="mood" rows="4" required
                        placeholder="Tuliskan motivasi kamu ingin magang di KKO PAUD Kota Semarang"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800">{{ old('mood') }}</textarea>
                </div>

                <div class="text-center pt-4">
                    <button type="submit"
                        class="px-6 py-2 bg-sky-600 text-white font-semibold rounded-lg hover:bg-sky-700 transition">
                        Kirim Formulir
                    </button>
                </div>
            </form>

            <!-- ingin ada seperti pemberitahuan jika mengalami kendala bisa hubungi ke akun berikut -->
            <div class="max-w-4xl mx-auto mt-6 text-center">
                <div class="inline-block bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded">
                    <span class="font-semibold">Mengalami kendala?</span>
                    Hubungi kami di
                    <a href="mailto:kkopaudkotasemarang@gmail.com"
                        class="underline text-blue-600 hover:text-blue-800">kkopaudkotasemarang@gmail.com</a><br>
                    atau WhatsApp
                    <a href="https://wa.me/628976622262" target="_blank"
                        class="underline text-green-600 hover:text-green-800"> Viveno Susilo 0897-6622-62</a>
                </div>
            </div>

        </section>
    </main>
@endsection
