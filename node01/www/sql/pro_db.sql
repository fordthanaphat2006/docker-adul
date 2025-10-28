-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Oct 21, 2025 at 04:47 PM
-- Server version: 12.0.2-MariaDB-ubu2404
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pro_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbemployees`
--

CREATE TABLE `tbemployees` (
  `id` int(11) NOT NULL,
  `pre_toid` int(11) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbemployees`
--

INSERT INTO `tbemployees` (`id`, `pre_toid`, `first_name`, `last_name`, `email_address`) VALUES
(2, 2, 'ศุภิสรา', 'อนงค์นัทธวีรัตน์', 'test2@gmail.com'),
(3, 1, 'ภูวเดช', 'ถนอมจิต', 'test3@gmail.com'),
(4, 3, 'Adoon', 'Sripakdee', 'test1@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbperson`
--

CREATE TABLE `tbperson` (
  `id` int(11) NOT NULL,
  `pre_toid` int(11) NOT NULL,
  `fname` varchar(40) NOT NULL,
  `lname` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbperson`
--

INSERT INTO `tbperson` (`id`, `pre_toid`, `fname`, `lname`) VALUES
(1, 1, 'ธาวัลย์', 'จิรวราพงศ์'),
(2, 2, 'จันทรรัตน์', 'หงษ์พัตรา'),
(3, 3, 'วรรณพร', 'ศรีภักดี');

-- --------------------------------------------------------

--
-- Table structure for table `tbprefix`
--

CREATE TABLE `tbprefix` (
  `preid` int(11) NOT NULL,
  `prename` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbprefix`
--

INSERT INTO `tbprefix` (`preid`, `prename`) VALUES
(1, 'นาย'),
(2, 'นาง'),
(3, 'นางสาว'),
(4, 'ดช.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbemployees`
--
ALTER TABLE `tbemployees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbperson`
--
ALTER TABLE `tbperson`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbprefix`
--
ALTER TABLE `tbprefix`
  ADD PRIMARY KEY (`preid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbemployees`
--
ALTER TABLE `tbemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbperson`
--
ALTER TABLE `tbperson`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbprefix`
--
ALTER TABLE `tbprefix`
  MODIFY `preid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
