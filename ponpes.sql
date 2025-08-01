-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2025 at 12:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ponpes`
--

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `id_materi` int(11) NOT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
  `id_waktu` int(11) NOT NULL,
  `id_ustadz` int(11) NOT NULL,
  `kelas` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_materi`, `hari`, `id_waktu`, `id_ustadz`, `kelas`) VALUES
(7, 1, 'senin', 1, 5, 'XI MIPA 2'),
(8, 2, 'selasa', 1, 6, 'XI MIPA 2'),
(14, 3, 'jumat', 1, 6, 'XI MIPA 1');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `materi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `materi`) VALUES
(1, 'Tahfidz'),
(2, 'Murottal'),
(3, 'Tilawah'),
(4, 'Kitab Kuning');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_santri` int(11) NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `tahun` varchar(9) NOT NULL,
  `jumlah` decimal(10,0) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('lunas','belum lunas') NOT NULL DEFAULT 'belum lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_santri`, `bulan`, `tahun`, `jumlah`, `tanggal_bayar`, `metode_pembayaran`, `bukti_pembayaran`, `status`) VALUES
(15, 2, 'Januari', '2025', 250000, '2025-01-10', 'Transfer', 'bukti_jan_2.jpg', 'belum lunas'),
(16, 2, 'Februari', '2025', 250000, '2025-02-12', 'Cash', 'bukti_feb_2.jpg', 'lunas'),
(17, 15, 'Maret', '2025', 250000, '2025-05-10', 'Transfer', '681f73c740193.jpg', 'belum lunas'),
(18, 15, 'April', '2025', 250000, '2025-04-09', 'Cash', 'bukti_apr_15.jpg', 'lunas'),
(19, 16, 'Mei', '2025', 250000, '2025-05-01', 'Transfer', 'bukti_mei_16.jpg', 'lunas'),
(20, 16, 'Juni', '2025', 250000, '2025-06-02', 'Transfer', 'bukti_jun_16.jpg', 'belum lunas'),
(21, 15, 'Januari', '2025', 2000000, '2025-05-11', 'Transfer', '681f9c23d3612.jpg', 'lunas');

-- --------------------------------------------------------

--
-- Table structure for table `perizinan`
--

