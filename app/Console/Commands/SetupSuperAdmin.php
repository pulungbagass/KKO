<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SetupSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:spadmin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup default Super Admin user from .env';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = config('defaults.spadmin_email');
        $password = config('defaults.spadmin_password');

        if (! $email || ! $password) {
            $this->error('SPadmin email or password not set in .env');
            return;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($password),
                'role' => 'SPadmin',
            ]
        );

        $this->info("✅ Super Admin setup complete: {$user->email}");
    }
}
