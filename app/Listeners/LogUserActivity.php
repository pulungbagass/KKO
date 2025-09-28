<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Models\UserLog;

class LogUserActivity
{
    /**
     * Handle the login or logout event.
     */
    public function handle($event): void
    {
        $action = $event instanceof Login ? 'login' : 'logout';

        UserLog::create([
            'user_id' => $event->user->id,
            'action' => $action,
            'logged_at' => now(),
        ]);
    }
}
