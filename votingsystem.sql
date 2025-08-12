-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2024 at 02:21 PM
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
-- Database: `votingsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `mobile` bigint(10) NOT NULL,
  `password` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `role` int(1) NOT NULL,
  `status` int(1) NOT NULL,
  `votes` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `mobile`, `password`, `address`, `photo`, `role`, `status`, `votes`) VALUES
(1, 'Tanishq ', 9925937717, 'Tanishq@2306', 'Surat', 'card14img.png', 2, 1, 4),
(3, 'Parth', 8732960836, 'Parth@18', 'Nakshatra Embassy Pal', 'card12img.png', 2, 1, 0),
(4, 'Tisha', 8780025214, 'Tisha@14', 'Sagrampura', 'card8img.png', 1, 1, 0),
(5, 'Foziya', 8780822618, 'Foziya@22', 'Saiyedpura', 'card3img.jpeg', 1, 1, 0),
(7, 'Yash', 8238752001, 'Yash@UK', 'Shankar Nagar Society Palanpur Patiya', 'card10img.png', 2, 0, 2),
(8, 'Hetal Chothiyawala', 9979539117, 'Hetal@123', 'Vaishnodevi Township', 'card7img.png', 1, 1, 0),
(9, 'Radha', 3565568565, 'Radha@Krishn', 'barsana', 'card14img.png', 1, 1, 0),
(11, 'ayush', 3265883659, 'Ayush@123', 'Vadodra', 'card4img.jpeg', 1, 1, 0),
(12, 'Vipul', 9879237717, 'Vipul@27', 'Zampabajar', 'card2img.jpeg', 2, 1, 0),
(13, 'Vrunda', 9879234040, 'Vrunda@15', 'Sentarina Marigold', 'card11img.png', 1, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
