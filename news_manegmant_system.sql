-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 11:19 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `news_manegmant_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'clothes'),
(2, 'lapp');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `deleted` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `category_id`, `details`, `image`, `user_id`, `deleted`) VALUES
(5, 'رسم', 1, 'ببب', '', 32, 1),
(6, 'رسم', 1, 'ببب', '', 32, 1),
(7, 'رسم', 1, 'ببب', '', 32, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, '', '', ''),
(2, '', '', ''),
(3, '', '', ''),
(4, '', '', ''),
(5, '', '', ''),
(6, '', '', ''),
(7, '', '', ''),
(8, '', '', ''),
(9, '', '', ''),
(10, '', '', ''),
(11, 'reem', 'reem@gmail', 'tttttttt'),
(12, 'reem', 'reem@gmail', 'tttttttt'),
(13, 'reem', 'reem@gmail', 'tttttttt'),
(14, 'reem', 'reem@gmail', 'tttttttt'),
(15, 'reem', 'reem@gmail', 'tttttttt'),
(16, 'reem', 'reem@gmail', 'tttttttt'),
(17, 'reem', 'reem@gmail', 'tttttttt'),
(18, 'reem', 'reem@gmail', 'tttttttt'),
(19, 'reem', 'reem@gmail', '123456'),
(20, 'Reem Sh', 'reem@gmail', 'rrrrrr'),
(21, 'Reem Sh', 'reem@gmail', 'rrrrrr'),
(22, 'Reem Sh', 'reem@gmail', 'rrrrrr'),
(23, 'Reem Sh', 'reem@gmail', 'عععععع'),
(24, 'Reem Sh', 'reem@gmail', 'خخخخخ'),
(25, 'Reem Sh', 'reem@gmail', 'bbbbbb'),
(26, 'Reem Sh', 'reem@gmail', 'bbbbvv'),
(27, 'Reem Sh', 'reem@gmail', 'ddddd'),
(28, 'fff', 'ddd@ss', 'zxcv'),
(29, 'Reem Sh', 'reem@gmail', '$2y$10$mxLhBO6yl2RFGZrKYNrkFOPB/ZL1/elkp3JInZgLgrqheAfcWwXPa'),
(30, 'Reem Sh', 'reem@gmail', '$2y$10$riTrZft78.eyp/ZZSLn6zevmdKKQxomzXNDIin98oKWN6aRgiU8.6'),
(31, 'Reem Sh', 'reem@gmail', '$2y$10$CIZUAdjBkY1idK/b7Y14vuJ7hX9dOgKljmsTf.G8adAUJdn2sO40m'),
(32, 'reeeeeeem', 'hh@mm', '$2y$10$q53uFdpjbCMVOEwxZAiZkuv.Ft9eWVTHTZ6Q3ioMaH7etunTZrnWu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `news_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
