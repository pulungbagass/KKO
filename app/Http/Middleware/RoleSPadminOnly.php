<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\Flasher;
use Illuminate\Support\Facades\Auth;

class RoleSPadminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$this->isSPadmin($user->role)) {
            Flasher::set('Akses ditolak.', "Anda bukan {$user->role}.", 'error');
            return redirect('/');
        }

        return $next($request);
    }

    protected function isSPadmin($role)
    {
        return $role === 'SPadmin';
    }
}
