-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2026 at 10:13 AM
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
-- Database: `hotel_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `room_id`, `check_in`, `check_out`, `status`) VALUES
(1, 6, 1, '2026-02-22', '2026-02-25', 'Approved'),
(2, 4, 2, '2026-02-27', '2026-02-28', 'Approved'),
(3, 4, 5, '2026-02-27', '2026-02-27', 'Rejected'),
(4, 9, 18, '2026-03-01', '2026-03-07', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_type` enum('Standard','Deluxe','Suite') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('Available','Booked') DEFAULT 'Available',
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_type`, `price`, `status`, `image`) VALUES
(1, 'Standard', 350.00, 'Booked', '1772182434_standard2.png'),
(2, 'Standard', 220.00, 'Booked', '1772182596_standard7.png'),
(3, 'Deluxe', 420.00, 'Available', '1772179380_deluxe2.png'),
(4, 'Deluxe', 585.00, 'Booked', '1772182617_deluxe6.png'),
(5, 'Suite', 950.00, 'Booked', '1772182710_suite3.png'),
(6, 'Standard', 380.00, 'Booked', '1772182742_standard8.png'),
(7, 'Standard', 100.00, 'Booked', '1772094623_standardRoom1.png'),
(8, 'Suite', 880.00, 'Available', '1772179412_suite5.png'),
(9, 'Deluxe', 300.00, 'Available', '1772178991_deluxe4.png'),
(10, 'Suite', 1500.00, 'Available', '1772179627_suite10.png'),
(11, 'Suite', 1200.00, 'Available', '1772179884_suite7.png'),
(12, 'Deluxe', 650.00, 'Available', '1772180002_deluxe5.png'),
(13, 'Standard', 90.00, 'Available', '1772180075_standard5.png'),
(14, 'Deluxe', 550.00, 'Available', '1772180119_deluxe3.png'),
(15, 'Standard', 150.00, 'Available', '1772180178_standard4.png'),
(16, 'Standard', 300.00, 'Available', '1772180253_standard6.png'),
(17, 'Standard', 270.00, 'Available', '1772180287_standard3.png'),
(18, 'Suite', 680.00, 'Booked', '1772180316_duite8.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
(4, 'Customer', 'customer@gmail.com', '$2y$10$1YTg7BHogchJ8a4x2wZaquqqwHKGD33VN8Wq2yKzQIfITMF72x8WO', 'customer'),
(5, 'Admin', 'admin@hotel.com', '$2y$10$ZiEV5ThC7uyMwnMpfR363u4YEu2wdeEnTGxOIB1Fu.JdC4WMwLFAm', 'admin'),
(6, 'John Doe', 'john@gmail.com', '$2y$10$zWAmP8V9M2V9IShYxbqDXeCBKFr9kCS.jdgecLBnQz4.IjoUNPXt6', 'customer'),
(7, 'Admin3', 'admin3@gmail.com', '$2y$10$wdW7nkVNv86r5Jip227HTec7XXmhHKLX8ZnK8QPsq4pDNWIQdjQLe', 'admin'),
(9, 'Emily Smith', 'emily@gmail.com', '$2y$10$xiXGzO8uFUDFLeRMpypDPuEVPHuIITzhkm31.L3g7m2RPt9JjvXIW', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
