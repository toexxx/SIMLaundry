<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// ========== MODEL ORDER LAUNDRY ==========
class OrderLaundry extends Model
{
    use HasFactory;

    // ========== 1. KONFIGURASI TABEL ==========
    protected $table = 'order_laundry';
    
    // ========== 2. KONFIGURASI PRIMARY KEY ==========
    protected $primaryKey = 'id';      // Kolom ID utama
    public $incrementing = true;       // Auto increment
    public $timestamps = true;         // Gunakan created_at, updated_at
    
    // ========== 3. KOLOM YANG BISA DIISI (MASS ASSIGNMENT) ==========
    // SESUAIKAN DENGAN STRUKTUR DATABASE ANDA!
    protected $fillable = [
        'pelanggan_id',   // Foreign key ke tabel pelanggan
        'no_order',       // Nomor order unik
        'tanggal_masuk',  // Tanggal masuk laundry
        'tanggal_selesai', // Estimasi tanggal selesai
        'jenis_laundry',  // Jenis layanan: reguler/express/kilat
        'berat',          // Berat laundry dalam kg
        'total_harga',    // Total biaya
        'status',         // Status order: pending/dicuci/disetrika/selesai/diambil
        'catatan',        // Catatan tambahan
        'created_at',     // Timestamp create
        'updated_at'      // Timestamp update
    ];

    // ========== 4. RELASI KE MODEL LAIN ==========
    
    // ========== 4.1 RELASI DENGAN PELANGGAN ==========
    // Satu order dimiliki oleh satu pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    // ========== 4.2 RELASI DENGAN PEMBAYARAN ==========
    // Satu order bisa memiliki banyak pembayaran
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'order_id', 'id');
    }

    // ========== 5. ACCESSOR (GETTER METHODS) ==========
    
    // ========== 5.1 STATUS BADGE (UNTUK TAMPILAN) ==========
    // Mengembalikan class CSS berdasarkan status
    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'pending' => ['label' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
            'dicuci' => ['label' => 'Dicuci', 'class' => 'bg-blue-100 text-blue-800'],
            'disetrika' => ['label' => 'Disetrika', 'class' => 'bg-purple-100 text-purple-800'],
            'selesai' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-800'],
            'diambil' => ['label' => 'Diambil', 'class' => 'bg-gray-100 text-gray-800'],
        ];

        return $statuses[$this->status] ?? ['label' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'];
    }

    // ========== 5.2 STATUS LABEL (TEXT) ==========
    // Label lengkap untuk status
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pending',
            'dicuci' => 'Sedang Dicuci',
            'disetrika' => 'Sedang Disetrika',
            'selesai' => 'Selesai',
            'diambil' => 'Sudah Diambil',
        ];
        
        return $labels[$this->status] ?? 'Unknown';
    }

    // ========== 5.3 JENIS LAUNDRY LABEL ==========
    // Label untuk jenis laundry
    public function getJenisLabelAttribute()
    {
        $labels = [
            'reguler' => 'Reguler (3 hari)',
            'express' => 'Express (2 hari)',
            'kilat' => 'Kilat (1 hari)',
        ];
        
        return $labels[$this->jenis_laundry] ?? $this->jenis_laundry;
    }

    // ========== 5.4 FORMAT HARGA ==========
    // Format harga ke Rupiah
    public function getTotalHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    // ========== 5.5 FORMAT TANGGAL ==========
    // Format tanggal masuk (d/m/Y)
    public function getTanggalMasukFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_masuk)->format('d/m/Y');
    }

    // Format tanggal selesai (d/m/Y)
    public function getTanggalSelesaiFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_selesai)->format('d/m/Y');
    }

    // ========== 6. SCOPE UNTUK FILTER ==========
    // Scope untuk filter berdasarkan status
    public function scopeFilterStatus($query, $status)
    {
        if ($status && $status !== 'all') {
            return $query->where('status', $status);
        }
        return $query;
    }

    // ========== 7. BUSINESS LOGIC METHODS ==========
    
    // Hitung sisa hari hingga deadline
    public function getSisaHariAttribute()
    {
        $today = \Carbon\Carbon::today();
        $deadline = \Carbon\Carbon::parse($this->tanggal_selesai);
        
        return $today->diffInDays($deadline, false); // Negatif jika sudah lewat
    }
    
    // Cek apakah order terlambat
    public function getIsTerlambatAttribute()
    {
        return $this->sisa_hari < 0 && $this->status !== 'selesai' && $this->status !== 'diambil';
    }
}