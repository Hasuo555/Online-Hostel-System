-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 17, 2026 at 11:18 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hostel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `phone`, `email`, `password`) VALUES
(3, 'Main Admin', NULL, 'admin@hostel.com', '$2y$10$ZxaP/4172pK3NhRY2k8.KO315J6j0wRiJFmI557ErtcZoQo3WC6o.');

-- --------------------------------------------------------

--
-- Table structure for table `hostel`
--

CREATE TABLE `hostel` (
  `hostel_id` int(10) UNSIGNED NOT NULL,
  `hostelName` varchar(100) NOT NULL,
  `floor` int(11) DEFAULT NULL,
  `numberOfRooms` int(11) DEFAULT NULL,
  `maxCapacity` int(11) DEFAULT NULL,
  `currentStudents` int(11) DEFAULT 0,
  `rules` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostel`
--

INSERT INTO `hostel` (`hostel_id`, `hostelName`, `floor`, `numberOfRooms`, `maxCapacity`, `currentStudents`, `rules`) VALUES
(1, 'Yangon Central Hall', 5, 20, 80, 0, '1. No noise after 9PM.\r\n 2. No visitors allowed in rooms.\r\n3.No Gambling.\r\n4.No drugs.');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_form`
--

CREATE TABLE `hostel_form` (
  `application_id` int(10) UNSIGNED NOT NULL,
  `applyDate` date DEFAULT curdate(),
  `status` varchar(20) DEFAULT 'Pending',
  `preferred_room_id` int(10) UNSIGNED DEFAULT NULL,
  `priority_score` int(11) DEFAULT 0,
  `student_id` int(10) UNSIGNED DEFAULT NULL,
  `hostel_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostel_form`
--

INSERT INTO `hostel_form` (`application_id`, `applyDate`, `status`, `preferred_room_id`, `priority_score`, `student_id`, `hostel_id`) VALUES
(1, '2026-02-10', 'Approved', NULL, 60, 1, 1),
(2, '2026-02-14', 'Approved', NULL, 50, 3, 1),
(3, '2026-02-14', 'Approved', NULL, 30, 5, 1),
(4, '2026-02-17', 'Pending', NULL, 50, 6, 1),
(5, '2026-02-17', 'Pending', 4, 30, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `room_id` int(10) UNSIGNED NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `capacity` int(11) DEFAULT NULL,
  `available_beds` int(11) DEFAULT NULL,
  `floor` int(11) DEFAULT NULL,
  `hostel_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`room_id`, `room_number`, `capacity`, `available_beds`, `floor`, `hostel_id`) VALUES
(1, '101', 4, 2, 1, 1),
(2, '102', 2, 2, 1, 1),
(3, '201', 4, 3, 2, 1),
(4, '202', 4, 4, 2, 1),
(5, '103', 5, 5, 1, 1),
(6, '104', 4, 4, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `eligibility_status` tinyint(1) DEFAULT 1,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `room_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `name`, `address`, `year`, `eligibility_status`, `phone`, `email`, `password`, `room_id`) VALUES
(1, 'Mg Aye', 'Magway', 2, 1, '0999', 'mgaye@gmail.com', '$2y$10$iagXd9jKTZGfFMTKzj.XYuie5RzToZg/BrPHfXONYKJ/0KCyVlBLa', 1),
(2, 'Mg Zaw', NULL, NULL, 1, NULL, 'mgzaw@gmail.com', '$2y$10$xBv2AzPSNNvH1d9J4hy9zuUQJnm0OiPedJSx86kwgR3nLnXQyzUde', NULL),
(3, 'Mg Swar', 'Kayin', 3, 1, '09333333', 'mgswar@gmail.com', '$2y$10$uWjcXDWG7PyC7.WdpccefOh1UwRjXyqxFTjQdTDiRks/yQlgsD46y', 1),
(4, 'Mg Kyaw', NULL, NULL, 1, NULL, 'mgkyaw@gmail.com', '$2y$10$qdC/FTwneihP4L7dzbW6s.bqu..7y9TIemiL4Z5PhtJYCPiTQsPX2', NULL),
(5, 'Mg Myat', 'Ayeyarwady', 1, 1, '09337728943', 'mgmyat@gmail.com', '$2y$10$MK08x.Xy1GvkRtGToGVBRO.25rU/Myg/spp9K3ZoFBzmcZ8T.6r8G', 3),
(6, 'Mg Hla', 'Naypyidaw', 1, 1, '09333333842', 'mghla@gmail.com', '$2y$10$ksVYkJDv/GPV0u7vpClh8uPJsgX4QO9yNC0/PStIx0czNyUUdYJK.', NULL),
(7, 'Mg Myo', 'Ayeyarwady', 2, 1, '0988555533', 'mgmyo@gmail.com', '$2y$10$FTlFuB5OnhnJkINpeKwpzOhJxCVQeZz3/u8I9Mf6v/IXnaukdDanC', NULL),
(8, 'Mg Soe', NULL, NULL, 1, NULL, 'mgsoe@gmail.com', '$2y$10$VsG8nPrwzUUk5mh2UDCEmu79sVtuvd5iX5/DSRpkUE0PgTuSOh1t2', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `hostel`
--
ALTER TABLE `hostel`
  ADD PRIMARY KEY (`hostel_id`);

--
-- Indexes for table `hostel_form`
--
ALTER TABLE `hostel_form`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `hostel_id` (`hostel_id`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`room_id`),
  ADD UNIQUE KEY `unique_room_floor` (`room_number`,`floor`),
  ADD KEY `hostel_id` (`hostel_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_student_room` (`room_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hostel`
--
ALTER TABLE `hostel`
  MODIFY `hostel_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hostel_form`
--
ALTER TABLE `hostel_form`
  MODIFY `application_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `room_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `student_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hostel_form`
--
ALTER TABLE `hostel_form`
  ADD CONSTRAINT `hostel_form_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hostel_form_ibfk_2` FOREIGN KEY (`hostel_id`) REFERENCES `hostel` (`hostel_id`) ON DELETE CASCADE;

--
-- Constraints for table `room`
--
ALTER TABLE `room`
  ADD CONSTRAINT `room_ibfk_1` FOREIGN KEY (`hostel_id`) REFERENCES `hostel` (`hostel_id`) ON DELETE CASCADE;

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `fk_student_room` FOREIGN KEY (`room_id`) REFERENCES `room` (`room_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
