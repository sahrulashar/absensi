-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2025 at 04:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi_smk4`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `foto_masuk` varchar(225) NOT NULL,
  `jam_sebelum_istirahat` time DEFAULT NULL,
  `foto_sebelum_istirahat` varchar(225) NOT NULL,
  `jam_setelah_istirahat` time DEFAULT NULL,
  `foto_setelah_istirahat` varchar(225) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `jam_keluar` time DEFAULT NULL,
  `foto_keluar` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `id_siswa`, `tanggal_masuk`, `jam_masuk`, `foto_masuk`, `jam_sebelum_istirahat`, `foto_sebelum_istirahat`, `jam_setelah_istirahat`, `foto_setelah_istirahat`, `tanggal_keluar`, `jam_keluar`, `foto_keluar`) VALUES
(36, 3, '2025-03-24', '08:54:31', 'masuk_3_2025-03-24_15-54-35.png', '00:00:00', '', '00:00:00', '0', '2025-03-24', '22:54:35', 'keluar_36_2025-03-24_15-54-59.png'),
(39, 3, '2025-03-26', '18:46:59', 'masuk_3_2025-03-26_11-47-22.png', '00:00:00', '', '00:00:00', '0', '2025-03-26', '18:47:22', 'keluar_39_2025-03-26_11-47-28.png'),
(42, 3, '2025-03-27', '06:30:33', 'masuk_3_2025-03-27_16-30-47.png', '00:00:00', '', '00:00:00', '0', '2025-03-27', '23:30:47', 'keluar_42_2025-03-27_16-31-17.png'),
(44, 3, '2025-03-28', '18:27:52', 'masuk_3_2025-03-28_11-28-16.png', '00:00:00', '', '00:00:00', '0', '2025-03-28', '18:28:16', 'keluar_44_2025-03-28_11-28-23.png'),
(45, 3, '2025-03-29', '16:04:49', 'masuk_3_2025-03-29_09-04-54.png', '00:00:00', '', '00:00:00', '0', '2025-03-29', '16:04:54', 'keluar_45_2025-03-29_09-04-59.png'),
(48, 3, '2025-03-30', '13:16:26', 'masuk_3_2025-03-30_07-16-30.png', '00:00:00', '', '00:00:00', '0', '2025-03-30', '16:13:22', 'keluar_48_2025-03-30_10-13-26.png'),
(49, 3, '2025-04-09', '08:38:39', 'masuk_3_2025-04-09_02-38-55.png', '00:00:00', '', '00:00:00', '0', '2025-04-09', '10:20:07', 'keluar_49_2025-04-09_04-20-13.png'),
(55, 3, '2025-06-10', '15:11:24', 'masuk_3_2025-06-10_09-11-34.png', '15:11:38', 'sebelum_istirahat_55_2025-06-10_09-11-47.png', '15:11:47', 'setelah_istirahat_55_2025-06-10_09-11-58.png', '2025-06-10', '15:18:03', 'keluar_55_2025-06-10_09-18-14.png'),
(57, 3, '2025-06-11', '14:23:40', 'masuk_3_2025-06-11_08-23-56.png', '14:23:56', 'sebelum_istirahat_57_2025-06-11_08-24-03.png', '14:24:03', 'setelah_istirahat_57_2025-06-11_08-24-07.png', '2025-06-11', '14:24:07', 'keluar_57_2025-06-11_08-24-13.png'),
(58, 3, '2025-06-16', '07:59:50', 'masuk_3_2025-06-16_02-00-00.png', NULL, '', NULL, '', '0000-00-00', NULL, ''),
(59, 3, '2025-06-19', '09:09:44', 'masuk_3_2025-06-19_03-09-50.png', '13:59:52', 'sebelum_istirahat_59_2025-06-19_07-59-57.png', '13:59:57', 'setelah_istirahat_59_2025-06-19_08-00-08.png', '2025-06-19', '14:00:19', 'keluar_59_2025-06-19_08-00-22.png'),
(60, 3, '2025-06-20', '09:21:08', 'masuk_3_2025-06-20_03-21-25.png', '14:02:08', 'sebelum_istirahat_60_2025-06-20_08-02-17.png', '14:02:17', 'setelah_istirahat_60_2025-06-20_08-02-21.png', '0000-00-00', NULL, ''),
(61, 3, '2025-06-26', '21:56:32', 'masuk_3_2025-06-26_15-56-46.png', '22:05:07', 'sebelum_istirahat_61_2025-06-26_16-05-11.png', '22:05:11', 'setelah_istirahat_61_2025-06-26_16-05-18.png', '2025-06-26', '22:05:18', 'keluar_61_2025-06-26_16-05-24.png'),
(62, 3, '2025-07-15', '07:53:36', 'masuk_3_2025-07-15_01-53-42.png', NULL, '', NULL, '', '0000-00-00', NULL, ''),
(63, 3, '2025-07-21', '09:31:48', 'masuk_3_2025-07-21_03-31-55.png', NULL, '', NULL, '', '0000-00-00', NULL, ''),
(64, 1138, '2025-08-11', '10:47:05', 'masuk_1138_2025-08-11_04-47-11.png', '10:47:11', 'sebelum_istirahat_64_2025-08-11_04-47-19.png', NULL, '', '0000-00-00', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id`, `jabatan`) VALUES
(2, 'Guru'),
(3, 'Siswa'),
(13, 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `ketidakhadiran`
--

CREATE TABLE `ketidakhadiran` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `keterangan` varchar(225) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` varchar(225) NOT NULL,
  `file` varchar(225) NOT NULL,
  `status_pengajuan` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_absen`
--

CREATE TABLE `lokasi_absen` (
  `id` int(11) NOT NULL,
  `nama_lokasi` varchar(225) NOT NULL,
  `alamat_lokasi` varchar(225) NOT NULL,
  `tipe_lokasi` varchar(225) NOT NULL,
  `latitude` varchar(50) NOT NULL,
  `longitude` varchar(50) NOT NULL,
  `radius` int(11) NOT NULL,
  `zona_waktu` varchar(4) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_istirahat` time NOT NULL,
  `jam_masuk_istirahat` time NOT NULL,
  `jam_pulang` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi_absen`
--

INSERT INTO `lokasi_absen` (`id`, `nama_lokasi`, `alamat_lokasi`, `tipe_lokasi`, `latitude`, `longitude`, `radius`, `zona_waktu`, `jam_masuk`, `jam_istirahat`, `jam_masuk_istirahat`, `jam_pulang`) VALUES
(1, 'SMKN 4 SOPPENG', 'JL. KAYANGAN LORONG TERATAI NO 121', 'Sekolah', '-4.3590385', '119.8832064', 100, 'WITA', '07:30:00', '00:00:00', '00:00:00', '03:00:00'),
(5, 'Kata Studio', 'Jl. Paddanreng Watu, Lemba, Kec. Lalabata, Kabupaten Soppeng', 'Kantor', '-4.351810', '119.895574', 10000, 'WITA', '08:00:00', '00:00:00', '00:00:00', '16:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nip` int(50) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `jenis_kelamin` varchar(50) NOT NULL,
  `alamat` varchar(225) NOT NULL,
  `no_hp` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `lokasi_absen` varchar(225) NOT NULL,
  `foto` varchar(223) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nip`, `nama`, `jenis_kelamin`, `alamat`, `no_hp`, `jabatan`, `lokasi_absen`, `foto`) VALUES
(1, 2204080, 'M Rizal R', 'Laki-Laki', 'Jl.Kayangan No.2 ', '085715550544', 'Admin', 'SMKN 4 SOPPENG', 'ryz.jpg'),
(3, 2204081, 'Ryz', 'Laki-Laki', 'Nusa Indah Gowa', '1231231233', 'Siswa', 'SMKN 4 SOPPENG', 'ti.jpg'),
(1137, 0, 'admin', 'Laki-Laki', 'Jl.Kayangan LR.Teratai Soppeng', '-', 'Admin', 'SMKN 4 SOPPENG', 'cropped-SMKN-4.jpg'),
(1138, 87942787, 'sherly', 'Perempuan', 'Rompegading,Soppeng', '-', 'Siswa', 'Kata Studio', 'Sherly5.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(50) NOT NULL,
  `id_siswa` int(50) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `status` varchar(225) NOT NULL,
  `role` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `id_siswa`, `username`, `password`, `status`, `role`) VALUES
(1, 1, 'Ryzhal', '$2y$10$.BcsCH1iWX6mTV/pNwWtrOzImJOU4pftaf.hEvw98Eh6h3yuZP/GW', 'Aktif', 'admin'),
(11, 3, 'ryz', '$2y$10$mqufbjhTyyH.bIYyoC0KRu0ZWmOKVblcE.HB2Q5CsxhrhKsy/7HWK', 'Aktif', 'user'),
(14, 1137, 'admin', '$2y$12$cSgOx/MuA7JCSqdhk9bGr.QEALWxt31JECn8haQbYpEiI8vtRnziO', 'Aktif', 'admin'),
(15, 1138, 'sherly', '$2y$12$zn/Xt.us0gxydqKYxn1jMOHIGhl7UcHiSoSHehrK7qAbAYYbLfI.C', 'Aktif', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pegawai` (`id_siswa`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ketidakhadiran`
--
ALTER TABLE `ketidakhadiran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `lokasi_absen`
--
ALTER TABLE `lokasi_absen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ketidakhadiran`
--
ALTER TABLE `ketidakhadiran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lokasi_absen`
--
ALTER TABLE `lokasi_absen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1139;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ketidakhadiran`
--
ALTER TABLE `ketidakhadiran`
  ADD CONSTRAINT `ketidakhadiran_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
