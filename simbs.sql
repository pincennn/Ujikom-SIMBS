-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 05:52 AM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(150) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `tanggal_input` datetime DEFAULT current_timestamp(),
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `id_kategori`, `judul`, `penulis`, `tahun_terbit`, `stok`, `tanggal_input`, `gambar`) VALUES
(3, 5, 'Agama Kristen', 'Vincent', '2020', 45, '2025-11-29 09:57:40', 'buku agama.jpg'),
(4, 9, 'Tembus Langit', 'Dava', '2021', 30, '2025-11-29 09:59:17', 'buku motivasi tembusa langit.webp'),
(5, 8, 'Bahasa Indonesia', 'Arul', '2021', 30, '2025-11-29 10:13:19', 'buku pelajaran.png'),
(6, 7, 'Flamboyan Senja', 'Mirul', '2020', 30, '2025-11-29 10:14:03', 'cerpen flamboyan senja.jpg'),
(7, 4, 'Si Kerbau Yang Rakus', 'Dena', '2018', 35, '2025-11-29 10:14:57', 'fiksi si kerbau yang rakus.jpg'),
(8, 1, 'Hantu', 'Yosmar', '2020', 40, '2025-11-29 10:15:49', 'komik hantu.jpg'),
(9, 6, 'Dari Penjara Ke Penjara', 'Kakang', '2022', 35, '2025-11-29 10:16:37', 'nonfiksi dari penjara ke penjara.webp'),
(10, 3, 'Kisah Hantu Jawa', 'Koko', '2019', 40, '2025-11-29 10:17:40', 'novel kisah hantu jawa.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(10) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal_input` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'Komik', '2025-11-29 00:13:57.699166'),
(3, 'Novel', '2025-11-29 01:34:34.594984'),
(4, 'Fiksi', '2025-11-29 01:34:48.299914'),
(5, 'Buku Agama', '2025-11-29 01:35:09.010576'),
(6, 'Nonfiksi', '2025-11-29 01:35:25.135081'),
(7, 'Cerita Pendek', '2025-11-29 01:35:34.838298'),
(8, 'Buku Pelajaran', '2025-11-29 01:36:02.046708'),
(9, 'Buku Motivasi', '2025-11-29 01:36:18.594418');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(4, 'pincen', 'pincen@gmail.com', '$2y$10$//Rn546pFSoidu9R870BQe1ay8SvOKWsSVEZvuuN2BAqAmtujdnvG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
