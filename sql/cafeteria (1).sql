-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Apr 27, 2025 at 04:53 PM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cafeteria`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `username`, `password`) VALUES
(1, 'admin1', '$2y$10$5aQaI6zhCF3C1bmK2lVbDuMj27NTQAqSXr54/tHffguriIQ.FLwxC'),
(2, 'admin2', '$2y$10$B7zoSqJsG9aXcNiqkXplj.bvoPBY6cxW7P5JbLKK6fiQFpF5or7Om');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comments` text,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `order_id`, `user_id`, `rating`, `comments`, `submitted_at`) VALUES
(1, 33, 37, 5, 'thank you', '2025-04-20 08:03:52'),
(2, 34, 37, 2, 'it is good', '2025-04-20 20:47:40'),
(3, 35, 37, 5, 'it is amazing, thanks', '2025-04-20 21:20:25'),
(4, 39, 37, 5, 'Thanks for this amazing experience', '2025-04-21 07:15:35'),
(5, 44, 37, 4, 'Thank you, I like the website.', '2025-04-23 00:39:16'),
(6, 45, 37, 5, 'Mashallah Your food is very delicious.', '2025-04-24 23:07:01');

-- --------------------------------------------------------

--
-- Table structure for table `loyalty_accounts`
--

CREATE TABLE `loyalty_accounts` (
  `loyalty_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `points_balance` int(11) NOT NULL DEFAULT '0',
  `date_joined` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `loyalty_accounts`
--

INSERT INTO `loyalty_accounts` (`loyalty_id`, `user_id`, `points_balance`, `date_joined`, `last_updated`) VALUES
(1, 37, 19, '2025-04-19 11:14:08', '2025-04-24 23:01:08'),
(2, 1, 1, '2025-04-19 11:47:38', '2025-04-19 11:47:38'),
(3, 40, 0, '2025-04-21 09:12:38', '2025-04-21 09:12:38'),
(4, 41, 0, '2025-04-23 00:32:11', '2025-04-23 00:32:11'),
(5, 42, 0, '2025-04-23 13:30:06', '2025-04-23 13:30:06'),
(6, 43, 0, '2025-04-23 13:30:55', '2025-04-23 13:30:55'),
(7, 44, 0, '2025-04-26 08:43:46', '2025-04-26 08:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `loyalty_transactions`
--

CREATE TABLE `loyalty_transactions` (
  `transaction_id` int(11) NOT NULL,
  `loyalty_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `points_change` int(11) NOT NULL COMMENT 'Positive for earned, negative for redeemed',
  `transaction_type` enum('earn','redeem','adjust') NOT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `loyalty_transactions`
--

INSERT INTO `loyalty_transactions` (`transaction_id`, `loyalty_id`, `order_id`, `points_change`, `transaction_type`, `transaction_date`, `notes`) VALUES
(1, 2, 16, 1, 'earn', '2025-04-19 11:47:38', 'Historical points adjustment'),
(2, 1, 15, 2, 'earn', '2025-04-19 11:47:38', 'Historical points adjustment'),
(3, 1, 23, 1, 'earn', '2025-04-19 11:47:38', 'Historical points adjustment'),
(4, 1, 24, 1, 'earn', '2025-04-19 11:47:38', 'Historical points adjustment'),
(5, 1, 25, 1, 'earn', '2025-04-19 11:47:38', 'Historical points adjustment'),
(6, 1, 26, 1, 'earn', '2025-04-19 11:47:38', 'Historical points adjustment'),
(7, 1, 27, 1, 'earn', '2025-04-19 12:15:48', 'Points earned from order'),
(8, 1, 28, 2, 'earn', '2025-04-19 12:44:06', 'Points earned from order'),
(9, 1, 29, 1, 'earn', '2025-04-20 06:49:45', 'Points earned from order'),
(10, 1, 30, 3, 'earn', '2025-04-20 06:51:39', 'Points earned from order'),
(11, 1, 31, 2, 'earn', '2025-04-20 06:52:34', 'Points earned from order'),
(12, 1, 32, -15, 'redeem', '2025-04-20 06:55:11', 'Points redeemed for 15% discount'),
(13, 1, 32, 1, 'earn', '2025-04-20 06:55:11', 'Points earned from order'),
(14, 1, 33, 1, 'earn', '2025-04-20 07:27:47', 'Points earned from order'),
(15, 1, 34, 1, 'earn', '2025-04-20 20:46:58', 'Points earned from order'),
(16, 1, 35, 1, 'earn', '2025-04-20 20:55:17', 'Points earned from order'),
(17, 1, 36, 1, 'earn', '2025-04-20 22:54:01', 'Points earned from order'),
(18, 1, 37, 1, 'earn', '2025-04-20 22:55:26', 'Points earned from order'),
(19, 1, 38, 1, 'earn', '2025-04-20 23:08:42', 'Points earned from order'),
(20, 1, 39, 1, 'earn', '2025-04-20 23:10:13', 'Points earned from order'),
(21, 1, 40, 1, 'earn', '2025-04-21 07:32:26', 'Points earned from order'),
(22, 1, 41, 1, 'earn', '2025-04-21 07:33:46', 'Points earned from order'),
(23, 1, 42, 2, 'earn', '2025-04-21 07:47:12', 'Points earned from order'),
(24, 1, 43, 1, 'earn', '2025-04-22 23:22:55', 'Points earned from order'),
(25, 1, 44, 1, 'earn', '2025-04-23 00:36:51', 'Points earned from order'),
(26, 1, 45, 5, 'earn', '2025-04-24 23:01:08', 'Points earned from order');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `productID` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(30) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`productID`, `name`, `description`, `price`, `category`, `stock`, `image`, `created_at`) VALUES
(2, 'Fresh Juice', 'Fresh fruit blend', '15.99', 'drinks', 15, 'fresh-juices.jpg', '2025-02-25 17:22:22'),
(3, 'Croissant', 'Flaky French croissant', '11.99', 'desserts', 25, 'croissant.jpg', '2025-02-25 17:22:22'),
(4, 'Cookies', 'Assorted cookies', '7.99', 'desserts', 30, 'cookies.jpg', '2025-02-25 17:22:22'),
(5, 'Sandwich', 'Toasted bread with fresh ingredients', '14.99', 'meals', 20, 'sandwich.jpg', '2025-02-25 17:22:22'),
(6, 'Shawarma', 'Classic chicken shawarma', '19.99', 'meals', 18, 'shawarma.jpg', '2025-02-25 17:22:22'),
(7, 'Carrot Cake', 'Moist and delicious carrot cake', '12.99', 'desserts', 10, 'carrot-cake.jpg', '2025-02-25 17:22:22'),
(8, 'Fruit Salad', 'Fresh and healthy fruit salad', '10.99', 'desserts', 12, 'fruit-salad.jpg', '2025-02-25 17:22:22'),
(9, 'Granola Bar', 'Crunchy and nutritious granola bar', '5.99', 'snacks', 30, 'granola-bar.jpg', '2025-02-25 17:22:22'),
(10, 'Popcorn', 'Classic buttered popcorn', '4.99', 'snacks', 40, 'popcorn.jpg', '2025-02-25 17:22:22'),
(11, 'Water', 'Pure bottled water', '2.99', 'drinks', 50, 'water.jpg', '2025-02-25 17:22:22'),
(13, 'Coffee', 'Freshly brewed coffee', '17.99', 'drinks', 20, 'coffee.jpg', '2025-04-20 06:37:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderID` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` varchar(25) NOT NULL DEFAULT 'Processing',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `estimated_time` datetime DEFAULT NULL,
  `discount_applied` decimal(5,2) DEFAULT '0.00',
  `loyalty_points_earned` int(11) DEFAULT '0',
  `loyalty_points_redeemed` int(11) DEFAULT '0',
  `points_awarded` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderID`, `user_id`, `total_price`, `status`, `created_at`, `estimated_time`, `discount_applied`, `loyalty_points_earned`, `loyalty_points_redeemed`, `points_awarded`) VALUES
(1, 1, '50.00', 'Completed', '2025-04-20 06:43:43', NULL, '0.00', 0, 0, 0),
(2, 37, '12.00', 'Completed', '2025-04-20 06:43:48', NULL, '0.00', 0, 0, 0),
(11, 37, '12.00', 'Completed', '2025-04-20 06:43:53', NULL, '0.00', 0, 0, 0),
(12, 37, '20.00', 'Completed', '2025-04-20 06:45:39', NULL, '0.00', 0, 0, 0),
(13, 37, '13.00', 'Completed', '2025-04-20 06:44:40', NULL, '0.00', 0, 0, 0),
(14, 37, '3.00', 'Completed', '2025-04-20 06:44:35', NULL, '0.00', 0, 0, 0),
(15, 37, '38.00', 'Completed', '2025-04-19 11:47:38', NULL, '0.00', 2, 0, 1),
(16, 1, '3.00', 'Completed', '2025-04-19 11:47:38', NULL, '0.00', 1, 0, 1),
(17, 37, '5.00', 'Completed', '2025-04-20 06:44:33', NULL, '0.00', 0, 0, 0),
(18, 37, '15.00', 'Completed', '2025-04-20 06:44:29', NULL, '0.00', 0, 0, 0),
(19, 37, '13.00', 'Completed', '2025-04-20 06:44:26', NULL, '0.00', 0, 0, 0),
(20, 37, '5.00', 'Completed', '2025-04-20 06:44:21', NULL, '0.00', 0, 0, 0),
(21, 37, '16.00', 'Completed', '2025-04-20 06:44:13', NULL, '0.00', 0, 0, 0),
(22, 37, '15.99', 'Completed', '2025-04-20 06:44:09', NULL, '0.00', 0, 0, 0),
(23, 37, '5.99', 'Completed', '2025-04-19 11:47:38', NULL, '0.00', 1, 0, 1),
(24, 37, '10.99', 'Completed', '2025-04-19 11:47:38', NULL, '0.00', 1, 0, 1),
(25, 37, '17.99', 'Completed', '2025-04-19 11:47:38', NULL, '0.00', 1, 0, 1),
(26, 37, '15.99', 'Completed', '2025-04-19 11:47:38', NULL, '0.00', 1, 0, 1),
(27, 37, '12.99', 'Completed', '2025-04-20 06:43:59', NULL, '0.00', 1, 0, 1),
(28, 37, '8.98', 'Completed', '2025-04-20 04:57:14', NULL, '0.00', 2, 0, 1),
(29, 37, '7.99', 'Completed', '2025-04-20 06:50:29', NULL, '0.00', 1, 0, 1),
(30, 37, '36.97', 'Completed', '2025-04-20 06:52:12', NULL, '0.00', 3, 0, 1),
(31, 37, '27.98', 'Completed', '2025-04-20 06:52:42', NULL, '0.00', 2, 0, 1),
(32, 37, '16.99', 'Completed', '2025-04-20 06:55:37', NULL, '3.00', 1, 15, 1),
(33, 37, '14.99', 'Completed', '2025-04-20 07:28:09', NULL, '0.00', 1, 0, 1),
(34, 37, '15.98', 'Completed', '2025-04-20 20:47:11', NULL, '0.00', 1, 0, 1),
(35, 37, '11.99', 'Completed', '2025-04-20 20:55:44', NULL, '0.00', 1, 0, 1),
(36, 37, '14.99', 'Completed', '2025-04-20 22:54:50', NULL, '0.00', 1, 0, 1),
(37, 37, '11.99', 'Completed', '2025-04-20 23:09:03', NULL, '0.00', 1, 0, 1),
(38, 37, '15.98', 'Completed', '2025-04-20 23:09:07', NULL, '0.00', 1, 0, 1),
(39, 37, '15.99', 'Completed', '2025-04-21 07:02:27', NULL, '0.00', 1, 0, 1),
(40, 37, '11.99', 'Completed', '2025-04-21 07:32:59', NULL, '0.00', 1, 0, 1),
(41, 37, '15.98', 'Completed', '2025-04-21 07:46:27', NULL, '0.00', 1, 0, 1),
(42, 37, '31.98', 'Completed', '2025-04-22 18:07:37', NULL, '0.00', 2, 0, 1),
(43, 37, '11.99', 'Completed', '2025-04-22 23:23:35', NULL, '0.00', 1, 0, 1),
(44, 37, '11.99', 'Completed', '2025-04-23 00:37:40', NULL, '0.00', 1, 0, 1),
(45, 37, '67.95', 'Completed', '2025-04-24 23:03:31', NULL, '0.00', 5, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `menu_item_id`, `quantity`, `price`, `created_at`) VALUES
(2, 1, 2, 1, '30.00', '2025-02-25 19:41:35'),
(3, 2, 3, 1, '11.99', '2025-02-25 19:43:40'),
(4, 11, 3, 1, '11.99', '2025-02-25 21:53:55'),
(5, 12, 6, 1, '19.99', '2025-02-25 21:55:53'),
(6, 13, 7, 1, '12.99', '2025-02-25 22:00:52'),
(7, 14, 11, 1, '2.99', '2025-02-26 09:51:06'),
(9, 15, 6, 1, '19.99', '2025-02-26 11:35:43'),
(10, 16, 11, 1, '2.99', '2025-03-19 16:07:22'),
(11, 17, 10, 1, '4.99', '2025-03-19 16:09:57'),
(12, 18, 5, 1, '14.99', '2025-03-19 16:31:06'),
(13, 19, 7, 1, '12.99', '2025-03-19 16:49:23'),
(14, 20, 10, 1, '4.99', '2025-03-19 19:09:05'),
(15, 21, 2, 1, '15.99', '2025-03-19 19:23:45'),
(16, 22, 2, 1, '15.99', '2025-03-19 20:30:20'),
(17, 23, 9, 1, '5.99', '2025-03-19 20:45:13'),
(18, 24, 8, 1, '10.99', '2025-03-20 04:49:33'),
(20, 26, 2, 1, '15.99', '2025-04-11 23:47:40'),
(21, 27, 7, 1, '12.99', '2025-04-19 12:15:48'),
(22, 28, 9, 1, '5.99', '2025-04-19 12:44:06'),
(23, 28, 11, 1, '2.99', '2025-04-19 12:44:06'),
(24, 29, 4, 1, '7.99', '2025-04-20 06:49:45'),
(25, 30, 2, 1, '15.99', '2025-04-20 06:51:39'),
(26, 30, 11, 1, '2.99', '2025-04-20 06:51:39'),
(27, 30, 13, 1, '17.99', '2025-04-20 06:51:39'),
(28, 31, 3, 1, '11.99', '2025-04-20 06:52:34'),
(29, 31, 2, 1, '15.99', '2025-04-20 06:52:34'),
(30, 32, 6, 1, '19.99', '2025-04-20 06:55:11'),
(31, 33, 5, 1, '14.99', '2025-04-20 07:27:47'),
(32, 34, 4, 2, '7.99', '2025-04-20 20:46:58'),
(33, 35, 3, 1, '11.99', '2025-04-20 20:55:17'),
(34, 36, 5, 1, '14.99', '2025-04-20 22:54:01'),
(35, 37, 3, 1, '11.99', '2025-04-20 22:55:26'),
(36, 38, 4, 2, '7.99', '2025-04-20 23:08:42'),
(37, 39, 2, 1, '15.99', '2025-04-20 23:10:13'),
(38, 40, 3, 1, '11.99', '2025-04-21 07:32:26'),
(39, 41, 4, 2, '7.99', '2025-04-21 07:33:46'),
(40, 42, 2, 2, '15.99', '2025-04-21 07:47:12'),
(41, 43, 3, 1, '11.99', '2025-04-22 23:22:55'),
(42, 44, 3, 1, '11.99', '2025-04-23 00:36:51'),
(43, 45, 2, 1, '15.99', '2025-04-24 23:01:08'),
(44, 45, 4, 1, '7.99', '2025-04-24 23:01:08'),
(45, 45, 8, 1, '10.99', '2025-04-24 23:01:08'),
(46, 45, 7, 1, '12.99', '2025-04-24 23:01:08'),
(47, 45, 6, 1, '19.99', '2025-04-24 23:01:08');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `paymentID` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(25) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `card_number` varchar(20) DEFAULT NULL,
  `expiry_date` varchar(10) DEFAULT NULL,
  `cvc` varchar(5) DEFAULT NULL,
  `loyalty_discount` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`paymentID`, `order_id`, `amount`, `payment_method`, `created_at`, `card_number`, `expiry_date`, `cvc`, `loyalty_discount`) VALUES
(1, 1, '50.00', 'Credit Card', '2025-02-25 19:41:35', '1234567812345678', '12/25', '123', '0.00'),
(2, 11, '11.99', 'Cash', '2025-02-25 21:53:55', NULL, NULL, NULL, '0.00'),
(3, 12, '19.99', 'Cash', '2025-02-25 21:55:53', NULL, NULL, NULL, '0.00'),
(4, 13, '12.99', 'Credit Card', '2025-02-25 22:00:52', '1111111111111111', '01/31', '111', '0.00'),
(5, 14, '2.99', 'Cash', '2025-02-26 09:51:06', NULL, NULL, NULL, '0.00'),
(6, 15, '37.98', 'Cash', '2025-02-26 11:35:43', NULL, NULL, NULL, '0.00'),
(7, 16, '2.99', 'Cash', '2025-03-19 16:07:22', NULL, NULL, NULL, '0.00'),
(8, 17, '4.99', 'Cash', '2025-03-19 16:09:57', NULL, NULL, NULL, '0.00'),
(9, 18, '14.99', 'Cash', '2025-03-19 16:31:06', NULL, NULL, NULL, '0.00'),
(10, 19, '12.99', 'Cash', '2025-03-19 16:49:23', NULL, NULL, NULL, '0.00'),
(11, 20, '4.99', 'Cash', '2025-03-19 19:09:05', NULL, NULL, NULL, '0.00'),
(12, 21, '15.99', 'Cash', '2025-03-19 19:23:45', NULL, NULL, NULL, '0.00'),
(13, 22, '15.99', 'Cash', '2025-03-19 20:30:20', NULL, NULL, NULL, '0.00'),
(14, 23, '5.99', 'Cash', '2025-03-19 20:45:13', NULL, NULL, NULL, '0.00'),
(15, 24, '10.99', 'Cash', '2025-03-20 04:49:33', NULL, NULL, NULL, '0.00'),
(16, 25, '17.99', 'Cash', '2025-03-20 11:08:53', NULL, NULL, NULL, '0.00'),
(17, 26, '15.99', 'Cash', '2025-04-11 23:47:40', NULL, NULL, NULL, '0.00'),
(18, 27, '12.99', 'Cash', '2025-04-19 12:15:48', NULL, NULL, NULL, '0.00'),
(19, 28, '8.98', 'Cash', '2025-04-19 12:44:06', NULL, NULL, NULL, '0.00'),
(20, 29, '7.99', 'Cash', '2025-04-20 06:49:45', NULL, NULL, NULL, '0.00'),
(21, 30, '36.97', 'Cash', '2025-04-20 06:51:39', NULL, NULL, NULL, '0.00'),
(22, 31, '27.98', 'Cash', '2025-04-20 06:52:34', NULL, NULL, NULL, '0.00'),
(23, 32, '16.99', 'Cash', '2025-04-20 06:55:11', NULL, NULL, NULL, '3.00'),
(24, 33, '14.99', 'Cash', '2025-04-20 07:27:47', NULL, NULL, NULL, '0.00'),
(25, 34, '15.98', 'Cash', '2025-04-20 20:46:58', NULL, NULL, NULL, '0.00'),
(26, 35, '11.99', 'Cash', '2025-04-20 20:55:17', NULL, NULL, NULL, '0.00'),
(27, 36, '14.99', 'Cash', '2025-04-20 22:54:01', NULL, NULL, NULL, '0.00'),
(28, 37, '11.99', 'Cash', '2025-04-20 22:55:26', NULL, NULL, NULL, '0.00'),
(29, 38, '15.98', 'Cash', '2025-04-20 23:08:42', NULL, NULL, NULL, '0.00'),
(30, 39, '15.99', 'Cash', '2025-04-20 23:10:13', NULL, NULL, NULL, '0.00'),
(31, 40, '11.99', 'Cash', '2025-04-21 07:32:26', NULL, NULL, NULL, '0.00'),
(32, 41, '15.98', 'Cash', '2025-04-21 07:33:46', NULL, NULL, NULL, '0.00'),
(33, 42, '31.98', 'Cash', '2025-04-21 07:47:12', NULL, NULL, NULL, '0.00'),
(34, 43, '11.99', 'Cash', '2025-04-22 23:22:55', NULL, NULL, NULL, '0.00'),
(35, 44, '11.99', 'Cash', '2025-04-23 00:36:51', NULL, NULL, NULL, '0.00'),
(36, 45, '67.95', 'Cash', '2025-04-24 23:01:08', NULL, NULL, NULL, '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `shopping_cart`
--

CREATE TABLE `shopping_cart` (
  `cartID` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `shopping_cart`
--

INSERT INTO `shopping_cart` (`cartID`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(4, 39, 10, 1, '2025-03-20 04:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `points_balance` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `username`, `email`, `password`, `created_at`, `reset_token_hash`, `reset_token_expires_at`, `points_balance`) VALUES
(1, 'Rwydh', 'user1@example.com', '$2y$10$examplehash', '2025-02-05 16:07:57', NULL, NULL, 0),
(2, 'rwydh', 'user2@example.com', '$2y$10$examplehash', '2025-02-05 17:15:40', NULL, NULL, 0),
(16, 'sasha', 'user16@example.com', '$2y$10$examplehash', '2025-02-11 20:07:03', NULL, NULL, 0),
(32, 'sara', 'sara@gmail.com', '$2y$10$NPmJn91HVEi4qsGYsD7gkewOt1a2XyWddrNEvY3G.mgRk.oR/Za8i', '2025-02-11 20:43:14', NULL, NULL, 0),
(33, 'ahmed', 'ahmed@gmail.com', '$2y$10$V4uj9yFe4c9u3bIVDFFwTeS28UkxMAHC5JEVfmMQQVEW5aPrA71q2', '2025-02-11 20:44:36', NULL, NULL, 0),
(34, 'alaa', 'alaa@hotmail.com', '$2y$10$7Vp/K19AygNB9.eMdvnOh.DszN8NG.qGOyBoOTtuHreonxoEODK8O', '2025-02-11 20:52:04', NULL, NULL, 0),
(35, 'reem', 'reem@hotmail.com', '$2y$10$2jldd4Padu0.anaHsMaT0uFc.ViIlY6ORx8MzDCAdtAI2VkISqVOq', '2025-02-12 00:32:37', NULL, NULL, 0),
(37, 'test2', 'test2@gmail.com', '$2y$10$.1ZvARbh4tTwV4DR82REUekhfnlczPX12PSmSL4PApTL/yGx..c.C', '2025-02-25 18:58:25', NULL, NULL, 0),
(39, 'test3', 'test3@gmail.com', '$2y$10$lhW3I1wbJmPDtlIJ4oEbsO8G4t8GVK2cZ0qNLBUeC3phIyaJVPhAK', '2025-03-20 03:47:49', NULL, NULL, 0),
(40, 'shroq', 'shroogz.6801@gmail.com', '$2y$10$KLLBhyNmGkHkcxwkZ42sMeK2eATBjrHrwrvsWa8iM3NkTGPsU4lmG', '2025-04-21 09:12:38', '0650e5c96a84230d2e291e696bb5d8cd6b07dd1c925274e6e27adf55a11628af', '2025-04-23 07:27:29', 0),
(41, 'test3', 'test3@gmail.com', '$2y$10$o7zAEbdYOqRcXfUEw2jgJ.EsFfAfkWa83OH3LbD/VD39T6/SQXyBG', '2025-04-23 00:32:11', NULL, NULL, 0),
(42, 'll', 'll@gmail.com', '$2y$10$G2j1jgjR1Lma449b3PbS2.OtM9J4IX2exzEVEPIdt5VIeAtbAiob6', '2025-04-23 13:30:06', NULL, NULL, 0),
(43, 'test2', 'test2@gmail.com', '$2y$10$I3Ss/UR1Nhks9B3lHUPy7umoSN1S0xP9LI7PwoYsxbIvZk8qqthZO', '2025-04-23 13:30:55', NULL, NULL, 0),
(44, 'test3', 'test3@gmail.com', '$2y$10$hPqkezqgSa5zJo.J2DuUhuyqMqws7I7RiELn2T0V2ojHrutbdi4bS', '2025-04-26 08:43:46', NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `loyalty_accounts`
--
ALTER TABLE `loyalty_accounts`
  ADD PRIMARY KEY (`loyalty_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `loyalty_transactions`
--
ALTER TABLE `loyalty_transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `loyalty_id` (`loyalty_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `orders_ibfk_1` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD UNIQUE KEY `order_id` (`order_id`,`menu_item_id`),
  ADD KEY `menu_item_id` (`menu_item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`paymentID`),
  ADD UNIQUE KEY `order_id` (`order_id`);

--
-- Indexes for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD PRIMARY KEY (`cartID`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `reset_token_hash` (`reset_token_hash`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loyalty_accounts`
--
ALTER TABLE `loyalty_accounts`
  MODIFY `loyalty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `loyalty_transactions`
--
ALTER TABLE `loyalty_transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `paymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  MODIFY `cartID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`orderID`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`userID`);

--
-- Constraints for table `loyalty_accounts`
--
ALTER TABLE `loyalty_accounts`
  ADD CONSTRAINT `loyalty_accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`userID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loyalty_transactions`
--
ALTER TABLE `loyalty_transactions`
  ADD CONSTRAINT `loyalty_transactions_ibfk_1` FOREIGN KEY (`loyalty_id`) REFERENCES `loyalty_accounts` (`loyalty_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `loyalty_transactions_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`orderID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`userID`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`productID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`orderID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`orderID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD CONSTRAINT `shopping_cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`userID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `shopping_cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`productID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
