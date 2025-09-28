<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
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

        if (!$this->isAdmin($user->role)) {
            Flasher::set('Akses ditolak.', 'Anda bukan admin.', 'error');
            return redirect('/');
        }

        return $next($request);
    }

    protected function isAdmin($role)
    {
        return in_array($role, ['admin', 'SPadmin']);
    }
}
