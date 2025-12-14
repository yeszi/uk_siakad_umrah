-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 14, 2025 at 10:50 AM
-- Server version: 9.1.0
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siakad_fttk`
--

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
CREATE TABLE IF NOT EXISTS `dosen` (
  `nidn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`nidn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`nidn`, `nama`) VALUES
('0025038904', 'Muhamad Radzi Rathomi S.Kom, M.Cs'),
('1028087501', 'Martaleli Bettiza S.Si, M.Sc');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

DROP TABLE IF EXISTS `jadwal`;
CREATE TABLE IF NOT EXISTS `jadwal` (
  `id_jadwal` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_mata_kuliah` int UNSIGNED NOT NULL,
  `id_ruangan` int UNSIGNED NOT NULL,
  `nidn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `hari` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jam` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `jadwal_id_mata_kuliah_foreign` (`id_mata_kuliah`),
  KEY `jadwal_id_ruangan_foreign` (`id_ruangan`),
  KEY `jadwal_nidn_foreign` (`nidn`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `nama_kelas`, `id_mata_kuliah`, `id_ruangan`, `nidn`, `hari`, `jam`) VALUES
(1, 'A', 1, 1, '0025038904', 'Senin', '08:00 - 10:30'),
(2, 'A', 2, 3, '0025038904', 'Rabu', '10:00 - 12.30'),
(4, 'A', 3, 4, '1028087501', 'Kamis', '07:30 - 09:30'),
(5, 'A', 5, 4, '1028087501', 'Kamis', '13.30 - 16.30'),
(6, 'B', 6, 5, '0025038904', 'Selasa', '07:30 - 09:30'),
(7, 'C', 7, 2, '0025038904', 'Rabu', '10:00 - 12.30'),
(8, 'ABC', 5, 3, '0025038904', 'Kamis', '08.00-10.00');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `nim` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`) VALUES
('2201020130', 'Grayesi Silitonga'),
('2201020135', 'Annisya Awari');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

DROP TABLE IF EXISTS `mata_kuliah`;
CREATE TABLE IF NOT EXISTS `mata_kuliah` (
  `id_mata_kuliah` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_mata_kuliah` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_mata_kuliah` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sks` int NOT NULL,
  PRIMARY KEY (`id_mata_kuliah`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id_mata_kuliah`, `kode_mata_kuliah`, `nama_mata_kuliah`, `sks`) VALUES
(1, 'INF11017', 'Pemrograman Web', 4),
(2, 'INF11018', 'Data Mining', 3),
(3, 'INF11019', 'Metode Numerik', 3),
(4, 'INF11020', 'Statistika & Probabilitas', 3),
(5, 'INF11026', 'Basis Data', 4),
(6, 'INF11027', 'Dasar Pemograman', 4),
(7, 'INF11030', 'TBFO', 3);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2025-10-29-064447', 'App\\Database\\Migrations\\CreateTabelMahasiswa', 'default', 'App', 1761720338, 1),
(2, '2025-10-29-064727', 'App\\Database\\Migrations\\CreateTabelDosen', 'default', 'App', 1761720486, 2),
(3, '2025-10-29-064937', 'App\\Database\\Migrations\\CreateTabelMataKuliah', 'default', 'App', 1761720645, 3),
(4, '2025-10-29-065110', 'App\\Database\\Migrations\\CreateTabelRuangan', 'default', 'App', 1761720722, 4),
(5, '2025-10-29-065252', 'App\\Database\\Migrations\\CreateTabelJadwal', 'default', 'App', 1761720792, 5),
(6, '2025-10-29-065513', 'App\\Database\\Migrations\\CreateTabelRencanaStudi', 'default', 'App', 1761720926, 6),
(7, '2025-10-29-065725', 'App\\Database\\Migrations\\CreateTabelNilaiMutu', 'default', 'App', 1761721059, 7),
(8, '2025-10-29-065945', 'App\\Database\\Migrations\\CreateTabelUser', 'default', 'App', 1761721197, 8);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_mutu`
--

DROP TABLE IF EXISTS `nilai_mutu`;
CREATE TABLE IF NOT EXISTS `nilai_mutu` (
  `nilai_huruf` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nilai_mutu` decimal(3,2) NOT NULL,
  PRIMARY KEY (`nilai_huruf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_mutu`
--

INSERT INTO `nilai_mutu` (`nilai_huruf`, `nilai_mutu`) VALUES
('A', 4.00),
('A-', 3.50),
('B', 3.00),
('B-', 2.50),
('C', 2.00),
('C-', 1.50),
('D', 1.00),
('E', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `rencana_studi`
--

DROP TABLE IF EXISTS `rencana_studi`;
CREATE TABLE IF NOT EXISTS `rencana_studi` (
  `id_rencana_studi` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nim` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_jadwal` int UNSIGNED NOT NULL,
  `nilai_angka` float DEFAULT NULL,
  `nilai_huruf` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_rencana_studi`),
  KEY `rencana_studi_nim_foreign` (`nim`),
  KEY `rencana_studi_id_jadwal_foreign` (`id_jadwal`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rencana_studi`
--

INSERT INTO `rencana_studi` (`id_rencana_studi`, `nim`, `id_jadwal`, `nilai_angka`, `nilai_huruf`) VALUES
(13, '2201020130', 1, 85, 'A'),
(14, '2201020130', 8, 88, 'A');

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

DROP TABLE IF EXISTS `ruangan`;
CREATE TABLE IF NOT EXISTS `ruangan` (
  `id_ruangan` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_ruangan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_ruangan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `nama_ruangan`) VALUES
(1, 'Ruang 07 FTTK'),
(2, 'Ruang 08 FTTK'),
(3, 'Lab Komputer FTTK'),
(4, 'Ruang 02 FTTK'),
(5, 'Ruang 10 FTTK');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_user` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','mahasiswa','dosen') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'mahasiswa',
  `kode_peran` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `nama_user` (`nama_user`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `password_hash`, `role`, `kode_peran`) VALUES
(1, 'admin', '$2y$12$AC/LT/cj..HlECagoimgKO1FisjcKXRZ46npF15yupqVg04PQtNwq', 'admin', NULL),
(2, 'pak radzi', '$2y$10$9ZsOOItWACx5IScK5e8q8eqSn3.oRp70tMUXxvmW7FBcUxVo1SJCC', 'dosen', '0025038904'),
(3, 'bu ibet', '$2y$10$Du9dfcgVWMXaHM5kVnbOKuwJQMZR9.d2YJh4sEbSFfct2GLZtCKY2', 'dosen', '1028087501	'),
(4, 'grayesi', '$2y$12$/1Z/fW0WI.d0ehD7/7pHl.t0Jsr3H255blp13odveXz1TcZVXHJZ2', 'mahasiswa', '2201020130');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_id_mata_kuliah_foreign` FOREIGN KEY (`id_mata_kuliah`) REFERENCES `mata_kuliah` (`id_mata_kuliah`) ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_id_ruangan_foreign` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_nidn_foreign` FOREIGN KEY (`nidn`) REFERENCES `dosen` (`nidn`) ON UPDATE CASCADE;

--
-- Constraints for table `rencana_studi`
--
ALTER TABLE `rencana_studi`
  ADD CONSTRAINT `rencana_studi_id_jadwal_foreign` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `rencana_studi_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
