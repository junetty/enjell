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

// Logika Hapus Produk
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: produk.php?status=deleted");
    } catch (mysqli_sql_exception $e) {
        header("Location: produk.php?status=error");
    }
    exit;
}

// Logika Simpan & Update Produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $nama = $_POST['nama_produk'];
    $cat_id = $_POST['category_id'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kode = $_POST['kode_produk'];

    // Logika Upload Foto
    $foto_nama = $_POST['existing_foto'] ?? null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/";

        // Validasi ukuran file (contoh: maksimal 2MB)
        $max_size = 2 * 1024 * 1024; // 2 MegaBytes
        if ($_FILES['foto']['size'] > $max_size) {
            header("Location: produk.php?status=size_error");
            exit;
        }

        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $foto_nama = time() . "_" . $kode . "." . $ext;
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $foto_nama);
    }

    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO products (nama_produk, category_id, harga, stok, kode_produk, foto) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sidiss", $nama, $cat_id, $harga, $stok, $kode, $foto_nama);
        $stmt->execute();
        header("Location: produk.php?status=added");
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE products SET nama_produk=?, category_id=?, harga=?, stok=?, kode_produk=?, foto=? WHERE id=?");
        $stmt->bind_param("sidissi", $nama, $cat_id, $harga, $stok, $kode, $foto_nama, $id);
        $stmt->execute();
        header("Location: produk.php?status=updated");
    }
    exit;
}

// Fitur Pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

$where = "WHERE (p.nama_produk LIKE '%$search%' OR p.kode_produk LIKE '%$search%' OR c.nama_kategori LIKE '%$search%')";
if ($filter === 'low_stock') {
    $where .= " AND p.stok < 10";
}

// Ambil data produk dengan nama kategorinya
$query = "SELECT p.*, c.nama_kategori 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          $where
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database query error (products): " . mysqli_error($conn));
}

