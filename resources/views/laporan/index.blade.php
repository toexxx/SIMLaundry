<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510ff 100%);
        }
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- ===== SIDEBAR ===== -->
        <div class="sidebar w-64 min-h-screen text-white">
            <div class="p-6">
                <!-- LOGO -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-tshirt text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Laundry System</h1>
                    </div>
                </div>

                <!-- NAVIGATION MENU -->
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
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-tasks w-5"></i>
                        <span>Status Orderan</span>
                    </a>
                    <a href="/pembayaran" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="/laporan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
                        <i class="fas fa-chart-pie w-5"></i>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>

            <!-- USER INFO & LOGOUT -->
            <div class="absolute bottom-0 w-64 p-4 border-t border-yellow-500">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ Auth::user()->name ?? 'Admin' }}</p>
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

        <!-- ===== MAIN CONTENT ===== -->
        <div class="flex-1">
            <!-- HEADER -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Laporan Laundry</h1>
                    <p class="text-gray-600">Analisis dan statistik bisnis laundry</p>
                </div>
            </div>

            <!-- ===== FILTER SECTION ===== -->
            <div class="bg-white shadow-sm rounded-lg m-6 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Filter Laporan</h2>
                <form method="GET" action="{{ route('laporan.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Awal</label>
                            <input type="date" name="start_date" 
                                   value="{{ $startDate }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                            <input type="date" name="end_date" 
                                   value="{{ $endDate }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="flex items-end space-x-2">
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-filter mr-2"></i>Tampilkan
                            </button>
                            <a href="{{ route('laporan.index') }}" 
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                <i class="fas fa-redo mr-2"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ===== STATISTICS CARDS ===== -->
            <div class="px-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- TOTAL PENDAPATAN -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Pendapatan</p>
                                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- TOTAL ORDER -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Order</p>
                                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalOrder ?? 0, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500 mt-1">Dalam periode</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-clipboard-list text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- ORDER SELESAI -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Order Selesai</p>
                                <p class="text-2xl font-bold text-gray-800">{{ number_format($orderSelesai ?? 0, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    @if(($totalOrder ?? 0) > 0)
                                        {{ round((($orderSelesai ?? 0)/($totalOrder ?? 1))*100, 1) }}% dari total
                                    @else
                                        0% dari total
                                    @endif
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- PELANGGAN BARU -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Pelanggan Baru</p>
                                <p class="text-2xl font-bold text-gray-800">{{ number_format($pelangganBaru ?? 0, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500 mt-1">Bertambah dalam periode</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-plus text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RATA-RATA PENDAPATAN -->
                <div class="stat-card rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Rata-rata Pendapatan per Order</p>
                            <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($rataPendapatan ?? 0, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">Berdasarkan {{ $totalOrder ?? 0 }} order</p>
                        </div>
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-indigo-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- ===== CHART SECTION ===== -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- PENDAPATAN HARIAN -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Pendapatan Harian</h2>
                        <div class="h-64">
                            <canvas id="pendapatanChart"></canvas>
                        </div>
                    </div>

                    <!-- METODE PEMBAYARAN -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Metode Pembayaran</h2>
                        <div class="space-y-3">
                            @forelse($metodePembayaran ?? [] as $metode)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3
                                        @if($metode->metode_bayar == 'Transfer') bg-blue-100 text-blue-600
                                        @elseif($metode->metode_bayar == 'Tunai') bg-green-100 text-green-600
                                        @elseif($metode->metode_bayar == 'QRIS') bg-purple-100 text-purple-600
                                        @else bg-gray-100 text-gray-600 @endif">
                                        @if($metode->metode_bayar == 'Transfer')
                                            <i class="fas fa-university"></i>
                                        @elseif($metode->metode_bayar == 'Tunai')
                                            <i class="fas fa-money-bill"></i>
                                        @elseif($metode->metode_bayar == 'QRIS')
                                            <i class="fas fa-qrcode"></i>
                                        @else
                                            <i class="fas fa-credit-card"></i>
                                        @endif
                                    </div>
                                    <span class="text-gray-700">{{ $metode->metode_bayar }}</span>
                                </div>
                                <span class="font-semibold">{{ $metode->total }} transaksi</span>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center">Tidak ada data transaksi</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- ===== DATA LAPORAN DETAIL ===== -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Data Laporan Detail</h2>
                        <span class="text-sm text-gray-500">{{ ($laporanDetail ?? collect())->count() }} order ditemukan</span>
                    </div>
                    
                    @if(($laporanDetail ?? collect())->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID ORDER</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">PELANGGAN</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">TANGGAL</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">STATUS</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($laporanDetail ?? [] as $order)
                                <tr>
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-sm">#{{ str_pad($order->id ?? '0', 5, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $order->nama_pelanggan ?? 'Tidak Diketahui' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(isset($order->created_at))
                                            {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(isset($order->status))
                                            @if($order->status == 'Selesai')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                                            @elseif($order->status == 'Proses')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Proses</span>
                                            @elseif($order->status == 'Pending')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Pending</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                            @endif
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-semibold">
                                        @if(isset($order->total_bayar))
                                            Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                                        @elseif(isset($order->total_harga))
                                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        @else
                                            Rp 0
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-right font-semibold">TOTAL:</td>
                                    <td class="px-4 py-3 font-bold text-blue-600">
                                        Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-8">
                        <i class="fas fa-chart-bar text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">Tidak ada data dalam periode yang dipilih</p>
                        <p class="text-sm text-gray-400 mt-1">Coba pilih periode lain atau tambahkan data order</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // ===== CHART PENDAPATAN HARIAN =====
        const pendapatanLabels = [
            @if(isset($pendapatanHarian) && $pendapatanHarian->count() > 0)
                @foreach($pendapatanHarian as $data)
                    "{{ \Carbon\Carbon::parse($data->tanggal)->format('d/m') }}",
                @endforeach
            @else
                "Tidak ada data"
            @endif
        ];

        const pendapatanData = [
            @if(isset($pendapatanHarian) && $pendapatanHarian->count() > 0)
                @foreach($pendapatanHarian as $data)
                    {{ $data->total ?? 0 }},
                @endforeach
            @else
                0
            @endif
        ];

        // BUAT CHART HANYA JIKA ADA DATA
        const ctx = document.getElementById('pendapatanChart');
        if (ctx) {
            const pendapatanChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: pendapatanLabels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: pendapatanData,
                        backgroundColor: 'rgba(59, 130, 246, 0.5)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + (context.parsed.y || 0).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>