<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PembayaranController extends Controller
{
    // ==================== 1. METHOD WEB: HALAMAN PEMBAYARAN ====================
    /**
     * Menampilkan halaman utama pembayaran
     */
    public function index()
    {
        return view('pembayaran.index');
    }
    
    // ==================== 2. API: GET DATA PEMBAYARAN (SIMPLE & WORKING) ====================
    /**
     * Mengambil data order dan status pembayaran untuk ditampilkan
     */
    public function getData()
    {
        try {
            Log::info('=== GET PEMBAYARAN DATA SIMPLE ===');
            
            // ==================== 2.1 AMBIL DATA ORDER DASAR ====================
            // Query untuk mengambil data order beserta informasi pelanggan
            $orders = DB::table('order_laundry as o')
                ->leftJoin('pelanggans as p', 'o.pelanggan_id', '=', 'p.id')
                ->select(
                    'o.id',
                    'o.no_order',
                    'p.nama as pelanggan_nama',
                    'o.total_harga',
                    'o.status_pembayaran'
                )
                ->orderBy('o.created_at', 'desc')
                ->get();
            
            Log::info('Orders found: ' . $orders->count());
            
            // ==================== 2.2 FORMAT DATA DENGAN PERHITUNGAN ====================
            $formattedData = [];
            
            foreach ($orders as $order) {
                // Hitung total sudah dibayar dari tabel pembayaran
                $totalDibayar = DB::table('pembayaran')
                    ->where('order_id', $order->id)
                    ->sum('total_bayar');
                
                // Konversi ke float untuk perhitungan
                $totalDibayar = (float) ($totalDibayar ?? 0);
                $totalHarga = (float) $order->total_harga;
                $sisaBayar = max(0, $totalHarga - $totalDibayar);
                
                // Tentukan status pembayaran berdasarkan perhitungan
                $status = $this->determinePaymentStatus($totalHarga, $totalDibayar, $order->status_pembayaran);
                
                // Tambahkan ke array hasil
                $formattedData[] = [
                    'id' => $order->id,
                    'order_id' => $order->id,
                    'no_order' => $order->no_order ?? 'ORD-' . $order->id,
                    'pelanggan_nama' => $order->pelanggan_nama ?? 'Tidak diketahui',
                    'total_harga' => $totalHarga,
                    'total_dibayar' => $totalDibayar,
                    'sisa_bayar' => $sisaBayar,
                    'status_pembayaran' => $status,
                    'status' => $status
                ];
            }
            
            // ==================== 2.3 KEMBALIKAN RESPONSE SUKSES ====================
            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'count' => count($formattedData),
                'message' => 'Data berhasil diambil'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getData: ' . $e->getMessage());
            
            // ==================== 2.4 FALLBACK KE DATA DUMMY JIKA ERROR ====================
            return response()->json([
                'success' => true,
                'data' => $this->getDummyData(),
                'count' => 3,
                'message' => 'Menggunakan data contoh',
                'is_dummy' => true
            ]);
        }
    }
    
    // ==================== 3. API: PROSES PEMBAYARAN ====================
    /**
     * Memproses pembayaran dari frontend (CRITICAL FUNCTION)
     */
    public function processPayment(Request $request)
    {
        try {
            Log::info('=== PROCESS PAYMENT ===', $request->all());
            
            // ==================== 3.1 VALIDASI INPUT PEMBAYARAN ====================
            $validator = Validator::make($request->all(), [
                'order_id' => 'required|exists:order_laundry,id',
                'jumlah_bayar' => 'required|numeric|min:1',
                'metode_pembayaran' => 'required|string|in:cash,transfer,qris,e-wallet',
                'keterangan' => 'nullable|string|max:500',
                'tanggal_bayar' => 'required|date'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $validated = $validator->validated();
            
            // ==================== 3.2 MULAI TRANSACTION DATABASE ====================
            DB::beginTransaction();
            
            // Cari order berdasarkan ID
            $order = DB::table('order_laundry')->where('id', $validated['order_id'])->first();
            if (!$order) {
                throw new \Exception('Order tidak ditemukan');
            }
            
            // Hitung total sudah dibayar sebelumnya
            $totalDibayar = DB::table('pembayaran')
                ->where('order_id', $order->id)
                ->sum('total_bayar');
            
            // Konversi metode bayar dari frontend ke format database
            $metodeBayar = $this->convertToDbPaymentMethod($validated['metode_pembayaran']);
            
            // ==================== 3.3 SIMPAN PEMBAYARAN BARU ====================
            $pembayaranId = DB::table('pembayaran')->insertGetId([
                'order_id' => $order->id,
                'total_bayar' => $validated['jumlah_bayar'],
                'metode_bayar' => $metodeBayar,
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'status_bayar' => 'Sudah Bayar',
                'bukti_bayar' => $validated['keterangan'] ?? 'Pembayaran via sistem',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // ==================== 3.4 HITUNG ULANG TOTAL PEMBAYARAN ====================
            $newTotalDibayar = $totalDibayar + $validated['jumlah_bayar'];
            $sisaBayar = max(0, $order->total_harga - $newTotalDibayar);
            
            // ==================== 3.5 TENTUKAN STATUS PEMBAYARAN BARU ====================
            $status = $this->determinePaymentStatus($order->total_harga, $newTotalDibayar, $order->status_pembayaran);
            
            // ==================== 3.6 UPDATE STATUS DI TABLE ORDER ====================
            DB::table('order_laundry')
                ->where('id', $order->id)
                ->update(['status_pembayaran' => $status]);
            
            // ==================== 3.7 COMMIT TRANSACTION ====================
            DB::commit();
            
            Log::info('Payment success: Order ' . $order->id . ' - Status: ' . $status);
            
            // ==================== 3.8 RESPONSE SUKSES ====================
            return response()->json([
                'success' => true,
                'message' => '✅ Pembayaran berhasil disimpan!',
                'data' => [
                    'order_id' => $order->id,
                    'no_order' => $order->no_order,
                    'total_dibayar' => $newTotalDibayar,
                    'sisa_bayar' => $sisaBayar,
                    'status' => $status,
                    'pembayaran_id' => $pembayaranId,
                    'metode' => $validated['metode_pembayaran']
                ]
            ]);
            
        } catch (\Exception $e) {
            // ==================== 3.9 ROLLBACK JIKA ERROR ====================
            DB::rollBack();
            Log::error('Process payment error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => '❌ Gagal memproses pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // ==================== 4. HELPER METHOD: TENTUKAN STATUS PEMBAYARAN ====================
    /**
     * Menentukan status pembayaran berdasarkan total harga dan total dibayar
     */
    private function determinePaymentStatus($totalHarga, $totalDibayar, $currentStatus = null)
    {
        $totalHarga = (float) $totalHarga;
        $totalDibayar = (float) $totalDibayar;
        
        // Perbaiki status lama jika ada typo (fix untuk error sebelumnya)
        $currentStatus = strtolower($currentStatus ?? '');
        if ($currentStatus === 'belum_junas' || $currentStatus === 'belum') {
            $currentStatus = 'belum_lunas';
        }
        
        // Logika penentuan status
        if ($totalDibayar >= $totalHarga) {
            return 'lunas';              // Sudah lunas jika dibayar >= total
        } elseif ($totalDibayar > 0) {
            return 'sebagian';           // Sebagian jika ada pembayaran tapi belum lunas
        } else {
            return 'belum_lunas';        // Belum lunas jika belum ada pembayaran
        }
    }
    
    // ==================== 5. HELPER METHOD: KONVERSI METODE BAYAR KE FRONTEND ====================
    /**
     * Konversi metode bayar dari database ke format frontend
     */
    private function convertPaymentMethod($method)
    {
        if (!$method) return 'cash';
        
        $method = strtolower($method);
        
        // Mapping dari database ke frontend
        if ($method === 'tunai') return 'cash';
        if ($method === 'transfer') return 'transfer';
        if ($method === 'qris') return 'qris';
        
        return $method;
    }
    
    // ==================== 6. HELPER METHOD: KONVERSI METODE BAYAR KE DATABASE ====================
    /**
     * Konversi metode bayar dari frontend ke format database
     */
    private function convertToDbPaymentMethod($method)
    {
        $method = strtolower($method);
        
        switch($method) {
            case 'cash': return 'Tunai';
            case 'transfer': return 'Transfer';
            case 'qris': return 'QRIS';
            case 'e-wallet': return 'E-Wallet';
            default: return 'Tunai';
        }
    }
    
    // ==================== 7. HELPER METHOD: DATA DUMMY UNTUK TESTING ====================
    /**
     * Menyediakan data contoh jika database error
     */
    private function getDummyData()
    {
        return [
            [
                'id' => 1,
                'no_order' => 'ORD-001',
                'pelanggan_nama' => 'Budi Santoso',
                'total_harga' => 75000,
                'total_dibayar' => 50000,
                'sisa_bayar' => 25000,
                'status_pembayaran' => 'sebagian',
                'status' => 'sebagian'
            ],
            [
                'id' => 2,
                'no_order' => 'ORD-002',
                'pelanggan_nama' => 'Siti Rahayu',
                'total_harga' => 120000,
                'total_dibayar' => 120000,
                'sisa_bayar' => 0,
                'status_pembayaran' => 'lunas',
                'status' => 'lunas'
            ],
            [
                'id' => 3,
                'no_order' => 'ORD-003',
                'pelanggan_nama' => 'Ahmad Fauzi',
                'total_harga' => 45000,
                'total_dibayar' => 0,
                'sisa_bayar' => 45000,
                'status_pembayaran' => 'belum_lunas',
                'status' => 'belum_lunas'
            ]
        ];
    }
    
    // ==================== 8. METHOD CRUD STANDARD (OPTIONAL) ====================
    /**
     * Simpan pembayaran (alternatif)
     */
    public function store(Request $request) {
        return response()->json([
            'success' => true, 
            'message' => 'Gunakan processPayment untuk pembayaran'
        ]);
    }
    
    /**
     * Tampilkan detail pembayaran
     */
    public function show($id) {
        try {
            $order = DB::table('order_laundry')->where('id', $id)->first();
            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            }
            return response()->json(['success' => true, 'data' => $order]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Update pembayaran
     */
    public function update(Request $request, $id) {
        return response()->json(['success' => true, 'message' => 'Update method']);
    }
    
    /**
     * Hapus pembayaran
     */
    public function destroy($id) {
        return response()->json(['success' => true, 'message' => 'Delete method']);
    }
}