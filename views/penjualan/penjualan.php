<?php
session_start();
require_once '../../config/config.php'; 

// Cek login dan hak akses (asumsi admin/karyawan sudah login)
if (!isset($_SESSION['id_user'])) {
    header('Location: ../login.php');
    exit;
}

// Ambil data penjualan dari VIEW
$query = "SELECT * FROM view_penjualan_summary ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Penjualan - ERP DKriuk</title>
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
        <li><a href="../dashboard.php" class="hover:text-blue-600">Dashboard</a></li>
        <li><a href="penjualan.php" class="text-blue-700 font-semibold border-b-2 border-blue-700">Penjualan</a></li>
        <li><a href="../keuangan/keuangan.php" class="hover:text-blue-600">Keuangan</a></li>
        <li><span class="text-gray-400 cursor-not-allowed" title="Dalam pengembangan">Produksi</span></li>
        <li><span class="text-gray-400 cursor-not-allowed" title="Dalam pengembangan">Penggajian</span></li>
        <li><a href="../logout.php" class="hover:text-blue-600">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Main content -->
  <main class="flex-grow p-8 max-w-screen-2xl mx-auto w-full">
    <?php if (isset($_GET['hapus']) && $_GET['hapus'] === 'success'): ?>
      <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded-md shadow">
        ✅ Data penjualan berhasil dihapus.
      </div>
    <?php endif; ?>

    <!-- Judul halaman dan tombol tambah -->
    <section class="mb-6 flex justify-between items-center">
      <h2 class="text-3xl font-bold text-gray-800">📦 Data Penjualan</h2>
      <a href="tambah-penjualan.php" 
         class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition-all">
         + Tambah Penjualan
      </a>
    </section>

    <!-- Tabel penjualan -->
    <div class="overflow-x-auto bg-white rounded-xl shadow ring-1 ring-gray-200 p-6">
      <table class="min-w-[1100px] w-full text-sm text-gray-700 text-left">
        <thead class="bg-blue-50 text-blue-700 font-semibold text-sm uppercase tracking-wide">
          <tr>
            <th class="py-3 px-4">No</th>
            <th class="py-3 px-4">Tanggal</th>
            <th class="py-3 px-4">Produk</th>
            <th class="py-3 px-4">Jumlah</th>
            <th class="py-3 px-4">Total (Rp)</th>
            <th class="py-3 px-4">Metode</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
              $total_rp = number_format($row['total_harga'], 0, ',', '.');
              $status_class = $row['STATUS'] === 'Selesai'
                ? 'bg-green-100 text-green-700'
                : 'bg-yellow-100 text-yellow-700';

              echo "<tr class='hover:bg-gray-50'>";
              echo "<td class='py-3 px-4 font-medium'>{$no}</td>";
              echo "<td class='py-3 px-4'>{$row['tanggal']}</td>";
              echo "<td class='py-3 px-4'>{$row['nama_produk']}</td>";
              echo "<td class='py-3 px-4'>{$row['total_jumlah']}</td>";
              echo "<td class='py-3 px-4 font-semibold text-blue-800'>Rp {$total_rp}</td>";
              echo "<td class='py-3 px-4'>{$row['metode']}</td>";
              echo "<td class='py-3 px-4'><span class='px-2 py-1 rounded-full text-xs font-semibold {$status_class}'>{$row['STATUS']}</span></td>";
              echo "<td class='py-3 px-4 flex flex-wrap gap-2'>";
              echo "<a href='detail-penjualan.php?id={$row['id_penjualan']}' class='text-blue-600 hover:underline'>Detail</a>";
              echo "<a href='edit-penjualan.php?id={$row['id_penjualan']}' class='text-yellow-600 hover:underline'>Edit</a>";
              echo "<a href='hapus-penjualan.php?id={$row['id_penjualan']}' onclick=\"return confirm('Yakin ingin menghapus penjualan ini?')\" class='text-red-600 hover:underline'>Hapus</a>";
              echo "</td>";
              echo "</tr>";

              $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner py-4 text-center text-gray-500 text-sm">
    © 2025 ERP DKriuk. All rights reserved.
  </footer>

</body>
</html>

