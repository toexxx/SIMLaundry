<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// MIGRASI TABEL ORDER LAUNDRY
return new class extends Migration
{
    // ===== UP: BUAT TABEL =====
    public function up()
    {
        Schema::create('order_laundry', function (Blueprint $table) {
            // Primary Key
            $table->id();  // Kolom 'id' (otomatis PK, auto increment)
            
            // Foreign Key ke tabel pelanggans
            $table->foreignId('pelanggan_id')->constrained('pelanggans');
            // Nama kolom: pelanggan_id
            // Referensi: tabel pelanggans, kolom id
            
            // Data order
            $table->string('no_order', 20)->unique();  // No. order unik
            $table->date('tanggal_masuk');             // Tanggal terima
            $table->date('tanggal_selesai');           // Estimasi selesai
            
            // Jenis layanan (hanya 3 pilihan)
            $table->enum('jenis_laundry', ['reguler', 'express', 'kilat']);
            
            // Berat & harga
            $table->decimal('berat', 5, 2);      // Max 999.99 kg, 2 desimal
            $table->decimal('total_harga', 10, 2); // Max 99,999,999.99, 2 desimal
            
            // Status order (5 tahapan)
            $table->enum('status', ['pending', 'dicuci', 'disetrika', 'selesai', 'diambil']);
            
            // Catatan opsional
            $table->text('catatan')->nullable();
            
            // Timestamps
            $table->timestamps();  // created_at, updated_at
        });
    }

    // ===== DOWN: HAPUS TABEL =====
    public function down()
    {
        Schema::dropIfExists('order_laundry');  // Hapus tabel
    }
};