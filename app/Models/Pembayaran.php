<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// MODEL PEMBAYARAN
class Pembayaran extends Model
{
    use HasFactory;

    // ===== TABEL & KOLOM =====
    protected $table = 'pembayaran';
    
    protected $fillable = [
        'order_id',        // ID order laundry
        'tanggal_bayar',   // Tanggal pembayaran
        'total_bayar',     // Jumlah yang dibayar
        'metode_bayar',    // Tunai/Transfer/QRIS/dll
        'status_bayar',    // Belum/Sudah/Pending
        'bukti_bayar'      // Keterangan bukti
    ];

    // ===== RELASI =====
    // Satu pembayaran milik satu order
    public function order()
    {
        return $this->belongsTo(OrderLaundry::class, 'order_id');
    }

    // ===== ACCESSOR =====
    // Badge warna untuk status
    public function getStatusBayarBadgeAttribute()
    {
        $statuses = [
            'Belum Bayar' => ['label' => 'Belum Bayar', 'color' => 'danger'],
            'Sudah Bayar' => ['label' => 'Lunas', 'color' => 'success'],
            'Pending' => ['label' => 'Pending', 'color' => 'warning'],
        ];

        return $statuses[$this->status_bayar] ?? ['label' => 'Unknown', 'color' => 'dark'];
    }
    
    // Format tanggal bayar
    public function getTanggalBayarFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_bayar)->format('d/m/Y');
    }

    // Format total bayar (Rupiah)
    public function getTotalBayarFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }

    // ===== SCOPE =====
    // Filter berdasarkan status
    public function scopeLunas($query)
    {
        return $query->where('status_bayar', 'Sudah Bayar');
    }
    
    // Filter berdasarkan rentang tanggal
    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('tanggal_bayar', [$start, $end]);
    }
}