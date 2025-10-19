-- SQL Dump for bengkel_db
-- Silakan impor file ini ke MySQL/MariaDB

CREATE DATABASE IF NOT EXISTS `bengkel_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bengkel_db`;

-- Tabel user
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `role` ENUM('admin','kasir','owner') DEFAULT 'kasir',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel teknisi
CREATE TABLE IF NOT EXISTS `teknisi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_teknisi` VARCHAR(100) NOT NULL,
  `status` ENUM('Siap','Sibuk') DEFAULT 'Siap',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori_layanan
CREATE TABLE IF NOT EXISTS `kategori_layanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL
);

-- Tabel layanan_servis
CREATE TABLE IF NOT EXISTS `layanan_servis` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_layanan` VARCHAR(100) NOT NULL,
  `biaya` INT NOT NULL,
  `kategori_id` INT,
  FOREIGN KEY (`kategori_id`) REFERENCES `kategori_layanan`(`id`) ON DELETE SET NULL
);

-- Tabel kategori_sparepart
CREATE TABLE IF NOT EXISTS `kategori_sparepart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL
);

-- Tabel sparepart
CREATE TABLE IF NOT EXISTS `sparepart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_sparepart` VARCHAR(100) NOT NULL,
  `harga` INT NOT NULL,
  `stok` INT DEFAULT 0,
  `kategori_id` INT,
  FOREIGN KEY (`kategori_id`) REFERENCES `kategori_sparepart`(`id`) ON DELETE SET NULL
);

-- Tabel jenis_motor_dilayani
CREATE TABLE IF NOT EXISTS `jenis_motor_dilayani` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `status` TINYINT(1) DEFAULT 1
);

-- Tabel antrean
CREATE TABLE IF NOT EXISTS `antrean` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nomor_antrian` VARCHAR(10) NOT NULL,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `plat_nomor` VARCHAR(20) NOT NULL,
  `jenis_motor` INT,
  `teknisi_id` INT,
  `waktu_masuk` DATETIME NOT NULL,
  `estimasi_awal` DATETIME,
  `waktu_selesai` DATETIME,
  `status` ENUM('Menunggu','Diproses','Selesai') DEFAULT 'Menunggu',
  `sudah_bayar` TINYINT(1) DEFAULT 0,
  FOREIGN KEY (`jenis_motor`) REFERENCES `jenis_motor_dilayani`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`teknisi_id`) REFERENCES `teknisi`(`id`) ON DELETE SET NULL
);

-- Tabel antrian_layanan
CREATE TABLE IF NOT EXISTS `antrian_layanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `antrian_id` INT NOT NULL,
  `layanan_id` INT NOT NULL,
  FOREIGN KEY (`antrian_id`) REFERENCES `antrean`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`layanan_id`) REFERENCES `layanan_servis`(`id`) ON DELETE CASCADE
);

-- Tabel antrean_sparepart
CREATE TABLE IF NOT EXISTS `antrean_sparepart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `antrian_id` INT NOT NULL,
  `sparepart_id` INT NOT NULL,
  `qty` INT NOT NULL,
  FOREIGN KEY (`antrian_id`) REFERENCES `antrean`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`sparepart_id`) REFERENCES `sparepart`(`id`) ON DELETE CASCADE
);

-- Tabel transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `antrian_id` INT NOT NULL,
  `kasir_id` INT NOT NULL,
  `total_biaya` INT NOT NULL,
  `uang_diterima` INT,
  `kembalian` INT,
  `waktu_transaksi` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`antrian_id`) REFERENCES `antrean`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`kasir_id`) REFERENCES `user`(`id`) ON DELETE SET NULL
);

-- Tabel transaksi_sparepart
CREATE TABLE IF NOT EXISTS `transaksi_sparepart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `transaksi_id` INT NOT NULL,
  `sparepart_id` INT NOT NULL,
  `qty` INT NOT NULL,
  FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`sparepart_id`) REFERENCES `sparepart`(`id`) ON DELETE CASCADE
); 