<?php

namespace App\Http\Controllers;

use App\Helpers\Flasher;
use App\Models\Event;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Galeri as GaleriModel;


class NavController extends Controller
{


    // ======================================================================  HOME
    public function index()
    {
        $user = Auth::user();

        return view('home', [
            'judul' => 'Beranda',
            'user' => $user,

        ]);
    }

    // ======================================================================  Acara
    public function acara()
    {
        $user = Auth::user();

        $events = Event::latest()->get();

        return view('public.acara.index', [
            'judul' => 'Acara',
            'user' => $user,
            'events' => $events,

        ]);
    }
    
    public function detail_acara($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        return view('public.acara.detail', compact('event', 'user') + [
            'judul' => 'Acara-Detail',
        ]);
    }


    // ======================================================================  Galeri
    public function galeri(Request $request)
    {
        $kategori = $request->input('kategori', null);

        // Ambil semua kategori unik untuk ditampilkan di kategori bar
        $kategoriList = GaleriModel::select('kategori')
            ->distinct()
            ->orderBy('kategori', 'desc')
            ->pluck('kategori');

        // Ambil galeri berdasarkan kategori (jika ada)
        $query = GaleriModel::with('gambar')
            ->orderBy('id', 'desc');

        if ($kategori !== null) {
            $query->where('kategori', $kategori);
        }
        $galeriList = $query->get();
        $deskripsi = optional($galeriList->first())->deskripsi ?? 'Belum ada deskripsi untuk kategori ini.';

        $user = Auth::user();

        return view('public.galeri.index', [
            'judul'         => 'Galeri',
            'user'          => $user,
            'deskripsi'    => $deskripsi,
            'galeriList'    => $galeriList,
            'kategoriList'  => $kategoriList,
            'kategoriAktif' => $kategori, // opsional: untuk highlight kategori aktif
        ]);
    }

    // ======================================================================  anggota
    public function profileKKO()
    {
        $user = Auth::user();

        return view('public.profileKKO.index', [
            'judul' => 'Profile KKO',
            'user' => $user,

        ]);
    }

    // ======================================================================  Formulir
    public function formulir()
    {
        $user = Auth::user();

        return view('public.formulir.index', [
            'judul' => 'Formulir',
            'user' => $user,

        ]);
    }

    // ======================================================================  Download
    public function download()
    {
        return view('download.index', [
            'judul' => 'Download',

        ]);
    }

    public function legalitas()
    {
        return view('download.legalitas', [
            'judul' => 'Download-legalitas',

        ]);
    }

    // ======================================================================  Arkas
    public function arkas()
    {
        return view('public.arkas.index', [
            'judul' => 'Arkas',

        ]);
    }

    // ======================================================================  Kontak
    public function kontak()
    {
        $user = Auth::user();

        return view('public.kontak.index', [
            'judul' => 'Kontak',
            'user' => $user,
        ]);
    }
}
