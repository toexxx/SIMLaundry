<?php

use Illuminate\Support\Facades\Route;
// routes/api.php (tambahkan di atas atau dalam group api)
Route::get('/test-pembayaran', function() {
    return response()->json([
        'status' => 'ok',
        'message' => 'Test route working',
        'timestamp' => now(),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version()
    ]);
});

Route::get('/test-db', function() {
    try {
        // Test koneksi database
        DB::connection()->getPdo();
        
        // Test tabel order_laundry
        $count = DB::table('order_laundry')->count();
        
        return response()->json([
            'status' => 'ok',
            'database' => 'connected',
            'order_laundry_count' => $count,
            'tables' => [
                'order_laundry' => DB::getSchemaBuilder()->getColumnListing('order_laundry'),
                'pelanggans' => DB::getSchemaBuilder()->getColumnListing('pelanggans'),
                'pembayaran' => DB::getSchemaBuilder()->getColumnListing('pembayaran')
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'database_connected' => false
        ], 500);
    }
});
Route::get('/check-db-structure', function() {
    try {
        $tables = [
            'order_laundry' => DB::select('DESCRIBE order_laundry'),
            'pelanggans' => DB::select('DESCRIBE pelanggans'),
            'pembayaran' => DB::select('DESCRIBE pembayaran')
        ];
        
        return response()->json([
            'success' => true,
            'tables' => $tables
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});
Route::get('/orderan/fix-payment-statuses', [OrderLaundryController::class, 'fixPaymentStatuses']);
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// File ini kosong karena semua API routes didefinisikan di web.php
// Route::middleware('api')->group(function () {
//     // Tidak ada routes di sini
// });