<?php
session_start();
require_once '../../config/config.php';

// Cek apakah user login
if (!isset($_SESSION['id_user'])) {
    header('Location: ../login.php');
    exit;
}

// Pastikan ada parameter ID di URL
if (!isset($_GET['id'])) {
    header('Location: penjualan.php');
    exit;
}

$id_penjualan = intval($_GET['id']);

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // Hapus dari detail_penjualan terlebih dahulu (FK)
    $query1 = "DELETE FROM detail_penjualan WHERE id_penjualan = ?";
    $stmt1 = mysqli_prepare($conn, $query1);
    mysqli_stmt_bind_param($stmt1, 'i', $id_penjualan);
    mysqli_stmt_execute($stmt1);

    // Hapus dari penjualan
    $query2 = "DELETE FROM penjualan WHERE id_penjualan = ?";
    $stmt2 = mysqli_prepare($conn, $query2);
    mysqli_stmt_bind_param($stmt2, 'i', $id_penjualan);
    mysqli_stmt_execute($stmt2);

    // Commit jika berhasil
    mysqli_commit($conn);
    mysqli_stmt_close($stmt1);
    mysqli_stmt_close($stmt2);

    header('Location: penjualan.php?hapus=success');
    exit;

} catch (Exception $e) {
    // Rollback jika gagal
    mysqli_rollback($conn);
    echo "Gagal menghapus data: " . $e->getMessage();
}
?>
