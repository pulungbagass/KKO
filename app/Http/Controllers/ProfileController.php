<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;


class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('public.profile.index', [
            'judul' => 'Profil Saya',
            'user' => $user,
        ]);
    }



    public function update(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
        } catch (ValidationException $e) {
            // Cek apakah error berasal dari ukuran file
            if ($e->validator->errors()->has('profile_photo')) {
                $errorMessages = $e->validator->errors()->get('profile_photo');
                foreach ($errorMessages as $message) {
                    if (str_contains($message, 'kilobytes')) {
                        Flasher::set('Ukuran foto terlalu besar', 'Maksimal 2MB. Silakan unggah ulang.', 'danger');
                        return redirect()->back()->withErrors($e->validator)->withInput();
                    }
                }
            }

            // Jika error bukan dari ukuran, tetap lemparkan
            throw $e;
        }

        $user = User::find(Auth::id());

        // Update nama
        $user->name = $request->name;

        // Update foto profil jika ada
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $extension = $file->getClientOriginalExtension();

            // Nama file tetap berdasarkan ID user
            $filename = 'profile_' . $user->id . '.' . $extension;
            $path = 'profile_photos/' . $filename;

            // Hapus file lama jika ada
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            // Simpan dan timpa file
            Storage::disk('public')->putFileAs('profile_photos', $file, $filename);

            // Simpan URL ke database
            $user->profile_photo_url = Storage::url($path);
        }

        $user->save();

        Flasher::set('Profil berhasil diperbarui', 'Foto lama telah diganti dengan yang baru.', 'success');

        return redirect()->back();
    }
}
