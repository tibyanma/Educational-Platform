-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 10:18 PM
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
-- Database: `school_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `course_code` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `school_id`, `course_name`, `description`, `course_code`) VALUES
(25, 1, 'Principles of Marketing', 'Learn the basics of marketing strategies and consumer behavior.', NULL),
(26, 1, 'Financial Accounting', 'Covers financial statement preparation and analysis.', NULL),
(27, 2, 'Human Anatomy', 'Detailed study of human body structure and organs.', NULL),
(28, 2, 'Clinical Skills', 'Hands-on clinical training for medical students.', NULL),
(29, 3, 'Introduction to Psychology', 'Fundamentals of psychology and mental processes.', NULL),
(30, 3, 'Cognitive Psychology', 'Study of mental processes like memory and perception.', NULL),
(31, 4, 'Academic English', 'Improve academic reading, writing, and communication skills.', NULL),
(32, 4, 'Arabic for Non-Native Speakers', 'Learn Arabic language basics for everyday use.', NULL),
(33, 1, 'Organizational Behavior', 'Study of human behavior in business organizations.', NULL),
(34, 1, 'Business Ethics', 'Understanding ethical issues in the corporate world.', NULL),
(35, 1, 'Entrepreneurship', 'Learn how to start and manage a business.', NULL),
(36, 2, 'Pathophysiology', 'Study of how diseases affect the human body.', NULL),
(37, 2, 'Pharmacology', 'Introduction to the study of drugs and their effects.', NULL),
(38, 2, 'Medical Microbiology', 'Understanding microorganisms and their impact on health.', NULL),
(39, 3, 'Developmental Psychology', 'Study of human growth and development.', NULL),
(40, 3, 'Abnormal Psychology', 'Understanding mental disorders and their treatments.', NULL),
(41, 3, 'Social Psychology', 'Exploring how society influences human behavior.', NULL),
(42, 4, 'English Literature', 'Study of literary works from different periods.', NULL),
(43, 4, 'French for Beginners', 'Basic communication in French.', NULL),
(44, 4, 'Public Speaking', 'Developing confidence in speaking to an audience.', NULL),
(45, 2, 'Human Anatomy Basics', 'Understand the structure and functions of the human body.', NULL),
(46, 2, 'Pharmacology Essentials', 'Learn about drug interactions, uses, and effects.', NULL),
(47, 2, 'First Aid and Emergency Care', 'Master the basics of providing immediate medical assistance.', NULL),
(48, 1, 'Introduction to Computer Science', 'Learn the basics of computing, programming, and algorithms.', NULL),
(49, 1, 'Advanced Web Development', 'Explore advanced techniques for building dynamic websites and applications.', NULL),
(50, 1, 'Business Management 101', 'Understand the fundamentals of managing a business and its operations.', NULL),
(51, 1, 'Marketing Strategies', 'Learn effective marketing techniques and strategies for businesses.', NULL),
(52, 3, 'Introduction to Cognitive Psychology', 'Dive into how we think, learn, and remember.', NULL),
(53, 3, 'Developmental Psychology', 'Study psychological growth across the lifespan.', NULL),
(54, 3, 'Stress and Anxiety Management', 'Discover techniques for managing stress effectively.', NULL),
(55, 4, 'Interduction to French', 'Enhance your French vocabulary and grammar skills.', NULL),
(56, 4, 'Business English Communication', 'Learn professional English for workplace communication.', NULL),
(57, 4, 'Chinese Calligraphy and Culture', 'Explore Chinese language through art and tradition.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_url`, `description`, `created_at`) VALUES
(1, 'images/ahfad.jfif', NULL, '2025-03-24 08:56:06'),
(2, 'images/OIP (7).jfif', 'uni logo', '2025-03-24 08:56:06'),
(3, 'images/OIP (8).jfif', NULL, '2025-03-24 08:56:06'),
(4, 'images/OIP (9).jfif', 'Awatif hall', '2025-03-24 08:56:06'),
(5, 'images/R (4).jfif', NULL, '2025-03-24 08:56:06'),
(6, 'images/0123.jpeg', NULL, '2025-03-24 18:51:39'),
(7, 'images/123.jpeg', NULL, '2025-03-24 18:51:39'),
(8, 'images/321.jpeg', NULL, '2025-03-24 18:51:39'),
(9, 'images/1234.jpeg', NULL, '2025-03-24 18:51:39'),
(10, 'images/4321.jpeg', 'Business Image', '2025-03-24 18:51:39'),
(11, 'images/12345.jpeg', NULL, '2025-03-24 18:51:39'),
(12, 'images/54321.jpeg', NULL, '2025-03-24 18:51:39'),
(13, 'images/mede.jpeg', 'Medicine Image', '2025-03-24 19:13:03'),
(14, 'images/phsy.jpeg', 'Psychology Image', '2025-03-24 19:13:03'),
(15, 'lang.jpag', 'language image', '2025-03-25 08:59:26'),
(16, 'lang.jpeg', 'language image', '2025-03-25 09:01:04');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `student_id`, `course_id`, `registration_date`) VALUES
(4, 8, 25, '2025-04-10 19:46:49'),
(5, 8, 48, '2025-04-10 19:47:02'),
(6, 10, 28, '2025-04-10 20:15:55'),
(7, 10, 38, '2025-04-10 20:16:04'),
(8, 11, 31, '2025-04-10 20:17:20'),
(9, 11, 42, '2025-04-10 20:17:25');

