<?php
require_once __DIR__ . '/../config/config.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($query);

$payment_settings_query = mysqli_query($conn, "SELECT * FROM payment_settings WHERE id = 1");
$payment_settings = mysqli_fetch_assoc($payment_settings_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama = $_POST['nama_lengkap'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        $foto_profil = $user['foto'] ?? null;
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
            $target_dir = "../uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

            $max_size = 2 * 1024 * 1024;
            if ($_FILES['foto_profil']['size'] > $max_size) {
                header("Location: profil.php?status=profile_size_error");
                exit;
            }

            $ext = pathinfo($_FILES["foto_profil"]["name"], PATHINFO_EXTENSION);
            $foto_profil = "profile_" . $user_id . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES["foto_profil"]["tmp_name"], $target_dir . $foto_profil);
        }

        if (!empty($password)) {
            $stmt = $conn->prepare("UPDATE users SET nama_lengkap=?, username=?, password=?, foto=? WHERE id=?");
            $stmt->bind_param("ssssi", $nama, $username, $password, $foto_profil, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama_lengkap=?, username=?, foto=? WHERE id=?");
            $stmt->bind_param("sssi", $nama, $username, $foto_profil, $user_id);
        }

        if ($stmt->execute()) {
            $_SESSION['nama'] = $nama;
            header("Location: profil.php?status=success");
            exit;
        }
    } elseif (isset($_POST['update_payment_settings'])) {
        $bank_name = $_POST['bank_name'];
        $bank_account_number = $_POST['bank_account_number'];
        $bank_account_name = $_POST['bank_account_name'];

        $qris_nama = $payment_settings['qris_image'] ?? null;
        if (isset($_FILES['qris_image']) && $_FILES['qris_image']['error'] == 0) {
            $target_dir = "../uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

            // Batasi ukuran (maksimal 2MB)
            $max_size = 2 * 1024 * 1024;
            if ($_FILES['qris_image']['size'] > $max_size) {
                header("Location: profil.php?status=qris_size_error");
                exit;
            }

            $ext = pathinfo($_FILES["qris_image"]["name"], PATHINFO_EXTENSION);
            $qris_nama = "qris_" . time() . "." . $ext;
            move_uploaded_file($_FILES["qris_image"]["tmp_name"], $target_dir . $qris_nama);
        }

        $stmt = $conn->prepare("UPDATE payment_settings SET bank_name=?, bank_account_number=?, bank_account_name=?, qris_image=? WHERE id=1");
        $stmt->bind_param("ssss", $bank_name, $bank_account_number, $bank_account_name, $qris_nama);
        if ($stmt->execute()) {
            header("Location: profil.php?status=payment_success");
            exit;
        }
    }
}


// Ambil Data untuk Grafik & Transaksi (Analytics Profil)
$role = $_SESSION['role'];
$filter_user = ($role === 'kasir') ? " WHERE user_id = '$user_id'" : "";
$filter_user_and = ($role === 'kasir') ? " AND user_id = '$user_id'" : "";

$recent_sales = mysqli_query($conn, "SELECT * FROM transactions $filter_user ORDER BY tanggal_transaksi DESC LIMIT 5");
if (!$recent_sales) {
    die("Database query error (recent sales): " . mysqli_error($conn));
}
$chart_labels = [];
$chart_data = [];
$sales_map = [];

