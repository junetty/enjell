<?php
require_once __DIR__ . '/../config/config.php';

if (isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

$success = false;
$error = "";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cek apakah username sudah ada
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if ($check && mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan!";
    } elseif (!$check) {
        $error = "Kesalahan database: " . mysqli_error($conn);
    } else {
        // Insert user baru dengan role default 'kasir'
        // Catatan: Sebaiknya gunakan password_hash() untuk keamanan lebih lanjut
        $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'kasir')");
        $stmt->bind_param("sss", $username, $password, $nama);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Gagal mendaftar. Silakan coba lagi.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 h-screen flex items-center justify-center font-sans overflow-hidden relative">
    <div
        class="bg-white p-8 rounded-[2rem] shadow-xl border border-blue-100 w-full max-w-[380px] transform transition-all relative z-10">
        <div class="text-center mb-6 group">
            <div
                class="bg-gradient-to-tr from-pink-500 to-blue-400 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 text-white shadow-lg shadow-pink-500/20">
                <span class="text-3xl font-black italic tracking-tighter">J</span>
            </div>
            <h1 class="text-2xl font-black text-zinc-900 tracking-tight uppercase">Join <span
                    class="text-pink-500">Jpos</span></h1>
            <p class="text-zinc-400 font-bold uppercase tracking-widest text-[10px] mt-2">Professional Retail Solution
            </p>
        </div>

        <?php if ($success): ?>
        <div
            class="bg-emerald-50 text-emerald-600 border border-emerald-100 p-3 rounded-xl mb-4 text-[11px] text-center font-medium">
            Pendaftaran berhasil! <a href="login.php" class="underline font-bold">Silakan Login</a>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div
            class="bg-red-50 text-red-600 border border-red-100 p-3 rounded-xl mb-4 text-[11px] text-center font-medium">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-[0.1em] mb-1.5 ml-1">Nama
                    Lengkap</label>
                <input type="text" name="nama_lengkap" required
                    class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 transition-all text-xs">
            </div>
            <div>
                <label
                    class="block text-[10px] font-black text-zinc-400 uppercase tracking-[0.1em] mb-1.5 ml-1">Username</label>
                <input type="text" name="username" required
                    class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 transition-all text-xs">
            </div>
            <div>
                <label
                    class="block text-[10px] font-black text-zinc-400 uppercase tracking-[0.1em] mb-1.5 ml-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3 outline-none focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 transition-all pr-12 text-xs">
                    <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 cursor-pointer"
                        onclick="togglePasswordVisibility('password', 'togglePassword')">
                        <i id="togglePassword" class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <button type="submit" name="register"
                class="w-full bg-zinc-900 text-white font-bold py-3.5 rounded-xl hover:bg-pink-500 transition-all shadow-lg tracking-widest uppercase text-[11px]">
                BUAT AKUN
            </button>
            <p class="text-center text-sm text-slate-500 mt-4">
                Sudah punya akun? <a href="login.php"
                    class="text-pink-500 font-extrabold hover:underline transition">Login</a>
            </p>
        </form>
    </div>

    <script>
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