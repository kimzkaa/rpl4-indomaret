<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
include '../../config/config.php';

// Generate otomatis kode_transaksi & no_order
$auto_kode  = 'TRX-' . date('YmdHis');
$auto_order = 'ORD-' . rand(100000, 999999);

// Ambil data produk & donasi
$produk_result = mysqli_query($conn, "SELECT * FROM tabel_produk ORDER BY nama_produk ASC");
$produk_list = [];
if ($produk_result) {
    while ($p = mysqli_fetch_assoc($produk_result)) {
        $produk_list[] = $p;
    }
}

$donasi_result = mysqli_query($conn, "SELECT * FROM tabel_donasi");
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <!-- Header -->
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Transaksi</h1>
        <a href="list.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <!-- Card Form -->
    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-900 text-white px-4 py-3 text-sm font-semibold">
            Formulir Transaksi Baru
        </div>

        <form action="../../process/transactions_process.php" method="post" class="p-6 space-y-5 text-sm">
            <input type="hidden" name="action" value="add">

            <!-- Baris 1: Kode Transaksi, No Order, Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="kode_transaksi" class="block font-medium text-gray-800 mb-1.5">Kode Transaksi</label>
                    <input type="text" name="kode_transaksi" id="kode_transaksi"
                           value="<?= $auto_kode ?>"
                           class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 bg-gray-50 focus:outline-none focus:border-blue-500"
                           required>
                </div>

                <div>
                    <label for="no_order" class="block font-medium text-gray-800 mb-1.5">No. Order</label>
                    <input type="text" name="no_order" id="no_order"
                           value="<?= $auto_order ?>"
                           class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 bg-gray-50 focus:outline-none focus:border-blue-500"
                           required>
                </div>

                <div>
                    <label for="tanggal_transaksi" class="block font-medium text-gray-800 mb-1.5">Tanggal Transaksi</label>
                    <input type="datetime-local" name="tanggal_transaksi" id="tanggal_transaksi"
                           value="<?= date('Y-m-d\TH:i') ?>"
                           class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500"
                           required>
                </div>
            </div>

            <!-- Baris 2: Daftar Item Produk -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block font-medium text-gray-800">Item Produk</label>
                    <button type="button" onclick="tambahBaris()"
                            class="bg-gray-900 hover:bg-gray-700 text-white px-3 py-1 rounded-md text-xs font-medium cursor-pointer">
                        + Tambah Item
                    </button>
                </div>

                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-2">Produk</th>
                                <th class="px-3 py-2 w-24">Qty</th>
                                <th class="px-3 py-2 w-36 text-right">Subtotal</th>
                                <th class="px-3 py-2 w-12 text-center"></th>
                            </tr>
                        </thead>
                        <tbody id="itemContainer" class="divide-y divide-gray-100">
                            <tr class="item-row">
                                <td class="p-2.5">
                                    <select name="id_produk[]" onchange="hitungTotal()"
                                            class="produk-select w-full px-3 py-1.5 border border-gray-200 rounded-lg text-gray-800 bg-white focus:outline-none focus:border-blue-500"
                                            required>
                                        <option value="" data-harga="0" data-diskon="0">-- Pilih Produk --</option>
                                        <?php foreach ($produk_list as $p): ?>
                                            <option value="<?= $p['id_produk'] ?>"
                                                    data-harga="<?= $p['harga'] ?>"
                                                    data-diskon="<?= $p['diskon'] ?>">
                                                <?= htmlspecialchars($p['nama_produk']) ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                                                <?= $p['diskon'] > 0 ? ' (Diskon ' . $p['diskon'] . '%)' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="p-2.5">
                                    <input type="number" name="qty[]" value="1" min="1" oninput="hitungTotal()"
                                           class="qty-input w-full px-3 py-1.5 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500"
                                           required>
                                </td>
                                <td class="p-2.5 text-right font-medium text-gray-800 subtotal-text">
                                    Rp 0
                                </td>
                                <td class="p-2.5 text-center">
                                    <button type="button" onclick="hapusBaris(this)"
                                            class="text-red-500 hover:text-red-700 font-bold px-2 py-1 cursor-pointer">
                                        &times;
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Baris 3: Pilihan Donasi (Opsional sesuai id_donasi NULL) -->
            <div>
                <label for="id_donasi" class="block font-medium text-gray-800 mb-1.5">Donasi (Opsional)</label>
                <select name="id_donasi" id="id_donasi" onchange="hitungTotal()"
                        class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 bg-white focus:outline-none focus:border-blue-500">
                    <option value="" data-nominal="0">-- Tanpa Donasi --</option>
                    <?php if ($donasi_result): ?>
                        <?php while ($d = mysqli_fetch_assoc($donasi_result)): ?>
                            <?php 
                                // Menyesuaikan jika kolom donasi bernama jumlah_donasi atau nominal
                                $nominal_donasi = $d['jumlah_donasi'] ?? ($d['nominal'] ?? 0);
                                $nama_donasi    = $d['nama_donasi'] ?? ('Donasi #' . $d['id_donasi']);
                            ?>
                            <option value="<?= $d['id_donasi'] ?>" data-nominal="<?= $nominal_donasi ?>">
                                <?= htmlspecialchars($nama_donasi) ?> (Rp <?= number_format($nominal_donasi, 0, ',', '.') ?>)
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Baris 4: Pembayaran (Total, QRIS, Tunai, Kembalian) -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200/80 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-700">Total Pembayaran</span>
                    <span id="displayTotal" class="font-bold text-lg text-gray-900">Rp 0</span>
                    <input type="hidden" name="total" id="inputTotal" value="0">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-3 border-t border-gray-200">
                    <div>
                        <label for="qris" class="block font-medium text-gray-800 mb-1">Bayar QRIS (Rp)</label>
                        <input type="number" name="QRIS" id="qris" value="0" min="0" step="any" oninput="hitungKembalian()"
                               class="w-full px-3.5 py-2 bg-white border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label for="tunai" class="block font-medium text-gray-800 mb-1">Bayar Tunai (Rp)</label>
                        <input type="number" name="tunai" id="tunai" value="0" min="0" oninput="hitungKembalian()"
                               class="w-full px-3.5 py-2 bg-white border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label for="kembalian" class="block font-medium text-gray-800 mb-1">Kembalian (Rp)</label>
                        <input type="number" name="kembalian" id="kembalian" value="0" readonly
                               class="w-full px-3.5 py-2 bg-gray-100 border border-gray-200 rounded-lg text-gray-700 font-medium">
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                <a href="list.php"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
                    Batal
                </a>
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>

