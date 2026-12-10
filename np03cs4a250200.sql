-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 01:16 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250200`
--

-- --------------------------------------------------------

--
-- Table structure for table `Category`
--

CREATE TABLE `Category` (
  `Category_ID` int(11) NOT NULL,
  `Category_Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Category`
--

INSERT INTO `Category` (`Category_ID`, `Category_Name`) VALUES
(4, 'Database'),
(2, 'Programming'),
(3, 'Python'),
(1, 'Web development');

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `Course_ID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `AltText` varchar(255) DEFAULT NULL,
  `Level` varchar(50) DEFAULT NULL,
  `DurationWeeks` int(11) DEFAULT NULL,
  `Featured` tinyint(1) DEFAULT 0,
  `Category_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`Course_ID`, `Title`, `Description`, `ImagePath`, `AltText`, `Level`, `DurationWeeks`, `Featured`, `Category_ID`) VALUES
(1, 'HTML & CSS Basics', 'Learn how webpages are structured with HTML and styled with CSS. Start by building your own simple website.', 'images/htmlcode.jpg', 'HTML and CSS code', 'Beginner', 6, 1, 1),
(2, 'Java Basics', 'Understand variables, conditions, loops and methods.', 'images/java.jpg', 'Java programming', 'Beginner', 5, 0, 2),
(3, 'Python', 'Explore Python basics and learn how to work with data.', 'images/python.jpg', 'Python programming', 'Intermediate', 9, 0, 3),
(4, 'MySQL', 'Understand how databases work.', 'images/mysql.jpg', 'MySQL database', 'Beginner', 4, 0, 4),
(5, 'C++', 'Learn how to create computer programs.', 'images/c++.jpg', 'C++ programming', 'Intermediate', 12, 0, 2);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseName` varchar(150)
,`Category_Name` varchar(100)
,`Resource_Title` varchar(150)
,`Resource_Type` varchar(50)
,`Resource_URL` varchar(500)
);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `Resource_ID` int(11) NOT NULL,
  `Course_ID` int(11) NOT NULL,
  `Resource_Title` varchar(150) NOT NULL,
  `Resource_Type` varchar(50) DEFAULT NULL,
  `Resource_URL` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`Resource_ID`, `Course_ID`, `Resource_Title`, `Resource_Type`, `Resource_URL`) VALUES
(1, 1, 'W3Schools HTML Tutorial', 'Website', 'https://www.w3schools.com/html/'),
(2, 1, 'W3Schools CSS Tutorial', 'Website', 'https://www.w3schools.com/css/'),
(3, 2, 'W3Schools Java Tutorial', 'Website', 'https://www.w3schools.com/java/'),
(4, 3, 'W3Schools Python Tutorial', 'Website', 'https://www.w3schools.com/python/'),
(5, 4, 'W3Schools MySQL Tutorial', 'Website', 'https://www.w3schools.com/mysql/');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Category`
--
ALTER TABLE `Category`
  ADD PRIMARY KEY (`Category_ID`),
  ADD UNIQUE KEY `Category_Name` (`Category_Name`);

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`Course_ID`),
  ADD KEY `fK_course_category` (`Category_ID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`Resource_ID`),
  ADD KEY `fk_resource_course` (`Course_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Category`
--
ALTER TABLE `Category`
  MODIFY `Category_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `Course_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `Resource_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250200`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `Course`.`Title` AS `CourseName`, `Category`.`Category_Name` AS `Category_Name`, `Resource`.`Resource_Title` AS `Resource_Title`, `Resource`.`Resource_Type` AS `Resource_Type`, `Resource`.`Resource_URL` AS `Resource_URL` FROM ((`Course` join `Category` on(`Course`.`Category_ID` = `Category`.`Category_ID`)) join `Resource` on(`Course`.`Course_ID` = `Resource`.`Course_ID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `fK_course_category` FOREIGN KEY (`Category_ID`) REFERENCES `Category` (`Category_ID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`Course_ID`) REFERENCES `Course` (`Course_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
