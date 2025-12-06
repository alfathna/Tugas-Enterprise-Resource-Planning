<?php
// Koneksi database
include_once '../../config/config.php';

// Ambil ID keuangan dari URL
$id_keuangan = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query ambil data keuangan
$query = mysqli_query($conn, "SELECT * FROM keuangan WHERE id_keuangan = $id_keuangan");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
  echo "<script>alert('Data keuangan tidak ditemukan.'); window.location.href='keuangan.php';</script>";
  exit;
}

// Format tanggal dan rupiah
function formatRupiah($angka) {
  return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatTanggal($tanggal) {
  return date('d F Y', strtotime($tanggal));
}

// Warna untuk jenis transaksi
$jenis_class = strtolower($data['jenis']) === 'pemasukan' 
  ? 'bg-green-100 text-green-700' 
  : 'bg-red-100 text-red-700';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Keuangan - ERP DKriuk</title>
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

  <!-- Main Content -->
  <main class="flex-grow p-8 max-w-screen-2xl mx-auto w-full">
    <div class="max-w-4xl mx-auto">

      <!-- Judul halaman -->
      <section class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">📋 Detail Transaksi Keuangan</h2>
      </section>

      <!-- Card untuk detail -->
      <div class="bg-white rounded-xl shadow ring-1 ring-gray-200 p-8">
        
        <!-- Header card dengan ID dan tanggal -->
        <div class="flex justify-between items-start mb-8 pb-6 border-b border-gray-200">
          <div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Transaksi #<?= $id_keuangan ?></h3>
            <p class="text-gray-600">Dibuat pada <?= formatTanggal($data['tanggal']) ?></p>
          </div>
          <div class="text-right">
            <span class="px-4 py-2 rounded-full text-sm font-semibold <?= $jenis_class ?>">
              <?= ucfirst($data['jenis']) ?>
            </span>
          </div>
        </div>

        <!-- Detail Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
          
          <!-- Kolom kiri -->
          <div class="space-y-6">
            <div class="bg-gray-50 rounded-lg p-6">
              <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-3">Informasi Dasar</h4>
              
              <div class="space-y-4">
                <div>
                  <p class="text-sm font-medium text-gray-500 mb-1">Tanggal Transaksi</p>
                  <p class="text-lg font-semibold text-gray-800"><?= formatTanggal($data['tanggal']) ?></p>
                </div>
                
                <div>
                  <p class="text-sm font-medium text-gray-500 mb-1">Sumber Transaksi</p>
                  <p class="text-lg font-semibold text-gray-800 capitalize"><?= htmlspecialchars($data['sumber']) ?></p>
                </div>
              </div>
            </div>
          </div>

          <!-- Kolom kanan -->
          <div class="space-y-6">
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-6">
              <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-3">Nilai Transaksi</h4>
              
              <div class="space-y-4">
                <div>
                  <p class="text-sm font-medium text-gray-500 mb-1">Jenis</p>
                  <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold <?= $jenis_class ?>">
                    <?= ucfirst($data['jenis']) ?>
                  </span>
                </div>
                
                <div>
                  <p class="text-sm font-medium text-gray-500 mb-1">Jumlah</p>
                  <p class="text-3xl font-bold text-blue-600"><?= formatRupiah($data['jumlah']) ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Keterangan -->
        <div class="bg-gray-50 rounded-lg p-6 mb-8">
          <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-3">Keterangan</h4>
          <div class="bg-white rounded-md p-4 border border-gray-200">
            <p class="text-gray-800 leading-relaxed"><?= nl2br(htmlspecialchars($data['keterangan'])) ?></p>
          </div>
        </div>

        <!-- Action buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
          <a href="keuangan.php" 
             class="text-gray-600 hover:text-gray-800 font-medium transition-all flex items-center">
            ← Kembali 
          </a>
          <div class="flex gap-3">
            <a href="edit-keuangan.php?id=<?= $id_keuangan ?>" 
               class="bg-yellow-500 text-white px-6 py-3 rounded-lg shadow hover:bg-yellow-600 transition-all font-semibold">
              ✏️ Edit Transaksi
            </a>
            <a href="hapus-keuangan.php?id=<?= $id_keuangan ?>" 
               onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
               class="bg-red-500 text-white px-6 py-3 rounded-lg shadow hover:bg-red-600 transition-all font-semibold">
              🗑️ Hapus Transaksi
            </a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner py-4 text-center text-gray-500 text-sm">
    © 2025 ERP DKriuk. All rights reserved.
  </footer>

</body>
</html>