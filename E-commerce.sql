-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 16, 2026 at 05:45 PM
-- Server version: 26.7.0
-- PHP Version: 8.6.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `E-commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ID` int NOT NULL,
  `login` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID`, `login`, `password`) VALUES
(1, 'admin_dave', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `title` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`) VALUES
(26, 'Batteries'),
(27, 'Chargers'),
(28, 'Audio'),
(29, 'Accessories'),
(30, 'Gadgets');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `prod_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` int NOT NULL,
  `created_date` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `prod_id`, `quantity`, `price`, `created_date`) VALUES
(27, 3, 11, 1, 1500, 1796718594),
(31, 3, 15, 3, 1800, 1796718866),
(32, 3, 16, 1, 7900, 1796718866),
(38, 3, 16, 9, 7900, 1796719170),
(39, 3, 15, 1, 1800, 1796719170),
(40, 3, 19, 2, 9900, 1797150301),
(41, 3, 20, 1, 11900, 1797150301),
(42, 3, 20, 1, 11900, 1797151063),
(43, 3, 15, 1, 1800, 1797155133),
(44, 3, 20, 1, 11900, 1797247919),
(45, 3, 11, 5, 1500, 1797248456),
(46, 3, 22, 10, 10900, 1797248550),
(52, 3, 19, 3, 9900, 1797268914),
(53, 3, 15, 1, 1800, 1797270583),
(54, 3, 17, 2, 8500, 1797270583),
(55, 3, 16, 1, 7900, 1797270583),
(56, 3, 14, 3, 4500, 1797270583),
(57, 3, 19, 4, 9900, 1797270583),
(58, 3, 11, 4, 1500, 1797270583),
(59, 3, 17, 2, 8500, 1797327813);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `image` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `price` int NOT NULL,
  `category_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `image`, `price`, `category_id`) VALUES
(10, 'CR2032 x5', 'Pack of 5 CR2032 3V lithium coin cell batteries.', 'item_01/1.webp', 1200, 26),
(11, 'AA Alkaline x4', 'Pack of 4 AA alkaline batteries, 2600 mAh.', 'item_02/1.webp', 1500, 26),
(12, 'AAA Ultra x4', 'Pack of 4 AAA 1.5V ultra alkaline batteries.', 'item_03/1.webp', 1300, 26),
(13, '18650 Li-ion', 'StarCell 18650 Li-ion rechargeable battery, 3000 mAh, 3.7V, 6A.', 'item_04/1.webp', 2500, 26),
(14, 'Fast Charger', 'Fast wall charger for Android and iPhone with a 1 m cable.', 'item_05/1.webp', 4500, 27),
(15, 'USB-C Cable', 'Fast charging USB-A to USB-C cable.', 'item_06/1.webp', 1800, 27),
(16, 'Wireless Pad', 'UGREEN 15W wireless charging pad.', 'item_07/1.webp', 7900, 27),
(17, 'Power Bank 10K', 'Slim 10000 mAh power bank with two USB outputs.', 'item_08/1.webp', 8500, 27),
(18, 'Car Charger 30W', 'Fast car charger, USB QC3.0 and Type-C PD, 30W.', 'item_15/1.webp', 3900, 27),
(19, 'Gaming Earbuds', 'TWS gaming earbuds with 45 ms latency and up to 50 hours of play.', 'item_09/1.webp', 9900, 28),
(20, 'BT Speaker', 'Portable wireless Bluetooth speaker, up to 12 hours of music.', 'item_16/1.webp', 11900, 28),
(21, 'Gaming Mouse', 'Wireless RGB gaming mouse, 3200 dpi.', 'item_10/1.webp', 6500, 29),
(22, 'BT Keyboard', 'Slim wireless keyboard with 7-colour backlight.', 'item_11/1.webp', 10900, 29),
(23, 'USB Flash 64GB', 'Kingston 64 GB USB 3.1 flash drive.', 'item_13/1.webp', 3500, 29),
(24, 'microSD 128GB', 'Kingston 128 GB microSD card, class 10, with SD adapter.', 'item_14/1.webp', 5900, 29),
(25, 'Mouse Pad XL', 'Large non-slip desk mouse pad, 1200 x 600 mm.', 'item_18/1.webp', 4900, 29),
(52, 'LED Desk Lamp', 'Foldable LED desk lamp with 3 light modes.', 'item_12/1.webp', 8900, 30),
(53, 'Smart Watch', 'Smart watch with sports modes, health tracking and notifications.', 'item_17/1.webp', 14900, 30),
(54, 'Power Strip', 'Surge-protected power strip with USB ports.', 'item_19/1.webp', 6900, 30),
(55, 'USB Desk Fan', 'Compact USB desk fan with metal blades.', 'item_20/1.webp', 5500, 30);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `login` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(60) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `login`, `password`, `email`, `created_at`) VALUES
(3, 'David Iskandaryan', 'daveskanderro@gmail.com', '$2y$12$M8z23dYn8dMS3zLoen.U1Ot3wXRlH.kcvCnG9tZRaYHyGrKgPOIjy', 'daveskanderro@gmail.com', '2026-12-08 12:37:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
