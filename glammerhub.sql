-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 04:43 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `glammerhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role_id`, `created_at`) VALUES
(1, 'admin1', 'admin1@glammerhub.com', '202cb962ac59075b964b07152d234b70', 1, '2025-08-14 11:20:05'),
(2, 'receptionist1', 'receptionist1@gmail.com', '202cb962ac59075b964b07152d234b70', 2, '2025-08-31 10:02:55'),
(3, 'admin2', 'admin2@glammerhub.com', '202cb962ac59075b964b07152d234b70', 1, '2025-08-31 11:01:18'),
(4, 'admin3', 'admin3@glammerhub.com', '202cb962ac59075b964b07152d234b70', 1, '2025-08-31 12:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `service_id` int(11) NOT NULL,
  `appointment_datetime` datetime NOT NULL,
  `status` varchar(50) DEFAULT 'Scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `client_id`, `staff_id`, `service_id`, `appointment_datetime`, `status`, `notes`, `created_at`) VALUES
(1, 5, 7, 7, '2025-08-30 18:30:00', 'Pending', 'Casual Cutting', '2025-08-26 21:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 4,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `role_id`, `name`, `email`, `password`, `phone`, `address`, `created_at`) VALUES
(1, 4, 'Tayyaba Raess', 'tayyaba@gmail.com', 'tayyaba123', '03124567230', 'Karachi, Pakistan', '2025-08-26 17:53:49'),
(2, 4, 'Aliza Khan', 'aliza.khan@gmail.com', 'aliza123', '03124567231', 'Lahore, Pakistan', '2025-08-26 17:53:49'),
(3, 4, 'Sara Ali', 'sara.ali@gmail.com', 'sara123', '03124567232', 'Islamabad, Pakistan', '2025-08-26 17:53:49'),
(4, 4, 'Jaweriya Shahid', 'jaweriya.shahid@gmail.com', 'jaweriya123', '03124567233', 'Faisalabad, Pakistan', '2025-08-26 17:53:49'),
(5, 4, 'Aiman', 'aiman@gmail.com', '$2y$10$c5WuhJ.ZCsImASuxN8K6gug7bLuKCQ7Be6fap2EJQ4DxUFJXtQI/G', '03210555345', 'Karachi', '2025-08-26 19:30:53');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Aiman', 'aiman@gmail.com', 'Nice service', '2025-08-31 12:54:12'),
(2, 'Aiman', 'aiman@gmail.com', 'will recommend others to have their services', '2025-08-31 13:06:22'),
(3, 'Aiman', 'aiman@gmail.com', 'hair service is really good', '2025-08-31 13:08:15');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `inventory_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `unit` varchar(50) DEFAULT NULL,
  `threshold` int(11) DEFAULT 5,
  `supplier` varchar(100) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `product_purchases`
--

CREATE TABLE `product_purchases` (
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_contact` varchar(50) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `purchase_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'Admin'),
(4, 'Client'),
(2, 'Receptionist'),
(3, 'Stylist');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `day` varchar(20) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `appointment_id`, `staff_id`, `service_id`, `day`, `date`, `start_time`, `end_time`) VALUES
(1, 1, 7, 7, 'Saturday', '2025-08-30', '18:30:00', '20:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `description`, `price`, `image`, `category_id`, `created_at`) VALUES
(1, 'Haircut - Ladies', 'Professional ladies haircut with styling', '1500.00', 'uploads/hair/haircut_ladies.jpg', 1, '2025-08-26 18:01:39'),
(2, 'Haircut - Girls', 'Girls haircut and grooming', '1000.00', 'uploads/hair/grooming.jpg', 1, '2025-08-26 18:01:39'),
(3, 'Hair Coloring - Full', 'Full hair coloring with premium products', '3500.00', 'uploads/hair/hair_coloring_full.jpg', 1, '2025-08-26 18:01:39'),
(4, 'Hair Coloring - Streaks', 'Highlight streaks with fashionable colors', '2000.00', 'uploads/hair/hair_coloring_streaks.jpg', 1, '2025-08-26 18:01:39'),
(5, 'Hair Rebonding', 'Permanent straightening for silky hair', '8000.00', 'uploads/hair/hair_rebonding.jpg', 1, '2025-08-26 18:01:39'),
(6, 'Keratin Treatment', 'Smooth and frizz-free hair with keratin', '7000.00', 'uploads/hair/keratin_treatment.jpg', 1, '2025-08-26 18:01:39'),
(7, 'Step Cutting', 'Stylish step cutting for a trendy look', '2500.00', 'uploads/hair/step_cut.jpg', 1, '2025-08-26 18:01:39'),
(8, 'Blow-dry Hair Styling', 'Special hairstyle with accessories', '5000.00', 'uploads/hair/blow-dry.jpg', 1, '2025-08-26 18:01:39'),
(9, 'Basic Manicure', 'Nail shaping, cuticle care, and polish', '1200.00', 'uploads/mp/basic_manicure.jpg', 2, '2025-08-26 18:01:39'),
(10, 'Basic Pedicure', 'Foot soak, cuticle care, and nail shaping', '1500.00', 'uploads/mp/basic_pedicure.jpg', 2, '2025-08-26 18:01:39'),
(11, 'Luxury Manicure', 'Manicure with premium scrub and massage', '2000.00', 'uploads/mp/luxury_manicure.jpg', 2, '2025-08-26 18:01:39'),
(12, 'Luxury Pedicure', 'Pedicure with premium scrub and massage', '2500.00', 'uploads/mp/luxury_pedicure.jpg', 2, '2025-08-26 18:01:39'),
(13, 'Gel Nail Polish', 'Long-lasting gel nail polish with shine', '1800.00', 'uploads/mp/gel_polish.jpg', 2, '2025-08-26 18:01:39'),
(14, 'French Manicure', 'Classic French manicure style', '2000.00', 'uploads/mp/french_manicure.jpg', 2, '2025-08-26 18:01:39'),
(15, 'Full Body Wax', 'Complete body waxing with premium wax', '4000.00', 'uploads/mp/full_body_wax.jpg', 2, '2025-08-26 18:01:39'),
(16, 'Arms Wax', 'Smooth arms waxing', '1500.00', 'uploads/mp/arms_wax.jpg', 2, '2025-08-26 18:01:39'),
(17, 'Legs Wax', 'Full legs waxing', '2000.00', 'uploads/mp/legs_wax.jpg', 2, '2025-08-26 18:01:39'),
(18, 'Face Wax', 'Facial hair removal', '1200.00', 'uploads/mp/face_wax.jpg', 2, '2025-08-26 18:01:39'),
(19, 'Basic Facial', 'Cleansing, scrubbing, and face massage', '2000.00', 'uploads/facial/basic_facial.jpg', 3, '2025-08-26 18:01:39'),
(20, 'Whitening Facial', 'Skin whitening facial for glowing skin', '3000.00', 'uploads/facial/whitening_facial.jpg', 3, '2025-08-26 18:01:39'),
(21, 'Anti-Aging Facial', 'Reduces fine lines and rejuvenates skin', '4000.00', 'uploads/facial/anti_aging_facial.jpg', 3, '2025-08-26 18:01:39'),
(22, 'Gold Facial', 'Luxury gold facial for instant glow', '5000.00', 'uploads/facial/gold_facial.jpg', 3, '2025-08-26 18:01:39'),
(23, 'Hydrating Facial', 'Moisturizing facial for dry skin', '3500.00', 'uploads/facial/hydrating_facial.jpg', 3, '2025-08-26 18:01:39');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`category_id`, `category_name`) VALUES
(3, 'Facial'),
(1, 'Hair'),
(2, 'Manicure and Pedicure');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role_id` int(11) DEFAULT 2,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `name`, `email`, `phone`, `role_id`, `created_at`) VALUES
(1, 'Yusra Hameed', 'yusra1@gmail.com', '03124567216', 2, '2025-08-26 17:34:27'),
(2, 'Ayesha Khan', 'ayesha1@gmail.com', '03124567217', 2, '2025-08-26 17:34:27'),
(3, 'Aliya Raza', 'aliya1@gmail.com', '03124567218', 3, '2025-08-26 17:34:47'),
(4, 'Hania Malik', 'hania12@gmail.com', '03124567219', 3, '2025-08-26 17:34:47'),
(5, 'Bisma Hussain', 'bisma10@gmail.com', '03124567220', 3, '2025-08-26 17:34:47'),
(6, 'Farhana Siddiqui', 'farhana1@gmail.com', '03124567221', 3, '2025-08-26 17:34:47'),
(7, 'Nadia Zafar', 'nadia1@gmail.com', '03124567222', 3, '2025-08-26 17:34:47'),
(8, 'Muneeba Shah', 'muneeba1@gmail.com', '03124567223', 3, '2025-08-26 17:34:47'),
(9, 'Komal Asif', 'komal1@gmail.com', '03124567224', 3, '2025-08-26 17:34:47'),
(10, 'Zainab Noor', 'zainab1@gmail.com', '03124567225', 3, '2025-08-26 17:34:47'),
(11, 'Adyesha Qureshi', 'adyesha01@gmail.com', '03124567226', 3, '2025-08-26 17:34:47'),
(12, 'Maria Khan', 'maria1@gmail.com', '03124567227', 3, '2025-08-26 17:34:47'),
(13, 'Uzma Tariq', 'uzma@gmail.com', '03124567228', 3, '2025-08-26 17:34:47'),
(14, 'Hira Saeed', 'hira1@gmail.com', '03124567229', 3, '2025-08-26 17:34:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `uniq_clients_email` (`email`),
  ADD KEY `fk_role_id` (`role_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`inventory_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_purchases`
--
ALTER TABLE `product_purchases`
  ADD PRIMARY KEY (`purchase_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `fk_schedule_appointment` (`appointment_id`),
  ADD KEY `fk_schedule_service` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_purchases`
--
ALTER TABLE `product_purchases`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`);

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `fk_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`);

--
-- Constraints for table `product_purchases`
--
ALTER TABLE `product_purchases`
  ADD CONSTRAINT `product_purchases_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `fk_schedule_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`),
  ADD CONSTRAINT `fk_schedule_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`),
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
