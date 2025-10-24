-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 01:53 AM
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
-- Database: `toongadb`
--

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

CREATE TABLE `ads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `partner_id` bigint(20) UNSIGNED DEFAULT NULL,
  `channels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`channels`)),
  `start_at` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `time_slots` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`time_slots`)),
  `details` text DEFAULT NULL,
  `status` enum('draft','scheduled','running','completed','cancelled') NOT NULL DEFAULT 'draft',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `metrics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metrics`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ads`
--

INSERT INTO `ads` (`id`, `title`, `vendor_id`, `partner_id`, `channels`, `start_at`, `end_at`, `time_slots`, `details`, `status`, `is_active`, `metrics`, `created_at`, `updated_at`) VALUES
(1, 'Juice advertiment', NULL, NULL, '[\"radio\",\"tv\",\"facebook\",\"tiktok\"]', '2025-10-17 13:37:00', '2025-10-19 13:38:00', NULL, 'sdfsd', 'running', 1, NULL, '2025-10-17 11:19:28', '2025-10-21 17:55:48');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text' COMMENT 'text,number,select,multiselect,boolean,date,range',
  `unit` varchar(255) DEFAULT NULL,
  `is_filterable` tinyint(1) NOT NULL DEFAULT 1,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Extra configuration per attribute (min,max,step,placeholder,validation,widget hints)' CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `subcategory_id`, `name`, `slug`, `type`, `unit`, `is_filterable`, `is_required`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 7, 'Bedroom', NULL, 'room', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(2, 7, 'Living Room', NULL, 'room', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(3, 7, 'Kitchen', NULL, 'room', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(4, NULL, 'SUV', NULL, 'car_type', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(5, NULL, 'Sedan', NULL, 'car_type', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(6, 5, 'SUV', NULL, 'car_type', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(7, 5, 'Sedan', NULL, 'car_type', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(8, 4, 'Used', NULL, 'condition', NULL, 1, 0, NULL, '2025-10-19 20:59:12', '2025-10-19 20:59:12'),
(9, NULL, 'Wisky', 'wisky', 'text', NULL, 1, 0, NULL, '2025-10-20 07:16:30', '2025-10-20 07:16:30'),
(10, NULL, 'Spil', 'spil', 'select', NULL, 1, 0, NULL, '2025-10-20 07:27:32', '2025-10-20 07:27:32'),
(11, NULL, 'Color', 'color', 'select', NULL, 1, 0, NULL, '2025-10-20 15:43:24', '2025-10-20 15:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_options`
--

CREATE TABLE `attribute_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_options`
--

INSERT INTO `attribute_options` (`id`, `attribute_id`, `value`, `label`, `sort_order`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 11, 'red', 'Red', 0, NULL, '2025-10-20 15:43:24', '2025-10-20 15:43:24'),
(2, 11, 'blue', 'Blue', 0, NULL, '2025-10-20 15:43:24', '2025-10-20 15:43:24');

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
('toonga-cache-setting.miles_conversion_rate', 'O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:16;s:3:\"key\";s:21:\"miles_conversion_rate\";s:5:\"value\";s:4:\"1000\";s:4:\"type\";s:6:\"number\";s:8:\"category\";s:7:\"rewards\";s:5:\"label\";s:21:\"Miles Conversion Rate\";s:11:\"description\";s:63:\"Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2025-10-15 21:57:09\";s:10:\"updated_at\";s:19:\"2025-10-16 07:45:51\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:16;s:3:\"key\";s:21:\"miles_conversion_rate\";s:5:\"value\";s:4:\"1000\";s:4:\"type\";s:6:\"number\";s:8:\"category\";s:7:\"rewards\";s:5:\"label\";s:21:\"Miles Conversion Rate\";s:11:\"description\";s:63:\"Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2025-10-15 21:57:09\";s:10:\"updated_at\";s:19:\"2025-10-16 07:45:51\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:8:\"category\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}', 1761093888),
('toonga-cache-setting.product_level_miles_enabled', 'N;', 1761093963),
('toonga-cache-settings.public', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:25:{s:9:\"site_name\";s:18:\"Toonga Marketplace\";s:9:\"site_logo\";s:0:\"\";s:12:\"site_favicon\";s:0:\"\";s:16:\"site_description\";s:52:\"Rwanda\'s premier marketplace for everything you need\";s:13:\"contact_phone\";s:16:\"+250 788 123 456\";s:15:\"contact_address\";s:14:\"Kigali, Rwanda\";s:16:\"default_currency\";i:1;s:15:\"currency_symbol\";s:3:\"RWF\";s:17:\"currency_position\";s:6:\"before\";s:23:\"currency_decimal_places\";i:0;s:28:\"currency_thousands_separator\";s:1:\",\";s:20:\"payment_momo_enabled\";b:1;s:20:\"payment_bank_enabled\";b:1;s:19:\"payment_cod_enabled\";b:1;s:20:\"minimum_order_amount\";i:1000;s:23:\"free_shipping_threshold\";i:50000;s:21:\"default_shipping_cost\";i:3000;s:26:\"enable_vendor_registration\";b:1;s:14:\"enable_reviews\";b:1;s:15:\"enable_wishlist\";b:1;s:21:\"enable_guest_checkout\";b:1;s:12:\"facebook_url\";s:55:\"https://web.facebook.com/profile.php?id=100006243678452\";s:11:\"twitter_url\";s:55:\"https://web.facebook.com/profile.php?id=100006243678452\";s:13:\"instagram_url\";s:55:\"https://web.facebook.com/profile.php?id=100006243678452\";s:15:\"whatsapp_number\";s:13:\"+250788123456\";}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1761093864);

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `color`, `description`, `is_active`, `created_at`, `updated_at`, `sort_order`) VALUES
(1, 'Travel', 'travel', NULL, '#3B82F6', NULL, 1, '2025-10-19 20:49:54', '2025-10-20 05:39:32', 0),
(2, 'Cars', 'cars', NULL, '#F59E0B', NULL, 1, '2025-10-19 20:49:54', '2025-10-21 20:53:49', 0),
(3, 'Electronics', 'electronics', NULL, '#10B981', NULL, 1, '2025-10-19 20:49:54', '2025-10-21 20:53:50', 0),
(4, 'Beverage', 'beverage', NULL, '#EF4444', NULL, 1, '2025-10-19 20:49:54', '2025-10-19 20:49:54', 0),
(5, 'Houses', 'houses', NULL, '#8B5CF6', NULL, 1, '2025-10-19 20:49:54', '2025-10-19 20:49:54', 0),
(6, 'Night Life', 'nightlife', NULL, '#EC4899', NULL, 1, '2025-10-19 20:49:54', '2025-10-19 20:49:54', 0);

-- --------------------------------------------------------

--
-- Table structure for table `category_attributes`
--

CREATE TABLE `category_attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `input_type` enum('text','select','checkbox','radio','range') NOT NULL DEFAULT 'text',
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `is_filterable` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_attributes`
--

INSERT INTO `category_attributes` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `input_type`, `options`, `is_required`, `is_filterable`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 1, 2, 'Vine', 'vine', 'checkbox', '[{\"label\":\"Wisk\",\"value\":\"w\"},{\"label\":\"Spility\",\"value\":\"s\"},{\"label\":\"Beer\",\"value\":\"b\"}]', 0, 1, 1, '2025-10-20 19:54:50', '2025-10-20 19:54:50'),
(5, 1, 2, 'Lake', 'lake', 'text', '[]', 0, 1, 1, '2025-10-20 20:04:08', '2025-10-20 20:04:08'),
(6, 2, 4, 'Suv', 'suv', 'select', '[{\"label\":\"2000 Km\",\"value\":\"2\"},{\"label\":\"3000 Km\",\"value\":\"3\"}]', 0, 1, 1, '2025-10-20 20:28:54', '2025-10-20 20:28:54');

