-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2026 at 08:52 PM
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

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-adeel@labsys.com|127.0.0.1', 'i:1;', 1772450800),
('laravel-cache-adeel@labsys.com|127.0.0.1:timer', 'i:1772450800;', 1772450800),
('laravel-cache-admin@admin.com|127.0.0.1', 'i:1;', 1772450715),
('laravel-cache-admin@admin.com|127.0.0.1:timer', 'i:1772450715;', 1772450715),
('laravel-cache-admin@labsys.com|127.0.0.1', 'i:1;', 1772451085),
('laravel-cache-admin@labsys.com|127.0.0.1:timer', 'i:1772451085;', 1772451085),
('laravel-cache-admin2@labsys.com|127.0.0.1', 'i:2;', 1772460150),
('laravel-cache-admin2@labsys.com|127.0.0.1:timer', 'i:1772460150;', 1772460150),
('laravel-cache-adminadmin|127.0.0.1', 'i:1;', 1772451167),
('laravel-cache-adminadmin|127.0.0.1:timer', 'i:1772451167;', 1772451167),
('laravel-cache-illuminate:queue:restart', 'i:1772466622;', 2087826682);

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
-- Table structure for table `cash_entries`
--

CREATE TABLE `cash_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` enum('in','out') NOT NULL,
  `category` varchar(255) NOT NULL,
  `reason` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `entry_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_entries`
--

