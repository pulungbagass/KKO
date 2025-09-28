<?php

namespace App\Http\Controllers;

use App\Helpers\Flasher;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Galeri as GaleriModel;
use App\Models\GaleriImage as GambarModel;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class Galeri extends Controller
{
    public function data(Request $request)
    {
        $user = Auth::user();
        $loginTime = session()->get('admin_login_time');

        $limit = $request->get('limit', 25);
        $search = $request->get('search');

        $query = GaleriModel::with('gambar')->latest();

        if ($search) {
            $query->where('kategori', 'like', "%{$search}%");
        }

        $galeri = $query->paginate($limit);

        return view('admin.galeri.data', [
            'judul' => 'Data Galeri',
            'loginTime' => $loginTime,
            'user' => $user,
            'galeri' => $galeri,
            'limit' => $limit,
            'search' => $search,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'kategori'   => 'required|string|max:255',
                'deskripsi'  => 'nullable|string',
                'gambar'     => 'nullable|array',
                'gambar.*'   => 'image|mimes:jpg,jpeg,png|max:5120',
            ]);
        } catch (ValidationException $e) {
            // Cek apakah error berasal dari gambar.* (ukuran atau format)
            if ($e->validator->errors()->has('gambar.*')) {
                Flasher::set('Gagal Upload Gambar', 'Pastikan ukuran gambar maksimal 5MB dan format JPG/JPEG/PNG', 'warning');
            } else {
                Flasher::set('Validasi Gagal', 'Periksa kembali input yang Anda masukkan', 'danger');
            }

            return redirect()->route('galeri.create')->withErrors($e->validator)->withInput();
        }

        $slugKategori = Str::slug($request->kategori);
        $folder = "galeri/{$slugKategori}";

        // Cek apakah kategori sudah ada
        if (GaleriModel::where('kategori', $request->kategori)->exists()) {
            Flasher::set(
                "Kategori '{$request->kategori}' sudah ada.",
                " Silakan gunakan fitur edit untuk menambahkan gambar.",
                'warning'
            );

            return redirect()->route('galeri.data');
        }

        // Buat galeri baru
        $galeri = GaleriModel::create([
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        // Simpan gambar jika ada
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $index => $file) {
                $ext = $file->getClientOriginalExtension();
                $filename = $slugKategori . '_' . ($index + 1) . '.' . $ext;
                $path = $file->storeAs($folder, $filename, 'public');

                $galeri->gambar()->create(['path' => $path]);
            }
        }

        Flasher::set("Berhasil Menambahkan Data '{$request->kategori}'", 'Kategori dan gambar berhasil disimpan', 'success');
        return redirect()->route('galeri.data');
    }


    public function show($id)
    {
        $galeri = GaleriModel::with('gambar')->findOrFail($id);

        return view('admin.galeri.edit', [
            'judul'        => 'Edit Galeri',
            'user'         => Auth::user(),
            'loginTime'    => session('admin_login_time'),
            'galeri'       => $galeri,
        ]);
    }

    public function create()
    {
        return view('admin.galeri.form', [
            'judul'        => 'Tambah Galeri',
            'user'         => Auth::user(),
            'loginTime'    => session('admin_login_time'),
            'kategoriList' => GaleriModel::distinct()->pluck('kategori'),
        ]);
    }


    public function update(Request $request, $id)
    {
        $galeri = GaleriModel::with('gambar')->findOrFail($id);

        // Update kategori dan deskripsi
        $galeri->update([
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        // Hapus gambar yang tidak ada di request
        $gambarAktif = $request->input('gambar_aktif', []);
        foreach ($galeri->gambar as $gambar) {
            if (!in_array($gambar->id, $gambarAktif)) {
                Storage::delete($gambar->path);
                $gambar->delete();
            }
        }

        // Hitung ulang jumlah gambar setelah penghapusan
        $jumlahGambarTersisa = $galeri->gambar()->count();

        // Upload gambar baru
        if ($request->hasFile('gambar')) {
            $folder = 'galeri/' . Str::slug($galeri->kategori);

            foreach ($request->file('gambar') as $i => $file) {
                $ext = $file->getClientOriginalExtension();
                $filename = Str::slug($galeri->kategori) . '_' . ($jumlahGambarTersisa + $i + 1) . '.' . $ext;
                $path = $file->storeAs($folder, $filename, 'public');

                $galeri->gambar()->create(['path' => $path]);
            }
        }
        Flasher::set('Berhasil Update Data', 'Data berhasil diupdate', 'success');
        return redirect()->route('galeri.data');
    }




    public function destroy($id)
    {
        $galeri = GaleriModel::with('gambar')->findOrFail($id);
        $folder = 'galeri/' . Str::slug($galeri->kategori);

        // Hapus semua file gambar dari storage
        foreach ($galeri->gambar as $gambar) {
            if (Storage::disk('public')->exists($gambar->path)) {
                Storage::disk('public')->delete($gambar->path);
            }
        }

        // Hapus folder kategori dari storage
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        // Hapus relasi gambar dari database
        $galeri->gambar()->delete();

        // Hapus galeri utama
        $galeri->delete();

        Flasher::set('Berhasil Menghapus Data', 'Data berhasil dibuang', 'success');
        return redirect()->route('galeri.data');
    }
}
