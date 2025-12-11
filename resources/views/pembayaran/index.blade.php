<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Laundry System</title>
    
    <!-- TAILWIND CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- CSRF TOKEN (PENTING!) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        /*---- STYLE SIDEBAR GRADIENT ----*/
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510 100%);
        }
        
        /*---- STYLE BADGE STATUS PEMBAYARAN ----*/
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-belum { background-color: #fee2e2; color: #991b1b; }
        .badge-sebagian { background-color: #fef3c7; color: #92400e; }
        .badge-lunas { background-color: #dcfce7; color: #166534; }
        
        /*---- ANIMASI TOAST NOTIFIKASI ----*/
        .toast-notification {
            animation: slideIn 0.3s ease-out;
            z-index: 9999;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- SIDEBAR (SAMA DENGAN ORDERAN) -->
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

                <!-- NAVIGASI MENU SIDEBAR -->
                <nav class="space-y-1">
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
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-tasks w-5"></i>
                        <span>Status Orderan</span>
                    </a>
                    <a href="/pembayaran" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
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

        <!-- KONTEN UTAMA -->
        <div class="flex-1">
            <!-- HEADER HALAMAN -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Pembayaran Laundry</h1>
                    <p class="text-gray-600">Kelola pembayaran orderan laundry</p>
                </div>
            </div>

            <!-- KONTEN PEMBAYARAN -->
            <div class="p-6">
                <!-- INPUT PENCARIAN -->
                <div class="mb-6">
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

                <!-- TABEL PEMBAYARAN -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibayar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="payment-table">
                                <!-- DATA AKAN DISI OLEH JAVASCRIPT -->
                                <tr id="loading">
                                    <td colspan="7" class="px-6 py-8 text-center">
                                        <div class="flex justify-center items-center">
                                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                                            <span class="ml-2 text-gray-600">Memuat data...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PEMBAYARAN -->
    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Bayar Order</h3>
                <button id="closePaymentModal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="paymentForm">
                <input type="hidden" id="payment_order_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">No Order</label>
                    <input type="text" id="payment_no_order" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pelanggan</label>
                    <input type="text" id="payment_pelanggan" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Order</label>
                    <input type="text" id="payment_total" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sudah Dibayar</label>
                    <input type="text" id="payment_dibayar" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sisa Bayar</label>
                    <input type="text" id="payment_sisa" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar *</label>
                    <input type="number" id="payment_jumlah" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="1">
                    <p class="text-xs text-gray-500 mt-1" id="payment_max_info"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran *</label>
                    <select id="payment_metode" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="cash">Cash</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                        <option value="e-wallet">E-Wallet</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar *</label>
                    <input type="date" id="payment_tanggal" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ date('Y-m-d') }}">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label>
                    <textarea id="payment_keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Keterangan pembayaran..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" id="cancelPayment" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" id="submitPayment" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div id="toast" class="hidden fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg text-white"></div>

    <!-- JAVASCRIPT -->
    <script>
        //---- SETUP CSRF TOKEN UNTUK SEMUA REQUEST AJAX ----
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        //---- FUNGSI UTAMA SAAT DOKUMEN SIAP ----
        $(document).ready(function() {
            loadPaymentData(); //---- LOAD DATA PEMBAYARAN PERTAMA KALI ----
            setupEventListeners(); //---- SETUP SEMUA EVENT LISTENER ----
        });

        //---- FUNGSI LOAD DATA PEMBAYARAN DARI API ----
        function loadPaymentData() {
            $.ajax({
                url: '/api/pembayaran-data', //---- ENDPOINT UNTUK MENGAMBIL DATA PEMBAYARAN ----
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        renderPaymentTable(response.data);
                    } else {
                        showToast('error', response.message || 'Gagal memuat data');
                    }
                },
                error: function(xhr) {
                    console.error('Error loading payment data:', xhr);
                    showToast('error', 'Terjadi kesalahan saat memuat data');
                }
            });
        }

        //---- FUNGSI RENDER DATA KE TABEL HTML ----
        function renderPaymentTable(data) {
            const tbody = $('#payment-table');
            tbody.empty();
            
            if (data.length === 0) {
                tbody.append(`
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                            <p>Tidak ada data pembayaran</p>
                        </td>
                    </tr>
                `);
                return;
            }
            
            data.forEach(function(order) {
                const statusClass = order.status_pembayaran === 'lunas' ? 'badge-lunas' : 
                                   order.status_pembayaran === 'sebagian' ? 'badge-sebagian' : 'badge-belum';
                
                const statusText = order.status_pembayaran === 'lunas' ? 'LUNAS' : 
                                  order.status_pembayaran === 'sebagian' ? 'SEBAGIAN' : 'BELUM LUNAS';
                
                const row = `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            ${order.no_order}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            ${order.pelanggan_nama}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            Rp ${formatNumber(order.total_harga)}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            Rp ${formatNumber(order.total_dibayar)}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium ${order.sisa_bayar > 0 ? 'text-red-600' : 'text-green-600'}">
                            Rp ${formatNumber(order.sisa_bayar)}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="badge ${statusClass}">${statusText}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <button class="btn-bayar px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 ${order.sisa_bayar <= 0 ? 'opacity-50 cursor-not-allowed' : ''}" 
                                    data-id="${order.id}"
                                    data-order="${order.no_order}"
                                    data-pelanggan="${order.pelanggan_nama}"
                                    data-total="${order.total_harga}"
                                    data-dibayar="${order.total_dibayar}"
                                    data-sisa="${order.sisa_bayar}"
                                    ${order.sisa_bayar <= 0 ? 'disabled' : ''}>
                                ${order.sisa_bayar <= 0 ? 'LUNAS' : 'Bayar'}
                            </button>
                        </td>
                    </tr>
                `;
                
                tbody.append(row);
            });
            
            //---- SETUP EVENT UNTUK TOMBOL BAYAR ----
            $('.btn-bayar:not([disabled])').click(function() {
                openPaymentModal($(this).data());
            });
        }

        //---- FUNGSI BUKA MODAL PEMBAYARAN ----
        function openPaymentModal(data) {
            $('#payment_order_id').val(data.id);
            $('#payment_no_order').val(data.order);
            $('#payment_pelanggan').val(data.pelanggan);
            $('#payment_total').val('Rp ' + formatNumber(data.total));
            $('#payment_dibayar').val('Rp ' + formatNumber(data.dibayar));
            $('#payment_sisa').val('Rp ' + formatNumber(data.sisa));
            $('#payment_jumlah').val('').attr('max', data.sisa);
            $('#payment_max_info').text('Maksimum: Rp ' + formatNumber(data.sisa));
            $('#payment_metode').val('cash');
            $('#payment_tanggal').val(new Date().toISOString().split('T')[0]);
            $('#payment_keterangan').val('');
            
            $('#paymentModal').removeClass('hidden').addClass('flex');
        }

        //---- FUNGSI SETUP SEMUA EVENT LISTENER ----
        function setupEventListeners() {
            //---- EVENT PENCARIAN DATA ----
            $('#search').on('keyup', function() {
                const search = $(this).val().toLowerCase();
                $('#payment-table tr').each(function() {
                    const text = $(this).text().toLowerCase();
                    $(this).toggle(text.includes(search));
                });
            });
            
            //---- EVENT TOMBOL TUTUP MODAL ----
            $('#closePaymentModal, #cancelPayment').click(function() {
                $('#paymentModal').removeClass('flex').addClass('hidden');
            });
            
            //---- EVENT SUBMIT FORM PEMBAYARAN ----
            $('#paymentForm').submit(function(e) {
                e.preventDefault();
                
                const formData = {
                    order_id: $('#payment_order_id').val(),
                    jumlah_bayar: $('#payment_jumlah').val(),
                    metode_pembayaran: $('#payment_metode').val(),
                    tanggal_bayar: $('#payment_tanggal').val(),
                    keterangan: $('#payment_keterangan').val()
                };
                
                //---- VALIDASI INPUT ----
                if (formData.jumlah_bayar <= 0) {
                    showToast('error', 'Jumlah bayar harus lebih dari 0');
                    return;
                }
                
                const sisa = parseFloat($('#payment_sisa').val().replace(/[^0-9]/g, ''));
                if (formData.jumlah_bayar > sisa) {
                    showToast('error', 'Jumlah bayar melebihi sisa pembayaran');
                    return;
                }
                
                //---- SUBMIT DATA KE API ----
                $('#submitPayment').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...');
                
                $.ajax({
                    url: '/api/pembayaran/process', //---- ENDPOINT PROSES PEMBAYARAN ----
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        $('#submitPayment').prop('disabled', false).text('Simpan Pembayaran');
                        
                        if (response.success) {
                            showToast('success', response.message);
                            $('#paymentModal').removeClass('flex').addClass('hidden');
                            loadPaymentData(); //---- RELOAD DATA SETELAH BERHASIL ----
                        } else {
                            showToast('error', response.message || 'Gagal menyimpan pembayaran');
                        }
                    },
                    error: function(xhr) {
                        $('#submitPayment').prop('disabled', false).text('Simpan Pembayaran');
                        
                        let errorMsg = 'Terjadi kesalahan saat menyimpan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        
                        showToast('error', errorMsg);
                    }
                });
            });
        }

        //---- FUNGSI FORMAT ANGKA MENJADI FORMAT INDONESIA ----
        function formatNumber(num) {
            return parseFloat(num).toLocaleString('id-ID');
        }

        //---- FUNGSI MENAMPILKAN NOTIFIKASI TOAST ----
        function showToast(type, message) {
            const toast = $('#toast');
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            toast.removeClass().addClass(`${bgColor} fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg text-white flex items-center space-x-2`);
            toast.html(`<i class="fas ${icon}"></i><span>${message}</span>`);
            toast.fadeIn(300);
            
            setTimeout(() => {
                toast.fadeOut(300);
            }, 3000);
        }
    </script>
</body>
</html>