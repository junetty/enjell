<?php
require_once __DIR__ . '/../config/config.php';

// Set header agar outputnya JSON
header('Content-Type: application/json');

// Validasi Role: Hanya Kasir yang boleh melakukan simpan_transaksi
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'kasir') {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak! Hanya Kasir yang dapat melakukan transaksi.']);
    exit;
}

// Ambil data JSON yang dikirim dari kasir.php
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || empty($data['cart'])) {
    echo json_encode(['status' => 'error', 'message' => 'Keranjang kosong!']);
    exit;
}

// Buat No Invoice Unik (Contoh: INV-20231027123045)
$no_invoice = 'INV-' . date('YmdHis') . rand(10, 99);

// Ambil User ID dari session jika ada
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

$total_harga = $data['total'];
$bayar = $data['bayar'];
$kembalian = $bayar - $total_harga;
$metode_pembayaran = isset($data['metode_pembayaran']) ? $data['metode_pembayaran'] : 'Tunai';
$nama_pelanggan = isset($data['kasir_name']) ? $data['kasir_name'] : 'Pelanggan';

// Mulai database transaction (agar jika satu gagal, semua dibatalkan)
mysqli_begin_transaction($conn);

try {
    $stmt = null;
    $stmt_detail = null;
    $stmt_update = null;

    // 1. Simpan ke tabel transactions
    $stmt = $conn->prepare("INSERT INTO transactions (no_invoice, user_id, total_harga, bayar, kembalian, metode_pembayaran, nama_pelanggan) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sidddss", $no_invoice, $user_id, $total_harga, $bayar, $kembalian, $metode_pembayaran, $nama_pelanggan);
    $stmt->execute();
    $transaction_id = $conn->insert_id;

    // 2. Simpan detail dan kurangi stok
    $stmt_detail = $conn->prepare("INSERT INTO transaction_details (transaction_id, product_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
    $stmt_update = $conn->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");

    foreach ($data['cart'] as $item) {
        $product_id = $item['id'];
        $qty = $item['qty'];
        $harga = $item['harga'];
        $subtotal = $harga * $qty;

        $stmt_detail->bind_param("iiidd", $transaction_id, $product_id, $qty, $harga, $subtotal);
        $stmt_detail->execute();

        $stmt_update->bind_param("ii", $qty, $product_id);
        $stmt_update->execute();
    }

    // Jika sampai sini tidak ada error, simpan permanen
    mysqli_commit($conn);

    if ($stmt) $stmt->close();
    if ($stmt_detail) $stmt_detail->close();
    if ($stmt_update) $stmt_update->close();

    echo json_encode(['status' => 'success', 'message' => 'Transaksi berhasil disimpan!', 'invoice' => $no_invoice]);
} catch (Exception $e) {
    // Jika ada error, batalkan semua perubahan data
    mysqli_rollback($conn);
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()]);
}
mysqli_close($conn);