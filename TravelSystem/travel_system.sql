-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 15, 2026 at 01:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `travel_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED NOT NULL,
  `travel_date` date NOT NULL,
  `persons` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `refund_amount` int(11) DEFAULT NULL,
  `refund_status` varchar(255) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `package_id`, `travel_date`, `persons`, `total_price`, `status`, `created_at`, `updated_at`, `refund_amount`, `refund_status`) VALUES
(8, 1, 4, '2026-04-18', 2, 25198, 'Confirmed', '2026-04-14 10:45:17', '2026-04-14 10:45:23', NULL, 'Pending'),
(9, 1, 7, '2026-04-19', 2, 39898, 'Confirmed', '2026-04-14 10:49:51', '2026-04-14 10:50:08', NULL, 'Pending'),
(10, 1, 9, '2026-04-17', 1, 14699, 'Confirmed', '2026-04-14 10:54:19', '2026-04-14 10:54:29', NULL, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-dharm@gmail.com|127.0.0.1', 'i:1;', 1776180554),
('laravel-cache-dharm@gmail.com|127.0.0.1:timer', 'i:1776180554;', 1776180554);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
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
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_12_051906_create_packages_table', 2),
(5, '2026_04_12_072501_create_bookings_table', 3),
(6, '2026_04_12_103734_add_phone_address_to_users_table', 4),
(7, '2026_04_12_170952_add_is_admin_to_users_table', 5),
(8, '2026_04_12_180347_add_images_to_packages_table', 6),
(9, '2026_04_12_234824_add_refund_fields_to_bookings', 7);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `itinerary` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `title`, `location`, `price`, `duration`, `description`, `image1`, `image2`, `created_at`, `updated_at`, `images`, `itinerary`) VALUES
(4, 'Goa Beach Escape', 'Goa', 11999, 5, 'Enjoy vibrant beaches, nightlife, and water sports in Goa.', 'uploads/1776179941_Goa1.jpg', 'uploads/1776179941_Goa2.avif', '2026-04-14 09:49:01', '2026-04-14 09:49:01', NULL, 'Day 1: Arrival + Beach relaxation\r\nDay 2: Water sports + Baga Beach\r\nDay 3: Fort Aguada + Night market\r\nDay 4: Shopping + Departure'),
(6, 'Manali Snow Adventure', 'Manali', 14999, 6, 'Experience snow-covered mountains and exciting adventure activities. Enjoy scenic valleys and peaceful surroundings. Ideal for nature lovers.', 'uploads/1776182126_360_F_171191968_h1yWvnUTa0MM6iIBnGdAHZeUAJEh9dBh.jpg', 'uploads/1776182126_The-Best-Adventure-Experiences-in-Manali1-hero.jpg', '2026-04-14 15:44:31', '2026-04-14 10:25:26', NULL, 'Day 1: Arrival in Manali\r\nDay 2: Solang Valley\r\nDay 3: Rohtang Pass\r\nDay 4: Local Sightseeing\r\nDay 5: Mall Road\r\nDay 6: Departure'),
(7, 'Kashmir Paradise Tour', 'Kashmir', 18999, 6, 'Explore the beauty of Srinagar, Gulmarg, and Pahalgam. Enjoy houseboats and scenic landscapes. A perfect romantic and peaceful getaway.', 'uploads/1776182139_pexels-tauseefkhaliq-12750077.jpg', 'uploads/1776182139_view-of-dal-lake-from.jpg', '2026-04-14 15:44:31', '2026-04-14 10:25:39', NULL, 'Day 1: Srinagar + Houseboat\r\nDay 2: Gulmarg\r\nDay 3: Pahalgam\r\nDay 4: Dal Lake\r\nDay 5: Sightseeing\r\nDay 6: Departure'),
(8, 'Kerala Backwaters Trip', 'Kerala', 15999, 5, 'Relax in Kerala’s lush greenery and backwaters. Enjoy houseboat stays and calm nature. A peaceful and refreshing holiday experience.', 'uploads/1776182154_360_F_269157196_7hFVQrCwq1mhCIHBGVYX1xfOOqIHTGvQ.jpg', 'uploads/1776182154_GettyImages-522478216-5ab12c4e3de4230036949cee.jpg', '2026-04-14 15:44:31', '2026-04-14 10:25:54', NULL, 'Day 1: Kochi Arrival\r\nDay 2: Munnar Hills\r\nDay 3: Alleppey Houseboat\r\nDay 4: Backwaters\r\nDay 5: Departure'),
(9, 'Rajasthan Royal Tour', 'Rajasthan', 13999, 4, 'Experience royal palaces, forts, and desert culture. Explore Jaipur and Udaipur with rich heritage. Perfect cultural getaway.', 'uploads/1776182165_2-mehrangarh-fort-jodhpur-rajasthan-city-hero.jpg', 'uploads/1776182165_full-picture-of-hawa-mahal-of-rajasthan-photo.jpg', '2026-04-14 15:44:31', '2026-04-14 10:26:05', NULL, 'Day 1: Jaipur Arrival\r\nDay 2: Amber Fort + Hawa Mahal\r\nDay 3: Udaipur Lakes\r\nDay 4: Departure'),
(10, 'Ooty Hill Station Trip', 'Ooty', 10999, 3, 'Enjoy cool climate, tea gardens, and scenic hills. Relax in peaceful surroundings. Ideal short getaway.', 'uploads/1776182178_27628eb26e7e3509341a71695358d31b.jpg', 'uploads/1776182178_1585825644_ooty.jpg.webp', '2026-04-14 15:44:31', '2026-04-14 10:26:18', NULL, 'Day 1: Ooty Lake + Garden\r\nDay 2: Tea Factory + Peak\r\nDay 3: Departure'),
(11, 'Dubai Luxury Experience', 'Dubai', 49999, 5, 'Explore luxury lifestyle, desert safari, and modern attractions. Visit Burj Khalifa and enjoy shopping. Perfect international trip.', 'uploads/1776182105_dubai_lester_ali.avif', 'uploads/1776182105_dubai-5-nights-6-days-tour-package-776.jpg', '2026-04-14 15:44:31', '2026-04-14 10:25:05', NULL, 'Day 1: Arrival + Marina\r\nDay 2: Burj Khalifa\r\nDay 3: Desert Safari\r\nDay 4: Shopping\r\nDay 5: Departure'),
(12, 'Gujarat Cultural Tour', 'Gujarat', 11999, 4, 'Explore Gujarat’s heritage, temples, and wildlife. Visit Statue of Unity and Somnath. A mix of culture and adventure.', 'uploads/1776182078_360_F_491728082_VPB1hqrdsldaknSDcLgo8Mcxqa7arjMo.jpg', 'uploads/1776182078_shree-khodaldham-temple-kagvad-rajkot-temples-akaet3gvdj.avif', '2026-04-14 15:44:31', '2026-04-14 10:24:38', NULL, 'Day 1: Ahmedabad\r\nDay 2: Statue of Unity\r\nDay 3: Somnath\r\nDay 4: Departure');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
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
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('DpdSdKOdugVLzd4bbXDON5ymQd8c5VDlfhScgOoN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUmR4d2VwOG1wbVk5YTJMc2JEdG96enZrcWxuWG40UEJKamhRS1o2SiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9fQ==', 1776183890),
('ppqmR6ForhhmxPEIfgRHL06tg6hegc6HdZsh3Fto', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRjJwZU9MWkhuQldNeDk1YmJqNUhROXNFN2hwVlI4c3RCTTJPcFJLaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi1sb2dpbiI7czo1OiJyb3V0ZSI7czoxMToiYWRtaW4ubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1776183885);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `address`, `is_admin`) VALUES
(1, 'Ravi', 'ravi@gmail.com', NULL, '$2y$12$0dGlYVDW.hefI13BdX5Lv.5srH4.RmrxTHl7BpYlvmjmKo7YF3uTm', NULL, '2026-04-11 21:53:04', '2026-04-12 05:27:05', '09265150356', 'Vallabh VidyaNagar', 0),
(2, 'Kiran', 'kiran@gmail.com', NULL, '$2y$12$bdgqzCc2tNQ0UT6RZgq4eei9puSHZ0pTY8J8f3i8J0qMfleyVv0fa', NULL, '2026-04-12 11:30:49', '2026-04-12 11:30:49', NULL, NULL, 0),
(3, 'Dharmraj', 'dharm@gmail.com', NULL, '$2y$12$lAk7UpJpc800XvdwoNLr9OaHQNEAJLFmVnr.KHv/2Umy3QMOeWEAm', NULL, '2026-04-14 09:58:50', '2026-04-14 10:04:03', '123456789', 'Vallabh Vidyanagar', 0),
(5, 'Admin', 'admin@gmail.com', NULL, '$2y$12$qL/nOxxkfrjCaCYPn1ZYKumTo3PgUym2F5E2zWnhf3MsnWHbx58LG', NULL, '2026-04-14 10:39:38', '2026-04-14 10:39:38', NULL, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_package_id_foreign` (`package_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
