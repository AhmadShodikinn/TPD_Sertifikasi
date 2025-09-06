-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for arsipsurat
CREATE DATABASE IF NOT EXISTS `arsipsurat` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `arsipsurat`;

-- Dumping structure for table arsipsurat.arsip_surats
CREATE TABLE IF NOT EXISTS `arsip_surats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` bigint unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_unggah` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `arsip_surats_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `arsip_surats_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arsipsurat.arsip_surats: ~3 rows (approximately)
INSERT INTO `arsip_surats` (`id`, `nomor_surat`, `kategori_id`, `judul`, `file_path`, `waktu_unggah`, `created_at`, `updated_at`) VALUES
	(2, 'No. 151/SK/LAM-INFOKOM/Ak/STr/VIII/2024', 1, 'Sertifikat Akreditasi Program Studi Sistem Informasi Bisnis', 'arsip_files/hekqhuuCOQ0R7IZ06owUIC9xZEr6Eu83vY2RjA9Q.pdf', NULL, '2025-09-06 07:24:53', '2025-09-06 07:24:53'),
	(3, 'No. 127/SK/LAM-INFOKOM/Ak/STr/VIII/2023', 1, 'Sertifikat Akreditasi Program Studi Teknik Informatika', 'arsip_files/evDYNVmWtPV4nNXZ20hea0vh7DI8pH7MHHMqgHNY.pdf', NULL, '2025-09-06 07:27:50', '2025-09-06 07:27:50'),
	(4, 'No. 2314/SK/BAN-PT/Ak/PT/VI/2025', 1, 'Sertifikat Akreditasi Perguruan Tinggi Politeknik Negeri Malang', 'arsip_files/yp6GaBpIokiiGR4AmrRP3UYxKfxUfYCsqaYcnyZc.pdf', NULL, '2025-09-06 07:28:28', '2025-09-06 07:28:28');

-- Dumping structure for table arsipsurat.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_nama_kategori_unique` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arsipsurat.categories: ~4 rows (approximately)
INSERT INTO `categories` (`id`, `nama_kategori`, `judul`, `created_at`, `updated_at`) VALUES
	(1, 'Pengumuman', 'Surat Pengumuman', NULL, NULL),
	(2, 'Undangan', 'Surat Undangan', NULL, NULL),
	(5, 'Nota Dinas', 'Nota dinas adalah dokumen internal dalam suatu organisasi atau instansi yang digunakan untuk komunikasi resmi.', '2025-09-06 07:35:13', '2025-09-06 07:35:13'),
	(7, 'Pemberitahuan', 'Pemberitahuan adalah informasi atau kabar tentang sesuatu yang ditujukan kepada pihak tertentu, baik secara individu maupun kelompok', '2025-09-06 07:36:06', '2025-09-06 07:36:06');

-- Dumping structure for table arsipsurat.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arsipsurat.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(8, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(9, '2025_09_06_113901_create_table_categories', 1),
	(10, '2025_09_06_120741_create_table_arsip', 1);

-- Dumping structure for table arsipsurat.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arsipsurat.personal_access_tokens: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
