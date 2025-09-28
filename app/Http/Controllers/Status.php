<?php

namespace App\Http\Controllers;

use App\Helpers\Flasher;
use App\Models\Pendaftar;
use App\Models\AnggotaKKO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Status extends Controller
{
    public function form()
    {
        $user = Auth::user();
        $email = $user?->email;

        $magang = Pendaftar::where('email', $email)->first();
        $anggota = AnggotaKKO::where('email', $email)->first();

        return view('public.kontak.status', [
            'judul' => 'Kontak',
            'user' => $user,
            'email' => $email,
            'magang' => $magang,
            'anggota' => $anggota,
        ]);
    }

    public function check(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $inputEmail = $request->input('email');
        $userEmail = Auth::user()?->email;

        // Validasi: hanya bisa cek email milik akun login
        if ($inputEmail !== $userEmail) {
            Flasher::set('Email yang anda cari tidak valid', 'Silakan masukkan email yang sesuai dengan akun login.', 'danger');
            return redirect()->back()->withInput();
        }

        $magang = Pendaftar::where('email', $inputEmail)->first();
        $anggota = AnggotaKKO::where('email', $inputEmail)->first();

        return view('public.kontak.status', [
            'judul' => 'Kontak',
            'email' => $inputEmail,
            'magang' => $magang,
            'anggota' => $anggota,
            'showResult' => true, 
        ]);
    }
}
