<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// MODEL HISTORY STATUS ORDER
class StatusHistory extends Model
{
    // ===== TABEL & KOLOM =====
    protected $table = 'status_histories';
    
    protected $fillable = [
        'order_id',     // ID order yang diubah
        'status',       // Status baru (diterima/dicuci/setrika/selesai/diambil)
        'keterangan',   // Catatan perubahan
        'user_id'       // ID user yang mengubah (admin)
    ];
    
    // ===== TIMESTAMPS =====
    public $timestamps = true; // Aktifkan created_at, updated_at
    
    // ===== CASTING =====
    // Pastikan tipe data datetime
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ===== RELASI =====
    // History milik satu order
    public function order()
    {
        return $this->belongsTo(OrderLaundry::class, 'order_id');
    }
    
    // User yang mengubah status
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ===== ACCESSOR =====
    // Format tanggal history
    public function getTanggalFormattedAttribute()
    {
        return $this->created_at->format('d/m/Y H:i');
    }
    
    // Label untuk status
    public function getStatusLabelAttribute()
    {
        $labels = [
            'diterima' => 'Diterima',
            'dicuci' => 'Dicuci',
            'setrika' => 'Disetrika',
            'selesai' => 'Selesai',
            'diambil' => 'Diambil',
        ];
        
        return $labels[$this->status] ?? $this->status;
    }

    // ===== SCOPE =====
    // Filter berdasarkan order
    public function scopeByOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }
    
    // Urutkan dari terbaru
    public function scopeLatestFirst($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}