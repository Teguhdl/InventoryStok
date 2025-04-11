-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 28, 2024 at 01:15 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pencatatanstokawh`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan_baku` int NOT NULL,
  `id_kategori_bahan_baku` int NOT NULL,
  `nama_bahan_baku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stok_bahan_baku` int NOT NULL,
  `tipe_bahan_baku` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan_baku`, `id_kategori_bahan_baku`, `nama_bahan_baku`, `stok_bahan_baku`, `tipe_bahan_baku`, `created_at`, `updated_at`) VALUES
(1, 1, 'Apple', 10, 'Buah', '2024-12-08 14:15:23', '2024-12-12 12:05:43'),
(5, 1, 'Kiwi', 0, 'Gram', '2024-12-12 10:04:49', '2024-12-12 12:05:55'),
(6, 3, 'Roti Sandwich', 10, 'Pcs', '2024-12-12 12:06:56', '2024-12-12 12:06:56'),
(7, 4, 'Keju Slices', 10, 'Pcs', '2024-12-12 12:25:56', '2024-12-12 12:26:43'),
(8, 5, 'Saos ABC', 100, 'Gram', '2024-12-12 12:27:07', '2024-12-12 12:28:46');

-- --------------------------------------------------------

--
-- Table structure for table `coa`
--

CREATE TABLE `coa` (
  `id_coa` int NOT NULL,
  `no_coa` int NOT NULL,
  `nama_coa` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_coa` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coa`
--

INSERT INTO `coa` (`id_coa`, `no_coa`, `nama_coa`, `jenis_coa`, `created_at`, `updated_at`) VALUES
(1, 1001, 'Kas Tunai', 'Aset', '2024-12-06 15:09:38', '2024-12-06 16:07:04'),
(2, 1002, 'Kas Bank', 'Aset', '2024-12-06 16:06:51', '2024-12-06 16:06:51');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_bahanbaku`
--

CREATE TABLE `kategori_bahanbaku` (
  `id_kategori_bahan_baku` int NOT NULL,
  `nama_kategori_bahan_baku` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_bahanbaku`
--

INSERT INTO `kategori_bahanbaku` (`id_kategori_bahan_baku`, `nama_kategori_bahan_baku`, `created_at`, `updated_at`) VALUES
(1, 'Buah Buahan', '2024-12-12 09:46:22', '2024-12-12 09:46:35'),
(3, 'Roti', '2024-12-12 12:06:25', '2024-12-12 12:06:25'),
(4, 'Keju', '2024-12-12 12:26:17', '2024-12-12 12:26:17'),
(5, 'Saos', '2024-12-12 12:26:24', '2024-12-12 12:26:24');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int NOT NULL,
  `nama_menu` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `harga_menu` decimal(10,2) NOT NULL,
  `deskripsi_menu` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `nama_menu`, `harga_menu`, `deskripsi_menu`, `created_at`, `updated_at`) VALUES
(9, 'Mini Burger Apel', 8000.00, 'Burger Apel Enak', '2024-12-12 12:25:03', '2024-12-12 12:25:03'),
(10, 'Sandwich Keju', 17000.00, 'Enak', '2024-12-12 12:29:22', '2024-12-12 12:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `menu_bahan_baku`
--

CREATE TABLE `menu_bahan_baku` (
  `id_menu_bahan_baku` int NOT NULL,
  `id_menu` int NOT NULL,
  `id_bahan_baku` int NOT NULL,
  `kuantitas_bahan_baku` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_bahan_baku`
--

INSERT INTO `menu_bahan_baku` (`id_menu_bahan_baku`, `id_menu`, `id_bahan_baku`, `kuantitas_bahan_baku`, `created_at`, `updated_at`) VALUES
(6, 9, 1, 10.00, '2024-12-12 12:25:03', '2024-12-12 12:25:03'),
(7, 9, 6, 1.00, '2024-12-12 12:25:03', '2024-12-12 12:25:03'),
(8, 10, 6, 1.00, '2024-12-12 12:29:22', '2024-12-12 12:29:22'),
(9, 10, 7, 1.00, '2024-12-12 12:29:22', '2024-12-12 12:29:22'),
(10, 10, 8, 10.00, '2024-12-12 12:29:22', '2024-12-12 12:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `mitra`
--

CREATE TABLE `mitra` (
  `id_mitra` int NOT NULL,
  `nama_mitra` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat_mitra` text COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp_mitra` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mitra`
--

INSERT INTO `mitra` (`id_mitra`, `nama_mitra`, `alamat_mitra`, `no_hp_mitra`, `created_at`, `updated_at`) VALUES
(1, 'Mitra Photobooth', 'JL. AWH 1', '081260708717', '2024-12-08 14:53:07', '2024-12-08 14:53:07');

-- --------------------------------------------------------

--
-- Table structure for table `pemasok`
--

CREATE TABLE `pemasok` (
  `id_pemasok` int NOT NULL,
  `nama_pemasok` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat_pemasok` text COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp_pemasok` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemasok`
--

INSERT INTO `pemasok` (`id_pemasok`, `nama_pemasok`, `alamat_pemasok`, `no_hp_pemasok`, `created_at`, `updated_at`) VALUES
(1, 'Griya Bandung', 'JL Kotas', '08888889', '2024-12-08 14:53:26', '2024-12-08 14:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `nama_user` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Selin', 'selin123', '08f25fed1652b8fa2ec3d21b6807371c', '2024-11-29 15:46:56', '2024-12-14 11:31:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan_baku`),
  ADD KEY `id_kategori_pendapatan` (`id_kategori_bahan_baku`);

--
-- Indexes for table `coa`
--
ALTER TABLE `coa`
  ADD PRIMARY KEY (`id_coa`);

--
-- Indexes for table `kategori_bahanbaku`
--
ALTER TABLE `kategori_bahanbaku`
  ADD PRIMARY KEY (`id_kategori_bahan_baku`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `menu_bahan_baku`
--
ALTER TABLE `menu_bahan_baku`
  ADD PRIMARY KEY (`id_menu_bahan_baku`),
  ADD KEY `id_menu` (`id_menu`),
  ADD KEY `id_bahan_baku` (`id_bahan_baku`) USING BTREE;

--
-- Indexes for table `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id_mitra`);

--
-- Indexes for table `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id_bahan_baku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `coa`
--
ALTER TABLE `coa`
  MODIFY `id_coa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kategori_bahanbaku`
--
ALTER TABLE `kategori_bahanbaku`
  MODIFY `id_kategori_bahan_baku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `menu_bahan_baku`
--
ALTER TABLE `menu_bahan_baku`
  MODIFY `id_menu_bahan_baku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id_mitra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pemasok`
--
ALTER TABLE `pemasok`
  MODIFY `id_pemasok` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_bahan_baku`
--
ALTER TABLE `menu_bahan_baku`
  ADD CONSTRAINT `menu_bahan_baku_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`),
  ADD CONSTRAINT `menu_bahan_baku_ibfk_2` FOREIGN KEY (`id_bahan_baku`) REFERENCES `bahan_baku` (`id_bahan_baku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
