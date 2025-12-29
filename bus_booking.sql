-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2025 at 03:14 PM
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
-- Database: `bus_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` INT NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email_Id` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Phone_Number` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `Name`, `Email_Id`, `Password`, `Phone_Number`) VALUES
(1, 'Muqaddas Tufail', 'muqaddastufail@gmail.com', 'mypassword', 1234567890),
(3, 'Shazia', 'shazianoreen@outlook.com', 'shazia', 123456789),
(4, '', 'admin', '$2y$10$497VZQ/aGusSzX/jfV/taOAysDOGx36H2kHKfiWVPosKaeq1Um0Tm', 0);

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

CREATE TABLE `bus` (
  `id` INT NOT NULL,
  `BusName` varchar(100) DEFAULT NULL,
  `source` varchar(200) NOT NULL,
  `destination` varchar(200) NOT NULL,
  `date1` varchar(100) NOT NULL,
  `time1` varchar(100) NOT NULL,
  `meridiem` varchar(200) NOT NULL,
  `type` varchar(200) DEFAULT NULL,
  `period` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`id`, `BusName`, `source`, `destination`, `date1`, `time1`, `meridiem`, `type`, `period`) VALUES
(1, '', 'Bahawalnagar', 'Lahore', '03/10/2020', '7:30', 'AM', '', ''),
(2, '', 'Bahawalnagar', 'Islamabad', '04/10/2020', '7:00', 'PM', '', ''),
(3, '', 'Bahawalnagar', 'Multan', '16/10/2020', '7:42', 'PM', '', ''),
(4, '', 'Bahawalnagar', 'Karachi ', '16/10/2020', '7:30', 'AM', '', ''),
(5, '', 'Bahawalpur', 'Bahawalnagar', '20/01/2021', '7:30', 'AM', '', ''),
(6, 'Tahir Couch', 'Bahawalpur', 'Chishtian', '16/5/2021', '7:30', 'AM', 'Standard', 'Daily');

-- --------------------------------------------------------

--
-- Table structure for table `contact us`
--

CREATE TABLE `contact us` (
  `Name` text NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Message` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `Email` varchar(100) NOT NULL,
  `Message` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` INT NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email_Id` varchar(200) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Phone_Number` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `Name`, `Email_Id`, `Password`, `Phone_Number`) VALUES
(1, 'Faiqa', 'faiqa@gmail.com', '12345', '03706397427');

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT DEFAULT NULL,
  `Name` varchar(200) NOT NULL,
  `Email_Id` varchar(200) NOT NULL,
  `Phone_Number` varchar(100) NOT NULL,
  `BusName` varchar(100) DEFAULT NULL,
  `BusId` INT DEFAULT NULL,
  `source` varchar(200) NOT NULL,
  `destination` varchar(200) NOT NULL,
  `date1` varchar(100) NOT NULL,
  `time1` varchar(100) NOT NULL,
  `meridiem` varchar(200) NOT NULL,
  `type` varchar(200) DEFAULT NULL,
  `period` varchar(200) DEFAULT NULL,
  `seats_booked` INT DEFAULT 1,
  `amount_paid` DECIMAL(10,2) DEFAULT 0,
  `payment_method` VARCHAR(50) DEFAULT 'N/A',
  `Status` VARCHAR(20) DEFAULT 'pending',
  `refund_status` VARCHAR(20) DEFAULT 'none',
  `refund_amount` DECIMAL(10,2) DEFAULT 0,
  `booking_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bus`
--
ALTER TABLE `bus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bus`
--
ALTER TABLE `bus`
  MODIFY `id` INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
