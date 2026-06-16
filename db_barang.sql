-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 16, 2026 at 02:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_barang`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `Kode_Barang` varchar(50) NOT NULL DEFAULT '',
  `Nama_Barang` varchar(50) DEFAULT NULL,
  `Jenis` varchar(50) DEFAULT NULL,
  `Stok` int DEFAULT NULL,
  `Satuan` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_barang`
--

INSERT INTO `tbl_barang` (`Kode_Barang`, `Nama_Barang`, `Jenis`, `Stok`, `Satuan`) VALUES
('HEMLT01', 'HELMT SAFETY', 'APD', 23, 'PCS'),
('ist', 'isi staples 10d', 'ATK', 70, 'box'),
('KA4', 'KERTAS A4', 'ATK', 20, 'RIM'),
('KN-95', 'MASKER KN-95', 'APD', 44, 'BOX'),
('MASK01', 'MASKER HIJAU', 'APD', 100, 'BOX'),
('PNCL', 'PENCIL MEKANIK', 'ATK', 12, 'PCS'),
('SP500', 'SPIDOL ARTLINE 500', 'ATK', 67, 'PCS'),
('SP56', ' SPIDOL ARTLINE 800', 'ATK', 456, 'box'),
('SP70', 'SPIDOL ARTLINE 70', 'ATK', 45, 'pcs'),
('STKH', 'SARUNG TANGAN KARET HIJAU', 'APD', 50, 'PASANG'),
('STKT', 'SARUNG TANGAN KARET TIPIS', 'APD', 100, 'BOX'),
('STP', 'SARUNG TANGAN PLASTIK', 'APD', 20, 'PACK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`Kode_Barang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