-- --------------------------------------------------------

--
-- Table structure for table `school_info`
--

CREATE TABLE `school_info` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_info`
--

INSERT INTO `school_info` (`id`, `title`, `content`) VALUES
(1, 'Business School', ' Formerly known as the School of Organizational Management, this school provides programs in business and management, focusing on equipping women with leadership and entrepreneurial skills. It offers bachelor’s and master’s degrees in business-related fields like Finance, HR, Supply Chain, Marketing, MIS.'),
(2, 'School of Medicine', 'The School of Medicine offers a six-year Medical Bachelor program, preparing students for careers in the medical field it also offers top-tier medical programs and clinical training.'),
(3, 'School of Psychology', '3. School of Psychology and Pre-School Education:\r\nThis school focuses on psychology and early childhood education, offering programs that prepare students for careers in counseling, psychology, and education, it also dedicated to understanding human behavior and mental health studies.'),
(4, 'Language Center', 'The School of Languages does not offer undergraduate programs, it provides language courses that support other academic disciplines and enhance students’ proficiency in various languages.');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` time DEFAULT NULL,
  `role` enum('student','admin') NOT NULL DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `password`, `created_at`, `role`) VALUES
(8, 'Tibyan Magzoob', 'tibyanma2001@gmail.com', '$2y$10$gzqhCW93IemPdALxz5zmUedUhXhsPPjEJwA4Fzq2tjrUkrGhSQAW6', NULL, 'student'),
(9, 'Alsadig', 'alsadig123@gmail.com', '$2y$10$maMyHDnK2JFmx56JSv/qo.n5xu4sylRc3quHWQAZ8a9wVd.i4r/Bi', NULL, 'admin'),
(10, 'Rana Esam', 'ranaimmawi@gmail.com', '$2y$10$uMP1p6cKWXKZfyToyH7FOem8mgS618Wcx3MpuHMBJzDwjG6XVJS3G', NULL, 'student'),
(11, 'Sara Tariq', 'saratariq@gmail.com', '$2y$10$NvGtXZGFnGzQ1D.bG.VSfuGsvAVpIkK8Q4Quzi7vc9ETNntwCWnuO', NULL, 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `school_info`
--
ALTER TABLE `school_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `school_info`
--
ALTER TABLE `school_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