</main>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function tambahBaris() {
        const container = document.getElementById('itemContainer');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.produk-select').selectedIndex = 0;
        newRow.querySelector('.qty-input').value = 1;
        newRow.querySelector('.subtotal-text').textContent = 'Rp 0';

        container.appendChild(newRow);
    }

    function hapusBaris(btn) {
        const container = document.getElementById('itemContainer');
        if (container.querySelectorAll('.item-row').length > 1) {
            btn.closest('.item-row').remove();
            hitungTotal();
        }
    }

    function hitungTotal() {
        let grandTotal = 0;

        // Hitung subtotal tiap produk
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.produk-select');
            const option = select.options[select.selectedIndex];
            const harga  = parseFloat(option.dataset.harga || 0);
            const diskon = parseFloat(option.dataset.diskon || 0);
            const qty    = parseInt(row.querySelector('.qty-input').value || 0);

            const hargaNet = harga - (harga * (diskon / 100));
            const subtotal = hargaNet * qty;

            row.querySelector('.subtotal-text').textContent = formatRupiah(subtotal);
            grandTotal += subtotal;
        });

        // Tambahkan nominal donasi jika dipilih
        const donasiSelect = document.getElementById('id_donasi');
        const donasiOption = donasiSelect.options[donasiSelect.selectedIndex];
        const nominalDonasi = parseFloat(donasiOption.dataset.nominal || 0);
        grandTotal += nominalDonasi;

        document.getElementById('displayTotal').textContent = formatRupiah(grandTotal);
        document.getElementById('inputTotal').value = Math.round(grandTotal);
        hitungKembalian();
    }

    function hitungKembalian() {
        const total = parseFloat(document.getElementById('inputTotal').value || 0);
        const qris  = parseFloat(document.getElementById('qris').value || 0);
        const tunai = parseInt(document.getElementById('tunai').value || 0);

        const totalDibayar = qris + tunai;
        const kembali = totalDibayar - total;

        document.getElementById('kembalian').value = kembali > 0 ? Math.round(kembali) : 0;
    }
</script>