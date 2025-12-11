<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Orderan - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /*---- STYLE BACKGROUND SIDEBAR GRADIENT ----*/
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510ff 100%);
        }
        /*---- STYLE BADGE STATUS ORDERAN ----*/
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-diterima { background: #dbeafe; color: #1e40af; }
        .status-dicuci { background: #fef3c7; color: #d97706; }
        .status-setrika { background: #f3e8ff; color: #7e22ce; }
        .status-selesai { background: #dcfce7; color: #166534; }
        .status-diambil { background: #f3e8ff; color: #7e22ce; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- SIDEBAR NAVIGASI -->
        <div class="sidebar w-64 min-h-screen text-white">
            <div class="p-6">
                <!-- LOGO APLIKASI -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-tshirt text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Laundry System</h1>
                    </div>
                </div>

                <!-- MENU NAVIGASI SIDEBAR -->
                <nav class="space-y-1">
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
                    <!-- MENU STATUS ORDERAN (AKTIF) -->
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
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

            <!-- INFO USER & TOMBOL LOGOUT -->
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
                <!-- FORM LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-2 p-2 text-red-300 hover:text-red-100 hover:bg-red-600 rounded transition">
                        <i class="fas fa-sign-out-alt w-4"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- KONTEN UTAMA STATUS ORDERAN -->
        <div class="flex-1">
            <!-- HEADER HALAMAN -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Status Orderan Laundry</h1>
                    <p class="text-gray-600">Kelola status dan tracking progress laundry</p>
                </div>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="p-6">
                <!-- BARIS PENCARIAN DAN FILTER -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-4">
                        <!-- INPUT PENCARIAN -->
                        <div class="relative">
                            <input 
                                type="text" 
                                id="search" 
                                placeholder="Cari ID Order atau Pelanggan..." 
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 w-64"
                            >
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <!-- FILTER BERDASARKAN STATUS -->
                        <select id="filter-status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="">Semua Status</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Dicuci">Dicuci</option>
                            <option value="Setrika">Setrika</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Diambil">Diambil</option>
                        </select>
                    </div>
                    
                    <!-- TOMBOL REFRESH DATA -->
                    <button 
                        id="btn-refresh"
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition"
                    >
                        <i class="fas fa-sync-alt"></i>
                        <span>Refresh</span>
                    </button>
                </div>

                <!-- TABEL STATUS ORDERAN -->
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Masuk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berat (kg)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Terakhir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Update Terakhir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="status-order-table">
                                <!-- DATA AKAN DIISI OLEH JAVASCRIPT -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PAGINATION (HAMPIR SAMA DENGAN HALAMAN ORDERAN) -->
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span id="start-row" class="font-medium">1</span> sampai 
                        <span id="end-row" class="font-medium">10</span> dari 
                        <span id="total-rows" class="font-medium">50</span> data
                    </div>
                    <div class="flex space-x-2">
                        <!-- TOMBOL-TOMBOL PAGINATION -->
                        <button class="px-3 py-1 rounded border bg-white text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="px-3 py-1 rounded border bg-yellow-600 text-white">1</button>
                        <button class="px-3 py-1 rounded border bg-white text-gray-600 hover:bg-gray-50">2</button>
                        <button class="px-3 py-1 rounded border bg-white text-gray-600 hover:bg-gray-50">3</button>
                        <button class="px-3 py-1 rounded border bg-white text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- SECTION RIWAYAT STATUS -->
                <div class="mt-8 bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">Riwayat Status Order</h3>
                        <p class="text-gray-600 text-sm" id="selected-order-info">Pilih order untuk melihat riwayat status</p>
                    </div>
                    <div class="p-6">
                        <!-- CONTAINER UNTUK MENAMPILKAN RIWAYAT STATUS -->
                        <div id="riwayat-status" class="space-y-2">
                            <p class="text-gray-500 text-center py-8">Pilih order untuk melihat riwayat status</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL UPDATE STATUS -->
    <div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Update Status Order</h3>
                <button id="btn-cancel-status" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- FORM UPDATE STATUS -->
            <form id="form-status">
                <input type="hidden" id="order_id">
                
                <div class="space-y-4">
                    <!-- INFO ORDER YANG DIPILIH -->
                    <div class="p-4 bg-gray-50 rounded">
                        <p class="flex justify-between mb-2">
                            <span class="font-medium">ID Order:</span>
                            <span id="modal-order-code" class="font-semibold">-</span>
                        </p>
                        <p class="flex justify-between mb-2">
                            <span class="font-medium">Pelanggan:</span>
                            <span id="modal-customer">-</span>
                        </p>
                        <p class="flex justify-between mb-2">
                            <span class="font-medium">Berat:</span>
                            <span id="modal-berat">-</span>
                        </p>
                        <p class="flex justify-between">
                            <span class="font-medium">Status Saat Ini:</span>
                            <span id="modal-current-status" class="font-semibold">-</span>
                        </p>
                    </div>
                    
                    <!-- INPUT STATUS BARU -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Baru</label>
                        <select id="status" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="Diterima">Diterima</option>
                            <option value="Dicuci">Dicuci</option>
                            <option value="Setrika">Setrika</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Diambil">Diambil</option>
                        </select>
                    </div>
                    
                    <!-- INPUT KETERANGAN (OPSIONAL) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label>
                        <textarea id="keterangan" rows="3" placeholder="Contoh: Dicuci dengan deterjen khusus, disetrika dengan suhu sedang..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"></textarea>
                    </div>
                </div>
                
                <!-- TOMBOL AKSI MODAL -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="btn-cancel-status2" 
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" 
                        class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        //---- VARIABEL GLOBAL ----
        let statusOrders = []; //---- DATA STATUS ORDERAN ----
        let selectedOrderId = null; //---- ORDER YANG SEDANG DIPILIH ----

        // ========== FUNGSI VALIDASI ALUR STATUS (ORDER HARUS BERURUTAN) ==========
        function validateStatusFlow(currentStatus, newStatus) {
            const statusFlow = ['Diterima', 'Dicuci', 'Setrika', 'Selesai', 'Diambil'];
            const currentIndex = statusFlow.indexOf(currentStatus);
            const newIndex = statusFlow.indexOf(newStatus);
            
            //---- CEK APAKAH STATUS VALID ----
            if (currentIndex === -1 || newIndex === -1) return false;
            
            //---- VALIDASI: HANYA BOLEH MAJU 1 STEP ATAU TETAP ----
            const isValid = newIndex >= currentIndex && newIndex <= currentIndex + 1;
            
            if (!isValid) {
                const allowedStatus = currentIndex < statusFlow.length - 1 ? statusFlow[currentIndex + 1] : 'Tidak ada';
                alert(`Tidak bisa mengubah status!\nAlur harus berurutan: Diterima → Dicuci → Setrika → Selesai → Diambil\nStatus selanjutnya yang diperbolehkan: ${allowedStatus}`);
            }
            
            return isValid;
        }

        // ========== FUNGSI MEMUAT DATA STATUS ORDER DARI API ==========
        async function loadStatusOrders() {
            try {
                //---- SIMULASI API CALL (SAMA SEPERTI DI HALAMAN ORDERAN) ----
                const response = await fetch('/api/status-orders');
                const data = await response.json();
                statusOrders = data;
                renderStatusTable();
            } catch (error) {
                console.error('Error loading status orders:', error);
                //---- DATA CONTOH UNTUK DEMO ----
                statusOrders = [
                    {
                        id_order: 1,
                        no_order: 'ORD001',
                        nama_pelanggan: 'Budi Santoso',
                        tanggal_masuk: '2024-01-20',
                        tanggal_selesai: '2024-01-23',
                        berat: '2.5',
                        jenis_laundry: 'Express',
                        total_harga: '35000',
                        status_terakhir: 'Diterima',
                        update_terakhir: '2024-01-27 18:26:00',
                        catatan: 'Cuci khusus'
                    },
                    {
                        id_order: 2,
                        no_order: 'ORD002', 
                        nama_pelanggan: 'Siti Aminah',
                        tanggal_masuk: '2024-01-21',
                        tanggal_selesai: '2024-01-25',
                        berat: '5.0',
                        jenis_laundry: 'Reguler',
                        total_harga: '60000',
                        status_terakhir: 'Dicuci',
                        update_terakhir: '2024-01-27 18:27:00',
                        catatan: 'Setrika saja'
                    },
                    {
                        id_order: 3,
                        no_order: 'ORD003',
                        nama_pelanggan: 'Ryo Pratama',
                        tanggal_masuk: '2024-01-22',
                        tanggal_selesai: '2024-01-23',
                        berat: '3.0',
                        jenis_laundry: 'Kilat',
                        total_harga: '45000',
                        status_terakhir: 'Setrika',
                        update_terakhir: '2024-01-27 18:28:00',
                        catatan: 'Tanpa pewangi'
                    },
                    {
                        id_order: 4,
                        no_order: 'ORD004',
                        nama_pelanggan: 'Ari Wijaya',
                        tanggal_masuk: '2024-01-23',
                        tanggal_selesai: '2024-01-26',
                        berat: '4.0',
                        jenis_laundry: 'Express',
                        total_harga: '55000',
                        status_terakhir: 'Selesai',
                        update_terakhir: '2024-01-27 18:29:00',
                        catatan: '-'
                    },
                    {
                        id_order: 5,
                        no_order: 'ORD005',
                        nama_pelanggan: 'Dewi Lestari',
                        tanggal_masuk: '2024-01-24',
                        tanggal_selesai: '2024-01-27',
                        berat: '3.5',
                        jenis_laundry: 'Reguler',
                        total_harga: '42000',
                        status_terakhir: 'Diambil',
                        update_terakhir: '2024-01-27 18:30:00',
                        catatan: 'Pakai pelicin'
                    }
                ];
                renderStatusTable();
            }
        }

        // ========== FUNGSI RENDER TABEL STATUS ORDERAN ==========
        function renderStatusTable() {
            const tableBody = document.getElementById('status-order-table');
            const searchTerm = document.getElementById('search').value.toLowerCase();
            const filterStatus = document.getElementById('filter-status').value;

            //---- FILTER DATA BERDASARKAN PENCARIAN DAN FILTER STATUS ----
            const filteredData = statusOrders.filter(order => {
                const matchesSearch = order.no_order.toLowerCase().includes(searchTerm) || 
                                    order.nama_pelanggan.toLowerCase().includes(searchTerm);
                const matchesStatus = !filterStatus || order.status_terakhir === filterStatus;
                return matchesSearch && matchesStatus;
            });

            //---- JIKA TIDAK ADA DATA YANG COCOK ----
            if (filteredData.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-search text-3xl mb-2"></i>
                            <p>Tidak ada data orderan yang ditemukan</p>
                            <p class="text-sm mt-1">Coba gunakan kata kunci lain atau pilih filter berbeda</p>
                        </td>
                    </tr>
                `;
                return;
            }

            //---- RENDER SETIAP BARIS DATA KE TABEL ----
            tableBody.innerHTML = filteredData.map((order, index) => `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${index + 1}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-yellow-100 rounded flex items-center justify-center mr-2">
                                <i class="fas fa-receipt text-yellow-600 text-sm"></i>
                            </div>
                            ${order.no_order}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="font-medium">${order.nama_pelanggan}</div>
                        <div class="text-gray-500 text-xs">${order.catatan || '-'}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${formatDate(order.tanggal_masuk)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <span class="px-2 py-1 bg-gray-100 rounded text-xs">${order.berat} kg</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${order.jenis_laundry}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp ${parseInt(order.total_harga).toLocaleString('id-ID')}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <!-- BADGE STATUS -->
                        <span class="status-badge status-${order.status_terakhir.toLowerCase()}">
                            ${order.status_terakhir}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${formatDateTime(order.update_terakhir)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <!-- TOMBOL UPDATE STATUS -->
                        <button onclick="showUpdateModal(${order.id_order})" 
                                class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded transition">
                            <i class="fas fa-edit mr-1"></i>Update
                        </button>
                        <!-- TOMBOL LIHAT RIWAYAT -->
                        <button onclick="showRiwayat(${order.id_order})" 
                                class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded transition">
                            <i class="fas fa-history mr-1"></i>Riwayat
                        </button>
                    </td>
                </tr>
            `).join('');

            //---- UPDATE INFORMASI PAGINATION ----
            updatePaginationInfo(filteredData.length);
        }

        // ========== FUNGSI HELPER UNTUK FORMAT TANGGAL ==========
        function formatDate(dateString) {
            try {
                const options = { day: 'numeric', month: 'short', year: 'numeric' };
                return new Date(dateString).toLocaleDateString('id-ID', options);
            } catch (e) {
                return dateString;
            }
        }

        function formatDateTime(dateTimeString) {
            try {
                const date = new Date(dateTimeString);
                const dateStr = formatDate(dateTimeString);
                const timeStr = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                return `${dateStr}, ${timeStr}`;
            } catch (e) {
                return dateTimeString;
            }
        }

        // ========== FUNGSI UPDATE INFORMASI PAGINATION ==========
        function updatePaginationInfo(totalRows) {
            document.getElementById('start-row').textContent = '1';
            document.getElementById('end-row').textContent = Math.min(10, totalRows);
            document.getElementById('total-rows').textContent = totalRows;
        }

        // ========== FUNGSI MEMBUKA MODAL UPDATE STATUS ==========
        function showUpdateModal(orderId) {
            selectedOrderId = orderId;
            const order = statusOrders.find(o => o.id_order === orderId);
            if (order) {
                document.getElementById('order_id').value = orderId;
                document.getElementById('modal-order-code').textContent = order.no_order;
                document.getElementById('modal-customer').textContent = order.nama_pelanggan;
                document.getElementById('modal-berat').textContent = `${order.berat} kg`;
                document.getElementById('modal-current-status').textContent = order.status_terakhir;
                document.getElementById('status').value = order.status_terakhir;
                document.getElementById('keterangan').value = '';
                
                //---- TAMPILKAN MODAL ----
                document.getElementById('statusModal').classList.remove('hidden');
                document.getElementById('statusModal').classList.add('flex');
            }
        }

        // ========== FUNGSI TAMPILKAN RIWAYAT STATUS ORDER ==========
        async function showRiwayat(orderId) {
            selectedOrderId = orderId;
            try {
                //---- AMBIL DATA RIWAYAT DARI API ----
                const response = await fetch(`/api/status-orders/${orderId}/riwayat`);
                const riwayat = await response.json();
                
                //---- CARI DATA ORDER BERDASARKAN ID ----
                const order = statusOrders.find(o => o.id_order === orderId);
                
                //---- UPDATE INFO ORDER YANG DIPILIH ----
                document.getElementById('selected-order-info').innerHTML = `
                    <strong>${order.no_order}</strong> - ${order.nama_pelanggan} • ${order.berat} kg • ${order.jenis_laundry} • Rp ${parseInt(order.total_harga).toLocaleString('id-ID')}
                `;
                
                const riwayatContainer = document.getElementById('riwayat-status');
                
                //---- CEK JIKA TIDAK ADA RIWAYAT ----
                if (riwayat.length === 0) {
                    riwayatContainer.innerHTML = `
                        <div class="text-center py-8">
                            <i class="fas fa-history text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500">Belum ada riwayat status untuk order ini</p>
                        </div>
                    `;
                    return;
                }
                
                //---- URUTKAN RIWAYAT DARI YANG TERBARU KE TERLAMA ----
                const sortedRiwayat = [...riwayat].sort((a, b) => 
                    new Date(b.waktu_update) - new Date(a.waktu_update)
                );
                
                let html = '<div class="space-y-3">';
                
                //---- LOOP UNTUK SETIAP ITEM RIWAYAT ----
                sortedRiwayat.forEach((item, index) => {
                    const statusClass = `status-${item.status.toLowerCase()}`;
                    
                    html += `
                        <div class="border-l-4 border-yellow-500 pl-4 py-2">
                            <div class="flex justify-between items-start">
                                <div>
                                    <!-- BADGE STATUS -->
                                    <span class="status-badge ${statusClass}">${item.status}</span>
                                    <p class="text-gray-700 mt-1 text-sm">${item.keterangan || 'Tidak ada keterangan'}</p>
                                </div>
                                <span class="text-sm text-gray-500 whitespace-nowrap ml-4">
                                    ${formatDateTime(item.waktu_update)}
                                </span>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                riwayatContainer.innerHTML = html;
                
            } catch (error) {
                console.error('Error loading riwayat:', error);
                //---- DATA CONTOH RIWAYAT UNTUK DEMO ----
                const order = statusOrders.find(o => o.id_order === orderId);
                document.getElementById('selected-order-info').innerHTML = `
                    <strong>${order.no_order}</strong> - ${order.nama_pelanggan} • ${order.berat} kg • ${order.jenis_laundry}
                `;
                
                const riwayatContainer = document.getElementById('riwayat-status');
                riwayatContainer.innerHTML = `
                    <div class="space-y-3">
                        <div class="border-l-4 border-yellow-500 pl-4 py-2">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="status-badge status-${order.status_terakhir.toLowerCase()}">${order.status_terakhir}</span>
                                    <p class="text-gray-700 mt-1 text-sm">Status terkini</p>
                                </div>
                                <span class="text-sm text-gray-500 whitespace-nowrap ml-4">
                                    ${formatDateTime(order.update_terakhir)}
                                </span>
                            </div>
                        </div>
                        <div class="border-l-4 border-gray-300 pl-4 py-2">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="status-badge status-diterima">Diterima</span>
                                    <p class="text-gray-700 mt-1 text-sm">Order diterima di counter</p>
                                </div>
                                <span class="text-sm text-gray-500 whitespace-nowrap ml-4">
                                    ${formatDate(order.tanggal_masuk)}, 10:00
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        // ========== FUNGSI TUTUP MODAL ==========
        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
            document.getElementById('statusModal').classList.remove('flex');
        }

        // ========== FUNGSI UPDATE STATUS DENGAN VALIDASI ==========
        async function updateStatus() {
            const orderId = document.getElementById('order_id').value;
            const status = document.getElementById('status').value;
            const keterangan = document.getElementById('keterangan').value;

            //---- CARI ORDER UNTUK VALIDASI ----
            const order = statusOrders.find(o => o.id_order == orderId);
            
            //---- VALIDASI ALUR STATUS ----
            if (!validateStatusFlow(order.status_terakhir, status)) {
                return;
            }

            try {
                //---- KIRIM REQUEST KE API UNTUK UPDATE STATUS ----
                const response = await fetch('/api/status-orders/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        id_order: orderId,
                        status: status,
                        keterangan: keterangan
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    closeStatusModal();
                    loadStatusOrders();
                    alert(`Status berhasil diupdate menjadi: ${status}`);
                    
                    //---- REFRESH RIWAYAT JIKA SEDANG DILIHAT ----
                    if (selectedOrderId == orderId) {
                        showRiwayat(orderId);
                    }
                } else {
                    alert(result.message || 'Error updating status');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                //---- SIMULASI UPDATE UNTUK DEMO ----
                const orderIndex = statusOrders.findIndex(o => o.id_order == orderId);
                if (orderIndex !== -1) {
                    statusOrders[orderIndex].status_terakhir = status;
                    statusOrders[orderIndex].update_terakhir = new Date().toISOString();
                    
                    closeStatusModal();
                    loadStatusOrders();
                    alert(`Status berhasil diupdate menjadi: ${status} (Demo)`);
                    
                    if (selectedOrderId == orderId) {
                        showRiwayat(orderId);
                    }
                }
            }
        }

        // ========== SETUP EVENT LISTENER SAAT DOKUMEN SIAP ==========
        document.addEventListener('DOMContentLoaded', function() {
            //---- LOAD DATA PERTAMA KALI ----
            loadStatusOrders();

            //---- EVENT UNTUK INPUT PENCARIAN ----
            document.getElementById('search').addEventListener('input', renderStatusTable);
            
            //---- EVENT UNTUK FILTER STATUS ----
            document.getElementById('filter-status').addEventListener('change', renderStatusTable);
            
            //---- EVENT UNTUK TOMBOL REFRESH ----
            document.getElementById('btn-refresh').addEventListener('click', loadStatusOrders);

            //---- EVENT UNTUK TOMBOL BATAL MODAL ----
            document.getElementById('btn-cancel-status').addEventListener('click', closeStatusModal);
            document.getElementById('btn-cancel-status2').addEventListener('click', closeStatusModal);
            
            //---- EVENT UNTUK SUBMIT FORM UPDATE STATUS ----
            document.getElementById('form-status').addEventListener('submit', async function(e) {
                e.preventDefault();
                await updateStatus();
            });

            //---- EVENT UNTUK TUTUP MODAL DENGAN TOMBOL ESC ----
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeStatusModal();
                }
            });
        });
    </script>
</body>
</html>