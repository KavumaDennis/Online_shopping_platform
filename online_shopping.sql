-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 11:50 AM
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
-- Database: `online_shopping`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `name`, `phone`, `address_line`, `city`, `is_default`, `created_at`, `updated_at`) VALUES
(2, 2, 'kavuma Dennis', '0759160763', 'Entebbe', 'Entebbe', 1, '2026-02-15 18:03:39', '2026-02-15 18:03:39');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', 'electronics', 'Latest gadgets and devices', '2026-01-09 07:18:51', '2026-01-09 07:18:51'),
(2, 'Fashion', 'fashion', 'Trendy clothing and accessories', '2026-01-09 07:18:51', '2026-01-09 07:18:51'),
(3, 'Home & Garden', 'home-garden', 'Everything for your home', '2026-01-09 07:18:51', '2026-01-09 07:18:51'),
(4, 'Sports & Outdoors', 'sports-outdoors', 'Gear for active lifestyles', '2026-01-09 07:18:51', '2026-01-09 07:18:51');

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
(4, '2026_01_09_095800_create_categories_table', 1),
(5, '2026_01_09_095800_create_products_table', 1),
(6, '2026_01_09_095801_create_orders_table', 1),
(7, '2026_01_09_095802_create_order_items_table', 1),
(8, '2026_01_09_095803_create_reviews_table', 1),
(9, '2026_01_11_130500_create_wishlist_items_table', 2),
(10, '2026_01_11_130501_create_product_likes_table', 2),
(11, '2026_01_19_225905_create_addresses_table', 3),
(12, '2026_01_19_225905_create_support_tickets_table', 3),
(13, '2026_01_19_225906_add_tracking_and_wallet_fields', 3),
(14, '2026_01_19_225906_create_wallet_transactions_table', 3),
(15, '2026_02_15_142733_add_user_id_to_products_table', 4),
(16, '2026_02_15_145344_create_product_images_table', 5),
(17, '2026_02_15_162610_create_order_status_histories_table', 6),
(18, '2026_02_15_195731_sync_order_histories_for_existing_orders', 7),
(19, '2026_02_15_200928_add_is_admin_to_users_table', 8),
(20, '2026_02_15_211418_add_payment_id_to_orders_table', 9),
(21, '2026_02_16_103512_create_return_inquiries_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`, `payment_method`, `payment_id`, `payment_reference`, `created_at`, `updated_at`, `tracking_number`) VALUES
(1, 1, 799.99, 'delivered', '1234', 'cod', NULL, NULL, '2026-01-09 11:58:27', '2026-02-15 16:59:49', NULL),
(2, 1, 1599.98, 'pending', 'Bweyogerere', 'stripe', NULL, NULL, '2026-01-10 05:59:03', '2026-01-10 05:59:03', NULL),
(3, 1, 799.99, 'pending', 'kireka', 'stripe', NULL, NULL, '2026-01-10 06:01:24', '2026-01-10 06:01:24', NULL),
(4, 1, 1148.98, 'pending', 'thyja', 'stripe', NULL, NULL, '2026-01-11 15:41:19', '2026-01-11 15:41:19', NULL),
(5, 1, 799.99, 'pending', 'fffffffffff', 'stripe', NULL, NULL, '2026-01-12 12:33:25', '2026-01-12 12:33:25', NULL),
(6, 2, 799.99, 'pending', 'Bweyogerere', 'wallet', NULL, NULL, '2026-02-15 17:26:08', '2026-02-15 17:26:08', 'TRK-69922BE0813CA'),
(7, 2, 799.99, 'pending', 'Bweyogerere', 'stripe', NULL, NULL, '2026-02-15 17:28:12', '2026-02-15 17:28:12', 'TRK-69922C5CAD74F'),
(8, 2, 59.99, 'pending', 'Kampala', 'cod', NULL, NULL, '2026-02-15 17:28:59', '2026-02-15 17:28:59', 'TRK-69922C8B4ED31'),
(9, 2, 1000000.00, 'pending', 'kavuma Dennis, 0759160763 | Entebbe, Entebbe', 'wallet', NULL, NULL, '2026-02-15 18:39:03', '2026-02-15 18:39:03', 'TRK-69923CF72A49F');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 799.99, '2026-01-09 11:58:27', '2026-01-09 11:58:27'),
(2, 2, 1, 2, 799.99, '2026-01-10 05:59:03', '2026-01-10 05:59:03'),
(3, 3, 1, 1, 799.99, '2026-01-10 06:01:24', '2026-01-10 06:01:24'),
(4, 4, 3, 1, 59.99, '2026-01-11 15:41:19', '2026-01-11 15:41:19'),
(5, 4, 1, 1, 799.99, '2026-01-11 15:41:19', '2026-01-11 15:41:19'),
(6, 4, 4, 1, 289.00, '2026-01-11 15:41:19', '2026-01-11 15:41:19'),
(7, 5, 1, 1, 799.99, '2026-01-12 12:33:25', '2026-01-12 12:33:25'),
(8, 6, 1, 1, 799.99, '2026-02-15 17:26:08', '2026-02-15 17:26:08'),
(9, 7, 1, 1, 799.99, '2026-02-15 17:28:12', '2026-02-15 17:28:12'),
(10, 8, 3, 1, 59.99, '2026-02-15 17:28:59', '2026-02-15 17:28:59'),
(11, 9, 7, 1, 1000000.00, '2026-02-15 18:39:03', '2026-02-15 18:39:03');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_histories`
--

CREATE TABLE `order_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_status_histories`
--

INSERT INTO `order_status_histories` (`id`, `order_id`, `status`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 16:58:01', '2026-02-15 16:58:01'),
(2, 1, 'Shipped', 'Great news! Your order has been handed over to our delivery partner and is on its way.', '2026-02-15 16:58:01', '2026-02-15 16:58:01'),
(3, 2, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 16:58:01', '2026-02-15 16:58:01'),
(4, 3, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 16:58:01', '2026-02-15 16:58:01'),
(5, 4, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 16:58:01', '2026-02-15 16:58:01'),
(6, 5, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 16:58:01', '2026-02-15 16:58:01'),
(7, 1, 'Delivered', 'Package successfully delivered. We hope you enjoy your purchase!', '2026-02-15 16:59:49', '2026-02-15 16:59:49'),
(8, 6, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 17:26:08', '2026-02-15 17:26:08'),
(9, 7, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 17:28:12', '2026-02-15 17:28:12'),
(10, 8, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 17:28:59', '2026-02-15 17:28:59'),
(11, 9, 'Order Placed', 'Your order has been successfully placed and is pending confirmation.', '2026-02-15 18:39:03', '2026-02-15 18:39:03');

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image_url`, `is_featured`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 1, 'Smartphone X1', 'smartphone-x1', 'A powerful smartphone with a great camera.', 799.99, 48, NULL, 1, '2026-01-09 07:18:51', '2026-02-15 17:28:12', NULL),
(2, 1, 'Wireless Headphones', 'wireless-headphones', 'High-quality sound with noise cancellation.', 199.99, 100, NULL, 1, '2026-01-09 07:18:51', '2026-01-09 07:18:51', NULL),
(3, 2, 'Classic Denim Jacket', 'classic-denim-jacket', 'A timeless piece for your wardrobe.', 59.99, 29, NULL, 0, '2026-01-09 07:18:51', '2026-02-15 17:28:59', NULL),
(4, 1, 'Microwave', 'microwave', 'A microwave description', 289.00, 19, NULL, 0, '2026-01-11 12:38:43', '2026-01-11 12:38:43', NULL),
(5, 4, 'Nike predator x', 'nike-predator-x', 'Nike sports shoe', 200.00, 200, NULL, 0, '2026-01-13 08:00:34', '2026-01-13 08:00:34', NULL),
(6, 4, 'Nike predator venom', 'nike-predator-venom', 'Another nike shoe', 234.00, 35, NULL, 0, '2026-01-13 08:46:04', '2026-01-13 08:46:04', NULL),
(7, 1, 'Asus Chromebook Flup CX5400FM i3 Please Read For Parts', 'asus-chromebook-flup-cx5400fm-i3-please-read-for-parts-1771166124', '“Signs of wear do not affect the normal use/functions of the item. Does not come in its original packaging.', 1000000.00, 98, 'products/iuMdeVF4NeRnaK11yEUIxMvstYhDpbVdWMlariIm.jpg', 0, '2026-02-15 11:35:24', '2026-02-15 18:39:03', 1),
(8, 1, 'Hp Elite Book 840 G2, Intel Core i5,8GB Ram, 500GB Hdd - Silver & Black Grade A', 'hp-elite-book-840-g2-intel-core-i58gb-ram-500gb-hdd-silver-black-grade-a-1771168347', 'HP Notebook i5  8GB RAM 500GB HDD G2 Laptop - Black\r\n\r\n\r\n \r\n\r\nEveryday computing just got easier with the HP Elitebook 840 G2 Notebook PC. Enjoy true reliability on the road or at home with a simple, yet powerful value-packed Notebook that gets the job done. Fully loaded with a Intel Core i5Processor and 8GB DDR3 Memory, the HP Elitebook 840 G2 Notebook PC makes for a speedy and efficient PC.\r\nThe 500GB storage provides ample space to store all crucial data safely. The 14-inch HD LED-Backlit display provides for crystal clear viewing. The HP Elitebook 840 G2 Notebook PC is also pre-loaded with Microsoft Windows 10 (64-Bit) that offers a user-friendly interface.', 2000000.00, 1000, 'products/i7UplLz3vL3aOXiBi1vXX3O5w6tg0BMHAVUYry6w.jpg', 0, '2026-02-15 12:12:27', '2026-02-15 12:12:29', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 8, 'products/i7UplLz3vL3aOXiBi1vXX3O5w6tg0BMHAVUYry6w.jpg', '2026-02-15 12:12:29', '2026-02-15 12:12:29'),
(2, 8, 'products/x0IZUYWErNtWtYrLHPhQDK2KhLhF0RNGl1TvleOA.jpg', '2026-02-15 12:12:29', '2026-02-15 12:12:29'),
(3, 8, 'products/NvsXXrNakJhmESlmOVVtJj8UCFFOa6L1SRdNxYHt.jpg', '2026-02-15 12:12:29', '2026-02-15 12:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_likes`
--

CREATE TABLE `product_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_likes`
--

INSERT INTO `product_likes` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-01-12 12:15:05', '2026-01-12 12:15:05'),
(2, 1, 5, '2026-01-13 08:01:05', '2026-01-13 08:01:05'),
(6, 1, 1, '2026-01-13 10:06:29', '2026-01-13 10:06:29');

-- --------------------------------------------------------

--
-- Table structure for table `return_inquiries`
--

CREATE TABLE `return_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(10) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 4, 'ttttttttttttttttttttttttttttttttttttttttttttttt', '2026-01-12 12:17:40', '2026-01-12 12:17:40'),
(2, 1, 4, 5, NULL, '2026-01-12 14:24:06', '2026-01-12 14:24:54');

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
('G8QiZuBuXhZZwFnFtPYKCQrKFAQujs1qhNPPFutR', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTHMzTDhUanU1UWlmam9rd2FPQWFWY1Z5a0U1aWdBUG1KbFZQb3dCbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9vcmRlcnMiO3M6NToicm91dGUiO3M6MTI6ImFkbWluLm9yZGVycyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1771252576),
('GYhWYQzXb8FgvrBH6Fpb7Vn5L8C5z8kmnacEdZZB', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicW1aeExoRmUzUkRIak1Za0lDVUpSYTFCUHB5cFZFazl6V3ZWcXR1YiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1771236580),
('QxOkFMXryQicfVOYj0DGZJJALWneWob508i2AbJK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUTdjRWZxdVhsZVBUbGVVcDhtZ0ZmaG1XZzlOamd0REtJVTNCQVNxQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771236207);

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `user_id`, `order_id`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'First inquiry', 'This is the first inquiry', 'open', '2026-02-16 07:33:15', '2026-02-16 07:33:15');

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
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `wallet_balance` decimal(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`, `wallet_balance`) VALUES
(1, 'kavuma Dennis', 'kavumadennis11@gmail.com', NULL, '$2y$12$3jGLprn599xSvYayrt54BujNxeBpSR0pwjAPUEYHQxSz5xvHOebKu', 1, NULL, '2026-01-09 10:30:30', '2026-01-09 10:30:30', 0.00),
(2, 'tendo phillip', 'tendo@gmail.com', NULL, '$2y$12$WqofyOceR2..oQ9VMzLO8eF6/AB.3Yp3U7YynbyLn8YWukhjfyi5S', 0, NULL, '2026-01-12 14:28:32', '2026-02-15 18:39:03', 199200.01);

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `user_id`, `amount`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 2, 1000000.00, 'credit', 'Wallet Top-up', '2026-01-20 10:14:18', '2026-01-20 10:14:18'),
(2, 2, 799.99, 'debit', 'Payment for Order #ORD-69922BE07DC25', '2026-02-15 17:26:08', '2026-02-15 17:26:08'),
(3, 2, 200000.00, 'credit', 'Wallet Top-up', '2026-02-15 17:27:01', '2026-02-15 17:27:01'),
(4, 2, 1000000.00, 'debit', 'Payment for Order #ORD-69923CF728876', '2026-02-15 18:39:03', '2026-02-15 18:39:03');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist_items`
--

CREATE TABLE `wishlist_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlist_items`
--

INSERT INTO `wishlist_items` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(8, 1, 5, '2026-01-13 11:10:15', '2026-01-13 11:10:15'),
(9, 1, 2, '2026-01-13 11:17:42', '2026-01-13 11:17:42'),
(10, 2, 1, '2026-01-18 14:21:51', '2026-01-18 14:21:51'),
(11, 1, 1, '2026-02-15 10:57:01', '2026-02-15 10:57:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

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
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_histories_order_id_foreign` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_user_id_foreign` (`user_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_likes`
--
ALTER TABLE `product_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_likes_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `product_likes_product_id_foreign` (`product_id`);

--
-- Indexes for table `return_inquiries`
--
ALTER TABLE `return_inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_inquiries_user_id_foreign` (`user_id`),
  ADD KEY `return_inquiries_order_id_foreign` (`order_id`),
  ADD KEY `return_inquiries_product_id_foreign` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_tickets_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wallet_transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlist_items_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `wishlist_items_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_likes`
--
ALTER TABLE `product_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `return_inquiries`
--
ALTER TABLE `return_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_likes`
--
ALTER TABLE `product_likes`
  ADD CONSTRAINT `product_likes_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_inquiries`
--
ALTER TABLE `return_inquiries`
  ADD CONSTRAINT `return_inquiries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_inquiries_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_inquiries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `wallet_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD CONSTRAINT `wishlist_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
