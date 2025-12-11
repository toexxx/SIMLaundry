<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// MODEL USER/ADMIN SISTEM
class User extends Authenticatable
{
    use Notifiable;

    // ===== TABEL & KOLOM =====
    protected $fillable = [
        'username',      // Untuk login
        'nama_lengkap',  // Nama lengkap admin
        'password',      // Password (hash)
        'role'          // Admin/SuperAdmin/Staff
    ];

    // ===== KOLOM TERSEMBUNYI =====
    protected $hidden = [
        'password',        // Jangan tampilkan password
        'remember_token',  // Token remember login
    ];

    // ===== CONFIGURASI LOGIN =====
    // Field yang digunakan untuk login (username, bukan email)
    public function username()
    {
        return 'username';
    }

    // ===== RELASI =====
    // User bisa membuat banyak history status
    public function statusHistories()
    {
        return $this->hasMany(StatusHistory::class, 'user_id');
    }

    // ===== ACCESSOR =====
    // Format role untuk tampilan
    public function getRoleLabelAttribute()
    {
        $roles = [
            'admin' => 'Administrator',
            'superadmin' => 'Super Admin',
            'staff' => 'Staff Laundry'
        ];
        
        return $roles[$this->role] ?? $this->role;
    }
    
    // Badge warna untuk role
    public function getRoleBadgeAttribute()
    {
        $badges = [
            'admin' => 'bg-blue-100 text-blue-800',
            'superadmin' => 'bg-purple-100 text-purple-800',
            'staff' => 'bg-green-100 text-green-800'
        ];
        
        return $badges[$this->role] ?? 'bg-gray-100 text-gray-800';
    }

    // ===== BUSINESS LOGIC =====
    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->role === 'superadmin';
    }
    
    // Cek apakah user adalah superadmin
    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }
    
    // Cek apakah user adalah staff
    public function isStaff()
    {
        return $this->role === 'staff';
    }

    // ===== SCOPE =====
    // Filter hanya admin
    public function scopeAdminOnly($query)
    {
        return $query->where('role', 'admin');
    }
    
    // Urutkan berdasarkan nama
    public function scopeOrderByName($query)
    {
        return $query->orderBy('nama_lengkap');
    }
}