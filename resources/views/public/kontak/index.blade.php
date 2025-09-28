@extends('index')

@section('title', 'Kontak')

@section('content')

    <section class="w-full min-h-screen bg-white flex items-center px-6 md:px-12 ">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 items-center gap-12 ">

            <!-- Konten Kiri -->
            <div class="space-y-6 text-center lg:text-left ">
                <!-- Heading -->
                <h2 class="text-4xl font-extrabold text-slate-800 leading-tight tracking-tight">
                    🤝 Mari Terhubung
                </h2>

                <!-- Paragraf -->
                <p class="text-base text-slate-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Kami berkomitmen untuk mendukung perkembangan <span class="font-medium text-sky-700">pendidikan anak usia
                        dini</span> melalui kolaborasi yang bermakna. Bersama <span
                        class="underline decoration-sky-400 font-semibold">KKO</span>, mari wujudkan masa depan yang lebih
                    cerah bagi generasi penerus bangsa.
                </p>

                <!-- List Keunggulan -->
                <div class="flex flex-row gap-4 max-w-sm mx-auto lg:mx-0 text-sky-700 font-semibold">
                    <!-- Terpercaya -->
                    <div class="flex items-center gap-3">
                        <!-- Love Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42
                                                                                                                             4.42 3 7.5 3c1.74 0 3.41 1.01 4.5 2.09C13.09 4.01
                                                                                                                             14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4
                                                                                                                             6.86-8.55 11.54L12 21.35z" />
                        </svg>
                        <span class="italic">Terpercaya</span>
                    </div>

                    <!-- Berpengalaman -->
                    <div class="flex items-center gap-3">
                        <!-- Like Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M2 20h2V10H2v10zm19.83-9.24c-.13-.39-.5-.65-.91-.65h-6.92l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L13.17
                                                                                                                             3 6.59 9.59C6.22 9.95 6 10.45 6 11v9c0 .55.45 1 1
                                                                                                                             1h9c.42 0 .8-.26.94-.65l3.01-8.49c.09-.23.09-.48
                                                                                                                             0-.71z" />
                        </svg>
                        <span class="italic">Berpengalaman</span>
                    </div>

                    <!-- Profesional -->
                    <div class="flex items-center gap-3">
                        <!-- Star Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 17.27L18.18 21 16.54 13.97
                                                                                                                             22 9.24l-7.19-.61L12 2 9.19 8.63
                                                                                                                             2 9.24l5.46 4.73L5.82 21z" />
                        </svg>
                        <span class="italic">Profesional</span>
                    </div>
                </div>

                <!-- CTA Buttons -->
                @auth
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 pt-4">
                        <a href="{{ route('addangota.form') }}"
                            class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition font-semibold text-sm shadow-sm">
                            Bergabung dengan KKO
                        </a>
                        <a href="{{ route('status.form') }}"
                            class="inline-flex items-center justify-center px-6 py-3 bg-sky-100 text-sky-700 rounded-md hover:bg-sky-200 transition font-semibold text-sm border border-sky-200 shadow-sm">
                            Cek Status Pendaftaran
                        </a>
                    </div>
                @else
                    <!-- Ajakan Daftar -->
                    <div class="pt-4 text-center lg:text-left">
                        <p class="text-slate-600 text-sm">
                            <span class="font-semibold text-sky-700">Daftar dan bergabung bersama kami</span>
                            <a href="{{ route('register') }}"
                                class="text-indigo-600 font-semibold underline hover:text-indigo-800 ml-1">
                                Daftar sekarang
                            </a>
                        </p>
                    </div>
                @endauth
            </div>

            <!-- Gambar Kanan -->
            <div class="flex justify-center">
                <div class="w-full max-w-md rounded-xl overflow-hidden border border-gray-300 shadow-sm">
                    <img src="{{ asset('/img/foto2.JPG') }}" alt="Foto KKO" class="w-full h-auto object-cover rounded-xl">
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-gray-100 py-16 px-6 md:px-12">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-slate-800 mb-4">📬 Informasi Kontak</h2>
            <p class="text-slate-600 text-base mb-10 max-w-2xl mx-auto">
                Hubungi kami melalui berbagai cara yang tersedia. Tim kami siap melayani Anda dengan sepenuh hati.
            </p>

            <!-- Kontak Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Telepon -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-white">
                    <!-- Icon -->
                    <div class="flex justify-center mb-4">
                        <div class="bg-sky-100 p-3 rounded-full">
                            <svg class="w-10 h-10" fill="#b14ae8" version="1.1" id="Layer_1"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve"
                                stroke="#b14ae8">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M256,0C114.609,0,0,114.609,0,256s114.609,256,256,256s256-114.609,256-256S397.391,0,256,0z M256,472 c-119.297,0-216-96.703-216-216S136.703,40,256,40s216,96.703,216,216S375.297,472,256,472z">
                                    </path>
                                    <path
                                        d="M327.125,383.969c5.703,0.016,56.875-37.828,56.875-42.656s-57.266-40.906-62.219-40.906s-21.578,19.938-26.062,22.156 c-4.5,2.219-32.5,1.422-63.703-29.781c-31.219-31.188-41.875-67.109-41.875-72.75s26.031-23.062,26.75-27.156 S182.578,128,176.891,128S128,180.5,128,184.875s3.953,60.656,75.219,131.906S321.422,383.938,327.125,383.969z">
                                    </path>
                                </g>
                            </svg>
                        </div>
                    </div>
                    <!-- Title -->
                    <h3 class="text-base font-bold text-slate-800 mb-2">Telepon</h3>
                    <!-- Content -->
                    <div class="flex flex-col items-center gap-2">
                        @foreach ([
            '0816661087' => 'Murgiyanti',
            '08976622262' => 'Viveno Susilo',
        ] as $nomor => $label)
                            @php $wa = 'https://wa.me/62' . ltrim($nomor, '0'); @endphp
                            <a href="{{ $wa }}" target="_blank"
                                class="inline-flex items-center justify-between px-4 py-2 bg-gray-300 text-gray-800 rounded-md text-sm hover:bg-gray-400 transition shadow-sm w-full sm:w-64 text-left">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between w-full gap-1">
                                    <span class="font-semibold">{{ $label }}</span>
                                    <span class="text-gray-700">{{ $nomor }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>


                </div>

                <!-- Email -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-white">
                    <div class="flex justify-center mb-4">
                        <div class="bg-sky-100 p-3 rounded-full">
                            <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                stroke="#732fda">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7"
                                        stroke="#9451e6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                    <rect x="3" y="5" width="18" height="14" rx="2" stroke="#9451e6"
                                        stroke-width="2" stroke-linecap="round"></rect>
                                </g>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 mb-2">Email</h3>
                    <a href="mailto:kkopaudkotasemarang@gmail.com" class="underline hover:text-blue-600">
                        kkopaudkotasemarang@gmail.com
                    </a>
                </div>

                <!-- Jam Operasional -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-white">
                    <div class="flex justify-center mb-4">
                        <div class="bg-sky-100 p-3 rounded-full">
                            <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M12 7V12L10.5 14.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                        stroke="#9862ea" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 mb-2">Jam Operasional</h3>
                    <p class="text-sm text-slate-700">Senin – Jumat</p>
                    <p class="text-sm text-slate-700">08:00 – 16:00 WIB</p>
                </div>
            </div>

            <!-- Maps -->
            <section class="w-full max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                        <path
                            d="M20.992,9.98A8.991,8.991,0,0,0,3.01,9.932a13.95,13.95,0,0,0,8.574,12.979A1,1,0,0,0,12,23a1.012,1.012,0,0,0,.419-.09A13.948,13.948,0,0,0,20.992,9.98ZM12,20.9A11.713,11.713,0,0,1,5.008,10a6.992,6.992,0,1,1,13.984,0c0,.021,0,.045,0,.065A11.7,11.7,0,0,1,12,20.9ZM12,6a4,4,0,1,0,4,4A4,4,0,0,0,12,6Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,12,12Z">
                        </path>
                    </svg>
                    <h3 class="text-xl font-bold text-slate-800">Lokasi Kami</h3>
                </div>

                <div class="rounded-xl overflow-hidden border border-gray-300 shadow-sm">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d495.0148466964089!2d110.47417479505442!3d-6.995290439978545!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708d1fda388453%3A0x24898f0a79bb1096!2sJl.%20Graha%20Mukti%20Utama%20No.344b%2C%20Tlogomulyo%2C%20Kec.%20Pedurungan%2C%20Kota%20Semarang%2C%20Jawa%20Tengah%2050195!5e0!3m2!1sid!2sid!4v1758290258645!5m2!1sid!2sid"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </section>
        </div>
    </section>

    <section class="w-full bg-white py-16 px-6 md:px-12">
        <div class="max-w-6xl mx-auto text-center">
            <!-- Heading -->
            <h2 class="text-3xl font-bold text-slate-800 mb-4">📢 Ikuti Media Sosial Kami</h2>
            <p class="text-slate-600 text-base mb-10 max-w-2xl mx-auto">
                Dapatkan update terbaru tentang kegiatan, program pelatihan, dan inspirasi pendidikan anak usia dini.
            </p>

            <!-- Social Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Facebook -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <a href="https://www.facebook.com/profile.php?id=100078451766191&_rdc=1&_rdr" target="_blank"
                        class="text-sm text-blue-700 hover:text-blue-900 transition">
                        <div class="flex justify-center mb-4">
                            <div class="bg-blue-100 p-3 rounded-full">
                                <svg class="w-10 h-10" fill="#7717ee" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg" stroke="#7717ee">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M12 2.03998C6.5 2.03998 2 6.52998 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.84998C10.44 7.33998 11.93 5.95998 14.22 5.95998C15.31 5.95998 16.45 6.14998 16.45 6.14998V8.61998H15.19C13.95 8.61998 13.56 9.38998 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96C15.9164 21.5878 18.0622 20.3855 19.6099 18.57C21.1576 16.7546 22.0054 14.4456 22 12.06C22 6.52998 17.5 2.03998 12 2.03998Z">
                                        </path>
                                    </g>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">Facebook</h3>
                    </a>
                </div>

                <!-- Instagram -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <a href="http://instagram.com/kkopaudkotasemarang" target="_blank"
                        class="text-sm text-pink-600 hover:text-pink-800 transition">
                        <div class="flex justify-center mb-4">
                            <div class="bg-pink-100 p-3 rounded-full">
                                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18ZM12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16Z"
                                            fill="#e821c3"></path>
                                        <path
                                            d="M18 5C17.4477 5 17 5.44772 17 6C17 6.55228 17.4477 7 18 7C18.5523 7 19 6.55228 19 6C19 5.44772 18.5523 5 18 5Z"
                                            fill="#e821c3"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M1.65396 4.27606C1 5.55953 1 7.23969 1 10.6V13.4C1 16.7603 1 18.4405 1.65396 19.7239C2.2292 20.8529 3.14708 21.7708 4.27606 22.346C5.55953 23 7.23969 23 10.6 23H13.4C16.7603 23 18.4405 23 19.7239 22.346C20.8529 21.7708 21.7708 20.8529 22.346 19.7239C23 18.4405 23 16.7603 23 13.4V10.6C23 7.23969 23 5.55953 22.346 4.27606C21.7708 3.14708 20.8529 2.2292 19.7239 1.65396C18.4405 1 16.7603 1 13.4 1H10.6C7.23969 1 5.55953 1 4.27606 1.65396C3.14708 2.2292 2.2292 3.14708 1.65396 4.27606ZM13.4 3H10.6C8.88684 3 7.72225 3.00156 6.82208 3.0751C5.94524 3.14674 5.49684 3.27659 5.18404 3.43597C4.43139 3.81947 3.81947 4.43139 3.43597 5.18404C3.27659 5.49684 3.14674 5.94524 3.0751 6.82208C3.00156 7.72225 3 8.88684 3 10.6V13.4C3 15.1132 3.00156 16.2777 3.0751 17.1779C3.14674 18.0548 3.27659 18.5032 3.43597 18.816C3.81947 19.5686 4.43139 20.1805 5.18404 20.564C5.49684 20.7234 5.94524 20.8533 6.82208 20.9249C7.72225 20.9984 8.88684 21 10.6 21H13.4C15.1132 21 16.2777 20.9984 17.1779 20.9249C18.0548 20.8533 18.5032 20.7234 18.816 20.564C19.5686 20.1805 20.1805 19.5686 20.564 18.816C20.7234 18.5032 20.8533 18.0548 20.9249 17.1779C20.9984 16.2777 21 15.1132 21 13.4V10.6C21 8.88684 20.9984 7.72225 20.9249 6.82208C20.8533 5.94524 20.7234 5.49684 20.564 5.18404C20.1805 4.43139 19.5686 3.81947 18.816 3.43597C18.5032 3.27659 18.0548 3.14674 17.1779 3.0751C16.2777 3.00156 15.1132 3 13.4 3Z"
                                            fill="#e821c3"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">Instagram</h3>
                    </a>
                </div>

                <!-- YouTube -->
                <div
                    class="bg-sky-50 border border-sky-200 rounded-xl p-6 shadow-sm text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <a href="https://www.youtube.com/@kkopaudkotasemarang242" target="_blank"
                        class="text-sm text-red-600 hover:text-red-800 transition">
                        <div class="flex justify-center mb-4">
                            <div class="bg-red-100 p-3 rounded-full">
                                <svg class="w-10 h-10" viewBox="0 -3 20 20" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    fill="#d04e4e" stroke="#d04e4e">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <title>youtube [#ff0000]</title>
                                        <desc>Created with Sketch.</desc>
                                        <defs> </defs>
                                        <g id="Page-1" stroke="none" stroke-width="1" fill="none"
                                            fill-rule="evenodd">
                                            <g id="Dribbble-Light-Preview"
                                                transform="translate(-300.000000, -7442.000000)" fill="#ff0000">
                                                <g id="icons" transform="translate(56.000000, 160.000000)">
                                                    <path
                                                        d="M251.988432,7291.58588 L251.988432,7285.97425 C253.980638,7286.91168 255.523602,7287.8172 257.348463,7288.79353 C255.843351,7289.62824 253.980638,7290.56468 251.988432,7291.58588 M263.090998,7283.18289 C262.747343,7282.73013 262.161634,7282.37809 261.538073,7282.26141 C259.705243,7281.91336 248.270974,7281.91237 246.439141,7282.26141 C245.939097,7282.35515 245.493839,7282.58153 245.111335,7282.93357 C243.49964,7284.42947 244.004664,7292.45151 244.393145,7293.75096 C244.556505,7294.31342 244.767679,7294.71931 245.033639,7294.98558 C245.376298,7295.33761 245.845463,7295.57995 246.384355,7295.68865 C247.893451,7296.0008 255.668037,7296.17532 261.506198,7295.73552 C262.044094,7295.64178 262.520231,7295.39147 262.895762,7295.02447 C264.385932,7293.53455 264.28433,7285.06174 263.090998,7283.18289"
                                                        id="youtube-[#ff0000]"> </path>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">YouTube</h3>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
