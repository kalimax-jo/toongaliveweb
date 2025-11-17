-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 11:21 AM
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
-- Table structure for table `accountant_access_requests`
--

CREATE TABLE `accountant_access_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','expired','revoked') NOT NULL DEFAULT 'pending',
  `reason` text DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('toongaapp-cache-momo_token_sandbox_collection', 's:563:\"eyJ0eXAiOiJKV1QiLCJhbGciOiJSMjU2In0.eyJjbGllbnRJZCI6ImI5ZDEwODJiLWZhODQtNDM1OS1hMDA2LTRkNTBlY2ExNTQ1MCIsImV4cGlyZXMiOiIyMDI1LTExLTAzVDAwOjM1OjQ2LjAyMSIsInNlc3Npb25JZCI6ImY2YTlmMzQ4LTExYTUtNGM1ZC1iZDZiLTJiMzY3ZWIzYjNmOCJ9.KDrRngnLc8lGZeg3VNf72YIqy3eM5DQ7vb-ihm53VBjYzOg70CD5I-RVtU9J9kOeoH-vXJgNA3PfvVXnQU8uGrxHbYY0BMvY5oJZ_A-VcuJ6xZDml9xgbH8Lhv5mndkHUWBiOUFsyMpwpgfR7iOwaiV_BvT2uK9YA0j8GUuXANVpkHkKfgb5A35KzP7Oeok4yeT8gC6fckj6WgVUKy7JACb-A7OKdKt-ZXNyzXoNqbc_iJE1ZIleoYnEsdXjyN5f1CbZZ-b5zXizjCtPl0QMTn5eCRsQ7AjBa9k2QtTfW8lA09ijkU3Yzj0ViChHjC5vFG7Mq1Zz1-FUlsgCmy2wvQ\";', 1762130087),
('toongaapp-cache-setting.default_cashback_percentage', 'N;', 1762653016),
('toongaapp-cache-setting.default_commission_rate', 'N;', 1762653016),
('toongaapp-cache-setting.miles_conversion_rate', 'O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:3;s:3:\"key\";s:21:\"miles_conversion_rate\";s:5:\"value\";s:4:\"1000\";s:4:\"type\";s:6:\"number\";s:8:\"category\";s:7:\"rewards\";s:5:\"label\";s:21:\"Miles Conversion Rate\";s:11:\"description\";s:63:\"Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2025-10-26 12:28:26\";s:10:\"updated_at\";s:19:\"2025-10-30 08:13:37\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:3;s:3:\"key\";s:21:\"miles_conversion_rate\";s:5:\"value\";s:4:\"1000\";s:4:\"type\";s:6:\"number\";s:8:\"category\";s:7:\"rewards\";s:5:\"label\";s:21:\"Miles Conversion Rate\";s:11:\"description\";s:63:\"Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2025-10-26 12:28:26\";s:10:\"updated_at\";s:19:\"2025-10-30 08:13:37\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:8:\"category\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}', 1762913680),
('toongaapp-cache-setting.miles_to_currency_rate', 'O:18:\"App\\Models\\Setting\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"settings\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:5;s:3:\"key\";s:22:\"miles_to_currency_rate\";s:5:\"value\";s:5:\"10.00\";s:4:\"type\";s:6:\"number\";s:8:\"category\";s:7:\"rewards\";s:5:\"label\";s:22:\"Miles To Currency Rate\";s:11:\"description\";s:37:\"Value of 1 mile in RWF (e.g., RWF 10)\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2025-10-26 12:28:26\";s:10:\"updated_at\";s:19:\"2025-10-26 12:29:55\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:5;s:3:\"key\";s:22:\"miles_to_currency_rate\";s:5:\"value\";s:5:\"10.00\";s:4:\"type\";s:6:\"number\";s:8:\"category\";s:7:\"rewards\";s:5:\"label\";s:22:\"Miles To Currency Rate\";s:11:\"description\";s:37:\"Value of 1 mile in RWF (e.g., RWF 10)\";s:9:\"is_public\";i:0;s:10:\"created_at\";s:19:\"2025-10-26 12:28:26\";s:10:\"updated_at\";s:19:\"2025-10-26 12:29:55\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_public\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:3:\"key\";i:1;s:5:\"value\";i:2;s:4:\"type\";i:3;s:8:\"category\";i:4;s:5:\"label\";i:5;s:11:\"description\";i:6;s:9:\"is_public\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}', 1762100602),
('toongaapp-cache-setting.product_level_miles_enabled', 'N;', 1762215063),
('toongaapp-cache-setting.site_logo', 'N;', 1762913746),
('toongaapp-cache-settings.public', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:4:{s:20:\"payment_momo_enabled\";b:1;s:20:\"payment_bank_enabled\";b:1;s:19:\"payment_cod_enabled\";b:1;s:20:\"minimum_order_amount\";i:1000;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1762944789);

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
  `description` text NOT NULL,
  `color` varchar(7) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `default_commission_rate` decimal(5,2) NOT NULL DEFAULT 15.00,
  `default_reward_type` enum('miles','cashback','none') NOT NULL DEFAULT 'miles',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `icon`, `default_commission_rate`, `default_reward_type`, `is_active`, `sort_order`, `settings`, `created_at`, `updated_at`) VALUES
(1, 'Travel', 'travel', 'Hotels, flights, tours & experiences', '#0EA5E9', 'MapIcon', 12.00, 'miles', 0, 1, '{\"featured_image\":null,\"banner_text\":\"Explore the world with Toonga Travel\",\"meta_description\":\"Book hotels, flights, and experiences with Toonga\"}', '2025-10-26 09:31:08', '2025-11-03 06:57:18'),
(2, 'Cars', 'cars', 'Vehicle sales, rentals & services', '#4B5563', 'TruckIcon', 8.00, 'cashback', 0, 2, '{\"featured_image\":null,\"banner_text\":\"Find your perfect ride with Toonga Cars\",\"meta_description\":\"Buy, rent, and service vehicles through Toonga\"}', '2025-10-26 09:31:08', '2025-11-03 06:57:17'),
(3, 'Beverage', 'beverage', 'Wines, spirits & premium drinks', '#DC2626', 'BeakerIcon', 15.00, 'miles', 1, 3, '{\"featured_image\":null,\"banner_text\":\"Discover premium beverages with Toonga\",\"meta_description\":\"Premium wines, spirits, and beverages at Toonga\"}', '2025-10-26 09:31:08', '2025-11-03 23:16:17'),
(4, 'Houses', 'houses', 'Real estate & property services', '#D97706', 'HomeIcon', 5.00, 'cashback', 0, 4, '{\"featured_image\":null,\"banner_text\":\"Find your dream home with Toonga\",\"meta_description\":\"Real estate and property services through Toonga\"}', '2025-10-26 09:31:08', '2025-11-03 23:16:16'),
(5, 'Night Life', 'night-life', 'Events, clubs & entertainment', '#7C3AED', 'MusicalNoteIcon', 20.00, 'miles', 1, 5, '{\"featured_image\":null,\"banner_text\":\"Experience the nightlife with Toonga\",\"meta_description\":\"Events, clubs, and entertainment through Toonga\",\"social_features\":true,\"reels_enabled\":true}', '2025-10-26 09:31:08', '2025-10-31 08:38:31');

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
(14, 3, 9, 'Spirit Type', 'spirit_type', 'select', '[{\"label\":\"Whisky\",\"value\":\"whisky\"},{\"label\":\"Vodka\",\"value\":\"vodka\"},{\"label\":\"Gin\",\"value\":\"gin\"},{\"label\":\"Rum\",\"value\":\"rum\"},{\"label\":\"Tequila\",\"value\":\"tequila\"},{\"label\":\"Cognac\",\"value\":\"cognac\"}]', 0, 1, 1, '2025-11-03 08:35:55', '2025-11-03 08:35:55'),
(15, 3, 9, 'Country', 'country', 'select', '[{\"label\":\"France\",\"value\":\"fr\"},{\"label\":\"Scotland\",\"value\":\"sc\"},{\"label\":\"USA\",\"value\":\"us\"},{\"label\":\"Ireland\",\"value\":\"ie\"},{\"label\":\"Japan\",\"value\":\"jp\"},{\"label\":\"Mexico\",\"value\":\"mx\"}]', 0, 1, 1, '2025-11-03 08:36:26', '2025-11-03 08:36:26'),
(16, 3, 9, 'ABV', 'abv', 'select', '[\n  {\"label\":\"330ml\",\"value\":\"330\"},\n  {\"label\":\"500ml\",\"value\":\"500\"},\n  {\"label\":\"700ml\",\"value\":\"700\"},\n  {\"label\":\"750ml\",\"value\":\"750\"},\n  {\"label\":\"1L\",\"value\":\"1000\"}\n]\n', 0, 1, 1, '2025-11-03 08:36:51', '2025-11-03 08:36:51'),
(17, 3, 9, 'Age', 'age', 'select', '[{\"label\":\"No Age\",\"value\":\"nas\"},{\"label\":\"8 Years\",\"value\":\"8\"},{\"label\":\"10 Years\",\"value\":\"10\"},{\"label\":\"12 Years\",\"value\":\"12\"},{\"label\":\"18 Years\",\"value\":\"18\"}]', 0, 1, 1, '2025-11-03 08:37:05', '2025-11-03 08:37:05'),
(18, 3, 10, 'Wine Type', 'wine_type', 'select', '[{\"label\":\"Red\",\"value\":\"red\"},{\"label\":\"White\",\"value\":\"white\"},{\"label\":\"Rosé\",\"value\":\"rose\"},{\"label\":\"Sparkling\",\"value\":\"sparkling\"},{\"label\":\"Fortified\",\"value\":\"fortified\"}]', 0, 1, 1, '2025-11-03 08:47:29', '2025-11-03 08:47:29'),
(19, 3, 10, 'Country', 'country', 'select', '[{\"label\":\"France\",\"value\":\"fr\"},{\"label\":\"Italy\",\"value\":\"it\"},{\"label\":\"Spain\",\"value\":\"es\"},{\"label\":\"USA\",\"value\":\"us\"},{\"label\":\"Argentina\",\"value\":\"ar\"},{\"label\":\"Chile\",\"value\":\"cl\"},{\"label\":\"Australia\",\"value\":\"au\"},{\"label\":\"South Africa\",\"value\":\"za\"},{\"label\":\"Germany\",\"value\":\"de\"},{\"label\":\"Portugal\",\"value\":\"pt\"}]', 0, 1, 1, '2025-11-03 08:47:45', '2025-11-03 08:47:45'),
(20, 3, 10, 'Grape Variety', 'grape_variety', 'select', '[{\"label\":\"Cabernet Sauvignon\",\"value\":\"cabernet_sauvignon\"},{\"label\":\"Merlot\",\"value\":\"merlot\"},{\"label\":\"Pinot Noir\",\"value\":\"pinot_noir\"},{\"label\":\"Chardonnay\",\"value\":\"chardonnay\"},{\"label\":\"Sauvignon Blanc\",\"value\":\"sauvignon_blanc\"},{\"label\":\"Syrah / Shiraz\",\"value\":\"syrah_shiraz\"},{\"label\":\"Malbec\",\"value\":\"malbec\"}]', 0, 1, 1, '2025-11-03 08:50:39', '2025-11-03 08:50:39'),
(21, 3, 10, 'Volume', 'volume', 'select', '[{\"label\":\"330ml\",\"value\":\"330\"},{\"label\":\"500ml\",\"value\":\"500\"},{\"label\":\"700ml\",\"value\":\"700\"},{\"label\":\"750ml\",\"value\":\"750\"},{\"label\":\"1L\",\"value\":\"1000\"}]', 0, 1, 1, '2025-11-03 08:51:13', '2025-11-03 08:51:13'),
(23, 3, 10, 'ABV', 'abv', 'select', '[{\"label\":\"8% - 10%\",\"value\":\"8-10\"},{\"label\":\"10% - 12%\",\"value\":\"10-12\"},{\"label\":\"12% - 14%\",\"value\":\"12-14\"},{\"label\":\"14%+\",\"value\":\"14plus\"}]', 0, 1, 1, '2025-11-03 08:53:15', '2025-11-03 08:53:15'),
(24, 3, 11, 'Beer Type', 'beer_type', 'select', '[{\"label\":\"Lager\",\"value\":\"lager\"},{\"label\":\"IPA\",\"value\":\"ipa\"},{\"label\":\"Stout\",\"value\":\"stout\"},{\"label\":\"Pilsner\",\"value\":\"pilsner\"},{\"label\":\"Wheat Beer\",\"value\":\"wheat\"},{\"label\":\"Craft Beer\",\"value\":\"craft\"}]', 0, 1, 1, '2025-11-03 09:25:42', '2025-11-03 09:25:42'),
(25, 3, 11, 'Country', 'country', 'select', '[{\"label\":\"Germany\",\"value\":\"de\"},{\"label\":\"Belgium\",\"value\":\"be\"},{\"label\":\"USA\",\"value\":\"us\"},{\"label\":\"UK\",\"value\":\"uk\"},{\"label\":\"Netherlands\",\"value\":\"nl\"},{\"label\":\"Mexico\",\"value\":\"mx\"}]', 0, 1, 1, '2025-11-03 09:25:53', '2025-11-03 09:25:53'),
(26, 3, 11, 'Volume', 'volume', 'select', '[{\"label\":\"330ml\",\"value\":\"330\"},{\"label\":\"500ml\",\"value\":\"500\"},{\"label\":\"750ml\",\"value\":\"750\"},{\"label\":\"1L\",\"value\":\"1000\"}]', 0, 1, 1, '2025-11-03 09:26:02', '2025-11-03 09:26:02'),
(27, 3, 11, 'ABV', 'abv', 'select', '[{\"label\":\"3% - 4%\",\"value\":\"3-4\"},{\"label\":\"4% - 5%\",\"value\":\"4-5\"},{\"label\":\"5% - 6%\",\"value\":\"5-6\"},{\"label\":\"6%+\",\"value\":\"6plus\"}]', 0, 1, 1, '2025-11-03 09:26:13', '2025-11-03 09:26:13'),
(28, 3, 12, 'RTD Type', 'rtd_type', 'select', '[{\"label\":\"Hard Seltzer\",\"value\":\"seltzer\"},{\"label\":\"Cider\",\"value\":\"cider\"},{\"label\":\"Premixed Cocktail\",\"value\":\"premix\"}]', 0, 1, 1, '2025-11-03 09:27:53', '2025-11-03 09:27:53'),
(29, 3, 12, 'Flavor', 'flavor', 'select', '[{\"label\":\"Lemon\",\"value\":\"lemon\"},{\"label\":\"Berry\",\"value\":\"berry\"},{\"label\":\"Lime\",\"value\":\"lime\"},{\"label\":\"Peach\",\"value\":\"peach\"},{\"label\":\"Mango\",\"value\":\"mango\"}]', 0, 1, 1, '2025-11-03 09:28:11', '2025-11-03 09:28:11'),
(30, 3, 12, 'Volume', 'volume', 'select', '[{\"label\":\"330ml\",\"value\":\"330\"},{\"label\":\"500ml\",\"value\":\"500\"},{\"label\":\"750ml\",\"value\":\"750\"}]', 0, 1, 1, '2025-11-03 09:28:20', '2025-11-03 09:28:20'),
(31, 3, 12, 'ABV', 'abv', 'select', '[{\"label\":\"3% - 5%\",\"value\":\"3-5\"},{\"label\":\"5% - 7%\",\"value\":\"5-7\"},{\"label\":\"7%+\",\"value\":\"7plus\"}]', 0, 1, 1, '2025-11-03 09:28:31', '2025-11-03 09:28:31'),
(32, 3, 13, 'Non Alcoholic Type', 'na_type', 'select', '[{\"label\":\"Zero Beer\",\"value\":\"zero_beer\"},{\"label\":\"Zero Wine\",\"value\":\"zero_wine\"},{\"label\":\"Zero Spirits\",\"value\":\"zero_spirits\"}]', 0, 1, 1, '2025-11-03 09:29:08', '2025-11-03 09:29:08'),
(33, 3, 13, 'Flavor', 'flavor', 'select', '[{\"label\":\"Apple\",\"value\":\"apple\"},{\"label\":\"Berry\",\"value\":\"berry\"},{\"label\":\"Citrus\",\"value\":\"citrus\"},{\"label\":\"Ginger\",\"value\":\"ginger\"},{\"label\":\"Cola\",\"value\":\"cola\"}]', 0, 1, 1, '2025-11-03 09:29:20', '2025-11-03 09:29:20'),
(34, 3, 13, 'Volume', 'volume', 'select', '[{\"label\":\"330ml\",\"value\":\"330\"},{\"label\":\"500ml\",\"value\":\"500\"},{\"label\":\"750ml\",\"value\":\"750\"}]', 0, 1, 1, '2025-11-03 09:29:44', '2025-11-03 09:29:44'),
(35, 3, 9, 'Brand', 'brand', 'select', '[{\"label\":\"Hennessy\",\"value\":\"hennessy\"},{\"label\":\"Jack Daniel\'s\",\"value\":\"jack_daniels\"},{\"label\":\"Johnnie Walker\",\"value\":\"johnnie_walker\"},{\"label\":\"Moët & Chandon\",\"value\":\"moet_chandon\"},{\"label\":\"Smirnoff\",\"value\":\"smirnoff\"},{\"label\":\"Absolut\",\"value\":\"absolut\"},{\"label\":\"Heineken\",\"value\":\"heineken\"},{\"label\":\"Primus\",\"value\":\"primus\"},{\"label\":\"Mützig\",\"value\":\"mutzig\"},{\"label\":\"Skol\",\"value\":\"skol\"},{\"label\":\"Virunga\",\"value\":\"virunga\"},{\"label\":\"Impano Wine\",\"value\":\"impano\"}]', 0, 1, 1, '2025-11-03 09:31:48', '2025-11-03 09:31:48'),
(36, 3, 10, 'Brand', 'brand', 'select', '[{\"label\":\"Hennessy\",\"value\":\"hennessy\"},{\"label\":\"Jack Daniel\'s\",\"value\":\"jack_daniels\"},{\"label\":\"Johnnie Walker\",\"value\":\"johnnie_walker\"},{\"label\":\"Moët & Chandon\",\"value\":\"moet_chandon\"},{\"label\":\"Smirnoff\",\"value\":\"smirnoff\"},{\"label\":\"Absolut\",\"value\":\"absolut\"},{\"label\":\"Heineken\",\"value\":\"heineken\"},{\"label\":\"Primus\",\"value\":\"primus\"},{\"label\":\"Mützig\",\"value\":\"mutzig\"},{\"label\":\"Skol\",\"value\":\"skol\"},{\"label\":\"Virunga\",\"value\":\"virunga\"},{\"label\":\"Impano Wine\",\"value\":\"impano\"}]', 0, 1, 1, '2025-11-03 09:31:48', '2025-11-03 09:31:48'),
(37, 3, 11, 'Brand', 'brand', 'select', '[{\"label\":\"Hennessy\",\"value\":\"hennessy\"},{\"label\":\"Jack Daniel\'s\",\"value\":\"jack_daniels\"},{\"label\":\"Johnnie Walker\",\"value\":\"johnnie_walker\"},{\"label\":\"Moët & Chandon\",\"value\":\"moet_chandon\"},{\"label\":\"Smirnoff\",\"value\":\"smirnoff\"},{\"label\":\"Absolut\",\"value\":\"absolut\"},{\"label\":\"Heineken\",\"value\":\"heineken\"},{\"label\":\"Primus\",\"value\":\"primus\"},{\"label\":\"Mützig\",\"value\":\"mutzig\"},{\"label\":\"Skol\",\"value\":\"skol\"},{\"label\":\"Virunga\",\"value\":\"virunga\"},{\"label\":\"Impano Wine\",\"value\":\"impano\"}]', 0, 1, 1, '2025-11-03 09:31:48', '2025-11-03 09:31:48'),
(38, 3, 12, 'Brand', 'brand', 'select', '[{\"label\":\"Hennessy\",\"value\":\"hennessy\"},{\"label\":\"Jack Daniel\'s\",\"value\":\"jack_daniels\"},{\"label\":\"Johnnie Walker\",\"value\":\"johnnie_walker\"},{\"label\":\"Moët & Chandon\",\"value\":\"moet_chandon\"},{\"label\":\"Smirnoff\",\"value\":\"smirnoff\"},{\"label\":\"Absolut\",\"value\":\"absolut\"},{\"label\":\"Heineken\",\"value\":\"heineken\"},{\"label\":\"Primus\",\"value\":\"primus\"},{\"label\":\"Mützig\",\"value\":\"mutzig\"},{\"label\":\"Skol\",\"value\":\"skol\"},{\"label\":\"Virunga\",\"value\":\"virunga\"},{\"label\":\"Impano Wine\",\"value\":\"impano\"}]', 0, 1, 1, '2025-11-03 09:31:48', '2025-11-03 09:31:48'),
(39, 3, 13, 'Brand', 'brand', 'select', '[{\"label\":\"Hennessy\",\"value\":\"hennessy\"},{\"label\":\"Jack Daniel\'s\",\"value\":\"jack_daniels\"},{\"label\":\"Johnnie Walker\",\"value\":\"johnnie_walker\"},{\"label\":\"Moët & Chandon\",\"value\":\"moet_chandon\"},{\"label\":\"Smirnoff\",\"value\":\"smirnoff\"},{\"label\":\"Absolut\",\"value\":\"absolut\"},{\"label\":\"Heineken\",\"value\":\"heineken\"},{\"label\":\"Primus\",\"value\":\"primus\"},{\"label\":\"Mützig\",\"value\":\"mutzig\"},{\"label\":\"Skol\",\"value\":\"skol\"},{\"label\":\"Virunga\",\"value\":\"virunga\"},{\"label\":\"Impano Wine\",\"value\":\"impano\"}]', 0, 1, 1, '2025-11-03 09:31:48', '2025-11-03 09:31:48'),
(40, 3, 9, 'Packaging', 'packaging', 'select', '[{\"label\":\"Bottle\",\"value\":\"bottle\"},{\"label\":\"Can\",\"value\":\"can\"},{\"label\":\"Box\",\"value\":\"box\"}]', 0, 1, 1, '2025-11-03 09:33:28', '2025-11-03 09:33:28'),
(41, 3, 10, 'Packaging', 'packaging', 'select', '[{\"label\":\"Bottle\",\"value\":\"bottle\"},{\"label\":\"Can\",\"value\":\"can\"},{\"label\":\"Box\",\"value\":\"box\"}]', 0, 1, 1, '2025-11-03 09:33:28', '2025-11-03 09:33:28'),
(42, 3, 11, 'Packaging', 'packaging', 'select', '[{\"label\":\"Bottle\",\"value\":\"bottle\"},{\"label\":\"Can\",\"value\":\"can\"},{\"label\":\"Box\",\"value\":\"box\"}]', 0, 1, 1, '2025-11-03 09:33:28', '2025-11-03 09:33:28'),
(43, 3, 12, 'Packaging', 'packaging', 'select', '[{\"label\":\"Bottle\",\"value\":\"bottle\"},{\"label\":\"Can\",\"value\":\"can\"},{\"label\":\"Box\",\"value\":\"box\"}]', 0, 1, 1, '2025-11-03 09:33:28', '2025-11-03 09:33:28'),
(44, 3, 13, 'Packaging', 'packaging', 'select', '[{\"label\":\"Bottle\",\"value\":\"bottle\"},{\"label\":\"Can\",\"value\":\"can\"},{\"label\":\"Box\",\"value\":\"box\"}]', 0, 1, 1, '2025-11-03 09:33:28', '2025-11-03 09:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `category_featured_products`
--

CREATE TABLE `category_featured_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `order_index` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_featured_products`
--

INSERT INTO `category_featured_products` (`id`, `category_id`, `product_id`, `title`, `description`, `image_url`, `order_index`, `is_active`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(2, 3, 5, NULL, NULL, NULL, 1, 1, NULL, NULL, '2025-11-01 20:11:44', '2025-11-01 20:11:44'),
(3, 3, 2, NULL, NULL, NULL, 2, 1, NULL, NULL, '2025-11-01 20:11:49', '2025-11-01 20:11:49'),
(4, 3, 8, NULL, NULL, NULL, 3, 1, NULL, NULL, '2025-11-02 04:20:35', '2025-11-02 04:20:35'),
(5, 3, 7, NULL, NULL, NULL, 5, 1, NULL, NULL, '2025-11-02 04:20:35', '2025-11-02 04:20:35');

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
(1, 'contract_title', 'VENDOR PARTNERSHIP AGREEMENT', 'Title displayed at the top of the contract', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(2, 'company_name', 'TOONGA', 'Company name for contracts', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(3, 'contract_introduction', 'This Partnership Agreement (\"Agreement\") is entered into between Toonga, a travel and lifestyle platform (\"Company\"), and the Vendor listed below. The Vendor agrees to provide products and/or services through the Toonga platform in accordance with the terms and conditions set forth in this Agreement.', 'Introduction paragraph for the contract', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(4, 'vendor_obligations', 'Provide accurate and up-to-date information about products and services\nHonor all bookings and reservations made through the platform\nMaintain quality standards consistent with the vendor\'s representations\nRespond to customer inquiries and issues in a timely manner\nComply with all applicable laws, regulations, and industry standards\nProvide excellent customer service to all Toonga customers\nNotify Toonga immediately of any changes to business operations that may affect service delivery', 'List of vendor obligations (one per line)', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(5, 'platform_responsibilities', 'Provide a reliable and secure booking platform\nProcess customer payments securely and efficiently\nProvide marketing support to promote vendor services\nOffer customer support for platform-related inquiries\nMaintain platform security and data protection\nProvide regular reporting on bookings and performance metrics', 'List of platform responsibilities (one per line)', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(6, 'payment_terms', 'Commission payments will be made monthly via bank transfer or other agreed-upon method. The Vendor is responsible for providing accurate banking information and maintaining current contact details. Toonga reserves the right to withhold payments in case of disputed transactions, chargebacks, or suspected fraudulent activity until such matters are resolved.', 'Payment terms and conditions', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(7, 'termination_clause', 'Either party may terminate this Agreement with thirty (30) days written notice. Toonga may terminate immediately in case of breach of agreement terms, fraudulent activity, consistent poor customer service, or violation of applicable laws or regulations. Upon termination, all outstanding commissions will be paid according to the regular payment schedule.', 'Contract termination terms', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(8, 'contact_email', 'contracts@toonga.com', 'Contact email for contract questions', '2025-10-26 09:31:02', '2025-10-26 09:31:02');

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
(1, 'RWF', 'RWF', 'Rwandan Franc', 1.0000, 1, 1, '2025-10-26 09:31:08', '2025-10-26 09:31:08'),
(2, 'USD', '$', 'US Dollar', 0.0007, 0, 0, '2025-10-26 09:31:08', '2025-10-26 09:31:08'),
(3, 'EUR', '€', 'Euro', 0.0007, 0, 0, '2025-10-26 09:31:08', '2025-10-26 09:31:08');

-- --------------------------------------------------------

--
-- Table structure for table `email_verification_codes`
--

CREATE TABLE `email_verification_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `code` varchar(6) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_verification_codes`
--

INSERT INTO `email_verification_codes` (`id`, `email`, `code`, `expires_at`, `used`, `created_at`, `updated_at`) VALUES
(1, 'josue@tele10group.com', '016481', '2025-10-31 06:13:16', 0, '2025-10-31 06:03:16', '2025-10-31 06:03:16'),
(2, 'josue@tele10group.com', '142678', '2025-10-31 06:13:30', 0, '2025-10-31 06:03:30', '2025-10-31 06:03:30'),
(3, 'josue@tele10group.com', '011884', '2025-10-31 06:13:39', 0, '2025-10-31 06:03:39', '2025-10-31 06:03:39'),
(4, 'josue@tele10group.com', '098979', '2025-10-31 06:13:46', 0, '2025-10-31 06:03:46', '2025-10-31 06:03:46'),
(5, 'josue@tele10group.com', '179476', '2025-10-31 06:14:03', 0, '2025-10-31 06:04:03', '2025-10-31 06:04:03'),
(6, 'josue@tele10group.com', '010761', '2025-10-31 06:14:11', 0, '2025-10-31 06:04:11', '2025-10-31 06:04:11'),
(7, 'josue@tele10group.com', '165691', '2025-10-31 06:14:19', 0, '2025-10-31 06:04:19', '2025-10-31 06:04:19'),
(8, 'josue@tele10group.com', '385689', '2025-10-31 06:14:27', 0, '2025-10-31 06:04:27', '2025-10-31 06:04:27'),
(9, 'josue@tele10group.com', '966049', '2025-10-31 06:14:44', 0, '2025-10-31 06:04:44', '2025-10-31 06:04:44'),
(10, 'josue@tele10group.com', '645021', '2025-10-31 06:14:52', 0, '2025-10-31 06:04:52', '2025-10-31 06:04:52'),
(11, 'josue@tele10group.com', '467417', '2025-10-31 06:15:00', 0, '2025-10-31 06:05:00', '2025-10-31 06:05:00'),
(12, 'josue@tele10group.com', '110652', '2025-10-31 06:15:08', 0, '2025-10-31 06:05:08', '2025-10-31 06:05:08'),
(13, 'josue@tele10group.com', '880237', '2025-10-31 06:15:15', 0, '2025-10-31 06:05:15', '2025-10-31 06:05:15'),
(14, 'josue@tele10group.com', '847551', '2025-10-31 06:15:28', 0, '2025-10-31 06:05:29', '2025-10-31 06:05:29'),
(15, 'josue@tele10group.com', '003936', '2025-10-31 06:15:36', 0, '2025-10-31 06:05:36', '2025-10-31 06:05:36'),
(16, 'josue@tele10group.com', '549501', '2025-10-31 06:15:45', 0, '2025-10-31 06:05:45', '2025-10-31 06:05:45'),
(17, 'josue@tele10group.com', '191873', '2025-10-31 06:15:52', 0, '2025-10-31 06:05:52', '2025-10-31 06:05:52'),
(18, 'josue@tele10group.com', '435182', '2025-10-31 06:15:59', 0, '2025-10-31 06:05:59', '2025-10-31 06:05:59'),
(19, 'josue@tele10group.com', '945135', '2025-10-31 06:16:06', 0, '2025-10-31 06:06:06', '2025-10-31 06:06:06'),
(20, 'josue@tele10group.com', '925723', '2025-10-31 06:16:13', 0, '2025-10-31 06:06:13', '2025-10-31 06:06:13'),
(21, 'josue@tele10group.com', '896458', '2025-10-31 06:16:20', 0, '2025-10-31 06:06:20', '2025-10-31 06:06:20'),
(22, 'josue@tele10group.com', '116394', '2025-10-31 06:16:28', 0, '2025-10-31 06:06:28', '2025-10-31 06:06:28'),
(23, 'josue@tele10group.com', '247703', '2025-10-31 06:16:35', 0, '2025-10-31 06:06:35', '2025-10-31 06:06:35'),
(24, 'josue@tele10group.com', '302061', '2025-10-31 06:16:42', 0, '2025-10-31 06:06:42', '2025-10-31 06:06:42'),
(25, 'josue@tele10group.com', '369693', '2025-10-31 06:16:50', 0, '2025-10-31 06:06:50', '2025-10-31 06:06:50'),
(26, 'octavenocta@gmail.com', '324061', '2025-11-02 15:12:06', 1, '2025-11-02 13:09:07', '2025-11-02 13:12:06');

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

--
-- Dumping data for table `failed_jobs`
--

INSERT INTO `failed_jobs` (`id`, `uuid`, `connection`, `queue`, `payload`, `exception`, `failed_at`) VALUES
(1, 'b3c1a540-ac45-4d17-b7ab-ba4ee8de2ff2', 'database', 'payments', '{\"uuid\":\"b3c1a540-ac45-4d17-b7ab-ba4ee8de2ff2\",\"displayName\":\"App\\\\Jobs\\\\RewardMilesForOrder\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RewardMilesForOrder\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\RewardMilesForOrder\\\":4:{s:37:\\\"\\u0000App\\\\Jobs\\\\RewardMilesForOrder\\u0000orderId\\\";i:12;s:40:\\\"\\u0000App\\\\Jobs\\\\RewardMilesForOrder\\u0000amountPaid\\\";d:2000;s:43:\\\"\\u0000App\\\\Jobs\\\\RewardMilesForOrder\\u0000milesOverride\\\";i:1;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761697941,\"delay\":null}', 'PDOException: SQLSTATE[22001]: String data, right truncated: 1406 Data too long for column \'currency\' at row 1 in C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\MySqlConnection.php:53\nStack trace:\n#0 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\MySqlConnection.php(53): PDOStatement->execute()\n#1 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Connection.php(811): Illuminate\\Database\\MySqlConnection->Illuminate\\Database\\{closure}(\'insert into `pa...\', Array)\n#2 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Connection.php(778): Illuminate\\Database\\Connection->runQueryCallback(\'insert into `pa...\', Array, Object(Closure))\n#3 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\MySqlConnection.php(42): Illuminate\\Database\\Connection->run(\'insert into `pa...\', Array, Object(Closure))\n#4 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Query\\Processors\\MySqlProcessor.php(35): Illuminate\\Database\\MySqlConnection->insert(\'insert into `pa...\', Array, \'id\')\n#5 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Query\\Builder.php(3853): Illuminate\\Database\\Query\\Processors\\MySqlProcessor->processInsertGetId(Object(Illuminate\\Database\\Query\\Builder), \'insert into `pa...\', Array, \'id\')\n#6 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Builder.php(2235): Illuminate\\Database\\Query\\Builder->insertGetId(Array, \'id\')\n#7 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(1436): Illuminate\\Database\\Eloquent\\Builder->__call(\'insertGetId\', Array)\n#8 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(1401): Illuminate\\Database\\Eloquent\\Model->insertAndSetId(Object(Illuminate\\Database\\Eloquent\\Builder), Array)\n#9 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(1240): Illuminate\\Database\\Eloquent\\Model->performInsert(Object(Illuminate\\Database\\Eloquent\\Builder))\n#10 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Builder.php(1219): Illuminate\\Database\\Eloquent\\Model->save()\n#11 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Support\\helpers.php(390): Illuminate\\Database\\Eloquent\\Builder->Illuminate\\Database\\Eloquent\\{closure}(Object(App\\Models\\Payment))\n#12 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Builder.php(1218): tap(Object(App\\Models\\Payment), Object(Closure))\n#13 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Support\\Traits\\ForwardsCalls.php(23): Illuminate\\Database\\Eloquent\\Builder->create(Array)\n#14 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(2540): Illuminate\\Database\\Eloquent\\Model->forwardCallTo(Object(Illuminate\\Database\\Eloquent\\Builder), \'create\', Array)\n#15 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(2556): Illuminate\\Database\\Eloquent\\Model->__call(\'create\', Array)\n#16 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\app\\Jobs\\RewardMilesForOrder.php(51): Illuminate\\Database\\Eloquent\\Model::__callStatic(\'create\', Array)\n#17 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RewardMilesForOrder->handle(Object(App\\Services\\MilesService))\n#18 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#19 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#20 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#21 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#22 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(129): Illuminate\\Container\\Container->call(Array)\n#23 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->Illuminate\\Bus\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#24 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#25 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(133): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#26 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(134): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RewardMilesForOrder), false)\n#27 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->Illuminate\\Queue\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#28 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#29 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(127): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#30 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(68): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RewardMilesForOrder))\n#31 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#32 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(451): Illuminate\\Queue\\Jobs\\Job->fire()\n#33 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(401): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#34 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(187): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#35 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(148): Illuminate\\Queue\\Worker->daemon(\'database\', \'payments\', Object(Illuminate\\Queue\\WorkerOptions))\n#36 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(131): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'payments\')\n#37 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#38 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#39 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#40 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#41 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#42 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(211): Illuminate\\Container\\Container->call(Array)\n#43 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Command\\Command.php(318): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#44 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(180): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#45 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Application.php(1110): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#46 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Application.php(359): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#47 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Application.php(194): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#48 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(197): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#49 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1235): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#50 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#51 {main}\n\nNext Illuminate\\Database\\QueryException: SQLSTATE[22001]: String data, right truncated: 1406 Data too long for column \'currency\' at row 1 (Connection: mysql, SQL: insert into `payments` (`payment_type`, `user_id`, `order_id`, `amount`, `currency`, `status`, `description`, `metadata`, `reference_number`, `processed_at`, `updated_at`, `created_at`) values (cashback, 1, 12, 1, MILES, completed, Miles reward for order SIM-20251029-IS8AU, {\"miles_earned\":1,\"amount_paid\":2000,\"miles_override\":1}, TMP-fc5185e1-ec02-4238-b264-24fba8463565, 2025-10-29 00:51:45, 2025-10-29 00:51:45, 2025-10-29 00:51:45)) in C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Connection.php:824\nStack trace:\n#0 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Connection.php(778): Illuminate\\Database\\Connection->runQueryCallback(\'insert into `pa...\', Array, Object(Closure))\n#1 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\MySqlConnection.php(42): Illuminate\\Database\\Connection->run(\'insert into `pa...\', Array, Object(Closure))\n#2 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Query\\Processors\\MySqlProcessor.php(35): Illuminate\\Database\\MySqlConnection->insert(\'insert into `pa...\', Array, \'id\')\n#3 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Query\\Builder.php(3853): Illuminate\\Database\\Query\\Processors\\MySqlProcessor->processInsertGetId(Object(Illuminate\\Database\\Query\\Builder), \'insert into `pa...\', Array, \'id\')\n#4 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Builder.php(2235): Illuminate\\Database\\Query\\Builder->insertGetId(Array, \'id\')\n#5 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(1436): Illuminate\\Database\\Eloquent\\Builder->__call(\'insertGetId\', Array)\n#6 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(1401): Illuminate\\Database\\Eloquent\\Model->insertAndSetId(Object(Illuminate\\Database\\Eloquent\\Builder), Array)\n#7 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(1240): Illuminate\\Database\\Eloquent\\Model->performInsert(Object(Illuminate\\Database\\Eloquent\\Builder))\n#8 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Builder.php(1219): Illuminate\\Database\\Eloquent\\Model->save()\n#9 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Support\\helpers.php(390): Illuminate\\Database\\Eloquent\\Builder->Illuminate\\Database\\Eloquent\\{closure}(Object(App\\Models\\Payment))\n#10 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Builder.php(1218): tap(Object(App\\Models\\Payment), Object(Closure))\n#11 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Support\\Traits\\ForwardsCalls.php(23): Illuminate\\Database\\Eloquent\\Builder->create(Array)\n#12 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(2540): Illuminate\\Database\\Eloquent\\Model->forwardCallTo(Object(Illuminate\\Database\\Eloquent\\Builder), \'create\', Array)\n#13 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Eloquent\\Model.php(2556): Illuminate\\Database\\Eloquent\\Model->__call(\'create\', Array)\n#14 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\app\\Jobs\\RewardMilesForOrder.php(51): Illuminate\\Database\\Eloquent\\Model::__callStatic(\'create\', Array)\n#15 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RewardMilesForOrder->handle(Object(App\\Services\\MilesService))\n#16 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#17 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#18 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#19 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#20 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(129): Illuminate\\Container\\Container->call(Array)\n#21 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->Illuminate\\Bus\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#22 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#23 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(133): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#24 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(134): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RewardMilesForOrder), false)\n#25 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->Illuminate\\Queue\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#26 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(App\\Jobs\\RewardMilesForOrder))\n#27 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(127): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#28 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(68): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RewardMilesForOrder))\n#29 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#30 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(451): Illuminate\\Queue\\Jobs\\Job->fire()\n#31 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(401): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#32 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(187): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#33 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(148): Illuminate\\Queue\\Worker->daemon(\'database\', \'payments\', Object(Illuminate\\Queue\\WorkerOptions))\n#34 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(131): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'payments\')\n#35 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#36 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#37 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#38 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#39 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#40 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(211): Illuminate\\Container\\Container->call(Array)\n#41 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Command\\Command.php(318): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#42 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(180): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#43 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Application.php(1110): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#44 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Application.php(359): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#45 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\symfony\\console\\Application.php(194): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#46 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(197): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#47 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1235): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#48 C:\\Users\\Joshua\\Desktop\\777\\toonga_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#49 {main}', '2025-10-28 22:51:45');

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(9, 'payments', '{\"uuid\":\"9ebc8873-cc27-4c08-b0af-a37f6fb24763\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:25;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761727221,\"delay\":null}', 0, NULL, 1761727221, 1761727221),
(10, 'payments', '{\"uuid\":\"64246b63-2fab-4c58-acce-c00ad576ea55\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:26;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761727221,\"delay\":null}', 0, NULL, 1761727221, 1761727221),
(11, 'payments', '{\"uuid\":\"5ee9df32-3484-4dc2-8dbd-1aa8309b2504\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:29;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761781567,\"delay\":null}', 0, NULL, 1761781567, 1761781567),
(12, 'payments', '{\"uuid\":\"40f47d4d-f531-4529-933a-c121fc82ef08\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:30;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761781567,\"delay\":null}', 0, NULL, 1761781567, 1761781567),
(13, 'payments', '{\"uuid\":\"b27bcdbf-6fbe-4e7b-ba3e-3ad6aa602614\",\"displayName\":\"App\\\\Jobs\\\\RewardMilesForOrder\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RewardMilesForOrder\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\RewardMilesForOrder\\\":4:{s:37:\\\"\\u0000App\\\\Jobs\\\\RewardMilesForOrder\\u0000orderId\\\";i:17;s:40:\\\"\\u0000App\\\\Jobs\\\\RewardMilesForOrder\\u0000amountPaid\\\";d:10000;s:43:\\\"\\u0000App\\\\Jobs\\\\RewardMilesForOrder\\u0000milesOverride\\\";i:5;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761781567,\"delay\":null}', 0, NULL, 1761781567, 1761781567),
(14, 'payments', '{\"uuid\":\"8e6a8779-94e0-407a-b038-9ae9b2c61f7d\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:32;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761785081,\"delay\":null}', 0, NULL, 1761785081, 1761785081),
(15, 'payments', '{\"uuid\":\"a288f023-d4d3-4d53-957a-27e030b0adca\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:33;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761785081,\"delay\":null}', 0, NULL, 1761785081, 1761785081),
(16, 'payments', '{\"uuid\":\"492a7907-92d9-4596-9cce-6bab58af922e\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:36;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761811780,\"delay\":null}', 0, NULL, 1761811780, 1761811780),
(17, 'payments', '{\"uuid\":\"4a5f4ddf-a8c6-4e6c-854f-acdc9bee60fb\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:37;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761811780,\"delay\":null}', 0, NULL, 1761811780, 1761811780),
(18, 'payments', '{\"uuid\":\"0e965b1f-ebd4-4a6e-ac89-aad1d323eb44\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:40;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761813265,\"delay\":null}', 0, NULL, 1761813265, 1761813265),
(19, 'payments', '{\"uuid\":\"b9729c61-4eeb-4429-9bf4-f6bc8d08ec68\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:41;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761813265,\"delay\":null}', 0, NULL, 1761813265, 1761813265),
(20, 'payments', '{\"uuid\":\"9f51c8d5-8786-4619-b35b-a87a572ee4e0\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:44;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761813871,\"delay\":null}', 0, NULL, 1761813871, 1761813871),
(21, 'payments', '{\"uuid\":\"a31b22ac-1d8d-45d0-8dc7-823caea3e3e6\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:45;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761813871,\"delay\":null}', 0, NULL, 1761813871, 1761813871),
(22, 'payments', '{\"uuid\":\"c391b0e2-532a-4430-9be3-35f1a13542a5\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:48;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761813874,\"delay\":null}', 0, NULL, 1761813874, 1761813874),
(23, 'payments', '{\"uuid\":\"bde11688-5dc7-4b05-882a-92b7a119fdfe\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:49;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761813874,\"delay\":null}', 0, NULL, 1761813874, 1761813874),
(24, 'payments', '{\"uuid\":\"e29111b6-1af0-471d-b798-598ae46a5589\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:52;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761814250,\"delay\":null}', 0, NULL, 1761814250, 1761814250),
(25, 'payments', '{\"uuid\":\"8a3c5b95-1b06-4eef-abac-71ab20fe4f7e\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:53;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761814250,\"delay\":null}', 0, NULL, 1761814250, 1761814250),
(26, 'payments', '{\"uuid\":\"b2a2eefb-3b8f-41f4-b5e5-7df112325351\",\"displayName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessVendorPayout\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\ProcessVendorPayout\\\":2:{s:39:\\\"\\u0000App\\\\Jobs\\\\ProcessVendorPayout\\u0000paymentId\\\";i:56;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761815830,\"delay\":null}', 0, NULL, 1761815830, 1761815830),
(27, 'payments', '{\"uuid\":\"35ae4beb-60ea-4819-9262-409b64ce1853\",\"displayName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\ProcessCashbackPayout\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\ProcessCashbackPayout\\\":2:{s:41:\\\"\\u0000App\\\\Jobs\\\\ProcessCashbackPayout\\u0000paymentId\\\";i:57;s:5:\\\"queue\\\";s:8:\\\"payments\\\";}\"},\"createdAt\":1761815830,\"delay\":null}', 0, NULL, 1761815830, 1761815830);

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
(26, '2025_10_15_000001_add_rewards_fields_to_products_table', 1),
(27, '2025_10_15_000002_add_default_rewards_settings', 1),
(28, '2025_10_15_081323_update_products_table_separate_approval_and_status', 1),
(29, '2025_10_15_085231_fix_missing_contract_signed_at', 1),
(30, '2025_10_15_213251_create_payments_table', 1),
(31, '2025_10_15_213301_create_payment_transactions_table', 1),
(32, '2025_10_15_213315_create_commission_payments_table', 1),
(33, '2025_10_16_075243_update_miles_transactions_for_batch_tracking', 1),
(34, '2025_10_17_000000_create_ads_table', 1),
(35, '2025_10_17_000001_create_social_media_table', 1),
(36, '2025_10_20_000001_create_attributes_table', 1),
(37, '2025_10_20_000002_create_attribute_options_table', 1),
(38, '2025_10_20_000003_create_product_attribute_values_table', 1),
(39, '2025_10_20_000006_drop_parent_fk_and_column', 1),
(40, '2025_10_20_000008_create_top_level_categories_table', 1),
(41, '2025_10_20_000009_create_subcategories_table', 1),
(42, '2025_10_20_000010_add_subcategory_id_to_attributes_table', 1),
(43, '2025_10_20_000010_add_subcategory_id_to_products_table', 1),
(44, '2025_10_20_000011_create_category_attributes_table', 1),
(45, '2025_10_20_000012_add_category_attributes_to_products_table', 1),
(46, '2025_10_21_000001_create_product_media_table', 1),
(47, '2025_10_21_000002_create_reels_table', 1),
(48, '2025_10_21_000003_create_reel_likes_table', 1),
(49, '2025_10_21_000004_create_reel_comments_table', 1),
(50, '2025_10_21_000005_create_reel_saves_table', 1),
(51, '2025_10_21_000013_create_product_attribute_values_table', 1),
(52, '2025_10_21_000014_add_reels_extra_columns', 1),
(53, '2025_10_21_000015_make_reels_vendor_nullable', 1),
(54, '2025_10_21_000016_expand_reels_video_type_enum', 1),
(55, '2025_10_21_000017_add_is_active_to_ads_table', 1),
(56, '2025_10_21_000018_add_views_to_reels_table', 1),
(57, '2025_10_21_000019_create_reel_views_table', 1),
(58, '2025_10_22_000101_add_value_json_to_product_attribute_values', 1),
(59, '2025_10_22_000102_add_unique_index_on_products_slug', 1),
(60, '2025_10_22_000103_add_indexes_to_product_attribute_values', 1),
(61, '2025_10_22_000200_add_user_id_to_vendors_table', 1),
(62, '2025_10_22_000201_enforce_user_id_not_null_and_unique_on_vendors', 1),
(63, '2025_10_23_061135_add_description_to_reels_table', 1),
(64, '2025_10_23_075728_create_email_verification_codes_table', 1),
(65, '2025_10_23_075810_add_oauth_and_profile_fields_to_users_table', 1),
(66, '2025_10_23_104213_create_personal_access_tokens_table', 1),
(67, '2025_10_23_124357_create_personal_access_tokens_if_missing', 1),
(68, '2025_10_26_114026_add_product_status_to_products_table', 2),
(69, '2025_10_26_000001_add_product_approval_columns', 3),
(70, '2025_10_26_150000_create_user_payment_methods_table', 3),
(71, '2025_10_28_120000_fix_user_payment_methods_table', 4),
(72, '2025_10_28_121500_add_payment_fields_user_payment_methods', 5),
(73, '2025_10_28_122500_create_user_momo_accounts_table', 6),
(74, '2025_10_28_122510_create_user_bank_accounts_table', 6),
(75, '2025_10_28_122520_create_user_cards_table', 6),
(76, '2025_10_28_000000_create_user_addresses_table', 7),
(77, '2025_10_29_090000_add_payment_fields_to_orders_table', 8),
(78, '2025_10_29_101000_create_payment_status_logs_table', 9),
(79, '2025_10_29_120000_add_cashback_amount_to_orders_table', 10),
(80, '2025_10_30_000000_add_cashback_fields_to_products_table', 11),
(81, '2025_10_30_000001_update_products_status_enum', 12),
(82, '2025_10_30_000002_update_product_status_enum', 12),
(83, '2025_10_31_000100_create_category_featured_products_table', 13),
(84, '2025_11_01_210000_create_vendor_momo_accounts_table', 14),
(85, '2025_11_02_000001_add_logo_to_vendors_table', 15),
(86, '2025_11_03_075830_update_subcategories_category_fk', 16),
(87, '2025_11_03_080559_update_product_attribute_values_attribute_fk', 17),
(88, '2025_11_03_081435_update_category_attributes_slug_unique_index', 18),
(89, '2025_11_09_000001_create_vendor_follows_table', 19),
(90, '2025_11_09_000002_create_reel_products_table', 20),
(91, '2025_11_09_010000_add_product_id_to_reel_products_table', 21),
(92, '2025_11_09_120000_create_accountant_access_requests_table', 22);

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
(1, 1, 'batch_20251029_DMEJgiUt', 'earned', 1.00, 1.00, 1.00, 'order', 12, 'Cashback miles for order SIM-20251029-IS8AU', '2026-10-29', 0, '2025-10-28 22:51:45', '2025-10-28 22:51:45'),
(2, 3, 'batch_20251030_cpDGYlPg', 'earned', 2.00, 2.00, 2.00, 'order', 21, 'Miles reward for order SIM-20251030-R4JEK', '2026-10-30', 0, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(3, 3, 'batch_20251030_QsddWvfd', 'earned', 2.00, 2.00, 4.00, 'order', 22, 'Miles reward for order SIM-20251030-FKCJZ', '2026-10-30', 0, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(4, 3, 'batch_20251030_ROZiodm2', 'earned', 5.00, 5.00, 9.00, 'order', 23, 'Miles reward for order SIM-20251030-CYUX3', '2026-10-30', 0, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(5, 3, 'batch_20251030_v8tBPQnr', 'earned', 10.00, 10.00, 19.00, 'order', 24, 'Miles reward for order SIM-20251030-MVAKO', '2026-10-30', 0, '2025-10-30 07:17:10', '2025-10-30 07:17:10');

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
  `currency_id` bigint(20) UNSIGNED DEFAULT NULL,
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
  `cashback_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_transaction_id` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `billing_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`billing_address`)),
  `shipping_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`shipping_address`)),
  `notes` text DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `vendor_id`, `category_id`, `currency_id`, `subtotal`, `tax_amount`, `shipping_amount`, `discount_amount`, `total_amount`, `commission_rate`, `commission_amount`, `vendor_amount`, `toonga_amount`, `reward_type`, `reward_amount`, `cashback_amount`, `status`, `payment_status`, `payment_method`, `payment_transaction_id`, `payment_reference`, `billing_address`, `shipping_address`, `notes`, `shipped_at`, `delivered_at`, `created_at`, `updated_at`) VALUES