-- --------------------------------------------------------

--
-- Table structure for table `commission_payments`
--

CREATE TABLE `commission_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `commission_type` varchar(255) NOT NULL,
  `commission_rate` decimal(5,2) DEFAULT NULL,
  `base_amount` decimal(15,2) NOT NULL,
  `commission_amount` decimal(15,2) NOT NULL,
  `calculation_method` varchar(255) NOT NULL,
  `calculation_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`calculation_details`)),
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `transaction_count` int(11) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contract_articles`
--

CREATE TABLE `contract_articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'standard',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contract_settings`
--

CREATE TABLE `contract_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contract_settings`
--

INSERT INTO `contract_settings` (`id`, `key`, `value`, `description`, `created_at`, `updated_at`) VALUES
(1, 'contract_title', 'VENDOR PARTNERSHIP AGREEMENT', 'Title displayed at the top of the contract', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(2, 'company_name', 'TOONGA', 'Company name for contracts', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(3, 'contract_introduction', 'This Partnership Agreement (\"Agreement\") is entered into between Toonga, a travel and lifestyle platform (\"Company\"), and the Vendor listed below. The Vendor agrees to provide products and/or services through the Toonga platform in accordance with the terms and conditions set forth in this Agreement.', 'Introduction paragraph for the contract', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(4, 'vendor_obligations', 'Provide accurate and up-to-date information about products and services\nHonor all bookings and reservations made through the platform\nMaintain quality standards consistent with the vendor\'s representations\nRespond to customer inquiries and issues in a timely manner\nComply with all applicable laws, regulations, and industry standards\nProvide excellent customer service to all Toonga customers\nNotify Toonga immediately of any changes to business operations that may affect service delivery', 'List of vendor obligations (one per line)', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(5, 'platform_responsibilities', 'Provide a reliable and secure booking platform\nProcess customer payments securely and efficiently\nProvide marketing support to promote vendor services\nOffer customer support for platform-related inquiries\nMaintain platform security and data protection\nProvide regular reporting on bookings and performance metrics', 'List of platform responsibilities (one per line)', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(6, 'payment_terms', 'Commission payments will be made monthly via bank transfer or other agreed-upon method. The Vendor is responsible for providing accurate banking information and maintaining current contact details. Toonga reserves the right to withhold payments in case of disputed transactions, chargebacks, or suspected fraudulent activity until such matters are resolved.', 'Payment terms and conditions', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(7, 'termination_clause', 'Either party may terminate this Agreement with thirty (30) days written notice. Toonga may terminate immediately in case of breach of agreement terms, fraudulent activity, consistent poor customer service, or violation of applicable laws or regulations. Upon termination, all outstanding commissions will be paid according to the regular payment schedule.', 'Contract termination terms', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(8, 'contact_email', 'contracts@toonga.com', 'Contact email for contract questions', '2025-10-15 11:40:50', '2025-10-15 11:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(3) NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `exchange_rate` decimal(10,4) NOT NULL DEFAULT 1.0000,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `code`, `symbol`, `name`, `exchange_rate`, `is_default`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'RWF', 'RWF', 'Rwandan Franc', 1.0000, 1, 1, '2025-10-15 11:40:55', '2025-10-15 11:40:55'),
(2, 'USD', '$', 'US Dollar', 0.0007, 0, 0, '2025-10-15 11:40:55', '2025-10-15 11:40:55'),
(3, 'EUR', '€', 'Euro', 0.0007, 0, 0, '2025-10-15 11:40:55', '2025-10-15 11:40:55');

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
(4, '2025_10_11_190239_create_categories_table', 1),
(5, '2025_10_11_190246_create_vendors_table', 1),
(6, '2025_10_11_190252_create_partners_table', 1),
(7, '2025_10_11_190259_create_products_table', 1),
(8, '2025_10_11_190303_create_orders_table', 1),
(9, '2025_10_11_190311_create_user_miles_table', 1),
(10, '2025_10_11_190504_create_order_items_table', 1),
(11, '2025_10_11_190514_create_miles_transactions_table', 1),
(12, '2025_10_11_190520_create_partner_offers_table', 1),
(13, '2025_10_11_195022_create_currencies_table', 1),
(14, '2025_10_11_200830_create_settings_table', 1),
(15, '2025_10_12_104013_create_vendor_categories_table', 1),
(16, '2025_10_12_105441_create_vendor_contracts_table', 1),
(17, '2025_10_12_202422_create_contract_settings_table', 1),
(18, '2025_10_12_212717_create_terms_settings_table', 1),
(19, '2025_10_12_215131_add_submitted_for_review_at_to_vendor_contracts_table', 1),
(20, '2025_10_12_222725_add_under_review_status_to_vendor_contracts_table', 1),
(21, '2025_10_12_233235_create_contract_articles_table', 1),
(22, '2025_10_13_075932_add_role_to_users_table', 1),
(23, '2025_10_13_115019_update_products_table_for_admin_management', 1),
(24, '2025_10_13_115603_create_product_images_table', 1),
(25, '2025_10_13_120000_change_role_to_string_on_users', 1),
(26, '2025_10_13_150000_add_is_external_to_product_images_table', 1),
(27, '2025_10_13_180834_add_is_external_to_product_images_table', 1),
(28, '2025_10_15_000001_add_rewards_fields_to_products_table', 1),
(29, '2025_10_15_000002_add_default_rewards_settings', 1),
(30, '2025_10_15_081323_update_products_table_separate_approval_and_status', 1),
(31, '2025_10_15_085231_fix_missing_contract_signed_at', 1),
(32, '2025_10_15_213251_create_payments_table', 2),
(33, '2025_10_15_213301_create_payment_transactions_table', 2),
(34, '2025_10_15_213315_create_commission_payments_table', 2),
(35, '2025_10_16_075243_update_miles_transactions_for_batch_tracking', 3),
(36, '2025_10_17_000000_create_ads_table', 4),
(37, '2025_10_17_000001_create_social_media_table', 5),
(38, '2025_10_19_000000_add_parent_id_to_categories_table', 6),
(39, '2025_10_20_000001_create_attributes_table', 7),
(40, '2025_10_20_000002_create_attribute_options_table', 7),
(41, '2025_10_20_000003_create_product_attribute_values_table', 7),
(42, '2025_10_20_000004_recreate_categories_table', 8),
(43, '2025_10_20_000006_drop_parent_fk_and_column', 9),
(44, '2025_10_20_000007_drop_categories_table_and_fks', 10),
(45, '2025_10_20_000008_create_top_level_categories_table', 11),
(46, '2025_10_20_000009_create_subcategories_table', 12),
(47, '2025_10_20_000010_add_subcategory_id_to_attributes_table', 13),
(48, '2025_10_20_000005_drop_parent_id_from_categories_table', 14),
(49, '2025_10_20_000020_add_sort_order_to_categories', 15),
(50, '2025_10_20_000010_add_subcategory_id_to_products_table', 16),
(51, '2025_10_20_000011_create_category_attributes_table', 17),
(52, '2025_10_20_000012_add_category_attributes_to_products_table', 18),
(53, '2025_10_21_000013_create_product_attribute_values_table', 19),
(54, '2025_10_21_000002_create_reels_table', 20),
(55, '2025_10_21_000003_create_reel_likes_table', 21),
(56, '2025_10_21_000004_create_reel_comments_table', 22),
(57, '2025_10_21_000005_create_reel_saves_table', 23),
(58, '2025_10_21_000014_add_reels_extra_columns', 24),
(59, '2025_10_21_000015_make_reels_vendor_nullable', 25),
(60, '2025_10_21_000016_expand_reels_video_type_enum', 26),
(61, '2025_10_21_000001_create_product_media_table', 27),
(62, '2025_10_21_000017_add_is_active_to_ads_table', 27),
(63, '2025_10_21_000018_add_views_to_reels_table', 28),
(64, '2025_10_21_000019_create_reel_views_table', 28);

-- --------------------------------------------------------

--
-- Table structure for table `miles_transactions`
--

CREATE TABLE `miles_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` varchar(255) DEFAULT NULL,
  `type` enum('earned','redeemed','expired','bonus','refund') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `remaining_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance_after` decimal(12,2) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `expires_at` date DEFAULT NULL,
  `is_expired` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `miles_transactions`
--

INSERT INTO `miles_transactions` (`id`, `user_id`, `batch_id`, `type`, `amount`, `remaining_amount`, `balance_after`, `reference_type`, `reference_id`, `description`, `expires_at`, `is_expired`, `created_at`, `updated_at`) VALUES
(16, 1, 'purchase_20250811_085100_68f0b1f421147', 'earned', 1000.00, 800.00, 0.00, 'order', 1001, 'Purchase reward - Order #1001', '2025-10-31', 0, '2025-08-11 06:51:00', '2025-08-11 06:51:00'),
(17, 1, 'purchase_20250906_085100_68f0b1f426d20', 'earned', 1500.00, 1500.00, 0.00, 'order', 1002, 'Purchase reward - Order #1002', '2025-11-26', 0, '2025-09-06 06:51:00', '2025-09-06 06:51:00'),
(18, 1, 'purchase_20251011_085100_68f0b1f42766a', 'earned', 750.00, 750.00, 0.00, 'order', 1003, 'Purchase reward - Order #1003', '2026-01-16', 0, '2025-10-11 06:51:00', '2025-10-11 06:51:00'),
(19, 1, 'purchase_20251016_085100_68f0b1f4289d8', 'earned', 500.00, 500.00, 0.00, 'order', 1004, 'Purchase reward - Order #1004', '2026-01-16', 0, '2025-10-16 06:51:00', '2025-10-16 06:51:00'),
(20, 1, 'redemption_20251013_085100_68f0b1f4294f1', 'redeemed', -200.00, 0.00, 3550.00, 'manual', NULL, 'Miles redemption - Gift card purchase', NULL, 0, '2025-10-13 06:51:00', '2025-10-13 06:51:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL,
  `commission_amount` decimal(12,2) NOT NULL,
  `vendor_amount` decimal(12,2) NOT NULL,
  `toonga_amount` decimal(12,2) NOT NULL,
  `reward_type` enum('miles','cashback','none') NOT NULL,
  `reward_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_transaction_id` varchar(255) DEFAULT NULL,
  `billing_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`billing_address`)),
  `shipping_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`shipping_address`)),
  `notes` text DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_sku` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `contact_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `description` text NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','suspended') NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `company_name`, `contact_name`, `email`, `phone`, `address`, `description`, `website`, `logo`, `status`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 'MTN Rwanda', 'Josue MUGIRANEZA', 'josueasik@gmail.com', '0788979043', 'KIgali Kacyiru, Rubau\r\nKIGALI', 'ewq', 'http://127.0.0.1:8000/admin/partners', NULL, 'approved', '2025-10-15 13:42:59', 1, '2025-10-15 13:42:59', '2025-10-15 13:42:59');

-- --------------------------------------------------------

--
-- Table structure for table `partner_offers`
--

CREATE TABLE `partner_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `partner_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `miles_required` decimal(12,2) NOT NULL,
  `value` decimal(12,2) NOT NULL,
  `quantity_available` int(11) DEFAULT NULL,
  `quantity_redeemed` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive','expired') NOT NULL DEFAULT 'active',
  `starts_at` date DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `terms_conditions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`terms_conditions`)),
  `categories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`categories`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `reference_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `partner_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'RWF',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `processed_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `failure_reason` text DEFAULT NULL,
  `external_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `payment_type`, `reference_number`, `user_id`, `vendor_id`, `partner_id`, `order_id`, `amount`, `currency`, `status`, `payment_method`, `description`, `metadata`, `processed_at`, `completed_at`, `failure_reason`, `external_reference`, `created_at`, `updated_at`) VALUES
(1, 'cashback', 'CB-TEST-001', 1, NULL, NULL, NULL, 5000.00, 'RWF', 'pending', 'mobile_money', 'Test cashback payment', NULL, NULL, NULL, NULL, NULL, '2025-10-15 19:44:49', '2025-10-15 19:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_type` varchar(255) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'RWF',
  `status` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `reference_number` varchar(255) NOT NULL,
  `external_transaction_id` varchar(255) DEFAULT NULL,
  `transaction_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`transaction_data`)),
  `processed_at` timestamp NULL DEFAULT NULL,
  `failure_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `sku` varchar(255) DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `commission_rate` decimal(5,2) DEFAULT NULL,
  `can_have_miles` tinyint(1) NOT NULL DEFAULT 0,
  `can_have_cashback` tinyint(1) NOT NULL DEFAULT 0,
  `cashback_percentage` decimal(8,2) NOT NULL DEFAULT 0.00,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `stock_status` enum('in_stock','out_of_stock','on_backorder') NOT NULL DEFAULT 'in_stock',
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `product_status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attributes`)),
  `category_attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`category_attributes`)),
  `weight` decimal(8,2) DEFAULT NULL,
  `dimensions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dimensions`)),
  `views_count` int(11) NOT NULL DEFAULT 0,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `reviews_count` int(11) NOT NULL DEFAULT 0,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `category_id`, `subcategory_id`, `name`, `slug`, `description`, `featured_image`, `short_description`, `price`, `sale_price`, `quantity`, `sku`, `images`, `commission_rate`, `can_have_miles`, `can_have_cashback`, `cashback_percentage`, `stock_quantity`, `stock_status`, `approval_status`, `product_status`, `featured`, `is_featured`, `attributes`, `category_attributes`, `weight`, `dimensions`, `views_count`, `rating`, `reviews_count`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(11, 5, 2, NULL, 'powebank', 'powebank', 'dasd', NULL, NULL, 20000.00, 20000.00, 1, NULL, NULL, 1.99, 1, 1, 2.00, 1, 'in_stock', 'pending', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-20 10:10:16', '2025-10-20 11:16:44'),
(12, 5, 1, NULL, 'bbuggers', 'bbuggers', 'sas', NULL, NULL, 7000.00, 6999.99, 2, NULL, NULL, 2.00, 1, 1, 2.00, 2, 'in_stock', 'pending', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-20 11:10:37', '2025-10-20 11:11:32'),
(13, 5, 2, 4, 'CAR SUV', 'car-suv', 'suv', NULL, NULL, 2000.00, 1500.00, 1999, NULL, NULL, 12.00, 1, 1, 2.00, 1999, 'in_stock', 'pending', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-20 20:31:30', '2025-10-20 20:31:30'),
(14, 5, 1, 2, 'Mack Book Air', 'mack-book-air', '212121', NULL, NULL, 122.00, 100.00, 0, NULL, NULL, 2.00, 1, 1, 1.00, 0, 'in_stock', 'pending', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-20 20:41:41', '2025-10-20 20:41:41'),
(17, 5, 1, 2, 'Test Product', 'qwqwqw', 'asdasdas', NULL, NULL, 1000.00, 1000.00, 19, NULL, NULL, 9.99, 1, 1, 0.00, 19, 'in_stock', 'pending', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-21 21:38:57', '2025-10-21 21:38:57'),
(18, 5, 1, 2, 'kalem', 'asds', 'asd', NULL, NULL, 1000.00, 1000.00, 1, NULL, NULL, 1.00, 1, 1, 1.00, 1, 'in_stock', 'pending', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-21 21:46:03', '2025-10-21 21:46:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_values`
--

