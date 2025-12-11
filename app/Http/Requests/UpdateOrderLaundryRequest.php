<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// ========== FORM REQUEST UNTUK UPDATE ORDER LAUNDRY ==========
class UpdateOrderLaundryRequest extends FormRequest
{
    // ========== 1. AUTHORIZATION ==========
    // Cek apakah user punya akses untuk update
    public function authorize()
    {
        return true;
    }

    // ========== 2. VALIDATION RULES ==========
    // Aturan validasi untuk update data order
    public function rules()
    {
        // Ambil ID order dari parameter route
        $orderId = $this->route('order_laundry');
        
        return [
            // ========== 2.1 DATA PELANGGAN ==========
            'id_pelanggan' => 'sometimes|exists:pelanggan,id_pelanggan',
            
            // ========== 2.2 NOMOR ORDER (unique kecuali untuk order ini) ==========
            'no_order' => 'sometimes|string|max:20|unique:order_laundry,no_order,' . $orderId . ',id_order',
            
            // ========== 2.3 TANGGAL ==========
            'tanggal_masuk' => 'sometimes|date',
            'tanggal_selesai' => 'sometimes|date|after_or_equal:tanggal_masuk',
            
            // ========== 2.4 JENIS LAUNDRY ==========
            'jenis_laundry' => 'sometimes|in:reguler,express,kilat',
            
            // ========== 2.5 BERAT ==========
            'berat' => 'sometimes|numeric|min:0.1|max:100',
            
            // ========== 2.6 HARGA ==========
            'total_harga' => 'sometimes|numeric|min:0',
            'total_dibayar' => 'sometimes|numeric|min:0',
            
            // ========== 2.7 STATUS ==========
            'status_order' => 'sometimes|in:pending,dicuci,disetrika,selesai',
            'status_pembayaran' => 'sometimes|in:belum_lunas,lunas',
            
            // ========== 2.8 CATATAN ==========
            'catatan' => 'nullable|string|max:500',
        ];
    }
}