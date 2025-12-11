<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\OrderLaundryController;
use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Route;

//---- redirect root URL ke halaman login ----//
Route::get('/', function () {
    return redirect('/login');
});

//===========================================
// ROUTE UNTUK AUTHENTIKASI (TANPA PROTECTION)
//===========================================

//---- form login dan proses login ----//
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//===========================================
// PROTECTED ROUTES (HARUS LOGIN DULU)
//===========================================
Route::middleware(['auth'])->group(function () {
    
    //---- route dashboard utama ----//
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    //========== ROUTE UNTUK PELANGGAN ==========//
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    
    //========== ROUTE UNTUK ORDER LAUNDRY ==========//
    //---- CRUD orderan melalui web interface ----//
    Route::get('/orderan', [OrderLaundryController::class, 'index'])->name('orderan.index');
    Route::get('/orderan/create', [OrderLaundryController::class, 'create'])->name('orderan.create');
    Route::get('/orderan/{id}', [OrderLaundryController::class, 'show'])->name('orderan.show');
    Route::get('/orderan/{id}/edit', [OrderLaundryController::class, 'edit'])->name('orderan.edit');
    
    Route::post('/orderan', [OrderLaundryController::class, 'store'])->name('orderan.store.web');
    Route::put('/orderan/{id}', [OrderLaundryController::class, 'update'])->name('orderan.update.web');
    Route::delete('/orderan/{id}', [OrderLaundryController::class, 'destroy'])->name('orderan.destroy.web');
    
    //========== ROUTE UNTUK STATUS ORDERAN ==========//
    Route::get('/status-orderan', [OrderLaundryController::class, 'statusOrderanView'])
        ->name('status-orderan.index');
    
    //========== ROUTE UNTUK PEMBAYARAN ==========//
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    
    //========== ROUTE UNTUK LAPORAN ==========//
    Route::get('/laporan', function () {
        return view('laporan.index');
    })->name('laporan.index');
    
    //===========================================
    // GROUP API ROUTES (UNTUK AJAX/API CALLS)
    //===========================================
    Route::prefix('api')->group(function () {
        
        //---- API untuk CRUD pelanggan (AJAX operations) ----//
        Route::get('/pelanggan', [PelangganController::class, 'getData'])->name('pelanggan.data');
        Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::get('/pelanggan/{id}', [PelangganController::class, 'show'])->name('pelanggan.show');
        Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
        Route::get('/pelanggan-list', [PelangganController::class, 'getList'])->name('pelanggan.list');
        
        //---- API untuk CRUD order laundry ----//
        Route::get('/orderan', [OrderLaundryController::class, 'getAllOrders'])->name('orderan.data');
        Route::get('/orderan/pelanggan-list', [OrderLaundryController::class, 'getPelangganList'])->name('orderan.pelanggan-list');
        Route::get('/orderan/{id}', [OrderLaundryController::class, 'getOrder'])->name('orderan.show.api');
        Route::get('/orderan/{id}/history', [OrderLaundryController::class, 'getOrderHistory'])->name('orderan.history');
        Route::post('/orderan', [OrderLaundryController::class, 'storeOrder'])->name('orderan.store.api');
        Route::put('/orderan/{id}', [OrderLaundryController::class, 'updateOrder'])->name('orderan.update.api');
        Route::delete('/orderan/{id}', [OrderLaundryController::class, 'deleteOrder'])->name('orderan.destroy.api');
        
        //---- API untuk update status orderan ----//
        Route::put('/orderan/{id}/status', [OrderLaundryController::class, 'updateStatus'])
            ->name('orderan.update-status');
        Route::get('/status-orderan', [OrderLaundryController::class, 'getStatusData'])->name('status-orderan.data');
        
        //---- API untuk pembayaran orderan ----//
        Route::put('/orderan/{id}/bayar', [OrderLaundryController::class, 'bayarOrder'])
            ->name('orderan.bayar');
            
        //---- API untuk CRUD pembayaran ----//
        // GET DATA - menggunakan '/pembayaran-data' untuk hindari konflik route
        Route::get('/pembayaran-data', [PembayaranController::class, 'getData'])->name('pembayaran.data');
        
        // PROSES PEMBAYARAN
        Route::post('/pembayaran/process', [PembayaranController::class, 'processPayment'])
            ->name('pembayaran.process');
            
        // CRUD lainnya untuk pembayaran
        Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::put('/pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
        Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
        
        //---- API untuk data laporan ----//
        Route::get('/laporan', [OrderLaundryController::class, 'getLaporanData'])->name('laporan.data');
        
        //---- API untuk debugging/check sistem ----//
        Route::get('/check-tables', function() {
            return response()->json([
                'status' => 'ok',
                'message' => 'API routes working',
                'timestamp' => now()
            ]);
        });
    });
});

//===========================================
// ROUTE TAMBAHAN DI LUAR MIDDLEWARE AUTH
// (Mungkin untuk kebutuhan khusus)
//===========================================

//---- route dashboard dengan controller khusus ----//
// routes/web.php
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/', [DashboardController::class, 'index'])->name('home');

//---- route untuk laporan dengan controller khusus ----//
// routes/web.php
use App\Http\Controllers\LaporanController;

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
    Route::get('/export-pdf', [LaporanController::class, 'exportPDF'])->name('laporan.export.pdf');
});