-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 14, 2026 at 01:55 PM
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
-- Database: `admin_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment_archive_tb`
--

CREATE TABLE `appointment_archive_tb` (
  `Archive_ID` int(11) NOT NULL,
  `Appointment_ID` int(11) NOT NULL,
  `Service_type` varchar(100) DEFAULT NULL,
  `Car_type` varchar(100) NOT NULL,
  `Car_Model` varchar(100) NOT NULL,
  `Appointment_date` date NOT NULL,
  `Appointment_time` time NOT NULL,
  `Location` varchar(255) NOT NULL,
  `Status` enum('pending','approved','completed','cancelled','declined') DEFAULT 'pending',
  `Decline_Reason` varchar(255) DEFAULT NULL,
  `Additional_Details` text DEFAULT NULL,
  `Created_at` timestamp NULL DEFAULT NULL,
  `Updated_at` timestamp NULL DEFAULT NULL,
  `Archived_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `User_ID` int(11) DEFAULT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Service_ID` int(11) DEFAULT NULL,
  `Customer_Name` varchar(255) DEFAULT NULL,
  `Customer_Email` varchar(150) DEFAULT NULL,
  `Customer_Contact` varchar(20) DEFAULT NULL,
  `Service_Name` varchar(100) DEFAULT NULL,
  `Service_Mode` enum('home_service','store_service') DEFAULT 'home_service',
  `User_Name` varchar(100) DEFAULT NULL,
  `Latitude` decimal(10,7) DEFAULT NULL,
  `Longitude` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_archive_tb`
--

INSERT INTO `appointment_archive_tb` (`Archive_ID`, `Appointment_ID`, `Service_type`, `Car_type`, `Car_Model`, `Appointment_date`, `Appointment_time`, `Location`, `Status`, `Decline_Reason`, `Additional_Details`, `Created_at`, `Updated_at`, `Archived_at`, `User_ID`, `Customer_ID`, `Service_ID`, `Customer_Name`, `Customer_Email`, `Customer_Contact`, `Service_Name`, `Service_Mode`, `User_Name`, `Latitude`, `Longitude`) VALUES
(6, 4, 'AC Installation', 'Van', 'Toyota Hiace', '2026-02-14', '09:00:00', 'Talisay City', 'approved', NULL, NULL, '2026-02-10 06:44:37', '2026-02-23 21:29:20', '2026-02-23 21:33:40', 1, 4, 4, 'Pedro Santos', 'pedro.santos@example.com', '09201234567', 'AC Installation', 'home_service', 'Admin User', NULL, NULL),
(7, 3, 'Freon Recharge', 'Pickup', 'Ford Ranger', '2026-02-12', '11:30:00', 'Lapu-Lapu City', 'approved', NULL, NULL, '2026-02-10 06:44:37', '2026-02-13 05:00:00', '2026-02-23 21:35:08', 1, 3, 3, 'Juan Reyes', 'juan.reyes@example.com', '09191234567', 'Freon Recharge', 'home_service', 'Admin User', NULL, NULL),
(14, 29, 'Consultation & Repair', 'SUV', 'Toyota Fortuner', '2026-03-14', '09:00:00', 'ACSAT Area, Max Suniel Street, Barangay 13, Carmen, Cagayan de Oro, Northern Mindanao, 9000, Philippines', '', NULL, NULL, '2026-03-06 10:49:23', '2026-03-07 09:29:10', '2026-03-07 13:07:03', NULL, 6, 1, 'Lian Suzaine Sultan', 'liansultan24@gmail.com', '09356306490', 'Consultation & Repair', 'home_service', '', NULL, NULL),
(15, 23, 'Consultation & Repair, Freon Recharge', 'Sedan', '2020', '2026-02-25', '08:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', 'approved', NULL, NULL, '2026-03-03 02:47:56', '2026-03-03 02:47:56', '2026-03-07 13:12:17', NULL, 7, NULL, 'Lian Sultan', 'lian.sultan.coc@phinmaed.com', '09942290116', '', 'home_service', '', NULL, NULL),
(16, 28, 'AC Cleaning', 'Van', 'Toyota', '2026-03-13', '09:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', 'declined', NULL, NULL, '2026-03-06 10:34:35', '2026-03-07 09:30:30', '2026-03-07 13:25:42', NULL, 6, 2, 'Lian Suzaine Sultan', 'liansultan24@gmail.com', '09356306490', 'AC Cleaning', 'home_service', '', NULL, NULL),
(18, 27, 'AC Cleaning', 'Sedan', 'toyota', '2026-03-11', '09:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', 'declined', 'No available slot on selected date', NULL, '2026-03-05 12:00:37', '2026-03-07 09:31:37', '2026-03-07 13:35:02', NULL, 6, 2, 'Lian Suzaine Sultan', 'liansultan24@gmail.com', '09356306490', 'AC Cleaning', 'store_service', '', NULL, NULL),
(24, 39, 'AC Cleaning, Consultation & Repair', 'Sedan', 'Honda City', '2026-03-20', '11:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', 'completed', NULL, NULL, '2026-03-09 12:55:56', '2026-03-09 12:55:56', '2026-03-09 13:09:41', NULL, 6, NULL, 'Lian Suzaine Sultan', 'liansultan24@gmail.com', '09356306490', '', 'store_service', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `appointment_tb`
--

CREATE TABLE `appointment_tb` (
  `Appointment_ID` int(11) NOT NULL,
  `Service_type` varchar(100) DEFAULT NULL,
  `Car_type` varchar(100) NOT NULL,
  `Car_Model` varchar(100) NOT NULL,
  `Appointment_date` date NOT NULL,
  `Appointment_time` time NOT NULL,
  `Location` varchar(255) NOT NULL,
  `Latitude` decimal(10,8) DEFAULT NULL,
  `Longitude` decimal(11,8) DEFAULT NULL,
  `Status` enum('pending','approved','completed','cancelled','declined') DEFAULT 'pending',
  `Decline_Reason` varchar(500) DEFAULT NULL,
  `Created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `Updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `User_ID` int(11) DEFAULT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Service_ID` int(11) DEFAULT NULL,
  `Service_Mode` enum('home_service','store_service') DEFAULT 'store_service',
  `Additional_Details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_tb`
--

INSERT INTO `appointment_tb` (`Appointment_ID`, `Service_type`, `Car_type`, `Car_Model`, `Appointment_date`, `Appointment_time`, `Location`, `Latitude`, `Longitude`, `Status`, `Decline_Reason`, `Created_at`, `Updated_at`, `User_ID`, `Customer_ID`, `Service_ID`, `Service_Mode`, `Additional_Details`) VALUES
(7, 'AC Cleaning', 'SUV', 'Honda CR-V', '2026-02-16', '14:00:00', 'Mandaue City', NULL, NULL, 'declined', 'kupal', '2026-02-12 05:51:30', '2026-03-07 10:05:28', 1, 2, 2, 'home_service', NULL),
(8, 'Consultation & Repair', 'Toyota Hilux', 'Conquest', '2026-02-15', '08:00:00', 'Cebu City', NULL, NULL, 'pending', NULL, '2026-02-12 06:21:16', '2026-03-09 13:02:33', 1, 1, 1, 'home_service', NULL),
(9, 'Consultation & Repair', 'Sedan', 'Mazda 3', '2026-02-18', '15:30:00', 'Cebu City', NULL, NULL, 'pending', NULL, '2026-02-15 13:22:53', '2026-03-09 13:02:24', 1, 5, 1, 'store_service', NULL),
(12, 'Freon Recharge', 'Van', 'Toyota Hiace', '2026-02-21', '08:00:00', '8.47133, 124.62956', NULL, NULL, 'approved', NULL, '2026-02-17 10:41:16', '2026-03-11 11:42:24', NULL, 6, 3, 'home_service', NULL),
(13, 'Consultation & Repair', 'SUV', 'honda', '2026-02-20', '09:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'declined', 'Wrong schedule', '2026-02-18 20:28:08', '2026-03-10 02:12:21', NULL, 6, 1, 'store_service', NULL),
(15, 'AC Cleaning, Consultation & Repair', 'Van', 'Toyota Hiace', '2026-02-25', '09:00:00', 'Camella Homes, Balulang, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'declined', NULL, '2026-02-21 06:09:02', '2026-03-04 07:41:30', NULL, 6, NULL, 'store_service', NULL),
(16, 'AC Cleaning', 'Sedan', '2020', '2026-03-07', '09:00:00', 'Mariano Velez Street, Mabasa, Macanhan, Carmen, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'approved', NULL, '2026-02-23 20:57:42', '2026-03-10 02:10:34', NULL, 7, 2, 'home_service', NULL),
(18, 'AC Cleaning', 'Vios', 'Toyota', '2026-02-26', '02:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-02-26 04:34:01', '2026-02-26 04:34:18', NULL, 8, 2, 'store_service', NULL),
(20, 'AC Cleaning', 'Van', 'Toyota Hiace', '2026-03-07', '08:00:00', 'Manresa Town, Balulang, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'approved', NULL, '2026-02-26 05:01:02', '2026-03-07 10:04:05', NULL, 8, 2, 'home_service', NULL),
(21, 'Consultation & Repair', 'Van', 'Toyota Hiace', '2026-02-26', '03:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-02-27 10:10:17', '2026-03-04 08:16:56', NULL, 8, 1, 'store_service', NULL),
(22, 'Consultation & Repair', 'Pickup', 'Toyota Hilux', '2026-02-26', '08:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'completed', NULL, '2026-02-27 12:22:27', '2026-03-10 02:11:06', NULL, 6, 1, 'store_service', NULL),
(24, 'AC Cleaning, Freon Recharge', 'Civic', 'Honda RS', '2026-03-06', '08:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'completed', NULL, '2026-03-04 10:22:41', '2026-03-09 13:05:04', NULL, 6, NULL, 'store_service', NULL),
(36, 'AC Installation', 'Van', 'Toyota Hiace', '2026-02-18', '08:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'declined', 'No available slot on selected date', '2026-03-09 12:51:52', '2026-03-09 12:52:14', NULL, 6, 4, 'store_service', NULL),
(37, 'Consultation & Repair', 'Van', 'Toyota Hiace', '2026-03-06', '09:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'declined', NULL, '2026-03-09 12:51:55', '2026-03-09 12:51:55', NULL, 6, 1, 'store_service', NULL),
(38, 'Consultation & Repair', 'Van', 'Toyota Hiace', '2026-03-14', '08:00:00', 'Apitong Street, Carinogan, Balulang, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'cancelled', NULL, '2026-03-09 12:51:57', '2026-03-09 12:51:57', NULL, 6, 1, 'store_service', NULL),
(41, 'Consultation & Repair', 'Van', 'Toyota', '2026-03-14', '08:00:00', 'Pacific Street, Pueblo de Oro, Balulang, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'completed', NULL, '2026-03-10 02:11:40', '2026-03-10 02:11:40', NULL, 6, 1, 'store_service', NULL),
(42, 'AC Cleaning', 'Sedan', 'Honda', '2026-03-19', '09:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'cancelled', NULL, '2026-03-11 05:45:44', '2026-03-11 08:44:17', NULL, 6, 2, 'store_service', NULL),
(43, 'Freon Recharge', 'van', 'toyota', '2026-03-18', '02:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'cancelled', NULL, '2026-03-11 07:23:07', '2026-03-11 10:24:32', NULL, 9, 3, 'store_service', NULL),
(44, 'AC Cleaning', 'Van', 'Toyota 2018', '2026-03-14', '10:00:00', 'Xavier University - Manresa Farm, Las Ramblas Street, Zone 1, Pueblo de Oro, Balulang, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'pending', NULL, '2026-03-11 11:44:45', '2026-03-11 11:44:45', NULL, 6, 2, 'home_service', NULL),
(45, 'AC Cleaning', 'Sedan', 'Toyota', '2026-03-21', '01:00:00', 'Macasandig River Boulevard, Tambo, Lower Tibasak, Macasandig, Cagayan de Oro, Northern Mindanao, 9000, Philippines', NULL, NULL, 'pending', NULL, '2026-03-11 12:06:31', '2026-03-11 12:06:31', NULL, 6, 2, 'home_service', NULL),
(46, 'AC Cleaning', 'Sedan', 'Toyota Vios', '2026-03-20', '09:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'pending', NULL, '2026-03-12 07:04:48', '2026-03-12 07:04:48', NULL, 6, 2, 'store_service', NULL),
(47, 'Freon Recharge, AC Installation, Consultation & Repair, AC Cleaning', 'sedan', 'geely', '2026-03-12', '04:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-03-12 07:54:57', '2026-03-12 07:56:28', NULL, 12, NULL, 'store_service', NULL),
(48, 'AC Cleaning, Consultation & Repair', 'sedan', 'toyota', '2026-03-12', '05:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'completed', NULL, '2026-03-12 07:58:44', '2026-03-12 08:01:31', NULL, 12, NULL, 'store_service', NULL),
(49, 'AC Cleaning', 'sedan', 'Toyota', '2026-03-16', '08:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-03-14 02:19:32', '2026-03-14 09:47:27', NULL, 6, 2, 'store_service', NULL),
(50, 'AC Cleaning, Consultation & Repair', 'Hatchback', 'Toyota Wigo', '2026-03-17', '01:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-03-14 05:44:30', '2026-03-14 05:46:06', NULL, 13, NULL, 'store_service', NULL),
(51, 'AC Cleaning', 'Sedan', 'Toyota', '2026-03-18', '01:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-03-14 07:21:30', '2026-03-14 10:09:11', NULL, 13, 2, 'store_service', NULL),
(55, 'AC Cleaning', 'SUV', 'Ford Everest', '2026-03-17', '02:00:00', 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City', NULL, NULL, 'approved', NULL, '2026-03-14 10:09:36', '2026-03-14 10:09:36', NULL, 13, 2, 'store_service', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_tb`
--

CREATE TABLE `customer_tb` (
  `Customer_ID` int(11) NOT NULL,
  `First_name` varchar(100) NOT NULL,
  `Last_name` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `Contact_number` varchar(20) DEFAULT NULL,
  `Password` varchar(255) NOT NULL,
  `Created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_tb`
--

INSERT INTO `customer_tb` (`Customer_ID`, `First_name`, `Last_name`, `Email`, `Contact_number`, `Password`, `Created_at`) VALUES
(1, 'Lian', 'Sultan', 'sultan.liansuzaine@gmail.com', '09171234567', '$2y$10$7VGmzD4EVurpSVxrMSV8xu8HzSedClwrYBXYmKsmbBVgynpPp3SD6', '2026-02-10 06:44:37'),
(2, 'Maria', 'Garcia', 'maria.garcia@example.com', '09181234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-02-10 06:44:37'),
(3, 'Juan', 'Reyes', 'juan.reyes@example.com', '09191234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-02-10 06:44:37'),
(4, 'Pedro', 'Santos', 'pedro.santos@example.com', '09201234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-02-10 06:44:37'),
(5, 'Michael', 'Tan', 'jopo.sayson.coc@phinmaed.com', '09211234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-02-10 06:44:37'),
(6, 'Lian Suzaine', 'Sultan', 'liansultan24@gmail.com', '09356306490', '$2y$10$zEPyiXaSgpLqPofDZ5eBL.auHRJBlw1tG/7feMeyKR/3dvFaQhVGy', '2026-02-16 06:29:16'),
(7, 'Lian', 'Sultan', 'lian.sultan.coc@phinmaed.com', '09942290116', '$2y$10$q69dNUx599ooMiqPLNyJQe5hyo4CZs7eOdYnRqUu2oT/DcJmR1Nyy', '2026-02-23 20:33:29'),
(8, 'Jelian Kim', 'Saguing', 'jeliansaguing0826@gmail.com', '09317585839', '$2y$10$XuECBGCuYiMlSS.rUWWPXehNlbtSWU5OLomblGW8qgcQ1r07V/8E6', '2026-02-26 04:32:45'),
(9, 'John', 'Say', 'n@gmail.com', '0066688899999', '$2y$10$eMuEiGL98YREt6UBD5KSPe1dyAv45xztnyKdykdjZEwMg5Ftm9efS', '2026-03-11 07:05:10'),
(10, 'Jennie Lou', 'Redondo', 'redondo.jennielou@gmail.com', '09518395761', '$2y$10$EyoF4d5tb51Jj7ZBAgwDlOUUuSyGvi8GIQJ7DI6k23OJBXVkfJpTq', '2026-03-11 10:41:29'),
(12, 'Jayson', 'Belmes', 'jyzjyz08@gmail.com', '09843551649', '$2y$10$hY5zODOX0qdSVRQgsRSWretz98/hQERPIziyBRlfZoB37R4zqhWja', '2026-03-12 07:52:27'),
(13, 'Jelian', 'Saguing', 'jeliancarreon26@gmail.com', '09317585839', '$2y$10$tqOulQ2AC.Yi9QnBfo49rulaXvy6VUYvoYewOU4DSuV1wz1AMe.uy', '2026-03-14 03:49:43');

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `Log_ID` int(11) NOT NULL,
  `Appointment_ID` int(11) NOT NULL,
  `Email_Type` enum('confirmation','reminder','manual_reminder','cancellation') NOT NULL,
  `Recipient` varchar(255) NOT NULL,
  `Status` enum('sent','failed') DEFAULT 'sent',
  `Sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `Error_Message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_logs`
--

INSERT INTO `email_logs` (`Log_ID`, `Appointment_ID`, `Email_Type`, `Recipient`, `Status`, `Sent_at`, `Error_Message`) VALUES
(1, 7, 'confirmation', 'maria.garcia@example.com', 'sent', '2026-02-13 04:47:32', NULL),
(3, 8, 'manual_reminder', 'sultan.liansuzaine@gmail.com', 'sent', '2026-02-13 07:34:32', NULL),
(4, 8, 'confirmation', 'sultan.liansuzaine@gmail.com', 'sent', '2026-02-13 07:36:51', NULL),
(5, 8, 'confirmation', 'sultan.liansuzaine@gmail.com', 'sent', '2026-02-13 07:38:51', NULL),
(11, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-02-18 20:26:08', NULL),
(14, 16, 'confirmation', 'lian.sultan.coc@phinmaed.com', 'sent', '2026-02-23 21:29:42', NULL),
(18, 16, 'confirmation', 'lian.sultan.coc@phinmaed.com', 'sent', '2026-02-25 10:38:27', NULL),
(19, 13, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-02-25 11:25:19', NULL),
(22, 18, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-26 04:34:27', NULL),
(24, 20, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-26 08:52:00', NULL),
(25, 20, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-26 09:04:36', NULL),
(26, 20, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-26 09:04:55', NULL),
(27, 20, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-26 09:12:28', NULL),
(28, 13, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-02-26 10:11:34', NULL),
(29, 21, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-27 10:45:57', NULL),
(30, 21, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-27 10:46:05', NULL),
(31, 9, 'confirmation', 'jopo.sayson.coc@phinmaed.com', 'sent', '2026-02-27 10:59:34', NULL),
(32, 21, 'manual_reminder', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-27 11:19:53', NULL),
(33, 9, 'confirmation', 'jopo.sayson.coc@phinmaed.com', 'sent', '2026-02-27 11:22:25', NULL),
(34, 16, 'confirmation', 'lian.sultan.coc@phinmaed.com', 'sent', '2026-02-27 11:59:15', NULL),
(35, 21, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-02-27 12:22:15', NULL),
(36, 16, 'confirmation', 'lian.sultan.coc@phinmaed.com', 'sent', '2026-03-03 02:45:57', NULL),
(37, 18, 'manual_reminder', 'jeliansaguing0826@gmail.com', 'sent', '2026-03-03 02:46:57', NULL),
(41, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-03 11:43:51', NULL),
(42, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-03 16:36:06', NULL),
(43, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-03 16:36:39', NULL),
(44, 12, 'manual_reminder', 'liansultan24@gmail.com', 'sent', '2026-03-03 16:36:54', NULL),
(48, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 07:38:38', NULL),
(49, 13, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 07:39:06', NULL),
(51, 13, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 07:50:42', NULL),
(52, 22, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:00:31', NULL),
(53, 21, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-03-04 08:01:44', NULL),
(54, 22, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:03:02', NULL),
(55, 21, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-03-04 08:17:02', NULL),
(56, 13, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:17:41', NULL),
(57, 22, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:25:51', NULL),
(58, 22, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:25:51', NULL),
(59, 22, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:26:10', NULL),
(60, 22, 'manual_reminder', 'liansultan24@gmail.com', 'sent', '2026-03-04 08:26:23', NULL),
(66, 24, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-05 10:53:10', NULL),
(67, 24, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-05 10:53:11', NULL),
(77, 20, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-03-07 10:04:12', NULL),
(78, 20, 'confirmation', 'jeliansaguing0826@gmail.com', 'sent', '2026-03-07 10:04:14', NULL),
(79, 7, '', 'maria.garcia@example.com', 'sent', '2026-03-07 10:05:33', NULL),
(91, 36, '', 'liansultan24@gmail.com', 'sent', '2026-03-09 12:52:18', NULL),
(92, 24, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-09 13:04:40', NULL),
(93, 24, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-09 13:04:40', NULL),
(96, 16, 'confirmation', 'lian.sultan.coc@phinmaed.com', 'sent', '2026-03-10 02:10:42', NULL),
(97, 16, 'confirmation', 'lian.sultan.coc@phinmaed.com', 'sent', '2026-03-10 02:10:43', NULL),
(98, 13, '', 'liansultan24@gmail.com', 'sent', '2026-03-10 02:12:28', NULL),
(99, 41, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-10 02:14:03', NULL),
(100, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-11 11:42:29', NULL),
(101, 12, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-11 11:42:30', NULL),
(102, 47, 'confirmation', 'jaysonbelmes123@gmail.com', 'failed', '2026-03-12 07:56:50', NULL),
(103, 47, 'confirmation', 'jaysonbelmes123@gmail.com', 'sent', '2026-03-12 07:57:09', NULL),
(104, 48, 'confirmation', 'jyzjyz08@gmail.com', 'sent', '2026-03-12 08:00:04', NULL),
(105, 48, 'confirmation', 'jyzjyz08@gmail.com', 'sent', '2026-03-12 08:00:19', NULL),
(106, 50, 'confirmation', 'jeliancarreon26@gmail.com', 'sent', '2026-03-14 05:46:14', NULL),
(107, 50, 'confirmation', 'jeliancarreon26@gmail.com', 'sent', '2026-03-14 05:46:14', NULL),
(108, 49, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-14 09:47:33', NULL),
(109, 49, 'confirmation', 'liansultan24@gmail.com', 'sent', '2026-03-14 09:47:33', NULL),
(112, 51, 'confirmation', 'jeliancarreon26@gmail.com', 'sent', '2026-03-14 10:09:15', NULL),
(113, 51, 'confirmation', 'jeliancarreon26@gmail.com', 'sent', '2026-03-14 10:09:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `history_tb`
--

CREATE TABLE `history_tb` (
  `History_ID` int(11) NOT NULL,
  `Action` varchar(100) NOT NULL,
  `Details` text NOT NULL,
  `User_ID` int(11) DEFAULT NULL,
  `Created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_tb`
--

INSERT INTO `history_tb` (`History_ID`, `Action`, `Details`, `User_ID`, `Created_at`) VALUES
(1, 'Archive Account', 'User account Disabled Staff has been archived', 1, '2026-02-11 18:12:29'),
(2, 'Restore Account', 'User account has been restored from archive', 1, '2026-02-11 18:12:37'),
(3, 'Status Update', 'Appointment #2 (Maria Garcia) status changed from pending to approved', 1, '2026-02-11 18:13:10'),
(4, 'Status Update', 'Appointment #2 (Maria Garcia) status changed from approved to completed', NULL, '2026-02-11 18:14:38'),
(5, 'Archive Appointment', 'Appointment #2 (Maria Garcia) has been archived', 1, '2026-02-12 13:51:18'),
(6, 'Restore Appointment', 'Appointment has been restored from archive', 1, '2026-02-12 13:51:31'),
(7, 'Deactivate Account', 'User account status changed to disabled', 1, '2026-02-12 14:18:06'),
(8, 'Activate Account', 'User account status changed to active', 1, '2026-02-12 14:18:14'),
(9, 'Deactivate Account', 'User account status changed to disabled', 1, '2026-02-12 14:19:44'),
(10, 'Activate Account', 'User account status changed to active', 1, '2026-02-12 14:20:49'),
(11, 'Restore Appointment', 'Appointment has been restored from archive', NULL, '2026-02-12 14:21:16'),
(12, 'Status Update', 'Appointment #7 (Maria Garcia) status changed from completed to approved (by Admin User)', 1, '2026-02-13 12:47:30'),
(13, 'Status Update', 'Appointment #7 (Maria Garcia) status changed from completed to approved (by Admin User)', 1, '2026-02-13 12:47:32'),
(14, 'Status Update', 'Appointment #3 (Juan Reyes) status changed from completed to approved (by Admin User)', 1, '2026-02-13 13:00:00'),
(15, 'Status Update', 'Appointment #3 (Juan Reyes) status changed from completed to approved (by Admin User)', 1, '2026-02-13 13:00:04'),
(16, 'Send Email', 'Reminder email sent to Lian Sultan for Appointment #8 (by Admin User)', 1, '2026-02-13 15:34:35'),
(17, 'Status Update', 'Appointment #8 (Lian Sultan) status changed from approved to pending (by Staff User)', NULL, '2026-02-13 15:36:31'),
(18, 'Status Update', 'Appointment #8 (Lian Sultan) status changed from pending to approved (by Staff User)', NULL, '2026-02-13 15:36:47'),
(19, 'Status Update', 'Appointment #8 (Lian Sultan) status changed from pending to approved (by Staff User)', NULL, '2026-02-13 15:36:51'),
(20, 'Send Email', 'Confirmation email sent to Lian Sultan for Appointment #8 (by Staff User)', NULL, '2026-02-13 15:38:53'),
(21, 'Status Update', 'Appointment #5 (Michael Tan) status changed from pending to approved (by Admin User)', 1, '2026-02-14 18:49:08'),
(22, 'Send Email', 'Confirmation email sent to Michael Tan for Appointment #5 (by Admin User)', 1, '2026-02-14 18:50:01'),
(23, 'Archive Appointment', 'Appointment #5 (Michael Tan) has been archived (by Admin User)', 1, '2026-02-15 17:21:05'),
(24, 'Restore Appointment', 'Appointment has been restored from archive (by Admin User)', 1, '2026-02-15 21:22:53'),
(25, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Store Service, Date: 2026-02-26 8:00 AM', NULL, '2026-02-17 15:28:30'),
(26, 'Status Update', 'Appointment #10 (Lian Suzaine Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-17 15:52:51'),
(27, 'Status Update', 'Appointment #10 (Lian Suzaine Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-17 15:52:55'),
(28, 'Status Update', 'Appointment #10 (Lian Suzaine Sultan) status changed from approved to pending (by Admin User)', 1, '2026-02-17 16:15:23'),
(29, 'Status Update', 'Appointment #10 (Lian Suzaine Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-17 16:27:40'),
(30, 'appointment_created', 'New appointment created - Service: AC Installation, Mode: Store Service, Date: 2026-02-18 8:00 AM', NULL, '2026-02-17 16:37:40'),
(31, 'Status Update', 'Appointment #11 (Lian Suzaine Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-17 16:57:05'),
(32, 'appointment_created', 'New appointment created - Service: Freon Recharge, Mode: Home Service, Date: 2026-02-21 8:00 AM', NULL, '2026-02-17 18:41:16'),
(33, 'Deactivate Account', 'User account status changed to disabled (by Admin User)', 1, '2026-02-18 21:36:48'),
(34, 'Archive Account', 'User account Disabled Staff has been archived (by Admin User)', 1, '2026-02-18 21:37:00'),
(35, 'Restore Account', 'User account has been restored from archive (by Admin User)', 1, '2026-02-18 21:44:02'),
(36, 'Status Update', 'Appointment #12 (Lian Suzaine Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-19 04:26:05'),
(37, 'Status Update', 'Appointment #12 (Lian Suzaine Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-19 04:26:08'),
(38, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Store Service, Date: 2026-02-20 9:00 AM', NULL, '2026-02-19 04:28:08'),
(39, 'appointment_created', 'New appointment created - Service: AC Cleaning, Consultation & Repair, Mode: Home Service, Date: 2026-02-21 9:00 AM', NULL, '2026-02-21 13:36:41'),
(40, 'Archive Appointment', 'Appointment #14 (Lian Suzaine Sultan) has been archived (by Admin User)', 1, '2026-02-21 14:05:57'),
(41, 'Restore Appointment', 'Appointment has been restored from archive (by Admin User)', 1, '2026-02-21 14:09:02'),
(42, 'Appointment Cancelled', 'Appointment #10 cancelled by customer - Lian Suzaine Sultan - Date: 2026-02-26 08:00:00', NULL, '2026-02-23 17:45:59'),
(43, 'Appointment Cancelled', 'Appointment #15 cancelled by customer - Lian Suzaine Sultan - Date: 2026-02-25 09:00:00', NULL, '2026-02-23 17:52:06'),
(44, 'Status Update', 'Appointment #10 (Lian Suzaine Sultan) status changed from cancelled to pending (by Admin User)', 1, '2026-02-23 18:00:34'),
(45, 'Appointment Cancelled', 'Appointment #10 cancelled by customer - Lian Suzaine Sultan - Date: 2026-02-26 08:00:00', NULL, '2026-02-23 18:00:54'),
(46, 'Status Update', 'Appointment #15 (Lian Suzaine Sultan) status changed from cancelled to pending (by Admin User)', 1, '2026-02-23 18:03:51'),
(47, 'Appointment Cancelled', 'Appointment #15 cancelled by customer - Lian Suzaine Sultan - Date: 2026-02-25 09:00:00', NULL, '2026-02-23 18:04:06'),
(48, 'Status Update', 'Appointment #15 (Lian Suzaine Sultan) status changed from cancelled to pending (by Admin User)', 1, '2026-02-23 18:11:37'),
(49, 'Appointment Cancelled', 'Appointment #15 cancelled by customer - Lian Suzaine Sultan - Date: 2026-02-25 09:00:00', NULL, '2026-02-23 18:11:55'),
(50, 'Status Update', 'Appointment #15 (Lian Suzaine Sultan) status changed from cancelled to pending (by Admin User)', 1, '2026-02-23 18:27:32'),
(51, 'Appointment Cancelled', 'Appointment #15 cancelled by customer - Lian Suzaine Sultan - Date: 2026-02-25 09:00:00', NULL, '2026-02-23 18:28:10'),
(52, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Home Service, Date: 2026-03-07 9:00 AM', NULL, '2026-02-24 04:57:42'),
(53, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Freon Recharge, Mode: Store Service, Date: 2026-02-25 8:00 AM', NULL, '2026-02-24 04:58:12'),
(54, 'Status Update', 'Appointment #17 (Lian Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-24 04:59:21'),
(55, 'Status Update', 'Appointment #17 (Lian Sultan) status changed from pending to approved (by Admin User)', 1, '2026-02-24 04:59:24'),
(56, 'Status Update', 'Appointment #4 (Pedro Santos) status changed from completed to approved (by Staff User)', NULL, '2026-02-24 05:29:20'),
(57, 'Status Update', 'Appointment #4 (Pedro Santos) status changed from completed to approved (by Staff User)', NULL, '2026-02-24 05:29:24'),
(58, 'Status Update', 'Appointment #16 (Lian Sultan) status changed from pending to approved (by Staff User)', NULL, '2026-02-24 05:29:37'),
(59, 'Status Update', 'Appointment #16 (Lian Sultan) status changed from pending to approved (by Staff User)', NULL, '2026-02-24 05:29:42'),
(60, 'Send Email', 'Reminder email sent to Lian Sultan for Appointment #17 (by Staff User)', NULL, '2026-02-24 05:31:03'),
(61, 'Send Email', 'Confirmation email sent to Lian Sultan for Appointment #17 (by Staff User)', NULL, '2026-02-24 05:31:41'),
(62, 'Send Email', 'Reminder email sent to Lian Sultan for Appointment #17 (by Admin User)', 1, '2026-02-24 05:33:10'),
(63, 'Archive Appointment', 'Appointment #4 (Pedro Santos) has been archived (by Admin User)', 1, '2026-02-24 05:33:40'),
(64, 'Deactivate Account', 'User account status changed to disabled (by Admin User)', 1, '2026-02-24 05:34:21'),
(65, 'Archive Account', 'User account Disabled Staff has been archived (by Admin User)', 1, '2026-02-24 05:34:29'),
(66, 'Archive Appointment', 'Appointment #3 (Juan Reyes) has been archived (by Staff User)', NULL, '2026-02-24 05:35:08'),
(67, 'Appointment Cancelled', 'Appointment #16 cancelled by customer - Lian Sultan - Date: 2026-03-07 09:00:00', NULL, '2026-02-24 05:35:38'),
(68, 'Create Account', 'New staff account created: Jelian Kim Saguing (jeliansaguing@gmail.com) (by Admin User)', 1, '2026-02-24 07:43:36'),
(69, 'Status Update', 'Appointment #16 (Lian Sultan) status changed from cancelled to approved (by Admin User)', 1, '2026-02-25 18:38:28'),
(70, 'Status Update', 'Appointment #13 (Lian Suzaine Sultan) changed to approved (by Admin User)', 1, '2026-02-25 19:25:19'),
(71, 'Send Email', 'Confirmation email sent to Lian Sultan for #17 (by Admin User)', 1, '2026-02-25 19:28:21'),
(72, 'Archive Appointment', 'Appointment #10 archived (by Admin User)', 1, '2026-02-25 19:28:49'),
(73, 'Toggle Account', 'Account #6 set to inactive (by Admin User)', 1, '2026-02-25 19:31:35'),
(74, 'Toggle Account', 'Account #6 set to active (by Admin User)', 1, '2026-02-26 08:15:39'),
(75, 'Toggle Account', 'Account #6 set to inactive (by Admin User)', 1, '2026-02-26 08:15:49'),
(76, 'Archive Account', 'Account #6 (Jelian Kim Saguing) archived (by Admin User)', 1, '2026-02-26 08:16:30'),
(77, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-02-26 2:00 PM', NULL, '2026-02-26 12:34:01'),
(78, 'Status Update', 'Appointment #18 (Jelian Kim Saguing) changed to approved (by Admin User)', 1, '2026-02-26 12:34:27'),
(79, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Store Service, Date: 2026-02-26 3:00 PM', NULL, '2026-02-26 12:36:07'),
(80, 'Status Update', 'Appointment #19 (Jelian Kim Saguing) changed to approved (by Admin User)', 1, '2026-02-26 12:51:15'),
(81, 'Archive Appointment', 'Appointment #19 archived (by Admin User)', 1, '2026-02-26 12:54:08'),
(82, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Home Service, Date: 2026-03-07 8:00 AM', NULL, '2026-02-26 13:01:02'),
(83, 'Status Update', 'Appointment #20 (Jelian Kim Saguing) approved (by Admin User)', 1, '2026-02-26 16:52:00'),
(84, 'Status Update', 'Appointment #20 (Jelian Kim Saguing) marked as completed (by Admin User)', 1, '2026-02-26 16:52:15'),
(85, 'Status Update', 'Appointment #11 (Lian Suzaine Sultan) declined (by Admin User)', 1, '2026-02-26 16:54:45'),
(86, 'Send Email', 'Confirmation email sent to Jelian Kim Saguing for #20 (by Admin User)', 1, '2026-02-26 17:04:39'),
(87, 'Send Email', 'Confirmation email sent to Jelian Kim Saguing for #20 (by Admin User)', 1, '2026-02-26 17:04:55'),
(88, 'Status Update', 'Appointment #13 (Lian Suzaine Sultan) approved (by Admin User)', 1, '2026-02-26 18:11:34'),
(89, 'Archive Account', 'Account #2 (Staff User) archived (by Admin User)', 1, '2026-02-27 17:24:35'),
(90, 'Restore Account', 'Archive #5 restored (by Admin User)', 1, '2026-02-27 17:24:43'),
(91, 'Restore Account', 'Archive #4 restored (by Admin User)', 1, '2026-02-27 17:24:45'),
(92, 'Toggle Account', 'Account #7 set to inactive (by Admin User)', 1, '2026-02-27 17:24:58'),
(93, 'Toggle Account', 'Account #7 set to active (by Admin User)', 1, '2026-02-27 17:25:03'),
(94, 'Restore Account', 'Archive #3 restored (by Admin User)', 1, '2026-02-27 17:38:44'),
(95, 'Archive Account', 'Account #9 (Disabled Staff) archived (by Admin User)', 1, '2026-02-27 17:41:31'),
(96, 'Restore Account', 'Archive #6 restored (by Admin User)', 1, '2026-02-27 17:42:21'),
(97, 'Create Account', 'New staff: lian sultan (liansultan@gmail.com) (by Admin User)', 1, '2026-02-27 17:43:26'),
(98, 'Archive Account', 'Account #11 (lian sultan) archived (by Admin User)', 1, '2026-02-27 17:43:38'),
(99, 'Restore Account', 'Archive #7 restored (by Admin User)', 1, '2026-02-27 17:43:42'),
(100, 'Archive Account', 'Account #12 (lian sultan) archived (by Admin User)', 1, '2026-02-27 17:44:58'),
(101, 'Restore Account', 'Archive #8 restored (by Admin User)', 1, '2026-02-27 17:49:39'),
(102, 'Archive Account', 'Account #13 (lian sultan) archived (by Admin User)', 1, '2026-02-27 17:49:48'),
(103, 'Restore Account', 'Archive #9 restored (by Admin User)', 1, '2026-02-27 17:49:53'),
(104, 'Restore Appointment', 'Archive #9 restored (by Admin User)', 1, '2026-02-27 18:10:17'),
(105, 'Send Email', 'Confirmation email sent to Jelian Kim Saguing for #21 (by Admin User)', 1, '2026-02-27 18:46:05'),
(106, 'Send Email', 'Reminder email sent to Jelian Kim Saguing for #21 (by Admin User)', 1, '2026-02-27 19:19:53'),
(107, 'Send Email', 'Confirmation email sent to Lian Sultan for #16 (by Admin User)', 1, '2026-02-27 19:59:15'),
(108, 'Send Email', 'Confirmation email sent to Jelian Kim Saguing for #21 (by Staff User)', 7, '2026-02-27 20:22:15'),
(109, 'Restore Appointment', 'Archive #8 restored (by Staff User)', 7, '2026-02-27 20:22:27'),
(110, 'Create Account', 'New staff: 22 22 (by Admin User)', 1, '2026-03-01 13:41:28'),
(111, 'Create Account', 'New staff: Miguelina Macud (by Admin User)', 1, '2026-03-01 13:53:41'),
(112, 'Archive Account', 'Account #16 archived (by Admin User)', 1, '2026-03-01 13:53:58'),
(113, 'Restore Account', 'Archive #10 restored (by Admin User)', 1, '2026-03-01 13:54:03'),
(114, 'Toggle Account', 'Account #17 set to inactive (by Admin User)', 1, '2026-03-01 13:58:45'),
(115, 'Toggle Account', 'Account #17 set to active (by Admin User)', 1, '2026-03-01 13:58:57'),
(116, 'Toggle Account', 'Account #17 set to inactive (by Admin User)', 1, '2026-03-01 14:47:00'),
(117, 'Toggle Account', 'Account #17 set to active (by Admin User)', 1, '2026-03-01 14:47:11'),
(118, 'Create Account', 'New staff: lian sultan (by Admin User)', 1, '2026-03-03 08:15:45'),
(119, 'Toggle Account', 'Account #18 set to inactive (by Admin User)', 1, '2026-03-03 08:16:38'),
(120, 'Archive Account', 'Account #18 archived (by Admin User)', 1, '2026-03-03 08:17:13'),
(121, 'Archive Appointment', 'Appointment #17 archived (by Admin User)', 1, '2026-03-03 10:47:48'),
(122, 'Restore Appointment', 'Archive #10 restored (by Admin User)', 1, '2026-03-03 10:47:56'),
(123, 'Status Update', 'Appointment #12 (Lian Suzaine Sultan) approved (by Admin User)', 1, '2026-03-03 19:43:51'),
(124, 'Send Email', 'Confirmation email sent to Lian Sultan for #12 (by Lian Sultan)', 7, '2026-03-04 00:36:39'),
(125, 'Send Email', 'Reminder email sent to Lian Sultan for #12 (by Lian Sultan)', 7, '2026-03-04 00:36:54'),
(126, 'Send Email', 'Confirmation email sent to Lian Sultan for #11 (by Admin User)', 1, '2026-03-04 15:37:48'),
(127, 'Send Email', 'Reminder email sent to Lian Sultan for #11 (by Admin User)', 1, '2026-03-04 15:37:59'),
(128, 'Status Update', 'Appointment #11 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:38:20'),
(129, 'Status Update', 'Appointment #12 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:38:54'),
(130, 'Status Update', 'Appointment #13 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:39:07'),
(131, 'Status Update', 'Appointment #13 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:39:07'),
(132, 'Status Update', 'Appointment #15 (Lian Sultan) declined (by Admin User)', 1, '2026-03-04 15:41:30'),
(133, 'Status Update', 'Appointment #11 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:50:32'),
(134, 'Status Update', 'Appointment #13 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:50:42'),
(135, 'Status Update', 'Appointment #13 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 15:50:43'),
(136, 'Status Update', 'Appointment #22 (Lian Sultan) approved (by Admin User)', 1, '2026-03-04 16:25:45'),
(137, 'Send Email', 'Confirmation email sent to Lian Sultan for #22 (by Admin User)', 1, '2026-03-04 16:26:10'),
(138, 'Send Email', 'Reminder email sent to Lian Sultan for #22 (by Admin User)', 1, '2026-03-04 16:26:23'),
(139, 'Status Update', 'Appointment #11 (Lian Sultan) approved (by Arlene Pantallano)', 1, '2026-03-04 17:45:18'),
(140, 'appointment_created', 'New appointment created - Service: AC Cleaning, Freon Recharge, Mode: Store Service, Date: 2026-03-06 8:00 AM', NULL, '2026-03-04 18:22:41'),
(141, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Home Service, Date: 2026-03-14 8:00 AM', NULL, '2026-03-04 19:51:11'),
(142, 'Appointment Cancelled', 'Appointment #25 cancelled by customer - Lian Suzaine Sultan - Date: 2026-03-14 08:00:00', NULL, '2026-03-04 19:55:13'),
(143, 'Restore Account', 'Archive #11 restored (by Arlene Pantallano)', 1, '2026-03-05 14:38:21'),
(144, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Home Service, Date: 2026-03-14 8:00 AM', NULL, '2026-03-05 18:30:19'),
(145, 'Decline Appointment', 'Appointment #26 — Reason: No available slot on selected date (by Arlene Pantallano)', 1, '2026-03-05 18:51:13'),
(146, 'Send Email', 'Confirmation email sent to Lian Suzaine Sultan for #26 (by Arlene Pantallano)', 1, '2026-03-05 18:52:49'),
(147, 'Send Email', 'Reminder email sent to Lian Suzaine Sultan for #26 (by Arlene Pantallano)', 1, '2026-03-05 18:52:52'),
(148, 'Status Update', 'Appointment #24 (Lian Suzaine Sultan) approved (by Arlene Pantallano)', 1, '2026-03-05 18:53:06'),
(149, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-11 9:00 AM', NULL, '2026-03-05 20:00:37'),
(150, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-13 9:00 AM', NULL, '2026-03-06 18:34:35'),
(151, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Home Service, Date: 2026-03-14 9:00 AM', NULL, '2026-03-06 18:49:23'),
(152, 'appointment_created', 'New appointment created - Service: AC Cleaning, Consultation & Repair, Mode: Store Service, Date: 2026-03-20 11:00 AM', NULL, '2026-03-06 18:59:46'),
(153, 'Status Update', 'Appointment #27 (Lian Suzaine Sultan) approved (by Arlene Pantallano)', 1, '2026-03-06 19:41:01'),
(154, 'appointment_created', 'New appointment created - Service: Consultation & Repair, Mode: Store Service, Date: 2026-03-06 9:00 AM', NULL, '2026-03-06 19:53:20'),
(155, 'Decline Appointment', 'Appointment #31 — Reason: Wrong schedule (by Arlene Pantallano)', 1, '2026-03-07 14:53:45'),
(156, 'Decline Appointment', 'Appointment #30 — Reason: Wrong schedule (by Arlene Pantallano)', 1, '2026-03-07 15:09:01'),
(157, 'Decline Appointment', 'Appointment #29 — Reason: Duplicate booking (by Arlene Pantallano)', 1, '2026-03-07 15:49:48'),
(158, 'Decline Appointment', 'Appointment #28 — Reason: Wrong schedule (by Arlene Pantallano)', 1, '2026-03-07 16:22:22'),
(159, 'Decline Appointment', 'Appointment #29 — Reason: Wrong schedule (by Arlene Pantallano)', 1, '2026-03-07 17:29:10'),
(160, 'Decline Appointment', 'Appointment #28 — Reason: Wrong schedule (by Arlene Pantallano)', 1, '2026-03-07 17:30:30'),
(161, 'Decline Appointment', 'Appointment #27 — Reason: No available slot on selected date (by Arlene Pantallano)', 1, '2026-03-07 17:31:37'),
(162, 'Status Update', 'Appointment #20 (Jelian Kim Saguing) approved (by Arlene Pantallano)', 1, '2026-03-07 18:04:05'),
(163, 'Decline Appointment', 'Appointment #7 — Reason: kupal (by Arlene Pantallano)', 1, '2026-03-07 18:05:28'),
(164, 'Send Email', 'Confirmation email sent to Lian Suzaine Sultan for #11 (by Arlene Pantallano)', 1, '2026-03-07 18:05:52'),
(165, 'Send Email', 'Reminder email sent to Lian Suzaine Sultan for #11 (by Arlene Pantallano)', 1, '2026-03-07 18:06:02'),
(166, 'Archive Appointment', 'Appointment #31 archived (by Arlene Pantallano)', 1, '2026-03-07 18:06:10'),
(167, 'Restore Appointment', 'Archive #11 restored (by Arlene Pantallano)', 1, '2026-03-07 18:06:15'),
(168, 'Archive Appointment', 'Appointment #30 archived (by Arlene Pantallano)', 1, '2026-03-07 18:10:49'),
(169, 'Restore Appointment', 'Archive #12 restored (by Arlene Pantallano)', 1, '2026-03-07 18:11:01'),
(170, 'Archive Appointment', 'Appointment #33 archived (by Arlene Pantallano)', 1, '2026-03-07 18:26:38'),
(171, 'Restore Appointment', 'Archive #13 restored (by Arlene Pantallano)', 1, '2026-03-07 18:26:46'),
(172, 'Archive Appointment', 'Appointment #29 archived (by Arlene Pantallano)', 1, '2026-03-07 21:07:03'),
(173, 'Archive Appointment', 'Appointment #23 archived (by Arlene Pantallano)', 1, '2026-03-07 21:12:17'),
(174, 'Archive Appointment', 'Appointment #28 archived (by Arlene Pantallano)', 1, '2026-03-07 21:25:42'),
(175, 'Archive Appointment', 'Appointment #26 archived (by Arlene Pantallano)', 1, '2026-03-07 21:26:46'),
(176, 'Restore Appointment', 'Archive #17 restored (by Arlene Pantallano)', 1, '2026-03-07 21:27:08'),
(177, 'Archive Appointment', 'Appointment #27 archived (by Arlene Pantallano)', 1, '2026-03-07 21:35:02'),
(178, 'Status Update', 'Appointment #35 (Lian Suzaine Sultan) approved (by Arlene Pantallano)', 1, '2026-03-07 21:39:35'),
(179, 'Status Update', 'Appointment #35 (Lian Suzaine Sultan) completed (by Arlene Pantallano)', 1, '2026-03-07 21:40:10'),
(180, 'Send Email', 'Confirmation email sent to Lian Suzaine Sultan for #35 (by Arlene Pantallano)', 1, '2026-03-07 21:40:20'),
(181, 'Send Email', 'Reminder email sent to Lian Suzaine Sultan for #35 (by Arlene Pantallano)', 1, '2026-03-07 21:40:50'),
(182, 'Archive Appointment', 'Appointment #35 archived (by Arlene Pantallano)', 1, '2026-03-07 21:41:02'),
(183, 'Decline Appointment', 'Appointment #32 — Reason: Due to no Technician available. (by Arlene Pantallano)', 1, '2026-03-07 21:41:51'),
(184, 'Toggle Account', 'Account #10 set to inactive (by Arlene Pantallano)', 1, '2026-03-07 21:43:07'),
(185, 'Archive Account', 'Account #10 archived (by Arlene Pantallano)', 1, '2026-03-07 21:43:16'),
(186, 'Toggle Account', 'Account #15 set to inactive (by Arlene Pantallano)', 1, '2026-03-07 21:43:29'),
(187, 'Create Account', 'New admin: Jennie Lou Redondo (by Arlene Pantallano)', 1, '2026-03-07 21:44:55'),
(188, 'Toggle Account', 'Account #14 set to inactive (by Arlene Pantallano)', 1, '2026-03-09 18:19:41'),
(189, 'Toggle Account', 'Account #15 set to active (by Arlene Pantallano)', 1, '2026-03-09 18:51:41'),
(190, 'Toggle Account', 'Account #15 set to inactive (by Arlene Pantallano)', 1, '2026-03-09 19:03:00'),
(191, 'Restore Account', 'Archive #12 restored (by Arlene Pantallano)', 1, '2026-03-09 19:07:12'),
(192, 'Archive Account', 'Account #15 archived (by Arlene Pantallano)', 1, '2026-03-09 19:07:23'),
(193, 'Restore Account', 'Archive #13 restored (by Arlene Pantallano)', 1, '2026-03-09 19:07:29'),
(194, 'Toggle Account', 'Account #14 set to active (by Arlene Pantallano)', 1, '2026-03-09 19:36:43'),
(195, 'Toggle Account', 'Account #20 set to disabled (by Arlene Pantallano)', 1, '2026-03-09 19:37:01'),
(196, 'Toggle Account', 'Account #20 set to active (by Arlene Pantallano)', 1, '2026-03-09 19:37:11'),
(197, 'Toggle Account', 'Account #7 set to disabled (by Arlene Pantallano)', 1, '2026-03-09 19:46:53'),
(198, 'Toggle Account', 'Account #7 set to active (by Arlene Pantallano)', 1, '2026-03-09 20:24:31'),
(199, 'Status Update', 'Appointment #34 (Lian Suzaine Sultan) approved (by Arlene Pantallano)', 1, '2026-03-09 20:49:57'),
(200, 'Status Update', 'Appointment #34 (Lian Suzaine Sultan) completed (by Arlene Pantallano)', 1, '2026-03-09 20:50:18'),
(201, 'Send Email', 'Confirmation email sent to Lian Suzaine Sultan for #34 (by Arlene Pantallano)', 1, '2026-03-09 20:50:30'),
(202, 'Send Email', 'Reminder email sent to Lian Suzaine Sultan for #34 (by Arlene Pantallano)', 1, '2026-03-09 20:51:19'),
(203, 'Archive Appointment', 'Appointment #34 archived (by Arlene Pantallano)', 1, '2026-03-09 20:51:38'),
(204, 'Archive Appointment', 'Appointment #25 archived (by Arlene Pantallano)', 1, '2026-03-09 20:51:40'),
(205, 'Archive Appointment', 'Appointment #32 archived (by Arlene Pantallano)', 1, '2026-03-09 20:51:43'),
(206, 'Archive Appointment', 'Appointment #11 archived (by Arlene Pantallano)', 1, '2026-03-09 20:51:46'),
(207, 'Restore Appointment', 'Archive #23 restored (by Arlene Pantallano)', 1, '2026-03-09 20:51:52'),
(208, 'Restore Appointment', 'Archive #22 restored (by Arlene Pantallano)', 1, '2026-03-09 20:51:55'),
(209, 'Restore Appointment', 'Archive #21 restored (by Arlene Pantallano)', 1, '2026-03-09 20:51:57'),
(210, 'Decline Appointment', 'Appointment #36 — Reason: No available slot on selected date (by Arlene Pantallano)', 1, '2026-03-09 20:52:14'),
(211, 'Create Account', 'New staff: Juan Dela Cruz (by Arlene Pantallano)', 1, '2026-03-09 20:54:44'),
(212, 'Toggle Account', 'Account #23 set to disabled (by Arlene Pantallano)', 1, '2026-03-09 20:55:04'),
(213, 'Toggle Account', 'Account #22 set to disabled (by Arlene Pantallano)', 1, '2026-03-09 20:55:27'),
(214, 'Restore Appointment', 'Archive #20 restored (by Arlene Pantallano)', 1, '2026-03-09 20:55:56'),
(215, 'Archive Account', 'Account #23 archived (by Arlene Pantallano)', 1, '2026-03-09 20:56:00'),
(216, 'Restore Account', 'Archive #14 restored (by Arlene Pantallano)', 1, '2026-03-09 20:56:05'),
(217, 'Status Update', 'Appointment #24 (Lian Suzaine Sultan) approved (by Lian Sultan)', 7, '2026-03-09 21:04:35'),
(218, 'Status Update', 'Appointment #24 (Lian Suzaine Sultan) completed (by Lian Sultan)', 7, '2026-03-09 21:05:04'),
(219, 'Send Email', 'Confirmation email sent to Lian Suzaine Sultan for #39 (by Lian Sultan)', 7, '2026-03-09 21:08:23'),
(220, 'Send Email', 'Reminder email sent to Lian Suzaine Sultan for #39 (by Lian Sultan)', 7, '2026-03-09 21:08:47'),
(221, 'Archive Appointment', 'Appointment #39 archived (by Lian Sultan)', 7, '2026-03-09 21:09:42'),
(222, 'Restore Appointment', 'Archive #19 restored (by Lian Sultan)', 7, '2026-03-09 21:09:55'),
(223, 'Status Update', 'Appointment #16 (Lian Sultan) approved (by Arlene Pantallano)', 1, '2026-03-10 10:10:34'),
(224, 'Status Update', 'Appointment #22 (Lian Suzaine Sultan) completed (by Arlene Pantallano)', 1, '2026-03-10 10:11:06'),
(225, 'Archive Appointment', 'Appointment #40 archived (by Arlene Pantallano)', 1, '2026-03-10 10:11:34'),
(226, 'Restore Appointment', 'Archive #25 restored (by Arlene Pantallano)', 1, '2026-03-10 10:11:40'),
(227, 'Decline Appointment', 'Appointment #13 — Reason: Wrong schedule (by Arlene Pantallano)', 1, '2026-03-10 10:12:21'),
(228, 'Send Email', 'Confirmation email sent to Lian Suzaine Sultan for #41 (by Arlene Pantallano)', 1, '2026-03-10 10:14:03'),
(229, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-19 9:00 AM', NULL, '2026-03-11 13:45:44'),
(230, 'appointment_created', 'New appointment created - Service: Freon Recharge, Mode: Store Service, Date: 2026-03-18 2:00 PM', NULL, '2026-03-11 15:23:07'),
(231, 'Appointment Cancelled', 'Appointment #42 cancelled by customer - Lian Suzaine Sultan - Date: 2026-03-19 09:00:00', NULL, '2026-03-11 16:44:17'),
(232, 'Appointment Cancelled', 'Appointment #43 cancelled by customer - John Owen Sayson - Date: 2026-03-18 02:00:00', NULL, '2026-03-11 18:24:32'),
(233, 'Status Update', 'Appointment 12 (Lian Suzaine Sultan) approved (by Arlene Pantallano)', 1, '2026-03-11 19:42:24'),
(234, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Home Service, Date: 2026-03-14 10:00 AM', NULL, '2026-03-11 19:44:45'),
(235, 'Archive Account', 'Account #21 archived (by Arlene Pantallano)', 1, '2026-03-11 19:48:32'),
(236, 'Restore Account', 'Archive #15 restored (by Arlene Pantallano)', 1, '2026-03-11 19:48:41'),
(237, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Home Service, Date: 2026-03-21 1:00 PM', NULL, '2026-03-11 20:06:31'),
(238, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-20 9:00 AM', NULL, '2026-03-12 15:04:48'),
(239, 'appointment_created', 'New appointment created - Service: Freon Recharge, AC Installation, Consultation & Repair, AC Cleaning, Mode: Store Service, Date: 2026-03-12 4:00 PM', NULL, '2026-03-12 15:54:57'),
(240, 'Status Update', 'Appointment 47 (Jayson Belmes) approved (by Lian Sultan)', 7, '2026-03-12 15:56:28'),
(241, 'appointment_created', 'New appointment created - Service: AC Cleaning, Consultation & Repair, Mode: Store Service, Date: 2026-03-12 5:00 PM', NULL, '2026-03-12 15:58:44'),
(242, 'Status Update', 'Appointment 48 (Jayson Belmes) approved (by Lian Sultan)', 7, '2026-03-12 15:59:04'),
(243, 'Send Email', 'Confirmation email sent to Jayson Belmes for #48 (by Lian Sultan)', 7, '2026-03-12 16:00:19'),
(244, 'Status Update', 'Appointment 48 (Jayson Belmes) completed (by Lian Sultan)', 7, '2026-03-12 16:01:31'),
(245, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-16 8:00 AM', NULL, '2026-03-14 10:19:32'),
(246, 'appointment_created', 'New appointment created - Service: AC Cleaning, Consultation & Repair, Mode: Store Service, Date: 2026-03-17 1:00 PM', NULL, '2026-03-14 13:44:30'),
(247, 'Status Update', 'Appointment 50 (Jelian Saguing) approved (by Arlene Pantallano)', 1, '2026-03-14 13:46:06'),
(248, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-18 1:00 PM', NULL, '2026-03-14 15:21:30'),
(249, 'appointment_created', 'New appointment created - Service: AC Cleaning, Mode: Store Service, Date: 2026-03-17 2:00 PM', NULL, '2026-03-14 15:41:44'),
(250, 'Status Update', 'Appointment 49 (Lian Suzaine Sultan) approved (by Arlene Pantallano)', 1, '2026-03-14 17:47:27'),
(251, 'Archive Appointment', 'Appointment #52 archived (by Arlene Pantallano)', 1, '2026-03-14 17:48:27'),
(252, 'Restore Appointment', 'Archive #26 restored (by Arlene Pantallano)', 1, '2026-03-14 17:48:54'),
(253, 'Status Update', 'Appointment 53 (Jelian Saguing) approved (by Arlene Pantallano)', 1, '2026-03-14 17:58:40'),
(254, 'Archive Appointment', 'Appointment #53 archived (by Arlene Pantallano)', 1, '2026-03-14 17:58:58'),
(255, 'Restore Appointment', 'Archive #27 restored (by Arlene Pantallano)', 1, '2026-03-14 17:59:15'),
(256, 'Create Account', 'New staff: damdam Pantallano (by Arlene Pantallano)', 1, '2026-03-14 18:04:27'),
(257, 'Status Update', 'Appointment 51 (Jelian Saguing) approved (by Arlene Pantallano)', 1, '2026-03-14 18:09:11'),
(258, 'Archive Appointment', 'Appointment #54 archived (by Arlene Pantallano)', 1, '2026-03-14 18:09:22'),
(259, 'Restore Appointment', 'Archive #28 restored (by Arlene Pantallano)', 1, '2026-03-14 18:09:36'),
(260, 'Create Account', 'New staff: Erlinda Ligutan (by Arlene Pantallano)', 1, '2026-03-14 18:14:23'),
(261, 'Archive Account', 'Account #27 archived (by Arlene Pantallano)', 1, '2026-03-14 18:16:05'),
(262, 'Toggle Account', 'Account #26 set to disabled (by Arlene Pantallano)', 1, '2026-03-14 18:16:41'),
(263, 'Restore Account', 'Archive #16 restored (by Arlene Pantallano)', 1, '2026-03-14 18:17:12');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_otps`
--

CREATE TABLE `password_reset_otps` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `type` varchar(30) NOT NULL DEFAULT 'password_reset',
  `token` varchar(64) DEFAULT NULL,
  `used` tinyint(1) DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_reset_otps`
--

INSERT INTO `password_reset_otps` (`id`, `email`, `otp`, `type`, `token`, `used`, `expires_at`, `created_at`) VALUES
(18, 'jeliancarreon26@gmail.com', '188718', 'email_verification', '', 1, '2026-03-14 04:58:59', '2026-03-14 11:49:04');

-- --------------------------------------------------------

--
-- Table structure for table `reminder_schedule`
--

CREATE TABLE `reminder_schedule` (
  `Schedule_ID` int(11) NOT NULL,
  `Appointment_ID` int(11) NOT NULL,
  `Reminder_Time` datetime NOT NULL,
  `Status` enum('pending','sent','failed') DEFAULT 'pending',
  `Created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `Sent_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reminder_schedule`
--

INSERT INTO `reminder_schedule` (`Schedule_ID`, `Appointment_ID`, `Reminder_Time`, `Status`, `Created_at`, `Sent_at`) VALUES
(1, 7, '2026-02-16 06:00:00', 'pending', '2026-02-13 04:47:32', NULL),
(3, 8, '2026-02-15 00:00:00', 'pending', '2026-02-13 07:36:51', NULL),
(8, 12, '2026-02-21 00:00:00', 'pending', '2026-02-18 20:26:08', NULL),
(11, 16, '2026-03-07 01:00:00', 'pending', '2026-02-23 21:29:42', NULL),
(12, 16, '2026-03-07 01:00:00', 'pending', '2026-02-25 10:38:28', NULL),
(13, 13, '2026-02-20 01:00:00', 'pending', '2026-02-25 11:25:19', NULL),
(14, 18, '2026-02-25 18:00:00', 'pending', '2026-02-26 04:34:27', NULL),
(16, 20, '2026-03-07 00:00:00', 'pending', '2026-02-26 08:52:00', NULL),
(17, 13, '2026-02-20 01:00:00', 'pending', '2026-02-26 10:11:34', NULL),
(18, 16, '2026-03-07 01:00:00', 'pending', '2026-03-03 02:45:57', NULL),
(19, 12, '2026-02-21 00:00:00', 'pending', '2026-03-03 11:43:51', NULL),
(20, 12, '2026-02-21 00:00:00', 'pending', '2026-03-03 16:36:06', NULL),
(22, 12, '2026-02-21 00:00:00', 'pending', '2026-03-04 07:38:38', NULL),
(23, 13, '2026-02-20 01:00:00', 'pending', '2026-03-04 07:39:06', NULL),
(25, 13, '2026-02-20 01:00:00', 'pending', '2026-03-04 07:50:42', NULL),
(26, 22, '2026-02-26 00:00:00', 'pending', '2026-03-04 08:00:31', NULL),
(27, 21, '2026-02-25 19:00:00', 'pending', '2026-03-04 08:01:44', NULL),
(28, 22, '2026-02-26 00:00:00', 'pending', '2026-03-04 08:03:02', NULL),
(29, 21, '2026-02-25 19:00:00', 'pending', '2026-03-04 08:17:02', NULL),
(30, 13, '2026-02-20 01:00:00', 'pending', '2026-03-04 08:17:41', NULL),
(31, 22, '2026-02-26 00:00:00', 'pending', '2026-03-04 08:25:51', NULL),
(33, 24, '2026-03-06 00:00:00', 'pending', '2026-03-05 10:53:11', NULL),
(35, 20, '2026-03-07 00:00:00', 'pending', '2026-03-07 10:04:12', NULL),
(38, 24, '2026-03-06 00:00:00', 'pending', '2026-03-09 13:04:40', NULL),
(39, 16, '2026-03-07 01:00:00', 'pending', '2026-03-10 02:10:43', NULL),
(40, 12, '2026-02-21 00:00:00', 'pending', '2026-03-11 11:42:30', NULL),
(41, 47, '2026-03-11 20:00:00', 'pending', '2026-03-12 07:56:50', NULL),
(42, 50, '2026-03-16 17:00:00', 'pending', '2026-03-14 05:46:14', NULL),
(43, 49, '2026-03-16 00:00:00', 'pending', '2026-03-14 09:47:33', NULL),
(45, 51, '2026-03-17 17:00:00', 'pending', '2026-03-14 10:09:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_tb`
--

CREATE TABLE `role_tb` (
  `Role_ID` int(11) NOT NULL,
  `Role_Name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_tb`
--

INSERT INTO `role_tb` (`Role_ID`, `Role_Name`) VALUES
(1, 'Admin'),
(2, 'Staff');

-- --------------------------------------------------------

--
-- Table structure for table `service_tb`
--

CREATE TABLE `service_tb` (
  `Service_ID` int(11) NOT NULL,
  `Service_Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_tb`
--

INSERT INTO `service_tb` (`Service_ID`, `Service_Name`) VALUES
(1, 'Consultation & Repair'),
(2, 'AC Cleaning'),
(3, 'Freon Recharge'),
(4, 'AC Installation');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_ID` int(11) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `First_name` varchar(100) NOT NULL DEFAULT '',
  `Last_name` varchar(100) NOT NULL DEFAULT '',
  `Email` varchar(150) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Contact_Number` varchar(20) DEFAULT NULL,
  `Status` enum('active','disabled') DEFAULT 'active',
  `Created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `Role_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_ID`, `Username`, `First_name`, `Last_name`, `Email`, `Password`, `Contact_Number`, `Status`, `Created_at`, `Role_ID`) VALUES
(1, 'Arlene Pantallano', 'Arlene', 'Pantallano', 'arlenepantallano5@gmail.com', '$2y$10$ZAP2tvB4K.8nlt01VhA9BOMjRbX3q37YIWpCaFTipNaWnS1jUFbB6', '09123456789', 'active', '2026-02-10 06:44:37', 1),
(7, 'Lian Sultan', 'Lian', 'Sultan', 'lian.sultan.coc@phinmaed.com', '$2y$10$rnYG9fy/l6D5ZcdG5tIFt.npCmPlfgDkSfihpxjWR2WANdS.4h8qy', '09187654321', 'active', '2026-02-10 06:44:37', 2),
(8, 'Jelian Kim Saguing', '', '', 'jeliansaguing@gmail.com', '$2y$10$qRpnZU/EyQPAJnkZGYlFT.3wkBvCtMbJhgO7Oz9.x996EjRFp19gW', '09876544532', 'active', '2026-02-23 23:43:36', 2),
(14, 'lian sultan', 'lian', 'sultan', 'liansultan@gmail.com', '$2y$10$c3hYwQ0BVVUDyS5ddY5NleHJ12pMD2GcfOL1BHzKFGzYnxmEWCmy2', '091682056381', 'active', '2026-02-27 09:43:26', 2),
(17, 'Miguelina Macud', 'Miguelina', 'Macud', 'Liansultan24@gmail.com', '$2y$10$ussskswbXHgxYVSxPNxMB.KOC31CzYqz1aaPrpTRz7YRKcYxRlZ7G', '09356306490', 'active', '2026-03-01 05:53:41', 2),
(19, 'lian sultan', 'lian', 'sultan', 'lian@gmail.com', '$2y$10$trrEYr.ylWP0mWNygY2YE.C878l4.l0OhkHqmSTgjmCOpH15WDbga', '09356306490', 'active', '2026-03-03 00:15:45', 2),
(20, 'Jennie Lou L. Redondo', 'Jennie Lou L.', 'Redondo', 'Redondo.jennielou@gmail.com', '$2y$10$rCZ6GayVtQha/y5AWfTw7uNMoJ4KI0pQiJ5GOoMfi6ZAnTFrXGWwm', '09942290116', 'active', '2026-03-07 13:44:55', 1),
(22, '22 22', '22', '22', 'wjw', '$2y$10$iJRnO2AFGG7QdjJmsCkIbubpNOQSTGKPq9LSvimXWzBxXNfpvS5F2', 'ss', 'disabled', '2026-03-01 05:41:28', 2),
(24, 'Juan Dela Cruz', 'Juan', 'Dela Cruz', 'juan@gmail.com', '$2y$10$4tZ8XBil3xGv8HUhoucDt.r6xWAIta3t5eBEufpI6wo4koZX6v6Ou', '09356306490', 'active', '2026-03-09 12:54:44', 2),
(25, 'Disabled Staff', '', '', 'disabled@etok.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09111111111', 'active', '2026-02-10 06:44:37', 2),
(26, 'damdam Pantallano', 'damdam', 'Pantallano', 'damdam@gmail.com', '$2y$10$8Q39cNxYPr/dpH5NWsKfB.60EO0FlLhbMEcJVcY6aeQr9is5hUWpi', '09383939607', 'disabled', '2026-03-14 10:04:27', 2),
(28, 'Erlinda Ligutan', 'Erlinda', 'Ligutan', 'erlindaligutan@gmail.com', '$2y$10$sA8lpvaP8U8fwkAx6LuaKukJFqa8ro2CVgFyTGmPet8KaQ8u3m9VO', '09069436321', 'active', '2026-03-14 10:14:23', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users_archive_tb`
--

CREATE TABLE `users_archive_tb` (
  `Archive_ID` int(11) NOT NULL,
  `User_ID` int(11) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `First_name` varchar(100) NOT NULL DEFAULT '',
  `Last_name` varchar(100) NOT NULL DEFAULT '',
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Contact_Number` varchar(20) DEFAULT NULL,
  `Status` enum('active','disabled') DEFAULT 'active',
  `Role_ID` int(11) DEFAULT NULL,
  `Role_Name` varchar(50) DEFAULT NULL,
  `Created_at` datetime DEFAULT NULL,
  `Archived_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `verification_codes`
--

CREATE TABLE `verification_codes` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `code` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `verification_codes`
--

INSERT INTO `verification_codes` (`id`, `email`, `code`, `expires_at`, `created_at`) VALUES
(10, 'johnowenpovadora@gmail.com', '607062', '2026-03-11 08:23:14', '2026-03-11 15:08:14'),
(11, 'liansultan24@gmail.com', '997822', '2026-03-12 08:22:18', '2026-03-12 15:07:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment_archive_tb`
--
ALTER TABLE `appointment_archive_tb`
  ADD PRIMARY KEY (`Archive_ID`);

--
-- Indexes for table `appointment_tb`
--
ALTER TABLE `appointment_tb`
  ADD PRIMARY KEY (`Appointment_ID`),
  ADD KEY `User_ID` (`User_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Service_ID` (`Service_ID`);

--
-- Indexes for table `customer_tb`
--
ALTER TABLE `customer_tb`
  ADD PRIMARY KEY (`Customer_ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`Log_ID`),
  ADD KEY `idx_appointment` (`Appointment_ID`),
  ADD KEY `idx_sent_at` (`Sent_at`);

--
-- Indexes for table `history_tb`
--
ALTER TABLE `history_tb`
  ADD PRIMARY KEY (`History_ID`),
  ADD KEY `User_ID` (`User_ID`);

--
-- Indexes for table `password_reset_otps`
--
ALTER TABLE `password_reset_otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `reminder_schedule`
--
ALTER TABLE `reminder_schedule`
  ADD PRIMARY KEY (`Schedule_ID`),
  ADD KEY `Appointment_ID` (`Appointment_ID`),
  ADD KEY `idx_reminder_time` (`Reminder_Time`),
  ADD KEY `idx_status` (`Status`);

--
-- Indexes for table `role_tb`
--
ALTER TABLE `role_tb`
  ADD PRIMARY KEY (`Role_ID`);

--
-- Indexes for table `service_tb`
--
ALTER TABLE `service_tb`
  ADD PRIMARY KEY (`Service_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `Role_ID` (`Role_ID`);

--
-- Indexes for table `users_archive_tb`
--
ALTER TABLE `users_archive_tb`
  ADD PRIMARY KEY (`Archive_ID`);

--
-- Indexes for table `verification_codes`
--
ALTER TABLE `verification_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment_archive_tb`
--
ALTER TABLE `appointment_archive_tb`
  MODIFY `Archive_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `appointment_tb`
--
ALTER TABLE `appointment_tb`
  MODIFY `Appointment_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `customer_tb`
--
ALTER TABLE `customer_tb`
  MODIFY `Customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `Log_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `history_tb`
--
ALTER TABLE `history_tb`
  MODIFY `History_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=264;

--
-- AUTO_INCREMENT for table `password_reset_otps`
--
ALTER TABLE `password_reset_otps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reminder_schedule`
--
ALTER TABLE `reminder_schedule`
  MODIFY `Schedule_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `role_tb`
--
ALTER TABLE `role_tb`
  MODIFY `Role_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `service_tb`
--
ALTER TABLE `service_tb`
  MODIFY `Service_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `User_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users_archive_tb`
--
ALTER TABLE `users_archive_tb`
  MODIFY `Archive_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `verification_codes`
--
ALTER TABLE `verification_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment_tb`
--
ALTER TABLE `appointment_tb`
  ADD CONSTRAINT `appointment_tb_ibfk_1` FOREIGN KEY (`User_ID`) REFERENCES `users` (`User_ID`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointment_tb_ibfk_2` FOREIGN KEY (`Customer_ID`) REFERENCES `customer_tb` (`Customer_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_tb_ibfk_3` FOREIGN KEY (`Service_ID`) REFERENCES `service_tb` (`Service_ID`) ON DELETE SET NULL;

--
-- Constraints for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD CONSTRAINT `email_logs_ibfk_1` FOREIGN KEY (`Appointment_ID`) REFERENCES `appointment_tb` (`Appointment_ID`) ON DELETE CASCADE;

--
-- Constraints for table `history_tb`
--
ALTER TABLE `history_tb`
  ADD CONSTRAINT `history_user_fk` FOREIGN KEY (`User_ID`) REFERENCES `users` (`User_ID`) ON DELETE SET NULL;

--
-- Constraints for table `reminder_schedule`
--
ALTER TABLE `reminder_schedule`
  ADD CONSTRAINT `reminder_schedule_ibfk_1` FOREIGN KEY (`Appointment_ID`) REFERENCES `appointment_tb` (`Appointment_ID`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`Role_ID`) REFERENCES `role_tb` (`Role_ID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
