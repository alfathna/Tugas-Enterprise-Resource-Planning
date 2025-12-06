<?php
include_once '../../config/config.php';

if (isset($_GET['id'])) {
    $id_keuangan = $_GET['id'];

    // Query delete
    $query = "DELETE FROM keuangan WHERE id_keuangan = $id_keuangan";
    if (mysqli_query($conn, $query)) {
        // Berhasil hapus, kembali ke halaman keuangan
        header("Location: keuangan.php?status=sukses");
        exit;
    } else {
        // Gagal hapus
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
