<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKKO;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Event;
use App\Models\GaleriImage;
use App\Helpers\Flasher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Cache\Store;
use App\Models\UserLog;

class Manajer extends Controller
{
    public function index()
    {
        $loginTime = session()->get('admin_login_time');
        $limit = request('limit', 25);
        $bulan = request('bulan');

        $query = UserLog::with('user')->latest('logged_at');

        if ($bulan) {
            $query->whereMonth('logged_at', $bulan);
        }

        $logs = $limit === 'all'
            ? $query->get()
            : $query->take((int) $limit)->get();

        $jumlahUser = User::where('role', 'user')->count();
        $jumlahAdmin = User::where('role', 'admin')->count();
        $jumlahSuperAdmin = User::where('role', 'SPadmin')->count();
        $jumlahGambar = GaleriImage::count();
        $jumlahEvent = Event::count();
        $user = Auth::user();

        return view('admin.manajemen.index', [
            'judul' => 'Manajemen',
            'user' => $user,
            'loginTime' => $loginTime,
            'jumlahUser' => $jumlahUser,
            'jumlahAdmin' => $jumlahAdmin,
            'jumlahSuperAdmin' => $jumlahSuperAdmin,
            'jumlahGambar' => $jumlahGambar,
            'jumlahEvent' => $jumlahEvent,
            'logs' => $logs,
        ]);
    }


    public function clear()
    {
        UserLog::truncate(); // Hapus semua data
        Flasher::set('Log Dihapus', 'Semua aktivitas user telah dibersihkan.', 'danger');
        return redirect()->back();
    }


    public function detail($id)
    {
        $user = User::findOrFail($id);

        return view('admin.manajemen.detail', [
            'judul' => 'Detail User',
            'user' => $user,
        ]);
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,admin,SPadmin',
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        Flasher::set('Role Diperbarui', "Status role untuk {$user->name} telah diubah menjadi {$request->role}.", 'success');
        return redirect()->route('user.detail', $id);
    }



    public function user(Request $request)
    {
        $user = Auth::user();

        // Ambil parameter limit dan search dari query string
        $limit = $request->input('limit', 25); // default 25
        $search = $request->input('search');

        // Query user dengan filter pencarian
        $usersQuery = User::query();

        if ($search) {
            $usersQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Paginate hasil dengan limit
        $users = $usersQuery->paginate($limit)->withQueryString();

        return view('admin.manajemen.user', [
            'judul' => 'Manajemen User',
            'users' => $users,
            'user' => $user,
            'limit' => $limit,
            'search' => $search,
        ]);
    }



    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi: tidak bisa hapus diri sendiri
        if (Auth::id() === $user->id) {
            Flasher::set('ERROR', 'Tidak bisa menghapus akun sendiri.', 'danger');
            return redirect()->back();
        }

        $email = $user->email;
        $nama = $user->name;
        $foto = $user->profile_photo_url;

        // Hapus file foto profil jika ada
        if ($foto) {
            // Ambil path relatif dari URL
            $relativePath = str_replace('/storage/', '', $foto);
            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
        }

        // Hapus user
        $user->delete();

        // Hapus data terkait
        $pendaftarDeleted = Pendaftar::where('email', $email)->delete();
        $anggotaDeleted = AnggotaKKO::where('email', $email)->delete();

        // Buat pesan flasher
        $deletedTables = [];
        if ($pendaftarDeleted) $deletedTables[] = 'Pendaftar';
        if ($anggotaDeleted) $deletedTables[] = 'Anggota KKO';

        $tableInfo = count($deletedTables)
            ? ' dan juga di tabel: ' . implode(', ', $deletedTables) : '';

        Flasher::set(
            'User Dihapus',
            "Data {$nama} dengan email {$email} telah dihapus secara permanen, termasuk foto profil{$tableInfo}.",
            'danger'
        );

        return redirect()->route('manager.user');
    }
}
