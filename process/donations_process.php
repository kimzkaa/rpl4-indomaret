<?php
include '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add') {
        $nama_donasi   = trim($_POST['nama_donasi']);
        $harga_donasi = (int) $_POST['harga_donasi'];

        $stmt = mysqli_prepare($conn, "INSERT INTO tabel_donasi (nama_donasi, harga_donasi) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "si", $nama_donasi, $harga_donasi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    } elseif ($action === 'edit') {
        $id_donasi     = (int) $_POST['id_donasi'];
        $nama_donasi   = trim($_POST['nama_donasi']);
        $harga_donasi = (int) $_POST['harga_donasi'];

        $stmt = mysqli_prepare($conn, "UPDATE tabel_donasi SET nama_donasi = ?, harga_donasi = ? WHERE id_donasi = ?");
        mysqli_stmt_bind_param($stmt, "sis", $nama_donasi, $harga_donasi, $id_donasi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    } elseif ($action === 'delete') {
        $id_donasi = (int) $_POST['id_donasi'];

        $stmt = mysqli_prepare($conn, "DELETE FROM tabel_donasi WHERE id_donasi = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_donasi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: ../pages/donations/list.php");
exit;