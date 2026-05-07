<?php
include 'config.php';

// 1. Ambil Pendapatan Hari Ini
// $query_income = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transactions WHERE DATE(tanggal_transaksi) = CURDATE()");
// $income = mysqli_fetch_assoc($query_income)['total'] ?? 0;

// 2. Ambil Total Transaksi Hari Ini
$query_trans = mysqli_query($conn, "SELECT COUNT(*) as total FROM transactions WHERE DATE(tanggal_transaksi) = CURDATE()");
$total_trans = mysqli_fetch_assoc($query_trans)['total'] ?? 0;

// 3. Cek Stok Rendah (misal di bawah 10)
$query_stok = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stok < 10");
$low_stock = mysqli_fetch_assoc($query_stok)['total'] ?? 0;

// 4. Ambil Pelanggan Baru (7 hari terakhir)
$query_cust = mysqli_query($conn, "SELECT COUNT(*) as total FROM customers WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$new_cust = mysqli_fetch_assoc($query_cust)['total'] ?? 0;

// 5. Ambil 4 Transaksi Terakhir
$recent_sales = mysqli_query($conn, "SELECT * FROM transactions ORDER BY tanggal_transaksi DESC LIMIT 4");

// 6. Ambil Data Penjualan 7 Hari Terakhir untuk Grafik
$chart_labels = [];
$chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('D', strtotime($date));
    $query = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transactions WHERE DATE(tanggal_transaksi) = '$date'");
    $res = mysqli_fetch_assoc($query);

    $chart_labels[] = $label;
    $chart_data[] = $res['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Dashboard - Sistem Kasir Pintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-700 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-indigo-600">
                <i class="fas fa-store mr-2"></i> POS Pro
            </div>
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="index.php" class="flex items-center p-3 bg-indigo-800 rounded-lg transition">
                    <i class="fas fa-tachometer-alt w-6"></i> Dashboard
                </a>
                <a href="kasir.php" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-cash-register w-6"></i> Kasir (POS)
                </a>
                <a href="produk.php" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-box w-6"></i> Produk
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-shopping-cart w-6"></i> Transaksi
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-chart-line w-6"></i> Laporan
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-cog w-6"></i> Pengaturan
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8">
                <h1 class="text-xl font-semibold">Selamat Jalan</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-500">Halo, <span class="font-medium text-gray-800">Admin</span></span>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=4f46e5&color=fff"
                        class="w-10 h-10 rounded-full border">
                </div>
            </header>

            <div class="p-8">
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Pendapatan -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium uppercase">Pendapatan Hari Ini</p>
                                <h3 class="text-2xl font-bold mt-1 text-indigo-600">Rp
                                    <?php echo number_format($income, 0, ',', '.'); ?></h3>
                            </div>
                            <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600">
                                <i class="fas fa-wallet fa-lg"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Transaksi -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium uppercase">Total Transaksi</p>
                                <h3 class="text-2xl font-bold mt-1 text-emerald-600"><?php echo $total_trans; ?></h3>
                            </div>
                            <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                                <i class="fas fa-shopping-bag fa-lg"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Stok Rendah -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium uppercase">Stok Rendah</p>
                                <h3 class="text-2xl font-bold mt-1 text-red-600"><?php echo $low_stock; ?> Item</h3>
                            </div>
                            <div class="p-3 bg-red-50 rounded-lg text-red-600">
                                <i class="fas fa-exclamation-triangle fa-lg"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Pelanggan Baru -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium uppercase">Pelanggan Baru</p>
                                <h3 class="text-2xl font-bold mt-1 text-amber-600"><?php echo $new_cust; ?></h3>
                            </div>
                            <div class="p-3 bg-amber-50 rounded-lg text-amber-600">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts & Recent Activities -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Sales Chart -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-lg font-bold mb-4">Tren Penjualan (Minggu Ini)</h2>
                        <div class="relative h-[300px] w-full">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>

                    <!-- Recent Sales Table -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-lg font-bold mb-4">Transaksi Terakhir</h2>
                        <div class="space-y-4">
                            <?php while ($row = mysqli_fetch_assoc($recent_sales)): ?>
                                <div class="flex items-center justify-between border-b pb-3">
                                    <div>
                                        <p class="font-semibold text-sm"><?php echo $row['no_invoice']; ?></p>
                                        <p class="text-xs text-gray-500">
                                            <?php echo date('H:i', strtotime($row['tanggal_transaksi'])); ?> WIB</p>
                                    </div>
                                    <span class="text-sm font-bold text-indigo-600">Rp
                                        <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></span>
                                </div>
                            <?php endwhile; ?>

                            <?php if (mysqli_num_rows($recent_sales) == 0): ?>
                                <p class="text-sm text-gray-400 text-center py-4">Belum ada transaksi hari ini.</p>
                            <?php endif; ?>
                        </div>
                        <button
                            class="w-full mt-6 py-2 text-sm text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-50 transition">
                            Lihat Semua
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: <?php echo json_encode($chart_data); ?>,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 0
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>