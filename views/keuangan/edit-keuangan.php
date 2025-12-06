<?php
include_once '../../config/config.php';

// Cek ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect kalau tidak ada id
    header('Location: keuangan.php');
    exit;
}

$id = intval($_GET['id']);

// Ambil data transaksi keuangan dari database
$query = "SELECT * FROM keuangan WHERE id_keuangan = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    // Jika data tidak ditemukan, redirect kembali
    mysqli_stmt_close($stmt);
    header('Location: keuangan.php');
    exit;
}

$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Siapkan nilai untuk form
$tanggal = $row['tanggal'];
$keterangan = $row['keterangan'];
$jenis = $row['jenis'];
$sumber = $row['sumber'];
$jumlah = $row['jumlah'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Keuangan - ERP DKriuk</title>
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
        <h2 class="text-3xl font-bold text-gray-800">✏️ Edit Transaksi Keuangan</h2>
      </section>

      <!-- Card untuk form -->
      <div class="bg-white rounded-xl shadow ring-1 ring-gray-200 p-8">
        


        <!-- Form -->
        <form action="proses-edit-keuangan.php" method="POST" class="space-y-6">
          <!-- Input hidden ID -->
          <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>" />

          <div>
            <label for="tanggal" class="block mb-2 font-semibold text-gray-700">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" required
                   value="<?= htmlspecialchars($tanggal) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" />
          </div>

          <div>
            <label for="keterangan" class="block mb-2 font-semibold text-gray-700">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="4" required
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                      placeholder="Deskripsi transaksi"><?= htmlspecialchars($keterangan) ?></textarea>
          </div>

          <div>
            <label for="jenis" class="block mb-2 font-semibold text-gray-700">Jenis</label>
            <select id="jenis" name="jenis" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
              <option value="pemasukan" <?= (strtolower($jenis) === 'pemasukan') ? 'selected' : '' ?>>Pemasukan</option>
              <option value="pengeluaran" <?= (strtolower($jenis) === 'pengeluaran') ? 'selected' : '' ?>>Pengeluaran</option>
            </select>
          </div>

          <div>
            <label for="sumber" class="block mb-2 font-semibold text-gray-700">Sumber</label>
            <select id="sumber" name="sumber" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
              <option value="pembelian" <?= ($sumber === 'pembelian') ? 'selected' : '' ?>>Pembelian</option>
              <option value="penggajian" <?= ($sumber === 'penggajian') ? 'selected' : '' ?>>Penggajian</option>
              <option value="penjualan" <?= ($sumber === 'penjualan') ? 'selected' : '' ?>>Penjualan</option>
              <option value="lainnya" <?= ($sumber === 'lainnya') ? 'selected' : '' ?>>Lainnya</option>
            </select>
          </div>

          <div>
            <label for="jumlah" class="block mb-2 font-semibold text-gray-700">Jumlah (Rp)</label>
            <input type="number" id="jumlah" name="jumlah" min="0" step="1000" required
                   value="<?= htmlspecialchars($jumlah) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                   placeholder="Masukkan nominal dalam rupiah" />
          </div>

          <!-- Action buttons -->
          <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <a href="keuangan.php" 
               class="text-gray-600 hover:text-gray-800 font-medium transition-all flex items-center">
              ← Kembali 
            </a>
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold">
              💾 Simpan Perubahan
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