<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';

/*
|--------------------------------------------------
| JIKA SUDAH LOGIN → LANGSUNG KE DASHBOARD
|--------------------------------------------------
*/
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: ../index.php");
    exit;
}

$error = false;

/*
|--------------------------------------------------
| PROSES LOGIN
|--------------------------------------------------
*/
if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username = '$username' LIMIT 1"
    );

    if ($result && mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        // PASSWORD PLAIN TEXT (sesuai sistem kamu sekarang)
        if ($password === $row['password']) {

            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['nama'] = $row['nama_lengkap'];

            header("Location: ../index.php");
            exit;
        }
    }

    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 h-screen flex items-center justify-center font-sans p-4">
    <div
        class="bg-white p-8 rounded-[2rem] shadow-xl border border-blue-100 w-full max-w-[380px] transform transition-all">
        <div class="text-center mb-6 group">
            <div
                class="bg-gradient-to-tr from-pink-500 to-blue-400 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 text-white shadow-lg shadow-pink-500/20">
                <span class="text-4xl font-black italic tracking-tighter">J</span>
            </div>
            <h1 class="text-3xl font-black text-zinc-900 tracking-tight uppercase">J<span
                    class="text-pink-500">pos</span></h1>
            <p class="text-zinc-400 font-bold uppercase tracking-widest text-[9px] mt-1">Professional Retail Solution
            </p>
        </div>

        <?php if ($error): ?>
        <div
            class="bg-rose-50 text-rose-600 border border-rose-100 p-3 rounded-xl mb-6 text-xs text-center font-bold animate-bounce">
            Username atau password salah!
        </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label
                    class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Username</label>
                <input type="text" name="username" id="username" required
                    class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3.5 outline-none focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 transition-all text-sm text-zinc-800 placeholder-zinc-300"
                    placeholder="admin">
            </div>
            <div>
                <label
                    class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5 ml-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        class="w-full bg-blue-50/50 border-2 border-zinc-100 rounded-xl p-3.5 outline-none focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 transition-all pr-12 text-sm text-zinc-800 placeholder-zinc-300"
                        placeholder="••••••••">
                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-300 cursor-pointer"
                        onclick="togglePasswordVisibility('password', 'togglePassword')">
                        <i id="togglePassword" class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <button type="submit" name="login"
                class="w-full bg-zinc-900 text-white font-bold py-3.5 rounded-xl hover:bg-pink-500 transition-all duration-300 shadow-lg shadow-zinc-900/10 tracking-[0.1em] uppercase text-[11px]">
                LOGIN SEKARANG
            </button>

            <p class="text-center text-sm text-zinc-500 mt-4">
                Belum punya akun? <a href="register.php"
                    class="text-pink-500 font-extrabold hover:text-pink-600 transition uppercase text-xs tracking-widest">Daftar</a>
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