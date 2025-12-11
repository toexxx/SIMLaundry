<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // ==================== 1. METHOD INDEX - HALAMAN PELANGGAN (WEB) ====================
    /**
     * Menampilkan halaman daftar pelanggan
     */
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('pelanggan');
    }

    // ==================== 2. METHOD STORE - TAMBAH PELANGGAN BARU (API) ====================
    /**
     * Menyimpan data pelanggan baru ke database
     */
    public function store(Request $request)
    {
        try {
            // Validasi input data pelanggan
            $request->validate([
                'nama' => 'required|string|max:100',
                'no_telepon' => 'nullable|string|max:20',
                'alamat' => 'nullable|string',
                'tanggal_daftar' => 'required|date',
            ]);

            // Membuat record pelanggan baru
            $pelanggan = Pelanggan::create([
                'nama' => $request->nama,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'tanggal_daftar' => $request->tanggal_daftar ?? now()->format('Y-m-d'),
            ]);

            // Response JSON untuk API
            return response()->json([
                'success' => true,
                'message' => 'Pelanggan berhasil ditambahkan!',
                'data' => $pelanggan
            ]);

        } catch (\Exception $e) {
            // Response error jika terjadi masalah
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ==================== 3. METHOD SHOW - DETAIL PELANGGAN (API) ====================
    /**
     * Menampilkan detail data pelanggan berdasarkan ID
     */
    public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return response()->json($pelanggan);
    }

    // ==================== 4. METHOD UPDATE - UPDATE DATA PELANGGAN (API) ====================
    /**
     * Memperbarui data pelanggan yang sudah ada
     */
    public function update(Request $request, $id)
    {
        // Validasi input untuk update
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'tanggal_daftar' => 'required|date',
        ]);

        // Mencari dan update pelanggan
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());

        // Response sukses
        return response()->json(['success' => 'Pelanggan berhasil diupdate!']);
    }

    // ==================== 5. METHOD DESTROY - HAPUS PELANGGAN (API) ====================
    /**
     * Menghapus data pelanggan dari database
     */
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return response()->json(['success' => 'Pelanggan berhasil dihapus!']);
    }

    // ==================== 6. METHOD GETDATA - AMBIL DATA PELANGGAN (API) ====================
    /**
     * Mengambil semua data pelanggan untuk ditampilkan di frontend
     */
    public function getData()
    {
        try {
            // Mengambil data pelanggan dengan kolom yang spesifik
            $pelanggan = Pelanggan::select(
                'id',           // Kolom ID utama
                'nama',         // Nama pelanggan
                'no_telepon',   // Nomor telepon
                'alamat',       // Alamat
                'tanggal_daftar', // Tanggal pendaftaran
                'created_at'    // Tanggal dibuat (timestamp)
            )
            ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
            ->get();
            
            // Response sukses dengan data
            return response()->json([
                'success' => true,
                'data' => $pelanggan
            ]);
        } catch (\Exception $e) {
            // Response error jika gagal mengambil data
            return response()->json([
                'success' => false,
                'message' => 'Failed to load data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}