<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// ==================== 1. IMPORT MODEL YANG DIGUNAKAN ====================
// Mengimpor model-model yang diperlukan untuk dashboard
use App\Models\Pelanggan;
use App\Models\OrderLaundry;  // Model untuk data order laundry
use App\Models\Pembayaran;    // Model untuk data pembayaran

class DashboardController extends Controller
{
    // ==================== 2. METHOD UTAMA DASHBOARD ====================
    // Menampilkan halaman dashboard dengan data statistik
    public function index()
    {
        try {
            // ==================== 2.1 TOTAL PELANGGAN ====================
            // Menghitung jumlah total pelanggan dari database
            $totalPelanggan = Pelanggan::count();
            
            // ==================== 2.2 ORDERAN AKTIF (BELUM SELESAI) ====================
            // Menghitung order yang belum selesai (status bukan Selesai/Sudah Diambil)
            $orderanAktif = OrderLaundry::where(function($query) {
                $query->whereNotIn('status', ['Selesai', 'Sudah Diambil', 'Selesai & Diambil'])
                      ->orWhereNull('status');
            })->count();
            
            // ==================== 2.3 ORDER SELESAI HARI INI ====================
            // Menghitung order yang selesai pada hari ini
            $today = Carbon::today();
            $selesaiHariIni = OrderLaundry::whereDate('created_at', $today)
                ->where('status', 'Selesai')
                ->count();
            
            // ==================== 2.4 PENDAPATAN MINGGU INI ====================
            // Menghitung total pendapatan dari Senin hingga Minggu minggu ini
            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWeek = Carbon::now()->endOfWeek();
            
            $pendapatanMingguIni = Pembayaran::whereBetween('tanggal_bayar', [$startOfWeek, $endOfWeek])
                ->where('status_bayar', 'Sudah Bayar')
                ->sum('total_bayar');
            
            // ==================== 2.5 PENDAPATAN 7 HARI TERAKHIR UNTUK CHART ====================
            // Mengambil data pendapatan harian untuk 7 hari terakhir (untuk chart)
            $pendapatanHarian = Pembayaran::select(
                    DB::raw('DATE(tanggal_bayar) as tanggal'),
                    DB::raw('SUM(total_bayar) as total')
                )
                ->whereBetween('tanggal_bayar', [Carbon::now()->subDays(7), Carbon::now()])
                ->where('status_bayar', 'Sudah Bayar')
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();
            
            // ==================== 2.6 ORDER TERBARU ====================
            // Mengambil 5 order terbaru untuk ditampilkan di dashboard
            $orderTerbaru = OrderLaundry::with('pelanggan')
                ->latest()
                ->take(5)
                ->get();
            
            // ==================== 2.7 KIRIM DATA KE VIEW ====================
            // Mengirim semua data statistik ke view dashboard
            return view('dashboard', compact(
                'totalPelanggan',
                'orderanAktif',
                'selesaiHariIni',
                'pendapatanMingguIni',
                'pendapatanHarian',
                'orderTerbaru'
            ));
            
        } catch (\Exception $e) {
            // ==================== 2.8 FALLBACK JIKA MODEL ERROR ====================
            // Jika terjadi error dengan model, gunakan Query Builder sebagai fallback
            return $this->fallbackDashboard();
        }
    }
    
    // ==================== 3. METHOD FALLBACK DASHBOARD ====================
    // Alternatif menggunakan Query Builder jika model Eloquent error
    private function fallbackDashboard()
    {
        try {
            // ==================== 3.1 TOTAL PELANGGAN (QUERY BUILDER) ====================
            $totalPelanggan = DB::table('pelanggan')->count();
            
            // ==================== 3.2 ORDERAN AKTIF (QUERY BUILDER) ====================
            $orderanAktif = DB::table('order_laundry')
                ->where(function($query) {
                    $query->whereNotIn('status', ['Selesai', 'Sudah Diambil', 'Selesai & Diambil'])
                          ->orWhereNull('status');
                })
                ->count();
            
            // ==================== 3.3 SELESAI HARI INI (QUERY BUILDER) ====================
            $today = Carbon::today()->toDateString();
            $selesaiHariIni = DB::table('order_laundry')
                ->whereDate('created_at', $today)
                ->where('status', 'Selesai')
                ->count();
            
            // ==================== 3.4 PENDAPATAN MINGGU INI (QUERY BUILDER) ====================
            $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
            $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
            
            $pendapatanMingguIni = DB::table('pembayaran')
                ->whereBetween('tanggal_bayar', [$startOfWeek, $endOfWeek])
                ->where('status_bayar', 'Sudah Bayar')
                ->sum('total_bayar');
            
            // ==================== 3.5 PENDAPATAN 7 HARI TERAKHIR (QUERY BUILDER) ====================
            $pendapatanHarian = DB::table('pembayaran')
                ->select(
                    DB::raw('DATE(tanggal_bayar) as tanggal'),
                    DB::raw('SUM(total_bayar) as total')
                )
                ->whereBetween('tanggal_bayar', [Carbon::now()->subDays(7)->toDateString(), Carbon::now()->toDateString()])
                ->where('status_bayar', 'Sudah Bayar')
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();
            
            // ==================== 3.6 ORDER TERBARU (QUERY BUILDER) ====================
            $orderTerbaru = DB::table('order_laundry')
                ->leftJoin('pelanggan', 'order_laundry.pelanggan_id', '=', 'pelanggan.id')
                ->select('order_laundry.*', 'pelanggan.nama as nama_pelanggan')
                ->orderBy('order_laundry.created_at', 'desc')
                ->take(5)
                ->get();
            
            // ==================== 3.7 KIRIM DATA KE VIEW ====================
            return view('dashboard', compact(
                'totalPelanggan',
                'orderanAktif',
                'selesaiHariIni',
                'pendapatanMingguIni',
                'pendapatanHarian',
                'orderTerbaru'
            ));
            
        } catch (\Exception $e) {
            // ==================== 3.8 JIKA SEMUA GAGAL ====================
            // Return data default (0) jika semua metode gagal
            return view('dashboard', [
                'totalPelanggan' => 0,
                'orderanAktif' => 0,
                'selesaiHariIni' => 0,
                'pendapatanMingguIni' => 0,
                'pendapatanHarian' => collect(),
                'orderTerbaru' => collect(),
                'error' => $e->getMessage()
            ]);
        }
    }
}