<?php
include '../../config/config.php';

if (!isset($_GET['id'])) {
    header("Location: penjualan.php");
    exit;
}

$id_penjualan = (int)$_GET['id'];
$error = "";

// Ambil data penjualan sesuai id
$penjualan = mysqli_query($conn, "SELECT * FROM penjualan WHERE id_penjualan = $id_penjualan");
$data = mysqli_fetch_assoc($penjualan);

// Jika data tidak ditemukan, redirect
if (!$data) {
    header("Location: penjualan.php");
    exit;
}

// Ambil data karyawan untuk dropdown
$karyawanResult = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY nama ASC");

// Ambil semua produk untuk dropdown
$produkResult = mysqli_query($conn, "SELECT id_produk, nama_produk, harga FROM produk ORDER BY nama_produk ASC");

// Siapkan opsi produk untuk JS
$produkOptions = "";
$produkHarga = [];
while ($row = mysqli_fetch_assoc($produkResult)) {
    $produkOptions .= "<option value='{$row['id_produk']}' data-harga='{$row['harga']}'>" . htmlspecialchars($row['nama_produk']) . "</option>";
    $produkHarga[$row['id_produk']] = $row['harga'];
}

// Ambil detail produk terjual
$detail = mysqli_query($conn, "
    SELECT dp.*, p.nama_produk 
    FROM detail_penjualan dp 
    JOIN produk p ON dp.id_produk = p.id_produk 
    WHERE dp.id_penjualan = $id_penjualan
");

$detailData = [];
while ($d = mysqli_fetch_assoc($detail)) {
    $detailData[] = $d;
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $metode = $_POST['metode'];
    $status = $_POST['status'];
    $id_karyawan = (int)$_POST['id_karyawan'];

    $produk = $_POST['produk'] ?? [];
    $jumlah = $_POST['jumlah'] ?? [];

    if (!$tanggal || !$metode || !$status || !$id_karyawan || count($produk) === 0) {
        $error = "Semua field harus diisi dengan benar.";
    } else {
        $conn->begin_transaction();
        try {
            // Hitung total dari detail
            $total = 0;
            foreach ($produk as $i => $id_produk) {
                $id_produk = (int)$id_produk;
                $jml = (int)$jumlah[$i];
                $harga_satuan = $produkHarga[$id_produk] ?? 0;
                $total += $harga_satuan * $jml;
            }

            // Update tabel penjualan
            $stmt = $conn->prepare("UPDATE penjualan SET tanggal = ?, metode = ?, STATUS = ?, id_karyawan = ?, total = ? WHERE id_penjualan = ?");
            $stmt->bind_param("ssssdi", $tanggal, $metode, $status, $id_karyawan, $total, $id_penjualan);
            $stmt->execute();
            $stmt->close();

            // Hapus data detail lama
            $conn->query("DELETE FROM detail_penjualan WHERE id_penjualan = $id_penjualan");

            // Masukkan data detail baru
            $stmtDet = $conn->prepare("INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, harga) VALUES (?, ?, ?, ?)");
            foreach ($produk as $i => $id_produk) {
                $id_produk = (int)$id_produk;
                $jml = (int)$jumlah[$i];
                $harga_satuan = $produkHarga[$id_produk] ?? 0;

                if ($id_produk && $jml > 0) {
                    $stmtDet->bind_param("iiii", $id_penjualan, $id_produk, $jml, $harga_satuan);
                    $stmtDet->execute();
                }
            }
            $stmtDet->close();

            $conn->commit();
            header("Location: penjualan.php?success=1");
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Terjadi kesalahan saat mengupdate data: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Penjualan - ERP DKriuk</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
  <script>
    const produkOptions = `<?= $produkOptions ?>`;
    const produkHarga = <?= json_encode($produkHarga) ?>;
    const detailData = <?= json_encode($detailData) ?>;
    let produkCount = 0;

    function tambahProduk(existingData = null) {
        produkCount++;
        const container = document.getElementById('produkContainer');

        const div = document.createElement('div');
        div.classList.add('grid', 'grid-cols-12', 'gap-4', 'mb-4', 'items-end', 'bg-gray-50', 'p-4', 'rounded-xl');
        div.id = `produkRow${produkCount}`;

        div.innerHTML = `
            <div class="col-span-5">
                <label class="block text-sm font-medium text-gray-600 mb-2" for="produk${produkCount}">Produk</label>
                <select name="produk[]" id="produk${produkCount}" required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    onchange="updateHarga(${produkCount})">
                    <option value="">-- Pilih Produk --</option>
                    ${produkOptions}
                </select>
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-600 mb-2" for="jumlah${produkCount}">Jumlah</label>
                <input type="number" name="jumlah[]" id="jumlah${produkCount}" min="1" value="1" required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    oninput="updateHarga(${produkCount})" />
            </div>
            <div class="col-span-3">
                <label class="block text-sm font-medium text-gray-600 mb-2">Harga (Rp)</label>
                <input type="text" id="harga${produkCount}" readonly
                    class="w-full bg-gray-100 border border-gray-300 rounded-lg p-3 cursor-not-allowed text-gray-600" />
            </div>
            <div class="col-span-2 flex justify-center">
                <button type="button" onclick="hapusProduk(${produkCount})"
                    class="bg-red-100 hover:bg-red-200 text-red-600 rounded-lg p-2 transition duration-200 font-bold text-lg">
                    ✕
                </button>
            </div>
        `;

        container.appendChild(div);

        // Set existing data if provided
        if (existingData) {
            document.getElementById(`produk${produkCount}`).value = existingData.id_produk;
            document.getElementById(`jumlah${produkCount}`).value = existingData.jumlah;
            updateHarga(produkCount);
        }
    }

    function hapusProduk(id) {
        const el = document.getElementById(`produkRow${id}`);
        if (el) el.remove();
        hitungTotal();
    }

    function updateHarga(id) {
        const produkSelect = document.getElementById(`produk${id}`);
        const jumlahInput = document.getElementById(`jumlah${id}`);
        const hargaInput = document.getElementById(`harga${id}`);

        const produkId = produkSelect.value;
        const jumlah = parseInt(jumlahInput.value) || 0;
        const hargaSatuan = produkHarga[produkId] || 0;

        const hargaTotal = hargaSatuan * jumlah;
        hargaInput.value = hargaTotal.toLocaleString('id-ID');

        hitungTotal();
    }

    function hitungTotal() {
        let total = 0;
        for (let i = 1; i <= produkCount; i++) {
            const hargaInput = document.getElementById(`harga${i}`);
            if (hargaInput) {
                const val = hargaInput.value.replace(/\./g, '').replace(/,/g, '');
                total += parseInt(val) || 0;
            }
        }
        document.getElementById('totalBayar').textContent = total.toLocaleString('id-ID');
    }

    window.onload = () => {
        // Load existing detail data
        detailData.forEach(detail => {
            tambahProduk(detail);
        });
        
        // If no existing data, add one empty row
        if (detailData.length === 0) {
            tambahProduk();
        }
    }
  </script>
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

  <!-- Main -->
  <main class="flex-grow p-8 max-w-screen-xl mx-auto w-full">

    <!-- Page Title -->
    <section class="mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-1">✏️ Edit Penjualan</h2>
      <p class="text-gray-600">Perbarui data transaksi penjualan yang sudah ada.</p>
    </section>

    <!-- Error Alert -->
    <?php if ($error): ?>
      <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl">
        <div class="flex">
          <div class="flex-shrink-0">
            <span class="text-red-400">⚠️</span>
          </div>
          <div class="ml-3">
            <p class="text-sm font-medium"><?= htmlspecialchars($error) ?></p>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl shadow p-8">
      <form method="POST" class="space-y-6">
        
        <!-- Basic Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="tanggal" class="block text-sm font-medium text-gray-600 mb-2">Tanggal Penjualan</label>
            <input type="date" name="tanggal" id="tanggal" required value="<?= htmlspecialchars($data['tanggal']) ?>"
              class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          </div>

          <div>
            <label for="id_karyawan" class="block text-sm font-medium text-gray-600 mb-2">Karyawan</label>
            <select name="id_karyawan" id="id_karyawan" required
              class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              <option value="">-- Pilih Karyawan --</option>
              <?php while ($row = mysqli_fetch_assoc($karyawanResult)): ?>
                <option value="<?= $row['id_karyawan'] ?>" <?= $data['id_karyawan'] == $row['id_karyawan'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($row['nama']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="metode" class="block text-sm font-medium text-gray-600 mb-2">Metode Pembayaran</label>
            <select name="metode" id="metode" required
              class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              <option value="">-- Pilih Metode --</option>
              <option value="Tunai" <?= $data['metode'] === 'Tunai' ? 'selected' : '' ?>>💵 Tunai</option>
              <option value="Online" <?= $data['metode'] === 'Online' ? 'selected' : '' ?>>🌐 Online</option>
              <option value="QRIS" <?= $data['metode'] === 'QRIS' ? 'selected' : '' ?>>📱 QRIS</option>
            </select>
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-gray-600 mb-2">Status Penjualan</label>
            <select name="status" id="status" required
              class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              <option value="Menunggu" <?= $data['STATUS'] === 'Menunggu' ? 'selected' : '' ?>>⏳ Menunggu</option>
              <option value="Selesai" <?= $data['STATUS'] === 'Selesai' ? 'selected' : '' ?>>✅ Selesai</option>
            </select>
          </div>
        </div>

        <!-- Product Details Section -->
        <div class="bg-gray-50 rounded-2xl p-6">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">🛍️ Detail Produk</h3>
            <button type="button" onclick="tambahProduk()"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
              + Tambah Produk
            </button>
          </div>
          <div id="produkContainer"></div>
        </div>

        <!-- Total Section -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6">
          <div class="flex justify-between items-center">
            <span class="text-lg font-medium text-gray-700">Total Pembayaran:</span>
            <span class="text-2xl font-bold text-blue-700">Rp <span id="totalBayar">0</span></span>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-4 pt-6">
          <a href="penjualan.php" 
            class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-200 font-medium">
            Batal
          </a>
          <button type="submit" 
            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
            💾 Update Penjualan
          </button>
        </div>

      </form>
    </div>

  </main>

  <!-- Footer -->
  <footer class="bg-white shadow-inner py-4 text-center text-gray-500 text-sm">
    © 2025 ERP DKriuk. All rights reserved.
  </footer>

</body>
</html>