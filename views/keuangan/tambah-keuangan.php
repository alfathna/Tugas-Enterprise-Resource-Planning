<?php
include_once '../../config/config.php';

$pesan_sukses = '';
$pesan_error = '';

// Ambil saldo kas saat ini
$query_saldo = "SELECT 
  SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) -
  SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) AS saldo 
  FROM keuangan";
$result_saldo = $conn->query($query_saldo);
$saldo = 0;
if ($result_saldo && $row = $result_saldo->fetch_assoc()) {
  $saldo = (int)$row['saldo'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal = $_POST['tanggal'];
  $keterangan = $_POST['keterangan'];
  $jenis = $_POST['jenis'];
  $sumber = $_POST['sumber'];
  $jumlah = (int)$_POST['jumlah'];

  if ($sumber === 'penjualan') {
    $pesan_error = "Transaksi dengan sumber 'penjualan' harus ditambahkan melalui form penjualan.";
  } elseif ($jenis === 'pengeluaran' && $jumlah > $saldo) {
    $pesan_error = "Jumlah pengeluaran melebihi saldo kas saat ini (Rp " . number_format($saldo, 0, ',', '.') . ").";
  } else {
    $stmt = $conn->prepare("INSERT INTO keuangan (tanggal, keterangan, jenis, sumber, jumlah) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $tanggal, $keterangan, $jenis, $sumber, $jumlah);

    if ($stmt->execute()) {
      $pesan_sukses = "Transaksi keuangan berhasil ditambahkan.";
      // Perbarui saldo setelah input berhasil
      $saldo = $jenis === 'pemasukan' ? $saldo + $jumlah : $saldo - $jumlah;
    } else {
      $pesan_error = "Gagal menambahkan transaksi: " . $conn->error;
    }

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tambah Transaksi Keuangan - ERP DKriuk</title>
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
    <div class="max-w-2xl mx-auto">
      
      <!-- Judul halaman -->
      <section class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">💰 Tambah Transaksi Keuangan</h2>
      </section>

      <!-- Alert Messages -->
      <?php if ($pesan_sukses): ?>
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded-md shadow">
          ✅ <?= $pesan_sukses ?>
        </div>
      <?php elseif ($pesan_error): ?>
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-300 text-red-800 rounded-md shadow">
          ❌ <?= $pesan_error ?>
        </div>
      <?php endif; ?>

      <!-- Card untuk form -->
      <div class="bg-white rounded-xl shadow ring-1 ring-gray-200 p-8">
        
        <!-- Saldo Kas -->
        <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-lg p-6 mb-8">
          <p class="text-gray-700 font-medium text-sm uppercase tracking-wide mb-2">Saldo Kas Saat Ini</p>
          <p class="text-3xl font-bold text-green-600">Rp <?= number_format($saldo, 0, ',', '.') ?></p>
        </div>

        <!-- Form -->
        <form action="" method="POST" class="space-y-6">
          <div>
            <label for="tanggal" class="block mb-2 font-semibold text-gray-700">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" />
          </div>

          <div>
            <label for="keterangan" class="block mb-2 font-semibold text-gray-700">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="4" required
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                      placeholder="Deskripsi transaksi, misal: Pembayaran supplier bahan baku"></textarea>
          </div>

          <div>
            <label for="jenis" class="block mb-2 font-semibold text-gray-700">Jenis</label>
            <select id="jenis" name="jenis" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
              <option value="" disabled selected>Pilih jenis transaksi</option>
              <option value="pemasukan">Pemasukan</option>
              <option value="pengeluaran">Pengeluaran</option>
            </select>
          </div>

          <div>
            <label for="sumber" class="block mb-2 font-semibold text-gray-700">Sumber</label>
            <select id="sumber" name="sumber" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
              <option value="" disabled selected>Pilih sumber transaksi</option>
              <option value="pembelian">Pembelian</option>
              <option value="penggajian">Penggajian</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>

          <div>
            <label for="jumlah" class="block mb-2 font-semibold text-gray-700">Jumlah (Rp)</label>
            <input type="number" id="jumlah" name="jumlah" min="0" step="1000" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                   placeholder="Masukkan nominal dalam rupiah" />
          </div>

          <!-- Action buttons -->
          <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <a href="keuangan.php" 
               class="text-gray-600 hover:text-gray-800 font-medium transition-all flex items-center">
              ← Kembali ke Daftar Keuangan
            </a>
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold">
              💾 Simpan Transaksi
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner py-4 text-center text-gray-500 text-sm">
    © 2025 ERP DKriuk. All rights reserved.
  </footer>

</body>
</html>