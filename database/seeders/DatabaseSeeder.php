<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Litera',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admincantik123'),
            'role' => 'admin',
        ]);

        // Anggota
        User::create([
            'name' => 'Jefri Nichole',
            'email' => 'jefri@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'anggota',
        ]);
    }
}
