<?php

namespace Database\Seeders; // <-- Pastikan baris ini ada dan benar

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrCreate agar tidak error jika dijalankan berkali-kali
        User::updateOrCreate(
            ['email' => 'admin@pmt.co.id'],
            [
                'name' => 'Admin PMT',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
    }
}