CREATE TABLE `product_attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attribute_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_attribute_values`
--

INSERT INTO `product_attribute_values` (`id`, `product_id`, `attribute_id`, `attribute_option_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 18, 4, NULL, '[\"w\",\"s\",\"b\"]', '2025-10-21 21:46:03', '2025-10-21 21:46:03'),
(2, 18, 5, NULL, '', '2025-10-21 21:46:03', '2025-10-21 21:46:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `path` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_external` tinyint(1) NOT NULL DEFAULT 0,
  `order` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `path`, `title`, `alt`, `sort_order`, `is_featured`, `created_at`, `updated_at`, `is_external`, `order`) VALUES
(6, 11, 'https://cdn.webshopapp.com/shops/225503/files/465759750/image.jpg', 'powebank - URL Image', 'powebank', 0, 0, '2025-10-20 10:10:16', '2025-10-20 10:10:16', 1, 1),
(7, 12, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFlJqaBI8bJ-yCeR-QtcmAa72EerspAUtQdvpZ-oYlfAQPJbUiOTtB_by5FIWxBqDkDJg&usqp=CAU', 'bbuggers - URL Image', 'bbuggers', 0, 0, '2025-10-20 11:10:37', '2025-10-20 11:10:37', 1, 1),
(8, 13, 'https://www.gmenvolve.com/content/dam/gmenvolve/na/us/en/index/fleet/suvs-crossovers/01-images/2025-gm-envolve-site-suvs-26-chevrolet-equinox-v2.jpg?imwidth=1200', 'CAR SUV - URL Image', 'CAR SUV', 0, 0, '2025-10-20 20:31:30', '2025-10-20 20:31:30', 1, 1),
(9, 18, 'https://cdn.webshopapp.com/shops/225503/files/465759750/image.jpg', 'kalem - URL Image', 'kalem', 0, 0, '2025-10-21 21:46:03', '2025-10-21 21:46:03', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_media`
--

CREATE TABLE `product_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `media_type` enum('image','video','youtube','gdrive') NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `external_url` varchar(500) DEFAULT NULL,
  `thumbnail_url` varchar(500) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reels`
--

CREATE TABLE `reels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `video_type` enum('youtube','gdrive','local','tiktok','link') NOT NULL DEFAULT 'youtube',
  `video_url` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `linked_product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `likes_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `comments_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `saves_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reels`
--

INSERT INTO `reels` (`id`, `vendor_id`, `title`, `video_type`, `video_url`, `thumbnail`, `duration`, `status`, `is_active`, `linked_product_id`, `likes_count`, `comments_count`, `saves_count`, `views_count`, `created_at`, `updated_at`) VALUES
(1, NULL, 'bea', 'link', 'https://www.youtube.com/shorts/ct2jSPJRkfw?feature=share', NULL, NULL, 'approved', 1, 14, 0, 0, 0, 0, '2025-10-21 11:51:16', '2025-10-21 11:51:26'),
(3, NULL, 'Best', 'link', 'https://www.youtube.com/shorts/ssXcJXTNAq8?feature=share', NULL, NULL, 'approved', 1, 14, 0, 0, 0, 0, '2025-10-21 12:01:54', '2025-10-21 18:30:14'),
(4, NULL, 'Realskjlkd', 'link', 'https://www.youtube.com/shorts/IZsCDplxb-w?feature=share', NULL, NULL, 'approved', 1, 14, 0, 0, 0, 0, '2025-10-21 12:19:41', '2025-10-21 18:31:37'),
(5, NULL, 'coca', 'link', 'https://www.youtube.com/shorts/IZsCDplxb-w?feature=share', NULL, NULL, 'approved', 1, 14, 0, 0, 0, 0, '2025-10-21 18:06:07', '2025-10-21 18:31:41');

-- --------------------------------------------------------

--
-- Table structure for table `reel_comments`
--

CREATE TABLE `reel_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reel_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reel_likes`
--

CREATE TABLE `reel_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reel_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reel_saves`
--

CREATE TABLE `reel_saves` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reel_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reel_views`
--

CREATE TABLE `reel_views` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reel_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(120) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `watched_seconds` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
('E6f7aLnWAUBqdeTosDfHYTIiLp1gb30V4DpRBB6U', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiVms5YmpMeGhSNkRMUUVuQTlwdzZDcWtQcjZqakhpemk2NzhMVXlPNiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozODoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2NhdGVnb3JpZXMiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0MDoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FwaS9hZG1pbi9zZXR0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxODoiYWRtaW5fY3VycmVudF9wYWdlIjtzOjE3OiJWZW5kb3IgTWFuYWdlbWVudCI7fQ==', 1760961182),
('O6Bk2I0JwgHWbTnWPwGezPBtefCNRxzW46Msk0SP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT3U3OFA4dENnVkg0SnJZU0hRMlVBRGVOZ1ltMjNVWFVHNDRsaE4zbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9jb250cmFjdC9qaVoxOThVZXdjM25JU1NBWHQ1dUtYZ1BrWVdJWDE4aWgxNEg1V3pERjVob2dVZk9WZHVHaTJWVEpHVmpiaDUwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1760956981);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `category` varchar(255) NOT NULL DEFAULT 'general',
  `label` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `category`, `label`, `description`, `is_public`, `created_at`, `updated_at`) VALUES
(1, 'miles_enabled', '1', 'number', 'rewards', 'Miles Enabled', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:39'),
(2, 'cashback_enabled', '1', 'number', 'rewards', 'Cashback Enabled', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:40'),
(3, 'rwf_per_mile', '1000', 'number', 'rewards', 'Rwf Per Mile', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:40'),
(4, 'minimum_spend_for_miles', '500', 'number', 'rewards', 'Minimum Spend For Miles', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:40'),
(5, 'maximum_miles_per_transaction', '50', 'number', 'rewards', 'Maximum Miles Per Transaction', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:40'),
(6, 'miles_expiry_days', '365', 'number', 'rewards', 'Miles Expiry Days', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:40'),
(7, 'cashback_minimum_spend', '1000', 'number', 'rewards', 'Cashback Minimum Spend', '', 0, '2025-10-15 11:40:51', '2025-10-15 20:07:40'),
(8, 'site_name', 'Toonga Marketplace', 'string', 'general', 'Site Name', 'The name of your marketplace', 1, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(9, 'site_logo', '', 'file', 'general', 'Site Logo', 'Upload your marketplace logo (PNG, JPG, SVG)', 1, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(10, 'site_favicon', '', 'file', 'general', 'Site Favicon', 'Upload favicon for browser tabs (ICO, PNG)', 1, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(11, 'site_description', 'Rwanda\'s premier marketplace for everything you need', 'string', 'general', 'Site Description', 'Brief description of your marketplace', 1, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(12, 'contact_phone', '+250 788 123 456', 'string', 'general', 'Contact Phone', 'Primary contact phone number', 1, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(13, 'contact_address', 'Kigali, Rwanda', 'string', 'general', 'Business Address', 'Physical business address', 1, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(14, 'admin_email', 'admin@toonga.rw', 'string', 'general', 'Admin Email', 'Primary admin email address', 0, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(15, 'timezone', 'Africa/Kigali', 'string', 'general', 'Timezone', 'Default timezone for the application', 0, '2025-10-15 12:44:54', '2025-10-15 12:44:54'),
(16, 'miles_conversion_rate', '1000', 'number', 'rewards', 'Miles Conversion Rate', 'Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)', 0, '2025-10-15 19:57:09', '2025-10-16 05:45:51'),
(17, 'cashback_percentage', '2.0', 'number', 'rewards', 'Cashback Percentage', 'Default cashback percentage for purchases', 0, '2025-10-15 19:57:09', '2025-10-16 05:33:22'),
(18, 'miles_to_currency_rate', '1000', 'number', 'rewards', 'Miles To Currency Rate', 'Value of 1 mile in RWF (e.g., RWF 10)', 0, '2025-10-15 19:57:09', '2025-10-16 05:45:51'),
(19, 'minimum_redemption_miles', '20', 'number', 'rewards', 'Minimum Redemption Miles', 'Minimum miles required for redemption', 0, '2025-10-15 19:57:09', '2025-10-16 05:46:30'),
(20, 'maximum_cashback_percentage', '10.0', 'number', 'rewards', 'Maximum Cashback Percentage', 'Maximum allowed cashback percentage', 0, '2025-10-15 19:57:09', '2025-10-15 19:57:09'),
(21, 'partner_commission_rate', '5.0', 'number', 'rewards', 'Partner Commission Rate', 'Commission rate for partners (%)', 0, '2025-10-15 19:57:09', '2025-10-16 05:45:51'),
(22, 'vendor_commission_rate', '3.0', 'number', 'rewards', 'Vendor Commission Rate', 'Commission rate for vendors (%)', 0, '2025-10-15 19:57:09', '2025-10-16 05:45:51'),
(23, 'reward_expiry_days', '90', 'number', 'rewards', 'Reward Expiry Days', 'Number of days before earned miles expire', 0, '2025-10-15 19:57:09', '2025-10-16 05:46:51'),
(24, 'default_currency', '1', 'integer', 'currency', 'Default Currency', 'Default currency for the marketplace', 1, '2025-10-15 19:59:56', '2025-10-15 19:59:56'),
(25, 'currency_symbol', 'RWF', 'string', 'currency', 'Currency Symbol', 'Display symbol for currency (RWF, FRw, etc.)', 1, '2025-10-15 19:59:56', '2025-10-15 19:59:56'),
(26, 'currency_position', 'before', 'string', 'currency', 'Currency Symbol Position', 'Position of currency symbol (before/after amount)', 1, '2025-10-15 19:59:56', '2025-10-15 19:59:56'),
(27, 'currency_decimal_places', '0', 'integer', 'currency', 'Decimal Places', 'Number of decimal places to show (0 for RWF)', 1, '2025-10-15 19:59:56', '2025-10-15 19:59:56'),
(28, 'currency_thousands_separator', ',', 'string', 'currency', 'Thousands Separator', 'Character to separate thousands (comma or space)', 1, '2025-10-15 19:59:56', '2025-10-15 19:59:56'),
(29, 'default_commission_rate', '5', 'float', 'commission', 'Default Commission Rate (%)', 'Default commission rate for new vendors', 0, '2025-10-15 20:00:05', '2025-10-17 10:12:26'),
(30, 'min_commission_rate', '1', 'float', 'commission', 'Minimum Commission Rate (%)', 'Minimum allowed commission rate', 0, '2025-10-15 20:00:05', '2025-10-17 10:12:26'),
(31, 'max_commission_rate', '20', 'float', 'commission', 'Maximum Commission Rate (%)', 'Maximum allowed commission rate', 0, '2025-10-15 20:00:05', '2025-10-17 10:12:26'),
(32, 'payment_momo_enabled', '1', 'boolean', 'payments', 'Enable Mobile Money', 'Accept MTN/Airtel mobile money payments', 1, '2025-10-15 20:00:12', '2025-10-15 20:00:12'),
(33, 'payment_bank_enabled', '1', 'boolean', 'payments', 'Enable Bank Transfer', 'Accept bank transfer payments', 1, '2025-10-15 20:00:12', '2025-10-15 20:00:12'),
(34, 'payment_cod_enabled', '1', 'boolean', 'payments', 'Enable Cash on Delivery', 'Accept cash on delivery payments', 1, '2025-10-15 20:00:12', '2025-10-15 20:00:12'),
(35, 'minimum_order_amount', '1000', 'integer', 'payments', 'Minimum Order Amount (RWF)', 'Minimum amount required to place an order', 1, '2025-10-15 20:00:12', '2025-10-15 20:00:12'),
(36, 'free_shipping_threshold', '50000', 'integer', 'shipping', 'Free Shipping Threshold (RWF)', 'Order amount for free shipping', 1, '2025-10-15 20:00:21', '2025-10-15 20:00:21'),
(37, 'default_shipping_cost', '3000', 'integer', 'shipping', 'Default Shipping Cost (RWF)', 'Standard shipping cost within Kigali', 1, '2025-10-15 20:00:21', '2025-10-15 20:00:21'),
(38, 'shipping_zones', 'Kigali,Eastern,Western,Northern,Southern', 'string', 'shipping', 'Shipping Zones', 'Available shipping zones (comma separated)', 0, '2025-10-15 20:00:21', '2025-10-15 20:00:21'),
(39, 'email_notifications', '1', 'boolean', 'notifications', 'Email Notifications', 'Enable email notifications', 0, '2025-10-15 20:00:30', '2025-10-15 20:00:30'),
(40, 'sms_notifications', '0', 'boolean', 'notifications', 'SMS Notifications', 'Enable SMS notifications', 0, '2025-10-15 20:00:30', '2025-10-15 20:00:30'),
(41, 'push_notifications', '1', 'boolean', 'notifications', 'Push Notifications', 'Enable push notifications', 0, '2025-10-15 20:00:30', '2025-10-15 20:00:30'),
(42, 'smtp_host', 'smtp.gmail.com', 'string', 'email', 'SMTP Host', 'SMTP server hostname', 0, '2025-10-15 20:00:37', '2025-10-15 20:00:37'),
(43, 'smtp_port', '587', 'integer', 'email', 'SMTP Port', 'SMTP server port', 0, '2025-10-15 20:00:37', '2025-10-15 20:00:37'),
(44, 'mail_from_name', 'Toonga Marketplace', 'string', 'email', 'Mail From Name', 'Default sender name for emails', 0, '2025-10-15 20:00:37', '2025-10-15 20:00:37'),
(45, 'require_email_verification', '1', 'boolean', 'security', 'Require Email Verification', 'Require users to verify their email', 0, '2025-10-15 20:00:48', '2025-10-15 20:00:48'),
(46, 'session_timeout', '120', 'integer', 'security', 'Session Timeout (minutes)', 'User session timeout in minutes', 0, '2025-10-15 20:00:48', '2025-10-15 20:00:48'),
(47, 'max_login_attempts', '5', 'integer', 'security', 'Max Login Attempts', 'Maximum login attempts before lockout', 0, '2025-10-15 20:00:48', '2025-10-15 20:00:48'),
(48, 'enable_vendor_registration', '1', 'boolean', 'features', 'Enable Vendor Registration', 'Allow new vendor registrations', 1, '2025-10-15 20:00:57', '2025-10-15 20:00:57'),
(49, 'enable_reviews', '1', 'boolean', 'features', 'Enable Product Reviews', 'Allow customers to review products', 1, '2025-10-15 20:00:57', '2025-10-15 20:00:57'),
(50, 'enable_wishlist', '1', 'boolean', 'features', 'Enable Wishlist', 'Allow customers to save items to wishlist', 1, '2025-10-15 20:00:57', '2025-10-15 20:00:57'),
(51, 'enable_guest_checkout', '1', 'boolean', 'features', 'Enable Guest Checkout', 'Allow customers to checkout without registration', 1, '2025-10-15 20:00:57', '2025-10-15 20:00:57'),
(52, 'enable_multi_vendor', '1', 'boolean', 'features', 'Multi-Vendor Mode', 'Enable multiple vendor marketplace', 0, '2025-10-15 20:00:57', '2025-10-15 20:00:57'),
(53, 'auto_approve_products', '0', 'boolean', 'features', 'Auto-Approve Products', 'Automatically approve new product listings', 0, '2025-10-15 20:00:57', '2025-10-15 20:00:57'),
(54, 'facebook_url', 'https://web.facebook.com/profile.php?id=100006243678452', 'string', 'social', 'Facebook URL', 'Your Facebook page URL', 1, '2025-10-15 20:01:02', '2025-10-17 10:12:26'),
(55, 'twitter_url', 'https://web.facebook.com/profile.php?id=100006243678452', 'string', 'social', 'Twitter URL', 'Your Twitter profile URL', 1, '2025-10-15 20:01:02', '2025-10-17 10:12:26'),
(56, 'instagram_url', 'https://web.facebook.com/profile.php?id=100006243678452', 'string', 'social', 'Instagram URL', 'Your Instagram profile URL', 1, '2025-10-15 20:01:02', '2025-10-17 10:12:26'),
(57, 'whatsapp_number', '+250788123456', 'string', 'social', 'WhatsApp Number', 'WhatsApp contact number', 1, '2025-10-15 20:01:02', '2025-10-15 20:01:02');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `name`, `key`, `url`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Facebook', 'facebook', 'https://facebook.com', 1, '2025-10-17 09:56:04', '2025-10-17 09:56:04'),
(2, 'Instagram', 'instagram', 'https://instagram.com', 1, '2025-10-17 09:56:04', '2025-10-17 09:56:04'),
(3, 'Twitter', 'twitter', 'https://twitter.com', 1, '2025-10-17 09:56:04', '2025-10-17 09:56:04'),
(5, 'TikTok', 'tiktok', 'https://tiktok.com', 1, '2025-10-17 09:56:04', '2025-10-17 09:56:04'),
(7, 'X', 'custom_3320', 'https://tiktok.com', 1, '2025-10-17 10:24:52', '2025-10-17 11:05:42');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(2, 1, 'Hotels', 'hotels', NULL, '2025-10-19 20:53:25', '2025-10-19 20:53:25'),
(4, 2, 'Buy', 'buy', NULL, '2025-10-19 20:53:25', '2025-10-19 20:53:25'),
(5, 5, 'Rent', 'rent', NULL, '2025-10-19 20:53:25', '2025-10-19 20:53:25'),
(6, 5, 'Sale', 'sale', NULL, '2025-10-19 20:53:25', '2025-10-19 20:53:25'),
(7, 5, 'Furniture', 'furniture', NULL, '2025-10-19 20:53:25', '2025-10-19 20:53:25');

-- --------------------------------------------------------

--
-- Table structure for table `terms_settings`
--

CREATE TABLE `terms_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terms_settings`
--

INSERT INTO `terms_settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'terms_title', 'Partnership Terms & Conditions', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(2, 'terms_content', '<h3>1. Partnership Agreement</h3>\n<p>This agreement establishes a partnership between your business and Toonga for the purpose of providing products/services to our customers.</p>\n\n<h3>2. Commission Structure</h3>\n<p>Commission rates are as agreed and specified in your vendor profile. Payments will be made according to our standard payment schedule.</p>\n\n<h3>3. Product/Service Standards</h3>\n<p>All products and services must meet quality standards and comply with applicable regulations.</p>\n\n<h3>4. Terms of Service</h3>\n<p>By accepting these terms, you agree to provide excellent customer service and maintain professional standards.</p>\n\n<h3>5. Payment Terms</h3>\n<p>Payments will be processed according to our payment schedule. Commission rates are as specified in your vendor agreement.</p>\n\n<h3>6. Termination</h3>\n<p>Either party may terminate this agreement with appropriate notice as specified in the full contract.</p>', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(3, 'acceptance_text', 'I have read, understood, and agree to the terms and conditions outlined above.', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(4, 'terms_version', '1.0', '2025-10-15 11:40:50', '2025-10-15 11:40:50'),
(5, 'effective_date', '2025-10-15', '2025-10-15 11:40:50', '2025-10-15 11:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `is_active`, `last_login_at`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', 'admin', 1, NULL, '2025-10-15 11:40:54', '$2y$12$bVTGQUKFc.weaK2EjEfEcusrCf8phpW9UA5MQ5oc8rjYP0FxYFG4O', 'iOxPs3WqG073UiDQh67EukvSQktG5FvlOGBNSeT77Cu7TSe3ewQGOJZfuLPv', '2025-10-15 11:40:55', '2025-10-15 11:40:55'),
(3, 'josue josueasik', 'josueasik@gmail.com', 'admin', 1, NULL, NULL, '$2y$12$Azu/QfMZRCne7/tM/Uo/Ke497ae6wdIz5UXwQDnDd52cDn0UqU5fu', NULL, '2025-10-16 06:57:15', '2025-10-16 06:57:15'),
(4, 'Admin User', 'admin@test.com', 'admin', 1, NULL, NULL, '$2y$12$vCB9/.oXVz0.ujNWdEAJuuTHMBWB6xCCwrZl58n0REkZiq9YAuUYK', NULL, '2025-10-21 11:56:26', '2025-10-21 11:56:26'),
(5, 'Admin', 'admin@toonga.app', 'admin', 1, NULL, NULL, '$2y$12$Wc8l0kSapGGl5HUzVoscPe4rwVTNGG7MjyVVj.4NJ0QwUpol5/wxm', NULL, '2025-10-21 17:29:23', '2025-10-21 17:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `user_miles`
--

CREATE TABLE `user_miles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_miles` decimal(12,2) NOT NULL DEFAULT 0.00,
  `available_miles` decimal(12,2) NOT NULL DEFAULT 0.00,
  `used_miles` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expired_miles` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_miles`
--

INSERT INTO `user_miles` (`id`, `user_id`, `total_miles`, `available_miles`, `used_miles`, `expired_miles`, `created_at`, `updated_at`) VALUES
(3, 1, 3750.00, 3550.00, 200.00, 0.00, '2025-10-16 06:51:00', '2025-10-16 06:51:00');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `contact_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `description` text NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `commission_rate` decimal(5,2) DEFAULT NULL,
  `reward_type` enum('miles','cashback','none') DEFAULT NULL,
  `status` enum('pending','approved','rejected','suspended') NOT NULL DEFAULT 'pending',
  `total_sales` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_commission` decimal(12,2) NOT NULL DEFAULT 0.00,
  `bank_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bank_details`)),
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `category_id`, `business_name`, `contact_name`, `email`, `phone`, `address`, `description`, `website`, `logo`, `commission_rate`, `reward_type`, `status`, `total_sales`, `total_commission`, `bank_details`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(5, 1, 'Akagera', 'testnotification', 'josue@tele10group.com', '232323232', 'okay', 'okay', 'https://www.google.com/', NULL, 15.00, NULL, 'approved', 0.00, 0.00, NULL, '2025-10-20 08:43:26', 1, '2025-10-20 08:42:00', '2025-10-20 08:43:26');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_categories`
--

CREATE TABLE `vendor_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `commission_rate` decimal(5,2) DEFAULT NULL,
  `reward_type` enum('miles','cashback','none') DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_categories`
--

INSERT INTO `vendor_categories` (`id`, `vendor_id`, `category_id`, `commission_rate`, `reward_type`, `is_primary`, `created_at`, `updated_at`) VALUES
(6, 5, 1, 15.00, 'none', 0, '2025-10-20 08:42:00', '2025-10-20 08:42:00'),
(7, 5, 2, 15.00, 'none', 0, '2025-10-20 08:42:00', '2025-10-20 08:42:00'),
(8, 5, 3, 15.00, 'none', 0, '2025-10-20 08:42:00', '2025-10-20 08:42:00');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_contracts`
--

CREATE TABLE `vendor_contracts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `contract_token` varchar(255) NOT NULL,
  `status` enum('pending','viewed','terms_accepted','signed','uploaded','under_review','approved','rejected') DEFAULT 'pending',
  `contract_template` text DEFAULT NULL,
  `generated_pdf_path` varchar(255) DEFAULT NULL,
  `signed_pdf_path` varchar(255) DEFAULT NULL,
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  `contract_viewed_at` timestamp NULL DEFAULT NULL,
  `contract_signed_at` timestamp NULL DEFAULT NULL,
  `contract_uploaded_at` timestamp NULL DEFAULT NULL,
  `submitted_for_review_at` timestamp NULL DEFAULT NULL,
  `contract_approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `contract_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`contract_data`)),
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_contracts`
--

INSERT INTO `vendor_contracts` (`id`, `vendor_id`, `contract_token`, `status`, `contract_template`, `generated_pdf_path`, `signed_pdf_path`, `terms_accepted_at`, `contract_viewed_at`, `contract_signed_at`, `contract_uploaded_at`, `submitted_for_review_at`, `contract_approved_at`, `approved_by`, `rejection_reason`, `contract_data`, `expires_at`, `created_at`, `updated_at`) VALUES
(3, 5, 'jiZ198Uewc3nISSAXt5uKXgPkYWIX18ih14H5WzDF5hogUfOVduGi2VTJGVjbh50', 'approved', NULL, NULL, 'contracts/signed/signed_contract_vendor_5_2025_10_20_104255.pdf', '2025-10-20 08:42:26', '2025-10-20 08:42:20', '2025-10-20 08:42:55', '2025-10-20 08:42:55', '2025-10-20 08:43:00', '2025-10-20 08:43:26', 1, NULL, '{\"vendor_details\":{\"business_name\":\"Testnotification\",\"contact_name\":\"testnotification\",\"email\":\"josue@tele10group.com\",\"phone\":\"232323232\",\"category_id\":1,\"address\":\"okay\",\"description\":\"okay\",\"website\":\"https:\\/\\/www.google.com\\/\",\"commission_rate\":\"15.00\",\"status\":\"pending\",\"approved_by\":null,\"approved_at\":null,\"updated_at\":\"2025-10-20T10:42:00.000000Z\",\"created_at\":\"2025-10-20T10:42:00.000000Z\",\"id\":5},\"terms_version\":\"1.0\",\"commission_structure\":15}', '2025-10-27 08:42:00', '2025-10-20 08:42:00', '2025-10-20 08:43:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ads_vendor_id_foreign` (`vendor_id`),
  ADD KEY `ads_partner_id_foreign` (`partner_id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attributes_slug_index` (`slug`),
  ADD KEY `attributes_subcategory_id_index` (`subcategory_id`);

--
-- Indexes for table `attribute_options`
--
ALTER TABLE `attribute_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attribute_options_attribute_id_foreign` (`attribute_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `top_level_categories_slug_unique` (`slug`),
  ADD KEY `top_level_categories_slug_index` (`slug`);

--
-- Indexes for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_attributes_slug_unique` (`slug`),
  ADD KEY `category_attributes_category_id_foreign` (`category_id`),
  ADD KEY `category_attributes_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `commission_payments`
--
ALTER TABLE `commission_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commission_payments_payment_id_commission_type_index` (`payment_id`,`commission_type`),
  ADD KEY `commission_payments_period_start_period_end_index` (`period_start`,`period_end`);

--
-- Indexes for table `contract_articles`
--
ALTER TABLE `contract_articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contract_articles_active_order_index` (`active`,`order`);

--
-- Indexes for table `contract_settings`
--
ALTER TABLE `contract_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contract_settings_key_unique` (`key`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `currencies_code_unique` (`code`);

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
-- Indexes for table `miles_transactions`
--
ALTER TABLE `miles_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `miles_transactions_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `miles_transactions_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  ADD KEY `miles_transactions_user_id_type_is_expired_expires_at_index` (`user_id`,`type`,`is_expired`,`expires_at`),
  ADD KEY `miles_transactions_batch_id_index` (`batch_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_status_index` (`user_id`,`status`),
  ADD KEY `orders_vendor_id_status_index` (`vendor_id`,`status`),
  ADD KEY `orders_category_id_created_at_index` (`category_id`,`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partners_email_unique` (`email`),
  ADD KEY `partners_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `partner_offers`
--
ALTER TABLE `partner_offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `partner_offers_partner_id_status_index` (`partner_id`,`status`),
  ADD KEY `partner_offers_status_expires_at_index` (`status`,`expires_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_reference_number_unique` (`reference_number`),
  ADD KEY `payments_order_id_foreign` (`order_id`),
  ADD KEY `payments_payment_type_status_index` (`payment_type`,`status`),
  ADD KEY `payments_user_id_status_index` (`user_id`,`status`),
  ADD KEY `payments_vendor_id_status_index` (`vendor_id`,`status`),
  ADD KEY `payments_partner_id_status_index` (`partner_id`,`status`),
  ADD KEY `payments_reference_number_index` (`reference_number`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_transactions_reference_number_unique` (`reference_number`),
  ADD KEY `payment_transactions_payment_id_status_index` (`payment_id`,`status`),
  ADD KEY `payment_transactions_reference_number_index` (`reference_number`),
  ADD KEY `payment_transactions_transaction_type_index` (`transaction_type`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_approved_by_foreign` (`approved_by`),
  ADD KEY `products_category_id_status_index` (`category_id`),
  ADD KEY `products_vendor_id_status_index` (`vendor_id`),
  ADD KEY `products_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_attribute_values_product_id_index` (`product_id`),
  ADD KEY `product_attribute_values_attribute_id_index` (`attribute_id`),
  ADD KEY `product_attribute_values_attribute_option_id_index` (`attribute_option_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_media`
--
ALTER TABLE `product_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_media_product_id_index` (`product_id`);

--
-- Indexes for table `reels`
--
ALTER TABLE `reels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reels_vendor_id_index` (`vendor_id`),
  ADD KEY `reels_linked_product_id_index` (`linked_product_id`);

--
-- Indexes for table `reel_comments`
--
ALTER TABLE `reel_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reel_comments_reel_id_index` (`reel_id`),
  ADD KEY `reel_comments_user_id_index` (`user_id`);

--
-- Indexes for table `reel_likes`
--
ALTER TABLE `reel_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reel_likes_reel_id_user_id_unique` (`reel_id`,`user_id`),
  ADD KEY `reel_likes_reel_id_index` (`reel_id`),
  ADD KEY `reel_likes_user_id_index` (`user_id`);

--
-- Indexes for table `reel_saves`
--
ALTER TABLE `reel_saves`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reel_saves_reel_id_user_id_unique` (`reel_id`,`user_id`),
  ADD KEY `reel_saves_reel_id_index` (`reel_id`),
  ADD KEY `reel_saves_user_id_index` (`user_id`);

--
-- Indexes for table `reel_views`
--
ALTER TABLE `reel_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reel_views_user_id_foreign` (`user_id`),
  ADD KEY `reel_views_reel_id_session_id_index` (`reel_id`,`session_id`),
  ADD KEY `reel_views_reel_id_ip_index` (`reel_id`,`ip`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `social_media_key_unique` (`key`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subcategories_category_id_slug_index` (`category_id`,`slug`),
  ADD KEY `subcategories_slug_index` (`slug`);

--
-- Indexes for table `terms_settings`
--
ALTER TABLE `terms_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `terms_settings_setting_key_unique` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_miles`
--
ALTER TABLE `user_miles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_miles_user_id_unique` (`user_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_email_unique` (`email`),
  ADD KEY `vendors_category_id_foreign` (`category_id`),
  ADD KEY `vendors_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_categories_vendor_id_category_id_unique` (`vendor_id`,`category_id`),
  ADD KEY `vendor_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `vendor_contracts`
--
ALTER TABLE `vendor_contracts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_contracts_contract_token_unique` (`contract_token`),
  ADD KEY `vendor_contracts_vendor_id_foreign` (`vendor_id`),
  ADD KEY `vendor_contracts_approved_by_foreign` (`approved_by`),
  ADD KEY `vendor_contracts_contract_token_status_index` (`contract_token`,`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `attribute_options`
--
ALTER TABLE `attribute_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category_attributes`
--
ALTER TABLE `category_attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `commission_payments`
--
ALTER TABLE `commission_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contract_articles`
--
ALTER TABLE `contract_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contract_settings`
--
ALTER TABLE `contract_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `miles_transactions`
--
ALTER TABLE `miles_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `partner_offers`
--
ALTER TABLE `partner_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_media`
--
ALTER TABLE `product_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reels`
--
ALTER TABLE `reels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reel_comments`
--
ALTER TABLE `reel_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reel_likes`
--
ALTER TABLE `reel_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reel_saves`
--
ALTER TABLE `reel_saves`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reel_views`
--
ALTER TABLE `reel_views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `terms_settings`
--
ALTER TABLE `terms_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_miles`
--
ALTER TABLE `user_miles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vendor_contracts`
--
ALTER TABLE `vendor_contracts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ads`
--
ALTER TABLE `ads`
  ADD CONSTRAINT `ads_partner_id_foreign` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ads_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attributes`
--
ALTER TABLE `attributes`
  ADD CONSTRAINT `attributes_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attribute_options`
--
ALTER TABLE `attribute_options`
  ADD CONSTRAINT `attribute_options_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD CONSTRAINT `category_attributes_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_attributes_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `commission_payments`
--
ALTER TABLE `commission_payments`
  ADD CONSTRAINT `commission_payments_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `miles_transactions`
--
ALTER TABLE `miles_transactions`
  ADD CONSTRAINT `miles_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `partners`
--
ALTER TABLE `partners`
  ADD CONSTRAINT `partners_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `partner_offers`
--
ALTER TABLE `partner_offers`
  ADD CONSTRAINT `partner_offers_partner_id_foreign` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_partner_id_foreign` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `products_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_media`
--
ALTER TABLE `product_media`
  ADD CONSTRAINT `product_media_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reels`
--
ALTER TABLE `reels`
  ADD CONSTRAINT `reels_linked_product_id_foreign` FOREIGN KEY (`linked_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reels_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reel_comments`
--
ALTER TABLE `reel_comments`
  ADD CONSTRAINT `reel_comments_reel_id_foreign` FOREIGN KEY (`reel_id`) REFERENCES `reels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reel_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reel_likes`
--
ALTER TABLE `reel_likes`
  ADD CONSTRAINT `reel_likes_reel_id_foreign` FOREIGN KEY (`reel_id`) REFERENCES `reels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reel_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reel_saves`
--
ALTER TABLE `reel_saves`
  ADD CONSTRAINT `reel_saves_reel_id_foreign` FOREIGN KEY (`reel_id`) REFERENCES `reels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reel_saves_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reel_views`
--
ALTER TABLE `reel_views`
  ADD CONSTRAINT `reel_views_reel_id_foreign` FOREIGN KEY (`reel_id`) REFERENCES `reels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reel_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_miles`
--
ALTER TABLE `user_miles`
  ADD CONSTRAINT `user_miles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `vendors_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  ADD CONSTRAINT `vendor_categories_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_contracts`
--
ALTER TABLE `vendor_contracts`
  ADD CONSTRAINT `vendor_contracts_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `vendor_contracts_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
