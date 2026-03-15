-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 22, 2026 at 08:37 AM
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
-- Database: `db_peminjaman_alat2`
--

-- --------------------------------------------------------

--
-- Table structure for table `alat`
--

CREATE TABLE `alat` (
  `id_alat` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `nama_alat` varchar(100) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `kondisi` enum('Baik','Rusak') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alat`
--

INSERT INTO `alat` (`id_alat`, `id_kategori`, `nama_alat`, `stok`, `kondisi`) VALUES
(1, 2, 'bola', 111, 'Baik'),
(2, 4, 'piano', 780, 'Baik');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(2, 'Olahraga'),
(4, 'musik');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu`) VALUES
(3, 1, 'Admin mengubah status peminjaman ID 1 menjadi Menunggu', '2026-02-12 11:21:59'),
(4, 1, 'Admin mengubah status peminjaman ID 1 menjadi Ditolak', '2026-02-12 11:22:03'),
(5, 1, 'Admin mengubah status peminjaman ID 1 menjadi Disetujui', '2026-02-12 11:22:10'),
(6, 1, 'Admin mengubah status peminjaman ID 2 menjadi Ditolak', '2026-02-12 11:32:46'),
(7, 1, 'Admin mengubah status peminjaman ID 2 menjadi Disetujui', '2026-02-12 11:32:50'),
(8, 1, 'Admin memproses pengembalian alat ID 1 (Transaksi Selesai)', '2026-02-12 11:32:58'),
(9, 1, 'Admin mengubah status peminjaman ID 2 menjadi Disetujui', '2026-02-12 11:33:13'),
(10, 1, 'Admin memproses pengembalian alat ID 1 (Transaksi Selesai)', '2026-02-12 11:33:32'),
(11, 1, 'Admin mengubah status peminjaman ID 3 menjadi Disetujui', '2026-02-12 11:34:03'),
(12, 1, 'Admin memproses pengembalian alat ID 1 (Transaksi Selesai)', '2026-02-12 11:34:24'),
(13, 1, 'Admin mengubah status peminjaman ID 3 menjadi Disetujui', '2026-02-12 11:36:09'),
(14, 1, 'Admin memproses pengembalian alat ID 1 (Transaksi Selesai)', '2026-02-12 11:37:29'),
(15, 1, 'Admin mengubah status peminjaman ID 3 menjadi Disetujui', '2026-02-12 11:41:58'),
(16, 1, 'Admin memproses pengembalian alat (ID Transaksi: 3)', '2026-02-12 11:42:02'),
(17, 1, 'Admin memproses pengembalian alat (ID Transaksi: 1)', '2026-02-12 11:42:11'),
(18, 1, 'Admin mengubah status peminjaman ID 2 menjadi Disetujui', '2026-02-12 11:46:45'),
(19, 1, 'Admin memproses pengembalian alat (ID Transaksi: 2)', '2026-02-12 11:46:48'),
(20, 1, 'Admin mengubah status peminjaman ID 4 menjadi Disetujui', '2026-02-12 11:52:16'),
(21, 1, 'Admin memproses pengembalian alat (ID Transaksi: 4)', '2026-02-12 11:52:31'),
(22, 1, 'Admin mengubah status peminjaman ID 1 menjadi Disetujui', '2026-02-20 07:33:19'),
(23, 1, 'Admin memproses pengembalian alat (ID Transaksi: 1)', '2026-02-20 07:33:26'),
(24, 1, 'Admin memproses pengembalian alat (ID Transaksi: 1)', '2026-02-20 07:33:41'),
(25, 1, 'Admin menghapus User ID: 6 beserta riwayat peminjamannya', '2026-02-20 07:34:12'),
(26, 1, 'Admin mengubah status peminjaman ID 1 menjadi Disetujui', '2026-02-20 07:35:13'),
(27, 1, 'Admin menyelesaikan transaksi ID: 1', '2026-02-20 07:39:23'),
(28, 1, 'Admin mengubah status peminjaman ID 1 menjadi Disetujui', '2026-02-20 07:39:36'),
(29, 1, 'Admin menyelesaikan transaksi ID: 1', '2026-02-20 07:39:40'),
(30, 1, 'Admin mengubah status peminjaman ID 1 menjadi Disetujui', '2026-02-20 07:55:57'),
(31, 1, 'Admin menyelesaikan transaksi ID: 1', '2026-02-20 07:56:00'),
(32, 1, 'Admin mengubah status peminjaman ID 5 menjadi Disetujui', '2026-02-20 08:03:46'),
(33, 1, 'Admin mengubah kategori ID 2 menjadi Olahraga', '2026-02-20 08:07:34'),
(34, 1, 'Admin mengubah status peminjaman ID 5 menjadi Disetujui', '2026-02-20 09:03:43'),
(35, 1, 'Admin menyelesaikan transaksi ID: 5', '2026-02-20 09:04:49');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_alat` int(11) DEFAULT NULL,
  `tgl_pinjam` date DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `id_alat`, `tgl_pinjam`, `tgl_kembali`, `status`) VALUES
(1, 5, 1, '2026-02-03', '2026-02-21', 'Selesai'),
(3, 5, 1, '2026-02-06', '2026-02-13', ''),
(5, 5, 2, '2026-02-21', '2026-02-28', 'Selesai'),
(6, 5, 1, '2026-02-13', '2026-02-28', 'Disetujui'),
(7, 5, 1, '2026-02-20', '2026-02-28', 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int(11) NOT NULL,
  `id_peminjaman` int(11) DEFAULT NULL,
  `tgl_pengembalian` date DEFAULT NULL,
  `kondisi_alat` enum('Baik','Rusak') DEFAULT NULL,
  `denda` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` enum('admin','petugas','peminjam') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `level`, `created_at`) VALUES
(1, 'Administratorr', 'admin', 'admin123', 'admin', '2026-02-11 02:06:57'),
(5, 'nabila', 'wanglin', 'wanglin123', 'peminjam', '2026-02-12 11:02:03'),
(8, 'putri', 'putri', 'putri123', 'petugas', '2026-02-20 08:02:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id_alat`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_alat` (`id_alat`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD KEY `id_peminjaman` (`id_peminjaman`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat`
--
ALTER TABLE `alat`
  MODIFY `id_alat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
