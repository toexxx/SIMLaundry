<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// MIGRASI TABEL PELANGGAN
return new class extends Migration {
    
    // ===== UP: BUAT TABEL =====
    public function up()
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            // Primary Key
            $table->id();  // Otomatis jadi kolom 'id' (integer, auto increment)
            
            // Data pelanggan
            $table->string('nama', 100);               // Nama pelanggan (max 100 char)
            $table->string('no_telepon', 20)->nullable(); // No. telepon (bisa null)
            $table->text('alamat')->nullable();        // Alamat (bisa null)
            
            // Tanggal daftar (default: tanggal sekarang)
            $table->date('tanggal_daftar')->useCurrent();
            
            // Timestamps
            $table->timestamps();  // created_at, updated_at
        });
    }

    // ===== DOWN: HAPUS TABEL =====
    public function down()
    {
        Schema::dropIfExists('pelanggans');  // Hapus tabel 'pelanggans'
    }
};