CREATE TABLE `perizinan` (
  `id_perizinan` int(11) NOT NULL,
  `id_santri` int(11) NOT NULL,
  `tanggal_izin` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('diajukan','disetujui','ditolak') NOT NULL DEFAULT 'diajukan',
  `alasan_penolakan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perizinan`
--

INSERT INTO `perizinan` (`id_perizinan`, `id_santri`, `tanggal_izin`, `tanggal_kembali`, `alasan`, `status`, `alasan_penolakan`) VALUES
(11, 1, '2025-05-07', '2025-05-22', 'Sakit', 'disetujui', NULL),
(13, 15, '2025-05-08', '2025-05-09', 'Kangen', 'diajukan', NULL),
(14, 15, '2025-05-09', '2025-05-30', 'Pengen\r\n\r\n', 'ditolak', 'Alasan tidak masuk akal'),
(16, 15, '2025-05-18', '2025-05-25', 'Oke\r\n\r\n', 'disetujui', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `santri`
--

CREATE TABLE `santri` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `nama_ortu` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','keluar','alumni') NOT NULL DEFAULT 'aktif',
  `id_ustadz` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `santri`
--

INSERT INTO `santri` (`id`, `nama`, `kelas`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `tanggal_masuk`, `nama_ortu`, `alamat`, `foto`, `status`, `id_ustadz`) VALUES
(15, 'Santri Baru', 'XI MIPA 2', 'Laki-laki', 'Surabaya', '2025-05-09', '2025-05-17', 'Nurdin N', 'Jl Baru Lagi', '681cfc4286ebd.jpeg', 'aktif', 5),
(16, 'Jono', 'XI MIPA 1', 'Laki-laki', 'Surabaya', '2025-05-08', '2025-05-30', 'Hoho', 'Jl Kocak Udah Ijo Ini', '681d23d4dacca.jpeg', 'aktif', 5),
(20, 'Joko Santri', 'XII IPS 1', 'Laki-laki', 'Nambo', '2025-05-03', '2025-05-24', 'Nurdin N', 'Jl Kocak Udah Ijo', '681fb1bb7a673.jpeg', 'aktif', 6);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','santri','ustadz') NOT NULL,
  `id_santri` int(11) DEFAULT NULL,
  `id_ustadz` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `role`, `id_santri`, `id_ustadz`) VALUES
(1, 'Admin 1', 'admin', '$2y$12$D9IzNAm7aWoHMBPxpGOPbe1yib8d6rGdqSgW8OmBvr6wIZtBnIss2', 'admin', NULL, NULL),
(5, 'Santri Baru', 'santribaru', '$2y$12$XSDX/tseKg5PZh4dkgON3.L1sVdtrpQWmr2hKzTy13j65QesuxhGK', 'santri', 15, NULL),
(7, 'Joko Santri', 'jokosantri', '$2y$10$gEF9ggHyMlJULjkKHW.tTePYepmbbvOE54ffO5s31B4iKHRijjGaW', 'santri', 20, NULL),
(9, 'Apep', 'ustadzapep', '$2y$10$TxuY2swRRufCmuBk8Zz3sufA1gR/WuI2Y4/ywYnlJcPgHuRuRhPvu', 'ustadz', NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `ustadz`
--

CREATE TABLE `ustadz` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nip` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ustadz`
--

INSERT INTO `ustadz` (`id`, `nama`, `nip`) VALUES
(5, 'Apep', '000111'),
(6, 'Irsyad', '000222');

-- --------------------------------------------------------

--
-- Table structure for table `waktu`
--

CREATE TABLE `waktu` (
  `id` int(11) NOT NULL,
  `waktu` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `waktu`
--

INSERT INTO `waktu` (`id`, `waktu`) VALUES
(1, 'Ba\'da Subuh'),
(2, 'Qobla Dhuha'),
(3, 'Ba\'da Dhuha'),
(4, 'Ba\'da Dzuhur'),
(5, 'Ba\'da Ashar'),
(6, 'Ba\'da Maghrib'),
(7, 'Ba\'da Isya');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_materi` (`id_materi`),
  ADD KEY `id_ustadz` (`id_ustadz`),
  ADD KEY `id_waktu` (`id_waktu`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indexes for table `perizinan`
--
ALTER TABLE `perizinan`
  ADD PRIMARY KEY (`id_perizinan`);

--
-- Indexes for table `santri`
--
ALTER TABLE `santri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_santri_ustadz` (`id_ustadz`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_santri` (`id_santri`),
  ADD KEY `id_ustadz` (`id_ustadz`);

--
-- Indexes for table `ustadz`
--
ALTER TABLE `ustadz`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `waktu`
--
ALTER TABLE `waktu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `perizinan`
--
ALTER TABLE `perizinan`
  MODIFY `id_perizinan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `santri`
--
ALTER TABLE `santri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ustadz`
--
ALTER TABLE `ustadz`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `waktu`
--
ALTER TABLE `waktu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_materi`) REFERENCES `materi` (`id`),
  ADD CONSTRAINT `jadwal_ibfk_2` FOREIGN KEY (`id_ustadz`) REFERENCES `ustadz` (`id`),
  ADD CONSTRAINT `jadwal_ibfk_3` FOREIGN KEY (`id_waktu`) REFERENCES `waktu` (`id`);

--
-- Constraints for table `santri`
--
ALTER TABLE `santri`
  ADD CONSTRAINT `fk_santri_ustadz` FOREIGN KEY (`id_ustadz`) REFERENCES `ustadz` (`id`);

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_santri`) REFERENCES `santri` (`id`),
  ADD CONSTRAINT `user_ibfk_2` FOREIGN KEY (`id_ustadz`) REFERENCES `ustadz` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
