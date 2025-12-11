<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// ===== SEEDER DATA USER/ADMIN =====
class UserSeeder extends Seeder
{
    // ===== RUN: INSERT DATA USER =====
    public function run()
    {
        // 1. ADMIN (Pemilik/Super Admin)
        User::create([
            'username' => 'admin',
            'nama_lengkap' => 'Pemilik Laundry',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. KARYAWAN (Staf Operasional)
        User::create([
            'username' => 'karyawan',
            'nama_lengkap' => 'Karyawan Laundry',
            'password' => Hash::make('karyawan123'),
            'role' => 'karyawan',
        ]);
        
        // 3. KASIR (Staf Kasir)
        User::create([
            'username' => 'kasir',
            'nama_lengkap' => 'Kasir Laundry',
            'password' => Hash::make('kasir123'),
            'role' => 'karyawan',
        ]);
    }
}