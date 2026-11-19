<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
include '../../config/config.php';

$result = mysqli_query($conn, "SELECT * FROM tabel_transaksi ORDER BY tanggal_transaksi DESC");
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Transaksi</h1>
        <a href="add.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            + Tambah
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-900 text-white">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">No. Order</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3 w-36 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">
                                <?= htmlspecialchars($row['kode_transaksi']) ?>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <?= htmlspecialchars($row['no_order']) ?>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <?= date('d M Y, H:i', strtotime($row['tanggal_transaksi'])) ?>
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                Rp <?= number_format($row['total'], 0, ',', '.') ?>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <?php
                                if ($row['QRIS'] > 0 && $row['tunai'] > 0) { echo '<span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 text-xs font-medium">QRIS + Tunai</span>'; } elseif ($row['QRIS'] > 0) {
                                    echo '<span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-xs font-medium">QRIS</span>';
                                } else {
                                    echo '<span class="px-2 py-0.5 rounded bg-green-50 text-green-700 text-xs font-medium">Tunai</span>';
                                }
                                ?>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">
                                    <a href="transaction_detail.php?kode=<?= urlencode($row['kode_transaksi']) ?>"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-xs">
                                        Detail
                                    </a>
                                    <form action="../../process/transactions_process.php" method="post"
                                          onsubmit="return confirm('Hapus transaksi <?= htmlspecialchars($row['kode_transaksi']) ?>?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="kode_transaksi" value="<?= htmlspecialchars($row['kode_transaksi']) ?>">
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            Belum ada data transaksi
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>