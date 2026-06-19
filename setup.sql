-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 06, 2026 at 08:26 AM
-- Server version: 9.1.0
-- PHP Version: 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `timsy_food_rescue`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Administrator', 'admin@timsyfoodrescue.org', '$2y$10$7jwDPXVwx4oFG5nUs7uBzOvGMKrn7lQ/trlUP7COHxROJGk7xzQxm', '2026-06-03 15:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `cash_donations`
--

DROP TABLE IF EXISTS `cash_donations`;
CREATE TABLE IF NOT EXISTS `cash_donations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `donor_name` varchar(160) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `email` varchar(160) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('mpesa','paypal','manual') NOT NULL,
  `payment_method` varchar(20) NOT NULL DEFAULT 'manual',
  `reference` varchar(160) DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cash_donations`
--

INSERT INTO `cash_donations` (`id`, `donor_name`, `phone`, `email`, `amount`, `method`, `payment_method`, `reference`, `status`, `created_at`) VALUES
(1, 'Peter Otieno', '+254712000111', NULL, 2000.00, 'mpesa', 'manual', 'QGR45TXYZ', 'completed', '2026-06-03 15:10:48'),
(2, 'Anonymous', NULL, 'donor@example.com', 50.00, 'paypal', 'manual', 'PAYID-XYZ', 'completed', '2026-06-03 15:10:48'),
(3, 'Faith Njeri', '+254733222111', NULL, 500.00, 'manual', 'manual', NULL, 'completed', '2026-06-03 15:10:48'),
(4, 'irene waweru', '254711747014', NULL, 600.00, 'mpesa', 'manual', NULL, 'pending', '2026-06-03 15:20:34'),
(5, 'irene waweru', '254728491719', NULL, 7000.00, 'mpesa', 'manual', NULL, 'failed', '2026-06-03 15:48:31'),
(6, 'irene waweru', '254728491719', NULL, 7000.00, 'mpesa', 'manual', NULL, 'completed', '2026-06-03 15:48:41'),
(7, 'irene waweru', '254728491719', NULL, 5000.00, 'mpesa', 'manual', NULL, 'completed', '2026-06-03 16:34:46'),
(8, 'benson waweru', '254746538727', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_03062026194341146746538727', 'failed', '2026-06-03 16:43:41'),
(9, 'benson waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'UF3P96MSL3', 'completed', '2026-06-03 16:49:31'),
(10, 'benson waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_03062026195233628711747014', 'failed', '2026-06-03 16:52:33'),
(11, 'benson waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_03062026195412933711747014', 'failed', '2026-06-03 16:54:12'),
(12, 'irene waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_03062026195710580711747014', 'failed', '2026-06-03 16:57:10'),
(13, 'irene waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_04062026072538347711747014', 'failed', '2026-06-04 04:25:38'),
(14, 'irene waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_04062026074318895711747014', 'failed', '2026-06-04 04:43:18'),
(15, 'irene waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_04062026080322788711747014', 'failed', '2026-06-04 05:03:22'),
(16, 'ben', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_04062026080504995711747014', 'failed', '2026-06-04 05:05:03'),
(17, 'irene waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_04062026080611174711747014', 'failed', '2026-06-04 05:06:11'),
(18, 'benson waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_04062026103231848711747014', 'pending', '2026-06-04 07:32:30'),
(19, 'irene waweru', '254711747014', NULL, 20000.00, 'mpesa', 'manual', 'ws_CO_05062026095637408711747014', 'pending', '2026-06-05 06:56:36'),
(20, 'irene waweru', '254711747014', NULL, 10.00, 'mpesa', 'manual', 'ws_CO_05062026204301594711747014', 'pending', '2026-06-05 17:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `food_donations`
--

DROP TABLE IF EXISTS `food_donations`;
CREATE TABLE IF NOT EXISTS `food_donations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `donor_name` varchar(160) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `food_type` varchar(120) NOT NULL,
  `quantity` varchar(120) NOT NULL,
  `description` text,
  `county` varchar(80) NOT NULL,
  `location` varchar(200) NOT NULL,
  `pickup_time` varchar(120) DEFAULT NULL,
  `status` enum('new','contacted','collected','cancelled') DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `food_donations`
--

INSERT INTO `food_donations` (`id`, `donor_name`, `phone`, `food_type`, `quantity`, `description`, `county`, `location`, `pickup_time`, `status`, `created_at`) VALUES
(1, 'Mary Wanjiku', '+254712345678', 'Cooked rice & beans', 'Approx. 40 servings', 'Surplus from event catering', 'Nairobi', 'Westlands, near Sarit Centre', 'Today before 6pm', 'contacted', '2026-06-03 15:10:48'),
(2, 'Hilton Hotel', '+254733111222', 'Bread & pastries', '60 loaves', 'Daily surplus bakery items', 'Nairobi', 'Upper Hill', 'Every morning', 'contacted', '2026-06-03 15:10:48'),
(3, 'Green Grocers Ltd', '+254700998877', 'Fresh vegetables', '25 kg', 'Slightly imperfect but fresh produce', 'Kiambu', 'Thika Road, Ruiru', 'Weekends', 'collected', '2026-06-03 15:10:48'),
(4, 'Amina Yusuf', '+254722334455', 'Maize flour & cooking oil', '10 packets', 'Donation drive contribution', 'Mombasa', 'Nyali', 'Flexible', 'new', '2026-06-03 15:10:48'),
(5, 'amanda faison', '254728491719', 'rice', '5kg', 'stew 5 plates', 'Machakos', 'nmachokos county hospital', '7pm', 'collected', '2026-06-03 15:47:20'),
(6, 'amanda faison', '254728491719', 'clothes: uniform', '10', '', 'Tharaka Nithi', '00200', NULL, 'collected', '2026-06-05 06:55:03');

-- --------------------------------------------------------

--
-- Table structure for table `rescue_homes`
--

DROP TABLE IF EXISTS `rescue_homes`;
CREATE TABLE IF NOT EXISTS `rescue_homes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `home_name` varchar(180) NOT NULL,
  `contact_person` varchar(160) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `whatsapp` varchar(40) DEFAULT NULL,
  `email` varchar(160) DEFAULT NULL,
  `county` varchar(80) NOT NULL,
  `location` varchar(200) NOT NULL,
  `children_count` int DEFAULT '0',
  `registration_no` varchar(120) DEFAULT NULL,
  `description` text,
  `status` enum('pending','verified','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rescue_homes`
--

INSERT INTO `rescue_homes` (`id`, `home_name`, `contact_person`, `phone`, `whatsapp`, `email`, `county`, `location`, `children_count`, `registration_no`, `description`, `status`, `created_at`) VALUES
(1, 'Hope Children Home', 'Pastor John Kamau', '+254711222333', '254711222333', 'hope@example.org', 'Nairobi', 'Kasarani', 48, 'OP.218/051/2014', 'Home for orphaned and vulnerable children since 2014.', 'verified', '2026-06-03 15:10:48'),
(2, 'Mama Care Rescue Centre', 'Grace Achieng', '+254722445566', '254722445566', 'mamacare@example.org', 'Kisumu', 'Kondele', 32, 'REG/2018/0042', 'Rescue centre for street-connected children.', 'verified', '2026-06-03 15:10:48'),
(3, 'Sunrise Childrens Shelter', 'Daniel Mutua', '+254700334455', '254700334455', 'sunrise@example.org', 'Machakos', 'Athi River', 25, NULL, 'Newly established shelter awaiting documentation.', 'verified', '2026-06-03 15:10:48'),
(4, 'Zawadi Childrens Home', 'Benson waweru', '254728491719', '254728491719', NULL, 'Nairobi', 'Zimmerman Nairobi', 20, '', 'we need books, clothes , food', 'verified', '2026-06-05 16:15:51');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
