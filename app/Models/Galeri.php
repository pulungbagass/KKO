<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $fillable = ['kategori', 'deskripsi'];

    public function gambar()
    {
        return $this->hasMany(GaleriImage::class, 'galeri_id');
    }
}
