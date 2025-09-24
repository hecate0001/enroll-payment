-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 04:19 PM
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
-- Database: `enrollment`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_accounts`
--

CREATE TABLE `add_accounts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','employee','treasury','student') NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_accounts`
--

INSERT INTO `add_accounts` (`id`, `name`, `username`, `password`, `role`, `status`, `date`) VALUES
(2, 'Eras Theodore Plaza', '2025-68756', '$2y$10$9DmHZFJcBzheD6Gy755hceXTFP16YLc/iRS8CipoozDWDHS7UgRCa', 'employee', 'active', '2025-08-13 21:10:01'),
(3, 'System Owner', '2025-00001', '$2y$10$tao0wHVJv6CQa.7SV8ue9erfsjx1Q76XkTJzgUCUTeug1TJPKsrXe', 'superadmin', 'active', '2025-08-13 21:10:29'),
(15, 'John Michael O. Bombales', '2025-25646', '$2y$10$.k9TlEp4IBZt0iTTMFzDbeUCtpvEqKCn28ULcO.p4Jx8jsUR6JlKG', 'admin', 'active', '2025-08-13 22:18:42'),
(16, 'asd', '2025-26599', '$2y$10$TO6VAqU52thZlQy6Qik5ieYMWKzBjXP8fA0RK0vuOWzaVQfMJFwlC', 'admin', 'inactive', '2025-08-14 07:41:30'),
(17, 'John Daniel Paragas', '2025-62994', '$2y$10$HJNkgDIUODoWnXyvomB7luwW3PUK27VwtLRjq2hrVR4UR0Y.T6L4S', 'treasury', 'active', '2025-08-14 07:42:03');

-- --------------------------------------------------------

--
-- Table structure for table `balance`
--

CREATE TABLE `balance` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `total_due` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(100) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'active',
  `actions` varchar(100) NOT NULL DEFAULT 'archive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_name`, `status`, `actions`) VALUES
(2, 'BSIT', 'Bachelor of Science Information And Technology', 'active', 'Archive'),
(3, 'BSCE', 'Bachelor Of Science Computer Engineer', 'active', 'Archive'),
(4, 'BSARCH', 'Bachelor of Science in Architecture', 'active', 'Archive'),
(5, 'BSHM', 'Bachelor Of Science In Hospitality Management', 'active', 'Archive'),
(6, 'BSA', 'Bachelor of Science in Accountancy', 'active', 'Archive'),
(7, 'BSCRIM', 'Bachelor of Science in Criminology', 'active', 'Archive'),
(8, 'BSPSYC', 'Bachelor of Science in Psychology', 'active', 'Archive'),
(9, 'BSTM', 'Bachelor of Science in Tourism Management', 'active', 'Archive'),
(10, 'BSED', 'Bachelor of Secondary Education', 'active', 'Archive'),
(11, 'BSENTREP', 'Bachelor of Science in Entrepreneurship', 'active', 'Archive');

-- --------------------------------------------------------

--
-- Table structure for table `days`
--

