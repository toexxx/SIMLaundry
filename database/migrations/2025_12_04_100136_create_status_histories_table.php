<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ===== UP: BUAT TABEL STATUS HISTORIES =====
    public function up(): void
    {
        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('order_laundry')->onDelete('cascade');
            $table->string('status');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    // ===== DOWN: HAPUS TABEL STATUS HISTORIES =====
    public function down(): void
    {
        Schema::dropIfExists('status_histories');
    }
};