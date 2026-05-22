-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 04:49 PM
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
-- Database: `yans_pizza`
--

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
(4, '2026_05_02_201053_create_products_table', 1),
(5, '2026_05_02_201149_create_orders_table', 1),
(6, '2026_05_02_201355_create_order_items_table', 1),
(7, '2026_05_04_162720_add_is_available_to_products_table', 1),
(8, '2026_05_04_183948_create_product_options_table', 1),
(9, 'add_image_to_products_table', 1),
(10, 'delivery_fields_to_orders_table', 1),
(11, '2026_05_05_191509_create_user_addresses_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Cash on Delivery',
  `delivery_time` varchar(255) NOT NULL DEFAULT 'ASAP',
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `phone`, `address`, `payment_method`, `delivery_time`, `status`, `total_amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 'Jomt', '09672473966', 'Lozano', 'Cash on Delivery', 'ASAP', 'completed', 280.00, NULL, '2026-05-04 11:11:07', '2026-05-04 11:12:03'),
(2, 2, 'Jomt', '09672473966', 'lozano', 'Cash on Delivery', 'ASAP', 'completed', 280.00, NULL, '2026-05-04 11:18:42', '2026-05-05 11:06:39'),
(3, 2, 'Jomt', '09672473966', 'Hogwarts', 'Cash on Delivery', 'ASAP', 'completed', 280.00, NULL, '2026-05-04 11:25:08', '2026-05-05 11:06:48'),
(4, 2, 'Jomt', '09672473966', 'Lozano', 'Cash on Delivery', 'ASAP', 'completed', 12.00, NULL, '2026-05-05 11:05:37', '2026-05-05 11:06:21'),
(5, 2, 'Jomt', '09672473966', 'Lozano', 'Cash on Delivery', 'ASAP', 'submitted', 161.00, NULL, '2026-05-06 01:36:48', '2026-05-06 01:36:48'),
(6, 2, 'Jomt', '09672473966', 'purok,mars', 'Cash on Delivery', 'ASAP', 'submitted', 12.00, NULL, '2026-05-19 10:41:05', '2026-05-19 10:41:05'),
(7, 2, 'Jomt', '09672473966', 'Balay ni Goku', 'Cash on Delivery', 'ASAP', 'submitted', 70.00, NULL, '2026-05-20 02:35:06', '2026-05-20 02:35:06'),
(11, 2, 'Jomt', '09672473966', 'Sitio San Goku, purok7/11', 'Cash on Delivery', 'ASAP', 'submitted', 77.20, NULL, '2026-05-21 05:45:14', '2026-05-21 05:45:14'),
(12, 2, 'Jomt', '09672473966', 'purok san goku', 'Cash on Delivery', 'ASAP', 'submitted', 1078.59, NULL, '2026-05-21 15:30:50', '2026-05-21 15:30:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Double Cheese Pizza', 1, 280.00, 280.00, '2026-05-04 11:11:07', '2026-05-04 11:11:07'),
(2, 2, 1, 'Double Cheese Pizza', 1, 280.00, 280.00, '2026-05-04 11:18:42', '2026-05-04 11:18:42'),
(3, 3, 1, 'Double Cheese Pizza', 1, 280.00, 280.00, '2026-05-04 11:25:08', '2026-05-04 11:25:08'),
(4, 4, 2, 'Yakult', 1, 12.00, 12.00, '2026-05-05 11:05:37', '2026-05-05 11:05:37'),
(5, 5, 2, 'Yakult', 8, 12.00, 96.00, '2026-05-06 01:36:48', '2026-05-06 01:36:48'),
(6, 5, 3, 'Burger Double Meat', 1, 65.00, 65.00, '2026-05-06 01:36:48', '2026-05-06 01:36:48'),
(7, 6, 2, 'Yakult', 1, 12.00, 12.00, '2026-05-19 10:41:05', '2026-05-19 10:41:05'),
(8, 7, 9, 'Chicken Burger', 2, 35.00, 70.00, '2026-05-20 02:35:06', '2026-05-20 02:35:06'),
(9, 11, 2, 'Yakult', 6, 0.00, 0.00, '2026-05-21 05:45:14', '2026-05-21 05:45:14'),
(10, 11, 10, 'Matcha Tea (Small)', 2, 38.60, 77.20, '2026-05-21 05:45:14', '2026-05-21 05:45:14'),
(11, 12, 10, 'Matcha Tea (Small)', 1, 38.60, 38.60, '2026-05-21 15:30:50', '2026-05-21 15:30:50'),
(12, 12, 10, 'Matcha Tea (Large)', 1, 165.00, 165.00, '2026-05-21 15:30:50', '2026-05-21 15:30:50'),
(13, 12, 11, 'Orange Juice (Large)', 1, 45.00, 45.00, '2026-05-21 15:30:50', '2026-05-21 15:30:50'),
(14, 12, 9, 'Chicken Burger (Small)', 1, 35.00, 35.00, '2026-05-21 15:30:50', '2026-05-21 15:30:50'),
(15, 12, 3, 'Burger Double Meat (Regular)', 1, 65.00, 65.00, '2026-05-21 15:30:50', '2026-05-21 15:30:50'),
(16, 12, 1, 'Double Cheese Pizza (Small/ 8inch)', 1, 280.00, 280.00, '2026-05-21 15:30:50', '2026-05-21 15:30:50'),
(17, 12, 1, 'Double Cheese Pizza (24 inch)', 1, 449.99, 449.99, '2026-05-21 15:30:50', '2026-05-21 15:30:50');

--
-- Triggers `order_items`
--
DELIMITER $$
CREATE TRIGGER `trg_order_items_after_delete` AFTER DELETE ON `order_items` FOR EACH ROW BEGIN
    UPDATE orders
    SET total_amount = COALESCE((
        SELECT SUM(subtotal)
        FROM order_items
        WHERE order_id = OLD.order_id
    ), 0)
    WHERE id = OLD.order_id;
    END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_order_items_after_insert` AFTER INSERT ON `order_items` FOR EACH ROW BEGIN
    UPDATE orders
    SET total_amount = (
        SELECT SUM(subtotal)
        FROM order_items
        WHERE order_id = NEW.order_id
    )
    WHERE id = NEW.order_id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_order_items_after_update` AFTER UPDATE ON `order_items` FOR EACH ROW BEGIN
    UPDATE orders
    SET total_amount = (
        SELECT SUM(subtotal)
        FROM order_items
        WHERE order_id = NEW.order_id
    )
    WHERE id = NEW.order_id;
END
$$
DELIMITER ;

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
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category`, `image`, `stock`, `created_at`, `updated_at`, `is_available`) VALUES
(1, 'Double Cheese Pizza', 'Cheddar, Parmesan, Mozzarella', 280.00, 'Pizza', '1778045094_Ultimate_Double_Cheese_Pizza_Pull_🧀___Extra_Cheesy,_Melted_Perfection_.jpg', 0, '2026-05-04 11:09:54', '2026-05-05 21:24:54', 1),
(2, 'Yakult', 'Probiotic Milk\r\nProbiotic drinks contains good bacteria, these bacteria is good for the heart.', 12.00, 'Beverage', '1778045130_yakult__.jpg', 0, NULL, '2026-05-19 10:43:41', 1),
(3, 'Burger Double Meat', NULL, 65.00, 'Burger', '1778045072_birgir.jpg', 0, '2026-05-05 21:24:11', '2026-05-05 21:24:32', 1),
(5, 'Pepperoni Pizza', NULL, 165.00, 'Pizza', '1778058935_pepperonin.jpg', 0, '2026-05-06 01:15:35', '2026-05-06 01:15:35', 1),
(7, 'Pepperoni Pizza', NULL, 165.00, 'Pizza', '1778060572_pepperonin.jpg', 0, '2026-05-06 01:42:52', '2026-05-06 01:42:52', 1),
(9, 'Chicken Burger', 'Burger but the patty is chicken', 35.00, 'Burger', '1779325037_16ae3dea8ef79dd521601b7193558482.jpg', 0, '2026-05-20 02:18:11', '2026-05-20 16:57:17', 1),
(10, 'Matcha Tea', 'Matcha nutritional facts \r\nA half teaspoon (2 grams) of matcha contains:\r\nCalories: 5 calories\r\nProtein: 3 grams.\r\nFat: 0 grams.\r\nCarbohydrates: 0 grams.\r\nFiber: 2 grams.\r\nSugar: 0 grams.', 38.60, 'Beverage', '1779335828_It_looks_like_Gtown_has_gone_Matcha_wild_while_we’re_away_on_holidays!_I_can’t_wait_to_see_the_posters_in_person!_Awesome_product_roll_out_@bellesdays_@beansqueeze_and_@ruckagency_🍵.jpg', 0, '2026-05-20 19:57:08', '2026-05-20 19:57:08', 1),
(11, 'Orange Juice', 'Fresh squeeze orange juice', 25.00, 'Beverage', '1779385079_orens.jpg', 0, '2026-05-21 09:37:59', '2026-05-21 09:37:59', 1),
(12, 'Coke', 'coca cola soda', 15.00, 'Beverage', '1779417618_coke.jpg', 0, '2026-05-21 18:40:18', '2026-05-21 18:40:18', 1),
(13, 'Coke', 'COLA', 35.00, 'Beverage', '1779422896_coke.jpg', 0, '2026-05-21 20:08:16', '2026-05-21 20:08:16', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_options`
--

CREATE TABLE `product_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_options`
--

INSERT INTO `product_options` (`id`, `product_id`, `name`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 'Small/ 8inch', 280.00, '2026-05-04 11:09:54', '2026-05-04 11:09:54'),
(2, 1, '24 inch', 449.99, '2026-05-04 11:09:54', '2026-05-04 11:09:54'),
(4, 5, '8\"', 165.00, '2026-05-06 01:15:35', '2026-05-06 01:15:35'),
(6, 7, '8\"', 165.00, '2026-05-06 01:42:52', '2026-05-06 01:42:52'),
(14, 9, 'Small', 35.00, '2026-05-20 17:13:48', '2026-05-20 17:13:48'),
(15, 9, 'Large', 70.00, '2026-05-20 17:13:48', '2026-05-20 17:13:48'),
(16, 10, 'Small', 38.60, '2026-05-20 19:57:08', '2026-05-20 19:57:08'),
(17, 10, 'Large', 165.00, '2026-05-20 19:57:08', '2026-05-20 19:57:08'),
(18, 3, 'Regular', 65.00, '2026-05-21 06:14:46', '2026-05-21 06:14:46'),
(19, 3, 'Large', 130.00, '2026-05-21 06:14:46', '2026-05-21 06:14:46'),
(22, 11, 'Small', 25.00, '2026-05-21 12:10:50', '2026-05-21 12:10:50'),
(23, 11, 'Large', 45.00, '2026-05-21 12:10:50', '2026-05-21 12:10:50'),
(24, 12, 'Regular', 15.00, '2026-05-21 18:40:18', '2026-05-21 18:40:18'),
(25, 12, 'Large', 25.00, '2026-05-21 18:40:18', '2026-05-21 18:40:18'),
(26, 13, 'Regular', 35.00, '2026-05-21 20:08:16', '2026-05-21 20:08:16'),
(27, 13, 'Large', 80.00, '2026-05-21 20:08:16', '2026-05-21 20:08:16');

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
('0jPsmGIZlwEBMxDSwHYGYmA3Gq0XYNLsBmuOX28W', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiU3JtTVJFVDl4RDFjUkd5WXdJY1oxNWROMFBTSFFxS3VQVk0yc25peSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDEvYWRtaW4vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE1OiJhZG1pbi5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1779408974),
('2CgJ7Z9w0X9zLhw33cyQkJsS0xtSuiRKo0G8Qhxo', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOW55V3VXdzJFd1RJcFBWamxzVXVFMkx6OXA2Wm1hTkhBMEF0aFhjTyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDEvYWRtaW4vcHJvZHVjdHMiO3M6NToicm91dGUiO3M6MTQ6ImFkbWluLnByb2R1Y3RzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1779423131),
('j8Fl1su0LAZ0aGBTIcK84yf8dQhx2q9XAeCwnNvV', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNUQzcWNUZU8xVXRTVEZBMExTc205UEJnTGV3N1UyM2NUSG1SVmg3cSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMS9hZG1pbi9vcmRlcnMiO3M6NToicm91dGUiO3M6MTI6ImFkbWluLm9yZGVycyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1779394994),
('o48mZuVfdCLFc1tqSx68S9KcO9RkScK8kdribJRt', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiMVExbUFMblloQzBRRHptZ0tma0pvUnJndVZJVzFBVmUyT3NKZ1VLTyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDEvbWVudSI7czo1OiJyb3V0ZSI7czoxNDoicHJvZHVjdHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6NDoiY2FydCI7YTo0OntzOjY6IjJfYmFzZSI7YTo2OntzOjEwOiJwcm9kdWN0X2lkIjtpOjI7czo5OiJvcHRpb25faWQiO3M6NDoiYmFzZSI7czo0OiJuYW1lIjtzOjY6Illha3VsdCI7czo5OiJzaXplX25hbWUiO047czo1OiJwcmljZSI7ZDoxMjtzOjg6InF1YW50aXR5IjtpOjE7fXM6NToiMTFfMjAiO2E6Njp7czoxMDoicHJvZHVjdF9pZCI7aToxMTtzOjk6Im9wdGlvbl9pZCI7czoyOiIyMCI7czo0OiJuYW1lIjtzOjEyOiJPcmFuZ2UgSnVpY2UiO3M6OToic2l6ZV9uYW1lIjtzOjU6IlNtYWxsIjtzOjU6InByaWNlIjtkOjI1O3M6ODoicXVhbnRpdHkiO2k6MTt9czo1OiIxMV8yMSI7YTo2OntzOjEwOiJwcm9kdWN0X2lkIjtpOjExO3M6OToib3B0aW9uX2lkIjtzOjI6IjIxIjtzOjQ6Im5hbWUiO3M6MTI6Ik9yYW5nZSBKdWljZSI7czo5OiJzaXplX25hbWUiO3M6NToiTGFyZ2UiO3M6NToicHJpY2UiO2Q6NDU7czo4OiJxdWFudGl0eSI7aToxO31zOjU6IjExXzIyIjthOjY6e3M6MTA6InByb2R1Y3RfaWQiO2k6MTE7czo5OiJvcHRpb25faWQiO3M6MjoiMjIiO3M6NDoibmFtZSI7czoxMjoiT3JhbmdlIEp1aWNlIjtzOjk6InNpemVfbmFtZSI7czo1OiJTbWFsbCI7czo1OiJwcmljZSI7ZDoyNTtzOjg6InF1YW50aXR5IjtpOjE7fX19', 1779394268),
('WLUhLY4WJnjzYBYdnAX1OIfapUrBwcQZ8i4hE6Th', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidWwwQlRMSzdkOGI3YW5IaU5JaE9pUElpVVZlZm1Ud0xDUGxlWThBdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDEvbWVudSI7czo1OiJyb3V0ZSI7czoxNDoicHJvZHVjdHMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1779408130);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Darrow O Lykos', 'ReapperOfMars@email.com', NULL, NULL, '$2y$12$hxsk9Dc9Ioo4IuACEL2uS.LTG0QS90ZxDJXq4ZEinTFUrsT2xthLy', 'admin', 'owqWtHzLY5rUnoJgA92RfhB4GHfNpmELbxVPueThwhMzsaaq9ZqNvtw5lfza', '2026-05-04 11:07:20', '2026-05-04 11:07:20'),
(2, 'Jomt', 'UnderTale@email.com', '09672473966', NULL, '$2y$12$vTW6QRJ9NsXQfNHytnAysOVW7JIJUcSOZ1IUWW2zFMbjbDFcIwPVW', 'user', 'NqdAOM1x2jPb8IvPgxfa1bDhkFrMlBhaNlJFyhrUuL8GdO0AfRW5uN8bUyWb', '2026-05-04 11:10:41', '2026-05-04 11:11:07');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL DEFAULT 'Home',
  `phone` varchar(255) DEFAULT NULL,
  `full_address` text NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_orders`
-- (See below for the actual view)
--
CREATE TABLE `view_orders` (
`order_id` bigint(20) unsigned
,`customer_name` varchar(255)
,`phone` varchar(255)
,`address` text
,`total_amount` decimal(10,2)
,`status` varchar(255)
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_order_items`
-- (See below for the actual view)
--
CREATE TABLE `view_order_items` (
`id` bigint(20) unsigned
,`order_id` bigint(20) unsigned
,`product_name` varchar(255)
,`quantity` int(11)
,`price` decimal(10,2)
,`subtotal` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Structure for view `view_orders`
--
DROP TABLE IF EXISTS `view_orders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_orders`  AS SELECT `o`.`id` AS `order_id`, `o`.`customer_name` AS `customer_name`, `o`.`phone` AS `phone`, `o`.`address` AS `address`, `o`.`total_amount` AS `total_amount`, `o`.`status` AS `status`, `o`.`created_at` AS `created_at` FROM `orders` AS `o` ;

-- --------------------------------------------------------

--
-- Structure for view `view_order_items`
--
DROP TABLE IF EXISTS `view_order_items`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_order_items`  AS SELECT `oi`.`id` AS `id`, `oi`.`order_id` AS `order_id`, `oi`.`product_name` AS `product_name`, `oi`.`quantity` AS `quantity`, `oi`.`price` AS `price`, `oi`.`subtotal` AS `subtotal` FROM `order_items` AS `oi` ;

--
-- Indexes for dumped tables
--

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_options`
--
ALTER TABLE `product_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_options_product_id_foreign` (`product_id`);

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
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_addresses_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `product_options`
--
ALTER TABLE `product_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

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
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_options`
--
ALTER TABLE `product_options`
  ADD CONSTRAINT `product_options_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
