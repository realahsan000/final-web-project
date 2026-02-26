-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 05:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lab_mgmt_system1`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_00_000000_create_roles_table', 1),
(2, '0001_01_01_000000_create_users_table', 1),
(3, '0001_01_01_000001_create_cache_table', 1),
(4, '0001_01_01_000002_create_jobs_table', 1),
(5, '2026_02_22_220000_add_password_security_fields', 2),
(6, '2026_02_22_220001_create_security_logs_table', 2),
(7, '2026_02_23_000000_create_patients_table', 3),
(8, '2026_02_24_000001_add_soft_deletes_and_registration_date_to_patients_table', 4),
(9, '2026_02_24_000002_create_patient_visits_table', 4),
(10, '2026_02_26_100000_create_test_categories_table', 5),
(11, '2026_02_26_100001_create_tests_table', 5),
(12, '2026_02_26_100002_create_test_normal_ranges_table', 5),
(13, '2026_02_26_100003_create_packages_table', 5),
(14, '2026_02_26_100004_create_package_test_table', 5),
(15, '2026_02_26_150000_create_reports_table', 6),
(16, '2026_02_26_150001_create_report_tests_table', 6),
(17, '2026_02_26_160000_add_unit_snapshot_to_report_tests_table', 7),
(20, '2026_02_26_154116_add_discount_fields_to_packages_table', 8),
(21, '2026_02_26_154116_add_pricing_fields_to_report_tables', 8);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_type` enum('fixed','percentage') DEFAULT NULL,
  `discount_value` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `description`, `total_price`, `discount_type`, `discount_value`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'complete health packages', NULL, 5000.00, NULL, NULL, 1, '2026-02-26 01:05:36', '2026-02-26 01:05:55', '2026-02-26 01:05:55'),
