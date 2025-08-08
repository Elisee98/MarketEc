-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 11:37 PM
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
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(4, 5, 'user_registered', 'User registered as vendor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 15:28:33'),
(5, 3, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 15:29:09'),
(6, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 17:48:11'),
(7, 3, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 17:48:23'),
(8, 3, 'user_activate', 'User niyoange855@gmail.com activateed by admin via quick action', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 17:54:05'),
(9, 3, 'user_activate', 'User mazi@gmail.com activateed by admin via quick action', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 17:54:26'),
(10, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 17:54:47'),
(11, 5, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 17:55:01'),
(12, 5, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:01:22'),
(13, 3, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:02:00'),
(14, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:02:08'),
(15, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:02:12'),
(16, 4, 'cart_add', 'Product ID: 28, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:04:35'),
(17, 4, 'cart_add', 'Product ID: 28, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:04:36'),
(18, 4, 'cart_add', 'Product ID: 27, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:04:38'),
(19, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:04:42'),
(20, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:05:10'),
(21, 4, 'cart_add', 'Product ID: 92, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:21:53'),
(22, 4, 'cart_add', 'Product ID: 92, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:21:54'),
(23, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 18:26:11'),
(24, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 19:49:55'),
(25, 4, 'cart_add', 'Product ID: 111, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 19:50:06'),
(26, 4, 'cart_add', 'Product ID: 111, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 19:50:10'),
(27, 4, 'cart_update', 'Product ID: 111, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 19:50:33'),
(28, 4, 'cart_update', 'Product ID: 92, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 19:50:35'),
(29, 4, 'cart_add', 'Product ID: 129, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 19:56:29'),
(30, 4, 'cart_add', 'Product ID: 127, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 20:52:42'),
(31, 4, 'cart_remove', 'Product ID: 111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 20:52:55'),
(32, 4, 'cart_remove', 'Product ID: 92', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 20:53:00'),
(33, 4, 'cart_remove', 'Product ID: 27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 20:53:05'),
(34, 4, 'cart_remove', 'Product ID: 28', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 20:53:08'),
(35, 4, 'cart_remove', 'Product ID: 129', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 20:53:15'),
(36, 4, 'cart_add', 'Product ID: 124, Quantity: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:31:00'),
(37, 4, 'cart_remove', 'Product ID: 127', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:31:18'),
(38, 4, 'wishlist_add', 'Product ID: 124', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:31:27'),
(39, 4, 'product_compare_add', 'Product ID: 124', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:31:44'),
(40, 4, 'wishlist_remove', 'Product ID: 124', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:31:51'),
(41, 4, 'product_compare_remove', 'Product ID: 124', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:32:19'),
(42, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:36:29'),
(43, 3, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:38:18'),
(44, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:42:13'),
(45, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:50:32'),
(46, 4, 'cart_add', 'Product ID: 129, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:51:21'),
(47, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:51:39'),
(48, 7, 'user_registered', 'User registered as vendor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:57:18'),
(49, 3, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:57:51'),
(50, 3, 'user_activate', 'User uwesisi@gmail.com activateed by admin via quick action', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:58:17'),
(51, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:58:49'),
(52, 7, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 21:59:10'),
(53, 7, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 22:01:15'),
(54, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 23:46:34'),
(55, 4, 'cart_update', 'Product ID: 124, Quantity: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 23:59:32'),
(56, 4, 'cart_update', 'Product ID: 124, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-20 23:59:33'),
(57, 4, 'product_compare_add', 'Product ID: 119', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:04:29'),
(58, 4, 'product_compare_clear', 'Cleared 1 products', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:06:01'),
(59, 4, 'cart_add', 'Product ID: 110, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:06:16'),
(60, 4, 'cart_add', 'Product ID: 110, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:06:19'),
(61, 4, 'cart_add', 'Product ID: 110, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:06:22'),
(62, 4, 'cart_update', 'Product ID: 110, Quantity: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:06:31'),
(63, 4, 'cart_update', 'Product ID: 110, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 00:06:32'),
(64, 4, 'product_compare_add', 'Product ID: 110', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:15:59'),
(65, 4, 'product_compare_add', 'Product ID: 109', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:16:03'),
(66, 4, 'product_compare_add', 'Product ID: 129', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:16:07'),
(67, 4, 'product_compare_add', 'Product ID: 127', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:16:12'),
(68, 4, 'product_compare_clear', 'Cleared 4 products', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:17:13'),
(69, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:18:09'),
(70, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:18:27'),
(71, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:19:23'),
(72, 7, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:19:47'),
(73, 7, 'cart_add', 'Product ID: 119, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:23:52'),
(74, 7, 'cart_add', 'Product ID: 119, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:23:57'),
(75, 7, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:29:54'),
(76, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:30:13'),
(77, 2, 'order_status_updated', 'Updated order #3 status to confirmed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:52:29'),
(78, 2, 'order_status_updated', 'Updated order #3 status to processing', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:52:45'),
(79, 2, 'order_status_updated', 'Updated order #3 status to shipped', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:53:00'),
(80, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:57:09'),
(81, 7, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:58:30'),
(82, 7, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:58:44'),
(83, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 05:58:51'),
(84, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:08:51'),
(85, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:08:55'),
(86, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:09:46'),
(87, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:11:42'),
(88, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:12:11'),
(89, 7, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:12:30'),
(90, 7, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:12:38'),
(91, 5, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:13:21'),
(92, 5, 'order_status_updated', 'Updated order #2 status to confirmed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:13:40'),
(93, 5, 'order_status_updated', 'Updated order #2 status to processing', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:13:55'),
(94, 5, 'order_status_updated', 'Updated order #2 status to shipped', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:14:03'),
(95, 5, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:14:42'),
(96, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:14:47'),
(97, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 06:16:12'),
(98, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 07:01:33'),
(99, 4, 'profile_update', 'Profile information updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 07:22:32'),
(100, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 07:23:12'),
(101, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 07:23:31'),
(102, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:10:26'),
(103, 3, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:10:43'),
(104, 3, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:11:15'),
(105, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:14:25'),
(106, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:23:46'),
(107, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:44:17'),
(108, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:44:52'),
(109, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:44:57'),
(110, 4, 'product_compare_add', 'Product ID: 106', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:45:07'),
(111, 4, 'product_compare_add', 'Product ID: 130', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:45:09'),
(112, 4, 'product_compare_add', 'Product ID: 125', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:45:10'),
(113, 4, 'product_compare_clear', 'Cleared 3 products', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:45:26'),
(114, 4, 'cart_add', 'Product ID: 109, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:46:10'),
(115, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:49:04'),
(116, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:49:22'),
(117, 2, 'order_status_updated', 'Updated order #4 status to confirmed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:49:49'),
(118, 2, 'order_status_updated', 'Updated order #4 status to processing', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:50:12'),
(119, 2, 'order_status_updated', 'Updated order #4 status to shipped', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:50:37'),
(120, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:51:09'),
(121, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:51:18'),
(122, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 09:51:50'),
(123, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:04:40'),
(124, 4, 'cart_add', 'Product ID: 130, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:05:05'),
(125, 4, 'cart_add', 'Product ID: 130, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:06:24'),
(126, 4, 'cart_add', 'Product ID: 130, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:06:26'),
(127, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:13:54'),
(128, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:14:55'),
(129, 4, 'product_compare_add', 'Product ID: 106', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:15:23'),
(130, 4, 'product_compare_add', 'Product ID: 130', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:15:26'),
(131, 4, 'product_compare_add', 'Product ID: 125', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:15:31'),
(132, 4, 'product_compare_clear', 'Cleared 3 products', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:15:52'),
(133, 4, 'product_compare_add', 'Product ID: 106', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:18:28'),
(134, 4, 'cart_add', 'Product ID: 125, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:19:33'),
(135, 4, 'cart_add', 'Product ID: 125, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:19:35'),
(136, 4, 'product_compare_clear', 'Cleared 1 products', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:19:54'),
(137, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:21:10'),
(138, 2, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:22:11'),
(139, 2, 'order_status_updated', 'Updated order #7 status to confirmed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:22:45'),
(140, 2, 'order_status_updated', 'Updated order #7 status to processing', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:23:09'),
(141, 2, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:24:31'),
(142, 4, 'user_login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:24:54'),
(143, 4, 'cart_add', 'Product ID: 125, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:25:33'),
(144, 4, 'cart_add', 'Product ID: 125, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:25:34'),
(145, 4, 'cart_add', 'Product ID: 125, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:25:35'),
(146, 4, 'cart_add', 'Product ID: 106, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:26:43'),
(147, 4, 'cart_add', 'Product ID: 106, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:26:44'),
(148, 4, 'cart_add', 'Product ID: 106, Quantity: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:26:45'),
(149, 4, 'cart_remove', 'Product ID: 125', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:27:11'),
(150, 4, 'user_logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-07-21 10:31:15');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `customer_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, '2025-07-20 11:54:03', '2025-07-20 11:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image_url`, `icon`, `parent_id`, `image`, `status`, `sort_order`, `is_featured`, `meta_title`, `meta_description`, `created_at`) VALUES
(1, 'Electronics', '', 'Electronic devices and gadgets', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 10:15:22'),
(33, 'Laptops & Computers', 'laptops', 'High-performance laptops and desktop computers', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 14:55:43'),
(34, 'Smartphones', 'smartphones', 'Latest smartphones and mobile devices', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 14:55:43'),
(35, 'Fashion & Clothing', 'fashion', 'Trendy clothing and fashion accessories', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 14:55:43'),
(36, 'Footwear', 'shoes', 'Comfortable and stylish shoes for all occasions', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 14:55:43'),
(37, 'Electronics', 'electronics', 'Consumer electronics and gadgets', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 14:55:43'),
(38, 'Accessories', 'accessories', 'Tech accessories and lifestyle products', NULL, NULL, NULL, NULL, 'active', 0, 0, NULL, NULL, '2025-07-20 14:55:43');

-- --------------------------------------------------------

--
-- Table structure for table `category_images`
--

CREATE TABLE `category_images` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `inquiry_type` varchar(50) DEFAULT 'general',
  `status` enum('new','in_progress','resolved','closed') DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `user_type` enum('customer','vendor','potential_vendor','other') NOT NULL,
  `status` enum('new','read','replied','closed') DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `type` enum('billing','shipping') NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `company` varchar(100) DEFAULT NULL,
  `address_line_1` varchar(200) NOT NULL,
  `address_line_2` varchar(200) DEFAULT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT 'Rwanda',
  `phone` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_profiles`
--

CREATE TABLE `customer_profiles` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `newsletter_subscribed` tinyint(1) DEFAULT 0,
  `preferred_language` varchar(10) DEFAULT 'en',
  `marketing_consent` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_profiles`
--

INSERT INTO `customer_profiles` (`id`, `customer_id`, `date_of_birth`, `gender`, `newsletter_subscribed`, `preferred_language`, `marketing_consent`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, NULL, 1, 'en', 0, '2025-07-20 07:43:11', '2025-07-20 07:43:11');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `success` tinyint(1) DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `data` text DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `shipping_address_id` int(11) DEFAULT NULL,
  `billing_address_id` int(11) DEFAULT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','refunded') DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `shipping_amount` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'RWF',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `payment_date` timestamp NULL DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `special_instructions` text DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL,
  `billing_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`billing_address`)),
  `shipping_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shipping_address`)),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `carrier` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `shipping_address_id`, `billing_address_id`, `status`, `subtotal`, `tax_amount`, `shipping_amount`, `discount_amount`, `total_amount`, `currency`, `payment_status`, `payment_date`, `payment_reference`, `special_instructions`, `tracking_number`, `shipped_at`, `delivered_at`, `shipping_cost`, `payment_method`, `billing_address`, `shipping_address`, `notes`, `created_at`, `updated_at`, `carrier`) VALUES
(1, 'ORD-20250721-F1A614', 4, 2, 1, 'pending', 180000.00, 32400.00, 0.00, 0.00, 214400.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-20 23:59:59', '2025-07-20 23:59:59', NULL),
(2, 'ORD-20250721-9E0917', 4, 1, 1, 'shipped', 520000.00, 93600.00, 0.00, 0.00, 615600.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'cash_on_delivery', NULL, NULL, NULL, '2025-07-21 00:06:49', '2025-07-21 06:14:03', NULL),
(3, 'ORD-20250721-4AAE8B', 7, 3, 3, 'shipped', 3400000.00, 612000.00, 0.00, 0.00, 4014000.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-21 05:25:08', '2025-07-21 05:53:00', NULL),
(4, 'ORD-20250721-2CD426', 4, 2, 1, 'shipped', 900000.00, 162000.00, 0.00, 0.00, 1064000.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-21 09:47:30', '2025-07-21 09:50:37', NULL),
(5, 'ORD-20250721-240B63', 4, 1, 1, 'pending', 80000.00, 14400.00, 0.00, 0.00, 96400.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-21 10:05:22', '2025-07-21 10:05:22', NULL),
(6, 'ORD-20250721-B9EA2B', 4, 1, 1, 'pending', 160000.00, 28800.00, 0.00, 0.00, 190800.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-21 10:06:35', '2025-07-21 10:06:35', NULL),
(7, 'ORD-20250721-A20C66', 4, 1, 1, 'processing', 240000.00, 43200.00, 0.00, 0.00, 285200.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-21 10:20:26', '2025-07-21 10:23:09', NULL),
(8, 'ORD-20250721-8D75F6', 4, 1, 1, 'pending', 2850000.00, 513000.00, 0.00, 0.00, 3365000.00, 'RWF', 'pending', NULL, NULL, '', NULL, NULL, NULL, 2000.00, 'mobile_money', NULL, NULL, NULL, '2025-07-21 10:27:20', '2025-07-21 10:27:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_sku` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `vendor_id`, `quantity`, `unit_price`, `total_price`, `product_name`, `product_sku`, `created_at`) VALUES
(1, 1, 124, 2, 1, 85000.00, 85000.00, '', '', '2025-07-20 23:59:59'),
(2, 1, 129, 2, 1, 95000.00, 95000.00, '', '', '2025-07-20 23:59:59'),
(3, 2, 110, 5, 1, 520000.00, 520000.00, '', '', '2025-07-21 00:06:49'),
(4, 3, 119, 2, 2, 1700000.00, 3400000.00, '', '', '2025-07-21 05:25:08'),
(5, 4, 109, 2, 1, 900000.00, 900000.00, '', '', '2025-07-21 09:47:30'),
(6, 5, 130, 5, 1, 80000.00, 80000.00, '', '', '2025-07-21 10:05:22'),
(7, 6, 130, 5, 2, 80000.00, 160000.00, '', '', '2025-07-21 10:06:35'),
(8, 7, 125, 2, 2, 120000.00, 240000.00, '', '', '2025-07-21 10:20:26'),
(9, 8, 106, 2, 3, 950000.00, 2850000.00, '', '', '2025-07-21 10:27:20');

-- --------------------------------------------------------

--
-- Table structure for table `order_notes`
--

CREATE TABLE `order_notes` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `gateway_transaction_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded','cancelled') DEFAULT 'pending',
  `gateway_response` text DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(26, 2, 1, 'Test Product 1753014359', 'test-product-1753014359', NULL, NULL, 'TES-1753014373', 100.00, NULL, 0.00, 0, NULL, NULL, 10, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 12:26:13', '2025-07-20 18:33:04', NULL, NULL),
(27, 2, 1, 'iphone 13 pro max', 'iphone-13-pro-max', 'easy to use', NULL, 'IPH-1753014847', 300000.00, NULL, 0.00, 0, 270000.00, NULL, 10, 5, 1.00, '', 'active', 0, NULL, NULL, 'smartphone', '2025-07-20 12:34:07', '2025-07-20 13:12:08', 'uploads/products/vendor_2_687ce23f6cfd1_1753014847.jpg', 'iphone'),
(28, 2, 1, 'iphone 15', 'iphone-15', 'Better with it\'s camera', NULL, 'IPH-1753014947', 2000000.00, NULL, 0.00, 0, 17000000.00, NULL, 21, 5, 1.00, '', 'active', 0, NULL, NULL, ', apple', '2025-07-20 12:35:47', '2025-07-20 13:12:08', 'uploads/products/vendor_2_687ce2a3ca681_1753014947.jpg', 'apple'),
(90, 5, 35, 'jean', 'jean', 'This is a great deal with girls outfit jean', NULL, 'JEA-1753034307', 7000.00, NULL, 0.00, 0, 9000.00, NULL, 21, 5, 1.00, '', 'active', 0, NULL, NULL, '', '2025-07-20 17:58:27', '2025-07-20 18:33:04', 'uploads/products/vendor_5_687d2e43068f0_1753034307.jpg', 'New'),
(91, 5, 35, 'Boys Jean', 'boys-jean', 'Imagine going so far without looking smart, Here for you', NULL, 'BOY-1753034460', 12000.00, NULL, 0.00, 0, 14000.00, NULL, 12, 5, NULL, '', 'active', 0, NULL, NULL, '', '2025-07-20 18:01:00', '2025-07-20 18:33:04', 'uploads/products/vendor_5_687d2edcf1206_1753034460.jpg', 'New Originated'),
(92, 5, 35, 'Sample Product from Fashion &amp; Clothing', 'sample-product-from-fashion-&amp;-clothing', 'This is a sample product to test the marketplace functionality.', NULL, '', 50000.00, NULL, 0.00, 0, NULL, NULL, 10, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:19:00', '2025-07-20 18:33:04', NULL, NULL),
(93, 5, 35, 'Classic Blue Jeans', 'classic-blue-jeans', 'Comfortable classic blue jeans made from premium denim. Perfect fit for casual and semi-formal occasions.', NULL, 'JEAN-CLASSIC-BLUE', 45000.00, NULL, 0.00, 0, 55000.00, NULL, 50, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 19:05:07', 'assets/images/jean1.jpg', 'Denim Co'),
(94, 5, 35, 'Slim Fit Dark Jeans', 'slim-fit-dark-jeans', 'Modern slim fit jeans in dark wash. Stylish and comfortable for everyday wear.', NULL, 'JEAN-SLIM-DARK', 52000.00, NULL, 0.00, 0, 65000.00, NULL, 35, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 19:05:07', 'assets/images/jean2.jpg', 'Urban Style'),
(95, 2, 35, 'Distressed Vintage Jeans', 'distressed-vintage-jeans', 'Trendy distressed jeans with vintage look. Perfect for casual outings and street style.', NULL, 'JEAN-VINTAGE-DIST', 48000.00, NULL, 0.00, 0, 58000.00, NULL, 25, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 19:05:07', 'assets/images/jean3.jpg', 'Retro Fashion'),
(96, 2, 35, 'High-Waist Skinny Jeans', 'high-waist-skinny-jeans', 'Fashionable high-waist skinny jeans for women. Flattering fit with stretch fabric.', NULL, 'JEAN-HW-SKINNY', 55000.00, NULL, 0.00, 0, 68000.00, NULL, 40, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 19:05:07', 'assets/images/jean4.jpg', 'Fashion Forward'),
(97, 2, 35, 'Relaxed Fit Jeans', 'relaxed-fit-jeans', 'Comfortable relaxed fit jeans for all-day comfort. Classic style that never goes out of fashion.', NULL, 'JEAN-RELAXED-FIT', 42000.00, NULL, 0.00, 0, 50000.00, NULL, 30, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 19:05:07', 'assets/images/jean5.jpg', 'Comfort Wear'),
(98, 2, 35, 'Premium Designer Jeans', 'premium-designer-jeans', 'High-end designer jeans with premium finishing. Luxury denim for special occasions.', NULL, 'JEAN-PREMIUM-DES', 85000.00, NULL, 0.00, 0, 100000.00, NULL, 15, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 19:05:07', 'assets/images/jean6.jpg', 'Designer Label'),
(99, 5, 33, 'Dell XPS 13 Plus', 'dell-xps-13-plus-new', 'Ultra-thin Dell XPS 13 with Intel Core i7, 16GB RAM, 512GB SSD.', NULL, 'DELL-XPS13-NEW', 1200000.00, NULL, 0.00, 0, NULL, NULL, 20, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 18:33:04', NULL, NULL),
(100, 2, 34, 'iPhone 15 Pro Max', 'iphone-15-pro-max-new', 'Latest iPhone 15 Pro Max with A17 Pro chip, 256GB storage, Pro camera system.', NULL, 'IPH15-PM-256-NEW', 1200000.00, NULL, 0.00, 0, NULL, NULL, 20, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 18:33:04', NULL, NULL),
(101, 5, 34, 'Google Pixel 8 Pro', 'google-pixel-8-pro-new', 'Google Pixel 8 Pro with Tensor G3 chip, 256GB storage, advanced AI photography.', NULL, 'PIX8-PRO-256-NEW', 800000.00, NULL, 0.00, 0, NULL, NULL, 20, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 18:33:04', NULL, NULL),
(102, 2, 36, 'Nike Air Max 270', 'nike-air-max-270-new', 'Comfortable Nike Air Max sneakers with excellent cushioning.', NULL, 'NIKE-AM270-NEW', 120000.00, NULL, 0.00, 0, NULL, NULL, 20, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 18:33:04', NULL, NULL),
(103, 2, 36, 'Adidas Ultraboost 22', 'adidas-ultraboost-22-new', 'Premium Adidas running shoes with Boost technology.', NULL, 'ADIDAS-UB22-NEW', 150000.00, NULL, 0.00, 0, NULL, NULL, 20, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 18:33:04', '2025-07-20 18:33:04', NULL, NULL),
(104, 2, 34, 'iPhone 15 Pro Max 256GB', 'iphone-15-pro-max-256gb', 'Latest iPhone 15 Pro Max with A17 Pro chip, 256GB storage, titanium design, and advanced Pro camera system.', NULL, 'IPH15-PM-256', 1350000.00, NULL, 0.00, 0, 1500000.00, NULL, 27, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/iPhone 15 Pro Max.jpg', 'Apple'),
(105, 2, 34, 'iPhone 14 Pro 128GB', 'iphone-14-pro-128gb', 'iPhone 14 Pro with Dynamic Island, A16 Bionic chip, 128GB storage, and Pro camera system.', NULL, 'IPH14-PRO-128', 1100000.00, NULL, 0.00, 0, 1250000.00, NULL, 11, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/iphone 1.jpg', 'Apple'),
(106, 2, 34, 'iPhone 13 Pro Max 512GB', 'iphone-13-pro-max-512gb', 'iPhone 13 Pro Max with A15 Bionic, 512GB storage, ProRes video recording, excellent battery life.', NULL, 'IPH13-PM-512', 950000.00, NULL, 0.00, 0, 1100000.00, NULL, 27, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-21 10:27:20', 'assets/images/iphone 2.jpg', 'Apple'),
(107, 2, 34, 'iPhone 12 Pro 256GB', 'iphone-12-pro-256gb', 'iPhone 12 Pro with A14 Bionic chip, 256GB storage, advanced camera system, and 5G connectivity.', NULL, 'IPH12-PRO-256', 800000.00, NULL, 0.00, 0, 950000.00, NULL, 13, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/ihone 3.jpg', 'Apple'),
(108, 5, 34, 'iPhone 15 Standard 128GB', 'iphone-15-standard-128gb', 'iPhone 15 with USB-C, A16 Bionic chip, 128GB storage, improved cameras and battery life.', NULL, 'IPH15-STD-128', 850000.00, NULL, 0.00, 0, 950000.00, NULL, 32, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/iphone 4.jpg', 'Apple'),
(109, 2, 34, 'Google Pixel 8 Pro 256GB', 'google-pixel-8-pro-256gb', 'Google Pixel 8 Pro with Tensor G3 chip, 256GB storage, advanced AI photography features.', NULL, 'PIX8-PRO-256', 900000.00, NULL, 0.00, 0, 1000000.00, NULL, 12, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-21 09:47:30', 'assets/images/Google Pixel 8 Pro.jpg', 'Google'),
(110, 5, 34, 'Google Pixel 7a 128GB', 'google-pixel-7a-128gb', 'Affordable Pixel 7a with Google Tensor G2, 128GB storage, excellent camera performance.', NULL, 'PIX7A-128', 520000.00, NULL, 0.00, 0, 600000.00, NULL, 46, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-21 00:06:49', 'assets/images/pixel1.jpg', 'Google'),
(111, 5, 34, 'Google Pixel 8 128GB', 'google-pixel-8-128gb', 'Google Pixel 8 with Tensor G3, 128GB storage, Magic Eraser, and 7 years of updates.', NULL, 'PIX8-STD-128', 750000.00, NULL, 0.00, 0, 850000.00, NULL, 27, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/pixel2.jpg', 'Google'),
(112, 5, 34, 'Google Pixel 6 Pro 256GB', 'google-pixel-6-pro-256gb', 'Pixel 6 Pro with Tensor chip, 256GB storage, professional photography features.', NULL, 'PIX6-PRO-256', 650000.00, NULL, 0.00, 0, 750000.00, NULL, 10, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/pixel3.jpg', 'Google'),
(113, 5, 34, 'Google Pixel 7 Pro 512GB', 'google-pixel-7-pro-512gb', 'Pixel 7 Pro with Tensor G2, 512GB storage, telephoto lens, and advanced computational photography.', NULL, 'PIX7-PRO-512', 800000.00, NULL, 0.00, 0, 900000.00, NULL, 49, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/pixel4.jpg', 'Google'),
(114, 2, 34, 'Google Pixel 6a 128GB', 'google-pixel-6a-128gb', 'Budget-friendly Pixel 6a with Google Tensor, 128GB storage, and flagship camera features.', NULL, 'PIX6A-128', 450000.00, NULL, 0.00, 0, 550000.00, NULL, 25, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/pixel5.jpg', 'Google'),
(115, 2, 34, 'Google Pixel 5 128GB', 'google-pixel-5-128gb', 'Pixel 5 with Snapdragon 765G, 128GB storage, 5G connectivity, and pure Android experience.', NULL, 'PIX5-128', 400000.00, NULL, 0.00, 0, 500000.00, NULL, 17, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/pixel6.jpg', 'Google'),
(116, 2, 33, 'MacBook Pro 16-inch M3 Max', 'macbook-pro-16-inch-m3-max', 'Powerful MacBook Pro with M3 Max chip, 32GB RAM, 1TB SSD. Perfect for professional work and creative tasks.', NULL, 'MBP-M3-16-1TB', 2800000.00, NULL, 0.00, 0, 3200000.00, NULL, 21, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/MacBook Pro 16-inch M3 Max.jpg', 'Apple'),
(117, 5, 33, 'Dell XPS 13 Plus', 'dell-xps-13-plus', 'Ultra-thin Dell XPS 13 with Intel Core i7, 16GB RAM, 512GB SSD. Ideal for business and productivity.', NULL, 'DELL-XPS13-512', 1400000.00, NULL, 0.00, 0, 1600000.00, NULL, 13, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/Dell XPS 13 Plus.jpg', 'Dell'),
(118, 2, 33, 'HP Pavilion Gaming Laptop', 'hp-pavilion-gaming-laptop', 'Gaming laptop with NVIDIA GTX 1650, AMD Ryzen 5, 8GB RAM, 256GB SSD. Great for gaming and multimedia.', NULL, 'HP-PAV-GTX1650', 950000.00, NULL, 0.00, 0, 1100000.00, NULL, 24, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/lap1.jpg', 'HP'),
(119, 2, 33, 'Lenovo ThinkPad X1 Carbon', 'lenovo-thinkpad-x1-carbon', 'Business laptop with Intel Core i5, 16GB RAM, 512GB SSD. Lightweight and durable for professionals.', NULL, 'LEN-X1C-512', 1700000.00, NULL, 0.00, 0, 1900000.00, NULL, 4, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-21 05:25:08', 'assets/images/lap2.jpg', 'Lenovo'),
(120, 5, 33, 'ASUS ROG Gaming Laptop', 'asus-rog-gaming-laptop', 'High-performance gaming laptop with NVIDIA RTX 3060, Intel Core i7, 16GB RAM, 1TB SSD.', NULL, 'ASUS-ROG-RTX3060', 1800000.00, NULL, 0.00, 0, 2000000.00, NULL, 12, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/lap3.jpg', 'ASUS'),
(121, 2, 33, 'Acer Swift 3 Ultrabook', 'acer-swift-3-ultrabook', 'Lightweight ultrabook with AMD Ryzen 7, 8GB RAM, 512GB SSD. Perfect for students and professionals.', NULL, 'ACER-SWIFT3-512', 850000.00, NULL, 0.00, 0, 1000000.00, NULL, 16, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/lap4.jpg', 'Acer'),
(122, 5, 36, 'Nike Air Max 270', 'nike-air-max-270', 'Comfortable Nike Air Max sneakers with excellent cushioning. Perfect for running and casual wear.', NULL, 'NIKE-AM270-BLK', 140000.00, NULL, 0.00, 0, 160000.00, NULL, 39, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/Nike Air Max 270.jpg', 'Nike'),
(123, 2, 36, 'Adidas Ultraboost 22', 'adidas-ultraboost-22', 'Premium Adidas running shoes with Boost technology. Superior comfort and performance.', NULL, 'ADIDAS-UB22-WHT', 175000.00, NULL, 0.00, 0, 200000.00, NULL, 22, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/Adidas Ultraboost 22.jpg', 'Adidas'),
(124, 2, 36, 'Classic White Sneakers', 'classic-white-sneakers', 'Versatile white sneakers perfect for any casual outfit. Comfortable and stylish.', NULL, 'SNEAK-WHT-CLASSIC', 85000.00, NULL, 0.00, 0, 100000.00, NULL, 35, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 23:59:59', 'assets/images/shoe1.jpg', 'Urban Style'),
(125, 2, 36, 'Black Running Shoes', 'black-running-shoes', 'Professional running shoes with advanced cushioning and breathable material.', NULL, 'RUN-BLK-PRO', 120000.00, NULL, 0.00, 0, 140000.00, NULL, 21, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-21 10:20:26', 'assets/images/shoe2.jpg', 'SportTech'),
(126, 2, 36, 'Canvas High-Top Sneakers', 'canvas-high-top-sneakers', 'Classic canvas high-top sneakers. Timeless design for casual and street style.', NULL, 'CANVAS-HT-CLASSIC', 75000.00, NULL, 0.00, 0, 90000.00, NULL, 37, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/shoe3.jpg', 'Retro Style'),
(127, 5, 36, 'Formal Leather Shoes', 'formal-leather-shoes', 'Elegant formal leather shoes for business and special occasions. Handcrafted quality.', NULL, 'FORMAL-LEATH-BRN', 110000.00, NULL, 0.00, 0, 130000.00, NULL, 31, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/shoe4.jpg', 'Executive'),
(128, 5, 36, 'Casual Canvas Sneakers', 'casual-canvas-sneakers', 'Comfortable canvas sneakers for everyday wear. Lightweight and breathable.', NULL, 'CANVAS-SNEAK-BLU', 55000.00, NULL, 0.00, 0, 70000.00, NULL, 30, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/shoe5.jpg', 'Comfort Plus'),
(129, 2, 36, 'Sport Training Shoes', 'sport-training-shoes', 'Multi-purpose training shoes for gym and outdoor activities. Durable and supportive.', NULL, 'SPORT-TRAIN-GRY', 95000.00, NULL, 0.00, 0, 115000.00, NULL, 19, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 23:59:59', 'assets/images/shoe6.jpg', 'FitGear'),
(130, 5, 36, 'Lifestyle Sneakers', 'lifestyle-sneakers', 'Trendy lifestyle sneakers with modern design. Perfect for casual outings.', NULL, 'LIFE-SNEAK-MIX', 80000.00, NULL, 0.00, 0, 95000.00, NULL, 26, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-21 10:06:35', 'assets/images/shoe7.jpg', 'Urban Life'),
(131, 5, 36, 'Premium Walking Shoes', 'premium-walking-shoes', 'Premium walking shoes with orthopedic support. Ideal for long walks and daily comfort.', NULL, 'WALK-PREM-ORTH', 130000.00, NULL, 0.00, 0, 150000.00, NULL, 37, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/shoe8.jpg', 'ComfortWalk'),
(132, 2, 36, 'Designer Fashion Sneakers', 'designer-fashion-sneakers', 'High-end designer sneakers with unique styling. Fashion-forward footwear for trendsetters.', NULL, 'DESIGN-FASH-LUX', 200000.00, NULL, 0.00, 0, 250000.00, NULL, 24, 5, NULL, NULL, 'active', 0, NULL, NULL, NULL, '2025-07-20 19:05:07', '2025-07-20 19:05:07', 'assets/images/shoe9.jpg', 'Designer Label');

-- --------------------------------------------------------

--
-- Table structure for table `product_attributes`
--

CREATE TABLE `product_attributes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `attribute_name` varchar(50) NOT NULL,
  `attribute_value` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_comparisons`
--

CREATE TABLE `product_comparisons` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `comparison_group_id` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(200) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `alt_text`, `is_primary`, `sort_order`, `created_at`) VALUES
(8, 1, 'uploads/products/macbook_pro_16_m3_max_1.jpg', NULL, 1, 0, '2025-07-20 11:53:24'),
(9, 1, 'uploads/products/macbook_pro_16_m3_max_2.jpg', NULL, 0, 0, '2025-07-20 11:53:24'),
(10, 1, 'uploads/products/macbook_pro_16_m3_max_3.jpg', NULL, 0, 0, '2025-07-20 11:53:24'),
(11, 1, 'uploads/products/vendor_2_687ce23f6cfd1_1753014847.jpg', NULL, 1, 0, '2025-07-20 12:34:07'),
(12, 1, 'uploads/products/vendor_2_687ce2a3ca681_1753014947.jpg', NULL, 1, 0, '2025-07-20 12:35:47'),
(13, 1, 'uploads/products/vendor_5_687d2e43068f0_1753034307.jpg', NULL, 1, 0, '2025-07-20 17:58:27'),
(14, 1, 'uploads/products/vendor_5_687d2edcf1206_1753034460.jpg', NULL, 1, 0, '2025-07-20 18:01:00');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `title` varchar(200) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `helpful_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','integer','boolean','json','text') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'MarketHub', 'string', 'Website name', 1, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(2, 'site_description', 'Multi-Vendor E-Commerce Platform for Musanze District', 'string', 'Website description', 1, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(3, 'site_email', 'info@markethub.rw', 'string', 'Main contact email', 1, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(4, 'site_phone', '+250 788 123 456', 'string', 'Main contact phone', 1, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(5, 'currency_code', 'RWF', 'string', 'Default currency code', 1, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(6, 'currency_symbol', 'RWF', 'string', 'Currency symbol', 1, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(7, 'tax_rate', '18.00', 'string', 'Default tax rate percentage', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(8, 'shipping_cost', '2000', 'string', 'Default shipping cost', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(9, 'vendor_commission', '5.00', 'string', 'Vendor commission percentage', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(10, 'max_upload_size', '5242880', 'integer', 'Maximum file upload size in bytes (5MB)', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(11, 'allowed_image_types', 'jpg,jpeg,png,gif,webp', 'string', 'Allowed image file extensions', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(12, 'email_verification_required', '0', 'boolean', 'Require email verification for new accounts', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(13, 'vendor_auto_approval', '0', 'boolean', 'Automatically approve vendor applications', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(14, 'product_auto_approval', '0', 'boolean', 'Automatically approve new products', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41'),
(15, 'maintenance_mode', '0', 'boolean', 'Enable maintenance mode', 0, '2025-07-20 01:16:41', '2025-07-20 01:16:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email_verification_token` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `password_reset_expires` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `user_type` enum('customer','vendor','admin') NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `email_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `avatar` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `language` varchar(10) DEFAULT 'en',
  `timezone` varchar(50) DEFAULT 'Africa/Kigali',
  `currency` varchar(10) DEFAULT 'RWF',
  `date_format` varchar(20) DEFAULT 'Y-m-d'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `email_verification_token`, `email_verified_at`, `password_reset_token`, `password_reset_expires`, `last_login_at`, `login_attempts`, `locked_until`, `first_name`, `last_name`, `phone`, `user_type`, `status`, `email_verified`, `created_at`, `updated_at`, `avatar`, `date_of_birth`, `gender`, `language`, `timezone`, `currency`, `date_format`) VALUES
(2, 'sage', 'byiringirosauf@gmail.com', '$2y$10$mr1pYjfpCNddLpFilso1S.FCetBAbIn3IIZ33llk5lVQNLfORv1A6', NULL, NULL, NULL, NULL, NULL, 0, NULL, 'sage', 'Byiringiro', '0792002198', 'vendor', 'active', 0, '2025-07-20 01:28:37', '2025-07-21 10:22:11', NULL, NULL, NULL, 'en', 'Africa/Kigali', 'RWF', 'Y-m-d'),
(3, 'admin', 'adminvendor@gmail.com', '$2y$10$9I8WncQLBH0SQxW1M3LTiOd1o3MM8X4OlSYrjoAjpH2oK4h9S6852', NULL, NULL, NULL, NULL, NULL, 0, NULL, 'Admin', 'vendor', NULL, 'admin', 'active', 0, '2025-07-20 01:50:00', '2025-07-21 09:10:43', NULL, NULL, NULL, 'en', 'Africa/Kigali', 'RWF', 'Y-m-d'),
(4, '', 'mazi@gmail.com', '$2y$10$iGoQGYUguVtbjznM47fq4uHztj.41NeHyxZMMW9bgBv7rEOne0wtm', NULL, NULL, NULL, NULL, NULL, 0, NULL, 'uwera', 'sisi', '+250790198335', 'customer', 'active', 0, '2025-07-20 07:43:11', '2025-07-21 10:24:54', NULL, '2003-03-14', 'female', 'en', 'Africa/Kigali', 'RWF', 'Y-m-d'),
(5, 'niyoange', 'niyoange855@gmail.com', '$2y$10$JdPDFQ1xfWZsR5EP6reK5ukD.A80WCuXrLC80CSW3sdvPevq8sT6.', NULL, NULL, NULL, NULL, NULL, 0, NULL, 'niyo', 'ange', '+250782373643', 'vendor', 'active', 0, '2025-07-20 15:28:33', '2025-07-21 06:13:21', NULL, NULL, NULL, 'en', 'Africa/Kigali', 'RWF', 'Y-m-d'),
(6, 'pending_vendor', 'pending@example.com', '$2y$10$08jLK2fmEhuWgqS519mxYOdKElST8A6qzq9wFeO0p7qBHXMgWp6rK', NULL, NULL, NULL, NULL, NULL, 0, NULL, 'John', 'Pending', '+250788999001', 'vendor', '', 0, '2025-07-20 15:44:04', '2025-07-20 15:44:04', NULL, NULL, NULL, 'en', 'Africa/Kigali', 'RWF', 'Y-m-d'),
(7, 'uwe', 'uwesisi@gmail.com', '$2y$10$2y8DmmgWVqUCd56hIfOCkuDz7ZxKrlE4HxGVhvPhOJBA.lsMY0JcS', NULL, NULL, NULL, NULL, NULL, 0, NULL, 'sisi', 'Uwe', '0790198335', 'vendor', 'active', 0, '2025-07-20 21:57:18', '2025-07-21 06:12:30', NULL, NULL, NULL, 'en', 'Africa/Kigali', 'RWF', 'Y-m-d');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `address_line_1` varchar(255) NOT NULL,
  `address_line_2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'Rwanda',
  `phone` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `address_type` enum('home','work','other') DEFAULT 'home',
  `recipient_name` varchar(255) DEFAULT NULL,
  `recipient_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `full_name`, `address_line_1`, `address_line_2`, `city`, `state`, `postal_code`, `country`, `phone`, `is_default`, `address_type`, `recipient_name`, `recipient_phone`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 'KG 15 Ave, House #123', 'Near City Market', 'Kigali', 'Kigali City', '00001', 'Rwanda', NULL, 1, 'home', 'uwera sisi', 'uwera', '2025-07-20 19:55:37', '2025-07-20 19:55:37'),
(2, 4, NULL, 'Musanze/Cyuve', 'Musanze/Cyuve', 'Musanze', 'Province', '0000', 'Rwanda', NULL, 0, 'home', NULL, NULL, '2025-07-20 21:51:05', '2025-07-20 21:51:05'),
(3, 7, NULL, 'Muhoza', 'Musanze/Cyuve', 'Musanze', 'Province', '0000', 'Rwanda', NULL, 1, 'home', NULL, NULL, '2025-07-21 05:24:46', '2025-07-21 05:24:46');

-- --------------------------------------------------------

--
-- Table structure for table `user_interactions`
--

CREATE TABLE `user_interactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `interaction_type` enum('view','wishlist','cart','purchase','compare','search') NOT NULL,
  `interaction_value` decimal(10,2) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendor_applications`
--

CREATE TABLE `vendor_applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `business_type` varchar(100) DEFAULT NULL,
  `business_license` varchar(255) DEFAULT NULL,
  `tax_id` varchar(100) DEFAULT NULL,
  `business_address` text DEFAULT NULL,
  `business_phone` varchar(20) DEFAULT NULL,
  `business_email` varchar(255) DEFAULT NULL,
  `business_description` text DEFAULT NULL,
  `years_in_business` int(11) DEFAULT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `social_media_links` text DEFAULT NULL,
  `product_categories` text DEFAULT NULL,
  `expected_monthly_sales` decimal(10,2) DEFAULT NULL,
  `bank_account_name` varchar(255) DEFAULT NULL,
  `bank_account_number` varchar(100) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `application_status` enum('pending','approved','rejected','under_review') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendor_stores`
--

CREATE TABLE `vendor_stores` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `store_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `logo_url` varchar(500) DEFAULT NULL,
  `banner_url` varchar(500) DEFAULT NULL,
  `store_description` text DEFAULT NULL,
  `store_logo` varchar(255) DEFAULT NULL,
  `store_banner` varchar(255) DEFAULT NULL,
  `business_license` varchar(100) DEFAULT NULL,
  `tax_id` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT 'Rwanda',
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `social_media` text DEFAULT NULL,
  `business_hours` text DEFAULT NULL,
  `delivery_areas` text DEFAULT NULL,
  `minimum_order` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT 0.00,
  `total_reviews` int(11) DEFAULT 0,
  `total_sales` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `status` enum('pending','approved','rejected','suspended') DEFAULT 'pending',
  `commission_rate` decimal(5,2) DEFAULT 10.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `shipping_policy` text DEFAULT NULL,
  `return_policy` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_stores`
--

INSERT INTO `vendor_stores` (`id`, `vendor_id`, `store_name`, `description`, `logo_url`, `banner_url`, `store_description`, `store_logo`, `store_banner`, `business_license`, `tax_id`, `address`, `city`, `state`, `postal_code`, `country`, `phone`, `email`, `website`, `social_media`, `business_hours`, `delivery_areas`, `minimum_order`, `delivery_fee`, `rating`, `total_reviews`, `total_sales`, `is_featured`, `status`, `commission_rate`, `created_at`, `updated_at`, `shipping_policy`, `return_policy`) VALUES
(1, 2, 'sage store', NULL, NULL, NULL, 'It\'s wide store and very clear store with all products, we sell phones', NULL, NULL, '2345362', '8796543', 'musanze/rwambogo', 'Musanze', 'Northern Province', '0000', 'Rwanda', '0782373641', 'imanizabayopazzo855@gmail.com', '', NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, 0, 'approved', 10.00, '2025-07-20 01:28:39', '2025-07-20 18:07:22', NULL, NULL),
(2, 5, 'Fashion &amp; Clothing', NULL, NULL, NULL, 'We sell clothes at low cost and do delivery from wherever you are', NULL, NULL, 'Agaseke group ltd', '23456787', 'Musanze/Cyuve', 'Musanze', 'Northern Province', '0000', 'Rwanda', '0793194904', 'agaseke@gmail.com', '', NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, 0, 'approved', 10.00, '2025-07-20 15:28:33', '2025-07-20 17:54:05', NULL, NULL),
(3, 6, 'Pending_vendor Store', NULL, NULL, NULL, 'Official store for pending_vendor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rwanda', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, 0, 'pending', 10.00, '2025-07-20 18:19:00', '2025-07-20 18:19:00', NULL, NULL),
(4, 7, 'sisi free', NULL, NULL, NULL, 'We sell fruits at low cost and do delivery from wherever you are', NULL, NULL, 'sis group ltd', '23423432', 'Muhoza', 'Musanze', 'Northern Province', '0000', 'Rwanda', '0793194904', 'agaseke@gmail.com', '', NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, 0, 'approved', 10.00, '2025-07-20 21:57:18', '2025-07-20 21:58:17', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_activity_logs_user` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`customer_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `idx_categories_featured` (`is_featured`),
  ADD KEY `idx_categories_sort` (`sort_order`);

--
-- Indexes for table `category_images`
--
ALTER TABLE `category_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category_id` (`category_id`),
  ADD KEY `idx_is_primary` (`is_primary`);

--
-- Indexes for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_inquiry_type` (`inquiry_type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_messages_status` (`status`),
  ADD KEY `idx_contact_messages_user_type` (`user_type`),
  ADD KEY `idx_contact_messages_created_at` (`created_at`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_id` (`customer_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_ip_address` (`ip_address`),
  ADD KEY `idx_attempted_at` (`attempted_at`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_read_at` (`read_at`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_orders_customer` (`customer_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_payment_date` (`payment_date`),
  ADD KEY `idx_orders_tracking` (`tracking_number`),
  ADD KEY `idx_orders_payment_status` (`payment_status`),
  ADD KEY `idx_orders_order_number` (`order_number`),
  ADD KEY `idx_orders_shipping_address` (`shipping_address_id`),
  ADD KEY `idx_orders_billing_address` (`billing_address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `idx_order_items_vendor` (`vendor_id`);

--
-- Indexes for table `order_notes`
--
ALTER TABLE `order_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_expires_at` (`expires_at`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_customer_id` (`customer_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_payment_reference` (`payment_reference`);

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
-- Indexes for table `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_comparisons`
--
ALTER TABLE `product_comparisons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_comparison_group` (`comparison_group_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`product_id`,`customer_id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `idx_reviews_product` (`product_id`),
  ADD KEY `idx_reviews_customer` (`customer_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_last_activity` (`last_activity`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email_verified` (`email_verified_at`),
  ADD KEY `idx_users_last_login` (`last_login_at`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_is_default` (`is_default`),
  ADD KEY `idx_user_addresses_user_default` (`user_id`,`is_default`);

--
-- Indexes for table `user_interactions`
--
ALTER TABLE `user_interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_vendor_id` (`vendor_id`),
  ADD KEY `idx_interaction_type` (`interaction_type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_application_status` (`application_status`),
  ADD KEY `idx_submitted_at` (`submitted_at`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `vendor_stores`
--
ALTER TABLE `vendor_stores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vendor_stores_vendor_id` (`vendor_id`),
  ADD KEY `idx_vendor_stores_status` (`status`),
  ADD KEY `idx_vendor_stores_created_at` (`created_at`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist_item` (`customer_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `category_images`
--
ALTER TABLE `category_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_notes`
--
ALTER TABLE `order_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `product_attributes`
--
ALTER TABLE `product_attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_comparisons`
--
ALTER TABLE `product_comparisons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_interactions`
--
ALTER TABLE `user_interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_stores`
--
ALTER TABLE `vendor_stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `category_images`
--
ALTER TABLE `category_images`
  ADD CONSTRAINT `category_images_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `customer_addresses_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  ADD CONSTRAINT `customer_profiles_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_notes`
--
ALTER TABLE `order_notes`
  ADD CONSTRAINT `order_notes_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_notes_ibfk_2` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_notes_ibfk_3` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD CONSTRAINT `product_attributes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_comparisons`
--
ALTER TABLE `product_comparisons`
  ADD CONSTRAINT `product_comparisons_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_comparisons_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_ibfk_3` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_interactions`
--
ALTER TABLE `user_interactions`
  ADD CONSTRAINT `user_interactions_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_interactions_ibfk_2` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_interactions_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  ADD CONSTRAINT `vendor_applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendor_applications_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `vendor_stores`
--
ALTER TABLE `vendor_stores`
  ADD CONSTRAINT `vendor_stores_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
