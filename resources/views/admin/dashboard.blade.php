@extends('index')

@section('title', 'Dashboard')

@section('content')

    <section class="bg-gray-50 min-h-screen flex flex-col justify-between">

        @include('tamplate.adminNav')
        {!! \App\Helpers\Flasher::render() !!}
        <section class="bg-white py-16 px-6 md:px-12">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col items-center gap-4 mb-8">
                    <!-- Ikon Statistik -->
                    
                    <div class="text-indigo-600">
                        <svg class="w-10 h-10" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                            <path
                                d="M9.037,40.763h4.286c0.552,0,1-0.447,1-1v-7.314c0-0.553-0.448-1-1-1H9.037c-0.552,0-1,0.447-1,1v7.314 C8.037,40.315,8.485,40.763,9.037,40.763z M10.037,33.448h2.286v5.314h-2.286V33.448z" />
                            <path
                                d="M21.894,40.763c0.552,0,1-0.447,1-1v-20.64c0-0.553-0.448-1-1-1h-4.286c-0.552,0-1,0.447-1,1v20.64 c0,0.553,0.448,1,1,1H21.894z M18.608,20.123h2.286v18.64h-2.286V20.123z" />
                            <path
                                d="M30.465,40.763c0.552,0,1-0.447,1-1V25.96c0-0.553-0.448-1-1-1H26.18c-0.552,0-1,0.447-1,1v13.803 c0,0.553,0.448,1,1,1H30.465z M27.18,26.96h2.286v11.803H27.18V26.96z" />
                            <path
                                d="M33.751,9.763v30c0,0.553,0.448,1,1,1h4.286c0.552,0,1-0.447,1-1v-30c0-0.553-0.448-1-1-1h-4.286 C34.199,8.763,33.751,9.21,33.751,9.763z M35.751,10.763h2.286v28h-2.286V10.763z" />
                        </svg>
                    </div>
                    <!-- Judul -->
                    <h2 class="text-2xl font-bold text-neutral-800 text-center">Statistik Sistem</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <!-- User -->
                    <div class="bg-white rounded-xl border border-indigo-100 shadow-sm p-6 text-center">
                        <div class="flex justify-center mb-3">
                            <svg class="w-15 h-15" fill="#1f26ff" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"
                                stroke="#1f26ff">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M16 15.503A5.041 5.041 0 1 0 16 5.42a5.041 5.041 0 0 0 0 10.083zm0 2.215c-6.703 0-11 3.699-11 5.5v3.363h22v-3.363c0-2.178-4.068-5.5-11-5.5z">
                                    </path>
                                </g>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-indigo-600">User</h3>
                        <p class="text-2xl font-bold text-neutral-800">{{ $jumlahUser }}</p>
                    </div>


                    <!-- Admin -->
                    <div class="bg-white rounded-xl border border-yellow-100 shadow-sm p-6 text-center">
                        <div class="flex justify-center mb-3">
                            <svg class="w-15 h-15" xmlns:dc="http://purl.org/dc/elements/1.1/"
                                xmlns:cc="http://creativecommons.org/ns#"
                                xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
                                xmlns:svg="http://www.w3.org/2000/svg" xmlns="http://www.w3.org/2000/svg"
                                xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd"
                                xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" viewBox="0 0 30 30"
                                version="1.1" id="svg822" inkscape:version="0.92.4 (f8dce91, 2019-08-02)"
                                sodipodi:docname="admin.svg" fill="#000000">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <defs id="defs816"></defs>
                                    <sodipodi:namedview id="base" pagecolor="#f5c866" bordercolor="#666666"
                                        borderopacity="1.0" inkscape:pageopacity="0.0" inkscape:pageshadow="2"
                                        inkscape:zoom="12.610071" inkscape:cx="13.690863" inkscape:cy="14.709664"
                                        inkscape:document-units="px" inkscape:current-layer="layer1" showgrid="true"
                                        units="px" inkscape:window-width="1366" inkscape:window-height="713"
                                        inkscape:window-x="0" inkscape:window-y="0" inkscape:window-maximized="1"
                                        showguides="false" inkscape:snap-global="false">
                                        <inkscape:grid type="xygrid" id="grid816"></inkscape:grid>
                                    </sodipodi:namedview>
                                    <metadata id="metadata819">
                                        <rdf:rdf>
                                            <cc:work rdf:about="">
                                                <dc:format>image/svg+xml</dc:format>
                                                <dc:type rdf:resource="http://purl.org/dc/dcmitype/StillImage"></dc:type>
                                                <dc:title> </dc:title>
                                            </cc:work>
                                        </rdf:rdf>
                                    </metadata>
                                    <g inkscape:label="Layer 1" inkscape:groupmode="layer" id="layer1"
                                        transform="translate(0,-289.0625)">
                                        <path
                                            style="opacity:0.91000001;fill:#f5c866;fill-opacity:1;stroke:none;stroke-width:0.5;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1"
                                            d="M 11.916016 6.28125 A 4 4 0 0 0 7.9160156 10.28125 A 4 4 0 0 0 11.916016 14.28125 A 4 4 0 0 0 15.916016 10.28125 A 4 4 0 0 0 11.916016 6.28125 z M 8.4628906 15.115234 C 5.2252742 16.489124 3.0845987 19.623082 2.9824219 23.138672 C 5.1722039 25.642012 8.3828992 27.230469 11.972656 27.230469 C 13.939081 27.230469 15.782366 26.738864 17.416016 25.896484 C 16.972529 25.303803 16.599939 24.654546 16.285156 23.957031 C 15.297133 21.767701 14.789426 19.133132 14.728516 16.570312 L 14.722656 16.318359 L 12.001953 20.574219 L 8.4628906 15.115234 z M 22.037109 15.308594 C 20.292352 15.308594 17.177734 17.251953 17.177734 17.251953 C 17.287817 21.883593 19.126557 27.009156 22.037109 26.972656 C 22.040309 26.972626 22.043675 26.972696 22.046875 26.972656 C 22.864919 26.962256 23.588979 26.535536 24.179688 25.916016 C 24.770398 25.296496 25.255835 24.472265 25.654297 23.546875 C 26.45122 21.696085 26.896484 19.437792 26.896484 17.576172 L 26.896484 17.308594 L 26.671875 17.166016 C 26.671875 17.166016 25.951124 16.70805 25.029297 16.25 C 24.107471 15.79195 23.009546 15.308594 22.041016 15.308594 L 22.037109 15.308594 z M 22.037109 16.279297 L 22.041016 16.279297 C 22.641611 16.279297 23.726421 16.688174 24.597656 17.121094 C 25.326193 17.483104 25.720925 17.73488 25.896484 17.84375 C 25.857384 19.50574 25.45849 21.539389 24.759766 23.162109 C 24.392753 24.014469 23.950753 24.748774 23.476562 25.246094 C 23.003258 25.742454 22.526857 25.9928 22.037109 26 L 22.037109 16.279297 z "
                                            transform="translate(0,289.0625)" id="path852"></path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-yellow-600">Admin</h3>
                        <p class="text-2xl font-bold text-neutral-800">{{ $jumlahAdmin }}</p>
                    </div>

                    <!-- Super Admin -->
                    <div class="bg-white rounded-xl border border-red-100 shadow-sm p-6 text-center">
                        <div class="flex justify-center mb-3">
                            <svg class="w-15 h-15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M11.245 4.174C11.4765 3.50808 11.5922 3.17513 11.7634 3.08285C11.9115 3.00298 12.0898 3.00298 12.238 3.08285C12.4091 3.17513 12.5248 3.50808 12.7563 4.174L14.2866 8.57639C14.3525 8.76592 14.3854 8.86068 14.4448 8.93125C14.4972 8.99359 14.5641 9.04218 14.6396 9.07278C14.725 9.10743 14.8253 9.10947 15.0259 9.11356L19.6857 9.20852C20.3906 9.22288 20.743 9.23007 20.8837 9.36432C21.0054 9.48051 21.0605 9.65014 21.0303 9.81569C20.9955 10.007 20.7146 10.2199 20.1528 10.6459L16.4387 13.4616C16.2788 13.5829 16.1989 13.6435 16.1501 13.7217C16.107 13.7909 16.0815 13.8695 16.0757 13.9507C16.0692 14.0427 16.0982 14.1387 16.1563 14.3308L17.506 18.7919C17.7101 19.4667 17.8122 19.8041 17.728 19.9793C17.6551 20.131 17.5108 20.2358 17.344 20.2583C17.1513 20.2842 16.862 20.0829 16.2833 19.6802L12.4576 17.0181C12.2929 16.9035 12.2106 16.8462 12.1211 16.8239C12.042 16.8043 11.9593 16.8043 11.8803 16.8239C11.7908 16.8462 11.7084 16.9035 11.5437 17.0181L7.71805 19.6802C7.13937 20.0829 6.85003 20.2842 6.65733 20.2583C6.49056 20.2358 6.34626 20.131 6.27337 19.9793C6.18915 19.8041 6.29123 19.4667 6.49538 18.7919L7.84503 14.3308C7.90313 14.1387 7.93218 14.0427 7.92564 13.9507C7.91986 13.8695 7.89432 13.7909 7.85123 13.7217C7.80246 13.6435 7.72251 13.5829 7.56262 13.4616L3.84858 10.6459C3.28678 10.2199 3.00588 10.007 2.97101 9.81569C2.94082 9.65014 2.99594 9.48051 3.11767 9.36432C3.25831 9.23007 3.61074 9.22289 4.31559 9.20852L8.9754 9.11356C9.176 9.10947 9.27631 9.10743 9.36177 9.07278C9.43726 9.04218 9.50414 8.99359 9.55657 8.93125C9.61593 8.86068 9.64887 8.76592 9.71475 8.57639L11.245 4.174Z"
                                        stroke="#ff0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </g>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-red-600">Super Admin</h3>
                        <p class="text-2xl font-bold text-neutral-800">{{ $jumlahSuperAdmin }}</p>
                    </div>

                    <!-- Galeri -->
                    <div class="bg-white rounded-xl border border-green-100 shadow-sm p-6 text-center">
                        <div class="flex justify-center mb-3">
                            <svg class="w-15 h-15" viewBox="0 0 1024 1024" class="icon" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" fill="#000000">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M144.302 134.343c-46.171 0-83.599 37.904-83.599 84.666 0 46.753 37.428 84.661 83.599 84.661 46.179 0 83.607-37.908 83.607-84.661 0-46.761-37.429-84.666-83.607-84.666z"
                                        fill="#F0D043"></path>
                                    <path
                                        d="M392.166 305.246l-2.804-1.718c-21.688-13.291-49.909-6.259-63.035 15.704L19.112 833.375c-13.122 21.964-6.178 50.541 15.511 63.836l2.803 1.717c21.692 13.29 49.909 6.262 63.035-15.701l307.21-514.147c13.122-21.965 6.182-50.542-15.505-63.834z"
                                        fill="#6277BA"></path>
                                    <path
                                        d="M965.247 808.733H58.243c-25.673 0-46.481 20.812-46.481 46.484v3.319c0 25.674 20.808 46.481 46.481 46.481h907.004c25.67 0 46.481-20.808 46.481-46.481v-3.319c0.001-25.672-20.811-46.484-46.481-46.484z"
                                        fill="#4A5699"></path>
                                    <path
                                        d="M1012.051 845.512L796.742 221.268c-7.921-22.964-32.76-34.998-55.493-26.805l-2.944 1.061c-22.77 8.204-34.696 33.548-26.633 56.531L930.879 876.79c7.431 21.168 30.965 31.502 52.562 23.154l2.791-1.081c21.557-8.341 33.116-32.2 25.819-53.351z"
                                        fill="#F3A43D"></path>
                                    <path
                                        d="M570.545 577.868L406.071 317.869c-13.67-21.618-42.063-27.913-63.408-14.066l-2.758 1.792c-21.349 13.844-27.563 42.595-13.893 64.209l164.475 259.997c13.674 21.616 42.064 27.915 63.406 14.064l2.763-1.786c21.349-13.846 27.563-42.6 13.889-64.211z"
                                        fill="#C45FA0"></path>
                                    <path
                                        d="M776.738 198.775l-2.854-1.544c-21.998-11.928-50.051-4.265-62.77 17.169L492.012 583.709c-13.774 23.227-6.701 52.796 15.921 65.989l2.934 1.706c22.701 13.239 52.28 4.892 65.938-18.582l217.178-373.22c12.604-21.655 4.829-48.863-17.245-60.827z"
                                        fill="#E7685F"></path>
                                </g>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-green-600">Gambar Galeri</h3>
                        <p class="text-2xl font-bold text-neutral-800">{{ $jumlahGambar }}</p>
                    </div>

                    <!-- Event -->
                    <div class="bg-white rounded-xl border border-purple-100 shadow-sm p-6 text-center">
                        <div class="flex justify-center mb-3">
                            <svg class="w-15 h-15" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M8 12C7.44772 12 7 12.4477 7 13C7 13.5523 7.44772 14 8 14H16C16.5523 14 17 13.5523 17 13C17 12.4477 16.5523 12 16 12H8Z"
                                        fill="#b98fdb"></path>
                                    <path
                                        d="M7 17C7 16.4477 7.44772 16 8 16H12C12.5523 16 13 16.4477 13 17C13 17.5523 12.5523 18 12 18H8C7.44772 18 7 17.5523 7 17Z"
                                        fill="#b98fdb"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M8 3C8 2.44772 7.55228 2 7 2C6.44772 2 6 2.44772 6 3V4.10002C3.71776 4.56329 2 6.58104 2 9V17C2 19.7614 4.23858 22 7 22H17C19.7614 22 22 19.7614 22 17V9C22 6.58104 20.2822 4.56329 18 4.10002V3C18 2.44772 17.5523 2 17 2C16.4477 2 16 2.44772 16 3V4H8V3ZM20 10H4V17C4 18.6569 5.34315 20 7 20H17C18.6569 20 20 18.6569 20 17V10ZM4.17071 8C4.58254 6.83481 5.69378 6 7 6H17C18.3062 6 19.4175 6.83481 19.8293 8H4.17071Z"
                                        fill="#b98fdb"></path>
                                </g>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-purple-600">Event</h3>
                        <p class="text-2xl font-bold text-neutral-800">{{ $jumlahEvent }}</p>
                    </div>
                </div>
            </div>
        </section>


    </section>


















    {{-- ---------  JANGAN SENTUH TICKER INI YAA!!   --------- --}}
    <div id="session-tracker"
        class="fixed bottom-4 right-4 bg-white/80 backdrop-blur-md border border-yellow-300 shadow-lg rounded-lg px-4 py-3 text-sm text-gray-800 font-medium z-50">
        <div>🕒 Login: <span id="login-time">{{ $loginTime }}</span></div>
        <div>🕒 Now: <span id="current-time">-</span></div>
        <div>⏱️ Durasi: <span id="session-duration">-</span> menit</div>
    </div>
    <script>
        const loginTime = "{{ $loginTime }}";
        const loginDate = new Date(loginTime);

        const currentTimeEl = document.getElementById("current-time");
        const durationEl = document.getElementById("session-duration");

        function updateSessionTracker() {
            const now = new Date();
            const diffMinutes = Math.floor((now - loginDate) / 1000 / 60);

            currentTimeEl.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });

            durationEl.textContent = diffMinutes;
        }

        updateSessionTracker(); // initial
        setInterval(updateSessionTracker, 1000); // update every second
    </script>
@endsection
