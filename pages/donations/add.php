<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/rpl4-indomaret');
include '../../includes/header.php';
?>

<main class="max-w-4xl mx-auto mt-10 px-4 pb-16">

    <!-- Header -->
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Data Donasi</h1>
        <a href="list.php" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <!-- Card Form -->
    <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-900 text-white px-4 py-3 text-sm font-semibold">
            Formulir Tambah Donasi
        </div>

        <form action="../../process/donations_process.php" method="post" class="p-6 space-y-4 text-sm">
            <input type="hidden" name="action" value="add">

            <div>
                <label for="nama_donasi" class="block font-medium text-gray-800 mb-1.5">Program Donasi</label>
                <input type="text" name="nama_donasi" id="nama_donasi"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Contoh: Donasi Peduli Pendidikan..." required>
            </div>

            <div>
                <label for="harga_donasi" class="block font-medium text-gray-800 mb-1.5">Nominal Donasi (Rp)</label>
                <input type="number" name="harga_donasi" id="harga_donasi" min="0"
                       class="w-full px-3.5 py-2 border border-gray-200 rounded-lg text-gray-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       placeholder="Contoh: 500" required>
            </div>

            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                <a href="list.php"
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

</main>