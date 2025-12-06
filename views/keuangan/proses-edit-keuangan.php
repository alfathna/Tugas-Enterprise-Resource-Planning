<?php
// proses-edit-keuangan.php

// Include koneksi database
include_once '../../config/config.php';

// Cek request method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form edit
    $id = intval($_POST['id']);
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jenis = $_POST['jenis'];
    $sumber = $_POST['sumber'];
    $jumlah = $_POST['jumlah'];

    // Validasi sederhana: pastikan semua field tidak kosong
    if (empty($tanggal) || empty($keterangan) || empty($jenis) || empty($sumber) || empty($jumlah)) {
        // Redirect kembali ke halaman edit dengan pesan error (bisa dikembangkan)
        header('Location: edit-keuangan.php?id=' . $id . '&error=empty_fields');
        exit;
    }

    // Prepare query update keuangan
    $query = "UPDATE keuangan SET tanggal = ?, keterangan = ?, jenis = ?, sumber = ?, jumlah = ? WHERE id_keuangan = ?";
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        die("Gagal menyiapkan query: " . mysqli_error($conn));
    }

    // Bind parameter: s = string, d = double (float), i = integer
    mysqli_stmt_bind_param($stmt, "ssssdi", $tanggal, $keterangan, $jenis, $sumber, $jumlah, $id);

    // Eksekusi query
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        // Redirect ke halaman daftar keuangan dengan pesan sukses
        header('Location: keuangan.php?update=success');
        exit;
    } else {
        mysqli_stmt_close($stmt);
        // Redirect kembali ke form edit dengan pesan gagal
        header('Location: edit-keuangan.php?id=' . $id . '&error=failed_update');
        exit;
    }
} else {
    // Jika akses bukan POST, redirect ke halaman daftar keuangan
    header('Location: keuangan.php');
    exit;
}
