<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Data Produk</h1>
        <a href="list.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-900 text-white px-4 py-3 text-sm font-semibold">
            Formulir Tambah Produk
        </div>

        <form action="../../process/products_process.php" method="post" class="p-6 space-y-4 text-sm">
            <input type="hidden" name="action" value="add">

            <div>
                <label for="nama_produk" class="block font-medium text-gray-800 mb-1.5">Nama</label>
                <input type="text" name="nama_produk" id="nama_produk"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan nama produk..." required>
            </div>

            <div>
                <label for="harga" class="block font-medium text-gray-800 mb-1.5">Harga</label>
                <input type="number" name="harga" id="harga"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan harga produk..." required>
            </div>

            <div>
                <label for="diskon" class="block font-medium text-gray-800 mb-1.5">Diskon</label>
                <input type="number" name="diskon" id="diskon"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Masukkan diskon (maks 3 digit)..." required>
            </div>

            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                <a href="index.php"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
                    Batal
                </a>
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-pointer">
                    Simpan
                </button>
            </div>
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