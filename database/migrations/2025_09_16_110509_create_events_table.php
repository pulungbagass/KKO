<?php

// database/migrations/xxxx_xx_xx_create_events_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('tagline')->nullable();
            $table->string('jenis_acara');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('lokasi');
            $table->text('deskripsi');

            $table->json('aktivitas_lomba')->nullable(); // array input
            $table->json('benefit')->nullable(); // array input

            $table->string('link_juknis')->nullable();
            $table->string('link_pendaftaran');

            $table->string('gambar')->nullable(); // nanti kita konfigurasi

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
