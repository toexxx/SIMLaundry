// public/js/orderan.js
// ========== SISTEM ORDERAN LAUNDRY ==========

// CEK JQUERY LOADED
console.log('jQuery loaded?', typeof $, typeof jQuery);

if (typeof $ === 'undefined') {
    console.error('ERROR: jQuery tidak dimuat!');
    alert('ERROR: jQuery tidak dimuat. Tombol tidak akan berfungsi.');
} else {
    console.log('✓ jQuery siap digunakan');
}

// CSRF TOKEN SETUP
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

let isEditMode = false;
let currentOrderId = null;

// ===== FUNGSI BANTUAN =====

// FORMAT RUPIAH
function formatRupiah(angka) {
    if (!angka) return 'Rp 0';
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// FORMAT TANGGAL
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

// STATUS BADGE CLASS
function getStatusClass(status) {
    const classes = {
        'pending': 'bg-gray-100 text-gray-800',
        'dicuci': 'bg-yellow-100 text-yellow-800',
        'disetrika': 'bg-orange-100 text-orange-800',
        'selesai': 'bg-green-100 text-green-800',
        'diambil': 'bg-purple-100 text-purple-800'
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
}

// STATUS TEXT
function getStatusText(status) {
    const texts = {
        'pending': 'Pending',
        'dicuci': 'Dicuci',
        'disetrika': 'Disetrika',
        'selesai': 'Selesai',
        'diambil': 'Diambil'
    };
    return texts[status] || status;
}

// JENIS LAUNDRY TEXT
function getJenisText(jenis) {
    const texts = {
        'reguler': 'Reguler (3 hari)',
        'express': 'Express (2 hari)',
        'kilat': 'Kilat (1 hari)'
    };
    return texts[jenis] || jenis;
}

// JENIS LAUNDRY CLASS
function getJenisClass(jenis) {
    const classes = {
        'reguler': 'bg-blue-100 text-blue-800',
        'express': 'bg-orange-100 text-orange-800',
        'kilat': 'bg-red-100 text-red-800'
    };
    return classes[jenis] || 'bg-gray-100 text-gray-800';
}

// ===== LOAD DATA =====

// LOAD ORDER DATA
function loadOrderData() {
    console.log('🔄 Memuat data orderan...');
    
    $.ajax({
        url: '/api/orderan',
        method: 'GET',
        beforeSend: function() {
            $('#orderan-table').html(`
                <tr id="loading-row">
                    <td colspan="9" class="text-center py-8">
                        <div class="flex justify-center items-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                            <span class="ml-2 text-gray-600">Memuat data...</span>
                        </div>
                    </td>
                </tr>
            `);
        },
        success: function(response) {
            console.log('✅ Response API orderan:', response);
            
            if (response.success && response.data) {
                populateTable(response.data);
            } else {
                $('#orderan-table').html(`
                    <tr>
                        <td colspan="9" class="text-center py-4 text-gray-500">
                            ${response.message || 'Tidak ada data orderan'}
                        </td>
                    </tr>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Error load order:', error);
            
            $('#orderan-table').html(`
                <tr>
                    <td colspan="9" class="text-center py-4 text-red-500">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-exclamation-triangle text-red-400 text-2xl mb-2"></i>
                            <p class="font-medium">Gagal memuat data</p>
                            <button onclick="loadOrderData()" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                <i class="fas fa-redo mr-1"></i> Coba Lagi
                            </button>
                        </div>
                    </td>
                </tr>
            `);
        }
    });
}

// LOAD PELANGGAN DATA (UNTUK DROPDOWN)
function loadPelangganData() {
    console.log('🔄 Memuat data pelanggan untuk dropdown...');
    
    $.ajax({
        url: '/api/orderan/pelanggan-list',
        method: 'GET',
        success: function(response) {
            console.log('✅ Response API pelanggan:', response);
            
            const select = $('#id_pelanggan');
            select.empty();
            select.append('<option value="">Pilih Pelanggan</option>');
            
            if (response.success && response.data && response.data.length > 0) {
                response.data.forEach(p => {
                    select.append(`<option value="${p.id}">${p.nama} - ${p.no_telepon || 'No Telp'}</option>`);
                });
                console.log(`✓ ${response.data.length} pelanggan dimuat`);
            } else {
                select.append('<option value="" disabled>Tidak ada data pelanggan</option>');
                console.warn('⚠️ Tidak ada data pelanggan');
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Error load pelanggan:', error);
            
            const select = $('#id_pelanggan');
            select.empty();
            select.append('<option value="">Error memuat pelanggan</option>');
        }
    });
}

// ===== POPULATE TABLE =====

// ISI TABEL DENGAN DATA
function populateTable(orders) {
    console.log(`📊 Menampilkan ${orders.length} orderan`);
    
    const tbody = $('#orderan-table');
    tbody.empty();
    
    if (!orders || orders.length === 0) {
        tbody.html(`
            <tr>
                <td colspan="9" class="text-center py-8">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-inbox text-gray-300 text-4xl mb-2"></i>
                        <p class="text-gray-500 font-medium">Belum ada data orderan</p>
                        <p class="text-gray-400 text-sm">Klik "Tambah Orderan" untuk mulai</p>
                    </div>
                </td>
            </tr>
        `);
        return;
    }
    
    orders.forEach(order => {
        // DATA PELANGGAN
        const namaPelanggan = order.pelanggan?.nama || 'Tidak diketahui';
        const teleponPelanggan = order.pelanggan?.no_telepon || order.pelanggan?.telepon || '';
        
        // STATUS
        const statusClass = getStatusClass(order.status);
        const statusText = getStatusText(order.status);
        
        // JENIS LAUNDRY
        const jenisLaundry = order.jenis_laundry || order.jenis || 'reguler';
        const jenisClass = getJenisClass(jenisLaundry);
        const jenisText = getJenisText(jenisLaundry);
        
        // FORMAT HARGA
        const totalHarga = order.total_harga || 0;
        const formattedHarga = formatRupiah(totalHarga);
        
        const row = `
            <tr class="hover:bg-gray-50 border-b border-gray-100">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-gray-900">${order.no_order || 'ORD-' + order.id}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="font-medium text-gray-900">${namaPelanggan}</div>
                    <div class="text-sm text-gray-500">${teleponPelanggan}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-900">${formatDate(order.tanggal_masuk)}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-900">${formatDate(order.tanggal_selesai)}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full ${jenisClass}">
                        ${jenisText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                    <div class="font-medium">${order.berat || 0} kg</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-gray-900">${formattedHarga}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full ${statusClass}">
                        ${statusText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex space-x-2">
                        <button onclick="editOrder(${order.id})" 
                                class="text-blue-600 hover:text-blue-800 px-2 py-1 rounded hover:bg-blue-50 transition"
                                title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteOrder(${order.id})" 
                                class="text-red-600 hover:text-red-800 px-2 py-1 rounded hover:bg-red-50 transition"
                                title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        
        tbody.append(row);
    });
}

// ===== MODAL FUNCTIONS =====

// TAMPILKAN MODAL
function showModal(editMode = false, orderData = null) {
    const modal = $('#orderanModal');
    isEditMode = editMode;
    
    // LOAD PELANGGAN SETIAP KALI MODAL DIBUKA
    loadPelangganData();
    
    if (editMode && orderData) {
        console.log('✏️ Edit mode, data:', orderData);
        $('#modalTitle').text('Edit Orderan');
        currentOrderId = orderData.id;
        
        // ISI FORM DENGAN DATA
        $('#id_pelanggan').val(orderData.pelanggan_id || orderData.id_pelanggan);
        $('#no_order').val(orderData.no_order);
        $('#tanggal_masuk').val(orderData.tanggal_masuk);
        $('#tanggal_selesai').val(orderData.tanggal_selesai);
        $('#jenis').val(orderData.jenis_laundry || orderData.jenis || 'reguler');
        $('#berat').val(orderData.berat);
        $('#total_harga').val(orderData.total_harga);
        $('#status').val(orderData.status);
        $('#catatan').val(orderData.catatan || '');
    } else {
        console.log('➕ Tambah mode');
        $('#modalTitle').text('Tambah Orderan');
        currentOrderId = null;
        
        // RESET FORM
        $('#form-orderan')[0].reset();
        
        // DEFAULT TANGGAL
        const today = new Date().toISOString().split('T')[0];
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 2);
        const tomorrowStr = tomorrow.toISOString().split('T')[0];
        
        $('#tanggal_masuk').val(today);
        $('#tanggal_selesai').val(tomorrowStr);
        $('#status').val('pending');
        $('#jenis').val('reguler');
        
        // AUTO-GENERATE NO ORDER
        generateOrderNumber();
    }
    
    modal.removeClass('hidden').addClass('flex');
    $('body').addClass('overflow-hidden');
}

// SEMBUNYIKAN MODAL
function hideModal() {
    $('#orderanModal').removeClass('flex').addClass('hidden');
    $('body').removeClass('overflow-hidden');
    $('#form-orderan')[0].reset();
    isEditMode = false;
    currentOrderId = null;
}

// GENERATE NOMOR ORDER OTOMATIS
function generateOrderNumber() {
    const now = new Date();
    const year = now.getFullYear().toString().substr(-2);
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const random = Math.floor(Math.random() * 900) + 100;
    
    const orderNumber = `ORD${year}${month}${day}${random}`;
    $('#no_order').val(orderNumber);
    return orderNumber;
}

// ===== CRUD OPERATIONS =====

// EDIT ORDER
function editOrder(id) {
    console.log('📝 Edit order ID:', id);
    
    $.ajax({
        url: `/api/orderan/${id}`,
        method: 'GET',
        beforeSend: function() {
            showModal(true, { id: id });
            $('#modalTitle').html(`
                <div class="flex items-center">
                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                    Memuat data...
                </div>
            `);
        },
        success: function(response) {
            console.log('✅ Data order untuk edit:', response);
            
            if (response.success && response.data) {
                showModal(true, response.data);
            } else {
                showToast(response.message || 'Data order tidak ditemukan', 'error');
                hideModal();
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Error edit order:', error);
            showToast('Gagal memuat data order', 'error');
            hideModal();
        }
    });
}

// HAPUS ORDER
function deleteOrder(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus orderan ini?\nTindakan ini tidak dapat dibatalkan.')) {
        return;
    }
    
    console.log('🗑️ Hapus order ID:', id);
    
    $.ajax({
        url: `/api/orderan/${id}`,
        method: 'DELETE',
        beforeSend: function() {
            // TAMPILKAN LOADING DI TOMBOL
            const deleteBtn = $(`button[onclick="deleteOrder(${id})"]`);
            deleteBtn.html('<i class="fas fa-spinner fa-spin"></i>');
            deleteBtn.prop('disabled', true);
        },
        success: function(response) {
            console.log('✅ Delete response:', response);
            
            if (response.success) {
                showToast(response.message || 'Order berhasil dihapus', 'success');
                setTimeout(() => {
                    loadOrderData();
                }, 500);
            } else {
                showToast(response.message || 'Gagal menghapus order', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Error delete order:', error);
            showToast('Terjadi kesalahan saat menghapus order', 'error');
        },
        complete: function() {
            // RESET TOMBOL
            const deleteBtn = $(`button[onclick="deleteOrder(${id})"]`);
            deleteBtn.html('<i class="fas fa-trash"></i>');
            deleteBtn.prop('disabled', false);
        }
    });
}

// HANDLE FORM SUBMIT
function handleFormSubmit(e) {
    e.preventDefault();
    console.log('📤 Form submit, edit mode:', isEditMode);
    
    // VALIDASI
    if (!$('#id_pelanggan').val()) {
        showToast('Pilih pelanggan terlebih dahulu!', 'warning');
        $('#id_pelanggan').focus();
        return;
    }
    
    if (!$('#no_order').val()) {
        showToast('Nomor order harus diisi!', 'warning');
        $('#no_order').focus();
        return;
    }
    
    if (!$('#berat').val() || parseFloat($('#berat').val()) <= 0) {
        showToast('Berat harus lebih dari 0!', 'warning');
        $('#berat').focus();
        return;
    }
    
    // KUMPULKAN DATA
    const formData = {
        id_pelanggan: $('#id_pelanggan').val(),
        no_order: $('#no_order').val(),
        tanggal_masuk: $('#tanggal_masuk').val(),
        tanggal_selesai: $('#tanggal_selesai').val(),
        jenis: $('#jenis').val(),
        berat: parseFloat($('#berat').val()) || 0,
        total_harga: parseFloat($('#total_harga').val()) || 0,
        status: $('#status').val(),
        catatan: $('#catatan').val()
    };
    
    console.log('📤 Data yang dikirim:', formData);
    
    // TENTUKAN URL DAN METHOD
    const url = isEditMode ? `/api/orderan/${currentOrderId}` : '/api/orderan';
    const method = isEditMode ? 'PUT' : 'POST';
    
    // TAMPILKAN LOADING DI TOMBOL
    const saveBtn = $('#btn-save');
    const originalText = saveBtn.html();
    saveBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
    saveBtn.prop('disabled', true);
    
    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            console.log('✅ Save response:', response);
            
            if (response.success) {
                showToast(response.message || (isEditMode ? 'Order berhasil diupdate' : 'Order berhasil dibuat'), 'success');
                
                setTimeout(() => {
                    hideModal();
                    loadOrderData();
                }, 1000);
            } else {
                showToast(response.message || 'Gagal menyimpan order', 'error');
                saveBtn.html(originalText);
                saveBtn.prop('disabled', false);
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Error save order:', error);
            console.error('Response:', xhr.responseText);
            
            let errorMessage = 'Terjadi kesalahan saat menyimpan';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.status === 422) {
                errorMessage = 'Validasi gagal. Periksa data yang diinput.';
            }
            
            showToast(errorMessage, 'error');
            saveBtn.html(originalText);
            saveBtn.prop('disabled', false);
        }
    });
}

// ===== SEARCH FUNCTION =====

// SETUP SEARCH
function setupSearch() {
    $('#search').on('input', function() {
        const search = $(this).val().toLowerCase().trim();
        
        $.ajax({
            url: '/api/orderan',
            method: 'GET',
            success: function(response) {
                if (!search || !response.success || !response.data) {
                    populateTable(response.data || []);
                    return;
                }
                
                const filtered = response.data.filter(order => {
                    const noOrder = (order.no_order || '').toLowerCase();
                    const namaPelanggan = (order.pelanggan?.nama || '').toLowerCase();
                    const teleponPelanggan = (order.pelanggan?.no_telepon || order.pelanggan?.telepon || '').toLowerCase();
                    const status = (order.status || '').toLowerCase();
                    
                    return noOrder.includes(search) ||
                           namaPelanggan.includes(search) ||
                           teleponPelanggan.includes(search) ||
                           status.includes(search);
                });
                
                populateTable(filtered);
            }
        });
    });
}

// ===== TOAST NOTIFICATION =====

function showToast(message, type = 'info') {
    // HAPUS TOAST SEBELUMNYA
    $('.toast-notification').remove();
    
    const bgColor = {
        'success': 'bg-green-500',
        'error': 'bg-red-500',
        'warning': 'bg-yellow-500',
        'info': 'bg-blue-500'
    }[type] || 'bg-blue-500';
    
    const icon = {
        'success': 'check-circle',
        'error': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    }[type] || 'info-circle';
    
    const toast = $(`
        <div class="toast-notification fixed top-4 right-4 z-50 max-w-sm w-full">
            <div class="${bgColor} text-white p-4 rounded-lg shadow-lg flex items-center">
                <i class="fas fa-${icon} mr-3"></i>
                <span>${message}</span>
                <button class="ml-auto text-white hover:text-gray-200" onclick="$(this).closest('.toast-notification').remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `);
    
    $('body').append(toast);
    
    // AUTO REMOVE AFTER 5 SECONDS
    setTimeout(() => {
        toast.fadeOut(300, function() {
            $(this).remove();
        });
    }, 5000);
}

// ===== AUTOMATIC CALCULATIONS =====

function setupAutoCalculations() {
    // HITUNG TOTAL HARGA OTOMATIS
    $('#berat').on('change keyup', function() {
        const berat = parseFloat($(this).val()) || 0;
        const hargaPerKg = 10000; // Rp 10.000 per kg
        const total = berat * hargaPerKg;
        
        $('#total_harga').val(total);
    });
    
    // HITUNG TANGGAL SELESAI BERDASARKAN JENIS LAUNDRY
    $('#jenis, #tanggal_masuk').on('change', function() {
        const jenis = $('#jenis').val();
        const tglMasuk = $('#tanggal_masuk').val();
        
        if (!tglMasuk) return;
        
        const date = new Date(tglMasuk);
        
        // TAMBAH HARI BERDASARKAN JENIS
        if (jenis === 'express') {
            date.setDate(date.getDate() + 2);
        } else if (jenis === 'kilat') {
            date.setDate(date.getDate() + 1);
        } else {
            date.setDate(date.getDate() + 3); // reguler
        }
        
        $('#tanggal_selesai').val(date.toISOString().split('T')[0]);
    });
}

// ===== INITIALIZATION =====

$(document).ready(function() {
    console.log('🚀 Orderan page loaded');
    
    // LOAD DATA AWAL
    loadOrderData();
    loadPelangganData();
    
    // SETUP EVENT LISTENERS
    $('#btn-tambah').click(() => showModal(false));
    $('#btn-cancel, #btn-cancel2, #btn-close-modal').click(hideModal);
    $('#form-orderan').submit(handleFormSubmit);
    
    // SETUP SEARCH
    setupSearch();
    
    // SETUP AUTO CALCULATIONS
    setupAutoCalculations();
    
    // AUTO-GENERATE NO_ORDER SAAT FOCUS JIKA KOSONG
    $('#no_order').on('focus', function() {
        if (!$(this).val()) {
            generateOrderNumber();
        }
    });
    
    // CLOSE MODAL DENGAN ESC
    $(document).keydown(function(e) {
        if (e.key === 'Escape') hideModal();
    });
    
    // CLOSE MODAL KLIK LUAR
    $('#orderanModal').click(function(e) {
        if (e.target === this) hideModal();
    });
    
    // PREVENT MODAL CLOSE SAAT KLIK DI DALAM MODAL
    $('#orderanModal > div').click(function(e) {
        e.stopPropagation();
    });
    
    console.log('✅ Semua event listener terpasang');
});