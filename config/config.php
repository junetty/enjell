<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "sql108.infinityfree.com";
$user = "if0_42235634";
$pass = "Michael198891";
$db   = "if0_42235634_pos_sistem";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


// 1. Pastikan kolom 'foto' sudah ada di tabel products
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM `products` LIKE 'foto'");
if ($check_column && mysqli_num_rows($check_column) == 0) {
mysqli_query($conn, "ALTER TABLE `products` ADD COLUMN `foto` VARCHAR(255) DEFAULT NULL");
}

// 1b. Pastikan kolom 'foto' sudah ada di tabel users
$check_column_user = mysqli_query($conn, "SHOW COLUMNS FROM `users` LIKE 'foto'");
if ($check_column_user && mysqli_num_rows($check_column_user) == 0) {
mysqli_query($conn, "ALTER TABLE `users` ADD COLUMN `foto` VARCHAR(255) DEFAULT NULL");
}

// 1c. Pastikan kolom 'nama_pelanggan' sudah ada di tabel transactions
$check_column_trans = mysqli_query($conn, "SHOW COLUMNS FROM `transactions` LIKE 'nama_pelanggan'");
if ($check_column_trans && mysqli_num_rows($check_column_trans) == 0) {
mysqli_query($conn, "ALTER TABLE `transactions` ADD COLUMN `nama_pelanggan` VARCHAR(100) DEFAULT 'Pelanggan'");
}

// 2. Daftar link Unsplash versi super pendek dan rapi
$updates = [
'Kripik Singkong' => 'https://images.unsplash.com/photo-1740993384870-0793845268e6?w=500',
'Kopi Susu' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=500',
'Nasi Goreng Spesial' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=500',
'Mie Goreng Seafood' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500',
'Ayam Bakar Madu' => 'https://images.unsplash.com/photo-1598515213692-5f252f75d785?w=500',
'Sate Ayam (10 Tusuk)' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=500',
'Es Teh Manis' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500',
'Jus Alpukat Kocok' => 'https://images.unsplash.com/photo-1622704430673-59c152a9991c?w=500',
'Lemon Tea Ice' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500',
'Kopi Gula Aren' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500',
'Soda Gembira' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=500',
];

// 3. Jalankan FORCE UPDATE ke database
foreach ($updates as $name => $url) {
$up_stmt = $conn->prepare("UPDATE `products` SET `foto` = ? WHERE `nama_produk` = ?");
if ($up_stmt) {
$up_stmt->bind_param("ss", $url, $name);
$up_stmt->execute();
$up_stmt->close();
}
}

// 4. Inisialisasi Tabel payment_settings jika belum ada
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'payment_settings'");
if ($check_table && mysqli_num_rows($check_table) == 0) {
mysqli_query($conn, "CREATE TABLE `payment_settings` (
`id` INT PRIMARY KEY AUTO_INCREMENT,
`bank_name` VARCHAR(50) DEFAULT 'BCA',
`bank_account_number` VARCHAR(50) DEFAULT '1234567890',
`bank_account_name` VARCHAR(100) DEFAULT 'Toko Enjel',
`qris_image` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB");
}

$check_row = mysqli_query($conn, "SELECT id FROM `payment_settings` WHERE id = 1");
if ($check_row && mysqli_num_rows($check_row) == 0) {
mysqli_query($conn, "INSERT INTO `payment_settings` (id, bank_name, bank_account_number, bank_account_name) VALUES (1, 'BCA', '1234567890', 'Toko Enjel')");
}