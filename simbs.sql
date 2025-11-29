-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 05:44 AM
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
  `id_buku` int(11) NOT NULL,
  `nama_buku` varchar(50) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp(),
  `deskripsi` text NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `penulis` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `nama_buku`, `tanggal_input`, `deskripsi`, `gambar`, `id_kategori`, `penulis`) VALUES
(1, 'Laut Bercerita', '2025-11-28 15:08:15', 'Novel fiksi tentang kehidupan aktivis era 90an.', 'laut.jpg', 1, 'Leila S. Chudori'),
(2, 'Bumi', '2025-11-28 15:08:15', 'Novel petualangan fiksi karya Tere Liye.', 'bumi.jpg', 1, 'Tere Liye'),
(3, 'Pulang', '2025-11-28 15:08:15', 'Kisah keluarga, konflik, dan perjalanan hidup.', 'pulang.jpg', 1, 'Tere Liye'),
(4, 'Nebula', '2025-11-28 15:08:15', 'Novel fantasi dengan alur imajinatif.', 'nebula.jpg', 1, 'Tere Liye'),
(5, 'Filosofi Teras', '2025-11-28 15:09:13', 'Buku pengantar Stoisisme untuk kehidupan modern.', 'filosofi.jpg', 2, 'Henry Manampiring'),
(6, 'Atomic Habits', '2025-11-28 15:09:13', 'Cara membangun kebiasaan kecil yang berdampak besar.', 'atomic.jpg', 2, 'James Clear'),
(7, 'Koala Kumal', '2025-11-28 15:09:13', 'Berceritakan seorang Dika yang mengalami kekecewaan dalam urusan cinta berulang kali.', 'koala.png', 2, 'Raditya Dika'),
(8, 'Berani Tidak Disukai', '2025-11-28 15:09:13', 'Psikologi Adlerian tentang kebebasan diri.', 'berani.jpg', 2, 'Ichiro Kishimi & Fumitake Koga'),
(10, 'Sejarah Dunia yang Disembunyikan', '2025-11-28 15:13:06', 'Mengungkap sisi gelap sejarah dunia.', 'dunia.png', 3, 'Jonathan Black'),
(11, 'Indonesia Dalam Arus Sejarah', '2025-11-28 15:13:06', 'Sejarah perkembangan Indonesia dari masa ke masa.', 'indonesia.png', 3, 'Andrew Roberts'),
(12, 'Napoleon: A Life', '2025-11-28 15:13:06', 'Biografi lengkap Napoleon Bonaparte.', 'napoleon.jpg', 3, 'Winston Churchill'),
(13, 'China: Warisan Klasik dan Daya Dinamis yang Mengge', '2025-11-28 15:13:06', 'Membahas sejarah China dari masa prasejarah hingga menjadi negara modern.', 'cina.png', 3, 'Jursa Chandra');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'Fiksi', '2025-11-28 15:02:24'),
(2, 'Non Fiksi', '2025-11-28 15:02:24'),
(3, 'Sejarah', '2025-11-28 15:02:24');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`) VALUES
(1, 'citra', 'citra@gmail.com', '$2y$10$4Fh.5mgh9eSxQFWkgT0VFOPJp1x/eVKz6VAwHsGLNA61o8rVtNp0C'),
(2, 'kiki', 'kiki@gmail.com', '$2y$10$.OXIHAw164zVgfpFliZk0u833iELKREk5vlK36ClqvOLx58QDd04q');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `fk_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
