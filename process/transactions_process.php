<?php
include '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add') {
        $kode_transaksi    = trim($_POST['kode_transaksi']);
        $tanggal_transaksi = $_POST['tanggal_transaksi'];
        $no_order          = trim($_POST['no_order']);
        $total             = (float) $_POST['total'];
        $qris              = (float) $_POST['QRIS'];
        $tunai             = (int) $_POST['tunai'];
        $kembalian         = (int) $_POST['kembalian'];
        
        // Jika id_donasi kosong, simpan sebagai NULL
        $id_donasi = !empty($_POST['id_donasi']) ? (int) $_POST['id_donasi'] : null;

        $sql = "INSERT INTO tabel_transaksi 
                (kode_transaksi, tanggal_transaksi, no_order, total, QRIS, tunai, kembalian, id_donasi) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssddiii",
            $kode_transaksi,
            $tanggal_transaksi,
            $no_order,
            $total,
            $qris,
            $tunai,
            $kembalian,
            $id_donasi
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    } elseif ($action === 'delete') {
        $kode_transaksi = trim($_POST['kode_transaksi']);

        $stmt = mysqli_prepare($conn, "DELETE FROM tabel_transaksi WHERE kode_transaksi = ?");
        mysqli_stmt_bind_param($stmt, "s", $kode_transaksi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: ../pages/transactions/list.php");
exit;