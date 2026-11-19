<?php
include '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // 1. PROSES TAMBAH DATA
    if ($action === 'add') {
        $nama_produk = trim($_POST['nama_produk']);
        $harga        = (float) $_POST['harga'];
        $diskon         = (int) $_POST['diskon'];

        $stmt = mysqli_prepare($conn, "INSERT INTO tabel_produk (nama_produk, harga, diskon) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama_produk, $harga, $diskon);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    // 2. PROSES EDIT DATA
    } elseif ($action === 'edit') {
        $id_produk   = (int) $_POST['id_produk'];
        $nama_produk = trim($_POST['nama_produk']);
        $harga        = (float) $_POST['harga'];
        $diskon         = (int) $_POST['diskon'];

        $stmt = mysqli_prepare($conn, "UPDATE tabel_produk SET nama_produk = ?, harga = ?, diskon = ? WHERE id_produk = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama_produk, $harga, $diskon, $id_produk);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    // 3. PROSES HAPUS DATA
    } elseif ($action === 'delete') {
        $id_produk = (int) $_POST['id_produk'];

        $stmt = mysqli_prepare($conn, "DELETE FROM tabel_produk WHERE id_produk = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_produk);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Arahkan kembali ke halaman daftar produk setelah proses selesai
header("Location: ../pages/products/list.php");
exit;