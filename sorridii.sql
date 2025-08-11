-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2025 at 12:17 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sorridi`
--

-- --------------------------------------------------------

--
-- Table structure for table `sorridi`
--

CREATE TABLE `sorridi` (
  `sno` int(10) NOT NULL,
  `first name` varchar(255) NOT NULL,
  `family name` varchar(255) NOT NULL,
  `email address` varchar(100) NOT NULL,
  `phone number` varchar(15) NOT NULL,
  `date of birth` date NOT NULL,
  `password` varchar(22) NOT NULL,
  `confirm password` varchar(22) NOT NULL,
  `invitation code` int(12) NOT NULL,
  `dt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sorridi`
--

INSERT INTO `sorridi` (`sno`, `first name`, `family name`, `email address`, `phone number`, `date of birth`, `password`, `confirm password`, `invitation code`, `dt`) VALUES
(1, 'alii', 'ubuntu', 'ali@ali.co', '346632242', '2025-07-10', '12', '12', 12, '2025-07-31 11:49:23'),
(2, 'umar', 'wgsgd', 'umar@gamai', '1233', '0000-00-00', 'hyhy', '1234', 1234, '2025-08-01 17:24:58'),
(3, 'ALI FURQAN', '12', 'itsassd@gm', '03466322421', '0000-00-00', 'hyhy', '1234', 1234, '2025-08-01 17:26:46'),
(4, 'ALI FURQAN', '12', 'itsassd@gm', '03466322421', '0000-00-00', 'hyhy', '1234', 1234, '2025-08-01 17:27:31'),
(6, 'asadullah', 'wgsgd', 'itsassd@gm', '03466322421', '0000-00-00', 'hyhy', '1234', 1234, '2025-08-01 17:30:50'),
(8, 'ALI FURQAN', 'wgsgd', 'itsassd@gm', '03466322421', '2012-12-12', 'hyhy', '1234', 1234, '2025-08-02 12:51:05'),
(9, 'Alishan', 'wgsgd', 'itsassd@gm', '0356625456', '0000-00-00', 'hyhy', '1234', 1234, '2025-08-02 13:41:00'),
(10, 'Alishan', 'wgsgd', 'alishan235', '6335256', '0000-00-00', 'hyhy', '1234', 1234, '2025-08-02 14:16:27'),
(11, 'ali', 'ali', 'ali@gmail.com', '03007574545', '2025-07-10', '12', '12', 12, '2025-08-02 17:28:56'),
(12, 'Ali Shan Awan', 'awan', 'alishan235@shan.com', '0356625456', '0000-00-00', '9900', '9900', 1212, '2025-08-04 15:11:15'),
(13, 'umar', 'rai', 'umar@gmail.com', '123456789', '0000-00-00', '4545', '4545', 9900, '2025-08-04 15:43:52'),
(14, 'ALI FURQAN', 'wgsgd', 'itsassd@gmail.com', '0356625456', '2012-12-12', 'hyhy', '1234', 1234, '2025-08-04 16:29:33'),
(15, 'sajawal', 'chaury', 'sajawal@gmail.com', '171717', '0000-00-00', '$2y$10$CksWmYFaBS3dfK/', '3333', 5656, '2025-08-05 12:31:41'),
(16, 'subhan', 'arain', 'subhan@gmail.com', '0312121212', '2006-01-01', 'jahaz', 'qwe', 0, '2025-08-05 15:07:56'),
(17, 'Faheem Asghar', 'Asghar', 'faheem@gmail.com', '03134737921', '1998-06-07', '9900', '9900', 0, '2025-08-07 11:14:18'),
(18, 'Faheem Asghar', 'Asghar', 'faheem@gmail.com', '03134737921', '1998-06-07', '9900', '9900', 0, '2025-08-07 11:14:58'),
(19, 'ALI FURQAN', 'wgsgd', 'ali6322421@gmail.com', '03466322421', '2006-01-01', '9900', '9900', 1234, '2025-08-07 12:17:14'),
(20, 'ALI FURQAN', 'wgsgd', 'ali6322421@gmail.com', '03466322421', '2006-01-01', '9900', '9900', 1234, '2025-08-07 12:17:15'),
(21, 'ALI FURQAN', 'wgsgd', 'itsassd@gmail.com', '1233', '5666-12-31', '1234', '1234', 1234, '2025-08-07 12:24:13'),
(22, 'ALI FURQAN', '12', 'itsassd@gmail.com', '03466322421', '0000-00-00', '1234', '1234', 0, '2025-08-07 12:31:42'),
(23, 'ALI FURQAN', 'wgsgd', 'itsassd@gmail.com', '03466322421', '2025-12-31', '1234', '1234', 0, '2025-08-07 12:32:13'),
(24, 'umar', 'iqbal', 'ali@gmail.com', '03134737921', '2006-01-02', '1234', '1234', 0, '2025-08-08 11:41:46'),
(25, 'usman    ', 'ghani', 'usman@gmail.com', '223344', '1111-01-01', '7878', '7878', 0, '2025-08-11 10:26:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sorridi`
--
ALTER TABLE `sorridi`
  ADD PRIMARY KEY (`sno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sorridi`
--
ALTER TABLE `sorridi`
  MODIFY `sno` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
