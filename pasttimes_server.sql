-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 02:15 PM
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
-- Database: `pasttimes_server`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `size` varchar(10) NOT NULL,
  `condition` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `name`, `price`, `category`, `size`, `condition`, `description`, `image_path`, `created_at`) VALUES
(4, 7, 'wallert', 255.00, 'Denim', 'XS', 'Excellent', '', 'uploads/prod_69f87e85c8eea8.95696953.jpeg', '2026-05-04 11:09:57'),
(5, 7, 'wallet', 199.00, 'Accessories', 'XS', 'Excellent', '', 'uploads/prod_69f88807af0da9.04328370.png', '2026-05-04 11:50:31'),
(7, 9, 'wallet', 154.00, 'Women', 'XS', 'Excellent', '', 'uploads/prod_69f88b02651ea0.52384781.jpeg', '2026-05-04 12:03:14'),
(8, 9, 'wallpaper', 100.00, 'Women', 'XS', 'Excellent', '', 'uploads/prod_69f88d96601246.41749888.jpeg', '2026-05-04 12:14:14'),
(9, 9, 'image', 123.00, 'Men', 'XS', 'Very Good', '', 'uploads/prod_69f88dafa4e574.76233821.jpeg', '2026-05-04 12:14:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(60) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `pass` varchar(60) NOT NULL,
  `admin` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `pass`, `admin`) VALUES
(7, 'Name', 'Named1', 'makgetlanengkatlego15@gmail.com', '1234', 0),
(8, '', 'makgetlanengkatlego15@gmail.com', 'makgetlanengkatlego5@gmail.com', '1234', 0),
(9, 'katlego', 'Admin', 'makgetlanengkatlego05@gmail.com', '1234', 5),
(11, '', 'makgetlanengkatlego05@gmail.com', 'k3243730@gmail.com', '1234', 1),
(15, '', 'katleg0', 'makgetlanengkatlego12345@gmail.com', '1234', 0),
(17, 'Name', 'Named2', 'makgetlanengkatlego125@gmail.com', '1234', 0),
(20, '', 'bongo', 'makgetlanengkatlego1475@gmail.com', '1234', 1),
(21, 'Name', 'Named33', 'makgetlanengkatlego16645@gmail.com', '1234', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
