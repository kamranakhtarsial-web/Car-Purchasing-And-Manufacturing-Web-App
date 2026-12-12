SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `car_maintenance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `car_maintenance`;

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `car_make` varchar(40) NOT NULL,
  `car_model` varchar(50) NOT NULL,
  `car_year` int(4) NOT NULL,
  `service_type` varchar(60) NOT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` varchar(25) NOT NULL DEFAULT 'morning',
  `message` text DEFAULT NULL,
  `status` enum('pending','confirmed','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `inquiries` (`id`, `name`, `email`, `phone`, `car_make`, `car_model`, `car_year`, `service_type`, `preferred_date`, `preferred_time`, `message`, `status`, `created_at`) VALUES
(1, 'Rafay Mehdi', 'rafay.mehdi@example.pk', '0303-7465512', 'Suzuki', 'Cultus VXL', 2023, 'Oil Change', '2026-12-18', 'morning', 'Synthetic 5W-30 oil change and filter inspection requested.', 'confirmed', '2026-12-10 09:25:03'),
(2, 'Ayesha Khan', 'ayesha.khan@example.pk', '0321-5558901', 'Toyota', 'Corolla Altis', 2022, 'Brake Inspection', '2026-12-20', 'afternoon', 'Front brake pads squeaking on low speed braking.', 'pending', '2026-12-11 11:40:00'),
(3, 'Bilal Ahmed', 'bilal.ahmed@example.pk', '0333-9123456', 'Honda', 'Civic RS', 2024, 'Engine Tune-up', '2026-12-15', 'morning', 'Scheduled 20,000 km inspection and wheel alignment.', 'completed', '2026-12-09 08:15:00');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$12$43SnsW9JgJMRmFyfmsAFG.sGcINK3Y0fmYwZZbWitAqXN2rQNoUh.');

COMMIT;
