-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2026 pada 13.38
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `booking_lapangan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_booking` varchar(255) NOT NULL,
  `id_pelanggan` bigint(20) UNSIGNED NOT NULL,
  `id_lapangan` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `total_durasi` int(11) NOT NULL DEFAULT 1,
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('Pending','Expired','Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
  `payment_status` varchar(50) DEFAULT 'Belum Bayar',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `batas_bayar` timestamp NULL DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `kode_booking`, `id_pelanggan`, `id_lapangan`, `tanggal`, `jam_mulai`, `jam_selesai`, `total_durasi`, `total_harga`, `status`, `payment_status`, `payment_method`, `payment_proof`, `paid_at`, `batas_bayar`, `catatan`, `created_at`, `updated_at`) VALUES
(2, 'BKG-20261110-002', 4, 2, '2026-11-12', '16:00:00', '18:00:00', 2, 120000.00, 'Pending', 'Belum Bayar', NULL, NULL, NULL, NULL, 'Latihan rutin ganda putra.', '2026-11-10 14:42:26', '2026-11-10 14:42:26'),
(6, 'BKG-20261127-AOPIK', 4, 2, '2026-11-28', '19:00:00', '21:00:00', 2, 120000.00, 'Cancelled', 'Lunas', 'QRIS Digital Payment (Instant)', NULL, '2026-11-26 12:18:09', '2026-11-26 12:33:09', 'Uji Booking Otomatis Sistem | Rescheduled dari 27/11/2026 (21:00-23:00). Alasan: Uji Reschedule Valid | Dibatalkan Pelanggan: Uji Pembatalan Valid', '2026-11-26 12:18:09', '2026-11-26 12:18:09'),
(7, 'BKG-TEST-MANUAL-497', 4, 2, '2026-11-30', '15:00:00', '17:00:00', 2, 120000.00, 'Confirmed', 'Lunas', 'Transfer Bank (BCA)', 'bukti_pembayaran/dummy.jpg', '2026-11-26 12:18:09', '2026-11-26 12:33:09', 'Disetujui Pengelola: Budi Santoso (Pengelola Arena)', '2026-11-26 12:18:09', '2026-11-26 12:18:09'),
(8, 'BKG-20261130-PC3BM', 8, 2, '2026-11-30', '09:00:00', '10:00:00', 1, 60000.00, 'Expired', 'Belum Bayar', NULL, NULL, NULL, '2026-11-29 07:38:45', NULL, '2026-11-29 07:23:45', '2026-11-30 05:46:43'),
(9, 'BKG-20261201-FAJUR', 12, 2, '2026-12-01', '12:00:00', '13:00:00', 1, 60000.00, 'Expired', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 06:03:15', NULL, '2026-11-30 05:48:15', '2026-11-30 06:03:55'),
(10, 'BKG-20261201-XTIG0', 13, 2, '2026-12-01', '11:00:00', '13:00:00', 2, 120000.00, 'Expired', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 08:57:25', NULL, '2026-11-30 08:42:25', '2026-11-30 08:57:31'),
(11, 'BKG-20261202-AHCEC', 13, 2, '2026-12-02', '13:00:00', '14:00:00', 1, 60000.00, 'Cancelled', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 09:12:45', 'Dibatalkan Pelanggan: malas', '2026-11-30 08:57:45', '2026-11-30 09:11:25'),
(12, 'BKG-20261202-KIFB7', 13, 2, '2026-12-02', '13:00:00', '14:00:00', 1, 60000.00, 'Confirmed', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 09:26:50', NULL, '2026-11-30 09:11:50', '2026-11-30 09:12:42'),
(13, 'BKG-20261202-EWULF', 13, 2, '2026-12-02', '12:00:00', '13:00:00', 1, 60000.00, 'Cancelled', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 09:28:40', 'Dibatalkan Pelanggan: malas', '2026-11-30 09:13:40', '2026-11-30 09:20:23'),
(14, 'BKG-20261130-V8GCP', 12, 6, '2026-11-30', '20:00:00', '21:00:00', 1, 60000.00, 'Confirmed', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 11:25:25', NULL, '2026-11-30 11:10:25', '2026-11-30 11:10:48'),
(15, 'BKG-20261130-VHXVG', 12, 6, '2026-11-30', '19:00:00', '20:00:00', 1, 60000.00, 'Confirmed', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 11:29:13', NULL, '2026-11-30 11:14:13', '2026-11-30 11:28:13'),
(16, 'BKG-20261130-CLADG', 12, 6, '2026-11-30', '21:00:00', '22:00:00', 1, 60000.00, 'Expired', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 11:44:33', NULL, '2026-11-30 11:29:33', '2026-12-01 05:14:41'),
(17, 'BKG-20261204-JIXVW', 12, 7, '2026-12-04', '14:00:00', '15:00:00', 1, 55000.00, 'Expired', 'Belum Bayar', NULL, NULL, NULL, '2026-11-30 11:51:45', NULL, '2026-11-30 11:36:45', '2026-12-01 05:14:41'),
(18, 'BKG-20261201-M00VS', 12, 6, '2026-12-01', '21:00:00', '22:00:00', 1, 60000.00, 'Pending', 'Belum Bayar', NULL, NULL, NULL, '2026-12-01 05:29:56', NULL, '2026-12-01 05:14:56', '2026-12-01 05:14:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangans`
--

CREATE TABLE `lapangans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pengelola` bigint(20) UNSIGNED NOT NULL,
  `nama_lapangan` varchar(255) NOT NULL,
  `harga_sewa` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tipe_lantai` enum('Karpet Vinyl','Kayu','Semen','Rumput Sintetis','Lainnya') NOT NULL DEFAULT 'Karpet Vinyl',
  `is_indoor` tinyint(1) NOT NULL DEFAULT 1,
  `jam_buka` time NOT NULL DEFAULT '08:00:00',
  `jam_tutup` time NOT NULL DEFAULT '23:00:00',
  `hari_operasional` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '["Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu"]' COMMENT 'Array hari operasional lapangan' CHECK (json_valid(`hari_operasional`)),
  `location` varchar(255) DEFAULT NULL,
  `foto_lapangan` varchar(255) DEFAULT NULL,
  `status` enum('Tersedia','Perbaikan','Tutup') NOT NULL DEFAULT 'Tersedia',
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status aktif lapangan di sistem (ERD 09). Berbeda dari status ENUM operasional.',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lapangans`
--

INSERT INTO `lapangans` (`id`, `id_pengelola`, `nama_lapangan`, `harga_sewa`, `deskripsi`, `tipe_lantai`, `is_indoor`, `jam_buka`, `jam_tutup`, `hari_operasional`, `location`, `foto_lapangan`, `status`, `is_aktif`, `created_at`, `updated_at`) VALUES
(2, 2, 'Badminton Court Karpet Pro 1', 60000.00, 'Karpet badminton standar BWF tebal 4.5mm, sirkulasi udara baik, pencahayaan anti-silau, serta ruang ganti bersih ber-AC.', 'Karpet Vinyl', 1, '08:00:00', '23:00:00', '[\"Senin\",\"Selasa\",\"Rabu\",\"Kamis\",\"Jumat\",\"Sabtu\",\"Minggu\"]', 'Jl. Pemuda No. 45, Jakarta Timur', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80', 'Tersedia', 1, '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(6, 2, 'Lapangan Brazil', 60000.00, 'Lapangan utama dengan karpet vinyl standar internasional BWF.', 'Karpet Vinyl', 1, '08:00:00', '23:00:00', '[\"Senin\",\"Selasa\",\"Rabu\",\"Kamis\",\"Jumat\",\"Sabtu\",\"Minggu\"]', 'Jl. Pemuda No. 45, Jakarta Timur', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80', 'Tersedia', 1, '2026-11-30 11:09:02', '2026-11-30 11:09:02'),
(7, 2, 'Lapangan Argentina', 55000.00, 'Lapangan dengan lapisan sintetis anti-slip dan pencahayaan LED.', 'Kayu', 1, '08:00:00', '23:00:00', '[\"Senin\",\"Selasa\",\"Rabu\",\"Kamis\",\"Jumat\",\"Sabtu\",\"Minggu\"]', 'Jl. Pemuda No. 45, Jakarta Timur', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80', 'Tersedia', 1, '2026-11-30 11:09:02', '2026-11-30 11:09:02'),
(8, 2, 'Lapangan Indonesia', 45000.00, 'Lapangan lantai kayu parket dengan sirkulasi udara optimal.', 'Semen', 1, '08:00:00', '23:00:00', '[\"Senin\",\"Selasa\",\"Rabu\",\"Kamis\",\"Jumat\",\"Sabtu\",\"Minggu\"]', 'Jl. Pemuda No. 45, Jakarta Timur', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80', 'Tersedia', 1, '2026-11-30 11:09:02', '2026-11-30 11:09:02'),
(9, 2, 'Lapangan Jepang', 50000.00, 'Lapangan karpet vinyl elastis untuk permainan intensitas tinggi.', 'Rumput Sintetis', 1, '08:00:00', '23:00:00', '[\"Senin\",\"Selasa\",\"Rabu\",\"Kamis\",\"Jumat\",\"Sabtu\",\"Minggu\"]', 'Jl. Pemuda No. 45, Jakarta Timur', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80', 'Tersedia', 1, '2026-11-30 11:09:02', '2026-11-30 11:09:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan_schedules`
--

CREATE TABLE `lapangan_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lapangan_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lapangan_schedules`
--

INSERT INTO `lapangan_schedules` (`id`, `lapangan_id`, `day_of_week`, `start_time`, `end_time`, `price`, `is_available`, `notes`, `created_at`, `updated_at`) VALUES
(113, 2, 'Senin', '07:00:00', '08:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(114, 2, 'Senin', '08:00:00', '09:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(115, 2, 'Senin', '09:00:00', '10:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(116, 2, 'Senin', '10:00:00', '11:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(117, 2, 'Senin', '11:00:00', '12:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(118, 2, 'Senin', '12:00:00', '13:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(119, 2, 'Senin', '13:00:00', '14:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(120, 2, 'Senin', '14:00:00', '15:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(121, 2, 'Senin', '15:00:00', '16:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(122, 2, 'Senin', '16:00:00', '17:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(123, 2, 'Senin', '17:00:00', '18:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(124, 2, 'Senin', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(125, 2, 'Senin', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(126, 2, 'Senin', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(127, 2, 'Senin', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(128, 2, 'Senin', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(129, 2, 'Selasa', '07:00:00', '08:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(130, 2, 'Selasa', '08:00:00', '09:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(131, 2, 'Selasa', '09:00:00', '10:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(132, 2, 'Selasa', '10:00:00', '11:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(133, 2, 'Selasa', '11:00:00', '12:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(134, 2, 'Selasa', '12:00:00', '13:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(135, 2, 'Selasa', '13:00:00', '14:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(136, 2, 'Selasa', '14:00:00', '15:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(137, 2, 'Selasa', '15:00:00', '16:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(138, 2, 'Selasa', '16:00:00', '17:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(139, 2, 'Selasa', '17:00:00', '18:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(140, 2, 'Selasa', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(141, 2, 'Selasa', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(142, 2, 'Selasa', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(143, 2, 'Selasa', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(144, 2, 'Selasa', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(145, 2, 'Rabu', '07:00:00', '08:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(146, 2, 'Rabu', '08:00:00', '09:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(147, 2, 'Rabu', '09:00:00', '10:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(148, 2, 'Rabu', '10:00:00', '11:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(149, 2, 'Rabu', '11:00:00', '12:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(150, 2, 'Rabu', '12:00:00', '13:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(151, 2, 'Rabu', '13:00:00', '14:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(152, 2, 'Rabu', '14:00:00', '15:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(153, 2, 'Rabu', '15:00:00', '16:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(154, 2, 'Rabu', '16:00:00', '17:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(155, 2, 'Rabu', '17:00:00', '18:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(156, 2, 'Rabu', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(157, 2, 'Rabu', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(158, 2, 'Rabu', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(159, 2, 'Rabu', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(160, 2, 'Rabu', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(161, 2, 'Kamis', '07:00:00', '08:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(162, 2, 'Kamis', '08:00:00', '09:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(163, 2, 'Kamis', '09:00:00', '10:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(164, 2, 'Kamis', '10:00:00', '11:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(165, 2, 'Kamis', '11:00:00', '12:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(166, 2, 'Kamis', '12:00:00', '13:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(167, 2, 'Kamis', '13:00:00', '14:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(168, 2, 'Kamis', '14:00:00', '15:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(169, 2, 'Kamis', '15:00:00', '16:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(170, 2, 'Kamis', '16:00:00', '17:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(171, 2, 'Kamis', '17:00:00', '18:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(172, 2, 'Kamis', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(173, 2, 'Kamis', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(174, 2, 'Kamis', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(175, 2, 'Kamis', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(176, 2, 'Kamis', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(177, 2, 'Jumat', '07:00:00', '08:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(178, 2, 'Jumat', '08:00:00', '09:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(179, 2, 'Jumat', '09:00:00', '10:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(180, 2, 'Jumat', '10:00:00', '11:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(181, 2, 'Jumat', '11:00:00', '12:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(182, 2, 'Jumat', '12:00:00', '13:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(183, 2, 'Jumat', '13:00:00', '14:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(184, 2, 'Jumat', '14:00:00', '15:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(185, 2, 'Jumat', '15:00:00', '16:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(186, 2, 'Jumat', '16:00:00', '17:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(187, 2, 'Jumat', '17:00:00', '18:00:00', 60000.00, 1, 'Tarif Reguler', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(188, 2, 'Jumat', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(189, 2, 'Jumat', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(190, 2, 'Jumat', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(191, 2, 'Jumat', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(192, 2, 'Jumat', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(193, 2, 'Sabtu', '07:00:00', '08:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(194, 2, 'Sabtu', '08:00:00', '09:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(195, 2, 'Sabtu', '09:00:00', '10:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(196, 2, 'Sabtu', '10:00:00', '11:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(197, 2, 'Sabtu', '11:00:00', '12:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(198, 2, 'Sabtu', '12:00:00', '13:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(199, 2, 'Sabtu', '13:00:00', '14:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(200, 2, 'Sabtu', '14:00:00', '15:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(201, 2, 'Sabtu', '15:00:00', '16:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(202, 2, 'Sabtu', '16:00:00', '17:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(203, 2, 'Sabtu', '17:00:00', '18:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(204, 2, 'Sabtu', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(205, 2, 'Sabtu', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(206, 2, 'Sabtu', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(207, 2, 'Sabtu', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(208, 2, 'Sabtu', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(209, 2, 'Minggu', '07:00:00', '08:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(210, 2, 'Minggu', '08:00:00', '09:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(211, 2, 'Minggu', '09:00:00', '10:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(212, 2, 'Minggu', '10:00:00', '11:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(213, 2, 'Minggu', '11:00:00', '12:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(214, 2, 'Minggu', '12:00:00', '13:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(215, 2, 'Minggu', '13:00:00', '14:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(216, 2, 'Minggu', '14:00:00', '15:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(217, 2, 'Minggu', '15:00:00', '16:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(218, 2, 'Minggu', '16:00:00', '17:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(219, 2, 'Minggu', '17:00:00', '18:00:00', 70000.00, 1, 'Tarif Akhir Pekan', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(220, 2, 'Minggu', '18:00:00', '19:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(221, 2, 'Minggu', '19:00:00', '20:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(222, 2, 'Minggu', '20:00:00', '21:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(223, 2, 'Minggu', '21:00:00', '22:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25'),
(224, 2, 'Minggu', '22:00:00', '23:00:00', 75000.00, 1, 'Jam Prime Time Malam', '2026-11-10 14:42:25', '2026-11-10 14:42:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_11_000001_create_lapangans_table', 1),
(5, '2026_11_11_000002_create_bookings_table', 1),
(6, '2026_11_11_000003_create_lapangan_schedules_table', 1),
(7, '2026_11_11_000004_add_expires_at_and_expired_status_to_bookings_table', 2),
(8, '2026_11_11_000005_add_payment_details_to_bookings_table', 3),
(9, '2026_11_27_000001_create_notifikasis_table', 4),
(10, '2026_11_27_000002_add_detail_columns_to_lapangans_table', 5),
(11, '2026_11_30_000001_reconcile_users_table', 6),
(12, '2026_11_30_000002_reconcile_lapangans_table', 7),
(13, '2026_11_30_000003_reconcile_bookings_table', 8),
(14, '2026_11_30_000004_create_pembayarans_table', 9),
(15, '2026_11_30_000005_reconcile_notifikasis_table', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasis`
--

CREATE TABLE `notifikasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_booking` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Tiket booking terkait (nullable)',
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `tipe_status` varchar(255) NOT NULL DEFAULT '''info''',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifikasis`
--

INSERT INTO `notifikasis` (`id`, `id_user`, `id_booking`, `judul`, `pesan`, `tipe_status`, `is_read`, `link`, `created_at`, `updated_at`) VALUES
(2, 2, NULL, 'Pesanan Baru Masuk', 'Pesanan baru BKG-20261127-AOPIK (Rizky Pratama) untuk Badminton Court Karpet Pro 1 menunggu pembayaran.', 'info', 0, 'http://localhost/pengelola/dashboard', '2026-11-26 12:18:09', '2026-11-26 12:18:09'),
(4, 2, NULL, 'Pembayaran Digital Diterima (Lunas)', 'Pesanan BKG-20261127-AOPIK telah dibayar lunas melalui QRIS. Status otomatis Confirmed.', 'success', 0, 'http://localhost/pengelola/dashboard', '2026-11-26 12:18:09', '2026-11-26 12:18:09'),
(6, 2, NULL, 'Jadwal Booking Di-reschedule', 'Pesanan BKG-20261127-AOPIK di Badminton Court Karpet Pro 1 dipindahkan ke 2026-11-28 (19:00).', 'info', 0, 'http://localhost/pengelola/dashboard', '2026-11-26 12:18:09', '2026-11-26 12:18:09'),
(8, 2, NULL, 'Pesanan Dibatalkan Pelanggan', 'Pesanan BKG-20261127-AOPIK di Badminton Court Karpet Pro 1 (28/11/2026) telah dibatalkan oleh pelanggan. Alasan: Uji Pembatalan Valid', 'warning', 0, 'http://localhost/pengelola/dashboard', '2026-11-26 12:18:09', '2026-11-26 12:18:09'),
(10, 8, NULL, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261130-PC3BM untuk Badminton Court Karpet Pro 1 pada 2026-11-30 (09:00-10:00) berhasil dibuat. Segera lakukan pembayaran sebelum 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/8', '2026-11-29 07:23:45', '2026-11-29 07:23:45'),
(11, 2, NULL, 'Pesanan Baru Masuk', 'Pesanan baru BKG-20261130-PC3BM (Muhammad Rafi Baihaqi) untuk Badminton Court Karpet Pro 1 menunggu pembayaran.', 'info', 0, 'http://127.0.0.1:8000/pengelola/dashboard', '2026-11-29 07:23:45', '2026-11-29 07:23:45'),
(12, 12, 9, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261201-FAJUR untuk Badminton Court Karpet Pro 1 tanggal 2026-12-01 (12:00-13:00) menunggu pembayaran dalam 15 menit.', 'info', 1, 'http://127.0.0.1:8000/pelanggan/checkout/9', '2026-11-30 05:48:15', '2026-11-30 06:26:38'),
(13, 12, 9, 'Bukti Pembayaran Terkirim', 'Bukti bayar untuk pesanan BKG-20261201-FAJUR berhasil diunggah dan menunggu verifikasi pengelola.', 'info', 1, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 05:58:28', '2026-11-30 06:26:38'),
(14, 2, 9, 'Verifikasi Pembayaran Baru', 'Ada bukti pembayaran baru untuk pesanan BKG-20261201-FAJUR yang perlu diverifikasi.', 'info', 0, 'http://127.0.0.1:8000/pengelola/verifikasi', '2026-11-30 05:58:28', '2026-11-30 05:58:28'),
(15, 13, 10, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261201-XTIG0 untuk Badminton Court Karpet Pro 1 tanggal 2026-12-01 (11:00-13:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/10', '2026-11-30 08:42:25', '2026-11-30 08:42:25'),
(16, 13, 10, 'Batas Pembayaran Berakhir', 'Pesanan BKG-20261201-XTIG0 telah kedaluwarsa karena melebihi batas waktu 15 menit.', 'warning', 0, 'http://127.0.0.1:8000/pelanggan/dashboard', '2026-11-30 08:57:31', '2026-11-30 08:57:31'),
(17, 13, 11, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261202-AHCEC untuk Badminton Court Karpet Pro 1 tanggal 2026-12-02 (13:00-14:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/11', '2026-11-30 08:57:45', '2026-11-30 08:57:45'),
(18, 13, 11, 'Pembayaran Berhasil & Terkonfirmasi', 'Pembayaran pesanan BKG-20261202-AHCEC telah berhasil. Jadwal main Anda sudah terkonfirmasi.', 'success', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 09:11:03', '2026-11-30 09:11:03'),
(19, 13, 11, 'Pesanan Dibatalkan', 'Pesanan BKG-20261202-AHCEC telah dibatalkan. Alasan: malas.', 'warning', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 09:11:25', '2026-11-30 09:11:25'),
(20, 2, 11, 'Pembatalan Booking', 'Pelanggan membatalkan pesanan BKG-20261202-AHCEC. Alasan: malas.', 'warning', 0, 'http://127.0.0.1:8000/pengelola/laporan', '2026-11-30 09:11:25', '2026-11-30 09:11:25'),
(21, 13, 12, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261202-KIFB7 untuk Badminton Court Karpet Pro 1 tanggal 2026-12-02 (13:00-14:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/12', '2026-11-30 09:11:50', '2026-11-30 09:11:50'),
(22, 13, 12, 'Pembayaran Berhasil & Terkonfirmasi', 'Pembayaran pesanan BKG-20261202-KIFB7 telah berhasil. Jadwal main Anda sudah terkonfirmasi.', 'success', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 09:12:42', '2026-11-30 09:12:42'),
(23, 13, 13, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261202-EWULF untuk Badminton Court Karpet Pro 1 tanggal 2026-12-02 (12:00-13:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/13', '2026-11-30 09:13:40', '2026-11-30 09:13:40'),
(24, 13, 13, 'Pembayaran Berhasil & Terkonfirmasi', 'Pembayaran pesanan BKG-20261202-EWULF telah berhasil. Jadwal main Anda sudah terkonfirmasi.', 'success', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 09:20:00', '2026-11-30 09:20:00'),
(25, 13, 13, 'Pesanan Dibatalkan', 'Pesanan BKG-20261202-EWULF telah dibatalkan. Alasan: malas.', 'warning', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 09:20:24', '2026-11-30 09:20:24'),
(26, 2, 13, 'Pembatalan Booking', 'Pelanggan membatalkan pesanan BKG-20261202-EWULF. Alasan: malas.', 'warning', 0, 'http://127.0.0.1:8000/pengelola/laporan', '2026-11-30 09:20:24', '2026-11-30 09:20:24'),
(27, 12, 14, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261130-V8GCP untuk Lapangan Brazil tanggal 2026-11-30 (20:00-21:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/14', '2026-11-30 11:10:25', '2026-11-30 11:10:25'),
(28, 12, 14, 'Pembayaran Berhasil & Terkonfirmasi', 'Pembayaran pesanan BKG-20261130-V8GCP telah berhasil. Jadwal main Anda sudah terkonfirmasi.', 'success', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 11:10:48', '2026-11-30 11:10:48'),
(29, 12, 15, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261130-VHXVG untuk Lapangan Brazil tanggal 2026-11-30 (19:00-20:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/15', '2026-11-30 11:14:13', '2026-11-30 11:14:13'),
(30, 12, 15, 'Pembayaran Berhasil & Terkonfirmasi', 'Pembayaran pesanan BKG-20261130-VHXVG telah berhasil. Jadwal main Anda sudah terkonfirmasi.', 'success', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-11-30 11:28:13', '2026-11-30 11:28:13'),
(31, 12, 16, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261130-CLADG untuk Lapangan Brazil tanggal 2026-11-30 (21:00-22:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/16', '2026-11-30 11:29:33', '2026-11-30 11:29:33'),
(32, 12, 17, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261204-JIXVW untuk Lapangan Argentina tanggal 2026-12-04 (14:00-15:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/17', '2026-11-30 11:36:45', '2026-11-30 11:36:45'),
(33, 12, 18, 'Pemesanan Berhasil Dibuat', 'Pesanan BKG-20261201-M00VS untuk Lapangan Brazil tanggal 2026-12-01 (21:00-22:00) menunggu pembayaran dalam 15 menit.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/checkout/18', '2026-12-01 05:14:56', '2026-12-01 05:14:56'),
(34, 12, 18, 'Bukti Pembayaran Terkirim', 'Bukti bayar untuk pesanan BKG-20261201-M00VS berhasil diunggah dan menunggu verifikasi pengelola.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-12-01 05:18:08', '2026-12-01 05:18:08'),
(35, 2, 18, 'Verifikasi Pembayaran Baru', 'Ada bukti pembayaran baru untuk pesanan BKG-20261201-M00VS yang perlu diverifikasi.', 'info', 0, 'http://127.0.0.1:8000/pengelola/verifikasi', '2026-12-01 05:18:08', '2026-12-01 05:18:08'),
(36, 12, 18, 'Bukti Pembayaran Terkirim', 'Bukti bayar untuk pesanan BKG-20261201-M00VS berhasil diunggah dan menunggu verifikasi pengelola.', 'info', 0, 'http://127.0.0.1:8000/pelanggan/riwayat', '2026-12-01 05:20:11', '2026-12-01 05:20:11'),
(37, 2, 18, 'Verifikasi Pembayaran Baru', 'Ada bukti pembayaran baru untuk pesanan BKG-20261201-M00VS yang perlu diverifikasi.', 'info', 0, 'http://127.0.0.1:8000/pengelola/verifikasi', '2026-12-01 05:20:11', '2026-12-01 05:20:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayarans`
--

CREATE TABLE `pembayarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_booking` bigint(20) UNSIGNED NOT NULL COMMENT 'Relasi one-to-one ke tiket booking',
  `metode` enum('Virtual Account','E-Wallet','Transfer Manual') NOT NULL COMMENT 'Saluran pembayaran yang dipilih (Figma Hal 4)',
  `jumlah` decimal(12,2) NOT NULL COMMENT 'Nominal tagihan pembayaran',
  `status` enum('Pending','Menunggu Verifikasi','Terverifikasi','Ditolak','Expired') NOT NULL DEFAULT 'Pending' COMMENT 'Status verifikasi pembayaran (ERD 09)',
  `bukti_bayar` varchar(255) DEFAULT NULL COMMENT 'Path file bukti transfer JPG/PNG/PDF maks 5MB',
  `gateway_order_id` varchar(100) DEFAULT NULL COMMENT 'ID unik transaksi dari Payment Gateway',
  `snap_token` varchar(255) DEFAULT NULL COMMENT 'Token transaksi instan Midtrans Snap',
  `gateway_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Payload respon JSON mentah dari webhook gateway' CHECK (json_valid(`gateway_response`)),
  `waktu_bayar` timestamp NULL DEFAULT NULL COMMENT 'Waktu transfer / upload bukti dilakukan',
  `diverifikasi_oleh` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID pengelola yang memverifikasi (manual)',
  `catatan_verifikasi` text DEFAULT NULL COMMENT 'Alasan jika verifikasi ditolak pengelola',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayarans`
--

INSERT INTO `pembayarans` (`id`, `id_booking`, `metode`, `jumlah`, `status`, `bukti_bayar`, `gateway_order_id`, `snap_token`, `gateway_response`, `waktu_bayar`, `diverifikasi_oleh`, `catatan_verifikasi`, `created_at`, `updated_at`) VALUES
(1, 2, 'Transfer Manual', 120000.00, 'Pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 14:42:26', '2026-11-30 01:16:16'),
(2, 6, 'E-Wallet', 120000.00, 'Terverifikasi', NULL, NULL, NULL, NULL, '2026-11-26 12:18:09', NULL, NULL, '2026-11-26 12:18:09', '2026-11-30 01:16:16'),
(3, 7, 'Transfer Manual', 120000.00, 'Terverifikasi', 'bukti_pembayaran/dummy.jpg', NULL, NULL, NULL, '2026-11-26 12:18:09', NULL, NULL, '2026-11-26 12:18:09', '2026-11-30 01:16:16'),
(4, 8, 'Transfer Manual', 60000.00, 'Expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-29 07:23:45', '2026-11-30 05:46:43'),
(5, 9, 'Transfer Manual', 60000.00, 'Menunggu Verifikasi', 'bukti-bayar/OOkjaVSXnO6Q2cKx9P3u3BAwc5liJdcvUCLcfYsO.jpg', NULL, NULL, NULL, '2026-11-30 05:58:28', NULL, NULL, '2026-11-30 05:48:15', '2026-11-30 05:58:28'),
(6, 10, 'Transfer Manual', 120000.00, 'Expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-30 08:42:25', '2026-11-30 08:57:31'),
(7, 11, 'Virtual Account', 60000.00, 'Terverifikasi', NULL, NULL, NULL, NULL, '2026-11-30 09:11:03', NULL, NULL, '2026-11-30 08:57:45', '2026-11-30 09:11:03'),
(8, 12, 'Virtual Account', 60000.00, 'Terverifikasi', NULL, NULL, NULL, NULL, '2026-11-30 09:12:42', NULL, NULL, '2026-11-30 09:11:50', '2026-11-30 09:12:42'),
(9, 13, 'Virtual Account', 60000.00, 'Terverifikasi', NULL, NULL, NULL, NULL, '2026-11-30 09:20:00', NULL, NULL, '2026-11-30 09:13:40', '2026-11-30 09:20:00'),
(10, 14, 'Virtual Account', 60000.00, 'Terverifikasi', NULL, NULL, NULL, NULL, '2026-11-30 11:10:48', NULL, NULL, '2026-11-30 11:10:25', '2026-11-30 11:10:48'),
(11, 15, 'Virtual Account', 60000.00, 'Terverifikasi', NULL, NULL, NULL, NULL, '2026-11-30 11:28:13', NULL, NULL, '2026-11-30 11:14:13', '2026-11-30 11:28:13'),
(12, 16, 'Transfer Manual', 60000.00, 'Expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-30 11:29:33', '2026-12-01 05:14:41'),
(13, 17, 'Transfer Manual', 55000.00, 'Expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-30 11:36:45', '2026-12-01 05:14:41'),
(14, 18, 'Transfer Manual', 60000.00, 'Menunggu Verifikasi', 'bukti-bayar/vdavBJeNNihccOoAJ9dGQLe0jTBuKY0ZHGeat3NO.png', NULL, NULL, NULL, '2026-12-01 05:20:11', NULL, NULL, '2026-12-01 05:14:56', '2026-12-01 05:20:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Z6eWXDzyXBuADcDtqtWpNp7sPEyDOHtTWghKZ0be', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMUhyeWtlc0xlWHdudDRJNzdUc3hNRWc0OFdDbk9zd0gwU01pVXB4WSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi90cmFuc2Frc2kiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLnRyYW5zYWtzaSI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjBjYWY5NDhjNTU5NWIwY2I5ODg3MDk5OGQ4N2I0ZTM2MjAzZThkNzYxM2MyYzc0YWQzNjNhZmYyM2I5ZWVkODUiO30=', 1796128509);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pengelola','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `no_telepon` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Admin dapat menonaktifkan akun (SRS FR-14)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `email_verified_at`, `password`, `role`, `no_telepon`, `remember_token`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'admin@example.com', NULL, '$2y$12$qG4ko2izW..kyxobHJO1uexveBbhaHPzzL0RChe.8IyMdKM0AbFEK', 'admin', '081234567890', NULL, 1, '2026-11-10 14:42:22', '2026-11-10 14:42:22'),
(2, 'Budi Santoso (Pengelola Arena)', 'pengelola@example.com', NULL, '$2y$12$IXO5.jaO/E9dZR.kb4K5k.DoLHa1iJj6E2U6rFNNLwufwmHS36O0q', 'pengelola', '082198765432', NULL, 1, '2026-11-10 14:42:23', '2026-11-10 14:42:23'),
(3, 'Siti Rahma (Champion Center)', 'arena.sport@example.com', NULL, '$2y$12$4SypAnpU2OO5F4SYRl/uc.yj8ruQ2eBrmP07r.LKUW5JWohItQ43.', 'pengelola', '085712349999', NULL, 1, '2026-11-10 14:42:23', '2026-11-10 14:42:23'),
(4, 'Rizky Pratama', 'pelanggan@example.com', NULL, '$2y$12$t3SzeUw9al2SZBcPvumZCuqi3a58lrVX1EFCdGg7xiu2JAOF9rTbO', 'pelanggan', '081399887766', NULL, 1, '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(5, 'Dimas Anggara', 'customer2@example.com', NULL, '$2y$12$z/7TEgMEyu4aRK/6.gHjgOwcqX8GKbMeWzj1n3uERcBNoKYE5pAAi', 'pelanggan', '087711223344', NULL, 1, '2026-11-10 14:42:24', '2026-11-10 14:42:24'),
(7, 'Rafi Baihaqi', 'rafibaihaqi0524@gmail.com', NULL, '$2y$12$5Fu07M/yF9t/al1zvs5Zn.ETvFw8vnM8PttAGHr41uuXFbKMZ6K4W', 'pelanggan', NULL, NULL, 1, '2026-11-26 12:30:01', '2026-11-26 12:30:01'),
(8, 'Muhammad Rafi Baihaqi', 'rafibihaqi2244@gmail.com', NULL, '$2y$12$fYdAZg82W21Ciu8FBU48SeIEcLOSc6U0TRjl.l8Nl2/9iy9C/67Jq', 'pelanggan', NULL, NULL, 1, '2026-11-29 07:23:26', '2026-11-29 07:23:26'),
(9, 'Rafi Baihaqi', 'divia1711@gmail.com', NULL, '$2y$12$lA3.e2f1kzJa4XHZDhBzZeszy7DWW1zuUMnYiL8II3hmRKVw7r21K', 'pelanggan', NULL, NULL, 1, '2026-11-30 04:42:56', '2026-11-30 04:42:56'),
(10, 'Rafi Divia', 'ifarr24baihaqi@gmail.com', NULL, '$2y$12$sTUeteT7oMF8htKPbVoHU.XfwC30zk5JxK2/QMnaCzKKe.xDqV29a', 'pelanggan', NULL, NULL, 1, '2026-11-30 04:49:11', '2026-11-30 04:49:11'),
(11, 'Nino', 'nino22@gmail.com', NULL, '$2y$12$3Va6chV.PzNNG8JYycofuuIgEIZkVaaZSiWcUS/Y/sZKlDTDUyIoK', 'pelanggan', NULL, NULL, 1, '2026-11-30 04:54:08', '2026-11-30 04:54:08'),
(12, 'Diviaaprilll', 'Divia171126@gmail.com', NULL, '$2y$12$6HLTj1aiXVzp14wkxCMws.ONBPWZ.adJ/0S.dYfvTs/fRgApXCmS.', 'pelanggan', NULL, NULL, 1, '2026-11-30 04:59:38', '2026-11-30 04:59:38'),
(13, 'Kojay', 'kojay22@gmail.com', NULL, '$2y$12$JBmSUSwwev5vaFvqRP88sedGJi3rNAd564leOwBF89UxSMKQfYCEK', 'pelanggan', NULL, NULL, 1, '2026-11-30 08:41:28', '2026-11-30 08:41:28');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bookings_booking_code_unique` (`kode_booking`),
  ADD KEY `bookings_id_pelanggan_foreign` (`id_pelanggan`),
  ADD KEY `idx_anti_double_booking` (`id_lapangan`,`tanggal`,`jam_mulai`,`jam_selesai`,`status`),
  ADD KEY `idx_auto_expiry_check` (`status`,`batas_bayar`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lapangans`
--
ALTER TABLE `lapangans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lapangans_id_pengelola_foreign` (`id_pengelola`);

--
-- Indeks untuk tabel `lapangan_schedules`
--
ALTER TABLE `lapangan_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lapangan_schedules_lapangan_id_day_of_week_start_time_unique` (`lapangan_id`,`day_of_week`,`start_time`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifikasis`
--
ALTER TABLE `notifikasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifikasis_id_booking_foreign` (`id_booking`),
  ADD KEY `idx_notifikasi_user_read` (`id_user`,`is_read`,`created_at`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembayarans_id_booking_unique` (`id_booking`),
  ADD KEY `pembayarans_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  ADD KEY `idx_pembayaran_metode_status` (`metode`,`status`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `lapangans`
--
ALTER TABLE `lapangans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `lapangan_schedules`
--
ALTER TABLE `lapangan_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=561;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `notifikasis`
--
ALTER TABLE `notifikasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_id_lapangan_foreign` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangans` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `users` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `lapangans`
--
ALTER TABLE `lapangans`
  ADD CONSTRAINT `lapangans_id_pengelola_foreign` FOREIGN KEY (`id_pengelola`) REFERENCES `users` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `lapangan_schedules`
--
ALTER TABLE `lapangan_schedules`
  ADD CONSTRAINT `lapangan_schedules_lapangan_id_foreign` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `notifikasis`
--
ALTER TABLE `notifikasis`
  ADD CONSTRAINT `notifikasis_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `bookings` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `notifikasis_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD CONSTRAINT `pembayarans_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `pembayarans_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
