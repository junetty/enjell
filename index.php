<?php
require_once __DIR__ . '/config/config.php';

if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$filter_user = ($role === 'kasir') ? " AND user_id = '$user_id'" : "";

// Ambil data user saat ini untuk foto profil di header
$user_query = mysqli_query($conn, "SELECT nama_lengkap, foto FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_nama = $user_data['nama_lengkap'] ?? $_SESSION['nama'];
$user_foto = $user_data['foto'] ?? '';
$user_foto_src = !empty($user_foto) ? 'uploads/' . $user_foto : 'https://ui-avatars.com/api/?name=' . urlencode($user_nama) . '&background=ec4899&color=fff';

// 1. Ambil Pendapatan Hari Ini
$query_income = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transactions WHERE DATE(tanggal_transaksi) = CURDATE() $filter_user");
$income = mysqli_fetch_assoc($query_income)['total'] ?? 0;

// 2. Ambil Total Transaksi Hari Ini
$query_trans = mysqli_query($conn, "SELECT COUNT(*) as total FROM transactions WHERE DATE(tanggal_transaksi) = CURDATE() $filter_user");
$total_trans = mysqli_fetch_assoc($query_trans)['total'] ?? 0;

// 3. Cek Stok Rendah (misal di bawah 10)
$query_stok = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stok < 10");
$low_stock = mysqli_fetch_assoc($query_stok)['total'] ?? 0;

// 4. Ambil Pelanggan Hari Ini (Transaksi Unik)
$query_cust = mysqli_query($conn, "SELECT COUNT(DISTINCT nama_pelanggan) as total FROM transactions WHERE DATE(tanggal_transaksi) = CURDATE() $filter_user");
$new_cust = mysqli_fetch_assoc($query_cust)['total'] ?? 0;

// 5. Ambil 4 Transaksi Terakhir
$recent_sales = mysqli_query($conn, "SELECT * FROM transactions " . ($role === 'kasir' ? "WHERE user_id = '$user_id'" : "") . " ORDER BY tanggal_transaksi DESC LIMIT 4");

// 6. Ambil Data Penjualan 7 Hari Terakhir (Optimasi: 1 Query)
$chart_labels = [];
$chart_data = [];
$sales_map = [];

$query_chart = mysqli_query($conn, "
    SELECT DATE(tanggal_transaksi) as tgl, SUM(total_harga) as total 
    FROM transactions 
    WHERE tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
    $filter_user GROUP BY DATE(tanggal_transaksi)
");
while ($row = mysqli_fetch_assoc($query_chart)) {
    $sales_map[$row['tgl']] = $row['total'];
}

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('D', strtotime($date));
    $chart_data[] = $sales_map[$date] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JPOS Dashboard - Sistem Kasir Pintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-zinc-900 font-sans">

    <div class="flex h-screen overflow-hidden">
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header
                class="sticky top-0 z-10 p-6 flex justify-between items-center px-10 border-b border-zinc-200 bg-white/80 backdrop-blur-md">
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-zinc-900 uppercase italic">Store <span
                            class="text-pink-500">Management</span></h1>
                    <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-[0.2em] mt-0.5">Sistem Monitoring
                        Operasional</p>
                </div>
                <a href="pages/profil.php" class="flex items-center space-x-4 hover:opacity-80 transition group">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-bold text-zinc-500 uppercase"><?php echo $_SESSION['role']; ?></p>
                        <p class="text-sm font-bold text-zinc-900"><?php echo htmlspecialchars($user_nama); ?></p>
                    </div>
                    <img src="<?php echo $user_foto_src; ?>"
                        class="w-10 h-10 rounded-xl border border-zinc-200 shadow-sm group-hover:scale-110 transition duration-500 object-cover">
                </a>
            </header>

            <div class="p-10 flex flex-col lg:flex-row gap-8">
                <!-- Left Column (Main Area) -->
                <div class="lg:w-3/4 flex flex-col gap-8">
                    <!-- Sales Chart -->
                    <div class="bg-white p-8 rounded-[2rem] border border-zinc-200 shadow-sm">
                        <div class="flex justify-between items-center mb-8">
                            <h2 class="text-sm font-black uppercase tracking-widest text-zinc-400 italic">Analytics
                                <span class="text-pink-500">Projections</span>
                            </h2>
                            <div
                                class="bg-blue-50 px-3 py-1 rounded-lg text-[10px] font-bold text-blue-400 border border-blue-100 uppercase">
                                7 Days Cycle</div>
                        </div>
                        <div class="relative h-[300px] w-full">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>

                    <!-- Recent Activity Table -->
                    <div class="bg-white p-8 rounded-[2rem] border border-zinc-200 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-sm font-black uppercase tracking-widest text-zinc-400 italic">Live <span
                                    class="text-blue-500">Transactions</span></h2>
                            <a href="pages/transaksi.php"
                                class="text-[10px] font-black text-zinc-400 hover:text-pink-500 transition uppercase tracking-widest">View
                                All</a>
                        </div>
                        <div class="space-y-4">
                            <?php while ($row = mysqli_fetch_assoc($recent_sales)): ?>
                            <div
                                class="flex items-center justify-between p-4 bg-zinc-50 rounded-2xl hover:bg-blue-50/50 transition border border-zinc-100 group">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-xs text-zinc-800"><?php echo htmlspecialchars($row['nama_pelanggan'] ?? 'Pelanggan'); ?> <span class="text-[9px] font-bold text-pink-500 ml-1.5"><?php echo $row['no_invoice']; ?></span></p>
                                        <p class="text-[10px] text-zinc-400 font-medium">
                                            <?php echo date('H:i', strtotime($row['tanggal_transaksi'])); ?> •
                                            <?php echo $row['metode_pembayaran']; ?></p>
                                    </div>
                                </div>
                                <p class="text-sm font-black text-zinc-900">Rp
                                    <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></p>
                            </div>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($recent_sales) == 0): ?>
                            <p class="text-center py-6 text-xs text-zinc-600">Belum ada aktivitas hari ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Stats Sidebar) -->
                <div class="lg:w-1/4 flex flex-col gap-6">
                    <a href="pages/transaksi.php"
                        class="bg-white p-6 rounded-[2rem] border border-zinc-200 shadow-sm flex flex-col items-center text-center transition-all hover:shadow-md group">
                        <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-4">Daily Revenue</p>
                        <h3 class="text-2xl font-black text-zinc-900">Rp
                            <?php echo number_format($income, 0, ',', '.'); ?></h3>
                        <div
                            class="mt-4 px-4 py-1.5 bg-pink-50 text-pink-500 rounded-full text-[10px] font-black uppercase tracking-widest group-hover:bg-pink-500 group-hover:text-white transition">
                            Live Pulse
                        </div>
                    </a>

                    <a href="pages/transaksi.php"
                        class="bg-white p-6 rounded-[2rem] border border-zinc-200 shadow-sm flex items-center space-x-5 group transition-all hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 text-lg group-hover:rotate-6 transition duration-500">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Transactions</p>
                            <p class="text-lg font-black text-zinc-900"><?php echo $total_trans; ?></p>
                        </div>
                    </a>

                    <a href="pages/produk.php?filter=low_stock"
                        class="bg-white p-6 rounded-[2rem] border border-zinc-200 shadow-sm flex items-center space-x-5 transition-all hover:shadow-md group">
                        <div
                            class="w-12 h-12 bg-pink-50 rounded-xl flex items-center justify-center text-pink-500 text-lg group-hover:scale-110 transition">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Inventory Alerts
                            </p>
                            <p class="text-lg font-black text-pink-400"><?php echo $low_stock; ?> Low</p>
                        </div>
                    </a>

                    <a href="pages/transaksi.php"
                        class="bg-white p-6 rounded-[2rem] border border-zinc-200 shadow-sm flex items-center space-x-5 transition-all hover:shadow-md group">
                        <div
                            class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 text-lg group-hover:scale-110 transition">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Pelanggan Hari Ini</p>
                            <p class="text-lg font-black text-zinc-900"><?php echo $new_cust; ?> Orang</p>
                        </div>
                    </a>

                    <!-- Quick Action -->
                    <div class="mt-4">
                        <a href="pages/kasir.php"
                            class="block w-full bg-pink-600 hover:bg-pink-700 text-white text-center py-4 rounded-2xl font-bold text-xs uppercase tracking-widest transition shadow-md shadow-pink-200">
                            Mulai Transaksi
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
    const ctx = document.getElementById('salesChart').getContext('2d');

    // Gradient Background untuk Chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(236, 72, 153, 0.4)');
    gradient.addColorStop(0.6, 'rgba(236, 72, 153, 0.05)');
    gradient.addColorStop(1, 'rgba(236, 72, 153, 0)');

    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#ec4899',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 5,
                pointRadius: 6,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.03)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#52525b',
                        font: {
                            size: 10,
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#52525b',
                        font: {
                            size: 10,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });
    </script>
</body>

</html>