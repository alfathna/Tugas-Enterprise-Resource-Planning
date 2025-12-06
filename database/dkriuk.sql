DROP DATABASE db_dkriuk;
CREATE DATABASE IF NOT EXISTS db_dkriuk;
USE db_dkriuk;

CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100),
    no_telepon VARCHAR(20),
    alamat TEXT
);

ALTER TABLE penjualan ADD COLUMN id_pelanggan INT NULL;
ALTER TABLE penjualan ADD CONSTRAINT fk_penjualan_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan);

-- TABEL KARYAWAN
CREATE TABLE karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    posisi VARCHAR(50),
    gaji_per_hari DECIMAL(10,2) DEFAULT 0.00,
    STATUS ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Aktif'
);

INSERT INTO karyawan (nama, posisi, gaji_per_hari, STATUS) VALUES
('Samsul', 'Admin', 100000, 'Aktif'),
('Haikal', 'Juru Masak', 100000, 'Aktif'),
('Budi', 'Kasir', 80000, 'Aktif');

-- TABEL USERS (LOGIN ADMIN/KARYAWAN)
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    PASSWORD VARCHAR(100) NOT NULL,
    STATUS ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_karyawan INT,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

INSERT INTO users (username, PASSWORD, STATUS, id_karyawan) VALUES
('samsul', 'admin123', 'aktif', 1),
('haikal', 'haikal123', 'aktif', 2),
('budi', 'budi123', 'aktif', 3);

-- TABEL ABSENSI
CREATE TABLE absensi_karyawan (
    id_absensi INT AUTO_INCREMENT PRIMARY KEY,
    id_karyawan INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME,
    jam_keluar TIME,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- TABEL PENGGAJIAN
CREATE TABLE penggajian (
    id_penggajian INT AUTO_INCREMENT PRIMARY KEY,
    id_karyawan INT NOT NULL,
    bulan VARCHAR(10),
    tahun YEAR,
    total_hari_kerja INT,
    total_gaji DECIMAL(10,2),
    tanggal_transfer DATE,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- TABEL PRODUK
CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL
);

INSERT INTO produk (nama_produk, harga, stok) VALUES
('Ayam Original', 9000, 150),
('Ayam Geprek', 10000, 150),
('Ayam Keju', 12000, 150),
('Kulit Crispy', 7000, 150),
('Kentang', 6000, 150),
('Nasi', 2000, 150),
('Teh', 3000, 150);

INSERT INTO produk (nama_produk, harga, stok) VALUES
('Ayam Black Paper', 13000, 150);

-- TABEL PEMBELIAN (BAHAN BAKU)
CREATE TABLE pembelian (
    id_pembelian INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    STATUS ENUM('Menunggu', 'Selesai') DEFAULT 'Menunggu',
    id_karyawan INT,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- DETAIL PEMBELIAN
CREATE TABLE detail_pembelian (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pembelian INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pembelian) REFERENCES pembelian(id_pembelian),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

-- TABEL PRODUKSI (PROSES MASAK)
CREATE TABLE produksi (
    id_produksi INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    id_karyawan INT,
    keterangan TEXT,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- DETAIL PRODUKSI
CREATE TABLE detail_produksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_produksi INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    FOREIGN KEY (id_produksi) REFERENCES produksi(id_produksi),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

-- TABEL PENJUALAN
CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    metode ENUM('Tunai','Online','QRIS') NOT NULL,
    STATUS ENUM('Menunggu','Selesai') DEFAULT 'Menunggu',
    id_karyawan INT,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

INSERT INTO penjualan (tanggal, total, metode, STATUS, id_karyawan) VALUES
('2025-06-01', 21000, 'Tunai', 'Selesai', 3);

-- DETAIL PENJUALAN
CREATE TABLE detail_penjualan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

ALTER TABLE detail_penjualan DROP FOREIGN KEY detail_penjualan_ibfk_1;
ALTER TABLE detail_penjualan ADD CONSTRAINT detail_penjualan_ibfk_1 FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan) ON DELETE CASCADE;

INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, harga) VALUES
(1, 2, 1, 10000),   -- Ayam Geprek
(1, 5, 1, 6000),    -- Kentang
(1, 7, 1, 3000),    -- Teh
(1, 6, 1, 2000);    -- Nasi

-- TABEL KEUANGAN
CREATE TABLE keuangan (
    id_keuangan INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jenis ENUM('Pemasukan', 'Pengeluaran') NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    keterangan TEXT,
    sumber ENUM('Penjualan','Pembelian','Gaji','Lainnya') NOT NULL,
    id_penjualan INT NULL,
    id_pembelian INT NULL,
    id_penggajian INT NULL,
    FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan),
    FOREIGN KEY (id_pembelian) REFERENCES pembelian(id_pembelian),
    FOREIGN KEY (id_penggajian) REFERENCES penggajian(id_penggajian)
);

ALTER TABLE keuangan DROP FOREIGN KEY keuangan_ibfk_1;
ALTER TABLE keuangan ADD CONSTRAINT fk_keuangan_penjualan FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan) ON DELETE CASCADE;
ALTER TABLE keuangan ADD COLUMN id_karyawan INT AFTER sumber, ADD CONSTRAINT fk_keuangan_karyawan FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan);

INSERT INTO keuangan (tanggal, jenis, jumlah, keterangan, sumber, id_penjualan) VALUES
('2025-06-01', 'Pemasukan', 21000, 'Penjualan tunai oleh Budi', 'Penjualan', 1);

