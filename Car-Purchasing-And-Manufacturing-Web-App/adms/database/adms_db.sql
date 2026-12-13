SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `adms_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `adms_db`;

DROP TABLE IF EXISTS `transaction_list`;
DROP TABLE IF EXISTS `vehicle_list`;
DROP TABLE IF EXISTS `model_list`;
DROP TABLE IF EXISTS `brand_list`;
DROP TABLE IF EXISTS `car_type_list`;
DROP TABLE IF EXISTS `system_info`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `brand_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `brand_list` (`id`, `name`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 'Mercedes-Benz', 1, 0, '2022-06-02 08:55:33', '2026-12-12 10:00:00'),
(2, 'Toyota', 1, 0, '2022-06-02 08:55:47', '2022-06-02 08:55:47'),
(3, 'Ford', 1, 0, '2022-06-02 08:56:01', '2022-06-02 08:56:01'),
(4, 'Hyundai', 1, 0, '2022-06-02 08:56:49', '2022-06-02 08:56:49'),
(5, 'Suzuki', 1, 0, '2022-06-02 08:56:54', '2026-12-12 12:00:00'),
(6, 'Honda', 1, 0, '2022-06-02 08:57:05', '2022-06-02 08:57:05'),
(7, 'Nissan', 1, 0, '2022-06-02 08:58:03', '2022-06-02 08:58:03'),
(8, 'Kia', 1, 0, '2022-06-02 08:58:15', '2026-12-12 12:00:00'),
(9, 'Volkswagen', 1, 0, '2022-06-02 08:58:22', '2022-06-02 08:58:22'),
(10, 'Volvo', 1, 0, '2022-06-02 08:58:30', '2022-06-02 08:58:30'),
(11, 'Audi', 1, 0, '2022-06-02 08:58:39', '2022-06-02 08:58:39'),
(12, 'Land Rover', 1, 0, '2022-06-02 08:58:54', '2022-06-02 08:58:54'),
(13, 'Rolls Royce', 1, 0, '2022-06-02 08:59:18', '2022-06-02 08:59:18'),
(14, 'Bugatti', 1, 0, '2022-06-02 08:59:27', '2026-12-12 10:00:00'),
(15, 'Porsche', 1, 0, '2022-06-02 08:59:40', '2022-06-02 08:59:40'),
(16, 'BMW', 1, 0, '2022-06-02 08:59:49', '2022-06-02 08:59:49'),
(17, 'Tesla', 1, 0, '2022-06-02 08:59:58', '2022-06-02 08:59:58');

CREATE TABLE `car_type_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `car_type_list` (`id`, `name`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 'Sedan', 1, 0, '2022-06-02 09:13:24', '2022-06-02 09:13:24'),
(2, 'Coupe', 1, 0, '2022-06-02 09:13:51', '2022-06-02 09:13:51'),
(3, 'Sports', 1, 0, '2022-06-02 09:14:00', '2022-06-02 09:14:00'),
(4, 'Station Wagon', 1, 0, '2022-06-02 09:14:28', '2022-06-02 09:14:28'),
(5, 'Hatchback', 1, 0, '2022-06-02 09:14:42', '2022-06-02 09:14:42'),
(6, 'Sports-Utility Vehicle (SUV)', 1, 0, '2022-06-02 09:15:13', '2022-06-02 09:15:13'),
(7, 'Minivan', 1, 0, '2022-06-02 09:15:25', '2022-06-02 09:15:25'),
(8, 'Pickup Truck', 1, 0, '2022-06-02 09:15:43', '2022-06-02 09:15:43'),
(9, 'Electric Vehicle (EV)', 1, 0, '2026-12-12 10:00:00', '2026-12-12 10:00:00');

CREATE TABLE `model_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `brand_id` int(30) NOT NULL,
  `model` varchar(180) NOT NULL,
  `engine_type` varchar(120) NOT NULL,
  `transmission_type` varchar(120) NOT NULL,
  `car_type_id` int(30) NOT NULL,
  `technology` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `model_year` int(4) NOT NULL DEFAULT 2025,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `brand_id` (`brand_id`),
  KEY `car_type_id` (`car_type_id`),
  CONSTRAINT `brand_id_fk_ml` FOREIGN KEY (`brand_id`) REFERENCES `brand_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `car_type_id_fk_ml` FOREIGN KEY (`car_type_id`) REFERENCES `car_type_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `model_list` (`id`, `brand_id`, `model`, `engine_type`, `transmission_type`, `car_type_id`, `technology`, `image_path`, `model_year`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 2, 'Corolla Altis Grande 1.8', '1800cc Petrol Dual VVT-i', '7-Speed CVT Automatic', 1, 'Toyota Safety Sense, 9-inch Infotainment, Push Start, Cruise Control', 'assets/images/toyota-corolla.jpg', 2025, 1, 0, '2025-06-02 09:49:08', '2026-12-12 10:00:00'),
