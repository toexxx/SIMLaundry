// public/js/pelanggan.js - VERSI UPDATE (id_pelanggan → id)

document.addEventListener('DOMContentLoaded', function() {
    console.log('JavaScript loaded!');
    loadPelangganData();
    setupEventListeners();
});

let pelangganData = [];
let isEditMode = false;
let currentEditId = null;

// ===== LOAD DATA =====

// LOAD PELANGGAN DATA
async function loadPelangganData() {
    try {
        console.log('Loading pelanggan data...');
        const response = await fetch('/api/pelanggan');
        
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            throw new Error('Network response was not ok - Status: ' + response.status);
        }
        
        const result = await response.json();
        console.log('API Response:', result);
        
        if (result.success) {
            pelangganData = result.data;
            console.log('Data loaded:', pelangganData);
            renderPelangganTable(pelangganData);
        } else {
            showError('Error loading data: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error loading data:', error);
        showError('Error loading data: ' + error.message);
    }
}

// ===== RENDER TABLE =====

// RENDER TABLE PELANGGAN
function renderPelangganTable(data) {
    const tableBody = document.getElementById('pelanggan-table');
    
    if (!tableBody) {
        console.error('Table body not found');
        return;
    }

    tableBody.innerHTML = '';

    if (data.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                    Tidak ada data pelanggan
                </td>
            </tr>
        `;
        return;
    }

    data.forEach(pelanggan => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${pelanggan.id}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(pelanggan.nama)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(pelanggan.no_telepon || '-')}</td>
            <td class="px-6 py-4 text-sm text-gray-900">${escapeHtml(pelanggan.alamat || '-')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatDate(pelanggan.tanggal_daftar)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-green-600 hover:text-green-900 mr-3 btn-edit" data-id="${pelanggan.id}">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="text-red-600 hover:text-red-900 btn-delete" data-id="${pelanggan.id}">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });

    // ADD EVENT LISTENERS TO BUTTONS
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', handleEdit);
    });
    
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', handleDelete);
    });
}

// ===== EVENT LISTENERS =====

// SETUP EVENT LISTENERS
function setupEventListeners() {
    const saveBtn = document.getElementById('btn-save');
    const cancelBtn = document.getElementById('btn-cancel');
    const cancelBtn2 = document.getElementById('btn-cancel2');
    const tambahBtn = document.getElementById('btn-tambah');
    const form = document.getElementById('form-pelanggan');
    const searchInput = document.getElementById('search');

    console.log('Save button:', saveBtn);
    console.log('Tambah button:', tambahBtn);
    console.log('Cancel buttons:', cancelBtn, cancelBtn2);

    if (saveBtn) {
        saveBtn.addEventListener('click', handleSave);
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }

    if (cancelBtn2) {
        cancelBtn2.addEventListener('click', closeModal);
    }

    if (tambahBtn) {
        tambahBtn.addEventListener('click', openTambahModal);
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSave();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#pelanggan-table tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
}

// ===== MODAL FUNCTIONS =====

// OPEN TAMBAH MODAL
function openTambahModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Pelanggan';
    document.getElementById('form-pelanggan').reset();
    isEditMode = false;
    currentEditId = null;
    document.getElementById('pelangganModal').classList.remove('hidden');
    document.getElementById('pelangganModal').classList.add('flex');
}

// CLOSE MODAL
function closeModal() {
    document.getElementById('pelangganModal').classList.add('hidden');
    document.getElementById('pelangganModal').classList.remove('flex');
    resetForm();
}

// ===== CRUD OPERATIONS =====

// HANDLE SAVE
async function handleSave() {
    console.log('Save button clicked');
    
    const namaInput = document.getElementById('nama');
    const teleponInput = document.getElementById('no_telepon');
    const alamatInput = document.getElementById('alamat');
    const tanggalInput = document.getElementById('tanggal_daftar');

    const formData = {
        nama: namaInput ? namaInput.value.trim() : '',
        no_telepon: teleponInput ? teleponInput.value.trim() : null,
        alamat: alamatInput ? alamatInput.value.trim() : null,
        tanggal_daftar: tanggalInput ? tanggalInput.value : new Date().toISOString().split('T')[0]
    };

    console.log('Form data:', formData);

    // VALIDATION
    if (!formData.nama) {
        showError('Nama pelanggan harus diisi!');
        return;
    }

    try {
        if (isEditMode && currentEditId) {
            await updatePelanggan(currentEditId, formData);
        } else {
            await savePelanggan(formData);
        }
    } catch (error) {
        console.error('Save error:', error);
    }
}

// SAVE PELANGGAN BARU
async function savePelanggan(formData) {
    try {
        console.log('Saving data:', formData);
        
        const response = await fetch('/api/pelanggan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(formData)
        });

        console.log('Response status:', response.status);
        
        const result = await response.json();
        console.log('Response data:', result);

        if (!response.ok) {
            throw new Error(result.message || `HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            console.log('Save berhasil di server');
            showSuccess('Data berhasil disimpan!');
            loadPelangganData();
            closeModal();
            return result;
        } else {
            throw new Error(result.message || 'Error saving data');
        }

    } catch (error) {
        console.error('Save error:', error);
        showError('Error saving data: ' + error.message);
        throw error;
    }
}

