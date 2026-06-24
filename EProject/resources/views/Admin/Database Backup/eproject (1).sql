-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 02, 2025 at 02:46 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `address_books`
--

DROP TABLE IF EXISTS `address_books`;
CREATE TABLE IF NOT EXISTS `address_books` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `workphone` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cellphone` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateofbirth` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pakistan',
  `remarks` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `address_books_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `address_books`
--

INSERT INTO `address_books` (`id`, `user_id`, `name`, `address`, `email`, `workphone`, `cellphone`, `dateofbirth`, `category`, `city`, `country`, `remarks`, `is_default`, `created_at`, `updated_at`) VALUES
(13, 9, 'Afsheen', 'hhjkkjklklk', 'afsheenahmedd@gmail.com', '03456782190', '02334567890', '2025-06-23', 'Business', 'Choose..', 'Pakistan', 'ffggfgf', 0, '2025-06-26 05:55:02', '2025-06-26 05:55:02'),
(12, 9, 'zahra', 'Sindh', 'hajraayub53@gmail.com', '545456446', '5454455645', '2025-06-06', 'Business', 'Karachi, Pakistan', 'Pakistan', 'ddfdffd', 0, '2025-06-25 14:44:23', '2025-06-25 14:44:23'),
(16, 27, 'Gul Ahmed', 'ddddd', 'ahmed@gmail.com', '4554454545', '08766', '2025-06-15', 'Personal', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:18:02', '2025-06-26 21:18:02'),
(15, 26, 'mahnoor', 'ddddd', 'mahnoor@gmail.com', '8766777777', '08766676767', '2025-06-18', 'Business', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:14:32', '2025-06-26 21:14:32'),
(14, 25, 'Afsheen', 'ddddd', 'afsheenahmedd@gmail.com', '03456782190', '08766676767', '2025-06-18', 'Business', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:10:48', '2025-06-26 21:10:48'),
(17, 28, 'Abdul Rehman', 'ddddd', 'ar@gmai.com', '4554454545', '08766', '2025-06-14', 'Personal', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:24:29', '2025-06-26 21:24:29'),
(18, 29, 'Ayesha', 'hhjkkjklklk', 'ayesha@gmail.com', '8766777777', '02334567890', '2025-06-14', 'Personal', 'Choose..', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:27:28', '2025-06-26 21:27:28'),
(19, 30, 'Areej', 'ddddd', 'areej@gmail.com', '555558899', '087666565', '2025-06-14', 'Personal', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:33:04', '2025-06-26 21:33:04'),
(20, 31, 'Muhammad Irtaza', 'hhjkkjklklk', 'irtaza@gmail.com', '02334567890', '02334567890', '2025-06-17', 'Business', 'Choose..', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:36:02', '2025-06-26 21:36:02'),
(21, 32, 'Sehar', 'hhjkkjklklk', 'sehar@gmail.com', '02334567890', '02334567890', '2025-06-17', 'Business', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 21:38:37', '2025-06-26 21:38:37'),
(23, 34, 'Zulqarnain', 'ddddd', 'zulqarnain@gmail.com', '03456782190', '08766', '2025-06-17', 'Business', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-06-26 22:12:18', '2025-06-26 22:12:18'),
(28, 39, 'af Ahmed', 'hhjkkjklklk', 'ffff@gmail.com', '03002420475', '02334567890', '2025-07-25', 'Business', 'Karachi', 'Pakistan', 'ffggfgf', 1, '2025-07-01 01:06:41', '2025-07-01 01:06:41'),
(29, 41, 'af Ahmed', 'hhjkkjklklk', 'ffff@gmail.com', '03456782190', '02334567890', '2025-07-18', 'Business', 'Karachi', 'Pakistan', 'ffggfgf', 0, '2025-07-01 09:51:46', '2025-07-01 09:51:46');

-- --------------------------------------------------------

--
-- Table structure for table `addtocarts`
--

DROP TABLE IF EXISTS `addtocarts`;
CREATE TABLE IF NOT EXISTS `addtocarts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ProductId` bigint UNSIGNED NOT NULL,
  `UserId` bigint UNSIGNED NOT NULL,
  `Quantity` int NOT NULL DEFAULT '1',
  `TotalPrice` decimal(10,2) NOT NULL,
  `checkout_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addtocarts_productid_foreign` (`ProductId`),
  KEY `addtocarts_userid_foreign` (`UserId`),
  KEY `fk_add_to_carts_checkout` (`checkout_id`)
) ENGINE=InnoDB AUTO_INCREMENT=172 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addtocarts`
--

