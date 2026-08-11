-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 12, 2026 at 02:35 PM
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
-- Database: `hrms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `Attendance_id` int(11) NOT NULL,
  `Emp_id` int(11) NOT NULL,
  `Date` date NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Marked_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`Attendance_id`, `Emp_id`, `Date`, `Status`, `Marked_by`) VALUES
(65, 29, '2026-01-02', 'Present', 2),
(66, 31, '2026-02-10', 'Present', 2),
(67, 30, '2026-02-10', 'Present', 2),
(68, 29, '2026-02-10', 'Present', 2),
(69, 28, '2026-02-10', 'Present', 2),
(70, 26, '2026-02-10', 'Present', 2),
(71, 27, '2026-02-10', 'Absent', 2),
(72, 29, '2026-01-03', 'Present', 2),
(73, 29, '2026-01-04', 'Present', 2),
(74, 29, '2026-01-05', 'Present', 2),
(75, 28, '2026-01-05', 'Present', 2),
(76, 28, '2026-01-06', 'WFH', 2),
(77, 29, '2026-01-06', 'Present', 2),
(78, 29, '2026-01-07', 'WFH', 2),
(79, 28, '2026-01-07', 'Present', 2),
(80, 29, '2026-01-08', 'WFH', 2),
(81, 28, '2026-01-08', 'WFH', 2),
(82, 26, '2026-01-01', 'Present', 1),
(83, 28, '2026-01-01', 'Present', 1),
(84, 31, '2026-01-01', 'Absent', 1),
(85, 29, '2026-01-01', 'Present', 1),
(86, 27, '2026-01-01', 'Present', 1),
(87, 30, '2026-01-01', 'Present', 1),
(89, 26, '2026-01-02', 'WFH', 1),
(90, 28, '2026-01-02', 'Absent', 1),
(91, 31, '2026-01-02', 'WFH', 1),
(92, 27, '2026-01-02', 'WFH', 1),
(93, 30, '2026-01-02', 'WFH', 1),
(96, 26, '2026-01-03', 'Absent', 1),
(97, 28, '2026-01-03', 'Present', 1),
(98, 31, '2026-01-03', 'Absent', 1),
(99, 27, '2026-01-03', 'WFH', 1),
(100, 30, '2026-01-03', 'Absent', 1),
(103, 26, '2026-01-04', 'WFH', 1),
(104, 28, '2026-01-04', 'WFH', 1),
(105, 31, '2026-01-04', 'WFH', 1),
(106, 27, '2026-01-04', 'WFH', 1),
(107, 30, '2026-01-04', 'Present', 1),
(110, 26, '2026-01-05', 'Present', 1),
(111, 31, '2026-01-05', 'Absent', 1),
(112, 27, '2026-01-05', 'WFH', 1),
(113, 30, '2026-01-05', 'Present', 1),
(117, 26, '2026-01-06', 'Absent', 1),
(118, 31, '2026-01-06', 'WFH', 1),
(119, 27, '2026-01-06', 'Present', 1),
(120, 30, '2026-01-06', 'Absent', 1),
(124, 26, '2026-01-07', 'WFH', 1),
(125, 31, '2026-01-07', 'Present', 1),
(126, 27, '2026-01-07', 'Absent', 1),
(127, 30, '2026-01-07', 'Absent', 1),
(131, 26, '2026-01-08', 'Absent', 1),
(132, 31, '2026-01-08', 'Present', 1),
(133, 27, '2026-01-08', 'WFH', 1),
(134, 30, '2026-01-08', 'Absent', 1),
(138, 26, '2026-01-09', 'WFH', 1),
(139, 28, '2026-01-09', 'Present', 1),
(140, 31, '2026-01-09', 'WFH', 1),
(141, 29, '2026-01-09', 'Absent', 1),
(142, 27, '2026-01-09', 'Absent', 1),
(143, 30, '2026-01-09', 'WFH', 1),
(145, 26, '2026-01-10', 'Present', 1),
(146, 28, '2026-01-10', 'Absent', 1),
(147, 31, '2026-01-10', 'WFH', 1),
(148, 29, '2026-01-10', 'Absent', 1),
(149, 27, '2026-01-10', 'Absent', 1),
(150, 30, '2026-01-10', 'WFH', 1),
(152, 26, '2026-01-11', 'WFH', 1),
(153, 28, '2026-01-11', 'Absent', 1),
(154, 31, '2026-01-11', 'Present', 1),
(155, 29, '2026-01-11', 'WFH', 1),
(156, 27, '2026-01-11', 'WFH', 1),
(157, 30, '2026-01-11', 'Present', 1),
(159, 26, '2026-01-12', 'WFH', 1),
(160, 28, '2026-01-12', 'Present', 1),
(161, 31, '2026-01-12', 'WFH', 1),
(162, 29, '2026-01-12', 'WFH', 1),
(163, 27, '2026-01-12', 'Present', 1),
(164, 30, '2026-01-12', 'WFH', 1),
(166, 26, '2026-01-13', 'Present', 1),
(167, 28, '2026-01-13', 'Absent', 1),
(168, 31, '2026-01-13', 'WFH', 1),
(169, 29, '2026-01-13', 'Present', 1),
(170, 27, '2026-01-13', 'Absent', 1),
(171, 30, '2026-01-13', 'Absent', 1),
(173, 26, '2026-01-14', 'Absent', 1),
(174, 28, '2026-01-14', 'WFH', 1),
(175, 31, '2026-01-14', 'Absent', 1),
(176, 29, '2026-01-14', 'Absent', 1),
(177, 27, '2026-01-14', 'Present', 1),
(178, 30, '2026-01-14', 'Absent', 1),
(180, 26, '2026-01-15', 'WFH', 1),
(181, 28, '2026-01-15', 'Present', 1),
(182, 31, '2026-01-15', 'Present', 1),
(183, 29, '2026-01-15', 'Present', 1),
(184, 27, '2026-01-15', 'Present', 1),
(185, 30, '2026-01-15', 'Present', 1),
(187, 26, '2026-01-16', 'WFH', 1),
(188, 28, '2026-01-16', 'WFH', 1),
(189, 31, '2026-01-16', 'WFH', 1),
(190, 29, '2026-01-16', 'WFH', 1),
(191, 27, '2026-01-16', 'WFH', 1),
(192, 30, '2026-01-16', 'Present', 1),
(194, 26, '2026-01-17', 'WFH', 1),
(195, 28, '2026-01-17', 'WFH', 1),
(196, 31, '2026-01-17', 'Absent', 1),
(197, 29, '2026-01-17', 'WFH', 1),
(198, 27, '2026-01-17', 'Absent', 1),
(199, 30, '2026-01-17', 'Present', 1),
(201, 26, '2026-01-18', 'Absent', 1),
(202, 28, '2026-01-18', 'WFH', 1),
(203, 31, '2026-01-18', 'Present', 1),
(204, 29, '2026-01-18', 'Present', 1),
(205, 27, '2026-01-18', 'Absent', 1),
(206, 30, '2026-01-18', 'WFH', 1),
(208, 26, '2026-01-19', 'Present', 1),
(209, 28, '2026-01-19', 'Present', 1),
(210, 31, '2026-01-19', 'WFH', 1),
(211, 29, '2026-01-19', 'WFH', 1),
(212, 27, '2026-01-19', 'WFH', 1),
(213, 30, '2026-01-19', 'Absent', 1),
(215, 26, '2026-01-20', 'Absent', 1),
(216, 28, '2026-01-20', 'Present', 1),
(217, 31, '2026-01-20', 'Present', 1),
(218, 29, '2026-01-20', 'WFH', 1),
(219, 27, '2026-01-20', 'WFH', 1),
(220, 30, '2026-01-20', 'Absent', 1),
(222, 26, '2026-01-21', 'Absent', 1),
(223, 28, '2026-01-21', 'Absent', 1),
(224, 31, '2026-01-21', 'WFH', 1),
(225, 29, '2026-01-21', 'Absent', 1),
(226, 27, '2026-01-21', 'Absent', 1),
(227, 30, '2026-01-21', 'Present', 1),
(229, 26, '2026-01-22', 'Present', 1),
(230, 28, '2026-01-22', 'Present', 1),
(231, 31, '2026-01-22', 'Absent', 1),
(232, 29, '2026-01-22', 'Absent', 1),
(233, 27, '2026-01-22', 'WFH', 1),
(234, 30, '2026-01-22', 'Present', 1),
(236, 26, '2026-01-23', 'WFH', 1),
(237, 28, '2026-01-23', 'WFH', 1),
(238, 31, '2026-01-23', 'Absent', 1),
(239, 29, '2026-01-23', 'Absent', 1),
(240, 27, '2026-01-23', 'Present', 1),
(241, 30, '2026-01-23', 'WFH', 1),
(243, 26, '2026-01-24', 'Present', 1),
(244, 28, '2026-01-24', 'Absent', 1),
(245, 31, '2026-01-24', 'Present', 1),
(246, 29, '2026-01-24', 'Absent', 1),
(247, 27, '2026-01-24', 'Present', 1),
(248, 30, '2026-01-24', 'Absent', 1),
(250, 26, '2026-01-25', 'WFH', 1),
(251, 28, '2026-01-25', 'Absent', 1),
(252, 31, '2026-01-25', 'Absent', 1),
(253, 29, '2026-01-25', 'WFH', 1),
(254, 27, '2026-01-25', 'WFH', 1),
(255, 30, '2026-01-25', 'WFH', 1),
(257, 26, '2026-01-26', 'Present', 1),
(258, 28, '2026-01-26', 'Absent', 1),
(259, 31, '2026-01-26', 'WFH', 1),
(260, 29, '2026-01-26', 'Absent', 1),
(261, 27, '2026-01-26', 'Present', 1),
(262, 30, '2026-01-26', 'Absent', 1),
(264, 26, '2026-01-27', 'WFH', 1),
(265, 28, '2026-01-27', 'WFH', 1),
(266, 31, '2026-01-27', 'Absent', 1),
(267, 29, '2026-01-27', 'WFH', 1),
(268, 27, '2026-01-27', 'Present', 1),
(269, 30, '2026-01-27', 'Absent', 1),
(271, 26, '2026-01-28', 'Absent', 1),
(272, 28, '2026-01-28', 'Present', 1),
(273, 31, '2026-01-28', 'WFH', 1),
(274, 29, '2026-01-28', 'Present', 1),
(275, 27, '2026-01-28', 'Present', 1),
(276, 30, '2026-01-28', 'WFH', 1),
(278, 26, '2026-01-29', 'Absent', 1),
(279, 28, '2026-01-29', 'Present', 1),
(280, 31, '2026-01-29', 'Absent', 1),
(281, 29, '2026-01-29', 'Present', 1),
(282, 27, '2026-01-29', 'Present', 1),
(283, 30, '2026-01-29', 'WFH', 1),
(285, 26, '2026-01-30', 'Present', 1),
(286, 28, '2026-01-30', 'WFH', 1),
(287, 31, '2026-01-30', 'Present', 1),
(288, 29, '2026-01-30', 'WFH', 1),
(289, 27, '2026-01-30', 'Absent', 1),
(290, 30, '2026-01-30', 'Absent', 1),
(292, 26, '2026-01-31', 'Present', 1),
(293, 28, '2026-01-31', 'Absent', 1),
(294, 31, '2026-01-31', 'Present', 1),
(295, 29, '2026-01-31', 'Present', 1),
(296, 27, '2026-01-31', 'Present', 1),
(297, 30, '2026-01-31', 'WFH', 1),
(299, 26, '2026-02-01', 'Present', 1),
(300, 28, '2026-02-01', 'WFH', 1),
(301, 31, '2026-02-01', 'Absent', 1),
(302, 29, '2026-02-01', 'Present', 1),
(303, 27, '2026-02-01', 'Present', 1),
(304, 30, '2026-02-01', 'Absent', 1),
(306, 26, '2026-02-02', 'WFH', 1),
(307, 28, '2026-02-02', 'Present', 1),
(308, 31, '2026-02-02', 'WFH', 1),
(309, 29, '2026-02-02', 'WFH', 1),
(310, 27, '2026-02-02', 'Present', 1),
(311, 30, '2026-02-02', 'Present', 1),
(313, 26, '2026-02-03', 'WFH', 1),
(314, 28, '2026-02-03', 'WFH', 1),
(315, 31, '2026-02-03', 'Absent', 1),
(316, 29, '2026-02-03', 'Absent', 1),
(317, 27, '2026-02-03', 'Present', 1),
(318, 30, '2026-02-03', 'WFH', 1),
(320, 26, '2026-02-04', 'WFH', 1),
(321, 28, '2026-02-04', 'Present', 1),
(322, 31, '2026-02-04', 'Present', 1),
(323, 29, '2026-02-04', 'Present', 1),
(324, 27, '2026-02-04', 'Present', 1),
(325, 30, '2026-02-04', 'Absent', 1),
(327, 26, '2026-02-05', 'Present', 1),
(328, 28, '2026-02-05', 'Absent', 1),
(329, 31, '2026-02-05', 'Absent', 1),
(330, 29, '2026-02-05', 'Present', 1),
(331, 27, '2026-02-05', 'Absent', 1),
(332, 30, '2026-02-05', 'Present', 1),
(334, 26, '2026-02-06', 'WFH', 1),
(335, 28, '2026-02-06', 'WFH', 1),
(336, 31, '2026-02-06', 'Absent', 1),
(337, 29, '2026-02-06', 'WFH', 1),
(338, 27, '2026-02-06', 'Present', 1),
(339, 30, '2026-02-06', 'Present', 1),
(341, 26, '2026-02-07', 'WFH', 1),
(342, 28, '2026-02-07', 'Absent', 1),
(343, 31, '2026-02-07', 'WFH', 1),
(344, 29, '2026-02-07', 'WFH', 1),
(345, 27, '2026-02-07', 'WFH', 1),
(346, 30, '2026-02-07', 'WFH', 1),
(348, 26, '2026-02-08', 'Absent', 1),
(349, 28, '2026-02-08', 'Absent', 1),
(350, 31, '2026-02-08', 'Present', 1),
(351, 29, '2026-02-08', 'Absent', 1),
(352, 27, '2026-02-08', 'Present', 1),
(353, 30, '2026-02-08', 'Present', 1),
(355, 26, '2026-02-09', 'Absent', 1),
(356, 28, '2026-02-09', 'Present', 1),
(357, 31, '2026-02-09', 'Present', 1),
(358, 29, '2026-02-09', 'WFH', 1),
(359, 27, '2026-02-09', 'WFH', 1),
(360, 30, '2026-02-09', 'WFH', 1);

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `Doc_id` int(11) NOT NULL,
  `Emp_id` int(11) DEFAULT NULL,
  `File_name` varchar(255) NOT NULL,
  `File_type` varchar(100) DEFAULT NULL,
  `File_path` varchar(255) NOT NULL,
  `Uploaded_by` int(11) DEFAULT NULL,
  `Uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `Emp_id` int(11) NOT NULL,
  `Emp_code` varchar(50) NOT NULL,
  `Emp_firstName` varchar(100) NOT NULL,
  `Emp_lastName` varchar(100) NOT NULL,
  `Emp_email` varchar(255) NOT NULL,
  `Emp_password` varchar(255) NOT NULL,
  `Emp_phone` varchar(50) DEFAULT NULL,
  `Emp_dob` date DEFAULT NULL,
  `Emp_gender` varchar(10) DEFAULT NULL,
  `Joining_date` date DEFAULT NULL,
  `ProjectCategory_id` int(11) DEFAULT NULL,
  `Salary` decimal(12,2) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `Profile_pic` varchar(255) DEFAULT NULL,
  `Status` varchar(20) DEFAULT 'Active',
  `Created_at` datetime DEFAULT current_timestamp(),
  `reset_code` int(6) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`Emp_id`, `Emp_code`, `Emp_firstName`, `Emp_lastName`, `Emp_email`, `Emp_password`, `Emp_phone`, `Emp_dob`, `Emp_gender`, `Joining_date`, `ProjectCategory_id`, `Salary`, `Address`, `Profile_pic`, `Status`, `Created_at`, `reset_code`, `reset_expiry`) VALUES
