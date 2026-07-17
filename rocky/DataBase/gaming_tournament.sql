-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2026 at 12:49 PM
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
-- Database: `gaming_tournament`
--

-- --------------------------------------------------------

--
-- Table structure for table `leaderboard`
--

CREATE TABLE `leaderboard` (
  `id` int(11) NOT NULL,
  `tournament_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT 0,
  `position` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leaderboard`
--

INSERT INTO `leaderboard` (`id`, `tournament_id`, `user_id`, `score`, `position`) VALUES
(3, 2, 8, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tournament_id` int(11) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'pending',
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`id`, `user_id`, `tournament_id`, `payment_status`, `joined_at`) VALUES
(25, 8, 2, 'paid', '2026-05-25 08:16:13'),
(26, 4, 1, 'paid', '2026-05-25 09:47:43');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tournament_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `tournament_id`, `amount`, `payment_id`, `payment_status`, `created_at`) VALUES
(13, 5, 2, 30.00, NULL, 'success', '2026-05-23 04:23:29'),
(14, 4, 1, 50.00, NULL, 'success', '2026-05-24 07:12:22'),
(15, 4, 2, 30.00, NULL, 'success', '2026-05-24 15:18:31'),
(16, 4, 2, 30.00, NULL, 'success', '2026-05-24 15:28:44'),
(17, 4, 2, 30.00, NULL, 'success', '2026-05-25 06:03:04'),
(18, 8, 2, 30.00, NULL, 'success', '2026-05-25 08:16:13'),
(19, 4, 1, 50.00, NULL, 'success', '2026-05-25 09:47:43');

-- --------------------------------------------------------

--
-- Table structure for table `tournaments`
--

CREATE TABLE `tournaments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `game` varchar(100) DEFAULT NULL,
  `entry_fee` decimal(10,2) DEFAULT NULL,
  `prize_pool` decimal(10,2) DEFAULT NULL,
  `max_players` int(11) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT 'open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tournaments`
--

INSERT INTO `tournaments` (`id`, `name`, `game`, `entry_fee`, `prize_pool`, `max_players`, `start_date`, `status`) VALUES
(1, 'BGMI Pro League', 'BGMI', 50.00, 5000.00, 100, '2026-04-10 10:00:00', 'open'),
(2, 'Free Fire Clash Squad', 'Free Fire', 30.00, 3000.00, 50, '2026-04-11 14:00:00', 'open'),
(3, 'Call of Duty Battle', 'Call of Duty Mobile', 40.00, 4000.00, 60, '2026-04-13 16:00:00', 'open'),
(4, 'PUBG PC Tournament', 'PUBG PC', 80.00, 8000.00, 80, '2026-04-14 20:00:00', 'open');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) DEFAULT 'user',
  `fullname` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `gamer_name` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_image`, `created_at`, `role`, `fullname`, `phone`, `bio`, `gamer_name`, `address`, `dob`, `profile_photo`) VALUES
(1, 'rocky', 'rakeshtrocky098@gmail.com', '$2y$10$yCb9kCc6OoAbz3W0YI9bKOvsSk9RicYdBmtsXY9eB5DLyBa7O5X0y', NULL, '2026-04-03 03:18:22', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'the boy', 'tr3746762@gmail.com', '$2y$10$4oqYpWRC3GkxGCCur1Z3ReBRXBpdgAs9V03InhdcCNQwMYYv8MAMa', NULL, '2026-04-03 06:52:13', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'pavan', 'pavan123445@gmail.com', '$2y$10$6c6IwRRFXfJ1JSiRlsnam.f7njA3jYy4oxKeLlt2lgMjaA4vEsFRi', '', '2026-05-09 08:09:07', 'user', '', '', '', '', '', '0000-00-00', '1779547063_Screenshot 2026-05-09 190534.png'),
(6, 'abhiabhi', 'abhilashka12@gmail.com', '$2y$10$/VsApXYvX4ZP/b6XF6Ieq.nP13zYubfKh9SRudjHO4md8oI9PXuwK', NULL, '2026-05-22 04:33:48', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'adarsh', 'adarsh123@gmail.com', '$2y$10$xRea7EABoTgMjnW3LzLof.woUifKXNl3koDbVVEsCgbJoo/EDmxxG', NULL, '2026-05-25 08:14:14', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `leaderboard`
--
ALTER TABLE `leaderboard`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tournament_id` (`tournament_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `tournament_id` (`tournament_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tournaments`
--
ALTER TABLE `tournaments`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `leaderboard`
--
ALTER TABLE `leaderboard`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tournaments`
--
ALTER TABLE `tournaments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `leaderboard`
--
ALTER TABLE `leaderboard`
  ADD CONSTRAINT `leaderboard_ibfk_1` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`),
  ADD CONSTRAINT `leaderboard_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `participants_ibfk_2` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
