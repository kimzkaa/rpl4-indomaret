<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
include '../../config/config.php';

// Cek parameter kode transaksi dari URL
if (!isset($_GET['kode']) || empty($_GET['kode'])) {
    header("Location: list.php");
    exit;
}

$kode_transaksi = trim($_GET['kode']);

// Ambil data utama transaksi
$stmt = mysqli_prepare($conn, "SELECT * FROM tabel_transaksi WHERE kode_transaksi = ?");
mysqli_stmt_bind_param($stmt, "s", $kode_transaksi);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$trx = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Jika data transaksi tidak ditemukan, kembali ke list.php
if (!$trx) {
    header("Location: list.php");
    exit;
}

// Ambil info donasi jika id_donasi terisi dan tabel_donasi tersedia
$donasi_info = null;
if (!empty($trx['id_donasi'])) {
    $check_donasi = mysqli_query($conn, "SHOW TABLES LIKE 'tabel_donasi'");
    if ($check_donasi && mysqli_num_rows($check_donasi) > 0) {
        $id_donasi = (int) $trx['id_donasi'];
        $res_donasi = mysqli_query($conn, "SELECT * FROM tabel_donasi WHERE id_donasi = $id_donasi");
        if ($res_donasi) {
            $donasi_info = mysqli_fetch_assoc($res_donasi);
        }
    }
}

// Ambil daftar item produk jika tabel_detail_transaksi tersedia
$items = [];
$check_detail = mysqli_query($conn, "SHOW TABLES LIKE 'tabel_detail_transaksi'");
if ($check_detail && mysqli_num_rows($check_detail) > 0) {
    $stmt_detail = mysqli_prepare($conn, "
        SELECT d.*, p.nama_produk, p.harga, p.diskon 
        FROM tabel_detail_transaksi d
        LEFT JOIN tabel_produk p ON d.id_produk = p.id_produk
        WHERE d.kode_transaksi = ?
    ");
    if ($stmt_detail) {
        mysqli_stmt_bind_param($stmt_detail, "s", $kode_transaksi);
        mysqli_stmt_execute($stmt_detail);
        $res_detail = mysqli_stmt_get_result($stmt_detail);
        while ($row = mysqli_fetch_assoc($res_detail)) {
            $items[] = $row;
        }
        mysqli_stmt_close($stmt_detail);
    }
}
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <!-- Header -->
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Transaksi</h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= htmlspecialchars($trx['kode_transaksi']) ?></p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                Cetak Struk
            </button>
            <a href="list.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Card Detail Transaksi -->
    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        
        <!-- Header Gelap Card -->
        <div class="bg-gray-900 text-white px-6 py-3.5 flex items-center justify-between text-sm">
            <span class="font-semibold">Informasi Struk Pembayaran</span>
            <span class="text-gray-300 text-xs">
                <?= date('d M Y, H:i', strtotime($trx['tanggal_transaksi'])) ?>
            </span>
        </div>

        <div class="p-6 space-y-6 text-sm">
            
            <!-- Ringkasan Info Transaksi -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div>
                    <span class="block text-xs text-gray-400 mb-0.5">Kode Transaksi</span>
                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($trx['kode_transaksi']) ?></span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 mb-0.5">No. Order</span>
                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($trx['no_order']) ?></span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 mb-0.5">Tanggal</span>
                    <span class="font-medium text-gray-700">
                        <?= date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) ?>
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 mb-0.5">Metode Bayar</span>
                    <?php if ($trx['QRIS'] > 0 && $trx['tunai'] > 0): ?>
                        <span class="inline-block px-2 py-0.5 rounded bg-purple-100 text-purple-700 text-xs font-medium">QRIS + Tunai</span>
                    <?php elseif ($trx['QRIS'] > 0): ?>
                        <span class="inline-block px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-xs font-medium">QRIS</span>
                    <?php else: ?>
                        <span class="inline-block px-2 py-0.5 rounded bg-green-100 text-green-700 text-xs font-medium">Tunai</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tabel Rincian Produk (Muncul jika ada data detail produk) -->
            <?php if (!empty($items)): ?>
                <div>
                    <h2 class="font-semibold text-gray-800 mb-2.5">Rincian Item Belanja</h2>
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-2.5 w-12">No</th>
                                    <th class="px-4 py-2.5">Produk</th>
                                    <th class="px-4 py-2.5 text-right">Harga</th>
                                    <th class="px-4 py-2.5 text-center">Qty</th>
                                    <th class="px-4 py-2.5 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php $no = 1; foreach ($items as $item): ?>
                                    <?php
                                        $harga   = (float) ($item['harga'] ?? 0);
                                        $diskon  = (float) ($item['diskon'] ?? 0);
                                        $qty     = (int) ($item['qty'] ?? 1);
                                        $net     = $harga - ($harga * ($diskon / 100));
                                        $sub     = $net * $qty;
                                    ?>
                                    <tr>
                                        <td class="px-4 py-2.5 text-gray-500"><?= $no++ ?></td>
                                        <td class="px-4 py-2.5 font-medium text-gray-800">
                                            <?= htmlspecialchars($item['nama_produk'] ?? 'Produk') ?>
                                            <?php if ($diskon > 0): ?>
                                                <span class="ml-1 text-xs text-red-500">(-<?= $diskon ?>%)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-2.5 text-right text-gray-600">
                                            Rp <?= number_format($net, 0, ',', '.') ?>
                                        </td>
                                        <td class="px-4 py-2.5 text-center text-gray-700"><?= $qty ?></td>
                                        <td class="px-4 py-2.5 text-right font-medium text-gray-800">
                                            Rp <?= number_format($sub, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Rincian Pembayaran & Donasi -->
            <div class="border-t border-gray-100 pt-4">
                <div class="max-w-sm ml-auto space-y-2.5">
                    
                    <?php if (!empty($trx['id_donasi'])): ?>
                        <div class="flex justify-between text-gray-600">
                            <span>Program Donasi</span>
                            <span class="font-medium text-gray-800">
                                <?= htmlspecialchars($donasi_info['nama_donasi'] ?? 'ID Donasi #' . $trx['id_donasi']) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-200">
                        <span>Total Belanja</span>
                        <span>Rp <?= number_format($trx['total'], 0, ',', '.') ?></span>
                    </div>

                    <?php if ($trx['QRIS'] > 0): ?>
                        <div class="flex justify-between text-gray-600">
                            <span>Bayar via QRIS</span>
                            <span class="font-medium text-gray-800">Rp <?= number_format($trx['QRIS'], 0, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($trx['tunai'] > 0): ?>
                        <div class="flex justify-between text-gray-600">
                            <span>Bayar Tunai</span>
                            <span class="font-medium text-gray-800">Rp <?= number_format($trx['tunai'], 0, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-between text-gray-700 font-semibold pt-2 border-t border-dashed border-gray-300">
                        <span>Kembalian</span>
                        <span class="text-green-600">Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></span>
                    </div>

                </div>
            </div>

            <!-- Footer Aksi -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-between print:hidden">
                <form action="../../process/transactions_process.php" method="post"
                      onsubmit="return confirm('Hapus transaksi <?= htmlspecialchars($trx['kode_transaksi']) ?>?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="kode_transaksi" value="<?= htmlspecialchars($trx['kode_transaksi']) ?>">
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                        Hapus Transaksi
                    </button>
                </form>

                <a href="list.php"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
                    Tutup
                </a>
            </div>

        </div>
    </div>

</main>