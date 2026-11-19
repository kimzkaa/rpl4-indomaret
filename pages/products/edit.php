<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
include '../../config/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_kasir = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM tabel_produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id_kasir);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    header("Location: index.php");
    exit;
}
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Produk</h1>
        <a href="list.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-900 text-white px-4 py-3 text-sm font-semibold">
            Formulir Edit Produk
        </div>

        <form action="../../process/products_process.php" method="post" class="p-6 space-y-4 text-sm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">

            <div>
                <label for="nama_produk" class="block font-medium text-gray-800 mb-1.5">Nama</label>
                <input type="text" name="nama_produk" id="nama_produk"
                       value="<?= htmlspecialchars($produk['nama_produk']) ?>"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan nama produk..." required>
            </div>

            <div>
                <label for="harga" class="block font-medium text-gray-800 mb-1.5">Harga</label>
                <input type="number" name="harga" id="harga"
                       value="<?= htmlspecialchars($produk['harga']) ?>"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan harga produk..." required>
            </div>

            <div>
                <label for="diskon" class="block font-medium text-gray-800 mb-1.5">Diskon</label>
                <input type="number" name="diskon" id="diskon"
                       value="<?= htmlspecialchars($produk['diskon']) ?>"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan diskon (maks 3 digit)..." required>
            </div>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">

                <button type="submit" form="deleteForm"
                        onclick="return confirm('Yakin ingin menghapus data produk ini?')"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                    Hapus Produk
                </button>

                <div class="flex gap-2">
                    <a href="index.php"
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>

        <form id="deleteForm" action="../../process/products_process.php" method="post" class="hidden">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
        </form>
    </div>

    <script>
        const formProduk = document.getElementById('formProduk');
        const inputTelp = document.getElementById('diskon');

        inputTelp.addEventListener('input', function () {
            const jumlahAngka = this.value.replace(/\D/g, '').length;
            if (jumlahAngka > 3) {
                alert('Diskon maksmimal 3 digit yak');
            }
            else if (this.value > 100) {
                alert('Diskon tidak boleh lebih dari 100');
                this.value = '';
            }
        });

        formProduk.addEventListener('submit', function (e) {
            const jumlahAngka = inputTelp.value.replace(/\D/g, '').length;
            if (jumlahAngka > 3) {
                e.preventDefault();
                alert('Diskon maksmimal 3 digit yak');
                inputTelp.focus();
            }
            else if (inputTelp.value > 100) {
                e.preventDefault();
                alert('Diskon tidak boleh lebih dari 100');
                inputTelp.focus();
            }
        });
    </script>

</main>