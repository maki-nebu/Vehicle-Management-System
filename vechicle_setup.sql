
DROP DATABASE IF EXISTS `last`;
CREATE DATABASE `last`;
USE `last`;

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image` longblob,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `company_name`, `created_at`, `updated_at`, `image`) VALUES
(1, 'Selam', 'selam@gmail.com', '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', 'ITDSE', '2025-11-21 15:56:40', '2025-11-21 15:56:40', NULL);

DROP TABLE IF EXISTS `bureaus`;
CREATE TABLE IF NOT EXISTS `bureaus` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cars`;
CREATE TABLE IF NOT EXISTS `cars` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plate_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int NOT NULL DEFAULT '4',
  `fuel_capacity` int NOT NULL,
  `fuel_consumption` decimal(5,2) NOT NULL,
  `mileage` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `maintenance_status` enum('none','scheduled','in_progress') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cars_plate_number_unique` (`plate_number`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cars` (`id`, `name`, `plate_number`, `type`, `capacity`, `fuel_capacity`, `fuel_consumption`, `mileage`, `is_active`, `is_available`, `maintenance_status`, `image`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Toyota Corolla', 'AA-12345', 'Sedan', 4, 50, 15.50, 12000, 1, 1, 'none', 'img/ford2.jpg', 'Regular service due soon', '2025-11-27 18:42:33', '2025-11-27 18:42:33'),
(2, 'Ford Ranger', 'BB-67890', 'Pickup', 4, 80, 10.20, 45000, 1, 1, 'none', 'img/ford.jpg', 'Used for field work', '2025-11-27 18:42:33', '2025-11-27 18:42:33'),
(3, 'Nissan Patrol', 'CC-54321', 'SUV', 4, 90, 8.50, 85000, 1, 0, 'in_progress', 'img/ford2.jpg', 'Currently in maintenance for brake replacement', '2025-11-27 18:42:33', '2025-11-27 18:42:33');

DROP TABLE IF EXISTS `company_requests`;
CREATE TABLE IF NOT EXISTS `company_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) NOT NULL,
  `company_email` varchar(255) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `auth_photo` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `company_requests` (`id`, `company_name`, `company_email`, `admin_name`, `auth_photo`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ITDS Innovation', 'Itds@gmail.come', 'yehnatfanta teshome', '1763972158.png', 'Pending', '2025-11-24 05:15:58', '2025-11-24 05:15:58');

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE IF NOT EXISTS `complaints` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `complainer_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `complainer_id` bigint UNSIGNED NOT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','in_progress','resolved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `priority` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaints_complainer_type_complainer_id_index` (`complainer_type`,`complainer_id`),
  KEY `complaints_department_id_foreign` (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `complaint_replies`;
CREATE TABLE IF NOT EXISTS `complaint_replies` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `replier_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `replier_id` bigint UNSIGNED NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_replies_complaint_id_foreign` (`complaint_id`),
  KEY `complaint_replies_replier_type_replier_id_index` (`replier_type`,`replier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `departments` (`id`, `name`, `company_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'wyeueuir', 'ITDSE', 'sulfyuej', '2025-12-03 13:37:04', '2025-12-03 13:37:04');

DROP TABLE IF EXISTS `department_head`;
CREATE TABLE IF NOT EXISTS `department_head` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) NOT NULL,
  `employee_number` int UNSIGNED DEFAULT '0',
  `department` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `department_head` (`id`, `name`, `email`, `password`, `profile_photo`, `company_name`, `employee_number`, `department`, `created_at`, `updated_at`) VALUES
(1, 'maki', 'maki@gmail.com', '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', NULL, 'ITDSE', 0, 'Electric', '2025-11-22 07:54:07', '2025-12-04 06:56:02'),
(2, 'selamawit', 'selamawitteshome18@gmail.com', '$2y$10$fetbydEge2gesiEBkyU5oeKBr/2YhvfNzaJu0q9Bio2Xp4PfLuyme', 'profiles/department_heads/iHLywrHyuFmG2QDwb7agDvmq2YF3qXfHIKOMRzQI.jpg', 'ITDSE', 0, 'IT', '2025-11-25 05:41:58', '2025-12-04 06:56:02');

DROP TABLE IF EXISTS `directors`;
CREATE TABLE IF NOT EXISTS `directors` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `director_name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `director_work` varchar(255) NOT NULL,
  `car_name` varchar(255) DEFAULT NULL,
  `plate_number` varchar(50) DEFAULT NULL,
  `car_type` varchar(100) DEFAULT NULL,
  `driver_name` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) NOT NULL,
  `status` enum('accepted','on_process') DEFAULT 'on_process',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image` longblob,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `directors` (`id`, `director_name`, `email`, `password`, `director_work`, `car_name`, `plate_number`, `car_type`, `driver_name`, `company_name`, `status`, `created_at`, `updated_at`, `image`) VALUES
(1, 'beti', 'beti@gmail.com', '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', 'Operations', 'Toyota Corolla', 'ABC-123', 'Sedan', 'bekele', 'ITDSE', 'on_process', '2025-11-21 16:31:25', '2025-11-21 16:31:25', NULL);

DROP TABLE IF EXISTS `drivers`;
CREATE TABLE IF NOT EXISTS `drivers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `company_name` varchar(255) NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image` longblob,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `drivers` (`id`, `name`, `email`, `password`, `phone`, `license_number`, `company_name`, `available`, `created_at`, `updated_at`, `image`) VALUES
(1, 'John', 'joni@gmail.com', '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', '0912345678', 'DL123456', 'ITDSE', 1, '2025-11-22 07:25:39', '2025-11-22 07:25:39', 'img/testimonial-3.jpg');

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `company_id` bigint DEFAULT NULL,
  `image` longblob,
  `bureau_name` varchar(255) DEFAULT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `responsibility_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `employees_department_id_foreign` (`department_id`),
  KEY `employees_responsibility_id_foreign` (`responsibility_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `employees` (`id`, `name`, `email`, `position`, `company_name`, `department`, `profile_photo`, `password`, `created_at`, `updated_at`, `company_id`, `image`, `bureau_name`, `department_id`, `phone`, `address`, `responsibility_id`) VALUES
(1, 'maki', 'maki@gmail.com', 'employee', 'ITDSE', 'IT', 'profile_photos/7VTp7nnzjz5CdgxbQdZNwSBHhX1oVM6wBCPfFE4G.webp', '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', '2025-12-04 03:00:58', '2025-12-04 04:07:03', NULL, NULL, 'ITDSE', NULL, '+251989445566', 'nazret', NULL),
(2, 'maki nebyu', 'makida@gmail.com', 'employee', 'ITDSE', 'IT', NULL, '$2y$10$pRuPlnV8TYsYM.XCLPNqo.tLBN6EhgS.7.t7Q4IXQfrdTBUXHs0w.', '2025-12-04 03:41:58', '2025-12-04 03:41:58', NULL, NULL, 'ITDES', NULL, '+251989790986', NULL, NULL),
(3, 'Selamawit', 'selam@gmail.com', 'manager', 'ITDSE', 'IT', 'profile_photos/Xv9hhzbxNTe1Gs1e5q82XPcBYhdDMlGwPVBhrWOm.webp', '$2y$10$F/TCAx49aRk4OMh1avp/NuVf9wY4vFgm/LWKgMBvehHcPxPednsYW', '2025-12-04 04:06:22', '2025-12-04 04:06:22', NULL, NULL, 'ITDSE', NULL, '+251931094269', 'sheno', NULL);

DROP TABLE IF EXISTS `employee_requests`;
CREATE TABLE IF NOT EXISTS `employee_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_id` bigint UNSIGNED NOT NULL,
  `start_location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passengers` int NOT NULL DEFAULT '1',
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `status` enum('pending','approved','rejected','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `dept_head_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `dept_head_id` bigint UNSIGNED DEFAULT NULL,
  `dept_head_approved_at` timestamp NULL DEFAULT NULL,
  `dept_head_rejected_at` timestamp NULL DEFAULT NULL,
  `dept_head_rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `trip_status` enum('scheduled','started','finished') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `trip_start_time` timestamp NULL DEFAULT NULL,
  `trip_end_time` timestamp NULL DEFAULT NULL,
  `initial_fuel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fuel_waste` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `employee_requests` (`id`, `employee_id`, `start_location`, `end_location`, `purpose`, `passengers`, `start_at`, `end_at`, `status`, `dept_head_status`, `dept_head_id`, `dept_head_approved_at`, `dept_head_rejected_at`, `dept_head_rejection_reason`, `vehicle_id`, `driver_id`, `notes`, `trip_status`, `trip_start_time`, `trip_end_time`, `initial_fuel`, `fuel_waste`, `created_at`, `updated_at`) VALUES
(1, 1, 'dmjndj', 'dddtrfyhudjkhuof', 'kdkkkkkkkkkkkkkkkkkkkkkk', 1, '2025-12-12 19:52:00', '2025-12-26 19:57:00', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'scheduled', NULL, NULL, NULL, NULL, '2025-12-06 13:57:58', '2025-12-06 13:57:58'),
(2, 1, 'ejhedjwewwe', 'ggggggggggggggggg', 'sdgjstfuw', 1, '2025-12-06 19:58:00', '2025-12-26 19:58:00', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'scheduled', NULL, NULL, NULL, NULL, '2025-12-06 13:58:42', '2025-12-06 13:58:42');

DROP TABLE IF EXISTS `fuel_actors`;
CREATE TABLE IF NOT EXISTS `fuel_actors` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `image` longblob,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `fuel_actors` (`id`, `name`, `email`, `password`, `company_name`, `created_at`, `updated_at`, `image`) VALUES
(1, 'Beti', 'betel@gmail.com', '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', 'ITDSE', '2025-12-08 20:54:04', '2025-12-08 20:54:04', NULL);

DROP TABLE IF EXISTS `fuel_card_pickups`;
CREATE TABLE IF NOT EXISTS `fuel_card_pickups` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `submitter_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `card_amount` decimal(10, 2) NOT NULL,
  `received_confirmation` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('pending', 'approved', 'rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_id` bigint UNSIGNED DEFAULT NULL,
  `director_id` bigint UNSIGNED DEFAULT NULL,
  `director_notes` text COLLATE utf8mb4_unicode_ci,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fuel_card_pickups_code_unique` (`code`),
  KEY `fuel_card_pickups_admin_id_foreign` (`admin_id`),
  KEY `fuel_card_pickups_director_id_foreign` (`director_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `fuel_card_pickups` (`id`, `code`, `submitter_name`, `card_amount`, `received_confirmation`, `status`, `admin_id`, `director_id`, `director_notes`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 'FC-2024-001', 'John Doe', 5000.00, 1, 'pending', 1, 1, NULL, NULL, '2025-12-13 21:50:00', '2025-12-13 21:50:00'),
(2, 'FC-2024-002', 'Jane Smith', 3000.00, 1, 'approved', 1, 1, 'Approved for urgent needs', '2025-12-13 21:50:00', '2025-12-13 21:50:00', '2025-12-13 21:50:00');

DROP TABLE IF EXISTS `fuel_requests`;
CREATE TABLE IF NOT EXISTS `fuel_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `vehicle_request_id` bigint UNSIGNED DEFAULT NULL,
  `employee_id` bigint UNSIGNED DEFAULT NULL,
  `car_id` bigint UNSIGNED DEFAULT NULL,
  `liters_requested` int NOT NULL,
  `liters_given` decimal(8,2) DEFAULT NULL,
  `reason` text,
  `current_fuel_level` decimal(5,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `approved_date` timestamp NULL DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `fuel_given_date` datetime DEFAULT NULL,
  `fuel_actor_accepted_at` datetime DEFAULT NULL,
  `assigned_by` bigint UNSIGNED DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `logs`;
CREATE TABLE IF NOT EXISTS `logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `logs` (`id`, `action`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Contact settings updated', 1, '2025-11-29 09:38:08', '2025-11-29 09:38:08'),
(2, 'Contact settings updated', 1, '2025-11-29 10:24:18', '2025-11-29 10:24:18');

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2025_11_27_000000_update_settings_table_counters', 1),
(3, 'create_cars_table', 2),
(4, '2025_11_27_000001_add_no_social_to_settings_table', 3),
(5, '2025_11_28_000000_create_visibility_table', 4),
(6, '2025_11_28_080827_add_company_name_to_settings_table', 5),
(7, '2025_11_28_090000_create_bureaus_table', 6),
(8, '2025_11_28_100000_create_vehicle_requests_table', 7),
(9, '2025_11_28_162751_add_trip_details_to_vehicle_requests_table', 7),
(10, 'create_company_requests', 7),
(11, '2025_11_28_203000_add_dept_head_to_vehicle_requests', 8),
(12, 'create_department_heads_table', 9),
(13, '2025_11_29_000000_create_logs_table', 10),
(14, 'create_directors_table', 11),
(15, 'create_drivers_table', 12),
(16, 'create_employees_table', 12),
(17, 'create_fuel_actors_table', 12),
(18, 'create_fuel_requests_table', 13),
(19, '2025_12_01_080014_add_profile_photo_to_department_head_table', 14),
(20, '2025_12_01_084837_make_employee_id_nullable_in_vehicle_requests_table', 15),
(21, '2025_12_01_160000_add_employee_details', 16),
(22, '2025_12_02_200000_create_responsibilities_table', 16),
(23, 'create_vehicles_table', 16),
(24, '2025_12_03_160629_add_description_to_departments_table', 17),
(25, '2025_12_04_055305_add_details_to_employees_table', 17),
(26, '2025_12_04_063300_add_position_to_employees_table', 18),
(27, '2025_12_04_073800_add_destination_to_vehicle_requests_table', 18),
(28, '2025_12_04_092514_add_dept_head_status_columns_to_vehicle_requests_table', 18),
(29, '2025_12_04_200000_add_driver_id_to_fuel_requests', 19),
(30, '2025_12_06_092010_create_employee_requests_table', 20),
(31, '2025_12_06_092042_remove_employee_columns_from_vehicle_requests_table', 21),
(32, '2025_12_06_120000_add_passenger_details_to_tables', 22),
(33, '2025_12_06_130000_create_complaints_table', 23),
(34, '2025_12_06_130001_create_complaint_replies_table', 23),
(35, '2025_12_06_140000_create_notifications_table', 24),
(36, '2025_12_07_230000_add_profile_photo_to_super_admins_table', 24),
(37, '2025_12_08_205500_add_director_columns_to_vehicle_requests_table', 25),
(38, '2024_12_09_000000_add_receipt_to_fuel_requests', 26),
(39, '2024_01_15_create_fuel_card_pickups_table', 27);

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `type` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 1, 'new_employee_request', 'New vehicle request from maki', 0, '2025-12-06 13:57:58', '2025-12-06 13:57:58'),
(2, 2, 'new_employee_request', 'New vehicle request from maki', 1, '2025-12-06 13:57:58', '2025-12-06 13:58:07'),
(3, 1, 'new_employee_request', 'New vehicle request from maki', 0, '2025-12-06 13:58:43', '2025-12-06 13:58:43'),
(4, 2, 'new_employee_request', 'New vehicle request from maki', 1, '2025-12-06 13:58:43', '2025-12-06 13:58:59');

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `receive_requests`;
CREATE TABLE IF NOT EXISTS `receive_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_id` bigint UNSIGNED DEFAULT NULL,
  `item_name` varchar(200) NOT NULL,
  `quantity` int NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `department_head_id` bigint UNSIGNED DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `reports`;
CREATE TABLE IF NOT EXISTS `reports` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `file_path` varchar(255) DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `responsibilities`;
CREATE TABLE IF NOT EXISTS `responsibilities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `siteTitle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `SiteMoto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_transparent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_white` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_footer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keywords` text COLLATE utf8mb4_unicode_ci,
  `sitedescription` text COLLATE utf8mb4_unicode_ci,
  `no_technicians` int DEFAULT '0',
  `no_clients` int DEFAULT '0',
  `no_projects` int DEFAULT '0',
  `no_experience` int DEFAULT '0',
  `no_social` int DEFAULT '0',
  `footer_note` text COLLATE utf8mb4_unicode_ci,
  `contact_note` text COLLATE utf8mb4_unicode_ci,
  `about_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_note` text COLLATE utf8mb4_unicode_ci,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `objectives` text COLLATE utf8mb4_unicode_ci,
  `values` text COLLATE utf8mb4_unicode_ci,
  `focuses` text COLLATE utf8mb4_unicode_ci,
  `footer_note_am` text COLLATE utf8mb4_unicode_ci,
  `contact_note_am` text COLLATE utf8mb4_unicode_ci,
  `about_note_am` text COLLATE utf8mb4_unicode_ci,
  `vision_am` text COLLATE utf8mb4_unicode_ci,
  `mission_am` text COLLATE utf8mb4_unicode_ci,
  `objectives_am` text COLLATE utf8mb4_unicode_ci,
  `values_am` text COLLATE utf8mb4_unicode_ci,
  `focuses_am` text COLLATE utf8mb4_unicode_ci,
  `footer_note_or` text COLLATE utf8mb4_unicode_ci,
  `contact_note_or` text COLLATE utf8mb4_unicode_ci,
  `about_note_or` text COLLATE utf8mb4_unicode_ci,
  `vision_or` text COLLATE utf8mb4_unicode_ci,
  `mission_or` text COLLATE utf8mb4_unicode_ci,
  `objectives_or` text COLLATE utf8mb4_unicode_ci,
  `values_or` text COLLATE utf8mb4_unicode_ci,
  `focuses_or` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emailNoReply` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emailInfo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_map` text COLLATE utf8mb4_unicode_ci,
  `about_us` text COLLATE utf8mb4_unicode_ci,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telegram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`id`, `company_name`, `siteTitle`, `SiteMoto`, `logo_transparent`, `logo_white`, `logo_footer`, `favicon`, `keywords`, `sitedescription`, `no_technicians`, `no_clients`, `no_projects`, `no_experience`, `no_social`, `footer_note`, `contact_note`, `about_image`, `about_note`, `vision`, `mission`, `objectives`, `values`, `focuses`, `footer_note_am`, `contact_note_am`, `about_note_am`, `vision_am`, `mission_am`, `objectives_am`, `values_am`, `focuses_am`, `footer_note_or`, `contact_note_or`, `about_note_or`, `vision_or`, `mission_or`, `objectives_or`, `values_or`, `focuses_or`, `phone`, `emailNoReply`, `emailInfo`, `google_map`, `about_us`, `facebook`, `instagram`, `youtube`, `telegram`, `twitter`, `whatsapp`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'My Company', 'Vehicle Management System', 'Efficient Fleet Management', NULL, NULL, NULL, NULL, 'vehicle, management, system, fleet', 'A comprehensive vehicle management system.', 0, 0, 0, 0, 0, 'All rights reserved.', 'Contact us for more info.', NULL, 'About our company.', 'To be the best.', 'To serve our clients.', 'Efficiency and reliability.', 'Integrity, Innovation.', 'Customer satisfaction.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '+251956564545', 'selamawitteshome18@gmail.com', 'itds123@gmail.com', '<iframe src=\"https://www.google.com/maps/embed?pb=...\" width=\"100%\" height=\"400\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\"></iframe>', NULL, 'facebook', 'instagram', 'youtube', 'telegram', 'twitter', 'whatsapp', '2025-11-29 09:35:51', '2025-11-29 10:24:18', NULL);

DROP TABLE IF EXISTS `statuses`;
CREATE TABLE IF NOT EXISTS `statuses` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `company_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `super_admins`;
CREATE TABLE IF NOT EXISTS `super_admins` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `company_id` bigint DEFAULT NULL,
  `image` longblob,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `super_admins` (`id`, `name`, `email`, `profile_photo`, `password`, `created_at`, `updated_at`, `company_id`, `image`) VALUES
(1, 'super', 'super@gmail.com', NULL, '$2b$12$I8TNOl48cpIij4iXTDbmgu/baCHcMwNk..tTraIqEJO3cg9LFSOgG', NULL, NULL, NULL, NULL);

DROP TABLE IF EXISTS `vehicles`;
CREATE TABLE IF NOT EXISTS `vehicles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `bureau_id` bigint UNSIGNED NOT NULL,
  `plate` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `make` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `fuel_level` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vehicles_plate_unique` (`plate`),
  KEY `vehicles_bureau_id_foreign` (`bureau_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `vehicle_requests`;
CREATE TABLE IF NOT EXISTS `vehicle_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passengers` int NOT NULL DEFAULT '1',
  `start_at` datetime NOT NULL,
  `end_at` datetime DEFAULT NULL,
  `status` enum('pending','approved','rejected','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `director_id` bigint UNSIGNED DEFAULT NULL,
  `director_accepted` tinyint(1) NOT NULL DEFAULT '0',
  `director_accepted_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `start_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `initial_fuel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trip_start_time` timestamp NULL DEFAULT NULL,
  `trip_end_time` timestamp NULL DEFAULT NULL,
  `fuel_waste` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trip_status` enum('scheduled','started','finished') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `department_head_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_requests_department_head_id_foreign` (`department_head_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vehicle_requests` (`id`, `destination`, `purpose`, `passengers`, `start_at`, `end_at`, `status`, `vehicle_id`, `driver_id`, `director_id`, `director_accepted`, `director_accepted_at`, `notes`, `created_at`, `updated_at`, `start_location`, `end_location`, `initial_fuel`, `trip_start_time`, `trip_end_time`, `fuel_waste`, `trip_status`, `department_head_id`) VALUES
(1, NULL, 'rtg34', 1, '2025-12-03 14:35:00', '2026-01-03 13:36:00', 'approved', 1, 1, NULL, 0, NULL, 'fsdftes', '2025-12-03 15:36:11', '2025-12-03 15:37:12', 'ert', 'er', NULL, NULL, NULL, NULL, 'scheduled', 2),
(4, NULL, 'for vacation', 1, '2025-12-06 17:55:00', '2025-12-20 15:55:00', 'approved', NULL, 1, NULL, 0, NULL, 'fyfkifu', '2025-12-05 09:59:10', '2025-12-05 10:30:24', 'hjvj', 'hfu', NULL, NULL, NULL, NULL, 'scheduled', 2),
(6, NULL, 'sshujp[[', 1, '2025-12-06 16:31:00', '2025-12-20 16:31:00', 'pending', NULL, NULL, NULL, 0, NULL, NULL, '2025-12-05 10:31:15', '2025-12-05 10:31:15', 'ruriri', 'sjyguf', NULL, NULL, NULL, NULL, 'scheduled', 2);

DROP TABLE IF EXISTS `visibilities`;
CREATE TABLE IF NOT EXISTS `visibilities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `home_counters` tinyint(1) NOT NULL DEFAULT '0',
  `home_departments` tinyint(1) NOT NULL DEFAULT '0',
  `home_directorates` tinyint(1) NOT NULL DEFAULT '0',
  `home_events` tinyint(1) NOT NULL DEFAULT '0',
  `home_services` tinyint(1) NOT NULL DEFAULT '0',
  `home_head` tinyint(1) NOT NULL DEFAULT '0',
  `home_testimony` tinyint(1) NOT NULL DEFAULT '0',
  `home_news` tinyint(1) NOT NULL DEFAULT '0',
  `home_popup` tinyint(1) NOT NULL DEFAULT '0',
  `home_gallery` tinyint(1) NOT NULL DEFAULT '0',
  `home_mission` tinyint(1) NOT NULL DEFAULT '0',
  `home_app` tinyint(1) NOT NULL DEFAULT '0',
  `home_address` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visibilities_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `visibilities` (`id`, `home_counters`, `home_departments`, `home_directorates`, `home_events`, `home_services`, `home_head`, `home_testimony`, `home_news`, `home_popup`, `home_gallery`, `home_mission`, `home_app`, `home_address`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-11-27 21:34:36', '2025-11-27 21:34:36', NULL);

ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

ALTER TABLE `complaint_replies`
  ADD CONSTRAINT `complaint_replies_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE;

ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_bureau_id_foreign` FOREIGN KEY (`bureau_id`) REFERENCES `bureaus` (`id`) ON DELETE CASCADE;

ALTER TABLE `vehicle_requests`
  ADD CONSTRAINT `vehicle_requests_department_head_id_foreign` FOREIGN KEY (`department_head_id`) REFERENCES `department_head` (`id`) ON DELETE CASCADE;

ALTER TABLE `fuel_card_pickups`
  ADD CONSTRAINT `fuel_card_pickups_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fuel_card_pickups_director_id_foreign` FOREIGN KEY (`director_id`) REFERENCES `directors` (`id`) ON DELETE SET NULL;
