<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Log;
use Closure;
use App\Helpers\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class AdminSessionTimeout
{
    protected $timeoutMinutes = 60;

    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request); // Skip jika belum login
        }

        $user = Auth::user();

        if ($this->isAdmin($user->role)) {
            $loginTime = Session::get('admin_login_time');

            if ($loginTime && $this->isExpired($loginTime)) {
                Auth::logout();
                Session::forget('admin_login_time');

                Flasher::set('Session berakhir', 'Silakan login kembali', 'warning');
                return redirect()->route('login');
            }
        }

        return $next($request);
    }

    protected function isAdmin($role)
    {
        return in_array($role, ['admin', 'SPadmin']);
    }

    protected function isExpired($loginTime)
    {
        try {
            $loginCarbon = Carbon::createFromFormat('Y-m-d H:i:s', $loginTime, config('app.timezone'));
            $now = Carbon::now(config('app.timezone'));

            $elapsed = $now->diffInMinutes($loginCarbon);

            Log::info("✅ AdminSessionTimeout aktif. Elapsed: {$elapsed} menit");
            Log::info("🕒 Sekarang: {$now->toDateTimeString()}");
            Log::info("🕒 Login: {$loginCarbon->toDateTimeString()}");

            return $elapsed >= $this->timeoutMinutes;
        } catch (\Exception $e) {
            Log::warning('❌ Gagal parsing waktu login admin: ' . $e->getMessage());
            return false;
        }
    }

}
