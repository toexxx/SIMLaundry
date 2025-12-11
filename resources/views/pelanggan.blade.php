<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- CSRF TOKEN UNTUK KEAMANAN AJAX REQUEST -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /*---- STYLE BACKGROUND SIDEBAR GRADIENT ----*/
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510ff 100%);
        }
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
                    <!-- MENU PELANGGAN (AKTIF) -->
                    <a href="/pelanggan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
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
                    <a href="/pembayaran" class="flex items-center space-x-3 p-3 hover:bg-blue-700 rounded-lg transition">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="/laporan" class="flex items-center space-x-3 p-3 hover:bg-blue-700 rounded-lg transition">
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

        <!-- KONTEN UTAMA HALAMAN PELANGGAN -->
        <div class="flex-1">
            <!-- HEADER HALAMAN -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Pelanggan</h1>
                    <p class="text-gray-600">Kelola data pelanggan laundry</p>
                </div>
            </div>

            <!-- KONTEN PELANGGAN -->
            <div class="p-6">
                <!-- BARIS PENCARIAN DAN TOMBOL TAMBAH -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-4">
                        <!-- INPUT PENCARIAN -->
                        <div class="relative">
                            <input 
                                type="text" 
                                id="search" 
                                placeholder="Cari pelanggan..." 
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64"
                            >
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- TOMBOL TAMBAH PELANGGAN BARU -->
                    <button 
                        id="btn-tambah"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition"
                    >
                        <i class="fas fa-plus"></i>
                        <span>Tambah Pelanggan</span>
                    </button>
                </div>

                <!-- TABEL DAFTAR PELANGGAN -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="pelanggan-table">
                            <!-- DATA AKAN DIISI OLEH JAVASCRIPT -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH/EDIT PELANGGAN -->
    <div id="pelangganModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" id="modalTitle">Tambah Pelanggan</h3>
                <button id="btn-cancel" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- FORM INPUT PELANGGAN -->
            <form id="form-pelanggan">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
                        <input type="text" id="nama" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                        <input type="text" id="no_telepon" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea id="alamat" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Daftar</label>
                        <input type="date" id="tanggal_daftar" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                
                <!-- TOMBOL AKSI FORM -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="btn-cancel2" 
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" id="btn-save"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT UNTUK LOGIC PELANGGAN -->
    <script src="{{ asset('js/pelanggan.js') }}"></script>
</body>
</html>