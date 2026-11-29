<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nadamerdu.test'],
            [
                'name' => 'Admin Studio',
                'role' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@nadamerdu.test'],
            [
                'name' => 'Staff Operasional',
                'role' => 'staff',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
    }
}
