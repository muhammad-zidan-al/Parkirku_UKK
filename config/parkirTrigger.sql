-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Apr 2026 pada 17.47
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parkir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(50) NOT NULL,
  `kapasitas` int(5) NOT NULL,
  `terisi` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`) VALUES
(2, 'B1', 248, 2),
(3, 'B2', 250, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `plat_nomor` varchar(15) NOT NULL,
  `jenis_kendaraan` varchar(20) NOT NULL,
  `warna` varchar(20) NOT NULL,
  `pemilik` varchar(100) NOT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `plat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`) VALUES
(1, 'D 3211 CC', 'Honda Beat 110cc', 'oren', 'Asep', 1),
(5, 'Z 8932 CK', 'Honda Vario 160cc', 'Silver ', 'Rend', 1),
(6, 'P 3356 OC', 'Yamaha R1', 'Gold', 'Kuz', 1),
(7, 'DK 9091 BK', 'Yamaha R1', 'Biru', 'Kaks', 1),
(8, 'F 3033 FS', 'Honda Brio', 'Merah', 'Jona', 37),
(15, 'FS 2123 CO', 'Avanza', 'Silver ', 'boy', 1),
(16, 'R 2223 RT', 'Honda Scopy', 'Putih', 'Prima', 1),
(17, 'D 3378 PR', 'Honda Vario 110cc', 'Abu', 'MZA', 1),
(18, 'BA 4321 CI', 'Honda Scopy', 'Silver', 'Jes', 1),
(19, 'D 1234 ABC', 'Honda Vario', 'Hitam', 'Andi', 1),
(20, 'B 9999 XYZ', 'Toyota Avanza', 'Putih', 'Budi', 1),
(28, 'BD 3788 CC', 'Yamaha Jupiter Z.', 'Biru ', 'NDIA', 1),
(29, 'D 4567 DEF', 'Yamaha NMAX', 'Biru', 'Citra', 1),
(30, 'Z 1122 GHI', 'Daihatsu Sigra', 'Silver', 'Dadang', 1),
(31, 'B 3344 JKL', 'Mitsubishi Xpander', 'Abu-abu', 'Eka', 1),
(32, 'D 5566 MNO', 'Honda Beat', 'Merah', 'Fajar', 1),
(33, 'F 7788 PQR', 'Suzuki Ertiga', 'Cokelat', 'Gita', 1),
(34, 'D 9900 STU', 'Kawasaki Ninja', 'Hijau', 'Hendi', 1),
(35, 'B 2233 VWX', 'Honda HR-V', 'Hitam', 'Indah', 1),
(36, 'E 4455 YZA', 'Yamaha Mio', 'Kuning', 'Joko', 1),
(37, 'D 6677 BCD', 'Toyota Fortuner', 'Putih', 'Kurnia', 1),
(38, 'Z 8899 EFG', 'Honda Scoopy', 'Krem', 'Lilis', 1);

--
-- Trigger `tb_kendaraan`
--
DELIMITER $$
CREATE TRIGGER `log_hapus_kendaraan` AFTER DELETE ON `tb_kendaraan` FOR EACH ROW BEGIN
    INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
    VALUES (
        OLD.id_user,
        CONCAT('Menghapus kendaraan dengan plat nomor ', OLD.plat_nomor),
        NOW()
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `log_tambah_kendaraan` AFTER INSERT ON `tb_kendaraan` FOR EACH ROW BEGIN
    INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
    VALUES (
        NEW.id_user,
        CONCAT('Menambahkan kendaraan dengan plat nomor ', NEW.plat_nomor),
        NOW()
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `log_update_kendaraan` AFTER UPDATE ON `tb_kendaraan` FOR EACH ROW BEGIN
    INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
    VALUES (
        NEW.id_user,
        CONCAT('Mengupdate kendaraan dengan plat nomor ', NEW.plat_nomor),
        NOW()
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` varchar(100) DEFAULT NULL,
  `waktu_aktivitas` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(10, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-03-01 14:16:53'),
(11, 17, 'Kendaraan dengan ID 7 Masuk ke area B1', '2026-03-05 10:28:55'),
(12, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-03-05 10:30:04'),
(13, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-03-05 12:17:20'),
(14, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-03-05 12:18:11'),
(15, 33, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-03-05 13:55:44'),
(16, 33, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-03-05 14:11:17'),
(17, 17, 'Kendaraan dengan ID 7 Keluar dari area parkir B1', '2026-03-05 14:11:32'),
(18, 1, 'Mengupdate kendaraan dengan plat nomor DK 9091 BK', '2026-03-07 10:03:08'),
(19, NULL, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-03-07 10:57:59'),
(20, 1, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-03-07 10:58:21'),
(21, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-03-31 12:38:30'),
(22, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-03-31 12:49:53'),
(23, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-01 14:33:09'),
(24, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-01 15:23:34'),
(25, 33, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-01 15:24:23'),
(28, 33, 'Kendaraan dengan ID 7 Masuk ke area B1', '2026-04-01 17:14:52'),
(29, 1, 'Mengupdate kendaraan dengan plat nomor FS 2123 CO', '2026-04-03 21:13:17'),
(30, 1, 'Mengupdate kendaraan dengan plat nomor FS 2123 CO', '2026-04-03 21:16:02'),
(31, 1, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-04 16:48:48'),
(32, 17, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-04 17:40:21'),
(33, 1, 'Menambahkan kendaraan dengan plat nomor D 3378 PR', '2026-04-04 20:40:41'),
(34, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-06 06:52:55'),
(35, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-06 07:06:27'),
(36, 1, 'Mengupdate kendaraan dengan plat nomor Z 8932 CK', '2026-04-06 07:28:43'),
(37, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-06 19:33:17'),
(38, 17, 'Kendaraan dengan ID 7 Keluar dari area parkir B1', '2026-04-06 19:33:42'),
(39, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-06 19:43:38'),
(40, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-06 19:52:04'),
(41, 17, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-04-06 20:31:16'),
(42, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-06 20:33:09'),
(43, 17, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-06 20:33:34'),
(44, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-06 20:34:44'),
(45, 17, 'Kendaraan dengan ID 17 Masuk ke area B1', '2026-04-06 20:35:19'),
(46, 17, 'Kendaraan dengan ID 17 Keluar dari area parkir B1', '2026-04-06 21:07:36'),
(47, 17, 'Kendaraan dengan ID 15 Masuk ke area B2', '2026-04-06 21:23:02'),
(48, 17, 'Kendaraan dengan ID 15 Keluar dari area parkir B2', '2026-04-06 21:31:52'),
(49, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-07 16:59:43'),
(50, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-07 17:11:09'),
(51, 17, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-07 17:24:46'),
(52, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-07 18:29:12'),
(53, 17, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-04-07 18:40:38'),
(54, 17, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-07 20:53:23'),
(55, 17, 'Kendaraan dengan ID 7 Masuk ke area B1', '2026-04-07 20:56:17'),
(56, 17, 'Kendaraan dengan ID 15 Masuk ke area B2', '2026-04-07 23:52:36'),
(57, 1, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-08 16:15:00'),
(58, 17, 'Kendaraan dengan ID 17 Masuk ke area B1', '2026-04-13 21:05:59'),
(59, 17, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-04-14 14:55:20'),
(60, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-14 14:57:24'),
(61, 17, 'Kendaraan dengan ID 7 Keluar dari area parkir B1', '2026-04-14 14:58:11'),
(62, 17, 'Kendaraan dengan ID 17 Keluar dari area parkir B1', '2026-04-14 16:07:22'),
(63, 17, 'Kendaraan dengan ID 15 Keluar dari area parkir B2', '2026-04-14 16:13:16'),
(64, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-15 11:49:37'),
(65, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-15 11:51:24'),
(66, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-17 18:14:11'),
(67, 33, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-18 22:05:30'),
(68, 33, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-18 22:05:38'),
(69, 1, 'Mengupdate kendaraan dengan plat nomor D 3211 CC', '2026-04-19 14:43:34'),
(70, 1, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-19 15:04:11'),
(71, 1, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-19 15:04:16'),
(72, 1, 'Mengupdate kendaraan dengan plat nomor D 3211 CC', '2026-04-19 21:52:28'),
(73, 1, 'Mengupdate kendaraan dengan plat nomor D 3211 CC', '2026-04-19 22:00:33'),
(74, 1, 'Menambahkan kendaraan dengan plat nomor BA 4321 CI', '2026-04-19 22:01:22'),
(75, 1, 'Mengupdate kendaraan dengan plat nomor R 2223 RT', '2026-04-19 22:01:38'),
(76, 1, 'Mengupdate kendaraan dengan plat nomor BA 4321 CI', '2026-04-19 22:01:50'),
(77, 37, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-19 22:02:49'),
(78, 37, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-19 22:07:20'),
(79, 1, 'Mengupdate kendaraan dengan plat nomor BA 4321 CI', '2026-04-19 22:09:53'),
(80, 1, 'Mengupdate kendaraan dengan plat nomor Z 8932 CK', '2026-04-20 15:34:08'),
(81, 1, 'Mengupdate kendaraan dengan plat nomor DK 9091 BK', '2026-04-20 15:34:16'),
(82, 1, 'Mengupdate kendaraan dengan plat nomor Z 8932 CK', '2026-04-20 15:34:53'),
(83, 37, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-20 15:35:22'),
(84, 37, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-20 15:35:27'),
(85, 37, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-20 15:35:31'),
(86, 27, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-20 17:29:35'),
(87, 27, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-20 17:32:15'),
(88, 27, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-20 17:39:52'),
(89, 27, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-20 17:39:59'),
(90, 17, 'Kendaraan dengan ID 18 Masuk ke area B1', '2026-04-20 17:48:17'),
(91, 17, 'Kendaraan dengan ID 18 Keluar dari area parkir B1', '2026-04-20 17:49:07'),
(92, 37, 'Mengupdate kendaraan dengan plat nomor F 3033 FS', '2026-04-21 11:32:13'),
(93, 1, 'Mengupdate kendaraan dengan plat nomor P 3356 OC', '2026-04-21 11:32:25'),
(94, 17, 'Kendaraan dengan ID 7 Masuk ke area B1', '2026-04-21 11:51:02'),
(95, 17, 'Kendaraan dengan ID 7 Keluar dari area parkir B1', '2026-04-21 12:06:28'),
(96, 17, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-21 12:37:30'),
(97, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-21 12:37:42'),
(98, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-21 12:38:10'),
(99, 17, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-04-22 09:54:36'),
(100, 1, 'Mengupdate kendaraan dengan plat nomor Z 8932 CK', '2026-04-22 10:03:45'),
(101, 17, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-24 14:47:30'),
(102, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-24 14:56:05'),
(103, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-24 15:57:49'),
(104, 17, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-24 15:58:23'),
(105, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-24 16:01:43'),
(106, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-24 16:03:50'),
(107, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-24 16:25:54'),
(108, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-25 07:36:25'),
(109, 17, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-25 08:04:36'),
(110, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-25 08:04:49'),
(111, 17, 'Kendaraan dengan ID 18 Masuk ke area B1', '2026-04-25 08:07:38'),
(112, 17, 'Kendaraan dengan ID 18 Keluar dari area parkir B1', '2026-04-25 08:07:52'),
(113, 17, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-04-27 05:57:14'),
(114, 17, 'Kendaraan dengan ID 18 Masuk ke area B1', '2026-04-27 06:00:59'),
(115, 17, 'Kendaraan dengan ID 16 Masuk ke area B1', '2026-04-27 06:03:12'),
(116, 17, 'Kendaraan dengan ID 15 Masuk ke area B2', '2026-04-27 06:06:33'),
(117, 17, 'Kendaraan dengan ID 7 Masuk ke area B1', '2026-04-27 06:09:09'),
(118, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-27 06:29:05'),
(119, 17, 'Kendaraan dengan ID 18 Keluar dari area parkir B1', '2026-04-27 06:41:02'),
(120, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-27 10:25:57'),
(121, 17, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-27 10:29:48'),
(122, 17, 'Kendaraan dengan ID 7 Keluar dari area parkir B1', '2026-04-27 10:30:09'),
(123, 17, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-27 11:57:12'),
(124, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-27 11:57:40'),
(125, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-27 12:09:29'),
(126, 17, 'Kendaraan dengan ID 15 Keluar dari area parkir B2', '2026-04-27 12:14:26'),
(127, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-27 12:17:43'),
(128, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-27 12:17:50'),
(129, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-27 12:25:07'),
(130, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-27 12:25:18'),
(131, 17, 'Kendaraan dengan ID 17 Masuk ke area B1', '2026-04-27 12:56:13'),
(132, 17, 'Kendaraan dengan ID 18 Masuk ke area B1', '2026-04-27 13:08:52'),
(133, 17, 'Kendaraan dengan ID 16 Masuk ke area B1', '2026-04-27 13:10:30'),
(134, 17, 'Kendaraan dengan ID 6 Masuk ke area B1', '2026-04-27 13:10:57'),
(135, 17, 'Kendaraan dengan ID 5 Masuk ke area B1', '2026-04-27 13:12:04'),
(136, 17, 'Kendaraan dengan ID 7 Masuk ke area B1', '2026-04-27 13:19:04'),
(137, 17, 'Kendaraan dengan ID 15 Masuk ke area B1', '2026-04-27 13:20:13'),
(138, 17, 'Kendaraan dengan ID 15 Keluar dari area parkir B1', '2026-04-27 13:21:28'),
(139, 17, 'Kendaraan dengan ID 7 Keluar dari area parkir B1', '2026-04-27 13:22:26'),
(140, 17, 'Kendaraan dengan ID 17 Keluar dari area parkir B1', '2026-04-27 13:43:12'),
(141, 17, 'Kendaraan dengan ID 15 Masuk ke area B2', '2026-04-27 13:45:55'),
(142, 17, 'Kendaraan dengan ID 15 Keluar dari area parkir B2', '2026-04-27 13:47:06'),
(143, 17, 'Kendaraan dengan ID 18 Keluar dari area parkir B1', '2026-04-27 13:48:32'),
(144, 17, 'Kendaraan dengan ID 1 Masuk ke area B1', '2026-04-27 16:10:07'),
(145, 17, 'Kendaraan dengan ID 16 Keluar dari area parkir B1', '2026-04-27 16:10:53'),
(146, 17, 'Kendaraan dengan ID 6 Keluar dari area parkir B1', '2026-04-27 16:12:11'),
(147, 17, 'Kendaraan dengan ID 5 Keluar dari area parkir B1', '2026-04-27 16:12:27'),
(148, 17, 'Kendaraan dengan ID 1 Keluar dari area parkir B1', '2026-04-27 16:12:45'),
(149, 17, 'Kendaraan dengan ID 8 Masuk ke area B2', '2026-04-27 21:58:48'),
(150, 17, 'Kendaraan dengan ID 8 Keluar dari area parkir B2', '2026-04-27 22:06:21'),
(151, 1, 'Menambahkan kendaraan dengan plat nomor D 1234 ABC', '2026-04-28 18:50:05'),
(152, 1, 'Menambahkan kendaraan dengan plat nomor B 9999 XYZ', '2026-04-28 18:50:05'),
(167, 1, 'Menambahkan kendaraan dengan plat nomor BD 3788 CC', '2026-04-28 21:11:54'),
(168, 17, 'Kendaraan dengan ID 28 Masuk ke area B1', '2026-04-28 21:14:23'),
(169, 1, 'Menambahkan kendaraan dengan plat nomor D 4567 DEF', '2026-04-28 21:42:37'),
(170, 1, 'Menambahkan kendaraan dengan plat nomor Z 1122 GHI', '2026-04-28 21:42:37'),
(171, 1, 'Menambahkan kendaraan dengan plat nomor B 3344 JKL', '2026-04-28 21:42:37'),
(172, 1, 'Menambahkan kendaraan dengan plat nomor D 5566 MNO', '2026-04-28 21:42:37'),
(173, 1, 'Menambahkan kendaraan dengan plat nomor F 7788 PQR', '2026-04-28 21:42:37'),
(174, 1, 'Menambahkan kendaraan dengan plat nomor D 9900 STU', '2026-04-28 21:42:37'),
(175, 1, 'Menambahkan kendaraan dengan plat nomor B 2233 VWX', '2026-04-28 21:42:37'),
(176, 1, 'Menambahkan kendaraan dengan plat nomor E 4455 YZA', '2026-04-28 21:42:37'),
(177, 1, 'Menambahkan kendaraan dengan plat nomor D 6677 BCD', '2026-04-28 21:42:37'),
(178, 1, 'Menambahkan kendaraan dengan plat nomor Z 8899 EFG', '2026-04-28 21:42:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') NOT NULL,
  `tarif_per_jam` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`) VALUES
(17, 'motor', 2000),
(18, 'mobil', 5000),
(19, 'lainnya', 7500);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `id_tarif` int(11) NOT NULL,
  `durasi_jam` int(11) DEFAULT NULL,
  `biaya_total` decimal(10,0) DEFAULT NULL,
  `status` enum('masuk','keluar') NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `foto_masuk` varchar(255) DEFAULT NULL,
  `foto_keluar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_parkir`, `id_kendaraan`, `waktu_masuk`, `waktu_keluar`, `id_tarif`, `durasi_jam`, `biaya_total`, `status`, `id_user`, `id_area`, `foto_masuk`, `foto_keluar`) VALUES
(37, 6, '2026-02-26 06:39:51', '2026-02-26 13:47:56', 17, 8, 16000, 'keluar', 17, 3, '', ''),
(38, 7, '2026-02-26 06:42:46', '2026-02-26 13:53:07', 17, 8, 16000, 'keluar', 17, 2, '', ''),
(39, 7, '2026-02-26 13:54:22', '2026-02-26 19:34:03', 17, 6, 12000, 'keluar', 17, 2, '', ''),
(40, 1, '2026-02-26 13:54:55', '2026-03-05 10:30:04', 17, 165, 330000, 'keluar', 17, 2, '', ''),
(41, 6, '2026-03-01 14:16:53', '2026-04-01 14:33:09', 17, 745, 1490000, 'keluar', 17, 2, '', ''),
(42, 7, '2026-03-05 10:28:55', '2026-03-05 14:11:32', 17, 4, 8000, 'keluar', 17, 2, '', ''),
(46, 1, '2026-03-31 12:38:30', '2026-03-31 12:49:53', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(51, 1, '2026-04-06 19:43:38', '2026-04-06 19:52:04', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(52, 8, '2026-04-06 20:31:16', '2026-04-06 20:33:34', 18, 1, 5000, 'keluar', 17, 3, '', ''),
(53, 6, '2026-04-06 20:33:09', '2026-04-06 20:34:44', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(55, 15, '2026-04-06 21:23:02', '2026-04-06 21:31:52', 18, 1, 5000, 'keluar', 17, 3, '', ''),
(56, 6, '2026-04-07 16:59:43', '2026-04-07 17:11:09', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(57, 5, '2026-04-07 17:24:46', '2026-04-07 18:29:12', 17, 2, 4000, 'keluar', 17, 2, '', ''),
(59, 7, '2026-04-07 20:56:17', '2026-04-14 14:58:11', 17, 163, 326000, 'keluar', 17, 2, '', ''),
(60, 15, '2026-04-07 23:52:36', '2026-04-14 16:13:16', 18, 161, 805000, 'keluar', 17, 3, '', ''),
(61, 17, '2026-04-13 21:05:59', '2026-04-14 16:07:22', 17, 20, 40000, 'keluar', 17, 2, '', ''),
(62, 8, '2026-04-14 14:55:20', '2026-04-20 17:29:35', 18, 147, 735000, 'keluar', 27, 3, '', ''),
(63, 6, '2026-04-14 14:57:24', '2026-04-15 11:51:24', 17, 21, 42000, 'keluar', 17, 2, '', ''),
(64, 1, '2026-04-15 11:49:37', '2026-04-17 18:14:11', 17, 55, 110000, 'keluar', 17, 2, '', ''),
(65, 5, '2026-04-18 22:05:30', '2026-04-18 22:05:38', 17, 1, 2000, 'keluar', 33, 2, '', ''),
(66, 6, '2026-04-20 17:32:15', '2026-04-21 12:38:10', 17, 20, 40000, 'keluar', 17, 2, '', ''),
(67, 1, '2026-04-20 17:39:52', '2026-04-20 17:39:59', 17, 1, 2000, 'keluar', 27, 2, '', ''),
(68, 18, '2026-04-20 17:48:17', '2026-04-20 17:49:07', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(69, 7, '2026-04-21 11:51:02', '2026-04-21 12:06:28', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(70, 5, '2026-04-21 12:37:30', '2026-04-21 12:37:42', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(71, 8, '2026-04-22 09:54:36', '2026-04-24 15:58:23', 18, 55, 275000, 'keluar', 17, 3, '', ''),
(72, 5, '2026-04-24 14:47:30', '2026-04-24 14:56:05', 17, 1, 2000, 'keluar', 17, 2, 'MASUK_5_1777016850.png', ''),
(73, 1, '2026-04-24 15:57:49', '2026-04-24 16:01:43', 17, 1, 2000, 'keluar', 17, 2, 'MASUK_1_1777021069.png', ''),
(74, 1, '2026-04-24 16:03:50', '2026-04-24 16:25:54', 17, 1, 2000, 'keluar', 17, 2, 'MASUK_1_1777021430.png', 'KELUAR_74_1777022754.png'),
(76, 5, '2026-04-25 08:04:36', '2026-04-25 08:04:49', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(77, 18, '2026-04-25 08:07:38', '2026-04-25 08:07:52', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(78, 8, '2026-04-27 05:57:14', '2026-04-27 10:29:48', 18, 5, 25000, 'keluar', 17, 3, 'masuk_1777244234.png', ''),
(81, 15, '2026-04-27 06:06:33', '2026-04-27 12:14:26', 18, 7, 35000, 'keluar', 17, 3, 'masuk_1777244793.png', ''),
(82, 7, '2026-04-27 06:09:09', '2026-04-27 10:30:09', 17, 5, 10000, 'keluar', 17, 2, 'masuk_1777244949.png', ''),
(83, 6, '2026-04-27 06:29:05', '2026-04-27 12:09:29', 17, 6, 12000, 'keluar', 17, 2, 'masuk_1777246145.png', ''),
(84, 5, '2026-04-27 11:57:12', '2026-04-27 11:57:40', 17, 1, 2000, 'keluar', 17, 2, 'masuk_1777265832.png', ''),
(85, 1, '2026-04-27 12:17:43', '2026-04-27 12:17:50', 17, 1, 2000, 'keluar', 17, 2, '', ''),
(86, 6, '2026-04-27 12:25:07', '2026-04-27 12:25:18', 17, 1, 2000, 'keluar', 17, 2, 'masuk_1777267507.png', 'keluar_1777267518.png'),
(87, 17, '2026-04-27 12:56:13', '2026-04-27 13:43:12', 17, 1, 2000, 'keluar', 17, 2, '', 'keluar_1777272192.png'),
(88, 18, '2026-04-27 13:08:52', '2026-04-27 13:48:32', 17, 1, 2000, 'keluar', 17, 2, '', 'keluar_20260427_134832.png'),
(89, 16, '2026-04-27 13:10:30', '2026-04-27 16:10:53', 17, 4, 8000, 'keluar', 17, 2, '', 'keluar_20260427_161053.png'),
(90, 6, '2026-04-27 13:10:57', '2026-04-27 16:12:11', 17, 4, 8000, 'keluar', 17, 2, '', 'keluar_20260427_161211.png'),
(91, 5, '2026-04-27 13:12:04', '2026-04-27 16:12:27', 17, 4, 8000, 'keluar', 17, 2, '', 'keluar_20260427_161227.png'),
(92, 7, '2026-04-27 13:19:04', '2026-04-27 13:22:26', 17, 1, 2000, 'keluar', 17, 2, 'masuk_1777270744.png', 'keluar_1777270946.png'),
(94, 15, '2026-04-27 13:45:55', '2026-04-27 13:47:06', 18, 1, 5000, 'keluar', 17, 3, 'masuk_2026-04-27_13-45-55.png', 'keluar_20260427_134706.png'),
(95, 1, '2026-04-27 16:10:07', '2026-04-27 16:12:45', 17, 1, 2000, 'keluar', 17, 2, 'masuk_20260427_161007.png', 'keluar_20260427_161245.png'),
(96, 8, '2026-04-27 21:58:48', '2026-04-27 22:06:21', 18, 1, 5000, 'keluar', 17, 3, 'masuk_20260427_215848.png', 'keluar_20260427_220621.png'),
(97, 28, '2026-04-28 21:14:23', NULL, 17, NULL, NULL, 'masuk', 17, 2, 'masuk_20260428_211423.png', NULL);

--
-- Trigger `tb_transaksi`
--
DELIMITER $$
CREATE TRIGGER `trg_cegah_double_masuk` BEFORE INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    IF EXISTS (
        SELECT 1 FROM tb_transaksi
        WHERE id_kendaraan = NEW.id_kendaraan
        AND status = 'masuk'
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Kendaraan masih berada di area parkir!';
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_cek_kapasitas_area` BEFORE INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    -- Trigger berjalan saat kendaraan MASUK
    IF NEW.status = 'masuk' THEN

        IF (
            SELECT terisi 
            FROM tb_area_parkir 
            WHERE id_area = NEW.id_area
        ) >= (
            SELECT kapasitas 
            FROM tb_area_parkir 
            WHERE id_area = NEW.id_area
        ) THEN

            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Parkir Penuh!';

        END IF;

    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_kapasitas_keluar_area_parkir` AFTER UPDATE ON `tb_transaksi` FOR EACH ROW BEGIN
    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN
        UPDATE tb_area_parkir
        SET kapasitas = kapasitas + 1
        WHERE id_area = NEW.id_area;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_kapasitas_masuk_area_parkir` AFTER INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    IF NEW.status = 'masuk' THEN
        UPDATE tb_area_parkir
        SET kapasitas = kapasitas - 1
        WHERE id_area = NEW.id_area;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_keluar` AFTER UPDATE ON `tb_transaksi` FOR EACH ROW BEGIN
    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN
        INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
        VALUES (
            NEW.id_user,
            CONCAT(
              'Kendaraan dengan ID ',
              NEW.id_kendaraan,
              ' Keluar dari area parkir ',
              (SELECT nama_area FROM tb_area_parkir WHERE id_area = NEW.id_area)
            ),
            NOW()
        );
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_masuk` AFTER INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    IF NEW.status = 'masuk' THEN
        INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
        VALUES (
            NEW.id_user,
            CONCAT(
                'Kendaraan dengan ID ',
                NEW.id_kendaraan,
                ' Masuk ke area ',
                (SELECT nama_area FROM tb_area_parkir WHERE id_area = NEW.id_area)
            ),
            NOW()
        );
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_terisi_keluar_area_parkir` AFTER UPDATE ON `tb_transaksi` FOR EACH ROW BEGIN
    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN
        UPDATE tb_area_parkir
        SET terisi = terisi - 1
        WHERE id_area = NEW.id_area;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_terisi_masuk_area_parkir` AFTER INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    IF NEW.status = 'masuk' THEN
        UPDATE tb_area_parkir
        SET terisi = terisi + 1
        WHERE id_area = NEW.id_area;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','petugas','owner') NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `foto_profil`, `username`, `password`, `role`, `status_aktif`) VALUES
(1, 'ZidanAlhabib', '13042026060023pas foto smkm.jpeg', 'admin', '$2y$10$HIt.EuCIworCH6TdLhfCYubicDoJdUE7stKiY.3yvKHaWxi.2XDze', 'admin', 1),
(17, 'JohnWick', 'default.png', 'petugas', '$2y$10$3Sa3JCNZ84vy01UnlwKuIOskU/up9HrC7t0/zVWzgC4uHs/pCxomq', 'petugas', 1),
(27, 'maz', 'default.png', 'owner', '$2y$10$8Ag8Awwditja7.LtmIy6IuVqlCj5VFRHpu21BDwIRMTnN.3.8xIn2', 'owner', 1),
(33, 'petugas1', 'default.png', 'petugas1', '$2y$10$rz.7j6GY2CHNLnNI57veEOXyTA9zJctk8NloJr.Tfbnp27RvFf71u', 'petugas', 0),
(37, 'asep', 'default.png', 'adm', '$2y$10$o.Q0ktvgFGV4uWQ9hjAULumjf2NFUBAcq5n05zdNHolg7hCBBH.UK', 'admin', 1),
(39, 'CEO', '20042026151947Gemini_Generated_Image_4dors74dors74dor.png', 'owner1', '$2y$10$I.HcFWK1Tye4KB5Qi11Jz.oyz7z05lFbG4kGmFcckRhzJtw4hUQDC', 'owner', 1),
(42, 'astreo', '', 'seon', '$2y$10$wc9CcFZYgH/cteL3jnkJ9e17qjKKPC/hx/Q4yDGCq5fYq0exhN0OC', 'petugas', 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indeks untuk tabel `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD KEY `tb_kendaraan_ibfk_1` (`id_user`);

--
-- Indeks untuk tabel `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `fk_log_user` (`id_user`);

--
-- Indeks untuk tabel `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indeks untuk tabel `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_parkir`),
  ADD KEY `fk_transaksi_kendaraan` (`id_kendaraan`),
  ADD KEY `fk_transaksi_tarif` (`id_tarif`),
  ADD KEY `fk_transaksi_user` (`id_user`),
  ADD KEY `fk_transaksi_area` (`id_area`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT untuk tabel `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD CONSTRAINT `tb_kendaraan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `fk_transaksi_area` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_tarif` FOREIGN KEY (`id_tarif`) REFERENCES `tb_tarif` (`id_tarif`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
