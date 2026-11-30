-- WARCADE - database/dump.sql
-- Struktur tabel + data contoh (MySQL / MariaDB, utf8mb4)
-- Akun uji: admin@pusatrilis.test / admin12345 (Admin), user@pusatrilis.test / user12345 (User)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `reports`;
DROP TABLE IF EXISTS `game_screenshots`;
DROP TABLE IF EXISTS `games`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `games` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `short_description` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `itch_url` varchar(255) NOT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `status` enum('rilis','segera') NOT NULL DEFAULT 'rilis',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `games_slug_unique` (`slug`),
  KEY `games_category_id_foreign` (`category_id`),
  KEY `games_user_id_foreign` (`user_id`),
  CONSTRAINT `games_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `games_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `game_screenshots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `game_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `game_screenshots_game_id_foreign` (`game_id`),
  CONSTRAINT `game_screenshots_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `game_id` bigint unsigned NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `status` enum('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reports_user_id_foreign` (`user_id`),
  KEY `reports_game_id_foreign` (`game_id`),
  CONSTRAINT `reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_11_24_000001_create_categories_table', 1),
(3, '2026_11_24_000002_create_games_table', 1),
(4, '2026_11_24_000003_create_game_screenshots_table', 1),
(5, '2026_11_24_000004_create_reports_table', 1);

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin WARCADE', 'admin@pusatrilis.test', '$2y$10$cmKo3mKTmdJifsPztI5.5e9JnzxzId/Ga7Yv2KrPvhjTywd47H48.', 'admin', NULL, '2026-11-29 08:00:00', '2026-11-29 08:00:00'),
(2, 'User Uji', 'user@pusatrilis.test', '$2y$10$1//h8/iO6hvb9MyaYHf3WeJA2dBNhMGPPQ.FZc3N1hYbpdC2H7R.a', 'user', NULL, '2026-11-29 08:00:00', '2026-11-29 08:00:00');

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Horor', 'horor', 'Gim dengan suasana mencekam dan menegangkan.', '2026-11-29 08:00:00', '2026-11-29 08:00:00'),
(2, 'Petualangan', 'petualangan', 'Gim penjelajahan dan pemecahan teka-teki.', '2026-11-29 08:00:00', '2026-11-29 08:00:00'),
(3, 'Aksi', 'aksi', 'Gim dengan gameplay cepat dan penuh tantangan.', '2026-11-29 08:00:00', '2026-11-29 08:00:00');

INSERT INTO `games` (`id`, `category_id`, `user_id`, `title`, `slug`, `short_description`, `description`, `thumbnail`, `itch_url`, `github_url`, `release_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Maze Escape', 'maze-escape', 'Temukan 3 kunci dan kabur dari labirin sebelum baterai senter habis.', 'Jelajahi labirin gelap dari sudut pandang orang pertama. Temukan 3 kunci, jaga health, stamina, dan baterai senter, lalu cari pintu keluar.', NULL, 'https://juanpraba.itch.io/maze-escape', NULL, '2026-11-26', 'rilis', '2026-11-29 08:00:00', '2026-11-29 08:00:00'),
(2, 2, 1, 'Maze Escape: Chapter 2', 'maze-escape-chapter-2', 'Kelanjutan petualangan labirin dengan area baru (segera hadir).', 'Rencana pengembangan lanjutan Maze Escape dengan peta lebih luas dan musuh baru.', NULL, 'https://juanpraba.itch.io/', NULL, NULL, 'segera', '2026-11-29 08:00:00', '2026-11-29 08:00:00');

SET FOREIGN_KEY_CHECKS = 1;
