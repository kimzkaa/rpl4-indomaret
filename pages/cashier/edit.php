<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
include '../../config/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_kasir = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM tabel_kasir WHERE id_kasir = ?");
mysqli_stmt_bind_param($stmt, "i", $id_kasir);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kasir = mysqli_fetch_assoc($result);

if (!$kasir) {
    header("Location: index.php");
    exit;
}
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Kasir</h1>
        <a href="list.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-900 text-white px-4 py-3 text-sm font-semibold">
            Formulir Edit Kasir
        </div>

        <form action="../../process/cashier_process.php" method="post" class="p-6 space-y-4 text-sm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id_kasir" value="<?= $kasir['id_kasir'] ?>">

            <div>
                <label for="username" class="block font-medium text-gray-800 mb-1.5">Nama</label>
                <input type="text" name="nama_kasir" id="username"
                       value="<?= htmlspecialchars($kasir['nama_kasir']) ?>"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan nama kasir..." required>
            </div>

            <div>
                <label for="no_telp" class="block font-medium text-gray-800 mb-1.5">Telepon</label>
                <input type="tel" name="no_telp" id="no_telp"
                       value="<?= htmlspecialchars($kasir['no_telp']) ?>"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan nomor telepon kasir..." required>
            </div>

            <div>
                <label for="alamat" class="block font-medium text-gray-800 mb-1.5">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                          class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none"
                          placeholder="Masukkan alamat kasir..." required><?= htmlspecialchars($kasir['alamat']) ?></textarea>
            </div>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">

                <button type="submit" form="deleteForm"
                        onclick="return confirm('Yakin ingin menghapus data kasir ini?')"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                    Hapus Kasir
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

        <form id="deleteForm" action="../../process/cashier_process.php" method="post" class="hidden">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id_kasir" value="<?= $kasir['id_kasir'] ?>">
        </form>
    </div>

    <script>
        const formKasir = document.getElementById('formKasir');
        const inputTelp = document.getElementById('no_telp');

        inputTelp.addEventListener('input', function () {
            const jumlahAngka = this.value.replace(/\D/g, '').length;
            if (jumlahAngka > 20) {
                alert('Masukan nomor yang benar le');
            }
        });

        formKasir.addEventListener('submit', function (e) {
            const jumlahAngka = inputTelp.value.replace(/\D/g, '').length;
            if (jumlahAngka > 20) {
                e.preventDefault();
                alert('Masukan nomor yang benar le');
                inputTelp.focus();
            }
        });
    </script>

</main>