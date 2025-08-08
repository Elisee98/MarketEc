-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 20, 2025 at 08:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `markethub`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `sku` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `is_featured` tinyint(1) DEFAULT 0,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `min_stock_level` int(11) DEFAULT 5,
  `weight` decimal(8,2) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive','out_of_stock') DEFAULT 'active',
  `featured` tinyint(1) DEFAULT 0,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image_url` varchar(255) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `category_id`, `name`, `slug`, `description`, `short_description`, `sku`, `price`, `original_price`, `discount_percentage`, `is_featured`, `compare_price`, `cost_price`, `stock_quantity`, `min_stock_level`, `weight`, `dimensions`, `status`, `featured`, `meta_title`, `meta_description`, `tags`, `created_at`, `updated_at`, `image_url`, `brand`) VALUES
(1, 2, 1, 'MacBook Pro 16-inch M3 Max', '', 'The most powerful MacBook Pro ever with M3 Max chip, 16-inch Liquid Retina XDR display, up to 128GB unified memory, and up to 8TB SSD storage. Perfect for professional video editing, 3D rendering, and software development.', NULL, 'MBP-16-M3MAX-001', 2499.00, NULL, 0.00, 0, 2799.00, NULL, 15, 5, 2.16, '35.57 x 24.81 x 1.68 cm', 'active', 0, NULL, NULL, 'laptop, macbook, apple, professional, m3 max, 16 inch', '2025-07-20 10:54:46', '2025-07-20 11:08:01', 'uploads/products/macbook_pro_16_m3_max_1.jpg', 'Apple'),
(26, 2, 1, 'Test Product 1753014359', 'test-product-1753014359', NULL, NULL, 'TES-1753014373', 100.00, NULL, 0.00, 0, NULL, NULL, 10, 5, NULL, NULL, '', 0, NULL, NULL, NULL, '2025-07-20 12:26:13', '2025-07-20 13:21:23', NULL, NULL),
(27, 2, 1, 'iphone 13 pro max', 'iphone-13-pro-max', 'easy to use', NULL, 'IPH-1753014847', 300000.00, NULL, 0.00, 0, 270000.00, NULL, 10, 5, 1.00, '', 'active', 0, NULL, NULL, 'smartphone', '2025-07-20 12:34:07', '2025-07-20 13:12:08', 'uploads/products/vendor_2_687ce23f6cfd1_1753014847.jpg', 'iphone'),
(28, 2, 1, 'iphone 15', 'iphone-15', 'Better with it\'s camera', NULL, 'IPH-1753014947', 2000000.00, NULL, 0.00, 0, 17000000.00, NULL, 21, 5, 1.00, '', 'active', 0, NULL, NULL, ', apple', '2025-07-20 12:35:47', '2025-07-20 13:12:08', 'uploads/products/vendor_2_687ce2a3ca681_1753014947.jpg', 'apple'),
(90, 5, 35, 'jean', 'jean', 'This is a great deal with girls outfit jean', NULL, 'JEA-1753034307', 7000.00, NULL, 0.00, 0, 9000.00, NULL, 21, 5, 1.00, '', '', 0, NULL, NULL, '', '2025-07-20 17:58:27', '2025-07-20 17:58:27', 'uploads/products/vendor_5_687d2e43068f0_1753034307.jpg', 'New'),
(91, 5, 35, 'Boys Jean', 'boys-jean', 'Imagine going so far without looking smart, Here for you', NULL, 'BOY-1753034460', 12000.00, NULL, 0.00, 0, 14000.00, NULL, 12, 5, NULL, '', '', 0, NULL, NULL, '', '2025-07-20 18:01:00', '2025-07-20 18:01:00', 'uploads/products/vendor_5_687d2edcf1206_1753034460.jpg', 'New Originated'),
(92, 5, 1, 'Sample Product from Fashion &amp; Clothing', 'sample-product-from-fashion-&amp;-clothing', 'This is a sample product to test the marketplace functionality.', NULL, '', 50000.00, NULL, 0.00, 0, NULL, NULL, 10, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:19:00', '2025-07-20 18:19:00', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_products_vendor` (`vendor_id`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_status` (`status`),
  ADD KEY `idx_products_original_price` (`original_price`),
  ADD KEY `idx_products_discount` (`discount_percentage`),
  ADD KEY `idx_products_featured` (`is_featured`),
  ADD KEY `idx_products_vendor_status` (`vendor_id`,`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
