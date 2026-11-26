<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../includes/header.php';
include '../config/config.php';

// Fungsi bantuan untuk menghitung jumlah data secara aman
function getCount($conn, $table) {
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if ($check && mysqli_num_rows($check) > 0) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
        $row = mysqli_fetch_assoc($res);
        return (int) $row['total'];
    }
    return 0;
}

// Ambil ringkasan statistik
$total_kasir     = getCount($conn, 'tabel_kasir');
$total_produk    = getCount($conn, 'tabel_produk');
$total_transaksi = getCount($conn, 'tabel_transaksi');
$total_donasi    = getCount($conn, 'tabel_donasi');

// Ambil 5 data kasir terbaru untuk ditampilkan di ringkasan dashboard
$recent_kasir = mysqli_query($conn, "SELECT * FROM tabel_kasir ORDER BY id_kasir DESC LIMIT 5");
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-0.5">Ringkasan operasional POS Indomaret hari ini</p>
        </div>
        <a href="../pages/transactions/add.php"
           class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            + Transaksi Baru
        </a>
    </div>

    <!-- Grid Kartu Statistik (4 Kolom) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        
        <!-- Card Kasir -->
        <a href="cashier/list.php" class="bg-white p-5 rounded-xl shadow border border-gray-100 hover:border-blue-300 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Kasir</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-gray-800"><?= $total_kasir ?></div>
            <p class="text-xs text-gray-500 mt-1">Total kasir aktif</p>
        </a>

        <!-- Card Products -->
        <a href="products/list.php" class="bg-white p-5 rounded-xl shadow border border-gray-100 hover:border-yellow-400 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Products</span>
                <span class="w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center group-hover:bg-yellow-400 group-hover:text-gray-900 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-gray-800"><?= $total_produk ?></div>
            <p class="text-xs text-gray-500 mt-1">Item tersedia</p>
        </a>

        <!-- Card Transactions -->
        <a href="transactions/list.php" class="bg-white p-5 rounded-xl shadow border border-gray-100 hover:border-gray-400 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Transactions</span>
                <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-800 flex items-center justify-center group-hover:bg-gray-900 group-hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-gray-800"><?= $total_transaksi ?></div>
            <p class="text-xs text-gray-500 mt-1">Total struk tercatat</p>
        </a>

        <!-- Card Donations -->
        <a href="donations/list.php" class="bg-white p-5 rounded-xl shadow border border-gray-100 hover:border-red-300 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Donations</span>
                <span class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-gray-800"><?= $total_donasi ?></div>
            <p class="text-xs text-gray-500 mt-1">Program donasi</p>
        </a>

    </div>

    <!-- Akses Cepat (Quick Actions) -->
    <div class="mb-8">
        <h2 class="text-sm font-semibold text-gray-800 mb-3">Tambah sesuatu?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <a href="../pages/cashier/add.php" class="bg-white hover:bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 transition-colors">
                <span>+ Tambah Kasir Baru</span>
                <span class="text-gray-400">&rarr;</span>
            </a>
            <a href="../pages/products/add.php" class="bg-white hover:bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 transition-colors">
                <span>+ Tambah Produk Baru</span>
                <span class="text-gray-400">&rarr;</span>
            </a>
            <a href="../pages/donations/add.php" class="bg-white hover:bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 transition-colors">
                <span>+ Tambah Donasi</span>
                <span class="text-gray-400">&rarr;</span>
            </a>
        </div>
    </div>

    <!-- Tabel Ringkasan Kasir Terbaru -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-gray-800">Kasir baru</h2>
            <a href="../pages/cashier/list.php" class="text-xs font-medium text-blue-600 hover:underline">
                Lihat semua &rarr;
            </a>
        </div>

        <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-900 text-white">
                    <tr>
                        <th class="px-4 py-3 w-12">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Alamat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($recent_kasir && mysqli_num_rows($recent_kasir) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($recent_kasir)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-500"><?= $no++ ?></td>
                                <td class="px-4 py-3 font-medium text-gray-800"><?= htmlspecialchars($row['nama_kasir']) ?></td>
                                <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($row['no_telp']) ?></td>
                                <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($row['alamat']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                                Belum ada data kasir
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php         
    include '../includes/footer.php';
?>