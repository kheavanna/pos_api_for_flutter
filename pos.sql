-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2025 at 02:13 AM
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
-- Database: `pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `code`, `name`, `active`, `created_at`, `updated_at`) VALUES
(1, 'នំ', 'នំ', 1, '2025-08-03 03:22:35', '2025-08-03 03:22:35'),
(3, 'សាច់', 'សាច់', 1, '2025-08-10 01:11:25', '2025-08-10 01:11:25'),
(4, 'ឆ្អឹង', 'ឆ្អឹង', 1, '2025-08-10 01:11:55', '2025-08-10 01:11:55'),
(5, 'បន្លែ', 'បន្លែ', 1, '2025-08-10 01:14:29', '2025-08-10 01:14:29'),
(6, 'ភេសជ្ជៈ', 'ភេសជ្ជៈ', 1, '2025-08-10 01:14:45', '2025-08-10 01:14:45'),
(7, 'ម្ហូប', 'ម្ហូប', 1, '2025-08-10 06:12:25', '2025-08-10 06:12:25'),
(8, 'beer', 'beer', 1, '2025-08-10 17:02:37', '2025-08-10 17:02:37');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `email`, `phone`, `address`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Srey', 'Leak', 'srey.leak@example.com', '098765432', 'Siem Reap, Cambodia', 1, '2025-08-03 03:24:45', '2025-08-03 03:24:45'),
(3, 'ឃា', 'វណ្ណា', 'Adminvanna@email.com', '0859846353', 'ភ្នំពេញ', 1, '2025-08-10 01:10:29', '2025-08-10 01:10:29'),
(4, 'Dara', 'Change', 'darachange@gmail.com', '0859846353', 'Phnom Penh, Cambodia', 1, '2025-08-10 07:56:20', '2025-08-10 07:56:20');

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
(10, '2014_10_12_000000_create_users_table', 1),
(11, '2014_10_12_100000_create_password_resets_table', 1),
(12, '2019_08_19_000000_create_failed_jobs_table', 1),
(13, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(14, '2025_07_30_123922_create_unit_table', 1),
(15, '2025_08_03_100417_create_customers_table', 1),
(16, '2025_8_2_050742_create_product_images_table', 2),
(17, '2025_8_2_085038_create_categories_table', 2),
(18, '2025_08_09_create_product_images_table', 3),
(19, '2025_08_10_090904_create_sales_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(200) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `desc` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `category_id`, `desc`, `price`, `qty`, `unit_id`, `active`, `created_at`, `updated_at`) VALUES
(39, 'Coca', 'products/4uub0lCvqsorYP8V15VZ4vcGdjq1XmK3JFPGgU4N.jpg', 6, 'testing', 0.50, 28, 2, 1, '2025-08-10 05:17:58', '2025-08-10 16:53:28'),
(40, 'Coca', 'products/1Kpd33KQclqejkEU9ekdYSi6BgPpI6YwuCHAHnIF.jpg', 6, 'testing', 0.50, 26, 2, 1, '2025-08-10 05:23:27', '2025-08-10 06:33:45'),
(41, 'Coca', 'products/GfkS21D1Ae8e77KlHECnrQyX00eDHGjelcnz7HXk.jpg', 6, 'testing', 0.50, 27, 5, 1, '2025-08-10 05:23:48', '2025-08-10 16:53:21'),
(42, 'សាច់គោអាំង', 'products/R86t8AWK29wUR2Z2mQnQWuwpbMKHi8GGAv8HTNIp.jpg', 3, 'testing', 15.00, 200, 4, 1, '2025-08-10 05:25:05', '2025-08-10 07:58:07'),
(43, 'សាច់គោអាំងតូច', 'products/gGLelqOr5uva5qKwNGd5SjtpbRtvtcy4UhkQeTWR.jpg', 4, 'testing', 15.00, 97, 4, 1, '2025-08-10 05:25:41', '2025-08-10 06:33:45'),
(44, 'សាច់គោអាំងធំ', 'products/tsHnSKaRFR7XPJlNlmh2aTJgSzmJlAUR7297qUva.jpg', 4, 'testing', 15.00, 94, 3, 1, '2025-08-10 05:26:14', '2025-08-10 07:35:50'),
(45, 'បាយឆា', 'products/E8qrJfV2RgxRQY3lu8QJjCYNezHKvj3dENJX8puy.jpg', 3, 'testing', 2.50, 99, 4, 1, '2025-08-10 06:10:36', '2025-08-10 07:35:50'),
(46, 'មីឆា', 'products/oXv7FC0j1LQUOkMy1xH1sgplYGaTH5huMpU6LObm.jpg', 5, 'testing', 2.50, 99, 4, 1, '2025-08-10 06:11:12', '2025-08-10 07:55:02'),
(47, 'ខ្យងអាំង', 'products/nmHSrILi5NlsjSkZ9M3eKv5ZkKoM3pebeyVulaTx.jpg', 7, 'testing', 2.50, 98, 4, 1, '2025-08-10 06:13:08', '2025-08-10 07:55:02'),
(48, 'សាច់អាំងចង្កាក់', 'products/zJctIgLAzOuKyYqgz90bJHAQxZV8BPOKB7the8kg.jpg', 3, 'testing', 5.00, 96, 4, 1, '2025-08-10 06:14:18', '2025-08-10 07:55:02'),
(49, 'សាច់អាំងចង្កាក់តូច', 'products/KSXMJqkLUBj72m1pBIlSLSUOXNrBFnI8KGPOljJz.jpg', 4, 'testing', 5.00, 99, 4, 1, '2025-08-10 07:40:02', '2025-08-10 07:55:02'),
(50, 'ក្តាម', 'products/X3O2WCpcAYTr5jsrwn1gC7OcyQ1IENNEYXWSSaS5.jpg', 3, 'ឆ្ងាញ់', 0.72, 11, 4, 1, '2025-08-10 07:42:04', '2025-08-10 07:55:02'),
(51, 'ទឺកសុទ្ធ', 'products/sgKBzkOxMP4MTuiTB57dbiHUQrOq0cxEPC0KKsEG.jpg', 6, 'testing', 0.72, 11, 1, 1, '2025-08-10 07:47:00', '2025-08-10 07:55:02'),
(52, 'Campodia', 'products/8TpqaI8yzICLccib5JADxvWop1JfSVTT2tIO2Ejj.png', 8, 'test', 1.50, 100, 2, 1, '2025-08-10 17:04:02', '2025-08-10 17:04:02'),
(53, 'ហនុមាន Light', 'products/mkvUAEfgh5MsEY3AHng4guoXCwoIV1FS9OqtGifc.png', 8, 'test', 1.50, 100, 2, 1, '2025-08-10 17:08:53', '2025-08-10 17:08:53'),
(54, 'ហនុមាន dark', 'products/6aunxJulnmwzssWeuJAEUBYxdtDILXgloI946aup.jpg', 8, 'test', 1.00, 100, 2, 1, '2025-08-10 17:10:03', '2025-08-10 17:10:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_date` datetime NOT NULL DEFAULT '2025-08-10 09:10:08',
  `quantity` int(10) UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `sale_date`, `quantity`, `total_amount`, `product_id`, `customer_id`, `created_at`, `updated_at`) VALUES
