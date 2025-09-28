<?php

namespace App\Http\Controllers;

use App\Models\GaleriImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Event;
use App\Models\Galeri;

class Dashboard extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $loginTime = session()->get('admin_login_time');

        // Counter data
        $jumlahUser = User::where('role', 'user')->count();
        $jumlahAdmin = User::where('role', 'admin')->count();
        $jumlahSuperAdmin = User::where('role', 'SPadmin')->count();
        $jumlahGambar = GaleriImage::count();
        $jumlahEvent = Event::count();

        return view('admin.dashboard', [
            'judul' => 'Dashboard',
            'loginTime' => $loginTime,
            'user' => $user,
            'jumlahUser' => $jumlahUser,
            'jumlahAdmin' => $jumlahAdmin,
            'jumlahSuperAdmin' => $jumlahSuperAdmin,
            'jumlahGambar' => $jumlahGambar,
            'jumlahEvent' => $jumlahEvent,
        ]);
    }
}
