-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 16, 2025 at 11:50 PM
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
-- Database: `bus_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email_Id` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Phone_Number` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `Name`, `Email_Id`, `Password`, `Phone_Number`) VALUES
(1, 'Muqaddas Tufail', 'muqaddastufail@gmail.com', 'mypassword', 1234567890),
(3, 'Shazia', 'shazianoreen@outlook.com', 'shazia', 123456789),
(4, '', 'admin', 'admin', 0);

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email_Id` varchar(200) NOT NULL,
  `Phone_Number` varchar(100) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `BusName` varchar(100) DEFAULT NULL,
  `source` varchar(200) NOT NULL,
  `destination` varchar(200) NOT NULL,
  `date1` varchar(100) NOT NULL,
  `time1` varchar(100) NOT NULL,
  `meridiem` varchar(200) NOT NULL,
  `type` varchar(200) DEFAULT NULL,
  `period` varchar(200) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount_paid` int(11) DEFAULT 0,
  `payment_method` varchar(50) DEFAULT NULL,
  `Status` varchar(20) DEFAULT 'pending',
  `refund_status` varchar(20) DEFAULT 'none',
  `refund_amount` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `user_id`, `Name`, `Email_Id`, `Phone_Number`, `Address`, `BusName`, `source`, `destination`, `date1`, `time1`, `meridiem`, `type`, `period`, `booking_date`, `amount_paid`, `payment_method`, `Status`, `refund_status`, `refund_amount`) VALUES
(3, 4, 'Shazia', 'shazia12@gmail.com', '12345678', 'abc', '', 'Bahawalnagar', 'Islamabad', '04/10/2020', '7:00', 'PM', '', '', '2025-05-16 19:33:22', 0, NULL, 'confirmed', 'none', 0.00),
(4, 4, 'Shazia', 'shazia12@gmail.com', '12345678', 'abc', 'Tahir Couch', 'Multan', 'Karachi', '2025-05-16', '09:00', 'PM', 'AC', 'Weekly', '2025-05-16 19:34:47', 0, NULL, 'cancelled', 'pending', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

CREATE TABLE `bus` (
  `id` int(11) NOT NULL,
  `BusName` varchar(100) DEFAULT NULL,
  `source` varchar(200) NOT NULL,
  `destination` varchar(200) NOT NULL,
  `date1` varchar(100) NOT NULL,
  `time1` varchar(100) NOT NULL,
  `meridiem` varchar(200) NOT NULL,
  `type` varchar(200) DEFAULT NULL,
  `period` varchar(200) DEFAULT NULL,
  `Price` int(11) DEFAULT NULL,
  `seats` int(11) DEFAULT 40
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`id`, `BusName`, `source`, `destination`, `date1`, `time1`, `meridiem`, `type`, `period`, `Price`, `seats`) VALUES
(1, '', 'Bahawalnagar', 'Lahore', '2025-05-20', '7:30', 'AM', '', '', NULL, 40),
(2, '', 'Bahawalnagar', 'Islamabad', '2025-05-20', '7:00', 'PM', '', '', NULL, 40),
(3, '', 'Bahawalnagar', 'Multan', '2025-05-20', '7:42', 'PM', '', '', NULL, 40),
(4, '', 'Bahawalnagar', 'Karachi ', '2025-05-20', '7:30', 'AM', '', '', NULL, 40),
(5, '', 'Bahawalpur', 'Bahawalnagar', '2025-05-20', '7:30', 'AM', '', '', NULL, 40),
(6, 'Tahir Couch', 'Bahawalpur', 'Chishtian', '2025-05-20', '7:30', 'AM', 'Standard', 'Daily', NULL, 40),
(7, 'Tahir Couch', 'Chishtian', 'Bahawalnagar', '2025-05-20', '10:00', 'AM', 'AC', 'Daily', 1200, 40),
(8, 'Tahir Couch', 'Bahawalnagar', 'Bahawalpur', '2025-05-20', '12:00', 'PM', 'Non-AC', 'Daily', 900, 40),
(9, 'Tahir Couch', 'Lahore', 'Islamabad', '2025-05-20', '08:00', 'AM', 'AC', 'Daily', 2000, 40),
(10, 'Tahir Couch', 'Multan', 'Karachi', '2025-05-20', '09:00', 'PM', 'AC', 'Weekly', 3500, 40),
(11, 'Tahir Couch', 'Faisalabad', 'Chishtian', '2025-05-20', '07:00', 'AM', 'Non-AC', 'Monthly', 1500, 40),
(12, 'Tahir Couch', 'Bahawalpur', 'Chishtian', '2025-05-20', '11:00', 'AM', 'AC', 'Daily', 1100, 40),
(13, 'Tahir Couch', 'Bahawalnagar', 'Lahore', '2025-05-20', '7:30', 'AM', NULL, NULL, 1000, 40),
(14, 'Tahir Couch', 'Bahawalnagar', 'Islamabad', '2025-05-20', '7:00', 'PM', NULL, NULL, 1200, 40),
(15, 'Tahir Couch', 'Bahawalnagar', 'Multan', '2025-05-20', '7:42', 'PM', NULL, NULL, 900, 40),
(16, 'Tahir Couch', 'Bahawalnagar', 'Karachi', '2025-05-20', '7:30', 'AM', NULL, NULL, 2000, 40),
(17, 'Tahir Couch', 'Bahawalnagar', 'Bahawalpur', '2025-05-20', '7:30', 'AM', NULL, NULL, 800, 40),
(18, 'Tahir Couch', 'Bahawalpur', 'Chishtian', '2025-05-20', '7:30', 'AM', 'Standard', 'Daily', 700, 40),
(19, 'Tahir Couch', 'Chishtian', 'Bahawalnagar', '2025-05-20', '10:00', 'AM', 'AC', 'Daily', 1100, 40),
(20, 'Tahir Couch', 'Bahawalnagar', 'Bahawalpur', '2025-05-20', '12:00', 'PM', 'Non-AC', 'Daily', 850, 40),
(21, 'Tahir Couch', 'Lahore', 'Islamabad', '2025-05-20', '08:00', 'AM', 'AC', 'Daily', 1300, 40),
(22, 'Tahir Couch', 'Multan', 'Karachi', '2025-05-20', '09:00', 'PM', 'AC', 'Weekly', 2100, 40),
(23, 'Tahir Couch', 'Faisalabad', 'Chishtian', '2025-05-20', '07:00', 'AM', 'Non-AC', 'Monthly', 950, 40),
(24, 'Tahir Couch', 'Bahawalpur', 'Chishtian', '2025-05-20', '11:00', 'AM', 'AC', 'Daily', 700, 40),
(25, 'Tahir Couch', 'Faisalabad', 'Islamabad', '2025-05-20', '09:00', 'AM', 'AC', 'Daily', 1500, 40);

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
-- Table structure for table `payment_info`
--

CREATE TABLE `payment_info` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `account_details` varchar(255) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_info`
--

INSERT INTO `payment_info` (`id`, `booking_id`, `user_id`, `amount`, `payment_method`, `transaction_id`, `account_details`, `payment_status`, `payment_date`) VALUES
(1, 1, 3, 500.00, 'easypaisa', '12345678965', '', 'pending', '2025-05-16 19:10:02'),
(2, 2, 3, 500.00, 'easypaisa', '4698454584', '', 'pending', '2025-05-16 19:12:45'),
(3, 3, 4, 500.00, 'easypaisa', '12345678965', '', 'pending', '2025-05-16 19:33:22'),
(4, 4, 4, 500.00, 'jazzcash', '1246874122', '', 'pending', '2025-05-16 19:34:47');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email_Id` varchar(200) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Phone_Number` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `Name`, `Email_Id`, `Password`, `Phone_Number`) VALUES
(2, 'admin', 'admin@gamil.com', 'admin', '12345689');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bus`
--
ALTER TABLE `bus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_info`
--
ALTER TABLE `payment_info`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bus`
--
ALTER TABLE `bus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `payment_info`
--
ALTER TABLE `payment_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
