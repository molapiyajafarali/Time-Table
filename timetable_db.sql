-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 06, 2025 at 07:44 PM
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
-- Database: `timetable_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `creationDate`) VALUES
(1, 'Class 10', '2025-03-13 05:29:45'),
(2, 'Class  9', '2025-03-13 05:29:45'),
(3, 'Class 11', '2025-03-13 05:29:45'),
(5, 'Class 12', '2025-03-13 11:23:24'),
(6, 'Class 8', '2025-03-16 17:41:30');

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` int(11) NOT NULL,
  `room_no` varchar(50) NOT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `name`, `creationDate`) VALUES
(8, 'Semester 1', '2025-08-23 05:55:31'),
(9, 'Semester 3', '2025-08-23 05:55:31'),
(10, 'Semester 5', '2025-08-23 05:55:31');

-- --------------------------------------------------------

--
-- Table structure for table `semester_subject`
--

CREATE TABLE `semester_subject` (
  `id` int(11) NOT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `allocationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semester_subject`
--

INSERT INTO `semester_subject` (`id`, `semester_id`, `subject_id`, `allocationDate`) VALUES
(20, 8, 9, '2025-08-23 05:56:20'),
(21, 8, 10, '2025-09-04 05:32:25'),
(22, 8, 11, '2025-09-04 05:32:35'),
(23, 8, 12, '2025-09-04 05:32:44'),
(24, 8, 13, '2025-09-04 05:32:55'),
(25, 8, 14, '2025-09-04 05:33:07'),
(26, 8, 15, '2025-09-04 05:33:20');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `creationDate`) VALUES
(9, 'JAVA Programing', '2025-08-23 05:50:46'),
(10, '.NET', '2025-08-23 05:55:31'),
(11, 'java practical', '2025-08-23 05:55:31'),
(12, 'Software Engineering', '2025-08-23 05:55:31'),
(13, 'Computer Networks', '2025-08-23 05:55:31'),
(14, 'Operating Systems', '2025-08-23 05:55:31'),
(15, 'Web Development', '2025-08-23 05:55:31');

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `AdminName` varchar(200) DEFAULT NULL,
  `UserName` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `AdminRegdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'SuperAdmin', 'admin', 5689784592, 'admin@gmail.com', '0192023a7bbd73250516f069df18b500', '2025-02-01 06:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `creationDate`) VALUES
(7, 'Siraj Sir', '2025-09-04 05:33:48'),
(8, 'Irfan Sir', '2025-09-04 05:34:02'),
(9, 'Ajmat', '2025-09-04 05:34:15'),
(10, 'Arefa', '2025-09-04 05:34:30');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subject`
--

CREATE TABLE `teacher_subject` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_subject`
--

INSERT INTO `teacher_subject` (`id`, `teacher_id`, `subject_id`) VALUES
(12, 7, 9),
(13, 8, 10),
(14, 9, 12),
(15, 10, 14);

-- --------------------------------------------------------

--
-- Table structure for table `timeslots`
--

CREATE TABLE `timeslots` (
  `id` int(11) NOT NULL,
  `day` varchar(50) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `days_per_week` varchar(255) DEFAULT 'Monday' COMMENT 'Comma-separated list of days when this time slot is active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timeslots`
--

INSERT INTO `timeslots` (`id`, `day`, `start_time`, `end_time`, `days_per_week`) VALUES
(343, 'Monday', '09:30:00', '10:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(344, 'Monday', '10:30:00', '11:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(345, 'Monday', '11:30:00', '12:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(346, 'Monday', '13:15:00', '14:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(347, 'Monday', '14:15:00', '15:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(348, 'Tuesday', '09:30:00', '10:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(349, 'Tuesday', '10:30:00', '11:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(350, 'Tuesday', '11:30:00', '12:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(351, 'Tuesday', '13:15:00', '14:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(352, 'Tuesday', '14:15:00', '15:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(353, 'Wednesday', '09:30:00', '10:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(354, 'Wednesday', '10:30:00', '11:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(355, 'Wednesday', '11:30:00', '12:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(356, 'Wednesday', '13:15:00', '14:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(357, 'Wednesday', '14:15:00', '15:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(358, 'Thursday', '09:30:00', '10:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(359, 'Thursday', '10:30:00', '11:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(360, 'Thursday', '11:30:00', '12:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(361, 'Thursday', '13:15:00', '14:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(362, 'Thursday', '14:15:00', '15:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(368, 'Saturday', '09:30:00', '10:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(369, 'Saturday', '10:30:00', '11:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(370, 'Saturday', '11:30:00', '12:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(371, 'Saturday', '13:15:00', '14:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(372, 'Saturday', '14:15:00', '15:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(379, 'Friday', '09:30:00', '10:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(380, 'Friday', '10:30:00', '11:30:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday'),
(381, 'Friday', '14:15:00', '15:15:00', 'Monday, Tuesday, Wednesday, Thursday, Friday, Saturday');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `id` int(11) NOT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `classroom_id` int(11) DEFAULT NULL,
  `timeslot_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`id`, `semester_id`, `subject_id`, `teacher_id`, `classroom_id`, `timeslot_id`) VALUES
(484, 8, 14, 10, NULL, 343),
(485, 8, 12, 9, NULL, 344),
(486, 8, 14, 10, NULL, 345),
(487, 8, 9, 7, NULL, 346),
(488, 8, 12, 9, NULL, 347),
(489, 8, 14, 10, NULL, 348),
(490, 8, 12, 9, NULL, 349),
(491, 8, 10, 8, NULL, 350),
(492, 8, 9, 7, NULL, 351),
(493, 8, 9, 7, NULL, 352),
(494, 8, 9, 7, NULL, 353),
(495, 8, 9, 7, NULL, 354),
(496, 8, 12, 9, NULL, 355),
(497, 8, 10, 8, NULL, 356),
(498, 8, 10, 8, NULL, 357),
(499, 8, 12, 9, NULL, 358),
(500, 8, 10, 8, NULL, 359),
(501, 8, 10, 8, NULL, 360),
(502, 8, 12, 9, NULL, 361),
(503, 8, 9, 7, NULL, 362),
(504, 8, 14, 10, NULL, 363),
(505, 8, 12, 9, NULL, 364),
(506, 8, 9, 7, NULL, 365),
(507, 8, 9, 7, NULL, 366),
(508, 8, 12, 9, NULL, 367),
(509, 8, 14, 10, NULL, 368),
(510, 8, 9, 7, NULL, 369),
(511, 8, 12, 9, NULL, 370),
(512, 8, 12, 9, NULL, 371),
(513, 8, 9, 7, NULL, 372);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `semester_subject`
--
ALTER TABLE `semester_subject`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`semester_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_subject`
--
ALTER TABLE `teacher_subject`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `timeslots`
--
ALTER TABLE `timeslots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`semester_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `classroom_id` (`classroom_id`),
  ADD KEY `timeslot_id` (`timeslot_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `semester_subject`
--
ALTER TABLE `semester_subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `teacher_subject`
--
ALTER TABLE `teacher_subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `timeslots`
--
ALTER TABLE `timeslots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=382;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=514;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `semester_subject`
--
ALTER TABLE `semester_subject`
  ADD CONSTRAINT `semester_subject_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`),
  ADD CONSTRAINT `semester_subject_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
