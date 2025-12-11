<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orderan - Sistem Laundry</title>
    
    <!-- 1. TAILWIND CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- 2. FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- 3. CSRF TOKEN -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510 100%);
        }
        
        .toast-notification {
            animation: slideIn 0.3s ease-out;
            z-index: 9999;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        /* PERBAIKAN LAYOUT TABEL */
        .table-container {
            overflow-x: auto;
            max-width: 100%;
        }
        
        .table-fixed {
            table-layout: fixed;
            width: 100%;
            min-width: 1200px; /* Minimum width untuk semua kolom */
        }
        
        /* Atur lebar kolom spesifik */
        .table-fixed th:nth-child(1), .table-fixed td:nth-child(1) { width: 120px; } /* NO ORDER */
        .table-fixed th:nth-child(2), .table-fixed td:nth-child(2) { width: 150px; } /* PELANGGAN */
        .table-fixed th:nth-child(3), .table-fixed td:nth-child(3) { width: 110px; } /* TANGGAL MASUK */
        .table-fixed th:nth-child(4), .table-fixed td:nth-child(4) { width: 110px; } /* TANGGAL SELESAI */
        .table-fixed th:nth-child(5), .table-fixed td:nth-child(5) { width: 130px; } /* JENIS */
        .table-fixed th:nth-child(6), .table-fixed td:nth-child(6) { width: 90px; }  /* BERAT */
        .table-fixed th:nth-child(7), .table-fixed td:nth-child(7) { width: 130px; } /* TOTAL HARGA */
        .table-fixed th:nth-child(8), .table-fixed td:nth-child(8) { width: 120px; } /* STATUS */
        .table-fixed th:nth-child(9), .table-fixed td:nth-child(9) { width: 140px; } /* PEMBAYARAN */
        .table-fixed th:nth-child(10), .table-fixed td:nth-child(10) { width: 100px; } /* AKSI */
        
        /* Style untuk sel data */
        .table-fixed td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }
        
        /* Style untuk header */
        .table-fixed th {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Style untuk badge status */
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
        }
        
        .status-diterima { background-color: #fef3c7; color: #92400e; }
        .status-dicuci { background-color: #dbeafe; color: #1e40af; }
        .status-setrika { background-color: #f3e8ff; color: #5b21b6; }
        .status-selesai { background-color: #d1fae5; color: #065f46; }
        .status-diambil { background-color: #e0e7ff; color: #3730a3; }
        
        /* Style untuk badge pembayaran */
        .payment-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
        }
        
        .payment-belum_lunas { background-color: #fee2e2; color: #991b1b; }
        .payment-lunas { background-color: #dcfce7; color: #166534; }
        
        /* Style tombol aksi */
        .btn-action {
            padding: 0.25rem 0.5rem;
            margin: 0 0.125rem;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }
        
        .btn-edit {
            background-color: #3b82f6;
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #2563eb;
        }
        
        .btn-delete {
            background-color: #ef4444;
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #dc2626;
        }
        
        /* Untuk mobile */
        @media (max-width: 768px) {
            .table-fixed {
                min-width: 1000px;
            }
        }
        
        /* Loading input */
        .loading-input {
            position: relative;
        }
        
        .loading-input::after {
            content: 'Menghitung...';
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.8rem;
            color: #6b7280;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- Sidebar (TIDAK DIUBAH) -->
        <div class="sidebar w-64 min-h-screen text-white">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-tshirt text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Laundry System</h1>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="space-y-1">
                    <a href="/dashboard" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/pelanggan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-users w-5"></i>
                        <span>Pelanggan</span>
                    </a>
                    <a href="/orderan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
                        <i class="fas fa-list w-5"></i>
                        <span>Orderan</span>
                    </a>
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-tasks w-5"></i>
                        <span>Status Orderan</span>
                    </a>
                    <a href="/pembayaran" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="/laporan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-chart-pie w-5"></i>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>

            <!-- User Info & Logout -->
            <div class="absolute bottom-0 w-64 p-4 border-t border-yellow-500">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-yellow-200 text-xs">Admin</p>
                        <p class="text-blue-200 text-xs">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-2 p-2 text-red-300 hover:text-red-100 hover:bg-red-600 rounded transition">
                        <i class="fas fa-sign-out-alt w-4"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Orderan Laundry</h1>
                    <p class="text-gray-600">Kelola data orderan laundry</p>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <!-- Search & Add Button -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-4">
                        <!-- Search Box -->
                        <div class="relative">
                            <input 
                                type="text" 
                                id="search" 
                                placeholder="Cari orderan..." 
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64"
                            >
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Tambah Orderan Button -->
                    <button 
                        id="btn-tambah"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition"
                    >
                        <i class="fas fa-plus"></i>
                        <span>Tambah Orderan</span>
                    </button>
                </div>

                <!-- Table Orderan - DIUBAH -->
                <div class="table-container">
                    <table class="table-fixed divide-y divide-gray-200 bg-white rounded-lg shadow">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Order</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Selesai</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berat</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="orderan-table">
                            <!-- Data akan diisi oleh JavaScript -->
                            <tr id="loading-row">
                                <td colspan="10" class="px-6 py-4 text-center">
                                    <div class="flex justify-center items-center">
                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                                        <span class="ml-2 text-gray-600">Memuat data...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Info Harga Per Jenis -->
                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Info Tarif:</strong> 
                        Regular: Rp 6.000/kg, Express: Rp 8.000/kg, Kilat: Rp 10.000/kg
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Orderan -->
    <div id="orderanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" id="modalTitle">Tambah Orderan</h3>
                <button id="btn-close-modal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="form-orderan">
                @csrf
                <input type="hidden" id="order_id" value="">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pelanggan *</label>
                        <select id="pelanggan_id" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Pelanggan</option>
                            <!-- Data pelanggan akan diisi via JS -->
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No Order *</label>
                        <input type="text" id="no_order" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            placeholder="ORD-001">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk *</label>
                        <input type="date" id="tanggal_masuk" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai *</label>
                        <input type="date" id="tanggal_selesai" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Laundry *</label>
                        <select id="jenis_laundry" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Jenis Laundry</option>
                            <option value="regular">Regular (3 hari) - Rp 6.000/kg</option>
                            <option value="express">Express (2 hari) - Rp 8.000/kg</option>
                            <option value="kilat">Kilat (1 hari) - Rp 10.000/kg</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Berat (kg) *</label>
                        <div class="relative">
                            <input type="number" id="berat" step="0.1" min="0.1" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-16" 
                                placeholder="2.5">
                            <span class="absolute right-3 top-2.5 text-gray-500">kg</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Harga *</label>
                        <div class="relative">
                            <input type="text" id="total_harga" readonly 
                                class="w-full px-3 py-2 border border-gray-300 bg-gray-50 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-12" 
                                placeholder="0">
                            <span class="absolute right-3 top-2.5 text-gray-500">IDR</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1" id="harga-info">Harga akan otomatis terisi</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                        <select id="status" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="diterima">Diterima</option>
                            <option value="dicuci">Dicuci</option>
                            <option value="setrika">Setrika</option>
                            <option value="selesai">Selesai</option>
                            <option value="diambil">Diambil</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                        <select id="status_pembayaran" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="belum_lunas">Belum Lunas</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea id="catatan" rows="3" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            placeholder="Catatan khusus..."></textarea>
                    </div>
                </div>
                
                <!-- Info Kalkulasi Harga -->
                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium text-blue-800" id="harga-detail">-</p>
                            <p class="text-xs text-blue-600" id="perhitungan-detail">-</p>
                        </div>
                        <button type="button" id="btn-hitung" class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200">
                            <i class="fas fa-calculator mr-1"></i> Hitung Ulang
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="btn-cancel" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" id="btn-save" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JQUERY & CUSTOM SCRIPT (DI BAWAH BODY) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // ========== KONFIGURASI HARGA ==========
        const HARGA_PER_KG = {
            'regular': 6000,   // Rp 6.000 per kg
            'express': 8000,   // Rp 8.000 per kg
            'kilat': 10000     // Rp 10.000 per kg
        };
        
        // ========== FUNGSI UTAMA ==========
        $(document).ready(function() {
            // 1. LOAD DATA ORDERAN
            loadOrderan();
            
            // 2. EVENT LISTENER UNTUK TOMBOL
            setupEventListeners();
            
            // 3. EVENT LISTENER UNTUK PERHITUNGAN HARGA
            setupPriceCalculation();
        });
        
        // ========== FUNGSI LOAD DATA ==========
        function loadOrderan() {
            $.ajax({
                url: '/api/orderan',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        renderOrderanTable(response.data);
                    } else {
                        showToast('error', 'Gagal memuat data orderan');
                    }
                },
                error: function(xhr) {
                    console.error('Error loadOrderan:', xhr);
                    showToast('error', 'Terjadi kesalahan saat memuat data');
                }
            });
        }
        
        // ========== FUNGSI RENDER TABEL ==========
        function renderOrderanTable(data) {
            console.log('🔍 DEBUG - Data dari API:', data);
            
            const tbody = $('#orderan-table');
            tbody.empty();
            
            if (data.length === 0) {
                tbody.append(`
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                            <p>Tidak ada data orderan</p>
                        </td>
                    </tr>
                `);
                return;
            }
            
            data.forEach(function(order) {
                // FIX 1: Ambil nama pelanggan dengan benar
                let pelangganNama = '-';
                if (order.pelanggan && order.pelanggan.nama) {
                    pelangganNama = order.pelanggan.nama;
                } else if (order.pelanggan_nama) {
                    pelangganNama = order.pelanggan_nama;
                } else if (order.pelanggan_id) {
                    pelangganNama = `Pelanggan #${order.pelanggan_id}`;
                }
                
                // FIX 2: Ambil jenis laundry dengan benar
                let jenisLaundry = '-';
                if (order.jenis_laundry) {
                    jenisLaundry = order.jenis_laundry;
                } else if (order.jenis) {
                    jenisLaundry = order.jenis;
                }
                
                const statusClass = getStatusClass(order.status);
                const paymentClass = getPaymentClass(order.status_pembayaran);
                
                const row = `
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            ${order.no_order || '-'}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            ${pelangganNama}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            ${formatDate(order.tanggal_masuk)}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            ${formatDate(order.tanggal_selesai)}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            ${capitalizeFirst(jenisLaundry)}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 text-center">
                            ${order.berat ? order.berat + ' kg' : '-'}
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            ${formatCurrency(order.total_harga)}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="status-badge ${statusClass}">
                                ${capitalizeFirst(order.status || 'diterima')}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="payment-badge ${paymentClass}">
                                ${order.status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Lunas'}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex space-x-1">
                                <button class="btn-action btn-edit" data-id="${order.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-action btn-delete" data-id="${order.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
            
            // Set ulang event listener untuk tombol edit/delete
            setupTableButtons();
        }
        
        // ========== FUNGSI SETUP EVENT LISTENER ==========
        function setupEventListeners() {
            // Tombol Tambah
            $('#btn-tambah').click(openModalTambah);
            
            // Tombol Modal
            $('#btn-close-modal, #btn-cancel').click(closeModal);
            
            // Submit Form
            $('#form-orderan').submit(saveOrderan);
            
            // Search
            $('#search').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                filterTable(searchTerm);
            });
        }
        
        // ========== FUNGSI PERHITUNGAN HARGA ==========
        function setupPriceCalculation() {
            // Event untuk jenis laundry dan berat
            $('#jenis_laundry, #berat').on('change keyup', function() {
                calculatePrice();
            });
            
            // Tombol hitung ulang
            $('#btn-hitung').click(calculatePrice);
        }
        
        function calculatePrice() {
            const jenis = $('#jenis_laundry').val(); 
            const berat = parseFloat($('#berat').val()) || 0;
            
            if (!jenis || berat <= 0) {
                $('#total_harga').val('');
                $('#harga-detail').text('Pilih jenis dan masukkan berat');
                $('#perhitungan-detail').text('-');
                return;
            }
            
            const hargaPerKg = HARGA_PER_KG[jenis] || 0;
            const totalHarga = Math.round(berat * hargaPerKg);
            
            // Format angka Indonesia
            const formattedHarga = totalHarga.toLocaleString('id-ID');
            const formattedPerKg = hargaPerKg.toLocaleString('id-ID');
            
            // Update input total harga
            $('#total_harga').val(formattedHarga);
            
            // Update info detail
            $('#harga-detail').html(`<strong>Total: Rp ${formattedHarga}</strong>`);
            
            $('#perhitungan-detail').html(`${berat} kg × Rp ${formattedPerKg}/kg = Rp ${formattedHarga}`);
            
            // Update info di bawah input
            const jenisText = $('#jenis_laundry option:selected').text().split(' - ')[0];
            $('#harga-info').text(`Harga ${jenisText}: Rp ${formattedPerKg}/kg`);
        }
        
        function setupTableButtons() {
            // Tombol Edit
            $('.btn-edit').click(function() {
                const orderId = $(this).data('id');
                editOrderan(orderId);
            });
            
            // Tombol Delete
            $('.btn-delete').click(function() {
                const orderId = $(this).data('id');
                deleteOrderan(orderId);
            });
        }
        
        // ========== FUNGSI EDIT ORDERAN ==========
        function editOrderan(orderId) {
            console.log('🔍 Edit order ID:', orderId);
            
            $.ajax({
                url: `/api/orderan/${orderId}`,
                method: 'GET',
                success: function(response) {
                    console.log('✅ Edit API Response:', response);
                    if (response.success) {
                        fillEditForm(response.data);
                        $('#modalTitle').text('Edit Orderan');
                        $('#orderanModal').removeClass('hidden').addClass('flex');
                    } else {
                        showToast('error', response.message || 'Gagal mengambil data');
                    }
                },
                error: function(xhr) {
                    console.error('❌ Edit API Error:', xhr);
                    let errorMsg = 'Gagal mengambil data orderan';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    showToast('error', errorMsg);
                }
            });
        }
        
        function fillEditForm(data) {
            $('#order_id').val(data.id);
            $('#no_order').val(data.no_order);
            $('#pelanggan_id').val(data.pelanggan_id);
            $('#tanggal_masuk').val(data.tanggal_masuk);
            $('#tanggal_selesai').val(data.tanggal_selesai);
            $('#jenis_laundry').val(data.jenis_laundry);
            $('#berat').val(data.berat);
            $('#status').val(data.status);
            $('#status_pembayaran').val(data.status_pembayaran || 'belum_lunas');
            $('#catatan').val(data.catatan || '');
            
            // Format total harga untuk display
            const totalHarga = data.total_harga ? parseInt(data.total_harga).toLocaleString('id-ID') : '';
            $('#total_harga').val(totalHarga);
            
            // Update info harga
            updateHargaInfo(data.jenis_laundry, data.berat, data.total_harga);
            
            // Load pelanggan jika belum ada
            if ($('#pelanggan_id option').length <= 1) {
                loadPelangganOptions(data.pelanggan_id);
            }
        }
        
        function updateHargaInfo(jenis, berat, totalHarga) {
            const hargaPerKg = HARGA_PER_KG[jenis] || 0;
            const formattedPerKg = hargaPerKg.toLocaleString('id-ID');
            const formattedTotal = totalHarga ? parseInt(totalHarga).toLocaleString('id-ID') : '0';
            
            if (jenis && berat) {
                const jenisText = $('#jenis_laundry option[value="' + jenis + '"]').text().split(' - ')[0];
                $('#harga-info').text(`Harga ${jenisText}: Rp ${formattedPerKg}/kg`);
                $('#harga-detail').html(`<strong>Total: Rp ${formattedTotal}</strong>`);
                $('#perhitungan-detail').html(`${berat} kg × Rp ${formattedPerKg}/kg = Rp ${formattedTotal}`);
            }
        }
        
        // ========== FUNGSI DELETE ORDERAN ==========
        function deleteOrderan(orderId) {
            if (!confirm('Apakah Anda yakin ingin menghapus orderan ini?')) {
                return;
            }
            
            $.ajax({
                url: `/api/orderan/${orderId}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showToast('success', 'Orderan berhasil dihapus');
                        loadOrderan();
                    } else {
                        showToast('error', response.message || 'Gagal menghapus orderan');
                    }
                },
                error: function(xhr) {
                    const errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus';
                    showToast('error', errorMsg);
                }
            });
        }
        
        // ========== FUNGSI MODAL ==========
        function openModalTambah() {
            $('#modalTitle').text('Tambah Orderan');
            $('#form-orderan')[0].reset();
            $('#order_id').val('');
            $('#no_order').val(generateOrderNumber());
            $('#tanggal_masuk').val(getTodayDate());
            $('#tanggal_selesai').val(getFutureDate(3));
            $('#status').val('diterima');
            $('#status_pembayaran').val('belum_lunas');
            
            // Reset info harga
            $('#harga-detail').text('-');
            $('#perhitungan-detail').text('-');
            $('#harga-info').text('Harga akan otomatis terisi');
            
            // Load pelanggan jika belum ada
            if ($('#pelanggan_id option').length <= 1) {
                loadPelangganOptions();
            }
            
            $('#orderanModal').removeClass('hidden').addClass('flex');
        }
        
        function closeModal() {
            $('#orderanModal').removeClass('flex').addClass('hidden');
        }
        
        // ========== FUNGSI HELPER ==========
        function getStatusClass(status) {
            const classes = {
                'diterima': 'status-diterima',
                'dicuci': 'status-dicuci',
                'setrika': 'status-setrika',
                'selesai': 'status-selesai',
                'diambil': 'status-diambil'
            };
            return classes[status] || 'status-diterima';
        }
        
        function getPaymentClass(status) {
            return status === 'lunas' ? 'payment-lunas' : 'payment-belum_lunas';
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID');
        }
        
        function formatCurrency(amount) {
            if (!amount) return '-';
            return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
        }
        
        function capitalizeFirst(string) {
            if (!string) return '-';
            return string.charAt(0).toUpperCase() + string.slice(1);
        }
        
        function generateOrderNumber() {
            const now = new Date();
            const year = now.getFullYear().toString().substr(-2);
            const month = (now.getMonth() + 1).toString().padStart(2, '0');
            const day = now.getDate().toString().padStart(2, '0');
            const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
            return `ORD${year}${month}${day}${random}`;
        }
        
        function getTodayDate() {
            return new Date().toISOString().split('T')[0];
        }
        
        function getFutureDate(days) {
            const date = new Date();
            date.setDate(date.getDate() + days);
            return date.toISOString().split('T')[0];
        }
        
        function filterTable(searchTerm) {
            $('#orderan-table tr').each(function() {
                const rowText = $(this).text().toLowerCase();
                $(this).toggle(rowText.includes(searchTerm));
            });
        }
        
        function loadPelangganOptions(selectedId = null) {
            $.ajax({
                url: '/api/pelanggan',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const select = $('#pelanggan_id');
                        select.empty();
                        select.append('<option value="">Pilih Pelanggan</option>');
                        
                        response.data.forEach(function(pelanggan) {
                            const option = $('<option>').val(pelanggan.id).text(pelanggan.nama);
                            if (pelanggan.id == selectedId) {
                                option.prop('selected', true);
                            }
                            select.append(option);
                        });
                    }
                }
            });
        }
        
        function saveOrderan(e) {
            e.preventDefault();
            console.log('🔄 saveOrderan DIPANGGIL');
            
            // Format total harga - hapus titik (format Indonesia)
            let totalHarga = $('#total_harga').val().replace(/\./g, '');
            if (!totalHarga || isNaN(totalHarga)) {
                showToast('error', 'Hitung harga terlebih dahulu');
                return;
            }
            
            const formData = {
                id: $('#order_id').val(),
                no_order: $('#no_order').val(),
                pelanggan_id: $('#pelanggan_id').val(),
                tanggal_masuk: $('#tanggal_masuk').val(),
                tanggal_selesai: $('#tanggal_selesai').val(),
                jenis_laundry: $('#jenis_laundry').val(),
                berat: $('#berat').val(),
                total_harga: totalHarga,
                status: $('#status').val(),
                status_pembayaran: $('#status_pembayaran').val() || 'belum_lunas',
                catatan: $('#catatan').val()
            };
            
            console.log('📤 Data yang dikirim:', formData);
            
            // Validasi
            if (!formData.pelanggan_id) {
                showToast('error', 'Pilih pelanggan terlebih dahulu');
                return;
            }
            
            if (!formData.berat || formData.berat <= 0) {
                showToast('error', 'Masukkan berat yang valid (minimal 0.1 kg)');
                return;
            }
            
            const isEdit = !!formData.id;
            const url = isEdit ? `/api/orderan/${formData.id}` : '/api/orderan';
            const method = isEdit ? 'PUT' : 'POST';
            
            $('#btn-save').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...');
            
            $.ajax({
                url: url,
                method: method,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#btn-save').prop('disabled', false).text('Simpan');
                    
                    console.log('✅ Response dari server:', response);
                    
                    if (response.success) {
                        showToast('success', response.message || 'Orderan berhasil disimpan');
                        closeModal();
                        loadOrderan();
                    } else {
                        showToast('error', response.message || 'Gagal menyimpan orderan');
                    }
                },
                error: function(xhr) {
                    $('#btn-save').prop('disabled', false).text('Simpan');
                    
                    let errorMsg = 'Terjadi kesalahan saat menyimpan';
                    
                    console.error('❌ Error saveOrderan:', xhr);
                    
                    if (xhr.responseJSON) {
                        console.error('❌ Error detail:', xhr.responseJSON);
                        if (xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).join(', ');
                        } else if (xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                    }
                    
                    showToast('error', errorMsg);
                }
            });
        }
        
        // ========== FUNGSI NOTIFIKASI ==========
        function showToast(type, message) {
            // Hapus toast sebelumnya
            $('.toast-notification').remove();
            
            const icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            
            const toast = $(`
                <div class="toast-notification fixed top-4 right-4 ${bgColor} text-white px-4 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="${icon}"></i>
                    <span>${message}</span>
                </div>
            `);
            
            $('body').append(toast);
            
            setTimeout(() => {
                toast.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 3000);
        }
    </script>
</body>
</html>