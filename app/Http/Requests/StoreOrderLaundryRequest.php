<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// ==================== 1. FORM REQUEST: SIMPAN ORDER LAUNDRY ====================
/**
 * Form Request untuk validasi data order laundry baru
 * Digunakan di OrderLaundryController::store()
 */
class StoreOrderLaundryRequest extends FormRequest
{
    // ==================== 1.1 AUTHORIZATION CHECK ====================
    /**
     * Menentukan apakah user diizinkan membuat request ini
     */
    public function authorize()
    {
        return true; // Semua user diizinkan (sesuaikan dengan kebutuhan)
    }

    // ==================== 1.2 VALIDATION RULES ====================
    /**
     * Aturan validasi untuk data order laundry
     */
    public function rules()
    {
        return [
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan', // Harus ada di tabel pelanggan
            'no_order' => 'nullable|string|max:20|unique:order_laundry,no_order', // Unik di tabel order_laundry
            'tanggal_masuk' => 'required|date', // Format tanggal valid
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_masuk', // Harus >= tanggal masuk
            'jenis_laundry' => 'required|in:reguler,express,kilat', // Hanya 3 pilihan
            'berat' => 'required|numeric|min:0.1|max:100', // Minimal 0.1kg, maksimal 100kg
            'total_harga' => 'required|numeric|min:0', // Harus >= 0
            'total_dibayar' => 'nullable|numeric|min:0', // Opsional, jika ada harus >= 0
            'status_order' => 'required|in:pending,dicuci,disetrika,selesai', // 4 status yang diizinkan
            'status_pembayaran' => 'nullable|in:belum_lunas,lunas', // Opsional, hanya 2 status
            'catatan' => 'nullable|string|max:500', // Catatan opsional, maks 500 karakter
        ];
    }

    // ==================== 1.3 CUSTOM ERROR MESSAGES ====================
    /**
     * Pesan error kustom untuk validasi
     */
    public function messages()
    {
        return [
            'id_pelanggan.required' => 'Pelanggan harus dipilih',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal masuk',
            'berat.min' => 'Berat minimal 0.1 kg',
            'jenis_laundry.in' => 'Jenis laundry harus reguler, express, atau kilat',
        ];
    }

    // ==================== 1.4 DATA PREPARATION ====================
    /**
     * Persiapan data sebelum validasi (auto-generate values)
     */
    public function prepareForValidation()
    {
        // ==================== 1.4.1 AUTO-GENERATE NOMOR ORDER ====================
        // Jika no_order tidak diisi, buat secara otomatis
        if (!$this->has('no_order') || empty($this->no_order)) {
            $this->merge([
                'no_order' => 'ORD-' . date('Ymd') . '-' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT),
            ]);
        }

        // ==================== 1.4.2 DEFAULT STATUS PEMBAYARAN ====================
        // Jika status_pembayaran tidak dikirim, set default 'belum_lunas'
        if (!$this->has('status_pembayaran')) {
            $this->merge([
                'status_pembayaran' => 'belum_lunas',
            ]);
        }

        // ==================== 1.4.3 DEFAULT TOTAL DIBAYAR ====================
        // Jika total_dibayar tidak dikirim, set default 0
        if (!$this->has('total_dibayar')) {
            $this->merge([
                'total_dibayar' => 0,
            ]);
        }
    }
}