-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 14, 2026 at 03:38 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_penjualan_diskon`
--

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int NOT NULL,
  `total_belanja` decimal(10,2) NOT NULL,
  `persen_diskon` int NOT NULL,
  `jumlah_diskon` decimal(10,2) NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `total_belanja`, `persen_diskon`, `jumlah_diskon`, `total_bayar`, `tanggal`) VALUES
(1, 120000.00, 10, 12000.00, 108000.00, '2026-11-14 03:14:32'),
(2, 2000000.00, 10, 200000.00, 1800000.00, '2026-11-14 03:17:41'),
(3, 2000000.00, 10, 200000.00, 1800000.00, '2026-11-14 03:24:22'),
(4, 2000000.00, 10, 200000.00, 1800000.00, '2026-11-14 03:24:36'),
(5, 50000.00, 5, 2500.00, 47500.00, '2026-11-14 03:24:44'),
(6, 50000.00, 5, 2500.00, 47500.00, '2026-11-14 03:27:20'),
(7, 2000000.00, 10, 200000.00, 1800000.00, '2026-11-14 03:27:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
