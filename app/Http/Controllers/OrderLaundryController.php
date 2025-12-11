<?php

namespace App\Http\Controllers;

use App\Models\OrderLaundry;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class OrderLaundryController extends Controller
{
    // ==================== 1. METHOD WEB: MENAMPILKAN SEMUA ORDER ====================
    /**
     * Display a listing of the resource (WEB).
     */
    public function index()
    {
        $orders = OrderLaundry::with('pelanggan')
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        return view('orderan.index', compact('orders'));
    }

    // ==================== 2. API: PEMBAYARAN ORDER DARI HALAMAN ORDERAN ====================
    /**
     * API: Bayar order dari halaman orderan
     */
    public function bayarOrder(Request $request, $id)
    {
        try {
            $order = OrderLaundry::findOrFail($id);
            
            $validated = $request->validate([
                'jumlah_bayar' => 'required|numeric|min:0',
                'metode_pembayaran' => 'required|in:tunai,transfer,qris',
                'keterangan' => 'nullable|string'
            ]);
            
            // Hitung status baru berdasarkan pembayaran
            $totalPembayaran = Pembayaran::where('order_id', $order->id)->sum('total_bayar');
            $totalSetelahBayar = $totalPembayaran + $validated['jumlah_bayar'];
            
            // Tentukan status berdasarkan total pembayaran
            if ($totalSetelahBayar >= $order->total_harga) {
                $statusPembayaran = 'lunas';
            } elseif ($totalSetelahBayar > 0) {
                $statusPembayaran = 'sebagian';
            } else {
                $statusPembayaran = 'belum_lunas';
            }
            
            // Update status pembayaran di order
            $order->status_pembayaran = $statusPembayaran;
            $order->save();
            
            // Simpan ke tabel pembayaran
            Pembayaran::create([
                'order_id' => $order->id,
                'total_bayar' => $validated['jumlah_bayar'],
                'metode_bayar' => $validated['metode_pembayaran'],
                'tanggal_bayar' => now(),
                'status_bayar' => 'Sudah Bayar',
                'bukti_bayar' => $validated['keterangan'] ?? null,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'data' => [
                    'order' => $order->fresh(['pelanggan']),
                    'status_pembayaran' => $statusPembayaran,
                    'total_dibayar' => $totalSetelahBayar,
                    'sisa_bayar' => max(0, $order->total_harga - $totalSetelahBayar)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== 3. METHOD WEB: HALAMAN STATUS ORDERAN ====================
    /**
     * Display status orderan page (WEB)
     */
    public function statusOrderanView()
    {
        $orders = OrderLaundry::with('pelanggan')
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        $statusCounts = OrderLaundry::select('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        $stats = [
            'diterima' => $statusCounts['diterima'] ?? 0,
            'dicuci' => $statusCounts['dicuci'] ?? 0,
            'setrika' => $statusCounts['setrika'] ?? 0,
            'selesai' => $statusCounts['selesai'] ?? 0,
            'diambil' => $statusCounts['diambil'] ?? 0,
            'total' => array_sum($statusCounts)
        ];
        
        return view('status-orderan.index', compact('orders', 'stats'));
    }

    // ==================== 4. METHOD WEB: FORM TAMBAH ORDER BARU ====================
    /**
     * Show the form for creating a new resource (WEB).
     */
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $no_order = 'ORD' . date('ymd') . str_pad(OrderLaundry::count() + 1, 3, '0', STR_PAD_LEFT);
        
        return view('orderan.create', compact('pelanggans', 'no_order'));
    }

    // ==================== 5. METHOD WEB: SIMPAN ORDER BARU ====================
    /**
     * Store a newly created resource in storage (WEB).
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'no_order' => 'required|unique:order_laundry,no_order',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_masuk',
            'jenis_laundry' => 'required|in:regular,express,kilat',
            'berat' => 'required|numeric|min:0.1|max:99.99',
            'catatan' => 'nullable|string'
        ]);

        $orderData = [
            'pelanggan_id' => $request->pelanggan_id,
            'no_order' => $request->no_order,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_laundry' => $request->jenis_laundry,
            'berat' => $request->berat,
            'catatan' => $request->catatan,
            'status' => 'diterima',
            'status_pembayaran' => 'belum_lunas' // Default status pembayaran
        ];

        $orderData['total_harga'] = $this->calculatePrice($request->jenis_laundry, $request->berat);
        $order = OrderLaundry::create($orderData);

        return redirect()->route('orderan.index')
            ->with('success', 'Order berhasil ditambahkan!');
    }

    // ==================== 6. METHOD WEB: DETAIL ORDER ====================
    /**
     * Show the specified resource (WEB).
     */
    public function show($id)
    {
        $order = OrderLaundry::with(['pelanggan', 'pembayarans'])->findOrFail($id);
        
        // Hitung total sudah dibayar
        $totalDibayar = $order->pembayarans->sum('total_bayar');
        $sisaBayar = max(0, $order->total_harga - $totalDibayar);
        
        return view('orderan.show', compact('order', 'totalDibayar', 'sisaBayar'));
    }

    // ==================== 7. METHOD WEB: FORM EDIT ORDER ====================
    /**
     * Edit the specified resource (WEB).
     */
    public function edit($id)
    {
        $order = OrderLaundry::findOrFail($id);
        $pelanggans = Pelanggan::orderBy('nama')->get();
        return view('orderan.edit', compact('order', 'pelanggans'));
    }

    // ==================== 8. METHOD WEB: UPDATE ORDER ====================
    /**
     * Update the specified resource in storage (WEB).
     */
    public function update(Request $request, $id)
    {
        $order = OrderLaundry::findOrFail($id);

        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'no_order' => 'required|unique:order_laundry,no_order,' . $id,
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_masuk',
            'jenis_laundry' => 'required|in:regular,express,kilat',
            'berat' => 'required|numeric|min:0.1|max:99.99',
            'status' => 'required|in:diterima,dicuci,setrika,selesai,diambil',
            'status_pembayaran' => 'required|in:belum_lunas,lunas,sebagian', // PERUBAHAN: tambah sebagian
            'catatan' => 'nullable|string'
        ]);

        $updateData = [
            'pelanggan_id' => $request->pelanggan_id,
            'no_order' => $request->no_order,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_laundry' => $request->jenis_laundry,
            'berat' => $request->berat,
            'status' => $request->status,
            'status_pembayaran' => $request->status_pembayaran,
            'catatan' => $request->catatan
        ];

        if ($request->has('jenis_laundry') || $request->has('berat')) {
            $updateData['total_harga'] = $this->calculatePrice($request->jenis_laundry, $request->berat);
        }

        $order->update($updateData);

        return redirect()->route('orderan.index')
            ->with('success', 'Order berhasil diperbarui!');
    }

    // ==================== 9. METHOD WEB: HAPUS ORDER ====================
    /**
     * Remove the specified resource from storage (WEB).
     */
    public function destroy($id)
    {
        $order = OrderLaundry::findOrFail($id);
        $order->delete();

        return redirect()->route('orderan.index')
            ->with('success', 'Order berhasil dihapus!');
    }

    // ==================== 10. API: TAMBAH ORDER BARU ====================
    /**
     * API: Store new order
     */
    public function storeOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'pelanggan_id' => 'required|exists:pelanggans,id',
                'no_order' => 'required|unique:order_laundry,no_order',
                'tanggal_masuk' => 'required|date',
                'tanggal_selesai' => 'required|date',
                'jenis_laundry' => 'required|in:regular,express,kilat',
                'berat' => 'required|numeric|min:0.1|max:99.99',
                'status' => 'sometimes|in:diterima,dicuci,setrika,selesai,diambil',
                'status_pembayaran' => 'sometimes|in:belum_lunas,lunas,sebagian', // PERUBAHAN: tambah sebagian
                'total_harga' => 'required|numeric|min:0',
                'catatan' => 'nullable|string'
            ]);

            $orderData = [
                'pelanggan_id' => $validated['pelanggan_id'],
                'no_order' => $validated['no_order'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'jenis_laundry' => $validated['jenis_laundry'],
                'berat' => $validated['berat'],
                'catatan' => $validated['catatan'] ?? null,
                'status' => $validated['status'] ?? 'diterima',
                'status_pembayaran' => $validated['status_pembayaran'] ?? 'belum_lunas'
            ];

            // Jika total_harga dikirim dari frontend, pakai itu
            if (isset($validated['total_harga'])) {
                $orderData['total_harga'] = $validated['total_harga'];
            } else {
                $orderData['total_harga'] = $this->calculatePrice($validated['jenis_laundry'], $validated['berat']);
            }

            Log::info('Creating order with data:', $orderData);
            $order = OrderLaundry::create($orderData);

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil ditambahkan',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            Log::error('Store order error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah order: ' . $e->getMessage(),
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    // ==================== 11. API: UPDATE ORDER ====================
    /**
     * API: Update order
     */
    public function updateOrder(Request $request, $id)
    {
        try {
            Log::info('=== UPDATE ORDER API CALLED ===');
            Log::info('ID: ' . $id);
            Log::info('Request Data: ', $request->all());
            
            $order = OrderLaundry::findOrFail($id);
            
            // Validasi dengan status_pembayaran yang baru
            $validated = $request->validate([
                'pelanggan_id' => 'required|exists:pelanggans,id',
                'no_order' => 'required',
                'tanggal_masuk' => 'required|date',
                'tanggal_selesai' => 'required|date',
                'jenis_laundry' => 'required',
                'berat' => 'required|numeric',
                'status' => 'required',
                'status_pembayaran' => 'required|in:belum_lunas,lunas,sebagian', // PERUBAHAN
                'total_harga' => 'required|numeric'
            ]);
            
            Log::info('Validated Data: ', $validated);
            
            // Update data
            $order->update($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Order berhasil diperbarui',
                'data' => $order
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update order error: ' . $e->getMessage());
            Log::error('Error Trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal update: ' . $e->getMessage(),
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    // ==================== 12. API: GET SEMUA ORDER ====================
    /**
     * API: Get all orders (DIPERBAIKI untuk hitung status pembayaran)
     */
    public function getAllOrders()
    {
        try {
            // Ambil semua order dengan pelanggan dan pembayaran
            $orders = OrderLaundry::with(['pelanggan', 'pembayarans'])
                        ->orderBy('created_at', 'desc')
                        ->get();
            
            // Hitung ulang status pembayaran untuk setiap order
            $formattedOrders = $orders->map(function($order) {
                $totalDibayar = $order->pembayarans->sum('total_bayar');
                $sisaBayar = max(0, $order->total_harga - $totalDibayar);
                
                // Auto-correct status_pembayaran jika tidak sesuai
                $correctedStatus = $this->calculatePaymentStatus($order->total_harga, $totalDibayar);
                
                if ($order->status_pembayaran !== $correctedStatus) {
                    $order->update(['status_pembayaran' => $correctedStatus]);
                    Log::info("Auto-corrected status for order {$order->id}: {$order->status_pembayaran} → {$correctedStatus}");
                }
                
                return [
                    'id' => $order->id,
                    'no_order' => $order->no_order,
                    'pelanggan_id' => $order->pelanggan_id,
                    'pelanggan' => $order->pelanggan,
                    'total_harga' => $order->total_harga,
                    'total_dibayar' => $totalDibayar,
                    'sisa_bayar' => $sisaBayar,
                    'status' => $order->status,
                    'status_pembayaran' => $correctedStatus,
                    'status_pembayaran_db' => $order->status_pembayaran,
                    'tanggal_masuk' => $order->tanggal_masuk,
                    'tanggal_selesai' => $order->tanggal_selesai,
                    'jenis_laundry' => $order->jenis_laundry,
                    'berat' => $order->berat,
                    'catatan' => $order->catatan,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                    'pembayaran_count' => $order->pembayarans->count(),
                    'debug' => [
                        'total_dibayar_calc' => $totalDibayar,
                        'sisa_calc' => $sisaBayar,
                        'status_calc' => $correctedStatus
                    ]
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $formattedOrders,
                'statistics' => [
                    'total' => $orders->count(),
                    'lunas' => $formattedOrders->where('status_pembayaran', 'lunas')->count(),
                    'sebagian' => $formattedOrders->where('status_pembayaran', 'sebagian')->count(),
                    'belum_lunas' => $formattedOrders->where('status_pembayaran', 'belum_lunas')->count()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Get all orders error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data orderan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== 13. HELPER: HITUNG STATUS PEMBAYARAN ====================
    /**
     * Helper: Hitung status pembayaran berdasarkan total pembayaran
     */
    private function calculatePaymentStatus($totalHarga, $totalDibayar)
    {
        if ($totalDibayar >= $totalHarga) {
            return 'lunas';
        } elseif ($totalDibayar > 0) {
            return 'sebagian';
        } else {
            return 'belum_lunas';
        }
    }

    // ==================== 14. HELPER: HITUNG HARGA BERDASARKAN JENIS LAUNDRY ====================
    /**
     * Helper: Calculate price based on laundry type and weight
     */
    private function calculatePrice($jenisLaundry, $berat)
    {
        $hargaPerKg = [
            'regular' => 7000,
            'express' => 10000,
            'kilat' => 12000
        ];

        $harga = $hargaPerKg[$jenisLaundry] ?? 7000;
        return $harga * $berat;
    }

    // ==================== 15. API: GET ORDER BY ID ====================
    /**
     * API: Get order by ID
     */
    public function getOrder($id)
    {
        try {
            $order = OrderLaundry::with(['pelanggan', 'pembayarans'])->find($id);
            
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order tidak ditemukan'
                ], 404);
            }
            
            // Hitung total pembayaran
            $totalDibayar = $order->pembayarans->sum('total_bayar');
            $sisaBayar = max(0, $order->total_harga - $totalDibayar);
            
            // Auto-correct status jika perlu
            $correctedStatus = $this->calculatePaymentStatus($order->total_harga, $totalDibayar);
            if ($order->status_pembayaran !== $correctedStatus) {
                $order->update(['status_pembayaran' => $correctedStatus]);
            }
            
            $orderData = [
                'id' => $order->id,
                'no_order' => $order->no_order,
                'pelanggan_id' => $order->pelanggan_id,
                'pelanggan' => $order->pelanggan,
                'total_harga' => $order->total_harga,
                'total_dibayar' => $totalDibayar,
                'sisa_bayar' => $sisaBayar,
                'status' => $order->status,
                'status_pembayaran' => $correctedStatus,
                'status_pembayaran_db' => $order->status_pembayaran,
                'tanggal_masuk' => $order->tanggal_masuk,
                'tanggal_selesai' => $order->tanggal_selesai,
                'jenis_laundry' => $order->jenis_laundry,
                'berat' => $order->berat,
                'catatan' => $order->catatan,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
                'pembayaran_list' => $order->pembayarans->map(function($payment) {
                    return [
                        'id' => $payment->id,
                        'total_bayar' => $payment->total_bayar,
                        'metode_bayar' => $payment->metode_bayar,
                        'tanggal_bayar' => $payment->tanggal_bayar,
                        'status_bayar' => $payment->status_bayar,
                        'bukti_bayar' => $payment->bukti_bayar
                    ];
                })
            ];
            
            return response()->json([
                'success' => true,
                'data' => $orderData
            ]);
        } catch (\Exception $e) {
            Log::error('Get order error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    // ==================== 16. API: GET LIST PELANGGAN UNTUK DROPDOWN ====================
    /**
     * Get pelanggan list for dropdown (API)
     */
    public function getPelangganList()
    {
        try {
            $pelanggans = Pelanggan::select('id', 'nama', 'no_telepon')
                ->orderBy('nama')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $pelanggans
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== 17. API: GET DATA STATUS ORDER ====================
    /**
     * Get status order data (API) - DIPERBAIKI
     */
    public function getStatusData()
    {
        try {
            // Ambil semua order dengan pelanggan dan pembayaran
            $orders = OrderLaundry::with(['pelanggan', 'pembayarans'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Format data dengan status pembayaran yang benar
            $formattedOrders = $orders->map(function($order) {
                $totalDibayar = $order->pembayarans->sum('total_bayar');
                $correctedStatus = $this->calculatePaymentStatus($order->total_harga, $totalDibayar);
                
                return [
                    'id' => $order->id,
                    'no_order' => $order->no_order,
                    'pelanggan' => $order->pelanggan,
                    'total_harga' => $order->total_harga,
                    'total_dibayar' => $totalDibayar,
                    'status' => $order->status,
                    'status_pembayaran' => $correctedStatus,
                    'tanggal_masuk' => $order->tanggal_masuk,
                    'jenis_laundry' => $order->jenis_laundry,
                    'berat' => $order->berat
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $formattedOrders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data status: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== 18. API: UPDATE STATUS ORDER ====================
    /**
     * Update status order (API)
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            Log::info('=== UPDATE STATUS CALLED ===');
            Log::info('ID: ' . $id);
            Log::info('Data: ', $request->all());
            
            $order = OrderLaundry::findOrFail($id);
            
            $request->validate([
                'status' => 'required|in:diterima,dicuci,setrika,selesai,diambil'
            ]);
            
            $oldStatus = $order->status;
            $order->status = $request->status;
            $order->save();
            
            Log::info('Status updated from ' . $oldStatus . ' to: ' . $order->status);
            
            // Simpan ke history jika ada modelnya
            try {
                if (class_exists('\App\Models\StatusHistory')) {
                    StatusHistory::create([
                        'order_id' => $order->id,
                        'status' => $request->status,
                        'keterangan' => $request->keterangan ?? 'Status diperbarui dari ' . $oldStatus . ' ke ' . $request->status,
                        'user_id' => auth()->check() ? auth()->id() : null
                    ]);
                    Log::info('History saved to status_histories table');
                }
            } catch (\Exception $historyError) {
                Log::warning('Gagal menyimpan history: ' . $historyError->getMessage());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui',
                'data' => $order,
                'old_status' => $oldStatus,
                'new_status' => $request->status
            ]);
        } catch (\Exception $e) {
            Log::error('Update status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== 19. API: GET RIWAYAT ORDER ====================
    /**
     * Get order history (API)
     */
    public function getOrderHistory($id)
    {
        try {
            $order = OrderLaundry::with('pelanggan')->findOrFail($id);
            
            $histories = [];
            if (class_exists('\App\Models\StatusHistory')) {
                $histories = StatusHistory::where('order_id', $id)
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->map(function ($history) {
                        return [
                            'status' => $history->status,
                            'created_at' => $history->created_at,
                            'keterangan' => $history->keterangan,
                            'updated_by' => $history->user_id ? 'User#' . $history->user_id : 'System'
                        ];
                    })
                    ->toArray();
            }
            
            if (empty($histories)) {
                $histories = [
                    [
                        'status' => $order->status,
                        'created_at' => $order->updated_at,
                        'keterangan' => 'Status saat ini',
                        'updated_by' => 'System'
                    ]
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $histories,
                'order_info' => [
                    'id' => $order->id,
                    'no_order' => $order->no_order,
                    'pelanggan' => $order->pelanggan->nama ?? 'Tidak diketahui',
                    'telepon' => $order->pelanggan->no_telepon ?? '-',
                    'total_harga' => $order->total_harga,
                    'berat' => $order->berat,
                    'jenis_laundry' => $order->jenis_laundry,
                    'status' => $order->status,
                    'status_pembayaran' => $order->status_pembayaran
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get history error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== 20. API: GET DATA LAPORAN ====================
    /**
     * Get laporan data (API)
     */
    public function getLaporanData(Request $request)
    {
        try {
            $query = OrderLaundry::with('pelanggan');
            
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('tanggal_masuk', [
                    $request->start_date,
                    $request->end_date
                ]);
            }
            
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }
            
            $orders = $query->orderBy('tanggal_masuk', 'desc')->get();
            
            $totalOrders = $orders->count();
            $totalRevenue = $orders->sum('total_harga');
            $averageWeight = $orders->avg('berat');
            
            // Hitung status pembayaran
            $statusPembayaranCounts = [
                'lunas' => 0,
                'sebagian' => 0,
                'belum_lunas' => 0
            ];
            
            foreach ($orders as $order) {
                $totalDibayar = Pembayaran::where('order_id', $order->id)->sum('total_bayar');
                $status = $this->calculatePaymentStatus($order->total_harga, $totalDibayar);
                $statusPembayaranCounts[$status]++;
            }
            
            return response()->json([
                'success' => true,
                'data' => $orders,
                'summary' => [
                    'total_orders' => $totalOrders,
                    'total_revenue' => $totalRevenue,
                    'average_weight' => round($averageWeight, 2),
                    'status_pembayaran' => $statusPembayaranCounts
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laporan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // ==================== 21. API: PERBAIKI SEMUA STATUS PEMBAYARAN ====================
    /**
     * API: Fix semua status pembayaran (one-time use)
     */
    public function fixPaymentStatuses()
    {
        try {
            $orders = OrderLaundry::all();
            $updated = 0;
            
            foreach ($orders as $order) {
                $totalDibayar = Pembayaran::where('order_id', $order->id)->sum('total_bayar');
                $correctedStatus = $this->calculatePaymentStatus($order->total_harga, $totalDibayar);
                
                if ($order->status_pembayaran !== $correctedStatus) {
                    $order->update(['status_pembayaran' => $correctedStatus]);
                    $updated++;
                    Log::info("Fixed order {$order->id}: {$order->status_pembayaran} → {$correctedStatus}");
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => "Fixed {$updated} order payment statuses",
                'total_orders' => $orders->count(),
                'updated' => $updated
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}