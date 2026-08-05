-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 05:50 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mylab`
--

-- --------------------------------------------------------

--
-- Table structure for table `tempahan`
--

CREATE TABLE `tempahan` (
  `id_tempahan` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama_bilik` varchar(50) NOT NULL,
  `tarikh_tempahan` date NOT NULL,
  `masa_mula` time NOT NULL,
  `masa_tamat` time NOT NULL,
  `status` enum('menunggu','diluluskan','ditolak') NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tempahan`
--

INSERT INTO `tempahan` (`id_tempahan`, `email`, `nama_bilik`, `tarikh_tempahan`, `masa_mula`, `masa_tamat`, `status`) VALUES
(1, 'azri@gmail.com', 'Makmal IT 1', '2026-06-01', '11:00:32', '12:00:32', 'diluluskan'),
(2, 'adam@gmail.com', 'Makmal IT 1', '2026-06-01', '08:00:29', '10:00:29', 'menunggu'),
(3, 'adzfar@gmail.com', 'Makmal IT 5', '2026-06-02', '09:00:21', '11:00:21', 'diluluskan'),
(4, 'hamiz@gmail.com', 'Makmal IT 3', '2026-06-03', '13:00:04', '16:00:04', 'diluluskan'),
(5, 'haikalz@gmail.com', 'Makmal IT 1', '2026-06-04', '09:00:36', '10:00:36', 'menunggu'),
(6, 'shafiya@gmail.com', 'Makmal IT 5', '2026-06-02', '11:00:29', '13:00:29', 'menunggu'),
(7, 'ammar@gmail.com', 'Makmal IT 4', '2026-06-02', '08:00:34', '11:00:34', 'menunggu'),
(8, 'ghufran@gmail.com', 'Bilik Perbincangan', '2026-06-08', '10:00:16', '13:00:16', 'diluluskan'),
(15, 'hamiz@gmail.com', 'Makmal IT 2', '2026-06-08', '09:00:40', '11:00:40', 'menunggu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tempahan`
--
ALTER TABLE `tempahan`
  ADD PRIMARY KEY (`id_tempahan`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tempahan`
--
ALTER TABLE `tempahan`
  MODIFY `id_tempahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tempahan`
--
ALTER TABLE `tempahan`
  ADD CONSTRAINT `tempahan_ibfk_1` FOREIGN KEY (`email`) REFERENCES `pengguna` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
