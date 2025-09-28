@extends('index')

@section('title', 'Anggota_KKO')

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

    <div class="my-20 max-w-3xl mx-auto bg-slate-50 p-6 rounded-xl border border-slate-200 shadow-sm space-y-6">
        <h2 class="text-lg font-semibold text-slate-700 border-b pb-2"> Daftar Menjadi Anggota KKO</h2>

        <form method="POST" action="{{ route('addAngota') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700">Nama <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="nama" required
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>

                <div>
                    <label for="jabatan" class="block text-sm font-medium text-slate-700">Jabatan <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="jabatan" id="jabatan" required
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tempat_lahir" class="block text-sm font-medium text-slate-700">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700">Tanggal Lahir <span
                            class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="kecamatan" class="block text-sm font-medium text-slate-700">Kecamatan</label>
                    <input type="text" name="kecamatan" id="kecamatan"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>

                <div>
                    <label for="kelurahan" class="block text-sm font-medium text-slate-700">Kelurahan</label>
                    <input type="text" name="kelurahan" id="kelurahan"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>
            </div>

            <div>
                <label for="pendidikan" class="block text-sm font-medium text-slate-700">Pendidikan</label>
                <input type="text" name="pendidikan" id="pendidikan"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="noTlpn" class="block text-sm font-medium text-slate-700">No Telepon</label>
                    <input type="text" name="noTlpn" id="noTlpn"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email <span
                            class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" required
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white p-2 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-slate-800" />
                </div>
            </div>

            <div class="text-center pt-4">
                <button type="submit"
                    class="px-6 py-2 bg-sky-600 text-white font-semibold rounded-lg hover:bg-sky-700 transition">
                    Kirim Formulir
                </button>
            </div>

            {{-- ini adalah bagian dari kontak --}}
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
        </form>
    </div>

@endsection
