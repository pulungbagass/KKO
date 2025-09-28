<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';

    protected $fillable = [
        'nama', 'univ', 'smester', 'jurusan',
        'tanggal_mulai', 'tanggal_selesai',
        'email', 'no_wa', 'mood','status'
    ];
}
