<?php
include 'config.php';
// Ambil semua produk untuk pilihan di kasir
$products = mysqli_query($conn, "SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.stok > 0");
// Ambil daftar kategori untuk filter
$categories = mysqli_query($conn, "SELECT * FROM categories");
// Ambil data pengaturan pembayaran
$pay_query = mysqli_query($conn, "SELECT * FROM payment_settings WHERE id = 1");
$pay_info = mysqli_fetch_assoc($pay_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - JPOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-blue-50 text-zinc-800 font-sans">
    <div class="flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden pb-20 md:pb-0">
            <header
                class="bg-white shadow-sm p-4 px-4 md:px-8 flex justify-between items-center border-b border-zinc-100">
                <h1 class="text-xl font-black uppercase tracking-tight">Transaksi <span
                        class="text-pink-500">Baru</span></h1>
                <div class="flex items-center space-x-2 md:space-x-6">
                    <span class="text-zinc-500">Pelanggan:</span>
                    <input type="text" id="kasirName" placeholder="Nama Pelanggan..."
                        class="font-bold text-black border-b border-dashed border-gray-400 focus:border-black outline-none w-48 px-1"
                        title="Masukkan nama pelanggan untuk Invoice">
                    <a href="profil.php" class="flex items-center space-x-2">
                        <img id="kasirAvatar" src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['nama']); ?>&background=ec4899&color=fff"
                            class="w-10 h-10 rounded-full border hover:border-pink-500 transition">
                    </a>
                </div>
            </header>

            <div class="flex-1 p-4 md:p-6 flex flex-col lg:flex-row gap-6 overflow-y-auto lg:overflow-hidden">
                <!-- Left: Product Selection -->
                <div class="flex-1 bg-white rounded-3xl shadow-sm border border-zinc-200 p-4 md:p-8 flex flex-col">
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest">Kategori
                                Menu</label>
                            <div class="relative w-48">
                                <i
                                    class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-300 text-[10px]"></i>
                                <input type="text" id="productSearch" oninput="searchProduct(this.value)"
                                    placeholder="Cari menu..."
                                    class="w-full bg-zinc-50 border border-zinc-100 rounded-full pl-8 pr-4 py-1.5 text-[10px] outline-none focus:ring-2 focus:ring-pink-500/20 transition-all">
                            </div>
                        </div>
                        <div class="flex space-x-2 overflow-x-auto pb-2 scrollbar-hide">
                            <button onclick="filterCategory('all')"
                                class="cat-btn active bg-pink-500 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition shadow-md whitespace-nowrap">Semua</button>
                            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                <button onclick="filterCategory('<?php echo $cat['nama_kategori']; ?>')"
                                    class="cat-btn bg-white text-zinc-400 border border-zinc-200 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-zinc-50 transition whitespace-nowrap">
                                    <?php echo $cat['nama_kategori']; ?>
                                </button>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4 pr-2 content-start"
                        id="productGrid">
                        <?php mysqli_data_seek($products, 0);
                        while ($p = mysqli_fetch_assoc($products)): ?>
                            <div class="product-item bg-zinc-50 rounded-[2rem] p-4 border border-zinc-100 hover:border-pink-300 transition-all cursor-pointer group flex flex-col items-center text-center"
                                data-nama="<?php echo strtolower($p['nama_produk']); ?>"
                                data-kategori="<?php echo $p['nama_kategori']; ?>"
                                onclick='addToCart(<?php echo json_encode($p); ?>)'>
                                <div class="w-16 h-16 sm:w-20 sm:h-20 mb-3 relative">
                                    <?php if ($p['foto']): 
                                        $foto_src = (strpos($p['foto'], 'http') === 0) ? $p['foto'] : 'uploads/' . $p['foto'];
                                    ?>
                                        <img src="<?php echo $foto_src; ?>"
                                            class="w-full h-full object-cover rounded-2xl shadow-sm group-hover:scale-110 transition duration-500">
                                    <?php else: ?>
                                        <div
                                            class="w-full h-full bg-white rounded-2xl flex items-center justify-center text-[8px] text-zinc-300 font-black uppercase border border-dashed border-zinc-200">
                                            No Pic</div>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-[10px] font-black text-zinc-800 uppercase tracking-tighter line-clamp-1">
                                    <?php echo $p['nama_produk']; ?></h3>
                                <p class="text-[10px] font-bold text-pink-500 mt-1">Rp
                                    <?php echo number_format($p['harga'], 0, ',', '.'); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <div class="flex-1 overflow-x-auto">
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
                <div
                    class="w-full lg:w-96 bg-white rounded-[2rem] shadow-sm border border-zinc-200 p-6 md:p-8 flex flex-col">
                    <h2
                        class="text-lg font-black uppercase tracking-widest mb-6 border-b border-zinc-100 pb-4 italic text-zinc-800">
                        Checkout</h2>
                    <div class="space-y-4 flex-1">
                        <div
                            class="flex justify-between items-center text-zinc-400 uppercase text-xs font-bold tracking-widest mb-2">
                            <span>Metode Pembayaran</span>
                            <select id="metodePembayaran"
                                class="bg-zinc-50 text-blue-500 font-black outline-none border border-zinc-200 p-2 rounded-xl text-right cursor-pointer">
                                <option value="Tunai">Tunai</option>
                                <option value="TF Bank">TF Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                        <!-- Kontainer Detail Pembayaran Non-Tunai -->
                        <div id="paymentDetailsArea" class="hidden mt-4 p-4 rounded-2xl bg-zinc-50 border border-zinc-150 transition-all duration-300"></div>
                        <div class="flex justify-between text-zinc-400 uppercase text-xs font-bold tracking-widest">
                            <span>Total Tagihan</span>
                            <span id="displayTotal" class="text-zinc-900 font-black text-2xl">Rp 0</span>
                        </div>
                        <div class="mt-8">
                            <label class="block text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2">Jumlah
                                Bayar (Rp)</label>
                            <input type="number" id="inputBayar"
                                class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-2xl font-black text-zinc-900 focus:ring-2 focus:ring-pink-500/20 outline-none transition-all"
                                placeholder="0">
                        </div>
                        <div
                            class="flex justify-between items-center bg-zinc-50 p-6 rounded-2xl border border-zinc-100">
                            <span class="text-zinc-400 font-bold uppercase text-xs tracking-widest">Kembali</span>
                            <span id="displayKembalian" class="text-2xl font-black text-zinc-900">Rp 0</span>
                        </div>
                    </div>

                    <?php if ($_SESSION['role'] === 'kasir'): ?>
                        <button id="btnProses" onclick="prosesTransaksi()"
                            class="w-full bg-pink-600 text-white font-black py-5 rounded-2xl hover:bg-pink-700 transition shadow-2xl shadow-pink-500/30 mt-6 uppercase tracking-[0.2em] text-xs">
                            Proses Transaksi
                        </button>
                    <?php else: ?>
                        <div class="mt-6 p-4 bg-zinc-100 rounded-2xl text-center border border-zinc-200">
                            <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest leading-none mb-1">Akses Terbatas</p>
                            <p class="text-[9px] text-zinc-400 font-medium">Hanya akun Kasir yang dapat melakukan transaksi.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        let cart = [];
        const cartTable = document.getElementById('cartTable');
        const inputBayar = document.getElementById('inputBayar');
        const kasirNameInput = document.getElementById('kasirName');
        const metodePembayaran = document.getElementById('metodePembayaran');
        const paymentInfo = <?php echo json_encode($pay_info); ?>;

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Nomor rekening berhasil disalin!');
            }).catch(err => {
                console.error('Gagal menyalin text: ', err);
            });
        }

        // Update avatar saat nama diubah
        kasirNameInput.addEventListener('input', function() {
            const name = this.value.trim() || '<?php echo addslashes($_SESSION['nama']); ?>';
            document.getElementById('kasirAvatar').src =
                `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=ec4899&color=fff`;
        });

        function filterCategory(category) {
            const items = document.querySelectorAll('.product-item');
            const buttons = document.querySelectorAll('.cat-btn');

            buttons.forEach(btn => {
                btn.classList.remove('active', 'bg-pink-500', 'text-white');
                btn.classList.add('bg-white', 'text-zinc-400');
            });
            event.currentTarget.classList.add('active', 'bg-pink-500', 'text-white');

            items.forEach(item => {
                if (category === 'all' || item.getAttribute('data-kategori') === category) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        function searchProduct(query) {
            const items = document.querySelectorAll('.product-item');
            items.forEach(item => {
                const nama = item.getAttribute('data-nama');
                if (nama.includes(query.toLowerCase())) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        function addToCart(p) {
            const existing = cart.find(item => item.id == p.id);
            if (existing) {
                if (existing.qty < p.stok) existing.qty++;
                else alert('Stok terbatas!');
            } else {
                cart.push({
                    id: p.id,
                    nama: p.nama_produk,
                    foto: p.foto,
                    harga: parseInt(p.harga),
                    qty: 1
                });
            }
            renderCart();
        }

        function renderCart() {
            cartTable.innerHTML = '';
            let total = 0;
            cart.forEach((item, index) => {
                const subtotal = item.harga * item.qty;
                total += subtotal;
                const isUrl = item.foto && item.foto.startsWith('http');
                const imgTag = item.foto ?
                    `<img src="${isUrl ? item.foto : 'uploads/' + item.foto}" class="w-8 h-8 rounded-lg object-cover inline-block mr-3 border border-zinc-100">` :
                    `<div class="w-8 h-8 bg-zinc-100 rounded-lg inline-flex items-center justify-center mr-3 text-[8px] text-zinc-400 uppercase font-black">NA</div>`;

                cartTable.innerHTML += `
                    <tr class="border-b">
                        <td class="py-4 text-sm font-medium flex items-center">
                            ${imgTag}
                            <span>${item.nama}</span>
                        </td>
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

            // Jika metode non-tunai, update jumlah bayar otomatis saat isi keranjang berubah
            if (metodePembayaran.value !== 'Tunai') {
                inputBayar.value = total;
                updateKembalian();
            }
        }

        // Otomatisasi jumlah bayar jika memilih metode non-tunai
        metodePembayaran.addEventListener('change', function() {
            const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            if (this.value !== 'Tunai') {
                inputBayar.value = total;
                inputBayar.readOnly = true; // Kunci input karena biasanya nominal digital adalah pas
            } else {
                inputBayar.value = '';
                inputBayar.readOnly = false;
            }
            updateKembalian();
            updatePaymentDetails();
        });

        function updatePaymentDetails() {
            const val = metodePembayaran.value;
            const area = document.getElementById('paymentDetailsArea');
            
            if (val === 'Tunai') {
                area.classList.add('hidden');
                area.innerHTML = '';
            } else if (val === 'TF Bank') {
                area.classList.remove('hidden');
                area.innerHTML = `
                    <div class="space-y-3">
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-2">
                            <span class="text-[10px] font-black text-zinc-400 uppercase tracking-wider">Rekening Tujuan</span>
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-600 rounded text-[9px] font-black uppercase tracking-widest">${paymentInfo.bank_name}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-zinc-400 font-bold uppercase">No. Rekening</span>
                            <div class="flex items-center space-x-2">
                                <span id="rekeningNum" class="text-xs font-black text-zinc-800">${paymentInfo.bank_account_number}</span>
                                <button onclick="copyToClipboard('${paymentInfo.bank_account_number}')" 
                                    class="text-blue-500 hover:text-blue-700 hover:scale-110 transition p-1" title="Salin No. Rekening">
                                    <i class="fas fa-copy text-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-[10px] text-zinc-400 font-bold uppercase">Atas Nama</span>
                            <span class="text-xs font-bold text-zinc-800">${paymentInfo.bank_account_name}</span>
                        </div>
                    </div>
                `;
            } else if (val === 'QRIS') {
                area.classList.remove('hidden');
                const imageSrc = paymentInfo.qris_image ? `uploads/${paymentInfo.qris_image}` : '';
                
                if (imageSrc) {
                    area.innerHTML = `
                        <div class="flex flex-col items-center">
                            <span class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-3">Pindai QRIS</span>
                            <div class="relative group bg-white p-2 rounded-2xl border border-zinc-100 shadow-sm">
                                <img src="${imageSrc}" class="w-48 h-48 object-contain rounded-xl">
                            </div>
                            <span class="text-[9px] text-zinc-400 mt-2 font-medium">Tunjukkan kode QR ke pelanggan</span>
                        </div>
                    `;
                } else {
                    area.innerHTML = `
                        <div class="flex flex-col items-center py-4 text-center">
                            <i class="fas fa-qrcode text-2xl text-zinc-300 mb-2"></i>
                            <span class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">QRIS Belum Tersedia</span>
                            <span class="text-[9px] text-zinc-400 mt-1">Silakan unggah QRIS di halaman Profil</span>
                        </div>
                    `;
                }
            }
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
            finalisasiTransaksi();
        }

        function finalisasiTransaksi() {
            const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            const bayar = parseInt(inputBayar.value) || 0;

            const kasirName = kasirNameInput.value || 'Pelanggan';
            const metode = document.getElementById('metodePembayaran').value;
            const btn = document.getElementById('btnProses');
            btn.disabled = true;
            btn.innerText = 'MEMPROSES...';

            fetch('simpan_transaksi.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        cart: cart,
                        total: total,
                        bayar: bayar,
                        metode_pembayaran: metode,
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
                        btn.disabled = false;
                        btn.innerText = 'Proses Transaksi';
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