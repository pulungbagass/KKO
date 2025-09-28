<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => config('defaults.spadmin_email')],
            [
                'name' => 'Super Admin',
                'password' => Hash::make(config('defaults.spadmin_password')),
                'role' => 'SPadmin',
            ]
        );
    }
}