(2, 'complete health packages', NULL, 5000.00, NULL, NULL, 1, '2026-02-26 01:29:16', '2026-02-26 11:34:08', '2026-02-26 11:34:08'),
(3, 'Verification Package 1772123410', NULL, 600.00, NULL, NULL, 1, '2026-02-26 11:30:10', '2026-02-26 11:34:30', NULL),
(4, 'Verification Package 1772124041', NULL, 580.00, 'fixed', 20.00, 1, '2026-02-26 11:40:41', '2026-02-26 11:40:41', NULL),
(5, 'Override Package 1772124041', NULL, 120.00, 'fixed', 30.00, 1, '2026-02-26 11:40:41', '2026-02-26 11:40:41', NULL),
(6, 'Verification Package 1772124062', NULL, 420.00, 'percentage', 30.00, 1, '2026-02-26 11:41:02', '2026-02-26 11:44:47', NULL),
(7, 'Override Package 1772124062', NULL, 120.00, 'fixed', 30.00, 1, '2026-02-26 11:41:02', '2026-02-26 11:41:02', NULL),
(8, 'Verification Package 1772124238', NULL, 130.00, 'fixed', 20.00, 1, '2026-02-26 11:43:58', '2026-02-26 11:43:58', NULL),
(9, 'Override Package 1772124238', NULL, 120.00, 'fixed', 30.00, 1, '2026-02-26 11:43:58', '2026-02-26 11:43:58', NULL),
(10, 'Verification Package 1772124260', NULL, 570.00, 'fixed', 30.00, 1, '2026-02-26 11:44:20', '2026-02-26 11:46:45', NULL),
(11, 'Override Package 1772124260', NULL, 120.00, 'fixed', 30.00, 1, '2026-02-26 11:44:20', '2026-02-26 11:44:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `package_test`
--

CREATE TABLE `package_test` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `package_test`
--

INSERT INTO `package_test` (`id`, `package_id`, `test_id`) VALUES
(2, 2, 3),
(3, 3, 6),
(4, 3, 7),
(5, 4, 6),
(6, 4, 7),
(7, 6, 6),
(8, 6, 7),
(9, 8, 6),
(10, 8, 7),
(11, 10, 6),
(12, 10, 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mr_number` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `age` tinyint(3) UNSIGNED NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(500) DEFAULT NULL,
  `registration_date` date NOT NULL DEFAULT '2026-02-24',
  `referring_doctor` varchar(255) NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `mr_number`, `name`, `age`, `gender`, `phone`, `address`, `registration_date`, `referring_doctor`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'LAB-2026-00001', 'Ahmed Khan', 34, 'Male', '0300-1234567', '123 Main Street, Lahore', '2026-02-24', 'Dr. Ali Raza', 1, '2026-02-22 14:27:08', '2026-02-22 14:27:08', NULL),
(2, 'LAB-2026-00002', 'Sara Ali', 28, 'Female', '0321-9876543', NULL, '2026-02-24', 'Dr. Fatima Noor', 1, '2026-02-22 14:27:08', '2026-02-22 14:27:08', NULL),
(3, 'LAB-2026-00003', 'Hamza', 21, 'Male', '03007787168', 'Multan Rd', '2026-02-24', 'Dr Zafar Gujjar', 1, '2026-02-22 14:30:35', '2026-02-22 14:30:35', NULL),
(4, 'LAB-2026-00004', 'Maaz Ali Mudassar', 22, 'Male', '03007729424', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-02-24', 'Dr Zafar Gujjar', 1, '2026-02-24 09:48:31', '2026-02-24 09:48:31', NULL),
(5, 'LAB-2026-00005', 'Hamza majeed', 22, 'Male', '03294587549', 'Multan Rd', '2026-02-24', 'Dr Zafar Gujjar', 2, '2026-02-24 09:52:06', '2026-02-24 09:52:06', NULL),
(6, 'LAB-2026-00006', 'Hamza majeed', 22, 'Male', '03294587549', 'Multan Rd', '2026-02-24', 'Dr Zafar Gujjar', 1, '2026-02-24 10:00:06', '2026-02-24 10:00:06', NULL),
(7, 'LAB-2026-00007', 'Muhammad adeel', 22, 'Male', '03198509625', NULL, '2026-02-26', 'dr arfat', 1, '2026-02-26 00:39:25', '2026-02-26 00:39:36', NULL),
(8, 'MR-V-02', 'Patient Verify', 30, 'Male', '1234567890', 'Verify Address', '2026-02-24', 'Verify Doctor', 4, '2026-02-26 11:28:37', '2026-02-26 11:28:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_visits`
--

CREATE TABLE `patient_visits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `visit_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_visits`
--

INSERT INTO `patient_visits` (`id`, `patient_id`, `visit_date`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 4, '2026-02-24', 'Initial registration visit.', 1, '2026-02-24 09:48:31', '2026-02-24 09:48:31'),
(2, 5, '2026-02-24', 'Initial registration visit.', 2, '2026-02-24 09:52:07', '2026-02-24 09:52:07'),
(3, 6, '2026-02-24', 'Initial registration visit.', 1, '2026-02-24 10:00:06', '2026-02-24 10:00:06'),
(4, 7, '2026-02-26', 'Initial registration visit.', 1, '2026-02-26 00:39:25', '2026-02-26 00:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `report_number` varchar(20) NOT NULL,
  `report_date` date NOT NULL,
  `status` enum('pending','completed') NOT NULL DEFAULT 'pending',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `patient_id`, `package_id`, `doctor_id`, `report_number`, `report_date`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 1, 'RPT-2026-00001', '2026-02-26', 'completed', 1, '2026-02-26 01:29:33', '2026-02-26 01:30:32'),
(2, 8, 3, NULL, 'RPT-V-1772123410', '2026-02-26', 'completed', 4, '2026-02-26 11:30:10', '2026-02-26 11:38:05'),
(3, 8, 4, NULL, 'RPT-V-1772124041', '2026-02-26', 'pending', 4, '2026-02-26 11:40:41', '2026-02-26 11:40:41'),
(4, 8, 6, NULL, 'RPT-V-1772124062', '2026-02-26', 'pending', 4, '2026-02-26 11:41:02', '2026-02-26 11:41:02'),
(5, 8, 8, NULL, 'RPT-V-1772124238', '2026-02-26', 'pending', 4, '2026-02-26 11:43:58', '2026-02-26 11:43:58'),
(6, 8, 10, NULL, 'RPT-V-1772124260', '2026-02-26', 'pending', 4, '2026-02-26 11:44:20', '2026-02-26 11:44:20');

-- --------------------------------------------------------

--
-- Table structure for table `report_tests`
--

CREATE TABLE `report_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `price_snapshot` decimal(10,2) DEFAULT NULL,
  `result_value` decimal(10,4) DEFAULT NULL,
  `normal_min` decimal(10,4) DEFAULT NULL,
  `normal_max` decimal(10,4) DEFAULT NULL,
  `unit_snapshot` varchar(50) DEFAULT NULL,
  `flag` enum('normal','high','low') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `report_tests`
--

INSERT INTO `report_tests` (`id`, `report_id`, `test_id`, `price_snapshot`, `result_value`, `normal_min`, `normal_max`, `unit_snapshot`, `flag`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, 70.0000, NULL, NULL, NULL, NULL, '2026-02-26 01:29:33', '2026-02-26 01:29:59'),
(2, 2, 6, 50.00, 10.0000, NULL, NULL, NULL, NULL, '2026-02-26 11:30:10', '2026-02-26 11:37:40'),
(3, 2, 7, 100.00, 11.0000, NULL, NULL, NULL, NULL, '2026-02-26 11:30:10', '2026-02-26 11:37:59'),
(4, 3, 6, 500.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:40:41', '2026-02-26 11:40:41'),
(5, 3, 7, 100.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:40:41', '2026-02-26 11:40:41'),
(6, 4, 6, 50.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:41:02', '2026-02-26 11:41:02'),
(7, 4, 7, 100.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:41:02', '2026-02-26 11:41:02'),
(8, 5, 6, 50.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:43:58', '2026-02-26 11:43:58'),
(9, 5, 7, 100.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:43:58', '2026-02-26 11:43:58'),
(10, 6, 6, 50.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:44:20', '2026-02-26 11:44:20'),
(11, 6, 7, 100.00, NULL, NULL, NULL, NULL, NULL, '2026-02-26 11:44:20', '2026-02-26 11:44:20');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2026-02-22 11:53:43', '2026-02-22 11:53:43'),
(2, 'Receptionist', '2026-02-22 11:53:43', '2026-02-22 11:53:43'),
(3, 'Technician', '2026-02-22 11:53:43', '2026-02-22 11:53:43');

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
--

CREATE TABLE `security_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_logs`
--

INSERT INTO `security_logs` (`id`, `user_id`, `action`, `ip_address`, `created_at`) VALUES
(1, 1, 'password_change', '127.0.0.1', '2026-02-22 17:37:15'),
(2, 3, 'password_reset', '127.0.0.1', '2026-02-22 17:37:38'),
(3, 3, 'password_change', '127.0.0.1', '2026-02-22 17:38:29'),
(4, 3, 'account_locked', '127.0.0.1', '2026-02-22 17:40:00'),
(5, 3, 'account_unlocked', '127.0.0.1', '2026-02-24 14:53:32'),
(6, 1, 'account_locked', '127.0.0.1', '2026-02-26 05:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CIESZ4vbzEwKsn7b8b1Qc4ft7sVmY1SuUqz8ru0b', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieW52aFpYN3ZSUEpwOWhBeGg0eFlOTTdKRnFZT252MnBQT2ltNzdEeSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXRpZW50LXNlYXJjaC9yZXN1bHRzP3E9MDAwMDQiO3M6NToicm91dGUiO3M6MjI6InBhdGllbnQuc2VhcmNoLnJlc3VsdHMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1771956469);

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `short_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `category_id`, `name`, `short_name`, `price`, `unit`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 3, 'blood count', 'CBC', 5000.00, 'mg', 1, '2026-02-26 01:29:04', '2026-02-26 11:36:52', NULL),
(4, 3, 'blood count complete', 'CBC', 5000.00, 'mg', 1, '2026-02-26 01:55:38', '2026-02-26 01:55:38', NULL),
(5, 3, 'GPU', 'CBC', 3000.00, 'mg', 1, '2026-02-26 01:57:20', '2026-02-26 01:57:30', NULL),
(6, 4, 'Verify Test 1', NULL, 500.00, NULL, 1, '2026-02-26 11:16:40', '2026-02-26 11:44:20', NULL),
(7, 4, 'Verify Test 2', NULL, 100.00, NULL, 1, '2026-02-26 11:16:40', '2026-02-26 11:16:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `test_categories`
--

CREATE TABLE `test_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `test_categories`
--

INSERT INTO `test_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(3, 'bio', NULL, '2026-02-26 01:28:45', '2026-02-26 01:28:45'),
(4, 'Testing Verify', 'Test', '2026-02-26 11:16:40', '2026-02-26 11:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `test_normal_ranges`
--

CREATE TABLE `test_normal_ranges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `gender` enum('male','female','child') NOT NULL,
  `min_value` decimal(10,2) NOT NULL,
  `max_value` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `test_normal_ranges`
--

INSERT INTO `test_normal_ranges` (`id`, `test_id`, `gender`, `min_value`, `max_value`, `created_at`, `updated_at`) VALUES
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `failed_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role_id`, `is_active`, `must_change_password`, `failed_attempts`, `locked_until`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin', 'admin@labsys.com', '$2y$12$kIO98eb6Ucq7QVbc5HM7zOrR5zku6jcIyHp5RYAV/pNEVGXR3CYkS', 1, 1, 0, 0, NULL, NULL, 'zpFnS3apqS0R1URzrmlNdta5vDM4t8jQ50QKRFCKfqjpLwF8rwlK69tG1hrq', '2026-02-22 11:53:44', '2026-02-26 00:36:41'),
(2, 'Muhammad adeel', 'Adeel16', 'adeel@labsys.com', '$2y$12$zfxgEYtP.Kj3NjTC.I7.Ru.XjxbGSGIjRTJCD04pDfSHI313LtFjC', 2, 1, 0, 0, NULL, NULL, NULL, '2026-02-22 12:00:20', '2026-02-22 12:00:20'),
(3, 'Arfat Muzammil', 'Arfat17', 'arfat@labsys.com', '$2y$12$W7ptn2cfy03J2IkVYQya6e/hseGxgtLdDX9U93sMR7RZQUXX3tKWO', 3, 1, 0, 0, NULL, NULL, NULL, '2026-02-22 12:00:56', '2026-02-24 09:56:18'),
(4, 'Admin Verify', 'admin_v_1772123260', 'admin_verify@example.com', '$2y$12$BhTMB0zePGJAZGOCQ3vcjOhElItwdPAXpwvI31MaDrCOqFQplfjMm', 1, 1, 0, 0, NULL, NULL, NULL, '2026-02-26 11:27:40', '2026-02-26 11:27:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package_test`
--
ALTER TABLE `package_test`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `package_test_package_id_test_id_unique` (`package_id`,`test_id`),
  ADD KEY `package_test_test_id_foreign` (`test_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patients_mr_number_unique` (`mr_number`),
  ADD KEY `patients_created_by_foreign` (`created_by`),
  ADD KEY `patients_name_index` (`name`),
  ADD KEY `patients_phone_index` (`phone`);

--
-- Indexes for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_visits_created_by_foreign` (`created_by`),
  ADD KEY `patient_visits_patient_id_index` (`patient_id`),
  ADD KEY `patient_visits_visit_date_index` (`visit_date`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reports_report_number_unique` (`report_number`),
  ADD KEY `reports_doctor_id_foreign` (`doctor_id`),
  ADD KEY `reports_created_by_foreign` (`created_by`),
  ADD KEY `reports_patient_id_report_date_index` (`patient_id`,`report_date`),
  ADD KEY `reports_status_index` (`status`),
  ADD KEY `reports_package_id_foreign` (`package_id`);

--
-- Indexes for table `report_tests`
--
ALTER TABLE `report_tests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_tests_report_id_test_id_unique` (`report_id`,`test_id`),
  ADD KEY `report_tests_test_id_foreign` (`test_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `security_logs_user_id_created_at_index` (`user_id`,`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tests_name_unique` (`name`),
  ADD KEY `tests_category_id_index` (`category_id`),
  ADD KEY `tests_is_active_index` (`is_active`);

--
-- Indexes for table `test_categories`
--
ALTER TABLE `test_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `test_categories_name_unique` (`name`);

--
-- Indexes for table `test_normal_ranges`
--
ALTER TABLE `test_normal_ranges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `test_normal_ranges_test_id_gender_unique` (`test_id`,`gender`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_username_index` (`username`),
  ADD KEY `users_email_index` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package_test`
--
ALTER TABLE `package_test`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `report_tests`
--
ALTER TABLE `report_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `test_categories`
--
ALTER TABLE `test_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `test_normal_ranges`
--
ALTER TABLE `test_normal_ranges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `package_test`
--
ALTER TABLE `package_test`
  ADD CONSTRAINT `package_test_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `package_test_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD CONSTRAINT `patient_visits_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `patient_visits_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reports_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reports_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reports_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `report_tests`
--
ALTER TABLE `report_tests`
  ADD CONSTRAINT `report_tests_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_tests_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);

--
-- Constraints for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD CONSTRAINT `security_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tests`
--
ALTER TABLE `tests`
  ADD CONSTRAINT `tests_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `test_categories` (`id`);

--
-- Constraints for table `test_normal_ranges`
--
ALTER TABLE `test_normal_ranges`
  ADD CONSTRAINT `test_normal_ranges_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
