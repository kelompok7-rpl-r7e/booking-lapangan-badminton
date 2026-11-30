-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: booking_lapangan
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `lapangan_id` bigint(20) unsigned NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `duration_hours` int(11) NOT NULL DEFAULT 1,
  `total_price` decimal(12,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `payment_status` varchar(50) DEFAULT 'Belum Bayar',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_lapangan_id_foreign` (`lapangan_id`),
  CONSTRAINT `bookings_lapangan_id_foreign` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (2,'BKG-20261110-002',4,2,'2026-11-12','16:00:00','18:00:00',2,120000.00,'Pending','Belum Bayar',NULL,NULL,NULL,NULL,'Latihan rutin ganda putra.','2026-11-10 14:42:26','2026-11-10 14:42:26'),(6,'BKG-20261127-AOPIK',4,2,'2026-11-28','19:00:00','21:00:00',2,120000.00,'Cancelled','Lunas','QRIS Digital Payment (Instant)',NULL,'2026-11-26 12:18:09','2026-11-26 12:33:09','Uji Booking Otomatis Sistem | Rescheduled dari 27/11/2026 (21:00-23:00). Alasan: Uji Reschedule Valid | Dibatalkan Pelanggan: Uji Pembatalan Valid','2026-11-26 12:18:09','2026-11-26 12:18:09'),(7,'BKG-TEST-MANUAL-497',4,2,'2026-11-30','15:00:00','17:00:00',2,120000.00,'Confirmed','Lunas','Transfer Bank (BCA)','bukti_pembayaran/dummy.jpg','2026-11-26 12:18:09','2026-11-26 12:33:09','Disetujui Pengelola: Budi Santoso (Pengelola Arena)','2026-11-26 12:18:09','2026-11-26 12:18:09'),(8,'BKG-20261130-PC3BM',8,2,'2026-11-30','09:00:00','10:00:00',1,60000.00,'Pending','Belum Bayar',NULL,NULL,NULL,'2026-11-29 07:38:45',NULL,'2026-11-29 07:23:45','2026-11-29 07:23:45');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lapangan_schedules`
--

DROP TABLE IF EXISTS `lapangan_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lapangan_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lapangan_id` bigint(20) unsigned NOT NULL,
  `day_of_week` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lapangan_schedules_lapangan_id_day_of_week_start_time_unique` (`lapangan_id`,`day_of_week`,`start_time`),
  CONSTRAINT `lapangan_schedules_lapangan_id_foreign` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=561 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lapangan_schedules`
--

LOCK TABLES `lapangan_schedules` WRITE;
/*!40000 ALTER TABLE `lapangan_schedules` DISABLE KEYS */;
INSERT INTO `lapangan_schedules` VALUES (113,2,'Senin','07:00:00','08:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(114,2,'Senin','08:00:00','09:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(115,2,'Senin','09:00:00','10:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(116,2,'Senin','10:00:00','11:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(117,2,'Senin','11:00:00','12:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(118,2,'Senin','12:00:00','13:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(119,2,'Senin','13:00:00','14:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(120,2,'Senin','14:00:00','15:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(121,2,'Senin','15:00:00','16:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(122,2,'Senin','16:00:00','17:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(123,2,'Senin','17:00:00','18:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:24','2026-11-10 14:42:24'),(124,2,'Senin','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:24','2026-11-10 14:42:24'),(125,2,'Senin','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(126,2,'Senin','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(127,2,'Senin','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(128,2,'Senin','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(129,2,'Selasa','07:00:00','08:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(130,2,'Selasa','08:00:00','09:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(131,2,'Selasa','09:00:00','10:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(132,2,'Selasa','10:00:00','11:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(133,2,'Selasa','11:00:00','12:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(134,2,'Selasa','12:00:00','13:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(135,2,'Selasa','13:00:00','14:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(136,2,'Selasa','14:00:00','15:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(137,2,'Selasa','15:00:00','16:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(138,2,'Selasa','16:00:00','17:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(139,2,'Selasa','17:00:00','18:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(140,2,'Selasa','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(141,2,'Selasa','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(142,2,'Selasa','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(143,2,'Selasa','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(144,2,'Selasa','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(145,2,'Rabu','07:00:00','08:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(146,2,'Rabu','08:00:00','09:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(147,2,'Rabu','09:00:00','10:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(148,2,'Rabu','10:00:00','11:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(149,2,'Rabu','11:00:00','12:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(150,2,'Rabu','12:00:00','13:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(151,2,'Rabu','13:00:00','14:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(152,2,'Rabu','14:00:00','15:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(153,2,'Rabu','15:00:00','16:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(154,2,'Rabu','16:00:00','17:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(155,2,'Rabu','17:00:00','18:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(156,2,'Rabu','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(157,2,'Rabu','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(158,2,'Rabu','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(159,2,'Rabu','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(160,2,'Rabu','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(161,2,'Kamis','07:00:00','08:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(162,2,'Kamis','08:00:00','09:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(163,2,'Kamis','09:00:00','10:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(164,2,'Kamis','10:00:00','11:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(165,2,'Kamis','11:00:00','12:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(166,2,'Kamis','12:00:00','13:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(167,2,'Kamis','13:00:00','14:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(168,2,'Kamis','14:00:00','15:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(169,2,'Kamis','15:00:00','16:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(170,2,'Kamis','16:00:00','17:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(171,2,'Kamis','17:00:00','18:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(172,2,'Kamis','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(173,2,'Kamis','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(174,2,'Kamis','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(175,2,'Kamis','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(176,2,'Kamis','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(177,2,'Jumat','07:00:00','08:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(178,2,'Jumat','08:00:00','09:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(179,2,'Jumat','09:00:00','10:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(180,2,'Jumat','10:00:00','11:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(181,2,'Jumat','11:00:00','12:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(182,2,'Jumat','12:00:00','13:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(183,2,'Jumat','13:00:00','14:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(184,2,'Jumat','14:00:00','15:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(185,2,'Jumat','15:00:00','16:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(186,2,'Jumat','16:00:00','17:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(187,2,'Jumat','17:00:00','18:00:00',60000.00,1,'Tarif Reguler','2026-11-10 14:42:25','2026-11-10 14:42:25'),(188,2,'Jumat','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(189,2,'Jumat','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(190,2,'Jumat','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(191,2,'Jumat','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(192,2,'Jumat','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(193,2,'Sabtu','07:00:00','08:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(194,2,'Sabtu','08:00:00','09:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(195,2,'Sabtu','09:00:00','10:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(196,2,'Sabtu','10:00:00','11:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(197,2,'Sabtu','11:00:00','12:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(198,2,'Sabtu','12:00:00','13:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(199,2,'Sabtu','13:00:00','14:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(200,2,'Sabtu','14:00:00','15:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(201,2,'Sabtu','15:00:00','16:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(202,2,'Sabtu','16:00:00','17:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(203,2,'Sabtu','17:00:00','18:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(204,2,'Sabtu','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(205,2,'Sabtu','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(206,2,'Sabtu','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(207,2,'Sabtu','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(208,2,'Sabtu','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(209,2,'Minggu','07:00:00','08:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(210,2,'Minggu','08:00:00','09:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(211,2,'Minggu','09:00:00','10:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(212,2,'Minggu','10:00:00','11:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(213,2,'Minggu','11:00:00','12:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(214,2,'Minggu','12:00:00','13:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(215,2,'Minggu','13:00:00','14:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(216,2,'Minggu','14:00:00','15:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(217,2,'Minggu','15:00:00','16:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(218,2,'Minggu','16:00:00','17:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(219,2,'Minggu','17:00:00','18:00:00',70000.00,1,'Tarif Akhir Pekan','2026-11-10 14:42:25','2026-11-10 14:42:25'),(220,2,'Minggu','18:00:00','19:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(221,2,'Minggu','19:00:00','20:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(222,2,'Minggu','20:00:00','21:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(223,2,'Minggu','21:00:00','22:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25'),(224,2,'Minggu','22:00:00','23:00:00',75000.00,1,'Jam Prime Time Malam','2026-11-10 14:42:25','2026-11-10 14:42:25');
/*!40000 ALTER TABLE `lapangan_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lapangans`
--

DROP TABLE IF EXISTS `lapangans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lapangans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('Badminton') NOT NULL DEFAULT 'Badminton',
  `price_per_hour` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `tipe_lantai` enum('Karpet Vinyl','Kayu','Semen','Rumput Sintetis','Lainnya') NOT NULL DEFAULT 'Karpet Vinyl',
  `is_indoor` tinyint(1) NOT NULL DEFAULT 1,
  `jam_buka` time NOT NULL DEFAULT '08:00:00',
  `jam_tutup` time NOT NULL DEFAULT '23:00:00',
  `hari_operasional` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '["Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu"]' COMMENT 'Array hari operasional lapangan' CHECK (json_valid(`hari_operasional`)),
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Tersedia','Perbaikan','Tutup') NOT NULL DEFAULT 'Tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lapangans_user_id_foreign` (`user_id`),
  CONSTRAINT `lapangans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lapangans`
--

LOCK TABLES `lapangans` WRITE;
/*!40000 ALTER TABLE `lapangans` DISABLE KEYS */;
INSERT INTO `lapangans` VALUES (2,2,'Badminton Court Karpet Pro 1','Badminton',60000.00,'Karpet badminton standar BWF tebal 4.5mm, sirkulasi udara baik, pencahayaan anti-silau, serta ruang ganti bersih ber-AC.','Karpet Vinyl',1,'08:00:00','23:00:00','[\"Senin\",\"Selasa\",\"Rabu\",\"Kamis\",\"Jumat\",\"Sabtu\",\"Minggu\"]','Jl. Pemuda No. 45, Jakarta Timur','https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80','Tersedia','2026-11-10 14:42:24','2026-11-10 14:42:24');
/*!40000 ALTER TABLE `lapangans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_11_000001_create_lapangans_table',1),(5,'2026_11_11_000002_create_bookings_table',1),(6,'2026_11_11_000003_create_lapangan_schedules_table',1),(7,'2026_11_11_000004_add_expires_at_and_expired_status_to_bookings_table',2),(8,'2026_11_11_000005_add_payment_details_to_bookings_table',3),(9,'2026_11_27_000001_create_notifikasis_table',4),(10,'2026_11_27_000002_add_detail_columns_to_lapangans_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasis`
--

DROP TABLE IF EXISTS `notifikasis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifikasis` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifikasis_user_id_foreign` (`user_id`),
  CONSTRAINT `notifikasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasis`
--

LOCK TABLES `notifikasis` WRITE;
/*!40000 ALTER TABLE `notifikasis` DISABLE KEYS */;
INSERT INTO `notifikasis` VALUES (2,2,'Pesanan Baru Masuk','Pesanan baru BKG-20261127-AOPIK (Rizky Pratama) untuk Badminton Court Karpet Pro 1 menunggu pembayaran.','info',0,'http://localhost/pengelola/dashboard','2026-11-26 12:18:09','2026-11-26 12:18:09'),(4,2,'Pembayaran Digital Diterima (Lunas)','Pesanan BKG-20261127-AOPIK telah dibayar lunas melalui QRIS. Status otomatis Confirmed.','success',0,'http://localhost/pengelola/dashboard','2026-11-26 12:18:09','2026-11-26 12:18:09'),(6,2,'Jadwal Booking Di-reschedule','Pesanan BKG-20261127-AOPIK di Badminton Court Karpet Pro 1 dipindahkan ke 2026-11-28 (19:00).','info',0,'http://localhost/pengelola/dashboard','2026-11-26 12:18:09','2026-11-26 12:18:09'),(8,2,'Pesanan Dibatalkan Pelanggan','Pesanan BKG-20261127-AOPIK di Badminton Court Karpet Pro 1 (28/11/2026) telah dibatalkan oleh pelanggan. Alasan: Uji Pembatalan Valid','warning',0,'http://localhost/pengelola/dashboard','2026-11-26 12:18:09','2026-11-26 12:18:09'),(10,8,'Pemesanan Berhasil Dibuat','Pesanan BKG-20261130-PC3BM untuk Badminton Court Karpet Pro 1 pada 2026-11-30 (09:00-10:00) berhasil dibuat. Segera lakukan pembayaran sebelum 15 menit.','info',0,'http://127.0.0.1:8000/pelanggan/checkout/8','2026-11-29 07:23:45','2026-11-29 07:23:45'),(11,2,'Pesanan Baru Masuk','Pesanan baru BKG-20261130-PC3BM (Muhammad Rafi Baihaqi) untuk Badminton Court Karpet Pro 1 menunggu pembayaran.','info',0,'http://127.0.0.1:8000/pengelola/dashboard','2026-11-29 07:23:45','2026-11-29 07:23:45');
/*!40000 ALTER TABLE `notifikasis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('DebQj6wU5VRnPInuV9ZSpBIWFcOZa0AlQ21sjJcA',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiV05kMGJaQjVkdDlIYnhxczdndDBBRTFZVXEzQTM0UkZ1WUZTQThVWSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=',1795962823),('xtw4tEhEXoXNZrrVqn2rpYBdsBOdB3BLVHN29GFg',7,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOUlFOVBKdjdkR1FFUTA0ZDBUcTYyU1BuRTlWbERKbW1qNGliVFVUWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wZWxhbmdnYW4vYXBpL3Nsb3RzP2RhdGU9MjAyNi0xMS0yNiZsYXBhbmdhbl9pZD0xIjtzOjU6InJvdXRlIjtzOjE1OiJwZWxhbmdnYW4uc2xvdHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJhNDFkZmU4MWUwYmNjYjkwMjI3ZGUzOTliYTIxNzJiNzNhZmE0ZjA1NGQ2MmE4ZDhjMjc0OGUzZmYyOWUwNWYxIjt9',1795724002);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pengelola','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Admin dapat menonaktifkan akun (SRS FR-14)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Administrator','admin@example.com',NULL,'$2y$12$qG4ko2izW..kyxobHJO1uexveBbhaHPzzL0RChe.8IyMdKM0AbFEK','admin','081234567890',NULL,NULL,1,'2026-11-10 14:42:22','2026-11-10 14:42:22'),(2,'Budi Santoso (Pengelola Arena)','pengelola@example.com',NULL,'$2y$12$IXO5.jaO/E9dZR.kb4K5k.DoLHa1iJj6E2U6rFNNLwufwmHS36O0q','pengelola','082198765432',NULL,NULL,1,'2026-11-10 14:42:23','2026-11-10 14:42:23'),(3,'Siti Rahma (Champion Center)','arena.sport@example.com',NULL,'$2y$12$4SypAnpU2OO5F4SYRl/uc.yj8ruQ2eBrmP07r.LKUW5JWohItQ43.','pengelola','085712349999',NULL,NULL,1,'2026-11-10 14:42:23','2026-11-10 14:42:23'),(4,'Rizky Pratama','pelanggan@example.com',NULL,'$2y$12$t3SzeUw9al2SZBcPvumZCuqi3a58lrVX1EFCdGg7xiu2JAOF9rTbO','pelanggan','081399887766',NULL,NULL,1,'2026-11-10 14:42:24','2026-11-10 14:42:24'),(5,'Dimas Anggara','customer2@example.com',NULL,'$2y$12$z/7TEgMEyu4aRK/6.gHjgOwcqX8GKbMeWzj1n3uERcBNoKYE5pAAi','pelanggan','087711223344',NULL,NULL,1,'2026-11-10 14:42:24','2026-11-10 14:42:24'),(7,'Rafi Baihaqi','rafibaihaqi0524@gmail.com',NULL,'$2y$12$5Fu07M/yF9t/al1zvs5Zn.ETvFw8vnM8PttAGHr41uuXFbKMZ6K4W','pelanggan',NULL,NULL,NULL,1,'2026-11-26 12:30:01','2026-11-26 12:30:01'),(8,'Muhammad Rafi Baihaqi','rafibihaqi2244@gmail.com',NULL,'$2y$12$fYdAZg82W21Ciu8FBU48SeIEcLOSc6U0TRjl.l8Nl2/9iy9C/67Jq','pelanggan',NULL,NULL,NULL,1,'2026-11-29 07:23:26','2026-11-29 07:23:26');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'booking_lapangan'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30 15:06:03
