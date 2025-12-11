<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /*---- STYLE BACKGROUND SIDEBAR GRADIENT ----*/
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510ff 100%);
        }
        /*---- STYLE KARTU STATISTIK ----*/
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-left: 4px solid #3b82f6;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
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
                <nav class="space-y-2">
                    <!-- MENU DASHBOARD (AKTIF) -->
                    <a href="/dashboard" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg ">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dasbord</span>
                    </a>
                    <!-- MENU LAINNYA -->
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
                        <p class="text-sm font-medium">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-yellow-200 text-xs">Admin</p>
                        <p class="text-blue-200 text-xs">{{ Auth::user()->role ?? 'Super Admin' }}</p>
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

        <!-- KONTEN UTAMA DASHBOARD -->
        <div class="flex-1">
            <!-- HEADER HALAMAN -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Dasbord</h1>
                    <p class="text-gray-600">Selamat datang di Sistem Manajemen Laundry</p>
                </div>
            </div>

            <!-- KARTU STATISTIK -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- KARTU TOTAL PELANGGAN -->
                    <div class="stat-card rounded-lg shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Pelanggan</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalPelanggan ?? 0 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU ORDERAN AKTIF -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Orderan Aktif</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $orderanAktif ?? 0 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-list text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU SELESAI HARI INI -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-yellow-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Selesai Hari Ini</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $selesaiHariIni ?? 0 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU PENDAPATAN MINGGU INI -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Pendapatan Minggu Ini</p>
                                <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($pendapatanMingguIni ?? 0, 0, ',', '.') }}</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION CHART PENDAPATAN -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Pendapatan 7 Hari Terakhir</h2>
                    <div class="h-80">
                        <!-- CANVAS UNTUK CHART.JS -->
                        <canvas id="pendapatanChart"></canvas>
                    </div>
                </div>

                <!-- SECTION ORDER TERBARU -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Order Terbaru</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($orderTerbaru ?? [] as $order)
                                <tr>
                                    <!-- ID ORDER DENGAN FORMAT PADDING -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-medium">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <!-- NAMA PELANGGAN -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $order->pelanggan->nama ?? 'Tidak Diketahui' }}
                                    </td>
                                    <!-- BADGE STATUS ORDER -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($order->status == 'Selesai')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                                        @elseif($order->status == 'Proses')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Proses</span>
                                        @elseif($order->status == 'Pending')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Pending</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                    <!-- TANGGAL ORDER (FORMAT INDONESIA) -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}
                                    </td>
                                </tr>
                                @empty
                                <!-- PESAN JIKA TIDAK ADA ORDER -->
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        Tidak ada order terbaru
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        //---- DATA UNTUK CHART PENDAPATAN ----
        const chartLabels = [
            @if(isset($pendapatanHarian))
                @foreach($pendapatanHarian as $pendapatan)
                    "{{ \Carbon\Carbon::parse($pendapatan->tanggal)->format('d/m') }}",
                @endforeach
            @else
                // DEFAULT LABEL JIKA DATA TIDAK ADA
                "Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"
            @endif
        ];

        const chartData = [
            @if(isset($pendapatanHarian))
                @foreach($pendapatanHarian as $pendapatan)
                    {{ $pendapatan->total }},
                @endforeach
            @else
                // DEFAULT DATA JIKA DATA TIDAK ADA
                0, 0, 0, 0, 0, 0, 0
            @endif
        ];

        //---- INISIALISASI CHART.JS ----
        const ctx = document.getElementById('pendapatanChart').getContext('2d');
        const pendapatanChart = new Chart(ctx, {
            type: 'line', //---- TIPE CHART LINE ----
            data: {
                labels: chartLabels, //---- LABEL HARI ----
                datasets: [{
                    label: 'Pendapatan',
                    data: chartData, //---- DATA PENDAPATAN ----
                    borderColor: '#3b82f6', //---- WARNA GARIS BIRU ----
                    backgroundColor: 'rgba(59, 130, 246, 0.1)', //---- WARNA AREA TRANSPARAN ----
                    borderWidth: 2, //---- KETEBALAN GARIS ----
                    fill: true, //---- ISI AREA DI BAWAH GARIS ----
                    tension: 0.4 //---- KELENTURAN GARIS ----
                }]
            },
            options: {
                responsive: true, //---- CHART RESPONSIVE ----
                maintainAspectRatio: false, //---- TIDAK MEMPERTAHANKAN ASPECT RATIO ----
                plugins: {
                    legend: {
                        display: false //---- SEMBUNYIKAN LEGEND ----
                    },
                    tooltip: {
                        callbacks: {
                            //---- FORMAT CURRENCY PADA TOOLTIP ----
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true, //---- MULAI DARI 0 ----
                        ticks: {
                            callback: function(value) {
                                //---- FORMAT CURRENCY PADA SUMBU Y ----
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            drawBorder: false //---- SEMBUNYIKAN BORDER SUMBU Y ----
                        }
                    },
                    x: {
                        grid: {
                            display: false //---- SEMBUNYIKAN GRID SUMBU X ----
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>