-- -- -- 
DELIMITER //
CREATE PROCEDURE sp_total_penjualan_bulan_ini()
BEGIN
    SELECT IFNULL(SUM(total_harga), 0) AS total_penjualan
    FROM view_penjualan_summary
    WHERE MONTH(tanggal) = MONTH(CURDATE())
      AND YEAR(tanggal) = YEAR(CURDATE())
      AND STATUS = 'Selesai';
END//
DELIMITER ;

DELIMITER //
CREATE PROCEDURE sp_total_produk_terjual_bulan_ini()
BEGIN
    SELECT IFNULL(SUM(dp.jumlah), 0) AS total_produk_terjual
    FROM detail_penjualan dp
    JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
    WHERE MONTH(p.tanggal) = MONTH(CURDATE())
      AND YEAR(p.tanggal) = YEAR(CURDATE())
      AND p.STATUS = 'Selesai';
END//
DELIMITER ;

DELIMITER //
CREATE PROCEDURE sp_saldo_kas_saat_ini()
BEGIN
    SELECT
        (IFNULL(SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END), 0) -
         IFNULL(SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END), 0)
        ) AS saldo_kas
    FROM keuangan;
END //
DELIMITER ;
	
DELIMITER //
CREATE PROCEDURE sp_top_produk_terlaris_bulan_ini()
BEGIN
    SELECT 
        pr.nama_produk,
        SUM(dp.jumlah) AS total_terjual
    FROM detail_penjualan dp
    JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
    JOIN produk pr ON dp.id_produk = pr.id_produk
    WHERE MONTH(p.tanggal) = MONTH(CURDATE())
      AND YEAR(p.tanggal) = YEAR(CURDATE())
      AND p.STATUS = 'Selesai'
    GROUP BY pr.nama_produk
    ORDER BY total_terjual DESC
    LIMIT 5;
END//
DELIMITER ;

-- -- -- --
CREATE VIEW view_penjualan_summary AS
SELECT 
    p.id_penjualan AS id_penjualan,
    p.tanggal AS tanggal,
    p.metode AS metode,
    p.status AS STATUS,
    SUM(dp.jumlah * dp.harga) AS total_harga,
    GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS nama_produk,
    SUM(dp.jumlah) AS total_jumlah
FROM  db_dkriuk.penjualan p
JOIN  db_dkriuk.detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
JOIN  db_dkriuk.produk pr ON dp.id_produk = pr.id_produk
GROUP BY p.id_penjualan, p.tanggal, p.metode, p.status
ORDER BY p.tanggal DESC;


-- -- -- --
DELIMITER //
CREATE TRIGGER trg_insert_keuangan_setelah_penjualan
AFTER INSERT ON penjualan
FOR EACH ROW
BEGIN
    DECLARE nama_karyawan VARCHAR(100);

    IF NEW.status = 'Selesai' THEN
        -- Ambil nama karyawan dari tabel karyawan
        SELECT nama INTO nama_karyawan FROM karyawan WHERE id_karyawan = NEW.id_karyawan;

        INSERT INTO keuangan (
            tanggal, jenis, jumlah, keterangan, sumber, id_karyawan, id_penjualan
        ) VALUES (
            NEW.tanggal,
            'Pemasukan',
            NEW.total,
            CONCAT('Penjualan ', NEW.metode, ' oleh ', nama_karyawan),
            'Penjualan',
            NEW.id_karyawan,
            NEW.id_penjualan
        );
    END IF;
END//
DELIMITER ;

DELIMITER //
CREATE TRIGGER trg_update_keuangan_setelah_penjualan
AFTER UPDATE ON penjualan
FOR EACH ROW
BEGIN
    DECLARE jumlah INT DEFAULT 0;
    DECLARE nama_karyawan VARCHAR(100);

    -- Ambil nama karyawan dari tabel karyawan
    SELECT nama INTO nama_karyawan FROM karyawan WHERE id_karyawan = NEW.id_karyawan;

    IF NEW.status = 'Selesai' THEN
        SELECT COUNT(*) INTO jumlah 
        FROM keuangan 
        WHERE id_penjualan = NEW.id_penjualan AND sumber = 'Penjualan';

        IF jumlah > 0 THEN
            -- Update data keuangan jika sudah ada
            UPDATE keuangan
            SET 
                tanggal = NEW.tanggal,
                jumlah = NEW.total,
                keterangan = CONCAT('Penjualan ', NEW.metode, ' oleh ', nama_karyawan)
            WHERE id_penjualan = NEW.id_penjualan AND sumber = 'Penjualan';
        ELSE
            -- Insert baru jika belum ada
            INSERT INTO keuangan (
                tanggal, jenis, jumlah, keterangan, sumber, id_karyawan, id_penjualan
            ) VALUES (
                NEW.tanggal,
                'Pemasukan',
                NEW.total,
                CONCAT('Penjualan ', NEW.metode, ' oleh ', nama_karyawan),
                'Penjualan',
                NEW.id_karyawan,
                NEW.id_penjualan
            );
        END IF;
    ELSE
        -- Jika status sebelumnya "Selesai", dan sekarang bukan, hapus dari keuangan
        IF OLD.status = 'Selesai' AND NEW.status <> 'Selesai' THEN
            DELETE FROM keuangan 
            WHERE id_penjualan = OLD.id_penjualan AND sumber = 'Penjualan';
        END IF;
    END IF;
END//
DELIMITER ;

DELIMITER //
CREATE TRIGGER hapus_penjualan_setelah_keuangan
AFTER DELETE ON keuangan
FOR EACH ROW
BEGIN
  IF OLD.id_penjualan IS NOT NULL THEN
    DELETE FROM penjualan WHERE id_penjualan = OLD.id_penjualan;
  END IF;
END//
DELIMITER ;











