<?php
require_once __DIR__ . '/../config/config.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT nama_lengkap, foto FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_nama = $user_data['nama_lengkap'] ?? $_SESSION['nama'];
$user_foto = $user_data['foto'] ?? '';
$user_foto_src = !empty($user_foto) ? '../uploads/' . $user_foto : 'https://ui-avatars.com/api/?name=' . urlencode($user_nama) . '&background=ec4899&color=fff';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$filter_query = ($role === 'kasir') ? " WHERE user_id = '$user_id'" : "";

// Ambil data transaksi dari database
$query = "SELECT * FROM transactions $filter_query ORDER BY tanggal_transaksi DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database query error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8 border-b border-zinc-100">
                <h1 class="text-xl font-black uppercase tracking-tight text-zinc-800">Riwayat <span
                        class="text-pink-500">Transaksi</span></h1>
                <div class="flex items-center space-x-6">
                    <a href="kasir.php"
                        class="bg-zinc-900 text-white px-4 py-2 rounded-lg hover:bg-pink-500 transition font-bold text-sm uppercase tracking-wider shadow-lg hover:scale-105">
                        <i class="fas fa-plus mr-2"></i> Transaksi Baru
                    </a>
                    <a href="profil.php" class="flex items-center space-x-3 border-l pl-6">
                        <span class="text-sm font-bold text-zinc-600"><?php echo htmlspecialchars($user_nama); ?></span>
                        <img src="<?php echo $user_foto_src; ?>" class="w-8 h-8 rounded-full border object-cover">
                    </a>
                </div>
            </header>

            <div class="p-8">
                <div class="bg-white rounded-[2rem] shadow-sm border border-zinc-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-zinc-50 border-b border-zinc-100">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">No.
                                    Invoice</th>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Pelanggan</th>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Tanggal & Waktu</th>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Metode</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">
                                    Total Harga</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">
                                    Bayar</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">
                                    Kembalian</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-50">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 text-sm font-bold text-pink-500">
                                    <?php echo $row['no_invoice']; ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-semibold">
                                    <?php echo htmlspecialchars($row['nama_pelanggan'] ?? 'Pelanggan'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('d M Y, H:i', strtotime($row['tanggal_transaksi'])); ?> WIB
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <span
                                        class="px-2 py-1 bg-zinc-100 rounded text-[9px] font-black uppercase tracking-widest text-zinc-500">
                                        <?php echo $row['metode_pembayaran']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-bold">
                                    Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-right text-gray-600">
                                    Rp <?php echo number_format($row['bayar'], 0, ',', '.'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-right text-emerald-600 font-medium">
                                    Rp <?php echo number_format($row['kembalian'], 0, ',', '.'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-center">
                                    <div class="flex justify-center space-x-2">
                                        <button onclick="alert('Fitur Detail Invoice segera hadir!')"
                                            class="text-blue-400 hover:text-blue-600 transition" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>

                            <?php if (mysqli_num_rows($result) == 0): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-gray-400 italic">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>