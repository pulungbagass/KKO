<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Helpers\Flasher;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class Pendaftaran extends Controller
{
    public function formulir()
    {
        return view('public.formulir.index', [
            'judul' => 'Formulir',

        ]);
    }
    public function detail($id)
    {
        $user = Auth::user();

        $pendaftar = Pendaftar::findOrFail($id);

        $waNomor = $pendaftar->no_wa;
        $waLink = 'https://wa.me/62' . ltrim($waNomor, '0');

        $mulai = Carbon::parse($pendaftar->tanggal_mulai)->startOfDay();
        $selesai = Carbon::parse($pendaftar->tanggal_selesai)->startOfDay();

        $today = Carbon::now()->startOfDay();

        if ($today->lt($mulai)) {
            $status = 'Belum Mulai Magang';
        } elseif ($today->gte($mulai) && $today->lte($selesai)) {
            $status = 'Sedang Magang';
        } else {
            $status = 'Lulus';
        }

        // Durasi Magang (dalam hari)
        $interval = $mulai->diff($selesai);

        $durasiBulan = $interval->m + ($interval->y * 12); // total bulan
        $durasiHari = $interval->d; // sisa hari

        $durasiFormatted = "{$durasiBulan} bulan {$durasiHari} hari";


        return view('admin.angota.detail.magang', [
            'judul' => 'Detail Mahasiswa',
            'pendaftar' => $pendaftar,
            'waLink' => $waLink,
            'statusMagang' => $status,
            'durasiMagang' => $durasiFormatted,
            'user' => $user,
        ]);
    }



    public function viewMagang(Request $request)
    {
        $user = Auth::user();

        $limit = $request->get('limit', 25);
        $search = $request->get('search');

        $query = Pendaftar::query()
            ->where('status', 'terverifikasi'); // ✅ filter status

        if ($search) {
            $query->where('email', 'LIKE', '%' . $search . '%');
        }

        $pendaftar = $query->orderBy('id', 'desc')->paginate($limit);

        return view('admin.angota.magang', compact('pendaftar', 'limit', 'search'), [
            'judul' => 'Data Mahasiswa',
            'user' => $user,
        ]);
    }




    public function store(Request $request)
    {
        // 1. Validasi manual untuk field kosong
        $required = [
            'nama' => 'Nama Lengkap Mahasiswa',
            'univ' => 'Nama Perguruan Tinggi / Sekolah',
            'smester' => 'Semester',
            'jurusan' => 'Jurusan',
            'tanggal_mulai' => 'Tanggal Mulai',
            'tanggal_selesai' => 'Tanggal Selesai',
            'email' => 'Email',
            'no_wa' => 'Nomor WhatsApp',
            'mood' => 'Motivasi Bergabung'
        ];

        $errors = [];

        foreach ($required as $field => $label) {
            if (!$request->filled($field) || trim($request->$field) === '') {
                $errors[] = "$label belum diisi.";
            }
        }

        if (!empty($errors)) {
            Flasher::set('Form tidak lengkap', implode('<br>', $errors), 'error');
            return redirect()->route('pendaftaran.formulir')->withInput();
        }

        // 2. Validasi semester
        $semester = (int) $request->input('smester');
        if ($semester < 4 || $semester > 14) {
            Flasher::set('Semester tidak valid', 'isi antara 4–14', 'warning');
            return redirect()->route('pendaftaran.formulir')->withInput();
        }

        // 4. Validasi tanggal magang
        $tanggalMulai = Carbon::parse($request->input('tanggal_mulai'));
        $tanggalSelesai = Carbon::parse($request->input('tanggal_selesai'));

        if ($tanggalMulai->gt($tanggalSelesai)) {
            Flasher::set('Tanggal tidak valid', 'Tanggal mulai tidak boleh setelah tanggal selesai', 'warning');
            return redirect()->route('pendaftaran.formulir')->withInput();
        }

        // 3. Validasi email Gmail dan duplikat
        $email = trim($request->input('email'));

        if (!preg_match('/^[\w\.-]+@gmail\.com$/i', $email)) {
            Flasher::set('Email tidak valid', 'gunakan email Gmail', 'warning');
            return redirect()->route('pendaftaran.formulir')->withInput();
        }

        if (Pendaftar::where('email', $email)->exists()) {
            Flasher::set('Email sudah terdaftar', 'gunakan email lain atau periksa status pendaftaran!', 'warning');
            return redirect()->route('pendaftaran.formulir')->withInput();
        }

        // 4. Sanitasi input
        $data = $request->only(array_keys($required));
        $sanitized = array_map('htmlspecialchars', $data);

        // ✅ 5. Cek apakah email sudah terdaftar di tabel users
        if (!User::where('email', $email)->exists() || Auth::user()->email !== $email) {
            Flasher::set('Email tidak valid', 'Gunakan email akun yang sedang login untuk mengisi formulir', 'danger');
            return redirect()->route('pendaftaran.formulir')->withInput();
        }

        // 5. Simpan ke database
        Pendaftar::create($sanitized);


        Flasher::set('Formulir', 'berhasil dikirim', 'success');
        return redirect()->route('pendaftaran.formulir');
    }

    // Menampilkan detail pendaftar berdasarkan ID


    // Menghapus data pendaftar
    public function destroy($id)
    {
        try {
            $pendaftar = Pendaftar::findOrFail($id);
            $pendaftar->delete();

            Flasher::set('Data berhasil dihapus', 'Pendaftar telah dihapus dari sistem', 'success');
            return redirect()->back();
        } catch (\Exception $e) {
            Flasher::set('Gagal menghapus data', 'Terjadi kesalahan saat proses penghapusan', 'error');
            return redirect()->back();
        }
    }
}