INSERT INTO `cash_entries` (`id`, `amount`, `type`, `category`, `reason`, `user_id`, `entry_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 5000.00, 'in', 'opening_balance', 'Morning Till Open', 1, '2026-03-02 11:33:28', '2026-03-02 06:33:28', '2026-03-02 06:33:28', NULL),
(2, 200.00, 'out', 'expense', 'Coffee runs', 1, '2026-03-02 11:34:34', '2026-03-02 06:34:34', '2026-03-02 06:34:34', NULL),
(3, 10000.00, 'in', 'correction', NULL, 1, '2026-03-02 19:05:24', '2026-03-02 14:05:24', '2026-03-02 14:05:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `daily_sales_reports`
--

CREATE TABLE `daily_sales_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_date` date NOT NULL,
  `total_invoices` int(11) NOT NULL DEFAULT 0,
  `total_revenue` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_discounts` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_receivable` decimal(12,2) NOT NULL DEFAULT 0.00,
  `invoice_cash_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `invoice_card_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `invoice_online_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_pending` decimal(12,2) NOT NULL DEFAULT 0.00,
  `opening_cash` decimal(12,2) NOT NULL DEFAULT 0.00,
  `closing_cash` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_in` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_out` decimal(12,2) NOT NULL DEFAULT 0.00,
  `calculated_cash_in_drawer` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('Draft','Finalized') NOT NULL DEFAULT 'Draft',
  `finalized_by` bigint(20) UNSIGNED DEFAULT NULL,
  `finalized_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `commission_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `commission_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `doctor_name`, `phone`, `commission_type`, `commission_value`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Dr Zaffar Gujjar', '03007724424', 'percentage', 20.00, 'active', '2026-03-04 09:51:08', '2026-03-04 09:51:27', NULL),
(2, 'Dr Salman Majeed', '03017945400', 'percentage', 30.00, 'active', '2026-03-04 10:51:45', '2026-03-04 10:51:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_commissions`
--

CREATE TABLE `doctor_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_amount` decimal(10,2) NOT NULL,
  `commission_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_commissions`
--

INSERT INTO `doctor_commissions` (`id`, `doctor_id`, `patient_id`, `invoice_id`, `invoice_amount`, `commission_amount`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 16, 21, 500.00, 100.00, 'pending', NULL, '2026-03-04 09:56:43', '2026-03-04 09:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expense_category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(12,2) UNSIGNED NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `expense_date` datetime NOT NULL,
  `vendor` varchar(255) DEFAULT NULL,
  `reference_number` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Approved',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_attachments`
--

CREATE TABLE `expense_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expense_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `financial_summaries`
--

CREATE TABLE `financial_summaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `period_type` enum('Weekly','Monthly','Yearly') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_revenue` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_collected` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_discounts` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_pending` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_invoices_generated` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(2, 'INV-2026-00001', 1, NULL, 5000.00, 'percentage', 10.00, 4500.00, 500.00, 'Partial', 1, '2026-02-28 20:33:53', '2026-02-28 20:34:35', NULL),
(3, 'INV-2026-00001', 1, NULL, 5000.00, 'percentage', 10.00, 4500.00, 500.00, 'Partial', 1, '2026-02-28 20:33:53', '2026-02-28 20:34:35', NULL),
(4, 'INV-2026-00001', 1, NULL, 5000.00, 'percentage', 10.00, 4500.00, 500.00, 'Partial', 1, '2026-02-28 20:33:53', '2026-02-28 20:34:35', NULL),
(5, 'INV-2026-00001', 1, NULL, 5000.00, 'percentage', 10.00, 4500.00, 500.00, 'Partial', 1, '2026-02-28 20:33:53', '2026-02-28 20:34:35', NULL),
(6, 'INV-2026-00001', 1, NULL, 5000.00, 'percentage', 10.00, 4500.00, 500.00, 'Partial', 1, '2026-02-28 20:33:53', '2026-02-28 20:34:35', NULL),
(7, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL),
(8, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL),
(9, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL),
(10, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL),
(11, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL),
(12, 'INV-2026-00002', 1, NULL, 10000.00, 'percentage', 10.00, 9000.00, 500.00, 'Partial', 1, '2026-02-28 20:39:10', '2026-02-28 20:39:39', NULL),
(15, 'INV-2026-00003', 9, 8, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-02 13:30:18', '2026-03-02 13:30:18', NULL),
(16, 'INV-2026-00004', 10, 9, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-02 13:31:02', '2026-03-02 13:31:02', NULL),
(17, 'INV-2026-00005', 11, 10, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-02 13:32:57', '2026-03-02 13:32:57', NULL),
(18, 'INV-2026-00006', 12, 11, 800.00, NULL, NULL, 800.00, 800.00, 'Paid', 1, '2026-03-02 13:33:13', '2026-03-02 13:33:26', NULL),
(19, 'INV-2026-00007', 13, 12, 3000.00, NULL, NULL, 3000.00, 0.00, 'Unpaid', 1, '2026-03-02 13:38:27', '2026-03-02 13:38:27', NULL),
(20, 'INV-2026-00008', 14, 13, 3000.00, NULL, NULL, 3000.00, 0.00, 'Unpaid', 1, '2026-03-02 13:39:29', '2026-03-02 13:39:29', NULL),
(21, 'INV-2026-00009', 16, 15, 500.00, NULL, NULL, 500.00, 500.00, 'Paid', 1, '2026-03-04 09:56:43', '2026-03-04 09:57:20', NULL);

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
(2, 1, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:33:53', '2026-02-28 20:33:53'),
(3, 1, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:33:53', '2026-02-28 20:33:53'),
(4, 1, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:33:53', '2026-02-28 20:33:53'),
(5, 1, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:33:53', '2026-02-28 20:33:53'),
(6, 1, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:33:53', '2026-02-28 20:33:53'),
(7, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(8, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(9, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(10, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(11, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(12, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(13, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(14, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(15, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(16, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(17, 2, 'App\\Models\\Test', 3, 'blood count', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(18, 2, 'App\\Models\\Test', 4, 'blood count complete', 5000.00, 1, 5000.00, '2026-02-28 20:39:10', '2026-02-28 20:39:10'),
(19, 15, 'App\\Models\\Test', 8, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-02 13:30:18', '2026-03-02 13:30:18'),
(20, 16, 'App\\Models\\Test', 8, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-02 13:31:02', '2026-03-02 13:31:02'),
(21, 17, 'App\\Models\\Test', 8, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-02 13:32:57', '2026-03-02 13:32:57'),
(22, 18, 'App\\Models\\Test', 8, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-02 13:33:13', '2026-03-02 13:33:13'),
(23, 19, 'App\\Models\\Test', 5, 'GPU', 3000.00, 1, 3000.00, '2026-03-02 13:38:27', '2026-03-02 13:38:27'),
(24, 20, 'App\\Models\\Test', 5, 'GPU', 3000.00, 1, 3000.00, '2026-03-02 13:39:29', '2026-03-02 13:39:29'),
(25, 21, 'App\\Models\\Test', 6, 'Verify Test 1', 500.00, 1, 500.00, '2026-03-04 09:56:43', '2026-03-04 09:56:43');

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
(3, 4, 4, 'REP-2026-00001', '2026-03-02', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 11:32:34', '2026-03-02 11:32:34', NULL, NULL, NULL),
(4, 5, 5, 'REP-2026-00002', '2026-03-02', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:14:29', '2026-03-02 13:14:29', NULL, NULL, NULL),
(8, 9, 9, 'REP-2026-00003', '2026-03-02', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:30:18', '2026-03-02 13:30:18', NULL, NULL, NULL),
(9, 10, 10, 'REP-2026-00004', '2026-03-02', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:31:02', '2026-03-02 13:31:02', NULL, NULL, NULL),
(10, 11, 11, 'REP-2026-00005', '2026-03-02', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:32:57', '2026-03-02 13:32:57', NULL, NULL, NULL),
(11, 12, 12, 'REP-2026-00006', '2026-03-02', 'Completed', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:33:13', '2026-03-02 13:34:41', NULL, NULL, NULL),
(12, 13, 13, 'REP-2026-00007', '2026-03-02', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:38:27', '2026-03-02 13:38:27', NULL, NULL, NULL),
(13, 14, 14, 'REP-2026-00008', '2026-03-02', 'Completed', 0.00, 0.00, 'Unpaid', 1, '2026-03-02 13:39:29', '2026-03-02 13:41:26', 1, '2026-03-02 13:41:26', 'lab-reports/2026/03/Report_REP-2026-00008_20260302_184123.pdf'),
(14, 15, 15, 'REP-2026-00009', '2026-03-04', 'Pending', 0.00, 0.00, 'Unpaid', 1, '2026-03-04 09:56:33', '2026-03-04 09:56:33', NULL, NULL, NULL),
(15, 16, 16, 'REP-2026-00010', '2026-03-04', 'Completed', 0.00, 0.00, 'Unpaid', 1, '2026-03-04 09:56:42', '2026-03-04 09:57:44', NULL, NULL, NULL);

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
(15, '2026_02_27_180810_add_demographic_ranges_to_test_components_table', 10),
(17, '0001_01_00_000000_create_roles_table', 11),
(18, '0001_01_01_000000_create_users_table', 11),
(19, '0001_01_01_000001_create_cache_table', 11),
(20, '0001_01_01_000002_create_jobs_table', 11),
(21, '2026_02_22_220000_add_password_security_fields', 11),
(22, '2026_02_22_220001_create_security_logs_table', 11),
(23, '2026_02_23_000000_create_patients_table', 11),
(24, '2026_02_24_000001_add_soft_deletes_and_registration_date_to_patients_table', 11),
(25, '2026_02_24_000002_create_patient_visits_table', 11),
(26, '2026_02_27_000000_create_lab_reports_table', 12),
(27, '2026_02_28_103536_add_billing_columns_to_lab_reports_table', 13),
(28, '2026_02_27_172418_add_pdf_fields_to_lab_reports_table', 13),
(29, '2026_02_27_000001_create_report_results_table', 14),
(30, '2026_02_27_200000_create_test_components_table', 14),
(31, '2026_02_27_210000_add_range_fields_to_components_and_results', 15),
(32, '2026_03_02_180000_add_cnic_and_marital_status_to_patients_table', 16),
(33, '2026_03_04_190000_create_doctors_table', 17),
(34, '2026_03_04_190002_add_doctor_id_to_patients_table', 18),
(35, '2026_03_04_190001_create_doctor_commissions_table', 18);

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
  `marital_status` varchar(20) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `cnic` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `registration_date` date NOT NULL DEFAULT '2026-03-02',
  `referring_doctor` varchar(255) NOT NULL,
  `doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `consultant_doctor` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `mr_number`, `name`, `age`, `gender`, `marital_status`, `blood_group`, `phone`, `cnic`, `email`, `address`, `registration_date`, `referring_doctor`, `doctor_id`, `consultant_doctor`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(4, 'LAB-2026-00001', 'Reeha', 22, 'Female', NULL, 'A-', '03017945456', NULL, 'reeha@gmail.com', 'Mailsi', '2026-03-02', 'Dr M Salman', NULL, NULL, 1, '2026-03-02 11:32:34', '2026-03-02 11:32:34', NULL),
(5, 'LAB-2026-00002', 'Mahnoor', 22, 'Female', 'Divorced', 'B+', '03007787168', '3660269660943', NULL, 'Mailsi', '2026-03-02', 'Dr Ahmad', NULL, 'Dr Naeem', 1, '2026-03-02 13:14:29', '2026-03-02 13:14:29', NULL),
(9, 'LAB-2026-00003', 'Arfat', 21, 'Male', 'Married', 'B+', '03007726424', NULL, NULL, 'MAilsi', '2026-03-02', 'dr Ahad', NULL, 'Dr Ahmad', 1, '2026-03-02 13:30:18', '2026-03-02 13:30:18', NULL),
(10, 'LAB-2026-00004', 'Arfat', 21, 'Male', 'Married', 'B+', '03007726424', NULL, NULL, 'MAilsi', '2026-03-02', 'dr Ahad', NULL, 'Dr Ahmad', 1, '2026-03-02 13:31:02', '2026-03-02 13:31:02', NULL),
(11, 'LAB-2026-00005', 'Arfat', 21, 'Male', 'Married', 'B+', '03007726424', NULL, NULL, 'MAilsi', '2026-03-02', 'dr Ahad', NULL, 'Dr Ahmad', 1, '2026-03-02 13:32:56', '2026-03-02 13:32:56', NULL),
(12, 'LAB-2026-00006', 'Arfat', 21, 'Male', 'Married', 'B+', '03007726424', NULL, NULL, 'MAilsi', '2026-03-02', 'dr Ahad', NULL, 'Dr Ahmad', 1, '2026-03-02 13:33:12', '2026-03-02 13:33:12', NULL),
(13, 'LAB-2026-00007', 'Arfat', 21, 'Male', NULL, NULL, '03007787168', NULL, NULL, 'MAilsi', '2026-03-02', 'Dr Ahmad', NULL, 'Dr Ahmad', 1, '2026-03-02 13:38:27', '2026-03-02 13:38:27', NULL),
(14, 'LAB-2026-00008', 'Maaz', 21, 'Male', NULL, 'B+', '03007787168', NULL, NULL, NULL, '2026-03-02', 'Dr Ahmad', NULL, NULL, 1, '2026-03-02 13:39:29', '2026-03-02 13:39:29', NULL),
(15, 'LAB-2026-00009', 'Abdullah', 26, 'Male', 'Married', 'A+', '03007729424', NULL, NULL, NULL, '2026-03-04', '', 1, NULL, 1, '2026-03-04 09:56:33', '2026-03-04 09:56:33', NULL),
(16, 'LAB-2026-00010', 'Abdullah', 26, 'Male', 'Married', 'A+', '03007729424', NULL, NULL, NULL, '2026-03-04', '', 1, NULL, 1, '2026-03-04 09:56:42', '2026-03-04 09:56:42', NULL);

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
(4, 4, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 11:32:34', '2026-03-02 11:32:34'),
(5, 5, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:14:29', '2026-03-02 13:14:29'),
(9, 9, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:30:18', '2026-03-02 13:30:18'),
(10, 10, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:31:02', '2026-03-02 13:31:02'),
(11, 11, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:32:57', '2026-03-02 13:32:57'),
(12, 12, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:33:12', '2026-03-02 13:33:12'),
(13, 13, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:38:27', '2026-03-02 13:38:27'),
(14, 14, '2026-03-02', 'Initial registration visit.', 1, '2026-03-02 13:39:29', '2026-03-02 13:39:29'),
(15, 15, '2026-03-04', 'Initial registration visit.', 1, '2026-03-04 09:56:33', '2026-03-04 09:56:33'),
(16, 16, '2026-03-04', 'Initial registration visit.', 1, '2026-03-04 09:56:42', '2026-03-04 09:56:42');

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
(2, 1, 1, 500.00, 'Cash', '2026-02-28 20:34:35', 1, 'Test initial deposit', '2026-02-28 20:34:35', '2026-02-28 20:34:35', NULL),
(3, 1, 1, 500.00, 'Cash', '2026-02-28 20:34:35', 1, 'Test initial deposit', '2026-02-28 20:34:35', '2026-02-28 20:34:35', NULL),
(4, 1, 1, 500.00, 'Cash', '2026-02-28 20:34:35', 1, 'Test initial deposit', '2026-02-28 20:34:35', '2026-02-28 20:34:35', NULL),
(5, 1, 1, 500.00, 'Cash', '2026-02-28 20:34:35', 1, 'Test initial deposit', '2026-02-28 20:34:35', '2026-02-28 20:34:35', NULL),
(6, 1, 1, 500.00, 'Cash', '2026-02-28 20:34:35', 1, 'Test initial deposit', '2026-02-28 20:34:35', '2026-02-28 20:34:35', NULL),
(7, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL),
(8, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL),
(9, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL),
(10, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL),
(11, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL),
(12, 2, 1, 500.00, 'Cash', '2026-02-28 20:39:39', 1, NULL, '2026-02-28 20:39:39', '2026-02-28 20:39:39', NULL),
(13, 18, 12, 800.00, 'Cash', '2026-03-02 18:33:26', 1, NULL, '2026-03-02 13:33:26', '2026-03-02 13:33:26', NULL),
(14, 21, 16, 500.00, 'Cash', '2026-03-04 14:57:20', 1, NULL, '2026-03-04 09:57:20', '2026-03-04 09:57:20', NULL);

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
(1, 3, 8, 'Complete Blood Count', NULL, NULL, NULL, NULL, NULL, '2026-03-02 11:32:35', '2026-03-02 11:32:35'),
(2, 4, 3, 'blood count', NULL, 'mg', NULL, NULL, NULL, '2026-03-02 13:14:29', '2026-03-02 13:14:29'),
(6, 8, 8, 'Complete Blood Count', NULL, NULL, NULL, NULL, NULL, '2026-03-02 13:30:18', '2026-03-02 13:30:18'),
(7, 9, 8, 'Complete Blood Count', NULL, NULL, NULL, NULL, NULL, '2026-03-02 13:31:02', '2026-03-02 13:31:02'),
(8, 10, 8, 'Complete Blood Count', NULL, NULL, NULL, NULL, NULL, '2026-03-02 13:32:57', '2026-03-02 13:32:57'),
(10, 11, 8, 'Complete Blood Count', '25', NULL, '10.00 - 50.00', 10.00, 50.00, '2026-03-02 13:34:33', '2026-03-02 13:34:33'),
(11, 12, 5, 'GPU', NULL, 'mg', NULL, NULL, NULL, '2026-03-02 13:38:27', '2026-03-02 13:38:27'),
(13, 13, 5, 'GPU', '12', 'mg', '10.00 - 50.00', 10.00, 50.00, '2026-03-02 13:41:03', '2026-03-02 13:41:03'),
(14, 14, 6, 'Verify Test 1', NULL, NULL, NULL, NULL, NULL, '2026-03-04 09:56:33', '2026-03-04 09:56:33'),
(16, 15, 6, 'Verify Test 1', '51', NULL, '10.00 - 50.00', 10.00, 50.00, '2026-03-04 09:57:40', '2026-03-04 09:57:40');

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
(1, 'Admin', '2026-03-02 06:28:17', '2026-03-02 06:28:17'),
(2, 'Receptionist', '2026-03-02 06:28:17', '2026-03-02 06:28:17'),
(3, 'Technician', '2026-03-02 06:28:17', '2026-03-02 06:28:17');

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
('1MDYjB8R7bPdtqyDgiqqk2iv24yhjDYF1l5AeJTK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiY0hJNzNlRnFzQkxJY1V2NGZPT3o4TThkdGgxZ29xQlpieDBOcXV6UCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbGFiLXJlcG9ydHMiO3M6NToicm91dGUiO3M6MTc6ImxhYi1yZXBvcnRzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1772478621),
('hKAhXT7vja1BkQ28x868RYWX7dMVeFzzdgpulG4D', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYjE4bloyQTVYRE90MjNkMnZZclpIMFdsSjlZMVF4NDVWR0dYVERoQyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZG9jdG9ycyI7czo1OiJyb3V0ZSI7czoxMzoiZG9jdG9ycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1772639505);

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
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
(2, 3, 'male', 11.00, 16.00, '2026-02-26 01:38:12', '2026-02-26 01:38:12'),
(3, 5, 'female', 4.50, 11.00, '2026-02-26 01:57:45', '2026-02-26 01:57:45'),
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
(1, 'Admin User', 'admin', 'admin@labsys.com', '$2y$12$6mxlQRkjlEQ6rw5cNrq3lu2iS97.Kqg1/cPFhOMYzOYGzVU8oKUWe', 1, 1, 0, 0, NULL, NULL, NULL, '2026-03-02 06:28:18', '2026-03-02 06:32:16'),
(2, 'Muhammad adeel', 'Adeel16', 'adeel@labsys.com', '$2y$12$S4x8u5OZaf3WBczjQbnq6.y613/poDA8cHLo9S6AhCrI3WR5XPsEW', 2, 1, 0, 0, NULL, NULL, NULL, '2026-03-02 06:28:19', '2026-03-02 06:28:19'),
(3, 'Arfat Muzammil', 'Arfat17', 'arfat@labsys.com', '$2y$12$JjcAnSNnayezapY7z10jgeS1dagUsvHRLokegFEJS1qRht0rLeL8a', 3, 1, 0, 0, NULL, NULL, NULL, '2026-03-02 06:28:19', '2026-03-02 06:28:19');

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
-- Indexes for table `cash_entries`
--
ALTER TABLE `cash_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_entries_user_id_foreign` (`user_id`),
  ADD KEY `cash_entries_entry_date_index` (`entry_date`);

--
-- Indexes for table `daily_sales_reports`
--
ALTER TABLE `daily_sales_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `daily_sales_reports_report_date_unique` (`report_date`),
  ADD KEY `daily_sales_reports_finalized_by_foreign` (`finalized_by`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctors_status_index` (`status`),
  ADD KEY `doctors_doctor_name_index` (`doctor_name`);

--
-- Indexes for table `doctor_commissions`
--
ALTER TABLE `doctor_commissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `doctor_commissions_invoice_id_unique` (`invoice_id`),
  ADD KEY `doctor_commissions_patient_id_foreign` (`patient_id`),
  ADD KEY `doctor_commissions_doctor_id_index` (`doctor_id`),
  ADD KEY `doctor_commissions_status_index` (`status`),
  ADD KEY `doctor_commissions_created_at_index` (`created_at`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_expense_category_id_foreign` (`expense_category_id`),
  ADD KEY `expenses_user_id_foreign` (`user_id`),
  ADD KEY `expenses_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `expense_attachments`
--
ALTER TABLE `expense_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expense_attachments_expense_id_foreign` (`expense_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expense_categories_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `financial_summaries`
--
ALTER TABLE `financial_summaries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fs_period_unique` (`period_type`,`start_date`,`end_date`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `patients_phone_index` (`phone`),
  ADD KEY `patients_doctor_id_foreign` (`doctor_id`);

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
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `cash_entries`
--
ALTER TABLE `cash_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `daily_sales_reports`
--
ALTER TABLE `daily_sales_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctor_commissions`
--
ALTER TABLE `doctor_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_attachments`
--
ALTER TABLE `expense_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `financial_summaries`
--
ALTER TABLE `financial_summaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `report_results`
--
ALTER TABLE `report_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cash_entries`
--
ALTER TABLE `cash_entries`
  ADD CONSTRAINT `cash_entries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `daily_sales_reports`
--
ALTER TABLE `daily_sales_reports`
  ADD CONSTRAINT `daily_sales_reports_finalized_by_foreign` FOREIGN KEY (`finalized_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `doctor_commissions`
--
ALTER TABLE `doctor_commissions`
  ADD CONSTRAINT `doctor_commissions_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctor_commissions_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctor_commissions_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_expense_category_id_foreign` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`),
  ADD CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `expense_attachments`
--
ALTER TABLE `expense_attachments`
  ADD CONSTRAINT `expense_attachments_expense_id_foreign` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `patients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `patients_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD CONSTRAINT `patient_visits_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `patient_visits_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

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
