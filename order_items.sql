-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 04:42 PM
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