(7, '2025-08-10 12:27:37', 1, 0.50, 40, 2, '2025-08-10 05:27:37', '2025-08-10 05:27:37'),
(8, '2025-08-10 12:27:37', 1, 0.50, 41, 2, '2025-08-10 05:27:37', '2025-08-10 05:27:37'),
(9, '2025-08-10 12:27:37', 1, 15.00, 44, 2, '2025-08-10 05:27:37', '2025-08-10 05:27:37'),
(11, '2025-08-10 12:32:04', 1, 0.50, 39, 2, '2025-08-10 05:32:04', '2025-08-10 05:32:04'),
(12, '2025-08-10 12:32:04', 1, 0.50, 41, 2, '2025-08-10 05:32:04', '2025-08-10 05:32:04'),
(13, '2025-08-10 12:32:04', 2, 30.00, 42, 2, '2025-08-10 05:32:04', '2025-08-10 05:32:04'),
(14, '2025-08-10 12:32:04', 2, 30.00, 43, 2, '2025-08-10 05:32:04', '2025-08-10 05:32:04'),
(15, '2025-08-10 12:32:04', 1, 0.50, 40, 2, '2025-08-10 05:32:04', '2025-08-10 05:32:04'),
(16, '2025-08-10 12:32:04', 1, 15.00, 44, 2, '2025-08-10 05:32:04', '2025-08-10 05:32:04'),
(17, '2025-08-10 12:33:13', 1, 15.00, 44, 3, '2025-08-10 05:33:13', '2025-08-10 05:33:13'),
(18, '2025-08-10 12:51:55', 1, 0.50, 39, 3, '2025-08-10 05:51:55', '2025-08-10 05:51:55'),
(19, '2025-08-10 12:51:55', 1, 0.50, 40, 3, '2025-08-10 05:51:55', '2025-08-10 05:51:55'),
(20, '2025-08-10 12:53:02', 1, 15.00, 42, 2, '2025-08-10 05:53:02', '2025-08-10 05:53:02'),
(21, '2025-08-10 13:05:57', 1, 15.00, 43, 2, '2025-08-10 06:05:57', '2025-08-10 06:05:57'),
(22, '2025-08-10 13:05:57', 1, 15.00, 44, 2, '2025-08-10 06:05:57', '2025-08-10 06:05:57'),
(23, '2025-08-10 13:06:30', 3, 45.00, 44, 3, '2025-08-10 06:06:31', '2025-08-10 06:06:31'),
(24, '2025-08-10 13:29:00', 1, 5.00, 48, 3, '2025-08-10 06:29:00', '2025-08-10 06:29:00'),
(25, '2025-08-10 13:33:44', 1, -0.79, 40, 2, '2025-08-10 06:33:45', '2025-08-10 06:33:45'),
(26, '2025-08-10 13:33:44', 1, -0.79, 41, 2, '2025-08-10 06:33:45', '2025-08-10 06:33:45'),
(27, '2025-08-10 13:33:44', 1, 13.71, 44, 2, '2025-08-10 06:33:45', '2025-08-10 06:33:45'),
(28, '2025-08-10 13:33:44', 2, 8.71, 48, 2, '2025-08-10 06:33:45', '2025-08-10 06:33:45'),
(29, '2025-08-10 13:33:44', 1, 1.21, 47, 2, '2025-08-10 06:33:45', '2025-08-10 06:33:45'),
(31, '2025-08-10 13:33:44', 2, 28.71, 43, 2, '2025-08-10 06:33:45', '2025-08-10 06:33:45'),
(32, '2025-08-10 14:35:50', 1, 2.50, 45, 2, '2025-08-10 07:35:50', '2025-08-10 07:35:50'),
(33, '2025-08-10 14:35:50', 1, 15.00, 44, 2, '2025-08-10 07:35:50', '2025-08-10 07:35:50'),
(34, '2025-08-10 14:55:02', 1, 0.72, 51, 2, '2025-08-10 07:55:02', '2025-08-10 07:55:02'),
(35, '2025-08-10 14:55:02', 1, 0.72, 50, 2, '2025-08-10 07:55:02', '2025-08-10 07:55:02'),
(36, '2025-08-10 14:55:02', 1, 5.00, 49, 2, '2025-08-10 07:55:02', '2025-08-10 07:55:02'),
(37, '2025-08-10 14:55:02', 1, 5.00, 48, 2, '2025-08-10 07:55:02', '2025-08-10 07:55:02'),
(38, '2025-08-10 14:55:02', 1, 2.50, 47, 2, '2025-08-10 07:55:02', '2025-08-10 07:55:02'),
(39, '2025-08-10 14:55:02', 1, 2.50, 46, 2, '2025-08-10 07:55:02', '2025-08-10 07:55:02');

-- --------------------------------------------------------

--
-- Table structure for table `unit`
--

CREATE TABLE `unit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unit`
--

INSERT INTO `unit` (`id`, `name`, `note`, `active`, `created_at`, `updated_at`) VALUES
(1, 'ដប', 'ដប', 1, '2025-08-03 03:22:15', '2025-08-10 01:26:02'),
(2, 'កំប៉ុង', 'កំប៉ុង', 1, '2025-08-03 22:49:05', '2025-08-10 01:25:48'),
(3, 'ឆ្នាំង', 'ឆ្នាំង', 1, '2025-08-09 04:37:09', '2025-08-10 01:26:27'),
(4, 'ចាន', 'ចាន', 1, '2025-08-10 01:24:18', '2025-08-10 01:25:03'),
(5, 'កែវ', 'កែវ', 1, '2025-08-10 01:25:28', '2025-08-10 01:25:28'),
(6, 'កេស', 'កេស', 1, '2025-08-10 17:11:42', '2025-08-10 17:11:42');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_product_id_foreign` (`product_id`),
  ADD KEY `sales_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `unit`
--
ALTER TABLE `unit`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `unit`
--
ALTER TABLE `unit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