// UPDATE PELANGGAN
async function updatePelanggan(id, formData) {
    try {
        console.log('Updating data ID:', id, formData);
        
        const response = await fetch(`/api/pelanggan/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(formData)
        });

        console.log('Update response status:', response.status);
        
        const result = await response.json();
        console.log('Update response data:', result);

        if (!response.ok) {
            throw new Error(result.message || `HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            showSuccess('Data berhasil diupdate!');
            loadPelangganData();
            closeModal();
            return result;
        } else {
            throw new Error(result.message || 'Error updating data');
        }

    } catch (error) {
        console.error('Update error:', error);
        showError('Error updating data: ' + error.message);
        throw error;
    }
}

// HANDLE EDIT
function handleEdit(event) {
    const id = event.target.getAttribute('data-id');
    const pelanggan = pelangganData.find(p => p.id == id);
    
    console.log('Edit clicked ID:', id, pelanggan);
    
    if (pelanggan) {
        // FILL FORM WITH DATA
        document.getElementById('nama').value = pelanggan.nama || '';
        document.getElementById('no_telepon').value = pelanggan.no_telepon || '';
        document.getElementById('alamat').value = pelanggan.alamat || '';
        document.getElementById('tanggal_daftar').value = pelanggan.tanggal_daftar || '';
        
        // CHANGE TO EDIT MODE
        isEditMode = true;
        currentEditId = id;
        
        document.getElementById('modalTitle').textContent = 'Edit Pelanggan';
        document.getElementById('pelangganModal').classList.remove('hidden');
        document.getElementById('pelangganModal').classList.add('flex');
    }
}

// HANDLE DELETE
async function handleDelete(event) {
    const id = event.target.getAttribute('data-id');
    console.log('Delete clicked ID:', id);
    
    if (confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')) {
        try {
            const response = await fetch(`/api/pelanggan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            console.log('Delete response:', result);

            if (response.ok && result.success) {
                showSuccess('Data berhasil dihapus!');
                loadPelangganData();
            } else {
                throw new Error(result.message || 'Delete failed');
            }
        } catch (error) {
            console.error('Delete error:', error);
            showError('Error deleting data: ' + error.message);
        }
    }
}

// ===== UTILITY FUNCTIONS =====

// RESET FORM
function resetForm() {
    const form = document.getElementById('form-pelanggan');
    if (form) form.reset();
    
    isEditMode = false;
    currentEditId = null;
    
    console.log('Form reset');
}

// GET CSRF TOKEN
function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    return token;
}

// ESCAPE HTML
function escapeHtml(unsafe) {
    if (unsafe === null || unsafe === undefined) return '';
    return unsafe.toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// FORMAT TANGGAL
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return dateString;
    
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    });
}

// SHOW SUCCESS MESSAGE
function showSuccess(message) {
    alert('✅ ' + message);
}

// SHOW ERROR MESSAGE
function showError(message) {
    alert('❌ ' + message);
}