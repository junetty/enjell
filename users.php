<?php
include 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Logika Hapus Pengguna
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Cegah hapus diri sendiri agar tidak terkunci keluar
    if ($id == $_SESSION['user_id']) {
        header("Location: users.php?status=self_delete_error");
    } else {
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: users.php?status=deleted");
        } catch (mysqli_sql_exception $e) {
            header("Location: users.php?status=error");
        }
    }
    exit;
}

// Logika Simpan & Update Pengguna
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $username = $_POST['username'];
    $nama = $_POST['nama_lengkap'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $password, $nama, $role);
        $stmt->execute();
        header("Location: users.php?status=added");
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        if (!empty($password)) {
            $stmt = $conn->prepare("UPDATE users SET username=?, password=?, nama_lengkap=?, role=? WHERE id=?");
            $stmt->bind_param("ssssi", $username, $password, $nama, $role, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?, nama_lengkap=?, role=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $nama, $role, $id);
        }
        $stmt->execute();
        header("Location: users.php?status=updated");
    }
    exit;
}

// Fitur Pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Ambil data pengguna beserta jumlah transaksi yang mereka tangani
$query = "SELECT u.*, COUNT(t.id) as total_handle 
          FROM users u 
          LEFT JOIN transactions t ON u.id = t.user_id 
          WHERE u.username LIKE '%$search%' OR u.nama_lengkap LIKE '%$search%'
          GROUP BY u.id 
          ORDER BY u.id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-gray-800 font-sans">
    <div class="flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8 border-b border-zinc-100">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-black uppercase tracking-tight text-zinc-800">Manajemen <span
                            class="text-pink-500">Pengguna</span></h1>
                    <form action="" method="GET" class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 text-xs"></i>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                            placeholder="Cari user..."
                            class="bg-zinc-50 border border-zinc-200 rounded-full pl-10 pr-4 py-1.5 text-xs outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 transition-all w-64">
                    </form>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="openModal('add')"
                        class="bg-zinc-900 text-white px-4 py-2 rounded-lg hover:bg-pink-500 transition font-bold text-sm uppercase tracking-wider shadow-lg hover:scale-105">
                        <i class="fas fa-user-plus mr-2"></i> Tambah User
                    </button>
                </div>
            </header>

            <div class="p-8">
                <?php if (isset($_GET['status'])): ?>
                    <div class="mb-6">
                        <?php if ($_GET['status'] == 'deleted'): ?>
                            <div
                                class="bg-emerald-50 text-emerald-600 p-3 rounded-xl text-xs font-bold border border-emerald-100">
                                <i class="fas fa-check-circle mr-2"></i> Pengguna berhasil dihapus!
                            </div>
                        <?php elseif ($_GET['status'] == 'self_delete_error'): ?>
                            <div class="bg-rose-50 text-rose-600 p-3 rounded-xl text-xs font-bold border border-rose-100">
                                <i class="fas fa-exclamation-circle mr-2"></i> Anda tidak bisa menghapus akun Anda sendiri!
                            </div>
                        <?php elseif (in_array($_GET['status'], ['added', 'updated'])): ?>
                            <div class="bg-blue-50 text-blue-600 p-3 rounded-xl text-xs font-bold border border-blue-100">
                                <i class="fas fa-info-circle mr-2"></i> Data pengguna berhasil diperbarui!
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-[2rem] shadow-sm border border-zinc-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-zinc-50 border-b border-zinc-100">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Username</th>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Nama Lengkap</th>
                                <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">
                                    Role</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                    Transaksi</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-50">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 text-sm font-bold text-pink-500"><?php echo $row['username']; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-zinc-700">
                                        <?php echo $row['nama_lengkap']; ?></td>
                                    <td class="px-6 py-4 text-sm">
                                        <span
                                            class="px-3 py-1 <?php echo $row['role'] == 'admin' ? 'bg-indigo-50 text-indigo-500' : 'bg-zinc-100 text-zinc-500'; ?> rounded-full text-[9px] font-black uppercase tracking-widest">
                                            <?php echo $row['role']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-flex items-center space-x-1 bg-pink-50 px-2 py-1 rounded-lg">
                                            <span
                                                class="text-[10px] font-black text-pink-500"><?php echo $row['total_handle']; ?></span>
                                            <i class="fas fa-receipt text-[8px] text-pink-300"></i>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        <div class="flex justify-center space-x-4">
                                            <button onclick='openModal("edit", <?php echo json_encode($row); ?>)'
                                                class="text-blue-400 hover:text-blue-600 transition">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="users.php?delete=<?php echo $row['id']; ?>"
                                                onclick="return confirm('Hapus pengguna ini?')"
                                                class="text-rose-300 hover:text-rose-500 transition">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal User -->
    <div id="userModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md p-8 border border-blue-50">
            <form action="users.php" method="POST" class="space-y-5">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="id" id="userId">
                <h2 id="modalTitle" class="text-xl font-black text-zinc-800 uppercase tracking-tight text-center mb-6">
                    Tambah User</h2>

                <div>
                    <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Nama
                        Lengkap</label>
                    <input type="text" name="nama_lengkap" id="inputNama" required
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                </div>
                <div>
                    <label
                        class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Username</label>
                    <input type="text" name="username" id="inputUsername" required
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                </div>
                <div>
                    <label
                        class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Password</label>
                    <input type="password" name="password" id="inputPassword"
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                </div>
                <div>
                    <label
                        class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Role</label>
                    <select name="role" id="inputRole"
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:border-pink-500 transition-all text-sm">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="flex justify-end pt-4 space-x-3">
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
            document.getElementById('userModal').classList.remove('hidden');
            document.getElementById('userModal').classList.add('flex');
            document.getElementById('modalAction').value = action;
            if (action === 'edit') {
                document.getElementById('modalTitle').innerText = 'Edit Pengguna';
                document.getElementById('userId').value = data.id;
                document.getElementById('inputNama').value = data.nama_lengkap;
                document.getElementById('inputUsername').value = data.username;
                document.getElementById('inputRole').value = data.role;
                document.getElementById('inputPassword').placeholder = "Kosongkan jika tidak ganti";
                document.getElementById('inputPassword').required = false;
            } else {
                document.getElementById('modalTitle').innerText = 'Tambah User';
                document.getElementById('userId').value = '';
                document.getElementById('inputNama').value = '';
                document.getElementById('inputUsername').value = '';
                document.getElementById('inputPassword').placeholder = "";
                document.getElementById('inputPassword').required = true;
            }
        }

        function closeModal() {
            document.getElementById('userModal').classList.add('hidden');
            document.getElementById('userModal').classList.remove('flex');
        }
    </script>
</body>

</html>