-- Membuat Database
CREATE DATABASE IF NOT EXISTS pos_sistem;
USE `pos_sistem`;

-- 1. Tabel Users (Untuk login Admin/Kasir)
CREATE TABLE `users` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100),
    `role` ENUM('admin', 'kasir') DEFAULT 'kasir',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel Kategori Produk
CREATE TABLE `categories` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `nama_kategori` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 3. Tabel Produk
CREATE TABLE `products` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `category_id` INT,
    `nama_produk` VARCHAR(255) NOT NULL,
    `harga` DECIMAL(12,2) NOT NULL,
    `stok` INT DEFAULT 0,
    `kode_produk` VARCHAR(50) UNIQUE,
    `foto` VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Tabel Pelanggan
CREATE TABLE `customers` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `nama_pelanggan` VARCHAR(100),
    `telepon` VARCHAR(20),
    `email` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabel Transaksi (Header)
CREATE TABLE `transactions` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `no_invoice` VARCHAR(50) UNIQUE NOT NULL,
    `user_id` INT,
    `customer_id` INT NULL,
    `metode_pembayaran` VARCHAR(20) DEFAULT 'Tunai',
    `total_harga` DECIMAL(12,2) NOT NULL,
    `bayar` DECIMAL(12,2) NOT NULL,
    `kembalian` DECIMAL(12,2) NOT NULL,
    `tanggal_transaksi` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`)
) ENGINE=InnoDB;

-- 6. Tabel Detail Transaksi (Item yang dibeli)
CREATE TABLE `transaction_details` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `transaction_id` INT,
    `product_id` INT,
    `jumlah` INT NOT NULL,
    `harga_satuan` DECIMAL(12,2) NOT NULL,
    `subtotal` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`transaction_id`) REFERENCES `transactions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
) ENGINE=InnoDB;

-- Data Dummy untuk Testing
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES 
('admin', 'admin123', 'Administrator Toko', 'admin');

INSERT INTO `categories` (`nama_kategori`) VALUES 
('Makanan'), ('Minuman'), ('Elektronik');

INSERT INTO `products` (`category_id`, `nama_produk`, `harga`, `stok`, `kode_produk`) VALUES 
(1, 'Kripik Singkong', 15000, 50, 'PRD001'),
(2, 'Kopi Susu', 20000, 30, 'PRD002'),
(1, 'Nasi Goreng Spesial', 25000, 50, 'MAKAN001'),
(1, 'Mie Goreng Seafood', 28000, 40, 'MAKAN002'),
(1, 'Ayam Bakar Madu', 30000, 30, 'MAKAN003'),
(1, 'Sate Ayam (10 Tusuk)', 25000, 100, 'MAKAN004'),
(2, 'Es Teh Manis', 5000, 200, 'MINUM001'),
(2, 'Jus Alpukat Kocok', 18000, 25, 'MINUM002'),
(2, 'Lemon Tea Ice', 12000, 60, 'MINUM003'),
(2, 'Kopi Gula Aren', 15000, 80, 'MINUM004'),
(2, 'Soda Gembira', 15000, 40, 'MINUM005');

INSERT INTO `customers` (`nama_pelanggan`, `telepon`) VALUES 
('Budi Santoso', '08123456789'),
('Siti Aminah', '08987654321');

INSERT INTO `transactions` (`no_invoice`, `user_id`, `customer_id`, `total_harga`, `bayar`, `kembalian`) VALUES 
('INV-20231027001', 1, 1, 35000, 50000, 15000);

INSERT INTO `transaction_details` (`transaction_id`, `product_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES 
(1, 1, 1, 15000, 15000),
(1, 2, 1, 20000, 20000);