-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Jun 2026 pada 15.09
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos_sistem`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(1, 'Makanan'),
(2, 'Minuman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `nama_pelanggan`, `telepon`, `email`, `created_at`) VALUES
(1, 'Budi Santoso', '08123456789', NULL, '2026-05-15 12:38:57'),
(2, 'Siti Aminah', '08987654321', NULL, '2026-05-15 12:38:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_settings`
--

CREATE TABLE `payment_settings` (
  `id` int(11) NOT NULL,
  `bank_name` varchar(50) DEFAULT 'BCA',
  `bank_account_number` varchar(50) DEFAULT '1234567890',
  `bank_account_name` varchar(100) DEFAULT 'Toko Enjel',
  `qris_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payment_settings`
--

INSERT INTO `payment_settings` (`id`, `bank_name`, `bank_account_number`, `bank_account_name`, `qris_image`) VALUES
(1, 'Mandiri', '1122334455', 'Junetty Enjel', 'qris_1781967147.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `kode_produk` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `nama_produk`, `harga`, `stok`, `kode_produk`, `foto`) VALUES
(1, 1, 'Kripik Singkong', 15000.00, 48, 'MAKAN005', 'https://images.unsplash.com/photo-1740993384870-0793845268e6?w=500'),
(2, 2, 'Kopi Susu', 15000.00, 23, 'MINUM006', 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=500'),
(4, 1, 'Nasi Goreng Spesial', 25000.00, 49, 'MAKAN001', 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=500'),
(5, 1, 'Mie Goreng Seafood', 28000.00, 39, 'MAKAN002', 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500'),
(6, 1, 'Ayam Bakar Madu', 30000.00, 29, 'MAKAN003', 'https://images.unsplash.com/photo-1598515213692-5f252f75d785?w=500'),
(7, 1, 'Sate Ayam (10 Tusuk)', 25000.00, 98, 'MAKAN004', 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=500'),
(8, 2, 'Es Teh Manis', 5000.00, 200, 'MINUM001', 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500'),
(9, 2, 'Jus Alpukat Kocok', 18000.00, 24, 'MINUM002', 'https://images.unsplash.com/photo-1622704430673-59c152a9991c?w=500'),
(10, 2, 'Lemon Tea Ice', 12000.00, 59, 'MINUM003', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500'),
(11, 2, 'Kopi Gula Aren', 15000.00, 80, 'MINUM004', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500'),
(12, 2, 'Soda Gembira', 15000.00, 39, 'MINUM005', 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=500');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `no_invoice` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `metode_pembayaran` varchar(20) DEFAULT 'Tunai',
  `total_harga` decimal(12,2) NOT NULL,
  `bayar` decimal(12,2) NOT NULL,
  `kembalian` decimal(12,2) NOT NULL,
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `nama_pelanggan` varchar(100) DEFAULT 'Pelanggan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `no_invoice`, `user_id`, `customer_id`, `metode_pembayaran`, `total_harga`, `bayar`, `kembalian`, `tanggal_transaksi`, `nama_pelanggan`) VALUES
(1, 'INV-20231027001', 1, 1, 'Tunai', 35000.00, 50000.00, 15000.00, '2026-05-15 12:38:57', 'Pelanggan'),
(2, 'fifi', 1, NULL, 'Tunai', 20000.00, 20000.00, 0.00, '2026-05-15 13:15:29', 'Pelanggan'),
(3, 'Kasir', 1, NULL, 'Tunai', 30000.00, 50000.00, 20000.00, '2026-06-01 08:17:03', 'Pelanggan'),
(4, 'INV-2026062016214968', 2, NULL, 'QRIS', 71000.00, 71000.00, 0.00, '2026-06-20 14:21:49', 'Pelanggan'),
(5, 'INV-2026062016220725', 2, NULL, 'TF Bank', 42000.00, 42000.00, 0.00, '2026-06-20 14:22:07', 'Pelanggan'),
(6, 'INV-2026062016222680', 2, NULL, 'Tunai', 40000.00, 50000.00, 10000.00, '2026-06-20 14:22:26', 'Pelanggan'),
(7, 'INV-2026062016524818', 2, NULL, 'Tunai', 15000.00, 20000.00, 5000.00, '2026-06-20 14:52:48', 'Pelanggan'),
(8, 'INV-2026062016531174', 2, NULL, 'Tunai', 15000.00, 20000.00, 5000.00, '2026-06-20 14:53:11', 'Pelanggan'),
(9, 'INV-2026062023435769', 3, NULL, 'Tunai', 15000.00, 20000.00, 5000.00, '2026-06-20 21:43:57', 'Pelanggan'),
(10, 'INV-2026062108510019', 3, NULL, 'Tunai', 40000.00, 100000.00, 60000.00, '2026-06-21 06:51:00', 'Pelanggan'),
(11, 'INV-2026062110103473', 2, NULL, 'Tunai', 30000.00, 50000.00, 20000.00, '2026-06-21 08:10:34', 'iki');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaction_details`
--

INSERT INTO `transaction_details` (`id`, `transaction_id`, `product_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 1, 15000.00, 15000.00),
(2, 1, 2, 1, 20000.00, 20000.00),
(3, 2, 2, 1, 20000.00, 20000.00),
(4, 3, 1, 1, 15000.00, 15000.00),
(5, 3, 2, 1, 15000.00, 15000.00),
(6, 4, 5, 1, 28000.00, 28000.00),
(7, 4, 9, 1, 18000.00, 18000.00),
(8, 4, 7, 1, 25000.00, 25000.00),
(9, 5, 6, 1, 30000.00, 30000.00),
(10, 5, 10, 1, 12000.00, 12000.00),
(11, 6, 7, 1, 25000.00, 25000.00),
(12, 6, 12, 1, 15000.00, 15000.00),
(13, 7, 2, 1, 15000.00, 15000.00),
(14, 8, 2, 1, 15000.00, 15000.00),
(15, 9, 2, 1, 15000.00, 15000.00),
(16, 10, 2, 1, 15000.00, 15000.00),
(17, 10, 4, 1, 25000.00, 25000.00),
(18, 11, 1, 1, 15000.00, 15000.00),
(19, 11, 2, 1, 15000.00, 15000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','kasir') DEFAULT 'kasir',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `created_at`, `foto`) VALUES
(1, 'admin', 'admin123', 'Administrator Toko', 'admin', '2026-06-21 07:25:07', NULL),
(2, 'kasir3', 'kasir123', 'Intan', 'kasir', '2026-06-21 07:51:10', NULL),
(3, 'cashiertest', 'admin_testpassword123', 'Cashier Test', 'kasir', '2026-06-21 07:59:06', NULL),
(4, 'admin_testcashier2', 'admin_testpassword123', 'Cashier Two', 'kasir', '2026-06-21 08:00:55', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payment_settings`
--
ALTER TABLE `payment_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_invoice` (`no_invoice`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indeks untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `payment_settings`
--
ALTER TABLE `payment_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `transaction_details_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
