<?php
include 'config.php';

// Logika Simpan & Update Produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $nama = $_POST['nama_produk'];
    $cat_id = $_POST['category_id'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kode = $_POST['kode_produk'];

    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO products (nama_produk, category_id, harga, stok, kode_produk) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sidis", $nama, $cat_id, $harga, $stok, $kode);
        $stmt->execute();
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE products SET nama_produk=?, category_id=?, harga=?, stok=?, kode_produk=? WHERE id=?");
        $stmt->bind_param("sidisi", $nama, $cat_id, $harga, $stok, $kode, $id);
        $stmt->execute();
    }
    header("Location: produk.php");
    exit;
}

// Ambil data produk dengan nama kategorinya
$query = "SELECT p.*, c.nama_kategori 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Ambil data kategori untuk dropdown
$categories_list = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - POS Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar (Sama dengan index.php) -->
        <aside class="w-64 bg-indigo-700 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-indigo-600">
                <i class="fas fa-store mr-2"></i> POS Pro
            </div>
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="index.php" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-tachometer-alt w-6"></i> Dashboard
                </a>
                <a href="kasir.php" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-cash-register w-6"></i> Kasir (POS)
                </a>
                <a href="produk.php" class="flex items-center p-3 bg-indigo-800 rounded-lg transition">
                    <i class="fas fa-box w-6"></i> Produk
                </a>
                <a href="#" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
                    <i class="fas fa-shopping-cart w-6"></i> Transaksi
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8">
                <h1 class="text-xl font-semibold">Manajemen Produk</h1>
                <button onclick="openModal('add')"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i> Tambah Produk
                </button>
            </header>

            <div class="p-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Kode</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nama Produk</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Kategori</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Harga</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Stok</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-indigo-600">
                                        <?php echo $row['kode_produk']; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold">
                                        <?php echo $row['nama_produk']; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <span class="px-2 py-1 bg-gray-100 rounded text-xs">
                                            <?php echo $row['nama_kategori'] ?? 'Tanpa Kategori'; ?>
                                        </span>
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
                                                class="text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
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
    <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md overflow-hidden">
            <form action="produk.php" method="POST" class="p-6">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="id" id="productId">

                <h2 id="modalTitle" class="text-xl font-bold mb-6">Tambah Produk Baru</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Produk</label>
                        <input type="text" name="kode_produk" id="inputKode" required
                            class="w-full border rounded-lg p-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="nama_produk" id="inputNama" required
                            class="w-full border rounded-lg p-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category_id" id="inputCategory"
                            class="w-full border rounded-lg p-2 focus:ring-indigo-500 outline-none">
                            <option value="">Pilih Kategori</option>
                            <?php mysqli_data_seek($categories_list, 0);
                            while ($c = mysqli_fetch_assoc($categories_list)): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['nama_kategori']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="harga" id="inputHarga" required
                                class="w-full border rounded-lg p-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                            <input type="number" name="stok" id="inputStok" required
                                class="w-full border rounded-lg p-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-8 space-x-3">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">Simpan</button>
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
            } else {
                document.getElementById('modalTitle').innerText = 'Tambah Produk Baru';
                document.getElementById('productId').value = '';
                document.getElementById('inputNama').value = '';
                document.getElementById('inputKode').value = '';
                document.getElementById('inputCategory').value = '';
                document.getElementById('inputHarga').value = '';
                document.getElementById('inputStok').value = '';
            }
        }

        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
            document.getElementById('productModal').classList.remove('flex');
        }
    </script>
</body>

</html>