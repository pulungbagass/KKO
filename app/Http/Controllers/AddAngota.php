<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKKO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Event;
use App\Helpers\Flasher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Cache\Store;

class AddAngota extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('public.formulir.kkoDaftar', [
            'judul' => 'Anggota_KKO',
            'user' => $user,
        ]);
    }
    public function detail($id)
    {
        $anggota = AnggotaKKO::findOrFail($id);

        return view('admin.angota.detail.kko', [
            'judul' => 'Detail Anggota',
            'anggota' => $anggota,
        ]);
    }
    public function updateStatus($id, $status)
    {
        $valid = ['terverifikasi', 'ditolak'];

        if (!in_array($status, $valid)) {
            abort(400, 'Status tidak valid');
        }

        $anggota = AnggotaKKO::findOrFail($id);
        $anggota->update(['status' => $status]);

        // 🔄 Jika status terverifikasi, update role user
        if ($status === 'terverifikasi') {
            $user = User::where('email', $anggota->email)->first();

            if ($user) {
                $user->update(['role' => 'admin']);
            }
        }

        Flasher::set('Status diperbarui', "Anggota {$anggota->nama} diubah menjadi '{$status}'", 'success');
        return back();
    }


    public function viewKKOdata(Request $request)
    {
        $user = Auth::user();
        $limit = $request->get('limit', 25);
        $search = $request->get('search');

        $query = AnggotaKKO::query()
            ->where('status', 'terverifikasi'); // ✅ filter status dulu

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $anggota = $query->latest()->paginate($limit);

        return view('admin.angota.kko', [
            'judul' => 'Data Anggota KKO Paud',
            'anggota' => $anggota,
            'limit' => $limit,
            'search' => $search,
            'user' => $user,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kecamatan' => 'nullable|string|max:255',
            'kelurahan' => 'nullable|string|max:255',
            'pendidikan' => 'nullable|string|max:255',
            'noTlpn' => 'nullable|string|max:20',
            'email' => 'required|email|unique:anggota_k_k_o,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan atau sudah terdaftar, silakan cek status Anda.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
        ]);

        // Cek apakah email valid dan sesuai dengan akun login
        $emailValid = User::where('email', $validated['email'])->exists();
        $emailMatch = Auth::check() && Auth::user()->email === $validated['email'];

        if (!($emailValid && $emailMatch)) {
            Flasher::set(
                'Gagal Menambahkan',
                'Email harus terdaftar dan sesuai dengan akun yang sedang login.',
                'danger'
            );
            return redirect()->back()->withInput();
        }

        // Simpan data anggota
        try {
            AnggotaKKO::create([
                ...$validated,
                'status' => 'pending',
            ]);

            Flasher::set(
                'Berhasil Menambahkan Anggota',
                "Data {$validated['nama']} telah ditambahkan dengan status pending.",
                'success'
            );
            return redirect()->back();
        } catch (\Exception $e) {
            Flasher::set('Gagal Menyimpan Data', 'Terjadi kesalahan saat menyimpan. Silakan coba lagi.', 'danger');
            return redirect()->back()->withInput();
        }
    }




    public function destroy($id)
    {
        $anggota = AnggotaKKO::findOrFail($id);
        $anggota->delete();

        Flasher::set('Berhasil Menghapus Data', "Data telah Dihapus.", 'success');
        return redirect()->route('data.kko');
    }
}
