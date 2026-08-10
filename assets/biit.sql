-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 11, 2024 at 12:50 PM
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
-- Database: `biit`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Phone` varchar(100) NOT NULL,
  `Subject` varchar(500) NOT NULL,
  `Message` text NOT NULL,
  `Time_Stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `Name`, `Email`, `Phone`, `Subject`, `Message`, `Time_Stamp`) VALUES
(2, 'test', 'abc@gmail.com', '03435131416', 'Admissions', 'fghfghfgh', '2024-07-11 08:02:31'),
(3, 'test', 'abc@gmail.com', '03435131416', 'Admissions', 'hghjg', '2024-07-11 08:06:13'),
(4, 'test', 'abc@gmail.com', '03435131416', 'Admissions', 'hghjg', '2024-07-11 08:07:03'),
(5, 'test3', 'abc@gmail.com', '034351315657', 'Admissions', 'hghjg', '2024-07-11 08:12:37'),
(6, 'ameer', 'ameer@gmail.com', '0323232323', 'test subject', 'hello there this ', '2024-07-11 08:14:37'),
(7, 'ameer', 'ameer@gmail.com', '0323232323', 'test subject', 'hello there this ', '2024-07-11 08:21:12'),
(8, 'AYeshatest', 'ayesha@gmail.com', '0523456789', 'test subject', 'Noice', '2024-07-11 08:36:19'),
(9, 'AYeshatest', 'ayesha@gmail.com', '0523456789', 'test subject', 'kkkkk', '2024-07-11 08:45:23'),
(10, 'M. Fazil', 'aishaashu978@gmail.com', '34351315657', 'Admissions', 'hello', '2024-07-11 08:45:46'),
(11, 'Aloo', 'abc@gmail.com', '34351315657', 'Errors', 'Please mery errors solve kr do', '2024-07-11 08:53:26'),
(12, 'Aloo', 'abc@gmail.com', '34351315657', 'Errors', 'please', '2024-07-11 08:57:02'),
(13, 'Biryani', 'ayesha@gmail.com', '0523456789', '', 'Please chal jaye', '2024-07-11 09:17:26'),
(14, 'Faisal', 'Ali234@gmail.com', '03435131416', '', 'fddfhh', '2024-07-11 09:18:41'),
(15, 'M. Fazil', 'aishaashu978@gmail.com', '0523456789', '', 'dfgh', '2024-07-11 09:19:45'),
(16, 'Ayesha', 'ayesha@gmail.com', '0523456789', '', 'noice', '2024-07-11 09:44:15'),
(17, 'M. Fazil', 'aishaashu978@gmail.com', '0523456789', '', 'dfhdfhdfghfg', '2024-07-11 09:44:48'),
(18, 'M. Fazil', 'aishaashu978@gmail.com', '03335138490', '', 'sdgdg', '2024-07-11 09:47:53'),
(19, 'Ayesha Fazil', 'aishaashu978@gmail.com', '03335138490', '', 'dfgdfg', '2024-07-11 09:48:05'),
(20, 'Faisal', 'Ali234@gmail.com', '03435131416', '', 'sdfdgdfg', '2024-07-11 09:49:40'),
(21, 'Faisal', 'Ali234@gmail.com', '03435131416', '', 'dfhdfh', '2024-07-11 09:50:40'),
(22, 'M. Fazil', 'aishaashu978@gmail.com', '03335138490', '', 'dfhfghfg', '2024-07-11 09:50:59'),
(23, 'Biryani', 'ayesha@gmail.com', '0523456789', '', 'dsgfgdfg', '2024-07-11 09:51:20'),
(24, 'ameer', 'ameer@gmail.com', '323232323', '', 'dfhdfhgh', '2024-07-11 09:51:37'),
(25, 'Faisal', 'Ali234@gmail.com', '03435131416', '', 'lkfjhlfkjk', '2024-07-11 09:52:33'),
(26, 'Faisal', 'Ali234@gmail.com', '03435131416', '', 'dfgdhfgh', '2024-07-11 10:10:40'),
(27, 'Aloo', 'abc@gmail.com', '34351315657', '', 'dfgdhdh', '2024-07-11 10:11:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
