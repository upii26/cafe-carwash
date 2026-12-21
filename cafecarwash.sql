-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 17, 2026 at 09:22 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cafecarwash`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category_menu`
--

CREATE TABLE `category_menu` (
  `id` bigint UNSIGNED NOT NULL,
  `name_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_menu`
--

INSERT INTO `category_menu` (`id`, `name_category`, `created_at`, `updated_at`) VALUES
(1, 'Minuman', NULL, NULL),
(2, 'Makanan', NULL, NULL),
(3, 'Carwash', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` bigint UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `terjual` int DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `photo`, `name`, `category_id`, `price`, `terjual`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'menu/TUN7WxehJCKrN5uNiIhITiaTshtsewe7wShwIMVw.jpg', 'Es Teh Manis', 1, 5000.00, 20, 'Minuman manisan dengan gula dan es batu.', 'aktif', '2026-06-23 12:20:20', '2026-07-13 11:14:41'),
(2, 'menu/2CeM4FL3GlhxG7P0bG9roNOs32yTpmhpe8xVpkqX.jpg', 'Nasi Goreng', 2, 18000.00, 13, 'Nasi goreng dengan beragam bumbu yang dipadukan menjadi makanan dengan citarasa yang unik.', 'aktif', '2026-06-23 12:38:37', '2026-07-13 11:15:07'),
(3, 'menu/C2tV5Cl597FCWhkTAEF2JsIu46zeQ7lQjGfSlxu2.jpg', 'Carwash', 3, 50000.00, 16, 'Pencucian mobil dengan hasil bersih yang maksimal.', 'aktif', '2026-06-23 12:39:55', '2026-07-13 11:15:27'),
(6, 'menu/suAyzOmRREdnqgjs0gAbTFO4WuCVFUaAPhPtebFd.jpg', 'air es', 1, 2000.00, 1, '.', 'aktif', '2026-06-26 15:12:36', '2026-07-10 07:23:20'),
(7, 'menu/50AextD7gHvIZcUUrTtcTrkONxvBE4VTSwS8Je9F.jpg', 'cuci premium', 3, 70000.00, 8, '-', 'aktif', '2026-06-26 15:13:46', '2026-07-13 09:31:35'),
(8, 'menu/qO6fCS4fcvPTtkeEn9VdpaQmGJdPQVJuucNcgcJB.jpg', 'nasgor spesial banget', 2, 25000.00, 9, '--', 'aktif', '2026-06-26 15:14:16', '2026-07-13 09:52:57'),
(9, 'menu/jMebL2detSEdBCZYq6l6i8sO9JWDmu7xqCp4kk8R.jpg', 'es teh tarik', 1, 7000.00, 0, '==', 'aktif', '2026-06-26 15:14:52', '2026-06-26 15:14:52'),
(10, 'menu/tSlADrxALT3XXidK4NA0YnFnJyyQoe5T2vOPSI6l.jpg', 'es teh tarik', 1, 7000.00, 0, '==', 'aktif', '2026-06-26 15:15:15', '2026-06-26 15:15:15'),
(11, 'menu/nhkph3RlkYe1knalt0c5hfZFU4RoNqCyEpUxeFh3.jpg', 'Es Gula Batu', 1, 8000.00, 0, 'air es manis', 'aktif', '2026-07-13 09:41:31', '2026-07-13 09:41:31');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_13_174501_menus', 1),
(5, '2026_05_13_175158_orders', 1),
(6, '2026_06_03_053342_category_menu', 1),
(7, '2026_06_11_142755_order_items', 2),
(8, '2026_06_23_195600_remove_menu_fields_from_order_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` bigint UNSIGNED NOT NULL,
  `no_order` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_customer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_table` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` decimal(8,2) DEFAULT NULL,
  `tax` decimal(8,2) DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `no_order`, `name_customer`, `no_table`, `total`, `tax`, `payment_method`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(22, 'ORD-1783673366', 'jumatan', '05', 120000.00, NULL, 'cash', NULL, NULL, '2026-07-10 08:49:26', '2026-07-10 08:49:26'),
(23, 'ORD-1783676060', 'Guest', '04', 100000.00, NULL, 'cash', NULL, NULL, '2026-07-10 09:34:20', '2026-07-10 09:34:20'),
(24, 'ORD-1783935095', 'soso', '01', 120000.00, NULL, 'qris', NULL, NULL, '2026-07-13 09:31:35', '2026-07-13 09:31:35'),
(25, 'ORD-1783935360', 'Guest', '04', 46000.00, NULL, 'cash', NULL, NULL, '2026-07-13 09:36:00', '2026-07-13 09:36:00'),
(26, 'ORD-1783936081', 'Guest', '04', 100000.00, NULL, 'card', NULL, NULL, '2026-07-13 09:48:01', '2026-07-13 09:48:01'),
(27, 'ORD-1783936377', 'Guest', '04', 50000.00, NULL, 'cash', NULL, NULL, '2026-07-13 09:52:57', '2026-07-13 09:52:57'),
(28, 'ORD-1783936577', 'soso blm wisuda', '03', 50000.00, NULL, 'qris', NULL, NULL, '2026-07-13 09:56:17', '2026-07-13 09:56:17'),
(29, 'ORD-1783936664', 'Guest', '04', 50000.00, NULL, 'cash', NULL, NULL, '2026-07-13 09:57:44', '2026-07-13 09:57:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `menu_id` bigint UNSIGNED NOT NULL,
  `category_menu_id` bigint UNSIGNED NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `price` bigint NOT NULL DEFAULT '0',
  `subtotal` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `category_menu_id`, `qty`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(33, 22, 3, 3, 1, 50000, 50000, '2026-07-10 08:49:26', '2026-07-10 08:49:26'),
(34, 22, 7, 3, 1, 70000, 70000, '2026-07-10 08:49:26', '2026-07-10 08:49:26'),
(35, 23, 8, 2, 4, 25000, 100000, '2026-07-10 09:34:20', '2026-07-10 09:34:20'),
(36, 24, 3, 3, 1, 50000, 50000, '2026-07-13 09:31:35', '2026-07-13 09:31:35'),
(37, 24, 7, 3, 1, 70000, 70000, '2026-07-13 09:31:35', '2026-07-13 09:31:35'),
(38, 25, 1, 1, 2, 5000, 10000, '2026-07-13 09:36:00', '2026-07-13 09:36:00'),
(39, 25, 2, 2, 2, 18000, 36000, '2026-07-13 09:36:00', '2026-07-13 09:36:00'),
(40, 26, 3, 3, 2, 50000, 100000, '2026-07-13 09:48:01', '2026-07-13 09:48:01'),
(41, 27, 8, 2, 2, 25000, 50000, '2026-07-13 09:52:57', '2026-07-13 09:52:57'),
(42, 28, 3, 3, 1, 50000, 50000, '2026-07-13 09:56:17', '2026-07-13 09:56:17'),
(43, 29, 3, 3, 1, 50000, 50000, '2026-07-13 09:57:44', '2026-07-13 09:57:44');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Owner', 'owner@example.com', NULL, '$2y$12$dq.NCOy.aLlCobFBHzZeoOrH589JIzam4WWIeD/ZF.QBIXkzo49Ui', 'owner', NULL, '2026-06-23 09:37:48', '2026-06-23 09:37:48'),
(2, 'Kasir', 'kasir@example.com', NULL, '$2y$12$hfj2dMGApqGBcX3J58MvHOyYlIJmffKd0j7wLONKZaK9zqQA70ngq', 'kasir', NULL, '2026-06-23 09:37:48', '2026-06-23 09:37:48'),
(5, 'ridvan', 'ridvan@gmail.com', NULL, '$2y$12$KvHBgFZpfFr/KQaFmvIr.uukyUd.5tlWz388yscblKoMq8npe9/6i', 'owner', NULL, '2026-07-16 13:20:58', '2026-07-16 13:20:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `category_menu`
--
ALTER TABLE `category_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_menu_id_foreign` (`menu_id`),
  ADD KEY `order_items_category_menu_id_foreign` (`category_menu_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category_menu`
--
ALTER TABLE `category_menu`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_category_menu_id_foreign` FOREIGN KEY (`category_menu_id`) REFERENCES `category_menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
