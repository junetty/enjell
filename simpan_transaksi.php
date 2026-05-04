<?php
include 'config.php';

// Set header agar outputnya JSON
header('Content-Type: application/json');

// Ambil data JSON yang dikirim dari kasir.php
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || empty($data['cart'])) {
    echo json_encode(['status' => 'error', 'message' => 'Keranjang kosong!']);
    exit;
}

// Mengambil nama kasir dari input atau default ke 'Admin'
$no_invoice = isset($data['kasir_name']) && !empty($data['kasir_name']) ? preg_replace('/[^A-Za-z0-9 ]/', '', $data['kasir_name']) : 'Pelanggan-' . uniqid();

$user_id = 1; // Sementara default admin, nanti bisa dari session login
$total_harga = $data['total'];
$bayar = $data['bayar'];
$kembalian = $bayar - $total_harga;

// Mulai database transaction (agar jika satu gagal, semua dibatalkan)
mysqli_begin_transaction($conn);

try {
    // 1. Simpan ke tabel transactions
    $stmt = $conn->prepare("INSERT INTO transactions (no_invoice, user_id, total_harga, bayar, kembalian) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("siddi", $no_invoice, $user_id, $total_harga, $bayar, $kembalian);
    $stmt->execute();
    $transaction_id = $conn->insert_id;

    // 2. Simpan detail dan kurangi stok
    foreach ($data['cart'] as $item) {
        $product_id = $item['id'];
        $qty = $item['qty'];
        $harga = $item['harga'];
        $subtotal = $harga * $qty;

        // Insert ke detail
        $stmt_detail = $conn->prepare("INSERT INTO transaction_details (transaction_id, product_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmt_detail->bind_param("iiidd", $transaction_id, $product_id, $qty, $harga, $subtotal);
        $stmt_detail->execute();

        // Update stok produk
        $stmt_update = $conn->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");
        $stmt_update->bind_param("ii", $qty, $product_id);
        $stmt_update->execute();
    }

    // Jika sampai sini tidak ada error, simpan permanen
    mysqli_commit($conn);
    echo json_encode(['status' => 'success', 'message' => 'Transaksi berhasil disimpan!', 'invoice' => $no_invoice]);
} catch (Exception $e) {
    // Jika ada error, batalkan semua perubahan data
    mysqli_rollback($conn);
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()]);
}

$stmt->close();
mysqli_close($conn);
