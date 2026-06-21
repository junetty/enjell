<?php
$current_page = basename($_SERVER['PHP_SELF']);

// Menghitung awalan path relatif secara dinamis ke root proyek
$project_root = realpath(dirname(__DIR__));
$script_dir = realpath(dirname($_SERVER['SCRIPT_FILENAME']));

if ($script_dir === $project_root) {
    $path_prefix = "";
} else {
    $relative_path = str_replace($project_root, '', $script_dir);
    $relative_path = trim($relative_path, DIRECTORY_SEPARATOR);
    if (empty($relative_path)) {
        $path_prefix = "";
    } else {
        $levels = count(explode(DIRECTORY_SEPARATOR, $relative_path));
        $path_prefix = str_repeat("../", $levels);
    }
}
?>
<aside class="w-72 bg-white text-zinc-800 flex-shrink-0 hidden md:flex flex-col border-r border-zinc-200">
    <div class="p-8 flex items-center">
        <div
            class="bg-gradient-to-tr from-pink-500 to-blue-400 w-11 h-11 rounded-2xl flex items-center justify-center mr-4 shadow-lg shadow-pink-500/20">
            <span class="text-xl font-black italic text-white uppercase">J</span>
        </div>
        <span class="text-2xl font-black tracking-tighter">J<span class="text-pink-500">POS.</span></span>
    </div>
    <nav class="flex-1 px-6 space-y-2 overflow-y-auto">
        <a href="<?php echo $path_prefix; ?>index.php"
            class="flex items-center p-4 rounded-2xl transition-all <?php echo $current_page == 'index.php' ? 'bg-pink-50 text-pink-600 shadow-sm' : 'text-zinc-500 hover:text-pink-600 hover:bg-pink-50/50'; ?> font-bold text-sm">
            <i class="fas fa-th-large w-8 text-lg"></i> Dashboard
        </a>

        <a href="<?php echo $path_prefix; ?>pages/kasir.php"
            class="flex items-center p-4 rounded-2xl transition-all <?php echo $current_page == 'kasir.php' ? 'bg-pink-50 text-pink-600 shadow-sm' : 'text-zinc-500 hover:text-pink-600 hover:bg-pink-50/50'; ?> font-bold text-sm">
            <i class="fas fa-cash-register w-8 text-lg"></i> Point of Sale
        </a>
        <div class="space-y-1">
            <a href="<?php echo $path_prefix; ?>pages/produk.php"
                class="flex items-center p-4 rounded-2xl transition-all <?php echo $current_page == 'produk.php' ? 'bg-pink-50 text-pink-600 shadow-sm' : 'text-zinc-500 hover:text-pink-600 hover:bg-pink-50/50'; ?> font-bold text-sm ml-4 border-l-2 border-pink-100">
                <i class="fas fa-box w-8 text-sm"></i> Daftar Produk
            </a>
            <a href="<?php echo $path_prefix; ?>pages/categories.php"
                class="flex items-center p-4 rounded-2xl transition-all <?php echo $current_page == 'categories.php' ? 'bg-pink-50 text-pink-600 shadow-sm' : 'text-zinc-500 hover:text-pink-600 hover:bg-pink-50/50'; ?> font-bold text-sm ml-4 border-l-2 border-pink-100">
                <i class="fas fa-tags w-8 text-sm"></i> Kategori
            </a>
        </div>
        <a href="<?php echo $path_prefix; ?>pages/transaksi.php"
            class="flex items-center p-4 rounded-2xl transition-all <?php echo $current_page == 'transaksi.php' ? 'bg-pink-50 text-pink-600 shadow-sm' : 'text-zinc-500 hover:text-pink-600 hover:bg-pink-50/50'; ?> font-bold text-sm">
            <i class="fas fa-history w-8 text-lg"></i> Transaksi
        </a>
        <a href="<?php echo $path_prefix; ?>pages/users.php"
            class="flex items-center p-4 rounded-2xl transition-all <?php echo $current_page == 'users.php' ? 'bg-pink-50 text-pink-600 shadow-sm' : 'text-zinc-500 hover:text-pink-600 hover:bg-pink-50/50'; ?> font-bold text-sm">
            <i class="fas fa-users-cog w-8 text-lg"></i> Pengguna
        </a>

        <a href="<?php echo $path_prefix; ?>auth/logout.php"
            class="flex items-center p-4 rounded-2xl transition-all text-rose-400 hover:text-rose-600 hover:bg-rose-50 font-bold text-sm"
            onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="fas fa-sign-out-alt w-8 text-lg"></i> Logout
        </a>
    </nav>
</aside>

<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-zinc-200 flex justify-around py-3 z-50">
    <a href="<?php echo $path_prefix; ?>index.php"
        class="flex flex-col items-center <?php echo $current_page == 'index.php' ? 'text-pink-500' : 'text-zinc-400'; ?>">
        <i class="fas fa-th-large text-lg"></i>
        <span class="text-[10px] font-bold uppercase mt-1">Home</span>
    </a>
    <a href="<?php echo $path_prefix; ?>pages/kasir.php"
        class="flex flex-col items-center <?php echo $current_page == 'kasir.php' ? 'text-pink-500' : 'text-zinc-400'; ?>">
        <i class="fas fa-cash-register text-lg"></i>
        <span class="text-[10px] font-bold uppercase mt-1">POS</span>
    </a>
    <a href="<?php echo $path_prefix; ?>pages/produk.php"
        class="flex flex-col items-center <?php echo $current_page == 'produk.php' || $current_page == 'categories.php' ? 'text-pink-500' : 'text-zinc-400'; ?>">
        <i class="fas fa-box text-lg"></i>
        <span class="text-[10px] font-bold uppercase mt-1">Produk</span>
    </a>
    <a href="<?php echo $path_prefix; ?>pages/transaksi.php"
        class="flex flex-col items-center <?php echo $current_page == 'transaksi.php' ? 'text-pink-500' : 'text-zinc-400'; ?>">
        <i class="fas fa-history text-lg"></i>
        <span class="text-[10px] font-bold uppercase mt-1">History</span>
    </a>
</div>