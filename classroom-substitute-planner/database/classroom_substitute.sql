-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2026 at 12:45 PM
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
-- Database: `classroom_substitute`
--

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `leave_id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `leave_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_name`) VALUES
(5, 'Computer Science'),
(3, 'English'),
(4, 'History'),
(1, 'Math'),
(2, 'Science');

-- --------------------------------------------------------

--
-- Table structure for table `substitute_assignments`
--

CREATE TABLE `substitute_assignments` (
  `id` int(11) NOT NULL,
  `leave_id` int(11) DEFAULT NULL,
  `substitute_id` int(11) DEFAULT NULL,
  `period_no` tinyint(4) DEFAULT NULL,
  `leave_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `role` enum('regular','substitute','admin') DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `name`, `subject_id`, `role`, `email`, `password`) VALUES
(1, 'Admin User', NULL, 'admin', 'admin@school.com', '$2y$10$5V1W08MIbuCANucSzbleyONN3Y.dYRk/UvnFstrQJS4zU8eSVfnPO'),
(2, 'Ravi', 1, 'regular', 'ravi@school.com', '$2y$10$C3jnfh6fgqGvb2By3/4of.t05AjtlG.R54cd44tbxUCACDvUVwkO2'),
(3, 'Anita', 2, 'regular', 'anita@school.com', '$2y$10$j0ln04GXKl1552mjKnIZCuTNENdMU5FlnbgeT7HNB59iOIvIBi3Lu'),
(4, 'Suresh', 1, 'substitute', 'suresh@school.com', '$2y$10$biO8Yqg2HIbTnIGAecJCR.HYUQ9zC2neJ.6087swlsQ.5JWHmCyLu'),
(5, 'Meena', 3, 'substitute', 'meena@school.com', '$2y$10$EAh94AboXSa8458gilRSieW9sh4rcY4L3T8KOfMitJIBI1FoXPD/S'),
(6, 'Kiran', 1, 'regular', 'kiran@school.com', '$2y$10$A9CmA4XrNhQOvrFZgvV0aOwwLsbGhptof7ENSMlNl9/s1Rx3J9GO.'),
(7, 'Divya', 2, 'regular', 'divya@school.com', '$2y$10$5lZ1urspeJvKJyh8u1y.4eFITK..YU2nxGvcCBRZyWIxxLNYuyeFa'),
(8, 'Arjun', 3, 'regular', 'arjun@school.com', '$2y$10$iDgGcQi8ClcBsUviBY13k.7HCmKPysxFna6jL9Bhb9zbyUJIjhuxS'),
(9, 'Neha', 4, 'regular', 'neha@school.com', '$2y$10$.2ioqMRN5fXLrds7HySDje8aPVfelfcsfzqzYnxIJtNrIhUyvHHrO'),
(10, 'Pooja', 1, 'substitute', 'pooja@school.com', '$2y$10$HAusM1L/dc6/KG9VxFIR.eASZCkVABfAc1WLvc8aZ.LcBm4fGIpfy'),
(11, 'Rahul', 2, 'substitute', 'rahul@school.com', '$2y$10$D31xQW7IohAifbcs7kubaeSHtlcEPrmzwCNVwf1zAsA15kY6ROHO6'),
(12, 'Amit', 3, 'substitute', 'amit@school.com', '$2y$10$.hXhZu2b35wMyj6s4JGJ1eUAaHZ0EBgUgvWBolfnPIYGb2WzvHUMe'),
(13, 'Sneha', 4, 'substitute', 'sneha@school.com', '$2y$10$AIBOhOsSC9wSmwxTQTln5uimW7/saMUwhGj9wB7rSpmnQLI/R8b1q'),
(14, 'Madav', 4, 'substitute', 'historysub@school.com', '$2y$10$abcdefghijklmnopqrstuv1234567890examplehash');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_schedule`
--

CREATE TABLE `teacher_schedule` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `day_of_week` tinyint(4) DEFAULT NULL,
  `period_no` tinyint(4) DEFAULT NULL,
  `class_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_schedule`
--

INSERT INTO `teacher_schedule` (`id`, `teacher_id`, `day_of_week`, `period_no`, `class_name`) VALUES
(82, 6, 5, 1, '7A'),
(83, 6, 5, 2, '7B'),
(84, 6, 5, 3, '8A'),
(85, 3, 5, 1, '7A'),
(86, 3, 5, 2, '7B'),
(87, 3, 5, 3, '8A'),
(88, 7, 5, 1, '8B'),
(89, 7, 5, 2, '9A'),
(90, 7, 5, 3, '9B'),
(91, 2, 5, 1, '10A'),
(92, 2, 5, 2, '10B'),
(93, 2, 5, 3, '9A'),
(94, 8, 5, 1, '8C'),
(95, 8, 5, 2, '9C'),
(96, 8, 5, 3, '10A'),
(97, 9, 5, 1, '9A'),
(98, 9, 5, 2, '9B'),
(99, 9, 5, 3, '10B'),
(100, 4, 5, 1, 'Free'),
(101, 4, 5, 2, '8A'),
(102, 4, 5, 3, 'Free'),
(103, 10, 5, 1, '9B'),
(104, 10, 5, 2, 'Free'),
(105, 10, 5, 3, 'Free'),
(106, 11, 5, 1, 'Free'),
(107, 11, 5, 2, 'Free'),
(108, 11, 5, 3, '9A'),
(109, 12, 5, 1, 'Free'),
(110, 12, 5, 2, '8C'),
(111, 12, 5, 3, 'Free'),
(112, 13, 5, 1, '7B'),
(113, 13, 5, 2, 'Free'),
(114, 13, 5, 3, 'Free'),
(115, 14, 5, 1, 'Free'),
(116, 14, 5, 2, 'Free'),
(117, 14, 5, 3, '8D');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`leave_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `idx_leave_date` (`leave_date`),
  ADD KEY `idx_leave_status` (`status`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`),
  ADD UNIQUE KEY `subject_name` (`subject_name`);

--
-- Indexes for table `substitute_assignments`
--
ALTER TABLE `substitute_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `substitute_id` (`substitute_id`,`leave_date`,`period_no`),
  ADD KEY `leave_id` (`leave_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_subject` (`subject_id`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `teacher_schedule`
--
ALTER TABLE `teacher_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_teacher_day` (`teacher_id`,`day_of_week`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `substitute_assignments`
--
ALTER TABLE `substitute_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=423;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `teacher_schedule`
--
ALTER TABLE `teacher_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`);

--
-- Constraints for table `substitute_assignments`
--
ALTER TABLE `substitute_assignments`
  ADD CONSTRAINT `substitute_assignments_ibfk_1` FOREIGN KEY (`leave_id`) REFERENCES `leave_requests` (`leave_id`),
  ADD CONSTRAINT `substitute_assignments_ibfk_2` FOREIGN KEY (`substitute_id`) REFERENCES `teachers` (`teacher_id`);

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`);

--
-- Constraints for table `teacher_schedule`
--
ALTER TABLE `teacher_schedule`
  ADD CONSTRAINT `teacher_schedule_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
