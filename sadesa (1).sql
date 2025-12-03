-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 02:32 AM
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
-- Database: `sadesa`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_pengajuan`
--

CREATE TABLE `dokumen_pengajuan` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `jenis_surat` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `status` varchar(30) DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokumen_pengajuan`
--

INSERT INTO `dokumen_pengajuan` (`id`, `id_user`, `nama`, `nik`, `jenis_surat`, `keterangan`, `tanggal_pengajuan`, `status`) VALUES
(1, 1, 'apudd', '312873874098', 'surat alakadarnya', 'ya gitu lah', '2008-11-02', 'selesai'),
(2, 2, 'ikii', '1321434235', 'surat baik', 'keterangan baik', '2007-11-09', 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `surat_pengajuan`
--

CREATE TABLE `surat_pengajuan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `jenis_surat` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal_pengajuan` date DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Selesai') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surat_pengajuan`
--

INSERT INTO `surat_pengajuan` (`id`, `nama`, `nik`, `jenis_surat`, `keterangan`, `tanggal_pengajuan`, `status`) VALUES
(7, 'Saepudin abdullah', '1213434433243', 'Surat Keterangan Usaha', 'usaha kecil kecil an', '2025-11-27', 'Menunggu'),
(9, 'hafidz', '1213434433243', 'Surat Keterangan Domisili', 'adsadasddasdsds', '2025-11-27', 'Menunggu'),
(17, 'aep', '2313231', 'Surat Keterangan Usaha', 'yyyyy', '2025-12-01', 'Menunggu'),
(19, 'apud', '1213434433243', 'Surat Keterangan Usaha', 'usaha we', '2025-12-03', 'Menunggu'),
(20, 'hafidz', '000000', 'Surat Keterangan Domisili', 'usaha domdom', '2025-12-03', 'Menunggu'),
(21, 'hafidz', '1213434433243', 'Surat Pengantar SKCK', 'usaha', '2025-12-03', 'Menunggu'),
(22, 'apud', '1213434433243', 'Surat Keterangan Domisili', 'yaya', '2025-12-03', 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `email`, `username`, `password`, `level`) VALUES
(1, 'apudd', 'apidd@gmail.com', 'apidd', '969', 'admin'),
(2, 'ikii', 'ikii@gmail.com', 'dasep', 'dasep123', 'user'),
(3, 'radhika', 'kaka@gmail.com', 'kaka', 'kaka123', 'pegawai'),
(9, '', 'princesoni@gmail.com', 'apudd', '111', 'pegawai'),
(11, '', 'princee@gmail.com', 'kaka ', '4444444', 'pegawai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokumen_pengajuan`
--
ALTER TABLE `dokumen_pengajuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `surat_pengajuan`
--
ALTER TABLE `surat_pengajuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokumen_pengajuan`
--
ALTER TABLE `dokumen_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `surat_pengajuan`
--
ALTER TABLE `surat_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokumen_pengajuan`
--
ALTER TABLE `dokumen_pengajuan`
  ADD CONSTRAINT `dokumen_pengajuan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
