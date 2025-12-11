<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // Fix jenis_laundry enum
    DB::statement("ALTER TABLE order_laundry 
        MODIFY COLUMN jenis_laundry 
        ENUM('regular', 'express', 'kilat') 
        CHARACTER SET utf8 COLLATE utf8_unicode_ci");
    
    // Fix status enum
    DB::statement("ALTER TABLE order_laundry 
        MODIFY COLUMN status 
        ENUM('diterima', 'dicuci', 'setrika', 'selesai', 'diambil') 
        CHARACTER SET utf8 COLLATE utf8_unicode_ci");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