CREATE TABLE `days` (
  `day_id` int(11) NOT NULL,
  `day` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `days`
--

INSERT INTO `days` (`day_id`, `day`) VALUES
(1, 'Monday'),
(2, 'Tuesday'),
(3, 'Wednesday'),
(4, 'Thursday'),
(5, 'Friday'),
(6, 'Saturday'),
(7, 'Sunday');

-- --------------------------------------------------------

--
-- Table structure for table `enrolled`
--

CREATE TABLE `enrolled` (
  `id` int(11) NOT NULL,
  `student_num` varchar(50) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `middleName` varchar(100) DEFAULT NULL,
  `lastName` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `id` int(11) NOT NULL,
  `student_id` varchar(100) NOT NULL,
  `section_id` int(11) NOT NULL,
  `student_num` varchar(100) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `middleName` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `yearLevel` varchar(100) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `contact_num` varchar(100) NOT NULL,
  `sem` varchar(100) NOT NULL,
  `schoolYear` varchar(100) NOT NULL,
  `reference` int(11) NOT NULL,
  `order_by` int(11) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_subjects`
--

CREATE TABLE `enrollment_subjects` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `subject_name` varchar(255) DEFAULT NULL,
  `units` int(11) DEFAULT NULL,
  `day` varchar(20) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `section_code` varchar(50) DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `instructor` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_subjects`
--

INSERT INTO `enrollment_subjects` (`id`, `enrollment_id`, `subject_id`, `subject_name`, `units`, `day`, `start_time`, `end_time`, `section_code`, `room`, `instructor`) VALUES
(27, 27, 1, 'Computer Programming 1', 3, 'Monday', '00:09:00', '02:09:00', '21M2', '2206', 'kel');

-- --------------------------------------------------------

--
-- Table structure for table `fee_settings`
--

CREATE TABLE `fee_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `type` varchar(64) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_settings`
--

INSERT INTO `fee_settings` (`id`, `type`, `enrollment_id`, `amount`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(37, 'tuition_per_unit', 27, 1500.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(38, 'laboratory', 27, 1000.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(39, 'miscellaneous', 27, 1500.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(40, 'lms', 27, 100.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(41, 'nstp_rotc', 27, 0.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(42, 'omr', 27, 1000.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(43, 'installment_charge', 27, 50.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(44, 'cash_total', 27, 5100.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04'),
(45, 'installment_total', 27, 5150.00, NULL, 1, '2025-08-13 23:46:04', '2025-08-13 23:46:04');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` int(11) NOT NULL,
  `id_num` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'active',
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `id_num`, `name`, `password`, `department`, `status`, `date`) VALUES
(7, '2025-31676', 'kel', '$2y$10$iXkIHqrm7e00hWl/7bx7/.lHpbzAzXyuodYORKnkABc/8xE7gHeum', 'CSD', 'active', '2025-08-11 21:37:45'),
(8, '2025-56593', 'ken', '$2y$10$ing5oVJ6WONndc4Lr2aF7uWY2hTZr10.piXbLNAmHo.ZWL1rI9m4y', 'BSIT', 'active', '2025-08-11 22:01:26'),
(9, '2025-53774', 'bao', '$2y$10$Nh5yBvJU3KILEvZoG0D2Uuc3eDP9ZFuKuFfm3F70r0VMWBlhZZTlm', 'CSD', 'active', '2025-08-14 08:23:57'),
(10, '2025-63725', 'dan', '$2y$10$aISwT.5kHv3FpZMLK/94f.ryKFZzszCKJwEsCehheNYAj.tF53cda', 'CSD', 'active', '2025-08-14 08:24:20'),
(11, '2025-26617', 'ras', '$2y$10$chubRbWk/6jhwMmabwTKhO336h9AwPgpRPDDBSXUSJe5Ul1oW7Vka', 'CSD', 'active', '2025-08-14 08:24:38');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `paid_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sectioning`
--

CREATE TABLE `sectioning` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL DEFAULT 0,
  `student_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sectioning`
--

INSERT INTO `sectioning` (`id`, `section_id`, `student_id`) VALUES
(18822, 3, 2),
(18823, 4, 8),
(18826, 4, 8),
(18827, 4, 8),
(18830, 3, 2),
(18831, 3, 8),
(18836, 3, 2),
(18837, 3, 8),
(18838, 4, 2),
(18839, 3, 2),
(18840, 3, 2),
(18841, 3, 2),
(18842, 3, 2),
(18843, 4, 2),
(18844, 3, 8),
(18849, 3, 2),
(18850, 3, 2),
(18851, 3, 2),
(18852, 4, 2),
(18853, 3, 2),
(18854, 3, 8),
(18855, 3, 8),
(18856, 3, 2),
(18857, 3, 2),
(18858, 3, 2),
(18859, 4, 8),
(18860, 3, 8),
(18861, 3, 2),
(18862, 3, 2),
(18863, 7, 9),
(18864, 5, 8),
(18865, 4, 8),
(18866, 6, 8),
(18867, 7, 2),
(18868, 5, 2),
(18869, 4, 2),
(18870, 3, 2),
(18871, 3, 8),
(18872, 3, 8),
(18873, 7, 10),
(18874, 7, 9);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `day_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `sub_id` int(11) NOT NULL,
  `course_code` varchar(100) NOT NULL,
  `sem` varchar(100) NOT NULL,
  `schedule` varchar(100) NOT NULL,
  `year` int(11) NOT NULL,
  `section` int(11) NOT NULL,
  `room` varchar(100) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `capacity` int(11) NOT NULL,
  `units` int(11) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'available',
  `actions` varchar(100) NOT NULL DEFAULT 'archive',
  `section_code` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `day_id`, `instructor_id`, `sub_id`, `course_code`, `sem`, `schedule`, `year`, `section`, `room`, `start_time`, `end_time`, `capacity`, `units`, `status`, `actions`, `section_code`) VALUES
(3, 1, 7, 1, 'BSIT', '1st', 'Morning', 2, 2, '2206', '00:09:00', '02:09:00', 40, 3, 'available', 'Archive', '21M2'),
(4, 1, 7, 1, 'BSIT', '1st', 'Morning', 2, 1, '2210', '05:10:00', '08:10:00', 49, 3, 'available', 'Archive', '21M1'),
(5, 1, 8, 1, 'BSIT', '2nd', 'Morning', 1, 3, '1111', '07:00:00', '19:01:00', 40, 24, 'available', 'Archive', '12M3'),
(6, 2, 8, 1, 'BSCE', '1st', 'Morning', 1, 1, '2222', '07:02:00', '10:59:00', 40, 20, 'available', 'Archive', '11M1'),
(7, 1, 7, 1, 'BSIT', '2nd', 'Morning', 2, 2, '1212', '09:04:00', '10:04:00', 40, 20, 'available', 'Archive', '22M2');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_num` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `course` varchar(100) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `middleName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `address` text NOT NULL,
  `zip` varchar(10) NOT NULL,
  `birthDate` date NOT NULL,
  `age` int(10) UNSIGNED DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `civilStatus` enum('Single','Married','Divorced','Widowed') NOT NULL,
  `region` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `primarySchool` varchar(150) NOT NULL,
  `primaryGradYear` int(11) NOT NULL,
  `secondarySchool` varchar(150) NOT NULL,
  `secondaryGradYear` int(11) NOT NULL,
  `fatherName` varchar(100) NOT NULL,
  `fatherMobile` varchar(20) NOT NULL,
  `fatherOccupation` varchar(100) DEFAULT NULL,
  `fatherAddress` text DEFAULT NULL,
  `motherName` varchar(100) NOT NULL,
  `motherMobile` varchar(20) NOT NULL,
  `motherOccupation` varchar(100) DEFAULT NULL,
  `motherAddress` text DEFAULT NULL,
  `guardianName` varchar(100) DEFAULT NULL,
  `guardianMobile` varchar(20) DEFAULT NULL,
  `guardianOccupation` varchar(100) DEFAULT NULL,
  `guardianAddress` text DEFAULT NULL,
  `emergencyName` varchar(100) NOT NULL,
  `emergencyMobile` varchar(15) NOT NULL,
  `emergencyRelationship` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','ready_for_printing','printing','denied') NOT NULL DEFAULT 'pending',
  `actions` varchar(100) NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_num`, `password`, `course`, `firstName`, `middleName`, `lastName`, `gender`, `suffix`, `address`, `zip`, `birthDate`, `age`, `religion`, `civilStatus`, `region`, `province`, `city`, `barangay`, `mobile`, `email`, `primarySchool`, `primaryGradYear`, `secondarySchool`, `secondaryGradYear`, `fatherName`, `fatherMobile`, `fatherOccupation`, `fatherAddress`, `motherName`, `motherMobile`, `motherOccupation`, `motherAddress`, `guardianName`, `guardianMobile`, `guardianOccupation`, `guardianAddress`, `emergencyName`, `emergencyMobile`, `emergencyRelationship`, `created_at`, `status`, `actions`) VALUES
(2, '2025-31289', '$2y$10$Mue5BZxaU1bEavZpbekleOU4bT6Yg76sAn4XShPE00IKXE0u6ZKMa', 'BSIT', 'John Daniel', 'Ramos', 'Paragas', 'Male', '', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', '9122', '2004-01-01', 21, 'Catholic', '', 'region 1', 'Cavite', 'GMA CAVITE', 'Poblacion 2', '09091234561', 'dandan23@gmail.com', '0', 2019, 'EX SCHOOL 2', 2022, 'da', '09091234561', 'da', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', 'ma', '09091234561', 'ma', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', 'ga', '09091234561', 'ga', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', 'em', '09091234561', 'em', '2025-08-13 13:44:53', 'approved', 'approve'),
(8, '2025-52854', '$2y$10$uZOgZnPPfChd99lW0.hgqeQ/ezfz44RDCSZXq.shFaXy.Kfg7Adqe', 'BSCS', 'John Paul ', 'Ferry', 'Yambao', 'Male', '', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', '9122', '2005-08-29', 20, 'Catholic', '', 'region 1', 'Cavite', 'GMA CAVITE', 'Poblacion 2', '09091234561', 'yambao23@gmail.com', '0', 2019, 'EX SCHOOL 2', 2022, 'Michael Bombales', '09091234561', 'da', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', 'ma', '09091234561', 'ma', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', 'ga', '09091234561', 'ga', 'Blk 10 Lot 29 Poblacion 2 GMA CAVITE', 'em', '09091234561', 'em', '2025-08-13 13:59:29', 'approved', 'approve'),
(9, '2025-14425', '$2y$10$ARDB2WPyBKOQOgBlNVJ61.UQomaSecwIf8.c1btiALQ/ti6ai7FGG', 'BSIT', 'jp', 'f', 'yambao', 'Male', '', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', '4117', '2005-06-07', 20, 'catholic', '', '4A', 'cavite', 'gma', 'salud', '0912346789', 'kel123@gmail.com', '0', 2017, 'ncst shs', 2023, 'daniel paragas', '09123456789', 'dead', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', 'kel bombales', '09123456789', 'hepa', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', 'eras plaza', '09123456789', 'trainer', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', 'asd', '1231231231', 'asd', '2025-08-14 01:11:41', 'approved', 'approve'),
(10, '2025-52642', '$2y$10$eoH2OzHP2KVpdkA1sRzoGeSwUgfJt/DLOja6QQU.Fu6EQfinYCzVO', 'BSIT', 'jp', 'f', 'yambao', 'Male', '', '4W3R+5WG, Mahogany Ave, Tagaytay, 4120 Cavite', '4117', '0022-02-22', 20, 'catholic', '', '4A', 'cavite', 'gma', 'salud', '0912346789', 'kel@gmail.com', '0', 2020, 'ncst shs', 2020, 'daniel paragas', '09123456789', 'dead', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', 'kel bombales', '09123456789', 'hepa', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', 'eras plaza', '09123456789', 'trainer', '4W3R 5WG, Mahogany Ave, Tagaytay, 4120 Cavite', 'asd', '1231231231', 'asd', '2025-08-14 13:17:18', 'approved', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `total_units` int(11) DEFAULT NULL,
  `tuition_fee` decimal(10,2) DEFAULT NULL,
  `lab_fee` decimal(10,2) DEFAULT NULL,
  `misc_fee` decimal(10,2) DEFAULT NULL,
  `lms_fee` decimal(10,2) DEFAULT NULL,
  `nstp_fee` decimal(10,2) DEFAULT NULL,
  `omr_fee` decimal(10,2) DEFAULT NULL,
  `cash_total` decimal(10,2) DEFAULT NULL,
  `installment_charge` decimal(10,2) DEFAULT NULL,
  `installment_total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `course` varchar(100) NOT NULL,
  `sub_id` varchar(100) NOT NULL,
  `sub_name` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'available',
  `actions` varchar(100) NOT NULL DEFAULT 'archive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `course`, `sub_id`, `sub_name`, `status`, `actions`) VALUES
(1, '21M2', 'IT101', 'Computer Programming 1', 'available', 'archive'),
(2, '', 'IT106', 'Introduction to Computing', 'available', 'archive'),
(3, '', 'GE003C', 'Science, Technology and Society', 'available', 'archive'),
(4, '', 'GE 005', 'Math In The Modern World', 'available', 'archive'),
(5, '', 'NSTP1', 'NSTP', 'available', 'archive'),
(6, '', 'NCST 001', 'NCST Culture', 'available', 'archive'),
(7, '', 'IT102', 'Computer Programming', 'available', 'archive'),
(8, '', 'IT 104', 'Web Tech', 'available', 'archive'),
(9, '', 'GELEC012IT', 'Living In The It Era', 'available', 'archive'),
(10, '', 'GE008', 'Art Appreciation', 'available', 'archive');

-- --------------------------------------------------------

--
-- Table structure for table `tempo_accounts`
--

CREATE TABLE `tempo_accounts` (
  `id` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `id_num` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tempo_accounts`
--

INSERT INTO `tempo_accounts` (`id`, `firstName`, `lastName`, `id_num`, `password`, `date`) VALUES
(2, '', '', '2025-31289', '$2y$10$Mue5BZxaU1bEavZpbekleOU4bT6Yg76sAn4XShPE00IKXE0u6ZKMa', '2025-08-13 21:44:53'),
(3, 'John Paul ', 'Yambao', '2025-52854', '$2y$10$uZOgZnPPfChd99lW0.hgqeQ/ezfz44RDCSZXq.shFaXy.Kfg7Adqe', '2025-08-13 21:59:29'),
(4, 'jp', 'yambao', '2025-14425', '$2y$10$ARDB2WPyBKOQOgBlNVJ61.UQomaSecwIf8.c1btiALQ/ti6ai7FGG', '2025-08-14 09:11:41'),
(5, 'jp', 'yambao', '2025-52642', '$2y$10$eoH2OzHP2KVpdkA1sRzoGeSwUgfJt/DLOja6QQU.Fu6EQfinYCzVO', '2025-08-14 21:17:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_accounts`
--
ALTER TABLE `add_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_date` (`date`);

--
-- Indexes for table `balance`
--
ALTER TABLE `balance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `balance_ibfk_1` (`enrollment_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `days`
--
ALTER TABLE `days`
  ADD PRIMARY KEY (`day_id`);

--
-- Indexes for table `enrolled`
--
ALTER TABLE `enrolled`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_num` (`student_num`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_subjects_ibfk_1` (`enrollment_id`),
  ADD KEY `enrollment_sub_id_fk` (`subject_id`);

--
-- Indexes for table `fee_settings`
--
ALTER TABLE `fee_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fee_type_per_enrollment` (`type`,`enrollment_id`),
  ADD KEY `enrollment_fee_fk` (`enrollment_id`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_idsfk_1` (`student_id`);

--
-- Indexes for table `sectioning`
--
ALTER TABLE `sectioning`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_fk` (`student_id`),
  ADD KEY `section_fk` (`section_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_fk` (`course_code`),
  ADD KEY `day_fk` (`day_id`),
  ADD KEY `instructor_fk` (`instructor_id`),
  ADD KEY `sub_id_fk` (`sub_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_num` (`student_num`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tempo_accounts`
--
ALTER TABLE `tempo_accounts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_accounts`
--
ALTER TABLE `add_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `balance`
--
ALTER TABLE `balance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `days`
--
ALTER TABLE `days`
  MODIFY `day_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `enrolled`
--
ALTER TABLE `enrolled`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `fee_settings`
--
ALTER TABLE `fee_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sectioning`
--
ALTER TABLE `sectioning`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18875;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tempo_accounts`
--
ALTER TABLE `tempo_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `balance`
--
ALTER TABLE `balance`
  ADD CONSTRAINT `balance_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  ADD CONSTRAINT `enrollment_sub_id_fk` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `enrollment_subjects_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `fee_settings`
--
ALTER TABLE `fee_settings`
  ADD CONSTRAINT `enrollment_fee_fk` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_idsfk_1` FOREIGN KEY (`student_id`) REFERENCES `enrollment` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sectioning`
--
ALTER TABLE `sectioning`
  ADD CONSTRAINT `section_fk` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `course_fk` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `day_fk` FOREIGN KEY (`day_id`) REFERENCES `days` (`day_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `instructor_fk` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sub_id_fk` FOREIGN KEY (`sub_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD CONSTRAINT `student_fees_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
