-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2026 at 10:44 AM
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
-- Database: `gatepass_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `destination` varchar(150) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `leave_date` date DEFAULT NULL,
  `out_time` time DEFAULT NULL,
  `return_time` time DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected','Exited','Completed') DEFAULT 'Pending',
  `reject_reason` varchar(255) DEFAULT NULL,
  `pass_id` varchar(30) DEFAULT NULL,
  `exit_at` datetime DEFAULT NULL,
  `exit_by` int(11) DEFAULT NULL,
  `return_at` datetime DEFAULT NULL,
  `return_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `current_stage` enum('teacher','hod','principal','done') DEFAULT 'teacher',
  `teacher_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `teacher_reason` varchar(255) DEFAULT NULL,
  `hod_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `hod_reason` varchar(255) DEFAULT NULL,
  `principal_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `principal_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `student_id`, `destination`, `reason`, `leave_date`, `out_time`, `return_time`, `notes`, `status`, `reject_reason`, `pass_id`, `exit_at`, `exit_by`, `return_at`, `return_by`, `created_at`, `current_stage`, `teacher_status`, `teacher_reason`, `hod_status`, `hod_reason`, `principal_status`, `principal_reason`) VALUES
(1, 1, 'mysuru', 'hospital', '2026-09-29', '12:02:00', '16:07:00', '', 'Rejected', NULL, 'GP-2026-5100', '2026-09-29 13:21:36', 3, '2026-09-29 13:21:40', 3, '2026-09-29 06:33:19', 'teacher', 'Rejected', 'its not a valid reason', 'Pending', NULL, 'Pending', NULL),
(2, 4, 'mumbai', 'concert', '2026-10-01', '12:42:00', '16:42:00', '', 'Completed', NULL, 'GP-2026-5602', '2026-10-01 11:30:26', 3, '2026-10-01 11:30:27', 3, '2026-09-29 07:12:18', 'done', 'Approved', NULL, 'Approved', NULL, 'Approved', NULL),
(3, 7, 'gundlupet', 'hospital', '2026-10-01', '11:30:00', '16:45:00', '', 'Completed', NULL, 'GP-2026-8508', '2026-10-01 10:49:05', 3, '2026-10-01 10:49:09', 3, '2026-10-01 05:09:40', 'done', 'Approved', NULL, 'Approved', NULL, 'Approved', NULL),
(4, 4, 'mumbai', 'concert', '2026-10-01', '11:30:00', '16:30:00', '', 'Pending', NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-01 05:57:06', 'hod', 'Approved', NULL, 'Pending', NULL, 'Pending', NULL),
(5, 8, 'mysuru', 'hospital', '2026-10-01', '10:45:00', '16:40:00', '', 'Approved', NULL, 'GP-2026-1580', NULL, NULL, NULL, NULL, '2026-10-01 07:10:48', 'done', 'Approved', NULL, 'Approved', NULL, 'Approved', NULL),
(6, 9, 'mangalore', 'trip', '2026-10-02', '10:01:00', '18:50:00', '', 'Pending', NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-02 13:20:33', 'teacher', 'Pending', NULL, 'Pending', NULL, 'Pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `department` varchar(80) DEFAULT NULL,
  `year_sem` varchar(20) DEFAULT NULL,
  `role` enum('student','teacher','hod','principal','security') NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_code`, `name`, `email`, `phone`, `department`, `year_sem`, `role`, `password`) VALUES
(1, 'STU001', 'Aarav Sharma', 'aarav@college.edu', '9876543210', 'Computer Science', 'Sem 5', 'student', '$2y$10$EMldQ1PNqXAntv1eUA/AyeJuRYtLZDkji2gm6u4BjJ3mJi7b501Y6'),
(2, 'admin@college.edu', 'Dr.Rakesh T S', 'admin@college.edu', '9876500000', NULL, NULL, 'principal', '$2y$10$EMldQ1PNqXAntv1eUA/AyeJuRYtLZDkji2gm6u4BjJ3mJi7b501Y6'),
(3, 'SEC001', 'Ramesh Kumar', 'ramesh@college.edu', '9876511111', NULL, NULL, 'security', '$2y$10$EMldQ1PNqXAntv1eUA/AyeJuRYtLZDkji2gm6u4BjJ3mJi7b501Y6'),
(4, 'U01BP25S0022', 'Chaithra H P', 'chaithrahp102@gmail.com', '7975418294', 'BCA', '3rd sem', 'student', '$2y$10$ehtEf69Yr.3GhOz96IVGi.SmXEH1oxPzag9nsWbDNtl/rMaRvCXTq'),
(5, 'TCH001', 'Prof. Nagrathna  ', 'teacher@college.edu', '9876522222', NULL, NULL, 'teacher', '$2y$10$.ixrxLqpVKrTGz7uy938EuD6tHa893Fj2RXNXqet7aCQSQ.Xp4FwG'),
(6, 'HOD001', 'prof.Nethra G', 'hod@college.edu', '9876533333', NULL, NULL, 'hod', '$2y$10$.ixrxLqpVKrTGz7uy938EuD6tHa893Fj2RXNXqet7aCQSQ.Xp4FwG'),
(7, 'U01BP25S0032', 'dhanushree k', 'dhanushreek34@gmail.com', '7975951971', 'BCA', '3rd sem', 'student', '$2y$10$z18lkCN0cZ7Ngxkj5F33vudPkqMO/Wkd3Wrsw8TjR.x9sexqegRCy'),
(8, 'U01BP25S0049', 'Harshitha', 'spoorthihp102@gmail.com', '7975418294', 'BCA', '3rd sem', 'student', '$2y$10$nmsIxc4qgtfLjME9w5DLWehEOzmH4meq999iVqD4zG6clphAt1iGK'),
(9, 'U01BP25S0009', 'lekhana', 'lekhumahadevu@gmail.com', '8217758019', 'DMLT', '2nd year', 'student', '$2y$10$s4YAzhAwhQu/S/8OGPefTO52f7IP2uo26rVGfZsXJR/e5GgmmnFH.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pass_id` (`pass_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_code` (`user_code`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