// Ambil data kategori untuk dropdown
$categories_list = mysqli_query($conn, "SELECT * FROM categories");
if (!$categories_list) {
    die("Database query error (categories): " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8 border-b border-zinc-100">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-black uppercase tracking-tight text-zinc-800">Manajemen <span
                            class="text-pink-500">Produk</span></h1>
                    <form action="" method="GET" class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 text-xs"></i>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                            placeholder="Cari kode atau nama..."
                            class="bg-zinc-50 border border-zinc-200 rounded-full pl-10 pr-4 py-1.5 text-xs outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 transition-all w-64">
                    </form>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="openModal('add')"
                        class="bg-zinc-900 text-white px-4 py-2 rounded-lg hover:bg-pink-500 transition font-bold text-sm uppercase tracking-wider shadow-lg hover:scale-105">
                        <i class="fas fa-plus mr-2"></i> Tambah Produk
                    </button>
                    <a href="profil.php" class="flex items-center space-x-3 border-l pl-6">
                        <span class="text-sm font-bold text-zinc-600"><?php echo htmlspecialchars($user_nama); ?></span>
                        <img src="<?php echo $user_foto_src; ?>" class="w-8 h-8 rounded-full border object-cover">
                    </a>
                </div>
            </header>

            <div class="p-8">
                <?php if ($filter === 'low_stock'): ?>
                <div class="mb-6 flex justify-between items-center bg-pink-50 border border-pink-100 p-4 rounded-2xl">
                    <div class="text-pink-600 text-sm font-bold">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Menampilkan produk dengan stok rendah ( < 10 )
                            </div>
                            <a href="produk.php"
                                class="text-[10px] font-black uppercase tracking-widest bg-white px-4 py-2 rounded-xl border border-pink-200 text-pink-500 hover:bg-pink-500 hover:text-white transition">Tampilkan
                                Semua</a>
                    </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['status'])): ?>
                    <div class="mb-6">
                        <?php if ($_GET['status'] == 'deleted'): ?>
                        <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg text-sm border border-emerald-200">
                            <i class="fas fa-check-circle mr-2"></i> Produk berhasil dihapus!
                        </div>
                        <?php elseif ($_GET['status'] == 'error'): ?>
                        <div class="bg-red-100 text-red-700 p-3 rounded-lg text-sm border border-red-200">
                            <i class="fas fa-exclamation-circle mr-2"></i> Produk tidak bisa dihapus karena sudah
                            memiliki
                            riwayat transaksi!
                        </div>
                        <?php elseif ($_GET['status'] == 'size_error'): ?>
                        <div class="bg-amber-100 text-amber-700 p-3 rounded-lg text-sm border border-amber-200">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Ukuran file terlalu besar! Maksimal 2MB.
                        </div>
                        <?php elseif (in_array($_GET['status'], ['added', 'updated'])): ?>
                        <div class="bg-blue-100 text-blue-700 p-3 rounded-lg text-sm border border-blue-200">
                            <i class="fas fa-info-circle mr-2"></i> Data produk berhasil diperbarui!
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="bg-white rounded-[2rem] shadow-sm border border-zinc-200 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-zinc-50 border-b border-zinc-100">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                        Kode</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                        Foto</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                        Nama Produk</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                        Kategori</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">
                                        Harga</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                        Stok</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-50">
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 text-sm font-bold text-pink-500">
                                        <?php echo $row['kode_produk']; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($row['foto']): 
                                                 $foto_src = (strpos($row['foto'], 'http') === 0) ? $row['foto'] : 'uploads/' . $row['foto'];
                                             ?>
                                        <img src="<?php echo $foto_src; ?>"
                                            class="w-10 h-10 rounded-lg object-cover border border-zinc-100">
                                        <?php else: ?>
                                        <div
                                            class="w-10 h-10 bg-zinc-100 rounded-lg flex items-center justify-center text-[10px] text-zinc-400 italic">
                                            No Pic</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-zinc-700">
                                        <?php echo $row['nama_produk']; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="produk.php?search=<?php echo urlencode($row['nama_kategori'] ?? ''); ?>"
                                            class="px-2 py-1 bg-zinc-100 text-zinc-500 hover:bg-pink-500 hover:text-white transition rounded text-[9px] font-black uppercase tracking-widest">
                                            <?php echo $row['nama_kategori'] ?? 'Tanpa Kategori'; ?>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right font-bold">
                                        Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        <?php
                                            $stokClass = $row['stok'] < 10 ? 'text-red-600 font-bold' : 'text-gray-600';
                                            ?>
                                        <span class="<?php echo $stokClass; ?>">
                                            <?php echo $row['stok']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        <div class="flex justify-center space-x-2">
                                            <button onclick='openModal("edit", <?php echo json_encode($row); ?>)'
                                                class="text-blue-400 hover:text-blue-600 transition">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="produk.php?delete=<?php echo $row['id']; ?>"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"
                                                class="text-rose-300 hover:text-rose-500 transition">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>

                                <?php if (mysqli_num_rows($result) == 0): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">
                                        Belum ada data produk.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
        </main>
    </div>

    <!-- Modal Tambah/Edit Produk -->
    <div id="productModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden border border-blue-50">
            <form action="produk.php" method="POST" enctype="multipart/form-data" class="p-6">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="id" id="productId">
                <input type="hidden" name="existing_foto" id="inputExistingFoto">

                <h2 id="modalTitle" class="text-xl font-black text-zinc-800 uppercase tracking-tight text-center mb-6">
                    Tambah Produk Baru</h2>

                <div class="space-y-5">
                    <div>
                        <label
                            class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Kode
                            Produk</label>
                        <input type="text" name="kode_produk" id="inputKode" required
                            class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Nama
                            Produk</label>
                        <input type="text" name="nama_produk" id="inputNama" required
                            class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Kategori</label>
                        <select name="category_id" id="inputCategory"
                            class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                            <option value="">Pilih Kategori</option>
                            <?php mysqli_data_seek($categories_list, 0);
                            while ($c = mysqli_fetch_assoc($categories_list)): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo $c['nama_kategori']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Harga
                                (Rp)</label>
                            <input type="number" name="harga" id="inputHarga" required
                                class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Stok</label>
                            <input type="number" name="stok" id="inputStok" required
                                class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                        </div>
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Foto
                            Produk</label>
                        <input type="file" name="foto" accept="image/*"
                            class="w-full text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 cursor-pointer">
                    </div>
                </div>

                <div class="flex justify-end mt-8 space-x-3">
                    <button type="button" onclick="closeModal()"
                        class="text-xs font-bold text-zinc-400 uppercase tracking-widest px-4">Batal</button>
                    <button type="submit"
                        class="bg-zinc-900 text-white px-8 py-3 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-zinc-200">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openModal(action, data = null) {
        document.getElementById('productModal').classList.remove('hidden');
        document.getElementById('productModal').classList.add('flex');
        document.getElementById('modalAction').value = action;

        if (action === 'edit' && data) {
            document.getElementById('modalTitle').innerText = 'Edit Produk';
            document.getElementById('productId').value = data.id;
            document.getElementById('inputNama').value = data.nama_produk;
            document.getElementById('inputKode').value = data.kode_produk;
            document.getElementById('inputCategory').value = data.category_id;
            document.getElementById('inputHarga').value = data.harga;
            document.getElementById('inputStok').value = data.stok;
            document.getElementById('inputExistingFoto').value = data.foto || '';
        } else {
            document.getElementById('modalTitle').innerText = 'Tambah Produk Baru';
            document.getElementById('productId').value = '';
            document.getElementById('inputNama').value = '';
            document.getElementById('inputKode').value = '';
            document.getElementById('inputCategory').value = '';
            document.getElementById('inputHarga').value = '';
            document.getElementById('inputStok').value = '';
            document.getElementById('inputExistingFoto').value = '';
        }
    }

    function closeModal() {
        document.getElementById('productModal').classList.add('hidden');
        document.getElementById('productModal').classList.remove('flex');
    }
    </script>
</body>

</html>