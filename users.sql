-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2024 at 07:31 AM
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
-- Database: `music_player`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `role` enum('choir master','choir member') NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `choirname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `password`, `created_at`, `choirname`) VALUES
(1, 'evans', 'evansnzomo35@gmail.com', '0748945594', '', '$2y$10$dryaN6Z9wMDVDJwe/stxwe.Eh/4HFA3RlBN7APtM4zcHIvOuzdM8m', '2024-07-24 12:33:09', ''),
(3, '', 'harry@den.com', '07865434', 'choir master', '$2y$10$c6XxC00MuQWiCtEwXSENOuv5zPBabDt5lfnk4bRdBypA7ohMJbXCe', '2024-08-01 05:11:49', 'RFPC ELDORET'),
(4, '', 'yonah@1444', '07895643', 'choir master', '$2y$10$Jhku2y6bWr73Z5mqjlmVdOAlAZ4.pfjA6EqAgGERbeihX82LZtI.e', '2024-08-01 05:21:24', 'rfpc mombasa'),
(5, 'husein muhamed', 'yonah@144444', '0789564356', 'choir master', '$2y$10$5xYgRArs6NUgU6F6wYkAMO4Rf6X64HSk/fMVt5URJNOUM01WMcBpe', '2024-08-01 05:28:46', 'rfpc mombasa');

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
