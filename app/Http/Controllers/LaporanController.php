<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\OrderLaundry;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // ==================== 1. METHOD INDEX - HALAMAN UTAMA LAPORAN ====================
    // Menampilkan halaman laporan dengan data statistik berdasarkan periode
    public function index(Request $request)
    {
        // ==================== 1.1 SET PERIODE DEFAULT ====================
        // Jika user tidak memilih periode, default ke bulan berjalan
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        
        // ==================== 1.2 TOTAL PENDAPATAN PERIODE ====================
        // Menghitung total pendapatan dalam periode yang dipilih
        $totalPendapatan = Pembayaran::whereBetween('tanggal_bayar', [$startDate, $endDate])
            ->where('status_bayar', 'Sudah Bayar')
            ->sum('total_bayar');
        
        // ==================== 1.3 TOTAL ORDER PERIODE ====================
        // Menghitung jumlah order dalam periode yang dipilih
        $totalOrder = OrderLaundry::whereBetween('created_at', [$startDate, $endDate])->count();
        
        // ==================== 1.4 ORDER SELESAI PERIODE ====================
        // Menghitung jumlah order dengan status 'Selesai' dalam periode
        $orderSelesai = OrderLaundry::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'Selesai')
            ->count();
        
        // ==================== 1.5 PELANGGAN BARU PERIODE ====================
        // Menghitung jumlah pelanggan baru yang mendaftar dalam periode
        $pelangganBaru = Pelanggan::whereBetween('created_at', [$startDate, $endDate])->count();
        
        // ==================== 1.6 RATA-RATA PENDAPATAN PER ORDER ====================
        // Menghitung rata-rata pendapatan per order dalam periode
        $rataPendapatan = $totalOrder > 0 ? $totalPendapatan / $totalOrder : 0;
        
        // ==================== 1.7 DATA LAPORAN DETAIL ====================
        // Mengambil data detail order dengan join ke tabel pelanggan dan pembayaran
        try {
            $laporanDetail = DB::table('order_laundry')
                ->leftJoin('pelanggan', 'order_laundry.pelanggan_id', '=', 'pelanggan.id')
                ->leftJoin('pembayaran', 'order_laundry.id', '=', 'pembayaran.order_id')
                ->select(
                    'order_laundry.*',
                    'pelanggan.nama as nama_pelanggan',
                    'pelanggan.telepon as telepon_pelanggan',
                    'pembayaran.metode_bayar',
                    'pembayaran.total_bayar',
                    'pembayaran.status_bayar',
                    'pembayaran.tanggal_bayar'
                )
                ->whereBetween('order_laundry.created_at', [$startDate, $endDate])
                ->orderBy('order_laundry.created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            $laporanDetail = collect(); // Koleksi kosong jika terjadi error
        }
        
        // ==================== 1.8 METODE PEMBAYARAN TERPOPULER ====================
        // Analisis metode pembayaran yang paling banyak digunakan
        $metodePembayaran = Pembayaran::select('metode_bayar', DB::raw('COUNT(*) as total'))
            ->whereBetween('tanggal_bayar', [$startDate, $endDate])
            ->where('status_bayar', 'Sudah Bayar')
            ->groupBy('metode_bayar')
            ->orderBy('total', 'desc')
            ->get();
        
        // ==================== 1.9 TOP 5 PELANGGAN ====================
        // Mengidentifikasi 5 pelanggan dengan total pembelian tertinggi
        try {
            $topPelanggan = DB::table('order_laundry')
                ->select(
                    'pelanggan_id',
                    DB::raw('COUNT(*) as total_order'),
                    DB::raw('SUM(total_harga) as total_pembelian')
                )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('pelanggan_id')
                ->orderBy('total_pembelian', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    // Ambil data nama pelanggan untuk ditampilkan
                    $pelanggan = DB::table('pelanggan')->where('id', $item->pelanggan_id)->first();
                    return (object) [
                        'pelanggan_id' => $item->pelanggan_id,
                        'total_order' => $item->total_order,
                        'total_pembelian' => $item->total_pembelian,
                        'nama_pelanggan' => $pelanggan->nama ?? 'Tidak Diketahui'
                    ];
                });
        } catch (\Exception $e) {
            $topPelanggan = collect(); // Koleksi kosong jika terjadi error
        }
        
        // ==================== 1.10 PENDAPATAN PER HARI (UNTUK CHART) ====================
        // Data pendapatan harian untuk visualisasi chart
        $pendapatanHarian = Pembayaran::select(
                DB::raw('DATE(tanggal_bayar) as tanggal'),
                DB::raw('SUM(total_bayar) as total')
            )
            ->whereBetween('tanggal_bayar', [$startDate, $endDate])
            ->where('status_bayar', 'Sudah Bayar')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();
        
        // ==================== 1.11 KIRIM DATA KE VIEW LAPORAN ====================
        // Mengirim semua data yang telah diolah ke view laporan
        return view('laporan.index', compact(
            'startDate',
            'endDate',
            'totalPendapatan',
            'totalOrder',
            'orderSelesai',
            'pelangganBaru',
            'rataPendapatan',
            'laporanDetail',
            'metodePembayaran',
            'topPelanggan',
            'pendapatanHarian'
        ));
    }
    
    // ==================== 2. METHOD EXPORT EXCEL ====================
    // Fungsi untuk mengekspor data laporan ke format Excel (sementara dinonaktifkan)
    public function exportExcel(Request $request)
    {
        // Sementara kembalikan ke halaman laporan
        return redirect()->route('laporan.index')->with('info', 'Fitur export Excel akan segera tersedia');
    }
    
    // ==================== 3. METHOD EXPORT PDF ====================
    // Fungsi untuk mengekspor data laporan ke format PDF (sementara dinonaktifkan)
    public function exportPDF(Request $request)
    {
        // Sementara kembalikan ke halaman laporan
        return redirect()->route('laporan.index')->with('info', 'Fitur export PDF akan segera tersedia');
    }
}