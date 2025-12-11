<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// MIGRASI TABEL USERS/ADMIN
return new class extends Migration {
    
    // ===== UP: BUAT TABEL =====
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            // Primary Key
            $table->id();
            
            // Login credentials
            $table->string('username')->unique();  // Username untuk login
            $table->string('nama_lengkap');        // Nama lengkap admin
            
            // Authentication
            $table->string('password');            // Password (hash)
            $table->enum('role', ['admin', 'karyawan'])->default('karyawan'); // Hak akses
            $table->rememberToken();               // Token remember me
            
            // Timestamps
            $table->timestamps();                  // created_at & updated_at
        });
    }

    // ===== DOWN: HAPUS TABEL =====
    public function down()
    {
        Schema::dropIfExists('users');  // Rollback: hapus tabel
    }
};