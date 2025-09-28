<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'judul',
        'tagline',
        'jenis_acara',
        'waktu_mulai',
        'waktu_selesai',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'deskripsi',
        'aktivitas_lomba',
        'benefit',
        'link_juknis',
        'link_pendaftaran',
        'gambar',
    ];

    protected $casts = [
        'aktivitas_lomba' => 'array',
        'benefit' => 'array',
    ];
}
