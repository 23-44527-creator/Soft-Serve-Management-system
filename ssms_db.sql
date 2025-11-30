-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 02:54 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ssms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `image`, `available`, `created_at`) VALUES
(2, 'vanilla and matcha combo', 'The best of both worlds! Experience the harmonious balance of classic sweet vanilla alongside the subtle, earthy elegance of matcha, perfectly swirled in one cup.', '170.00', 'uploads/1763078541_vanilla and matcha.jpg', 1, '2025-11-14 00:02:21'),
(3, 'Caramel Crunch', 'A textural triumph. Silky soft serve generously drizzled with rich, buttery caramel sauce and finished with a satisfying sprinkle of crunchy nuts.', '165.00', 'uploads/1763078614_Caramel Crunch.jpg', 1, '2025-11-14 00:03:34'),
(4, 'Mango Tango', 'A tropical escape for your tastebuds! Zesty, refreshing mango soft serve topped with juicy slices of ripe mango. It\'s a sweet and tangy dance of flavor.', '155.00', 'uploads/1763078651_Mango Tango.jpg', 1, '2025-11-14 00:04:11'),
(5, 'Matcha Dream', 'Edible Zen. Smooth, subtly earthy matcha green tea soft serve that whispers sweet serenity, perfectly complemented by a cloud of airy whipped cream.', '170.00', 'uploads/1763078694_Matcha Dream.jpg', 1, '2025-11-14 00:04:54'),
(6, 'Cookies & Cream Delight', 'The ultimate playful indulgence! Creamy soft serve loaded with generous chunks of chocolate sandwich cookies. Get ready for a delightful crunch in every spoonful.', '180.00', 'uploads/1763078745_CC Delight.jpg', 1, '2025-11-14 00:05:45'),
(7, 'Classic Vanilla Cone', 'The original icon. Uncomplicated, perfectly sweet, and utterly creamy vanilla soft serve in a crisp cone—it\'s simple perfection you can rely on.', '100.00', 'uploads/1763078810_classic V cone.jpg', 1, '2025-11-14 00:06:50'),
(8, 'Ube Royale Cone:', 'The majestic taste of the Philippines! Vibrant, velvety purple yam (ube) soft serve offering a unique, nutty-vanilla flavor, elegantly crowned on a crisp cone.', '100.00', 'uploads/1763078886_Ube Royale.jpg', 1, '2025-11-14 00:08:06'),
(9, 'Choco Mint Burst', 'A refreshing blast of cool mint soft serve riddled with crisp, dark chocolate flakes. It’s the perfect invigorating balance of cool mint and bold cocoa crunch.', '160.00', 'uploads/1763078953_Choco Mint B.jpg', 1, '2025-11-14 00:09:13'),
(10, 'Brownie Sundae', 'The warm hug of a fudgy, chewy brownie meets a cool wave of vanilla soft serve. Drenched in chocolate syrup, it’s a timeless classic that always hits the spot', '165.00', 'uploads/1763079009_brownie sundae.jpg', 1, '2025-11-14 00:10:09'),
(11, 'Strawberry Bliss Cup', 'Pure, sun-ripened strawberry delight. Creamy soft serve bursting with fresh, vibrant flavor that tastes like a summer afternoon in a cup.', '120.00', 'uploads/1763079063_straw bliss cup.jpg', 1, '2025-11-14 00:11:03'),
(12, 'Double Chocolate Swirl', 'A deep-dive into chocolate ecstasy! Rich, dark chocolate ice cream swirled with an extra ribbon of gooey fudge—it’s the ultimate double dose of decadence.', '150.00', 'uploads/1763079114_double c swirl.jpg', 1, '2025-11-14 00:11:54'),
(13, 'Cheesecake crumble', 'Cheesecake ice cream with graham crumbles and berry swirl.', '180.00', 'uploads/1763079565_Cheesecake crumble.jpg', 1, '2025-11-14 00:19:25'),
(14, 'Tiramisu Swirl', 'Coffee-infused ice cream with ladyfingers, cocoa, and chocolate.', '180.00', 'uploads/1763079607_Tiramisu SWirl.jpg', 1, '2025-11-14 00:20:07'),
(15, 'Crème Brûlée Crunch:', 'Vanilla bean ice cream with crunchy caramelized sugar and caramel drizzle.', '180.00', 'uploads/1763079660_Crème Brûlée Crunch.jpg', 1, '2025-11-14 00:21:00'),
(16, 'Caramel Macchiato Bliss', 'Coffee ice cream swirled with caramel and chocolate, topped with whipped cream.', '180.00', 'uploads/1763079738_Caramel Macchiato Bliss.jpg', 1, '2025-11-14 00:22:18'),
(19, 'Choco mint', 'green mint flavors', '150.00', 'uploads/1764216908_Choco Mint B.jpg', 1, '2025-11-27 04:15:08');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` enum('pending','preparing','ready','out for delivery','completed','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(20) NOT NULL DEFAULT 'qr'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `order_status`, `created_at`, `total`, `payment_method`) VALUES
(26, 5, '0.00', 'completed', '2025-11-13 17:27:14', '520.00', 'card'),
(29, 5, '0.00', '', '2025-11-13 20:10:37', '455.00', 'cod'),
(31, 3, '0.00', 'delivered', '2025-11-22 06:57:31', '180.00', 'credit_debit'),
(32, 3, '0.00', 'out for delivery', '2025-11-23 06:36:29', '560.00', 'paymaya'),
(33, 7, '0.00', 'cancelled', '2025-11-24 06:28:39', '705.00', 'paymaya'),
(34, 7, '0.00', 'completed', '2025-11-24 08:29:20', '380.00', 'gcash'),
(35, 7, '0.00', 'completed', '2025-11-26 06:01:33', '2025.00', 'credit_debit'),
(36, 8, '0.00', 'out for delivery', '2025-11-26 19:53:59', '1150.00', 'cod'),
(37, 8, '0.00', 'completed', '2025-11-26 21:10:52', '1070.00', 'cod');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `price`) VALUES
(11, 26, 2, 1, '170.00'),
(12, 26, 5, 1, '170.00'),
(13, 26, 6, 1, '180.00'),
(22, 29, 13, 1, '180.00'),
(23, 29, 4, 1, '155.00'),
(24, 29, 11, 1, '120.00'),
(27, 31, 15, 1, '180.00'),
(29, 32, 16, 1, '180.00'),
(30, 32, 14, 1, '180.00'),
(31, 33, 3, 1, '165.00'),
(32, 33, 16, 1, '180.00'),
(33, 33, 13, 1, '180.00'),
(34, 33, 15, 1, '180.00'),
(36, 34, 16, 1, '180.00'),
(37, 35, 11, 4, '120.00'),
(38, 35, 2, 1, '170.00'),
(39, 35, 12, 3, '150.00'),
(40, 35, 8, 1, '100.00'),
(41, 35, 9, 1, '160.00'),
(42, 35, 10, 3, '165.00'),
(43, 35, 5, 1, '170.00'),
(44, 36, 16, 2, '180.00'),
(45, 36, 8, 1, '100.00'),
(46, 36, 9, 1, '160.00'),
(47, 36, 5, 1, '170.00'),
(48, 36, 6, 1, '180.00'),
(49, 36, 13, 1, '180.00'),
(50, 37, 15, 1, '180.00'),
(51, 37, 14, 1, '180.00'),
(52, 37, 10, 2, '165.00'),
(53, 37, 11, 1, '120.00'),
(54, 37, 9, 1, '160.00'),
(55, 37, 8, 1, '100.00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','gcash','credit_card') DEFAULT 'cash',
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') DEFAULT 'customer',
  `address` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `address`, `contact_number`, `created_at`) VALUES
(1, 'admin', 'admin25@gmail.com', '$2y$10$yL2oV0V2Ns8n7O2p/CUIX.F3cjGWI/KTxtsdpkXgin3/g8kaT1hVi', 'customer', NULL, NULL, '2025-11-13 10:38:01'),
(2, 'admin1', 'admin1@gmail.com', '$2y$10$k.fGMDhQeFrbBICNsbq9WOhXPPp1YBKefrbpn4rFLmwy.Lwi1E3Sa', 'admin', NULL, NULL, '2025-11-13 10:39:20'),
(3, 'kyla', 'kyla1@gmail.com', '$2y$10$MnD/.5p4DR2fwFpApW6TQutFeGYMcJ0hscCskaHl9jmtbBrKWzRJC', 'customer', 'villa de oro', '1231232131', '2025-11-13 10:44:11'),
(4, 'staff1', 'staff1@gmail.com', '$2y$10$HywtVKtAg1Sb3DMHsYPcOO3fJFJ5V9bsnpXyo1ydin/GufZW5CfKO', 'staff', NULL, NULL, '2025-11-13 11:43:10'),
(5, 'Jane', 'jane2@gmail.com', '$2y$10$xjk0.iEZb98NttU/Mf7f1OfCnz92o/BVSqOKfYJxlrq5GHzh5mkw.', 'customer', 'Anilao Mabini, Batangas', '09301112475', '2025-11-14 00:24:43'),
(7, 'Zen Krizner', 'zen2@gmail.com', '$2y$10$EYJ8Fm.nSSMwEq1uaaQn5eRaRUukdbMXs1KCFmXFTG0IpOaxksLK.', 'customer', 'Mabini, batangas', '09636994368', '2025-11-24 13:26:20'),
(8, 'Sir Vonn', 'vonn1@gmail.com', '$2y$10$eqfRlnSTp2QSF2NyMcRpEO9gEL/B/KIDmVdQdzPrWpp6wi1mfI9Ua', 'customer', 'San pascual, near chapel', '0912345678', '2025-11-27 02:51:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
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
  ADD KEY `menu_item_id` (`menu_item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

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
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
