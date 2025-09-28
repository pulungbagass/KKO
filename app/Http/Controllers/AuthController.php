<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Flasher;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            Flasher::set('Anda sudah login', 'Akses login/register ditolak', 'warning');
            return redirect()->route('nav.index');
        }

        if (session('fromAuthMiddleware')) {
            Flasher::set('Akses ditolak', 'Silakan login terlebih dahulu', 'warning');
        }

        return view('admin.login', [
            'judul' => 'Login'
        ]);
    }


    public function registerForm()
    {
        if (Auth::check()) {
            Flasher::set('Anda sudah login', 'Akses login/register ditolak', 'warning');
            return redirect()->route('nav.index');
        }

        return view('admin.register', [
            'judul' => 'Register'
        ]);
    }


    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            if ($validator->errors()->has('email')) {
                Flasher::set('Registrasi Gagal', 'Email sudah terdaftar. Silakan login atau gunakan email lain.', 'warning');
            } else {
                Flasher::set('Registrasi Gagal', 'Silakan periksa kembali data yang diisi.', 'error');
            }

            return back()->withErrors($validator)->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        Flasher::set('Registrasi berhasil', 'Silakan login', 'success');
        return redirect()->route('login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        $maxAttempts = 3;
        $penaltyMinutes = 180;
        $attemptKey = 'login_attempts_' . $email;
        $penaltyKey = 'login_penalty_' . $email;

        // 🛡️ SPadmin bypass login protection
        $spadminEmail = config('defaults.spadmin_email');
        $spadminPassword = config('defaults.spadmin_password');

        if ($email === $spadminEmail) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                Flasher::set('Login Gagal', 'SPadmin tidak ditemukan di database.', 'danger');
                return back()->withErrors(['email' => 'SPadmin tidak ditemukan']);
            }

            if ($password !== $spadminPassword) {
                Flasher::set('Login Gagal', 'Password salah untuk SPadmin.', 'danger');
                return back()->withErrors(['password' => 'Password salah']);
            }

            Auth::login($user);
            session(['admin_login_time' => now()]);
            Flasher::set('Login berhasil', "Selamat datang kembali, Super Admin {$user->name}", 'success');
            return redirect()->route('dashboard');
        }

        // ⛔ Cek penalti aktif untuk user biasa
        if (Cache::has($penaltyKey)) {
            $timestamp = Cache::get($penaltyKey);
            $until = Carbon::createFromTimestamp($timestamp)->format('H:i');
            Flasher::set('Login Ditolak', "Email ini diblokir hingga pukul {$until} WIB", 'danger');
            return back()->withErrors(['email' => 'Email diblokir sementara']);
        }

        // 🔍 Cek user
        $user = User::where('email', $email)->first();
        if (! $user) {
            Flasher::set('Login Gagal', 'User tidak ditemukan. Silahkan daftar terlebih dahulu.', 'warning');
            return redirect()->route('register')->withErrors(['email' => 'User tidak ditemukan']);
        }

        // 🔐 Validasi password
        if (! Hash::check($password, $user->password)) {
            $attempts = Cache::get($attemptKey, 0) + 1;
            Cache::put($attemptKey, $attempts, now()->addMinutes($penaltyMinutes));

            $sisa = max(0, $maxAttempts - $attempts);

            if ($attempts >= $maxAttempts) {
                $expireAt = now()->addMinutes($penaltyMinutes)->timestamp;
                Cache::put($penaltyKey, $expireAt, $penaltyMinutes * 60);

                Flasher::set('Login Gagal', 'Email diblokir selama 3 jam karena terlalu banyak percobaan.', 'danger');
                return back()->withErrors(['email' => 'Terlalu banyak percobaan']);
            }

            Flasher::set('Login Gagal', "Password salah. Sisa kesempatan: {$sisa}", 'warning');
            return back()->withErrors(['password' => 'Password salah']);
        }

        // ✅ Login sukses
        Auth::login($user);
        Cache::forget($attemptKey);
        Cache::forget($penaltyKey);

        session(['admin_login_time' => now()]);
        Flasher::set('Login berhasil', "Hai, " . ucfirst($user->role) . " {$user->name}", 'success');

        return in_array($user->role, ['admin', 'SPadmin'])
            ? redirect()->route('dashboard')
            : redirect()->route('nav.index');
    }




    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Flasher::set('Logout berhasil', 'Sampai jumpa lagi', 'success');
        return redirect()->route('login');
    }
}
