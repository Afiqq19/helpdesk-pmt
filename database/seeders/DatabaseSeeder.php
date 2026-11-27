<?php

namespace Database\Seeders; // <-- Pastikan baris ini ada dan benar

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@pmt.co.id'],
            [
                'name' => 'Admin PMT',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'nipp' => '10001',
                'unit' => 'IT Support',
                'phone' => '081200001111',
            ]
        );

        // 2. Akun Manager
        User::updateOrCreate(
            ['email' => 'manager@pmt.co.id'],
            [
                'name' => 'Manager PMT',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'nipp' => '10002',
                'unit' => 'Manajemen IT',
                'phone' => '081200002222',
            ]
        );

        // 3. Akun Supervisor
        User::updateOrCreate(
            ['email' => 'supervisor@pmt.co.id'],
            [
                'name' => 'Supervisor PMT',
                'password' => Hash::make('password123'),
                'role' => 'supervisor',
                'nipp' => '10003',
                'unit' => 'Operasional IT',
                'phone' => '081200003333',
            ]
        );

        // 4. Akun Technician
        User::updateOrCreate(
            ['email' => 'teknisi@pmt.co.id'],
            [
                'name' => 'Teknisi PMT',
                'password' => Hash::make('password123'),
                'role' => 'technician',
                'nipp' => '10004',
                'unit' => 'Network & Hardware',
                'phone' => '081200004444',
            ]
        );

        // 5. Akun User / Pelapor
        User::updateOrCreate(
            ['email' => 'user@pmt.co.id'],
            [
                'name' => 'User Pegawai PMT',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'nipp' => '10005',
                'unit' => 'Keuangan',
                'phone' => '081200005555',
            ]
        );
    }
}