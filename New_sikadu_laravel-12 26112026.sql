-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for new_sikadu
CREATE DATABASE IF NOT EXISTS `new_sikadu` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `new_sikadu`;

-- Dumping structure for table new_sikadu.action_masters
CREATE TABLE IF NOT EXISTS `action_masters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('imunisasi','vitamin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `action_masters_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.action_masters: ~16 rows (approximately)
INSERT INTO `action_masters` (`id`, `code`, `name`, `type`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'TD01', 'VITAMIN A / B', 'vitamin', 'Pemberian suplementasi vitamin', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(2, 'TD02', 'HEPATITIS B', 'imunisasi', 'Imunisasi Hepatitis B (HB-0)', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(3, 'TD03', 'BCG', 'imunisasi', 'Imunisasi BCG', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(4, 'TD04', 'POLIO TETES 1', 'imunisasi', 'Imunisasi Polio Oral 1', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(5, 'TD05', 'DPT-HB-HIB 1', 'imunisasi', 'Imunisasi Pentabio 1', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(6, 'TD06', 'POLIO TETES 2', 'imunisasi', 'Imunisasi Polio Oral 2', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(7, 'TD07', 'PCV 1', 'imunisasi', 'Imunisasi PCV 1', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(8, 'TD08', 'DPT-HB-HIB 2', 'imunisasi', 'Imunisasi Pentabio 2', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(9, 'TD09', 'POLIO TETES 3', 'imunisasi', 'Imunisasi Polio Oral 3', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(10, 'TD10', 'PCV 2', 'imunisasi', 'Imunisasi PCV 2', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(11, 'TD11', 'DPT-HB-HIB 3', 'imunisasi', 'Imunisasi Pentabio 3', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(12, 'TD12', 'POLIO TETES 4', 'imunisasi', 'Imunisasi Polio Oral 4', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(13, 'TD13', 'POLIO SUNTIK (IPV)', 'imunisasi', 'Imunisasi Polio Suntik', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(14, 'TD14', 'CAMPAK-RUBELLA', 'imunisasi', 'Imunisasi MR', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(15, 'TD15', 'JE', 'imunisasi', 'Imunisasi Japanese Encephalitis', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(16, 'TD16', 'PCV 3', 'imunisasi', 'Imunisasi PCV 3', '2026-11-30 08:40:37', '2026-11-30 08:40:37');

-- Dumping structure for table new_sikadu.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.cache: ~0 rows (approximately)

-- Dumping structure for table new_sikadu.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.cache_locks: ~0 rows (approximately)

-- Dumping structure for table new_sikadu.clients
CREATE TABLE IF NOT EXISTS `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(18) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_place` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_date` date NOT NULL,
  `father_name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_nik_unique` (`nik`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.clients: ~0 rows (approximately)
INSERT INTO `clients` (`id`, `nik`, `name`, `gender`, `birth_place`, `birth_date`, `father_name`, `mother_name`, `address`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, '1234567890', 'Test Balita', 'L', 'Karawang', '2025-01-08', 'Ahmad', 'Ibu', 'Karawang barat', '2026-11-30 08:55:00', '2026-11-30 08:55:00', NULL);

-- Dumping structure for table new_sikadu.counseling_masters
CREATE TABLE IF NOT EXISTS `counseling_masters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `counseling_masters_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.counseling_masters: ~3 rows (approximately)
INSERT INTO `counseling_masters` (`id`, `code`, `title`, `content`, `created_at`, `updated_at`) VALUES
	(1, 'PL01', 'ASI Eksklusif & MP-ASI', '<p>Edukasi pemberian ASI eksklusif 0-6 bulan dan MP-ASI bergizi seimbang.</p>', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(2, 'PL02', 'Gizi Seimbang Balita', '<p>Panduan pemenuhan karbohidrat, protein hewani, sayur, dan buah untuk tumbuh kembang balita.</p>', '2026-11-30 08:40:37', '2026-11-30 08:40:37'),
	(3, 'PL03', 'Pencegahan Stunting', '<p>Pemantauan rutin berat badan, tinggi badan, serta kebersihan sanitasi lingkungan.</p>', '2026-11-30 08:40:37', '2026-11-30 08:40:37');

-- Dumping structure for table new_sikadu.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table new_sikadu.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.jobs: ~0 rows (approximately)

-- Dumping structure for table new_sikadu.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.job_batches: ~0 rows (approximately)

-- Dumping structure for table new_sikadu.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_01_01_000001_create_clients_table', 1),
	(5, '2026_01_01_000002_create_counseling_masters_table', 1),
	(6, '2026_01_01_000003_create_action_masters_table', 1),
	(7, '2026_01_01_000004_create_posyandu_visits_table', 1),
	(8, '2026_01_01_000005_create_posyandu_counseling_table', 1),
	(9, '2026_01_01_000006_create_posyandu_action_table', 1),
	(10, '2026_01_01_000007_create_who_weight_standards_table', 1);

-- Dumping structure for table new_sikadu.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table new_sikadu.posyandu_action
CREATE TABLE IF NOT EXISTS `posyandu_action` (
  `posyandu_visit_id` bigint unsigned NOT NULL,
  `action_master_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`posyandu_visit_id`,`action_master_id`),
  KEY `posyandu_action_action_master_id_foreign` (`action_master_id`),
  CONSTRAINT `posyandu_action_action_master_id_foreign` FOREIGN KEY (`action_master_id`) REFERENCES `action_masters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `posyandu_action_posyandu_visit_id_foreign` FOREIGN KEY (`posyandu_visit_id`) REFERENCES `posyandu_visits` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.posyandu_action: ~0 rows (approximately)
INSERT INTO `posyandu_action` (`posyandu_visit_id`, `action_master_id`) VALUES
	(1, 1),
	(2, 5);

-- Dumping structure for table new_sikadu.posyandu_counseling
CREATE TABLE IF NOT EXISTS `posyandu_counseling` (
  `posyandu_visit_id` bigint unsigned NOT NULL,
  `counseling_master_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`posyandu_visit_id`,`counseling_master_id`),
  KEY `posyandu_counseling_counseling_master_id_foreign` (`counseling_master_id`),
  CONSTRAINT `posyandu_counseling_counseling_master_id_foreign` FOREIGN KEY (`counseling_master_id`) REFERENCES `counseling_masters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `posyandu_counseling_posyandu_visit_id_foreign` FOREIGN KEY (`posyandu_visit_id`) REFERENCES `posyandu_visits` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.posyandu_counseling: ~0 rows (approximately)
INSERT INTO `posyandu_counseling` (`posyandu_visit_id`, `counseling_master_id`) VALUES
	(1, 3),
	(2, 3);

-- Dumping structure for table new_sikadu.posyandu_visits
CREATE TABLE IF NOT EXISTS `posyandu_visits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `period` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `counseling_note` text COLLATE utf8mb4_unicode_ci,
  `visited_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posyandu_visits_period_client_id_unique` (`period`,`client_id`),
  KEY `posyandu_visits_client_id_foreign` (`client_id`),
  KEY `posyandu_visits_period_index` (`period`),
  CONSTRAINT `posyandu_visits_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.posyandu_visits: ~2 rows (approximately)
INSERT INTO `posyandu_visits` (`id`, `period`, `client_id`, `height`, `weight`, `counseling_note`, `visited_at`, `created_at`, `updated_at`) VALUES
	(1, '2026-11', 1, 60.00, 12.00, 'Penyuluhan', '2026-11-30 15:55:00', '2026-11-30 08:55:16', '2026-11-30 08:57:33'),
	(2, '2026-12', 1, 100.00, 10.00, 'penyuluhan', '2026-12-01 09:40:00', '2026-12-01 02:40:43', '2026-12-01 02:45:57');

-- Dumping structure for table new_sikadu.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.sessions: ~2 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('GxLtzGtUjb8BXSetLsU8pYSnlLQKVtLdMIypvz8X', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJnU3JsQ1Y4ZHhtZ0FuRzBYZVRqeUFSWWdYajJMajBySVhIc2lUZGdmIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImNiZTFhMzYyYjAxMTIwMGUyZDAxYzZlZmMzYjViMjgyNjU5OTQ1ZWEyZmQ4ZTNhNjMxOGYyMTUwNWVkOTI3M2UifQ==', 1796094951),
	('wNr10RfihxAVh1t4IoBafAaJqI1qxwH6rZrOfoSC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJyT0hsQWxBa1ExRmk4ekVTV1FEQUlBWDNHb0VCTGJHTVpKQnk5M0NhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796821751);

-- Dumping structure for table new_sikadu.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('administrator','kader') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kader',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.users: ~3 rows (approximately)
INSERT INTO `users` (`id`, `username`, `name`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'admin', 'Administrator', 'admin@sikadu.local', '$2y$12$SKgRnHmDX.Fxtib5JdthaeQ0.UWNF4W5bO7mCY5.cBt1FJECg1oiS', 'administrator', NULL, '2026-11-30 08:40:37', '2026-11-30 08:43:59'),
	(2, 'kader', 'Kader Posyandu', 'kader@sikadu.local', '$2y$12$xcf6eW45Y.vlqBWJ//vFZOz./8pGIYmLgPYIsFGlyEz6ngz2kMXIu', 'kader', NULL, '2026-11-30 08:40:37', '2026-11-30 08:43:59'),
	(3, 'Sysadmin', 'Administrator', 'ahmadmubarok941@gmail.com', '$2y$12$SKgRnHmDX.Fxtib5JdthaeQ0.UWNF4W5bO7mCY5.cBt1FJECg1oiS', 'administrator', NULL, '2026-11-30 08:51:21', '2026-11-30 08:51:23');

-- Dumping structure for table new_sikadu.who_weight_standards
CREATE TABLE IF NOT EXISTS `who_weight_standards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `month` tinyint unsigned NOT NULL,
  `gender` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sd_min_3` decimal(4,2) NOT NULL,
  `sd_min_2` decimal(4,2) NOT NULL,
  `sd_min_1` decimal(4,2) NOT NULL,
  `median` decimal(4,2) NOT NULL,
  `sd_plus_1` decimal(4,2) NOT NULL,
  `sd_plus_2` decimal(4,2) NOT NULL,
  `sd_plus_3` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `who_weight_standards_month_gender_unique` (`month`,`gender`)
) ENGINE=InnoDB AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table new_sikadu.who_weight_standards: ~122 rows (approximately)
INSERT INTO `who_weight_standards` (`id`, `month`, `gender`, `sd_min_3`, `sd_min_2`, `sd_min_1`, `median`, `sd_plus_1`, `sd_plus_2`, `sd_plus_3`) VALUES
	(1, 0, 'L', 2.10, 2.50, 2.90, 3.30, 3.90, 4.40, 5.00),
	(2, 0, 'P', 2.00, 2.40, 2.80, 3.20, 3.70, 4.20, 4.80),
	(3, 1, 'L', 2.90, 3.40, 3.90, 4.50, 5.10, 5.80, 6.60),
	(4, 1, 'P', 2.70, 3.20, 3.60, 4.20, 4.80, 5.50, 6.20),
	(5, 2, 'L', 3.80, 4.30, 4.90, 5.60, 6.30, 7.10, 8.00),
	(6, 2, 'P', 3.40, 3.90, 4.50, 5.10, 5.80, 6.60, 7.50),
	(7, 3, 'L', 4.40, 5.00, 5.70, 6.40, 7.20, 8.00, 9.00),
	(8, 3, 'P', 4.00, 4.50, 5.20, 5.80, 6.60, 7.50, 8.50),
	(9, 4, 'L', 4.90, 5.60, 6.20, 7.00, 7.80, 8.70, 9.70),
	(10, 4, 'P', 4.40, 5.00, 5.70, 6.40, 7.30, 8.20, 9.30),
	(11, 5, 'L', 5.30, 6.00, 6.70, 7.50, 8.40, 9.30, 10.40),
	(12, 5, 'P', 4.80, 5.40, 6.10, 6.90, 7.80, 8.80, 10.00),
	(13, 6, 'L', 5.70, 6.40, 7.10, 7.90, 8.80, 9.80, 10.90),
	(14, 6, 'P', 5.10, 5.70, 6.50, 7.30, 8.20, 9.30, 10.60),
	(15, 7, 'L', 5.90, 6.70, 7.40, 8.30, 9.20, 10.30, 11.40),
	(16, 7, 'P', 5.30, 6.00, 6.80, 7.60, 8.60, 9.80, 11.10),
	(17, 8, 'L', 6.20, 6.90, 7.70, 8.60, 9.60, 10.70, 11.90),
	(18, 8, 'P', 5.60, 6.30, 7.00, 7.90, 9.00, 10.20, 11.60),
	(19, 9, 'L', 6.40, 7.10, 8.00, 8.90, 9.90, 11.00, 12.30),
	(20, 9, 'P', 5.80, 6.50, 7.30, 8.20, 9.30, 10.50, 12.00),
	(21, 10, 'L', 6.60, 7.40, 8.20, 9.20, 10.20, 11.40, 12.70),
	(22, 10, 'P', 5.90, 6.70, 7.50, 8.50, 9.60, 10.90, 12.40),
	(23, 11, 'L', 6.80, 7.60, 8.40, 9.40, 10.50, 11.70, 13.00),
	(24, 11, 'P', 6.10, 6.90, 7.70, 8.70, 9.90, 11.20, 12.80),
	(25, 12, 'L', 6.90, 7.70, 8.60, 9.60, 10.80, 12.00, 13.30),
	(26, 12, 'P', 6.30, 7.00, 7.90, 8.90, 10.10, 11.50, 13.10),
	(27, 13, 'L', 7.10, 7.90, 8.80, 9.90, 11.00, 12.30, 13.70),
	(28, 13, 'P', 6.40, 7.20, 8.10, 9.20, 10.40, 11.80, 13.50),
	(29, 14, 'L', 7.20, 8.10, 9.00, 10.10, 11.30, 12.60, 14.00),
	(30, 14, 'P', 6.60, 7.40, 8.30, 9.40, 10.60, 12.10, 13.80),
	(31, 15, 'L', 7.40, 8.30, 9.20, 10.30, 11.50, 12.80, 14.30),
	(32, 15, 'P', 6.70, 7.60, 8.50, 9.60, 10.90, 12.40, 14.10),
	(33, 16, 'L', 7.50, 8.40, 9.40, 10.50, 11.70, 13.10, 14.60),
	(34, 16, 'P', 6.90, 7.70, 8.70, 9.80, 11.10, 12.60, 14.50),
	(35, 17, 'L', 7.70, 8.60, 9.60, 10.70, 12.00, 13.40, 14.90),
	(36, 17, 'P', 7.00, 7.90, 8.90, 10.00, 11.40, 12.90, 14.80),
	(37, 18, 'L', 7.80, 8.80, 9.80, 10.90, 12.20, 13.70, 15.30),
	(38, 18, 'P', 7.20, 8.10, 9.10, 10.20, 11.60, 13.20, 15.10),
	(39, 19, 'L', 8.00, 8.90, 10.00, 11.10, 12.50, 13.90, 15.60),
	(40, 19, 'P', 7.30, 8.20, 9.20, 10.40, 11.80, 13.50, 15.40),
	(41, 20, 'L', 8.10, 9.10, 10.10, 11.30, 12.70, 14.20, 15.90),
	(42, 20, 'P', 7.50, 8.40, 9.40, 10.60, 12.10, 13.70, 15.70),
	(43, 21, 'L', 8.20, 9.20, 10.30, 11.50, 12.90, 14.50, 16.20),
	(44, 21, 'P', 7.60, 8.60, 9.60, 10.90, 12.30, 14.00, 16.00),
	(45, 22, 'L', 8.40, 9.40, 10.50, 11.80, 13.20, 14.70, 16.50),
	(46, 22, 'P', 7.80, 8.70, 9.80, 11.10, 12.50, 14.30, 16.40),
	(47, 23, 'L', 8.50, 9.50, 10.70, 12.00, 13.40, 15.00, 16.80),
	(48, 23, 'P', 7.90, 8.90, 10.00, 11.30, 12.80, 14.60, 16.70),
	(49, 24, 'L', 8.60, 9.70, 10.80, 12.20, 13.60, 15.30, 17.10),
	(50, 24, 'P', 8.10, 9.00, 10.20, 11.50, 13.00, 14.80, 17.00),
	(51, 25, 'L', 8.80, 9.80, 11.00, 12.40, 13.90, 15.50, 17.50),
	(52, 25, 'P', 8.20, 9.20, 10.30, 11.70, 13.30, 15.10, 17.30),
	(53, 26, 'L', 8.90, 10.00, 11.20, 12.50, 14.10, 15.80, 17.80),
	(54, 26, 'P', 8.40, 9.40, 10.50, 11.90, 13.50, 15.40, 17.70),
	(55, 27, 'L', 9.00, 10.10, 11.30, 12.70, 14.30, 16.10, 18.10),
	(56, 27, 'P', 8.50, 9.50, 10.70, 12.10, 13.70, 15.70, 18.00),
	(57, 28, 'L', 9.10, 10.20, 11.50, 12.90, 14.50, 16.30, 18.40),
	(58, 28, 'P', 8.60, 9.70, 10.90, 12.30, 14.00, 16.00, 18.30),
	(59, 29, 'L', 9.20, 10.40, 11.70, 13.10, 14.80, 16.60, 18.70),
	(60, 29, 'P', 8.80, 9.80, 11.10, 12.50, 14.20, 16.20, 18.70),
	(61, 30, 'L', 9.40, 10.50, 11.80, 13.30, 15.00, 16.90, 19.00),
	(62, 30, 'P', 8.90, 10.00, 11.20, 12.70, 14.40, 16.50, 19.00),
	(63, 31, 'L', 9.50, 10.70, 12.00, 13.50, 15.20, 17.10, 19.30),
	(64, 31, 'P', 9.00, 10.10, 11.40, 12.90, 14.70, 16.80, 19.30),
	(65, 32, 'L', 9.60, 10.80, 12.10, 13.70, 15.40, 17.40, 19.60),
	(66, 32, 'P', 9.10, 10.30, 11.60, 13.10, 14.90, 17.10, 19.60),
	(67, 33, 'L', 9.70, 10.90, 12.30, 13.80, 15.60, 17.60, 19.90),
	(68, 33, 'P', 9.30, 10.40, 11.70, 13.30, 15.10, 17.30, 20.00),
	(69, 34, 'L', 9.80, 11.00, 12.40, 14.00, 15.80, 17.80, 20.20),
	(70, 34, 'P', 9.40, 10.50, 11.90, 13.50, 15.40, 17.60, 20.30),
	(71, 35, 'L', 9.90, 11.20, 12.60, 14.20, 16.00, 18.10, 20.40),
	(72, 35, 'P', 9.50, 10.70, 12.00, 13.70, 15.60, 17.90, 20.60),
	(73, 36, 'L', 10.00, 11.30, 12.70, 14.30, 16.20, 18.30, 20.70),
	(74, 36, 'P', 9.60, 10.80, 12.20, 13.90, 15.80, 18.10, 20.90),
	(75, 37, 'L', 10.10, 11.40, 12.90, 14.50, 16.40, 18.60, 21.00),
	(76, 37, 'P', 9.70, 10.90, 12.40, 14.00, 16.00, 18.40, 21.30),
	(77, 38, 'L', 10.20, 11.50, 13.00, 14.70, 16.60, 18.80, 21.30),
	(78, 38, 'P', 9.80, 11.10, 12.50, 14.20, 16.30, 18.70, 21.60),
	(79, 39, 'L', 10.30, 11.60, 13.10, 14.80, 16.80, 19.00, 21.60),
	(80, 39, 'P', 9.90, 11.20, 12.70, 14.40, 16.50, 19.00, 22.00),
	(81, 40, 'L', 10.40, 11.80, 13.30, 15.00, 17.00, 19.30, 21.90),
	(82, 40, 'P', 10.10, 11.30, 12.80, 14.60, 16.70, 19.20, 22.30),
	(83, 41, 'L', 10.50, 11.90, 13.40, 15.20, 17.20, 19.50, 22.10),
	(84, 41, 'P', 10.20, 11.50, 13.00, 14.80, 16.90, 19.50, 22.70),
	(85, 42, 'L', 10.60, 12.00, 13.60, 15.30, 17.40, 19.70, 22.40),
	(86, 42, 'P', 10.30, 11.60, 13.10, 15.00, 17.20, 19.80, 23.00),
	(87, 43, 'L', 10.70, 12.10, 13.70, 15.50, 17.60, 20.00, 22.70),
	(88, 43, 'P', 10.40, 11.70, 13.30, 15.20, 17.40, 20.10, 23.40),
	(89, 44, 'L', 10.80, 12.20, 13.80, 15.70, 17.80, 20.20, 23.00),
	(90, 44, 'P', 10.50, 11.80, 13.40, 15.30, 17.60, 20.40, 23.70),
	(91, 45, 'L', 10.90, 12.40, 14.00, 15.80, 18.00, 20.50, 23.30),
	(92, 45, 'P', 10.60, 12.00, 13.60, 15.50, 17.80, 20.70, 24.10),
	(93, 46, 'L', 11.00, 12.50, 14.10, 16.00, 18.20, 20.70, 23.60),
	(94, 46, 'P', 10.70, 12.10, 13.70, 15.70, 18.10, 20.90, 24.50),
	(95, 47, 'L', 11.10, 12.60, 14.30, 16.20, 18.40, 20.90, 23.90),
	(96, 47, 'P', 10.80, 12.20, 13.90, 15.90, 18.30, 21.20, 24.80),
	(97, 48, 'L', 11.20, 12.70, 14.40, 16.30, 18.60, 21.20, 24.20),
	(98, 48, 'P', 10.90, 12.30, 14.00, 16.10, 18.50, 21.50, 25.20),
	(99, 49, 'L', 11.30, 12.80, 14.50, 16.50, 18.80, 21.40, 24.50),
	(100, 49, 'P', 11.00, 12.40, 14.20, 16.30, 18.80, 21.80, 25.50),
	(101, 50, 'L', 11.40, 12.90, 14.70, 16.70, 19.00, 21.70, 24.80),
	(102, 50, 'P', 11.10, 12.60, 14.30, 16.40, 19.00, 22.10, 25.90),
	(103, 51, 'L', 11.50, 13.10, 14.80, 16.80, 19.20, 21.90, 25.10),
	(104, 51, 'P', 11.20, 12.70, 14.50, 16.60, 19.20, 22.40, 26.30),
	(105, 52, 'L', 11.60, 13.20, 15.00, 17.00, 19.40, 22.20, 25.40),
	(106, 52, 'P', 11.30, 12.80, 14.60, 16.80, 19.40, 22.60, 26.60),
	(107, 53, 'L', 11.70, 13.30, 15.10, 17.20, 19.60, 22.40, 25.70),
	(108, 53, 'P', 11.40, 12.90, 14.80, 17.00, 19.70, 22.90, 27.00),
	(109, 54, 'L', 11.80, 13.40, 15.20, 17.30, 19.80, 22.70, 26.00),
	(110, 54, 'P', 11.50, 13.00, 14.90, 17.20, 19.90, 23.20, 27.40),
	(111, 55, 'L', 11.90, 13.50, 15.40, 17.50, 20.00, 22.90, 26.30),
	(112, 55, 'P', 11.60, 13.20, 15.10, 17.30, 20.10, 23.50, 27.70),
	(113, 56, 'L', 12.00, 13.60, 15.50, 17.70, 20.20, 23.20, 26.60),
	(114, 56, 'P', 11.70, 13.30, 15.20, 17.50, 20.30, 23.80, 28.10),
	(115, 57, 'L', 12.10, 13.70, 15.60, 17.80, 20.40, 23.40, 26.90),
	(116, 57, 'P', 11.80, 13.40, 15.30, 17.70, 20.60, 24.10, 28.50),
	(117, 58, 'L', 12.20, 13.80, 15.80, 18.00, 20.60, 23.70, 27.20),
	(118, 58, 'P', 11.90, 13.50, 15.50, 17.90, 20.80, 24.40, 28.80),
	(119, 59, 'L', 12.30, 14.00, 15.90, 18.20, 20.80, 23.90, 27.60),
	(120, 59, 'P', 12.00, 13.60, 15.60, 18.00, 21.00, 24.60, 29.20),
	(121, 60, 'L', 12.40, 14.10, 16.00, 18.30, 21.00, 24.20, 27.90),
	(122, 60, 'P', 12.10, 13.70, 15.80, 18.20, 21.20, 24.90, 29.50);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
