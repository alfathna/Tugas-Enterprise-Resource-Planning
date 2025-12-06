<?php
session_start();
require_once '../../config/config.php'; 

// Cek login dan hak akses (asumsi admin/karyawan sudah login)
if (!isset($_SESSION['id_user'])) {
    header('Location: ../login.php');
    exit;
}

// Query dengan LEFT JOIN ke penjualan untuk ambil id_penjualan (jika ada)
$query = "SELECT k.*, p.id_penjualan AS id_penjualan_link 
          FROM keuangan k
          LEFT JOIN penjualan p ON k.id_penjualan = p.id_penjualan
          ORDER BY k.tanggal DESC";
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
  <title>Keuangan - ERP DKriuk</title>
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
        <li><a href="../penjualan/penjualan.php" class="hover:text-blue-600">Penjualan</a></li>
        <li><a href="keuangan.php" class="text-blue-700 font-semibold border-b-2 border-blue-700">Keuangan</a></li>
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
        ✅ Data keuangan berhasil dihapus.
      </div>
    <?php endif; ?>

    <!-- Judul halaman dan tombol tambah -->
    <section class="mb-6 flex justify-between items-center">
      <h2 class="text-3xl font-bold text-gray-800">💰 Data Keuangan</h2>
      <a href="tambah-keuangan.php" 
         class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition-all">
         + Tambah Transaksi
      </a>
    </section>

    <!-- Tabel keuangan -->
    <div class="overflow-x-auto bg-white rounded-xl shadow ring-1 ring-gray-200 p-6">
      <table class="min-w-[1100px] w-full text-sm text-gray-700 text-left">
        <thead class="bg-blue-50 text-blue-700 font-semibold text-sm uppercase tracking-wide">
          <tr>
            <th class="py-3 px-4">No</th>
            <th class="py-3 px-4">Tanggal</th>
            <th class="py-3 px-4">Keterangan</th>
            <th class="py-3 px-4">Jenis</th>
            <th class="py-3 px-4">Sumber</th>
            <th class="py-3 px-4">Jumlah (Rp)</th>
            <th class="py-3 px-4">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php
          $no = 1;
          if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
              $jenis = $row['jenis'];
              $sumber = strtolower($row['sumber']);
              $id_keuangan = $row['id_keuangan'];
              $jumlah_rp = number_format($row['jumlah'], 0, ',', '.');

              // Status class untuk jenis transaksi
              $jenis_class = $jenis === 'Pemasukan'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700';

              // Tentukan link edit
              if ($jenis === 'Pemasukan' && $sumber === 'penjualan' && !empty($row['id_penjualan_link'])) {
                  $edit_link = "../penjualan/edit-penjualan.php?id=" . $row['id_penjualan_link'];
              } else {
                  $edit_link = "edit-keuangan.php?id=" . $id_keuangan;
              }

              echo "<tr class='hover:bg-gray-50'>";
              echo "<td class='py-3 px-4 font-medium'>{$no}</td>";
              echo "<td class='py-3 px-4'>{$row['tanggal']}</td>";
              echo "<td class='py-3 px-4'>" . htmlspecialchars($row['keterangan']) . "</td>";
              echo "<td class='py-3 px-4'><span class='px-2 py-1 rounded-full text-xs font-semibold {$jenis_class}'>{$jenis}</span></td>";
              echo "<td class='py-3 px-4'>" . htmlspecialchars($row['sumber']) . "</td>";
              echo "<td class='py-3 px-4 font-semibold text-blue-800'>Rp {$jumlah_rp}</td>";
              echo "<td class='py-3 px-4 flex flex-wrap gap-2'>";
              echo "<a href='detail-keuangan.php?id={$id_keuangan}' class='text-blue-600 hover:underline'>Detail</a>";
              echo "<a href='{$edit_link}' class='text-yellow-600 hover:underline'>Edit</a>";
              echo "<a href='hapus-keuangan.php?id={$id_keuangan}' onclick=\"return confirm('Yakin ingin menghapus data ini?')\" class='text-red-600 hover:underline'>Hapus</a>";
              echo "</td>";
              echo "</tr>";

              $no++;
            endwhile;
          else:
          ?>
          <tr>
            <td colspan="7" class="text-center py-4 text-gray-500">Belum ada data keuangan.</td>
          </tr>
          <?php endif; ?>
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