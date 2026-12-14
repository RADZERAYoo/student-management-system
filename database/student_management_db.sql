-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 14, 2026 at 10:34 AM
-- Server version: 8.4.7
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role` enum('super_admin','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'RADZERA', 'dope6986@gmail.com', '$2y$10$OKLn6JsYPMHaCv9Wan267uq.Z97H93GmMiiUXhUG84mPAo0mdnmJO', '2026-12-14 08:23:25', 'super_admin'),
(2, 'admin', 'asdasdasd@gmail.com', '$2y$10$xacsFyQvcJFToWXcbyl9F./Oifi0sqr.NG7ty..iFTEOWwhYEywY2', '2026-12-14 10:01:20', 'admin'),
(4, 'admin1', 'fsdfssdf2@gmail.com', '$2y$10$rB4Y40zvzDcboYwRYavdUuoBAE3HbwtdNWaC7ekTJ/7iIweU3K9oe', '2026-12-14 10:16:59', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent','Late') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_student_date` (`student_id`,`attendance_date`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `attendance_date`, `status`, `created_at`) VALUES
(1, 1, '2026-12-14', 'Absent', '2026-12-14 09:14:06'),
(2, 2, '2026-12-14', 'Present', '2026-12-14 09:14:06'),
(3, 3, '2026-12-14', 'Present', '2026-12-14 09:14:06'),
(4, 5, '2026-12-14', 'Present', '2026-12-14 09:34:08'),
(5, 6, '2026-12-14', 'Present', '2026-12-14 09:34:08');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `student_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `student_code` (`student_code`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `phone`, `course`, `gender`, `address`, `created_at`, `student_code`) VALUES
(1, 'Aaryesh Rowshan', 'aaryeshrowshan@gmail.com', '858401XXXX', 'B.Tech', 'Male', '', '2026-12-14 08:49:46', 'STU0001'),
(2, 'Shresth Arora', 'shrestboi34@gmail.com', '784357XXXX', 'MCA', 'Male', 'Kestopur', '2026-12-14 08:50:54', 'STU0002'),
(3, 'Siddharta Sikder', 'sidxop@gmail.com', '724582XXXX', 'BBA', 'Male', 'Garia station road', '2026-12-14 08:51:53', 'STU0003'),
(5, 'Devkumar Das', 'debgbs@gmail.com', '745683XXXX', 'B.Tech', 'Male', 'Srerampore station road', '2026-12-14 09:32:43', 'STU0005'),
(6, 'Shravani', 'shravanipandey23@gmail.com', '7689343XXXX', 'MBA', 'Female', 'park street', '2026-12-14 09:33:47', 'STU0006'),
(7, 'Devika Sachdev', 'sachdevdevikaaa1999@gmail.com', '629134XXXX', 'B.Tech', 'Female', 'Bhawanipore', '2026-12-14 09:37:18', 'STU0007'),
(8, 'Ishika pal', 'ishu3040@gmail.com', '897451XXXX', 'BBA', 'Female', 'Bhawanipore', '2026-12-14 09:38:06', 'STU0008'),
(9, 'Promita Saha', 'promita765@gmail.com', '987256XXXX', 'MBA', 'Female', 'KOLKATA', '2026-12-14 09:38:46', 'STU0009'),
(10, 'Akash Jha', 'akashjha321@gmail.com', '989256XXXX', 'BCA', 'Male', 'Gariahat', '2026-12-14 09:39:25', 'STU0010'),
(11, 'Rajat Dalal', 'rajat@gmail.com', '890765XXXX', 'MCA', 'Male', 'Newtown', '2026-12-14 09:41:16', 'STU0011');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
