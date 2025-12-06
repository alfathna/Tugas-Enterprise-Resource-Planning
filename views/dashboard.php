<?php
session_start();
require_once '../config/config.php'; // sesuaikan path config.php

// Pastikan user sudah login (simple cek session)
if (!isset($_SESSION['id_user'])) {
    header('Location: ../login.php');
    exit;
}

// Ambil nama karyawan dari session user
$nama_pengguna = 'Admin'; // Default fallback
$id_user = $_SESSION['id_user'];

$query = "
    SELECT k.nama 
    FROM users u
    JOIN karyawan k ON u.id_karyawan = k.id_karyawan
    WHERE u.id_user = $id_user
";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    $nama_pengguna = $row['nama'];
}

// 1. Total Penjualan Bulan Ini
$total_penjualan = 0;
if ($result = $conn->query("CALL sp_total_penjualan_bulan_ini()")) {
    $row = $result->fetch_assoc();
    $total_penjualan = $row['total_penjualan'] ?? 0;
    $result->close();
    $conn->next_result();
}

// 2. Total Produk Terjual Bulan Ini
$total_produk_terjual = 0;
if ($result = $conn->query("CALL sp_total_produk_terjual_bulan_ini()")) {
    $row = $result->fetch_assoc();
    $total_produk_terjual = $row['total_produk_terjual'] ?? 0;
    $result->close();
    $conn->next_result();
}

// 3. Saldo Kas Saat Ini
$saldo_kas = 0;
if ($result = $conn->query("CALL sp_saldo_kas_saat_ini()")) {
    $row = $result->fetch_assoc();
    $saldo_kas = $row['saldo_kas'] ?? 0;
    $result->close();
    $conn->next_result();
}

// 4. Top Produk Terlaris Bulan Ini (top 3)
$top_produk = [];
if ($result = $conn->query("CALL sp_top_produk_terlaris_bulan_ini()")) {
    while ($row = $result->fetch_assoc()) {
        $top_produk[] = $row;
    }
    $result->close();
    $conn->next_result();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - ERP DKriuk</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-white shadow-md py-4 px-6 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-blue-700">ERP DKriuk</h1>
    <nav>
      <ul class="flex space-x-6 text-gray-700 font-medium">
        <li><a href="#" class="text-blue-700 font-semibold border-b-2 border-blue-700">Dashboard</a></li>
        <li><a href="penjualan/penjualan.php" class="hover:text-blue-600">Penjualan</a></li>
        <li><a href="keuangan/keuangan.php" class="hover:text-blue-600">Keuangan</a></li>
        <li><span class="text-gray-400 cursor-not-allowed" title="Dalam pengembangan">Produksi</span></li>
        <li><span class="text-gray-400 cursor-not-allowed" title="Dalam pengembangan">Penggajian</span></li>
        <li><a href="logout.php" class="hover:text-blue-600">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Main -->
  <main class="flex-grow p-8 max-w-screen-xl mx-auto w-full">

    <!-- Welcome -->
    <section class="mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-1">👋 Selamat datang, <?= htmlspecialchars($nama_pengguna) ?>!</h2>
      <p class="text-gray-600">Ringkasan performa penjualan dan keuangan bulan ini.</p>
    </section>

    <!-- KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-10">
      <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-base font-medium text-gray-600 mb-1">Total Penjualan Bulan Ini</h3>
        <p class="text-3xl font-bold text-blue-700">Rp <?= number_format($total_penjualan, 0, ',', '.') ?></p>
      </div>
      <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-base font-medium text-gray-600 mb-1">Produk Terjual Bulan Ini</h3>
        <p class="text-3xl font-bold text-indigo-600"><?= number_format($total_produk_terjual) ?> pcs</p>
      </div>
      <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-base font-medium text-gray-600 mb-1">Saldo Kas Saat Ini</h3>
        <p class="text-3xl font-bold text-green-600">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></p>
      </div>
    </section>

    <!-- Top Produk -->
    <section class="bg-white rounded-2xl shadow p-6">
      <h3 class="text-xl font-bold text-gray-800 mb-4">🔥 Top Produk Terlaris Bulan Ini</h3>
      <ul class="divide-y divide-gray-200">
        <?php if (count($top_produk) > 0): ?>
          <?php foreach ($top_produk as $produk): ?>
            <li class="flex justify-between items-center py-3 hover:bg-gray-50">
              <span class="font-medium text-gray-700"><?= htmlspecialchars($produk['nama_produk']) ?></span>
              <span class="text-blue-600 font-semibold"><?= number_format($produk['total_terjual']) ?> pcs</span>
            </li>
          <?php endforeach; ?>
        <?php else: ?>
          <li class="py-3 text-gray-500 italic">Belum ada data produk terlaris bulan ini.</li>
        <?php endif; ?>
      </ul>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner py-4 text-center text-gray-500 text-sm">
    © 2025 ERP DKriuk. All rights reserved.
  </footer>

</body>
</html>
