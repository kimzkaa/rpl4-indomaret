<?php
include '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // 1. PROSES TAMBAH DATA
    if ($action === 'add') {
        $nama_kasir = trim($_POST['nama_kasir']);
        $no_telp    = trim($_POST['no_telp']);
        $alamat     = trim($_POST['alamat']);

        $stmt = mysqli_prepare($conn, "INSERT INTO tabel_kasir (nama_kasir, no_telp, alamat) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama_kasir, $no_telp, $alamat);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    // 2. PROSES EDIT DATA
    } elseif ($action === 'edit') {
        $id_kasir   = (int) $_POST['id_kasir'];
        $nama_kasir = trim($_POST['nama_kasir']);
        $no_telp    = trim($_POST['no_telp']);
        $alamat     = trim($_POST['alamat']);

        $stmt = mysqli_prepare($conn, "UPDATE tabel_kasir SET nama_kasir = ?, no_telp = ?, alamat = ? WHERE id_kasir = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama_kasir, $no_telp, $alamat, $id_kasir);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    // 3. PROSES HAPUS DATA
    } elseif ($action === 'delete') {
        $id_kasir = (int) $_POST['id_kasir'];

        $stmt = mysqli_prepare($conn, "DELETE FROM tabel_kasir WHERE id_kasir = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_kasir);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Arahkan kembali ke halaman daftar kasir setelah proses selesai
header("Location: ../pages/cashier/list.php");
exit;