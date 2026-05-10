<?php
include 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap=?, username=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $nama, $username, $password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap=?, username=? WHERE id=?");
        $stmt->bind_param("ssi", $nama, $username, $user_id);
    }

    if ($stmt->execute()) {
        header("Location: profil.php?status=success");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - POS Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8">
                <h1 class="text-xl font-semibold">Pengaturan Profil</h1>
            </header>

            <div class="p-8 flex justify-center">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 w-full max-w-lg">
                    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                        <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-6 text-sm">
                            Profil berhasil diperbarui!
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" class="space-y-6">
                        <div class="flex flex-col items-center mb-6">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['nama_lengkap']); ?>&background=4f46e5&color=fff"
                                class="w-24 h-24 rounded-full border-4 border-indigo-50 mb-4">
                            <p class="text-sm text-gray-500 font-medium">Role: <span
                                    class="uppercase text-indigo-600"><?php echo $user['role']; ?></span></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap"
                                value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required
                                class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" name="username"
                                value="<?php echo htmlspecialchars($user['username']); ?>" required
                                class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti"
                                class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div class="pt-4 flex items-center justify-between">
                            <a href="index.php" class="text-gray-500 hover:text-gray-700 text-sm font-medium">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                            </a>
                            <button type="submit"
                                class="bg-indigo-600 text-white px-8 py-2.5 rounded-lg hover:bg-indigo-700 transition font-bold shadow-md shadow-indigo-100">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>