<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // ===== UP: BUAT TABEL PEMBAYARAN =====
    public function up()
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('order_laundries')->onDelete('cascade');
            $table->decimal('jumlah_bayar', 10, 2);
            $table->string('metode_pembayaran')->default('cash');
            $table->date('tanggal_bayar');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    // ===== DOWN: HAPUS TABEL PEMBAYARAN =====
    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};