INSERT INTO `addtocarts` (`id`, `ProductId`, `UserId`, `Quantity`, `TotalPrice`, `checkout_id`, `created_at`, `updated_at`) VALUES
(155, 26, 9, 6, 14100.00, NULL, '2025-06-30 10:03:39', '2025-06-30 21:23:45'),
(154, 19, 9, 8, 25600.00, NULL, '2025-06-30 10:02:54', '2025-06-30 10:05:34'),
(68, 27, 7, 1, 3200.00, NULL, '2025-06-25 14:35:33', '2025-06-25 14:35:33'),
(67, 26, 7, 1, 2350.00, NULL, '2025-06-25 14:35:28', '2025-06-25 14:35:28'),
(153, 25, 9, 3, 10200.00, NULL, '2025-06-30 09:56:25', '2025-06-30 10:20:53'),
(156, 33, 9, 15, 48000.00, NULL, '2025-06-30 10:28:17', '2025-06-30 15:55:08'),
(163, 41, 9, 5, 4400.00, NULL, '2025-06-30 15:46:00', '2025-07-01 00:50:10'),
(162, 27, 9, 1, 3200.00, NULL, '2025-06-30 15:40:34', '2025-06-30 15:40:34'),
(159, 44, 9, 1, 323.00, NULL, '2025-06-30 11:40:46', '2025-06-30 11:40:46'),
(158, 32, 9, 12, 23400.00, NULL, '2025-06-30 11:22:06', '2025-06-30 15:39:44'),
(157, 34, 9, 3, 10800.00, NULL, '2025-06-30 10:28:24', '2025-06-30 21:23:29'),
(164, 18, 9, 4, 5400.00, NULL, '2025-06-30 15:50:57', '2025-06-30 21:22:25'),
(165, 17, 9, 1, 890.00, NULL, '2025-06-30 15:54:50', '2025-06-30 15:54:50');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel_cache_e54d2eb8789ba1a1612bc57cec2dd6d5:timer', 'i:1751348254;', 1751348254),
('laravel_cache_e54d2eb8789ba1a1612bc57cec2dd6d5', 'i:1;', 1751348254),
('laravel_cache_ca3512f4dfa95a03169c5a670a4c91a19b3077b4:timer', 'i:1751308097;', 1751308097),
('laravel_cache_ca3512f4dfa95a03169c5a670a4c91a19b3077b4', 'i:3;', 1751308097),
('laravel_cache_df4db9d7d96a04398123fd58260643cc:timer', 'i:1751374792;', 1751374792),
('laravel_cache_df4db9d7d96a04398123fd58260643cc', 'i:1;', 1751374792),
('laravel_cache_ddb85267fc592f61c0a556343c15f022:timer', 'i:1751383474;', 1751383474),
('laravel_cache_ddb85267fc592f61c0a556343c15f022', 'i:1;', 1751383474),
('laravel_cache_afsheenahmed@gmail.com|127.0.0.1:timer', 'i:1751383474;', 1751383474),
('laravel_cache_afsheenahmed@gmail.com|127.0.0.1', 'i:1;', 1751383474);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `CategoryName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `CategoryName`, `created_at`, `updated_at`) VALUES
(1, 'Cosmetics', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 'Jewellery', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 'Shoes', '2025-06-20 05:58:14', '2025-06-20 05:58:14');

-- --------------------------------------------------------

--
-- Table structure for table `checkouts`
--

DROP TABLE IF EXISTS `checkouts`;
CREATE TABLE IF NOT EXISTS `checkouts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `address_id` bigint UNSIGNED NOT NULL,
  `cart_id` bigint UNSIGNED NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` varchar(100) DEFAULT 'Pending',
  `status` varchar(100) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `address_id` (`address_id`),
  KEY `cart_id` (`cart_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Message` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `Name`, `Email`, `Phone`, `Subject`, `Message`, `created_at`, `updated_at`) VALUES
(1, 'Afsheen', 'afsheenahmedd@gmail.com', '08766', 'hhhj', 'gfgffggfgfgf', '2025-06-16 06:01:50', '2025-06-16 06:01:50');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(13, '0001_01_01_000000_create_users_table', 1),
(14, '0001_01_01_000001_create_cache_table', 1),
(15, '0001_01_01_000002_create_jobs_table', 1),
(16, '2025_06_04_080113_add_two_factor_columns_to_users_table', 1),
(17, '2025_06_04_080248_create_personal_access_tokens_table', 1),
(18, '2025_06_05_072802_create_contacts_table', 1),
(19, '2025_06_05_072929_create_categories_table', 1),
(20, '2025_06_05_073012_create_vendors_table', 1),
(21, '2025_06_05_073252_create_products_table', 1),
(22, '2025_06_05_074237_create_addtocarts_table', 1),
(23, '2025_06_05_074526_create_checkouts_table', 1),
(24, '2025_06_15_054247_create_product_notifications_table', 1),
(25, '2025_06_21_061109_create_addtocarts_table', 2),
(26, '2025_06_23_061732_create_wishlists_table', 3),
(27, '2025_06_23_152353_create_checkout_items_table', 4),
(28, '2025_06_23_153536_create_checkouts_table', 4),
(29, '2025_06_24_071711_create_customer_columns', 5),
(30, '2025_06_24_071712_create_subscriptions_table', 5),
(31, '2025_06_24_071713_create_subscription_items_table', 5),
(32, '2025_06_24_182108_create_address_books_table', 6),
(33, '2025_06_24_182228_create_checkouts_table', 6),
(34, '2025_06_25_113216_create_address_books_table', 7),
(35, '2025_06_25_180934_create_orders_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `address_id` bigint UNSIGNED NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_address_id_foreign` (`address_id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `address_id`, `subtotal`, `shipping`, `total`, `payment_method`, `payment_status`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(8, 'ORD-685DFE91A4868', 26, 15, 82190.00, 4109.50, 86299.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:14:41', '2025-06-26 21:20:13'),
(7, 'ORD-685DFDB328D49', 25, 14, 32090.00, 1604.50, 33694.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:10:59', '2025-06-26 21:19:54'),
(3, 'ORD-685C51B380669', 9, 12, 8750.00, 437.50, 9187.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-25 14:44:51', '2025-06-26 12:37:09'),
(6, 'ORD-685D5CE50F498', 9, 12, 6030.00, 301.50, 6331.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 09:44:53', '2025-06-26 11:11:21'),
(9, 'ORD-685DFF644971B', 27, 16, 128120.00, 6406.00, 134526.00, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:18:12', '2025-06-26 21:20:28'),
(10, 'ORD-685E00E76DB7C', 28, 17, 25600.00, 1280.00, 26880.00, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:24:39', '2025-06-26 21:28:14'),
(11, 'ORD-685E01A560B5C', 29, 18, 58090.00, 2904.50, 60994.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:27:49', '2025-06-26 21:28:46'),
(12, 'ORD-685E02EB07D55', 30, 19, 53750.00, 2687.50, 56437.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:33:15', '2025-06-26 21:39:42'),
(13, 'ORD-685E03A07790B', 31, 20, 25720.00, 1286.00, 27006.00, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:36:16', '2025-06-26 21:39:13'),
(14, 'ORD-685E0436E83B7', 32, 21, 139500.00, 6975.00, 146475.00, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 21:38:46', '2025-06-26 21:39:27'),
(15, 'ORD-685E0B6431D9E', 33, 22, 163000.00, 8150.00, 171150.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-26 22:09:24', '2025-06-26 22:09:24'),
(16, 'ORD-685E0C20E78A4', 34, 23, 11850.00, 592.50, 12442.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 22:12:32', '2025-06-26 22:15:36'),
(17, 'ORD-685E0CC21F8AE', 35, 24, 5130.00, 256.50, 5386.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-06-26 22:15:14', '2025-06-26 22:15:49'),
(18, 'ORD-685E0E88013A6', 36, 25, 6400.00, 320.00, 6720.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-26 22:22:48', '2025-06-26 22:22:48'),
(19, 'ORD-685E70DEBE678', 38, 26, 1950.00, 97.50, 2047.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 05:22:22', '2025-06-27 05:22:22'),
(20, 'ORD-685E795613492', 38, 26, 5150.00, 257.50, 5407.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 05:58:30', '2025-06-27 05:58:30'),
(21, 'ORD-685E7B6111779', 38, 26, 7050.00, 352.50, 7402.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 06:07:13', '2025-06-27 06:07:13'),
(22, 'ORD-685E81DC40CE0', 38, 27, 1950.00, 97.50, 2047.50, 'card_payment', 'paid', 'pending', NULL, '2025-06-27 06:34:52', '2025-06-27 06:34:52'),
(23, 'ORD-685ECDB86F8B6', 38, 27, 3200.00, 160.00, 3360.00, 'card_payment', 'paid', 'pending', NULL, '2025-06-27 11:58:32', '2025-06-27 11:58:32'),
(24, 'ORD-685ED351D783B', 38, 27, 3600.00, 180.00, 3780.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 12:22:25', '2025-06-27 12:22:25'),
(25, 'ORD-685ED3A667198', 38, 27, 3200.00, 160.00, 3360.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 12:23:50', '2025-06-27 12:23:50'),
(26, 'ORD-685ED3EF88EFC', 38, 27, 3200.00, 160.00, 3360.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 12:25:03', '2025-06-27 12:25:03'),
(27, 'ORD-685ED52903D60', 38, 27, 3400.00, 170.00, 3570.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 12:30:17', '2025-06-27 12:30:17'),
(28, 'ORD-685ED77927FDE', 38, 27, 1950.00, 97.50, 2047.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 12:40:09', '2025-06-27 12:40:09'),
(29, 'ORD-685EDA3D20328', 38, 26, 1950.00, 97.50, 2047.50, 'card_payment', 'paid', 'pending', NULL, '2025-06-27 12:51:57', '2025-06-27 12:52:00'),
(30, 'ORD-685EDB10EB250', 38, 26, 3200.00, 160.00, 3360.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-27 12:55:28', '2025-06-27 12:55:28'),
(31, 'ORD-685EDB50EAD61', 38, 26, 1950.00, 97.50, 2047.50, 'card_payment', 'paid', 'pending', NULL, '2025-06-27 12:56:32', '2025-06-27 12:56:34'),
(32, 'ORD-685EE536B1441', 38, 26, 1350.00, 67.50, 1417.50, 'card_payment', 'paid', 'pending', NULL, '2025-06-27 13:38:46', '2025-06-27 13:38:48'),
(33, 'ORD-685EE7490C6CC', 38, 26, 3200.00, 160.00, 3360.00, 'card_payment', 'paid', 'pending', NULL, '2025-06-27 13:47:37', '2025-06-27 13:47:38'),
(34, 'ORD-685FFB4418D39', 9, 12, 6350.00, 317.50, 6667.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-28 09:25:08', '2025-06-28 09:25:08'),
(35, 'ORD-685FFBA88A5C8', 9, 13, 1950.00, 97.50, 2047.50, 'card_payment', 'paid', 'pending', NULL, '2025-06-28 09:26:48', '2025-06-28 09:26:55'),
(36, 'ORD-686004130BE8C', 9, 12, 3200.00, 160.00, 3360.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-28 10:02:43', '2025-06-28 10:02:43'),
(37, 'ORD-686006416F45C', 9, 13, 1950.00, 97.50, 2047.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-28 10:12:01', '2025-06-28 10:12:01'),
(38, 'ORD-68600A90ED168', 9, 13, 3200.00, 160.00, 3360.00, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-06-28 10:30:24', '2025-06-28 10:30:24'),
(39, 'ORD-68602700C7CEB', 9, 13, 23250.00, 1162.50, 24412.50, 'card_payment', 'paid', 'pending', NULL, '2025-06-28 12:31:44', '2025-06-28 12:31:46'),
(40, 'ORD-68637B0CC37F3', 39, 28, 25050.00, 1252.50, 26302.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-07-01 01:07:08', '2025-07-01 01:07:08'),
(41, 'ORD-6863BE50E3B44', 39, 28, 17850.00, 892.50, 18742.50, 'cash_on_delivery', 'pending', 'completed', NULL, '2025-07-01 05:54:08', '2025-07-01 09:37:19'),
(42, 'ORD-6863F60DB4B7F', 41, 29, 1950.00, 97.50, 2047.50, 'cash_on_delivery', 'pending', 'pending', NULL, '2025-07-01 09:51:57', '2025-07-01 09:51:57');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `total`, `created_at`, `updated_at`) VALUES
(22, 8, 37, 'Gold Hoops', 990.00, 5, 4950.00, '2025-06-26 21:14:41', '2025-06-26 21:14:41'),
(21, 7, 37, 'Gold Hoops', 990.00, 3, 2970.00, '2025-06-26 21:10:59', '2025-06-26 21:10:59'),
(20, 7, 41, 'Rose Gold Ring', 880.00, 4, 3520.00, '2025-06-26 21:10:59', '2025-06-26 21:10:59'),
(19, 7, 19, 'Essence Blushon', 3200.00, 4, 12800.00, '2025-06-26 21:10:59', '2025-06-26 21:10:59'),
(18, 7, 27, 'Inglot Mascara', 3200.00, 1, 3200.00, '2025-06-26 21:10:59', '2025-06-26 21:10:59'),
(17, 7, 33, 'FaceStudio Highlighter', 3200.00, 3, 9600.00, '2025-06-26 21:10:59', '2025-06-26 21:10:59'),
(7, 3, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-25 14:44:51', '2025-06-25 14:44:51'),
(8, 3, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-25 14:44:51', '2025-06-25 14:44:51'),
(9, 3, 34, 'BeautifyByAmna Highlighter', 3600.00, 1, 3600.00, '2025-06-25 14:44:51', '2025-06-25 14:44:51'),
(23, 8, 41, 'Rose Gold Ring', 880.00, 8, 7040.00, '2025-06-26 21:14:41', '2025-06-26 21:14:41'),
(14, 6, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-26 09:44:53', '2025-06-26 09:44:53'),
(15, 6, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-26 09:44:53', '2025-06-26 09:44:53'),
(16, 6, 41, 'Rose Gold Ring', 880.00, 1, 880.00, '2025-06-26 09:44:53', '2025-06-26 09:44:53'),
(24, 8, 38, 'Pearl Earrings', 1800.00, 7, 12600.00, '2025-06-26 21:14:41', '2025-06-26 21:14:41'),
(25, 8, 19, 'Essence Blushon', 3200.00, 6, 19200.00, '2025-06-26 21:14:41', '2025-06-26 21:14:41'),
(26, 8, 27, 'Inglot Mascara', 3200.00, 12, 38400.00, '2025-06-26 21:14:41', '2025-06-26 21:14:41'),
(27, 9, 40, 'Emerald Bracelet', 2450.00, 11, 26950.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(28, 9, 42, 'Silver Ring', 450.00, 7, 3150.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(29, 9, 41, 'Rose Gold Ring', 880.00, 16, 14080.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(30, 9, 19, 'Essence Blushon', 3200.00, 12, 38400.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(31, 9, 27, 'Inglot Mascara', 3200.00, 7, 22400.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(32, 9, 39, 'Gold Bracelet', 1750.00, 7, 12250.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(33, 9, 37, 'Gold Hoops', 990.00, 11, 10890.00, '2025-06-26 21:18:12', '2025-06-26 21:18:12'),
(34, 10, 36, 'Silver Pendant', 1200.00, 12, 14400.00, '2025-06-26 21:24:39', '2025-06-26 21:24:39'),
(35, 10, 35, 'Oasis Pendant', 560.00, 20, 11200.00, '2025-06-26 21:24:39', '2025-06-26 21:24:39'),
(36, 11, 43, 'Gold ring', 670.00, 7, 4690.00, '2025-06-26 21:27:49', '2025-06-26 21:27:49'),
(37, 11, 42, 'Silver Ring', 450.00, 6, 2700.00, '2025-06-26 21:27:49', '2025-06-26 21:27:49'),
(38, 11, 13, 'Loreal Foundation', 2300.00, 5, 11500.00, '2025-06-26 21:27:49', '2025-06-26 21:27:49'),
(39, 11, 25, 'Christian Blushon', 3400.00, 4, 13600.00, '2025-06-26 21:27:49', '2025-06-26 21:27:49'),
(40, 11, 27, 'Inglot Mascara', 3200.00, 8, 25600.00, '2025-06-26 21:27:49', '2025-06-26 21:27:49'),
(41, 12, 18, 'Inglot Eyeliner', 1350.00, 9, 12150.00, '2025-06-26 21:33:15', '2025-06-26 21:33:15'),
(42, 12, 19, 'Essence Blushon', 3200.00, 13, 41600.00, '2025-06-26 21:33:15', '2025-06-26 21:33:15'),
(43, 13, 43, 'Gold ring', 670.00, 1, 670.00, '2025-06-26 21:36:16', '2025-06-26 21:36:16'),
(44, 13, 36, 'Silver Pendant', 1200.00, 7, 8400.00, '2025-06-26 21:36:16', '2025-06-26 21:36:16'),
(45, 13, 39, 'Gold Bracelet', 1750.00, 7, 12250.00, '2025-06-26 21:36:16', '2025-06-26 21:36:16'),
(46, 13, 41, 'Rose Gold Ring', 880.00, 5, 4400.00, '2025-06-26 21:36:16', '2025-06-26 21:36:16'),
(47, 14, 33, 'FaceStudio Highlighter', 3200.00, 30, 96000.00, '2025-06-26 21:38:46', '2025-06-26 21:38:46'),
(48, 14, 18, 'Inglot Eyeliner', 1350.00, 20, 27000.00, '2025-06-26 21:38:46', '2025-06-26 21:38:46'),
(49, 14, 29, 'SheBeauty Liquid LipColour', 1500.00, 11, 16500.00, '2025-06-26 21:38:46', '2025-06-26 21:38:46'),
(50, 15, 27, 'Inglot Mascara', 3200.00, 5, 16000.00, '2025-06-26 22:09:24', '2025-06-26 22:09:24'),
(51, 15, 25, 'Christian Blushon', 3400.00, 15, 51000.00, '2025-06-26 22:09:24', '2025-06-26 22:09:24'),
(52, 15, 19, 'Essence Blushon', 3200.00, 30, 96000.00, '2025-06-26 22:09:24', '2025-06-26 22:09:24'),
(53, 16, 13, 'Loreal Foundation', 2300.00, 1, 2300.00, '2025-06-26 22:12:32', '2025-06-26 22:12:32'),
(54, 16, 26, 'Essence Mascara', 2350.00, 1, 2350.00, '2025-06-26 22:12:32', '2025-06-26 22:12:32'),
(55, 16, 34, 'BeautifyByAmna Highlighter', 3600.00, 2, 7200.00, '2025-06-26 22:12:32', '2025-06-26 22:12:32'),
(56, 17, 40, 'Emerald Bracelet', 2450.00, 1, 2450.00, '2025-06-26 22:15:14', '2025-06-26 22:15:14'),
(57, 17, 38, 'Pearl Earrings', 1800.00, 1, 1800.00, '2025-06-26 22:15:14', '2025-06-26 22:15:14'),
(58, 17, 41, 'Rose Gold Ring', 880.00, 1, 880.00, '2025-06-26 22:15:14', '2025-06-26 22:15:14'),
(59, 18, 27, 'Inglot Mascara', 3200.00, 1, 3200.00, '2025-06-26 22:22:48', '2025-06-26 22:22:48'),
(60, 18, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-26 22:22:48', '2025-06-26 22:22:48'),
(61, 19, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-27 05:22:22', '2025-06-27 05:22:22'),
(62, 20, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-27 05:58:30', '2025-06-27 05:58:30'),
(63, 20, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-27 05:58:30', '2025-06-27 05:58:30'),
(64, 21, 26, 'Essence Mascara', 2350.00, 1, 2350.00, '2025-06-27 06:07:13', '2025-06-27 06:07:13'),
(65, 21, 29, 'SheBeauty Liquid LipColour', 1500.00, 1, 1500.00, '2025-06-27 06:07:13', '2025-06-27 06:07:13'),
(66, 21, 27, 'Inglot Mascara', 3200.00, 1, 3200.00, '2025-06-27 06:07:13', '2025-06-27 06:07:13'),
(67, 22, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-27 06:34:52', '2025-06-27 06:34:52'),
(68, 23, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-27 11:58:32', '2025-06-27 11:58:32'),
(69, 24, 34, 'BeautifyByAmna Highlighter', 3600.00, 1, 3600.00, '2025-06-27 12:22:25', '2025-06-27 12:22:25'),
(70, 25, 27, 'Inglot Mascara', 3200.00, 1, 3200.00, '2025-06-27 12:23:50', '2025-06-27 12:23:50'),
(71, 26, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-27 12:25:03', '2025-06-27 12:25:03'),
(72, 27, 25, 'Christian Blushon', 3400.00, 1, 3400.00, '2025-06-27 12:30:17', '2025-06-27 12:30:17'),
(73, 28, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-27 12:40:09', '2025-06-27 12:40:09'),
(74, 29, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-27 12:51:57', '2025-06-27 12:51:57'),
(75, 30, 27, 'Inglot Mascara', 3200.00, 1, 3200.00, '2025-06-27 12:55:28', '2025-06-27 12:55:28'),
(76, 31, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-27 12:56:32', '2025-06-27 12:56:32'),
(77, 32, 18, 'Inglot Eyeliner', 1350.00, 1, 1350.00, '2025-06-27 13:38:46', '2025-06-27 13:38:46'),
(78, 33, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-27 13:47:37', '2025-06-27 13:47:37'),
(79, 34, 38, 'Pearl Earrings', 1800.00, 1, 1800.00, '2025-06-28 09:25:08', '2025-06-28 09:25:08'),
(80, 34, 19, 'Essence Blushon', 3200.00, 1, 3200.00, '2025-06-28 09:25:08', '2025-06-28 09:25:08'),
(81, 34, 18, 'Inglot Eyeliner', 1350.00, 1, 1350.00, '2025-06-28 09:25:08', '2025-06-28 09:25:08'),
(82, 35, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-28 09:26:48', '2025-06-28 09:26:48'),
(83, 36, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-06-28 10:02:43', '2025-06-28 10:02:43'),
(84, 37, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-06-28 10:12:01', '2025-06-28 10:12:01'),
(85, 38, 19, 'Essence Blushon', 3200.00, 1, 3200.00, '2025-06-28 10:30:24', '2025-06-28 10:30:24'),
(86, 39, 33, 'FaceStudio Highlighter', 3200.00, 3, 9600.00, '2025-06-28 12:31:44', '2025-06-28 12:31:44'),
(87, 39, 32, 'Maybelline Liquid LipColour', 1950.00, 7, 13650.00, '2025-06-28 12:31:44', '2025-06-28 12:31:44'),
(88, 40, 33, 'FaceStudio Highlighter', 3200.00, 1, 3200.00, '2025-07-01 01:07:08', '2025-07-01 01:07:08'),
(89, 40, 32, 'Maybelline Liquid LipColour', 1950.00, 10, 19500.00, '2025-07-01 01:07:08', '2025-07-01 01:07:08'),
(90, 40, 26, 'Essence Mascara', 2350.00, 1, 2350.00, '2025-07-01 01:07:08', '2025-07-01 01:07:08'),
(91, 41, 36, 'Silver Pendant', 1200.00, 1, 1200.00, '2025-07-01 05:54:08', '2025-07-01 05:54:08'),
(92, 41, 13, 'Loreal Foundation', 2300.00, 5, 11500.00, '2025-07-01 05:54:08', '2025-07-01 05:54:08'),
(93, 41, 27, 'Inglot Mascara', 3200.00, 1, 3200.00, '2025-07-01 05:54:08', '2025-07-01 05:54:08'),
(94, 41, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-07-01 05:54:08', '2025-07-01 05:54:08'),
(95, 42, 32, 'Maybelline Liquid LipColour', 1950.00, 1, 1950.00, '2025-07-01 09:51:57', '2025-07-01 09:51:57');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ProductName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ProductDescription` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ProductPrice` decimal(10,2) NOT NULL,
  `ProductStock` int NOT NULL,
  `ProductImage` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ProductCategory` int NOT NULL,
  `ProductVendor` int NOT NULL,
  `ProductStatus` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_productcategory_foreign` (`ProductCategory`),
  KEY `products_productvendor_foreign` (`ProductVendor`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `ProductName`, `ProductDescription`, `ProductPrice`, `ProductStock`, `ProductImage`, `ProductCategory`, `ProductVendor`, `ProductStatus`, `created_at`, `updated_at`) VALUES
(17, 'Bob Eyeliner', 'A smudge-proof, intense eyeliner that glides on smoothly for bold, defined eyes all day', 890.00, 43, 'products/CfllNzltQAW3RPTL8ibLbU2TxZuYOJXWUpL9s7vT.png', 1, 4, 'Available', '2025-06-17 05:05:27', '2025-06-30 15:54:50'),
(13, 'Loreal Foundation', 'Smooth, buildable coverage with a natural, skin-like finish.', 2300.00, 30, 'products/BQUpmZ9Bg2sgRWltgKEtWgB8GdNA62arwXg266Pj.jpg', 1, 4, 'Available', '2025-06-16 10:54:16', '2025-07-01 02:02:20'),
(36, 'Silver Pendant', 'Pearl pendant  on gleaming silver chains—luxury meets organic allure', 1200.00, 33, 'products/AsKFebRLI3cXUdZL7y9NziemK3dFn0XBgKypXoLd.webp', 2, 5, 'Available', '2025-06-19 03:52:20', '2025-07-01 02:05:23'),
(25, 'Christian Blushon', 'Just a pop of color to wake your cheeks and your mood', 3400.00, 61, 'products/ZQAtQVJ3eDQo4NespcvkjC5GUf3UDOmJ1vb0fQRK.jpg', 1, 4, 'Available', '2025-06-19 02:52:49', '2025-06-30 10:20:53'),
(16, 'Golden Rose Foundation', 'A lightweight, long-lasting foundation that effortlessly blends for a flawless, natural finish', 2750.00, 0, 'products/rHPm84Achwr1eaktUeJpCx3QU6717ZTVimmvLuQk.jpg', 1, 4, 'Outofstock', '2025-06-17 05:03:33', '2025-06-21 02:57:38'),
(18, 'Inglot Eyeliner', 'Glide on precision and bold definition for eyes that captivate all day.', 1350.00, 34, 'products/llMmlxCic6Zri3rLOCI41n908d6mjNSgZVj6Xtxf.jpg', 1, 4, 'Available', '2025-06-17 05:10:41', '2025-06-30 21:22:24'),
(19, 'Essence Blushon', 'Blendable blush that effortlessly glides onto the skin, providing a long-lasting, dewy finish', 3200.00, 17, 'products/0T8pRnwhf3mwX6S9WYwjrFzdxLdCqVeSEaSQTjEG.jpg', 1, 4, 'Available', '2025-06-17 05:28:58', '2025-06-30 10:05:34'),
(35, 'Oasis Pendant', 'Vivid gemstone pendant suspended to catch light and spotlight.', 560.00, 18, 'products/qK4DBeqAj2BeGerRoQ1y5kLpDZZPQ9DYtK0QTgLG.jpg', 2, 5, 'Available', '2025-06-19 03:50:50', '2025-06-26 21:23:26'),
(26, 'Essence Mascara', 'Perfect for any lash type—lengthens, separates, and stays flake-free.', 2350.00, 30, 'products/klFaKCvZxCX3CvqunUEA5XUkLEtXiU9q2GO99Hoj.jpg', 1, 4, 'Available', '2025-06-19 02:55:14', '2025-07-01 01:04:55'),
(27, 'Inglot Mascara', 'Launches each lash into dramatic, sky-high volume with zero clumps.', 3200.00, 49, 'products/XpGslMnw1SnlzeT26qZklrtwaS8CS9V1P0X9XOYR.jpg', 1, 4, 'Available', '2025-06-19 02:56:31', '2025-06-30 15:40:34'),
(29, 'SheBeauty Liquid LipColour', 'A universally flattering nude lip shade designed for every undertone', 1500.00, 22, 'products/F17rjnYd2RxeuSQXl5ABwghTfA0GtAhneoDy9kND.png', 1, 4, 'Available', '2025-06-19 03:17:53', '2025-06-27 06:03:43'),
(32, 'Maybelline Liquid LipColour', 'Sparkling candy-pink shade with top‑note shimmer—your dopamine‑boost in a single pout', 1950.00, 68, 'products/3z06K2cSH8KMmyjeTF6Bu1nFDCfsNthvkvPsMJLp.jpg', 1, 4, 'Available', '2025-06-19 03:34:38', '2025-07-01 09:51:10'),
(33, 'FaceStudio Highlighter', 'Imparts a delicate, sun-kissed flush for a dewy, healthy glow', 3200.00, 50, 'products/CCBSnyR2SYYCcruHAHP2F1La57cn64JQcgLgGhSl.jpg', 1, 4, 'Available', '2025-06-19 03:37:21', '2025-07-01 04:51:42'),
(34, 'BeautifyByAmna Highlighter', 'Silky, blendable warmth that melts into skin for a lit-from-within radiance', 3600.00, 20, 'products/4kAf6v9kBEaxK2MFCPqrtbJSMRtrhMRTaBA4c2IJ.webp', 1, 4, 'Available', '2025-06-19 03:39:38', '2025-06-30 21:23:29'),
(37, 'Gold Hoops', 'Ultra‑sleek gold hoops—subtle statement for 24/7 elegance', 990.00, 42, 'products/U5MlXgeusLWkBlUpQtfTINPsypUta81OohvxV1Pn.jpg', 2, 5, 'Available', '2025-06-19 03:54:53', '2025-06-26 21:16:31'),
(38, 'Pearl Earrings', 'Tiny gemstone or pearl studs turned luxe—the ’90s revived with a twist', 1800.00, 20, 'products/bkKO6Gjc3bOTkeIuqEogGwfVkCVNCZedayY4GRa2.jpg', 2, 5, 'Available', '2025-06-19 03:57:12', '2025-06-26 22:14:19'),
(39, 'Gold Bracelet', 'Bold sculptural cuff—architectural drama that anchors your entire look.', 1750.00, 62, 'products/Kq0aWxwFLZcIHSudXLti5Xr7fdKUeqqWzEP9Bwqe.jpg', 2, 5, 'Available', '2025-06-19 04:00:09', '2025-06-26 21:34:40'),
(40, 'Emerald Bracelet', 'Refined pearl bracelets—classic grace with a modern, mixed-metal twist', 2450.00, 9, 'products/JTW7Aihc1CEA6Z7l2q4kaqbc2yJmI5QKbL57xH9U.jpg', 2, 5, 'Available', '2025-06-19 04:01:38', '2025-06-26 22:14:23'),
(41, 'Rose Gold Ring', 'Bold signet rings with engraved initials or motifs for the modern wearer.', 880.00, 10, 'products/RP34MyWVMvEPMUPNY6WgDuF76ggUtB2yN6TZrrQj.webp', 2, 5, 'Available', '2025-06-19 04:04:54', '2025-07-01 00:50:10'),
(42, 'Silver Ring', 'Flowing, nature-inspired curves in brushed metal—an imperfect piece of wearable art', 470.00, 50, 'products/HIfpT8B39KrEB5D9n7vWa7LrzmMUlrH3zdSdxCW2.webp', 2, 5, 'Available', '2025-06-19 04:06:15', '2025-06-29 11:31:33'),
(43, 'Gold Ring', 'Perfect to level up your beauty with unique design and elegance', 680.00, 4, 'products/TReU68bkhAsEJjgszYvsJpQpZO3FGj3jtjEZT6Pa.jpg', 2, 5, 'Available', '2025-06-19 04:13:46', '2025-06-30 03:22:44');

-- --------------------------------------------------------

--
-- Table structure for table `product_notifications`
--

DROP TABLE IF EXISTS `product_notifications`;
CREATE TABLE IF NOT EXISTS `product_notifications` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('c9aeAlZTbCLB0HPVQTEq5sgH8AEhamSwM7Z2xvG6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWVExOTBlYlJNRFpSVkRZVGhtcUhkdjVjeVluVHBQRlBuRGxQaTl5OSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWN0bGF5b3V0Ijt9fQ==', 1751385015),
('rjMGlif0yD8e62shgsRuKrDqXZR72MFsU3A8Xdmi', 43, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoibVNQTXZ3TDhnVUNpUGFtMGx2YlhEUkUyeTRIUU9MZHhIYmtseTlVOSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9lbWFpbC92ZXJpZnkiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0MztzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMiRPR3QxdkxNb0VOV2hkQnBFQmNKeW0uek1obDhoYnVvOVVwWUoyL25WV2tURDZaNHJGZy5rMiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fX0=', 1751386199);

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
CREATE TABLE IF NOT EXISTS `subscriptions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stripe_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stripe_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stripe_price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscriptions_stripe_id_unique` (`stripe_id`),
  KEY `subscriptions_user_id_stripe_status_index` (`user_id`,`stripe_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscription_items`
--

DROP TABLE IF EXISTS `subscription_items`;
CREATE TABLE IF NOT EXISTS `subscription_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscription_id` bigint UNSIGNED NOT NULL,
  `stripe_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stripe_product` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stripe_price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscription_items_stripe_id_unique` (`stripe_id`),
  KEY `subscription_items_subscription_id_stripe_price_index` (`subscription_id`,`stripe_price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stripe_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pm_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pm_last_four` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_stripe_id_index` (`stripe_id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `role`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`, `stripe_id`, `pm_type`, `pm_last_four`, `trial_ends_at`) VALUES
(41, 'af Ahmed', 'ffff2@gmail.com', NULL, '$2y$12$WfssKcmULb2/XYP3ULi/6ern36qVhc3YAgUx1f1pMNs6nWupmWUL.', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-07-01 08:43:43', '2025-07-01 08:43:43', NULL, NULL, NULL, NULL),
(4, 'Afsheen', 'afsheenahmed441@gmail.com', '2025-06-20 13:07:08', '$2y$12$qaYlxcgxcnoxdIwVOoXV4.bmOJEYi27SAdoo1ElD4yJI/quX0JnVm', NULL, NULL, NULL, 'admin', NULL, NULL, NULL, '2025-06-16 02:09:07', '2025-06-16 02:09:07', NULL, NULL, NULL, NULL),
(9, 'Afsheen', 'afsheenahmedd@gmail.com', '2025-06-25 14:42:44', '$2y$12$y.IrI3zeiziimjAAkBvgLeR1/xJSduwivoLF6rVhn04vQ97SFlBxK', NULL, NULL, NULL, 'user', 'sA8phV2Oz7UFKf2Ma56b2ZfdXL9jOYjlPFxqgrXWhk0b4WsA30VpV6BOOORm', NULL, NULL, '2025-06-25 14:40:04', '2025-06-26 21:00:03', NULL, NULL, NULL, NULL),
(8, 'hassan', 'hassan@aptechgdn.net', NULL, '$2y$12$Rx4Hmcvl8pxQiF.dJ.ASf.ot0z4447i2A6qDk94mrQ0KlRnqeEUoy', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-23 07:30:54', '2025-06-23 07:30:54', NULL, NULL, NULL, NULL),
(29, 'Ayesha', 'ayesha@gmail.com', NULL, '$2y$12$L8xSw4g1c3NWdN2fuZAzFOc7m06wuaNpwRuqBPuQ7usemTdKDD/zq', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:25:33', '2025-06-26 21:25:33', NULL, NULL, NULL, NULL),
(28, 'Abdul Rehman', 'ar@gmai.com', NULL, '$2y$12$9rWhMHnd.o1mMvHBDhhGYOBaAgRyDDpcFAcUtGmlIxhnZL1t92vLO', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:22:44', '2025-06-26 21:22:44', NULL, NULL, NULL, NULL),
(27, 'GulAhmed', 'ahmed@gmail.com', NULL, '$2y$12$305USAg/TLUp60O6D7Xp9eFywaP.aYua8qF6C56/64fPIs4nr6eAy', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:15:29', '2025-06-26 21:15:29', NULL, NULL, NULL, NULL),
(40, 'af Ahmed', 'ffff@gmail.com', NULL, '$2y$12$T6nesyIJB6NWJVBX2Ue4oeE56r0VsH2niOYny12r93apYNDvArADO', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-30 15:33:16', '2025-06-30 15:33:16', NULL, NULL, NULL, NULL),
(25, 'Zahra', 'zahra123@gmail.com', NULL, '$2y$12$/WmtwFTaQTxf81XnzuoEWuNzwUNGJY15xB649i1RIvKwIweZFuAj6', NULL, NULL, NULL, 'user', 'jYRMaGUcB4uwmNiWTvId1xgXeOzuoXUhOuYXuB9V52ot3Butmp2PrbExsUru', NULL, NULL, '2025-06-26 20:38:13', '2025-06-26 20:38:13', NULL, NULL, NULL, NULL),
(26, 'mahnoor', 'mahnoor@gmail.com', NULL, '$2y$12$YEdNjiFJSqmgzYVUswc7fuuiY2Fj6VtDoyd2KTPS6ioZXq/f6WDoi', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:11:49', '2025-06-26 21:11:49', NULL, NULL, NULL, NULL),
(31, 'M.Irtaza', 'irtaza@gmail.com', NULL, '$2y$12$iYwavQ112XgHhRWPhV8a4ONfDiOmMNEWjnj0vVaHeRnjL7hXWtiZm', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:34:15', '2025-06-26 21:34:15', NULL, NULL, NULL, NULL),
(30, 'Areej', 'areej@gmail.com', NULL, '$2y$12$e6V7di7RRZXnn.Ha5xOUWeoQZ5Rq.Ic2PKuPqVl9sczJbfnOJSJoS', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:31:45', '2025-06-26 21:31:45', NULL, NULL, NULL, NULL),
(32, 'Sehar', 'sehar@gmail.com', NULL, '$2y$12$l6WUJOE1F6c62irmqSdfO.rKLvEojQdnRbx52M/bvPbdcDBfFbFOi', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 21:37:00', '2025-06-26 21:37:00', NULL, NULL, NULL, NULL),
(33, 'Sana', 'sana@gmail.com', NULL, '$2y$12$yRj1bGd14NbvpVAs5BAoLujZ3YOigOTXOfBY85Lf3kROwabuOX1X.', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 22:07:53', '2025-06-26 22:07:53', NULL, NULL, NULL, NULL),
(34, 'Zulqarnain', 'zulqarnain@gmail.com', NULL, '$2y$12$KnbsORKhFGkC2vQSVid1BOoroTwGvHKQSnp41A5gfwTA6MxlW1dG.', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 22:11:04', '2025-06-26 22:11:04', NULL, NULL, NULL, NULL),
(35, 'hassan', 'hassan@gmail.com', NULL, '$2y$12$e795tk/kxSX34UIjRJxg4OVG8BDHtmjV5vAkETX/rUXrYXIfv5tAu', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 22:14:00', '2025-06-26 22:14:00', NULL, NULL, NULL, NULL),
(36, 'Saad', 'saad@gmail.com', NULL, '$2y$12$KcHXorHYfSozX.Nf7rn8UeTE3oF.fB9BMSoiNiVN5ryXyZ/iluRQK', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-06-26 22:21:30', '2025-06-26 22:21:30', NULL, NULL, NULL, NULL),
(39, 'hajra', 'hajraayub53@gmail.com', '2025-06-30 13:28:14', '$2y$12$vg64bb9jjYb4EmruMBRdW.4Q/sKDR9Aq1FHiaRmwg66xBe19Ro15G', NULL, NULL, NULL, 'admin', '6YM1cJ4ktLDFcoCPD7yTmmAtOlxvGAxHfYvxlbK4tgCDvYMftvzCjuRvQNW1', NULL, NULL, '2025-06-30 13:25:12', '2025-07-01 10:22:05', NULL, NULL, NULL, NULL),
(42, 'Afsheen', 'afsheenahmed@gmail.com', NULL, '$2y$12$1MGiYArqszNyFw8Z8x9iKuKi9AZIEqaAWM8XPBgZmRgYCFLSMoXfi', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-07-01 10:23:55', '2025-07-01 10:23:55', NULL, NULL, NULL, NULL),
(43, 'Afsheen', 'eeshafsheen@gmail.com', NULL, '$2y$12$OGt1vLMoENWhdBpEBcJym.zMhl8hbuo9UpYJ2/nVWkTD6Z4rFg.k2', NULL, NULL, NULL, 'user', NULL, NULL, NULL, '2025-07-01 10:31:08', '2025-07-01 10:31:08', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
CREATE TABLE IF NOT EXISTS `vendors` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `VendorName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorEmail` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorPhone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorAddress` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorCity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorCountry` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorPassword` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `VendorProfilePicture` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `VendorStatus` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendors_vendoremail_unique` (`VendorEmail`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `VendorName`, `VendorEmail`, `VendorPhone`, `VendorAddress`, `VendorCity`, `VendorCountry`, `VendorPassword`, `VendorProfilePicture`, `VendorStatus`, `created_at`, `updated_at`) VALUES
(4, 'Siraj', 'sirajahsan@gmail.com', '923352836405', 'ffdsfffd', 'Karachi', 'Pakistan', '1234567890', 'img/vendors/profile.png', 'Approved', '2025-06-16 10:32:07', '2025-06-16 10:42:23'),
(5, 'Abdul Naffay', 'abdulnaffay@gmail.com', '923183782563', 'fgghgggjhg', 'Karachi', 'Pakistan', '1234567890', 'img/vendors/profile.png', 'Approved', '2025-06-16 10:32:47', '2025-06-16 10:42:25');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE IF NOT EXISTS `wishlists` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `wishlists_product_id_foreign` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(8, 9, 33, '2025-06-26 06:40:05', '2025-06-26 06:40:05'),
(15, 9, 34, '2025-06-28 11:37:09', '2025-06-28 11:37:09'),
(26, 9, 29, '2025-06-30 11:21:38', '2025-06-30 11:21:38'),
(12, 38, 34, '2025-06-28 08:43:19', '2025-06-28 08:43:19'),
(14, 9, 32, '2025-06-28 11:15:46', '2025-06-28 11:15:46'),
(13, 38, 33, '2025-06-28 08:46:18', '2025-06-28 08:46:18'),
(16, 9, 27, '2025-06-28 11:38:13', '2025-06-28 11:38:13'),
(17, 9, 19, '2025-06-28 11:38:58', '2025-06-28 11:38:58'),
(30, 9, 18, '2025-06-30 11:39:11', '2025-06-30 11:39:11'),
(29, 9, 16, '2025-06-30 11:37:02', '2025-06-30 11:37:02'),
(20, 9, 25, '2025-06-28 11:45:09', '2025-06-28 11:45:09'),
(25, 9, 17, '2025-06-30 11:21:20', '2025-06-30 11:21:20'),
(22, 9, 26, '2025-06-30 10:03:44', '2025-06-30 10:03:44'),
(28, 9, 13, '2025-06-30 11:36:28', '2025-06-30 11:36:28'),
(31, 9, 44, '2025-06-30 11:40:55', '2025-06-30 11:40:55'),
(32, 9, 42, '2025-06-30 15:46:57', '2025-06-30 15:46:57'),
(33, 9, 41, '2025-06-30 21:28:02', '2025-06-30 21:28:02'),
(40, 39, 36, '2025-07-01 02:05:27', '2025-07-01 02:05:27'),
(35, 39, 32, '2025-07-01 01:14:41', '2025-07-01 01:14:41'),
(36, 39, 33, '2025-07-01 01:15:46', '2025-07-01 01:15:46'),
(38, 39, 34, '2025-07-01 01:17:39', '2025-07-01 01:17:39'),
(41, 39, 19, '2025-07-01 05:53:30', '2025-07-01 05:53:30');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
