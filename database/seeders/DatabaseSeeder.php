<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun admin SIXCARWASH
        User::create([
            'name' => 'Admin SIXCARWASH',
            'email' => 'admin@sixcarwash.com',
            'password' => Hash::make('password123'), // Password wajib di-hash
        ]);
    }
}