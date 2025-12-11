<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// ========== MODEL PELANGGAN ==========
class Pelanggan extends Model
{
    use HasFactory;

    // ========== 1. KONFIGURASI TABEL ==========
    protected $table = 'pelanggans'; // Nama tabel di database
    
    // ========== 2. KONFIGURASI KOLOM ==========
    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'nama',            // Nama pelanggan
        'no_telepon',      // Nomor telepon (bukan no_telp)
        'alamat',          // Alamat pelanggan
        'tanggal_daftar'   // Tanggal pertama daftar
        // created_at dan updated_at otomatis
    ];

    // ========== 3. TIMESTAMPS ==========
    public $timestamps = true; // Aktifkan created_at, updated_at

    // ========== 4. RELASI DENGAN MODEL LAIN ==========
    
    // ========== 4.1 RELASI DENGAN ORDER LAUNDRY ==========
    // Satu pelanggan bisa memiliki banyak order
    public function orders()
    {
        return $this->hasMany(OrderLaundry::class, 'id_pelanggan', 'id');
    }

    // ========== 5. ACCESSOR (GETTER METHODS) ==========
    
    // ========== 5.1 GABUNGAN NAMA DAN TELEPON ==========
    // Format: "Nama - No. Telepon" untuk dropdown
    public function getNamaTeleponAttribute()
    {
        return $this->nama . ' - ' . $this->no_telepon;
    }
    
    // ========== 5.2 FORMAT TANGGAL DAFTAR ==========
    // Format tanggal daftar menjadi d/m/Y
    public function getTanggalDaftarFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_daftar)->format('d/m/Y');
    }

    // ========== 5.3 STATUS KEANGGOTAAN ==========
    // Tentukan apakah pelanggan aktif berdasarkan order terakhir
    public function getStatusAktifAttribute()
    {
        $orderTerakhir = $this->orders()->latest()->first();
        
        if (!$orderTerakhir) {
            return 'baru'; // Belum pernah order
        }
        
        $daysAgo = \Carbon\Carbon::parse($orderTerakhir->created_at)->diffInDays(now());
        
        if ($daysAgo <= 30) {
            return 'aktif'; // Order dalam 30 hari terakhir
        } else {
            return 'tidak_aktif'; // Lebih dari 30 hari
        }
    }

    // ========== 6. MUTATOR (SETTER METHODS) ==========
    
    // ========== 6.1 MUTATOR UNTUK NO TELEPON ==========
    // Membersihkan format nomor telepon sebelum disimpan
    public function setNoTeleponAttribute($value)
    {
        // Hapus karakter non-digit
        $cleaned = preg_replace('/[^0-9]/', '', $value);
        $this->attributes['no_telepon'] = $cleaned ?: null;
    }

    // ========== 6.2 MUTATOR UNTUK NAMA ==========
    // Kapitalisasi huruf pertama nama
    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = ucwords(strtolower($value));
    }

    // ========== 7. SCOPE UNTUK FILTER ==========
    
    // ========== 7.1 SCOPE FILTER NAMA ==========
    // Filter berdasarkan nama (search)
    public function scopeCariNama($query, $nama)
    {
        if ($nama) {
            return $query->where('nama', 'like', '%' . $nama . '%');
        }
        return $query;
    }

    // ========== 7.2 SCOPE PELANGGAN AKTIF ==========
    // Hanya pelanggan yang punya order dalam 30 hari terakhir
    public function scopeAktif($query)
    {
        return $query->whereHas('orders', function($q) {
            $q->where('created_at', '>=', now()->subDays(30));
        });
    }

    // ========== 8. STATISTICS METHODS ==========
    
    // ========== 8.1 TOTAL ORDER PELANGGAN ==========
    // Hitung total order yang pernah dibuat
    public function totalOrder()
    {
        return $this->orders()->count();
    }

    // ========== 8.2 TOTAL PENGELUARAN ==========
    // Hitung total uang yang dikeluarkan
    public function totalPengeluaran()
    {
        return $this->orders()->sum('total_harga');
    }

    // ========== 8.3 ORDER TERAKHIR ==========
    // Ambil tanggal order terakhir
    public function orderTerakhir()
    {
        return $this->orders()->latest()->first();
    }

    // ========== 9. BUSINESS LOGIC ==========
    
    // ========== 9.1 CEK APAKAH BISA DIPAKAI ==========
    // Validasi data pelanggan sebelum digunakan
    public function isValid()
    {
        return !empty($this->nama) && !empty($this->no_telepon);
    }

    // ========== 9.2 FORMAT UNTUK DROPDOWN ==========
    // Format untuk select option
    public function toDropdownOption()
    {
        return [
            'value' => $this->id,
            'label' => $this->nama_telepon,
            'data' => [
                'telepon' => $this->no_telepon,
                'alamat' => $this->alamat
            ]
        ];
    }
}