// Query untuk grafik 7 hari terakhir
$query_chart = mysqli_query($conn, "
    SELECT DATE(tanggal_transaksi) as tgl, SUM(total_harga) as total 
    FROM transactions 
    WHERE tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
    $filter_user_and 
    GROUP BY DATE(tanggal_transaksi)
");
if (!$query_chart) {
    die("Database query error (chart): " . mysqli_error($conn));
}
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
    <title>Edit Profil - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <?php include '../includes/sidebar.php'; ?>
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8">
                <h1 class="text-xl font-black uppercase tracking-tight text-zinc-800">Pengaturan <span
                        class="text-pink-500">Profil</span></h1>
            </header>

            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Kolom Kiri: Informasi Akun -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-[2rem] shadow-xl shadow-pink-100/50 border border-white p-8">
                            <?php if (isset($_GET['status'])): ?>
                            <?php if ($_GET['status'] == 'success'): ?>
                            <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-6 text-sm">
                                Profil berhasil diperbarui!
                            </div>
                            <?php elseif ($_GET['status'] == 'profile_size_error'): ?>
                            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-6 text-sm">
                                Ukuran foto profil terlalu besar! Maksimal 2MB.
                            </div>
                            <?php elseif ($_GET['status'] == 'payment_success'): ?>
                            <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-6 text-sm">
                                Pengaturan pembayaran berhasil diperbarui!
                            </div>
                            <?php elseif ($_GET['status'] == 'qris_size_error'): ?>
                            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-6 text-sm">
                                Ukuran file QRIS terlalu besar! Maksimal 2MB.
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>

                            <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                                <input type="hidden" name="update_profile" value="1">
                                <div class="flex flex-col items-center mb-6">
                                    <?php 
                                    $profile_pic = !empty($user['foto']) ? '../uploads/' . $user['foto'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap']) . '&background=ec4899&color=fff';
                                    ?>
                                    <img src="<?php echo $profile_pic; ?>"
                                        class="w-24 h-24 rounded-3xl border-4 border-slate-50 mb-4 shadow-xl shadow-pink-100 object-cover">
                                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Akses: <span
                                            class="text-pink-500"><?php echo $user['role']; ?></span></p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                                    <input type="file" name="foto_profil" accept="image/*"
                                        class="w-full text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 cursor-pointer">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap"
                                        value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required
                                        class="w-full border-2 border-slate-100 rounded-xl p-3 focus:ring-2 focus:ring-black outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                    <input type="text" name="username"
                                        value="<?php echo htmlspecialchars($user['username']); ?>" required
                                        class="w-full border-2 border-slate-100 rounded-xl p-3 focus:ring-2 focus:ring-black outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                    <div class="relative">
                                        <input type="password" name="password" id="newPassword"
                                            placeholder="Kosongkan jika tidak ingin ganti"
                                            class="w-full border-2 border-slate-100 rounded-xl p-3 focus:ring-2 focus:ring-black outline-none pr-10 transition-all">
                                        <span
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 cursor-pointer"
                                            onclick="togglePasswordVisibility('newPassword', 'toggleNewPassword')">
                                            <i id="toggleNewPassword" class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full bg-zinc-900 text-white py-4 rounded-2xl hover:bg-black transition font-black shadow-lg shadow-pink-100 uppercase text-xs tracking-widest">
                                        Simpan Profil
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Card Pengaturan Pembayaran -->
                        <div class="bg-white rounded-[2rem] shadow-xl shadow-pink-100/50 border border-white p-8 mt-8">
                            <h3
                                class="text-md font-black text-zinc-800 uppercase tracking-wider mb-6 pb-2 border-b border-zinc-100">
                                <i class="fas fa-wallet text-pink-500 mr-2"></i> Pengaturan Pembayaran
                            </h3>
                            <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                                <input type="hidden" name="update_payment_settings" value="1">

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bank /
                                        E-Wallet</label>
                                    <input type="text" name="bank_name"
                                        value="<?php echo htmlspecialchars($payment_settings['bank_name'] ?? ''); ?>"
                                        required
                                        class="w-full border-2 border-slate-100 rounded-xl p-3 focus:ring-2 focus:ring-black outline-none transition-all"
                                        placeholder="Contoh: BCA, Mandiri, OVO">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening</label>
                                    <input type="text" name="bank_account_number"
                                        value="<?php echo htmlspecialchars($payment_settings['bank_account_number'] ?? ''); ?>"
                                        required
                                        class="w-full border-2 border-slate-100 rounded-xl p-3 focus:ring-2 focus:ring-black outline-none transition-all"
                                        placeholder="Masukkan nomor rekening">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik
                                        Rekening</label>
                                    <input type="text" name="bank_account_name"
                                        value="<?php echo htmlspecialchars($payment_settings['bank_account_name'] ?? ''); ?>"
                                        required
                                        class="w-full border-2 border-slate-100 rounded-xl p-3 focus:ring-2 focus:ring-black outline-none transition-all"
                                        placeholder="Nama pemilik rekening">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode QRIS
                                        (Gambar)</label>
                                    <?php if (!empty($payment_settings['qris_image'])): ?>
                                    <div class="mb-3">
                                        <img src="../uploads/<?php echo htmlspecialchars($payment_settings['qris_image']); ?>"
                                            class="w-32 h-32 object-contain rounded-xl border p-2 bg-slate-50">
                                        <p class="text-[10px] text-zinc-400 mt-1">QRIS Terunggah:
                                            <?php echo htmlspecialchars($payment_settings['qris_image']); ?></p>
                                    </div>
                                    <?php endif; ?>
                                    <input type="file" name="qris_image" accept="image/*"
                                        class="w-full text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 cursor-pointer">
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full bg-pink-600 text-white py-4 rounded-2xl hover:bg-pink-700 transition font-black shadow-lg shadow-pink-100 uppercase text-xs tracking-widest">
                                        Simpan Pengaturan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Grafik & Aktivitas -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Grafik Performa -->
                        <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-pink-100/50 border border-white">
                            <h2 class="text-lg font-black uppercase tracking-tight mb-6 text-zinc-800">Tren Penjualan
                                <span class="text-pink-500">(7 Hari)</span>
                            </h2>
                            <div class="relative h-[250px] w-full">
                                <canvas id="profileChart"></canvas>
                            </div>
                        </div>

                        <!-- Daftar Transaksi Terakhir -->
                        <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-pink-100/50 border border-white">
                            <h2 class="text-lg font-black uppercase tracking-tight mb-6 text-zinc-800">Transaksi <span
                                    class="text-pink-500">Terbaru</span></h2>
                            <div class="space-y-4">
                                <?php while ($row = mysqli_fetch_assoc($recent_sales)): ?>
                                <div class="flex items-center justify-between border-b border-slate-50 pb-4">
                                    <div>
                                        <p class="font-black text-sm text-zinc-800 uppercase tracking-tighter">
                                            <?php echo $row['no_invoice']; ?>
                                        </p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase">
                                            <?php echo date('d M Y, H:i', strtotime($row['tanggal_transaksi'])); ?> WIB
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-black text-zinc-900">Rp
                                            <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></p>
                                        <span
                                            class="text-[9px] bg-emerald-50 text-emerald-500 px-2 py-0.5 rounded-full font-black uppercase tracking-widest">Paid</span>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                                <?php if (mysqli_num_rows($recent_sales) == 0): ?>
                                <p class="text-sm text-slate-400 italic text-center py-4">Belum ada aktivitas transaksi.
                                </p>
                                <?php endif; ?>
                            </div>
                            <a href="transaksi.php"
                                class="block text-center w-full mt-6 text-[10px] font-black text-zinc-400 hover:text-pink-500 transition uppercase tracking-[0.2em]">Buka
                                Riwayat Lengkap</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
    // Inisialisasi Grafik
    const ctx = document.getElementById('profileChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#ec4899', // pink-500
                backgroundColor: 'rgba(236, 72, 153, 0.05)',
                fill: true,
                tension: 0.4,
                borderWidth: 4,
                pointRadius: 6,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointHitRadius: 10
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
                        color: '#f8fafc'
                    },
                    border: {
                        display: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    border: {
                        display: false
                    }
                }
            }
        }
    });

    function togglePasswordVisibility(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const toggleIcon = document.getElementById(iconId);
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
    </script>
</body>

</html>