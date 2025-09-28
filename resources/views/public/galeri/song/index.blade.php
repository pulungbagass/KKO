<section class="max-w-md w-full mx-auto mt-10 px-6 py-8 bg-gray-800 rounded-xl shadow-lg space-y-6 text-white">

  <!-- Judul -->
  <div class="text-center">
    <h1 class="text-xl font-semibold tracking-wide">🎵 Mars KKO PAUD </h1>
  </div>

  <!-- Audio Element (hidden) -->
  <audio id="audioPlayer" src="/music/MARSKKO.Mp3" type="audio/mp3"></audio>

  <!-- Kontrol Play/Pause dan Waktu -->
  <div class="flex items-center justify-between">
    <button id="playPauseBtn" class="px-4 py-2 rounded-md bg-blue-500 hover:bg-blue-600 transition-colors duration-200">
      Play
    </button>
    <span id="timeCounter" class="text-sm font-mono">00:00 / 00:00</span>
  </div>

  <!-- Timeline -->
  <!-- Timeline Slider -->
  <input type="range" id="timeline" value="0" min="0" max="100"
    class="w-full h-2 rounded-full appearance-none bg-gradient-to-r from-neutral-700 via-gray-600 to-neutral-700 cursor-pointer transition duration-300 focus:outline-none focus:ring-1 focus:ring-amber-400">
  <!-- Tombol Lirik -->
  <div class="flex items-center justify-between px-4 py-2">
    <!-- Tombol Download -->
    <a href="/music/MARSKKO.Mp3" download="MARSKKO.mp3"
      class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white text-sm font-semibold rounded hover:bg-blue-700 transition duration-200">
      <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
        <path d="M12 16l4-5h-3V4h-2v7H8l4 5zm-8 2h16v2H4v-2z" />
      </svg>
    </a>
    <!-- Tombol Lirik -->
    <button id="toggleLyricsBtn"
      class="text-sm text-blue-500 hover:underline text-white cursor-pointer focus:outline-none">
      Tampilkan Lirik
    </button>
    <span></span>
  </div>


  <!-- Kontainer Lirik -->
  <div id="lyricsContainer" class="hidden bg-gray-700 p-4 rounded-md text-sm leading-relaxed transition-all duration-300">
    <h2 class="font-semibold mb-2 center">Lirik Mars KKO</h2>
    <p class="text-sm leading-relaxed">
      <!-- Kamu bisa isi 1–2 baris lirik di sini, atau load dari file -->
      "KKO PAUD Kota Semarang sebagai mitra dalam berkarya
      <br>
      Berkomitmen tingkatkan profesionalisme sumber daya manusia
      <br>
      Membangun insan yang bekerja sama hadapi perkembangan dunia
      <br>
      Berbasis informasi cepat tepat akurat serta dapat dipercaya
      <br><br>
      Bekerja berkualitas jujur solid dan amanah mengelola masa depan bangsa
      <br>
      Untuk mewujudkan tujuan kita bersama berprestasi untuk semua
      <br>
      Bekerja berkualitas jujur solid dan amanah mengelola masa depan bangsa
      <br>
      Untuk mewujudkan tujuan kita bersama berprestasi untuk semua"
    </p>
  </div>
</section>