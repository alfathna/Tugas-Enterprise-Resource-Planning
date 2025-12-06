<?php
session_start();
include_once '../../config/config.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Ambil data penjualan
$query = "
    SELECT p.*, p.STATUS AS status_penjualan, k.nama 
    FROM penjualan p
    LEFT JOIN karyawan k ON p.id_karyawan = k.id_karyawan
    WHERE p.id_penjualan = $id
";
$result = mysqli_query($conn, $query);
$penjualan = mysqli_fetch_assoc($result);

// Ambil detail produk
$queryDetail = "
    SELECT dp.*, pr.nama_produk 
    FROM detail_penjualan dp
    JOIN produk pr ON dp.id_produk = pr.id_produk
    WHERE dp.id_penjualan = $id
";
$resultDetail = mysqli_query($conn, $queryDetail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Penjualan - ERP DKriuk</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    
    /* Print styles */
    @media print {
      .no-print { display: none !important; }
      body { background: white !important; }
      .print-content { 
        box-shadow: none !important; 
        border: none !important;
        margin: 0 !important;
        padding: 20px !important;
      }
      .bg-gradient-to-br { background: white !important; }
      .shadow-md, .shadow, .ring-1 { box-shadow: none !important; }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-white shadow-md py-4 px-6 flex justify-between items-center no-print">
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
  <main class="flex-grow p-8 max-w-4xl mx-auto w-full">
    <div class="bg-white p-6 rounded-xl shadow ring-1 ring-gray-200 print-content">
      
      <!-- Print Header (only visible when printing) -->
      <div class="hidden print:block text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">ERP DKriuk</h1>
        <p class="text-gray-600">Laporan Detail Penjualan</p>
        <p class="text-sm text-gray-500">Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
      </div>

      <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">📄 Detail Penjualan</h2>
        
        <!-- Action Buttons -->
        <div class="flex space-x-3 no-print">
          <button id="saveBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
            </svg>
            <span>Simpan PDF</span>
          </button>
          
          <button id="printBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            <span>Print</span>
          </button>
        </div>
      </div>

      <!-- Sales Info -->
      <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <div class="grid grid-cols-2 gap-6 text-sm">
          <div>
            <p class="text-gray-600 font-medium">Tanggal:</p>
            <p class="text-gray-900"><?= htmlspecialchars($penjualan['tanggal'] ?? 'Tidak tersedia') ?></p>
          </div>
          <div>
            <p class="text-gray-600 font-medium">Metode Pembayaran:</p>
            <p class="text-gray-900"><?= htmlspecialchars($penjualan['metode'] ?? 'Tidak tersedia') ?></p>
          </div>
          <div>
            <p class="text-gray-600 font-medium">Status Penjualan:</p>
            <?php
              $status = $penjualan['status_penjualan'] ?? 'Tidak tersedia';
              $status_class = $status === 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
            ?>
            <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $status_class ?>">
              <?= htmlspecialchars($status) ?>
            </span>
          </div>
          <div>
            <p class="text-gray-600 font-medium">Dibuat oleh:</p>
            <p class="text-gray-900"><?= htmlspecialchars($penjualan['nama'] ?? 'Tidak tersedia') ?></p>
          </div>
        </div>
      </div>

      <h3 class="text-lg font-semibold mb-4 flex items-center">
        <span class="mr-2">🛒</span>
        Produk Terjual
      </h3>
      
      <div class="overflow-x-auto">
        <table class="w-full table-auto border border-gray-300 text-sm">
          <thead>
            <tr class="bg-gray-200">
              <th class="border px-3 py-2 text-left">No</th>
              <th class="border px-3 py-2 text-left">Nama Produk</th>
              <th class="border px-3 py-2 text-right">Jumlah</th>
              <th class="border px-3 py-2 text-right">Harga</th>
              <th class="border px-3 py-2 text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Reset pointer hasil query
            mysqli_data_seek($resultDetail, 0);
            $no = 1;
            $total = 0;
            while ($row = mysqli_fetch_assoc($resultDetail)) :
              $subtotal = $row['jumlah'] * $row['harga'];
              $total += $subtotal;
            ?>
            <tr class="hover:bg-gray-50">
              <td class="border px-3 py-2"><?= $no++ ?></td>
              <td class="border px-3 py-2"><?= htmlspecialchars($row['nama_produk']) ?></td>
              <td class="border px-3 py-2 text-right"><?= $row['jumlah'] ?></td>
              <td class="border px-3 py-2 text-right">Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
              <td class="border px-3 py-2 text-right">Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
          <tfoot>
            <tr class="bg-blue-50 font-bold text-blue-800">
              <td colspan="4" class="text-right px-3 py-3 border text-lg">TOTAL</td>
              <td class="text-right px-3 py-3 border text-lg">Rp<?= number_format($total, 0, ',', '.') ?></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="mt-6 no-print">
        <a href="penjualan.php" class="text-blue-600 hover:underline flex items-center">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
          </svg>
          Kembali ke Daftar Penjualan
        </a>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner py-4 text-center text-gray-500 text-sm no-print">
    © 2025 ERP DKriuk. All rights reserved.
  </footer>

  <!-- JavaScript for Print and Save functionality -->
  <script>
    // Print functionality
    document.getElementById('printBtn').addEventListener('click', function() {
      window.print();
    });

    // Save as PDF functionality
    document.getElementById('saveBtn').addEventListener('click', function() {
      // Create filename with current date and sales ID
      const salesId = '<?= $penjualan["id_penjualan"] ?? "unknown" ?>';
      const currentDate = new Date().toISOString().slice(0, 10);
      const filename = `Detail-Penjualan-${salesId}-${currentDate}.pdf`;
      
      // Show loading state
      const btn = this;
      const originalHTML = btn.innerHTML;
      btn.innerHTML = `
        <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        <span>Menyimpan...</span>
      `;
      btn.disabled = true;

      // Use browser's built-in print to PDF
      setTimeout(() => {
        window.print();
        
        // Reset button after a delay
        setTimeout(() => {
          btn.innerHTML = originalHTML;
          btn.disabled = false;
        }, 2000);
      }, 100);
    });

    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
      // Ctrl/Cmd + P for print
      if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        document.getElementById('printBtn').click();
      }
      
      // Ctrl/Cmd + S for save
      if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        document.getElementById('saveBtn').click();
      }
    });

    // Show notification for keyboard shortcuts
    document.addEventListener('DOMContentLoaded', function() {
      // Add tooltip for keyboard shortcuts
      const printBtn = document.getElementById('printBtn');
      const saveBtn = document.getElementById('saveBtn');
      
      printBtn.title = 'Print (Ctrl+P)';
      saveBtn.title = 'Simpan PDF (Ctrl+S)';
    });
  </script>
</body>
</html>