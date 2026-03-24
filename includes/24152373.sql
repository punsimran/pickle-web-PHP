-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2025 at 11:28 PM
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
-- Database: `24152373`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(9, 3, 8, 1, '2025-06-02 21:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`) VALUES
(1, 'Veg', NULL, NULL, '2025-06-02 10:54:57'),
(2, 'Nonveg', NULL, NULL, '2025-06-02 10:54:57'),
(3, 'Kimchi', NULL, NULL, '2025-06-02 10:54:57');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'gfuiagsf', 'dvhaoi@ghaifs', 'ijcic', 'idjvivjdo', '2025-06-02 21:05:17');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expiry_date` date NOT NULL,
  `type` enum('percent','fixed') NOT NULL DEFAULT 'percent',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `amount`, `expiry_date`, `type`, `is_active`, `created_at`) VALUES
(2, 'SIM123', 100.00, '0000-00-00', '', 1, '2025-06-02 22:26:45'),
(3, 'Manjil', 50.00, '0000-00-00', 'percent', 1, '2025-06-02 22:26:59');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `country` varchar(50) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `coupon_code` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `address`, `city`, `state`, `zip`, `country`, `payment_method`, `status`, `created_at`, `coupon_code`) VALUES
(1, 2, 180.00, 'NEPAL', 'Kathmandu', '3', '44600', 'UK', 'credit_card', 'shipped', '2025-06-02 11:59:57', NULL),
(2, 2, 275.00, 'Maitiidevi', 'Kathmandu', '3', '44600', 'UK', 'bank_transfer', 'shipped', '2025-06-02 16:12:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 180.00),
(2, 2, 2, 1, 180.00),
(3, 2, 3, 1, 95.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` text DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `weight` decimal(10,2) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `is_sale` tinyint(1) DEFAULT 0,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `old_price`, `category_id`, `image`, `gallery`, `stock`, `weight`, `dimensions`, `color`, `material`, `featured`, `is_new`, `is_sale`, `rating`, `reviews`, `created_at`) VALUES
(1, 'Mango Pickle', 'Spicy mango pickle', 100.00, NULL, 1, 'mango.jpg', NULL, 99, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(2, 'Mixed Pickle', 'A mix of veggies', 120.00, NULL, 1, 'mixed.png', NULL, 99, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(3, 'Spicy Mix Pickle', 'Extra spicy mix', 130.00, NULL, 1, 'spicy.jpg', NULL, 79, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(4, 'Radish Pickle', 'Tangy radish flavor', 90.00, NULL, 1, 'radish_pickle.webp', NULL, 130, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(5, 'Cucumber Pickle', 'Refreshing cucumber', 95.00, NULL, 1, 'cucumber.jpg', NULL, 50, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(6, 'Mushroom Pickle', 'Unique mushroom flavor', 150.00, NULL, 1, 'mushroom.jpg', NULL, 40, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(7, 'Dalle Paste', 'Nepali dalle chili paste', 110.00, NULL, 1, 'dalle.jpg', NULL, 130, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(8, 'Chicken Pickle', 'Savory chicken pickle', 200.00, NULL, 2, 'chicken.jpg', NULL, 200, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(9, 'Mutton Pickle', 'Rich mutton taste', 250.00, NULL, 2, 'Mutton_pickle.jpeg', NULL, 150, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(10, 'Buff Pickle', 'Classic buff pickle', 180.00, NULL, 2, 'buff_pickle.png', NULL, 300, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(11, 'Pork Pickle', 'Juicy pork style', 220.00, NULL, 2, 'pork_pickle.webp', NULL, 150, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(12, 'Napa Cabbage Kimchi', 'Traditional napa kimchi', 130.00, NULL, 3, 'napacabbage_kimchi.webp', NULL, 50, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(13, 'Radish Kimchi', 'Crunchy radish version', 120.00, NULL, 3, 'radish_kimchi.webp', NULL, 70, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(14, 'Cucumber Kimchi', 'Cool cucumber kick', 125.00, NULL, 3, 'cucumber_kimchi.jpeg', NULL, 30, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(15, 'Green Onion Kimchi', 'Fresh onion flavor', 115.00, NULL, 3, 'onion_kimchi.jpg', NULL, 40, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0, '2025-06-02 10:54:57'),
(16, 'Fish Pickle', 'A tasty as a hell', 120.00, NULL, 2, 'fish.png', NULL, 100, NULL, NULL, NULL, NULL, 0, 1, 0, NULL, 0, '2025-06-02 16:48:49');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `profile_pic`, `username`, `email`, `password`, `phone`, `address`, `city`, `state`, `zip`, `country`, `role`, `created_at`) VALUES
(1, NULL, NULL, 'admin', 'admin@pickle.com', '$2y$10$pz3DJVnI3Z7YkFx8P4YAGekrFYKbVVlL1eQnGFcyAMNWX6LRyEOcG', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', '2025-06-02 10:54:57'),
(2, NULL, NULL, 'manjil', 'manjil@gmail.com', '$2y$10$PLspwszhkorHpjPPQTmEaenq6VjroTobpbNwZ4rH6nm6ZlfIQaCNi', NULL, NULL, NULL, NULL, NULL, NULL, 'user', '2025-06-02 11:03:20'),
(3, 'SIMRAN PUN', '683df3beeea35a575523d-96dd-43e9-bf53-3b3708361269.jpg', 'admin1', 'admin@gmail.com', '$2y$10$ZdhWJNJtMZTxG/2wC8xb6Ohx3QragcBGqe5pSxoWJKtsLLhspiPsi', NULL, 'NEPAL', 'Kathmandu', '3', '44600', 'Nepal', 'admin', '2025-06-02 11:04:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
