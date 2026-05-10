<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-64 bg-indigo-700 text-white flex-shrink-0 hidden md:flex flex-col">
    <div class="p-6 text-2xl font-bold border-b border-indigo-600">
        <i class="fas fa-store mr-2"></i> POS Pro
    </div>
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <a href="index.php"
            class="flex items-center p-3 <?php echo $current_page == 'index.php' ? 'bg-indigo-800' : 'hover:bg-indigo-600'; ?> rounded-lg transition">
            <i class="fas fa-tachometer-alt w-6"></i> Dashboard
        </a>
        <a href="kasir.php"
            class="flex items-center p-3 <?php echo $current_page == 'kasir.php' ? 'bg-indigo-800' : 'hover:bg-indigo-600'; ?> rounded-lg transition">
            <i class="fas fa-cash-register w-6"></i> Kasir (POS)
        </a>
        <a href="produk.php"
            class="flex items-center p-3 <?php echo $current_page == 'produk.php' ? 'bg-indigo-800' : 'hover:bg-indigo-600'; ?> rounded-lg transition">
            <i class="fas fa-box w-6"></i> Produk
        </a>
        <a href="#" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition">
            <i class="fas fa-shopping-cart w-6"></i> Transaksi
        </a>
        <a href="users.php"
            class="flex items-center p-3 <?php echo $current_page == 'users.php' ? 'bg-indigo-800' : 'hover:bg-indigo-600'; ?> rounded-lg transition">
            <i class="fas fa-users-cog w-6"></i> Pengguna
        </a>
    </nav>
    <div class="p-4 border-t border-indigo-600">
        <a href="logout.php"
            class="flex items-center p-3 text-indigo-200 hover:text-white hover:bg-red-600 rounded-lg transition">
            <i class="fas fa-sign-out-alt w-6"></i> Logout
        </a>
    </div>
</aside>