(2, 2, 'Fortuner G 2.7 VVTi', '2700cc Petrol', '6-Speed Automatic', 6, 'Paddle Shifters, Rear Camera, Dual-Zone Climate, Hill Assist', 'assets/images/toyota-fortuner.jpg', 2025, 1, 0, '2025-06-02 09:52:44', '2026-12-12 10:00:00'),
(3, 6, 'Civic RS 1.5L Turbo', '1500cc Petrol VTEC Turbo', 'CVT Automatic', 1, 'Honda Sensing ADAS, Bose Audio, Wireless Charging, LaneWatch', 'assets/images/honda-civic.jpg', 2025, 1, 0, '2025-06-08 11:20:00', '2026-12-12 10:00:00'),
(4, 16, 'i8 Plug-In Hybrid', '1500cc Hybrid + eDrive', '6-Speed Steptronic AWD', 3, 'Carbon-Fiber Reinforced Body, Laserlight Headlamps, Head-Up Display', 'assets/images/bmw-i8.jpg', 2024, 1, 0, '2025-06-08 11:23:12', '2026-12-12 10:00:00'),
(5, 1, 'GLC 300 4MATIC', '2000cc Mild Hybrid', '9G-TRONIC Automatic', 6, 'MBUX Touchscreen, Burmester 3D Sound, Adaptive Air Suspension', 'assets/images/mercedes-glc.jpg', 2025, 1, 0, '2026-01-14 09:30:00', '2026-12-12 10:00:00'),
(6, 17, 'Model 3 Long Range', 'Dual Motor Electric AWD', 'Single-Speed Direct Drive', 9, 'Autopilot Hardware 4, 15.4-inch Display, OTA Updates, 540 km Range', 'assets/images/tesla-model3.jpg', 2025, 1, 0, '2026-03-10 14:15:00', '2026-12-12 10:00:00'),
(7, 3, 'Mustang GT 5.0L V8', '5000cc Petrol V8', '10-Speed Automatic', 2, 'Active Valve Performance Exhaust, MagneRide Damping, Track Apps', 'assets/images/ford-mustang.jpg', 2024, 1, 0, '2026-05-18 16:00:00', '2026-12-12 10:00:00'),
(8, 5, 'Cultus VXL 1.0', '998cc Petrol K10B', '5-Speed Manual', 5, 'ABS Braking, Dual Airbags, Keyless Entry, Power Windows', 'assets/images/toyota-corolla.jpg', 2025, 1, 0, '2026-06-18 16:00:00', '2026-12-12 12:00:00'),
(9, 2, 'Yaris ATIV X 1.5', '1496cc Petrol Dual VVT-i', 'CVT Automatic', 1, 'Smart Entry, Auto Climate Control, Eco Idle, Hill Start Assist', 'assets/images/honda-civic.jpg', 2025, 1, 0, '2026-07-18 16:00:00', '2026-12-12 12:00:00'),
(10, 4, 'Tucson AWD Ultimate', '1999cc Petrol MPI', '6-Speed Automatic', 6, 'Panoramic Sunroof, Blind Spot Monitor, Wireless Charger, Smart Tailgate', 'assets/images/mercedes-glc.jpg', 2025, 1, 0, '2026-08-18 16:00:00', '2026-12-12 12:00:00');

CREATE TABLE `system_info` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `meta_field` varchar(120) NOT NULL,
  `meta_value` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'AutoHub — Car Purchasing & Manufacturing System'),
(6, 'short_name', 'AutoHub ADMS'),
(11, 'logo', 'uploads/logo.png'),
(13, 'user_avatar', 'uploads/avatars/1.png'),
(14, 'cover', 'uploads/cover.png'),
(17, 'phone', '+923246206023'),
(18, 'mobile', '+923246206023'),
(19, 'email', 'kamranakhtarsial@gmail.com'),
(20, 'address', 'Lahore, Pakistan'),
(21, 'owner_name', 'Kamran Akhtar');

CREATE TABLE `users` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Kamran', '', 'Akhtar', 'admin', '0192023a7bbd73250516f069df18b500', 'uploads/avatars/1.png', NULL, 1, '2021-01-20 14:02:37', '2026-12-12 12:00:00'),
(7, 'Kamran', '', 'Sial', 'ksial', '1254737c076cf867dc53d60a0364f38e', 'uploads/avatars/7.png', NULL, 2, '2022-05-26 11:04:16', '2026-12-12 10:00:00');

