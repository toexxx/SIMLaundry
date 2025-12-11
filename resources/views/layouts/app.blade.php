{{-- resources/views/status-orderan/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Status Orderan - Sistem Laundry')

@section('styles')
<style>
    /*---- STYLING SIDEBAR GRADIENT ----*/
    .sidebar {
        background: linear-gradient(135deg, #DDAF22 0%, #977510ff 100%);
    }
    
    /*---- STYLING BADGE STATUS BERDASARKAN KONDISI ----*/
    .status-Diterima { background-color: #dbeafe; color: #1e40af; }
    .status-Dicuci { background-color: #fef3c7; color: #d97706; }
    .status-Setrika { background-color: #fed7aa; color: #ea580c; }
    .status-Selesai { background-color: #dcfce7; color: #166534; }
    .status-Diambil { background-color: #f3e8ff; color: #7e22ce; }
</style>
@endsection

@section('content')
<div class="flex">
    <!-- Sidebar -->
    <div class="sidebar w-64 min-h-screen text-white">
        <div class="p-6">
            <!------ HEADER LOGO APLIKASI LAUNDRY ------>
            <div class="flex items-center space-x-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-tshirt text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold">Laundry System</h1>
                </div>
            </div>

            <!------ NAVIGASI MENU SIDEBAR ------>
            <nav class="space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Dasbord</span>
                </a>
                <a href="/pelanggan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                    <i class="fas fa-users w-5"></i>
                    <span>Pelanggan</span>
                </a>
                <a href="/orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                    <i class="fas fa-list w-5"></i>
                    <span>Orderan</span>
                </a>
                <!------ MENU AKTIF (STATUS ORDERAN) ------>
                <a href="/status-orderan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
                    <i class="fas fa-tasks w-5"></i>
                    <span>Status Orderan</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1">
        <!------ HEADER HALAMAN ------>
        <div class="bg-white shadow-sm border-b">
            <div class="px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-800">Status Orderan</h1>
                <p class="text-gray-600">Kelola status dan tracking progress laundry</p>
            </div>
        </div>

        <!------ KONTEN UTAMA ------>
        <div class="p-6">
            <!-- Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <!-- ... tabel Anda ... -->
            </div>

            <!------ SECTION RIWAYAT STATUS (HISTORY TRACKING) ------>
            <div class="bg-white rounded-lg shadow-sm overflow-hidden mt-6">
                <!-- ... riwayat Anda ... -->
            </div>
        </div>
    </div>
</div>

<!------ MODAL UPDATE STATUS (POPUP EDIT) ------>
<div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <!-- ... modal HTML Anda ... -->
</div>
@endsection

@section('scripts')
<!------ LOAD FONT AWESOME ICONS ------>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
    //---- KONFIGURASI API ENDPOINT ----
    const API_BASE = '/api/status-orderan';
    let selectedOrderId = null; //---- VARIABEL PENYIMPAN ID ORDER YANG DIPILIH ----

    // ... semua fungsi JavaScript Anda ...

    //---- FUNGSI UNTUK MENUTUP MODAL ----
    function closeModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }
</script>
@endsection