<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ===== UP: TAMBAH KOLOM STATUS PEMBAYARAN =====
    public function up(): void
    {
        Schema::table('order_laundry', function (Blueprint $table) {
            // Tambah kolom status_pembayaran setelah kolom status
            $table->enum('status_pembayaran', ['belum_lunas', 'lunas'])
                ->default('belum_lunas')
                ->after('status');
        });
    }

    // ===== DOWN: HAPUS KOLOM STATUS PEMBAYARAN =====
    public function down(): void
    {
        Schema::table('order_laundry', function (Blueprint $table) {
            // Hapus kolom status_pembayaran saat rollback
            $table->dropColumn('status_pembayaran');
        });
    }
};