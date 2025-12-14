<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@admin.com'], // duplicate avoid
            [
                'name' => 'Admin',
                'password' => Hash::make('123456789'),
                'email_verified_at' => now(), // ✅ verified middleware issue fix
            ]
        );

        // 🔑 role assign
        $user->assignRole('admin');
    }
}
