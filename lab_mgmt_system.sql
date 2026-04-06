-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 03:14 PM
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
  `photo_path` varchar(255) DEFAULT NULL,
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

INSERT INTO `doctors` (`id`, `doctor_name`, `phone`, `photo_path`, `commission_type`, `commission_value`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Dr Zaffar Gujjar', '03007729424', NULL, 'percentage', 20.00, 'active', '2026-03-09 13:29:51', '2026-03-09 13:29:51', NULL),
(2, 'Dr Salman Majeed', '03007729424', NULL, 'percentage', 15.00, 'active', '2026-03-09 14:21:27', '2026-03-09 14:21:27', NULL),
(3, 'Dr Muhammad Khaild Farooq', '03026363168', NULL, 'percentage', 25.00, 'active', '2026-03-18 10:26:41', '2026-03-18 10:26:41', NULL);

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
(5, 1, 11, 8, 2300.00, 460.00, 'paid', '2026-03-26 08:38:11', '2026-03-09 14:05:58', '2026-03-26 08:38:11'),
(6, 1, 12, 9, 2300.00, 460.00, 'pending', NULL, '2026-03-09 14:07:20', '2026-03-09 14:07:20'),
(8, 2, 14, 11, 700.00, 105.00, 'pending', NULL, '2026-03-11 14:17:52', '2026-03-11 14:17:52'),
(9, 2, 15, 12, 700.00, 105.00, 'pending', NULL, '2026-03-11 14:18:07', '2026-03-11 14:18:07'),
(10, 2, 16, 13, 3150.00, 472.50, 'pending', NULL, '2026-03-12 11:47:17', '2026-03-12 11:47:17'),
(11, 1, 18, 14, 2400.00, 480.00, 'pending', NULL, '2026-03-12 12:09:52', '2026-03-12 12:09:52'),
(12, 1, 37, 19, 300.00, 60.00, 'pending', NULL, '2026-03-18 09:40:27', '2026-03-18 09:40:27'),
(13, 3, 39, 20, 2300.00, 575.00, 'pending', NULL, '2026-03-25 05:57:34', '2026-03-25 05:57:34'),
(14, 1, 40, 21, 2100.00, 420.00, 'pending', NULL, '2026-03-25 06:11:16', '2026-03-25 06:11:16'),
(15, 2, 43, 22, 779.00, 116.85, 'pending', NULL, '2026-03-25 06:38:56', '2026-03-25 06:38:56'),
(17, 3, 55, 24, 2430.00, 607.50, 'paid', '2026-03-26 10:35:20', '2026-03-26 08:30:51', '2026-03-26 10:35:20'),
(18, 3, 66, 26, 1500.00, 375.00, 'pending', NULL, '2026-04-01 05:01:05', '2026-04-01 05:01:05'),
(19, 1, 68, 28, 800.00, 160.00, 'pending', NULL, '2026-04-01 05:18:40', '2026-04-01 05:18:40'),
(20, 1, 69, 29, 4500.00, 900.00, 'pending', NULL, '2026-04-01 07:06:17', '2026-04-01 07:06:17'),
(21, 3, 70, 30, 1900.00, 475.00, 'pending', NULL, '2026-04-01 07:30:59', '2026-04-01 07:30:59'),
(22, 3, 71, 31, 1900.00, 475.00, 'pending', NULL, '2026-04-01 07:33:49', '2026-04-01 07:33:49'),
(23, 3, 72, 32, 2900.00, 725.00, 'pending', NULL, '2026-04-01 07:45:30', '2026-04-01 07:45:30'),
(24, 2, 73, 33, 2600.00, 390.00, 'pending', NULL, '2026-04-01 07:54:00', '2026-04-01 07:54:00'),
(25, 2, 74, 34, 2600.00, 390.00, 'pending', NULL, '2026-04-01 07:55:10', '2026-04-01 07:55:10'),
(26, 1, 75, 35, 1500.00, 300.00, 'pending', NULL, '2026-04-01 07:56:36', '2026-04-01 07:56:36'),
(27, 1, 76, 36, 1300.00, 260.00, 'pending', NULL, '2026-04-01 08:11:22', '2026-04-01 08:11:22'),
(28, 1, 77, 37, 1700.00, 340.00, 'pending', NULL, '2026-04-01 08:13:51', '2026-04-01 08:13:51'),
(29, 1, 81, 38, 2500.00, 500.00, 'pending', NULL, '2026-04-02 11:52:35', '2026-04-02 11:52:35'),
(30, 1, 82, 39, 2500.00, 500.00, 'pending', NULL, '2026-04-02 11:53:19', '2026-04-02 11:53:19'),
(31, 1, 83, 40, 2500.00, 500.00, 'pending', NULL, '2026-04-02 11:53:38', '2026-04-02 11:53:38'),
(32, 1, 110, 42, 3350.00, 670.00, 'pending', NULL, '2026-04-05 13:07:02', '2026-04-05 13:07:02');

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
(1, 2, 'Bill', NULL, 1000.00, 'Cash', '2026-03-09 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-09 13:55:29', '2026-03-09 13:55:29', NULL),
(2, 4, 'Salary Payment - Hassnain Mailk', 'Salary for 2026-03', 10000.00, 'Cash', '2026-03-18 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-18 15:21:13', '2026-03-18 10:21:13', '2026-03-18 10:21:13', NULL),
(3, 9, 'Supplier Payment - Ahmed Supplies', 'Payment to Ahmed Supplies (Ahmed Medical Traders)', 10000.00, 'Cash', '2026-03-18 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-18 15:37:42', '2026-03-18 10:37:42', '2026-03-18 10:37:42', NULL),
(4, 4, 'Salary Payment - Hassnain Mailk', 'Salary for 2026-03', 12000.00, 'Cash', '2026-03-18 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-18 15:43:31', '2026-03-18 10:43:31', '2026-03-18 10:43:31', NULL),
(5, 9, 'Supplier Payment - Ahmed Supplies', 'Payment to Ahmed Supplies (Ahmed Medical Traders)', 2000.00, 'Cash', '2026-03-18 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-18 15:46:00', '2026-03-18 10:46:00', '2026-03-18 10:46:00', NULL),
(6, 9, 'Supplier Payment - Zubair Lab Store', 'Payment to Zubair Lab Store (Zubair Scientific Pvt Ltd)', 1500.00, 'Cash', '2026-03-18 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-18 16:00:10', '2026-03-18 11:00:10', '2026-03-18 11:00:10', NULL),
(7, 2, 'Guest baverages', 'Hassnain ralitives', 260.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 11:16:50', '2026-03-25 11:16:50', NULL),
(8, 2, 'Mushtaq Bhutta', NULL, 600.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 11:20:30', '2026-03-25 11:20:30', NULL),
(9, 2, 'Mushtaq Bhutta', NULL, 600.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 11:20:31', '2026-03-25 11:20:31', NULL),
(10, 2, 'Mushtaq Bhutta', NULL, 600.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 11:20:32', '2026-03-25 11:20:32', NULL),
(11, 2, 'Mushtaq Bhutta', NULL, 600.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 11:20:33', '2026-03-25 11:20:33', NULL),
(12, 8, 'Home Expanse', NULL, 2500.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 11:22:01', '2026-03-25 11:22:01', NULL),
(13, 9, 'Supplier Payment - Ahmed Supplies', 'Payment to Ahmed Supplies (Ahmed Medical Traders)', 2500.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-25 16:24:58', '2026-03-25 11:24:58', '2026-03-25 11:24:58', NULL),
(14, 1, 'Kamati', NULL, 700.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-25 12:37:45', '2026-03-25 12:37:45', NULL),
(15, 9, 'Supplier Payment - Ahmed Supplies', 'Payment to Ahmed Supplies (Ahmed Medical Traders)', 2000.00, 'Cash', '2026-03-25 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-25 17:39:09', '2026-03-25 12:39:09', '2026-03-25 12:39:09', NULL),
(16, 2, 'Coke', NULL, 160.00, 'Cash', '2026-03-26 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-26 08:32:54', '2026-03-26 08:32:54', NULL),
(17, 4, 'Salary Payment - Hassnain Mailk', 'Salary for 2026-03', 1000.00, 'Cash', '2026-03-26 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-26 13:35:19', '2026-03-26 08:35:19', '2026-03-26 08:35:19', NULL),
(18, 9, 'Supplier Payment - Bilal Traders', 'Payment to Bilal Traders (Bilal Lab Equipment Co.)', 1000.00, 'Cash', '2026-03-26 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-26 13:37:03', '2026-03-26 08:37:03', '2026-03-26 08:37:03', NULL);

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
(8, 'Other', 'Miscellaneous laboratory expenses', 1, '2026-03-09 13:22:16', '2026-03-09 13:22:16', NULL),
(9, 'Supplier Payments', 'Payments to salesmen/suppliers', 1, '2026-03-18 10:37:42', '2026-03-18 10:37:42', NULL),
(10, 'Beverages', 'Tea, coffee, water, and other drinks', 1, '2026-03-28 06:44:27', '2026-03-28 06:44:27', NULL),
(11, 'Dinner', 'Dinner expenses for staff or events', 1, '2026-03-28 06:44:27', '2026-03-28 06:44:27', NULL),
(12, 'Lunch', 'Lunch expenses for staff or events', 1, '2026-03-28 06:44:27', '2026-03-28 06:44:27', NULL),
(13, 'Food', 'General food and snacks', 1, '2026-03-28 06:44:27', '2026-03-28 06:44:27', NULL);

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
  `expected_report_date` datetime DEFAULT NULL,
  `status` enum('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `patient_id`, `lab_report_id`, `subtotal`, `discount_type`, `discount_value`, `total_amount`, `paid_amount`, `expected_report_date`, `status`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'INV-2026-00001', 1, NULL, 800.00, 'percentage', 10.00, 720.00, 720.00, NULL, 'Paid', 1, '2026-03-09 13:46:54', '2026-03-09 13:47:08', NULL),
(2, 'INV-2026-00002', 3, 3, 800.00, NULL, NULL, 800.00, 800.00, NULL, 'Paid', 1, '2026-03-09 13:49:24', '2026-03-09 13:49:29', NULL),
(3, 'INV-2026-00003', 4, 4, 800.00, NULL, NULL, 800.00, 0.00, NULL, 'Unpaid', 1, '2026-03-09 13:50:19', '2026-03-09 13:50:19', NULL),
(4, 'INV-2026-00004', 5, 5, 800.00, NULL, NULL, 800.00, 0.00, NULL, 'Unpaid', 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16', NULL),
(5, 'INV-2026-00005', 6, 6, 800.00, NULL, NULL, 800.00, 800.00, NULL, 'Paid', 1, '2026-03-09 13:51:26', '2026-03-09 13:52:04', NULL),
(6, 'INV-2026-00006', 9, 9, 800.00, NULL, NULL, 800.00, 0.00, NULL, 'Unpaid', 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15', NULL),
(7, 'INV-2026-00007', 10, 10, 800.00, NULL, NULL, 800.00, 0.00, NULL, 'Unpaid', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45', NULL),
(8, 'INV-2026-00008', 11, 11, 2300.00, NULL, NULL, 2300.00, 0.00, NULL, 'Unpaid', 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58', NULL),
(9, 'INV-2026-00009', 12, 12, 2300.00, NULL, NULL, 2300.00, 2300.00, NULL, 'Paid', 1, '2026-03-09 14:07:20', '2026-03-09 14:22:20', NULL),
(11, 'INV-2026-00010', 14, 14, 800.00, 'fixed', 100.00, 700.00, 600.00, NULL, 'Partial', 1, '2026-03-11 14:17:51', '2026-03-11 14:17:52', NULL),
(12, 'INV-2026-00011', 15, 15, 800.00, 'fixed', 100.00, 700.00, 700.00, NULL, 'Paid', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:28', NULL),
(13, 'INV-2026-00012', 16, 16, 3500.00, 'percentage', 10.00, 3150.00, 2700.00, NULL, 'Partial', 1, '2026-03-12 11:47:16', '2026-03-12 11:58:12', NULL),
(14, 'INV-2026-00013', 18, 18, 3000.00, 'percentage', 20.00, 2400.00, 1800.00, NULL, 'Partial', 1, '2026-03-12 12:09:52', '2026-03-12 12:09:52', NULL),
(15, 'INV-2026-00014', 20, 20, 1800.00, 'percentage', 10.00, 1620.00, 1000.00, NULL, 'Partial', 1, '2026-03-13 09:10:22', '2026-03-13 09:10:22', NULL),
(16, 'INV-2026-00015', 21, 21, 1800.00, 'percentage', 10.00, 1620.00, 1620.00, NULL, 'Paid', 1, '2026-03-13 09:10:26', '2026-03-13 09:12:12', NULL),
(17, 'INV-2026-00016', 25, 25, 3100.00, 'fixed', 600.00, 2500.00, 2500.00, NULL, 'Paid', 1, '2026-03-17 11:46:09', '2026-03-26 13:42:22', NULL),
(18, 'INV-2026-00017', 29, 29, 3100.00, 'fixed', 600.00, 2500.00, 2500.00, NULL, 'Paid', 1, '2026-03-17 11:50:11', '2026-03-17 11:58:44', NULL),
(19, 'INV-2026-00018', 37, 37, 400.00, 'fixed', 100.00, 300.00, 300.00, NULL, 'Paid', 1, '2026-03-18 09:40:27', '2026-03-18 11:07:12', NULL),
(20, 'INV-2026-00019', 39, 39, 2500.00, 'fixed', 200.00, 2300.00, 2300.00, NULL, 'Paid', 1, '2026-03-25 05:57:34', '2026-03-25 05:57:39', NULL),
(21, 'INV-2026-00020', 40, 40, 2300.00, 'fixed', 200.00, 2100.00, 2100.00, NULL, 'Paid', 1, '2026-03-25 06:11:16', '2026-03-25 06:11:17', NULL),
(22, 'INV-2026-00021', 43, 43, 800.00, 'fixed', 21.00, 779.00, 779.00, NULL, 'Paid', 1, '2026-03-25 06:38:56', '2026-03-25 06:38:56', NULL),
(24, 'INV-2026-00022', 55, 55, 2700.00, 'percentage', 10.00, 2430.00, 2430.00, NULL, 'Paid', 1, '2026-03-26 08:30:51', '2026-03-26 08:30:51', NULL),
(25, 'INV-2026-00023', 62, 62, 1500.00, 'fixed', NULL, 1500.00, 0.00, NULL, 'Unpaid', 2, '2026-03-26 13:31:04', '2026-03-26 13:31:04', NULL),
(26, 'INV-2026-00024', 66, 66, 1500.00, 'fixed', NULL, 1500.00, 0.00, NULL, 'Unpaid', 2, '2026-04-01 05:01:05', '2026-04-01 05:01:05', NULL),
(27, 'INV-2026-00025', 67, 67, 3500.00, 'fixed', NULL, 3500.00, 3500.00, NULL, 'Paid', 2, '2026-04-01 05:09:17', '2026-04-01 05:09:34', NULL),
(28, 'INV-2026-00026', 68, 68, 800.00, 'fixed', NULL, 800.00, 0.00, NULL, 'Unpaid', 2, '2026-04-01 05:18:40', '2026-04-01 05:18:40', NULL),
(29, 'INV-2026-00027', 69, 69, 4500.00, 'percentage', NULL, 4500.00, 0.00, NULL, 'Unpaid', 2, '2026-04-01 07:06:17', '2026-04-01 07:06:17', NULL),
(30, 'INV-2026-00028', 70, 70, 1900.00, 'fixed', NULL, 1900.00, 1900.00, NULL, 'Paid', 2, '2026-04-01 07:30:59', '2026-04-01 07:31:26', NULL),
(31, 'INV-2026-00029', 71, 71, 1900.00, 'fixed', NULL, 1900.00, 0.00, NULL, 'Unpaid', 2, '2026-04-01 07:33:49', '2026-04-01 07:33:49', NULL),
(32, 'INV-2026-00030', 72, 72, 3100.00, 'fixed', 200.00, 2900.00, 0.00, '2026-04-02 09:44:00', 'Unpaid', 2, '2026-04-01 07:45:29', '2026-04-01 07:45:29', NULL),
(33, 'INV-2026-00031', 73, 73, 2600.00, 'fixed', NULL, 2600.00, 0.00, '2026-04-02 06:10:00', 'Unpaid', 2, '2026-04-01 07:54:00', '2026-04-01 07:54:00', NULL),
(34, 'INV-2026-00032', 74, 74, 2600.00, 'fixed', NULL, 2600.00, 0.00, '2026-04-02 06:10:00', 'Unpaid', 2, '2026-04-01 07:55:10', '2026-04-01 07:55:10', NULL),
(35, 'INV-2026-00033', 75, 75, 1500.00, 'fixed', NULL, 1500.00, 0.00, NULL, 'Unpaid', 2, '2026-04-01 07:56:36', '2026-04-01 07:56:36', NULL),
(36, 'INV-2026-00034', 76, 76, 1500.00, 'fixed', 200.00, 1300.00, 1300.00, NULL, 'Paid', 2, '2026-04-01 08:11:22', '2026-04-01 08:11:22', NULL),
(37, 'INV-2026-00035', 77, 77, 1900.00, 'fixed', 200.00, 1700.00, 1700.00, '2026-04-02 18:13:00', 'Paid', 2, '2026-04-01 08:13:51', '2026-04-01 08:14:03', NULL),
(38, 'INV-2026-00036', 81, 81, 2700.00, 'fixed', 200.00, 2500.00, 2500.00, '2026-04-03 22:53:00', 'Paid', 2, '2026-04-02 11:52:35', '2026-04-02 11:52:35', NULL),
(39, 'INV-2026-00037', 82, 82, 2700.00, 'fixed', 200.00, 2500.00, 2500.00, '2026-04-03 22:53:00', 'Paid', 2, '2026-04-02 11:53:19', '2026-04-02 11:53:19', NULL),
(40, 'INV-2026-00038', 83, 83, 2700.00, 'fixed', 200.00, 2500.00, 2500.00, '2026-04-03 22:53:00', 'Paid', 2, '2026-04-02 11:53:38', '2026-04-02 11:53:38', NULL),
(41, 'INV-2026-00039', 87, 87, 2700.00, 'fixed', NULL, 2700.00, 0.00, '2026-04-03 23:18:00', 'Unpaid', 2, '2026-04-02 13:18:51', '2026-04-02 13:18:51', NULL),
(42, 'INV-2026-00040', 110, 110, 3350.00, 'fixed', NULL, 3350.00, 3350.00, '2026-04-06 15:10:00', 'Paid', 2, '2026-04-05 13:07:02', '2026-04-05 13:08:13', NULL),
(43, 'INV-2026-00041', 111, 111, 1000.00, 'fixed', NULL, 1000.00, 0.00, NULL, 'Unpaid', 2, '2026-04-05 13:17:25', '2026-04-05 13:17:25', NULL),
(44, 'INV-2026-00042', 112, 112, 1000.00, 'fixed', NULL, 1000.00, 500.00, NULL, 'Partial', 2, '2026-04-05 13:17:38', '2026-04-05 13:18:31', NULL),
(45, 'INV-2026-00043', 116, 116, 1600.00, 'fixed', NULL, 1600.00, 0.00, NULL, 'Unpaid', 2, '2026-04-06 04:43:10', '2026-04-06 04:43:10', NULL),
(46, 'INV-2026-00044', 117, 117, 1600.00, 'fixed', NULL, 1600.00, 1600.00, NULL, 'Paid', 2, '2026-04-06 04:43:21', '2026-04-06 04:46:27', NULL);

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
(27, 16, 'App\\Models\\Test', 9, 'Renal Function Test', 1000.00, 1, 1000.00, '2026-03-13 09:10:26', '2026-03-13 09:10:26'),
(28, 17, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-17 11:46:09', '2026-03-17 11:46:09'),
(29, 17, 'App\\Models\\Test', 4, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-17 11:46:09', '2026-03-17 11:46:09'),
(30, 17, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-17 11:46:09', '2026-03-17 11:46:09'),
(31, 18, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-03-17 11:50:11', '2026-03-17 11:50:11'),
(32, 18, 'App\\Models\\Test', 4, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-17 11:50:11', '2026-03-17 11:50:11'),
(33, 18, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-17 11:50:11', '2026-03-17 11:50:11'),
(34, 19, 'App\\Models\\Test', 6, 'Fasting Blood Sugar', 400.00, 1, 400.00, '2026-03-18 09:40:27', '2026-03-18 09:40:27'),
(35, 20, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-25 05:57:34', '2026-03-25 05:57:34'),
(36, 20, 'App\\Models\\Test', 9, 'Renal Function Test', 1000.00, 1, 1000.00, '2026-03-25 05:57:34', '2026-03-25 05:57:34'),
(37, 21, 'App\\Models\\Test', 4, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-25 06:11:16', '2026-03-25 06:11:16'),
(38, 21, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-25 06:11:16', '2026-03-25 06:11:16'),
(39, 22, 'App\\Models\\Test', 4, 'Complete Blood Count', 800.00, 1, 800.00, '2026-03-25 06:38:56', '2026-03-25 06:38:56'),
(42, 24, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-26 08:30:51', '2026-03-26 08:30:51'),
(43, 24, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-03-26 08:30:51', '2026-03-26 08:30:51'),
(44, 25, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-03-26 13:31:04', '2026-03-26 13:31:04'),
(45, 26, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 05:01:05', '2026-04-01 05:01:05'),
(46, 27, 'App\\Models\\Test', 4, 'Complete Blood Count', 800.00, 1, 800.00, '2026-04-01 05:09:17', '2026-04-01 05:09:17'),
(47, 27, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 05:09:17', '2026-04-01 05:09:17'),
(48, 27, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-04-01 05:09:17', '2026-04-01 05:09:17'),
(49, 28, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-04-01 05:18:40', '2026-04-01 05:18:40'),
(50, 29, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:06:17', '2026-04-01 07:06:17'),
(51, 29, 'App\\Models\\Test', 9, 'Renal Function Test', 1000.00, 1, 1000.00, '2026-04-01 07:06:17', '2026-04-01 07:06:17'),
(52, 29, 'App\\Models\\Test', 8, 'Thyroid Profile', 2000.00, 1, 2000.00, '2026-04-01 07:06:17', '2026-04-01 07:06:17'),
(53, 30, 'App\\Models\\Test', 6, 'Fasting Blood Sugar', 400.00, 1, 400.00, '2026-04-01 07:30:59', '2026-04-01 07:30:59'),
(54, 30, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:30:59', '2026-04-01 07:30:59'),
(55, 31, 'App\\Models\\Test', 6, 'Fasting Blood Sugar', 400.00, 1, 400.00, '2026-04-01 07:33:49', '2026-04-01 07:33:49'),
(56, 31, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:33:49', '2026-04-01 07:33:49'),
(57, 32, 'App\\Models\\Test', 6, 'Fasting Blood Sugar', 400.00, 1, 400.00, '2026-04-01 07:45:29', '2026-04-01 07:45:29'),
(58, 32, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:45:30', '2026-04-01 07:45:30'),
(59, 32, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-04-01 07:45:30', '2026-04-01 07:45:30'),
(60, 33, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-04-01 07:54:00', '2026-04-01 07:54:00'),
(61, 33, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:54:00', '2026-04-01 07:54:00'),
(62, 33, 'App\\Models\\Test', 3, 'Sugar', 300.00, 1, 300.00, '2026-04-01 07:54:00', '2026-04-01 07:54:00'),
(63, 34, 'App\\Models\\Test', 1, 'CBC', 800.00, 1, 800.00, '2026-04-01 07:55:10', '2026-04-01 07:55:10'),
(64, 34, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:55:10', '2026-04-01 07:55:10'),
(65, 34, 'App\\Models\\Test', 3, 'Sugar', 300.00, 1, 300.00, '2026-04-01 07:55:10', '2026-04-01 07:55:10'),
(66, 35, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 07:56:36', '2026-04-01 07:56:36'),
(67, 36, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 08:11:22', '2026-04-01 08:11:22'),
(68, 37, 'App\\Models\\Test', 6, 'Fasting Blood Sugar', 400.00, 1, 400.00, '2026-04-01 08:13:51', '2026-04-01 08:13:51'),
(69, 37, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-01 08:13:51', '2026-04-01 08:13:51'),
(70, 38, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-02 11:52:35', '2026-04-02 11:52:35'),
(71, 38, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-04-02 11:52:35', '2026-04-02 11:52:35'),
(72, 39, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-02 11:53:19', '2026-04-02 11:53:19'),
(73, 39, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-04-02 11:53:19', '2026-04-02 11:53:19'),
(74, 40, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-02 11:53:38', '2026-04-02 11:53:38'),
(75, 40, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-04-02 11:53:38', '2026-04-02 11:53:38'),
(76, 41, 'App\\Models\\Test', 5, 'Lipid Profile', 1500.00, 1, 1500.00, '2026-04-02 13:18:52', '2026-04-02 13:18:52'),
(77, 41, 'App\\Models\\Test', 2, 'RFT', 1200.00, 1, 1200.00, '2026-04-02 13:18:52', '2026-04-02 13:18:52'),
(78, 42, 'App\\Models\\Test', 155, 'Anti Epstein Barr Virus IgM (EBV)', 700.00, 1, 700.00, '2026-04-05 13:07:02', '2026-04-05 13:07:02'),
(79, 42, 'App\\Models\\Test', 247, 'Blood Group & Rh Factor', 200.00, 1, 200.00, '2026-04-05 13:07:02', '2026-04-05 13:07:02'),
(80, 42, 'App\\Models\\Test', 239, 'CBC-Blood Complete Examination', 800.00, 1, 800.00, '2026-04-05 13:07:02', '2026-04-05 13:07:02'),
(81, 42, 'App\\Models\\Test', 417, 'G6PD (Glucose 6 Phosphate Dehdrogenase)', 1000.00, 1, 1000.00, '2026-04-05 13:07:02', '2026-04-05 13:07:02'),
(82, 42, 'App\\Models\\Test', 511, 'LDL Cholestrol', 650.00, 1, 650.00, '2026-04-05 13:07:02', '2026-04-05 13:07:02'),
(83, 43, 'App\\Models\\Test', 239, 'CBC-Blood Complete Examination', 800.00, 1, 800.00, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(84, 43, 'App\\Models\\Test', 676, 'Sugar Fasting', 100.00, 1, 100.00, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(85, 43, 'App\\Models\\Test', 677, 'Sugar Random', 100.00, 1, 100.00, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(86, 44, 'App\\Models\\Test', 239, 'CBC-Blood Complete Examination', 800.00, 1, 800.00, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(87, 44, 'App\\Models\\Test', 676, 'Sugar Fasting', 100.00, 1, 100.00, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(88, 44, 'App\\Models\\Test', 677, 'Sugar Random', 100.00, 1, 100.00, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(89, 45, 'App\\Models\\Test', 239, 'CBC-Blood Complete Examination', 800.00, 1, 800.00, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(90, 45, 'App\\Models\\Test', 398, 'FFA (Free Fatty Acid)', 800.00, 1, 800.00, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(91, 46, 'App\\Models\\Test', 239, 'CBC-Blood Complete Examination', 800.00, 1, 800.00, '2026-04-06 04:43:21', '2026-04-06 04:43:21'),
(92, 46, 'App\\Models\\Test', 398, 'FFA (Free Fatty Acid)', 800.00, 1, 800.00, '2026-04-06 04:43:21', '2026-04-06 04:43:21');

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
(6, 'default', '{\"uuid\":\"35f33d2b-4771-4fd4-bedc-9f5499ba109b\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Akhtar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00020\\\";s:9:\\\"patientId\\\";i:21;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773411103,\"delay\":null}', 0, NULL, 1773411103, 1773411103),
(7, 'default', '{\"uuid\":\"876efe4c-dd48-43b7-8c47-06df078c7bb1\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00023\\\";s:9:\\\"patientId\\\";i:24;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773763169,\"delay\":null}', 0, NULL, 1773763169, 1773763169),
(8, 'default', '{\"uuid\":\"b54596f7-0b3a-40ae-9683-bc8ba84bbf6e\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00023\\\";s:9:\\\"patientId\\\";i:24;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773763169,\"delay\":null}', 0, NULL, 1773763169, 1773763169),
(9, 'default', '{\"uuid\":\"c49de190-b4c4-4f53-8e3b-7e1948ddfd8e\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Zubair Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007724424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00029\\\";s:9:\\\"patientId\\\";i:30;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773766279,\"delay\":null}', 0, NULL, 1773766279, 1773766279),
(10, 'default', '{\"uuid\":\"52792ac7-8ef7-42a5-8c8e-d77097688f79\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Zubair Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007724424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00029\\\";s:9:\\\"patientId\\\";i:30;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773766280,\"delay\":null}', 0, NULL, 1773766280, 1773766280),
(11, 'default', '{\"uuid\":\"e397a194-7f47-48f0-af01-844ecf934d2e\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00036\\\";s:9:\\\"patientId\\\";i:37;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773848494,\"delay\":null}', 0, NULL, 1773848494, 1773848494),
(12, 'default', '{\"uuid\":\"405ba034-0f6a-4e55-a817-2723b9a5a5e1\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00036\\\";s:9:\\\"patientId\\\";i:37;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773848494,\"delay\":null}', 0, NULL, 1773848494, 1773848494),
(13, 'default', '{\"uuid\":\"b87e7086-bfe1-45f7-8659-07a9d6884701\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"zubair\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007724424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00037\\\";s:9:\\\"patientId\\\";i:38;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850344,\"delay\":null}', 0, NULL, 1773850344, 1773850344),
(14, 'default', '{\"uuid\":\"aaf61f85-1f92-431b-8018-3aca8045b28c\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"zubair\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007724424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00037\\\";s:9:\\\"patientId\\\";i:38;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850344,\"delay\":null}', 0, NULL, 1773850344, 1773850344),
(15, 'default', '{\"uuid\":\"eb169b15-b759-4701-a273-bed7345ddbdb\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00035\\\";s:9:\\\"patientId\\\";i:36;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850554,\"delay\":null}', 0, NULL, 1773850554, 1773850554),
(16, 'default', '{\"uuid\":\"3f60ebf9-2f42-4875-be96-87466f64b49a\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00035\\\";s:9:\\\"patientId\\\";i:36;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850554,\"delay\":null}', 0, NULL, 1773850554, 1773850554),
(17, 'default', '{\"uuid\":\"b360a24c-4d3e-45bc-aadf-ac11c0b648e2\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00034\\\";s:9:\\\"patientId\\\";i:35;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850627,\"delay\":null}', 0, NULL, 1773850627, 1773850627),
(18, 'default', '{\"uuid\":\"a0437515-824f-41a9-8ac8-5c945ad1878f\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00034\\\";s:9:\\\"patientId\\\";i:35;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850628,\"delay\":null}', 0, NULL, 1773850628, 1773850628),
(19, 'default', '{\"uuid\":\"0e4efd3a-b055-4028-b0fd-6d2817bd3ff3\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00033\\\";s:9:\\\"patientId\\\";i:34;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850685,\"delay\":null}', 0, NULL, 1773850685, 1773850685),
(20, 'default', '{\"uuid\":\"11f1e21f-9fb0-48cf-b4c7-8d7be1d10a26\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00033\\\";s:9:\\\"patientId\\\";i:34;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850685,\"delay\":null}', 0, NULL, 1773850685, 1773850685),
(21, 'default', '{\"uuid\":\"1346153f-6454-44f3-88ea-8f9912cfe2fc\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00032\\\";s:9:\\\"patientId\\\";i:33;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850993,\"delay\":null}', 0, NULL, 1773850993, 1773850993),
(22, 'default', '{\"uuid\":\"043f2602-42ba-4d03-98d0-ae92c1486a58\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00032\\\";s:9:\\\"patientId\\\";i:33;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1773850993,\"delay\":null}', 0, NULL, 1773850993, 1773850993),
(23, 'default', '{\"uuid\":\"d18a4c78-9b1e-4d39-92dc-d2a4cf733f38\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:7:\\\"Ch Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00038\\\";s:9:\\\"patientId\\\";i:39;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774436365,\"delay\":null}', 0, NULL, 1774436366, 1774436366),
(24, 'default', '{\"uuid\":\"21bbcc12-bfe2-4b3a-a915-87b5d419e5f5\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:7:\\\"Ch Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00038\\\";s:9:\\\"patientId\\\";i:39;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774436366,\"delay\":null}', 0, NULL, 1774436366, 1774436366),
(25, 'default', '{\"uuid\":\"232e81c6-513a-4450-a178-af7bd5d85f05\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:10:\\\"Kinza Alam\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03005487987\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00040\\\";s:9:\\\"patientId\\\";i:41;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774437103,\"delay\":null}', 0, NULL, 1774437103, 1774437103),
(26, 'default', '{\"uuid\":\"705f0775-405d-42ce-8b2b-51121de3ae08\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:10:\\\"Kinza Alam\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03005487987\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00040\\\";s:9:\\\"patientId\\\";i:41;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774437104,\"delay\":null}', 0, NULL, 1774437104, 1774437104),
(27, 'default', '{\"uuid\":\"1c715f63-2970-451e-9446-8929f2ef60e0\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:10:\\\"Kinza Alam\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03005487987\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00039\\\";s:9:\\\"patientId\\\";i:40;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774438397,\"delay\":null}', 0, NULL, 1774438397, 1774438397),
(28, 'default', '{\"uuid\":\"40cd5b30-3be5-481b-9282-841550ea4163\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:10:\\\"Kinza Alam\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03005487987\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00039\\\";s:9:\\\"patientId\\\";i:40;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774438397,\"delay\":null}', 0, NULL, 1774438397, 1774438397),
(29, 'default', '{\"uuid\":\"e6f78079-34b6-4dd1-a003-f14967ec7c91\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03446387168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00041\\\";s:9:\\\"patientId\\\";i:42;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774438528,\"delay\":null}', 0, NULL, 1774438528, 1774438528),
(30, 'default', '{\"uuid\":\"0339ac4d-c2ac-46c9-be49-0ad23c514690\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03446387168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00041\\\";s:9:\\\"patientId\\\";i:42;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774438528,\"delay\":null}', 0, NULL, 1774438528, 1774438528),
(31, 'default', '{\"uuid\":\"f8a8a9c2-30ae-48c8-8b6f-7705f9fea424\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:5:\\\"Maham\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03026954876\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00042\\\";s:9:\\\"patientId\\\";i:43;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774438757,\"delay\":null}', 0, NULL, 1774438757, 1774438757),
(32, 'default', '{\"uuid\":\"4a713182-d316-4c9e-8e4d-6db19a03b4e4\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:5:\\\"Maham\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03026954876\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00042\\\";s:9:\\\"patientId\\\";i:43;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774438757,\"delay\":null}', 0, NULL, 1774438757, 1774438757);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(33, 'default', '{\"uuid\":\"73944c20-764b-46f9-abc9-b66bb3650ccb\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00043\\\";s:9:\\\"patientId\\\";i:44;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774439432,\"delay\":null}', 0, NULL, 1774439432, 1774439432),
(34, 'default', '{\"uuid\":\"ed5edf56-345b-4347-9bf9-e5723d397c1d\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00043\\\";s:9:\\\"patientId\\\";i:44;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774439432,\"delay\":null}', 0, NULL, 1774439432, 1774439432),
(35, 'default', '{\"uuid\":\"a4419ef8-ad18-4c51-a8bc-964c8ea07d53\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Rehman\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03446387168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00044\\\";s:9:\\\"patientId\\\";i:45;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774439789,\"delay\":null}', 0, NULL, 1774439789, 1774439789),
(36, 'default', '{\"uuid\":\"9df4f1bb-d8ad-4bae-93c9-fa659fe916c0\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Rehman\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03446387168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00044\\\";s:9:\\\"patientId\\\";i:45;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774439789,\"delay\":null}', 0, NULL, 1774439789, 1774439789),
(37, 'default', '{\"uuid\":\"d32aa334-465a-4e63-9f21-ac1cfc70f9ad\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00045\\\";s:9:\\\"patientId\\\";i:46;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774459761,\"delay\":null}', 0, NULL, 1774459761, 1774459761),
(38, 'default', '{\"uuid\":\"a9729373-b702-4261-a8aa-8e34ba4c8375\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00045\\\";s:9:\\\"patientId\\\";i:46;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774459762,\"delay\":null}', 0, NULL, 1774459762, 1774459762),
(39, 'default', '{\"uuid\":\"34f6dcad-6843-4813-9a27-7a32317e3dc0\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Ayesha\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00047\\\";s:9:\\\"patientId\\\";i:49;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774460146,\"delay\":null}', 0, NULL, 1774460146, 1774460146),
(40, 'default', '{\"uuid\":\"129c762d-b925-4694-9728-db81512938e2\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Ayesha\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00047\\\";s:9:\\\"patientId\\\";i:49;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774460146,\"delay\":null}', 0, NULL, 1774460146, 1774460146),
(41, 'default', '{\"uuid\":\"5d41732d-6428-424c-b8b1-32d12d57ecf1\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00050\\\";s:9:\\\"patientId\\\";i:52;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774530448,\"delay\":null}', 0, NULL, 1774530448, 1774530448),
(42, 'default', '{\"uuid\":\"213f5d3b-7ce6-44bf-83c1-7776be3e3b09\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00050\\\";s:9:\\\"patientId\\\";i:52;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774530448,\"delay\":null}', 0, NULL, 1774530448, 1774530448),
(43, 'default', '{\"uuid\":\"1f834051-f5fa-4a93-b783-a727e5c6a9d5\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00051\\\";s:9:\\\"patientId\\\";i:53;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774530897,\"delay\":null}', 0, NULL, 1774530897, 1774530897),
(44, 'default', '{\"uuid\":\"3077e788-eedf-4e21-9d85-4024c57937cb\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00051\\\";s:9:\\\"patientId\\\";i:53;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774530897,\"delay\":null}', 0, NULL, 1774530897, 1774530897),
(45, 'default', '{\"uuid\":\"df3aae09-8439-4dcb-ac72-0b7937c8d269\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00052\\\";s:9:\\\"patientId\\\";i:54;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774531231,\"delay\":null}', 0, NULL, 1774531231, 1774531231),
(46, 'default', '{\"uuid\":\"97e91324-64d6-4d79-9eb7-cf652e88e680\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00052\\\";s:9:\\\"patientId\\\";i:54;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774531231,\"delay\":null}', 0, NULL, 1774531231, 1774531231),
(47, 'default', '{\"uuid\":\"6143a1e1-6322-468e-a153-31db154caf7a\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:5:\\\"Hamza\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03124879872\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00053\\\";s:9:\\\"patientId\\\";i:55;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774531881,\"delay\":null}', 0, NULL, 1774531881, 1774531881),
(48, 'default', '{\"uuid\":\"a3d44df1-7a49-4ace-a28b-b91378a5b24c\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:5:\\\"Hamza\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03124879872\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00053\\\";s:9:\\\"patientId\\\";i:55;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774531881,\"delay\":null}', 0, NULL, 1774531881, 1774531881),
(49, 'default', '{\"uuid\":\"4a314f86-8d25-45c5-9bf5-b6efa463610b\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00048\\\";s:9:\\\"patientId\\\";i:50;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774540477,\"delay\":null}', 0, NULL, 1774540477, 1774540477),
(50, 'default', '{\"uuid\":\"6726ecd4-4248-44a6-8459-005b49d41c1e\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00048\\\";s:9:\\\"patientId\\\";i:50;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774540477,\"delay\":null}', 0, NULL, 1774540477, 1774540477),
(51, 'default', '{\"uuid\":\"b53413a1-1b64-439f-9685-fe9de7354466\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00054\\\";s:9:\\\"patientId\\\";i:56;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774545788,\"delay\":null}', 0, NULL, 1774545788, 1774545788),
(52, 'default', '{\"uuid\":\"84becd71-a2e9-475b-8186-cc0bbaf30516\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"Maaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007729424\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00054\\\";s:9:\\\"patientId\\\";i:56;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774545788,\"delay\":null}', 0, NULL, 1774545788, 1774545788),
(53, 'default', '{\"uuid\":\"5c532a3b-4890-4228-a13e-7ab28d8313de\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Choudhar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00059\\\";s:9:\\\"patientId\\\";i:61;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774546615,\"delay\":null}', 0, NULL, 1774546615, 1774546615),
(54, 'default', '{\"uuid\":\"f1e103de-8362-446b-a2aa-bb50514d0983\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Choudhar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00059\\\";s:9:\\\"patientId\\\";i:61;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774546615,\"delay\":null}', 0, NULL, 1774546615, 1774546615),
(55, 'default', '{\"uuid\":\"416d9961-f935-47ed-8b3e-ec593cb09ec6\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03307874458\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00061\\\";s:9:\\\"patientId\\\";i:63;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774549926,\"delay\":null}', 0, NULL, 1774549926, 1774549926),
(56, 'default', '{\"uuid\":\"55aa2b4c-4c08-4884-b00d-45c5e160234b\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03307874458\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00061\\\";s:9:\\\"patientId\\\";i:63;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774549926,\"delay\":null}', 0, NULL, 1774549926, 1774549926),
(57, 'default', '{\"uuid\":\"cd3be9fb-6c82-47e2-8b3d-aaebda03232f\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03307874458\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00060\\\";s:9:\\\"patientId\\\";i:62;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774550279,\"delay\":null}', 0, NULL, 1774550279, 1774550279),
(58, 'default', '{\"uuid\":\"8343dc07-295a-456f-a0bd-4c0396b9bb01\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:15:\\\"Arfat Choudhari\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03307874458\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00060\\\";s:9:\\\"patientId\\\";i:62;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774550279,\"delay\":null}', 0, NULL, 1774550279, 1774550279),
(59, 'default', '{\"uuid\":\"f25bd700-6e1d-4639-8ad7-678330af78d6\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:9:\\\"Zara Butt\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03044454201\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00062\\\";s:9:\\\"patientId\\\";i:64;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774865534,\"delay\":null}', 0, NULL, 1774865534, 1774865534),
(60, 'default', '{\"uuid\":\"cf73b8fe-f1e1-498f-aedd-3ab662b854b9\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:9:\\\"Zara Butt\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03044454201\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00062\\\";s:9:\\\"patientId\\\";i:64;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774865535,\"delay\":null}', 0, NULL, 1774865535, 1774865535),
(61, 'default', '{\"uuid\":\"7e6beb4a-4735-44b8-afd7-c2bed9068ed2\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00063\\\";s:9:\\\"patientId\\\";i:65;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774871377,\"delay\":null}', 0, NULL, 1774871377, 1774871377),
(62, 'default', '{\"uuid\":\"b7d00506-24ef-49e0-a051-4f49fe7ebf57\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00063\\\";s:9:\\\"patientId\\\";i:65;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1774871377,\"delay\":null}', 0, NULL, 1774871377, 1774871377),
(63, 'default', '{\"uuid\":\"97a4b3ac-8eb1-4672-b88a-3d5082551049\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:10:\\\"Ali Rehman\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03004457879\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00076\\\";s:9:\\\"patientId\\\";i:78;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775132574,\"delay\":null}', 0, NULL, 1775132574, 1775132574),
(64, 'default', '{\"uuid\":\"34840a29-3376-4743-a9ef-691d5064bdbb\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:10:\\\"Ali Rehman\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03004457879\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00076\\\";s:9:\\\"patientId\\\";i:78;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775132574,\"delay\":null}', 0, NULL, 1775132574, 1775132574);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(65, 'default', '{\"uuid\":\"c6c88688-265c-4725-9a00-43970ea60825\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00077\\\";s:9:\\\"patientId\\\";i:79;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775136997,\"delay\":null}', 0, NULL, 1775136997, 1775136997),
(66, 'default', '{\"uuid\":\"aa15d756-7c62-47d4-998d-e13b5e103794\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00077\\\";s:9:\\\"patientId\\\";i:79;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775136997,\"delay\":null}', 0, NULL, 1775136997, 1775136997),
(67, 'default', '{\"uuid\":\"65511d18-f0fd-4103-9454-db250d3deea6\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Zubair\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007781682\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00078\\\";s:9:\\\"patientId\\\";i:80;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775137645,\"delay\":null}', 0, NULL, 1775137645, 1775137645),
(68, 'default', '{\"uuid\":\"ba1fd802-e60b-4fa5-b496-91cd4ea80148\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Zubair\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007781682\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00078\\\";s:9:\\\"patientId\\\";i:80;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775137645,\"delay\":null}', 0, NULL, 1775137645, 1775137645),
(69, 'default', '{\"uuid\":\"f338ae78-65cf-49ce-bdb1-ebb008adcf34\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00082\\\";s:9:\\\"patientId\\\";i:84;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775148890,\"delay\":null}', 0, NULL, 1775148890, 1775148890),
(70, 'default', '{\"uuid\":\"25e23866-16bd-4d49-a00c-dad4ff9c8497\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00082\\\";s:9:\\\"patientId\\\";i:84;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775148890,\"delay\":null}', 0, NULL, 1775148890, 1775148890),
(71, 'default', '{\"uuid\":\"c5c721a7-0298-4b38-91a4-4b453f9a40f2\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:9:\\\"Zara Butt\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03001777168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00083\\\";s:9:\\\"patientId\\\";i:85;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775150592,\"delay\":null}', 0, NULL, 1775150592, 1775150592),
(72, 'default', '{\"uuid\":\"e71f5723-26ba-4aff-8cb7-deb008a888a3\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:9:\\\"Zara Butt\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03001777168\\\";s:12:\\\"reportNumber\\\";s:14:\\\"REP-2026-00083\\\";s:9:\\\"patientId\\\";i:85;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775150592,\"delay\":null}', 0, NULL, 1775150592, 1775150592),
(73, 'default', '{\"uuid\":\"86e021b3-9894-4206-8d35-b85696181c9a\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0001\\\";s:9:\\\"patientId\\\";i:86;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775152019,\"delay\":null}', 0, NULL, 1775152020, 1775152020),
(74, 'default', '{\"uuid\":\"7e1dc123-ac01-43e2-8936-f700b2bf4e27\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0001\\\";s:9:\\\"patientId\\\";i:86;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775152020,\"delay\":null}', 0, NULL, 1775152020, 1775152020),
(75, 'default', '{\"uuid\":\"54e91fd9-86ab-4f17-90c4-19bfff7ae6d4\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:5:\\\"Adeel\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0003\\\";s:9:\\\"patientId\\\";i:88;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775210724,\"delay\":null}', 0, NULL, 1775210724, 1775210724),
(76, 'default', '{\"uuid\":\"eb7256d3-e33a-4df8-97a7-feb3294cf78b\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:5:\\\"Adeel\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0003\\\";s:9:\\\"patientId\\\";i:88;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775210724,\"delay\":null}', 0, NULL, 1775210724, 1775210724),
(77, 'default', '{\"uuid\":\"f291fda4-289f-4aa9-b4ae-b073ecd48973\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0004\\\";s:9:\\\"patientId\\\";i:89;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775213482,\"delay\":null}', 0, NULL, 1775213482, 1775213482),
(78, 'default', '{\"uuid\":\"c25265fe-807f-4e7e-8929-b24af003d70e\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0004\\\";s:9:\\\"patientId\\\";i:89;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775213482,\"delay\":null}', 0, NULL, 1775213482, 1775213482),
(79, 'default', '{\"uuid\":\"98ab6e41-61c0-4c35-a992-e79602f37e3f\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0005\\\";s:9:\\\"patientId\\\";i:90;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775214187,\"delay\":null}', 0, NULL, 1775214187, 1775214187),
(80, 'default', '{\"uuid\":\"d40fa1d1-6e82-4638-bcd4-3024fc1f1211\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0005\\\";s:9:\\\"patientId\\\";i:90;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775214187,\"delay\":null}', 0, NULL, 1775214187, 1775214187),
(81, 'default', '{\"uuid\":\"37386d53-01d1-4836-910d-18a675907a28\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0006\\\";s:9:\\\"patientId\\\";i:91;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775214257,\"delay\":null}', 0, NULL, 1775214257, 1775214257),
(82, 'default', '{\"uuid\":\"707e6a63-8142-4513-b0d7-aafadc2381bc\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0006\\\";s:9:\\\"patientId\\\";i:91;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775214257,\"delay\":null}', 0, NULL, 1775214257, 1775214257),
(83, 'default', '{\"uuid\":\"d2c16964-8559-4c74-8923-9ff79ed85789\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0007\\\";s:9:\\\"patientId\\\";i:92;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775214928,\"delay\":null}', 0, NULL, 1775214928, 1775214928),
(84, 'default', '{\"uuid\":\"41396c01-75e0-424d-8ac8-c0eb806048fe\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0007\\\";s:9:\\\"patientId\\\";i:92;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775214928,\"delay\":null}', 0, NULL, 1775214928, 1775214928),
(85, 'default', '{\"uuid\":\"ba90bd7b-26ea-4c45-b9c0-5104499e5d08\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Akhtar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0012\\\";s:9:\\\"patientId\\\";i:97;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775396134,\"delay\":null}', 0, NULL, 1775396135, 1775396135),
(86, 'default', '{\"uuid\":\"9447d758-adc3-4c1d-b2d2-81d9f1ef8da4\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Akhtar\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0012\\\";s:9:\\\"patientId\\\";i:97;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775396135,\"delay\":null}', 0, NULL, 1775396135, 1775396135),
(87, 'default', '{\"uuid\":\"c95b4317-7043-4f70-b036-784c01a23298\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0014\\\";s:9:\\\"patientId\\\";i:99;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775397085,\"delay\":null}', 0, NULL, 1775397085, 1775397085),
(88, 'default', '{\"uuid\":\"6b25a095-9c50-48e6-8516-c31477951199\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0014\\\";s:9:\\\"patientId\\\";i:99;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775397085,\"delay\":null}', 0, NULL, 1775397085, 1775397085),
(89, 'default', '{\"uuid\":\"da52578a-caf8-4b19-8758-025af85c3c6b\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0017\\\";s:9:\\\"patientId\\\";i:104;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775398554,\"delay\":null}', 0, NULL, 1775398554, 1775398554),
(90, 'default', '{\"uuid\":\"c8d5c58c-ec96-4bbe-8dfb-949abc2a67e8\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0017\\\";s:9:\\\"patientId\\\";i:104;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775398554,\"delay\":null}', 0, NULL, 1775398554, 1775398554),
(91, 'default', '{\"uuid\":\"f47412ae-a63c-4eb2-80a7-cf4ae1ed9355\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"MAaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007724424\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0023\\\";s:9:\\\"patientId\\\";i:110;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775412636,\"delay\":null}', 0, NULL, 1775412636, 1775412636),
(92, 'default', '{\"uuid\":\"cc042718-b827-4719-ae2a-fd93c6cf5877\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:4:\\\"MAaz\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007724424\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0023\\\";s:9:\\\"patientId\\\";i:110;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775412636,\"delay\":null}', 0, NULL, 1775412636, 1775412636),
(93, 'default', '{\"uuid\":\"39648f82-d344-44a3-a4b3-40b8d73eab57\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0030\\\";s:9:\\\"patientId\\\";i:117;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775469470,\"delay\":null}', 0, NULL, 1775469470, 1775469470),
(94, 'default', '{\"uuid\":\"45fe7afa-8262-4204-8e5f-540b047b98ec\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:14:\\\"Arfat Muzammil\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0030\\\";s:9:\\\"patientId\\\";i:117;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775469470,\"delay\":null}', 0, NULL, 1775469470, 1775469470),
(95, 'default', '{\"uuid\":\"8ceae3d7-db42-445f-a2aa-a2417263d4c9\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Zubair\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0031\\\";s:9:\\\"patientId\\\";i:118;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775469766,\"delay\":null}', 0, NULL, 1775469766, 1775469766),
(96, 'default', '{\"uuid\":\"c58412d2-38c7-4999-bc5f-be404d31e612\",\"displayName\":\"App\\\\Listeners\\\\SendReportReadySms\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":26:{s:5:\\\"class\\\";s:32:\\\"App\\\\Listeners\\\\SendReportReadySms\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:26:\\\"App\\\\Events\\\\ReportCompleted\\\":4:{s:11:\\\"patientName\\\";s:6:\\\"Zubair\\\";s:12:\\\"patientPhone\\\";s:11:\\\"03007787168\\\";s:12:\\\"reportNumber\\\";s:13:\\\"2026-APR-0031\\\";s:9:\\\"patientId\\\";i:118;}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:14:\\\"shouldBeUnique\\\";b:0;s:29:\\\"shouldBeUniqueUntilProcessing\\\";b:0;s:8:\\\"uniqueId\\\";N;s:9:\\\"uniqueFor\\\";N;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\",\"batchId\":null},\"createdAt\":1775469766,\"delay\":null}', 0, NULL, 1775469766, 1775469766);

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
  `specimen_id` varchar(50) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `clinical_info` text DEFAULT NULL,
  `requested_on` timestamp NULL DEFAULT NULL,
  `collected_on` timestamp NULL DEFAULT NULL,
  `reported_on` timestamp NULL DEFAULT NULL,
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

INSERT INTO `lab_reports` (`id`, `patient_id`, `visit_id`, `report_number`, `specimen_id`, `location`, `account_number`, `clinical_info`, `requested_on`, `collected_on`, `reported_on`, `report_date`, `status`, `verification_token`, `qr_code_path`, `verified_at`, `total_amount`, `paid_amount`, `payment_status`, `created_by`, `created_at`, `updated_at`, `generated_by`, `generated_at`, `pdf_file_path`) VALUES
(1, 1, 1, 'REP-2026-00001', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:45:06', '2026-03-09 13:45:06', NULL, NULL, NULL),
(2, 2, 2, 'REP-2026-00002', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:45:25', '2026-03-09 13:45:37', NULL, NULL, NULL),
(3, 3, 3, 'REP-2026-00003', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:49:24', '2026-03-09 13:49:24', NULL, NULL, NULL),
(4, 4, 4, 'REP-2026-00004', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:50:18', '2026-03-09 13:50:18', NULL, NULL, NULL),
(5, 5, 5, 'REP-2026-00005', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16', NULL, NULL, NULL),
(6, 6, 6, 'REP-2026-00006', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:51:26', '2026-03-09 13:51:26', NULL, NULL, NULL),
(7, 7, 7, 'REP-2026-00007', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:52:59', '2026-03-09 13:52:59', NULL, NULL, NULL),
(8, 8, 8, 'REP-2026-00008', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:53:00', '2026-03-09 13:53:12', NULL, NULL, NULL),
(9, 9, 9, 'REP-2026-00009', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15', NULL, NULL, NULL),
(10, 10, 10, 'REP-2026-00010', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45', NULL, NULL, NULL),
(11, 11, 11, 'REP-2026-00011', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58', NULL, NULL, NULL),
(12, 12, 12, 'REP-2026-00012', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-09 14:07:20', '2026-03-09 14:07:20', NULL, NULL, NULL),
(14, 14, 14, 'REP-2026-00013', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-11', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-11 14:17:51', '2026-03-11 14:17:51', NULL, NULL, NULL),
(15, 15, 15, 'REP-2026-00014', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-11', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:07', NULL, NULL, NULL),
(16, 16, 16, 'REP-2026-00015', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 11:47:16', '2026-03-12 11:47:16', NULL, NULL, NULL),
(17, 17, 17, 'REP-2026-00016', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12', 'Completed', 'vnezeA8MxQEh7jo8DaXpJ7wFmeJMWsDOwgDUJHhpe5eazoLkm0pfWs7zWNQHIjB3', 'lab_report_17.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 11:50:14', '2026-03-12 11:56:24', NULL, NULL, NULL),
(18, 18, 18, 'REP-2026-00017', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 12:09:52', '2026-03-12 12:09:52', NULL, NULL, NULL),
(19, 19, 19, 'REP-2026-00018', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12', 'Completed', '4k5iNeRcODdQDC409hhOiku1dCwpkPAuEkTLbe2Dd6SF1iZCvvW39pmuidKkb94d', 'lab_report_19.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-12 12:10:05', '2026-03-12 12:11:22', 1, '2026-03-12 12:11:22', 'lab-reports/2026/03/Report_REP-2026-00018_20260312_171122.pdf'),
(20, 20, 20, 'REP-2026-00019', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-13 09:10:21', '2026-03-13 09:10:21', NULL, NULL, NULL),
(21, 21, 21, 'REP-2026-00020', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13', 'Completed', '7ttElOuY6cHYTJtUrWkpPb5ER8ilM6HfRPBbS3kC0itvTy8jBYdvZ43wJBDx2kCJ', 'lab_report_21.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-13 09:10:25', '2026-03-13 09:11:37', NULL, NULL, NULL),
(22, 22, 22, 'REP-2026-00021', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 10:24:10', '2026-03-17 10:24:10', NULL, NULL, NULL),
(23, 23, 23, 'REP-2026-00022', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 10:24:11', '2026-03-17 10:24:11', NULL, NULL, NULL),
(24, 24, 24, 'REP-2026-00023', '17032026:00001', NULL, NULL, NULL, '2026-03-17 10:59:12', '2026-03-17 10:59:12', '2026-03-17 10:59:29', '2026-03-17', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 10:59:12', '2026-03-17 10:59:29', NULL, NULL, NULL),
(25, 25, 25, 'REP-2026-00024', '17032026:00002', NULL, NULL, NULL, '2026-03-17 11:46:09', '2026-03-17 11:46:09', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:46:09', '2026-03-17 11:46:09', NULL, NULL, NULL),
(26, 26, 26, 'REP-2026-00025', '17032026:00003', NULL, NULL, NULL, '2026-03-17 11:48:32', '2026-03-17 11:48:32', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:48:32', '2026-03-17 11:48:32', NULL, NULL, NULL),
(27, 27, 27, 'REP-2026-00026', '17032026:00004', NULL, NULL, NULL, '2026-03-17 11:48:47', '2026-03-17 11:48:47', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:48:47', '2026-03-17 11:48:47', NULL, NULL, NULL),
(28, 28, 28, 'REP-2026-00027', '17032026:00005', NULL, NULL, NULL, '2026-03-17 11:49:27', '2026-03-17 11:49:27', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:49:27', '2026-03-17 11:49:27', NULL, NULL, NULL),
(29, 29, 29, 'REP-2026-00028', '17032026:00006', NULL, NULL, NULL, '2026-03-17 11:50:11', '2026-03-17 11:50:11', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:50:11', '2026-03-17 11:50:11', NULL, NULL, NULL),
(30, 30, 30, 'REP-2026-00029', '17032026:00007', NULL, NULL, NULL, '2026-03-17 11:50:33', '2026-03-17 11:50:33', '2026-03-17 11:51:18', '2026-03-17', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:50:33', '2026-03-17 11:51:18', NULL, NULL, NULL),
(31, 31, 31, 'REP-2026-00030', '17032026:00008', NULL, NULL, NULL, '2026-03-17 11:52:15', '2026-03-17 11:52:15', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:52:15', '2026-03-17 11:52:15', NULL, NULL, NULL),
(32, 32, 32, 'REP-2026-00031', '17032026:00009', NULL, NULL, NULL, '2026-03-17 11:54:18', '2026-03-17 11:54:18', NULL, '2026-03-17', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-17 11:54:18', '2026-03-17 11:54:18', NULL, NULL, NULL),
(33, 33, 33, 'REP-2026-00032', '18032026:00001', NULL, NULL, NULL, '2026-03-18 09:06:29', '2026-03-18 09:06:29', '2026-03-18 11:23:13', '2026-03-18', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-18 09:06:29', '2026-03-18 11:23:13', NULL, NULL, NULL),
(34, 34, 34, 'REP-2026-00033', '18032026:00002', NULL, NULL, NULL, '2026-03-18 09:07:28', '2026-03-18 09:07:28', '2026-03-18 11:18:05', '2026-03-18', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-18 09:07:28', '2026-03-18 11:18:05', NULL, NULL, NULL),
(35, 35, 35, 'REP-2026-00034', '18032026:00003', NULL, NULL, NULL, '2026-03-18 09:14:46', '2026-03-18 09:14:46', '2026-03-18 11:17:07', '2026-03-18', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-18 09:14:46', '2026-03-18 11:17:07', NULL, NULL, NULL),
(36, 36, 36, 'REP-2026-00035', '18032026:00004', NULL, NULL, NULL, '2026-03-18 09:16:53', '2026-03-18 09:16:53', '2026-03-18 11:15:54', '2026-03-18', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-18 09:16:53', '2026-03-18 11:15:54', NULL, NULL, NULL),
(37, 37, 37, 'REP-2026-00036', '18032026:00005', NULL, NULL, NULL, '2026-03-18 09:40:26', '2026-03-18 09:40:26', '2026-03-18 10:41:31', '2026-03-18', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-18 09:40:26', '2026-03-18 10:41:31', NULL, NULL, NULL),
(38, 38, 38, 'REP-2026-00037', '18032026:00006', NULL, NULL, NULL, '2026-03-18 11:10:31', '2026-03-18 11:10:31', '2026-03-18 11:12:24', '2026-03-18', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-18 11:10:31', '2026-03-18 11:12:24', NULL, NULL, NULL),
(39, 39, 39, 'REP-2026-00038', '25032026:00001', NULL, NULL, NULL, '2026-03-25 05:57:34', '2026-03-25 05:57:34', '2026-03-25 05:59:22', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 05:57:34', '2026-03-25 05:59:22', NULL, NULL, NULL),
(40, 40, 40, 'REP-2026-00039', '25032026:00002', NULL, NULL, NULL, '2026-03-25 06:11:16', '2026-03-25 06:11:16', '2026-03-25 06:33:17', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 06:11:16', '2026-03-25 06:33:17', NULL, NULL, NULL),
(41, 41, 41, 'REP-2026-00040', '25032026:00003', NULL, NULL, NULL, '2026-03-25 06:11:28', '2026-03-25 06:11:28', '2026-03-25 06:11:43', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 06:11:28', '2026-03-25 06:11:43', NULL, NULL, NULL),
(42, 42, 42, 'REP-2026-00041', '25032026:00004', NULL, NULL, NULL, '2026-03-25 06:35:20', '2026-03-25 06:35:20', '2026-03-25 06:35:28', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 06:35:20', '2026-03-25 06:35:28', NULL, NULL, NULL),
(43, 43, 43, 'REP-2026-00042', '25032026:00005', NULL, NULL, NULL, '2026-03-25 06:38:56', '2026-03-25 06:38:56', '2026-03-25 06:39:16', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 06:38:56', '2026-03-25 06:39:16', NULL, NULL, NULL),
(44, 44, 44, 'REP-2026-00043', '25032026:00006', NULL, NULL, NULL, '2026-03-25 06:50:03', '2026-03-25 06:50:03', '2026-03-25 06:50:32', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 06:50:03', '2026-03-25 06:50:32', NULL, NULL, NULL),
(45, 45, 45, 'REP-2026-00044', '25032026:00007', NULL, NULL, NULL, '2026-03-25 06:56:20', '2026-03-25 06:56:20', '2026-03-25 06:56:29', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 06:56:20', '2026-03-25 06:56:29', NULL, NULL, NULL),
(46, 46, 46, 'REP-2026-00045', '25032026:00008', NULL, NULL, NULL, '2026-03-25 12:29:11', '2026-03-25 12:29:11', '2026-03-25 12:29:17', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 12:29:11', '2026-03-25 12:29:17', NULL, NULL, NULL),
(47, 47, 47, 'REP-2026-00046', '25032026:00009', NULL, NULL, NULL, '2026-03-25 12:34:41', '2026-03-25 12:34:41', NULL, '2026-03-25', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 12:34:41', '2026-03-25 12:34:41', NULL, NULL, NULL),
(49, 49, 49, 'REP-2026-00047', '25032026:00010', NULL, NULL, NULL, '2026-03-25 12:35:23', '2026-03-25 12:35:23', '2026-03-25 12:35:46', '2026-03-25', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-25 12:35:23', '2026-03-25 12:35:46', NULL, NULL, NULL),
(50, 50, 50, 'REP-2026-00048', '26032026:00001', NULL, NULL, NULL, '2026-03-26 07:56:51', '2026-03-26 07:56:51', '2026-03-26 10:54:35', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-26 07:56:51', '2026-03-26 10:54:35', NULL, NULL, NULL),
(51, 51, 51, 'REP-2026-00049', '26032026:00002', NULL, NULL, NULL, '2026-03-26 07:57:16', '2026-03-26 07:57:16', NULL, '2026-03-26', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-26 07:57:16', '2026-03-26 07:57:16', NULL, NULL, NULL),
(52, 52, 52, 'REP-2026-00050', '26032026:00003', NULL, NULL, NULL, '2026-03-26 08:05:09', '2026-03-26 08:05:09', '2026-03-26 08:07:24', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-26 08:05:09', '2026-03-26 08:07:24', NULL, NULL, NULL),
(53, 53, 53, 'REP-2026-00051', '26032026:00004', NULL, NULL, NULL, '2026-03-26 08:14:50', '2026-03-26 08:14:50', '2026-03-26 08:14:57', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-26 08:14:50', '2026-03-26 08:14:57', NULL, NULL, NULL),
(54, 54, 54, 'REP-2026-00052', '26032026:00005', NULL, NULL, NULL, '2026-03-26 08:19:37', '2026-03-26 08:19:37', '2026-03-26 08:20:31', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-26 08:19:37', '2026-03-26 08:20:31', NULL, NULL, NULL),
(55, 55, 55, 'REP-2026-00053', '26032026:00006', NULL, NULL, NULL, '2026-03-26 08:30:51', '2026-03-26 08:30:51', '2026-03-26 08:31:21', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-26 08:30:51', '2026-03-26 08:31:21', NULL, NULL, NULL),
(56, 56, 56, 'REP-2026-00054', '26032026:00007', NULL, NULL, NULL, '2026-03-26 12:22:58', '2026-03-26 12:22:58', '2026-03-26 12:23:07', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-26 12:22:58', '2026-03-26 12:23:07', NULL, NULL, NULL),
(57, 57, 57, 'REP-2026-00055', '26032026:00008', NULL, NULL, NULL, '2026-03-26 12:34:42', '2026-03-26 12:34:42', NULL, '2026-03-26', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 3, '2026-03-26 12:34:42', '2026-03-26 12:34:42', NULL, NULL, NULL),
(58, 58, 58, 'REP-2026-00056', '26032026:00009', NULL, NULL, NULL, '2026-03-26 12:35:00', '2026-03-26 12:35:00', NULL, '2026-03-26', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 3, '2026-03-26 12:35:00', '2026-03-26 12:35:00', NULL, NULL, NULL),
(59, 59, 59, 'REP-2026-00057', '26032026:00010', NULL, NULL, NULL, '2026-03-26 12:35:32', '2026-03-26 12:35:32', NULL, '2026-03-26', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 3, '2026-03-26 12:35:32', '2026-03-26 12:35:32', NULL, NULL, NULL),
(60, 60, 60, 'REP-2026-00058', '26032026:00011', NULL, NULL, NULL, '2026-03-26 12:36:30', '2026-03-26 12:36:30', NULL, '2026-03-26', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-26 12:36:30', '2026-03-26 12:36:30', NULL, NULL, NULL),
(61, 61, 61, 'REP-2026-00059', '26032026:00012', NULL, NULL, NULL, '2026-03-26 12:36:49', '2026-03-26 12:36:49', '2026-03-26 12:36:55', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-26 12:36:49', '2026-03-26 12:36:55', NULL, NULL, NULL),
(62, 62, 62, 'REP-2026-00060', '26032026:00013', NULL, NULL, NULL, '2026-03-26 13:31:04', '2026-03-26 13:31:04', '2026-03-26 13:37:59', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-26 13:31:04', '2026-03-26 13:37:59', NULL, NULL, NULL),
(63, 63, 63, 'REP-2026-00061', '26032026:00014', NULL, NULL, NULL, '2026-03-26 13:31:42', '2026-03-26 13:31:42', '2026-03-26 13:32:05', '2026-03-26', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-26 13:31:42', '2026-03-26 13:32:05', NULL, NULL, NULL),
(64, 64, 64, 'REP-2026-00062', '30032026:00001', NULL, NULL, NULL, '2026-03-30 05:11:55', '2026-03-30 05:11:55', '2026-03-30 05:12:11', '2026-03-30', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-30 05:11:55', '2026-03-30 05:12:11', NULL, NULL, NULL),
(65, 65, 65, 'REP-2026-00063', '30032026:00002', NULL, NULL, NULL, '2026-03-30 06:49:30', '2026-03-30 06:49:30', '2026-03-30 06:49:36', '2026-03-30', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-03-30 06:49:30', '2026-03-30 06:49:36', NULL, NULL, NULL),
(66, 66, 66, 'REP-2026-00064', '01042026:00001', NULL, NULL, NULL, '2026-04-01 05:01:04', '2026-04-01 05:01:04', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 05:01:04', '2026-04-01 05:01:04', NULL, NULL, NULL),
(67, 67, 67, 'REP-2026-00065', '01042026:00002', NULL, NULL, NULL, '2026-04-01 05:09:17', '2026-04-01 05:09:17', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 05:09:17', '2026-04-01 05:09:17', NULL, NULL, NULL),
(68, 68, 68, 'REP-2026-00066', '01042026:00003', NULL, NULL, NULL, '2026-04-01 05:18:40', '2026-04-01 05:18:40', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 05:18:40', '2026-04-01 05:18:40', NULL, NULL, NULL),
(69, 69, 69, 'REP-2026-00067', '01042026:00004', NULL, NULL, NULL, '2026-04-01 07:06:17', '2026-04-01 07:06:17', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:06:17', '2026-04-01 07:06:17', NULL, NULL, NULL),
(70, 70, 70, 'REP-2026-00068', '01042026:00005', NULL, NULL, NULL, '2026-04-01 07:30:59', '2026-04-01 07:30:59', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:30:59', '2026-04-01 07:30:59', NULL, NULL, NULL),
(71, 71, 71, 'REP-2026-00069', '01042026:00006', NULL, NULL, NULL, '2026-04-01 07:33:49', '2026-04-01 07:33:49', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:33:49', '2026-04-01 07:33:49', NULL, NULL, NULL),
(72, 72, 72, 'REP-2026-00070', '01042026:00007', NULL, NULL, NULL, '2026-04-01 07:45:29', '2026-04-01 07:45:29', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:45:29', '2026-04-01 07:45:29', NULL, NULL, NULL),
(73, 73, 73, 'REP-2026-00071', '01042026:00008', NULL, NULL, NULL, '2026-04-01 07:54:00', '2026-04-01 07:54:00', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:54:00', '2026-04-01 07:54:00', NULL, NULL, NULL),
(74, 74, 74, 'REP-2026-00072', '01042026:00009', NULL, NULL, NULL, '2026-04-01 07:55:10', '2026-04-01 07:55:10', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:55:10', '2026-04-01 07:55:10', NULL, NULL, NULL),
(75, 75, 75, 'REP-2026-00073', '01042026:00010', NULL, NULL, NULL, '2026-04-01 07:56:36', '2026-04-01 07:56:36', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 07:56:36', '2026-04-01 07:56:36', NULL, NULL, NULL),
(76, 76, 76, 'REP-2026-00074', '01042026:00011', NULL, NULL, NULL, '2026-04-01 08:11:22', '2026-04-01 08:11:22', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 08:11:22', '2026-04-01 08:11:22', NULL, NULL, NULL),
(77, 77, 77, 'REP-2026-00075', '01042026:00012', NULL, NULL, NULL, '2026-04-01 08:13:51', '2026-04-01 08:13:51', NULL, '2026-04-01', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-01 08:13:51', '2026-04-01 08:13:51', NULL, NULL, NULL),
(78, 78, 78, 'REP-2026-00076', '02042026:00001', NULL, NULL, NULL, '2026-04-02 07:22:39', '2026-04-02 07:22:39', '2026-04-02 07:22:51', '2026-04-02', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 07:22:39', '2026-04-02 07:22:51', NULL, NULL, NULL),
(79, 79, 79, 'REP-2026-00077', '02042026:00002', NULL, NULL, NULL, '2026-04-02 08:36:27', '2026-04-02 08:36:27', '2026-04-02 08:36:37', '2026-04-02', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 08:36:27', '2026-04-02 08:36:37', NULL, NULL, NULL),
(80, 80, 80, 'REP-2026-00078', '02042026:00003', NULL, NULL, NULL, '2026-04-02 08:47:07', '2026-04-02 08:47:07', '2026-04-02 08:47:24', '2026-04-02', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 08:47:07', '2026-04-02 08:47:24', NULL, NULL, NULL),
(81, 81, 81, 'REP-2026-00079', '02042026:00004', NULL, NULL, NULL, '2026-04-02 11:52:35', '2026-04-02 11:52:35', NULL, '2026-04-02', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 11:52:35', '2026-04-02 11:52:35', NULL, NULL, NULL),
(82, 82, 82, 'REP-2026-00080', '02042026:00005', NULL, NULL, NULL, '2026-04-02 11:53:19', '2026-04-02 11:53:19', NULL, '2026-04-02', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 11:53:19', '2026-04-02 11:53:19', NULL, NULL, NULL),
(83, 83, 83, 'REP-2026-00081', '02042026:00006', NULL, NULL, NULL, '2026-04-02 11:53:38', '2026-04-02 11:53:38', NULL, '2026-04-02', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 11:53:38', '2026-04-02 11:53:38', NULL, NULL, NULL),
(84, 84, 84, 'REP-2026-00082', '02042026:00007', NULL, NULL, NULL, '2026-04-02 11:54:38', '2026-04-02 11:54:38', '2026-04-02 11:54:47', '2026-04-02', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 11:54:38', '2026-04-02 11:54:47', NULL, NULL, NULL),
(85, 85, 85, 'REP-2026-00083', '02042026:00008', NULL, NULL, NULL, '2026-04-02 12:22:50', '2026-04-02 12:22:50', '2026-04-02 12:23:11', '2026-04-02', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 12:22:50', '2026-04-02 12:23:11', NULL, NULL, NULL),
(86, 86, 86, '2026-APR-0001', 'Thu-04-001', NULL, NULL, NULL, '2026-04-02 12:46:51', '2026-04-02 12:46:51', '2026-04-02 12:46:59', '2026-04-02', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 12:46:51', '2026-04-02 12:46:59', NULL, NULL, NULL),
(87, 87, 87, '2026-APR-0002', 'Thu-04-002', NULL, NULL, NULL, '2026-04-02 13:18:51', '2026-04-02 13:18:51', NULL, '2026-04-02', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-02 13:18:51', '2026-04-02 13:18:51', NULL, NULL, NULL),
(88, 88, 88, '2026-APR-0003', 'Fri-04-001', NULL, NULL, NULL, '2026-04-03 05:05:08', '2026-04-03 05:05:08', '2026-04-03 05:05:21', '2026-04-03', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-03 05:05:08', '2026-04-03 05:05:21', NULL, NULL, NULL),
(89, 89, 89, '2026-APR-0004', 'Fri-04-002', NULL, NULL, NULL, '2026-04-03 05:51:17', '2026-04-03 05:51:17', '2026-04-03 05:51:22', '2026-04-03', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-03 05:51:17', '2026-04-03 05:51:22', NULL, NULL, NULL),
(90, 90, 90, '2026-APR-0005', 'Fri-04-003', NULL, NULL, NULL, '2026-04-03 06:02:57', '2026-04-03 06:02:57', '2026-04-03 06:03:07', '2026-04-03', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-03 06:02:57', '2026-04-03 06:03:07', NULL, NULL, NULL),
(91, 91, 91, '2026-APR-0006', 'Fri-04-004', NULL, NULL, NULL, '2026-04-03 06:03:55', '2026-04-03 06:03:55', '2026-04-03 06:04:17', '2026-04-03', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-03 06:03:55', '2026-04-03 06:04:17', NULL, NULL, NULL),
(92, 92, 92, '2026-APR-0007', 'Fri-04-005', NULL, NULL, NULL, '2026-04-03 06:15:19', '2026-04-03 06:15:19', '2026-04-03 06:15:28', '2026-04-03', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-03 06:15:19', '2026-04-03 06:15:28', NULL, NULL, NULL),
(93, 93, 93, '2026-APR-0008', 'Sun-04-001', NULL, NULL, NULL, '2026-04-05 05:03:43', '2026-04-05 05:03:43', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 05:03:43', '2026-04-05 05:03:43', NULL, NULL, NULL),
(94, 94, 94, '2026-APR-0009', 'Sun-04-002', NULL, NULL, NULL, '2026-04-05 08:03:10', '2026-04-05 08:03:10', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 08:03:10', '2026-04-05 08:03:10', NULL, NULL, NULL),
(95, 95, 95, '2026-APR-0010', 'Sun-04-003', NULL, NULL, NULL, '2026-04-05 08:11:48', '2026-04-05 08:11:48', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 08:11:48', '2026-04-05 08:11:48', NULL, NULL, NULL),
(96, 96, 96, '2026-APR-0011', 'Sun-04-004', NULL, NULL, NULL, '2026-04-05 08:34:12', '2026-04-05 08:34:12', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 08:34:12', '2026-04-05 08:34:12', NULL, NULL, NULL),
(97, 97, 97, '2026-APR-0012', 'Sun-04-005', NULL, NULL, NULL, '2026-04-05 08:34:46', '2026-04-05 08:34:46', '2026-04-05 08:35:29', '2026-04-05', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 08:34:46', '2026-04-05 08:35:29', NULL, NULL, NULL),
(98, 98, 98, '2026-APR-0013', 'Sun-04-006', NULL, NULL, NULL, '2026-04-05 08:48:16', '2026-04-05 08:48:16', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 08:48:16', '2026-04-05 08:48:16', NULL, NULL, NULL),
(99, 99, 99, '2026-APR-0014', 'Sun-04-007', NULL, NULL, NULL, '2026-04-05 08:51:09', '2026-04-05 08:51:09', '2026-04-05 08:51:24', '2026-04-05', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 08:51:09', '2026-04-05 08:51:24', NULL, NULL, NULL),
(100, 100, 100, '2026-APR-0015', 'Sun-04-008', NULL, NULL, NULL, '2026-04-05 09:01:13', '2026-04-05 09:01:13', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:01:13', '2026-04-05 09:01:13', NULL, NULL, NULL),
(101, 101, 101, '2026-APR-0016', 'Sun-04-009', NULL, NULL, NULL, '2026-04-05 09:12:04', '2026-04-05 09:12:04', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:12:04', '2026-04-05 09:12:04', NULL, NULL, NULL),
(104, 104, 104, '2026-APR-0017', 'Sun-04-010', NULL, NULL, NULL, '2026-04-05 09:14:09', '2026-04-05 09:14:09', '2026-04-05 09:15:53', '2026-04-05', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:14:09', '2026-04-05 09:15:53', NULL, NULL, NULL),
(105, 105, 105, '2026-APR-0018', 'Sun-04-011', NULL, NULL, NULL, '2026-04-05 09:18:08', '2026-04-05 09:18:08', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:18:08', '2026-04-05 09:18:08', NULL, NULL, NULL),
(106, 106, 106, '2026-APR-0019', 'Sun-04-012', NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:18:38', '2026-04-05 09:18:38', NULL, NULL, NULL),
(107, 107, 107, '2026-APR-0020', 'Sun-04-013', NULL, NULL, NULL, '2026-04-05 09:21:08', '2026-04-05 09:21:08', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:21:08', '2026-04-05 09:21:08', NULL, NULL, NULL),
(108, 108, 108, '2026-APR-0021', 'Sun-04-014', NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:21:49', '2026-04-05 09:21:49', NULL, NULL, NULL),
(109, 109, 109, '2026-APR-0022', 'Sun-04-015', NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 09:22:31', '2026-04-05 09:22:31', NULL, NULL, NULL),
(110, 110, 110, '2026-APR-0023', 'Sun-04-016', NULL, NULL, NULL, '2026-04-05 13:07:02', '2026-04-05 13:07:02', '2026-04-05 13:10:33', '2026-04-05', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 13:07:02', '2026-04-05 13:10:33', NULL, NULL, NULL),
(111, 111, 111, '2026-APR-0024', 'Sun-04-017', NULL, NULL, NULL, '2026-04-05 13:17:24', '2026-04-05 13:17:24', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 13:17:24', '2026-04-05 13:17:24', NULL, NULL, NULL),
(112, 112, 112, '2026-APR-0025', 'Sun-04-018', NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 13:17:38', '2026-04-05 13:17:38', NULL, NULL, NULL),
(113, 113, 113, '2026-APR-0026', 'Sun-04-019', NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 13:28:16', '2026-04-05 13:28:16', NULL, NULL, NULL),
(114, 114, 114, '2026-APR-0027', 'Sun-04-020', NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27', NULL, '2026-04-05', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-05 13:31:27', '2026-04-05 13:31:27', NULL, NULL, NULL),
(115, 115, 115, '2026-APR-0028', 'Mon-04-001', NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05', NULL, '2026-04-06', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-06 04:43:05', '2026-04-06 04:43:05', NULL, NULL, NULL),
(116, 116, 116, '2026-APR-0029', 'Mon-04-002', NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10', NULL, '2026-04-06', 'Pending', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-06 04:43:10', '2026-04-06 04:43:10', NULL, NULL, NULL),
(117, 117, 117, '2026-APR-0030', 'Mon-04-003', NULL, NULL, NULL, '2026-04-06 04:43:20', '2026-04-06 04:43:20', '2026-04-06 04:57:47', '2026-04-06', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-06 04:43:20', '2026-04-06 04:57:47', NULL, NULL, NULL),
(118, 118, 118, '2026-APR-0031', 'Mon-04-004', NULL, NULL, NULL, '2026-04-06 05:02:25', '2026-04-06 05:02:25', '2026-04-06 05:02:46', '2026-04-06', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 2, '2026-04-06 05:02:25', '2026-04-06 05:02:46', NULL, NULL, NULL);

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
(52, '2026_03_12_000000_add_methodology_to_test_components_and_report_results', 5),
(53, '2026_03_17_154350_add_header_fields_to_lab_reports_table', 6),
(54, '2026_03_18_144544_create_staff_table', 7),
(55, '2026_03_18_144545_create_salary_payments_table', 7),
(56, '2026_03_18_200000_create_salesmen_table', 8),
(57, '2026_03_18_200001_create_salesman_purchases_table', 8),
(58, '2026_03_18_200002_create_salesman_payments_table', 8),
(59, '2026_03_25_112027_add_is_outside_sample_to_patients_table', 9),
(60, '2026_03_26_124257_add_sample_source_to_patients_table', 10),
(61, '2026_03_26_203000_add_photo_path_to_doctors_table', 11),
(62, '2026_03_26_203500_add_new_expense_categories', 11),
(63, '2026_04_01_114131_add_frequency_and_turnaround_to_tests_table', 12),
(64, '2026_04_01_123000_add_expected_report_date_to_invoices_table', 13),
(65, '2026_04_05_000001_add_csv_fields_to_tests_table', 14),
(66, '2026_04_05_000002_add_default_result_to_test_components', 14),
(67, '2026_04_05_133037_add_male_female_range_strings_to_test_components_table', 15),
(68, '2026_04_05_140924_add_options_to_test_components_table', 16);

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
  `sample_source` varchar(255) NOT NULL DEFAULT 'Sample from Allied Lahore Lab',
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

INSERT INTO `patients` (`id`, `mr_number`, `name`, `sample_source`, `age`, `gender`, `blood_group`, `marital_status`, `phone`, `email`, `password`, `phone_verified_at`, `portal_enabled`, `remember_token`, `cnic`, `address`, `registration_date`, `referring_doctor`, `doctor_id`, `consultant_doctor`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'LAB-2026-00001', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', NULL, NULL, 1, '2026-03-09 13:45:06', '2026-03-09 13:45:06', NULL),
(2, 'LAB-2026-00002', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:45:25', '2026-03-09 13:45:25', NULL),
(3, 'LAB-2026-00003', 'MAaz', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:49:24', '2026-03-09 13:49:24', NULL),
(4, 'LAB-2026-00004', 'Zubair', 'Sample from Allied Lahore Lab', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:50:18', '2026-03-09 13:50:18', NULL),
(5, 'LAB-2026-00005', 'Zubair', 'Sample from Allied Lahore Lab', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:51:16', '2026-03-09 13:51:16', NULL),
(6, 'LAB-2026-00006', 'Zubair', 'Sample from Allied Lahore Lab', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:51:26', '2026-03-09 13:51:26', NULL),
(7, 'LAB-2026-00007', 'Zubair', 'Sample from Allied Lahore Lab', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:52:59', '2026-03-09 13:52:59', NULL),
(8, 'LAB-2026-00008', 'Zubair', 'Sample from Allied Lahore Lab', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 13:53:00', '2026-03-09 13:53:00', NULL),
(9, 'LAB-2026-00009', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 34, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', NULL, NULL, 1, '2026-03-09 13:58:15', '2026-03-09 13:58:15', NULL),
(10, 'LAB-2026-00010', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 34, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', NULL, 'Dr Muhammad Yar', 1, '2026-03-09 14:01:45', '2026-03-09 14:01:45', NULL),
(11, 'LAB-2026-00011', 'Maaz', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03007729424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 14:05:58', '2026-03-09 14:05:58', NULL),
(12, 'LAB-2026-00012', 'Maaz', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03007729424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-09', '', 1, NULL, 1, '2026-03-09 14:07:20', '2026-03-09 14:07:20', NULL),
(14, 'LAB-2026-00013', 'Zubair', 'Sample from Allied Lahore Lab', 29, 'Male', 'B+', 'Married', '03007724424', 'zubair@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'Mailsi', '2026-03-11', '', 2, 'Dr Sana Majeed', 1, '2026-03-11 14:17:50', '2026-03-11 14:17:50', NULL),
(15, 'LAB-2026-00014', 'Zubair', 'Sample from Allied Lahore Lab', 29, 'Male', 'B+', 'Married', '03007724424', 'zubair@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'Mailsi', '2026-03-11', '', 2, 'Dr Sana Majeed', 1, '2026-03-11 14:18:07', '2026-03-11 14:18:07', NULL),
(16, 'LAB-2026-00015', 'Mahnoor Khalil', 'Sample from Allied Lahore Lab', 23, 'Female', 'A+', 'Single', '03002154789', 'mahnoorkahlil@gmail.com', NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-12', '', 2, 'Dr Ahmad Naeem', 1, '2026-03-12 11:47:16', '2026-03-12 11:47:16', NULL),
(17, 'LAB-2026-00016', 'Mahnoor Khalil', 'Sample from Allied Lahore Lab', 23, 'Female', 'A+', 'Single', '03002154789', 'mahnoorkahlil@gmail.com', NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-12', '', 2, 'Dr Ahmad Naeem', 1, '2026-03-12 11:50:14', '2026-03-12 11:50:14', NULL),
(18, 'LAB-2026-00017', 'Maaz Ali', 'Sample from Allied Lahore Lab', 22, 'Male', 'B+', 'Single', '03007729424', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-12', '', 1, NULL, 1, '2026-03-12 12:09:51', '2026-03-12 12:09:51', NULL),
(19, 'LAB-2026-00018', 'Maaz Ali', 'Sample from Allied Lahore Lab', 22, 'Male', 'B+', 'Single', '03007729424', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-12', '', 1, NULL, 1, '2026-03-12 12:10:05', '2026-03-12 12:10:05', NULL),
(20, 'LAB-2026-00019', 'Akhtar', 'Sample from Allied Lahore Lab', 23, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-13', '', NULL, NULL, 1, '2026-03-13 09:10:21', '2026-03-13 09:10:21', NULL),
(21, 'LAB-2026-00020', 'Akhtar', 'Sample from Allied Lahore Lab', 23, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-13', '', NULL, NULL, 1, '2026-03-13 09:10:25', '2026-03-13 09:10:25', NULL),
(22, 'LAB-2026-00021', 'Abdul Majeed', 'Sample from Allied Lahore Lab', 45, 'Male', 'AB+', 'Married', '03004578797', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-17', '', 2, 'Dr Sana Majeed', 1, '2026-03-17 10:24:10', '2026-03-17 10:24:10', NULL),
(23, 'LAB-2026-00022', 'Abdul Majeed', 'Sample from Allied Lahore Lab', 45, 'Male', 'AB+', 'Married', '03004578797', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-17', '', 2, 'Dr Sana Majeed', 1, '2026-03-17 10:24:11', '2026-03-17 10:24:11', NULL),
(24, 'LAB-2026-00023', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'A-', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 10:59:12', '2026-03-17 10:59:12', NULL),
(25, 'LAB-2026-00024', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:46:08', '2026-03-17 11:46:08', NULL),
(26, 'LAB-2026-00025', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:48:32', '2026-03-17 11:48:32', NULL),
(27, 'LAB-2026-00026', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:48:47', '2026-03-17 11:48:47', NULL),
(28, 'LAB-2026-00027', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:49:27', '2026-03-17 11:49:27', NULL),
(29, 'LAB-2026-00028', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:50:11', '2026-03-17 11:50:11', NULL),
(30, 'LAB-2026-00029', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:50:33', '2026-03-17 11:50:33', NULL),
(31, 'LAB-2026-00030', 'Zubair Muzammil', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', NULL, NULL, 1, '2026-03-17 11:52:15', '2026-03-17 11:52:15', NULL),
(32, 'LAB-2026-00031', 'Zubair', 'Sample from Allied Lahore Lab', 29, 'Male', 'B+', 'Married', '03007787168', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-17', '', 2, 'Dr Ahmad Naeem', 1, '2026-03-17 11:54:18', '2026-03-17 11:54:18', NULL),
(33, 'LAB-2026-00032', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-18', '', NULL, NULL, 1, '2026-03-18 09:06:29', '2026-03-18 09:06:29', NULL),
(34, 'LAB-2026-00033', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-18', '', NULL, NULL, 1, '2026-03-18 09:07:28', '2026-03-18 09:07:28', NULL),
(35, 'LAB-2026-00034', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 22, 'Male', 'B+', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-18', '', NULL, NULL, 1, '2026-03-18 09:14:46', '2026-03-18 09:14:46', NULL),
(36, 'LAB-2026-00035', 'Maaz', 'Sample from Allied Lahore Lab', 25, 'Male', 'B+', 'Single', '03007729424', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-18', '', 2, 'Dr Sana Majeed', 1, '2026-03-18 09:16:53', '2026-03-18 09:16:53', NULL),
(37, 'LAB-2026-00036', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 7, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-18', '', 1, 'Dr Ahmad Naeem', 1, '2026-03-18 09:40:26', '2026-03-18 09:40:26', NULL),
(38, 'LAB-2026-00037', 'zubair', 'Sample from Allied Lahore Lab', 21, 'Male', NULL, 'Single', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-18', '', 3, 'Dr Ahmad Naeem', 1, '2026-03-18 11:10:31', '2026-03-18 11:10:31', NULL),
(39, 'LAB-2026-00038', 'Ch Maaz', 'Sample from Allied Lahore Lab', 26, 'Male', 'B+', 'Single', '03007787168', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-03-25', '', 3, 'Dr Ahmad Naeem', 1, '2026-03-25 05:57:33', '2026-03-25 05:57:33', NULL),
(40, 'LAB-2026-00039', 'Kinza Alam', 'Sample from Allied Lahore Lab', 24, 'Female', 'B+', 'Single', '03005487987', NULL, NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-25', '', 1, 'Dr Sana Majeed', 1, '2026-03-25 06:11:16', '2026-03-25 06:11:16', NULL),
(41, 'LAB-2026-00040', 'Kinza Alam', 'Sample from Allied Lahore Lab', 24, 'Female', 'B+', 'Single', '03005487987', NULL, NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-25', '', 1, 'Dr Sana Majeed', 1, '2026-03-25 06:11:28', '2026-03-25 06:11:28', NULL),
(42, 'LAB-2026-00041', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 23, 'Male', 'A-', 'Single', '03446387168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-25', '', 3, 'Dr Sana Majeed', 1, '2026-03-25 06:35:19', '2026-03-25 06:35:19', NULL),
(43, 'LAB-2026-00042', 'Maham', 'Sample from Allied Lahore Lab', 22, 'Female', 'A+', 'Single', '03026954876', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-25', '', 2, 'Dr Ahmad Naeem', 1, '2026-03-25 06:38:56', '2026-03-25 06:38:56', NULL),
(44, 'LAB-2026-00043', 'Arfat Choudhari', 'Sample from Allied Lahore Lab', 22, 'Male', 'A-', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-25', '', 3, 'Dr Sana Majeed', 1, '2026-03-25 06:50:03', '2026-03-25 06:50:03', NULL),
(45, 'LAB-2026-00044', 'Rehman', 'Sample from Allied Lahore Lab', 29, 'Male', 'A+', 'Single', '03446387168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-25', '', 1, 'Dr Ahmad Naeem', 1, '2026-03-25 06:56:20', '2026-03-25 06:56:20', NULL),
(46, 'LAB-2026-00045', 'Maaz', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', 'Single', '03007729424', NULL, NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-25', '', 3, 'Dr Ahmad Naeem', 1, '2026-03-25 12:29:10', '2026-03-25 12:29:10', NULL),
(47, 'LAB-2026-00046', 'Ayesha', 'Sample from Allied Lahore Lab', 23, 'Female', 'A+', 'Single', '03007787168', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-25', '', 3, 'd', 1, '2026-03-25 12:34:41', '2026-03-25 12:34:41', NULL),
(49, 'LAB-2026-00047', 'Ayesha', 'Sample from Allied Lahore Lab', 23, 'Female', 'A+', 'Single', '03007787168', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-03-25', '', 3, 'd', 1, '2026-03-25 12:35:22', '2026-03-25 12:35:22', NULL),
(50, 'LAB-2026-00048', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 2, 'Dr Sana Majeed', 1, '2026-03-26 07:56:51', '2026-03-26 07:56:51', NULL),
(51, 'LAB-2026-00049', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 2, 'Dr Sana Majeed', 1, '2026-03-26 07:57:16', '2026-03-26 07:57:16', NULL),
(52, 'LAB-2026-00050', 'Arfat Muzammil', 'Sample brought from Hospital', 22, 'Male', 'A-', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 2, 'Dr Sana Majeed', 1, '2026-03-26 08:05:09', '2026-03-26 08:05:09', NULL),
(53, 'LAB-2026-00051', 'Maaz', 'Sample brought from Home', 21, 'Male', 'A+', 'Single', '03007729424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 1, NULL, 1, '2026-03-26 08:14:50', '2026-03-26 08:14:50', NULL),
(54, 'LAB-2026-00052', 'Arfat Choudhari', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 3, 'Dr Sana Majeed', 1, '2026-03-26 08:19:37', '2026-03-26 08:19:37', NULL),
(55, 'LAB-2026-00053', 'Hamza', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03124879872', NULL, NULL, NULL, 0, NULL, NULL, 'Mailsi', '2026-03-26', '', 3, 'Dr Sana Majeed', 1, '2026-03-26 08:30:51', '2026-03-26 08:30:51', NULL),
(56, 'LAB-2026-00054', 'Maaz', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03007729424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 1, NULL, 2, '2026-03-26 12:22:58', '2026-03-26 12:22:58', NULL),
(57, 'LAB-2026-00055', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 2, 'Dr Ahmad Naeem', 3, '2026-03-26 12:34:42', '2026-03-26 12:34:42', NULL),
(58, 'LAB-2026-00056', 'Arfat Muzammi', 'Sample from Allied Lahore Lab', 21, 'Male', 'A+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 2, 'Dr Ahmad Naeem', 3, '2026-03-26 12:35:00', '2026-03-26 12:35:00', NULL),
(59, 'LAB-2026-00057', 'Arfat Muzammil', 'Sample from Allied Lahore Lab', 21, 'Male', 'B+', 'Married', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', 2, NULL, 3, '2026-03-26 12:35:32', '2026-03-26 12:35:32', NULL),
(60, 'LAB-2026-00058', 'Arfat Choudhari', 'Sample from Allied Lahore Lab', 21, 'Male', 'A-', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', NULL, NULL, 2, '2026-03-26 12:36:30', '2026-03-26 12:36:30', NULL),
(61, 'LAB-2026-00059', 'Arfat Choudhar', 'Sample from Allied Lahore Lab', 21, 'Male', 'A-', NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', NULL, NULL, 2, '2026-03-26 12:36:49', '2026-03-26 12:36:49', NULL),
(62, 'LAB-2026-00060', 'Arfat Choudhari', 'Collected at Lab', 21, 'Male', NULL, NULL, '03307874458', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', NULL, NULL, 2, '2026-03-26 13:31:04', '2026-03-26 13:31:04', NULL),
(63, 'LAB-2026-00061', 'Arfat Choudhari', 'Collected at Lab', 21, 'Male', NULL, NULL, '03307874458', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-26', '', NULL, NULL, 2, '2026-03-26 13:31:42', '2026-03-26 13:31:42', NULL),
(64, 'LAB-2026-00062', 'Zara Butt', 'Collected at Lab', 21, 'Female', NULL, 'Single', '03044454201', NULL, NULL, NULL, 0, NULL, NULL, 'Multan', '2026-03-30', '', 3, 'Dr Sana Majeed', 2, '2026-03-30 05:11:55', '2026-03-30 05:11:55', NULL),
(65, 'LAB-2026-00063', 'Arfat Muzammil', 'Collected at Lab', 22, 'Female', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-03-30', '', NULL, NULL, 2, '2026-03-30 06:49:30', '2026-03-30 06:49:30', NULL),
(66, 'LAB-2026-00064', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 3, 'Dr Ahmad Naeem', 2, '2026-04-01 05:01:04', '2026-04-01 05:01:04', NULL),
(67, 'LAB-2026-00065', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', NULL, NULL, 2, '2026-04-01 05:09:17', '2026-04-01 05:09:17', NULL),
(68, 'LAB-2026-00066', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 1, NULL, 2, '2026-04-01 05:18:40', '2026-04-01 05:18:40', NULL),
(69, 'LAB-2026-00067', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 1, NULL, 2, '2026-04-01 07:06:17', '2026-04-01 07:06:17', NULL),
(70, 'LAB-2026-00068', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 3, 'Dr Ahmad Naeem', 2, '2026-04-01 07:30:59', '2026-04-01 07:30:59', NULL),
(71, 'LAB-2026-00069', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 3, 'Dr Ahmad Naeem', 2, '2026-04-01 07:33:49', '2026-04-01 07:33:49', NULL),
(72, 'LAB-2026-00070', 'Hamza', 'Collected at Lab', 22, 'Male', 'A+', 'Married', '03061619763', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-04-01', '', 3, 'Dr Sana Majeed', 2, '2026-04-01 07:45:29', '2026-04-01 07:45:29', NULL),
(73, 'LAB-2026-00071', 'Mahnoor Khalil', 'Collected at Lab', 24, 'Female', 'A+', 'Single', '03001145578', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-04-01', '', 2, 'Dr Sana Majeed', 2, '2026-04-01 07:54:00', '2026-04-01 07:54:00', NULL),
(74, 'LAB-2026-00072', 'Mahnoor Khalil', 'Collected at Lab', 24, 'Female', 'A+', 'Single', '03001145578', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-04-01', '', 2, 'Dr Sana Majeed', 2, '2026-04-01 07:55:10', '2026-04-01 07:55:10', NULL),
(75, 'LAB-2026-00073', 'MAaz', 'Collected at Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 1, NULL, 2, '2026-04-01 07:56:36', '2026-04-01 07:56:36', NULL),
(76, 'LAB-2026-00074', 'MAaz', 'Collected at Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 1, NULL, 2, '2026-04-01 08:11:22', '2026-04-01 08:11:22', NULL),
(77, 'LAB-2026-00075', 'MAaz', 'Collected at Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-01', '', 1, NULL, 2, '2026-04-01 08:13:50', '2026-04-01 08:13:50', NULL),
(78, 'LAB-2026-00076', 'Ali Rehman', 'Collected at Lab', 25, 'Male', 'A+', 'Single', '03004457879', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', 2, 'Dr Sana Majeed', 2, '2026-04-02 07:22:39', '2026-04-02 07:22:39', NULL),
(79, 'LAB-2026-00077', 'Arfat Muzammil', 'Collected at Lab', 22, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', NULL, NULL, 2, '2026-04-02 08:36:27', '2026-04-02 08:36:27', NULL),
(80, 'LAB-2026-00078', 'Zubair', 'Collected at Lab', 22, 'Male', 'A+', 'Single', '03007781682', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', 1, NULL, 2, '2026-04-02 08:47:07', '2026-04-02 08:47:07', NULL),
(81, 'LAB-2026-00079', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', 1, NULL, 2, '2026-04-02 11:52:35', '2026-04-02 11:52:35', NULL),
(82, 'LAB-2026-00080', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', 1, NULL, 2, '2026-04-02 11:53:19', '2026-04-02 11:53:19', NULL),
(83, 'LAB-2026-00081', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', 1, NULL, 2, '2026-04-02 11:53:38', '2026-04-02 11:53:38', NULL),
(84, 'LAB-2026-00082', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', 1, NULL, 2, '2026-04-02 11:54:38', '2026-04-02 11:54:38', NULL),
(85, 'LAB-2026-00083', 'Zara Butt', 'Collected at Lab', 23, 'Female', 'A+', 'Single', '03001777168', NULL, NULL, NULL, 0, NULL, NULL, 'Multan', '2026-04-02', '', 2, 'Dr Sana Majeed', 2, '2026-04-02 12:22:50', '2026-04-02 12:22:50', NULL),
(86, '1', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', NULL, NULL, 2, '2026-04-02 12:46:51', '2026-04-02 12:46:51', NULL),
(87, '2', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-02', '', NULL, NULL, 2, '2026-04-02 13:18:51', '2026-04-02 13:18:51', NULL),
(88, '3', 'Adeel', 'Collected at Lab', 22, 'Male', 'A+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-03', '', 3, 'Dr Sana Majeed', 2, '2026-04-03 05:05:08', '2026-04-03 05:05:08', NULL),
(89, '4', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-03', '', NULL, NULL, 2, '2026-04-03 05:51:17', '2026-04-03 05:51:17', NULL),
(90, '5', 'Arfat Muzammil', 'Collected at Lab', 22, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-03', '', NULL, NULL, 2, '2026-04-03 06:02:57', '2026-04-03 06:02:57', NULL),
(91, '6', 'Arfat Muzammil', 'Collected at Lab', 22, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-03', '', NULL, NULL, 2, '2026-04-03 06:03:55', '2026-04-03 06:03:55', NULL),
(92, '7', 'Arfat Muzammil', 'Collected at Lab', 54, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-03', '', NULL, NULL, 2, '2026-04-03 06:15:19', '2026-04-03 06:15:19', NULL),
(93, '8', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 05:03:43', '2026-04-05 05:03:43', NULL),
(94, '9', 'MAaz', 'Collected at Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', 1, NULL, 2, '2026-04-05 08:03:09', '2026-04-05 08:03:09', NULL),
(95, '10', 'MAaz', 'Collected at Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', 1, NULL, 2, '2026-04-05 08:11:48', '2026-04-05 08:11:48', NULL),
(96, '11', 'Akhtar', 'Collected at Lab', 23, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 08:34:11', '2026-04-05 08:34:11', NULL),
(97, '12', 'Akhtar', 'Collected at Lab', 23, 'Male', 'B+', 'Single', '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '3660269660943', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 08:34:46', '2026-04-05 08:34:46', NULL),
(98, '13', 'Arfat Muzammil', 'Collected at Lab', 23, 'Male', 'A-', 'Single', '03446387168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '36602-6966094-3', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', 3, 'Dr Sana Majeed', 2, '2026-04-05 08:48:16', '2026-04-05 08:48:16', NULL),
(99, '14', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, '36602-5684654-4', 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 08:51:09', '2026-04-05 08:51:09', NULL),
(100, '15', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:01:13', '2026-04-05 09:01:13', NULL),
(101, '16', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:12:04', '2026-04-05 09:12:04', NULL),
(104, '17', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:14:09', '2026-04-05 09:14:09', NULL),
(105, '18', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03001154873', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:18:08', '2026-04-05 09:18:08', NULL),
(106, '19', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03001154873', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:18:38', '2026-04-05 09:18:38', NULL),
(107, '20', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03001154873', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:21:08', '2026-04-05 09:21:08', NULL),
(108, '21', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03001154873', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:21:49', '2026-04-05 09:21:49', NULL),
(109, '22', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03001154873', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 09:22:31', '2026-04-05 09:22:31', NULL),
(110, '23', 'MAaz', 'Collected at Lab', 21, 'Male', 'A+', 'Single', '03007724424', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-05', '', 1, NULL, 2, '2026-04-05 13:07:01', '2026-04-05 13:07:01', NULL),
(111, '24', 'Zubair Muzammil', 'Collected at Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 13:17:24', '2026-04-05 13:17:24', NULL),
(112, '25', 'Zubair Muzammil', 'Collected at Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 13:17:38', '2026-04-05 13:17:38', NULL),
(113, '26', 'zubair', 'Outside Referral Sample', 21, 'Male', NULL, 'Married', '03004024788', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2026-04-05', '', NULL, NULL, 2, '2026-04-05 13:28:15', '2026-04-05 13:28:15', NULL),
(114, '27', 'Zubair Muzammil', 'Collected at Lab', 25, 'Male', 'B+', 'Married', '03007724424', NULL, NULL, NULL, 0, NULL, NULL, 'mailsi', '2026-04-05', '', NULL, NULL, 2, '2026-04-05 13:31:27', '2026-04-05 13:31:27', NULL),
(115, '28', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-06', '', NULL, NULL, 2, '2026-04-06 04:43:05', '2026-04-06 04:43:05', NULL),
(116, '29', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-06', '', NULL, NULL, 2, '2026-04-06 04:43:10', '2026-04-06 04:43:10', NULL),
(117, '30', 'Arfat Muzammil', 'Collected at Lab', 21, 'Male', NULL, NULL, '03007787168', 'arfatchoudhari168@gmail.com', NULL, NULL, 0, NULL, NULL, 'House 155 Town Rasool Pura Mailsi District Vehari Pakistan', '2026-04-06', '', NULL, NULL, 2, '2026-04-06 04:43:20', '2026-04-06 04:43:20', NULL),
(118, '31', 'Zubair', 'Collected at Lab', 21, 'Male', NULL, 'Single', '03007787168', NULL, NULL, NULL, 0, NULL, '36602-6966094-3', NULL, '2026-04-06', '', 2, NULL, 2, '2026-04-06 05:02:25', '2026-04-06 05:02:25', NULL);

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
(21, 21, '2026-03-13', 'Initial registration visit.', 1, '2026-03-13 09:10:25', '2026-03-13 09:10:25'),
(22, 22, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 10:24:10', '2026-03-17 10:24:10'),
(23, 23, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 10:24:11', '2026-03-17 10:24:11'),
(24, 24, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 10:59:12', '2026-03-17 10:59:12'),
(25, 25, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:46:09', '2026-03-17 11:46:09'),
(26, 26, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:48:32', '2026-03-17 11:48:32'),
(27, 27, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:48:47', '2026-03-17 11:48:47'),
(28, 28, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:49:27', '2026-03-17 11:49:27'),
(29, 29, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:50:11', '2026-03-17 11:50:11'),
(30, 30, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:50:33', '2026-03-17 11:50:33'),
(31, 31, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:52:15', '2026-03-17 11:52:15'),
(32, 32, '2026-03-17', 'Initial registration visit.', 1, '2026-03-17 11:54:18', '2026-03-17 11:54:18'),
(33, 33, '2026-03-18', 'Initial registration visit.', 1, '2026-03-18 09:06:29', '2026-03-18 09:06:29'),
(34, 34, '2026-03-18', 'Initial registration visit.', 1, '2026-03-18 09:07:28', '2026-03-18 09:07:28'),
(35, 35, '2026-03-18', 'Initial registration visit.', 1, '2026-03-18 09:14:46', '2026-03-18 09:14:46'),
(36, 36, '2026-03-18', 'Initial registration visit.', 1, '2026-03-18 09:16:53', '2026-03-18 09:16:53'),
(37, 37, '2026-03-18', 'Initial registration visit.', 1, '2026-03-18 09:40:26', '2026-03-18 09:40:26'),
(38, 38, '2026-03-18', 'Initial registration visit.', 1, '2026-03-18 11:10:31', '2026-03-18 11:10:31'),
(39, 39, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 05:57:34', '2026-03-25 05:57:34'),
(40, 40, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 06:11:16', '2026-03-25 06:11:16'),
(41, 41, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 06:11:28', '2026-03-25 06:11:28'),
(42, 42, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 06:35:19', '2026-03-25 06:35:19'),
(43, 43, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 06:38:56', '2026-03-25 06:38:56'),
(44, 44, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 06:50:03', '2026-03-25 06:50:03'),
(45, 45, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 06:56:20', '2026-03-25 06:56:20'),
(46, 46, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 12:29:10', '2026-03-25 12:29:10'),
(47, 47, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 12:34:41', '2026-03-25 12:34:41'),
(49, 49, '2026-03-25', 'Initial registration visit.', 1, '2026-03-25 12:35:23', '2026-03-25 12:35:23'),
(50, 50, '2026-03-26', 'Initial registration visit.', 1, '2026-03-26 07:56:51', '2026-03-26 07:56:51'),
(51, 51, '2026-03-26', 'Initial registration visit.', 1, '2026-03-26 07:57:16', '2026-03-26 07:57:16'),
(52, 52, '2026-03-26', 'Initial registration visit.', 1, '2026-03-26 08:05:09', '2026-03-26 08:05:09'),
(53, 53, '2026-03-26', 'Initial registration visit.', 1, '2026-03-26 08:14:50', '2026-03-26 08:14:50'),
(54, 54, '2026-03-26', 'Initial registration visit.', 1, '2026-03-26 08:19:37', '2026-03-26 08:19:37'),
(55, 55, '2026-03-26', 'Initial registration visit.', 1, '2026-03-26 08:30:51', '2026-03-26 08:30:51'),
(56, 56, '2026-03-26', 'Initial registration visit.', 2, '2026-03-26 12:22:58', '2026-03-26 12:22:58'),
(57, 57, '2026-03-26', 'Initial registration visit.', 3, '2026-03-26 12:34:42', '2026-03-26 12:34:42'),
(58, 58, '2026-03-26', 'Initial registration visit.', 3, '2026-03-26 12:35:00', '2026-03-26 12:35:00'),
(59, 59, '2026-03-26', 'Initial registration visit.', 3, '2026-03-26 12:35:32', '2026-03-26 12:35:32'),
(60, 60, '2026-03-26', 'Initial registration visit.', 2, '2026-03-26 12:36:30', '2026-03-26 12:36:30'),
(61, 61, '2026-03-26', 'Initial registration visit.', 2, '2026-03-26 12:36:49', '2026-03-26 12:36:49'),
(62, 62, '2026-03-26', 'Initial registration visit.', 2, '2026-03-26 13:31:04', '2026-03-26 13:31:04'),
(63, 63, '2026-03-26', 'Initial registration visit.', 2, '2026-03-26 13:31:42', '2026-03-26 13:31:42'),
(64, 64, '2026-03-30', 'Initial registration visit.', 2, '2026-03-30 05:11:55', '2026-03-30 05:11:55'),
(65, 65, '2026-03-30', 'Initial registration visit.', 2, '2026-03-30 06:49:30', '2026-03-30 06:49:30'),
(66, 66, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 05:01:04', '2026-04-01 05:01:04'),
(67, 67, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 05:09:17', '2026-04-01 05:09:17'),
(68, 68, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 05:18:40', '2026-04-01 05:18:40'),
(69, 69, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:06:17', '2026-04-01 07:06:17'),
(70, 70, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:30:59', '2026-04-01 07:30:59'),
(71, 71, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:33:49', '2026-04-01 07:33:49'),
(72, 72, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:45:29', '2026-04-01 07:45:29'),
(73, 73, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:54:00', '2026-04-01 07:54:00'),
(74, 74, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:55:10', '2026-04-01 07:55:10'),
(75, 75, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 07:56:36', '2026-04-01 07:56:36'),
(76, 76, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 08:11:22', '2026-04-01 08:11:22'),
(77, 77, '2026-04-01', 'Initial registration visit.', 2, '2026-04-01 08:13:51', '2026-04-01 08:13:51'),
(78, 78, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 07:22:39', '2026-04-02 07:22:39'),
(79, 79, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 08:36:27', '2026-04-02 08:36:27'),
(80, 80, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 08:47:07', '2026-04-02 08:47:07'),
(81, 81, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 11:52:35', '2026-04-02 11:52:35'),
(82, 82, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 11:53:19', '2026-04-02 11:53:19'),
(83, 83, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 11:53:38', '2026-04-02 11:53:38'),
(84, 84, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 11:54:38', '2026-04-02 11:54:38'),
(85, 85, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 12:22:50', '2026-04-02 12:22:50'),
(86, 86, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 12:46:51', '2026-04-02 12:46:51'),
(87, 87, '2026-04-02', 'Initial registration visit.', 2, '2026-04-02 13:18:51', '2026-04-02 13:18:51'),
(88, 88, '2026-04-03', 'Initial registration visit.', 2, '2026-04-03 05:05:08', '2026-04-03 05:05:08'),
(89, 89, '2026-04-03', 'Initial registration visit.', 2, '2026-04-03 05:51:17', '2026-04-03 05:51:17'),
(90, 90, '2026-04-03', 'Initial registration visit.', 2, '2026-04-03 06:02:57', '2026-04-03 06:02:57'),
(91, 91, '2026-04-03', 'Initial registration visit.', 2, '2026-04-03 06:03:55', '2026-04-03 06:03:55'),
(92, 92, '2026-04-03', 'Initial registration visit.', 2, '2026-04-03 06:15:19', '2026-04-03 06:15:19'),
(93, 93, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 05:03:43', '2026-04-05 05:03:43'),
(94, 94, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 08:03:09', '2026-04-05 08:03:09'),
(95, 95, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 08:11:48', '2026-04-05 08:11:48'),
(96, 96, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 08:34:12', '2026-04-05 08:34:12'),
(97, 97, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 08:34:46', '2026-04-05 08:34:46'),
(98, 98, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 08:48:16', '2026-04-05 08:48:16'),
(99, 99, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 08:51:09', '2026-04-05 08:51:09'),
(100, 100, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:01:13', '2026-04-05 09:01:13'),
(101, 101, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:12:04', '2026-04-05 09:12:04'),
(104, 104, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:14:09', '2026-04-05 09:14:09'),
(105, 105, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:18:08', '2026-04-05 09:18:08'),
(106, 106, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(107, 107, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:21:08', '2026-04-05 09:21:08'),
(108, 108, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(109, 109, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(110, 110, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 13:07:01', '2026-04-05 13:07:01'),
(111, 111, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 13:17:24', '2026-04-05 13:17:24'),
(112, 112, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(113, 113, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 13:28:15', '2026-04-05 13:28:15'),
(114, 114, '2026-04-05', 'Initial registration visit.', 2, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(115, 115, '2026-04-06', 'Initial registration visit.', 2, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(116, 116, '2026-04-06', 'Initial registration visit.', 2, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(117, 117, '2026-04-06', 'Initial registration visit.', 2, '2026-04-06 04:43:20', '2026-04-06 04:43:20'),
(118, 118, '2026-04-06', 'Initial registration visit.', 2, '2026-04-06 05:02:25', '2026-04-06 05:02:25');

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
(13, 16, 21, 620.00, 'Cash', '2026-03-13 14:12:12', 1, NULL, '2026-03-13 09:12:12', '2026-03-13 09:12:12', NULL),
(14, 17, 25, 2000.00, 'Cash', '2026-03-17 16:46:10', 1, 'Advance payment during registration', '2026-03-17 11:46:10', '2026-03-17 11:46:10', NULL),
(15, 18, 29, 2000.00, 'Cash', '2026-03-17 16:50:11', 1, 'Advance payment during registration', '2026-03-17 11:50:11', '2026-03-17 11:50:11', NULL),
(16, 18, 29, 500.00, 'Cash', '2026-03-17 16:58:44', 1, NULL, '2026-03-17 11:58:44', '2026-03-17 11:58:44', NULL),
(17, 19, 37, 150.00, 'Cash', '2026-03-18 14:40:27', 1, 'Advance payment during registration', '2026-03-18 09:40:27', '2026-03-18 09:40:27', NULL),
(18, 19, 37, 150.00, 'Cash', '2026-03-18 16:07:12', 1, NULL, '2026-03-18 11:07:12', '2026-03-18 11:07:12', NULL),
(19, 20, 39, 1250.00, 'Cash', '2026-03-25 10:57:34', 1, 'Advance payment during registration', '2026-03-25 05:57:34', '2026-03-25 05:57:34', NULL),
(20, 20, 39, 1050.00, 'Cash', '2026-03-25 10:57:39', 1, NULL, '2026-03-25 05:57:39', '2026-03-25 05:57:39', NULL),
(21, 21, 40, 2100.00, 'Cash', '2026-03-25 11:11:16', 1, 'Advance payment during registration', '2026-03-25 06:11:16', '2026-03-25 06:11:16', NULL),
(22, 22, 43, 779.00, 'Cash', '2026-03-25 11:38:56', 1, 'Advance payment during registration', '2026-03-25 06:38:56', '2026-03-25 06:38:56', NULL),
(23, 24, 55, 2430.00, 'Cash', '2026-03-26 13:30:51', 1, 'Advance payment during registration', '2026-03-26 08:30:51', '2026-03-26 08:30:51', NULL),
(24, 17, 25, 500.00, 'Cash', '2026-03-26 18:42:22', 2, NULL, '2026-03-26 13:42:22', '2026-03-26 13:42:22', NULL),
(25, 27, 67, 3500.00, 'Cash', '2026-04-01 10:09:34', 2, NULL, '2026-04-01 05:09:34', '2026-04-01 05:09:34', NULL),
(26, 30, 70, 1900.00, 'Cash', '2026-04-01 12:31:26', 2, NULL, '2026-04-01 07:31:26', '2026-04-01 07:31:26', NULL),
(27, 36, 76, 1300.00, 'Cash', '2026-04-01 13:11:22', 2, 'Advance payment during registration', '2026-04-01 08:11:22', '2026-04-01 08:11:22', NULL),
(28, 37, 77, 1300.00, 'Cash', '2026-04-01 13:13:51', 2, 'Advance payment during registration', '2026-04-01 08:13:51', '2026-04-01 08:13:51', NULL),
(29, 37, 77, 400.00, 'Cash', '2026-04-01 13:14:03', 2, NULL, '2026-04-01 08:14:03', '2026-04-01 08:14:03', NULL),
(30, 38, 81, 2500.00, 'Cash', '2026-04-02 16:52:35', 2, 'Advance payment during registration', '2026-04-02 11:52:35', '2026-04-02 11:52:35', NULL),
(31, 39, 82, 2500.00, 'Cash', '2026-04-02 16:53:19', 2, 'Advance payment during registration', '2026-04-02 11:53:19', '2026-04-02 11:53:19', NULL),
(32, 40, 83, 2500.00, 'Cash', '2026-04-02 16:53:38', 2, 'Advance payment during registration', '2026-04-02 11:53:38', '2026-04-02 11:53:38', NULL),
(33, 42, 110, 3350.00, 'Cash', '2026-04-05 18:08:13', 2, NULL, '2026-04-05 13:08:13', '2026-04-05 13:08:13', NULL),
(34, 44, 112, 500.00, 'Cash', '2026-04-05 18:18:31', 2, NULL, '2026-04-05 13:18:31', '2026-04-05 13:18:31', NULL),
(35, 46, 117, 1600.00, 'Cash', '2026-04-06 09:46:27', 2, NULL, '2026-04-06 04:46:27', '2026-04-06 04:46:27', NULL);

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
(6, 'Alcohol Swabs', 'INV-111', 'Consumable', 431.00, 'Pieces', 1.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-18 10:59:47', '2026-03-09 13:22:17', '2026-03-18 10:59:47'),
(7, 'Glucose Reagent Kit', 'INV-102', 'Reagent', 8.00, 'Kits', 10.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(8, 'Disposable Syringes (5ml)', 'INV-103', 'Consumable', 105.00, 'Pieces', 200.00, NULL, 'Low', 1, 'MedSupply Pakistan', NULL, '2026-03-26 08:36:37', '2026-03-09 13:22:17', '2026-03-26 08:36:37'),
(9, 'Urine Test Strips', 'INV-105', 'Reagent', 13.00, 'Boxes', 20.00, NULL, 'Low', 1, 'DiagnostiChem', NULL, '2026-03-18 10:59:47', '2026-03-09 13:22:17', '2026-03-18 10:59:47'),
(10, 'CBC Reagent Pack', 'INV-108', 'Reagent', 8.00, 'Packs', 15.00, NULL, 'Low', 1, 'BioLab Reagents', NULL, '2026-03-18 10:59:47', '2026-03-09 13:22:17', '2026-03-18 10:59:47'),
(11, 'Centrifuge Tubes (15ml)', 'INV-112', 'Consumable', 30.00, 'Pieces', 50.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 13:22:17', '2026-03-09 13:22:17', '2026-03-09 13:22:17'),
(12, 'Liver Function Test Kit', 'INV-109', 'Reagent', 2.00, 'Kits', 10.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 13:22:18', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(13, 'HbA1c Reagent', 'INV-113', 'Reagent', 513.00, 'Kits', 8.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-25 11:24:41', '2026-03-09 13:22:18', '2026-03-25 11:24:41'),
(14, 'Thyroid Test Kit (TSH)', 'INV-114', 'Reagent', 0.00, 'Kits', 5.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 13:22:18', '2026-03-09 13:22:18', '2026-03-09 13:22:18'),
(15, 'Blood Culture Bottles', 'INV-115', 'Consumable', 53.00, 'Bottles', 20.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-18 10:49:50', '2026-03-09 13:22:18', '2026-03-18 10:49:50');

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
(168, 104, 247, 'Blood Group', 'A Negative', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(169, 104, 247, 'Rh Factor', '21', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(170, 104, 320, 'PATIENT\'s NAME:', '22', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(171, 104, 320, 'Blood Group', 'B Positive', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(172, 104, 320, 'Rh Factor', '121', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(173, 104, 320, 'DONOR\'s NAME:', '21', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(174, 104, 320, 'Blood Group (2)', '21', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(175, 104, 320, 'Rh Factor (2)', '12', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(176, 104, 320, 'Blood Bag No', '22', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(177, 104, 320, 'CROSS MATCHING', '22', NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:15:53', '2026-04-05 09:15:53'),
(178, 105, 175, 'Anti HIV (Screening)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:18:08', '2026-04-05 09:18:08'),
(179, 106, 175, 'Anti HIV (Screening)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(180, 106, 709, 'Typhidot IgG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(181, 106, 709, 'Typhidot IgM', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(182, 106, 709, 'IgM Positive only:', NULL, NULL, 'Acute Typhoid Fever.', NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(183, 106, 709, 'IgG & IgM Positive', NULL, NULL, 'Acute Typhoid Fever.', NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(184, 106, 709, 'IgG & IgM Negative', NULL, NULL, 'Probably Not Typhoid.', NULL, NULL, NULL, '2026-04-05 09:18:38', '2026-04-05 09:18:38'),
(185, 107, 758, 'Random', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:08', '2026-04-05 09:21:08'),
(186, 108, 253, 'S I D E', NULL, 'LEFT', NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(187, 108, 253, 'Quantity', NULL, '00 ml', NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(188, 108, 253, 'Colour', NULL, 'White', NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(189, 108, 253, 'Sp. Gravity', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(190, 108, 253, 'Sugar', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(191, 108, 253, 'Protein', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(192, 108, 253, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(193, 108, 253, 'Pus Cells', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(194, 108, 253, 'Epithelial Cells', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(195, 108, 253, 'RBC Cells', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(196, 108, 253, 'Fat Globules', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(197, 108, 253, 'Lactobaccili', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:21:49', '2026-04-05 09:21:49'),
(198, 109, 253, 'S I D E', NULL, 'LEFT', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(199, 109, 253, 'Quantity', NULL, '00 ml', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(200, 109, 253, 'Colour', NULL, 'White', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(201, 109, 253, 'Sp. Gravity', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(202, 109, 253, 'Sugar', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(203, 109, 253, 'Protein', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(204, 109, 253, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(205, 109, 253, 'Pus Cells', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(206, 109, 253, 'Epithelial Cells', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(207, 109, 253, 'RBC Cells', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(208, 109, 253, 'Fat Globules', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(209, 109, 253, 'Lactobaccili', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(210, 109, 498, 'No of Stones', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(211, 109, 498, 'Size', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(212, 109, 498, 'Colour', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(213, 109, 498, 'Shape', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(214, 109, 498, 'Surface', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(215, 109, 498, 'Calcium', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(216, 109, 498, 'Oxalate', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(217, 109, 498, 'Phosphate', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(218, 109, 498, 'Magnesium', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(219, 109, 498, 'Ammonium', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(220, 109, 498, 'Uric Acid', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(221, 109, 498, 'Cystine', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 09:22:31', '2026-04-05 09:22:31'),
(250, 110, 155, 'Anti Epstein Barr Virus IgM (EBV)', '60', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(251, 110, 239, 'Band Cells', '11', '%', NULL, NULL, NULL, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(252, 110, 239, 'Basophils', '12', '%', '0.00 - 1.00', 0.00, 1.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(253, 110, 239, 'Blasts', '25', '%', NULL, NULL, NULL, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(254, 110, 239, 'Eosinophils', '35', '%', '1.00 - 6.00', 1.00, 6.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(255, 110, 239, 'ESR', '101', 'mm/1st Hr', '0.00 - 10.00', 0.00, 10.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(256, 110, 239, 'Haemoglobin', '25', 'g/dl', '13.00 - 18.00', 13.00, 18.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(257, 110, 239, 'HCT (PVC)', '22', '%', '38.00 - 52.00', 38.00, 52.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(258, 110, 239, 'Lymphocytes', '251', '%', '20.00 - 45.00', 20.00, 45.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(259, 110, 239, 'MCH', '22', '%', '27.00 - 32.00', 27.00, 32.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(260, 110, 239, 'MCHC', '214', '%', '30.00 - 35.00', 30.00, 35.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(261, 110, 239, 'MCV', '25', 'fL', '80.00 - 96.00', 80.00, 96.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(262, 110, 239, 'Metamyelocyte', '25', '%', NULL, NULL, NULL, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(263, 110, 239, 'Monocytes', '25', '%', '2.00 - 10.00', 2.00, 10.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(264, 110, 239, 'Promyelocytes', '25', '%', NULL, NULL, NULL, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(265, 110, 247, 'Blood Group', 'B Positive', NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(266, 110, 417, 'G6PD (Glucose 6 Phosphate Dehdrogenase)', '51', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(267, 110, 511, 'LDL Cholesterol', '125', 'mg/dl', '0.00 - 150.00', 0.00, 150.00, NULL, '2026-04-05 13:10:33', '2026-04-05 13:10:33'),
(268, 111, 239, 'Haemoglobin', NULL, 'g/dl', '13 - 18', 13.00, 18.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(269, 111, 239, 'WBC (TLC)', NULL, 'x10  /uL', '4 - 11', 4.00, 11.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(270, 111, 239, 'Total RBC', NULL, 'x10  /uL', '4.5 - 6.5', 4.50, 6.50, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(271, 111, 239, 'MCV', NULL, 'fL', '80 - 96', 80.00, 96.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(272, 111, 239, 'RDW %', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(273, 111, 239, 'HCT (PVC)', NULL, '%', '38 - 52', 38.00, 52.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(274, 111, 239, 'Platelets', NULL, 'x10  /uL', '150 - 450', 150.00, 450.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(275, 111, 239, 'MPV', NULL, 'um    .', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(276, 111, 239, 'MCH', NULL, '%', '27 - 32', 27.00, 32.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(277, 111, 239, 'MCHC', NULL, '%', '30 - 35', 30.00, 35.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(278, 111, 239, 'Neutrophils', NULL, '%', '40 - 75', 40.00, 75.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(279, 111, 239, 'Lymphocytes', NULL, '%', '20 - 45', 20.00, 45.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(280, 111, 239, 'Monocytes', NULL, '%', '2 - 10', 2.00, 10.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(281, 111, 239, 'Eosinophils', NULL, '%', '1 - 6', 1.00, 6.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(282, 111, 239, 'Basophils', NULL, '%', '0 - 1', 0.00, 1.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(283, 111, 239, 'Band Cells', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(284, 111, 239, 'Myelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(285, 111, 239, 'Promyelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(286, 111, 239, 'Metamyelocyte', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(287, 111, 239, 'Blasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(288, 111, 239, 'Normoblasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(289, 111, 239, 'NRB\'s', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(290, 111, 239, 'ESR', NULL, 'mm/1st Hr', '0 - 10', 0.00, 10.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(291, 111, 676, 'Fasting', NULL, 'mg/dl', '60 - 120', 60.00, 120.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(292, 111, 677, 'Glucose Random', NULL, 'mg/dl', '0 - 160', 0.00, 160.00, NULL, '2026-04-05 13:17:25', '2026-04-05 13:17:25'),
(293, 112, 239, 'Haemoglobin', NULL, 'g/dl', '13 - 18', 13.00, 18.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(294, 112, 239, 'WBC (TLC)', NULL, 'x10  /uL', '4 - 11', 4.00, 11.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(295, 112, 239, 'Total RBC', NULL, 'x10  /uL', '4.5 - 6.5', 4.50, 6.50, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(296, 112, 239, 'MCV', NULL, 'fL', '80 - 96', 80.00, 96.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(297, 112, 239, 'RDW %', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(298, 112, 239, 'HCT (PVC)', NULL, '%', '38 - 52', 38.00, 52.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(299, 112, 239, 'Platelets', NULL, 'x10  /uL', '150 - 450', 150.00, 450.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(300, 112, 239, 'MPV', NULL, 'um    .', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(301, 112, 239, 'MCH', NULL, '%', '27 - 32', 27.00, 32.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(302, 112, 239, 'MCHC', NULL, '%', '30 - 35', 30.00, 35.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(303, 112, 239, 'Neutrophils', NULL, '%', '40 - 75', 40.00, 75.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(304, 112, 239, 'Lymphocytes', NULL, '%', '20 - 45', 20.00, 45.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(305, 112, 239, 'Monocytes', NULL, '%', '2 - 10', 2.00, 10.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(306, 112, 239, 'Eosinophils', NULL, '%', '1 - 6', 1.00, 6.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(307, 112, 239, 'Basophils', NULL, '%', '0 - 1', 0.00, 1.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(308, 112, 239, 'Band Cells', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(309, 112, 239, 'Myelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(310, 112, 239, 'Promyelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(311, 112, 239, 'Metamyelocyte', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(312, 112, 239, 'Blasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(313, 112, 239, 'Normoblasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(314, 112, 239, 'NRB\'s', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(315, 112, 239, 'ESR', NULL, 'mm/1st Hr', '0 - 10', 0.00, 10.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(316, 112, 676, 'Fasting', NULL, 'mg/dl', '60 - 120', 60.00, 120.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(317, 112, 677, 'Glucose Random', NULL, 'mg/dl', '0 - 160', 0.00, 160.00, NULL, '2026-04-05 13:17:38', '2026-04-05 13:17:38'),
(318, 113, 167, 'Anti HCV', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(319, 113, 239, 'Haemoglobin', NULL, 'g/dl', '13 - 18', 13.00, 18.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(320, 113, 239, 'WBC (TLC)', NULL, 'x10  /uL', '4 - 11', 4.00, 11.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(321, 113, 239, 'Total RBC', NULL, 'x10  /uL', '4.5 - 6.5', 4.50, 6.50, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(322, 113, 239, 'MCV', NULL, 'fL', '80 - 96', 80.00, 96.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(323, 113, 239, 'RDW %', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(324, 113, 239, 'HCT (PVC)', NULL, '%', '38 - 52', 38.00, 52.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(325, 113, 239, 'Platelets', NULL, 'x10  /uL', '150 - 450', 150.00, 450.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(326, 113, 239, 'MPV', NULL, 'um    .', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(327, 113, 239, 'MCH', NULL, '%', '27 - 32', 27.00, 32.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(328, 113, 239, 'MCHC', NULL, '%', '30 - 35', 30.00, 35.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(329, 113, 239, 'Neutrophils', NULL, '%', '40 - 75', 40.00, 75.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(330, 113, 239, 'Lymphocytes', NULL, '%', '20 - 45', 20.00, 45.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(331, 113, 239, 'Monocytes', NULL, '%', '2 - 10', 2.00, 10.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(332, 113, 239, 'Eosinophils', NULL, '%', '1 - 6', 1.00, 6.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(333, 113, 239, 'Basophils', NULL, '%', '0 - 1', 0.00, 1.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(334, 113, 239, 'Band Cells', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(335, 113, 239, 'Myelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(336, 113, 239, 'Promyelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(337, 113, 239, 'Metamyelocyte', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(338, 113, 239, 'Blasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(339, 113, 239, 'Normoblasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(340, 113, 239, 'NRB\'s', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(341, 113, 239, 'ESR', NULL, 'mm/1st Hr', '0 - 10', 0.00, 10.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(342, 113, 247, 'Blood Group', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(343, 113, 247, 'Rh Factor', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(344, 113, 250, 'Urea', NULL, 'mg/dl', '10 - 50', 10.00, 50.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(345, 113, 250, 'Creatinine', NULL, 'mg/dl', '0.5 - 1.2', 0.50, 1.20, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(346, 113, 250, 'GFR', NULL, 'mg/dl', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(347, 113, 443, 'HbA1C', NULL, '%', '4 - 6', 4.00, 6.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(348, 113, 447, 'HBsAg', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(349, 113, 523, 'Bilirubin Total', NULL, 'mg/dl', '0.2 - 1.1', 0.20, 1.10, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(350, 113, 523, 'Bilirubin Direct', NULL, 'mg/dl', '0.1 - 0.7', 0.10, 0.70, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(351, 113, 523, 'Bilirubin Indirect', NULL, 'mg/dl', '0.1 - 0.4', 0.10, 0.40, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(352, 113, 523, 'SGPT (ALT)', NULL, 'U/L', '5 - 42', 5.00, 42.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(353, 113, 523, 'SGOT (AST)', NULL, 'U/L', '5 - 40', 5.00, 40.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(354, 113, 523, 'Alkaline Phasphatase', NULL, 'U/L', '65 - 306', 65.00, 306.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(355, 113, 523, 'Gamma G.T.', NULL, 'U/L', '7 - 32', 7.00, 32.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(356, 113, 523, 'Total Proteins', NULL, 'g/dl', '6.4 - 8.3', 6.40, 8.30, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(357, 113, 523, 'Albumin', NULL, 'g/dl', '3.4 - 5.4', 3.40, 5.40, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(358, 113, 523, 'Globulin', NULL, 'g/dl', '2.5 - 3.5', 2.50, 3.50, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(359, 113, 523, 'A/G Ratio', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(360, 113, 635, 'Sodium (Na+)', NULL, 'mmol/L', '135 - 155', 135.00, 155.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(361, 113, 635, 'Potassium (K+}', NULL, 'mmol/L', '3.4 - 5.5', 3.40, 5.50, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(362, 113, 635, 'Chloride (Cl-)', NULL, 'mg/dl', '92 - 108', 92.00, 108.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(363, 113, 635, 'Bicorbonate (HCO3)', NULL, 'mmol/L', '24 - 30', 24.00, 30.00, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(364, 113, 731, 'Color', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(365, 113, 731, 'Turbidity', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(366, 113, 731, 'Deposit', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(367, 113, 731, 'Sp. Gravity', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(368, 113, 731, 'pH', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(369, 113, 731, 'Glucose', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(370, 113, 731, 'Protein', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(371, 113, 731, 'Ketone', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(372, 113, 731, 'Urobilinogen', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(373, 113, 731, 'Bilirubin', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(374, 113, 731, 'Blood', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(375, 113, 731, 'Leucocytes', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(376, 113, 731, 'Pus Cells', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(377, 113, 731, 'Epithelial Cell', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(378, 113, 731, 'RBC', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(379, 113, 731, 'Crystals', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(380, 113, 731, 'Casts', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(381, 113, 731, 'Amorphous', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(382, 113, 731, 'Yeast Cells', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(383, 113, 731, 'Spermatozoa', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(384, 113, 731, 'Bacteria', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(385, 113, 731, 'Mucous', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(386, 113, 731, 'Msc.', NULL, '/HPF', NULL, NULL, NULL, NULL, '2026-04-05 13:28:16', '2026-04-05 13:28:16'),
(387, 114, 239, 'Haemoglobin', NULL, 'g/dl', '13 - 18', 13.00, 18.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(388, 114, 239, 'WBC (TLC)', NULL, 'x10  /uL', '4 - 11', 4.00, 11.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(389, 114, 239, 'Total RBC', NULL, 'x10  /uL', '4.5 - 6.5', 4.50, 6.50, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(390, 114, 239, 'MCV', NULL, 'fL', '80 - 96', 80.00, 96.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(391, 114, 239, 'RDW %', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(392, 114, 239, 'HCT (PVC)', NULL, '%', '38 - 52', 38.00, 52.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(393, 114, 239, 'Platelets', NULL, 'x10  /uL', '150 - 450', 150.00, 450.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(394, 114, 239, 'MPV', NULL, 'um    .', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(395, 114, 239, 'MCH', NULL, '%', '27 - 32', 27.00, 32.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(396, 114, 239, 'MCHC', NULL, '%', '30 - 35', 30.00, 35.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(397, 114, 239, 'Neutrophils', NULL, '%', '40 - 75', 40.00, 75.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(398, 114, 239, 'Lymphocytes', NULL, '%', '20 - 45', 20.00, 45.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(399, 114, 239, 'Monocytes', NULL, '%', '2 - 10', 2.00, 10.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(400, 114, 239, 'Eosinophils', NULL, '%', '1 - 6', 1.00, 6.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(401, 114, 239, 'Basophils', NULL, '%', '0 - 1', 0.00, 1.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(402, 114, 239, 'Band Cells', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(403, 114, 239, 'Myelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(404, 114, 239, 'Promyelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(405, 114, 239, 'Metamyelocyte', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(406, 114, 239, 'Blasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(407, 114, 239, 'Normoblasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(408, 114, 239, 'NRB\'s', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(409, 114, 239, 'ESR', NULL, 'mm/1st Hr', '0 - 10', 0.00, 10.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(410, 114, 677, 'Glucose Random', NULL, 'mg/dl', '0 - 160', 0.00, 160.00, NULL, '2026-04-05 13:31:27', '2026-04-05 13:31:27'),
(411, 115, 239, 'Haemoglobin', NULL, 'g/dl', '13 - 18', 13.00, 18.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(412, 115, 239, 'WBC (TLC)', NULL, 'x10  /uL', '4 - 11', 4.00, 11.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(413, 115, 239, 'Total RBC', NULL, 'x10  /uL', '4.5 - 6.5', 4.50, 6.50, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(414, 115, 239, 'MCV', NULL, 'fL', '80 - 96', 80.00, 96.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(415, 115, 239, 'RDW %', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(416, 115, 239, 'HCT (PVC)', NULL, '%', '38 - 52', 38.00, 52.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(417, 115, 239, 'Platelets', NULL, 'x10  /uL', '150 - 450', 150.00, 450.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(418, 115, 239, 'MPV', NULL, 'um    .', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(419, 115, 239, 'MCH', NULL, '%', '27 - 32', 27.00, 32.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(420, 115, 239, 'MCHC', NULL, '%', '30 - 35', 30.00, 35.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(421, 115, 239, 'Neutrophils', NULL, '%', '40 - 75', 40.00, 75.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(422, 115, 239, 'Lymphocytes', NULL, '%', '20 - 45', 20.00, 45.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(423, 115, 239, 'Monocytes', NULL, '%', '2 - 10', 2.00, 10.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(424, 115, 239, 'Eosinophils', NULL, '%', '1 - 6', 1.00, 6.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(425, 115, 239, 'Basophils', NULL, '%', '0 - 1', 0.00, 1.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(426, 115, 239, 'Band Cells', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(427, 115, 239, 'Myelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(428, 115, 239, 'Promyelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(429, 115, 239, 'Metamyelocyte', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(430, 115, 239, 'Blasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(431, 115, 239, 'Normoblasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(432, 115, 239, 'NRB\'s', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(433, 115, 239, 'ESR', NULL, 'mm/1st Hr', '0 - 10', 0.00, 10.00, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(434, 115, 398, 'FFA (Free Fatty Acid)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-06 04:43:05', '2026-04-06 04:43:05'),
(435, 116, 239, 'Haemoglobin', NULL, 'g/dl', '13 - 18', 13.00, 18.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(436, 116, 239, 'WBC (TLC)', NULL, 'x10  /uL', '4 - 11', 4.00, 11.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(437, 116, 239, 'Total RBC', NULL, 'x10  /uL', '4.5 - 6.5', 4.50, 6.50, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(438, 116, 239, 'MCV', NULL, 'fL', '80 - 96', 80.00, 96.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(439, 116, 239, 'RDW %', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(440, 116, 239, 'HCT (PVC)', NULL, '%', '38 - 52', 38.00, 52.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(441, 116, 239, 'Platelets', NULL, 'x10  /uL', '150 - 450', 150.00, 450.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(442, 116, 239, 'MPV', NULL, 'um    .', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(443, 116, 239, 'MCH', NULL, '%', '27 - 32', 27.00, 32.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(444, 116, 239, 'MCHC', NULL, '%', '30 - 35', 30.00, 35.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(445, 116, 239, 'Neutrophils', NULL, '%', '40 - 75', 40.00, 75.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(446, 116, 239, 'Lymphocytes', NULL, '%', '20 - 45', 20.00, 45.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(447, 116, 239, 'Monocytes', NULL, '%', '2 - 10', 2.00, 10.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(448, 116, 239, 'Eosinophils', NULL, '%', '1 - 6', 1.00, 6.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(449, 116, 239, 'Basophils', NULL, '%', '0 - 1', 0.00, 1.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(450, 116, 239, 'Band Cells', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(451, 116, 239, 'Myelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(452, 116, 239, 'Promyelocytes', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(453, 116, 239, 'Metamyelocyte', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(454, 116, 239, 'Blasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(455, 116, 239, 'Normoblasts', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(456, 116, 239, 'NRB\'s', NULL, '%', NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(457, 116, 239, 'ESR', NULL, 'mm/1st Hr', '0 - 10', 0.00, 10.00, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(458, 116, 398, 'FFA (Free Fatty Acid)', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-06 04:43:10', '2026-04-06 04:43:10'),
(486, 118, 214, 'Ascitic Fluid for Protein', '25', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-04-06 05:02:46', '2026-04-06 05:02:46'),
(487, 118, 369, 'Ear Swab For Gram Staining', '32', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-04-06 05:02:46', '2026-04-06 05:02:46'),
(488, 118, 541, 'Milk For Gram Stain', '12', NULL, '10.00 - 50.00', 10.00, 50.00, NULL, '2026-04-06 05:02:46', '2026-04-06 05:02:46');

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
-- Table structure for table `salary_payments`
--

CREATE TABLE `salary_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `month_year` varchar(255) NOT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_payments`
--

INSERT INTO `salary_payments` (`id`, `staff_id`, `amount`, `payment_date`, `month_year`, `recorded_by`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 10000.00, '2026-03-18', '2026-03', 1, NULL, '2026-03-18 10:21:12', '2026-03-18 10:21:12'),
(2, 1, 12000.00, '2026-03-18', '2026-03', 1, NULL, '2026-03-18 10:43:31', '2026-03-18 10:43:31'),
(3, 1, 1000.00, '2026-03-26', '2026-03', 1, NULL, '2026-03-26 08:35:19', '2026-03-26 08:35:19');

-- --------------------------------------------------------

--
-- Table structure for table `salesman_payments`
--

CREATE TABLE `salesman_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salesman_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Cash',
  `reference_number` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salesman_payments`
--

INSERT INTO `salesman_payments` (`id`, `salesman_id`, `amount`, `payment_date`, `payment_method`, `reference_number`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 20000.00, '2026-03-05', 'Cash', NULL, NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(2, 2, 35000.00, '2026-03-10', 'Bank Transfer', NULL, NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(3, 3, 30000.00, '2026-02-25', 'Cheque', 'CHQ-4420', NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(4, 3, 15000.00, '2026-03-12', 'Cash', NULL, NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(5, 4, 10000.00, '2026-03-15', 'Cash', NULL, NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(6, 5, 30000.00, '2026-02-28', 'Bank Transfer', NULL, NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(7, 5, 30000.00, '2026-03-14', 'Cash', NULL, NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(8, 1, 10000.00, '2026-03-18', 'Cash', NULL, NULL, 1, '2026-03-18 10:37:42', '2026-03-18 10:37:42'),
(9, 1, 2000.00, '2026-03-18', 'Cash', NULL, NULL, 1, '2026-03-18 10:46:00', '2026-03-18 10:46:00'),
(10, 5, 1500.00, '2026-03-18', 'Cash', NULL, NULL, 1, '2026-03-18 11:00:10', '2026-03-18 11:00:10'),
(11, 1, 2500.00, '2026-03-25', 'Cash', NULL, NULL, 1, '2026-03-25 11:24:57', '2026-03-25 11:24:57'),
(12, 1, 2000.00, '2026-03-25', 'Cash', NULL, NULL, 1, '2026-03-25 12:39:09', '2026-03-25 12:39:09'),
(13, 2, 1000.00, '2026-03-26', 'Cash', NULL, NULL, 1, '2026-03-26 08:37:03', '2026-03-26 08:37:03');

-- --------------------------------------------------------

--
-- Table structure for table `salesman_purchases`
--

CREATE TABLE `salesman_purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salesman_id` bigint(20) UNSIGNED NOT NULL,
  `reagent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `item_description` varchar(255) NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `purchase_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salesman_purchases`
--

INSERT INTO `salesman_purchases` (`id`, `salesman_id`, `reagent_id`, `item_description`, `quantity`, `unit_price`, `total_price`, `purchase_date`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'CBC Reagent Kit', 10.00, 2500.00, 25000.00, '2026-02-15', NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(2, 1, 2, 'Urine Test Strips (Box)', 5.00, 1000.00, 5000.00, '2026-03-01', NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(3, 2, 1, 'Blood Collection Tubes (Pack)', 20.00, 1750.00, 35000.00, '2026-02-20', NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(4, 3, 1, 'Liver Function Test Reagent', 15.00, 3000.00, 45000.00, '2026-01-20', NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(5, 3, 2, 'HbA1c Test Cartridge', 8.00, 3750.00, 30000.00, '2026-02-28', NULL, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(6, 4, 1, 'Lancets (500 pcs Box)', 3.00, 4000.00, 12000.00, '2026-03-01', NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(7, 4, 2, 'Micropipette Tips', 5.00, 2600.00, 13000.00, '2026-03-10', NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(8, 5, 1, 'Chemical Reagent Set', 6.00, 5000.00, 30000.00, '2026-02-10', NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(9, 5, 2, 'Gloves (Latex, Box)', 10.00, 3000.00, 30000.00, '2026-03-05', NULL, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(10, 1, 6, 'Alcohol Swabs', 25.00, 100000.00, 2500000.00, '2026-03-18', NULL, 1, '2026-03-18 10:37:17', '2026-03-18 10:37:17'),
(11, 1, NULL, 'cbc urine contaimner creat', 3.00, 3500.00, 10500.00, '2026-03-18', NULL, 1, '2026-03-18 10:45:37', '2026-03-18 10:45:37'),
(12, 2, 6, 'Alcohol Swabs', 5.00, 10.00, 50.00, '2026-03-18', NULL, 1, '2026-03-18 10:48:46', '2026-03-18 10:48:46'),
(13, 2, 15, 'CBC', 50.00, 1000.00, 50000.00, '2026-03-18', NULL, 1, '2026-03-18 10:49:50', '2026-03-18 10:49:50'),
(14, 5, 6, 'jbvm', 1.00, 300.00, 300.00, '2026-03-18', NULL, 1, '2026-03-18 10:59:47', '2026-03-18 10:59:47'),
(15, 5, 10, 'gjv', 1.00, 1000.00, 1000.00, '2026-03-18', NULL, 1, '2026-03-18 10:59:47', '2026-03-18 10:59:47'),
(16, 5, 9, 'fjh', 1.00, 1200.00, 1200.00, '2026-03-18', NULL, 1, '2026-03-18 10:59:47', '2026-03-18 10:59:47'),
(17, 1, 13, 'hjkgg', 512.00, 12.00, 6144.00, '2026-03-25', NULL, 1, '2026-03-25 11:24:41', '2026-03-25 11:24:41'),
(18, 1, 8, 'jhashd', 10.00, 30.00, 300.00, '2026-03-25', NULL, 1, '2026-03-25 11:24:41', '2026-03-25 11:24:41'),
(19, 2, 8, 'Strip', 10.00, 100.00, 1000.00, '2026-03-26', NULL, 1, '2026-03-26 08:36:37', '2026-03-26 08:36:37');

-- --------------------------------------------------------

--
-- Table structure for table `salesmen`
--

CREATE TABLE `salesmen` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `total_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salesmen`
--

INSERT INTO `salesmen` (`id`, `name`, `phone`, `company_name`, `total_due`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ahmed Supplies', '0300-1234567', 'Ahmed Medical Traders', 2510444.00, 1, '2026-03-18 10:33:45', '2026-03-25 12:39:09'),
(2, 'Bilal Traders', '0311-9876543', 'Bilal Lab Equipment Co.', 50050.00, 1, '2026-03-18 10:33:45', '2026-04-05 07:31:02'),
(3, 'Farhan Reagents', '0321-5551234', 'Farhan Chemical Solutions', 30000.00, 1, '2026-03-18 10:33:45', '2026-03-18 10:33:45'),
(4, 'Kamran Medical', '0333-7778888', 'Kamran Health Supplies', 15000.00, 1, '2026-03-18 10:33:46', '2026-03-18 10:33:46'),
(5, 'Zubair Lab Store', '0345-6669999', 'Zubair Scientific Pvt Ltd', 1000.00, 1, '2026-03-18 10:33:46', '2026-03-18 11:00:10');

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
('3Of0nPnyiK7DCVV37CuJ1ABtdQyw8wtvdXQJOtPH', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiemZQNTc4cndzb2pqUGVNbjNRdFZVeG5oUDFha2lmNXlIU2tiUmpXayI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ1OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbGFiLXJlcG9ydHMvMTE0L3Jlc3VsdHMiO3M6NToicm91dGUiO3M6MjU6ImxhYi1yZXBvcnRzLnJlc3VsdHMuZW50ZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1775413888),
('kioeTbmtSfimlo9Re42AEFWVcYOuqUdnvCy10GFJ', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidmZoQmgwbzlRN25lMm52ald1enA2MzVsS1F2VG4zQXF6SjA5NjdEdCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvcGF0aWVudHMvY3JlYXRlIjtzOjU6InJvdXRlIjtzOjE1OiJwYXRpZW50cy5jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1775470315);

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

--
-- Dumping data for table `sms_notifications`
--

INSERT INTO `sms_notifications` (`id`, `patient_id`, `phone_number`, `message`, `status`, `provider_response`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 80, '03007781682', 'Dear Zubair, your test results:\n- Complete Blood Count (MCV (Mean Corpuscular Volume)): 11 fL\n- Complete Blood Count (Platelets): 22 ×10³/µL\nRegards, Allied Clinical Lab', 'sent', 'Logged locally (SMS sending disabled)', '2026-04-02 08:54:08', '2026-04-02 08:54:06', '2026-04-02 08:54:08'),
(2, 84, '03007787168', 'Dear Arfat Muzammil, your test results:\n- Lipid Profile (LDL Cholesterol): 11 mg/dL\n- Lipid Profile (Total Cholesterol): 21 mg/dL\nRegards, Allied Clinical Lab', 'sent', 'Logged locally (SMS sending disabled)', '2026-04-02 11:55:05', '2026-04-02 11:55:04', '2026-04-02 11:55:05');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `salary` decimal(10,2) NOT NULL DEFAULT 10000.00,
  `joining_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `role`, `salary`, `joining_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Hassnain Mailk', 'Head', 25000.00, '2026-03-18', 1, '2026-03-18 10:20:31', '2026-03-18 10:20:48');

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

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `reagent_id`, `batch_id`, `user_id`, `movement_type`, `quantity`, `reference_note`, `created_at`, `updated_at`) VALUES
(1, 6, NULL, 1, 'Stock In', 25.00, 'Purchase from salesman: Ahmed Supplies - Alcohol Swabs', '2026-03-18 10:37:17', '2026-03-18 10:37:17'),
(2, 6, NULL, 1, 'Stock In', 5.00, 'Purchase from salesman: Bilal Traders - Alcohol Swabs', '2026-03-18 10:48:46', '2026-03-18 10:48:46'),
(3, 15, NULL, 1, 'Stock In', 50.00, 'Purchase from salesman: Bilal Traders - CBC', '2026-03-18 10:49:50', '2026-03-18 10:49:50'),
(4, 6, NULL, 1, 'Stock In', 1.00, 'Purchase from salesman: Zubair Lab Store - jbvm', '2026-03-18 10:59:47', '2026-03-18 10:59:47'),
(5, 10, NULL, 1, 'Stock In', 1.00, 'Purchase from salesman: Zubair Lab Store - gjv', '2026-03-18 10:59:47', '2026-03-18 10:59:47'),
(6, 9, NULL, 1, 'Stock In', 1.00, 'Purchase from salesman: Zubair Lab Store - fjh', '2026-03-18 10:59:47', '2026-03-18 10:59:47'),
(7, 13, NULL, 1, 'Stock In', 512.00, 'Purchase from salesman: Ahmed Supplies - hjkgg', '2026-03-25 11:24:41', '2026-03-25 11:24:41'),
(8, 8, NULL, 1, 'Stock In', 10.00, 'Purchase from salesman: Ahmed Supplies - jhashd', '2026-03-25 11:24:41', '2026-03-25 11:24:41'),
(9, 8, NULL, 1, 'Stock In', 10.00, 'Purchase from salesman: Bilal Traders - Strip', '2026-03-26 08:36:37', '2026-03-26 08:36:37');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_code` varchar(20) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `short_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `test_frequency` varchar(50) DEFAULT NULL,
  `report_turnaround` varchar(50) DEFAULT NULL,
  `sample_required` varchar(255) DEFAULT NULL,
  `after_days` smallint(6) DEFAULT 0,
  `report_heading` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `test_code`, `category_id`, `name`, `short_name`, `price`, `unit`, `is_active`, `test_frequency`, `report_turnaround`, `sample_required`, `after_days`, `report_heading`, `created_at`, `updated_at`, `deleted_at`) VALUES
(101, '3', 27, 'Dengue (NS1)  Screening', NULL, 1500.00, NULL, 1, NULL, 'After 7 Days', 'Serum/Blood', 3, 'SPECIAL TEST REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(102, '4', 28, '17-Ketosteroids (24 Hrs Urine)', NULL, 2060.00, NULL, 1, NULL, 'After 7 Days', '24 Hrs Urine', 7, '17-Ketosteroids (24 Hrs Urine)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(103, '5', 28, '17-OH CBCB (17-OHP)', NULL, 1350.00, NULL, 1, NULL, 'After 10 Days', '3-5 cc Clotted Blood/Serum', 10, '17-OH Progesterone', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(104, '11', 28, 'Vitamin D3', NULL, 2500.00, NULL, 1, NULL, 'After 2 Weeks', '3-5 cc Clotted Blood/Serum', 14, 'SPECIAL TEST REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(105, '12', 28, '5 - HIAA (Hydroxy Indole Acetic Acid)', NULL, 1100.00, NULL, 1, NULL, 'After 5 Days', '24 Hrs Urine', 5, '5 - H.I.A.A. Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(106, '13', 27, 'A/G Ratio', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(107, '612', 28, 'Abnormal Hb Quantitation', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(108, '24', 28, 'Absolute Eosinophil Count', NULL, 90.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'Absolute Eosinophil Count Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(109, '28', 28, 'Absolute Values/Cell Counts', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'Absolute Values/Cell Counts', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(110, '14', 28, 'ACE (Angiotensin Converting Enzyme)', NULL, 1400.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(111, '614', 28, 'Acid Phosphatase', NULL, 860.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(112, '616', 28, 'AMH', NULL, 6500.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(113, '615', 28, 'Acid Phosphatase (Total)', NULL, 860.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'Acid Phosphatase (Total)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(114, '613', 28, 'Acnthamoba Keratitis (Conjuctive)', NULL, 800.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(115, '16', 28, 'ACTH', NULL, 2700.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Blood in EDTA/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(116, '652', 27, 'AFB Smear', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Any Specimen', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(117, '792', 28, 'ALA Urine', NULL, 900.00, NULL, 1, NULL, 'After 1-Week', '24 Hrs Urine/Random Urine', 7, 'ALA Urine', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(118, '30', 27, 'Albumin', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(119, '649', 27, 'Albumine (Urine)', NULL, 250.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine/Random Urine', 1, 'MISC. CHEMISTRY REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(120, '31', 28, 'Alcohol Level', NULL, 790.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'Alcohol Level Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(121, '32', 28, 'Aldolase', NULL, 2200.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(122, '33', 28, 'Aldosterone Level', NULL, 4500.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Aldosterone Level', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(123, '34', 27, 'Alkaline Phosphate', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(124, '35', 28, 'ALPHA 1-Anti Trypsin Level (L-1)', NULL, 1000.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'CARDIAC ENZYMES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(125, '36', 28, 'ALPHA Feto-protein (AFP)', NULL, 2500.00, NULL, 1, NULL, 'Nextday', '3-5 cc Clotted Blood/Serum', 1, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(126, '847', 28, 'Alpha-MDBH', NULL, 800.00, NULL, 1, NULL, 'Nextday', '3-5cc Clotted Blood/Serum', 1, 'CARDIAC ENZYMES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(127, '617', 28, 'Amino Acid', NULL, 950.00, NULL, 1, NULL, 'After 1 Week', '24 Hrs Urine', 7, 'Amino Acid', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(128, '618', 28, 'Amino Acid Chromatography', NULL, 950.00, NULL, 1, NULL, 'After 1 Week', '24 Hrs Urine', 7, 'Amino Acid Chromatography', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(129, '38', 28, 'Aminophylline / Theophylline', NULL, 500.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/seum', 2, 'Aminophylline / Theophylline', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(130, '39', 28, 'Ammonia (NH3)', NULL, 2200.00, NULL, 1, NULL, 'Nextday', '3-5 cc Blood In EDTA', 1, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(131, '40', 27, 'Amylase', NULL, 1200.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BIO-CHEMISTRY REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(132, '41', 27, 'Amylase (Urine)', NULL, 760.00, NULL, 1, NULL, 'Sameday', '24 Hrs Urine/Random Urine', 0, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(133, '19', 27, 'ANA', NULL, 1800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(134, '20', 28, 'ANA By Elisa', NULL, 1800.00, NULL, 1, NULL, 'Friday', '3-5 cc Clotted Blood/Serum', 3, 'A.N.A. By Elisa', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(135, '21', 28, 'ANCA-C', NULL, 3200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'A.N.C.A - C', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(136, '619', 28, 'ANCA-C (IgG)', NULL, 2200.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(137, '620', 28, 'ANCA-C (IgM)', NULL, 2200.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'ANCA-C (IgM)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(138, '22', 28, 'ANCA-P', NULL, 3200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'A.N.C.A.', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(139, '43', 28, 'Androgen Level', NULL, 3400.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Androgen Level', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(140, '44', 28, 'Androstenidione Level', NULL, 2800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Androstenidione Level', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(141, '621', 27, 'Anemia Absolute Values', NULL, 200.00, NULL, 1, NULL, 'Next Day', '2-3 Blood in EDTA', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(142, '623', 28, 'Anti B2-Glycoprotein (IgG/IgM)', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(143, '622', 28, 'Anti B2-Glycoprotein 1 Screen', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(144, '624', 28, 'Anti Cardiac Abs (IFA Method)', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, 'BIO-CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(145, '45', 28, 'Anti Cardiolipin lgG', NULL, 3500.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Cardiolipin lgG', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(146, '46', 28, 'Anti Cardiolipin lgM', NULL, 3500.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Cardiolipin lgM', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(147, '47', 28, 'Anti Centromer Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Centromer Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(148, '48', 28, 'Anti Cytoplasmic Antibodies', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Cytoplasmic Antibodies', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(149, '625', 27, 'Anti ds DNA', NULL, 3000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(150, '49', 28, 'anti', NULL, 650.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'SEROLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(151, '626', 28, 'Anti DS DNA IgG', NULL, 3000.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(152, '627', 28, 'Anti DS DNA IgM', NULL, 3000.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(153, '50', 28, 'Anti Endomysial Abs', NULL, 1700.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Endomysial Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(154, '628', 28, 'Anti Epstein Barr Virus IgG (EBV)', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(155, '629', 28, 'Anti Epstein Barr Virus IgM (EBV)', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(156, '51', 28, 'Anti GBM (Glomerular Basement Membrane)', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti G.B.M.', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(157, '52', 28, 'Anti Gliadin Antibodies lgA', NULL, 2060.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Gliadin lgA', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(158, '53', 28, 'Anti Gliadin Antibodies lgG', NULL, 2060.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Gliadin lgG', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(159, '54', 28, 'Anti Gliadin Antibodies lgM', NULL, 2060.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Gliadin lgM', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(160, '650', 28, 'Anti HB core (Total)', NULL, 1200.00, NULL, 1, NULL, 'After 4-Days', '3-5 cc Clotted Blood/Serum', 4, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(161, '56', 28, 'Anti HB core lgG', NULL, 2000.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(162, '57', 28, 'Anti HB core lgM', NULL, 2000.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(163, '58', 28, 'Anti HBe', NULL, 2200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(164, '59', 28, 'Anti HbSAg  (ELISA)', NULL, 1800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(165, '61', 28, 'Anti HCV (ELISA)', NULL, 1800.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(167, '60', 27, 'Anti HCV  (Screening)', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SCREENING REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(168, '651', 28, 'Anti HDV IgM', NULL, 2500.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(169, '62', 28, 'Anti HEV lgG', NULL, 2500.00, NULL, 1, NULL, 'After 3-Days', '3-5 cc Clotted Blood/Serum', 3, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(170, '63', 28, 'Anti HEV lgM', NULL, 2500.00, NULL, 1, NULL, 'After 3-Days', '3-5 cc Clotted Blood/Serum', 3, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(171, '630', 28, 'Anti HGB', NULL, 2500.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(172, '774', 28, 'Anti HGV IgG', NULL, 2500.00, NULL, 1, NULL, 'After 3 Days', '3-5 cc Clotted Blood/Serum', 3, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(173, '773', 28, 'Anti HGV IgM', NULL, 2500.00, NULL, 1, NULL, 'After 3 Days', '3-5 cc Clotted Blood/Serum', 3, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(174, '66', 28, 'Anti HIV - 1 & 2 (ELISA)', NULL, 3000.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'AIDS TEST', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(175, '65', 27, 'Anti HIV (Screening)', NULL, 600.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SCREENING REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(176, '631', 28, 'Anti HSV IgG (1+2)', NULL, 2500.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(177, '632', 28, 'Anti HSV IgM (1+2)', NULL, 2500.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(178, '67', 28, 'Anti JO-1', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti JO-1', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(179, '68', 28, 'Anti KLM (Kidney Liver Microsomal Abs)', NULL, 1400.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti L.K.M', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(180, '633', 28, 'Anti Lacto Ferrin', NULL, 2500.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(181, '634', 28, 'Anti Leucocyte Plasma Abs', NULL, 1050.00, NULL, 1, NULL, 'After 1 Week', '2-3 cc Blood in EDTA', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(182, '69', 28, 'Anti Microsomal Abs (AMA)', NULL, 1225.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Microsomal Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(183, '70', 28, 'Anti Mitochondrial Antibody', NULL, 2200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Mitochondrial Antibody', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(184, '635', 28, 'Anti Nucleosome (Lupus Abs SLE)', NULL, 1900.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(185, '636', 28, 'Anti Nucleotide Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(186, '72', 28, 'Anti Phospholipid lgG', NULL, 3000.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(187, '73', 28, 'Anti Phospholipid lgM', NULL, 3000.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Phospholipid lgM', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(188, '639', 28, 'Anti Prothrombine (Screen)', NULL, 950.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(189, '637', 28, 'Anti Prothrombine IgA', NULL, 950.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(190, '638', 28, 'Anti Prothrombine IgG', NULL, 950.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(191, '75', 28, 'Anti SCL-70', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti SCL-70', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(192, '76', 28, 'Anti Smooth Muscle Abs (SMA)', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Smooth Muscle Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(193, '77', 28, 'Anti Sperm Antibodies', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Anti Sperm Antibodies', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(194, '640', 28, 'Anti SS-A (RO)', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(195, '641', 28, 'Anti SS-B (LA)', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(196, '78', 28, 'Anti Thrombin-III', NULL, 2150.00, NULL, 1, NULL, 'After 2-Week', 'Citrate Tube (From Lab)', 14, 'Anti Thrombin-III', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(197, '79', 28, 'Anti Thyroglobulin Antibodies', NULL, 0.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Anti Thyroglobulin Antibodies', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(198, '642', 28, 'Anti Tissue Transgludaminase IgA', NULL, 2200.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'SPECIAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(199, '643', 28, 'Anti Tissue Transgludaminase IgG & IgA', NULL, 2200.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'SPECIAL REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(200, '644', 28, 'APO Lipoprotein A', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(201, '645', 28, 'APO Lipoprotein B', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(202, '23', 27, 'APTT (Activated Partial Thromboplastin Time)', NULL, 350.00, NULL, 1, NULL, 'Sameday', 'Citrate Tube (From Lab)', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(203, '81', 28, 'Arterial Blood Gases (ABG\'s)', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Aterial Heparnized Sample', 0, 'Arterial Blood Gases (ABG\'s)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(204, '82', 28, 'Ascitic Fluid For AFB Culture', NULL, 2000.00, NULL, 1, NULL, 'After 6-Weeks', 'Specimen Fluid', 42, 'Ascitic Fluid For AFB Culture', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(205, '83', 27, 'Ascitic Fluid For AFB Smear / Z.N.', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Ascitic Fluid For AFB Smear / Z.N.', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(206, '84', 27, 'Ascitic Fluid For Amylase', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Ascitic Fluid For Amylase', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(207, '85', 27, 'Ascitic Fluid For Analysis (C/E)', NULL, 1800.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Ascitic Fluid Analysis (C/E) Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(208, '86', 28, 'Ascitic Fluid For C / S', NULL, 2000.00, NULL, 1, NULL, 'After 7 Days', 'Specimen Fluid', 7, 'Ascitic Fluid For C / S', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(209, '87', 28, 'Ascitic Fluid For Cytology', NULL, 1600.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Ascitic Fluid For Cytology', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(210, '88', 27, 'Ascitic Fluid For Gram Stain', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Ascitic Fluid For Gram Stain', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(211, '89', 28, 'Ascitic Fluid For LDH', NULL, 1000.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Ascitic Fluid For L.D.H.', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(212, '646', 28, 'Ascitic Fluid for Malignant Cell', NULL, 2000.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(213, '90', 28, 'Ascitic Fluid For MTB By PCR', NULL, 4000.00, NULL, 1, NULL, 'After 10 Days', 'Specimen Fluid', 10, 'Ascitic Fluid For MTB By PCR', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(214, '647', 27, 'Ascitic Fluid for Protein', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(215, '91', 27, 'ASO TITRE', NULL, 1500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(216, '92', 28, 'Asperrgillus Abs', NULL, 2050.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Asperrgillus Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(217, '845', 27, 'AST (SGOT)', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'CARDIAC ENZYMES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(218, '94', 28, 'Atypical Lymphocytes', NULL, 150.00, NULL, 1, NULL, 'After 1-Week', '3 cc Blood In EDTA', 7, 'Atypical Lymphocytes', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(219, '648', 28, 'Azure Granules', NULL, 300.00, NULL, 1, NULL, 'Next Day', 'Random Urine', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(220, '96', 28, 'B-2 Micro Globulin', NULL, 1800.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'B-2 Micro Globulin', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(221, '837', 28, 'Bacterial Colony Count', NULL, 1200.00, NULL, 1, NULL, 'After 3-Days', 'Any Specimen', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(222, '98', 27, 'Bence Jones Protein (Urine)', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'Bence Jones Protein (Urine)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(223, '99', 28, 'Beta HCG', NULL, 1800.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 7, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(224, '101', 27, 'Bicarbonate (HCO3)', NULL, 1500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(225, '659', 27, 'Bicorbonate (HCO3) (Urine)', NULL, 1100.00, NULL, 1, NULL, 'Sameday', '24 Hrs Urine', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(226, '102', 27, 'BIL SGPT SGOT ALK  PROT ALB', NULL, 900.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BIL SGPT SGOT ALK  PROT ALB', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(227, '655', 27, 'BIL SGPT SGOT ALK  PROT ALB GGT', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(228, '104', 27, 'Bilirubin Direct (Conjugated)', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(229, '106', 27, 'Bilirubin Indirect (Unconjugated)', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(230, '105', 27, 'Bilirubin Total', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(231, '663', 28, 'Biopsy (Large)', NULL, 5500.00, NULL, 1, NULL, 'After 1-Week', 'Specimen', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(232, '107', 28, 'Biopsy For H/P (Small)', NULL, 2800.00, NULL, 1, NULL, 'After 1-Week', 'Specimen', 7, 'HISTOPATHOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(233, '656', 28, 'Biopsy for H/P Review', NULL, 2000.00, NULL, 1, NULL, 'After 1-Week', 'Specimen', 7, 'HISTOPATHOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(234, '662', 28, 'Biopsy Extra  Large', NULL, 6500.00, NULL, 1, NULL, 'After 1-Week', 'Specimen', 7, 'HISTOPATHOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(235, '661', 28, 'Biopsy Large', NULL, 5500.00, NULL, 1, NULL, 'After 1-Week', 'Specimen', 7, 'HISTOPATHOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(236, '660', 28, 'Biopsy Small', NULL, 2800.00, NULL, 1, NULL, 'After 1-Week', 'Specimen', 7, 'HISTOPATHOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(237, '108', 27, 'Bleeding Time', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Contact Lab', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(238, '110', 27, 'Retic Count', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'Blood C/E Retic Count', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(239, '257', 27, 'CBC-Blood Complete Examination', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(240, '111', 28, 'Heamogram', NULL, 300.00, NULL, 1, NULL, 'Same day', '3 cc Blood in EDTA', 0, 'Blood Count Report:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(241, '112', 28, 'Blood Culture For Anaerobic', NULL, 2200.00, NULL, 1, NULL, 'After 1-Week', 'Culture Vial', 7, 'Blood Culture For Anaerobic', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(242, '664', 28, 'Blood Eosinophil Count', NULL, 370.00, NULL, 1, NULL, 'Next Day', '2-3 cc Blood In EDTA', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(243, '113', 28, 'Blood Film For Filariasis    x', NULL, 600.00, NULL, 1, NULL, 'Next Day', '3 cc Blood In EDTA', 1, 'Blood Film For Filariasis', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(244, '114', 28, 'Blood For C/S', NULL, 2500.00, NULL, 1, NULL, 'After 1-Week', 'Culture Vial', 7, 'Blood For C/S', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(245, '665', 28, 'Blood for MTB by PCR', NULL, 5000.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(246, '117', 27, 'Blood Group & Cross Match', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA/Clotted', 0, 'BLOOD GROUP & CROSS MATCHING REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(247, '118', 27, 'Blood Group & Rh Factor', NULL, 200.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'BLOOD GROUP REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(248, '666', 28, 'Blood Osmolalty    x', NULL, 650.00, NULL, 1, NULL, 'After 2-Days', '2-3 cc Blood In EDTA', 2, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(249, '667', 27, 'Blood Smear for MP', NULL, 500.00, NULL, 1, NULL, 'Sameday', '2-3 cc Blood In EDTA', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(250, '109', 27, 'RFT/Renal Function', NULL, 700.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'RENAL FUNCTION REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(251, '119', 28, 'Biopsy Medium', NULL, 4000.00, NULL, 1, NULL, 'After 4-Days', 'Specimen', 7, 'Bone Marrow Biopsy Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(252, '674', 28, 'Bone Marrow Slides Review', NULL, 1600.00, NULL, 1, NULL, 'After 5-Days', 'Slides', 7, 'Bone Marrow Biopsy Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(253, '668', 27, 'Breast Milk for C/E         x', NULL, 800.00, NULL, 1, NULL, 'Next Day', 'Breast Milk', 1, 'MILK ANALYSIS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(254, '669', 28, 'Breast Milk for Culture', NULL, 1200.00, NULL, 1, NULL, 'After 3-Days', 'Breast Milk', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(255, '670', 28, 'Breast Milk for Cytology', NULL, 600.00, NULL, 1, NULL, 'After 3-Days', 'Breast Milk', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(256, '671', 27, 'Breast Milk for Gram Stains', NULL, 600.00, NULL, 1, NULL, 'Sameday', 'Breast Milk', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(257, '672', 27, 'Breast Milk for ZN', NULL, 600.00, NULL, 1, NULL, 'Sameday', 'Breast Milk', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(258, '121', 28, 'Bronchial Washing AFB Culture', NULL, 1500.00, NULL, 1, NULL, 'After 6-Weeks', 'Specimen Fluid', 6, 'Bronchial Washing AFB Culture', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(259, '122', 28, 'Bronchial Washing C/S', NULL, 1200.00, NULL, 1, NULL, 'After 3-Days', 'Specimen Fluid', 6, 'Bronchial Washing C/S', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(260, '120', 28, 'Bronchial Washing for Analysis', NULL, 900.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 7, 'Bronchial Washing', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(261, '673', 28, 'Bronchial Washing for Cytology', NULL, 1000.00, NULL, 1, NULL, 'After 3-Days', 'Specimen Fluid', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(262, '123', 27, 'Bronchial Washing For Gram', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 7, 'Bronchial Washing For Gram', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(263, '124', 27, 'Bronchial Washing For ZN', NULL, 500.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 7, 'Bronchial Washing For ZN', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(264, '125', 28, 'Bronchial Washing MTB By PCR', NULL, 6000.00, NULL, 1, NULL, 'After 10-Days', 'Specimen Fluid', 10, 'Bronchial Washing MTB By PCR', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(265, '126', 28, 'Brucella Test', NULL, 275.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'Brucella Test', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(266, '127', 28, 'Buceal Smear for Bar Bodies    x', NULL, 550.00, NULL, 1, NULL, 'Next Day', 'Contact Lab', 1, 'Buceal Smear for Bar Bodies', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(267, '128', 27, 'BUN', NULL, 450.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'RENAL FUNCTION REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(268, '131', 28, 'C-2 Monitring   x', NULL, 1400.00, NULL, 1, NULL, 'After 2-Days', '3 cc Blood in EDTA', 2, 'C-2 Monitring', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(269, '132', 28, 'C-3', NULL, 2200.00, NULL, 1, NULL, 'After 5-Days', '3-5 cc Clotted Blood/Serum', 5, 'SPECIAL BIO-CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(270, '133', 28, 'C-4', NULL, 2200.00, NULL, 1, NULL, 'After 5-Days', '3-5 cc Clotted Blood/Serum', 5, 'SPECIAL BIO-CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(271, '134', 28, 'CA 125', NULL, 2500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 5, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(272, '135', 28, 'CA 15-3', NULL, 3600.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(273, '136', 28, 'CA 19-9', NULL, 2800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(274, '722', 28, 'CA 72-4    x', NULL, 2200.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(275, '137', 28, 'Calcitonin    x', NULL, 3000.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Calcitonin', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(276, '138', 27, 'Calcium', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 1, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(277, '680', 27, 'Calcium (Urine)', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '24 Hours/Random Urine', 1, 'Calcium (Urine) Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(278, '675', 28, 'Calcium Ionized    x', NULL, 800.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Calcium Ionized Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(279, '723', 27, 'Calcium/Creatinine Ratio', NULL, 500.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'Calcium/Creatinine Ratio', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(280, '724', 28, 'Calculi Analysis (Stone)  x', NULL, 1400.00, NULL, 1, NULL, 'After 1 Week', 'Specimen Stone', 7, 'Calculi Analysis (Stone)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(281, '725', 28, 'Calculi Analysis (Urine)   x', NULL, 800.00, NULL, 1, NULL, 'After 1 Week', '24 Hrs Urine/Random Urine', 7, 'Calculi Analysis (Urine)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(282, '726', 28, 'Candida Albicans Abs   x', NULL, 900.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'Candida Albicans Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(283, '141', 28, 'Carbamazepine (Tegretol,Epilepin)', NULL, 500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'DRUGS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(284, '142', 27, 'Cardiac Enzymes (CPK,CKMB,SGOT,LDH)', NULL, 2500.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'CARDIAC ENZYMES REPORT-Profile', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(285, '727', 28, 'Casoni       x', NULL, 900.00, NULL, 1, NULL, 'After 10 Days', NULL, 10, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(286, '143', 28, 'Catecholamines (24 Hrs)    x', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '24 Hours Urine', 7, 'Catecholamines (24 Hrs)', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(287, '129', 28, 'CEA', NULL, 3000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(288, '144', 28, 'Ceruloplasmin', NULL, 1000.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Ceruloplasmin', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(289, '728', 28, 'Cervical Biopsy   x', NULL, 1200.00, NULL, 1, NULL, 'After 10 Days', 'Cervical Biopsy', 10, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(290, '729', 28, 'Cervical Cone Biopsy   x', NULL, 1200.00, NULL, 1, NULL, 'After 10 Days', 'Cervical Cone Biopsy', 10, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(291, '730', 28, 'Cervical Swab C/S', NULL, 1200.00, NULL, 1, NULL, 'After 3 Days', 'Cervical Swab', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(292, '145', 28, 'Chickenpox Abs    x', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Chickenpox abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(293, '676', 28, 'Chickenpox IgG    x', NULL, 800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Chickenpox abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(294, '677', 28, 'Chickenpox IgM    x', NULL, 800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Chickenpox abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(295, '146', 27, 'Chloride', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(296, '731', 27, 'Chloride (Urine)', NULL, 150.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine/Random Urine', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(297, '147', 27, 'Cholesterol', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(298, '172', 30, 'Chylomicrons    x', NULL, 250.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(299, '149', 27, 'CK-MB', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'CLINICAL CHEMISTRY:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(300, '150', 27, 'Clotting Time', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Contact Lab', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(301, '151', 28, 'CMV lgG', NULL, 1600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'CYTO MAGALO VIRUS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(302, '152', 28, 'CMV lgM', NULL, 1600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'CYTO MAGALO VIRUS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(303, '153', 28, 'Cocaine', NULL, 650.00, NULL, 1, NULL, 'After 2-Days', 'Random Urine', 2, 'Cocaine', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(304, '154', 28, 'Cold Agglutination Test', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Cold Agglutination Test', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(305, '156', 27, 'Coomb\'s Test (Direct)', NULL, 1200.00, NULL, 1, NULL, 'Sameday', '3 cc Blood in EDTA', 0, 'COOMB\'s TEST REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(306, '157', 27, 'Coomb\'s Test (Indirect)', NULL, 1200.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'COOMB\'s TEST REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(307, '158', 28, 'Copper', NULL, 1700.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(308, '678', 28, 'Copper (Urine)', NULL, 1650.00, NULL, 1, NULL, 'After 1-Week', '24 Hours/Random Urine', 7, 'Copper (Urine) Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(309, '159', 28, 'Coprophyrins (Corporphyrins)  x', NULL, 250.00, NULL, 1, NULL, 'After 2-Days', 'Random Urine', 2, 'Coprophyrins', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(310, '160', 28, 'Cortisol (A.M.)', NULL, 2500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(311, '161', 28, 'Cortisol (P.M.)', NULL, 2500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(312, '163', 28, 'Cortisol (Random Urine)', NULL, 2000.00, NULL, 1, NULL, 'After 2-Days', 'Random Urine', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(313, '162', 28, 'Cortisol (Urine 24 Hours)', NULL, 2000.00, NULL, 1, NULL, 'After 2-Days', '24 Hours Urine', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(314, '164', 28, 'C-Peptide Level', NULL, 3500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(315, '721', 28, 'C-Peptide Level (Urine)', NULL, 2000.00, NULL, 1, NULL, 'After 1 Week', '24 Hrs Urine/Random Urine', 7, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(316, '165', 27, 'CPK', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'CLINICAL CHEMISTRY:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(317, '166', 27, 'Creatinine', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'RENAL FUNCTION REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(318, '679', 27, 'Creatinine (Urine)', NULL, 600.00, NULL, 1, NULL, 'Sameday', '24 Hours/Random Urine', 0, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(319, '168', 27, 'Creatinine Clearance', NULL, 600.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/24 Hrs Urine', 0, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(320, '170', 27, 'Cross Matching & Blood Group', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3 cc Blood in EDTA/Clotted-Donor & Patient', 0, 'CROSS MATCHING REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(321, '169', 28, 'Cross Matching With Elisa    x', NULL, 3800.00, NULL, 1, NULL, 'Next Day', '3 cc Blood in EDTA/Clotted-Donor & Patient', 1, 'CROSS MATCHING WITH ELISA REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(322, '732', 27, 'Cross Matching with Screening', NULL, 1800.00, NULL, 1, NULL, 'Sameday', 'Patient/Donor', 0, 'CROSS MATCHING WITH SCREENING REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(323, '171', 27, 'CRP (High Sensitivity)', NULL, 1100.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SPECIAL CHEMISTRY PROTEIN', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(324, '173', 28, 'Cryoglobulin Level', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, 'Cryoglobulin Level Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(325, '174', 28, 'CSF For AFB Culture', NULL, 1500.00, NULL, 1, NULL, 'After 6 Weeks', 'Specimen CSF Fluid', 36, 'CSF For AFB Culture', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(326, '175', 27, 'CSF For Analysis', NULL, 2200.00, NULL, 1, NULL, 'Next Day', 'Specimen CSF Fluid', 1, 'CEREBROSPINAL FLUID ANALYSIS  REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(327, '682', 28, 'CSF for C/S', NULL, 2500.00, NULL, 1, NULL, 'After 3-Days', 'Specimen CSF Fluid', 3, 'CSF for C/S Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(328, '735', 27, 'CSF for Chloride   x', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'CSF', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(329, '178', 28, 'CSF For Cytology', NULL, 1600.00, NULL, 1, NULL, 'Next Day', 'Specimen CSF Fluid', 1, 'CSF For Cytology', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(330, '734', 27, 'CSF for Glucose', NULL, 700.00, NULL, 1, NULL, 'Sameday', 'CSF', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(331, '179', 27, 'CSF For Gram Stain', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Specimen CSF Fluid', 0, 'CSF For Gram Stain', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(332, '180', 28, 'CSF For Lactate Level   x', NULL, 1000.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For Lactate Level', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(333, '181', 27, 'CSF For LDH', NULL, 800.00, NULL, 1, NULL, 'Next Day', 'Specimen CSF Fluid', 1, 'CSF For LDH', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(334, '182', 28, 'CSF For lgA', NULL, 900.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For lgA', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(335, '183', 28, 'CSF For lgG', NULL, 900.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For lgG', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(336, '184', 28, 'CSF For lgM', NULL, 600.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For lgM', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(337, '185', 28, 'CSF For Measels lgG', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For Measels lgG', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(338, '186', 28, 'CSF For Measels lgM', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For Measels lgM', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(339, '187', 28, 'CSF For MTB By PCR', NULL, 4000.00, NULL, 1, NULL, 'After 10 Days', 'Specimen CSF Fluid', 10, 'CSF For MTB By PCR', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(340, '188', 28, 'CSF For Mumps Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', 'Specimen CSF Fluid', 7, 'CSF For Mumps abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(341, '189', 28, 'CSF For Oligloconal Bands', NULL, 1300.00, NULL, 1, NULL, 'After 1-Week', 'Specimen CSF Fluid', 7, 'CSF For Oligloconal Bands', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(342, '733', 27, 'CSF for Protein', NULL, 700.00, NULL, 1, NULL, 'Sameday', 'CSF', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(345, '736', 28, 'CSF for Pyrupat  x', NULL, 300.00, NULL, 1, NULL, 'After 2-Days', 'CSF', 2, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(346, '737', 27, 'CSF for Xanthochromia', NULL, 50.00, NULL, 1, NULL, 'Sameday', 'CSF', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(347, '190', 27, 'CSF For Z.N. Stain', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Specimen CSF Fluid', 0, 'CSF For Z.N. Stain', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(348, '191', 28, 'CVP TIP For C/S', NULL, 1000.00, NULL, 1, NULL, 'After 3-Days', 'Specimen', 3, 'CVP TIP For C/S', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(349, '192', 28, 'Cyclosporin Level', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3 cc Blood in EDTA', 2, 'Cyclosporin Level Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(350, '745', 27, 'Cyst Fluid for AFB/ZN', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Cyst Fluid', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(351, '738', 27, 'Cyst Fluid for Amylase  x', NULL, 500.00, NULL, 1, NULL, 'Sameday', 'Cyst Fluid', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(352, '744', 28, 'Cyst Fluid for C/E', NULL, 500.00, NULL, 1, NULL, 'Next Day', 'Cyst Fluid', 1, 'Cyst Fluid Analysis (C/E) Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(353, '739', 28, 'Cyst Fluid for C/S', NULL, 1000.00, NULL, 1, NULL, 'After 3-Days', 'Cyst Fluid', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(354, '740', 28, 'Cyst Fluid for Cytology', NULL, 1000.00, NULL, 1, NULL, 'Next Day', 'Cyst Fluid', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(355, '741', 27, 'Cyst Fluid for Gram Stain', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Cyst Fluid', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(356, '742', 28, 'Cyst Fluid for Malignant Cell', NULL, 500.00, NULL, 1, NULL, 'Next Day', 'Cyst Fluid', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(357, '743', 27, 'Cyst Fluid for Protein', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Cyst Fluid', 0, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(358, '193', 28, 'Cytology (Slides)', NULL, 600.00, NULL, 1, NULL, 'After 4-Days', 'Slides', 4, 'Cytology Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(359, '746', 28, 'D-Dimer   x', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3cc Blood in EDTA', 1, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(360, '196', 28, 'DHEA SO4', NULL, 4400.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(361, '747', 27, 'Dengue (IgG & IgM) Screening', NULL, 3000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 7, 'SEROLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(362, '197', 28, 'Dengue Virus IgG', NULL, 1800.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'DRUGS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(363, '198', 28, 'Dengue Virus IgM', NULL, 1800.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'DRUGS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(364, '199', 27, 'DLC (Differential Lecucyte Count)', NULL, 200.00, NULL, 1, NULL, 'Sameday', '3-5 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(365, '204', 28, 'E.B.V. Abs (Monospot)', NULL, 300.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'E.B.V. Abs', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(366, '205', 28, 'Ear Swab For AFB C/S', NULL, 1000.00, NULL, 1, NULL, 'After 6-Weeks', 'Swab', 42, 'Ear Swab For AFB C/S Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(367, '206', 27, 'Ear Swab For AFB Staining (Smear)', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Swab', 0, 'Ear Swab For AFB Staining Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(368, '207', 28, 'Ear Swab For C/S', NULL, 1000.00, NULL, 1, NULL, 'After 3-Days', 'Swab', 3, 'Ear Swab For C/S', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(369, '208', 27, 'Ear Swab For Gram Staining', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Swab', 0, 'Ear Swab For Gram Staining', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(370, '748', 28, 'Echynococcus Granulosus Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(372, '210', 28, 'ENA Profile', NULL, 9500.00, NULL, 1, NULL, 'After 2-Weeks', '3-5 cc Clotted Blood/Serum', 14, 'ENA Profile', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(373, '749', 28, 'Endo Cervical Swab Cytology', NULL, 800.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(374, '750', 28, 'Entamoeba Histolytica Abs', NULL, 800.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(375, '212', 27, 'Eosinophil Count', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(376, '215', 27, 'ESR', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL);
INSERT INTO `tests` (`id`, `test_code`, `category_id`, `name`, `short_name`, `price`, `unit`, `is_active`, `test_frequency`, `report_turnaround`, `sample_required`, `after_days`, `report_heading`, `created_at`, `updated_at`, `deleted_at`) VALUES
(378, '216', 28, 'Estradiol (Estrogen Level, E2)', NULL, 1500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(379, '751', 28, 'Estradiol (Estrogen Level, E2)-Urine', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '24 Hrs Urine', 7, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(380, '684', 28, 'Estrogen Level, Progesterone Receptor', NULL, 3000.00, NULL, 1, NULL, 'After 2-Weeks', 'Blocks', 14, 'Estrogen Level, Progesterone Receptor', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(381, '752', 28, 'Eye Scraping for Fungus', NULL, 200.00, NULL, 1, NULL, 'Next Day', 'Eye Scraping', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(382, '753', 28, 'Eye Swab C/S', NULL, 500.00, NULL, 1, NULL, 'After 3 Days', 'Eye Swab', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(383, '219', 28, 'FDP\'s', NULL, 800.00, NULL, 1, NULL, 'Next Day', 'Citrate Tube (From Lab)', 1, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(384, '221', 28, 'F.N.A.C.', NULL, 2500.00, NULL, 1, NULL, 'After 1-Week', 'Contact Lab', 7, 'F.N.A.C. Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(385, '222', 28, 'F.N.A.C. Slids for Review', NULL, 1200.00, NULL, 1, NULL, 'After 3-Days', 'Contact Lab/Slides', 3, 'F.N.A.C. Slids Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(386, '757', 28, 'Factor - IX', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(387, '754', 28, 'Factor - V (Accelerator Globulin)', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(388, '755', 28, 'Factor - VII (Procenvertine-Stuart)', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(389, '756', 28, 'Factor - VIII (Anti Hemophilic Globulin)', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(390, '758', 28, 'Factor - X (Stuart-Factor)', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(391, '759', 28, 'Factor - XI', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(392, '760', 28, 'Factor - XII (Hageman Factor)', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(393, '761', 28, 'Factor - XIII', NULL, 1150.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(394, '223', 28, 'Factor IX Level', NULL, 1150.00, NULL, 1, NULL, 'After 3-Days', 'Citrate Tube (From Lab)', 3, 'Factor IX Level Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(395, '224', 28, 'Factor VIII Level', NULL, 1150.00, NULL, 1, NULL, 'After 3-Days', 'Citrate Tube (From Lab)', 3, 'Factor VIII Level Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(396, '226', 28, 'Ferritin', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SPECIAL BIO-CHEMISTRY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(397, '762', 28, 'Fetal HB (Electrophoreses)', NULL, 2500.00, NULL, 1, NULL, 'After 1-Week', '3cc Blood in EDTA', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(398, '763', 28, 'FFA (Free Fatty Acid)', NULL, 800.00, NULL, 1, NULL, 'After 1-Week', NULL, 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(399, '227', 28, 'FFP\'s', NULL, 1200.00, NULL, 1, NULL, 'Next Day', 'Blood Bag', 1, 'FFP\'s  Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(400, '228', 28, 'FFP\'s With X-Matching', NULL, 1200.00, NULL, 1, NULL, 'Next Day', 'Blood Bag/Patient/Donor', 1, 'FFP\'s With X-Matching Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(401, '229', 28, 'Fibrinogen (Factor-1)', NULL, 600.00, NULL, 1, NULL, 'Next Day', 'Citrate Tube (From Lab)', 1, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(402, '231', 27, 'Fluid For C/E', NULL, 2000.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'FLUID COMPLETE EXAMINATION', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(403, '232', 28, 'Fluid For C/S', NULL, 2500.00, NULL, 1, NULL, 'After 3-Days', 'Specimen Fluid', 3, 'Fluid For C/S', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(404, '234', 28, 'Folic Acid (Folate)', NULL, 1200.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(405, '236', 28, 'Free PSA', NULL, 2400.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Free PSA', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(406, '686', 28, 'Free PSA/PSA Ratio', NULL, 3000.00, NULL, 1, NULL, 'After 3-Days', '3-5 cc Clotted Blood/Serum', 3, 'Free PSA/PSA Ratio Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(407, '238', 28, 'Free T-3 (Free Tri-Iodoethyronine)', NULL, 1000.00, NULL, 1, NULL, 'After 3-Days', '3-5 cc Clotted Blood/Serum', 7, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(408, '239', 28, 'Free T-4 (Free Thyroxine)', NULL, 1000.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 7, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(409, '240', 28, 'Free Testosterone', NULL, 2000.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT:', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(410, '241', 28, 'Free Thyroxin Index', NULL, 1400.00, NULL, 1, NULL, 'After 3-Days', '3-5 cc Clotted Blood/Serum', 3, 'Free Thyroxin Index', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(411, '242', 28, 'Frozen Section', NULL, 3000.00, NULL, 1, NULL, 'After 2-Days', 'Contact Lab', 2, 'Frozen Section Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(412, '243', 28, 'FSH (Follicle Stimulating Hormone)', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT - FSH', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(413, '764', 28, 'FSH (Follicle Stimulating Hormone) Urine', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '24 Hour Urine', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(414, '244', 28, 'Fungus Culture', NULL, 1000.00, NULL, 1, NULL, 'After 1 Week', 'Contact Lab', 7, 'Fungus Culture Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(415, '765', 27, 'Fungus Smear', NULL, 400.00, NULL, 1, NULL, 'Next Day', 'Any Specimen', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(416, '245', 28, 'G-6 PD Test', NULL, 2400.00, NULL, 1, NULL, 'Next Day', '3 cc Blood in EDTA', 1, 'G-6 PD Test', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(417, '782', 28, 'G6PD (Glucose 6 Phosphate Dehdrogenase)', NULL, 1000.00, NULL, 1, NULL, 'After 5 Days', '2 cc Clotted Blood/EDTA Blood', 5, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(418, '687', 28, 'Gall Bladder Stone for Analysis', NULL, 2500.00, NULL, 1, NULL, 'Next Day', 'Stone', 1, 'Gall Bladder Stone for Analysis', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(419, '246', 27, 'Gamma GT (Gamma Glutamyl Transpeptidase)', NULL, 600.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(420, '776', 28, 'Gastric Aspirate Analysis', NULL, 2000.00, NULL, 1, NULL, 'Next Day', 'Gastric Aspirate', 1, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(421, '769', 28, 'Gastric Aspirate for C/S', NULL, 1000.00, NULL, 1, NULL, 'After 3 Days', 'Gastric Aspirate', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(422, '247', 28, 'Gastrin Level', NULL, 5500.00, NULL, 1, NULL, 'After 5-Days', '3-5 cc Clotted Blood/Serum', 5, 'Gastrin Level', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(423, '248', 27, 'GCT (Glucose Challenge Test)', NULL, 900.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'GCT (Glucose Challenge Test) Report', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(424, '798', 28, 'Genital Specimen for C/S', NULL, 500.00, NULL, 1, NULL, 'After 3 Days', 'Genital Specimen', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(425, '249', 28, 'Glomerular Filtration Rate (GFR)', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'RENAL FUNCTION REPORT :', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(426, '252', 28, 'GH (Growth Hormone)', NULL, 2800.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(427, '781', 28, 'GH (Growth Hormone) after Exercise', NULL, 2800.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(428, '250', 27, 'Globulins', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(429, '251', 27, 'Gram Stain', NULL, 600.00, NULL, 1, NULL, 'Sameday', 'Specimen', 0, 'MICROBIOLOGY REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(430, '254', 27, 'GTT (Glucose Tolerance Tests)', NULL, 900.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'GLUCOSE TOLERANCE TESTS REPORT', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(431, '780', 28, 'Gum Swab for C/S', NULL, 500.00, NULL, 1, NULL, 'After 3 Days', 'Gum Swab', 3, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(432, '689', 28, 'Haemagglutination Test for E.Granulosus Test', NULL, 1100.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'Haemagglutination Test for E.Granulosus Test', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(433, '258', 28, 'Haemagglutination Test For Echinococcus', NULL, 1100.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'Haemagglutination Test For Echinococcus', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(434, '688', 28, 'Haemagglutination Test for Entamoeba Histolytica', NULL, 1100.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'Haemagglutination Test for Entamoeba Histolytica', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(435, '690', 28, 'Haemagglutination Test for Hydatid Test', NULL, 1100.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'Haemagglutination Test for Hydatid Test', '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(436, '775', 28, 'Haemagglutination Test for Rubella', NULL, 1100.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(437, '779', 28, 'Haemoglobin A2 (Electrophoresis)', NULL, 3000.00, NULL, 1, NULL, 'After 1 Week', '3 cc Blood In EDTA', 7, NULL, '2026-04-05 09:13:52', '2026-04-05 09:13:52', NULL),
(438, '259', 28, 'Haptoglobin', NULL, 600.00, NULL, 1, NULL, 'After 1 Weak', '3-5 cc Clotted Blood/Serum', 7, 'Haptoglobin Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(439, '260', 28, 'Anti HAV lgG', NULL, 2500.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(440, '261', 28, 'Anti HAV lgM', NULL, 2500.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(441, '263', 27, 'HB', NULL, 250.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(442, '264', 28, 'HB Electrophoresis', NULL, 2500.00, NULL, 1, NULL, 'After 10 Days', '3 cc Blood In EDTA', 10, 'HB Electrophoresis Reports', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(443, '265', 28, 'HbA1C (Glycosylated Haemoglobin)', NULL, 1500.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(445, '266', 28, 'HBeAg', NULL, 2000.00, NULL, 1, NULL, 'After 3 Days', '3-5 cc Clotted Blood/Serum', 3, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(446, '267', 28, 'HBsAg (ELISA)', NULL, 1800.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 0, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(447, '268', 27, 'HBsAg (Screening)', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SCREENING REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(448, '269', 28, 'HBV DNA by PCR (QL)', NULL, 2500.00, NULL, 1, NULL, 'After 10 Days', '3-5 cc Clotted Blood/Serum', 10, 'HBV DNA BY PCR  (QL) REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(449, '270', 28, 'HBV DNA by PCR (QN)', NULL, 5000.00, NULL, 1, NULL, 'After 10 Days', '3-5 cc Clotted Blood/Serum', 10, 'HBV DNA BY PCR (QN) REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(450, '691', 27, 'HCT (Haemtocrit) (PCV)', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(451, '273', 28, 'HCV Genotyping', NULL, 7000.00, NULL, 1, NULL, 'After 10 Days', '3-5 cc Clotted Blood/Serum', 10, 'HCV GENOTYPING REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(452, '271', 28, 'HCV RNA by PCR (QL)', NULL, 4000.00, NULL, 1, NULL, 'After 10 Days', '3-5 cc Clotted Blood/Serum', 10, 'HCV RNA PCR (QL) REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(453, '849', 28, 'HCV RNA by PCR (QN)', NULL, 5000.00, NULL, 1, NULL, 'After 10 Days', '3-5 cc Clotted Blood/Serum', 10, 'HCV RNA PCR (QN) REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(455, '256', 27, 'HDL (Cholesterol)', NULL, 700.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(456, '830', 28, 'HDV Antigen', NULL, 2500.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(457, '276', 28, 'Helicobacter Pylori Abs (lgG,IgA)', NULL, 2400.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SEROLOGY REPORTS:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(458, '770', 28, 'Helicobacter Pylori Abs (Screening)', NULL, 650.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(459, '277', 28, 'Hepatitis \"B\" Profile', NULL, 5500.00, NULL, 1, NULL, 'After 5 Days', '3-5 cc Clotted Blood/Serum', 5, 'Hepatitis \"B\" Profile', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(460, '278', 28, 'Hepatitis Virological Profile', NULL, 11000.00, NULL, 1, NULL, 'After 5 Days', '3-5 cc Clotted Blood/Serum', 5, 'HEPATITIS VIROLOGICAL REPORT-Profile', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(461, '279', 28, 'HER 2-NEU (Staining)', NULL, 3500.00, NULL, 1, NULL, 'After 15-Days', 'Blocks', 15, 'HER 2-NEU (Staining)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(462, '281', 28, 'HCV RNA Detection by Real Time PCR-QL', NULL, 2500.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'HCV RNA Detection by Real Time PCR-Qualitative', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(463, '282', 28, 'HCV RNA Detection by Real Time PCR-QN', NULL, 2500.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'HCV RNA Detection by Real Time PCR-Quantative', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(464, '280', 28, 'HIV (Aids) by ELISA', NULL, 2500.00, NULL, 1, NULL, 'Nextday', '3-5 cc Clotted Blood/Serum', 1, 'HIV (Aids) TEST REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(465, '283', 27, 'HIV (Aids) by Screening', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SCREENING REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(466, '772', 28, 'HCV Genotyping by Real Time PCR', NULL, 5500.00, NULL, 1, NULL, 'After 1 Week', '24 Hrs Urine/Random Urine', 7, 'HCV Genotyping by Real Time PCR', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(467, '284', 28, 'HLA Typing', NULL, 9000.00, NULL, 1, NULL, 'After 2-Weeks', '3-5 cc Clotted Blood/Serum', 14, 'HLA Typing Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(468, '285', 28, 'Homocystine Level', NULL, 800.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(469, '771', 28, 'Homocystine Level Urine', NULL, 800.00, NULL, 1, NULL, 'After 2 Days', '24 Hrs Urine/Random Urine', 2, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(470, '286', 27, 'HVS For AFB Smear-ZN Stain', NULL, 400.00, NULL, 1, NULL, 'Nextday', 'Swab', 1, 'HVS For AFB Smear-ZN Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(471, '287', 28, 'HVS For C / S', NULL, 1000.00, NULL, 1, NULL, 'After 3 Days', 'Swab', 3, 'HVS For C / S Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(472, '288', 27, 'HVS For Gram Stain / Wet Smear', NULL, 200.00, NULL, 1, NULL, 'Nextday', 'Swab', 1, 'HVS For Gram Stain / Wet Smear', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(473, '289', 28, 'ICT Malaria', NULL, 600.00, NULL, 1, NULL, 'Next Day', '3-5 cc Blood in EDTA', 1, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(474, '692', 28, 'IgA', NULL, 2200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'IMMUNOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(475, '693', 28, 'IgE', NULL, 1800.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, 'SPECIAL BIO-CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(476, '694', 28, 'IgG', NULL, 1800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'IMMUNOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(477, '695', 28, 'IgM', NULL, 1800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'IMMUNOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(478, '292', 28, 'Immunofixation Electrophoresis', NULL, 3000.00, NULL, 1, NULL, 'After 2-Weeks', '3-5 cc Clotted Blood/Serum', 14, 'Immunofixation Electrophoresis', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(479, '832', 27, 'INR', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Citrate Tube from Lab', 0, 'I.N.R.  REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(480, '295', 28, 'Insulin', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(481, '296', 28, 'Insulin (After 1-Hr)', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Insulin (After 1-Hr)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(482, '297', 28, 'Insulin (After 2-Hrs)', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Insulin (After 2-Hrs)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(483, '298', 28, 'Insulin (After 3-Hrs)', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Insulin (After 3-Hrs)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(484, '299', 28, 'Insulin (After 4-Hrs)', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Insulin (After 4-Hrs)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(485, '300', 28, 'Insulin (After 5-Hrs)', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Insulin (After 5-Hrs)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(486, '301', 28, 'Insulin (Fasting)', NULL, 3200.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Insulin (Fasting)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(487, '302', 28, 'Intact Parathormone', NULL, 3000.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'Intact Parathormone Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(488, '305', 28, 'Iron (Fe)', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(489, '306', 28, 'Joint Fluid For AFB Culture', NULL, 1800.00, NULL, 1, NULL, 'After 6-Weeks', 'Specimen Fluid', 42, 'Joint Fluid For AFB Culture', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(490, '701', 27, 'Joint Fluid For AFB Smear/ZN', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Joint Fluid For AFB Smear/ZN', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(491, '307', 28, 'Joint Fluid For Analysis', NULL, 2000.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Joint Fluid For Analysis', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(492, '696', 28, 'Joint Fluid For C/S', NULL, 2500.00, NULL, 1, NULL, 'After 3-Days', 'Specimen Fluid', 3, 'Joint Fluid For C/S Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(493, '697', 28, 'Joint Fluid For Cytology', NULL, 1600.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Joint Fluid For Cytology', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(494, '698', 27, 'Joint Fluid For Gram Stain', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Joint Fluid For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(495, '699', 27, 'Joint Fluid For LDH', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Joint Fluid For LDH', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(496, '700', 28, 'Joint Fluid For MTB by PCR', NULL, 2500.00, NULL, 1, NULL, 'After 10-Days', 'Specimen Fluid', 10, 'Joint Fluid For MTB by PCR', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(497, '778', 28, 'KAHN Test', NULL, 1000.00, NULL, 1, NULL, 'After 1 Week', NULL, 7, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(498, '703', 28, 'Kidney Stone for Analysis', NULL, 2500.00, NULL, 1, NULL, 'Next Day', 'Specimen Stone', 1, 'KIDNEY STONE ANALYSIS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(499, '823', 28, 'Knee Joint Fluid Cytology', NULL, 600.00, NULL, 1, NULL, 'After 3 Days', 'Knee Joint Fluid', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(500, '815', 28, 'Knee Joint Fluid for C/S', NULL, 2000.00, NULL, 1, NULL, 'After 3 Days', 'Knee Joint Fluid', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(501, '816', 27, 'Knee Joint Fluid for Gram Stain', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Knee Joint Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(502, '817', 27, 'Knee Joint Fluid for ZN Stain', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Knee Joint Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(503, '818', 28, 'Knee Joint Malignant Cell', NULL, 500.00, NULL, 1, NULL, 'After 2 Days', 'Knee Joint Fluid', 2, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(504, '819', 27, 'Knee Joint Protein', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Knee Joint Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(505, '820', 28, 'Knee Joint Routine Examination', NULL, 600.00, NULL, 1, NULL, 'Next Day', 'Knee Joint Fluid', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(506, '831', 27, 'Knee Joint Uric Acid', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Knee Joint Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(507, '822', 27, 'Knee Joint Uric Acid Crystals', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Knee Joint Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(508, '310', 28, 'Lactate Level (Lactic Acid)', NULL, 1050.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Blood in EDTA', 7, 'Lactate Level Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(509, '311', 28, 'LAP Score Level (Leucocyte Alkaline Phosphatase)', NULL, 1200.00, NULL, 1, NULL, 'After 2-Weeks', '3-5 cc Clotted Blood/Serum', 14, 'LAP Score Level', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(510, '705', 27, 'LDH (Lactic Dehydrogenase)', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'CLINICAL CHEMISTRY:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(511, '609', 27, 'LDL Cholestrol', NULL, 650.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(512, '704', 28, 'LE Cells', NULL, 500.00, NULL, 1, NULL, 'Next Day', '10 cc Clotted Blood', 1, 'LE CELLS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(513, '768', 28, 'LE Phenomenon', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(514, '312', 28, 'Lead Level', NULL, 1800.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Lead Level', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(515, '824', 28, 'Legionella Antibodies', NULL, 900.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(516, '825', 28, 'Leishmania Donovi Antibodies', NULL, 900.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(517, '826', 28, 'Leishmania Tropica Antibodies', NULL, 900.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 7, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(518, '313', 28, 'Leptospiral Abs', NULL, 1200.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, 'Leptospiral Abs', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(519, '309', 28, 'LH (Luteinhizing Hormone)', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT - LH', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(520, '706', 28, 'Lipase', NULL, 1200.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(521, '318', 27, 'Lipid Profile', NULL, 1500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIPID PROFILE REPORT-Profile', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(522, '319', 28, 'Lithium (Li)', NULL, 500.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(523, '578', 27, 'LFT-Liver Functions Tests', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTION REPORT-Profile', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(524, '320', 28, 'Lupus Anticoagulant Abs', NULL, 2700.00, NULL, 1, NULL, 'After 10-Days', 'Citrate Tube (From Lab)', 10, 'Lupus Anticoagulant abs', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(525, '321', 28, 'Magnesium', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(526, '827', 28, 'Magnesium Urine', NULL, 400.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine/Random Urine', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(527, '322', 27, 'Malarial Parasite Smear (MP)', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(528, '323', 27, 'Mantoux Test (Heafs Test)', NULL, 500.00, NULL, 1, NULL, 'After 72-Hours', 'Injection', 3, 'MANTOUX TEST REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(529, '324', 28, 'MCA', NULL, 1300.00, NULL, 1, NULL, 'After 2-Days', '3 cc Blood In EDTA', 2, 'TUMOUR MARKERS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(530, '325', 27, 'MCH', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(531, '326', 27, 'MCHC', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(532, '327', 27, 'MCV', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(533, '328', 28, 'Measles lgG Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Measles lgG Abs', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(534, '329', 28, 'Measles lgM Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Measles lgM Abs', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(535, '330', 28, 'Metabolic Studies For Stone', NULL, 1100.00, NULL, 1, NULL, 'After 2-Days', '24 Hours Urine/Blood', 2, 'Metabolic Studies for Stone Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(536, '331', 28, 'Met-Heamoglobin', NULL, 400.00, NULL, 1, NULL, 'After 2-Days', '3 cc Blood In EDTA', 2, 'Met-Heamoglobin Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(537, '332', 28, 'Microalbumin Urea (Urine)', NULL, 950.00, NULL, 1, NULL, 'Sameday', '24 Hours Urine/Random Urine', 0, 'URINARY REPORT:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(538, '334', 28, 'Milk For AFB C/S', NULL, 650.00, NULL, 1, NULL, 'After 6-Weeks', 'Milk', 42, 'Milk For AFB C/S Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(539, '333', 28, 'Milk For C/S', NULL, 500.00, NULL, 1, NULL, 'After 3-Days', 'Milk', 3, 'Milk For C/S Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(540, '335', 28, 'Milk For Cytology', NULL, 500.00, NULL, 1, NULL, 'After 2-Days', 'Milk', 2, 'Milk For Cytology Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(541, '336', 27, 'Milk For Gram Stain', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Milk', 0, 'Milk For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(542, '337', 27, 'Milk For Z.N. Stain', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Milk', 0, 'Milk For Z.N. Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(543, '338', 28, 'Monospot', NULL, 3200.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(544, '339', 28, 'Morphine Derivatives', NULL, 500.00, NULL, 1, NULL, 'Next Day', 'Random Urine', 1, 'SPECIAL BIO-CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(545, '828', 28, 'Mouth Swab for C/S', NULL, 500.00, NULL, 1, NULL, 'After 3 Days', 'Mouth Swab', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(546, '340', 28, 'MTB By PCR (QL)', NULL, 3000.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, 'MTB By PCR (QL) REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(547, '341', 28, 'Mumps Antibodies', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Mumps Antibodies Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(548, '342', 28, 'Mumps lgG', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Mumps Antibodies Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(549, '707', 28, 'Mumps lgM', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Mumps Antibodies Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(550, '343', 28, 'TB-SCREENING', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SPECIAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(551, '821', 28, 'Mycodot IgG', NULL, 2000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SPECIAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(552, '800', 28, 'Mycodot IgM', NULL, 2000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(553, '344', 28, 'Mycoplasma Abs', NULL, 1200.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Mycoplasma Abs Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(554, '345', 28, 'Myoglobin', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Blood in Heparine', 2, 'Myoglobin Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(555, '784', 28, 'Myoglobin (Urine)', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '24 Hrs Urine/Random Urine', 2, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(556, '805', 27, 'Nail Scraping for Fungus', NULL, 200.00, NULL, 1, NULL, 'Next Day', 'Nail Scraping', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(557, '346', 28, 'Nasal Screation C/S', NULL, 500.00, NULL, 1, NULL, 'After 72-Hours', 'Nasal Screation', 3, 'Nasal Screation C/S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(558, '829', 28, 'Nasal Swab for C/S', NULL, 1000.00, NULL, 1, NULL, 'After 3 Days', 'Nasal Swab', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(559, '804', 28, 'Neonatal Rectum C/S', NULL, 500.00, NULL, 1, NULL, 'After 3-Days', 'Neonatal Rectum', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(560, '803', 28, 'Neonatal Umbilicus C/S', NULL, 500.00, NULL, 1, NULL, 'After 3-Days', 'Neonatal Umbilicus', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(561, '802', 28, 'Nipple Discharge C/S', NULL, 500.00, NULL, 1, NULL, 'After 3-Days', 'Nipple Discharge', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(562, '348', 28, 'ovalution test', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'OVALUTION TEST REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(563, '349', 28, 'Osmolality (Urine)', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '24 Hrs Urine / Random Urine', 2, 'Osmolality Urine', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(564, '350', 28, 'Osmotic Fagility (RBC)', NULL, 700.00, NULL, 1, NULL, 'After 4-Days', '3 cc Blood In EDTA & 3cc in Heperine', 4, 'Osmotic Fagility', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(565, '352', 28, 'Pack Cell', NULL, 1200.00, NULL, 1, NULL, 'Sameday', 'Blood Bag/Donor', 0, 'Pack Cell', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(566, '353', 28, 'Pack Cell With X-Matching', NULL, 2300.00, NULL, 1, NULL, 'Sameday', 'Blood Bag/Donor/Patient', 0, 'Pack Cell With X-Matching', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(567, '354', 28, 'PAP Smear For Cytology', NULL, 900.00, NULL, 1, NULL, 'After 1-Week', 'Slides', 7, 'PAP Smear For Cytology Repor', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(568, '801', 28, 'Peripheral Smear', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '2cc Blood in EDTA', 1, 'PERIPHERAL BLOOD PICTURE (PBP)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(569, '355', 28, 'Peritoneal Fluid For AFB C/S', NULL, 2000.00, NULL, 1, NULL, 'After 6-Weeks', 'Specimen Fluid', 42, 'Peritoneal Fluid For AFB', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(570, '786', 27, 'Peritoneal Fluid for Amylase', NULL, 1000.00, NULL, 1, NULL, 'Next Day', 'Peritoneal Fluid', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(571, '356', 28, 'Peritoneal Fluid For Analysis', NULL, 1800.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Peritoneal Fluid Analysis (C/E) Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(572, '357', 28, 'Peritoneal Fluid For C/S', NULL, 2000.00, NULL, 1, NULL, 'After 72 hours', 'Specimen Fluid', 3, 'Peritoneal Fluid For C/S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(573, '358', 28, 'Peritoneal Fluid For Cytology', NULL, 1600.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Peritoneal Fluid For Cytology', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(574, '359', 27, 'Peritoneal Fluid For Gram', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Peritoneal Fluid For Gram', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(575, '360', 27, 'Peritoneal Fluid For LDH', NULL, 800.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Peritoneal Fluid For LDH', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(576, '809', 28, 'Peritoneal Fluid for Malignant Cell', NULL, 1200.00, NULL, 1, NULL, 'Next Day', 'Peritoneal Fluid', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(577, '361', 28, 'Peritoneal Fluid For MTB by PCR', NULL, 2000.00, NULL, 1, NULL, 'After 10-Days', 'Specimen Fluid', 10, 'Peritoneal Fluid For MTB by PCR', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(578, '362', 27, 'Peritoneal Fluid For NZ Stain', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Peritoneal Fluid For NZ Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(579, '806', 27, 'Peritoneal Fluid for Protein', NULL, 800.00, NULL, 1, NULL, 'Sameday', 'Peritoneal Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(580, '363', 28, 'Phenobarbitone', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'DRUGS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(581, '364', 28, 'Phenytoin (Dilantin)', NULL, 500.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'DRUGS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(582, '365', 27, 'Phosphorous (Phosphate) (PO4)', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(583, '808', 27, 'Phosphorous (Phosphate) (PO4) Urine', NULL, 200.00, NULL, 1, NULL, 'Sameday', '24 Hrs Urine/Random Urine', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(584, '367', 28, 'Plasma Renin Level', NULL, 1800.00, NULL, 1, NULL, 'After 2-Weeks', '3 cc Blood In EDTA', 14, 'Plasma Renin Level', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(585, '368', 27, 'Platelet Count', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(586, '370', 28, 'Pleural Fluid For AFB Culture', NULL, 1000.00, NULL, 1, NULL, 'After 6-Weeks', 'Specimen Fluid', 42, 'Pleural Fluid For AFB Culture', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(587, '371', 27, 'Pleural Fluid For AFB Smear', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Pleural Fluid For AFB Smear', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(588, '372', 28, 'Pleural Fluid For Analysis', NULL, 1800.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Pleural Fluid For Analysis', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(589, '373', 28, 'Pleural Fluid For C/S', NULL, 2500.00, NULL, 1, NULL, 'After 3-Days', 'Specimen Fluid', 3, 'Pleural Fluid For C/S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(590, '374', 28, 'Pleural Fluid for Cytology', NULL, 2000.00, NULL, 1, NULL, 'Next Day', 'Specimen Fluid', 1, 'Pleural Fluid for Cytology', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(591, '375', 27, 'Pleural Fluid For Gram Stain', NULL, 1200.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Pleural Fluid For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(592, '376', 27, 'Pleural Fluid For LDH', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Fluid', 0, 'Pleural Fluid For LDH', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(593, '807', 28, 'Pleural Fluid for Malignant Cells', NULL, 1200.00, NULL, 1, NULL, 'Next Day', 'Pleural Fluid', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(594, '377', 28, 'Pleural Fluid For MTB by PCR', NULL, 8000.00, NULL, 1, NULL, 'After 10-Days', 'Specimen Fluid', 10, 'Pleural Fluid For MTB by PCR', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(595, '812', 28, 'Pneumococcal Abs', NULL, 1400.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(596, '814', 28, 'Porphyrin', NULL, 500.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(597, '378', 28, 'Potassium (K)', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(598, '379', 28, 'Potassium (Urine)', NULL, 250.00, NULL, 1, NULL, 'Next Day', 'Random Urine', 1, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(599, '380', 27, 'Pregnancy Test', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(600, '381', 28, 'Pre-Natal Profile', NULL, 3500.00, NULL, 1, NULL, 'After 4-Days', '3-5 cc Clotted Blood/Serum', 4, 'Pre-Natal Profile', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(601, '382', 28, 'Progesterone', NULL, 2500.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(602, '383', 28, 'Prolactin', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT - Prolactin', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(603, '384', 28, 'Protein Electrophoresis', NULL, 5000.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, 'Protein Electrophoresis', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(604, '385', 28, 'Protein-C', NULL, 4500.00, NULL, 1, NULL, 'After 15-Days', 'Citrate Tube (From Lab)', 15, 'Protein-C', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(605, '387', 28, 'Protein-S', NULL, 4500.00, NULL, 1, NULL, 'After 15-Days', 'Citrate Tube (From Lab)', 15, 'Protein-S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(606, '237', 28, 'PSA', NULL, 2500.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'TUMOUR MARKERS REPORT:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(607, '388', 27, 'PT (Prothrombin Time) Factor-II', NULL, 350.00, NULL, 1, NULL, 'Sameday', 'Citrate Tube (From Lab)', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(608, '785', 28, 'PTH (Parathyroid Hormone)', NULL, 2400.00, NULL, 1, NULL, 'After 3-Days', '3-5 cc Clotted Blood/Serum', 3, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(609, '389', 28, 'PUS For AFB Culture', NULL, 2000.00, NULL, 1, NULL, 'After 6-Weeks', 'Pus', 42, 'PUS For AFB Culture', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(610, '390', 27, 'PUS For AFB Smear- Z.N. Stain', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Pus', 0, 'PUS For AFB Smear- Z.N. Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(611, '391', 28, 'PUS \r\n\r\nPUS C / S', NULL, 500.00, NULL, 1, NULL, 'After 72 Hours', 'Pus', 3, 'PUS For C / S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(612, '392', 28, 'PUS For Cytology', NULL, 500.00, NULL, 1, NULL, 'Next Day', 'Pus', 1, 'PUS For Cytology', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(613, '393', 27, 'PUS For Gram Stain', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Pus', 0, 'PUS For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(614, '394', 28, 'PUS for MTB by PCR', NULL, 3000.00, NULL, 1, NULL, 'After 10-Days', 'Pus', 10, 'PUS for MTB by PCR', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(615, '799', 28, 'Pyruvate Level', NULL, 700.00, NULL, 1, NULL, 'After 1 Week', '3-5 cc Clotted Blood/Serum', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(616, '396', 27, 'RA Factor (QN)', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(617, '811', 27, 'RBC Indices Test (HCT,MCV,MCH,MCHC)', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMOTOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(618, '482', 27, 'RBC\'s Count', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(619, '398', 28, 'RBC\'s Morphology', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(620, '794', 27, 'RDW (RDW-CV)', NULL, 300.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMOTOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(621, '399', 28, 'Red Cell Folic Acid', NULL, 1000.00, NULL, 1, NULL, 'After 15-Days', '3 cc Blood In EDTA', 15, 'Red Cell Folic Acid', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(622, '400', 27, 'Reducing Substances (Urine)', NULL, 80.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'Reducing Substances (Urine)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(623, '401', 28, 'Retics Count (Reticulocyte)', NULL, 250.00, NULL, 1, NULL, 'Sameday', '3 cc Blood In EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(624, '397', 28, 'RH Antibodies', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'R.H. Antibodies', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(625, '795', 28, 'Rheketsia Abs', NULL, 700.00, NULL, 1, NULL, 'After 2 Days', '3-5 cc Clotted Blood/Serum', 2, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(626, '402', 28, 'Rota Virus', NULL, 500.00, NULL, 1, NULL, 'After 1-Week', '24 Hours Stool', 7, 'Rota Virus', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(627, '810', 28, 'Rota Virus IgG', NULL, 700.00, NULL, 1, NULL, 'After 3 Days', '3-5 cc Clotted Blood/Serum', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(628, '796', 28, 'Rota Virus IgM', NULL, 700.00, NULL, 1, NULL, 'After 3 Days', '3-5 cc Clotted Blood/Serum', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(629, '404', 28, 'Rubella lgG', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'TORCH PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(630, '405', 28, 'Rubella lgM', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'TORCH PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(631, '409', 27, 'Semen Analysis', NULL, 500.00, NULL, 1, NULL, 'Sameday', 'Specimen Semen', 0, 'SEMEN ANALYSIS REPORT:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(632, '797', 28, 'Semen for AFB C/S', NULL, 2000.00, NULL, 1, NULL, 'After 6 Weeks', 'Semen', 42, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(633, '788', 27, 'Semen for AFB Smear', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Semen', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(634, '410', 28, 'Semen For C/S', NULL, 1000.00, NULL, 1, NULL, 'After 72 Hours', 'Specimen Semen', 3, 'Semen Culture/Sensitivity Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(635, '412', 27, 'Serum Electrolytes (Na,K,Cl,HCO3)', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT-Profile', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(636, '413', 28, 'Serum Oxalate', NULL, 2500.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Serum Oxalate Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(637, '406', 27, 'SGOT (AST)', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(638, '407', 27, 'SGPT (ALT)', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(639, '408', 28, 'SHBG (Sex Hormone Binding Globulin)', NULL, 1100.00, NULL, 1, NULL, 'After 4-Days', '3-5 cc Clotted Blood/Serum', 4, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(640, '766', 28, 'Sinus Swab for C/S', NULL, 500.00, NULL, 1, NULL, 'After 3 Days', 'Sinus Swab', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(641, '415', 28, 'Skin Scraping For Fungus', NULL, 400.00, NULL, 1, NULL, 'Next Day', 'Contact Lab', 1, 'Skin Scraping For Fungus Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(642, '416', 27, 'Sodium (Na)', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(643, '708', 27, 'Sodium (Urine)', NULL, 250.00, NULL, 1, NULL, 'Next Day', '24 Hours Urine/Random Urine', 1, 'SERUM ELECTROLYTES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(644, '426', 28, 'Sputum For AFB C/S', NULL, 800.00, NULL, 1, NULL, 'After 6-Weeks', 'Specimen Sputum', 42, 'Sputum For AFB C / S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(645, '427', 27, 'Sputum For AFB Smear / Z.N.', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Sputum', 0, 'Sputum for AFB Report', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(646, '428', 28, 'Sputum For C/S', NULL, 1200.00, NULL, 1, NULL, 'After 72 Hours', 'Specimen Sputum', 3, 'Sputum For C / S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(647, '429', 28, 'Sputum For Cytology', NULL, 1000.00, NULL, 1, NULL, 'Next Day', 'Specimen Sputum', 1, 'Sputum For Cytology', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(648, '790', 27, 'Sputum for Fungus Smear', NULL, 700.00, NULL, 1, NULL, 'Next Day', 'Sputum', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(649, '430', 27, 'Sputum For Gram Stain', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Sputum', 0, 'Sputum For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL);
INSERT INTO `tests` (`id`, `test_code`, `category_id`, `name`, `short_name`, `price`, `unit`, `is_active`, `test_frequency`, `report_turnaround`, `sample_required`, `after_days`, `report_heading`, `created_at`, `updated_at`, `deleted_at`) VALUES
(650, '431', 28, 'Sputum For Malignant Cells', NULL, 1700.00, NULL, 1, NULL, 'After 2-Days', 'Specimen Sputum', 2, 'Sputum For Malignant Cells', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(651, '432', 28, 'Sputum For MTB by PCR', NULL, 5000.00, NULL, 1, NULL, 'After 10-Days', 'Specimen Sputum', 10, 'Sputum For MTB by PCR', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(652, '433', 28, 'Stool Culture & Sensitivity', NULL, 2400.00, NULL, 1, NULL, 'After 72 hours', 'Specimen Stool', 3, 'STOOL EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(653, '434', 27, 'Stool For C/E', NULL, 1200.00, NULL, 1, NULL, 'Sameday', 'Specimen Stool', 0, 'STOOL (FAECES) COMPLETE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(654, '435', 28, 'Stool For Clostridium Difficile', NULL, 1500.00, NULL, 1, NULL, 'After 5-Days', 'Specimen Stool', 5, 'STOOL EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(655, '436', 28, 'Stool For Fecal FAT', NULL, 700.00, NULL, 1, NULL, 'After 2-Days', 'Specimen Stool', 2, 'STOOL EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(656, '787', 28, 'Stool for H.Pylori Antigen', NULL, 2400.00, NULL, 1, NULL, 'Next Day', 'Stool', 1, 'FAECES REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(657, '437', 27, 'Stool For Occult Blood', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Specimen Stool', 0, 'STOOL EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(658, '438', 27, 'Stool PH & Reducing Substance', NULL, 250.00, NULL, 1, NULL, 'Sameday', 'Specimen Stool', 0, 'STOOL EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(659, '439', 27, 'Sugar 1 Hour ABF', NULL, 250.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(660, '440', 27, 'Sugar 1 Hour After 75 Grams', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(661, '442', 27, 'Sugar 1/2 Hour ABF', NULL, 250.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(662, '443', 27, 'Sugar 1/2 Hrs After 50 Grams', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(663, '444', 27, 'Sugar 1/2 Hrs After 75 Grams', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(664, '445', 27, 'Sugar 1-1/2 Hrs ABF', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(665, '447', 27, 'Sugar 1-1/2 Hrs After 75 Grams', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(667, '449', 27, 'Sugar 2-1/2 Hrs ABF', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(668, '450', 27, 'Sugar 2-Hours ABF', NULL, 200.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(669, '451', 27, 'Sugar 2-Hours After 50 Grams', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(670, '452', 27, 'Sugar 2-Hours After 75 Grams', NULL, 400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(671, '455', 27, 'Sugar 3-Hours ABF', NULL, 50.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(672, '461', 27, 'Sugar After Dinner', NULL, 50.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(673, '462', 27, 'Sugar After Lunch', NULL, 50.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(674, '463', 27, 'Sugar Before Dinner', NULL, 50.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(675, '464', 27, 'Sugar Before Lunch', NULL, 50.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(676, '225', 27, 'Sugar Fasting', NULL, 100.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(677, '465', 27, 'Sugar Random', NULL, 100.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'BLOOD GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(678, '709', 28, 'T3 (Free)', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(679, '467', 28, 'T3 (Tri-Iodoethronine)', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clooted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(680, '468', 28, 'T3 Uptake', NULL, 900.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clooted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(681, '469', 28, 'T3, T4, TSH', NULL, 3000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clooted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(682, '710', 28, 'T4 (Free)', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(683, '470', 28, 'T4 (Throxine)', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clooted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(684, '471', 28, 'Tacrolimus (FK Level)', NULL, 3000.00, NULL, 1, NULL, 'After 2-Weeks', '3 cc Blood In EDTA', 14, 'Tacrolimus', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(685, '472', 28, 'Testosterone', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clooted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(686, '473', 27, 'Throat Swab For AFB Smear/ZN', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Swab', 0, 'Throat Swab For AFB Smear/ZN', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(687, '474', 28, 'Throat Swab For C/S', NULL, 1000.00, NULL, 1, NULL, 'After 72 Hrs', 'Swab', 3, 'Throat Swab For C/S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(688, '475', 27, 'Throat Swab For Gram Stain', NULL, 400.00, NULL, 1, NULL, 'Sameday', 'Swab', 0, 'Throat Swab For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(689, '466', 28, 'TIBC (Total Iron Binding Capacity)', NULL, 1200.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clooted Blood/Serum', 1, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(690, '712', 28, 'Tissue Typing', NULL, 6000.00, NULL, 1, NULL, 'After 15-Days', 'Contact Lab', 15, 'TISSUE TYPING REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(691, '713', 28, 'Tissue Typing (Patient/Donor X-Match)', NULL, 12000.00, NULL, 1, NULL, 'After 15-Days', 'Contact Lab', 15, 'TISSUE TYPING REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(692, '714', 28, 'Tissue Typing (X-Matching)', NULL, 3500.00, NULL, 1, NULL, 'After 15-Days', 'Contact Lab', 15, 'TISSUE TYPING REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(693, '783', 28, 'Tongue Swab for C/S', NULL, 500.00, NULL, 1, NULL, 'After 3 Days', 'Tongue Swab', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(694, '711', 28, 'Torch Profile', NULL, 8000.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'TORCH PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(695, '480', 27, 'Total Lipids', NULL, 700.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(696, '481', 27, 'Total Protein', NULL, 1000.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIVER FUNCTIONS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(697, '483', 28, 'Toxoplasma lgG', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'TORCH PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(698, '484', 28, 'Toxoplasma lgM', NULL, 2000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'TORCH PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(699, '485', 28, 'TPHA (Triponema Pallidium)', NULL, 2400.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(700, '487', 28, 'Transferrin Saturation (Iron)', NULL, 600.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'SPECIAL CHEMISTRY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(701, '488', 27, 'Triglycerides', NULL, 250.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(702, '489', 28, 'Triple Test', NULL, 3500.00, NULL, 1, NULL, 'After 2-Weeks', '3-5 cc Clotted Blood/Serum', 14, 'Triple Test', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(703, '490', 28, 'Troponin-I', NULL, 2500.00, NULL, 1, NULL, 'Next Day', '3 cc Blood In EDTA', 1, 'Troponin-I', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(704, '491', 28, 'Troponin-T', NULL, 2500.00, NULL, 1, NULL, 'Next Day', '3 cc Blood In EDTA', 1, 'MISC. CHEMISTRY:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(705, '492', 28, 'TSH (Thyroid Stimulating Hormone)', NULL, 1000.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(706, '789', 28, 'TT (Thrombin Time)', NULL, 300.00, NULL, 1, NULL, 'After 2 Days', 'Citrate Tube from Lab', 2, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(707, '813', 28, 'Typhidot IgG Secrening', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(708, '767', 28, 'Typhidot IgM Secrening', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(709, '493', 28, 'Typhidot Test', NULL, 700.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(710, '494', 28, 'Unconjugated Estriol', NULL, 950.00, NULL, 1, NULL, 'After 4-Days', '3-5 cc Clotted Blood/Serum', 4, 'Unconjugated Estriol', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(711, '495', 27, 'Urea', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'RENAL FUNCTION REPORT:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(712, '718', 27, 'Urea (Urine)', NULL, 600.00, NULL, 1, NULL, 'Sameday', '24 Hrs Urine / Random', 0, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(713, '793', 27, 'Urea Clearance', NULL, 400.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine', 1, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(714, '498', 27, 'Uric Acid', NULL, 200.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'RENAL FUNCTION REPORT:', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(715, '719', 27, 'Uric Acid (Urine)', NULL, 400.00, NULL, 1, NULL, 'Sameday', '24 Hrs Urine / Random', 0, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(716, '717', 28, 'Urinar Protein Electrophoresis', NULL, 1000.00, NULL, 1, NULL, 'After 10-Days', 'Random Urine', 10, 'Urinar Protein Electrophoresis', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(717, '501', 28, 'Urinary Amino Acid', NULL, 900.00, NULL, 1, NULL, 'After 1-Week', 'Random Urine', 14, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(718, '502', 28, 'Urinary Amphetamines', NULL, 1100.00, NULL, 1, NULL, 'After 10-Days', 'Random Urine', 10, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(719, '504', 28, 'Urinary Benzodiazepine', NULL, 800.00, NULL, 1, NULL, 'After 2-Days', '24 Hrs Urine / Random', 2, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(720, '505', 27, 'Urinary Calcium', NULL, 600.00, NULL, 1, NULL, 'Sameday', '24 Hrs Urine / Random', 0, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(721, '506', 28, 'Urinary Cannabinoids', NULL, 600.00, NULL, 1, NULL, 'After 3-Days', 'Random Urine', 3, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(722, '512', 28, 'Urinary Immunofixation Electrophoresis', NULL, 3000.00, NULL, 1, NULL, 'After 2-Weeks', '24 Hrs Urine / Random', 14, 'Urinary Immunofixation Electrophoresis', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(723, '515', 28, 'Urinary Metachromatic', NULL, 1000.00, NULL, 1, NULL, 'After 10-Days', '24 Hrs Urine / Random', 10, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(724, '516', 28, 'Urinary Mucopoly Saccbindes', NULL, 1000.00, NULL, 1, NULL, 'After 10-Days', '24 Hrs Urine / Random', 10, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(725, '517', 28, 'Urinary Myoglobulin', NULL, 600.00, NULL, 1, NULL, 'After 2-Days', 'Random Urine', 2, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(726, '518', 28, 'Urinary Oxalate', NULL, 800.00, NULL, 1, NULL, 'After 4-Days', '24 Hrs Urine / Random', 4, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(727, '519', 27, 'Urinary Phosphate', NULL, 150.00, NULL, 1, NULL, 'Next Day', 'Random Urine', 1, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(728, '520', 28, 'Urinary Porphyrin', NULL, 300.00, NULL, 1, NULL, 'After 10-Days', 'Random Urine', 10, 'URINARY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(729, '522', 27, 'Urinary Protein', NULL, 150.00, NULL, 1, NULL, 'Next Day', 'Random Urine', 1, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(730, '523', 27, 'Urinary Protein (24 Hrs)', NULL, 500.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine', 1, 'URINARY/RENAL FUNCTION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(731, '528', 27, 'Urine Complete Examination', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE COMPLETE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(732, '835', 27, 'Urine for AFB Smear', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Urine', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(733, '836', 28, 'Urine for Bacterial Count', NULL, 200.00, NULL, 1, NULL, 'After 3-Days', 'Urine', 3, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(734, '715', 27, 'Urine For Bile Pigment', NULL, 100.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(735, '716', 27, 'Urine For Bile Salt', NULL, 100.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(736, '531', 28, 'Urine For C/S', NULL, 1800.00, NULL, 1, NULL, 'After 72 Hours', 'Random Urine', 3, 'URINE CULTURE SENSTIVITY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(737, '536', 28, 'Urine For Hash Metabolites', NULL, 1000.00, NULL, 1, NULL, 'After 2-Days', '24 Hrs Urine / Random', 2, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(738, '537', 27, 'Urine For Heamoglobin', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(739, '548', 27, 'Urine For Ketones', NULL, 250.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(740, '539', 28, 'Urine For Lactate Level', NULL, 1100.00, NULL, 1, NULL, 'After 4-Days', 'Random Urine', 4, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(741, '540', 28, 'Urine For Metanephrines', NULL, 1200.00, NULL, 1, NULL, 'After 10-Days', 'Random Urine', 10, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(742, '542', 28, 'Urine For Opiates', NULL, 800.00, NULL, 1, NULL, 'After 2-Days', 'Random Urine', 2, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(743, '544', 28, 'Urine For Porphobilinogen', NULL, 900.00, NULL, 1, NULL, 'After 4-Days', 'Random Urine', 4, 'URINE EXAMINATION REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(744, '838', 27, 'Urine for Urea Creatinine Ratio', NULL, 600.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine/Random Urine', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(745, '791', 27, 'Urine Protein Creatinine Ratio', NULL, 600.00, NULL, 1, NULL, 'Next Day', '24 Hrs Urine/Random Urine', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(746, '550', 27, 'Urine Sugar', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(747, '554', 27, 'Urine Sugar 1 Hr ABF', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(748, '553', 27, 'Urine Sugar 1/2 Hr ABF', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(749, '555', 27, 'Urine Sugar 1-1/2 Hrs ABF', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(750, '556', 27, 'Urine Sugar 2 Hrs ABF', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(751, '557', 27, 'Urine Sugar 2-1/2 Hr ABF', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(752, '558', 27, 'Urine Sugar 3 Hrs ABF', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(753, '562', 27, 'Urine Sugar After Dinner', NULL, 100.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(754, '560', 27, 'Urine Sugar After Lunch', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(755, '561', 27, 'Urine Sugar Before Dinner', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(756, '559', 27, 'Urine Sugar Before Lunch', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(757, '551', 27, 'Urine Sugar Fasting', NULL, 100.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(758, '552', 27, 'Urine Sugar Random', NULL, 100.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, 'URINE GLUCOSE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(759, '839', 27, 'Urobilinogen', NULL, 150.00, NULL, 1, NULL, 'Sameday', 'Random Urine', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(760, '840', 27, 'Vaginal Smear', NULL, 300.00, NULL, 1, NULL, 'Next Day', 'Vaginal Smear', 1, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(761, '565', 28, 'Valporic Acid (Epival, Epilium)', NULL, 600.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'DRUGS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(762, '566', 28, 'Vancomycin', NULL, 600.00, NULL, 1, NULL, 'Next Day', '3-5 cc Clotted Blood/Serum', 1, 'DRUGS REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(763, '567', 28, 'Varicella Zoster Abs', NULL, 1100.00, NULL, 1, NULL, 'After 1-Week', '3-5 cc Clotted Blood/Serum', 7, 'Varicella Zoster abs', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(764, '563', 27, 'VDRL (RPR)', NULL, 500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'SEROLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(765, '568', 28, 'Vitamin B-12', NULL, 2400.00, NULL, 1, NULL, 'After 2-Days', '3-5 cc Clotted Blood/Serum', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(766, '564', 27, 'VLDL', NULL, 800.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, 'LIPID PROFILE REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(767, '569', 28, 'VMA (Vanillymandellic Acid)', NULL, 700.00, NULL, 1, NULL, 'After 2-Days', '24 Hrs Urine', 2, 'ENDOCRINOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(768, '570', 28, 'Vomitus For Occult Blood', NULL, 100.00, NULL, 1, NULL, 'Next Day', 'Vomit', 1, 'Vomitus For Occult Blood', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(769, '841', 28, 'Warm Agglutination Test', NULL, 700.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(770, '842', 28, 'Warm Antibodies', NULL, 700.00, NULL, 1, NULL, 'After 10-Days', '3-5 cc Clotted Blood/Serum', 10, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(771, '571', 27, 'WBC Count (TLC)', NULL, 350.00, NULL, 1, NULL, 'Sameday', '3cc Blood in EDTA', 0, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(772, '572', 28, 'WBC\'s Morphology', NULL, 350.00, NULL, 1, NULL, 'Next Day', '3cc Blood in EDTA', 1, 'HAEMATOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(773, '843', 27, 'Wet Smear Microscopy', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Any Specimen', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(774, '573', 27, 'Widal Test', NULL, 600.00, NULL, 1, NULL, 'Sameday', '3-5cc Clotted Blood/Serum', 0, 'Widal Test', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(775, '844', 27, 'Worm in Stool', NULL, 300.00, NULL, 1, NULL, 'Sameday', 'Stool', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(776, '574', 28, 'Wound Secretion For C/S', NULL, 500.00, NULL, 1, NULL, 'After 72-Hours', 'Specimen Wound Secretion', 3, 'Wound Secretion For C/S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(777, '575', 27, 'Wound Swab For AFB Smear - ZN', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Swab', 0, 'Wound Swab For AFB Smear - ZN', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(778, '580', 28, 'Wound Swab For C / S', NULL, 500.00, NULL, 1, NULL, 'After 72-Hours', 'Swab', 3, 'Wound Swab For C / S', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(779, '582', 27, 'Wound Swap For Gram Stain', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Swab', 0, 'Wound Swap For Gram Stain', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(780, '583', 28, 'X-Ray', NULL, 200.00, NULL, 1, NULL, 'Sameday', 'Contact Diagnostic Centre', 0, 'X-Ray', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(781, '585', 27, 'Z.N. Staining / AFB Smear', NULL, 1000.00, NULL, 1, NULL, 'Sameday', 'Any Specimen', 0, 'MICROBIOLOGY REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(782, '586', 28, 'Zinc Level', NULL, 3000.00, NULL, 1, NULL, 'After 1-Week', '3-5cc Clotted Blood/Serum', 7, 'Zinc Level', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(783, '587', 28, 'Zinc Level (24 Hrs. Urine)', NULL, 800.00, NULL, 1, NULL, 'After 1-Week', '24 Hour Urine', 7, 'Zinc Level (24 Hrs. Urine)', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(784, '850', 30, 'Anti HDV IgG', NULL, 1600.00, NULL, 1, NULL, NULL, 'Blood', 0, 'HEPATITIS VIROLOGICAL REPORT', '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(786, '864', 30, 'USG', NULL, 300.00, NULL, 1, NULL, 'Daily', NULL, 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(787, '865', 30, 'ECG', NULL, 300.00, NULL, 1, NULL, 'Daily', NULL, 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL),
(5777, '868', 27, 'Dengue (NS1) Screening', NULL, 1500.00, NULL, 1, NULL, 'Sameday', '3-5 cc Clotted Blood/Serum', 0, NULL, '2026-04-05 09:13:53', '2026-04-05 09:13:53', NULL);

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
(27, 'Routine', 'Routine laboratory tests', '2026-04-05 09:13:52', '2026-04-05 09:13:52'),
(28, 'Special', 'Special laboratory tests', '2026-04-05 09:13:52', '2026-04-05 09:13:52'),
(29, 'SERUM', 'SERUM laboratory tests', '2026-04-05 09:13:52', '2026-04-05 09:13:52'),
(30, 'Uncategorized', 'Tests without a category assignment', '2026-04-05 09:13:52', '2026-04-05 09:13:52');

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
  `male_range` varchar(150) DEFAULT NULL,
  `female_range` varchar(150) DEFAULT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `default_result` varchar(255) DEFAULT NULL,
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

INSERT INTO `test_components` (`id`, `test_id`, `component_name`, `unit`, `normal_range`, `male_range`, `female_range`, `options`, `default_result`, `methodology`, `normal_range_min`, `normal_range_max`, `child_min`, `child_max`, `male_min`, `male_max`, `female_min`, `female_max`, `sort_order`, `created_at`, `updated_at`) VALUES
(3421, 101, 'Dengue (IgM)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3422, 284, 'CPK', 'U/I', '0 - 196', 'Upto 196', 'Upto - 196', NULL, NULL, NULL, 0.00, 196.00, NULL, NULL, 0.00, 196.00, 0.00, 196.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3423, 284, 'CKMB', 'U/I', '0 - 25', '0  -  25', '0 - 25', NULL, NULL, NULL, 0.00, 25.00, NULL, NULL, 0.00, 25.00, 0.00, 25.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3424, 284, 'AST (SGOT)', 'U/I', '5 - 38', '5 - 38', '5 - 32', NULL, NULL, NULL, 5.00, 38.00, NULL, NULL, 5.00, 38.00, 5.00, 32.00, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3425, 284, 'LDH', 'U/I', '225 - 450', '225 - 450', '225 - 450', NULL, NULL, NULL, 225.00, 450.00, NULL, NULL, 225.00, 450.00, 225.00, 450.00, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3426, 284, 'Alpha MBDH', 'U/I', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3427, 731, 'Color', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Yellow', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3428, 731, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3429, 731, 'Deposit', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3430, 731, 'Sp. Gravity', NULL, NULL, NULL, NULL, NULL, '1.020', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3431, 731, 'pH', NULL, NULL, NULL, NULL, NULL, '5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3432, 731, 'Glucose', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3433, 731, 'Protein', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3434, 731, 'Ketone', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3435, 731, 'Urobilinogen', NULL, NULL, NULL, NULL, NULL, 'Normal', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3436, 731, 'Bilirubin', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3437, 731, 'Blood', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3438, 731, 'Leucocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3439, 731, 'Pus Cells', '/HPF', NULL, NULL, NULL, NULL, '0 - 1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3440, 731, 'Epithelial Cell', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3441, 731, 'RBC', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3442, 731, 'Crystals', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3443, 731, 'Casts', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3444, 731, 'Amorphous', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3445, 731, 'Yeast Cells', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3446, 731, 'Spermatozoa', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3447, 239, 'Haemoglobin', 'g/dl', '13 - 18', '13 - 18', '11.5 - 16.0', NULL, NULL, NULL, 13.00, 18.00, NULL, NULL, 13.00, 18.00, 11.50, 16.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3448, 239, 'WBC (TLC)', 'x10  /uL', '4 - 11', '4 - 11', '4 - 11', NULL, NULL, NULL, 4.00, 11.00, NULL, NULL, 4.00, 11.00, 4.00, 11.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3449, 239, 'Total RBC', 'x10  /uL', '4.5 - 6.5', '4.5 - 6.5', '4.0 - 5.5', NULL, NULL, NULL, 4.50, 6.50, NULL, NULL, 4.50, 6.50, 4.00, 5.50, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3450, 239, 'MCV', 'fL', '80 - 96', '80 - 96', '76 - 96', NULL, NULL, NULL, 80.00, 96.00, NULL, NULL, 80.00, 96.00, 76.00, 96.00, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3451, 239, 'RDW %', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3452, 239, 'HCT (PVC)', '%', '38 - 52', '38 - 52', '36 - 46', NULL, NULL, NULL, 38.00, 52.00, NULL, NULL, 38.00, 52.00, 36.00, 46.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3453, 239, 'Platelets', 'x10  /uL', '150 - 450', '150 - 450', '150 - 450', NULL, NULL, NULL, 150.00, 450.00, NULL, NULL, 150.00, 450.00, 150.00, 450.00, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3454, 239, 'MPV', 'um    .', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3455, 239, 'MCH', '%', '27 - 32', '27 - 32', '27 - 32', NULL, NULL, NULL, 27.00, 32.00, NULL, NULL, 27.00, 32.00, 27.00, 32.00, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3456, 239, 'MCHC', '%', '30 - 35', '30 - 35', '30 - 35', NULL, NULL, NULL, 30.00, 35.00, NULL, NULL, 30.00, 35.00, 30.00, 35.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3457, 731, 'Bacteria', '/HPF', NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3458, 523, 'Bilirubin Total', 'mg/dl', '0.2 - 1.1', '0.2 - 1.1', '0.2 - 1.1', NULL, NULL, NULL, 0.20, 1.10, NULL, NULL, 0.20, 1.10, 0.20, 1.10, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3459, 523, 'Bilirubin Direct', 'mg/dl', '0.1 - 0.7', '0.1 - 0.70', '0.1 - 0.70', NULL, NULL, NULL, 0.10, 0.70, NULL, NULL, 0.10, 0.70, 0.10, 0.70, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3460, 523, 'Bilirubin Indirect', 'mg/dl', '0.1 - 0.4', '0.1 - 0.40', '0.1 - 0.40', NULL, NULL, NULL, 0.10, 0.40, NULL, NULL, 0.10, 0.40, 0.10, 0.40, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3461, 523, 'SGPT (ALT)', 'U/L', '5 - 42', '5 - 42', '5 - 42', NULL, NULL, NULL, 5.00, 42.00, NULL, NULL, 5.00, 42.00, 5.00, 42.00, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3462, 523, 'SGOT (AST)', 'U/L', '5 - 40', '5 - 40', '5 - 40', NULL, NULL, NULL, 5.00, 40.00, NULL, NULL, 5.00, 40.00, 5.00, 40.00, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3463, 523, 'Alkaline Phasphatase', 'U/L', '65 - 306', '65 - 306', '65 - 306', NULL, NULL, NULL, 65.00, 306.00, NULL, NULL, 65.00, 306.00, 65.00, 306.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3464, 523, 'Gamma G.T.', 'U/L', '7 - 32', '7 - 32', '7 - 32', NULL, NULL, NULL, 7.00, 32.00, NULL, NULL, 7.00, 32.00, 7.00, 32.00, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3465, 523, 'Total Proteins', 'g/dl', '6.4 - 8.3', '6.4 - 8.3', '6.4 - 8.3', NULL, NULL, NULL, 6.40, 8.30, NULL, NULL, 6.40, 8.30, 6.40, 8.30, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3466, 523, 'Albumin', 'g/dl', '3.4 - 5.4', '3.4 - 5.4', '3.4 - 5.4', NULL, NULL, NULL, 3.40, 5.40, NULL, NULL, 3.40, 5.40, 3.40, 5.40, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3467, 449, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3468, 448, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3469, 448, '- DNA Extraction', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3470, 448, '- Nested PCR', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3471, 451, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3472, 464, 'Anti HIV-1, 2', '1.10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3473, 521, 'Cholesterol', 'mg/dl', '0 - 200', 'Less than: 200 (Expected)\r\nMore than: 220 (Suspected)\r\nMore than 260 (Elevated)', 'Less than: 200 (Expected)\r\nMore than: 220 (Suspected)\r\nMore than 260 (Elevated)', NULL, NULL, NULL, 0.00, 200.00, NULL, NULL, 0.00, 200.00, 0.00, 200.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3474, 521, 'Triglycerides', 'mg/dl', '50 - 150', '50 - 150', '50 - 150', NULL, NULL, NULL, 50.00, 150.00, NULL, NULL, 50.00, 150.00, 50.00, 150.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3475, 521, 'HDL Cholestrol', 'mg/dl', '35 - 45', '35 -45', '35 - 60', NULL, NULL, NULL, 35.00, 45.00, NULL, NULL, 35.00, 45.00, 35.00, 60.00, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3476, 653, 'Appearance', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3477, 653, 'Mucous', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3478, 653, 'Consistency', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3479, 653, 'Blood', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3480, 653, 'Occult Blood', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3481, 653, 'pH', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3482, 653, 'Reducing Sub', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3483, 653, 'Trypsin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3484, 653, 'Pus Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3485, 653, 'RBC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3486, 653, 'Mucous (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3487, 653, 'Vegetative', NULL, NULL, NULL, NULL, NULL, 'Not Found', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3488, 653, 'Ova', NULL, NULL, NULL, NULL, NULL, 'Not Found', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3489, 676, 'Fasting', 'mg/dl', '60 - 120', '60 - 120', '60 - 120', NULL, NULL, NULL, 60.00, 120.00, NULL, NULL, 60.00, 120.00, 60.00, 120.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3490, 675, 'Before Lunch', 'mg/dl', '70 - 160', '70 - 160', '70 - 160', NULL, NULL, NULL, 70.00, 160.00, NULL, NULL, 70.00, 160.00, 70.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3491, 653, 'Cysts', NULL, NULL, NULL, NULL, NULL, 'Not Found', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3492, 661, '1/2 Hour ABF', 'mg/dl', '0 - 130', 'Upto: 130', 'Upto: 130', NULL, NULL, NULL, 0.00, 130.00, NULL, NULL, 0.00, 130.00, 0.00, 130.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3493, 664, '1-1/2 Hrs ABF', 'mg/dl', '0 - 150', 'Upto: 150.00', 'Upto: 150', NULL, NULL, NULL, 0.00, 150.00, NULL, NULL, 0.00, 150.00, 0.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3494, 674, 'Before Dinner', 'mg/dl', '70 - 160', '70 - 160', '70 - 160', NULL, NULL, NULL, 70.00, 160.00, NULL, NULL, 70.00, 160.00, 70.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3495, 672, 'After Dinner', 'mg/dl', '70 - 160', '70 - 160', '70 - 160', NULL, NULL, NULL, 70.00, 160.00, NULL, NULL, 70.00, 160.00, 70.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3496, 673, 'After Lunch', 'mg/dl', '70 - 160', '70 - 160', '70 - 160', NULL, NULL, NULL, 70.00, 160.00, NULL, NULL, 70.00, 160.00, 70.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3497, 250, 'Urea', 'mg/dl', '10 - 50', '10 - 50', '10 - 50', NULL, NULL, NULL, 10.00, 50.00, NULL, NULL, 10.00, 50.00, 10.00, 50.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3498, 250, 'Creatinine', 'mg/dl', '0.5 - 1.2', '0.5 - 1.2', '0.5 - 1.1', NULL, NULL, NULL, 0.50, 1.20, NULL, NULL, 0.50, 1.20, 0.50, 1.10, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3499, 250, 'GFR', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3500, 677, 'Glucose Random', 'mg/dl', '0 - 160', 'Upto: 160', 'Upto: 160', NULL, NULL, NULL, 0.00, 160.00, NULL, NULL, 0.00, 160.00, 0.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3501, 451, 'Interpretation (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3502, 460, 'Anti HAV lgG', '2.02', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3503, 460, 'Anti HAV lgM', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3504, 460, 'HBsAg', '0.250', NULL, NULL, NULL, '[\"Negative\",\"Positive\",\"Equivocal\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3505, 460, 'Anti HBs', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3506, 460, 'Anti HBc lgG', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3507, 460, 'Anti HBc lgM', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3508, 460, 'HBe Ag', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3509, 460, 'Anti HBe', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3510, 460, 'Anti HCV', '0.300', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3511, 460, 'Anti HDV lgM', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3512, 305, 'Direct', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3513, 306, 'Indirect', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3514, 247, 'Blood Group', NULL, NULL, NULL, NULL, '[\"A Positive\",\"A Negative\",\"B Positive\",\"B Negative\",\"AB Positive\",\"AB Negative\",\"O Positive\",\"O Negative\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3515, 247, 'Rh Factor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3516, 599, 'Pregnancy Test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3517, 449, 'Standard Gel Method', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3518, 452, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3519, 452, '- RNA Extraction', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3520, 452, '- Nested PCR', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3521, 276, 'Calcium (Ca+)', 'mg/dl', '8.5 - 10.5', '8.5 - 10.5', '8.5 - 10.5', NULL, NULL, NULL, 8.50, 10.50, NULL, NULL, 8.50, 10.50, 8.50, 10.50, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3522, 635, 'Sodium (Na+)', 'mmol/L', '135 - 155', '135 - 155', '135 - 155', NULL, NULL, NULL, 135.00, 155.00, NULL, NULL, 135.00, 155.00, 135.00, 155.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3523, 635, 'Potassium (K+}', 'mmol/L', '3.4 - 5.5', '3.4 - 5.5', '3.4 - 5.5', NULL, NULL, NULL, 3.40, 5.50, NULL, NULL, 3.40, 5.50, 3.40, 5.50, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3524, 635, 'Chloride (Cl-)', 'mg/dl', '92 - 108', '92 - 108', '92 - 108', NULL, NULL, NULL, 92.00, 108.00, NULL, NULL, 92.00, 108.00, 92.00, 108.00, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3525, 635, 'Bicorbonate (HCO3)', 'mmol/L', '24 - 30', '24 - 30', '24 - 30', NULL, NULL, NULL, 24.00, 30.00, NULL, NULL, 24.00, 30.00, 24.00, 30.00, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3526, 731, 'Mucous', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3527, 731, 'Msc.', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 23, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3528, 720, 'Calcium', 'mg/24 Hrs', '100 - 249', '100 - 249', '100 - 249', NULL, NULL, NULL, 100.00, 249.00, NULL, NULL, 100.00, 249.00, 100.00, 249.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3529, 711, 'Urea', 'mg/dl', '10 - 50', '10 - 50', '10 - 50', NULL, NULL, NULL, 10.00, 50.00, NULL, NULL, 10.00, 50.00, 10.00, 50.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3530, 727, 'Phosphate', 'gm/24 Hrs', '0.7 - 1.5', '0.7 - 1.5', '0.7 - 1.5', NULL, NULL, NULL, 0.70, 1.50, NULL, NULL, 0.70, 1.50, 0.70, 1.50, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3531, 729, 'Urinary Protein (Spot)', 'mg/dl', '0 - 15', '0.0 - 15.0', '0.0 - 15.0', NULL, NULL, NULL, 0.00, 15.00, NULL, NULL, 0.00, 15.00, 0.00, 15.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3532, 441, 'Haemoglobin', 'g/dl', '13 - 18', '13 - 18', '11.5 - 16.0', NULL, NULL, NULL, 13.00, 18.00, NULL, NULL, 13.00, 18.00, 11.50, 16.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3533, 376, 'ESR', 'mm/1st Hour', '1 - 10', '1 - 10', '1 - 20', NULL, NULL, NULL, 1.00, 10.00, NULL, NULL, 1.00, 10.00, 1.00, 20.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3534, 618, 'RBC', 'x10  /uL', '4.5 - 6.5', '4.5 - 6.5', '3.8 - 5.8', NULL, NULL, NULL, 4.50, 6.50, NULL, NULL, 4.50, 6.50, 3.80, 5.80, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3535, 532, 'MCV', 'fL', '76 - 96', '76 - 96', '76 - 96', NULL, NULL, NULL, 76.00, 96.00, NULL, NULL, 76.00, 96.00, 76.00, 96.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3536, 585, 'Platelets', 'x10  /uL', '150 - 450', '150 - 450', '150 - 450', NULL, NULL, NULL, 150.00, 450.00, NULL, NULL, 150.00, 450.00, 150.00, 450.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3537, 530, 'MCH', 'pg', '27 - 32', '27 - 32', '27 - 32', NULL, NULL, NULL, 27.00, 32.00, NULL, NULL, 27.00, 32.00, 27.00, 32.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3538, 531, 'MCHC', 'g/dl', '30 - 35', '30 - 35', '30 - 35', NULL, NULL, NULL, 30.00, 35.00, NULL, NULL, 30.00, 35.00, 30.00, 35.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3539, 375, 'Eosinophils Count', 'x10   /uL', '1 - 6', '1 - 6', '1 - 6', NULL, NULL, NULL, 1.00, 6.00, NULL, NULL, 1.00, 6.00, 1.00, 6.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3540, 237, 'Bleeding Time', 'Minute / Seconds', '2 - 7', '2 - 7', '2 - 7', NULL, NULL, NULL, 2.00, 7.00, NULL, NULL, 2.00, 7.00, 2.00, 7.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3541, 300, 'Clotting Time', 'Minutes / Seconds.', '5 - 11', '5 - 11', '5 - 11', NULL, NULL, NULL, 5.00, 11.00, NULL, NULL, 5.00, 11.00, 5.00, 11.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3542, 401, 'Fibrinogen', 'mg/dl', '200 - 400', '200 - 400', '200 - 400', NULL, NULL, NULL, 200.00, 400.00, NULL, NULL, 200.00, 400.00, 200.00, 400.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3543, 383, 'FDPs', 'ug/ml', '0 - 5', 'Less Than:  5', 'Less Than:  5', NULL, NULL, NULL, 0.00, 5.00, NULL, NULL, 0.00, 5.00, 0.00, 5.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3544, 527, 'Malarial Parasite', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3545, 581, 'Phenytoin (Dilantin)', 'ug/ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3546, 580, 'Phenobarbitone', 'ug/ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3547, 752, '3-Hours ABF', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3548, 362, 'Digoxin', 'ug/ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3549, 283, 'Carbamazepine (Tegretol)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3550, 439, 'Anti HAV lgG', NULL, '0.105', '0.105', '0.105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3551, 440, 'Anti HAV lgM', '0.105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3552, 447, 'HBsAg', NULL, NULL, NULL, NULL, '[\"Negative\",\"Positive\",\"Equivocal\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3553, 164, 'Anti HBs', '10.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3554, 161, 'Anti HBc lgG', '1.500', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3555, 162, 'Anti HBc lgM', '0.280', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3556, 445, 'HBeAg', '0.200', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3557, 163, 'Anti HBe', NULL, 'Cut Off Value: 1.000', 'Cut Off Value: 1.000', 'Cut Off Value: 1.000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3558, 165, 'Anti HCV', NULL, 'Non Reactive:  < 0.10\r\nEquivocal: 0.10 - 0.40\r\nReactive:  >= 0.50\r\n.\r\n.', 'Non Reactive:  < 0.10\r\nEquivocal: 0.10 - 0.40\r\nReactive:  >= 0.50\r\n.\r\n.', 'Non Reactive:  < 0.10\r\nEquivocal: 0.10 - 0.40\r\nReactive:  >= 0.50\r\n.\r\n.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3559, 679, 'T3', 'nmol/L', '0.9 - 3', '0.9 - 3.0', '0.9 - 3.0', NULL, NULL, NULL, 0.90, 3.00, NULL, NULL, 0.90, 3.00, 0.90, 3.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3560, 683, 'T4 (Throxine)', 'nmol/L', '65 - 175', '65.0 - 175.0', '65.0 - 175.0', NULL, NULL, NULL, 65.00, 175.00, NULL, NULL, 65.00, 175.00, 65.00, 175.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3561, 705, 'TSH', 'mIU/L', '0.2 - 4', '0.2 - 4.0', '0.2 - 4.0', NULL, NULL, NULL, 0.20, 4.00, NULL, NULL, 0.20, 4.00, 0.20, 4.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3562, 407, 'Free T-3', 'Pmol/L', '2.5 - 5.8', '2.5 - 5.8', '2.5 - 5.8', NULL, NULL, NULL, 2.50, 5.80, NULL, NULL, 2.50, 5.80, 2.50, 5.80, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3563, 408, 'Free T-4 (Thyroxine)', 'Pmol/L', '11.5 - 23', '11.5 - 23.0', '11.5 - 23.0', NULL, NULL, NULL, 11.50, 23.00, NULL, NULL, 11.50, 23.00, 11.50, 23.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3564, 230, 'Bilirubin (Total)', 'mg/dl', '0.2 - 1.1', '0.2 - 1.1', '0.2 - 1.1', NULL, NULL, NULL, 0.20, 1.10, NULL, NULL, 0.20, 1.10, 0.20, 1.10, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3565, 228, 'Bilirubin (Direct)', 'mg/dl', '0.1 - 0.4', '0.1 - 0.4', '0.1 - 0.4', NULL, NULL, NULL, 0.10, 0.40, NULL, NULL, 0.10, 0.40, 0.10, 0.40, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3566, 229, 'Bilirubin (Indirect)', 'mg/dl', '0.1 - 0.4', '0.1 - 0.4', '0.1 - 0.4', NULL, NULL, NULL, 0.10, 0.40, NULL, NULL, 0.10, 0.40, 0.10, 0.40, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3567, 638, 'SGPT (ALT)', 'U/L', '5 - 42', '05 - 42', '05 - 42', NULL, NULL, NULL, 5.00, 42.00, NULL, NULL, 5.00, 42.00, 5.00, 42.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3568, 637, 'SGOT (AST)', 'U/L', '5 - 40', '05 - 40', '05 - 40', NULL, NULL, NULL, 5.00, 40.00, NULL, NULL, 5.00, 40.00, 5.00, 40.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3569, 123, 'Alkaline Phosphate', 'U/L', '0 - 150', 'UP TO 150', 'UP TO 150', NULL, NULL, NULL, 0.00, 150.00, NULL, NULL, 0.00, 150.00, 0.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3570, 419, 'Gamma GT', 'U/l', '10 - 50', '10.0 - 50.0', '10.0 - 50.0', NULL, NULL, NULL, 10.00, 50.00, NULL, NULL, 10.00, 50.00, 10.00, 50.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3571, 696, 'Total Protein', 'g/dl', '8.4 - 8.3', '8.4 - 8.3', '8.4 - 8.3', NULL, NULL, NULL, 8.40, 8.30, NULL, NULL, 8.40, 8.30, 8.40, 8.30, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3572, 118, 'Albumin', 'g/dl', '3.8 - 4.8', '3.8 - 4.8', '3.8 - 4.8', NULL, NULL, NULL, 3.80, 4.80, NULL, NULL, 3.80, 4.80, 3.80, 4.80, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3573, 428, 'Globulin', 'g/dl', '3.4 - 4.8', '3.4 - 4.8', '3.4 - 4.8', NULL, NULL, NULL, 3.40, 4.80, NULL, NULL, 3.40, 4.80, 3.40, 4.80, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3574, 446, 'HBsAg', NULL, 'Non Reactive:  < 0.8\r\nEquivocal: 0.8 - 0.9\r\nReactive:  >= 1.0', 'Non Reactive:  < 0.8\r\nEquivocal: 0.8 - 0.9\r\nReactive:  >= 1.0', 'Non Reactive:  < 0.8\r\nEquivocal: 0.8 - 0.9\r\nReactive:  >= 1.0', '[\"Negative\",\"Positive\",\"Equivocal\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3575, 167, 'Anti HCV', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3576, 267, 'BUN', 'mg/dl', '8 - 25', '8 - 25', '8 - 25', NULL, NULL, NULL, 8.00, 25.00, NULL, NULL, 8.00, 25.00, 8.00, 25.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3577, 319, 'Creatinine Clearance', 'ml/min', '95 - 160', '95 - 160', '95 - 160', NULL, NULL, NULL, 95.00, 160.00, NULL, NULL, 95.00, 160.00, 95.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3578, 736, 'Urine Culture senstivity', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3579, 737, 'Hash Metabolites', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3580, 738, 'Heamoglobin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3581, 740, 'Lactate Level', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3582, 741, 'Metanephrines', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3583, 742, 'Opiates', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3584, 743, 'Porphobilinogen', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3585, 739, 'Ketones', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3586, 659, '1 Hour ABF', 'mg/dl', '0 - 140', 'Upto: 140', 'Upto: 140', NULL, NULL, NULL, 0.00, 140.00, NULL, NULL, 0.00, 140.00, 0.00, 140.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3587, 660, '1 Hour after 75 Gms', 'mg/dl', '0 - 140', 'Upto: 140', 'Upto: 140', NULL, NULL, NULL, 0.00, 140.00, NULL, NULL, 0.00, 140.00, 0.00, 140.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3588, 662, '1/2 Hrs ABF after 50 Gms', 'mg/dl', '0 - 130', 'Upto: 130', 'Upto: 130', NULL, NULL, NULL, 0.00, 130.00, NULL, NULL, 0.00, 130.00, 0.00, 130.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3589, 663, '1/2 Hrs after 75 Gms', 'mg/dl', '0 - 130', 'Upto: 130', 'Upto: 130', NULL, NULL, NULL, 0.00, 130.00, NULL, NULL, 0.00, 130.00, 0.00, 130.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3590, 665, '1-1/2 Hrs after 75 Gms', 'mg/dl', '0 - 150', 'Upto: 150', 'Upto: 150', NULL, NULL, NULL, 0.00, 150.00, NULL, NULL, 0.00, 150.00, 0.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3591, 667, '2-1/2 Hrs ABF', 'mg/dl', '0 - 170', 'Upto: 170', 'Upto: 170', NULL, NULL, NULL, 0.00, 170.00, NULL, NULL, 0.00, 170.00, 0.00, 170.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3592, 668, '2-Hrs ABF', 'mg/dl', '0 - 160', 'Upto: 160', 'Upto: 160', NULL, NULL, NULL, 0.00, 160.00, NULL, NULL, 0.00, 160.00, 0.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3593, 669, '2-Hrs after 50 Gms', 'mg/dl', '0 - 160', 'Upto: 160', 'Upto: 160', NULL, NULL, NULL, 0.00, 160.00, NULL, NULL, 0.00, 160.00, 0.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3594, 670, '2-Hrs after 75 Gms', 'mg/dl', '0 - 160', 'Upto: 160', 'Upto: 160', NULL, NULL, NULL, 0.00, 160.00, NULL, NULL, 0.00, 160.00, 0.00, 160.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3595, 671, '3-Hrs ABF', 'mg/dl', '0 - 180', 'Upto: 180', 'Upto: 180', NULL, NULL, NULL, 0.00, 180.00, NULL, NULL, 0.00, 180.00, 0.00, 180.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3596, 757, 'Fasting', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3597, 758, 'Random', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3598, 748, '1/2 Hour ABF', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3599, 747, '1 Hour ABF', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3600, 749, '1-1/2 Hrs ABF', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3601, 750, '2 Hours ABF', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3602, 751, '2-1/2 Hours ABF', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3603, 756, 'Before Lunch', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3604, 754, 'After Lunch', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3605, 755, 'Before Dinner', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3606, 753, 'After Dinner', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3607, 761, 'Valporic Acid (Epival)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3608, 465, 'HIV (Aids)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3609, 642, 'Sodium (Na+)', 'mmol/L', '135 - 155', '135 - 155', '135 - 155', NULL, NULL, NULL, 135.00, 155.00, NULL, NULL, 135.00, 155.00, 135.00, 155.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3610, 597, 'Potassium (K+)', 'mmol/L', '3.5 - 5.5', '3.5 - 5.5', '3.5 - 5.5', NULL, NULL, NULL, 3.50, 5.50, NULL, NULL, 3.50, 5.50, 3.50, 5.50, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3611, 295, 'Chloride (Cl-)', 'mmol/L', '92 - 108', '92 - 108', '92 - 108', NULL, NULL, NULL, 92.00, 108.00, NULL, NULL, 92.00, 108.00, 92.00, 108.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3612, 224, 'Bicarbonate (HCO3)', 'mmol/L', '24 - 30', '24 - 30', '24 - 30', NULL, NULL, NULL, 24.00, 30.00, NULL, NULL, 24.00, 30.00, 24.00, 30.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3613, 525, 'Magnesium', 'mg/dl', '2.5 - 5', '2.5 - 5.0', '2.5 - 5.0', NULL, NULL, NULL, 2.50, 5.00, NULL, NULL, 2.50, 5.00, 2.50, 5.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3614, 307, 'Copper', 'ug/dl', '80 - 140\r\n- New Borns: 12.0 to 67.0 \r\n- Children upto 10 Years: 30 to 150', '80 - 140\r\n- New Borns: 12.0 to 67.0 \r\n- Children upto 10 Years: 30 to 150', '80 - 155\r\n- New Borns: 12.0 to 67.0\r\n- Children upto 10 Years: 30 to 150', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3615, 130, 'Ammonia (NH3)', 'umol/L', '11.2 - 48.2', '11.2 - 48.2', '11.2 - 48.2', NULL, NULL, NULL, 11.20, 48.20, NULL, NULL, 11.20, 48.20, 11.20, 48.20, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3616, 522, 'Lithium (Li)', 'mmol/L', '- Therapeutic Range: 0.6 to 1.2\r\n- Toxic: More than 2.0', '- Therapeutic Range: 0.6 to 1.2\r\n- Toxic: More than 2.0', '- Therapeutic Range: 0.6 to 1.2\r\n- Toxic: More than 2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3617, 125, 'ALPHA Feto-Protein', 'IU/ml', '0.46 - 6.41', '0.46 - 6.41', '0.46 - 6.41', NULL, NULL, NULL, 0.46, 6.41, NULL, NULL, 0.46, 6.41, 0.46, 6.41, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3618, 287, 'CEA', 'ng/ml', 'Smoker: <5.0\r\nNon Smoker: < 2.5', 'Smoker: <5.0\r\nNon Smoker: < 2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3619, 271, 'CA 125', 'U/ml', '0 - 35', '< 35', '< 35', NULL, NULL, NULL, 0.00, 35.00, NULL, NULL, 0.00, 35.00, 0.00, 35.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3620, 223, 'Beta HCG', 'IU/L', '(See Below)\r\n.\r\n.', '(See Below)\r\n.\r\n.', '(See Below)\r\n.\r\n.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3621, 606, 'PSA', 'ng/ml', '0 - 4', 'Less than: 4.0', 'Less than: 4.0', NULL, NULL, NULL, 0.00, 4.00, NULL, NULL, 0.00, 4.00, 0.00, 4.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3622, 273, 'CA 19-9', 'U/ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3623, 272, 'CA 15-3', 'U/ml', '7.6 - 53', '7.6 - 53.0', '7.6 - 53.0', NULL, NULL, NULL, 7.60, 53.00, NULL, NULL, 7.60, 53.00, 7.60, 53.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3624, 529, 'MCA', 'U/ml', '1 - 10', '1 - 10', '1 - 10', NULL, NULL, NULL, 1.00, 10.00, NULL, NULL, 1.00, 10.00, 1.00, 10.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3625, 681, 'T3', 'nmol/L', '0.9 - 3', '0.9 - 3.0', '0.9 - 3.0', NULL, NULL, NULL, 0.90, 3.00, NULL, NULL, 0.90, 3.00, 0.90, 3.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3626, 681, 'T4', 'nmol/L', '65 - 175', '65.0 - 175.0', '65.0 - 175.0', NULL, NULL, NULL, 65.00, 175.00, NULL, NULL, 65.00, 175.00, 65.00, 175.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3627, 681, 'TSH', 'mlU/L', '0.2 - 4', '0.2 - 4.0', '0.2 - 4.0', NULL, NULL, NULL, 0.20, 4.00, NULL, NULL, 0.20, 4.00, 0.20, 4.00, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3628, 519, 'LH', 'IU/L', '(See Below)\r\n.\r\n.', '(See Below)\r\n.\r\n.', '(See Below)\r\n.\r\n.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3629, 412, 'FSH', 'IU/L', '(See Below)\r\n.\r\n.', '(See Below)\r\n.\r\n.', '(See Below)\r\n.\r\n.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3630, 602, 'Prolactin', 'ng/ml', '1 - 18', '1.0 - 18.0', 'See Below\r\n.\r\n.', NULL, NULL, NULL, 1.00, 18.00, NULL, NULL, 1.00, 18.00, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3631, 601, 'Progesterone', 'ng/ml', '0.13 - 1.26', '0.13 - 1.26', '- Folicular Phase: 0.06 - 1.26\r\n- Ovulatory Peak: 0.08 - 1.20\r\n- Luteal Phase: 2.5 - 25.0\r\n- Postmenopausal: 0.06 - 1.6\r\n.', NULL, NULL, NULL, 0.13, 1.26, NULL, NULL, 0.13, 1.26, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3632, 685, 'Testosterone', 'ng/ml', '3 - 12', '3.0 - 12.0', '0.07 - 0.65', NULL, NULL, NULL, 3.00, 12.00, NULL, NULL, 3.00, 12.00, 0.07, 0.65, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3633, 404, 'Folic Acid (Folate)', 'ng/ml', '3.6 - 22.4', '3.6 - 22.4', '3.6 - 22.4', NULL, NULL, NULL, 3.60, 22.40, NULL, NULL, 3.60, 22.40, 3.60, 22.40, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3634, 310, 'Cortisol (AM)', 'ug/dl', '3 - 16', '3.0 - 16.0', '3.0 - 16.0', NULL, NULL, NULL, 3.00, 16.00, NULL, NULL, 3.00, 16.00, 3.00, 16.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3635, 311, 'Cortisol (PM)', 'ug/dl', '3 - 16', '3.0 - 16.0', '3.0 - 16.0', NULL, NULL, NULL, 3.00, 16.00, NULL, NULL, 3.00, 16.00, 3.00, 16.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3636, 313, 'Cortisol (Urine 24 Hours)', 'ug/24 Hrs', '42 - 218', '42 - 218', '42 - 218', NULL, NULL, NULL, 42.00, 218.00, NULL, NULL, 42.00, 218.00, 42.00, 218.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3637, 426, 'Growth Hormone', 'mlU/L', '0 - 20', 'Upto: 20', 'Upto: 20', NULL, NULL, NULL, 0.00, 20.00, NULL, NULL, 0.00, 20.00, 0.00, 20.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3638, 480, 'Insulin', 'ulU/ml', '2.5 - 23', '2.5 - 23.0', '2.5 - 23.0', NULL, NULL, NULL, 2.50, 23.00, NULL, NULL, 2.50, 23.00, 2.50, 23.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3639, 767, 'VMA (24 Hrs Urine)', 'mg/24 Hrs', '2 - 8', '2.0 - 8.0', '2.0 - 8.0', NULL, NULL, NULL, 2.00, 8.00, NULL, NULL, 2.00, 8.00, 2.00, 8.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3640, 378, 'Estradiol', 'pg/ml', NULL, NULL, '- Middle folicular phase: 60 - 300\r\n- Preovulatory phase: 124 - 470\r\n- Middle luteal phase: 80 - 275\r\n- Postmenopausal women: Upto 85\r\n.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3641, 115, 'ACTH', 'pg/ml', '0 - 50', 'Upto: 50', 'Upto: 50', NULL, NULL, NULL, 0.00, 50.00, NULL, NULL, 0.00, 50.00, 0.00, 50.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3642, 360, 'DHEA-SO4', 'ug/ml', '80 - 560', '80 - 560', '35 - 430', NULL, NULL, NULL, 80.00, 560.00, NULL, NULL, 80.00, 560.00, 35.00, 430.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3643, 314, 'C-Peptide Level', 'ng/ml', '0 - 3.2', '0 - 3.2', '0 - 3.2', NULL, NULL, NULL, 0.00, 3.20, NULL, NULL, 0.00, 3.20, 0.00, 3.20, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3644, 695, 'Total Lipids', 'mg/dl', '450 - 1000', '450 - 1000', '450  - 1000', NULL, NULL, NULL, 450.00, 1000.00, NULL, NULL, 450.00, 1000.00, 450.00, 1000.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3645, 396, 'Ferritin', 'ng/ml', 'Adults:  38 - 457\r\n\r\nChild 0-6 Months:  1.0 - 434\r\nChild 0.5 - 15 Yrs:  2.0 - 135', 'Adults:  38 - 457\r\n\r\nChild 0-6 Months:  1.0 - 434\r\nChild 0.5 - 15 Yrs:  2.0 - 135', '- Pre-Menopausal:  7.4 - 73\r\n- Menopausal: 14 - 165\r\n\r\nChild 0-6 Months:  1.0 - 434\r\nChild 0.5 - 15 Yrs:  2.0 - 135', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3646, 443, 'HbA1C', '%', '4 - 6', '4.0 - 6.0', '4.0 - 6.0', NULL, NULL, NULL, 4.00, 6.00, NULL, NULL, 4.00, 6.00, 4.00, 6.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3647, 765, 'Vitamin B-12', 'pg/ml', '(See Below)\r\n\r\nNormal:  180 - 914\r\nIntermediate:  145 - 179\r\nDeficiency:  <145', '(See Below)\r\n\r\nNormal:  180 - 914\r\nIntermediate:  145 - 179\r\nDeficiency:  <145', '(See Below)\r\n\r\nNormal:  180 - 914\r\nIntermediate:  145 - 179\r\nDeficiency:  <145', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3648, 297, 'Cholesterol', 'mg/dl', '0 - 200', 'Less than: 200 (Expected)\r\nMore than: 220 (Suspected)\r\nMore than: 260 (Elevated)', 'Less than:  200 (Expected)\r\nMore than: 220 (Suspected)\r\nMore than: 260 (Elevated)', NULL, NULL, NULL, 0.00, 200.00, NULL, NULL, 0.00, 200.00, 0.00, 200.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3649, 701, 'Triglycerides', 'mg/dl', '50 - 150', '50 - 150', '50 - 150', NULL, NULL, NULL, 50.00, 150.00, NULL, NULL, 50.00, 150.00, 50.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3650, 511, 'LDL Cholesterol', 'mg/dl', '0 - 150', '0 - 150', '0 - 150', NULL, NULL, NULL, 0.00, 150.00, NULL, NULL, 0.00, 150.00, 0.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3651, 473, 'ICT Malaria', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3652, 320, 'PATIENT\'s NAME:', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3653, 320, 'Blood Group', NULL, NULL, NULL, NULL, '[\"A Positive\",\"A Negative\",\"B Positive\",\"B Negative\",\"AB Positive\",\"AB Negative\",\"O Positive\",\"O Negative\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3654, 320, 'Rh Factor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3655, 320, 'DONOR\'s NAME:', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3656, 320, 'Blood Group (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3657, 320, 'Rh Factor (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3658, 320, 'Blood Bag No', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3659, 452, '- Examination on Gel', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3660, 448, '- Examination on Gel', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3661, 709, 'Typhidot IgG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3662, 616, 'R.A. Factor Qn', 'IU/mL', '0 - 8', '0.0 - 8.0', '0.0 - 8.0', NULL, NULL, NULL, 0.00, 8.00, NULL, NULL, 0.00, 8.00, 0.00, 8.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3663, 543, 'Monospot', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3664, 215, 'ASOT Titre', 'IU/ml', '0 - 200', 'Up to: 200', 'Upto: 200', NULL, NULL, NULL, 0.00, 200.00, NULL, NULL, 0.00, 200.00, 0.00, 200.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3665, 150, 'Anti ds DNA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3666, 317, 'Creatinine', 'mg/dl', '0.5 - 1.4', '0.5 - 1.4', '0.5 - 1.2', NULL, NULL, NULL, 0.50, 1.40, NULL, NULL, 0.50, 1.40, 0.50, 1.20, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3667, 316, 'CPK', 'U/l', '24 - 195', '24 - 195', '24 - 170', NULL, NULL, NULL, 24.00, 195.00, NULL, NULL, 24.00, 195.00, 24.00, 170.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3668, 299, 'CK-MB', 'U/l', '0 - 25', '0 - 25', '0 - 25', NULL, NULL, NULL, 0.00, 25.00, NULL, NULL, 0.00, 25.00, 0.00, 25.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3669, 631, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Creamy White', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3670, 631, 'Viscosity', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3671, 631, 'Volume', 'ml', '1.5 - 5', '1.5 - 5.0', NULL, NULL, NULL, NULL, 1.50, 5.00, NULL, NULL, 1.50, 5.00, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3672, 631, 'PH', NULL, '7.7 - 8', '7.7 - 8.0', NULL, NULL, 'Alkaline', NULL, 7.70, 8.00, NULL, NULL, 7.70, 8.00, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3673, 631, 'Liquefaction Time', 'min', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3674, 631, 'Oders', NULL, '50 - 120', '50 - 120', NULL, NULL, NULL, NULL, 50.00, 120.00, NULL, NULL, 50.00, 120.00, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53');
INSERT INTO `test_components` (`id`, `test_id`, `component_name`, `unit`, `normal_range`, `male_range`, `female_range`, `options`, `default_result`, `methodology`, `normal_range_min`, `normal_range_max`, `child_min`, `child_max`, `male_min`, `male_max`, `female_min`, `female_max`, `sort_order`, `created_at`, `updated_at`) VALUES
(3675, 631, 'Total Sperm Count', 'million/ml', '50 - 120', '50 - 120', NULL, NULL, NULL, NULL, 50.00, 120.00, NULL, NULL, 50.00, 120.00, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3676, 631, 'Pus Cells', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3677, 631, 'RBC\'s', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3678, 631, 'Epithelial Cells', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3679, 631, 'Crystal', '/HPF', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3680, 631, 'Excellent Motile', '%', 'More Than: 60', 'More Than: 60', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3681, 631, 'Good Active Motile', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3682, 301, 'CMV IgG', '12.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3683, 302, 'CMV IgM', '1.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3684, 106, 'A/G Ratio', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3685, 453, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3686, 453, 'Standard Gel Method', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3687, 546, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3688, 546, '-DNA Extraction', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3689, 546, '-Nested PCR', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3690, 546, '-Examination on Gel', NULL, NULL, NULL, NULL, NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3691, 217, 'AST (SGOT)', 'U/l', '5 - 38', '5 - 38', '5 - 32', NULL, NULL, NULL, 5.00, 38.00, NULL, NULL, 5.00, 38.00, 5.00, 32.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3692, 510, 'LDH', 'U/l', '0 - 480', 'Up to 480.0', 'Up to 480.0', NULL, NULL, NULL, 0.00, 480.00, NULL, NULL, 0.00, 480.00, 0.00, 480.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3693, 126, 'Alpha MDBH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3694, 653, 'Undigested Food Prticles', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3695, 631, 'Sluggish Motile', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3696, 699, 'TPHA', NULL, 'Negative:  < 1.0\r\nEquivocal:  1.0 - 5.0\r\nPositive:  > 5.0', 'Negative:  < 1.0\r\nEquivocal:  1.0 - 5.0\r\nPositive:  > 5.0', 'Negative:  < 1.0\r\nEquivocal:  1.0 - 5.0\r\nPositive:  > 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3697, 550, 'Mycodot', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3698, 521, 'LDL Cholestrol', 'mg/dl', '0 - 150', 'Upto 150', 'Upto 150', NULL, NULL, NULL, 0.00, 150.00, NULL, NULL, 0.00, 150.00, 0.00, 150.00, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3699, 521, 'VLDL Cholestrol', 'mg/dl', '0 - 25', 'Upto  25', 'Upto  25', NULL, NULL, NULL, 0.00, 25.00, NULL, NULL, 0.00, 25.00, 0.00, 25.00, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3700, 458, 'H-Pylori', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3701, 455, 'HDL Cholesterol', 'mg/dl', '35 - 45', '35 - 45', '35 - 55', NULL, NULL, NULL, 35.00, 45.00, NULL, NULL, 35.00, 45.00, 35.00, 55.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3702, 318, 'Creatinine (Urine)', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3703, 712, 'Urea (Urine)', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3704, 715, 'Uric Acid (Urine)', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3705, 783, 'Zinc Level', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3706, 713, 'Urea Clearance', 'ml/min', '64 - 99', '64 - 99', '63 - 99', NULL, NULL, NULL, 64.00, 99.00, NULL, NULL, 64.00, 99.00, 63.00, 99.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3707, 730, 'Urinary Protein (24-Hrs)', 'gm/24 Hrs', '0.04 - 0.12', '0.04 - 0.12', '0.04 - 0.12', NULL, NULL, NULL, 0.04, 0.12, NULL, NULL, 0.04, 0.12, 0.04, 0.12, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3708, 322, 'Name', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3709, 322, 'Blood Group', NULL, NULL, NULL, NULL, '[\"A Positive\",\"A Negative\",\"B Positive\",\"B Negative\",\"AB Positive\",\"AB Negative\",\"O Positive\",\"O Negative\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3710, 322, 'Rh Factor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3711, 322, 'Name (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3712, 322, 'Blood Group (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3713, 322, 'Rh Factor (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3714, 322, 'Blood Bag No', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3715, 322, 'Cross Matching', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3716, 322, 'HBsAg', NULL, NULL, NULL, NULL, '[\"Negative\",\"Positive\",\"Equivocal\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3717, 322, 'Anti HCV', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3718, 322, 'HIV', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3719, 321, 'Patient-Name', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3720, 321, 'Blood Group', NULL, NULL, NULL, NULL, '[\"A Positive\",\"A Negative\",\"B Positive\",\"B Negative\",\"AB Positive\",\"AB Negative\",\"O Positive\",\"O Negative\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3721, 321, 'Rh Factor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3722, 321, 'Donor-Name', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3723, 321, 'Blood Group (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3724, 321, 'Rh Factor (2)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3725, 321, 'Blood Bag No', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3726, 321, 'Cross Matching', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3727, 321, 'HBsAg', '0.250', NULL, NULL, NULL, '[\"Negative\",\"Positive\",\"Equivocal\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3728, 582, 'Phosphorous (PO4)', 'mg/dl', 'Adults:  2.5 - 5.0\r\nChild:  4.0 - 7.0', 'Adults:  2.5 - 5.0\r\nChild:  4.0 - 7.0', 'Adults:  2.5 - 5.0\r\nChild:  4.0 - 7.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3729, 771, 'WBC (TLC)', 'x10  /uL', '4 - 11', '4 - 11', '4 - 11', NULL, NULL, NULL, 4.00, 11.00, NULL, NULL, 4.00, 11.00, 4.00, 11.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3730, 450, 'HCT (PCV)', '%', '40 - 54', '40 - 54', '37 - 47', NULL, NULL, NULL, 40.00, 54.00, NULL, NULL, 40.00, 54.00, 37.00, 47.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3731, 479, 'INR', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3732, 607, 'Prothrombin Time', 'Sec.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3733, 607, 'Control', 'Sec.', NULL, NULL, NULL, NULL, '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3734, 202, 'APTT', 'Sec.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3735, 202, 'Control', 'Sec.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3736, 274, 'CA 72-4', 'U/ml', '50 - 150', '50 - 150', '50 - 150', NULL, NULL, NULL, 50.00, 150.00, NULL, NULL, 50.00, 150.00, 50.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3737, 678, 'T3 (Free)', 'pg/ml', '1.4 - 4.2\r\n1.\r\n1.4 - 4.2', '1.4 - 4.2\r\n1.\r\n1.4 - 4.2', '1.8 - 4.2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1.80, 4.20, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3738, 682, 'T4 (Free)', 'ng/dl', '0.8 - 2', '0.8 - 2.0', '0.8 - 2.2', NULL, NULL, NULL, 0.80, 2.00, NULL, NULL, 0.80, 2.00, 0.80, 2.20, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3739, 312, 'Cortisol (Random Urine)', 'mlU/L', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3740, 315, 'C-Peptide Level (Urine)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3741, 608, 'Parathyroid Hormone', 'pg/ml', '12 - 88', '12.0 - 88.0', '12.0 - 88.0', NULL, NULL, NULL, 12.00, 88.00, NULL, NULL, 12.00, 88.00, 12.00, 88.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3742, 680, 'T3 Uptake', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3743, 631, 'Non Motile', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3744, 631, 'Normal', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3745, 631, 'Abnormal', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3746, 631, 'Giant Head', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3747, 631, 'Pin Head', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3748, 460, 'Anti HDV IgG', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3749, 460, 'Anti HEV IgG', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3750, 168, 'Anti HDV (Total)', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3751, 171, 'Anti HGB', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3752, 176, 'Anti HSV IgG (1+2)', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3753, 177, 'Anti HSV IgM (1+2)', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3754, 172, 'Anti HGV IgG', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3755, 173, 'Anti HGV IgM', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3756, 631, 'Double Head', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3757, 631, 'Head Pieces', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3758, 321, 'Anti HCV', '0.310', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3759, 359, 'D-Dimer', 'ng/ml', '0 - 250', 'Less Than: 250', 'Less Than: 250', NULL, NULL, NULL, 0.00, 250.00, NULL, NULL, 0.00, 250.00, 0.00, 250.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3760, 521, 'Chylomicrons', 'mg/dl', '0 - 100', '0 - 100', '0- 100', NULL, NULL, NULL, 0.00, 100.00, NULL, NULL, 0.00, 100.00, 0.00, 100.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3761, 766, 'VLDL', 'mg/dl', '0 - 25', '0 - 25', '0 - 25', NULL, NULL, NULL, 0.00, 25.00, NULL, NULL, 0.00, 25.00, 0.00, 25.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3762, 460, 'Anti HEV IgM', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3763, 653, 'Misc.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3764, 456, 'HDV Antigen', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3765, 160, 'Anti HBc (Total)', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3766, 784, 'Anti HDV IgG', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3767, 168, 'Anti HDV IgM', '2.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3768, 124, 'Alpha-MBDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3769, 714, 'Uric Acid', 'mg/dl', '3.4 - 7', '3.4 - 7.0', '2.4 - 5.7', NULL, NULL, NULL, 3.40, 7.00, NULL, NULL, 3.40, 7.00, 2.40, 5.70, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3770, 169, 'Anti HEV IgG', '1.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3771, 170, 'Anti HEV IgM', '0.300', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3772, 298, 'Chylomicrons', 'mg/dl', '0 - 100', '0-100', '0-100', NULL, NULL, NULL, 0.00, 100.00, NULL, NULL, 0.00, 100.00, 0.00, 100.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3773, 746, 'Urine Sugar', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3774, 321, 'HIV', '1.100', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3775, 265, 'Plz Dble Click at Tst-Name', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3776, 656, 'Stool for H.Pylori Antigen', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3777, 528, 'Mantoux', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3778, 528, 'INTERPRETATION:', NULL, NULL, NULL, NULL, NULL, 'The diameter Induration and Erythema should be measured in millimeter.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3779, 528, 'POSITIVE REACTION:', NULL, NULL, NULL, NULL, NULL, 'Induration and Erythema of 10mm or above is suggestive of positive Screening.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3780, 528, 'NEGATIVE REACTION:', NULL, NULL, NULL, NULL, NULL, 'Induration and Erythema of less than 04 mm should be considered as negative Screening.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3781, 528, 'DOUBTFULL CASE:', NULL, NULL, NULL, NULL, NULL, 'Induration and Erythema of 05mm 09mm diameter.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3782, 551, 'Mycodot IgG', '1.000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3783, 552, 'Mycodot IgG', '0.147', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3784, 488, 'S. Iron', 'ug/dl', '59 - 148', '59 - 148', '50 - 150', NULL, NULL, NULL, 59.00, 148.00, NULL, NULL, 59.00, 148.00, 50.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3785, 689, 'T.I.B.C.', 'ug/dl', '250 - 400', '250 - 400', '250 - 400', NULL, NULL, NULL, 250.00, 400.00, NULL, NULL, 250.00, 400.00, 250.00, 400.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3786, 700, 'Transferrin Saturation (Iron)', '%', '33', '33', '33', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3787, 468, 'S.Homocystine Level', 'umol/l', '5 - 15', '5.0 - 15.0', '5.0 - 15.0', NULL, NULL, NULL, 5.00, 15.00, NULL, NULL, 5.00, 15.00, 5.00, 15.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3788, 110, 'Serum A.C.Enzyme', 'U/I', '0 - 52', 'Upto: 52 at 37 C Temp.', 'Upto: 52 at 37 C Temp.', NULL, NULL, NULL, 0.00, 52.00, NULL, NULL, 0.00, 52.00, 0.00, 52.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3789, 457, 'Anti H. Pylori IgG', '15.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3790, 457, 'Anti H. Pylori IgA', '15.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3791, 709, 'Typhidot IgM', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3792, 709, 'IgM Positive only:', NULL, 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3793, 709, 'IgG & IgM Positive', NULL, 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3794, 709, 'IgG & IgM Negative', NULL, 'Probably Not Typhoid.', 'Probably Not Typhoid.', 'Probably Not Typhoid.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3795, 707, 'Typhidot IgG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3796, 707, 'IgG Positive only:', NULL, 'Acute Typhoid Fever', 'Acute Typhoid Fever', 'Acute Typhoid Fever', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3797, 707, 'IgG & IgM Positive:', NULL, 'Acute Typhoid Fever', 'Acute Typhoid Fever', 'Acute Typhoid Fever', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3798, 707, 'IgG & IgM Negative:', NULL, 'Probably Not Typhoid.', 'Probably Not Typhoid.', 'Probably Not Typhoid.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3799, 708, 'Typhidot IgM', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3800, 708, 'IgM Positive only:', NULL, 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3801, 708, 'IgM & IgG Positive', NULL, 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', 'Acute Typhoid Fever.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3802, 708, 'IgM & IgG Negative:', NULL, 'Probably Not Typhidot.', 'Probably Not Typhidot.', 'Probably Not Typhidot.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3803, 326, 'Volume', NULL, NULL, NULL, NULL, NULL, '00cc of CSF received in one syringe.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3804, 326, 'Appearance', NULL, NULL, NULL, NULL, NULL, 'Clear/Watery', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3805, 326, 'Xanthochromia', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3806, 326, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3807, 326, 'Deposit', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3808, 326, 'Clotting', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3809, 326, 'Glucose', 'mg/dl', '40 - 75', '40 - 75', '40 - 75', NULL, NULL, NULL, 40.00, 75.00, NULL, NULL, 40.00, 75.00, 40.00, 75.00, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3810, 326, 'Protein', 'mg/dl', '20 - 45', '20 - 45', '20 - 45', NULL, NULL, NULL, 20.00, 45.00, NULL, NULL, 20.00, 45.00, 20.00, 45.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3811, 326, 'Chloride', 'mEq/l', '112 - 130', '112 - 130', '112 - 130', NULL, NULL, NULL, 112.00, 130.00, NULL, NULL, 112.00, 130.00, 112.00, 130.00, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3812, 326, 'WBC\'s', '/cmm', '0 - 5', 'Less Than: 5', 'Less Than: 5', NULL, NULL, NULL, 0.00, 5.00, NULL, NULL, 0.00, 5.00, 0.00, 5.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3813, 326, 'RBC\'s', '/cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3814, 326, 'Neutrophils', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3815, 326, 'Lymphocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3816, 131, 'Serum Amylase', 'U/l', '28 - 100', '28.0 - 100.0', '28.0 - 100.0', NULL, NULL, NULL, 28.00, 100.00, NULL, NULL, 28.00, 100.00, 28.00, 100.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3817, 132, 'Urinary Amylase', 'AU/Hour', '0 - 260', 'Upto:  260', 'Upto:  260', NULL, NULL, NULL, 0.00, 260.00, NULL, NULL, 0.00, 260.00, 0.00, 260.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3818, 111, 'Total', 'IU/l', '0 - 6.5', 'Upto: 6.5', 'Upto: 6.5', NULL, NULL, NULL, 0.00, 6.50, NULL, NULL, 0.00, 6.50, 0.00, 6.50, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3819, 111, 'Prostatic', 'U/l', '0 - 3.5', 'Upto: 3.5', 'Upto: 3.5', NULL, NULL, NULL, 0.00, 3.50, NULL, NULL, 0.00, 3.50, 0.00, 3.50, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3820, 121, 'Serum Aldolase', 'U/l', '0 - 7.6', 'Upto:  7.6', 'Upto:  7.6', NULL, NULL, NULL, 0.00, 7.60, NULL, NULL, 0.00, 7.60, 0.00, 7.60, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3821, 520, 'Serum Lipase', 'U/l', '0 - 60', '0.0 - 60.0', '0.0 - 60.0', NULL, NULL, NULL, 0.00, 60.00, NULL, NULL, 0.00, 60.00, 0.00, 60.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3822, 694, 'S. Toxoplasma IgG', '45.2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3823, 694, 'S. Toxoplasma IgM', '2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3824, 694, 'S. Rubella  IgG', '1.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3825, 694, 'S. Rubella  IgM', '2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3826, 694, 'Cytomegalovirus  IgG', '2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3827, 694, 'Cytomegalovirus  IgM', '2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3828, 694, 'Herpes (Simplex 1)', '1.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3829, 697, 'S. Toxoplasma IgG', '45.2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3830, 698, 'S. Toxoplasma IgM', '2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3831, 629, 'S. Rubella IgG', '2.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3832, 630, 'S. Rubella IgM', '2.5', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3833, 645, 'Z.N. Staining', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli .', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3834, 269, 'C-3', 'mg/dl', '89 - 154', '89 - 154', '89 - 154', NULL, NULL, NULL, 89.00, 154.00, NULL, NULL, 89.00, 154.00, 89.00, 154.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3835, 270, 'C-4', 'mg/dl', '20 - 50', '20 - 50', '20 - 50', NULL, NULL, NULL, 20.00, 50.00, NULL, NULL, 20.00, 50.00, 20.00, 50.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3836, 475, 'Ig E', 'IU/ml', 'Atopy improbable: < 25\r\nAtopy not to be excluded: 25 - 100\r\nAtopy very probable: > 100', 'Atopy improbable: < 25\r\nAtopy not to be excluded: 25 - 100\r\nAtopy very probable: > 100', 'Atopy improbable: < 25\r\nAtopy not to be excluded: 25 - 100\r\nAtopy very probable: > 100', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3837, 544, 'Morphine Derivatives', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3838, 326, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3839, 326, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3840, 207, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Clear/Straw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3841, 207, 'Quantity', NULL, NULL, NULL, NULL, NULL, '250ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3842, 207, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'NIL', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3843, 207, 'Clot Formation', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'NIL', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3844, 207, 'Sediment', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3845, 207, 'Glucose', 'mg/dl', '80 - 180', '80 - 180', '80 - 180', NULL, NULL, NULL, 80.00, 180.00, NULL, NULL, 80.00, 180.00, 80.00, 180.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3846, 207, 'Protein', 'g/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3847, 207, 'Chloride', 'mmol/l', '94 - 111', '94 - 111', '94 - 111', NULL, NULL, NULL, 94.00, 111.00, NULL, NULL, 94.00, 111.00, 94.00, 111.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3848, 207, 'pH', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3849, 207, 'Amylase', 'U/l', '0 - 220', 'Less Than: 220', 'Less Than: 220', NULL, NULL, NULL, 0.00, 220.00, NULL, NULL, 0.00, 220.00, 0.00, 220.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3850, 207, 'LDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3851, 207, 'WBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3852, 207, 'RBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3853, 207, 'Neutrophils', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3854, 207, 'Lymphocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3855, 207, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3856, 207, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3857, 207, 'H&E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3858, 352, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Straw/Clear', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3859, 352, 'Quantity', NULL, NULL, NULL, NULL, NULL, '000 ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3860, 352, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3861, 352, 'Clot Formation', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3862, 352, 'Sediment', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3863, 352, 'Glucose', 'mg/dl', '80 - 180', '80 - 180', '80 - 180', NULL, NULL, NULL, 80.00, 180.00, NULL, NULL, 80.00, 180.00, 80.00, 180.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3864, 352, 'Protein', 'g/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3865, 352, 'Chloride', 'mmol/l', '94 - 111', '94 - 111', '94 - 111', NULL, NULL, NULL, 94.00, 111.00, NULL, NULL, 94.00, 111.00, 94.00, 111.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3866, 352, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3867, 352, 'Amylase', 'U/l', '0 - 220', 'Less Than: 220', 'Less Than: 220', NULL, NULL, NULL, 0.00, 220.00, NULL, NULL, 0.00, 220.00, 0.00, 220.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3868, 352, 'LDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3869, 352, 'WBCs', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3870, 352, 'RBCs', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3871, 352, 'Neutrophils', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3872, 352, 'Lymphocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3873, 352, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3874, 352, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3875, 352, 'H & E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3876, 491, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Clear/Straw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3877, 491, 'Quantity', NULL, NULL, NULL, NULL, NULL, '000 ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3878, 491, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3879, 491, 'Clot Formation', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3880, 491, 'Sediment', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3881, 491, 'Glucose', 'mg/dl', '80 - 180', '80 - 180', '80 - 180', NULL, NULL, NULL, 80.00, 180.00, NULL, NULL, 80.00, 180.00, 80.00, 180.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3882, 491, 'Protein', 'g/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3883, 491, 'Chloride', 'mmol/l', '94 - 111', '94 - 111', '94 - 111', NULL, NULL, NULL, 94.00, 111.00, NULL, NULL, 94.00, 111.00, 94.00, 111.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3884, 491, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3885, 491, 'Amylase', 'U/l', '0 - 220', 'Less Than: 220', 'Less Than: 220', NULL, NULL, NULL, 0.00, 220.00, NULL, NULL, 0.00, 220.00, 0.00, 220.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3886, 491, 'LDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3887, 491, 'WBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3888, 491, 'RBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3889, 491, 'Neutrophils', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3890, 491, 'Lymphocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3891, 491, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3892, 491, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3893, 491, 'H & E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3894, 571, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Straw/Clear', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3895, 571, 'Quantity', NULL, NULL, NULL, NULL, NULL, '000 ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3896, 571, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3897, 571, 'Clot Formation', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3898, 571, 'Sediment', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3899, 571, 'Glucose', 'mg/dl', '80 - 180', '80 - 180', '80 - 180', NULL, NULL, NULL, 80.00, 180.00, NULL, NULL, 80.00, 180.00, 80.00, 180.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3900, 571, 'Protein', 'G/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3901, 571, 'Chloride', 'mmol/l', '94 - 111', '94 - 111', '94 - 111', NULL, NULL, NULL, 94.00, 111.00, NULL, NULL, 94.00, 111.00, 94.00, 111.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3902, 571, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3903, 571, 'Amylase', 'U/l', '0 - 220', 'Less Than: 220', 'Less Than: 220', NULL, NULL, NULL, 0.00, 220.00, NULL, NULL, 0.00, 220.00, 0.00, 220.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3904, 571, 'LDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3905, 571, 'WBCs', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3906, 571, 'RBCs', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3907, 571, 'Neutrophils', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3908, 571, 'Lymphocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3909, 571, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3910, 571, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3911, 571, 'H & E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3912, 588, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Clear/Straw', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3913, 588, 'Quantity', NULL, NULL, NULL, NULL, NULL, '000 ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3914, 588, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3915, 588, 'Clot Formation', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3916, 588, 'Sediment', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3917, 588, 'Glucose', 'mg/dl', '80 - 180', '80 - 180', '80 - 180', NULL, NULL, NULL, 80.00, 180.00, NULL, NULL, 80.00, 180.00, 80.00, 180.00, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3918, 588, 'Protein', 'G/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3919, 588, 'Chloride', 'mmol/l', '94 - 111', '94 - 111', '94 - 111', NULL, NULL, NULL, 94.00, 111.00, NULL, NULL, 94.00, 111.00, 94.00, 111.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3920, 588, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3921, 588, 'Amylase', 'U/l', '0 - 220', 'Less Than: 220', 'Less Than: 220', NULL, NULL, NULL, 0.00, 220.00, NULL, NULL, 0.00, 220.00, 0.00, 220.00, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3922, 588, 'LDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3923, 588, 'WBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3924, 588, 'RBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3925, 588, 'Neutrophils', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3926, 588, 'Lymphocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3927, 588, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3928, 588, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3929, 588, 'H & E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3930, 402, 'SPECIMEN:', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3931, 402, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'Straw/Clear', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3932, 402, 'Quantity', NULL, NULL, NULL, NULL, NULL, '000 ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3933, 402, 'Turbidity', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"Trace\",\"+\",\"++\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3934, 402, 'Clot Formation', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3935, 402, 'Sediment', NULL, NULL, NULL, NULL, '[\"Nil\",\"Present\",\"0-1\",\"1-2\",\"2-3\",\"3-4\",\"Plenty\"]', 'Nil', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3936, 402, 'Glucose', 'mg/dl', '80 - 180', '80 - 180', '80 - 180', NULL, NULL, NULL, 80.00, 180.00, NULL, NULL, 80.00, 180.00, 80.00, 180.00, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3937, 402, 'Protein', 'G/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3938, 402, 'Chloride', 'mmol/l', '94 - 111', '94 - 111', '94 - 111', NULL, NULL, NULL, 94.00, 111.00, NULL, NULL, 94.00, 111.00, 94.00, 111.00, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3939, 402, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3940, 402, 'Amylase', 'U/l', '0 - 220', 'Less Than: 220', 'Less Than: 220', NULL, NULL, NULL, 0.00, 220.00, NULL, NULL, 0.00, 220.00, 0.00, 220.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53');
INSERT INTO `test_components` (`id`, `test_id`, `component_name`, `unit`, `normal_range`, `male_range`, `female_range`, `options`, `default_result`, `methodology`, `normal_range_min`, `normal_range_max`, `child_min`, `child_max`, `male_min`, `male_max`, `female_min`, `female_max`, `sort_order`, `created_at`, `updated_at`) VALUES
(3941, 402, 'LDH', 'U/l', '55 - 140', '55 - 140', '55 - 140', NULL, NULL, NULL, 55.00, 140.00, NULL, NULL, 55.00, 140.00, 55.00, 140.00, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3942, 402, 'WBC\'s', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3943, 402, 'RBCs', '/Cmm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3944, 402, 'Neutrophils', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3945, 402, 'Lymphocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3946, 402, 'Z-N', NULL, NULL, NULL, NULL, NULL, 'Negative for Acid Fast Bacilli.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3947, 402, 'Gram\'s', NULL, NULL, NULL, NULL, NULL, 'No Stainable Micro Organism Seen.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3948, 402, 'H & E', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3949, 623, 'Retics Count', '%', '0.5 - 2.5', '0.5 - 2.5', '0.5 - 2.5', NULL, NULL, NULL, 0.50, 2.50, NULL, NULL, 0.50, 2.50, 0.50, 2.50, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3950, 133, 'ANA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3951, 253, 'S I D E', 'LEFT', NULL, NULL, NULL, NULL, 'RIGHT', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3952, 253, 'Quantity', '00 ml', NULL, NULL, NULL, NULL, '00 ml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3953, 253, 'Colour', 'White', NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', 'White', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3954, 253, 'Sp. Gravity', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3955, 253, 'Sugar', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3956, 253, 'Protein', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3957, 253, 'pH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3958, 253, 'Pus Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3959, 253, 'Epithelial Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3960, 253, 'RBC Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3961, 253, 'Fat Globules', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3962, 253, 'Lactobaccili', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3963, 498, 'No of Stones', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3964, 498, 'Size', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3965, 498, 'Colour', NULL, NULL, NULL, NULL, '[\"Pale Yellow\",\"Yellow\",\"Straw\\/Clear\",\"Clear\\/Straw\",\"Amber\",\"Red\",\"Brown\",\"Creamy White\",\"White\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3966, 498, 'Shape', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3967, 498, 'Surface', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3968, 498, 'Calcium', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3969, 498, 'Oxalate', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3970, 498, 'Phosphate', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3971, 498, 'Magnesium', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3972, 498, 'Ammonium', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3973, 498, 'Uric Acid', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3974, 498, 'Cystine', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3975, 323, 'C-Reactive Protein', 'mg/L', '6.0', '6.0', '6.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3976, 780, 'Xray', NULL, NULL, NULL, NULL, NULL, 'OK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3977, 430, 'Random', 'mg/dl', '70 - 150', '70 - 150', '70 - 150', NULL, NULL, NULL, 70.00, 150.00, NULL, NULL, 70.00, 150.00, 70.00, 150.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3978, 430, 'Fasting', 'mg/dl', '60 - 120', '60 - 120', '60 - 120', NULL, NULL, NULL, 60.00, 120.00, NULL, NULL, 60.00, 120.00, 60.00, 120.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3979, 430, '1/2 Hr. ABF', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3980, 430, '1 Hr. ABF', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3981, 430, '1-1/2 Hrs. ABF', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3982, 430, '2 Hrs. ABF', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3983, 430, '2-1/2 Hrs. ABF', 'mg/dl', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3984, 607, 'INR', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3985, 657, 'Occult Blood', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3986, 320, 'CROSS MATCHING', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3987, 321, 'VDRL', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3988, 322, 'VDRL', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3989, 772, 'Anisocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3990, 772, 'Microcytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3991, 772, 'Hypochromia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3992, 772, 'Spherocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3993, 772, 'Elliptocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3994, 772, 'Reticulocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3995, 772, 'Poikilocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3996, 772, 'Marcrocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3997, 772, 'Polychromsia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3998, 772, 'RBC Fragmentation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(3999, 772, 'Target Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4000, 364, 'Neutrophils', '%', '40 - 75', '40 - 75', '40 - 75', NULL, NULL, NULL, 40.00, 75.00, NULL, NULL, 40.00, 75.00, 40.00, 75.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4001, 364, 'Lymphocytes', '%', '20 - 45', '20 - 45', '20 - 45', NULL, NULL, NULL, 20.00, 45.00, NULL, NULL, 20.00, 45.00, 20.00, 45.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4002, 364, 'Monocytes', '%', '2 - 10', '2 - 10', '2 - 10', NULL, NULL, NULL, 2.00, 10.00, NULL, NULL, 2.00, 10.00, 2.00, 10.00, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4003, 364, 'Eosinophils', '%', '1 - 6', '1 - 6', '1 - 6', NULL, NULL, NULL, 1.00, 6.00, NULL, NULL, 1.00, 6.00, 1.00, 6.00, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4004, 364, 'Basophils', '%', '0 - 1', '0 - 1', '0 - 1', NULL, NULL, NULL, 0.00, 1.00, NULL, NULL, 0.00, 1.00, 0.00, 1.00, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4005, 364, 'Bands', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4006, 364, 'Metamyelocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4007, 364, 'Myelocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4008, 364, 'Promyelocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4009, 364, 'Blasts', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4010, 364, 'Normoblasts', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4011, 619, 'Anisocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4012, 619, 'Microcytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4013, 619, 'Hypochromia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4014, 619, 'Spherocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4015, 619, 'Elliptocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4016, 619, 'Reticulocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4017, 619, 'Poikilocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4018, 619, 'Macrocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4019, 619, 'Polychromsia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4020, 619, 'RBC Fragmentation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4021, 619, 'Target Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4022, 361, 'Dengue Virus (IgG)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4023, 361, 'Dengue Virus (IgM)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4024, 361, 'IgM Positive only', NULL, 'Indicative of primary dengue infection.', 'Indicative of primary dengue infection.', 'Indicative of primary dengue infection.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4025, 361, 'IgG Positive only', NULL, 'Indicative of secondary or previous infection.', 'Indicative of secondary or previous infection.', 'Indicative of secondary or previous infection.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4026, 361, 'IgM & IgG Positive', NULL, 'Indicative of late primary or early secondary dengue viral infection.', 'Indicative of late primary or early secondary dengue viral infection.', 'Indicative of late primary or early secondary dengue viral infection.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4027, 361, 'IgM & IgG Negative', NULL, 'No IgG & IgM antibodies were detected.', 'No IgG & IgM antibodies were detected.', 'No IgG & IgM antibodies were detected.', NULL, '.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4028, 521, 'Risk Factor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4029, 624, 'Saline Phase', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4030, 624, 'Albumin Phase', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4031, 624, 'Coombs Phase', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4032, 384, 'F.N.A.C.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4033, 393, 'Factor-XIII', '%', '60 - 120', '60.0 - 120.0', '60.0 - 120.0', NULL, NULL, NULL, 60.00, 120.00, NULL, NULL, 60.00, 120.00, 60.00, 120.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4034, 193, 'Anti Sperm Abs (Scamual)', 'U/ml', NULL, NULL, 'Negative:  < 60.0\r\nGray Zone:  > 60.0 to 100.0\r\nPositive:  > 100.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4035, 631, 'Tail Pieces', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4036, 631, 'NOTE::', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 23, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4037, 607, 'ISI Value as per KIT', '1.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4038, 239, 'Neutrophils', '%', '40 - 75', '40 - 75', '40 - 75', NULL, NULL, NULL, 40.00, 75.00, NULL, NULL, 40.00, 75.00, 40.00, 75.00, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4039, 239, 'Lymphocytes', '%', '20 - 45', '20 - 45', '20 - 45', NULL, NULL, NULL, 20.00, 45.00, NULL, NULL, 20.00, 45.00, 20.00, 45.00, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4040, 239, 'Monocytes', '%', '2 - 10', '02 - 10', '02 - 10', NULL, NULL, NULL, 2.00, 10.00, NULL, NULL, 2.00, 10.00, 2.00, 10.00, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4041, 239, 'Eosinophils', '%', '1 - 6', '01 - 06', '01 - 06', NULL, NULL, NULL, 1.00, 6.00, NULL, NULL, 1.00, 6.00, 1.00, 6.00, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4042, 239, 'Basophils', '%', '0 - 1', '< 01', '< 01', NULL, NULL, NULL, 0.00, 1.00, NULL, NULL, 0.00, 1.00, 0.00, 1.00, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4043, 703, 'Troponin-I', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4044, 704, 'Troponin-T', '0.30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4045, 702, 'TB Screening', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4046, 239, 'Band Cells', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4047, 537, 'Microalbuminurea (Urine)', 'mg/l', '0 - 30', '0.0 - 30.0', '0.0 - 30.0', NULL, NULL, NULL, 0.00, 30.00, NULL, NULL, 0.00, 30.00, 0.00, 30.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4048, 409, 'Free Testosterone', 'pg/ml', '3.84 - 34.17', '3.84 - 34.17', '0.01 - 7.01', NULL, NULL, NULL, 3.84, 34.17, NULL, NULL, 3.84, 34.17, 0.01, 7.01, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4049, 119, 'Albumin(Urine)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4050, 240, 'Haemoglobin', 'g/dl', '13 - 18', '13 - 18', '11.0 - 15.0', NULL, NULL, NULL, 13.00, 18.00, NULL, NULL, 13.00, 18.00, 11.00, 15.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4051, 240, 'WBC (TLC)', 'x10  /uL', '4 - 11', '4 - 11', '4 - 11', NULL, NULL, NULL, 4.00, 11.00, NULL, NULL, 4.00, 11.00, 4.00, 11.00, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4052, 240, 'Platelets', 'x10  /uL', '150 - 450', '150 - 450', '150 - 450', NULL, NULL, NULL, 150.00, 450.00, NULL, NULL, 150.00, 450.00, 150.00, 450.00, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4053, 562, 'Ovalution test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4054, 774, 'Plz double click on test name', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4055, 322, 'MP', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4056, 322, 'HB', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4057, 429, 'Gram Stain', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4058, 781, 'Z.N.Staining', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4059, 186, 'Anti phopholipid IgG', '10.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4060, 236, 'SPECIMEN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4061, 236, 'GROSS EXAMINATION', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4062, 236, 'MACRO EXAMINATION', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4063, 236, 'MICRO EXAMINATION', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4064, 236, 'OPINION', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4065, 198, 'Anti Tissue Transgludaminase IgA', '10.0', NULL, '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4066, 199, 'Anti Tissue Transgludaminase IgG & IgA (combined)', 'U/ml', 'Normal:  < 15\r\nPositive:  >=15', 'Normal:  < 15\r\nPositive:  >=15', 'Normal:  < 15\r\nPositive:  >=15', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4067, 462, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4068, 463, 'Viral Load', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4069, 463, 'Interpretation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4070, 466, 'Interpretation:', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4071, 523, 'Globulin', 'g/dl', '2.5 - 3.5', '2.5 - 3.5', '2.5 - 3.5', NULL, NULL, NULL, 2.50, 3.50, NULL, NULL, 2.50, 3.50, 2.50, 3.50, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4072, 523, 'A/G Ratio', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4073, 425, 'Glomerular Filtration Rate (GFR)', 'mL/Min/1.73m^2', 'See Below', 'See Below', 'See Below', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4074, 552, 'Mycodot IgM', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4075, 442, 'HB A', '%', '95 - 98', '95.0 - 98.0', '95.0 - 98.0', NULL, NULL, NULL, 95.00, 98.00, NULL, NULL, 95.00, 98.00, 95.00, 98.00, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4076, 442, 'HB A2', '%\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n%', '1.5 - 3.5', '1.5 - 3.5', '1.5 - 3.5', NULL, NULL, NULL, 1.50, 3.50, NULL, NULL, 1.50, 3.50, 1.50, 3.50, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4077, 174, 'Anti HIV - 1 & 2', NULL, 'Non Reactive:  < 1.0\r\nEquivocal:  1.0 - 1.1\r\nReactive:  > 1.1', 'Non Reactive:  < 1.0\r\nEquivocal:  1.0 - 1.1\r\nReactive:  > 1.1', 'Non Reactive:  < 1.0\r\nEquivocal:  1.0 - 1.1\r\nReactive:  > 1.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4078, 175, 'Anti HIV (Screening)', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4079, 144, 'Anti CCP (Anti Cyclic Citrullinated Peptide)', 'U/ml', 'Normal:  < 05.0\r\nPositive:  > 05.0', 'Normal:  < 05.0\r\nPositive:  > 05.0', 'Normal:  < 05.0\r\nPositive:  > 05.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4080, 568, 'Anisocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4081, 568, 'Microcytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4082, 568, 'Macrocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4083, 568, 'Pencil Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4084, 568, 'Target Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4085, 568, 'Polychromasia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4086, 568, 'Spherocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4087, 568, 'Rouleaux Formation', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4088, 568, 'Dimorphia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4089, 568, 'Poikilocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4090, 568, 'Hypochromia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4091, 568, 'Ovalocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4092, 568, 'Tear Drop Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4093, 568, 'Schistocytosis', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4094, 568, 'Basophilic Stippling', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4095, 568, 'Burr Cells', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4096, 568, 'Loptocytes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4097, 521, 'Total Lipids', 'mg/dl', '450 - 1000', '450 - 1000', '450 - 1000', NULL, NULL, NULL, 450.00, 1000.00, NULL, NULL, 450.00, 1000.00, 450.00, 1000.00, 8, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4098, 239, 'Myelocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4099, 239, 'Promyelocytes', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4100, 239, 'Metamyelocyte', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, '2026-04-05 09:13:53', '2026-04-05 09:13:53'),
(4101, 239, 'Blasts', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, '2026-04-05 09:13:54', '2026-04-05 09:13:54'),
(4102, 239, 'Normoblasts', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '2026-04-05 09:13:54', '2026-04-05 09:13:54'),
(4103, 239, 'NRB\'s', '%', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22, '2026-04-05 09:13:54', '2026-04-05 09:13:54'),
(4104, 239, 'ESR', 'mm/1st Hr', '0 - 10', 'Less Than: 10.00', 'Less Than: 10.00', NULL, NULL, NULL, 0.00, 10.00, NULL, NULL, 0.00, 10.00, 0.00, 10.00, 23, '2026-04-05 09:13:54', '2026-04-05 09:13:54');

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
(1, 'Admin User', 'admin', 'admin@labsys.com', '$2y$12$NGdsSz8k9pID1OW.7hTpb.kGos0B2DccYTJDNzNkjgdua2pRPi322', 1, 1, 0, 0, NULL, NULL, NULL, '2026-03-09 13:22:14', '2026-03-28 06:47:48'),
(2, 'Administrator', 'admin7724', 'admin7724@gmail.com', '$2y$12$i4ranUoWcbLSZ.CWT7QiMe3Y4kScVzJcWQY4mGl4Afo3Uodf2fd1y', 1, 1, 0, 0, NULL, NULL, NULL, '2026-03-26 11:06:36', '2026-03-26 11:06:36'),
(3, 'Hassnain', 'hassnain7724', 'hassnain7724@gmail.com', '$2y$12$U3RMfbx4g8URmaNd4UNUDOZ3X/xgFOmKOrCwk74BK5cGfNPl3F7Mu', 2, 1, 0, 0, NULL, NULL, NULL, '2026-03-26 11:06:36', '2026-03-26 11:06:36');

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
-- Indexes for table `salary_payments`
--
ALTER TABLE `salary_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salary_payments_staff_id_foreign` (`staff_id`),
  ADD KEY `salary_payments_recorded_by_foreign` (`recorded_by`);

--
-- Indexes for table `salesman_payments`
--
ALTER TABLE `salesman_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_payments_recorded_by_foreign` (`recorded_by`),
  ADD KEY `salesman_payments_salesman_id_payment_date_index` (`salesman_id`,`payment_date`);

--
-- Indexes for table `salesman_purchases`
--
ALTER TABLE `salesman_purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_purchases_reagent_id_foreign` (`reagent_id`),
  ADD KEY `salesman_purchases_recorded_by_foreign` (`recorded_by`),
  ADD KEY `salesman_purchases_salesman_id_purchase_date_index` (`salesman_id`,`purchase_date`);

--
-- Indexes for table `salesmen`
--
ALTER TABLE `salesmen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesmen_total_due_index` (`total_due`);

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
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `tests_is_active_index` (`is_active`),
  ADD KEY `tests_test_code_index` (`test_code`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctor_commissions`
--
ALTER TABLE `doctor_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `expense_attachments`
--
ALTER TABLE `expense_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package_test`
--
ALTER TABLE `package_test`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `patient_notifications`
--
ALTER TABLE `patient_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=489;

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
-- AUTO_INCREMENT for table `salary_payments`
--
ALTER TABLE `salary_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `salesman_payments`
--
ALTER TABLE `salesman_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `salesman_purchases`
--
ALTER TABLE `salesman_purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `salesmen`
--
ALTER TABLE `salesmen`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_notifications`
--
ALTER TABLE `sms_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5778;

--
-- AUTO_INCREMENT for table `test_categories`
--
ALTER TABLE `test_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `test_components`
--
ALTER TABLE `test_components`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4105;

--
-- AUTO_INCREMENT for table `test_normal_ranges`
--
ALTER TABLE `test_normal_ranges`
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
-- Constraints for table `salary_payments`
--
ALTER TABLE `salary_payments`
  ADD CONSTRAINT `salary_payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `salary_payments_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `salesman_payments`
--
ALTER TABLE `salesman_payments`
  ADD CONSTRAINT `salesman_payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `salesman_payments_salesman_id_foreign` FOREIGN KEY (`salesman_id`) REFERENCES `salesmen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `salesman_purchases`
--
ALTER TABLE `salesman_purchases`
  ADD CONSTRAINT `salesman_purchases_reagent_id_foreign` FOREIGN KEY (`reagent_id`) REFERENCES `reagents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `salesman_purchases_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `salesman_purchases_salesman_id_foreign` FOREIGN KEY (`salesman_id`) REFERENCES `salesmen` (`id`) ON DELETE CASCADE;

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
