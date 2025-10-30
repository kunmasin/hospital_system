-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 09:18 AM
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
-- Database: `hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(60) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `reason` text DEFAULT NULL,
  `statuses` enum('scheduled','completed','cancelled') DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `appointment_id` int(11) NOT NULL,
  `title` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `doctor_id`, `appointment_date`, `reason`, `statuses`, `created_at`, `appointment_id`, `title`) VALUES
(15, 'Ibrahim', 23, '2025-10-30 15:49:00', 'ddd', 'scheduled', '2025-10-29 11:50:03', 0, 'Ulcer Treatment'),
(22, 'Hayatudeen Kola', 23, '2025-10-18 14:33:00', 'ddsds', 'scheduled', '2025-10-29 13:35:52', 0, 'Body CheckUp'),
(23, 'Ibrahim', 23, '2025-10-21 18:36:00', ' weerrwrr', 'scheduled', '2025-10-29 13:36:20', 0, 'Ear Test');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `specialization` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `info`
--

CREATE TABLE `info` (
  `id` int(11) NOT NULL,
  `target_audience` enum('everyone','doctors','patients','nurses') NOT NULL DEFAULT 'everyone',
  `info_details` varchar(255) NOT NULL,
  `info_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info`
--

INSERT INTO `info` (`id`, `target_audience`, `info_details`, `info_date`) VALUES
(3, 'everyone', 'Hello everyone, please be informed that the hospital won\'t Open on Thursday 30th of October 2025, due to equipment upgrade', '2025-10-28 09:25:38'),
(4, 'doctors', 'There will be a general meeting for all Staff by 10PM on Thursday 30th of October, 2025 at the hospital main hall, Kindly treat as compulsory, failure to partake will lead to 20% Salary Reduction ! ', '2025-10-28 09:54:47'),
(7, 'doctors', 'Kindly Ensure you resume duty early on Friday 31st of October, 2025. We are going to receive the President of Nigeria. Failure to show up at 8 AM will result to 20% percent salary reduction ! Treat as Compulsory. Thank You (Hospital Management).', '2025-10-28 12:23:47');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `assigned_doctor_id` int(11) NOT NULL,
  `patient_name` varchar(60) NOT NULL,
  `admission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `treatment_status` varchar(15) NOT NULL DEFAULT 'pending',
  `gender` varchar(10) NOT NULL,
  `age` varchar(3) NOT NULL,
  `department_ward` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(150) NOT NULL,
  `doctor` varchar(150) NOT NULL,
  `report_date` date NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT 'Male',
  `age` varchar(50) DEFAULT NULL,
  `department_ward` varchar(200) DEFAULT NULL,
  `report_details` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doctor_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `patient_name`, `doctor`, `report_date`, `gender`, `age`, `department_ward`, `report_details`, `created_at`, `doctor_id`, `patient_id`) VALUES
(9, 'Ibrahim', 'Idris Bakini', '2025-10-29', 'Male', '35 Years Old', 'GOPD', 'dfgfbgdfdfg', '2025-10-29 14:48:37', 23, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','patient','nurse') NOT NULL DEFAULT 'patient',
  `age` varchar(15) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `status` enum('Done','In Progress') NOT NULL DEFAULT 'In Progress',
  `assigned_doctor_id` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `department` varchar(60) NOT NULL,
  `phoneNumber` varchar(12) NOT NULL,
  `address` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization` varchar(60) NOT NULL,
  `rank` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `age`, `gender`, `status`, `assigned_doctor_id`, `created_at`, `department`, `phoneNumber`, `address`, `user_id`, `specialization`, `rank`) VALUES
(15, 'The Fruitful Code', 'thefruitfulcode@gmail.com', '$2y$10$ujFRm.d/rhd4ZR9Q6go5quYJ1e7n4RogN2u1I9dR/z/KacAZF2GRS', 'admin', '', '', 'In Progress', '', '2025-10-24 16:16:06', 'Head of Hospital', '07045141032', '56 Eruda, Ilorin, Nigeria', 0, '', ''),
(20, 'Damilare Hafusa Ndako', 'damilare@gmail.com', '$2y$10$htXCg48GfflC7rr7vvAq1eQdzwpRwgAT8ArBbCNOwBo3qERmEIqc2', 'nurse', '', '', 'In Progress', '', '2025-10-25 18:58:17', 'First Aid Treatment', '07011517406', '20, Nkdako Street, Lafiagi, Kwara, State.', 0, '', ''),
(21, 'Ibrahim', 'ibrahim@gmail.com', '$2y$10$F50nZjQZDJb2MGibXdXWeuShn7.IJ.Yfq6k5DPPT6.BzJxagmXRkO', 'patient', '35 Years Old', 'Male', 'In Progress', '23', '2025-10-26 14:52:57', 'GOPD', '09015621510', 'Abuja, Nigeria.', 0, '', ''),
(23, 'Idris Bakini', 'idrisbakini@gmail.com', '$2y$10$umlXRtKEDTIgAMfGTCA.lugpovIInQrn0o.VGOXvI6modqq/DncvC', 'doctor', '', '', 'In Progress', '', '2025-10-28 09:32:06', 'First Aid Treatment', '08036844927', 'Bakini Componud, Kwara State, Nigeria', 0, '', ''),
(24, 'Hayatudeen Kola', 'Hayatudeenkola@gmail.com', '$2y$10$aT5e.MKIgWuDUIcLHW/y1OrA/EfKVBoJCzH6JrMHHhyKt7UrZnEtW', 'patient', '25 Years Old', 'Male', 'In Progress', '23', '2025-10-28 10:37:13', 'Malaria/ Ward 1', '07045141032', '30 Jomijomi Street, Oyo State, Nigeria', 0, '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `info`
--
ALTER TABLE `info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `info_details` (`info_details`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`patient_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `info`
--
ALTER TABLE `info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
