<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class AnggotaKKO extends Model
{
    protected $table = 'anggota_k_k_o';

    protected $fillable = [
        'nama',
        'jabatan',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'kecamatan',
        'kelurahan',
        'pendidikan',
        'noTlpn',
        'email',
        'status',
    ];
}

