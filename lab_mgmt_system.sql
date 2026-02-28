-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 28, 2026 at 09:49 PM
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
-- Database: `lab_mgmt_system`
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
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `lab_report_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_type` enum('percentage','fixed') DEFAULT NULL,
  `discount_value` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `patient_id`, `lab_report_id`, `subtotal`, `discount_type`, `discount_value`, `total_amount`, `paid_amount`, `status`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'INV-2026-00001', 1, NULL, 5000.00, 'percentage', 10.00, 4500.00, 500.00, 'Partial', 1, '2026-02-28 20:33:53', '2026-02-28 20:34:35', NULL),
(2, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `item_type` varchar(255) NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `item_type`, `item_id`, `description`, `unit_price`, `quantity`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:33:53', '2026-02-28 20:33:53'),
(2, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(3, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10');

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
-- Table structure for table `lab_reports`
--

CREATE TABLE `lab_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `visit_id` bigint(20) UNSIGNED NOT NULL,
  `report_number` varchar(20) NOT NULL,
  `report_date` date NOT NULL,
  `status` enum('Pending','Completed') NOT NULL DEFAULT 'Pending',
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(20) NOT NULL DEFAULT 'Unpaid',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `generated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `generated_at` timestamp NULL DEFAULT NULL,
  `pdf_file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lab_reports`
--

INSERT INTO `lab_reports` (`id`, `patient_id`, `visit_id`, `report_number`, `report_date`, `status`, `total_amount`, `paid_amount`, `payment_status`, `created_by`, `created_at`, `updated_at`, `generated_by`, `generated_at`, `pdf_file_path`) VALUES
(1, 7, 4, 'REP-2026-00001', '2026-02-26', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-02-26 13:50:07', '2026-02-26 13:50:07', NULL, NULL, NULL),
(2, 8, 5, 'REP-2026-00002', '2026-02-27', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-02-27 10:29:57', '2026-02-27 10:29:57', NULL, NULL, NULL),
(3, 9, 6, 'REP-2026-00003', '2026-02-27', 'Completed', 0.00, 0.00, 'Unpaid', 1, '2026-02-27 10:52:22', '2026-02-28 07:25:49', NULL, NULL, NULL),
(4, 10, 7, 'REP-2026-00004', '2026-02-27', 'Completed', 0.00, 0.00, 'Unpaid', 1, '2026-02-27 11:11:03', '2026-02-28 07:33:33', 1, '2026-02-28 07:33:33', 'lab-reports/2026/02/Report_REP-2026-00004_20260228_123246.pdf'),
(5, 11, 8, 'REP-2026-00005', '2026-02-27', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-02-27 11:51:16', '2026-02-27 11:51:16', NULL, NULL, NULL),
(6, 12, 9, 'REP-2026-00006', '2026-02-27', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-02-27 11:51:24', '2026-02-27 11:51:24', NULL, NULL, NULL),
(7, 13, 10, 'REP-2026-00007', '2026-02-28', 'Pending', 1000.00, 1000.00, 'Paid', 1, '2026-02-28 04:02:24', '2026-02-28 05:48:51', NULL, NULL, NULL),
(8, 14, 11, 'REP-2026-00008', '2026-02-28', 'Completed', 0.00, 0.00, 'Unpaid', 1, '2026-02-28 20:14:06', '2026-02-28 20:16:13', 1, '2026-02-28 20:16:13', 'lab-reports/2026/02/Report_REP-2026-00008_20260228_201612.pdf');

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
(10, '2026_02_27_000000_create_lab_reports_table', 5),
(11, '2026_02_27_000001_create_report_results_table', 6),
(12, '2026_02_27_200000_create_test_components_table', 7),
(13, '2026_02_27_210000_add_range_fields_to_components_and_results', 8),
(14, '2026_02_27_172418_add_pdf_fields_to_lab_reports_table', 9),
(15, '2026_02_27_180810_add_demographic_ranges_to_test_components_table', 10),
(16, '2026_02_28_103536_add_billing_columns_to_lab_reports_table', 11),
(17, '2026_02_28_202716_create_invoices_table', 12),
(18, '2026_02_28_202717_create_invoice_items_table', 12),
(19, '2026_02_28_202718_create_payments_table', 12);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(7, 'LAB-2026-00007', 'Ahtisham', 25, 'Male', '03254578950', 'Mailsi', '2026-02-26', 'Dr Salman Majeed', 1, '2026-02-26 13:46:19', '2026-02-26 13:46:19', NULL),
(8, 'LAB-2026-00008', 'Umair', 25, 'Male', '03001777168', 'Mailsi', '2026-02-27', 'Salman Majeed', 1, '2026-02-27 10:29:55', '2026-02-27 10:29:55', NULL),
(9, 'LAB-2026-00009', 'Test Patient CBC', 30, 'Male', '0300-1234567', NULL, '2026-02-27', 'Dr. Ahmed', 1, '2026-02-27 10:52:20', '2026-02-27 10:52:20', NULL),
(10, 'LAB-2026-00010', 'Adeel', 21, 'Male', '03192146542', 'Multan Rd', '2026-02-27', 'Dr Salman Majeed', 1, '2026-02-27 11:11:03', '2026-02-27 11:11:03', NULL),
(11, 'LAB-2026-00011', 'Result Test Patient', 35, 'Male', '0300-9999999', NULL, '2026-02-27', 'Dr. Khan', 1, '2026-02-27 11:51:15', '2026-02-27 11:51:15', NULL),
(12, 'LAB-2026-00012', 'Result Test Patient', 35, 'Male', '0300-9999999', NULL, '2026-02-27', 'Dr. Khan', 1, '2026-02-27 11:51:23', '2026-02-27 11:51:23', NULL),
(13, 'LAB-2026-00013', 'Reheela', 17, 'Female', '0300-4578972', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-02-28', 'Dr Ahmad Naeem', 1, '2026-02-28 04:02:24', '2026-02-28 04:02:24', NULL),
(14, 'LAB-2026-00014', 'Taha', 21, 'Male', '03097976765', 'Mailsi', '2026-02-28', 'dr naveed', 1, '2026-02-28 20:14:06', '2026-02-28 20:14:06', NULL);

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
(4, 7, '2026-02-26', 'Initial registration visit.', 1, '2026-02-26 13:46:20', '2026-02-26 13:46:20'),
(5, 8, '2026-02-27', 'Initial registration visit.', 1, '2026-02-27 10:29:56', '2026-02-27 10:29:56'),
(6, 9, '2026-02-27', 'Initial registration visit.', 1, '2026-02-27 10:52:20', '2026-02-27 10:52:20'),
(7, 10, '2026-02-27', 'Initial registration visit.', 1, '2026-02-27 11:11:03', '2026-02-27 11:11:03'),
(8, 11, '2026-02-27', 'Initial registration visit.', 1, '2026-02-27 11:51:16', '2026-02-27 11:51:16'),
(9, 12, '2026-02-27', 'Initial registration visit.', 1, '2026-02-27 11:51:23', '2026-02-27 11:51:23'),
(10, 13, '2026-02-28', 'Initial registration visit.', 1, '2026-02-28 04:02:24', '2026-02-28 04:02:24'),
(11, 14, '2026-02-28', 'Initial registration visit.', 1, '2026-02-28 20:14:06', '2026-02-28 20:14:06');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('Cash','Card','Online') NOT NULL DEFAULT 'Cash',
  `payment_date` datetime NOT NULL,
  `received_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `patient_id`, `amount`, `payment_method`, `payment_date`, `received_by`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 500.00, 'Cash', '2026-02-28 20:34:35', 1, 'Test initial deposit', '2026-02-28 20:34:35', '2026-02-28 20:34:35', NULL),
(2, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL);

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
-- Table structure for table `report_results`
--

CREATE TABLE `report_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lab_report_id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `test_component_name` varchar(255) NOT NULL,
  `result_value` varchar(255) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `normal_range` varchar(100) DEFAULT NULL,
  `normal_range_min` decimal(10,2) DEFAULT NULL,
  `normal_range_max` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_results`
--

INSERT INTO `report_results` (`id`, `lab_report_id`, `test_id`, `test_component_name`, `result_value`, `unit`, `normal_range`, `normal_range_min`, `normal_range_max`, `created_at`, `updated_at`) VALUES
(3, 2, 3, 'blood count', NULL, 'mg', NULL, NULL, NULL, '2026-02-27 10:29:58', '2026-02-27 10:29:58'),
(12, 4, 7, 'FAsting', '21', NULL, NULL, NULL, NULL, '2026-02-27 11:14:34', '2026-02-27 11:14:34'),
(13, 4, 8, 'Complete Blood Count', '11', NULL, NULL, NULL, NULL, '2026-02-27 11:14:34', '2026-02-27 11:14:34'),
(14, 4, 10, 'Fasting Blood Sugar', '140', 'mg/dL', NULL, NULL, NULL, '2026-02-27 11:14:34', '2026-02-27 11:14:34'),
(15, 5, 8, 'Hemoglobin', NULL, 'g/dL', '13.5 - 17.5', 13.50, 17.50, '2026-02-27 11:51:17', '2026-02-27 11:51:17'),
(16, 5, 8, 'WBC (White Blood Cells)', NULL, '×10³/µL', '4.5 - 11.0', 4.50, 11.00, '2026-02-27 11:51:17', '2026-02-27 11:51:17'),
(17, 5, 8, 'RBC (Red Blood Cells)', NULL, '×10⁶/µL', '4.7 - 6.1', 4.70, 6.10, '2026-02-27 11:51:18', '2026-02-27 11:51:18'),
(18, 5, 8, 'Platelets', NULL, '×10³/µL', '150 - 400', 150.00, 400.00, '2026-02-27 11:51:18', '2026-02-27 11:51:18'),
(19, 5, 8, 'Hematocrit (HCT)', NULL, '%', '38.3 - 48.6', 38.30, 48.60, '2026-02-27 11:51:18', '2026-02-27 11:51:18'),
(20, 5, 8, 'MCV (Mean Corpuscular Volume)', NULL, 'fL', '80 - 100', 80.00, 100.00, '2026-02-27 11:51:18', '2026-02-27 11:51:18'),
(21, 6, 8, 'Hemoglobin', NULL, 'g/dL', '13.5 - 17.5', 13.50, 17.50, '2026-02-27 11:51:24', '2026-02-27 11:51:24'),
(22, 6, 8, 'WBC (White Blood Cells)', NULL, '×10³/µL', '4.5 - 11.0', 4.50, 11.00, '2026-02-27 11:51:24', '2026-02-27 11:51:24'),
(23, 6, 8, 'RBC (Red Blood Cells)', NULL, '×10⁶/µL', '4.7 - 6.1', 4.70, 6.10, '2026-02-27 11:51:24', '2026-02-27 11:51:24'),
(24, 6, 8, 'Platelets', NULL, '×10³/µL', '150 - 400', 150.00, 400.00, '2026-02-27 11:51:24', '2026-02-27 11:51:24'),
(25, 6, 8, 'Hematocrit (HCT)', NULL, '%', '38.3 - 48.6', 38.30, 48.60, '2026-02-27 11:51:24', '2026-02-27 11:51:24'),
(26, 6, 8, 'MCV (Mean Corpuscular Volume)', NULL, 'fL', '80 - 100', 80.00, 100.00, '2026-02-27 11:51:25', '2026-02-27 11:51:25'),
(27, 7, 9, 'Lipid Profile', NULL, 'mg/dL', NULL, NULL, NULL, '2026-02-28 04:02:24', '2026-02-28 04:02:24'),
(32, 1, 3, 'blood count', '20', 'mg', '10.00 - 50.00', 10.00, 50.00, '2026-02-28 07:14:38', '2026-02-28 07:14:38'),
(33, 1, 4, 'blood count complete', '5', 'mg', '10.00 - 50.00', 10.00, 50.00, '2026-02-28 07:14:38', '2026-02-28 07:14:38'),
(38, 3, 8, 'Hemoglobin', '21', 'g/dL', '13.50 - 17.50', 13.50, 17.50, '2026-02-28 07:25:38', '2026-02-28 07:25:38'),
(39, 3, 8, 'Platelets', '213', '/µL', '150.00 - 400.00', 150.00, 400.00, '2026-02-28 07:25:38', '2026-02-28 07:25:38'),
(40, 3, 8, 'RBC', '21', 'million/µL', '4.7 - 6.1', NULL, NULL, '2026-02-28 07:25:38', '2026-02-28 07:25:38'),
(41, 3, 8, 'WBC', '31', '/µL', '4,500 - 11,000', NULL, NULL, '2026-02-28 07:25:38', '2026-02-28 07:25:38'),
(43, 8, 3, 'blood count', '11', 'mg', '10.00 - 50.00', 10.00, 50.00, '2026-02-28 20:15:33', '2026-02-28 20:15:33');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(5, 3, 'account_unlocked', '127.0.0.1', '2026-02-24 14:53:32');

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
('0kXOJcwYOQthDwUS8EcUzHRwQ6rptilM5gEVxMIJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZmRJSHBXQ2Jpd1lPeXN5MHNndTd0ZUl4VExQdWF2eGJiTEk2bUFuSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXRpZW50cy9jcmVhdGUiO3M6NToicm91dGUiO3M6MTU6InBhdGllbnRzLmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1772279025),
('9Vv1lxUmPXExhlaqcjpw3NAWPY87sc8GC3iDPZWi', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSXNlOENBc1ZjYzB1YUtnSjhubmFtblpwam42R2V5RnJkajNMM1g5MiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbGFiLXJlcG9ydHMvMy9wcmV2aWV3IjtzOjU6InJvdXRlIjtzOjE5OiJsYWItcmVwb3J0cy5wcmV2aWV3Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1772281567),
('CDkRn3WydyHdk0OOXxD8kyugOxeJRsPBB9ccKEI8', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ3Z2eUJCYUZZaU53QXdkb0JSOE9tb2NwbFhiUWQ2SXFhWnBWOVpabCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYmlsbGluZyI7czo1OiJyb3V0ZSI7czo3OiJiaWxsaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1772282455),
('JWnUsywscSa62R5SdnaY9bqMB8v8B67HS40u1Fxg', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidnNzNU5VSXNNOGRsc2E0V0dHZzVoaTBpRlRwVWF0WVNXUHhCMEpYNCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vbG9jYWxob3N0OjgwMDAiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1772309857),
('QsnVk6aex9fTAHw3H8dBEjgQwtSOZBE1sh796PUl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoib3VMM2pVRHBHVUpJYW01NkZLOHp4TlJEbzU5UnNXYTk1eUtmUWt0WiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMyOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvaW52b2ljZXMvMiI7czo1OiJyb3V0ZSI7czoxMzoiaW52b2ljZXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1772311180);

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
(7, 4, 'Verify Test 2', NULL, 100.00, NULL, 1, '2026-02-26 11:16:40', '2026-02-26 11:16:40', NULL),
(8, 5, 'Complete Blood Count', 'CBC', 800.00, NULL, 1, '2026-02-26 14:09:11', '2026-02-26 14:09:11', NULL),
(9, 6, 'Lipid Profile', 'LP', 1500.00, 'mg/dL', 1, '2026-02-26 14:09:11', '2026-02-26 14:09:11', NULL),
(10, 6, 'Fasting Blood Sugar', 'FBS', 400.00, 'mg/dL', 1, '2026-02-26 14:09:11', '2026-02-26 14:09:11', NULL);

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
(4, 'Testing Verify', 'Test', '2026-02-26 11:16:40', '2026-02-26 11:16:40'),
(5, 'Hematology', 'Blood cell and component analysis', '2026-02-26 14:09:10', '2026-02-26 14:09:10'),
(6, 'Biochemistry', 'Chemical analysis of blood and body fluids', '2026-02-26 14:09:10', '2026-02-26 14:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `test_components`
--

CREATE TABLE `test_components` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `component_name` varchar(255) NOT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `normal_range` varchar(100) DEFAULT NULL,
  `normal_range_min` decimal(10,2) DEFAULT NULL,
  `normal_range_max` decimal(10,2) DEFAULT NULL,
  `child_min` decimal(8,2) DEFAULT NULL,
  `child_max` decimal(8,2) DEFAULT NULL,
  `male_min` decimal(8,2) DEFAULT NULL,
  `male_max` decimal(8,2) DEFAULT NULL,
  `female_min` decimal(8,2) DEFAULT NULL,
  `female_max` decimal(8,2) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `test_components`
--

INSERT INTO `test_components` (`id`, `test_id`, `component_name`, `unit`, `normal_range`, `normal_range_min`, `normal_range_max`, `child_min`, `child_max`, `male_min`, `male_max`, `female_min`, `female_max`, `sort_order`, `created_at`, `updated_at`) VALUES
(17, 8, 'Hemoglobin', 'g/dL', 'M: 13.5-17.5 | F: 12.0-15.5 | C: 11.0-16.0', 13.50, 17.50, 11.00, 16.00, 13.50, 17.50, 12.00, 15.50, 1, '2026-02-28 05:29:24', '2026-02-28 05:29:24'),
(18, 8, 'WBC (White Blood Cells)', '×10³/µL', 'A: 4.5-11.0 | C: 5.0-14.5', 4.50, 11.00, 5.00, 14.50, 4.50, 11.00, 4.50, 11.00, 2, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(19, 8, 'RBC (Red Blood Cells)', '×10⁶/µL', 'M: 4.7-6.1 | F: 4.2-5.4 | C: 4.0-5.5', 4.70, 6.10, 4.00, 5.50, 4.70, 6.10, 4.20, 5.40, 3, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(20, 8, 'Platelets', '×10³/µL', '150 - 400', 150.00, 400.00, 150.00, 400.00, 150.00, 400.00, 150.00, 400.00, 4, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(21, 8, 'Hematocrit (HCT)', '%', 'M: 41-50 | F: 36-48 | C: 35-45', 41.00, 50.00, 35.00, 45.00, 41.00, 50.00, 36.00, 48.00, 5, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(22, 8, 'MCV (Mean Corpuscular Volume)', 'fL', '80 - 100', 80.00, 100.00, 80.00, 100.00, 80.00, 100.00, 80.00, 100.00, 6, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(23, 9, 'Total Cholesterol', 'mg/dL', '< 200', 0.00, 199.90, 0.00, 169.90, 0.00, 199.90, 0.00, 199.90, 1, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(24, 9, 'HDL Cholesterol', 'mg/dL', '> 40 (M) | > 50 (F)', 40.00, 999.00, 45.00, 999.00, 40.00, 999.00, 50.00, 999.00, 2, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(25, 9, 'LDL Cholesterol', 'mg/dL', '< 100', 0.00, 99.90, 0.00, 109.90, 0.00, 99.90, 0.00, 99.90, 3, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(26, 9, 'Triglycerides', 'mg/dL', '< 150', 0.00, 149.90, 0.00, 99.90, 0.00, 149.90, 0.00, 149.90, 4, '2026-02-28 05:29:25', '2026-02-28 05:29:25'),
(27, 10, 'Glucose Fasting', 'mg/dL', '70 - 100', 70.00, 100.00, 60.00, 100.00, 70.00, 100.00, 70.00, 100.00, 1, '2026-02-28 05:29:26', '2026-02-28 05:29:26');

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
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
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
(1, 'Admin User', 'admin', 'admin@labsys.com', '$2y$12$BDx3KU8Y5cJNkle46w.IL.x79eNGwlRpvrzRpy2xXl/xbu7USkk/K', 1, 1, 0, 0, NULL, NULL, 'Kf0mLLpAATY7qbtE6VBKd29XK9T0UnC8khwehTcvG5W3MVPDnIAIHFQ9VFMd', '2026-02-22 11:53:44', '2026-02-28 20:11:48'),
(2, 'Muhammad adeel', 'Adeel16', 'adeel@labsys.com', '$2y$12$zfxgEYtP.Kj3NjTC.I7.Ru.XjxbGSGIjRTJCD04pDfSHI313LtFjC', 2, 1, 0, 0, NULL, NULL, NULL, '2026-02-22 12:00:20', '2026-02-22 12:00:20'),
(3, 'Arfat Muzammil', 'Arfat17', 'arfat@labsys.com', '$2y$12$W7ptn2cfy03J2IkVYQya6e/hseGxgtLdDX9U93sMR7RZQUXX3tKWO', 3, 1, 0, 0, NULL, NULL, NULL, '2026-02-22 12:00:56', '2026-02-24 09:56:18');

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
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_patient_id_foreign` (`patient_id`),
  ADD KEY `invoices_lab_report_id_foreign` (`lab_report_id`),
  ADD KEY `invoices_created_by_foreign` (`created_by`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_items_invoice_id_foreign` (`invoice_id`);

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
-- Indexes for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lab_reports_report_number_unique` (`report_number`),
  ADD KEY `lab_reports_visit_id_foreign` (`visit_id`),
  ADD KEY `lab_reports_created_by_foreign` (`created_by`),
  ADD KEY `lab_reports_patient_id_index` (`patient_id`),
  ADD KEY `lab_reports_report_number_index` (`report_number`),
  ADD KEY `lab_reports_status_index` (`status`),
  ADD KEY `lab_reports_patient_id_report_date_index` (`patient_id`,`report_date`),
  ADD KEY `lab_reports_generated_by_foreign` (`generated_by`);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_patient_id_foreign` (`patient_id`),
  ADD KEY `payments_received_by_foreign` (`received_by`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `report_results`
--
ALTER TABLE `report_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_results_unique_component` (`lab_report_id`,`test_id`,`test_component_name`),
  ADD KEY `report_results_lab_report_id_index` (`lab_report_id`),
  ADD KEY `report_results_test_id_index` (`test_id`);

--
-- Indexes for table `report_tests`
--
ALTER TABLE `report_tests`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_categories`
--
ALTER TABLE `test_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_components`
--
ALTER TABLE `test_components`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_components_test_id_index` (`test_id`);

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
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `package_test`
--
ALTER TABLE `package_test`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `report_results`
--
ALTER TABLE `report_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `report_tests`
--
ALTER TABLE `report_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `test_categories`
--
ALTER TABLE `test_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `test_components`
--
ALTER TABLE `test_components`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `invoices_lab_report_id_foreign` FOREIGN KEY (`lab_report_id`) REFERENCES `lab_reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD CONSTRAINT `lab_reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `lab_reports_generated_by_foreign` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `lab_reports_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `lab_reports_visit_id_foreign` FOREIGN KEY (`visit_id`) REFERENCES `patient_visits` (`id`);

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
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `payments_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `report_results`
--
ALTER TABLE `report_results`
  ADD CONSTRAINT `report_results_lab_report_id_foreign` FOREIGN KEY (`lab_report_id`) REFERENCES `lab_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_results_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);

--
-- Constraints for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD CONSTRAINT `security_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `test_components`
--
ALTER TABLE `test_components`
  ADD CONSTRAINT `test_components_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
