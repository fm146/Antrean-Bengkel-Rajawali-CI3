-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 02, 2025 at 06:30 AM
-- Server version: 8.0.30
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bengkel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `antrean`
--

CREATE TABLE `antrean` (
  `id` int NOT NULL,
  `nomor_antrian` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nama_pelanggan` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jenis_motor` int DEFAULT NULL,
  `plat_nomor` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Selesai','Dibatalkan') COLLATE utf8mb4_general_ci DEFAULT 'Menunggu',
  `waktu_masuk` datetime DEFAULT NULL,
  `waktu_mulai_proses` datetime DEFAULT NULL,
  `estimasi_selesai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `teknisi_id` int DEFAULT NULL,
  `estimasi_awal` datetime DEFAULT NULL,
  `sudah_bayar` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `antrean`
--

INSERT INTO `antrean` (`id`, `nomor_antrian`, `nama_pelanggan`, `jenis_motor`, `plat_nomor`, `status`, `waktu_masuk`, `waktu_mulai_proses`, `estimasi_selesai`, `waktu_selesai`, `teknisi_id`, `estimasi_awal`, `sudah_bayar`) VALUES
(1, 'A001', 'Diah', 1, 'N 4444 AH', 'Selesai', '2025-06-29 17:22:24', '2025-06-29 17:29:20', '2025-06-29 17:59:20', '2025-06-29 17:31:11', 1, '2025-06-29 17:37:24', 1),
(2, 'A001', 'yyy', 1, 'yyy', 'Selesai', '2025-06-30 12:29:52', '2025-06-30 20:57:51', '2025-06-30 21:27:51', '2025-06-30 20:57:55', 1, '2025-06-30 12:44:52', 1),
(3, 'A002', 'xxx', 2, 'xxx', 'Menunggu', '2025-06-30 23:20:02', NULL, NULL, NULL, 2, '2025-07-01 01:20:02', 0);

-- --------------------------------------------------------

--
-- Table structure for table `antrean_sparepart`
--

CREATE TABLE `antrean_sparepart` (
  `id` int NOT NULL,
  `antrian_id` int DEFAULT NULL,
  `sparepart_id` int DEFAULT NULL,
  `qty` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `antrian_layanan`
--

CREATE TABLE `antrian_layanan` (
  `id` int NOT NULL,
  `antrian_id` int NOT NULL,
  `layanan_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `antrian_layanan`
--

INSERT INTO `antrian_layanan` (`id`, `antrian_id`, `layanan_id`) VALUES
(86, 1, 1),
(87, 2, 1),
(88, 3, 9);

-- --------------------------------------------------------

--
-- Table structure for table `jenis_motor_dilayani`
--

CREATE TABLE `jenis_motor_dilayani` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `servis_ringan` tinyint(1) DEFAULT '1',
  `servis_sedang` tinyint(1) DEFAULT '1',
  `servis_berat` tinyint(1) DEFAULT '1',
  `status` enum('Dilayani','Tidak Dilayani') COLLATE utf8mb4_general_ci DEFAULT 'Dilayani',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_motor_dilayani`
--

INSERT INTO `jenis_motor_dilayani` (`id`, `nama`, `deskripsi`, `servis_ringan`, `servis_sedang`, `servis_berat`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Motor Matic ', 'Semua merek, servis ringan hingga berat', 1, 1, 1, 'Dilayani', '2025-06-22 11:52:15', '2025-06-25 21:15:30'),
(2, 'Motor Bebek', 'Semua merek, servis ringan hingga berat', 1, 1, 1, 'Dilayani', '2025-06-22 11:52:15', '2025-06-22 18:52:15'),
(3, 'Motor Sport (≤250cc)', 'Servis ringan dan sedang', 1, 1, 0, 'Dilayani', '2025-06-22 11:52:15', '2025-06-22 18:52:15'),
(4, 'Motor Sport (>250cc)', 'Hanya servis ringan', 1, 0, 0, 'Dilayani', '2025-06-22 11:52:15', '2025-06-22 18:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_layanan`
--

CREATE TABLE `kategori_layanan` (
  `id` int NOT NULL,
  `nama_kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_layanan`
--

INSERT INTO `kategori_layanan` (`id`, `nama_kategori`) VALUES
(1, 'Servis Ringan'),
(2, 'Servis Sedang'),
(3, 'Servis Berat');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_sparepart`
--

CREATE TABLE `kategori_sparepart` (
  `id` int NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_sparepart`
--

INSERT INTO `kategori_sparepart` (`id`, `nama_kategori`) VALUES
(1, 'Oli Mesin'),
(2, 'Ban'),
(3, 'Kampas Rem'),
(4, 'Aki'),
(5, 'Filter Udara'),
(6, 'Busi'),
(7, 'Kabel Gas'),
(8, 'Kampas Kopling'),
(9, 'V-Belt / CVT'),
(10, 'Lampu'),
(11, 'Gear Set'),
(12, 'Shockbreaker'),
(13, 'Rantai'),
(14, 'Kabel Kopling');

-- --------------------------------------------------------

--
-- Table structure for table `layanan_servis`
--

CREATE TABLE `layanan_servis` (
  `id` int NOT NULL,
  `nama_layanan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori_id` int NOT NULL,
  `biaya` int NOT NULL,
  `durasi_menit` int NOT NULL DEFAULT '30',
  `total_biaya` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_servis`
--

INSERT INTO `layanan_servis` (`id`, `nama_layanan`, `kategori_id`, `biaya`, `durasi_menit`, `total_biaya`) VALUES
(1, 'Ganti Oli Mesin', 1, 25000, 15, 0),
(2, 'Ganti Ban Depan', 1, 30000, 20, 0),
(3, 'Ganti Kampas Rem Depan', 1, 25000, 20, 0),
(4, 'Ganti Busi', 1, 20000, 10, 0),
(5, 'Servis CVT (Motor Matic)', 2, 60000, 45, 0),
(6, 'Servis Kopling (Motor Manual)', 2, 65000, 50, 0),
(7, 'Tune Up Ringan', 2, 50000, 40, 0),
(8, 'Servis Injeksi', 2, 55000, 50, 0),
(9, 'Turun Mesin Lengkap', 3, 150000, 120, 0),
(10, 'Perbaikan Kelistrikan Kompleks', 3, 80000, 90, 0),
(11, 'Overhaul Mesin', 3, 200000, 180, 0),
(12, 'Servis Rutin Lengkap', 2, 75000, 60, 0),
(13, 'Penggantian Kampas Kopling', 2, 70000, 60, 0),
(14, 'Pembersihan Karburator', 1, 30000, 20, 0),
(15, 'Ganti Aki Motor', 1, 20000, 10, 0),
(16, 'Pasang Variasi Motor', 3, 250000, 120, 0);

-- --------------------------------------------------------

--
-- Table structure for table `layanan_sparepart`
--

CREATE TABLE `layanan_sparepart` (
  `id` int NOT NULL,
  `layanan_id` int DEFAULT NULL,
  `sparepart_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_sparepart`
--

INSERT INTO `layanan_sparepart` (`id`, `layanan_id`, `sparepart_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 2, 4),
(5, 2, 5),
(6, 3, 6),
(7, 3, 7),
(8, 4, 8),
(9, 4, 9),
(10, 5, 10),
(11, 5, 11),
(12, 6, 12),
(13, 6, 13),
(14, 6, 14),
(15, 6, 15);

-- --------------------------------------------------------

--
-- Table structure for table `sparepart`
--

CREATE TABLE `sparepart` (
  `id` int NOT NULL,
  `nama_sparepart` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `kategori_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sparepart`
--

INSERT INTO `sparepart` (`id`, `nama_sparepart`, `harga`, `kategori_id`) VALUES
(1, 'Shell Advance AX7 Matic 10W-30', 55000, 1),
(2, 'Federal Matic Y40 10W-30', 49000, 1),
(3, 'Ban Luar 80/90 Tubeless FDR', 175000, 2),
(4, 'Ban Luar 90/90 Tubeless IRC', 185000, 2),
(5, 'Kampas Rem Belakang Supra X', 30000, 3),
(6, 'Kampas Rem Depan Vario 125', 35000, 3),
(7, 'GS Astra MF 5Ah', 165000, 4),
(8, 'Yuasa YTZ5S 12V', 175000, 4),
(9, 'Filter Udara Vario 125', 28000, 5),
(10, 'Filter Udara Beat FI', 25000, 5),
(11, 'Busi NGK CR7HSA', 25000, 6),
(12, 'Busi Denso U22FER9', 27000, 6),
(13, 'Kabel Gas Vario 125', 35000, 7),
(14, 'Kampas Kopling Supra X 125', 60000, 8),
(15, 'V-Belt Honda Beat', 120000, 9),
(16, 'Lampu Depan LED Vario', 75000, 10),
(17, 'Gear Set Supra X', 135000, 11),
(18, 'Shockbreaker Belakang Mio', 185000, 12),
(19, 'Rantai Honda Revo', 95000, 13),
(20, 'Kabel Kopling MegaPro', 40000, 14);

-- --------------------------------------------------------

--
-- Table structure for table `teknisi`
--

CREATE TABLE `teknisi` (
  `id` int NOT NULL,
  `nama_teknisi` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('Siap','Sibuk') COLLATE utf8mb4_general_ci DEFAULT 'Siap',
  `jenis` enum('Mekanik','Helper') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teknisi`
--

INSERT INTO `teknisi` (`id`, `nama_teknisi`, `status`, `jenis`) VALUES
(1, 'Mekanik A', 'Siap', 'Mekanik'),
(2, 'Mekanik B', 'Siap', 'Mekanik'),
(3, 'Mekanik C', 'Siap', 'Mekanik'),
(4, 'Mekanik D', 'Siap', 'Mekanik'),
(5, 'Mekanik E', 'Siap', 'Mekanik'),
(6, 'Helper 1', 'Siap', 'Helper'),
(7, 'Helper 2', 'Siap', 'Helper'),
(8, 'Helper 3', 'Siap', 'Helper');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int NOT NULL,
  `antrian_id` int NOT NULL,
  `total_biaya` int NOT NULL,
  `uang_diterima` int DEFAULT '0',
  `kembalian` int DEFAULT '0',
  `waktu_transaksi` datetime NOT NULL,
  `kasir_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `antrian_id`, `total_biaya`, `uang_diterima`, `kembalian`, `waktu_transaksi`, `kasir_id`) VALUES
(43, 1, 74000, 100000, 0, '2025-06-29 10:37:30', 1),
(44, 2, 25000, 50000, 25000, '2025-06-30 13:58:15', 1);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_sparepart`
--

CREATE TABLE `transaksi_sparepart` (
  `id` int NOT NULL,
  `transaksi_id` int NOT NULL,
  `sparepart_id` int NOT NULL,
  `qty` int NOT NULL,
  `subtotal` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_sparepart`
--

INSERT INTO `transaksi_sparepart` (`id`, `transaksi_id`, `sparepart_id`, `qty`, `subtotal`) VALUES
(17, 43, 2, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('kasir','owner') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `nama`, `role`) VALUES
(1, 'kasir', '12345', 'Dwi', 'kasir'),
(2, 'owner', '12345', 'Aris Sutikno', 'owner');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `antrean`
--
ALTER TABLE `antrean`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_antrean_teknisi` (`teknisi_id`),
  ADD KEY `fk_jenis_motor` (`jenis_motor`);

--
-- Indexes for table `antrean_sparepart`
--
ALTER TABLE `antrean_sparepart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `antrian_id` (`antrian_id`),
  ADD KEY `sparepart_id` (`sparepart_id`);

--
-- Indexes for table `antrian_layanan`
--
ALTER TABLE `antrian_layanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `antrian_id` (`antrian_id`),
  ADD KEY `layanan_id` (`layanan_id`);

--
-- Indexes for table `jenis_motor_dilayani`
--
ALTER TABLE `jenis_motor_dilayani`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_sparepart`
--
ALTER TABLE `kategori_sparepart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `layanan_servis`
--
ALTER TABLE `layanan_servis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `layanan_sparepart`
--
ALTER TABLE `layanan_sparepart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `layanan_id` (`layanan_id`),
  ADD KEY `sparepart_id` (`sparepart_id`);

--
-- Indexes for table `sparepart`
--
ALTER TABLE `sparepart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kategori` (`kategori_id`);

--
-- Indexes for table `teknisi`
--
ALTER TABLE `teknisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `antrian_id` (`antrian_id`),
  ADD KEY `kasir_id` (`kasir_id`);

--
-- Indexes for table `transaksi_sparepart`
--
ALTER TABLE `transaksi_sparepart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `sparepart_id` (`sparepart_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `antrean`
--
ALTER TABLE `antrean`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `antrean_sparepart`
--
ALTER TABLE `antrean_sparepart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `antrian_layanan`
--
ALTER TABLE `antrian_layanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `jenis_motor_dilayani`
--
ALTER TABLE `jenis_motor_dilayani`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kategori_sparepart`
--
ALTER TABLE `kategori_sparepart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `layanan_servis`
--
ALTER TABLE `layanan_servis`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `layanan_sparepart`
--
ALTER TABLE `layanan_sparepart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sparepart`
--
ALTER TABLE `sparepart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `teknisi`
--
ALTER TABLE `teknisi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `transaksi_sparepart`
--
ALTER TABLE `transaksi_sparepart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `antrean`
--
ALTER TABLE `antrean`
  ADD CONSTRAINT `fk_antrean_teknisi` FOREIGN KEY (`teknisi_id`) REFERENCES `teknisi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jenis_motor` FOREIGN KEY (`jenis_motor`) REFERENCES `jenis_motor_dilayani` (`id`);

--
-- Constraints for table `antrean_sparepart`
--
ALTER TABLE `antrean_sparepart`
  ADD CONSTRAINT `antrean_sparepart_ibfk_1` FOREIGN KEY (`antrian_id`) REFERENCES `antrean` (`id`),
  ADD CONSTRAINT `antrean_sparepart_ibfk_2` FOREIGN KEY (`sparepart_id`) REFERENCES `sparepart` (`id`);

--
-- Constraints for table `antrian_layanan`
--
ALTER TABLE `antrian_layanan`
  ADD CONSTRAINT `antrian_layanan_ibfk_1` FOREIGN KEY (`antrian_id`) REFERENCES `antrean` (`id`),
  ADD CONSTRAINT `antrian_layanan_ibfk_2` FOREIGN KEY (`layanan_id`) REFERENCES `layanan_servis` (`id`);

--
-- Constraints for table `layanan_servis`
--
ALTER TABLE `layanan_servis`
  ADD CONSTRAINT `layanan_servis_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_layanan` (`id`);

--
-- Constraints for table `layanan_sparepart`
--
ALTER TABLE `layanan_sparepart`
  ADD CONSTRAINT `layanan_sparepart_ibfk_1` FOREIGN KEY (`layanan_id`) REFERENCES `layanan_servis` (`id`),
  ADD CONSTRAINT `layanan_sparepart_ibfk_2` FOREIGN KEY (`sparepart_id`) REFERENCES `sparepart` (`id`);

--
-- Constraints for table `sparepart`
--
ALTER TABLE `sparepart`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_sparepart` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`antrian_id`) REFERENCES `antrean` (`id`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`kasir_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `transaksi_sparepart`
--
ALTER TABLE `transaksi_sparepart`
  ADD CONSTRAINT `transaksi_sparepart_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`),
  ADD CONSTRAINT `transaksi_sparepart_ibfk_2` FOREIGN KEY (`sparepart_id`) REFERENCES `sparepart` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
