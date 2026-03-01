-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 01, 2026 at 06:19 AM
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
-- Database: `NEUB_Result`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'saklan', '$2y$10$wYpK7kKJzF7H7uX0YxJ9QeG5ZqJmW7u4wT1oQKc9qDkzY8m1rL9Y2', '2026-03-01 04:51:25');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `title` varchar(200) NOT NULL,
  `credit` decimal(3,1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `program_id`, `course_code`, `title`, `credit`, `created_at`) VALUES
(1, 1, 'CSE-101', 'Introduction to Programming', 3.0, '2026-02-25 18:58:15'),
(2, 1, 'CSE-102', 'Data Structures', 3.0, '2026-02-25 18:58:15'),
(3, 1, 'CSE-103', 'Discrete Mathematics', 3.0, '2026-02-25 18:58:15'),
(4, 3, 'LAW-101', 'Constitutional Law', 3.0, '2026-02-25 18:58:15'),
(5, 3, 'LAW-102', 'Criminal Law', 3.0, '2026-02-25 18:58:15'),
(6, 5, 'BBA-101', 'Principles of Management', 3.0, '2026-02-25 18:58:15'),
(7, 5, 'BBA-102', 'Financial Accounting', 3.0, '2026-02-25 18:58:15'),
(8, 7, 'ENG-101', 'English Literature I', 3.0, '2026-02-25 18:58:15'),
(9, 7, 'ENG-102', 'Academic Writing', 3.0, '2026-02-25 18:58:15'),
(10, 7, 'ENG-103', 'Poetry and Drama', 3.0, '2026-02-25 18:58:15');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES
(1, 'CSE', '2026-02-25 18:56:02'),
(2, 'LAW', '2026-02-25 18:56:02'),
(3, 'BBA', '2026-02-25 18:56:02'),
(4, 'English', '2026-02-25 18:56:02');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `term` enum('Spring','Summer','Fall') NOT NULL,
  `published` tinyint(1) DEFAULT 0,
  `is_locked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `program_id`, `year`, `term`, `published`, `is_locked`, `created_at`) VALUES
(1, 1, 2025, 'Spring', 1, 0, '2026-02-25 18:57:48'),
(2, 3, 2025, 'Spring', 1, 0, '2026-02-25 18:57:48'),
(3, 5, 2025, 'Spring', 1, 0, '2026-02-25 18:57:48'),
(4, 7, 2025, 'Spring', 1, 0, '2026-02-25 18:57:48'),
(5, 1, 2024, 'Fall', 1, 0, '2026-02-25 18:57:48'),
(6, 3, 2024, 'Fall', 1, 0, '2026-02-25 18:57:48'),
(7, 5, 2024, 'Fall', 1, 0, '2026-02-25 18:57:48'),
(8, 7, 2024, 'Fall', 1, 0, '2026-02-25 18:57:48'),
(9, 1, 2023, 'Spring', 1, 0, '2026-02-25 18:57:48'),
(10, 5, 2023, 'Spring', 1, 0, '2026-02-25 18:57:48');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `degree_type` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `department_id`, `name`, `degree_type`, `created_at`) VALUES
(1, 1, 'B.Sc in CSE', 'BSc', '2026-02-25 18:56:41'),
(2, 1, 'M.Sc in CSE', 'MSc', '2026-02-25 18:56:41'),
(3, 2, 'LLB', 'Bachelor', '2026-02-25 18:56:41'),
(4, 2, 'LLM', 'Masters', '2026-02-25 18:56:41'),
(5, 3, 'BBA', 'Bachelor', '2026-02-25 18:56:41'),
(6, 3, 'MBA', 'Masters', '2026-02-25 18:56:41'),
(7, 4, 'BA in English', 'Bachelor', '2026-02-25 18:56:41'),
(8, 4, 'MA in English', 'Masters', '2026-02-25 18:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` bigint(20) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `attempt_no` tinyint(4) DEFAULT 1,
  `ecr` decimal(3,1) NOT NULL,
  `letter_grade` varchar(5) NOT NULL,
  `grade_point` decimal(3,2) NOT NULL,
  `remarks` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `exam_id`, `course_id`, `attempt_no`, `ecr`, `letter_grade`, `grade_point`, `remarks`, `created_at`) VALUES
(1, '05624205055', 1, 1, 1, 3.0, 'A', 4.00, NULL, '2026-02-25 18:58:43'),
(2, '05624205055', 1, 2, 1, 3.0, 'A-', 3.75, NULL, '2026-02-25 18:58:43'),
(3, '05624205055', 1, 3, 1, 3.0, 'B+', 3.50, NULL, '2026-02-25 18:58:43'),
(4, '05624205056', 1, 1, 1, 3.0, 'B', 3.00, NULL, '2026-02-25 18:58:43'),
(5, '05624205056', 1, 2, 1, 3.0, 'B-', 2.75, NULL, '2026-02-25 18:58:43'),
(6, '05624205056', 1, 3, 1, 3.0, 'C+', 2.50, NULL, '2026-02-25 18:58:43');

-- --------------------------------------------------------

--
-- Table structure for table `result_access_logs`
--