CREATE TABLE `vehicle_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `model_id` int(30) NOT NULL,
  `mv_number` varchar(100) NOT NULL,
  `plate_number` varchar(100) NOT NULL,
  `variant` varchar(150) NOT NULL,
  `mileage` varchar(20) NOT NULL,
  `engine_number` varchar(100) NOT NULL,
  `chasis_number` varchar(100) NOT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `model_id` (`model_id`),
  CONSTRAINT `model_id_fk_vl` FOREIGN KEY (`model_id`) REFERENCES `model_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `vehicle_list` (`id`, `model_id`, `mv_number`, `plate_number`, `variant`, `mileage`, `engine_number`, `chasis_number`, `price`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 8, 'MV-LHR-3102', 'LEH-25-2090', 'Solid White — VXL', '8500', 'K10B-441092', 'MA3EUA-221045', 3950000.00, 0, 0, '2026-10-01 09:10:00', '2026-12-12 12:00:00'),
(2, 9, 'MV-LHR-4520', 'LEA-25-5820', 'Attitude White — 1.5 CVT', '4200', '2NR-7712091', 'NSP151-884120', 5850000.00, 0, 0, '2026-10-10 10:15:00', '2026-12-12 12:00:00'),
(3, 1, 'MV-LHR-8821', 'LEA-25-4410', 'Super White — X Package', '1200', '2ZR-9941201', 'NZE170-8834120', 7550000.00, 0, 0, '2026-10-18 10:52:13', '2026-12-12 10:00:00'),
(4, 10, 'MV-LHR-6190', 'LEC-25-8850', 'Polar White — AWD Ultimate', '3100', 'G4NA-884120', 'KMHJ38-990214', 8850000.00, 0, 0, '2026-10-25 11:20:00', '2026-12-12 12:00:00'),
(5, 3, 'MV-LHR-7150', 'LEB-25-7723', 'Sonic Grey Pearl', '3400', 'L15B-7741209', 'FE165-3301948', 9890000.00, 0, 0, '2026-11-02 09:15:00', '2026-12-12 10:00:00'),
(6, 2, 'MV-ISB-4092', 'ICT-25-9012', 'Attitude Black Metallic', '500', '2TR-4410982', 'TGN156-7712045', 14500000.00, 0, 0, '2026-11-12 11:30:00', '2026-12-12 12:00:00'),
(7, 6, 'MV-ISB-5501', 'EV-25-3030', 'Deep Blue Metallic AWD', '1850', 'TSL-DUAL-9921', '5YJ3E1-8839201', 16500000.00, 0, 0, '2026-11-20 16:40:00', '2026-12-12 10:00:00'),
(8, 5, 'MV-KHI-3319', 'KHI-25-6014', 'High-Tech Silver 4MATIC', '4800', 'M254-8821904', 'W1N254-9901823', 24800000.00, 0, 0, '2026-11-28 14:20:00', '2026-12-12 10:00:00'),
(9, 4, 'MV-LHR-1102', 'LEM-24-8900', 'Crystal White Pearl', '9500', 'B38K15-78991', 'WBY2Z2-8990123', 34500000.00, 1, 0, '2026-12-01 11:24:32', '2026-12-12 10:00:00'),
(10, 1, 'MV-MLT-2284', 'MNA-24-1180', 'Silver Metallic', '15879', '2ZR-7895462', 'NZE170-5646897', 6950000.00, 1, 0, '2026-12-05 10:58:04', '2026-12-12 10:00:00');

CREATE TABLE `transaction_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(30) NOT NULL,
  `agent_name` varchar(180) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `sex` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `contact` varchar(50) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `vehicle_id` (`vehicle_id`),
  CONSTRAINT `vehicle_id` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `transaction_list` (`id`, `vehicle_id`, `agent_name`, `firstname`, `middlename`, `lastname`, `sex`, `dob`, `contact`, `email`, `address`, `date_created`, `date_updated`) VALUES
(1, 9, 'Kamran Akhtar', 'Hamza', '', 'Tariq', 'Male', '1995-02-01', '+923246206023', 'hamza.tariq@example.pk', 'Gulberg III, Lahore, Pakistan', '2026-12-12 10:25:18', '2026-12-12 12:00:00'),
(2, 10, 'Kamran Akhtar', 'Zainab', 'A', 'Malik', 'Female', '1997-06-23', '0321-4567890', 'zainab.malik@example.pk', 'Model Town, Lahore, Pakistan', '2026-12-06 13:40:37', '2026-12-12 12:00:00');

COMMIT;