(26, 'ENG001', 'Shivam', 'Kansagara', 'kansagarashivam40@gmail.com', '$2y$10$xSeXt6eh8oytvijobX6HOuG0fKht0JxJ/pWJkunh0G1DGEUnEyEEi', '7383854005', '2007-09-25', 'Male', '2026-02-10', 1, 12000.00, 'Kuch ,Anjar , Gujrat', NULL, 'Active', '2026-02-10 12:04:26', NULL, NULL),
(27, 'SEO001', 'Mohit', 'Aghera', 'mohitaghera988@gmail.com', '$2y$10$TxJLBmLElOF8viXC2mjkx.D3QPV5YVJSsTB/DJ95zMkS1.0P3OxFS', '7572822152', '2007-05-10', 'Male', '2026-01-22', 7, 15000.00, 'Bhanvad , Jamnagar , Gujrat', NULL, 'Active', '2026-02-10 12:07:31', NULL, NULL),
(28, 'DES001', 'Nirav', 'Nimavat', 'niravnimavat01@gmail.com', '$2y$10$iD5XatfkvmFLNRf9Jtua4OU.qenNTuiAl/Sh7UVQPhl4wuhCqOcr6', '7777905335', '2006-08-04', 'Male', '2026-01-05', 2, 30000.00, 'Vadodara , Gujrat', NULL, 'Active', '2026-02-10 12:09:46', NULL, NULL),
(29, 'MAN001', 'Dharmik', 'Vaishnani', 'dharmikpatel20062008@gmail.com', '$2y$12$5.qZKn379.Xa1kP4vm0Mgu.E0PGwgvqhtxdX/Rv.kmp9Yyf/SVf9K', '8849484307', '2007-06-20', 'Male', '2026-01-01', 6, 50000.00, 'Kesiya , Jamnagar , Gujart', NULL, 'Active', '2026-02-10 12:12:03', NULL, NULL),
(30, 'SEO002', 'Heet', 'Vachhani', 'heetvachhani23@gmail.com', '$2y$10$gyoWiEHa9ULbbyJzlJpfSOcb1Dcfql8JyUZDwV2ev25rLifj56Q5C', '6352193191', '2006-05-05', 'Male', '2026-01-14', 7, 25000.00, 'Bhavnagar , Gujrat', NULL, 'Active', '2026-02-10 12:15:12', NULL, NULL),
(31, 'MAR001', 'Netra', 'Patel', 'netrapatel2440@gmail.com', '$2y$10$zMxBPUOWaANyChv3JvJvB.yKV2YVnzl3epQ2apzHxDCd.MKVkKyba', '9879128280', '2005-11-04', 'Female', '2026-01-21', 4, 45000.00, 'Morbi , Gujrat', NULL, 'Active', '2026-02-10 12:17:55', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hr_admins`
--

CREATE TABLE `hr_admins` (
  `Hr_id` int(11) NOT NULL,
  `Hr_code` varchar(150) NOT NULL,
  `Hr_firstName` varchar(100) DEFAULT NULL,
  `Hr_lastName` varchar(100) DEFAULT NULL,
  `Hr_email` varchar(255) NOT NULL,
  `Hr_password` varchar(255) NOT NULL,
  `Hr_phone` varchar(20) DEFAULT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hr_admins`
--

INSERT INTO `hr_admins` (`Hr_id`, `Hr_code`, `Hr_firstName`, `Hr_lastName`, `Hr_email`, `Hr_password`, `Hr_phone`, `Created_at`) VALUES
(1, 'HR001', 'Rahul', 'Kumar', 'admin@hrms.com', '5f4dcc3b5aa765d61d8327deb882cf99', '9876543210', '2025-12-10 11:45:51'),
(2, 'HR002', 'helix', '', 'helix7606@gmail.com', '$2y$12$.vsh/0e.ZrrU/gzYnkrJAuTvXDOiXhI5qY46DolxbkTHPDJxXdDB2', '8849484307', '2025-12-10 18:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `Leave_id` int(11) NOT NULL,
  `Emp_id` int(11) NOT NULL,
  `Leave_type` varchar(100) DEFAULT NULL,
  `Start_date` date DEFAULT NULL,
  `End_date` date DEFAULT NULL,
  `Days` int(11) DEFAULT NULL,
  `Status` varchar(20) DEFAULT 'Pending',
  `Comment` text DEFAULT NULL,
  `Attachment` varchar(255) DEFAULT NULL,
  `Requested_at` datetime DEFAULT current_timestamp(),
  `Action_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `Notification_id` int(11) NOT NULL,
  `Target_type` varchar(20) NOT NULL,
  `Target_id` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Message` text DEFAULT NULL,
  `Status` varchar(20) DEFAULT 'Unread',
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`Notification_id`, `Target_type`, `Target_id`, `Title`, `Message`, `Status`, `Created_at`) VALUES
(1, '1', 1, 'Task Assigned', 'New task assigned: Setup Database', 'Unread', '2025-12-10 11:45:51'),
(2, '1', 2, 'Leave Approved', 'Your sick leave has been approved', 'Read', '2025-12-10 11:45:51'),
(3, '1', 1, 'Attendance Reminder', 'Please mark your attendance', 'Unread', '2025-12-10 11:45:51'),
(4, '1', 3, 'Leave Status', 'Your annual leave has been approved', 'Read', '2025-12-10 11:45:51'),
(99, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 02, 2026 has been marked as Present.', 'Read', '2026-02-10 12:33:39'),
(100, 'employee', 31, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been marked as Present.', 'Unread', '2026-02-10 12:34:14'),
(101, 'employee', 30, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been marked as Present.', 'Unread', '2026-02-10 12:34:14'),
(102, 'employee', 29, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been marked as Present.', 'Read', '2026-02-10 12:34:14'),
(103, 'employee', 28, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been marked as Present.', 'Unread', '2026-02-10 12:34:14'),
(104, 'employee', 26, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been marked as Present.', 'Unread', '2026-02-10 12:34:14'),
(105, 'employee', 27, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been updated to Absent.', 'Unread', '2026-02-10 12:41:04'),
(106, 'employee', 27, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been updated to WFH.', 'Unread', '2026-02-10 12:41:16'),
(107, 'employee', 27, 'Attendance Updated', 'Your attendance for Feb 10, 2026 has been updated to Absent.', 'Unread', '2026-02-10 12:41:22'),
(108, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 02, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:04:12'),
(109, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 03, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:04:29'),
(110, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 04, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:04:41'),
(111, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 05, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:04:57'),
(112, 'employee', 28, 'Attendance Updated', 'Your attendance for Jan 05, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:04:57'),
(113, 'employee', 28, 'Attendance Updated', 'Your attendance for Jan 06, 2026 has been marked as WFH.', 'Unread', '2026-02-11 10:05:22'),
(114, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 06, 2026 has been marked as WFH.', 'Unread', '2026-02-11 10:06:03'),
(115, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 06, 2026 has been updated to Present.', 'Unread', '2026-02-11 10:06:13'),
(116, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 06, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:06:29'),
(117, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 07, 2026 has been marked as WFH.', 'Unread', '2026-02-11 10:06:51'),
(118, 'employee', 28, 'Attendance Updated', 'Your attendance for Jan 07, 2026 has been marked as Present.', 'Unread', '2026-02-11 10:07:03'),
(119, 'employee', 29, 'Attendance Updated', 'Your attendance for Jan 08, 2026 has been marked as WFH.', 'Unread', '2026-02-11 10:07:38'),
(120, 'employee', 28, 'Attendance Updated', 'Your attendance for Jan 08, 2026 has been marked as WFH.', 'Unread', '2026-02-11 10:07:38'),
(121, 'employee', 31, 'New Project Assigned', 'You have been assigned to project \"Online Food Ordering System\".', 'Unread', '2026-02-11 10:35:47'),
(122, 'employee', 29, 'New Project Assigned', 'You have been assigned to project \"Online Food Ordering System\".', 'Unread', '2026-02-11 10:35:47'),
(123, 'employee', 27, 'New Project Assigned', 'You have been assigned to project \"Online Food Ordering System\".', 'Unread', '2026-02-11 10:35:47'),
(124, 'employee', 26, 'New Project Assigned', 'You have been assigned to project \"Online Food Ordering System\".', 'Unread', '2026-02-11 10:35:47'),
(125, 'employee', 30, 'New Project Assigned', 'You have been assigned to project \"Hospital Management System\".', 'Unread', '2026-02-11 10:36:30'),
(126, 'employee', 28, 'New Project Assigned', 'You have been assigned to project \"Hospital Management System\".', 'Unread', '2026-02-11 10:36:30'),
(127, 'employee', 26, 'New Project Assigned', 'You have been assigned to project \"Hospital Management System\".', 'Unread', '2026-02-11 10:36:30'),
(128, 'employee', 31, 'New Task Assigned', 'A new task \"User Registration/Login\" has been assigned to you', 'Unread', '2026-02-11 10:41:05'),
(129, 'employee', 31, 'Task Updated', 'Task \"User Registration/Login\" has been updated. Current status: In Progress', 'Unread', '2026-02-11 10:43:15'),
(130, 'employee', 30, 'New Task Assigned', 'A new task \"Menu Management\" has been assigned to you', 'Unread', '2026-02-11 10:43:54'),
(131, 'employee', 28, 'New Task Assigned', 'A new task \"Cart System\" has been assigned to you', 'Unread', '2026-02-11 10:44:23'),
(132, 'employee', 29, 'New Task Assigned', 'A new task \"Order Placement\" has been assigned to you', 'Unread', '2026-02-11 10:45:00'),
(133, 'employee', 27, 'New Task Assigned', 'A new task \"Payment Module\" has been assigned to you', 'Unread', '2026-02-11 10:45:38'),
(134, 'employee', 26, 'New Task Assigned', 'A new task \"Admin Order Control\" has been assigned to you', 'Unread', '2026-02-11 10:46:26');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `Project_id` int(11) NOT NULL,
  `Project_name` varchar(200) NOT NULL,
  `ProjectCategory_id` int(11) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Start_date` date DEFAULT NULL,
  `End_date` date DEFAULT NULL,
  `Status` varchar(50) DEFAULT 'Active',
  `Is_extended` tinyint(4) DEFAULT 0,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`Project_id`, `Project_name`, `ProjectCategory_id`, `Description`, `Start_date`, `End_date`, `Status`, `Is_extended`, `Created_at`) VALUES
(1, 'Mobile App Development', 1, 'Building iOS and Android apps', '2023-06-01', '2024-06-01', 'Completed', 0, '2025-12-10 11:45:51'),
(2, 'Website Redesign', 2, 'Redesigning company website', '2023-07-15', '2024-01-31', 'Completed', 0, '2025-12-10 11:45:51'),
(3, 'Cloud Migration', 1, 'Migrating to cloud infrastructure', '2023-08-01', '2024-08-01', 'Completed', 0, '2025-12-10 11:45:51'),
(4, 'sem-6', 4, 'sem-6 project', '2025-12-09', '2025-12-30', 'Completed', 0, '2025-12-10 19:49:57'),
(5, 'laravel website', 1, 'one type of ecommerce but not selling from portal and just forword to my whatsapp app', '2025-12-16', '2026-02-20', 'Active', 0, '2025-12-16 12:35:00'),
(6, 'coffee shop', 2, 'make the coffee shop website \r\nin website login,view item,buy coffee,feedback,book table,....', '2025-12-26', '2026-01-01', 'Completed', 0, '2025-12-26 12:46:54'),
(7, 'Online Food Ordering System', NULL, 'This system allows customers to order food online from a restaurant. Users can browse menu items, add items to cart, place orders, and track delivery. Admin can manage food items, orders, and customer details.', '2026-02-11', '2026-04-11', 'Active', 0, '2026-02-11 10:35:47'),
(8, 'Hospital Management System', NULL, 'This project helps hospitals manage patients, doctors, appointments, billing, and medical reports digitally. It reduces paperwork and makes hospital operations faster and organized.', '2026-02-11', '2026-03-11', 'Active', 0, '2026-02-11 10:36:30');

-- --------------------------------------------------------

--
-- Table structure for table `project_assign`
--

CREATE TABLE `project_assign` (
  `Assign_id` int(11) NOT NULL,
  `Project_id` int(11) NOT NULL,
  `Emp_id` int(11) NOT NULL,
  `Assigned_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_assign`
--

INSERT INTO `project_assign` (`Assign_id`, `Project_id`, `Emp_id`, `Assigned_at`) VALUES
(17, 7, 31, '2026-02-11 10:35:47'),
(18, 7, 29, '2026-02-11 10:35:47'),
(19, 7, 27, '2026-02-11 10:35:47'),
(20, 7, 26, '2026-02-11 10:35:47'),
(21, 8, 30, '2026-02-11 10:36:30'),
(22, 8, 28, '2026-02-11 10:36:30'),
(23, 8, 26, '2026-02-11 10:36:30');

-- --------------------------------------------------------

--
-- Table structure for table `project_category`
--

CREATE TABLE `project_category` (
  `ProjectCategory_id` int(11) NOT NULL,
  `Category_name` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_category`
--

INSERT INTO `project_category` (`ProjectCategory_id`, `Category_name`, `Description`, `Created_at`) VALUES
(1, 'Engineering', 'Software Development Team', '2025-12-10 11:45:51'),
(2, 'Design', 'UI/UX Design Team', '2025-12-10 11:45:51'),
(4, 'Marketing', 'Marketing and Sales', '2025-12-10 11:45:51'),
(6, 'Management', 'Management of project team', '2025-12-10 19:56:07'),
(7, 'SEO Team', 'The SEO team is responsible for audits, strategy, optimization, and analysis', '2025-12-16 12:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `Task_id` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Assigned_by` int(11) DEFAULT NULL,
  `Assigned_to` int(11) DEFAULT NULL,
  `Project_id` int(11) DEFAULT NULL,
  `Priority` varchar(50) DEFAULT NULL,
  `Status` varchar(50) DEFAULT 'Pending',
  `Due_date` date DEFAULT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`Task_id`, `Title`, `Description`, `Assigned_by`, `Assigned_to`, `Project_id`, `Priority`, `Status`, `Due_date`, `Created_at`) VALUES
(17, 'User Registration/Login', 'Users create account and login securely', 2, 31, 7, 'Medium', 'In Progress', '2026-02-18', '2026-02-11 10:41:05'),
(18, 'Menu Management', 'Display food items with images, prices, categories', 2, 30, 7, 'Low', 'Pending', '2026-02-26', '2026-02-11 10:43:54'),
(19, 'Cart System', 'Add/remove food items and update quantity.', 2, 28, 7, 'High', 'Pending', '2026-02-24', '2026-02-11 10:44:23'),
(20, 'Order Placement', 'Confirm order with address and contact details', 2, 29, 7, 'Low', 'Pending', '2026-02-16', '2026-02-11 10:45:00'),
(21, 'Payment Module', 'COD or online payment option.', 2, 27, 7, 'High', 'Pending', '2026-02-28', '2026-02-11 10:45:38'),
(22, 'Admin Order Control', 'Admin accepts/rejects orders and updates status.', 2, 26, 7, 'Medium', 'Pending', '2026-03-03', '2026-02-11 10:46:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`Attendance_id`),
  ADD KEY `fk_attendance_employee` (`Emp_id`),
  ADD KEY `fk_attendance_marked_by` (`Marked_by`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`Doc_id`),
  ADD KEY `fk_documents_employee` (`Emp_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`Emp_id`),
  ADD UNIQUE KEY `Emp_code` (`Emp_code`),
  ADD UNIQUE KEY `Emp_email` (`Emp_email`),
  ADD KEY `fk_employees_project_category` (`ProjectCategory_id`);

--
-- Indexes for table `hr_admins`
--
ALTER TABLE `hr_admins`
  ADD PRIMARY KEY (`Hr_id`),
  ADD UNIQUE KEY `Hr_email` (`Hr_email`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`Leave_id`),
  ADD KEY `fk_leaves_employee` (`Emp_id`),
  ADD KEY `fk_leaves_action_by` (`Action_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`Notification_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`Project_id`),
  ADD KEY `fk_projects_project_category` (`ProjectCategory_id`);

--
-- Indexes for table `project_assign`
--
ALTER TABLE `project_assign`
  ADD PRIMARY KEY (`Assign_id`),
  ADD KEY `fk_assign_project` (`Project_id`),
  ADD KEY `fk_assign_employee` (`Emp_id`);

--
-- Indexes for table `project_category`
--
ALTER TABLE `project_category`
  ADD PRIMARY KEY (`ProjectCategory_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`Task_id`),
  ADD KEY `fk_tasks_assigned_by` (`Assigned_by`),
  ADD KEY `fk_tasks_assigned_to` (`Assigned_to`),
  ADD KEY `fk_tasks_project` (`Project_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `Attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=361;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `Doc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `Emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `hr_admins`
--
ALTER TABLE `hr_admins`
  MODIFY `Hr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `Leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `Notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `Project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `project_assign`
--
ALTER TABLE `project_assign`
  MODIFY `Assign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `project_category`
--
ALTER TABLE `project_category`
  MODIFY `ProjectCategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `Task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_employee` FOREIGN KEY (`Emp_id`) REFERENCES `employees` (`Emp_id`),
  ADD CONSTRAINT `fk_attendance_marked_by` FOREIGN KEY (`Marked_by`) REFERENCES `hr_admins` (`Hr_id`);

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `fk_documents_employee` FOREIGN KEY (`Emp_id`) REFERENCES `employees` (`Emp_id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_employees_project_category` FOREIGN KEY (`ProjectCategory_id`) REFERENCES `project_category` (`ProjectCategory_id`);

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `fk_leaves_action_by` FOREIGN KEY (`Action_by`) REFERENCES `hr_admins` (`Hr_id`),
  ADD CONSTRAINT `fk_leaves_employee` FOREIGN KEY (`Emp_id`) REFERENCES `employees` (`Emp_id`);

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_projects_project_category` FOREIGN KEY (`ProjectCategory_id`) REFERENCES `project_category` (`ProjectCategory_id`);

--
-- Constraints for table `project_assign`
--
ALTER TABLE `project_assign`
  ADD CONSTRAINT `fk_assign_employee` FOREIGN KEY (`Emp_id`) REFERENCES `employees` (`Emp_id`),
  ADD CONSTRAINT `fk_assign_project` FOREIGN KEY (`Project_id`) REFERENCES `projects` (`Project_id`);

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_tasks_assigned_by` FOREIGN KEY (`Assigned_by`) REFERENCES `hr_admins` (`Hr_id`),
  ADD CONSTRAINT `fk_tasks_assigned_to` FOREIGN KEY (`Assigned_to`) REFERENCES `employees` (`Emp_id`),
  ADD CONSTRAINT `fk_tasks_project` FOREIGN KEY (`Project_id`) REFERENCES `projects` (`Project_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