CREATE TABLE `result_access_logs` (
  `id` bigint(20) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `accessed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `result_access_logs`
--

INSERT INTO `result_access_logs` (`id`, `student_id`, `exam_id`, `ip_address`, `user_agent`, `accessed_at`) VALUES
(1, '05624205055', 1, '192.168.1.10', 'Mozilla/5.0', '2026-02-25 19:00:51'),
(2, '05624205056', 1, '192.168.1.11', 'Mozilla/5.0', '2026-02-25 19:00:51'),
(3, '05624205055', 1, '192.168.1.12', 'Mozilla/5.0', '2026-02-25 19:00:51'),
(4, '05624205056', 1, '192.168.1.13', 'Mozilla/5.0', '2026-02-25 19:00:51'),
(5, '05624205055', 1, '192.168.1.14', 'Mozilla/5.0', '2026-02-25 19:00:51');

-- --------------------------------------------------------

--
-- Table structure for table `result_import_logs`
--

CREATE TABLE `result_import_logs` (
  `id` bigint(20) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `total_rows` int(11) NOT NULL,
  `imported_by` varchar(100) DEFAULT NULL,
  `imported_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `result_import_logs`
--

INSERT INTO `result_import_logs` (`id`, `exam_id`, `total_rows`, `imported_by`, `imported_at`) VALUES
(1, 1, 6, 'admin', '2026-02-25 19:00:11'),
(2, 2, 0, 'admin', '2026-02-25 19:00:11'),
(3, 3, 0, 'admin', '2026-02-25 19:00:11');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(20) NOT NULL,
  `program_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `admission_year` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `program_id`, `name`, `admission_year`, `is_active`, `created_at`) VALUES
('05624205055', 1, 'Student One', 2024, 1, '2026-02-25 18:57:12'),
('05624205056', 1, 'Student Two', 2024, 1, '2026-02-25 18:57:12'),
('05624205057', 3, 'Student Three', 2023, 1, '2026-02-25 18:57:12'),
('05624205058', 5, 'Student Four', 2023, 1, '2026-02-25 18:57:12'),
('05624205059', 7, 'Student Five', 2022, 1, '2026-02-25 18:57:12'),
('05624205060', 2, 'Student Six', 2024, 1, '2026-02-25 18:57:12'),
('05624205061', 4, 'Student Seven', 2023, 1, '2026-02-25 18:57:12'),
('05624205062', 6, 'Student Eight', 2022, 1, '2026-02-25 18:57:12'),
('05624205063', 8, 'Student Nine', 2024, 1, '2026-02-25 18:57:12'),
('05624205064', 1, 'Student Ten', 2023, 1, '2026-02-25 18:57:12');

-- --------------------------------------------------------

--
-- Table structure for table `student_cgpa`
--

CREATE TABLE `student_cgpa` (
  `student_id` varchar(20) NOT NULL,
  `total_credits` decimal(8,2) NOT NULL,
  `total_points` decimal(10,3) NOT NULL,
  `cgpa` decimal(3,2) NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_cgpa`
--

INSERT INTO `student_cgpa` (`student_id`, `total_credits`, `total_points`, `cgpa`, `last_updated`) VALUES
('05624205055', 9.00, 33.750, 3.75, '2026-02-25 18:59:40'),
('05624205056', 9.00, 24.750, 2.75, '2026-02-25 18:59:40');

-- --------------------------------------------------------

--
-- Table structure for table `student_semesters`
--

CREATE TABLE `student_semesters` (
  `student_id` varchar(20) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `semester_gpa` decimal(3,2) NOT NULL,
  `status` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_semesters`
--

INSERT INTO `student_semesters` (`student_id`, `exam_id`, `semester_gpa`, `status`, `created_at`) VALUES
('05624205055', 1, 3.75, 'Promoted', '2026-02-25 18:59:11'),
('05624205056', 1, 2.75, 'Promoted', '2026-02-25 18:59:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_id` (`program_id`,`course_code`),
  ADD KEY `idx_course_program` (`program_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_id` (`program_id`,`year`,`term`),
  ADD KEY `idx_exam_lookup` (`program_id`,`year`,`term`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `department_id` (`department_id`,`name`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`exam_id`,`course_id`,`attempt_no`),
  ADD KEY `fk_result_exam` (`exam_id`),
  ADD KEY `idx_result_lookup` (`student_id`,`exam_id`),
  ADD KEY `idx_result_course` (`course_id`);

--
-- Indexes for table `result_access_logs`
--
ALTER TABLE `result_access_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_access_exam` (`exam_id`),
  ADD KEY `idx_access_student_exam` (`student_id`,`exam_id`),
  ADD KEY `idx_access_time` (`accessed_at`);

--
-- Indexes for table `result_import_logs`
--
ALTER TABLE `result_import_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_import_exam` (`exam_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `idx_student_program` (`program_id`);

--
-- Indexes for table `student_cgpa`
--
ALTER TABLE `student_cgpa`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `idx_cgpa_value` (`cgpa`);

--
-- Indexes for table `student_semesters`
--
ALTER TABLE `student_semesters`
  ADD PRIMARY KEY (`student_id`,`exam_id`),
  ADD KEY `idx_ss_exam` (`exam_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `result_access_logs`
--
ALTER TABLE `result_access_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `result_import_logs`
--
ALTER TABLE `result_import_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;