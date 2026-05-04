<?php
include 'config.php';
// Ambil semua produk untuk pilihan di kasir
$products = mysqli_query($conn, "SELECT * FROM products WHERE stok > 0");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - POS Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-100 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-700 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-indigo-600"><i class="fas fa-store mr-2"></i> POS Pro
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="index.php" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition"><i
                        class="fas fa-tachometer-alt w-6"></i> Dashboard</a>
                <a href="kasir.php" class="flex items-center p-3 bg-indigo-800 rounded-lg transition"><i
                        class="fas fa-cash-register w-6"></i> Kasir (POS)</a>
                <a href="produk.php" class="flex items-center p-3 hover:bg-indigo-600 rounded-lg transition"><i
                        class="fas fa-box w-6"></i> Produk</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm p-4 px-8 flex justify-between items-center">
                <h1 class="text-xl font-semibold">Transaksi Baru</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-500">Pelanggan:</span>
                    <input type="text" id="kasirName" placeholder="Nama Pelanggan..." class="font-medium text-gray-800 border-b border-dashed border-gray-400 focus:border-indigo-600 outline-none w-48 px-1" title="Masukkan nama pelanggan untuk Invoice">
                    <img id="kasirAvatar" src="https://ui-avatars.com/api/?name=Admin&background=4f46e5&color=fff" class="w-10 h-10 rounded-full border">
                </div>
            </header>

            <div class="flex-1 p-6 flex gap-6 overflow-hidden">
                <!-- Left: Product Selection -->
                <div class="flex-1 bg-white rounded-xl shadow-sm border p-6 flex flex-col">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari Produk</label>
                        <select id="productSelect"
                            class="w-full border rounded-lg p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Pilih Produk --</option>
                            <?php while ($p = mysqli_fetch_assoc($products)): ?>
                                <option value="<?php echo $p['id']; ?>" data-nama="<?php echo $p['nama_produk']; ?>"
                                    data-harga="<?php echo $p['harga']; ?>" data-stok="<?php echo $p['stok']; ?>">
                                    <?php echo $p['kode_produk']; ?> - <?php echo $p['nama_produk']; ?> (Stok:
                                    <?php echo $p['stok']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="flex-1 overflow-y-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b text-sm text-gray-500">
                                    <th class="py-2">Produk</th>
                                    <th class="py-2 text-center">Qty</th>
                                    <th class="py-2 text-right">Harga</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                    <th class="py-2 text-center"></th>
                                </tr>
                            </thead>
                            <tbody id="cartTable">
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right: Payment -->
                <div class="w-96 bg-indigo-900 text-white rounded-xl shadow-lg p-6 flex flex-col">
                    <h2 class="text-lg font-bold mb-6 border-b border-indigo-800 pb-2">Ringkasan Pembayaran</h2>
                    <div class="space-y-4 flex-1">
                        <div class="flex justify-between text-indigo-200">
                            <span>Total Belanja</span>
                            <span id="displayTotal" class="text-white font-bold text-xl">Rp 0</span>
                        </div>
                        <div class="mt-8">
                            <label class="block text-sm text-indigo-200 mb-1">Jumlah Bayar (Rp)</label>
                            <input type="number" id="inputBayar"
                                class="w-full bg-indigo-800 border-none rounded-lg p-3 text-2xl font-bold focus:ring-2 focus:ring-indigo-400 outline-none"
                                placeholder="0">
                        </div>
                        <div class="flex justify-between items-center bg-indigo-800/50 p-4 rounded-lg">
                            <span class="text-indigo-200">Kembalian</span>
                            <span id="displayKembalian" class="text-2xl font-bold text-emerald-400">Rp 0</span>
                        </div>
                    </div>
                    <button onclick="prosesTransaksi()"
                        class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-4 rounded-xl transition shadow-lg mt-6">
                        SIMPAN TRANSAKSI
                    </button>
                </div>
            </div>
        </main>
    </div>

    <script>
        let cart = [];
        const productSelect = document.getElementById('productSelect');
        const cartTable = document.getElementById('cartTable');
        const inputBayar = document.getElementById('inputBayar');
        const kasirNameInput = document.getElementById('kasirName');

        // Update avatar saat nama diubah
        kasirNameInput.addEventListener('input', function() {
            document.getElementById('kasirAvatar').src = `https://ui-avatars.com/api/?name=${this.value}&background=4f46e5&color=fff`;
        });

        productSelect.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            if (!option.value) return;

            const id = option.value;
            const nama = option.getAttribute('data-nama');
            const harga = parseInt(option.getAttribute('data-harga'));
            const stok = parseInt(option.getAttribute('data-stok'));

            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty < stok) existing.qty++;
            } else {
                cart.push({
                    id,
                    nama,
                    harga,
                    qty: 1
                });
            }
            this.value = '';
            renderCart();
        });

        function renderCart() {
            cartTable.innerHTML = '';
            let total = 0;
            cart.forEach((item, index) => {
                const subtotal = item.harga * item.qty;
                total += subtotal;
                cartTable.innerHTML += `
                    <tr class="border-b">
                        <td class="py-4 text-sm font-medium">${item.nama}</td>
                        <td class="py-4 text-center">${item.qty}</td>
                        <td class="py-4 text-right text-sm">Rp ${item.harga.toLocaleString()}</td>
                        <td class="py-4 text-right font-bold text-sm">Rp ${subtotal.toLocaleString()}</td>
                        <td class="py-4 text-center">
                            <button onclick="removeItem(${index})" class="text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>
                        </td>
                    </tr>
                `;
            });
            document.getElementById('displayTotal').innerText = 'Rp ' + total.toLocaleString();
            updateKembalian();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function updateKembalian() {
            const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            const bayar = parseInt(inputBayar.value) || 0;
            const kembalian = Math.max(0, bayar - total);
            document.getElementById('displayKembalian').innerText = 'Rp ' + kembalian.toLocaleString();
        }

        inputBayar.addEventListener('input', updateKembalian);

        function prosesTransaksi() {
            if (cart.length === 0) return alert('Keranjang masih kosong!');
            const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            const bayar = parseInt(inputBayar.value) || 0;

            if (bayar < total) return alert('Uang bayar kurang!');

            const kasirName = kasirNameInput.value || 'Kasir';

            fetch('simpan_transaksi.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        cart: cart,
                        total: total,
                        bayar: bayar,
                        kasir_name: kasirName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('Transaksi Berhasil! No Invoice: ' + data.invoice);
                        location.reload();
                    } else {
                        alert('Gagal: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan sistem.');
                });
        }
    </script>
</body>

</html>