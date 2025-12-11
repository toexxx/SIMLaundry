{{-- resources/views/status-orderan/index.blade.php --}}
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
        .status-diterima { background-color: #dbeafe; color: #1e40af; }
        .status-dicuci { background-color: #fef3c7; color: #d97706; }
        .status-setrika { background-color: #fed7aa; color: #ea580c; }
        .status-selesai { background-color: #dcfce7; color: #166534; }
        .status-diambil { background-color: #f3e8ff; color: #7e22ce; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- SIDEBAR NAVIGASI -->
        <div class="sidebar w-64 min-h-screen text-white flex flex-col">
            <div class="p-6 flex-1">
                <!-- LOGO DAN JUDUL APLIKASI -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-tshirt text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Laundry System</h1>
                        <p class="text-xs text-yellow-100">Admin Panel</p>
                    </div>
                </div>

                <!-- MENU NAVIGASI SIDEBAR -->
                <nav class="space-y-2">
                    <a href="/dashboard" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/pelanggan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-users w-5"></i>
                        <span>Pelanggan</span>
                    </a>
                    <a href="/orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-list w-5"></i>
                        <span>Orderan</span>
                    </a>
                    <!-- MENU AKTIF (STATUS ORDERAN) -->
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
                        <i class="fas fa-tasks w-5"></i>
                        <span>Status Orderan</span>
                    </a>
                    <a href="/pembayaran" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="/laporan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-file-alt w-5"></i>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>
            
            <!-- BAGIAN LOGOUT DAN INFO USER -->
            <div class="p-4 border-t border-yellow-500 bg-yellow-800">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-yellow-200 text-xs">Administrator</p>
                    </div>
                </div>
                <!-- FORM LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center space-x-2 p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- KONTEN UTAMA HALAMAN -->
        <div class="flex-1">
            <!-- HEADER HALAMAN -->
            <header class="bg-white border-b shadow-sm">
                <div class="px-6 py-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Status Orderan</h1>
                            <p class="text-gray-600 mt-1">Pantau dan kelola status laundry pelanggan</p>
                        </div>
                        <!-- TANGGAL SEKARANG -->
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            {{ \Carbon\Carbon::now()->format('d F Y') }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- KONTEN UTAMA -->
            <main class="p-6">
                <!-- KARTU STATISTIK STATUS ORDERAN -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                    @php
                        $statuses = ['diterima', 'dicuci', 'setrika', 'selesai', 'diambil'];
                        $colors = ['blue', 'yellow', 'orange', 'green', 'purple'];
                        $icons = ['inbox', 'tint', 'fire', 'check-circle', 'tshirt'];
                    @endphp
                    
                    @foreach($statuses as $index => $status)
                    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-{{ $colors[$index] }}-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">{{ ucfirst($status) }}</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $stats[$status] ?? 0 }}</p>
                            </div>
                            <div class="w-10 h-10 bg-{{ $colors[$index] }}-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-{{ $icons[$index] }} text-{{ $colors[$index] }}-500"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- TABEL UTAMA DAFTAR ORDERAN -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <!-- HEADER TABEL DENGAN FILTER -->
                    <div class="px-6 py-4 border-b">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-800">Daftar Orderan</h2>
                            <div class="flex space-x-3">
                                <!-- FILTER BERDASARKAN STATUS -->
                                <select id="filterStatus" class="px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                    <option value="">Semua Status</option>
                                    <option value="diterima">Diterima</option>
                                    <option value="dicuci">Dicuci</option>
                                    <option value="setrika">Setrika</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="diambil">Diambil</option>
                                </select>
                                <!-- TOMBOL RESET FILTER -->
                                <button onclick="resetFilter()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm">
                                    <i class="fas fa-redo mr-2"></i>Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ISI TABEL ORDERAN -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($orders as $order)
                                @php
                                    $status = strtolower($order->status ?? $order->current_status->status ?? 'diterima');
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">
                                            ORD{{ str_pad($order->id ?? $order->id_order, 3, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $order->berat ?? 0 }} kg • {{ $order->layanan ?? 'Reguler' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">
                                            {{ $order->nama_pelanggan ?? $order->customer_name ?? 'N/A' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $order->no_telp ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($order->tanggal_order ?? $order->created_at)->format('d/m/Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($order->tanggal_order ?? $order->created_at)->format('H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- BADGE STATUS ORDERAN -->
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full status-{{ $status }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- TOMBOL AKSI -->
                                        <div class="flex space-x-2">
                                            <button onclick="openModal(
                                                '{{ $order->id ?? $order->id_order }}', 
                                                '{{ $order->nama_pelanggan ?? $order->customer_name }}', 
                                                '{{ $status }}'
                                            )" class="px-3 py-1 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded text-sm transition">
                                                <i class="fas fa-edit mr-1"></i>Update
                                            </button>
                                            <!-- TOMBOL LIHAT RIWAYAT -->
                                            <button onclick="showHistory({{ $order->id ?? $order->id_order }})" 
                                                    class="px-3 py-1 bg-green-50 text-green-600 hover:bg-green-100 rounded text-sm transition">
                                                <i class="fas fa-history mr-1"></i>Riwayat
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <!-- PESAN KOSONG JIKA TIDAK ADA ORDERAN -->
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center text-gray-400">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p class="text-lg">Belum ada orderan</p>
                                            <p class="text-sm mt-1">Orderan yang dibuat akan muncul di sini</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION FOOTER -->
                    @if(isset($orders) && method_exists($orders, 'links'))
                    <div class="px-6 py-4 border-t bg-gray-50">
                        {{ $orders->links() }}
                    </div>
                    @endif
                </div>

                <!-- PANEL RIWAYAT STATUS -->
                <div class="mt-6 bg-white rounded-xl shadow-sm">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <i class="fas fa-history mr-2"></i>Riwayat Status
                        </h3>
                    </div>
                    <div class="p-6">
                        <!-- CONTAINER UNTUK MENAMPILKAN RIWAYAT -->
                        <div id="statusHistory" class="min-h-[200px]">
                            <div class="text-center py-10 text-gray-400">
                                <i class="fas fa-mouse-pointer text-3xl mb-3"></i>
                                <p>Pilih "Riwayat" pada order untuk melihat detail</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- MODAL UPDATE STATUS -->
    <div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
            <div class="px-6 py-4 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Update Status Order</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <!-- INFO ORDER YANG DIPILIH -->
                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                    <div class="space-y-2 text-sm">
                        <div class="flex">
                            <span class="w-24 text-gray-600">ID Order:</span>
                            <span id="modalOrderId" class="font-medium">-</span>
                        </div>
                        <div class="flex">
                            <span class="w-24 text-gray-600">Pelanggan:</span>
                            <span id="modalCustomer" class="font-medium">-</span>
                        </div>
                        <div class="flex">
                            <span class="w-24 text-gray-600">Status Saat Ini:</span>
                            <span id="modalCurrentStatus" class="font-medium">-</span>
                        </div>
                    </div>
                </div>

                <!-- FORM UPDATE STATUS -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                        <select id="newStatus" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            <option value="diterima">Diterima</option>
                            <option value="dicuci">Dicuci</option>
                            <option value="setrika">Setrika</option>
                            <option value="selesai">Selesai</option>
                            <option value="diambil">Diambil</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                        <textarea id="keterangan" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" 
                                  placeholder="Tambahkan catatan (opsional)"></textarea>
                    </div>
                </div>

                <!-- TOMBOL AKSI MODAL -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button onclick="closeModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button onclick="updateStatus()" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition font-medium">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        //---- VARIABEL GLOBAL ----
        const API_BASE = '/api/status-orderan';
        let selectedOrderId = null; //---- MENYIMPAN ID ORDER YANG DIPILIH ----

        //---- FUNGSI UNTUK MEMBUKA MODAL UPDATE STATUS ----
        function openModal(orderId, customer, currentStatus) {
            selectedOrderId = orderId;
            document.getElementById('modalOrderId').textContent = `ORD${String(orderId).padStart(3, '0')}`;
            document.getElementById('modalCustomer').textContent = customer;
            document.getElementById('modalCurrentStatus').textContent = currentStatus.charAt(0).toUpperCase() + currentStatus.slice(1);
            document.getElementById('newStatus').value = currentStatus;
            document.getElementById('keterangan').value = '';
            document.getElementById('statusModal').classList.remove('hidden');
        }

        //---- FUNGSI UNTUK MENUTUP MODAL ----
        function closeModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        // ========== FUNGSI UPDATE STATUS KE API ==========
        async function updateStatus() {
            //---- VALIDASI APAKAH ADA ORDER YANG DIPILIH ----
            if (!selectedOrderId) {
                alert('Order ID tidak ditemukan!');
                return;
            }

            const newStatus = document.getElementById('newStatus').value;
            const keterangan = document.getElementById('keterangan').value;
            
            console.log('🔄 Mengupdate status order:', selectedOrderId);
            console.log('📝 Status baru:', newStatus);
            console.log('🔗 URL:', `/api/orderan/${selectedOrderId}/status`);
            
            //---- VALIDASI STATUS BARU HARUS BERBEDA DARI STATUS SAAT INI ----
            const currentStatus = document.getElementById('modalCurrentStatus').textContent.toLowerCase();
            if (newStatus === currentStatus) {
                alert('❌ Status baru harus berbeda dengan status saat ini!');
                return;
            }

            try {
                //---- AMBIL CSRF TOKEN DARI META TAG ----
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                //---- KIRIM REQUEST KE API UNTUK UPDATE STATUS ----
                const response = await fetch(`/api/orderan/${selectedOrderId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        status: newStatus,
                        keterangan: keterangan || `Status diperbarui ke ${newStatus}`
                    })
                });
                
                console.log('📨 Response status:', response.status);
                
                //---- CEK JIKA RESPONSE ERROR ----
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('❌ Server error:', errorText);
                    throw new Error(`Server error: ${response.status} - ${errorText.substring(0, 100)}`);
                }
                
                //---- PARSE RESPONSE JSON ----
                const result = await response.json();
                console.log('✅ Response data:', result);
                
                //---- TAMPILKAN PESAN BERDASARKAN RESPONSE ----
                if (result.success) {
                    alert('✅ Status berhasil diperbarui!');
                    closeModal();
                    //---- RELOAD HALAMAN SETELAH 1 DETIK ----
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    alert('❌ ' + (result.message || 'Gagal memperbarui status'));
                }
                
            } catch (error) {
                console.error('💥 Error:', error);
                alert('⚠️ Error: ' + error.message);
            }
        }

        // ========== FUNGSI UNTUK MENAMPILKAN RIWAYAT STATUS ==========
        async function showHistory(orderId) {
            console.log('Mengambil riwayat untuk order ID:', orderId);
            
            const historyContainer = document.getElementById('statusHistory');
            
            //---- TAMPILKAN LOADING SAAT MEMUAT DATA ----
            historyContainer.innerHTML = `
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 border-4 border-yellow-200 border-t-yellow-500 rounded-full animate-spin mb-4"></div>
                    <p class="text-gray-600">Memuat riwayat order...</p>
                </div>
            `;
            
            try {
                //---- AMBIL DATA RIWAYAT DARI API ----
                const response = await fetch(`/api/orderan/${orderId}/history`);
                
                console.log('Response status:', response.status);
                
                //---- VALIDASI RESPONSE ----
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                //---- PARSE DATA JSON ----
                const result = await response.json();
                console.log('Data riwayat:', result);
                
                //---- CEK JIKA ADA DATA RIWAYAT ----
                if (result.success && result.data && result.data.length > 0) {
                    let html = `
                        <div class="mb-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-blue-800 text-lg">
                                    <i class="fas fa-history mr-2"></i>
                                    Riwayat Order #ORD${String(orderId).padStart(3, '0')}
                                </h4>
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                    ${result.data.length} perubahan
                                </span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                <div class="flex items-center">
                                    <i class="fas fa-user text-blue-500 mr-2 w-4"></i>
                                    <span class="text-gray-600 mr-2">Pelanggan:</span>
                                    <span class="font-medium">${result.order_info?.pelanggan || 'Tidak diketahui'}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-money-bill-wave text-green-500 mr-2 w-4"></i>
                                    <span class="text-gray-600 mr-2">Total:</span>
                                    <span class="font-medium">Rp ${(result.order_info?.total_harga || 0).toLocaleString('id-ID')}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-weight text-purple-500 mr-2 w-4"></i>
                                    <span class="text-gray-600 mr-2">Berat:</span>
                                    <span class="font-medium">${result.order_info?.berat || 0} kg</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-tshirt text-orange-500 mr-2 w-4"></i>
                                    <span class="text-gray-600 mr-2">Jenis:</span>
                                    <span class="font-medium">${result.order_info?.jenis_laundry || 'Reguler'}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="relative">
                            <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-blue-200"></div>
                            
                            <div class="space-y-6 ml-10">
                    `;
                    
                    //---- URUTKAN RIWAYAT DARI YANG TERBARU ----
                    const sortedHistory = [...result.data].reverse();
                    
                    //---- LOOP UNTUK SETIAP ITEM RIWAYAT ----
                    sortedHistory.forEach((item, index) => {
                        const statusClass = `status-${item.status.toLowerCase()}`;
                        const date = new Date(item.created_at);
                        const formattedDate = date.toLocaleDateString('id-ID', {
                            weekday: 'long',
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        
                        html += `
                            <div class="relative">
                                <div class="absolute -left-16 top-4 w-10 h-10 rounded-full border-4 border-white ${statusClass.replace('status-', 'bg-')}100 flex items-center justify-center">
                                    <i class="fas fa-${getStatusIcon(item.status)} ${statusClass.replace('status-', 'text-')}500"></i>
                                </div>
                                
                                <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 ${getStatusBorderColor(item.status)}">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full ${statusClass} mr-2">
                                                ${item.status.charAt(0).toUpperCase() + item.status.slice(1)}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                <i class="far fa-clock mr-1"></i>${getTimeAgo(date)}
                                            </span>
                                        </div>
                                        <span class="text-xs text-gray-400">#${sortedHistory.length - index}</span>
                                    </div>
                                    
                                    <div class="text-sm text-gray-600 mb-2">
                                        <i class="far fa-calendar-alt mr-2 text-gray-400"></i>
                                        ${formattedDate}
                                    </div>
                                    
                                    ${item.keterangan ? `
                                        <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                            <div class="flex items-start">
                                                <i class="fas fa-sticky-note text-gray-400 mt-1 mr-2"></i>
                                                <div>
                                                    <div class="text-xs text-gray-500 mb-1">Catatan:</div>
                                                    <div class="text-gray-700">${item.keterangan}</div>
                                                </div>
                                            </div>
                                        </div>
                                    ` : ''}
                                    
                                    <div class="text-xs text-gray-400 mt-2">
                                        <i class="fas fa-user-circle mr-1"></i>
                                        ${item.updated_by || 'System'}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    html += `
                            </div>
                        </div>
                    `;
                    
                    historyContainer.innerHTML = html;
                    
                } else {
                    //---- TAMPILKAN PESAN JIKA TIDAK ADA RIWAYAT ----
                    historyContainer.innerHTML = `
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4">
                                <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Riwayat</h4>
                            <p class="text-gray-500 max-w-md mx-auto">
                                Order ini belum memiliki riwayat perubahan status. Riwayat akan muncul setelah status diupdate.
                            </p>
                        </div>
                    `;
                }
                
                //---- SCROLL OTOMATIS KE PANEL RIWAYAT ----
                setTimeout(() => {
                    historyContainer.scrollIntoView({ 
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 100);
                
            } catch (error) {
                console.error('Error loading history:', error);
                //---- TAMPILKAN ERROR MESSAGE ----
                historyContainer.innerHTML = `
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                            <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-red-600 mb-2">Gagal Memuat Data</h4>
                        <p class="text-gray-600 mb-4">${error.message}</p>
                        <button onclick="showHistory(${orderId})" 
                                class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                            <i class="fas fa-redo mr-2"></i>Coba Lagi
                        </button>
                    </div>
                `;
            }
        }

        // ========== FUNGSI HELPER UNTUK FORMAT WAKTU ==========
        function getTimeAgo(date) {
            const now = new Date();
            const diff = now - date;
            
            const minutes = Math.floor(diff / (1000 * 60));
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            
            if (minutes < 60) return `${minutes} menit lalu`;
            if (hours < 24) return `${hours} jam lalu`;
            if (days === 1) return 'Kemarin';
            if (days < 7) return `${days} hari lalu`;
            if (days < 30) return `${Math.floor(days / 7)} minggu lalu`;
            if (days < 365) return `${Math.floor(days / 30)} bulan lalu`;
            return `${Math.floor(days / 365)} tahun lalu`;
        }

        // ========== FUNGSI HELPER UNTUK MENDAPATKAN ICON BERDASARKAN STATUS ==========
        function getStatusIcon(status) {
            const icons = {
                'diterima': 'inbox',
                'dicuci': 'tint',
                'setrika': 'fire',
                'selesai': 'check-circle',
                'diambil': 'tshirt'
            };
            return icons[status.toLowerCase()] || 'circle';
        }

        // ========== FUNGSI HELPER UNTUK MENDAPATKAN WARNA BORDER BERDASARKAN STATUS ==========
        function getStatusBorderColor(status) {
            const colors = {
                'diterima': 'border-blue-500',
                'dicuci': 'border-yellow-500',
                'setrika': 'border-orange-500',
                'selesai': 'border-green-500',
                'diambil': 'border-purple-500'
            };
            return colors[status.toLowerCase()] || 'border-gray-500';
        }

        // ========== FUNGSI UNTUK RESET FILTER ==========
        function resetFilter() {
            document.getElementById('filterStatus').value = '';
            window.location.href = '/status-orderan';
        }

        // ========== EVENT LISTENER UNTUK KEYBOARD ==========
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal(); //---- TUTUP MODAL SAAT TEKAN ESC ----
        });

        // ========== EVENT LISTENER UNTUK KLIK DI LUAR MODAL ==========
        document.getElementById('statusModal').addEventListener('click', (e) => {
            if (e.target.id === 'statusModal') closeModal(); //---- TUTUP MODAL SAAT KLIK DI LUAR ----
        });
    </script>
</body>
</html>