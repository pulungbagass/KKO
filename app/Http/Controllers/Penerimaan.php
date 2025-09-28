<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Helpers\Flasher;
use App\Models\Pendaftar;
use App\Models\AnggotaKKO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Storage;

class Penerimaan extends Controller
{
    public function viewKKOpenerimaan(Request $request)
    {
        $user = Auth::user();
        $limit = $request->get('limit', 25);
        $search = $request->get('search');

        $query = AnggotaKKO::query()
            ->where('status', 'pending'); // ✅ filter status dulu

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $anggota = $query->latest()->paginate($limit);

        return view('admin.penerimaan.anggotaKKO.index', [
            'judul' => 'Penerimaan Anggota KKO Paud',
            'anggota' => $anggota,
            'limit' => $limit,
            'search' => $search,
            'user' => $user,
        ]);
    }

    public function viewMagangpenerimaan(Request $request)
    {
        $user = Auth::user();

        $limit = $request->get('limit', 25);
        $search = $request->get('search');

        $query = Pendaftar::query()
            ->where('status', 'pending'); // ✅ filter status

        if ($search) {
            $query->where('email', 'LIKE', '%' . $search . '%');
        }

        $pendaftar = $query->orderBy('id', 'desc')->paginate($limit);

        return view('admin.penerimaan.magang.index', compact('pendaftar', 'limit', 'search'), [
            'judul' => 'Penerimaan Mahasiswa',
            'user' => $user,
        ]);
    }


    public function updateStatusMagang($id, $status)
    {
        $valid = ['terverifikasi', 'ditolak'];
        if (!in_array($status, $valid)) {
            abort(400, 'Status tidak valid');
        }

        $mhs = Pendaftar::findOrFail($id);
        $mhs->update(['status' => $status]);

        Flasher::set('Status diperbarui', "Data {$mhs->nama} diubah menjadi '{$status}'", 'success');
        return back();
    }
}
