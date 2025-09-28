<?php

namespace App\Http\Controllers;

use App\Models\Galeri as GaleriModel;

class KategoriBar extends Controller
{
    public function showKategori($kategori)
    {
        // Ambil semua galeri dengan kategori yang diminta
        $galeriList = GaleriModel::with('gambar')
            ->where('kategori', $kategori)
            ->get();

        // Ambil deskripsi dari salah satu galeri
        $deskripsi = optional($galeriList->first())->deskripsi ?? 'Belum ada deskripsi untuk kategori ini.';

        // Ambil semua kategori unik untuk kategori bar
        $kategoriList = GaleriModel::select('kategori')
            ->distinct()
            ->orderBy('kategori', 'desc')
            ->pluck('kategori');


        return view('public.galeri.kategoribar.index', [
            'judul'         => "Kategori: {$kategori}",
            'kategori'     => $kategori,
            'deskripsi'    => $deskripsi,
            'galeriList'   => $galeriList,
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategori,
        ]);
    }
}
