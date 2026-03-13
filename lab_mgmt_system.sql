-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2026 at 07:23 PM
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
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `backups`
--

CREATE TABLE `backups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` bigint(20) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `status` enum('success','failed') NOT NULL DEFAULT 'success',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('laboratory-management-system-cache-admin@labsys.comadmin|127.0.0.1', 'i:1;', 1773069943),
('laboratory-management-system-cache-admin@labsys.comadmin|127.0.0.1:timer', 'i:1773069943;', 1773069943),
('laboratory-management-system-cache-admin2@labsys.com|127.0.0.1', 'i:1;', 1772412217),
('laboratory-management-system-cache-admin2@labsys.com|127.0.0.1:timer', 'i:1772412217;', 1772412217),
('laravel-cache-admin@demo.com|127.0.0.1', 'i:1;', 1773253328),
('laravel-cache-admin@demo.com|127.0.0.1:timer', 'i:1773253328;', 1773253328);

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
(1, 10000.00, 'in', 'correction', NULL, 1, '2026-03-09 19:20:42', '2026-03-09 14:20:42', '2026-03-09 14:20:42', NULL);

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
(1, 'Dr Zaffar Gujjar', '03007729424', 'percentage', 20.00, 'active', '2026-03-09 13:29:51', '2026-03-09 13:29:51', NULL),
(2, 'Dr Salman Majeed', '03007729424', 'percentage', 15.00, 'active', '2026-03-09 14:21:27', '2026-03-09 14:21:27', NULL);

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
(1, 1, 3, 2, 800.00, 160.00, 'pending', NULL, '2026-03-09 13:49:24', '2026-03-09 13:49:24'),
(2, 1, 4, 3, 800.00, 160.00, 'pending', NULL, '2026-03-09 13:50:19', '2026-03-09 13:50:19'),
(3, 1, 5, 4, 800.00, 160.00, 'pending', NULL, '2026-03-09 13:51:16', '2026-03-09 13:51:16'),
(4, 1, 6, 5, 800.00, 160.00, 'paid', '2026-03-09 13:54:13', '2026-03-09 13:51:26', '2026-03-09 13:54:13'),
(5, 1, 11, 8, 2300.00, 460.00, 'pending', NULL, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(6, 1, 12, 9, 2300.00, 460.00, 'pending', NULL, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(8, 2, 14, 11, 700.00, 105.00, 'pending', NULL, '2026-03-11 14:17:52', '2026-03-11 14:17:52'),
(9, 2, 15, 12, 700.00, 105.00, 'pending', NULL, '2026-03-11 14:18:07', '2026-03-11 14:18:07'),
(10, 2, 16, 13, 3150.00, 472.50, 'pending', NULL, '2026-03-12 11:47:17', '2026-03-12 11:47:17'),
(11, 1, 18, 14, 2400.00, 480.00, 'pending', NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52');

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

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `expense_category_id`, `title`, `description`, `amount`, `payment_method`, `expense_date`, `vendor`, `reference_number`, `user_id`, `status`, `approved_by`, `approved_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'Bill', NULL, 1000.00, 'Cash', '2026-03-09 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-09 13:55:29', '2026-03-09 13:55:29', NULL);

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

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Rent', 'Monthly facility leasing expenses', 1, '2026-03-09 13:22:15', '2026-03-09 13:22:15', NULL),
(2, 'Utilities', 'Electricity, water, gas, and internet bills', 1, '2026-03-09 13:22:15', '2026-03-09 13:22:15', NULL),
(3, 'Reagents & Supplies', 'Laboratory testing kits and chemicals', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL),
(4, 'Salaries', 'Payroll for staff and doctors', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL),
(5, 'Maintenance', 'Equipment repair and facility upkeep', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL),
(6, 'Marketing', 'Advertising and promotional costs', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL),
(7, 'Office Supplies', 'Stationery and administrative materials', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL),
(8, 'Other', 'Miscellaneous laboratory expenses', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL);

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
(1, 'INV-2026-00001', 1, NULL, 800.00, 'percentage', 10.00, 720.00, 720.00, 'Paid', 1, '2026-03-09 13:46:54', '2026-03-09 13:47:08', NULL),
(2, 'INV-2026-00002', 3, 3, 800.00, NULL, NULL, 800.00, 800.00, 'Paid', 1, '2026-03-09 13:49:24', '2026-03-09 13:49:29', NULL),
(3, 'INV-2026-00003', 4, 4, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-09 13:50:19', '2026-03-09 13:50:19', NULL),
(4, 'INV-2026-00004', 5, 5, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16', NULL),
(5, 'INV-2026-00005', 6, 6, 800.00, NULL, NULL, 800.00, 800.00, 'Paid', 1, '2026-03-09 13:51:26', '2026-03-09 13:52:04', NULL),
(6, 'INV-2026-00006', 9, 9, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15', NULL),
(7, 'INV-2026-00007', 10, 10, 800.00, NULL, NULL, 800.00, 0.00, 'Unpaid', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45', NULL),
(8, 'INV-2026-00008', 11, 11, 2300.00, NULL, NULL, 2300.00, 0.00, 'Unpaid', 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58', NULL),
(9, 'INV-2026-00009', 12, 12, 2300.00, NULL, NULL, 2300.00, 2300.00, 'Paid', 1, '2026-03-09 14:07:20', '2026-03-09 14:22:20', NULL),
(11, 'INV-2026-00010', 14, 14, 800.00, 'fixed', 100.00, 700.00, 600.00, 'Partial', 1, '2026-03-11 14:17:51', '2026-03-11 14:17:52', NULL),
(12, 'INV-2026-00011', 15, 15, 800.00, 'fixed', 100.00, 700.00, 700.00, 'Paid', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:28', NULL),
(13, 'INV-2026-00012', 16, 16, 3500.00, 'percentage', 10.00, 3150.00, 2700.00, 'Partial', 1, '2026-03-12 11:47:16', '2026-03-12 11:58:12', NULL),
(14, 'INV-2026-00013', 18, 18, 3000.00, 'percentage', 20.00, 2400.00, 1800.00, 'Partial', 1, '2026-03-12 12:09:52', '2026-03-12 12:09:52', NULL),
(15, 'INV-2026-00014', 20, 20, 1800.00, 'percentage', 10.00, 1620.00, 1000.00, 'Partial', 1, '2026-03-13 09:10:22', '2026-03-13 09:10:22', NULL),
(16, 'INV-2026-00015', 21, 21, 1800.00, 'percentage', 10.00, 1620.00, 1620.00, 'Paid', 1, '2026-03-13 09:10:26', '2026-03-13 09:12:12', NULL);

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
(1, 1, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 13:46:54', '2026-03-09 13:46:54'),
(2, 2, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 13:49:24', '2026-03-09 13:49:24'),
(3, 3, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 13:50:19', '2026-03-09 13:50:19'),
(4, 4, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 13:51:16', '2026-03-09 13:51:16'),
(5, 5, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 13:51:26', '2026-03-09 13:51:26'),
(6, 6, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 13:58:15', '2026-03-09 13:58:15'),
(7, 7, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 14:01:45', '2026-03-09 14:01:45'),
(8, 8, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(9, 8, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(10, 8, 'App\\Models\\Test', 3, 'Sugar', 300.00, 1, 300.00, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(11, 9, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(12, 9, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(13, 9, 'App\\Models\\Test', 3, 'Sugar', 300.00, 1, 300.00, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(15, 11, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-11 14:17:51', '2026-03-11 14:17:51'),
(16, 12, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-11 14:18:07', '2026-03-11 14:18:07'),
(17, 13, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-12 11:47:17', '2026-03-12 11:47:17'),
(18, 13, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-12 11:47:17', '2026-03-12 11:47:17'),
(19, 13, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-03-12 11:47:17', '2026-03-12 11:47:17'),
(20, 14, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(21, 14, 'App\\Models\\Test', 4, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(22, 14, 'App\\Models\\Test', 6, 'Fasting Blood Sugar', 400.00, 1, 400.00, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(23, 14, 'App\\Models\\Test', 9, 'Renal Function Test', 1000.00, 1, 1000.00, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(24, 15, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(25, 15, 'App\\Models\\Test', 9, 'Renal Function Test', 1000.00, 1, 1000.00, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(26, 16, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-13 09:10:26', '2026-03-13 09:10:26'),
(27, 16, 'App\\Models\\Test', 9, 'Renal Function Test', 1000.00, 1, 1000.00, '2026-03-13 09:10:26', '2026-03-13 09:10:26');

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"dfbfa486-406f-48f4-9ce8-79ba79cd8774\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Mahnoor Khalil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03002154789\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00016\\\";s:9:\\\"patientId\\\";i:17;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773334584,\"delay\":null}', 0, NULL, 1773334585, 1773334585),
(2, 'default', '{\"uuid\":\"f9ab46a1-79c0-48cf-84e7-9f5a2e523ef8\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Mahnoor Khalil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03002154789\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00016\\\";s:9:\\\"patientId\\\";i:17;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773334585,\"delay\":null}', 0, NULL, 1773334585, 1773334585),
(3, 'default', '{\"uuid\":\"61168ced-6f65-4ee1-8edf-1e5fb6bebbb5\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:8:\\\"Maaz Ali\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00018\\\";s:9:\\\"patientId\\\";i:19;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773335446,\"delay\":null}', 0, NULL, 1773335446, 1773335446),
(4, 'default', '{\"uuid\":\"4f7aca1a-836b-4ecf-9975-cc9a51a83bd9\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:8:\\\"Maaz Ali\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00018\\\";s:9:\\\"patientId\\\";i:19;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773335446,\"delay\":null}', 0, NULL, 1773335446, 1773335446),
(5, 'default', '{\"uuid\":\"9e20008f-9106-40f1-96e1-b8d2fa7b1d9e\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Akhtar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00020\\\";s:9:\\\"patientId\\\";i:21;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773411102,\"delay\":null}', 0, NULL, 1773411102, 1773411102),
(6, 'default', '{\"uuid\":\"35f33d2b-4771-4fd4-bedc-9f5499ba109b\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Akhtar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00020\\\";s:9:\\\"patientId\\\";i:21;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773411103,\"delay\":null}', 0, NULL, 1773411103, 1773411103);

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
  `verification_token` varchar(64) DEFAULT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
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

INSERT INTO `lab_reports` (`id`, `patient_id`, `visit_id`, `report_number`, `report_date`, `status`, `verification_token`, `qr_code_path`, `verified_at`, `total_amount`, `paid_amount`, `payment_status`, `created_by`, `created_at`, `updated_at`, `generated_by`, `generated_at`, `pdf_file_path`) VALUES
(1, 1, 1, 'REP-2026-00001', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:45:06', '2026-03-09 13:45:06', NULL, NULL, NULL),
(2, 2, 2, 'REP-2026-00002', '2026-03-09', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:45:25', '2026-03-09 13:45:37', NULL, NULL, NULL),
(3, 3, 3, 'REP-2026-00003', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:49:24', '2026-03-09 13:49:24', NULL, NULL, NULL),
(4, 4, 4, 'REP-2026-00004', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:50:18', '2026-03-09 13:50:18', NULL, NULL, NULL),
(5, 5, 5, 'REP-2026-00005', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16', NULL, NULL, NULL),
(6, 6, 6, 'REP-2026-00006', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:51:26', '2026-03-09 13:51:26', NULL, NULL, NULL),
(7, 7, 7, 'REP-2026-00007', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:52:59', '2026-03-09 13:52:59', NULL, NULL, NULL),
(8, 8, 8, 'REP-2026-00008', '2026-03-09', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:53:00', '2026-03-09 13:53:12', NULL, NULL, NULL),
(9, 9, 9, 'REP-2026-00009', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15', NULL, NULL, NULL),
(10, 10, 10, 'REP-2026-00010', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45', NULL, NULL, NULL),
(11, 11, 11, 'REP-2026-00011', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58', NULL, NULL, NULL),
(12, 12, 12, 'REP-2026-00012', '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 14:07:20', '2026-03-09 14:07:20', NULL, NULL, NULL),
(14, 14, 14, 'REP-2026-00013', '2026-03-11', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-11 14:17:51', '2026-03-11 14:17:51', NULL, NULL, NULL),
(15, 15, 15, 'REP-2026-00014', '2026-03-11', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:07', NULL, NULL, NULL),
(16, 16, 16, 'REP-2026-00015', '2026-03-12', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 11:47:16', '2026-03-12 11:47:16', NULL, NULL, NULL),
(17, 17, 17, 'REP-2026-00016', '2026-03-12', 'Completed', 'vnezeA8MxQEh7jo8DaXpJ7wFmeJMWsDOwgDUJHhpe5eazoLkm0pfWs7zWNQHIjB3', 'lab_report_17.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 11:50:14', '2026-03-12 11:56:24', NULL, NULL, NULL),
(18, 18, 18, 'REP-2026-00017', '2026-03-12', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 12:09:52', '2026-03-12 12:09:52', NULL, NULL, NULL),
(19, 19, 19, 'REP-2026-00018', '2026-03-12', 'Completed', '4k5iNeRcODdQDC409hhOiku1dCwpkPAuEkTLbe2Dd6SF1iZCvvW39pmuidKkb94d', 'lab_report_19.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 12:10:05', '2026-03-12 12:11:22', 1, '2026-03-12 12:11:22', 'lab-reports/2026/03/Report_REP-2026-00018_20260312_171122.pdf'),
(20, 20, 20, 'REP-2026-00019', '2026-03-13', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-13 09:10:21', '2026-03-13 09:10:21', NULL, NULL, NULL),
(21, 21, 21, 'REP-2026-00020', '2026-03-13', 'Completed', '7ttElOuY6cHYTJtUrWkpPb5ER8ilM6HfRPBbS3kC0itvTy8jBYdvZ43wJBDx2kCJ', 'lab_report_21.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-13 09:10:25', '2026-03-13 09:11:37', NULL, NULL, NULL);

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
(5, '2026_02_22_220000_add_password_security_fields', 1),
(6, '2026_02_22_220001_create_security_logs_table', 1),
(7, '2026_02_23_000000_create_patients_table', 1),
(8, '2026_02_24_000001_add_soft_deletes_and_registration_date_to_patients_table', 1),
(9, '2026_02_24_000002_create_patient_visits_table', 1),
(10, '2026_02_26_100000_create_test_categories_table', 1),
(11, '2026_02_26_100001_create_tests_table', 1),
(12, '2026_02_26_100002_create_test_normal_ranges_table', 1),
(13, '2026_02_26_100003_create_packages_table', 1),
(14, '2026_02_26_100004_create_package_test_table', 1),
(15, '2026_02_26_150000_create_reports_table', 1),
(16, '2026_02_26_150001_create_report_tests_table', 1),
(17, '2026_02_26_154116_add_discount_fields_to_packages_table', 1),
(18, '2026_02_26_154116_add_pricing_fields_to_report_tables', 1),
(19, '2026_02_26_160000_add_unit_snapshot_to_report_tests_table', 1),
(20, '2026_02_27_000000_create_lab_reports_table', 1),
(21, '2026_02_27_000001_create_report_results_table', 1),
(22, '2026_02_27_172418_add_pdf_fields_to_lab_reports_table', 1),
(23, '2026_02_27_200000_create_test_components_table', 1),
(24, '2026_02_27_210000_add_range_fields_to_components_and_results', 1),
(25, '2026_02_28_103536_add_billing_columns_to_lab_reports_table', 1),
(26, '2026_02_28_202716_create_invoices_table', 1),
(27, '2026_02_28_202717_create_invoice_items_table', 1),
(28, '2026_02_28_202718_create_payments_table', 1),
(29, '2026_03_01_085222_create_cash_entries_table', 1),
(30, '2026_03_01_085223_create_daily_sales_reports_table', 1),
(31, '2026_03_01_085223_create_financial_summaries_table', 1),
(32, '2026_03_01_185140_create_expense_categories_table', 1),
(33, '2026_03_01_185140_create_expenses_table', 1),
(34, '2026_03_01_185143_create_expense_attachments_table', 1),
(35, '2026_03_02_180000_add_cnic_and_marital_status_to_patients_table', 1),
(36, '2026_03_02_194900_add_new_fields_to_patients_table', 1),
(37, '2026_03_04_190000_create_doctors_table', 1),
(38, '2026_03_04_190001_create_doctor_commissions_table', 1),
(39, '2026_03_04_190002_add_doctor_id_to_patients_table', 1),
(40, '2026_03_09_140000_create_reagents_table', 1),
(41, '2026_03_09_143503_create_reagent_batches_table', 1),
(42, '2026_03_09_150631_add_active_and_description_to_reagents_table', 1),
(43, '2026_03_09_150643_add_purchase_and_invoice_to_reagent_batches_table', 1),
(44, '2026_03_09_150651_create_stock_movements_table', 1),
(45, '2026_03_10_230000_create_backups_table', 2),
(46, '2026_03_11_000000_create_sms_notifications_table', 2),
(47, '2026_03_11_010000_create_appointments_table', 3),
(48, '2026_03_11_020000_add_portal_fields_to_patients_table', 3),
(49, '2026_03_11_020000_add_qr_verification_to_reports_table', 3),
(50, '2026_03_11_020001_create_patient_password_reset_tokens_table', 4),
(51, '2026_03_11_020002_create_patient_notifications_table', 4),
(52, '2026_03_12_000000_add_methodology_to_test_components_and_report_results', 5);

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
(1, 'complete health packages', NULL, 490.00, 'fixed', 10.00, 1, '2026-03-10 14:24:56', '2026-03-10 14:24:56', NULL);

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
(1, 1, 1);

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
  `blood_group` varchar(10) DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `portal_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `cnic` varchar(15) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `registration_date` date NOT NULL DEFAULT '2026-03-09',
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

INSERT INTO `patients` (`id`, `mr_number`, `name`, `age`, `gender`, `blood_group`, `marital_status`, `phone`, `email`, `password`, `phone_verified_at`, `portal_enabled`, `remember_token`, `cnic`, `address`, `registration_date`, `referring_doctor`, `doctor_id`, `consultant_doctor`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'LAB-2026-00001', 'Arfat Muzammil', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', NULL, NULL, 1, '2026-03-09 13:45:06', '2026-03-09 13:45:06', NULL),
(2, 'LAB-2026-00002', 'Arfat Muzammil', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:45:25', '2026-03-09 13:45:25', NULL),
(3, 'LAB-2026-00003', 'MAaz', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:49:24', '2026-03-09 13:49:24', NULL),
(4, 'LAB-2026-00004', 'Zubair', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:50:18', '2026-03-09 13:50:18', NULL),
(5, 'LAB-2026-00005', 'Zubair', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16', NULL),
(6, 'LAB-2026-00006', 'Zubair', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:51:26', '2026-03-09 13:51:26', NULL),
(7, 'LAB-2026-00007', 'Zubair', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:52:59', '2026-03-09 13:52:59', NULL),
(8, 'LAB-2026-00008', 'Zubair', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:53:00', '2026-03-09 13:53:00', NULL),
(9, 'LAB-2026-00009', 'Arfat Muzammil', 34, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', NULL, NULL, 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15', NULL),
(10, 'LAB-2026-00010', 'Arfat Muzammil', 34, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', NULL, 'Dr Muhammad Yar', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45', NULL),
(11, 'LAB-2026-00011', 'Maaz', 21, 'Male', 'A+', 'Single', '03007729424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58', NULL),
(12, 'LAB-2026-00012', 'Maaz', 21, 'Male', 'A+', 'Single', '03007729424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 14:07:20', '2026-03-09 14:07:20', NULL),
(14, 'LAB-2026-00013', 'Zubair', 29, 'Male', 'B+', 'Married', '03007724424', 'zubair@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'Mailsi', '2026-03-11', '', 2, 'Dr Sana Majeed', 1, '2026-03-11 14:17:50', '2026-03-11 14:17:50', NULL),
(15, 'LAB-2026-00014', 'Zubair', 29, 'Male', 'B+', 'Married', '03007724424', 'zubair@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'Mailsi', '2026-03-11', '', 2, 'Dr Sana Majeed', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:07', NULL),
(16, 'LAB-2026-00015', 'Mahnoor Khalil', 23, 'Female', 'A+', 'Single', '03002154789', 'mahnoorkahlil@gmail.com', NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-12', '', 2, 'Dr Ahmad Naeem', 1, '2026-03-12 11:47:16', '2026-03-12 11:47:16', NULL),
(17, 'LAB-2026-00016', 'Mahnoor Khalil', 23, 'Female', 'A+', 'Single', '03002154789', 'mahnoorkahlil@gmail.com', NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-12', '', 2, 'Dr Ahmad Naeem', 1, '2026-03-12 11:50:14', '2026-03-12 11:50:14', NULL),
(18, 'LAB-2026-00017', 'Maaz Ali', 22, 'Male', 'B+', 'Single', '03007729424', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-12', '', 1, NULL, 1, '2026-03-12 12:09:51', '2026-03-12 12:09:51', NULL),
(19, 'LAB-2026-00018', 'Maaz Ali', 22, 'Male', 'B+', 'Single', '03007729424', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-12', '', 1, NULL, 1, '2026-03-12 12:10:05', '2026-03-12 12:10:05', NULL),
(20, 'LAB-2026-00019', 'Akhtar', 23, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-13', '', NULL, NULL, 1, '2026-03-13 09:10:21', '2026-03-13 09:10:21', NULL),
(21, 'LAB-2026-00020', 'Akhtar', 23, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-13', '', NULL, NULL, 1, '2026-03-13 09:10:25', '2026-03-13 09:10:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_notifications`
--

CREATE TABLE `patient_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_password_reset_tokens`
--

CREATE TABLE `patient_password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 1, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:45:06', '2026-03-09 13:45:06'),
(2, 2, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:45:25', '2026-03-09 13:45:25'),
(3, 3, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:49:24', '2026-03-09 13:49:24'),
(4, 4, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:50:18', '2026-03-09 13:50:18'),
(5, 5, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16'),
(6, 6, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:51:26', '2026-03-09 13:51:26'),
(7, 7, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:52:59', '2026-03-09 13:52:59'),
(8, 8, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:53:00', '2026-03-09 13:53:00'),
(9, 9, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15'),
(10, 10, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45'),
(11, 11, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(12, 12, '2026-03-09', 'Initial registration visit.', 1, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(14, 14, '2026-03-11', 'Initial registration visit.', 1, '2026-03-11 14:17:50', '2026-03-11 14:17:50'),
(15, 15, '2026-03-11', 'Initial registration visit.', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:07'),
(16, 16, '2026-03-12', 'Initial registration visit.', 1, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(17, 17, '2026-03-12', 'Initial registration visit.', 1, '2026-03-12 11:50:14', '2026-03-12 11:50:14'),
(18, 18, '2026-03-12', 'Initial registration visit.', 1, '2026-03-12 12:09:51', '2026-03-12 12:09:51'),
(19, 19, '2026-03-12', 'Initial registration visit.', 1, '2026-03-12 12:10:05', '2026-03-12 12:10:05'),
(20, 20, '2026-03-13', 'Initial registration visit.', 1, '2026-03-13 09:10:21', '2026-03-13 09:10:21'),
(21, 21, '2026-03-13', 'Initial registration visit.', 1, '2026-03-13 09:10:25', '2026-03-13 09:10:25');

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
(1, 1, 1, 720.00, 'Cash', '2026-03-09 18:47:08', 1, NULL, '2026-03-09 13:47:08', '2026-03-09 13:47:08', NULL),
(2, 2, 3, 800.00, 'Cash', '2026-03-09 18:49:29', 1, NULL, '2026-03-09 13:49:29', '2026-03-09 13:49:29', NULL),
(3, 5, 6, 800.00, 'Cash', '2026-03-09 18:52:04', 1, NULL, '2026-03-09 13:52:04', '2026-03-09 13:52:04', NULL),
(4, 9, 12, 2300.00, 'Cash', '2026-03-09 19:22:20', 1, NULL, '2026-03-09 14:22:20', '2026-03-09 14:22:20', NULL),
(5, 11, 14, 600.00, 'Cash', '2026-03-11 19:17:52', 1, 'Advance payment during registration', '2026-03-11 14:17:52', '2026-03-11 14:17:52', NULL),
(6, 12, 15, 600.00, 'Cash', '2026-03-11 19:18:07', 1, 'Advance payment during registration', '2026-03-11 14:18:07', '2026-03-11 14:18:07', NULL),
(7, 12, 15, 100.00, 'Cash', '2026-03-11 19:18:28', 1, NULL, '2026-03-11 14:18:28', '2026-03-11 14:18:28', NULL),
(8, 13, 16, 2500.00, 'Cash', '2026-03-12 16:47:17', 1, 'Advance payment during registration', '2026-03-12 11:47:17', '2026-03-12 11:47:17', NULL),
(9, 13, 16, 200.00, 'Cash', '2026-03-12 16:58:12', 1, NULL, '2026-03-12 11:58:12', '2026-03-12 11:58:12', NULL),
(10, 14, 18, 1800.00, 'Cash', '2026-03-12 17:09:52', 1, 'Advance payment during registration', '2026-03-12 12:09:52', '2026-03-12 12:09:52', NULL),
(11, 15, 20, 1000.00, 'Cash', '2026-03-13 14:10:22', 1, 'Advance payment during registration', '2026-03-13 09:10:22', '2026-03-13 09:10:22', NULL),
(12, 16, 21, 1000.00, 'Cash', '2026-03-13 14:10:26', 1, 'Advance payment during registration', '2026-03-13 09:10:26', '2026-03-13 09:10:26', NULL),
(13, 16, 21, 620.00, 'Cash', '2026-03-13 14:12:12', 1, NULL, '2026-03-13 09:12:12', '2026-03-13 09:12:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reagents`
--

CREATE TABLE `reagents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(255) NOT NULL,
  `minimum_level` decimal(10,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `stock_status` enum('Normal','Low','Critical') NOT NULL DEFAULT 'Normal',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `supplier` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `last_updated` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reagents`
--

INSERT INTO `reagents` (`id`, `name`, `item_code`, `category`, `quantity`, `unit`, `minimum_level`, `description`, `stock_status`, `is_active`, `supplier`, `notes`, `last_updated`, `created_at`, `updated_at`) VALUES
(1, 'Blood Collection Tubes (EDTA)', 'INV-101', 'Consumable', 1200.00, 'Pieces', 200.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 13:22:16', '2026-03-09 13:22:16', '2026-03-09 13:22:16'),
(2, 'Microscope Slides', 'INV-104', 'Consumable', 500.00, 'Pieces', 100.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 13:22:16', '2026-03-09 13:22:16', '2026-03-09 13:22:16'),
(3, 'Normal Saline 0.9%', 'INV-106', 'Chemical', 80.00, 'Bottles', 20.00, NULL, 'Normal', 1, 'Pharma Solutions', NULL, '2026-03-09 13:22:16', '2026-03-09 13:22:16', '2026-03-09 13:22:16'),
(4, 'Petri Dishes', 'INV-107', 'Glassware', 250.00, 'Pieces', 50.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(5, 'Nitrile Gloves (M)', 'INV-110', 'PPE', 30.00, 'Boxes', 10.00, NULL, 'Normal', 1, 'SafeHands Ltd.', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(6, 'Alcohol Swabs', 'INV-111', 'Consumable', 400.00, 'Pieces', 1.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:38:03'),
(7, 'Glucose Reagent Kit', 'INV-102', 'Reagent', 8.00, 'Kits', 10.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(8, 'Disposable Syringes (5ml)', 'INV-103', 'Consumable', 85.00, 'Pieces', 200.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(9, 'Urine Test Strips', 'INV-105', 'Reagent', 12.00, 'Boxes', 20.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(10, 'CBC Reagent Pack', 'INV-108', 'Reagent', 7.00, 'Packs', 15.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(11, 'Centrifuge Tubes (15ml)', 'INV-112', 'Consumable', 30.00, 'Pieces', 50.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(12, 'Liver Function Test Kit', 'INV-109', 'Reagent', 2.00, 'Kits', 10.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 13:22:18', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(13, 'HbA1c Reagent', 'INV-113', 'Reagent', 1.00, 'Kits', 8.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 13:22:18', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(14, 'Thyroid Test Kit (TSH)', 'INV-114', 'Reagent', 0.00, 'Kits', 5.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 13:22:18', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(15, 'Blood Culture Bottles', 'INV-115', 'Consumable', 3.00, 'Bottles', 20.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 13:22:18', '2026-03-09 13:22:18', '2026-03-09 13:22:18');

-- --------------------------------------------------------

--
-- Table structure for table `reagent_batches`
--

CREATE TABLE `reagent_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reagent_id` bigint(20) UNSIGNED NOT NULL,
  `batch_number` varchar(255) NOT NULL,
  `purchase_date` date DEFAULT NULL,
  `manufacture_date` date DEFAULT NULL,
  `expiry_date` date NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(255) NOT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `invoice_number` varchar(255) DEFAULT NULL,
  `expiry_status` enum('Valid','Expiring Soon','Critical','Expired') NOT NULL DEFAULT 'Valid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reagent_batches`
--

INSERT INTO `reagent_batches` (`id`, `reagent_id`, `batch_number`, `purchase_date`, `manufacture_date`, `expiry_date`, `quantity`, `unit`, `supplier`, `invoice_number`, `expiry_status`, `created_at`, `updated_at`) VALUES
(1, 1, 'B-OHFTIB', NULL, '2025-03-09', '2026-02-09', 33.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(2, 1, 'B-JZTG6W', NULL, '2026-02-27', '2027-03-09', 118.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(3, 2, 'B-H0XABZ', NULL, '2025-09-09', '2026-03-11', 27.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(4, 2, 'B-NK3K47', NULL, '2026-02-27', '2027-03-09', 417.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(5, 3, 'B-PI5BKE', NULL, '2025-12-09', '2026-03-21', 89.00, 'Bottles', 'Pharma Solutions', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(6, 3, 'B-2QOL0U', NULL, '2026-02-27', '2026-08-09', 354.00, 'Bottles', 'Pharma Solutions', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(7, 4, 'B-6ZP2UB', NULL, '2026-02-27', '2027-01-09', 386.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(8, 5, 'B-WYGTIF', NULL, '2025-03-09', '2026-02-17', 10.00, 'Boxes', 'SafeHands Ltd.', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(9, 5, 'B-VB3PXO', NULL, '2026-02-27', '2027-03-09', 471.00, 'Boxes', 'SafeHands Ltd.', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(10, 6, 'B-UDXBH1', NULL, '2025-09-09', '2026-03-11', 44.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(11, 6, 'B-VOH02M', NULL, '2026-02-27', '2026-06-09', 323.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(12, 7, 'B-X1GAGE', NULL, '2025-12-09', '2026-04-05', 70.00, 'Kits', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(13, 7, 'B-2IWHAF', NULL, '2026-02-27', '2026-09-09', 431.00, 'Kits', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 13:22:19', '2026-03-09 13:22:19'),
(14, 8, 'B-U2HPCD', NULL, '2026-02-27', '2026-07-09', 443.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(15, 9, 'B-A291W5', NULL, '2025-03-09', '2026-02-05', 38.00, 'Boxes', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(16, 9, 'B-DYGNXE', NULL, '2026-02-27', '2026-08-09', 209.00, 'Boxes', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(17, 10, 'B-EACOL9', NULL, '2025-09-09', '2026-03-15', 70.00, 'Packs', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(18, 10, 'B-WAFEAL', NULL, '2026-02-27', '2026-10-09', 112.00, 'Packs', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(19, 11, 'B-WHKCLQ', NULL, '2025-12-09', '2026-03-29', 139.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(20, 11, 'B-DX9UEY', NULL, '2026-02-27', '2026-07-09', 411.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(21, 12, 'B-RHJLIN', NULL, '2026-02-27', '2026-10-09', 266.00, 'Kits', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 13:22:20', '2026-03-09 13:22:20'),
(22, 13, 'B-ZHHCCC', NULL, '2025-03-09', '2026-02-23', 14.00, 'Kits', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 13:22:21', '2026-03-09 13:22:21'),
(23, 13, 'B-I4RAHX', NULL, '2026-02-27', '2027-03-09', 158.00, 'Kits', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 13:22:21', '2026-03-09 13:22:21'),
(24, 14, 'B-XD26WP', NULL, '2025-09-09', '2026-03-11', 72.00, 'Kits', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 13:22:21', '2026-03-09 13:22:21'),
(25, 14, 'B-6DZXEQ', NULL, '2026-02-27', '2027-01-09', 286.00, 'Kits', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 13:22:21', '2026-03-09 13:22:21'),
(26, 15, 'B-JYIRQC', NULL, '2025-12-09', '2026-03-24', 95.00, 'Bottles', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:21', '2026-03-09 13:22:21'),
(27, 15, 'B-FG544L', NULL, '2026-02-27', '2027-01-09', 373.00, 'Bottles', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 13:22:21', '2026-03-09 13:22:21');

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
  `verification_token` varchar(64) DEFAULT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `methodology` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_results`
--

INSERT INTO `report_results` (`id`, `lab_report_id`, `test_id`, `test_component_name`, `result_value`, `unit`, `normal_range`, `normal_range_min`, `normal_range_max`, `methodology`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:45:06', '2026-03-09 13:45:06'),
(3, 2, 1, 'CBC', '12', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-09 13:45:33', '2026-03-09 13:45:33'),
(4, 3, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:49:24', '2026-03-09 13:49:24'),
(5, 4, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:50:18', '2026-03-09 13:50:18'),
(6, 5, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:51:16', '2026-03-09 13:51:16'),
(7, 6, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:51:26', '2026-03-09 13:51:26'),
(8, 7, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:53:00', '2026-03-09 13:53:00'),
(10, 8, 1, 'CBC', '22', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-09 13:53:09', '2026-03-09 13:53:09'),
(11, 9, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 13:58:15', '2026-03-09 13:58:15'),
(12, 10, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:01:45', '2026-03-09 14:01:45'),
(13, 11, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(14, 11, 2, 'RFT', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(15, 11, 3, 'Sugar', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:05:58', '2026-03-09 14:05:58'),
(16, 12, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(17, 12, 2, 'RFT', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(18, 12, 3, 'Sugar', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(20, 14, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-11 14:17:51', '2026-03-11 14:17:51'),
(22, 15, 1, 'CBC', '21', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-11 14:19:04', '2026-03-11 14:19:04'),
(23, 16, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(24, 16, 2, 'RFT', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(25, 16, 5, 'Total Cholesterol', NULL, 'mg/dL', '< 200', 0.00, 199.90, NULL, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(26, 16, 5, 'HDL Cholesterol', NULL, 'mg/dL', '> 40 (M) | > 50 (F)', 40.00, 999.00, NULL, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(27, 16, 5, 'LDL Cholesterol', NULL, 'mg/dL', '< 100', 0.00, 99.90, NULL, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(28, 16, 5, 'Triglycerides', NULL, 'mg/dL', '< 150', 0.00, 149.90, NULL, '2026-03-12 11:47:16', '2026-03-12 11:47:16'),
(35, 17, 1, 'CBC', '36', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-12 11:50:47', '2026-03-12 11:50:47'),
(36, 17, 2, 'RFT', '51', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-12 11:50:47', '2026-03-12 11:50:47'),
(37, 17, 5, 'HDL Cholesterol', '21', 'mg/dL', '50.00 - 999.00', 50.00, 999.00, NULL, '2026-03-12 11:50:47', '2026-03-12 11:50:47'),
(38, 17, 5, 'LDL Cholesterol', '22', 'mg/dL', '0.00 - 99.90', 0.00, 99.90, NULL, '2026-03-12 11:50:47', '2026-03-12 11:50:47'),
(39, 17, 5, 'Total Cholesterol', '11', 'mg/dL', '0.00 - 199.90', 0.00, 199.90, NULL, '2026-03-12 11:50:47', '2026-03-12 11:50:47'),
(40, 17, 5, 'Triglycerides', '25', 'mg/dL', '0.00 - 149.90', 0.00, 149.90, NULL, '2026-03-12 11:50:47', '2026-03-12 11:50:47'),
(41, 18, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(42, 18, 4, 'Hemoglobin', NULL, 'g/dL', 'M: 13.5-17.5 | F: 12.0-15.5 | C: 11.0-16.0', 13.50, 17.50, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(43, 18, 4, 'WBC (White Blood Cells)', NULL, '×10³/µL', 'A: 4.5-11.0 | C: 5.0-14.5', 4.50, 11.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(44, 18, 4, 'RBC (Red Blood Cells)', NULL, '×10⁶/µL', 'M: 4.7-6.1 | F: 4.2-5.4 | C: 4.0-5.5', 4.70, 6.10, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(45, 18, 4, 'Platelets', NULL, '×10³/µL', '150 - 400', 150.00, 400.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(46, 18, 4, 'Hematocrit (HCT)', NULL, '%', 'M: 41-50 | F: 36-48 | C: 35-45', 41.00, 50.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(47, 18, 4, 'MCV (Mean Corpuscular Volume)', NULL, 'fL', '80 - 100', 80.00, 100.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(48, 18, 6, 'Glucose Fasting', NULL, 'mg/dL', '70 - 100', 70.00, 100.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(49, 18, 9, 'Urea', NULL, 'mg/dL', '10 - 50', 10.00, 50.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(50, 18, 9, 'Creatinine', NULL, 'mg/dL', '0.6 - 1.2', 0.60, 1.20, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(51, 18, 9, 'Uric Acid', NULL, 'mg/dL', '3.5 - 7.2 (M) | 2.6 - 6.0 (F)', 3.50, 7.20, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(52, 18, 9, 'BUN (Blood Urea Nitrogen)', NULL, 'mg/dL', '7 - 20', 7.00, 20.00, NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(65, 19, 1, 'CBC', '28', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(66, 19, 4, 'Hematocrit (HCT)', '55', '%', '41.00 - 50.00', 41.00, 50.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(67, 19, 4, 'Hemoglobin', '22', 'g/dL', '13.50 - 17.50', 13.50, 17.50, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(68, 19, 4, 'MCV (Mean Corpuscular Volume)', '11', 'fL', '80.00 - 100.00', 80.00, 100.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(69, 19, 4, 'Platelets', '5', '×10³/µL', '150.00 - 400.00', 150.00, 400.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(70, 19, 4, 'RBC (Red Blood Cells)', '65', '×10⁶/µL', '4.70 - 6.10', 4.70, 6.10, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(71, 19, 4, 'WBC (White Blood Cells)', '24', '×10³/µL', '4.50 - 11.00', 4.50, 11.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(72, 19, 6, 'Glucose Fasting', '2', 'mg/dL', '70.00 - 100.00', 70.00, 100.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(73, 19, 9, 'BUN (Blood Urea Nitrogen)', '1', 'mg/dL', '7.00 - 20.00', 7.00, 20.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(74, 19, 9, 'Creatinine', '25', 'mg/dL', '0.60 - 1.20', 0.60, 1.20, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(75, 19, 9, 'Urea', '87', 'mg/dL', '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(76, 19, 9, 'Uric Acid', '15', 'mg/dL', '3.50 - 7.20', 3.50, 7.20, NULL, '2026-03-12 12:10:38', '2026-03-12 12:10:38'),
(77, 20, 1, 'CBC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(78, 20, 9, 'Urea', NULL, 'mg/dL', '10 - 50', 10.00, 50.00, NULL, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(79, 20, 9, 'Creatinine', NULL, 'mg/dL', '0.6 - 1.2', 0.60, 1.20, NULL, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(80, 20, 9, 'Uric Acid', NULL, 'mg/dL', '3.5 - 7.2 (M) | 2.6 - 6.0 (F)', 3.50, 7.20, NULL, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(81, 20, 9, 'BUN (Blood Urea Nitrogen)', NULL, 'mg/dL', '7 - 20', 7.00, 20.00, NULL, '2026-03-13 09:10:22', '2026-03-13 09:10:22'),
(87, 21, 1, 'CBC', '55', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-13 09:11:25', '2026-03-13 09:11:25'),
(88, 21, 9, 'BUN (Blood Urea Nitrogen)', '12', 'mg/dL', '7.00 - 20.00', 7.00, 20.00, NULL, '2026-03-13 09:11:25', '2026-03-13 09:11:25'),
(89, 21, 9, 'Creatinine', '21', 'mg/dL', '0.60 - 1.20', 0.60, 1.20, NULL, '2026-03-13 09:11:25', '2026-03-13 09:11:25'),
(90, 21, 9, 'Urea', '12', 'mg/dL', '10.00 - 50.00', 10.00, 50.00, NULL, '2026-03-13 09:11:25', '2026-03-13 09:11:25'),
(91, 21, 9, 'Uric Acid', '21', 'mg/dL', '3.50 - 7.20', 3.50, 7.20, NULL, '2026-03-13 09:11:25', '2026-03-13 09:11:25');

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
(1, 'Admin', '2026-03-09 13:22:11', '2026-03-09 13:22:11'),
(2, 'Receptionist', '2026-03-09 13:22:12', '2026-03-09 13:22:12'),
(3, 'Technician', '2026-03-09 13:22:12', '2026-03-09 13:22:12');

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
('vYlklnrSYZ6rmt6KVfz6Z1kNtRPeE3TgUrhyloUp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZDRZVFNLdDNBTXhQY3VBSnlxVk5OVjhYeU1uMDJMYjI4SU85eTdoeCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ0OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbGFiLXJlcG9ydHMvMjEvcHJldmlldyI7czo1OiJyb3V0ZSI7czoxOToibGFiLXJlcG9ydHMucHJldmlldyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1773411173);

-- --------------------------------------------------------

--
-- Table structure for table `sms_notifications`
--

CREATE TABLE `sms_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `provider_response` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reagent_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `movement_type` enum('Stock In','Usage','Adjustment') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `reference_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 1, 'CBC', 'CBC', 800.00, NULL, 1, '2026-03-09 13:44:11', '2026-03-09 13:44:11', NULL),
(2, 2, 'RFT', NULL, 1200.00, NULL, 1, '2026-03-09 14:03:29', '2026-03-09 14:03:29', NULL),
(3, 3, 'Sugar', NULL, 300.00, NULL, 1, '2026-03-09 14:03:47', '2026-03-09 14:03:47', NULL),
(4, 4, 'Complete Blood Count', 'CBC', 800.00, NULL, 1, '2026-03-12 11:44:09', '2026-03-12 11:44:09', NULL),
(5, 5, 'Lipid Profile', 'LP', 1500.00, 'mg/dL', 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10', NULL),
(6, 5, 'Fasting Blood Sugar', 'FBS', 400.00, 'mg/dL', 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10', NULL),
(7, 5, 'Liver Function Test', 'LFT', 1200.00, NULL, 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10', NULL),
(8, 6, 'Thyroid Profile', 'TFT', 2000.00, NULL, 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10', NULL),
(9, 5, 'Renal Function Test', 'RFT', 1000.00, NULL, 1, '2026-03-12 11:44:11', '2026-03-12 11:44:11', NULL);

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
(1, 'CBC', 'Blood Complete', '2026-03-09 13:43:43', '2026-03-09 13:43:43'),
(2, 'RFT', 'RTF', '2026-03-09 14:02:48', '2026-03-09 14:02:48'),
(3, 'Sugar', NULL, '2026-03-09 14:02:59', '2026-03-09 14:02:59'),
(4, 'Hematology', 'Blood cell and component analysis', '2026-03-12 11:44:09', '2026-03-12 11:44:09'),
(5, 'Biochemistry', 'Chemical analysis of blood and body fluids', '2026-03-12 11:44:09', '2026-03-12 11:44:09'),
(6, 'Immunology', 'Hormones and Immune system tests', '2026-03-12 11:44:10', '2026-03-12 11:44:10');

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
  `methodology` varchar(150) DEFAULT NULL,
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

INSERT INTO `test_components` (`id`, `test_id`, `component_name`, `unit`, `normal_range`, `methodology`, `normal_range_min`, `normal_range_max`, `child_min`, `child_max`, `male_min`, `male_max`, `female_min`, `female_max`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 4, 'Hemoglobin', 'g/dL', 'M: 13.5-17.5 | F: 12.0-15.5 | C: 11.0-16.0', NULL, 13.50, 17.50, 11.00, 16.00, 13.50, 17.50, 12.00, 15.50, 1, '2026-03-12 11:44:09', '2026-03-12 11:44:09'),
(2, 4, 'WBC (White Blood Cells)', '×10³/µL', 'A: 4.5-11.0 | C: 5.0-14.5', NULL, 4.50, 11.00, 5.00, 14.50, 4.50, 11.00, 4.50, 11.00, 2, '2026-03-12 11:44:09', '2026-03-12 11:44:09'),
(3, 4, 'RBC (Red Blood Cells)', '×10⁶/µL', 'M: 4.7-6.1 | F: 4.2-5.4 | C: 4.0-5.5', NULL, 4.70, 6.10, 4.00, 5.50, 4.70, 6.10, 4.20, 5.40, 3, '2026-03-12 11:44:09', '2026-03-12 11:44:09'),
(4, 4, 'Platelets', '×10³/µL', '150 - 400', NULL, 150.00, 400.00, 150.00, 400.00, 150.00, 400.00, 150.00, 400.00, 4, '2026-03-12 11:44:09', '2026-03-12 11:44:09'),
(5, 4, 'Hematocrit (HCT)', '%', 'M: 41-50 | F: 36-48 | C: 35-45', NULL, 41.00, 50.00, 35.00, 45.00, 41.00, 50.00, 36.00, 48.00, 5, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(6, 4, 'MCV (Mean Corpuscular Volume)', 'fL', '80 - 100', NULL, 80.00, 100.00, 80.00, 100.00, 80.00, 100.00, 80.00, 100.00, 6, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(7, 5, 'Total Cholesterol', 'mg/dL', '< 200', NULL, 0.00, 199.90, 0.00, 169.90, 0.00, 199.90, 0.00, 199.90, 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(8, 5, 'HDL Cholesterol', 'mg/dL', '> 40 (M) | > 50 (F)', NULL, 40.00, 999.00, 45.00, 999.00, 40.00, 999.00, 50.00, 999.00, 2, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(9, 5, 'LDL Cholesterol', 'mg/dL', '< 100', NULL, 0.00, 99.90, 0.00, 109.90, 0.00, 99.90, 0.00, 99.90, 3, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(10, 5, 'Triglycerides', 'mg/dL', '< 150', NULL, 0.00, 149.90, 0.00, 99.90, 0.00, 149.90, 0.00, 149.90, 4, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(11, 6, 'Glucose Fasting', 'mg/dL', '70 - 100', NULL, 70.00, 100.00, 60.00, 100.00, 70.00, 100.00, 70.00, 100.00, 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(12, 7, 'Bilirubin Total', 'mg/dL', '0.1 - 1.2', NULL, 0.10, 1.20, 0.00, 1.00, 0.10, 1.20, 0.10, 1.20, 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(13, 7, 'Bilirubin Direct', 'mg/dL', '0.0 - 0.3', NULL, 0.00, 0.30, 0.00, 0.20, 0.00, 0.30, 0.00, 0.30, 2, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(14, 7, 'SGPT (ALT)', 'U/L', '7 - 56', NULL, 7.00, 56.00, 5.00, 45.00, 7.00, 56.00, 7.00, 56.00, 3, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(15, 7, 'SGOT (AST)', 'U/L', '8 - 48', NULL, 8.00, 48.00, 10.00, 50.00, 8.00, 48.00, 8.00, 48.00, 4, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(16, 7, 'Alkaline Phosphatase (ALP)', 'IU/L', '44 - 147', NULL, 44.00, 147.00, 100.00, 350.00, 44.00, 147.00, 44.00, 147.00, 5, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(17, 8, 'T3 (Triiodothyronine)', 'ng/mL', '0.8 - 2.0', NULL, 0.80, 2.00, 1.00, 2.50, 0.80, 2.00, 0.80, 2.00, 1, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(18, 8, 'T4 (Thyroxine)', 'mcg/dL', '4.5 - 11.2', NULL, 4.50, 11.20, 5.00, 12.00, 4.50, 11.20, 4.50, 11.20, 2, '2026-03-12 11:44:10', '2026-03-12 11:44:10'),
(19, 8, 'TSH (Thyroid Stimulating Hormone)', 'mIU/L', '0.4 - 4.0', NULL, 0.40, 4.00, 0.50, 5.00, 0.40, 4.00, 0.40, 4.00, 3, '2026-03-12 11:44:11', '2026-03-12 11:44:11'),
(20, 9, 'Urea', 'mg/dL', '10 - 50', NULL, 10.00, 50.00, 8.00, 45.00, 10.00, 50.00, 10.00, 50.00, 1, '2026-03-12 11:44:11', '2026-03-12 11:44:11'),
(21, 9, 'Creatinine', 'mg/dL', '0.6 - 1.2', NULL, 0.60, 1.20, 0.30, 0.70, 0.60, 1.20, 0.50, 1.10, 2, '2026-03-12 11:44:11', '2026-03-12 11:44:11'),
(22, 9, 'Uric Acid', 'mg/dL', '3.5 - 7.2 (M) | 2.6 - 6.0 (F)', NULL, 3.50, 7.20, 2.00, 5.50, 3.50, 7.20, 2.60, 6.00, 3, '2026-03-12 11:44:11', '2026-03-12 11:44:11'),
(23, 9, 'BUN (Blood Urea Nitrogen)', 'mg/dL', '7 - 20', NULL, 7.00, 20.00, 5.00, 18.00, 7.00, 20.00, 7.00, 20.00, 4, '2026-03-12 11:44:11', '2026-03-12 11:44:11');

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
(1, 'Admin User', 'admin', 'admin@labsys.com', '$2y$12$UVDQI7hcD9SdTAixpKqaKeW/Ct3CgaZGnKGnqn0YRsYb3PrLhr5.G', 1, 1, 0, 0, NULL, NULL, NULL, '2026-03-09 13:22:14', '2026-03-09 13:25:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointments_date_time_unique` (`appointment_date`,`appointment_time`),
  ADD KEY `appointments_created_by_foreign` (`created_by`),
  ADD KEY `appointments_patient_id_index` (`patient_id`),
  ADD KEY `appointments_appointment_date_index` (`appointment_date`),
  ADD KEY `appointments_status_index` (`status`);

--
-- Indexes for table `backups`
--
ALTER TABLE `backups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `backups_status_index` (`status`),
  ADD KEY `backups_created_by_index` (`created_by`),
  ADD KEY `backups_created_at_index` (`created_at`);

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
  ADD UNIQUE KEY `lab_reports_verification_token_unique` (`verification_token`),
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
-- Indexes for table `patient_notifications`
--
ALTER TABLE `patient_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_notifications_patient_id_read_at_index` (`patient_id`,`read_at`);

--
-- Indexes for table `patient_password_reset_tokens`
--
ALTER TABLE `patient_password_reset_tokens`
  ADD KEY `patient_password_reset_tokens_email_index` (`email`);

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
-- Indexes for table `reagents`
--
ALTER TABLE `reagents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reagents_item_code_unique` (`item_code`),
  ADD KEY `reagents_quantity_index` (`quantity`),
  ADD KEY `reagents_stock_status_index` (`stock_status`),
  ADD KEY `reagents_category_index` (`category`);

--
-- Indexes for table `reagent_batches`
--
ALTER TABLE `reagent_batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reagent_batches_expiry_date_index` (`expiry_date`),
  ADD KEY `reagent_batches_reagent_id_expiry_status_index` (`reagent_id`,`expiry_status`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reports_report_number_unique` (`report_number`),
  ADD UNIQUE KEY `reports_verification_token_unique` (`verification_token`),
  ADD KEY `reports_doctor_id_foreign` (`doctor_id`),
  ADD KEY `reports_created_by_foreign` (`created_by`),
  ADD KEY `reports_patient_id_report_date_index` (`patient_id`,`report_date`),
  ADD KEY `reports_status_index` (`status`),
  ADD KEY `reports_package_id_foreign` (`package_id`);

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
-- Indexes for table `sms_notifications`
--
ALTER TABLE `sms_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sms_notifications_patient_id_index` (`patient_id`),
  ADD KEY `sms_notifications_status_index` (`status`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_batch_id_foreign` (`batch_id`),
  ADD KEY `stock_movements_user_id_foreign` (`user_id`),
  ADD KEY `stock_movements_reagent_id_created_at_index` (`reagent_id`,`created_at`),
  ADD KEY `stock_movements_movement_type_index` (`movement_type`);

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
-- Indexes for table `test_components`
--
ALTER TABLE `test_components`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_components_test_id_index` (`test_id`);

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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `backups`
--
ALTER TABLE `backups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cash_entries`
--
ALTER TABLE `cash_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expense_attachments`
--
ALTER TABLE `expense_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package_test`
--
ALTER TABLE `package_test`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `patient_notifications`
--
ALTER TABLE `patient_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reagents`
--
ALTER TABLE `reagents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reagent_batches`
--
ALTER TABLE `reagent_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report_results`
--
ALTER TABLE `report_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_notifications`
--
ALTER TABLE `sms_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `test_categories`
--
ALTER TABLE `test_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `test_components`
--
ALTER TABLE `test_components`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `test_normal_ranges`
--
ALTER TABLE `test_normal_ranges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `backups`
--
ALTER TABLE `backups`
  ADD CONSTRAINT `backups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `package_test`
--
ALTER TABLE `package_test`
  ADD CONSTRAINT `package_test_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `package_test_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `patients_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_notifications`
--
ALTER TABLE `patient_notifications`
  ADD CONSTRAINT `patient_notifications_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `reagent_batches`
--
ALTER TABLE `reagent_batches`
  ADD CONSTRAINT `reagent_batches_reagent_id_foreign` FOREIGN KEY (`reagent_id`) REFERENCES `reagents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reports_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reports_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reports_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `report_results`
--
ALTER TABLE `report_results`
  ADD CONSTRAINT `report_results_lab_report_id_foreign` FOREIGN KEY (`lab_report_id`) REFERENCES `lab_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_results_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);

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
-- Constraints for table `sms_notifications`
--
ALTER TABLE `sms_notifications`
  ADD CONSTRAINT `sms_notifications_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `reagent_batches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_reagent_id_foreign` FOREIGN KEY (`reagent_id`) REFERENCES `reagents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tests`
--
ALTER TABLE `tests`
  ADD CONSTRAINT `tests_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `test_categories` (`id`);

--
-- Constraints for table `test_components`
--
ALTER TABLE `test_components`
  ADD CONSTRAINT `test_components_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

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