(3, 'ORD-20251028-6CJSWS', 3, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'miles', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-28 19:56:11', '2025-10-28 19:56:11'),
(4, 'ORD-20251028-OJ36WJ', 3, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'miles', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-28 20:11:00', '2025-10-28 20:11:00'),
(5, 'ORD-20251028-SU609R', 3, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'miles', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-28 21:19:57', '2025-10-28 21:19:57'),
(6, 'ORD-20251028-FSP2DN', 3, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'miles', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-28 21:26:23', '2025-10-28 21:26:23'),
(7, 'ORD-20251028-Z7L5RT', 3, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'miles', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-28 21:50:08', '2025-10-28 21:50:08'),
(8, 'SIM-20251029-U2SE6', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 9.00, 0.00, 1000.00, 0.00, 'none', 0.00, 0.00, 'pending', 'paid', 'mobile_money', 'SIM-c65e60ed-28dc-4110-9b67-1f1cc83ff836', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', 'test', NULL, NULL, '2025-10-28 22:12:00', '2025-10-28 22:12:01'),
(9, 'SIM-20251029-OE713', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 9.00, 0.00, 1000.00, 0.00, 'none', 0.00, 0.00, 'pending', 'paid', 'mobile_money', 'SIM-4a458642-6b3c-4bd2-bda1-59661123d5e7', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', '1', NULL, NULL, '2025-10-28 22:19:55', '2025-10-28 22:19:55'),
(10, 'SIM-20251029-LNWJX', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 9.00, 0.00, 1000.00, 0.00, 'none', 0.00, 0.00, 'pending', 'paid', 'mobile_money', 'SIM-fafa7e4a-c9be-4ae3-8b85-15400e38458b', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', '1', NULL, NULL, '2025-10-28 22:22:37', '2025-10-28 22:22:37'),
(11, 'SIM-20251029-UXYVL', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 9.00, 90.00, 910.00, 70.00, 'cashback', 0.00, 20.00, 'pending', 'paid', 'mobile_money', 'SIM-de1c096e-5cb3-48ce-8eac-31ee586e65ef', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', 'wew', NULL, NULL, '2025-10-28 22:29:55', '2025-10-28 22:29:55'),
(12, 'SIM-20251029-IS8AU', 1, 1, 3, NULL, 2000.00, 0.00, 0.00, 0.00, 2000.00, 10.00, 200.00, 1800.00, 160.00, 'miles', 1.00, 40.00, 'pending', 'paid', 'mobile_money', 'SIM-92e319fc-7a8b-445d-aa7a-8ee21551227f', NULL, '{\"name\":\"Test User\",\"email\":\"test@example.com\",\"phone\":null}', '{\"name\":\"Test User\",\"phone\":null}', NULL, NULL, NULL, '2025-10-28 22:32:17', '2025-10-28 22:32:20'),
(13, 'SIM-20251029-RHV3L', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 10.00, 100.00, 900.00, 80.00, 'cashback', 0.00, 20.00, 'pending', 'paid', 'mobile_money', 'SIM-b0f2d1cf-e2eb-4c99-9eba-bb998efe1297', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', '1', NULL, NULL, '2025-10-28 22:50:42', '2025-10-28 22:50:43'),
(14, 'ORD-20251029-WRDM0W', 3, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'cashback', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-29 06:36:27', '2025-10-29 06:36:27'),
(15, 'SIM-20251029-1IKLF', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 10.00, 100.00, 900.00, 80.00, 'cashback', 0.00, 20.00, 'pending', 'paid', 'mobile_money', 'SIM-3db5b960-128b-4a83-b1b7-0274a98a8c4f', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-29 06:40:20', '2025-10-29 06:40:21'),
(16, 'ORD-20251029-ECVEQQ', 1, 1, 3, 1, 1000.00, 0.00, 0.00, 0.00, 1000.00, 15.00, 0.00, 0.00, 0.00, 'cashback', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Test User\",\"email\":\"test@example.com\",\"phone\":null}', '{\"name\":\"Test User\",\"phone\":null}', NULL, NULL, NULL, '2025-10-29 09:08:10', '2025-10-29 09:08:10'),
(17, 'ORD-20251029-OSHPTV', 1, 1, 3, 1, 10000.00, 0.00, 0.00, 0.00, 10000.00, 15.00, 1500.00, 8500.00, 1300.00, 'miles', 5.00, 200.00, 'pending', 'paid', 'mobile_money', '0a43de99-6cb2-4c01-b9cb-09cc323cf1ca', NULL, '{\"name\":\"Test User\",\"email\":\"test@example.com\",\"phone\":null}', '{\"name\":\"Test User\",\"phone\":null}', NULL, NULL, NULL, '2025-10-29 21:46:04', '2025-10-29 23:08:58'),
(18, 'SIM-20251030-FQ0SA', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 10.00, 100.00, 900.00, 80.00, 'cashback', 0.00, 20.00, 'pending', 'paid', 'mobile_money', 'SIM-98b29364-6a36-48f6-a7cc-1d116c38a6ed', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', '1', NULL, NULL, '2025-10-29 22:44:41', '2025-10-29 23:09:00'),
(19, 'SIM-20251030-RNQIS', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 10.00, 100.00, 900.00, 80.00, 'cashback', 0.00, 20.00, 'pending', 'paid', 'mobile_money', 'SIM-b18f886c-1e06-4d67-8f6c-7237577c29c8', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', '10', NULL, NULL, '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(20, 'SIM-20251030-WAHQI', 3, 1, 3, NULL, 1000.00, 0.00, 0.00, 0.00, 1000.00, 10.00, 100.00, 900.00, 80.00, 'cashback', 0.00, 20.00, 'pending', 'paid', 'mobile_money', 'SIM-7e976547-3e2e-4ad0-b55e-944363df8667', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(21, 'SIM-20251030-R4JEK', 3, 1, 3, NULL, 5000.00, 0.00, 0.00, 0.00, 5000.00, 10.00, 500.00, 4500.00, 400.00, 'miles', 2.00, 100.00, 'pending', 'paid', 'mobile_money', 'SIM-5a9e4d8f-bb30-4230-a14e-1dd3af9287ec', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(22, 'SIM-20251030-FKCJZ', 3, 1, 3, NULL, 5000.00, 0.00, 0.00, 0.00, 5000.00, 10.00, 500.00, 4500.00, 400.00, 'miles', 2.00, 100.00, 'pending', 'paid', 'mobile_money', 'SIM-0227dcd8-0293-45ab-8b8f-e03eceeb24b1', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(23, 'SIM-20251030-CYUX3', 3, 1, 3, NULL, 10000.00, 0.00, 0.00, 0.00, 10000.00, 10.00, 1000.00, 9000.00, 800.00, 'miles', 5.00, 200.00, 'pending', 'paid', 'mobile_money', 'SIM-1a26e6c2-c7ad-4524-b8af-00b610de4933', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(24, 'SIM-20251030-MVAKO', 3, 1, 3, NULL, 10000.00, 0.00, 0.00, 0.00, 10000.00, 10.00, 1000.00, 9000.00, 800.00, 'miles', 10.00, 200.00, 'pending', 'paid', 'mobile_money', 'SIM-e9eff476-04c1-42ef-85b0-822f0ed6be8a', NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', '1', NULL, NULL, '2025-10-30 07:17:09', '2025-10-30 07:17:10'),
(25, 'ORD-20251102-QW2FSN', 3, 1, 3, 1, 3001.00, 0.00, 0.00, 0.00, 3001.00, 10.00, 0.00, 0.00, 0.00, 'cashback', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-11-02 06:38:31', '2025-11-02 06:38:31'),
(26, 'ORD-20251102-PIGRXQ', 3, 1, 3, 1, 10000.00, 0.00, 0.00, 0.00, 10000.00, 10.00, 0.00, 0.00, 0.00, 'cashback', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Mugiraneza Josue\",\"email\":\"josueasik@gmail.com\",\"phone\":null}', '{\"name\":\"Mugiraneza Josue\",\"phone\":null}', NULL, NULL, NULL, '2025-11-02 12:06:38', '2025-11-02 12:06:38'),
(27, 'ORD-20251102-FMIY9R', 5, 1, 3, 1, 10000.00, 0.00, 0.00, 0.00, 10000.00, 10.00, 0.00, 0.00, 0.00, 'cashback', 0.00, 0.00, 'pending', 'pending', 'mobile_money', NULL, NULL, '{\"name\":\"Byiringi\",\"email\":\"octavenocta@gmail.com\",\"phone\":null}', '{\"name\":\"Byiringi\",\"phone\":null}', NULL, NULL, NULL, '2025-11-02 15:37:32', '2025-11-02 15:37:32');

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

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_sku`, `price`, `quantity`, `total`, `created_at`, `updated_at`) VALUES
(3, 3, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 19:56:11', '2025-10-28 19:56:11'),
(4, 4, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 20:11:00', '2025-10-28 20:11:00'),
(5, 5, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 21:19:57', '2025-10-28 21:19:57'),
(6, 6, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 21:26:23', '2025-10-28 21:26:23'),
(7, 7, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 21:50:08', '2025-10-28 21:50:08'),
(8, 8, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 22:12:00', '2025-10-28 22:12:00'),
(9, 9, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 22:19:55', '2025-10-28 22:19:55'),
(10, 10, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 22:22:37', '2025-10-28 22:22:37'),
(11, 11, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 22:29:55', '2025-10-28 22:29:55'),
(12, 12, 2, 'Amstel', NULL, 1000.00, 2, 2000.00, '2025-10-28 22:32:17', '2025-10-28 22:32:17'),
(13, 13, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-28 22:50:42', '2025-10-28 22:50:42'),
(14, 14, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-29 06:36:27', '2025-10-29 06:36:27'),
(15, 15, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-29 06:40:20', '2025-10-29 06:40:20'),
(16, 16, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-29 09:08:10', '2025-10-29 09:08:10'),
(17, 17, 7, 'Phone', NULL, 10000.00, 1, 10000.00, '2025-10-29 21:46:04', '2025-10-29 21:46:04'),
(18, 18, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(19, 19, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(20, 20, 2, 'Amstel', NULL, 1000.00, 1, 1000.00, '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(21, 21, 2, 'Amstel', NULL, 1000.00, 5, 5000.00, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(22, 22, 2, 'Amstel', NULL, 1000.00, 5, 5000.00, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(23, 23, 2, 'Amstel', NULL, 1000.00, 10, 10000.00, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(24, 24, 2, 'Amstel', NULL, 1000.00, 10, 10000.00, '2025-10-30 07:17:09', '2025-10-30 07:17:09'),
(25, 25, 8, 'Mohitoo', 'Mohito', 1000.00, 2, 2000.00, '2025-11-02 06:38:31', '2025-11-02 06:38:31'),
(26, 25, 6, 'test assds', NULL, 1000.00, 1, 1000.00, '2025-11-02 06:38:31', '2025-11-02 06:38:31'),
(27, 25, 5, 'Coffe', NULL, 1.00, 1, 1.00, '2025-11-02 06:38:31', '2025-11-02 06:38:31'),
(28, 26, 7, 'Phone', NULL, 10000.00, 1, 10000.00, '2025-11-02 12:06:38', '2025-11-02 12:06:38'),
(29, 27, 7, 'Phone', NULL, 10000.00, 1, 10000.00, '2025-11-02 15:37:32', '2025-11-02 15:37:32');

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

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('josue@tele10group.com', '$2y$12$Tu/eKGdTOCQ4X58Ia4vGYuBs9qboAqA.X6YgDFarYMf8VoUlTtL2e', '2025-10-31 06:31:19'),
('josueasik@gmail.com', '$2y$12$mMw1dm0Sam/Tahf4wsh66u3fSV2DTfE/3jtR/aJWE7uDiE19xqJXW', '2025-10-31 06:23:13');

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
(3, 'order', 'PAY251028000003', 3, 1, NULL, 3, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251028-6CJSWS via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-28 19:56:13', NULL, NULL, '0cab307c-42eb-4482-a317-e79c2e97aa99', '2025-10-28 19:56:11', '2025-10-28 19:56:13'),
(4, 'order', 'PAY251028000004', 3, 1, NULL, 4, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251028-OJ36WJ via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-28 20:11:04', NULL, NULL, '67bcc07a-ff0d-4344-99b6-666b0448b15d', '2025-10-28 20:11:00', '2025-10-28 20:11:04'),
(5, 'order', 'PAY251028000005', 3, 1, NULL, 5, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251028-SU609R via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-28 21:19:58', NULL, NULL, 'b0e1e113-108a-47aa-89e0-d8f8e5aa797a', '2025-10-28 21:19:57', '2025-10-28 21:19:58'),
(6, 'order', 'PAY251028000006', 3, 1, NULL, 6, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251028-FSP2DN via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-28 21:26:24', NULL, NULL, 'f6b2435b-e6b0-4022-8907-fb6b9d188c73', '2025-10-28 21:26:23', '2025-10-28 21:26:24'),
(7, 'order', 'PAY251028000007', 3, 1, NULL, 7, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251028-Z7L5RT via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-28 21:50:09', NULL, NULL, '96eee9e1-a078-4630-93c2-06e5bea71cc7', '2025-10-28 21:50:08', '2025-10-28 21:50:09'),
(8, 'order', 'PAY251029000008', 3, 1, NULL, 8, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-U2SE6', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":0,\"commission_rate\":0,\"vendor_amount\":1000,\"toonga_amount_net\":0,\"cashback_amount\":0,\"cashback_breakdown\":[],\"reward_miles\":0}', '2025-10-28 22:12:01', '2025-10-28 22:12:01', NULL, 'SIM-c65e60ed-28dc-4110-9b67-1f1cc83ff836', '2025-10-28 22:12:01', '2025-10-28 22:12:01'),
(9, 'vendor_share', 'VS251029000009', NULL, 1, NULL, 8, 1000.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-U2SE6', '{\"source_payment_id\":8,\"commission_rate\":0,\"cashback_amount\":0}', '2025-10-28 22:51:44', '2025-10-28 22:51:44', NULL, 'SIM-da26460b-6a1f-4298-949f-770a46cc7a2b', '2025-10-28 22:12:01', '2025-10-28 22:51:44'),
(10, 'order', 'PAY251029000010', 3, 1, NULL, 9, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-OE713', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":0,\"commission_rate\":0,\"vendor_amount\":1000,\"toonga_amount_net\":0,\"cashback_amount\":0,\"cashback_breakdown\":[{\"order_item_id\":9,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-28 22:19:55', '2025-10-28 22:19:55', NULL, 'SIM-4a458642-6b3c-4bd2-bda1-59661123d5e7', '2025-10-28 22:19:55', '2025-10-28 22:19:55'),
(11, 'vendor_share', 'VS251029000011', NULL, 1, NULL, 9, 1000.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-OE713', '{\"source_payment_id\":10,\"commission_rate\":0,\"cashback_amount\":0}', '2025-10-28 22:51:44', '2025-10-28 22:51:44', NULL, 'SIM-7177e646-9736-4aa3-ab12-4d0a8c5e6504', '2025-10-28 22:19:55', '2025-10-28 22:51:44'),
(12, 'order', 'PAY251029000012', 3, 1, NULL, 10, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-LNWJX', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":0,\"commission_rate\":0,\"vendor_amount\":1000,\"toonga_amount_net\":0,\"cashback_amount\":0,\"cashback_breakdown\":[{\"order_item_id\":10,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-28 22:22:37', '2025-10-28 22:22:37', NULL, 'SIM-fafa7e4a-c9be-4ae3-8b85-15400e38458b', '2025-10-28 22:22:37', '2025-10-28 22:22:37'),
(13, 'vendor_share', 'VS251029000013', NULL, 1, NULL, 10, 1000.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-LNWJX', '{\"source_payment_id\":12,\"commission_rate\":0,\"cashback_amount\":0}', '2025-10-28 22:51:45', '2025-10-28 22:51:45', NULL, 'SIM-fde83faa-ad73-4e02-8210-d541e2e750be', '2025-10-28 22:22:37', '2025-10-28 22:51:45'),
(14, 'order', 'PAY251029000014', 3, 1, NULL, 11, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-UXYVL', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":90,\"commission_rate\":9,\"vendor_amount\":910,\"toonga_amount_net\":70,\"cashback_amount\":20,\"cashback_breakdown\":[{\"order_item_id\":11,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-28 22:29:55', '2025-10-28 22:29:55', NULL, 'SIM-de1c096e-5cb3-48ce-8eac-31ee586e65ef', '2025-10-28 22:29:55', '2025-10-28 22:29:55'),
(15, 'vendor_share', 'VS251029000015', NULL, 1, NULL, 11, 910.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-UXYVL', '{\"source_payment_id\":14,\"commission_rate\":9,\"cashback_amount\":20}', '2025-10-28 22:51:45', '2025-10-28 22:51:45', NULL, 'SIM-95621147-07ab-41b8-88e7-12b86d012cf8', '2025-10-28 22:29:55', '2025-10-28 22:51:45'),
(16, 'cashback', 'CB251029000016', 3, NULL, NULL, 11, 20.00, 'EUR', 'pending', NULL, 'Cashback reward for order SIM-20251029-UXYVL', '{\"source_payment_id\":14,\"commission_rate\":9,\"cashback_breakdown\":[{\"order_item_id\":11,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}]}', NULL, NULL, NULL, NULL, '2025-10-28 22:29:55', '2025-10-28 22:29:55'),
(17, 'order', 'PAY251029000017', 1, 1, NULL, 12, 2000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-IS8AU', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":200,\"commission_rate\":10,\"vendor_amount\":1800,\"toonga_amount_net\":160,\"cashback_amount\":40,\"cashback_breakdown\":[{\"order_item_id\":12,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":40}],\"reward_miles\":1}', '2025-10-28 22:32:20', '2025-10-28 22:32:20', NULL, 'SIM-92e319fc-7a8b-445d-aa7a-8ee21551227f', '2025-10-28 22:32:20', '2025-10-28 22:32:20'),
(18, 'vendor_share', 'VS251029000018', NULL, 1, NULL, 12, 1800.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-IS8AU', '{\"source_payment_id\":17,\"commission_rate\":10,\"cashback_amount\":40}', '2025-10-28 22:51:45', '2025-10-28 22:51:45', NULL, 'SIM-e2487251-69e5-4feb-a4c0-88a6143f95fb', '2025-10-28 22:32:20', '2025-10-28 22:51:45'),
(19, 'cashback', 'CB251029000019', 1, NULL, NULL, 12, 40.00, 'EUR', 'pending', NULL, 'Cashback reward for order SIM-20251029-IS8AU', '{\"source_payment_id\":17,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":12,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":40}]}', NULL, NULL, NULL, NULL, '2025-10-28 22:32:21', '2025-10-28 22:32:21'),
(20, 'order', 'PAY251029000020', 3, 1, NULL, 13, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-RHV3L', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":100,\"commission_rate\":10,\"vendor_amount\":900,\"toonga_amount_net\":80,\"cashback_amount\":20,\"cashback_breakdown\":[{\"order_item_id\":13,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-28 22:50:42', '2025-10-28 22:50:43', NULL, 'SIM-b0f2d1cf-e2eb-4c99-9eba-bb998efe1297', '2025-10-28 22:50:42', '2025-10-28 22:50:43'),
(21, 'vendor_share', 'VS251029000021', NULL, 1, NULL, 13, 900.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-RHV3L', '{\"source_payment_id\":20,\"commission_rate\":10,\"cashback_amount\":20}', '2025-10-28 22:50:43', '2025-10-28 22:50:43', NULL, 'SIM-949a536f-cedb-4678-9c68-d90b47303d7a', '2025-10-28 22:50:43', '2025-10-28 22:50:43'),
(22, 'cashback', 'CB251029000022', 3, NULL, NULL, 13, 20.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251029-RHV3L', '{\"source_payment_id\":20,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":13,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}]}', '2025-10-28 22:50:43', '2025-10-28 22:50:43', NULL, 'SIM-99d4bd2c-f072-4fff-a368-6ccc2ddd1bc4', '2025-10-28 22:50:43', '2025-10-28 22:50:43'),
(23, 'order', 'PAY251029000023', 3, 1, NULL, 14, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251029-WRDM0W via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-29 06:36:29', NULL, NULL, 'd1cf870e-f66e-4a86-8cdd-5cd0ffa25d3e', '2025-10-29 06:36:27', '2025-10-29 06:36:29'),
(24, 'order', 'PAY251029000024', 3, 1, NULL, 15, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251029-1IKLF', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":100,\"commission_rate\":10,\"vendor_amount\":900,\"toonga_amount_net\":80,\"cashback_amount\":20,\"cashback_breakdown\":[{\"order_item_id\":15,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-29 06:40:21', '2025-10-29 06:40:21', NULL, 'SIM-3db5b960-128b-4a83-b1b7-0274a98a8c4f', '2025-10-29 06:40:21', '2025-10-29 06:40:21'),
(25, 'vendor_share', 'VS251029000025', NULL, 1, NULL, 15, 900.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251029-1IKLF', '{\"source_payment_id\":24,\"commission_rate\":10,\"cashback_amount\":20}', '2025-10-29 06:40:21', '2025-10-29 06:40:21', NULL, 'SIM-5d294983-8b80-41f5-9472-06b3d2be998e', '2025-10-29 06:40:21', '2025-10-29 06:40:21'),
(26, 'cashback', 'CB251029000026', 3, NULL, NULL, 15, 20.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251029-1IKLF', '{\"source_payment_id\":24,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":15,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}]}', '2025-10-29 06:40:21', '2025-10-29 06:40:21', NULL, 'SIM-cd070239-939b-46d4-ac95-5f48fffe8cde', '2025-10-29 06:40:21', '2025-10-29 06:40:21'),
(27, 'order', 'PAY251029000027', 1, 1, NULL, 16, 1000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251029-ECVEQQ via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-10-29 09:08:14', NULL, NULL, '83f53af8-f668-4ada-b82d-a1adcc6ee9cc', '2025-10-29 09:08:11', '2025-10-29 09:08:14'),
(28, 'order', 'PAY251029000028', 1, 1, NULL, 17, 10000.00, 'EUR', 'completed', 'mobile_money', 'Order ORD-20251029-OSHPTV via MTN MoMo', '{\"payer_msisdn\":\"******0129\",\"commission_amount\":1500,\"commission_rate\":15,\"vendor_amount\":8500,\"toonga_amount_net\":1300,\"cashback_amount\":200,\"cashback_breakdown\":[{\"order_item_id\":17,\"product_id\":7,\"cashback_percentage\":2,\"cashback_amount\":200}],\"reward_miles\":5}', '2025-10-29 21:46:07', '2025-10-29 21:46:07', NULL, '0a43de99-6cb2-4c01-b9cb-09cc323cf1ca', '2025-10-29 21:46:04', '2025-10-29 21:46:07'),
(29, 'vendor_share', 'VS251029000029', NULL, 1, NULL, 17, 8500.00, 'EUR', 'completed', NULL, 'Vendor payout for order ORD-20251029-OSHPTV', '{\"source_payment_id\":28,\"commission_rate\":15,\"cashback_amount\":200}', '2025-10-29 22:52:51', '2025-10-29 22:52:51', NULL, NULL, '2025-10-29 21:46:07', '2025-10-29 22:52:51'),
(30, 'cashback', 'CB251029000030', 1, NULL, NULL, 17, 200.00, 'EUR', 'pending', NULL, 'Cashback reward for order ORD-20251029-OSHPTV', '{\"source_payment_id\":28,\"commission_rate\":15,\"cashback_breakdown\":[{\"order_item_id\":17,\"product_id\":7,\"cashback_percentage\":2,\"cashback_amount\":200}]}', NULL, NULL, NULL, NULL, '2025-10-29 21:46:07', '2025-10-29 21:46:07'),
(31, 'order', 'PAY251030000031', 3, 1, NULL, 18, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-FQ0SA', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":100,\"commission_rate\":10,\"vendor_amount\":900,\"toonga_amount_net\":80,\"cashback_amount\":20,\"cashback_breakdown\":[{\"order_item_id\":18,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-29 22:44:41', '2025-10-29 22:44:41', NULL, 'SIM-98b29364-6a36-48f6-a7cc-1d116c38a6ed', '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(32, 'vendor_share', 'VS251030000032', NULL, 1, NULL, 18, 900.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-FQ0SA', '{\"source_payment_id\":31,\"commission_rate\":10,\"cashback_amount\":20}', '2025-10-29 22:44:41', '2025-10-29 22:44:41', NULL, 'SIM-ee8e216a-488c-4c35-acbb-63184cf9e75f', '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(33, 'cashback', 'CB251030000033', 3, NULL, NULL, 18, 20.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-FQ0SA', '{\"source_payment_id\":31,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":18,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}]}', '2025-10-29 22:44:41', '2025-10-29 22:44:41', NULL, 'SIM-2b7b9df5-8892-492b-9236-f6a37bd4d790', '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(34, 'commission', 'COM251030000034', NULL, NULL, NULL, 18, 80.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-FQ0SA', '{\"source_payment_id\":31,\"gross_commission\":100,\"commission_rate\":10,\"cashback_amount\":20,\"vendor_amount\":900}', NULL, NULL, NULL, NULL, '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(35, 'order', 'PAY251030000035', 3, 1, NULL, 19, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-RNQIS', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":100,\"commission_rate\":10,\"vendor_amount\":900,\"toonga_amount_net\":80,\"cashback_amount\":20,\"cashback_breakdown\":[{\"order_item_id\":19,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-30 06:09:40', '2025-10-30 06:09:40', NULL, 'SIM-b18f886c-1e06-4d67-8f6c-7237577c29c8', '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(36, 'vendor_share', 'VS251030000036', NULL, 1, NULL, 19, 900.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-RNQIS', '{\"source_payment_id\":35,\"commission_rate\":10,\"cashback_amount\":20}', '2025-10-30 06:09:40', '2025-10-30 06:09:40', NULL, 'SIM-3aa3359f-35b3-4310-9781-dbe72298e702', '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(37, 'cashback', 'CB251030000037', 3, NULL, NULL, 19, 20.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-RNQIS', '{\"source_payment_id\":35,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":19,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}]}', '2025-10-30 06:09:41', '2025-10-30 06:09:41', NULL, 'SIM-a86a8154-ce88-4d14-87bd-8b64aaff92f4', '2025-10-30 06:09:40', '2025-10-30 06:09:41'),
(38, 'commission', 'COM251030000038', NULL, NULL, NULL, 19, 80.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-RNQIS', '{\"source_payment_id\":35,\"gross_commission\":100,\"commission_rate\":10,\"cashback_amount\":20,\"vendor_amount\":900}', NULL, NULL, NULL, NULL, '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(39, 'order', 'PAY251030000039', 3, 1, NULL, 20, 1000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-WAHQI', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":100,\"commission_rate\":10,\"vendor_amount\":900,\"toonga_amount_net\":80,\"cashback_amount\":20,\"cashback_breakdown\":[{\"order_item_id\":20,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}],\"reward_miles\":0}', '2025-10-30 06:34:25', '2025-10-30 06:34:25', NULL, 'SIM-7e976547-3e2e-4ad0-b55e-944363df8667', '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(40, 'vendor_share', 'VS251030000040', NULL, 1, NULL, 20, 900.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-WAHQI', '{\"source_payment_id\":39,\"commission_rate\":10,\"cashback_amount\":20}', '2025-10-30 06:34:25', '2025-10-30 06:34:25', NULL, 'SIM-cefef574-c9fd-433f-af99-01bfbb375771', '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(41, 'cashback', 'CB251030000041', 3, NULL, NULL, 20, 20.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-WAHQI', '{\"source_payment_id\":39,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":20,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":20}]}', '2025-10-30 06:34:25', '2025-10-30 06:34:25', NULL, 'SIM-dff16880-d934-45d3-b570-00238d566c96', '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(42, 'commission', 'COM251030000042', NULL, NULL, NULL, 20, 80.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-WAHQI', '{\"source_payment_id\":39,\"gross_commission\":100,\"commission_rate\":10,\"cashback_amount\":20,\"vendor_amount\":900}', NULL, NULL, NULL, NULL, '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(43, 'order', 'PAY251030000043', 3, 1, NULL, 21, 5000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-R4JEK', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":500,\"commission_rate\":10,\"vendor_amount\":4500,\"toonga_amount_net\":400,\"cashback_amount\":100,\"cashback_breakdown\":[{\"order_item_id\":21,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":100}],\"reward_miles\":2}', '2025-10-30 06:44:31', '2025-10-30 06:44:31', NULL, 'SIM-5a9e4d8f-bb30-4230-a14e-1dd3af9287ec', '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(44, 'vendor_share', 'VS251030000044', NULL, 1, NULL, 21, 4500.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-R4JEK', '{\"source_payment_id\":43,\"commission_rate\":10,\"cashback_amount\":100}', '2025-10-30 06:44:31', '2025-10-30 06:44:31', NULL, 'SIM-8515b95c-b688-43f6-b2d6-29829ba4caaf', '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(45, 'cashback', 'CB251030000045', 3, NULL, NULL, 21, 100.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-R4JEK', '{\"source_payment_id\":43,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":21,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":100}]}', '2025-10-30 06:44:31', '2025-10-30 06:44:31', NULL, 'SIM-bae77c73-a4ef-4acd-a7db-bc72f002e77f', '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(46, 'commission', 'COM251030000046', NULL, NULL, NULL, 21, 400.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-R4JEK', '{\"source_payment_id\":43,\"gross_commission\":500,\"commission_rate\":10,\"cashback_amount\":100,\"vendor_amount\":4500}', NULL, NULL, NULL, NULL, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(47, 'order', 'PAY251030000047', 3, 1, NULL, 22, 5000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-FKCJZ', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":500,\"commission_rate\":10,\"vendor_amount\":4500,\"toonga_amount_net\":400,\"cashback_amount\":100,\"cashback_breakdown\":[{\"order_item_id\":22,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":100}],\"reward_miles\":2}', '2025-10-30 06:44:34', '2025-10-30 06:44:34', NULL, 'SIM-0227dcd8-0293-45ab-8b8f-e03eceeb24b1', '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(48, 'vendor_share', 'VS251030000048', NULL, 1, NULL, 22, 4500.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-FKCJZ', '{\"source_payment_id\":47,\"commission_rate\":10,\"cashback_amount\":100}', '2025-10-30 06:44:34', '2025-10-30 06:44:34', NULL, 'SIM-be44e047-6dfa-48f5-a66e-a1ed9cc7e6de', '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(49, 'cashback', 'CB251030000049', 3, NULL, NULL, 22, 100.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-FKCJZ', '{\"source_payment_id\":47,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":22,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":100}]}', '2025-10-30 06:44:34', '2025-10-30 06:44:34', NULL, 'SIM-42f44a84-ebca-496c-9f2d-327555878c56', '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(50, 'commission', 'COM251030000050', NULL, NULL, NULL, 22, 400.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-FKCJZ', '{\"source_payment_id\":47,\"gross_commission\":500,\"commission_rate\":10,\"cashback_amount\":100,\"vendor_amount\":4500}', NULL, NULL, NULL, NULL, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(51, 'order', 'PAY251030000051', 3, 1, NULL, 23, 10000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-CYUX3', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":1000,\"commission_rate\":10,\"vendor_amount\":9000,\"toonga_amount_net\":800,\"cashback_amount\":200,\"cashback_breakdown\":[{\"order_item_id\":23,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":200}],\"reward_miles\":5}', '2025-10-30 06:50:50', '2025-10-30 06:50:50', NULL, 'SIM-1a26e6c2-c7ad-4524-b8af-00b610de4933', '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(52, 'vendor_share', 'VS251030000052', NULL, 1, NULL, 23, 9000.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-CYUX3', '{\"source_payment_id\":51,\"commission_rate\":10,\"cashback_amount\":200}', '2025-10-30 06:50:50', '2025-10-30 06:50:50', NULL, 'SIM-35192ff1-bba9-433b-8ae4-c80d139f2457', '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(53, 'cashback', 'CB251030000053', 3, NULL, NULL, 23, 200.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-CYUX3', '{\"source_payment_id\":51,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":23,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":200}]}', '2025-10-30 06:50:50', '2025-10-30 06:50:50', NULL, 'SIM-78d501a8-f31f-43a0-bea5-0fb734c88c26', '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(54, 'commission', 'COM251030000054', NULL, NULL, NULL, 23, 800.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-CYUX3', '{\"source_payment_id\":51,\"gross_commission\":1000,\"commission_rate\":10,\"cashback_amount\":200,\"vendor_amount\":9000}', NULL, NULL, NULL, NULL, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(55, 'order', 'PAY251030000055', 3, 1, NULL, 24, 10000.00, 'EUR', 'completed', 'mobile_money', 'Simulated payment for SIM-20251030-MVAKO', '{\"payer_msisdn\":\"********3456\",\"simulation\":true,\"commission_amount\":1000,\"commission_rate\":10,\"vendor_amount\":9000,\"toonga_amount_net\":800,\"cashback_amount\":200,\"cashback_breakdown\":[{\"order_item_id\":24,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":200}],\"reward_miles\":10}', '2025-10-30 07:17:09', '2025-10-30 07:17:10', NULL, 'SIM-e9eff476-04c1-42ef-85b0-822f0ed6be8a', '2025-10-30 07:17:09', '2025-10-30 07:17:10'),
(56, 'vendor_share', 'VS251030000056', NULL, 1, NULL, 24, 9000.00, 'EUR', 'completed', NULL, 'Vendor payout for order SIM-20251030-MVAKO', '{\"source_payment_id\":55,\"commission_rate\":10,\"cashback_amount\":200}', '2025-10-30 07:17:10', '2025-10-30 07:17:10', NULL, 'SIM-1463a19d-7071-4fbe-987b-1742d713379f', '2025-10-30 07:17:10', '2025-10-30 07:17:10'),
(57, 'cashback', 'CB251030000057', 3, NULL, NULL, 24, 200.00, 'EUR', 'completed', NULL, 'Cashback reward for order SIM-20251030-MVAKO', '{\"source_payment_id\":55,\"commission_rate\":10,\"cashback_breakdown\":[{\"order_item_id\":24,\"product_id\":2,\"cashback_percentage\":2,\"cashback_amount\":200}]}', '2025-10-30 07:17:10', '2025-10-30 07:17:10', NULL, 'SIM-ff7b832b-e2ba-4ae9-bc27-1464c0841093', '2025-10-30 07:17:10', '2025-10-30 07:17:10'),
(58, 'commission', 'COM251030000058', NULL, NULL, NULL, 24, 800.00, 'EUR', 'completed', NULL, 'Toonga commission for order SIM-20251030-MVAKO', '{\"source_payment_id\":55,\"gross_commission\":1000,\"commission_rate\":10,\"cashback_amount\":200,\"vendor_amount\":9000}', NULL, NULL, NULL, NULL, '2025-10-30 07:17:10', '2025-10-30 07:17:10'),
(59, 'order', 'PAY251102000059', 3, 1, NULL, 25, 3001.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251102-QW2FSN via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-11-02 06:38:34', NULL, NULL, '02478d7f-d357-4063-b53b-f63995a4ace1', '2025-11-02 06:38:31', '2025-11-02 06:38:34'),
(60, 'order', 'PAY251102000060', 3, 1, NULL, 26, 10000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251102-PIGRXQ via MTN MoMo', '{\"payer_msisdn\":\"********0664\"}', '2025-11-02 12:06:41', NULL, NULL, '7ea9175d-1449-4bf7-a797-9c5beadd6b21', '2025-11-02 12:06:38', '2025-11-02 12:06:41'),
(61, 'order', 'PAY251102152322XVB5P', 4, 1, NULL, NULL, 600.00, 'EUR', 'completed', 'mobile_money', 'Direct payment via Toonga', '{\"source\":\"toonga_pay\",\"commission_rate\":\"10.00\",\"note\":\"5000\"}', NULL, NULL, NULL, NULL, '2025-11-02 13:23:22', '2025-11-02 13:23:22'),
(62, 'commission', 'COM251102152322U568Y', 4, 1, NULL, NULL, 60.00, 'EUR', 'completed', NULL, 'Toonga commission for direct payment', '{\"source_payment_id\":61}', NULL, NULL, NULL, NULL, '2025-11-02 13:23:22', '2025-11-02 13:23:22'),
(63, 'vendor_share', 'VS251102152322EJPFP', NULL, 1, NULL, NULL, 540.00, 'EUR', 'pending', NULL, 'Vendor payout for direct payment', '{\"source_payment_id\":61}', NULL, NULL, NULL, NULL, '2025-11-02 13:23:22', '2025-11-02 13:23:22'),
(64, 'order', 'PAY251102000064', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:15:57', NULL, NULL, '3b3703e9-a4b7-4889-9b6a-7aaa27127fb7', '2025-11-02 14:15:46', '2025-11-02 14:15:57'),
(65, 'order', 'PAY251102000065', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:15:59', NULL, NULL, '34f24742-7b15-4aa1-9f8c-7b64fefb41b4', '2025-11-02 14:15:58', '2025-11-02 14:15:59'),
(66, 'order', 'PAY251102000066', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:16:04', NULL, NULL, 'b54d078a-6ba2-4de8-a839-62f71a153b44', '2025-11-02 14:16:00', '2025-11-02 14:16:04'),
(67, 'order', 'PAY251102000067', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:16:07', NULL, NULL, '8a55c2a0-5a29-4037-bdbe-919d1adf7f11', '2025-11-02 14:16:05', '2025-11-02 14:16:07'),
(68, 'order', 'PAY251102000068', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:16:08', NULL, NULL, '67b99194-982c-4903-961c-1579c2891180', '2025-11-02 14:16:07', '2025-11-02 14:16:08'),
(69, 'order', 'PAY251102000069', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:16:10', NULL, NULL, '9e0d003f-6d14-461f-9dca-6fd4ceaae5f1', '2025-11-02 14:16:09', '2025-11-02 14:16:10'),
(70, 'order', 'PAY251102000070', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"uu\"}', '2025-11-02 14:16:11', NULL, NULL, '9dd2ff32-ff42-4111-82d1-149766bbb7c1', '2025-11-02 14:16:10', '2025-11-02 14:16:11'),
(71, 'order', 'PAY251102000071', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 14:16:13', NULL, NULL, '4388f98b-4535-48a7-8579-9eae56c86fe3', '2025-11-02 14:16:12', '2025-11-02 14:16:13'),
(72, 'order', 'PAY251102000072', 5, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 14:16:14', NULL, NULL, 'c745b3c9-11d3-41da-99ae-1ae7b7e71f6e', '2025-11-02 14:16:13', '2025-11-02 14:16:14'),
(73, 'order', 'PAY251102000073', 4, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"3123\"}', '2025-11-02 14:23:53', NULL, NULL, '28a94149-2050-4aff-ada8-d87c1621bda7', '2025-11-02 14:23:51', '2025-11-02 14:23:53'),
(74, 'order', 'PAY251102000074', 4, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"3123\"}', '2025-11-02 14:23:55', NULL, NULL, 'd7b55d74-526b-4f55-8bca-811e474750dd', '2025-11-02 14:23:53', '2025-11-02 14:23:55'),
(75, 'order', 'PAY251102000075', 4, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 14:28:04', NULL, NULL, '037d0489-cf3f-4d33-8985-f8062ba23f80', '2025-11-02 14:28:00', '2025-11-02 14:28:04'),
(76, 'order', 'PAY251102000076', 4, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 14:28:21', NULL, NULL, '038a0fb0-bb03-4731-8b52-f0f53352d278', '2025-11-02 14:28:19', '2025-11-02 14:28:21'),
(77, 'order', 'PAY251102000077', 4, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 14:28:24', NULL, NULL, 'b2247b0f-5ad4-4e75-8716-5c9b9762d245', '2025-11-02 14:28:22', '2025-11-02 14:28:24'),
(78, 'order', 'PAY251102000078', 5, 1, NULL, NULL, 799.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 14:40:30', NULL, NULL, '6c64bfae-6ee2-4bc2-b08a-ac1182ead984', '2025-11-02 14:40:29', '2025-11-02 14:40:30'),
(79, 'order', 'PAY251102000079', 5, 1, NULL, NULL, 1200.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"hghg\"}', '2025-11-02 14:59:10', NULL, NULL, '76a4ff01-7e1b-455e-8d3d-d32a1ed5f8c5', '2025-11-02 14:59:09', '2025-11-02 14:59:10'),
(80, 'order', 'PAY251102000080', 5, 1, NULL, NULL, 1200.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"hghg\"}', '2025-11-02 14:59:22', NULL, NULL, 'adf3a64e-3857-4056-89da-b9ef0375d30e', '2025-11-02 14:59:21', '2025-11-02 14:59:22'),
(81, 'order', 'PAY251102000081', 5, 1, NULL, NULL, 1200.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"hghg\"}', '2025-11-02 14:59:26', NULL, NULL, '15121956-0a0d-421d-af6e-2e6d6eaa329b', '2025-11-02 14:59:24', '2025-11-02 14:59:26'),
(82, 'order', 'PAY251102000082', 5, 1, NULL, NULL, 1200.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"hghg\"}', '2025-11-02 14:59:28', NULL, NULL, '5707ec8e-86ef-435d-8631-4553187e82a4', '2025-11-02 14:59:27', '2025-11-02 14:59:28'),
(83, 'order', 'PAY251102000083', 5, 1, NULL, NULL, 12000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"hghg\"}', '2025-11-02 15:01:20', NULL, NULL, 'd71159d3-982c-4963-beb8-73175e97de2a', '2025-11-02 15:01:18', '2025-11-02 15:01:20'),
(84, 'order', 'PAY251102000084', 5, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 15:06:43', NULL, NULL, '249b4213-1123-4038-8c89-cbed07eb0c8a', '2025-11-02 15:06:41', '2025-11-02 15:06:43'),
(85, 'order', 'PAY251102000085', 5, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":null}', '2025-11-02 15:07:07', NULL, NULL, '0202eb7f-61c2-4bc4-b31c-d3d7ce6b238f', '2025-11-02 15:07:06', '2025-11-02 15:07:07'),
(86, 'order', 'PAY251102000086', 4, 1, NULL, NULL, 6000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"ggh\"}', '2025-11-02 15:13:07', NULL, NULL, 'efed618f-3c35-4a13-b1a6-6b8f926d6ebf', '2025-11-02 15:13:05', '2025-11-02 15:13:07'),
(87, 'order', 'PAY251102000087', 4, 1, NULL, NULL, 600.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"j\"}', '2025-11-02 15:18:25', NULL, NULL, 'bd60c0ea-f181-4c90-9b55-dcf3c399561e', '2025-11-02 15:18:22', '2025-11-02 15:18:25'),
(88, 'order', 'PAY251102000088', 4, 1, NULL, NULL, 300.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"d\"}', '2025-11-02 15:23:13', NULL, NULL, '9ae443f6-ca3f-483d-9dd0-42e544d19136', '2025-11-02 15:23:11', '2025-11-02 15:23:13'),
(89, 'order', 'PAY251102000089', 4, 1, NULL, NULL, 300.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"d\"}', '2025-11-02 15:23:25', NULL, NULL, '8067b2a0-b656-4b13-9d50-1e505f603fd2', '2025-11-02 15:23:22', '2025-11-02 15:23:25'),
(90, 'order', 'PAY251102000090', 4, 1, NULL, NULL, 300.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"d\"}', '2025-11-02 15:28:58', NULL, NULL, '2dfd68e2-dc56-4cd3-8e0b-c55e8b6aad09', '2025-11-02 15:28:56', '2025-11-02 15:28:58'),
(91, 'order', 'PAY251102000091', 5, 1, NULL, 27, 10000.00, 'EUR', 'processing', 'mobile_money', 'Order ORD-20251102-FMIY9R via MTN MoMo', '{\"payer_msisdn\":\"******0129\"}', '2025-11-02 15:37:33', NULL, NULL, '5af692bc-0fc8-4549-9ef2-221a1093629f', '2025-11-02 15:37:32', '2025-11-02 15:37:33'),
(92, 'order', 'PAY251102000092', 4, 1, NULL, NULL, 600.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"df\"}', '2025-11-02 15:49:18', NULL, NULL, '7d81aa0f-93bb-45ce-b7ce-77e0736cb9eb', '2025-11-02 15:49:16', '2025-11-02 15:49:18'),
(93, 'order', 'PAY251102000093', 4, 1, NULL, NULL, 600.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"df\"}', '2025-11-02 15:49:26', NULL, NULL, '3513441b-7241-4a6e-8d8d-004ab054f82d', '2025-11-02 15:49:24', '2025-11-02 15:49:26'),
(94, 'order', 'PAY251102000094', 4, 1, NULL, NULL, 600.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"df\"}', '2025-11-02 15:49:39', NULL, NULL, 'c45e82ed-2af8-4ee7-be58-33ca8f3aef8f', '2025-11-02 15:49:37', '2025-11-02 15:49:39'),
(95, 'order', 'PAY251102000095', 4, 1, NULL, NULL, 600.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"df\"}', '2025-11-02 15:50:14', NULL, NULL, 'cd38ba02-9912-4dc0-9e43-e6ffa82bb0a0', '2025-11-02 15:50:12', '2025-11-02 15:50:14'),
(96, 'order', 'PAY251102000096', 4, 1, NULL, NULL, 5009.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"dfd\"}', '2025-11-02 15:54:43', NULL, NULL, '5543ba5d-23c6-407a-9cff-fd8c66875e5a', '2025-11-02 15:54:41', '2025-11-02 15:54:43'),
(97, 'order', 'PAY251102000097', 4, 1, NULL, NULL, 500.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"343\"}', '2025-11-02 15:55:54', NULL, NULL, '88490402-7923-459c-9a27-f0538a9a3bc7', '2025-11-02 15:55:52', '2025-11-02 15:55:54'),
(98, 'order', 'PAY251102000098', 1, 1, NULL, NULL, 5000.00, 'EUR', 'processing', 'mobile_money', 'Direct payment via Toonga (MoMo)', '{\"source\":\"toonga_pay\",\"note\":\"ewe\"}', '2025-11-02 21:35:48', NULL, NULL, '69878245-20f0-4476-b8da-537b016715f4', '2025-11-02 21:35:38', '2025-11-02 21:35:48');

-- --------------------------------------------------------

--
-- Table structure for table `payment_status_logs`
--

CREATE TABLE `payment_status_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `from_status` varchar(255) DEFAULT NULL,
  `to_status` varchar(255) NOT NULL,
  `context` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_status_logs`
--

INSERT INTO `payment_status_logs` (`id`, `payment_id`, `from_status`, `to_status`, `context`, `message`, `metadata`, `created_at`) VALUES
(1, 4, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-28 22:11:00'),
(2, 4, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-28 22:11:04'),
(3, 5, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-28 23:19:57'),
(4, 5, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-28 23:19:58'),
(5, 6, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-28 23:26:23'),
(6, 6, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-28 23:26:24'),
(7, 7, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-28 23:50:08'),
(8, 7, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-28 23:50:09'),
(9, 8, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:12:01'),
(10, 8, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:12:01'),
(11, 8, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 00:12:01'),
(12, 9, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:12:01'),
(13, 10, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:19:55'),
(14, 10, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:19:55'),
(15, 10, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 00:19:55'),
(16, 11, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:19:55'),
(17, 12, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:22:37'),
(18, 12, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:22:37'),
(19, 12, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 00:22:37'),
(20, 13, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:22:37'),
(21, 14, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:29:55'),
(22, 14, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:29:55'),
(23, 14, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 00:29:55'),
(24, 15, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:29:55'),
(25, 16, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:29:55'),
(26, 17, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:32:20'),
(27, 17, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:32:20'),
(28, 17, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 00:32:20'),
(29, 18, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:32:20'),
(30, 19, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:32:21'),
(31, 20, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:50:42'),
(32, 20, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:50:42'),
(33, 20, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 00:50:43'),
(34, 21, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:50:43'),
(35, 22, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 00:50:43'),
(36, 21, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:50:43'),
(37, 21, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 00:50:43'),
(38, 22, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:50:43'),
(39, 22, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-29 00:50:43'),
(40, 9, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:51:44'),
(41, 9, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 00:51:44'),
(42, 11, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:51:44'),
(43, 11, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 00:51:44'),
(44, 13, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:51:45'),
(45, 13, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 00:51:45'),
(46, 15, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:51:45'),
(47, 15, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 00:51:45'),
(48, 18, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 00:51:45'),
(49, 18, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 00:51:45'),
(50, 23, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 08:36:27'),
(51, 23, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 08:36:29'),
(52, 24, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 08:40:21'),
(53, 24, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 08:40:21'),
(54, 24, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 08:40:21'),
(55, 25, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 08:40:21'),
(56, 26, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 08:40:21'),
(57, 25, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 08:40:21'),
(58, 25, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-29 08:40:21'),
(59, 26, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 08:40:21'),
(60, 26, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-29 08:40:21'),
(61, 27, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 11:08:11'),
(62, 27, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 11:08:14'),
(63, 28, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 23:46:04'),
(64, 28, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-29 23:46:07'),
(65, 28, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-29 23:46:07'),
(66, 29, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 23:46:07'),
(67, 30, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-29 23:46:07'),
(68, 31, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 00:44:41'),
(69, 31, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 00:44:41'),
(70, 31, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 00:44:41'),
(71, 32, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 00:44:41'),
(72, 33, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 00:44:41'),
(73, 34, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 00:44:41'),
(74, 32, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 00:44:41'),
(75, 32, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 00:44:41'),
(76, 33, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 00:44:41'),
(77, 33, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 00:44:41'),
(78, 29, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 00:52:51'),
(79, 29, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 00:52:51'),
(80, 35, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:09:40'),
(81, 35, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:09:40'),
(82, 35, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 08:09:40'),
(83, 36, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:09:40'),
(84, 37, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:09:40'),
(85, 38, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 08:09:40'),
(86, 36, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:09:40'),
(87, 36, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 08:09:40'),
(88, 37, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:09:41'),
(89, 37, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 08:09:41'),
(90, 39, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:34:25'),
(91, 39, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:34:25'),
(92, 39, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 08:34:25'),
(93, 40, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:34:25'),
(94, 41, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:34:25'),
(95, 42, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 08:34:25'),
(96, 40, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:34:25'),
(97, 40, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 08:34:25'),
(98, 41, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:34:25'),
(99, 41, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 08:34:25'),
(100, 43, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:44:31'),
(101, 43, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:44:31'),
(102, 43, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 08:44:31'),
(103, 44, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:44:31'),
(104, 45, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:44:31'),
(105, 46, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 08:44:31'),
(106, 44, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:44:31'),
(107, 44, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 08:44:31'),
(108, 45, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:44:31'),
(109, 45, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 08:44:31'),
(110, 47, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:44:34'),
(111, 47, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:44:34'),
(112, 47, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 08:44:34'),
(113, 48, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:44:34'),
(114, 49, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:44:34'),
(115, 50, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 08:44:34'),
(116, 48, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:44:34'),
(117, 48, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 08:44:34'),
(118, 49, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:44:34'),
(119, 49, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 08:44:34'),
(120, 51, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:50:50'),
(121, 51, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:50:50'),
(122, 51, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 08:50:50'),
(123, 52, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:50:50'),
(124, 53, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 08:50:50'),
(125, 54, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 08:50:50'),
(126, 52, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:50:50'),
(127, 52, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 08:50:50'),
(128, 53, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 08:50:50'),
(129, 53, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 08:50:50'),
(130, 55, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 09:17:09'),
(131, 55, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 09:17:09'),
(132, 55, 'processing', 'completed', 'markAsCompleted', NULL, NULL, '2025-10-30 09:17:10'),
(133, 56, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 09:17:10'),
(134, 57, NULL, 'pending', 'created', 'Payment created', NULL, '2025-10-30 09:17:10'),
(135, 58, NULL, 'completed', 'created', 'Payment created', NULL, '2025-10-30 09:17:10'),
(136, 56, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 09:17:10'),
(137, 56, 'processing', 'completed', 'markAsCompleted', 'Simulated vendor payout', NULL, '2025-10-30 09:17:10'),
(138, 57, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-10-30 09:17:10'),
(139, 57, 'processing', 'completed', 'markAsCompleted', 'Simulated cashback payout', NULL, '2025-10-30 09:17:10'),
(140, 59, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 08:38:31'),
(141, 59, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 08:38:34'),
(142, 60, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 14:06:38'),
(143, 60, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 14:06:41'),
(144, 61, NULL, 'completed', 'created', 'Payment created', NULL, '2025-11-02 15:23:22'),
(145, 62, NULL, 'completed', 'created', 'Payment created', NULL, '2025-11-02 15:23:22'),
(146, 63, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 15:23:22'),
(147, 64, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:15:47'),
(148, 64, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:15:57'),
(149, 65, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:15:58'),
(150, 65, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:15:59'),
(151, 66, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:00'),
(152, 66, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:04'),
(153, 67, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:05'),
(154, 67, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:07'),
(155, 68, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:07'),
(156, 68, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:08'),
(157, 69, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:09'),
(158, 69, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:10'),
(159, 70, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:10'),
(160, 70, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:11'),
(161, 71, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:12'),
(162, 71, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:13'),
(163, 72, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:16:13'),
(164, 72, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:16:14'),
(165, 73, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:23:51'),
(166, 73, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:23:53'),
(167, 74, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:23:53'),
(168, 74, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:23:55'),
(169, 75, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:28:00'),
(170, 75, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:28:04'),
(171, 76, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:28:19'),
(172, 76, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:28:21'),
(173, 77, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:28:22'),
(174, 77, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:28:24'),
(175, 78, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:40:29'),
(176, 78, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:40:30'),
(177, 79, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:59:09'),
(178, 79, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:59:10'),
(179, 80, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:59:21'),
(180, 80, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:59:22'),
(181, 81, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:59:24'),
(182, 81, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:59:26'),
(183, 82, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 16:59:27'),
(184, 82, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 16:59:28'),
(185, 83, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:01:18'),
(186, 83, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:01:20'),
(187, 84, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:06:41'),
(188, 84, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:06:43'),
(189, 85, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:07:06'),
(190, 85, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:07:07'),
(191, 86, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:13:05'),
(192, 86, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:13:07'),
(193, 87, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:18:22'),
(194, 87, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:18:25'),
(195, 88, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:23:11'),
(196, 88, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:23:13'),
(197, 89, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:23:22'),
(198, 89, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:23:25'),
(199, 90, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:28:56'),
(200, 90, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:28:58'),
(201, 91, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:37:32'),
(202, 91, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:37:33'),
(203, 92, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:49:17'),
(204, 92, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:49:18'),
(205, 93, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:49:25'),
(206, 93, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:49:26'),
(207, 94, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:49:37'),
(208, 94, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:49:39'),
(209, 95, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:50:12'),
(210, 95, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:50:14'),
(211, 96, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:54:41'),
(212, 96, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:54:43'),
(213, 97, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 17:55:52'),
(214, 97, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 17:55:54'),
(215, 98, NULL, 'pending', 'created', 'Payment created', NULL, '2025-11-02 23:35:38'),
(216, 98, 'pending', 'processing', 'markAsProcessing', NULL, NULL, '2025-11-02 23:35:48');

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

--
-- Dumping data for table `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `payment_id`, `transaction_type`, `amount`, `currency`, `status`, `description`, `reference_number`, `external_transaction_id`, `transaction_data`, `processed_at`, `failure_reason`, `created_at`, `updated_at`) VALUES
(3, 3, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251028000003', '0cab307c-42eb-4482-a317-e79c2e97aa99', '{\"order_id\":3,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-28 19:56:11', '2025-10-28 19:56:13'),
(4, 4, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251028000004', '67bcc07a-ff0d-4344-99b6-666b0448b15d', '{\"order_id\":4,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-28 20:11:00', '2025-10-28 20:11:04'),
(5, 5, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251028000005', 'b0e1e113-108a-47aa-89e0-d8f8e5aa797a', '{\"order_id\":5,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-28 21:19:57', '2025-10-28 21:19:58'),
(6, 6, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251028000006', 'f6b2435b-e6b0-4022-8907-fb6b9d188c73', '{\"order_id\":6,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-28 21:26:23', '2025-10-28 21:26:24'),
(7, 7, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251028000007', '96eee9e1-a078-4630-93c2-06e5bea71cc7', '{\"order_id\":7,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-28 21:50:08', '2025-10-28 21:50:09'),
(8, 8, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000008', 'SIM-c65e60ed-28dc-4110-9b67-1f1cc83ff836', '{\"order_id\":8,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-c65e60ed-28dc-4110-9b67-1f1cc83ff836\",\"externalId\":\"ORDER-8\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-209a7b86-a51a-4966-819c-50df436c02fe\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"test\"},\"financialTransactionId\":\"SIM-209a7b86-a51a-4966-819c-50df436c02fe\"}', '2025-10-28 22:12:01', NULL, '2025-10-28 22:12:01', '2025-10-28 22:12:01'),
(9, 10, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000009', 'SIM-4a458642-6b3c-4bd2-bda1-59661123d5e7', '{\"order_id\":9,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-4a458642-6b3c-4bd2-bda1-59661123d5e7\",\"externalId\":\"ORDER-9\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-11c21a67-7ada-41d6-899d-28ba316f78fc\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"1\"},\"financialTransactionId\":\"SIM-11c21a67-7ada-41d6-899d-28ba316f78fc\"}', '2025-10-28 22:19:55', NULL, '2025-10-28 22:19:55', '2025-10-28 22:19:55'),
(10, 12, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000010', 'SIM-fafa7e4a-c9be-4ae3-8b85-15400e38458b', '{\"order_id\":10,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-fafa7e4a-c9be-4ae3-8b85-15400e38458b\",\"externalId\":\"ORDER-10\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-7044124d-665a-46e9-b65e-0a6b833e3eb5\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"1\"},\"financialTransactionId\":\"SIM-7044124d-665a-46e9-b65e-0a6b833e3eb5\"}', '2025-10-28 22:22:37', NULL, '2025-10-28 22:22:37', '2025-10-28 22:22:37'),
(11, 14, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000011', 'SIM-de1c096e-5cb3-48ce-8eac-31ee586e65ef', '{\"order_id\":11,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-de1c096e-5cb3-48ce-8eac-31ee586e65ef\",\"externalId\":\"ORDER-11\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-21390986-f154-4ef5-86d7-9f2cf9b0add4\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"wew\"},\"financialTransactionId\":\"SIM-21390986-f154-4ef5-86d7-9f2cf9b0add4\"}', '2025-10-28 22:29:55', NULL, '2025-10-28 22:29:55', '2025-10-28 22:29:55'),
(12, 17, 'credit', 2000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000012', 'SIM-92e319fc-7a8b-445d-aa7a-8ee21551227f', '{\"order_id\":12,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-92e319fc-7a8b-445d-aa7a-8ee21551227f\",\"externalId\":\"ORDER-12\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-7fa947e7-0f79-4264-9e2d-396579f95b75\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":null},\"financialTransactionId\":\"SIM-7fa947e7-0f79-4264-9e2d-396579f95b75\"}', '2025-10-28 22:32:20', NULL, '2025-10-28 22:32:20', '2025-10-28 22:32:20'),
(13, 20, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000013', 'SIM-b0f2d1cf-e2eb-4c99-9eba-bb998efe1297', '{\"order_id\":13,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-b0f2d1cf-e2eb-4c99-9eba-bb998efe1297\",\"externalId\":\"ORDER-13\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-55f7753e-8497-42d7-84fc-06bf417affcb\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"1\"},\"financialTransactionId\":\"SIM-55f7753e-8497-42d7-84fc-06bf417affcb\"}', '2025-10-28 22:50:43', NULL, '2025-10-28 22:50:42', '2025-10-28 22:50:43'),
(14, 21, 'debit', 900.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000014', 'SIM-949a536f-cedb-4678-9c68-d90b47303d7a', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"900.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-13\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-28 22:50:43', NULL, '2025-10-28 22:50:43', '2025-10-28 22:50:43'),
(15, 22, 'debit', 20.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251029000015', 'SIM-99d4bd2c-f072-4fff-a368-6ccc2ddd1bc4', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"20.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-13\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-28 22:50:43', NULL, '2025-10-28 22:50:43', '2025-10-28 22:50:43'),
(16, 9, 'debit', 1000.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000016', 'SIM-da26460b-6a1f-4298-949f-770a46cc7a2b', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"1000.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-8\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-28 22:51:44', NULL, '2025-10-28 22:51:44', '2025-10-28 22:51:44'),
(17, 11, 'debit', 1000.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000017', 'SIM-7177e646-9736-4aa3-ab12-4d0a8c5e6504', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"1000.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-9\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-28 22:51:44', NULL, '2025-10-28 22:51:44', '2025-10-28 22:51:44'),
(18, 13, 'debit', 1000.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000018', 'SIM-fde83faa-ad73-4e02-8210-d541e2e750be', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"1000.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-10\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-28 22:51:45', NULL, '2025-10-28 22:51:45', '2025-10-28 22:51:45'),
(19, 15, 'debit', 910.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000019', 'SIM-95621147-07ab-41b8-88e7-12b86d012cf8', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"910.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-11\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-28 22:51:45', NULL, '2025-10-28 22:51:45', '2025-10-28 22:51:45'),
(20, 18, 'debit', 1800.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000020', 'SIM-e2487251-69e5-4feb-a4c0-88a6143f95fb', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"1800.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-12\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-28 22:51:45', NULL, '2025-10-28 22:51:45', '2025-10-28 22:51:45'),
(21, 23, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251029000021', 'd1cf870e-f66e-4a86-8cdd-5cd0ffa25d3e', '{\"order_id\":14,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-29 06:36:27', '2025-10-29 06:36:29'),
(22, 24, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251029000022', 'SIM-3db5b960-128b-4a83-b1b7-0274a98a8c4f', '{\"order_id\":15,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-3db5b960-128b-4a83-b1b7-0274a98a8c4f\",\"externalId\":\"ORDER-15\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-52fe4b5c-ac27-42c2-b8f3-95d73fe73b3b\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":null},\"financialTransactionId\":\"SIM-52fe4b5c-ac27-42c2-b8f3-95d73fe73b3b\"}', '2025-10-29 06:40:21', NULL, '2025-10-29 06:40:21', '2025-10-29 06:40:21'),
(23, 25, 'debit', 900.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251029000023', 'SIM-5d294983-8b80-41f5-9472-06b3d2be998e', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"900.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-15\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-29 06:40:21', NULL, '2025-10-29 06:40:21', '2025-10-29 06:40:21'),
(24, 26, 'debit', 20.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251029000024', 'SIM-cd070239-939b-46d4-ac95-5f48fffe8cde', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"20.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-15\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-29 06:40:21', NULL, '2025-10-29 06:40:21', '2025-10-29 06:40:21'),
(25, 27, 'credit', 1000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251029000025', '83f53af8-f668-4ada-b82d-a1adcc6ee9cc', '{\"order_id\":16,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-10-29 09:08:11', '2025-10-29 09:08:14'),
(26, 28, 'credit', 10000.00, 'EUR', 'completed', 'Request To Pay initiated', 'TXN-C251029000026', '0a43de99-6cb2-4c01-b9cb-09cc323cf1ca', '{\"order_id\":17,\"payer_msisdn\":\"******0129\",\"callback\":{\"referenceId\":\"0a43de99-6cb2-4c01-b9cb-09cc323cf1ca\",\"externalId\":\"ORDER-17\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-2a395eba-57e7-435d-8bbf-3e0c942714b1\",\"simulation_mode\":true},\"financialTransactionId\":\"SIM-2a395eba-57e7-435d-8bbf-3e0c942714b1\"}', '2025-10-29 21:46:07', NULL, '2025-10-29 21:46:04', '2025-10-29 21:46:07'),
(27, 31, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000027', 'SIM-98b29364-6a36-48f6-a7cc-1d116c38a6ed', '{\"order_id\":18,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-98b29364-6a36-48f6-a7cc-1d116c38a6ed\",\"externalId\":\"ORDER-18\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-14f2f005-c930-4d71-b6ec-db9a9f34a963\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"1\"},\"financialTransactionId\":\"SIM-14f2f005-c930-4d71-b6ec-db9a9f34a963\"}', '2025-10-29 22:44:41', NULL, '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(28, 32, 'debit', 900.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000028', 'SIM-ee8e216a-488c-4c35-acbb-63184cf9e75f', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"900.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-18\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-29 22:44:41', NULL, '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(29, 33, 'debit', 20.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000029', 'SIM-2b7b9df5-8892-492b-9236-f6a37bd4d790', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"20.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-18\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-29 22:44:41', NULL, '2025-10-29 22:44:41', '2025-10-29 22:44:41'),
(30, 35, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000030', 'SIM-b18f886c-1e06-4d67-8f6c-7237577c29c8', '{\"order_id\":19,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-b18f886c-1e06-4d67-8f6c-7237577c29c8\",\"externalId\":\"ORDER-19\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-13413eaf-c252-4622-9f8f-6ad4e12656dc\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"10\"},\"financialTransactionId\":\"SIM-13413eaf-c252-4622-9f8f-6ad4e12656dc\"}', '2025-10-30 06:09:40', NULL, '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(31, 36, 'debit', 900.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000031', 'SIM-3aa3359f-35b3-4310-9781-dbe72298e702', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"900.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-19\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-30 06:09:40', NULL, '2025-10-30 06:09:40', '2025-10-30 06:09:40'),
(32, 37, 'debit', 20.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000032', 'SIM-a86a8154-ce88-4d14-87bd-8b64aaff92f4', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"20.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-19\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-30 06:09:41', NULL, '2025-10-30 06:09:41', '2025-10-30 06:09:41'),
(33, 39, 'credit', 1000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000033', 'SIM-7e976547-3e2e-4ad0-b55e-944363df8667', '{\"order_id\":20,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-7e976547-3e2e-4ad0-b55e-944363df8667\",\"externalId\":\"ORDER-20\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-50d3d96f-577e-48b9-bcb2-4921f9da9004\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":null},\"financialTransactionId\":\"SIM-50d3d96f-577e-48b9-bcb2-4921f9da9004\"}', '2025-10-30 06:34:25', NULL, '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(34, 40, 'debit', 900.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000034', 'SIM-cefef574-c9fd-433f-af99-01bfbb375771', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"900.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-20\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-30 06:34:25', NULL, '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(35, 41, 'debit', 20.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000035', 'SIM-dff16880-d934-45d3-b570-00238d566c96', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"20.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-20\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-30 06:34:25', NULL, '2025-10-30 06:34:25', '2025-10-30 06:34:25'),
(36, 43, 'credit', 5000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000036', 'SIM-5a9e4d8f-bb30-4230-a14e-1dd3af9287ec', '{\"order_id\":21,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-5a9e4d8f-bb30-4230-a14e-1dd3af9287ec\",\"externalId\":\"ORDER-21\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-c15d6959-05bd-4b8d-a582-9f13a766fe67\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":null},\"financialTransactionId\":\"SIM-c15d6959-05bd-4b8d-a582-9f13a766fe67\"}', '2025-10-30 06:44:31', NULL, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(37, 44, 'debit', 4500.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000037', 'SIM-8515b95c-b688-43f6-b2d6-29829ba4caaf', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"4500.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-21\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-30 06:44:31', NULL, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(38, 45, 'debit', 100.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000038', 'SIM-bae77c73-a4ef-4acd-a7db-bc72f002e77f', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"100.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-21\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-30 06:44:31', NULL, '2025-10-30 06:44:31', '2025-10-30 06:44:31'),
(39, 47, 'credit', 5000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000039', 'SIM-0227dcd8-0293-45ab-8b8f-e03eceeb24b1', '{\"order_id\":22,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-0227dcd8-0293-45ab-8b8f-e03eceeb24b1\",\"externalId\":\"ORDER-22\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-9f67adb6-86e8-418f-a079-565db2abd17a\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":null},\"financialTransactionId\":\"SIM-9f67adb6-86e8-418f-a079-565db2abd17a\"}', '2025-10-30 06:44:34', NULL, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(40, 48, 'debit', 4500.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000040', 'SIM-be44e047-6dfa-48f5-a66e-a1ed9cc7e6de', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"4500.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-22\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-30 06:44:34', NULL, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(41, 49, 'debit', 100.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000041', 'SIM-42f44a84-ebca-496c-9f2d-327555878c56', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"100.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-22\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-30 06:44:34', NULL, '2025-10-30 06:44:34', '2025-10-30 06:44:34'),
(42, 51, 'credit', 10000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000042', 'SIM-1a26e6c2-c7ad-4524-b8af-00b610de4933', '{\"order_id\":23,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-1a26e6c2-c7ad-4524-b8af-00b610de4933\",\"externalId\":\"ORDER-23\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-c60e2a5b-af7c-4da6-8e85-5d6030eb79bc\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":null},\"financialTransactionId\":\"SIM-c60e2a5b-af7c-4da6-8e85-5d6030eb79bc\"}', '2025-10-30 06:50:50', NULL, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(43, 52, 'debit', 9000.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000043', 'SIM-35192ff1-bba9-433b-8ae4-c80d139f2457', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"9000.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-23\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-30 06:50:50', NULL, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(44, 53, 'debit', 200.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000044', 'SIM-78d501a8-f31f-43a0-bea5-0fb734c88c26', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"200.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-23\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-30 06:50:50', NULL, '2025-10-30 06:50:50', '2025-10-30 06:50:50'),
(45, 55, 'credit', 10000.00, 'EUR', 'completed', 'Simulated Request To Pay', 'TXN-C251030000045', 'SIM-e9eff476-04c1-42ef-85b0-822f0ed6be8a', '{\"order_id\":24,\"payer_msisdn\":\"********3456\",\"simulation\":true,\"callback\":{\"referenceId\":\"SIM-e9eff476-04c1-42ef-85b0-822f0ed6be8a\",\"externalId\":\"ORDER-24\",\"status\":\"SUCCESSFUL\",\"financialTransactionId\":\"SIM-98a64cfd-10ad-4832-ac1f-9d42d3417ab1\",\"simulation_mode\":true,\"simulation_origin\":\"admin_simulator\",\"note\":\"1\"},\"financialTransactionId\":\"SIM-98a64cfd-10ad-4832-ac1f-9d42d3417ab1\"}', '2025-10-30 07:17:10', NULL, '2025-10-30 07:17:09', '2025-10-30 07:17:10'),
(46, 56, 'debit', 9000.00, 'EUR', 'completed', 'Vendor MoMo disbursement', 'TXN-D251030000046', 'SIM-1463a19d-7071-4fbe-987b-1742d713379f', '{\"vendor_id\":1,\"msisdn\":\"****4234\",\"simulation\":true,\"payload\":{\"amount\":\"9000.00\",\"currency\":\"EUR\",\"externalId\":\"PAYOUT-24\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"23434234\"},\"payerMessage\":\"Vendor commission payout\",\"payeeNote\":\"Thank you for selling on Toonga\"}}', '2025-10-30 07:17:10', NULL, '2025-10-30 07:17:10', '2025-10-30 07:17:10'),
(47, 57, 'debit', 200.00, 'EUR', 'completed', 'Customer cashback payout', 'TXN-D251030000047', 'SIM-ff7b832b-e2ba-4ae9-bc27-1464c0841093', '{\"user_id\":3,\"msisdn\":\"********0664\",\"simulation\":true,\"payload\":{\"amount\":\"200.00\",\"currency\":\"EUR\",\"externalId\":\"CASHBACK-24\",\"payee\":{\"partyIdType\":\"MSISDN\",\"partyId\":\"250780470664\"},\"payerMessage\":\"Order cashback reward\",\"payeeNote\":\"Toonga cashback\"}}', '2025-10-30 07:17:10', NULL, '2025-10-30 07:17:10', '2025-10-30 07:17:10'),
(48, 59, 'credit', 3001.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000048', '02478d7f-d357-4063-b53b-f63995a4ace1', '{\"order_id\":25,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-11-02 06:38:31', '2025-11-02 06:38:34'),
(49, 60, 'credit', 10000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000049', '7ea9175d-1449-4bf7-a797-9c5beadd6b21', '{\"order_id\":26,\"payer_msisdn\":\"********0664\"}', NULL, NULL, '2025-11-02 12:06:38', '2025-11-02 12:06:41'),
(50, 64, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000050', '3b3703e9-a4b7-4889-9b6a-7aaa27127fb7', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:15:47', '2025-11-02 14:15:57'),
(51, 65, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000051', '34f24742-7b15-4aa1-9f8c-7b64fefb41b4', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:15:58', '2025-11-02 14:15:59'),
(52, 66, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000052', 'b54d078a-6ba2-4de8-a839-62f71a153b44', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:00', '2025-11-02 14:16:04'),
(53, 67, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000053', '8a55c2a0-5a29-4037-bdbe-919d1adf7f11', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:05', '2025-11-02 14:16:07'),
(54, 68, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000054', '67b99194-982c-4903-961c-1579c2891180', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:07', '2025-11-02 14:16:08'),
(55, 69, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000055', '9e0d003f-6d14-461f-9dca-6fd4ceaae5f1', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:09', '2025-11-02 14:16:10'),
(56, 70, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000056', '9dd2ff32-ff42-4111-82d1-149766bbb7c1', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:10', '2025-11-02 14:16:11'),
(57, 71, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000057', '4388f98b-4535-48a7-8579-9eae56c86fe3', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:12', '2025-11-02 14:16:13'),
(58, 72, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000058', 'c745b3c9-11d3-41da-99ae-1ae7b7e71f6e', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:16:13', '2025-11-02 14:16:14'),
(59, 73, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000059', '28a94149-2050-4aff-ada8-d87c1621bda7', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 14:23:51', '2025-11-02 14:23:53'),
(60, 74, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000060', 'd7b55d74-526b-4f55-8bca-811e474750dd', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 14:23:53', '2025-11-02 14:23:55'),
(61, 75, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000061', '037d0489-cf3f-4d33-8985-f8062ba23f80', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 14:28:00', '2025-11-02 14:28:04'),
(62, 76, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000062', '038a0fb0-bb03-4731-8b52-f0f53352d278', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 14:28:19', '2025-11-02 14:28:21'),
(63, 77, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000063', 'b2247b0f-5ad4-4e75-8716-5c9b9762d245', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 14:28:22', '2025-11-02 14:28:24'),
(64, 78, 'credit', 799.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000064', '6c64bfae-6ee2-4bc2-b08a-ac1182ead984', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:40:29', '2025-11-02 14:40:30'),
(65, 79, 'credit', 1200.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000065', '76a4ff01-7e1b-455e-8d3d-d32a1ed5f8c5', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:59:09', '2025-11-02 14:59:10'),
(66, 80, 'credit', 1200.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000066', 'adf3a64e-3857-4056-89da-b9ef0375d30e', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:59:21', '2025-11-02 14:59:22'),
(67, 81, 'credit', 1200.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000067', '15121956-0a0d-421d-af6e-2e6d6eaa329b', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:59:24', '2025-11-02 14:59:26'),
(68, 82, 'credit', 1200.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000068', '5707ec8e-86ef-435d-8631-4553187e82a4', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 14:59:27', '2025-11-02 14:59:28'),
(69, 83, 'credit', 12000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000069', 'd71159d3-982c-4963-beb8-73175e97de2a', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 15:01:18', '2025-11-02 15:01:20'),
(70, 84, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000070', '249b4213-1123-4038-8c89-cbed07eb0c8a', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 15:06:41', '2025-11-02 15:06:43'),
(71, 85, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000071', '0202eb7f-61c2-4bc4-b31c-d3d7ce6b238f', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 15:07:06', '2025-11-02 15:07:07'),
(72, 86, 'credit', 6000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000072', 'efed618f-3c35-4a13-b1a6-6b8f926d6ebf', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:13:05', '2025-11-02 15:13:07'),
(73, 87, 'credit', 600.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000073', 'bd60c0ea-f181-4c90-9b55-dcf3c399561e', '{\"payer_msisdn\":\"0780470665\"}', NULL, NULL, '2025-11-02 15:18:22', '2025-11-02 15:18:25'),
(74, 88, 'credit', 300.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000074', '9ae443f6-ca3f-483d-9dd0-42e544d19136', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:23:11', '2025-11-02 15:23:13'),
(75, 89, 'credit', 300.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000075', '8067b2a0-b656-4b13-9d50-1e505f603fd2', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:23:22', '2025-11-02 15:23:25'),
(76, 90, 'credit', 300.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000076', '2dfd68e2-dc56-4cd3-8e0b-c55e8b6aad09', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:28:56', '2025-11-02 15:28:58'),
(77, 91, 'credit', 10000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000077', '5af692bc-0fc8-4549-9ef2-221a1093629f', '{\"order_id\":27,\"payer_msisdn\":\"******0129\"}', NULL, NULL, '2025-11-02 15:37:32', '2025-11-02 15:37:33'),
(78, 92, 'credit', 600.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000078', '7d81aa0f-93bb-45ce-b7ce-77e0736cb9eb', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:49:17', '2025-11-02 15:49:18'),
(79, 93, 'credit', 600.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000079', '3513441b-7241-4a6e-8d8d-004ab054f82d', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:49:25', '2025-11-02 15:49:26'),
(80, 94, 'credit', 600.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000080', 'c45e82ed-2af8-4ee7-be58-33ca8f3aef8f', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:49:37', '2025-11-02 15:49:39'),
(81, 95, 'credit', 600.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000081', 'cd38ba02-9912-4dc0-9e43-e6ffa82bb0a0', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:50:12', '2025-11-02 15:50:14'),
(82, 96, 'credit', 5009.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000082', '5543ba5d-23c6-407a-9cff-fd8c66875e5a', '{\"payer_msisdn\":\"0780470665\"}', NULL, NULL, '2025-11-02 15:54:41', '2025-11-02 15:54:43'),
(83, 97, 'credit', 500.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000083', '88490402-7923-459c-9a27-f0538a9a3bc7', '{\"payer_msisdn\":\"0780470664\"}', NULL, NULL, '2025-11-02 15:55:52', '2025-11-02 15:55:54'),
(84, 98, 'credit', 5000.00, 'EUR', 'pending', 'Request To Pay initiated', 'TXN-C251102000084', '69878245-20f0-4476-b8da-537b016715f4', '{\"payer_msisdn\":\"0783230129\"}', NULL, NULL, '2025-11-02 21:35:38', '2025-11-02 21:35:48');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 3, 'auth-token', 'cf1b6dd9cb95a20f60f01109336ea74ed15fce1ddb5f2dd97cfb18a0e7e489bd', '[\"*\"]', NULL, NULL, '2025-10-28 06:11:02', '2025-10-28 06:11:02'),
(2, 'App\\Models\\User', 3, 'auth-token', '6eabaa7514f65e17301e97a8768f8ed8f3ea0299d6e63c8e141db1967562b802', '[\"*\"]', NULL, NULL, '2025-10-28 08:00:19', '2025-10-28 08:00:19'),
(3, 'App\\Models\\User', 3, 'auth-token', '1972bf0ac8b0b5f3680710e2f60aff2c5493824287427471c0c4887aadb628a0', '[\"*\"]', NULL, NULL, '2025-10-28 10:33:45', '2025-10-28 10:33:45'),
(4, 'App\\Models\\User', 3, 'auth-token', '7b4baa590902649c117f7fb2b61b783b7d44238f3a7b809743e49adebc6bf751', '[\"*\"]', NULL, NULL, '2025-10-28 19:29:25', '2025-10-28 19:29:25'),
(5, 'App\\Models\\User', 3, 'auth-token', '9a8499b91feadc8a625f4db08c5650829121a349b04e89f08ed0768e3cd2c49c', '[\"*\"]', NULL, NULL, '2025-10-28 20:28:27', '2025-10-28 20:28:27'),
(6, 'App\\Models\\User', 3, 'auth-token', 'd7db754944cf6358253fd8d70801389f50b4942cba82509f0ae9ba9d6175ce3c', '[\"*\"]', NULL, NULL, '2025-10-28 21:19:17', '2025-10-28 21:19:17'),
(7, 'App\\Models\\User', 3, 'auth-token', 'cd8130308b73e9a097b60935b4611bbdff21ae1bf52a1d2d32f850a1c5f4b1ed', '[\"*\"]', NULL, NULL, '2025-10-28 22:55:28', '2025-10-28 22:55:28'),
(8, 'App\\Models\\User', 3, 'auth-token', 'fb6738025756ee47c2607b9c50ed7584916b554c05a33fbb49fefcff61c1f15d', '[\"*\"]', NULL, NULL, '2025-10-29 06:35:51', '2025-10-29 06:35:51'),
(9, 'App\\Models\\User', 3, 'auth-token', '3fc989253af38aa663dd077d58bd8267993b8dea695781a5f619d7d60453ce40', '[\"*\"]', NULL, NULL, '2025-10-29 06:36:06', '2025-10-29 06:36:06'),
(10, 'App\\Models\\User', 3, 'auth-token', 'd9c410e34966c128918c4878d1160f288a519bb219f55c6a34f72efa8fec6c95', '[\"*\"]', NULL, NULL, '2025-10-31 05:32:34', '2025-10-31 05:32:34'),
(11, 'App\\Models\\User', 3, 'auth-token', 'f972f6b4a097dfb18f9db530d58bcdb4f9e581ab637093add575bdb65e8018fc', '[\"*\"]', NULL, NULL, '2025-11-02 06:38:02', '2025-11-02 06:38:02'),
(12, 'App\\Models\\User', 4, 'auth-token', '8e8aed8792132bf3b45119b83be7aedee59a60a3a6fe5ef63bb433da37d1766f', '[\"*\"]', NULL, NULL, '2025-11-02 12:23:12', '2025-11-02 12:23:12'),
(13, 'App\\Models\\User', 5, 'auth-token', '569787a80c603b4211baadff0a4c182c01af6b9534118302940dd9207f8fddcf', '[\"*\"]', NULL, NULL, '2025-11-02 13:12:06', '2025-11-02 13:12:06');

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
  `reward_type` enum('miles','cashback','none') DEFAULT NULL,
  `reward_amount` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `stock_status` enum('in_stock','out_of_stock','on_backorder') NOT NULL DEFAULT 'in_stock',
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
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
  `updated_at` timestamp NULL DEFAULT NULL,
  `can_have_miles` tinyint(1) NOT NULL DEFAULT 0,
  `can_have_cashback` tinyint(1) NOT NULL DEFAULT 0,
  `cashback_percentage` decimal(5,2) DEFAULT NULL,
  `miles_reward` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `category_id`, `subcategory_id`, `name`, `slug`, `description`, `featured_image`, `short_description`, `price`, `sale_price`, `quantity`, `sku`, `images`, `commission_rate`, `reward_type`, `reward_amount`, `stock_quantity`, `stock_status`, `status`, `product_status`, `featured`, `is_featured`, `attributes`, `category_attributes`, `weight`, `dimensions`, `views_count`, `rating`, `reviews_count`, `approved_at`, `approved_by`, `created_at`, `updated_at`, `can_have_miles`, `can_have_cashback`, `cashback_percentage`, `miles_reward`) VALUES
(2, 1, 3, NULL, 'Darling Cellars Old Bush Vines Cinsault', 'Sparkling Wine', 'An irresistible, well balanced red wine, with a bright ruby red colour and sour cherries, red cherries and candy floss on the nose. The fruity palate is delicious with earthiness and flavours of white pepper followed by a fresh acidity on the pallet', NULL, NULL, 1000.00, 90000.00, 1000, 'Sparkling Wine', NULL, 10.00, NULL, NULL, 1000, 'in_stock', 'approved', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, 1, '2025-10-26 10:04:04', '2025-11-03 05:29:45', 1, 1, 2.00, NULL),
(5, 1, 3, NULL, 'D. O. Penedes Cultivare Xarel·Lo', 'White Wine', 'Perfumed on the palate, with good structure and balance, acidity and with a very long finish that gives it great personality, enabling its minerality to be perceived.', NULL, NULL, 84999.99, 85000.00, 1, 'White Wine', NULL, 1.00, NULL, NULL, 1, 'in_stock', 'approved', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-26 11:36:00', '2025-11-03 05:27:59', 1, 1, 2.00, NULL),
(6, 1, 3, NULL, 'Freschello Freschello Bianco Semi sweet', 'Freschello Freschello Bianco Semi sweet', 'asdsaDelicate and slightly fruited bouquet and tastes fresh, light and winy, moderately floral and lively. It is best served Throughout the meal', NULL, NULL, 1000.00, 1000.00, 30, 'Freschello Freschello Bianco Semi sweet', NULL, 10.00, NULL, NULL, 30, 'in_stock', 'approved', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-26 12:05:20', '2025-11-03 05:26:29', 1, 1, 2.00, NULL),
(7, 1, 3, NULL, 'Bericanto Bericanto Prosecco 1754', 'Bericanto Bericanto Prosecco 1754', 'A perlage that spreads scents of lemon, yellow peach, and jasmine. Its aromatic clarity immediately jumps to the nose. A dry, super fresh taste, with a chalky minerality, ended by a foamy, juicy, and citrus persistence', NULL, NULL, 10000.00, 90000.00, 2, 'Bericanto Bericanto Prosecco 1754', NULL, 15.00, NULL, NULL, 2, 'in_stock', 'approved', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-29 20:12:51', '2025-11-03 05:23:18', 1, 1, 2.00, NULL),
(8, 1, 3, 9, 'Swartland Winery Founders Bordeaux Blend', 'Swartland', 'A medium to full bodied red wine with bold aromas of blackcurrant and plums.', NULL, NULL, 17000.00, 17000.00, 40, 'Swartland', NULL, 9.00, NULL, NULL, 40, 'in_stock', 'approved', 'active', 0, 0, '{\"rewards\":{\"miles\":{\"enabled\":true}}}', NULL, NULL, NULL, 0, 0.00, 0, NULL, NULL, '2025-10-29 21:19:37', '2025-11-03 19:22:20', 1, 1, 2.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_values`
--

CREATE TABLE `product_attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL COMMENT 'Canonical stored value (stringified)',
  `value_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Structured value for complex types (range, object, array)' CHECK (json_valid(`value_json`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_attribute_values`
--

INSERT INTO `product_attribute_values` (`id`, `product_id`, `attribute_id`, `attribute_option_id`, `value`, `value_json`, `created_at`, `updated_at`) VALUES
(40, 8, 14, NULL, 'whisky', NULL, '2025-11-03 21:11:03', '2025-11-03 21:11:03'),
(41, 8, 15, NULL, 'mx', NULL, '2025-11-03 21:11:03', '2025-11-03 21:11:03'),
(42, 8, 16, NULL, '500', NULL, '2025-11-03 21:11:03', '2025-11-03 21:11:03'),
(43, 8, 17, NULL, '12', NULL, '2025-11-03 21:11:03', '2025-11-03 21:11:03'),
(44, 8, 35, NULL, 'absolut', NULL, '2025-11-03 21:11:03', '2025-11-03 21:11:03'),
(45, 8, 40, NULL, 'can', NULL, '2025-11-03 21:11:03', '2025-11-03 21:11:03');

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
  `is_external` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `path`, `title`, `alt`, `sort_order`, `is_featured`, `is_external`, `created_at`, `updated_at`) VALUES
(10, 8, 'https://www.terrassawines.com/admin/uploads/Cq6z8Qv5RhLtcQP04EAgpSz-NUNcIY.png', NULL, NULL, 0, 0, 1, '2025-11-03 05:19:29', '2025-11-03 05:19:29'),
(12, 7, 'https://www.terrassawines.com/admin/uploads/lsTCxBVZNHsEBCzhi3NQLpVBzNj6by.png', NULL, NULL, 0, 0, 1, '2025-11-03 05:22:42', '2025-11-03 05:22:42'),
(13, 7, 'https://www.terrassawines.com/admin/uploads/lsTCxBVZNHsEBCzhi3NQLpVBzNj6by.png', 'Bericanto Bericanto Prosecco 1754 - URL Image', 'Bericanto Bericanto Prosecco 1754', 0, 0, 1, '2025-11-03 05:23:18', '2025-11-03 05:23:18'),
(14, 6, 'https://www.terrassawines.com/admin/uploads/l4pcSFMEtKKRPdS8eqkk8UNiM4w4yA.png', NULL, NULL, 0, 0, 1, '2025-11-03 05:25:57', '2025-11-03 05:25:57'),
(15, 6, 'https://www.terrassawines.com/admin/uploads/l4pcSFMEtKKRPdS8eqkk8UNiM4w4yA.png', 'Freschello Freschello Bianco Semi sweet - URL Image', 'Freschello Freschello Bianco Semi sweet', 0, 0, 1, '2025-11-03 05:26:29', '2025-11-03 05:26:29'),
(16, 5, 'https://www.terrassawines.com/admin/uploads/vxY1RAfqkeVk0v8XiRMETvpr3JZs37.png', NULL, NULL, 0, 0, 1, '2025-11-03 05:27:10', '2025-11-03 05:27:10'),
(17, 5, 'https://www.terrassawines.com/admin/uploads/vxY1RAfqkeVk0v8XiRMETvpr3JZs37.png', 'D. O. Penedes Cultivare Xarel·Lo - URL Image', 'D. O. Penedes Cultivare Xarel·Lo', 0, 0, 1, '2025-11-03 05:27:59', '2025-11-03 05:27:59'),
(18, 2, 'https://www.terrassawines.com/admin/uploads/W-mYqgC_Pt0J-T4cRydz-yULbxavHB.png', NULL, NULL, 0, 0, 1, '2025-11-03 05:29:25', '2025-11-03 05:29:25'),
(19, 2, 'https://www.terrassawines.com/admin/uploads/W-mYqgC_Pt0J-T4cRydz-yULbxavHB.png', 'Darling Cellars Old Bush Vines Cinsault - URL Image', 'Darling Cellars Old Bush Vines Cinsault', 0, 0, 1, '2025-11-03 05:29:45', '2025-11-03 05:29:45');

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
  `description` text DEFAULT NULL,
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

INSERT INTO `reels` (`id`, `vendor_id`, `title`, `description`, `video_type`, `video_url`, `thumbnail`, `duration`, `status`, `is_active`, `linked_product_id`, `likes_count`, `comments_count`, `saves_count`, `views_count`, `created_at`, `updated_at`) VALUES
(1, 2, 'Best coca', 'Buy the 3 bucket ang et one for free', 'link', 'https://www.youtube.com/shorts/uNIwYn68Xl8?feature=share', NULL, NULL, 'approved', 1, 2, 1, 3, 0, 71, '2025-10-31 08:40:20', '2025-11-11 21:14:04'),
(2, 2, 'Best ica', 'adas', 'link', 'https://www.youtube.com/shorts/0CaR58ZQmho?feature=share', NULL, NULL, 'pending', 0, NULL, 0, 0, 0, 0, '2025-11-11 22:09:03', '2025-11-11 22:09:03');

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

--
-- Dumping data for table `reel_comments`
--

INSERT INTO `reel_comments` (`id`, `reel_id`, `user_id`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 't', '2025-11-02 23:40:47', '2025-11-02 23:40:47'),
(2, 1, 5, 'best', '2025-11-02 23:41:02', '2025-11-02 23:41:02'),
(3, 1, 5, 'best party  we need it...', '2025-11-02 23:41:17', '2025-11-02 23:41:17');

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
-- Table structure for table `reel_products`
--

CREATE TABLE `reel_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reel_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_type` varchar(50) NOT NULL DEFAULT 'product',
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cta_label` varchar(40) NOT NULL DEFAULT 'Buy Now',
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(3) NOT NULL DEFAULT 'RWF',
  `inventory` int(10) UNSIGNED DEFAULT NULL,
  `max_per_user` int(10) UNSIGNED DEFAULT NULL,
  `sale_starts_at` timestamp NULL DEFAULT NULL,
  `sale_ends_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reel_products`
--

INSERT INTO `reel_products` (`id`, `reel_id`, `vendor_id`, `product_id`, `product_type`, `title`, `subtitle`, `description`, `cta_label`, `price`, `currency`, `inventory`, `max_per_user`, `sale_starts_at`, `sale_ends_at`, `status`, `is_active`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 6, 'product', 'Best', 'asjlkjlkda', 'nnsnsn', 'Buy Now', 30000.00, 'RWF', 4, 1, '2025-11-09 00:28:00', '2025-11-29 00:28:00', 'published', 1, NULL, '2025-11-08 22:25:58', '2025-11-08 22:50:21');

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
(1, 'default_miles_reward', '0', 'string', 'general', 'Default Miles Reward', NULL, 0, '2025-10-26 09:31:03', '2025-10-26 09:31:03'),
(2, 'miles_reward_enabled', 'false', 'string', 'general', 'Enable Miles Rewards', NULL, 0, '2025-10-26 09:31:03', '2025-10-26 09:31:03'),
(3, 'miles_conversion_rate', '1000', 'number', 'rewards', 'Miles Conversion Rate', 'Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)', 0, '2025-10-26 10:28:26', '2025-10-30 06:13:37'),
(4, 'cashback_percentage', '2.0', 'number', 'rewards', 'Cashback Percentage', 'Default cashback percentage for purchases', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(5, 'miles_to_currency_rate', '10.00', 'number', 'rewards', 'Miles To Currency Rate', 'Value of 1 mile in RWF (e.g., RWF 10)', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(6, 'minimum_redemption_miles', '100', 'number', 'rewards', 'Minimum Redemption Miles', 'Minimum miles required for redemption', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(7, 'maximum_cashback_percentage', '10.0', 'number', 'rewards', 'Maximum Cashback Percentage', 'Maximum allowed cashback percentage', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(8, 'partner_commission_rate', '5.0', 'number', 'rewards', 'Partner Commission Rate', 'Commission rate for partners (%)', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(9, 'vendor_commission_rate', '3.0', 'number', 'rewards', 'Vendor Commission Rate', 'Commission rate for vendors (%)', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(10, 'reward_expiry_days', '365', 'number', 'rewards', 'Reward Expiry Days', 'Number of days before earned miles expire', 0, '2025-10-26 10:28:26', '2025-10-26 10:29:55'),
(11, 'payment_momo_enabled', '1', 'boolean', 'payments', 'Enable Mobile Money', 'Accept MTN/Airtel mobile money payments', 1, '2025-10-28 07:51:53', '2025-10-28 07:51:53'),
(12, 'payment_bank_enabled', '1', 'boolean', 'payments', 'Enable Bank Transfer', 'Accept bank transfer payments', 1, '2025-10-28 07:51:53', '2025-10-28 07:51:53'),
(13, 'payment_cod_enabled', '1', 'boolean', 'payments', 'Enable Cash on Delivery', 'Accept cash on delivery payments', 1, '2025-10-28 07:51:53', '2025-10-28 07:51:53'),
(14, 'minimum_order_amount', '1000', 'integer', 'payments', 'Minimum Order Amount (RWF)', 'Minimum amount required to place an order', 1, '2025-10-28 07:51:53', '2025-10-28 07:51:53');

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
(9, 3, 'Spirits', 'spirits', NULL, '2025-11-03 08:28:46', '2025-11-03 08:28:46'),
(10, 3, 'Wine', 'wine', NULL, '2025-11-03 08:28:46', '2025-11-03 08:28:46'),
(11, 3, 'Beer', 'beer', NULL, '2025-11-03 08:28:46', '2025-11-03 08:28:46'),
(12, 3, 'RTD', 'rtd', NULL, '2025-11-03 08:28:46', '2025-11-03 08:28:46'),
(13, 3, 'Non-Alcoholic', 'non-alcoholic', NULL, '2025-11-03 08:28:46', '2025-11-03 08:28:46');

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
(1, 'terms_title', 'Partnership Terms & Conditions', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(2, 'terms_content', '<h3>1. Partnership Agreement</h3>\n<p>This agreement establishes a partnership between your business and Toonga for the purpose of providing products/services to our customers.</p>\n\n<h3>2. Commission Structure</h3>\n<p>Commission rates are as agreed and specified in your vendor profile. Payments will be made according to our standard payment schedule.</p>\n\n<h3>3. Product/Service Standards</h3>\n<p>All products and services must meet quality standards and comply with applicable regulations.</p>\n\n<h3>4. Terms of Service</h3>\n<p>By accepting these terms, you agree to provide excellent customer service and maintain professional standards.</p>\n\n<h3>5. Payment Terms</h3>\n<p>Payments will be processed according to our payment schedule. Commission rates are as specified in your vendor agreement.</p>\n\n<h3>6. Termination</h3>\n<p>Either party may terminate this agreement with appropriate notice as specified in the full contract.</p>', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(3, 'acceptance_text', 'I have read, understood, and agree to the terms and conditions outlined above.', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(4, 'terms_version', '1.0', '2025-10-26 09:31:02', '2025-10-26 09:31:02'),
(5, 'effective_date', '2025-10-26', '2025-10-26 09:31:02', '2025-10-26 09:31:02');

-- --------------------------------------------------------

--
-- Table structure for table `top_level_categories`
--

CREATE TABLE `top_level_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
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

INSERT INTO `users` (`id`, `google_id`, `name`, `email`, `provider`, `bio`, `phone`, `avatar`, `role`, `is_active`, `last_login_at`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Test User', 'test@example.com', NULL, NULL, NULL, NULL, 'admin', 1, NULL, '2025-10-26 09:31:08', '$2y$12$ywtiCOZSmw5Niqn9aXgALuuPtT6iBc9UdUrvvKrXaslRhRK4fYA96', 'oCPc41cusvq4JGWNDB8ws0PA3vNJUGKobmWGm1tkjHWMEER3rQawReNeVidZ', '2025-10-26 09:31:08', '2025-10-26 09:31:08'),
(2, NULL, 'BYIRINGIRO Octave', 'josue@tele10group.com', NULL, NULL, NULL, NULL, 'vendor', 1, NULL, NULL, '$2y$12$lulBys2jnYYxyy2cmRjSpOUxvYyXBFER86Yte4hVf3xYEFmCuqYAa', NULL, '2025-10-26 09:52:53', '2025-10-31 06:24:02'),
(3, '110818645207453746481', 'Mugiraneza Josue', 'josueasik@gmail.com', 'google', NULL, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKKbfivOqRJZlAuMZRe5cNAzjoM-iNyaIzc1ViddkcPzDLJQUPf=s96-c', 'client', 1, NULL, '2025-10-28 06:11:01', '$2y$12$vAYdYPpOzVUnKQrdinNf3.y9Ph.TGzmZlOFWUdyqi4jMLHShfPhvu', NULL, '2025-10-28 06:11:01', '2025-11-02 12:21:57'),
(4, '102248868719052834097', 'Joe Coffee Connect', 'joecoffeeconnect@gmail.com', 'google', NULL, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocI6OZmqsiH2tqUydFMwomkuyGNHt8ygFhLJu95kJOYlxDA1aA=s96-c', 'user', 1, NULL, '2025-11-02 12:23:12', '$2y$12$AGBuwO43KPThNix9YDoiBOp/MxoZRJDAF3NrdAch/.TQVFwCy4Fjm', NULL, '2025-11-02 12:23:12', '2025-11-02 12:23:12'),
(5, NULL, 'Byiringi', 'octavenocta@gmail.com', 'email', NULL, NULL, NULL, 'user', 1, NULL, '2025-11-02 13:12:06', '$2y$12$CIgXYJpnhmzMeR7PM.4O2e83ygtUnJU63bkK2uF2DyQ0Xvr0g6W8q', NULL, '2025-11-02 13:12:06', '2025-11-02 13:12:06'),
(6, NULL, 'Sales', 'sales@toonga.app', NULL, NULL, NULL, 'avatars/eaKIHdr2IlMUHGEeGhDRFKXXSLM0wPL4Arq7cdO1.png', 'sales', 1, NULL, NULL, '$2y$12$AWHZUX3oD3iUYvNOmmYk9.19eUAW8JXEKHR0bT0X6Eh.3O/e03j66', NULL, '2025-11-11 21:33:23', '2025-11-11 22:11:32'),
(7, NULL, 'MUGISHA', 'jack@toonga.app', NULL, NULL, NULL, NULL, 'vendor', 1, NULL, NULL, '$2y$12$yeE5VkIFBYV3Zw5Le18EtOnAosGzKCjWdokRZVHCj0/k.5AT2cPM2', NULL, '2025-11-11 23:01:49', '2025-11-11 23:01:49'),
(8, NULL, 'Koffi', 'test@example.kk', NULL, NULL, NULL, NULL, 'vendor', 1, NULL, NULL, '$2y$12$32.xuM6Yn1Sntr6jThHt8Op.mBkhZxWuy6RtTdAu89iP8v8Iwlrim', NULL, '2025-11-11 23:15:46', '2025-11-12 08:04:15');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_bank_accounts`
--

CREATE TABLE `user_bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `bank_code` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `last4` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_cards`
--

CREATE TABLE `user_cards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `masked` varchar(255) DEFAULT NULL,
  `last4` varchar(255) DEFAULT NULL,
  `expiry_month` varchar(2) DEFAULT NULL,
  `expiry_year` varchar(4) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(2, 3, 19.00, 19.00, 0.00, 0.00, '2025-10-30 06:44:31', '2025-10-30 07:17:10');

-- --------------------------------------------------------

--
-- Table structure for table `user_momo_accounts`
--

CREATE TABLE `user_momo_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `provider` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `last4` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_momo_accounts`
--

INSERT INTO `user_momo_accounts` (`id`, `user_id`, `name`, `provider`, `phone`, `last4`, `is_default`, `meta`, `created_at`, `updated_at`) VALUES
(2, 3, 'BYIRINGIRO', 'mtn', '0780484884', '4884', 0, NULL, '2025-10-28 08:58:44', '2025-10-28 19:30:05'),
(3, 3, 'mugisha', 'mtn', '0780484884', '4884', 0, NULL, '2025-10-28 09:07:02', '2025-10-28 19:30:05'),
(4, 3, '250780470664', 'mtn', '250780470664', '0664', 1, NULL, '2025-10-28 19:30:05', '2025-10-28 19:30:05'),
(5, 2, 'Payout Wallet', 'mtn', '0780470664', '0664', 1, NULL, '2025-11-01 17:01:29', '2025-11-01 17:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `user_payment_methods`
--

CREATE TABLE `user_payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `last4` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `expiry_month` varchar(2) DEFAULT NULL,
  `expiry_year` varchar(4) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `masked` varchar(255) DEFAULT NULL,
  `bank_code` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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

INSERT INTO `vendors` (`id`, `category_id`, `user_id`, `business_name`, `contact_name`, `email`, `phone`, `address`, `description`, `website`, `logo`, `commission_rate`, `reward_type`, `status`, `total_sales`, `total_commission`, `bank_details`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 'Coca-Cola', 'testnotification', 'test@example.com', '23434234', 'jdlkjas', 'asdas', 'https://electronova.com', 'https://www.zing-asia.co.uk/36870-large_default/coca-cola-bottle-original-taste-500ml-coke-x-mas-pm-170.jpg', 10.00, NULL, 'approved', 0.00, 0.00, NULL, '2025-10-26 09:55:27', 1, '2025-10-26 09:52:53', '2025-11-08 19:28:28'),
(2, 3, 7, 'Jack', 'MUGISHA', 'jack@toonga.app', '0780470664', 'dsds', 'dasda', 'https://encrypted-tbn0.gstatic.com', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWm8-HP7YP1H7KFf6wHI3FeM1T6EdRUBGrv_CtA2aCn4v47wGqq-zsXrS-MrdeOavCygyEXHim7Ixz_-9d3tkg1DKt8tikQUQ0KWipqrg&s=10', 15.00, NULL, 'approved', 0.00, 0.00, NULL, '2025-11-11 23:13:10', 1, '2025-11-11 23:01:49', '2025-11-11 23:13:10'),
(3, 3, 8, 'byggg', 'Koffi', 'test@example.kk', '0788020911', 'twt', 'sadasdfdfgtwt', 'https://developers.mtn.com', NULL, 12.00, NULL, 'pending', 0.00, 0.00, NULL, NULL, NULL, '2025-11-11 23:15:46', '2025-11-12 08:04:15');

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
(1, 1, 3, NULL, NULL, 1, '2025-10-26 09:53:09', '2025-11-08 19:28:28'),
(2, 2, 3, NULL, NULL, 1, '2025-11-11 23:01:49', '2025-11-11 23:01:49'),
(3, 3, 2, NULL, NULL, 1, '2025-11-11 23:16:00', '2025-11-12 08:04:15'),
(4, 3, 3, NULL, NULL, 0, '2025-11-12 08:04:15', '2025-11-12 08:04:15');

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
(1, 1, '1djWNH6l9Qq9fJkYSRC6mSGOQ8NtatmSFNizI0fg5MhZ1MlQ9YaW2JYGNmcRSYwl', 'approved', NULL, NULL, 'contracts/signed/signed_contract_vendor_1_2025_10_26_115500.pdf', '2025-10-26 09:54:47', '2025-10-26 09:54:42', NULL, '2025-10-26 09:55:01', '2025-10-26 09:55:06', '2025-10-26 09:55:27', 1, NULL, '{\"vendor_name\":\"CRed\",\"contact_name\":\"testnotification\",\"email\":\"josue@tele10group.com\",\"commission_rate\":\"15.00\"}', '2025-11-02 09:52:53', '2025-10-26 09:52:53', '2025-10-26 09:55:27'),
(2, 3, 'qa4wsabMkYk1A19gUFuSgyToYX69o06Cn7biGcp4MXGVYF3raYvQrnd1Ka5m5Mom', 'viewed', NULL, NULL, NULL, NULL, '2025-11-11 23:16:10', NULL, NULL, NULL, NULL, NULL, NULL, '{\"vendor_name\":\"byg\",\"contact_name\":\"Koffi\",\"email\":\"byg@toonga.apps\",\"commission_rate\":\"15.00\"}', '2025-11-18 23:15:46', '2025-11-11 23:15:46', '2025-11-11 23:16:10');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_follows`
--

CREATE TABLE `vendor_follows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_follows`
--

INSERT INTO `vendor_follows` (`id`, `user_id`, `vendor_id`, `created_at`, `updated_at`) VALUES
(2, 1, 2, '2025-11-08 20:02:16', '2025-11-08 20:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_momo_accounts`
--

CREATE TABLE `vendor_momo_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `last4` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_momo_accounts`
--

INSERT INTO `vendor_momo_accounts` (`id`, `vendor_id`, `name`, `provider`, `phone`, `last4`, `is_default`, `meta`, `created_at`, `updated_at`) VALUES
(1, 1, 'Payout Wallet', 'mtn', '0780570664', '0664', 1, NULL, '2025-11-01 17:14:41', '2025-11-01 17:14:41'),
(2, 2, 'Payout Wallet', 'mtn', '0781032464', '2464', 1, NULL, '2025-11-11 23:13:57', '2025-11-11 23:13:57'),
(3, 3, 'Payout Wallet', 'mtn', '0780597777', '7777', 1, NULL, '2025-11-11 23:18:33', '2025-11-11 23:18:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accountant_access_requests`
--
ALTER TABLE `accountant_access_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `accountant_access_requests_user_id_status_index` (`user_id`,`status`),
  ADD KEY `accountant_access_requests_expires_at_index` (`expires_at`);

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
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_attributes_slug_category_subcategory_unique` (`slug`,`category_id`,`subcategory_id`),
  ADD KEY `category_attributes_category_id_foreign` (`category_id`),
  ADD KEY `category_attributes_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `category_featured_products`
--
ALTER TABLE `category_featured_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_featured_products_category_id_foreign` (`category_id`),
  ADD KEY `category_featured_products_product_id_foreign` (`product_id`);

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
-- Indexes for table `email_verification_codes`
--
ALTER TABLE `email_verification_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_verification_codes_email_index` (`email`);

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
  ADD KEY `orders_category_id_created_at_index` (`category_id`,`created_at`),
  ADD KEY `orders_currency_id_foreign` (`currency_id`);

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
-- Indexes for table `payment_status_logs`
--
ALTER TABLE `payment_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_status_logs_payment_id_foreign` (`payment_id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_approved_by_foreign` (`approved_by`),
  ADD KEY `products_category_id_status_index` (`category_id`,`status`),
  ADD KEY `products_vendor_id_status_index` (`vendor_id`,`status`),
  ADD KEY `products_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_attribute_values_attribute_id_foreign` (`attribute_id`),
  ADD KEY `product_attribute_values_product_id_attribute_id_index` (`product_id`,`attribute_id`),
  ADD KEY `pav_product_attribute_idx` (`product_id`,`attribute_id`),
  ADD KEY `pav_option_idx` (`attribute_option_id`);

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
-- Indexes for table `reel_products`
--
ALTER TABLE `reel_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reel_products_vendor_id_foreign` (`vendor_id`),
  ADD KEY `reel_products_reel_id_status_index` (`reel_id`,`status`),
  ADD KEY `reel_products_product_id_foreign` (`product_id`);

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
-- Indexes for table `top_level_categories`
--
ALTER TABLE `top_level_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `top_level_categories_slug_unique` (`slug`),
  ADD KEY `top_level_categories_slug_index` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_addresses_user_id_index` (`user_id`),
  ADD KEY `user_addresses_is_default_index` (`is_default`);

--
-- Indexes for table `user_bank_accounts`
--
ALTER TABLE `user_bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_bank_accounts_user_id_index` (`user_id`),
  ADD KEY `user_bank_accounts_user_id_is_default_index` (`user_id`,`is_default`);

--
-- Indexes for table `user_cards`
--
ALTER TABLE `user_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_cards_user_id_index` (`user_id`),
  ADD KEY `user_cards_user_id_is_default_index` (`user_id`,`is_default`);

--
-- Indexes for table `user_miles`
--
ALTER TABLE `user_miles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_miles_user_id_unique` (`user_id`);

--
-- Indexes for table `user_momo_accounts`
--
ALTER TABLE `user_momo_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_momo_accounts_user_id_index` (`user_id`),
  ADD KEY `user_momo_accounts_user_id_is_default_index` (`user_id`,`is_default`);

--
-- Indexes for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_payment_methods_user_id_index` (`user_id`),
  ADD KEY `user_payment_methods_user_id_is_default_index` (`user_id`,`is_default`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_email_unique` (`email`),
  ADD UNIQUE KEY `vendors_user_id_unique` (`user_id`),
  ADD KEY `vendors_category_id_foreign` (`category_id`),
  ADD KEY `vendors_approved_by_foreign` (`approved_by`),
  ADD KEY `vendors_user_id_index` (`user_id`);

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
-- Indexes for table `vendor_follows`
--
ALTER TABLE `vendor_follows`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_follows_user_id_vendor_id_unique` (`user_id`,`vendor_id`),
  ADD KEY `vendor_follows_vendor_id_index` (`vendor_id`);

--
-- Indexes for table `vendor_momo_accounts`
--
ALTER TABLE `vendor_momo_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_momo_accounts_vendor_id_index` (`vendor_id`),
  ADD KEY `vendor_momo_accounts_vendor_id_is_default_index` (`vendor_id`,`is_default`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accountant_access_requests`
--
ALTER TABLE `accountant_access_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attribute_options`
--
ALTER TABLE `attribute_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category_attributes`
--
ALTER TABLE `category_attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `category_featured_products`
--
ALTER TABLE `category_featured_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
-- AUTO_INCREMENT for table `email_verification_codes`
--
ALTER TABLE `email_verification_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `miles_transactions`
--
ALTER TABLE `miles_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `partner_offers`
--
ALTER TABLE `partner_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `payment_status_logs`
--
ALTER TABLE `payment_status_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `product_media`
--
ALTER TABLE `product_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reels`
--
ALTER TABLE `reels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reel_comments`
--
ALTER TABLE `reel_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reel_likes`
--
ALTER TABLE `reel_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reel_products`
--
ALTER TABLE `reel_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `terms_settings`
--
ALTER TABLE `terms_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `top_level_categories`
--
ALTER TABLE `top_level_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_bank_accounts`
--
ALTER TABLE `user_bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_cards`
--
ALTER TABLE `user_cards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_miles`
--
ALTER TABLE `user_miles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_momo_accounts`
--
ALTER TABLE `user_momo_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vendor_contracts`
--
ALTER TABLE `vendor_contracts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_follows`
--
ALTER TABLE `vendor_follows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_momo_accounts`
--
ALTER TABLE `vendor_momo_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accountant_access_requests`
--
ALTER TABLE `accountant_access_requests`
  ADD CONSTRAINT `accountant_access_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `category_featured_products`
--
ALTER TABLE `category_featured_products`
  ADD CONSTRAINT `category_featured_products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_featured_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `orders_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `orders_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE SET NULL,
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
-- Constraints for table `payment_status_logs`
--
ALTER TABLE `payment_status_logs`
  ADD CONSTRAINT `payment_status_logs_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD CONSTRAINT `product_attribute_values_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `category_attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_values_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `reel_products`
--
ALTER TABLE `reel_products`
  ADD CONSTRAINT `reel_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reel_products_reel_id_foreign` FOREIGN KEY (`reel_id`) REFERENCES `reels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reel_products_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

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
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_bank_accounts`
--
ALTER TABLE `user_bank_accounts`
  ADD CONSTRAINT `user_bank_accounts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_cards`
--
ALTER TABLE `user_cards`
  ADD CONSTRAINT `user_cards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_miles`
--
ALTER TABLE `user_miles`
  ADD CONSTRAINT `user_miles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_momo_accounts`
--
ALTER TABLE `user_momo_accounts`
  ADD CONSTRAINT `user_momo_accounts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_payment_methods`
--
ALTER TABLE `user_payment_methods`
  ADD CONSTRAINT `user_payment_methods_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `vendors_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `vendors_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendors_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `vendor_categories`
--
ALTER TABLE `vendor_categories`
  ADD CONSTRAINT `vendor_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendor_categories_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_contracts`
--
ALTER TABLE `vendor_contracts`
  ADD CONSTRAINT `vendor_contracts_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `vendor_contracts_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_follows`
--
ALTER TABLE `vendor_follows`
  ADD CONSTRAINT `vendor_follows_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendor_follows_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_momo_accounts`
--
ALTER TABLE `vendor_momo_accounts`
  ADD CONSTRAINT `vendor_momo_accounts_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
