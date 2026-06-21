<?php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
        header("Location: categories.php?status=deleted");
    } catch (Exception $e) {
        header("Location: categories.php?status=error");
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_kategori'];
    if ($_POST['action'] == 'add') {
        mysqli_query($conn, "INSERT INTO categories (nama_kategori) VALUES ('$nama')");
    } else {
        $id = $_POST['id'];
        mysqli_query($conn, "UPDATE categories SET nama_kategori='$nama' WHERE id=$id");
    }
    header("Location: categories.php?status=success");
    exit;
}

// Query yang lebih kaya data: Menghitung total item, total stok, nilai aset, dan total penjualan per kategori
$query = "SELECT 
            c.*, 
            COUNT(p.id) as total_items,
            IFNULL(SUM(p.stok), 0) as total_stock,
            IFNULL(SUM(p.stok * p.harga), 0) as asset_value,
            (SELECT IFNULL(SUM(td.subtotal), 0) FROM transaction_details td JOIN products p2 ON td.product_id = p2.id WHERE p2.category_id = c.id) as total_sales
          FROM categories c 
          LEFT JOIN products p ON c.id = p.category_id 
          GROUP BY c.id 
          ORDER BY c.id DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database query error (categories): " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kategori - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-zinc-800 font-sans">
    <div class="flex h-screen overflow-hidden">
        <?php include '../includes/sidebar.php'; ?>
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8 border-b border-zinc-100">
                <h1 class="text-xl font-black uppercase tracking-tight">Kategori <span
                        class="text-pink-500">Produk</span></h1>
                <button onclick="openModal('add')"
                    class="bg-zinc-900 text-white px-4 py-2 rounded-lg hover:bg-pink-500 transition font-bold text-sm uppercase">
                    <i class="fas fa-plus mr-2"></i> Tambah Kategori
                </button>
            </header>
            <div class="p-8">
                <div class="bg-white rounded-[2rem] shadow-sm border border-zinc-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-zinc-50 border-b border-zinc-100">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Nama Kategori</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                    Produk / Stok</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">
                                    Nilai Aset</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">
                                    Total Penjualan</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-50">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-bold text-zinc-700">
                                    <a href="produk.php?search=<?php echo urlencode($row['nama_kategori']); ?>"
                                        class="hover:text-pink-500 transition cursor-pointer">
                                        <?php echo $row['nama_kategori']; ?>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-[11px] font-bold text-zinc-800"><?php echo $row['total_items']; ?>
                                        Jenis</div>
                                    <div class="text-[9px] text-zinc-400 font-black uppercase">
                                        <?php echo number_format($row['total_stock'], 0, ',', '.'); ?> Stok</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="text-xs font-bold text-zinc-900">Rp
                                        <?php echo number_format($row['asset_value'], 0, ',', '.'); ?></div>
                                    <div class="text-[8px] text-blue-400 font-black uppercase tracking-tighter">Modal
                                        Tersimpan</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="text-xs font-black text-pink-500">Rp
                                        <?php echo number_format($row['total_sales'], 0, ',', '.'); ?></div>
                                    <div class="text-[8px] text-pink-300 font-black uppercase tracking-tighter">Performa
                                        Jual</div>
                                </td>
                                <td class="px-6 py-4 text-center space-x-3">
                                    <a href="produk.php?search=<?php echo urlencode($row['nama_kategori']); ?>"
                                        class="text-emerald-400 hover:text-emerald-600 transition" title="Lihat Produk">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button onclick='openModal("edit", <?php echo json_encode($row); ?>)'
                                        class="text-blue-400"><i class="fas fa-edit"></i></button>
                                    <a href="categories.php?delete=<?php echo $row['id']; ?>" class="text-rose-300"
                                        onclick="return confirm('Hapus kategori?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="catModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-[2.5rem] p-8 w-full max-w-sm border border-blue-50">
            <form action="categories.php" method="POST" class="space-y-5">
                <input type="hidden" name="action" id="modalAction">
                <input type="hidden" name="id" id="catId">
                <h2 id="modalTitle" class="text-lg font-black text-center uppercase tracking-tight">Kategori</h2>
                <div>
                    <label class="text-[10px] font-black text-zinc-400 uppercase tracking-widest ml-1">Nama
                        Kategori</label>
                    <input type="text" name="nama_kategori" id="inputNama" required
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                </div>
                <div class="flex justify-end pt-2 space-x-3">
                    <button type="button" onclick="closeModal()"
                        class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Batal</button>
                    <button type="submit"
                        class="bg-zinc-900 text-white px-6 py-2 rounded-xl font-black text-xs uppercase tracking-widest">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openModal(action, data = null) {
        document.getElementById('catModal').classList.replace('hidden', 'flex');
        document.getElementById('modalAction').value = action;
        if (action === 'edit') {
            document.getElementById('catId').value = data.id;
            document.getElementById('inputNama').value = data.nama_kategori;
        } else {
            document.getElementById('catId').value = '';
            document.getElementById('inputNama').value = '';
        }
    }

    function closeModal() {
        document.getElementById('catModal').classList.replace('flex', 'hidden');
    }
    </script>
</body>

</html>