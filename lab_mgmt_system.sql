-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2026 at 11:51 PM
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

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `appointment_date`, `appointment_time`, `status`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-03-11', '14:00:00', 'confirmed', NULL, NULL, '2026-03-10 15:57:00', '2026-03-10 15:57:56');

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

--
-- Dumping data for table `backups`
--

INSERT INTO `backups` (`id`, `file_name`, `file_path`, `file_size`, `created_by`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(5, 'backup-2026-03-10-194422.sql', 'backups/backup-2026-03-10-194422.sql', 68992, 1, 'success', 'Manual backup by Admin User', '2026-03-10 14:44:23', '2026-03-10 14:44:23');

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
('laboratory-management-system-cache-admin2@labsys.com|127.0.0.1:timer', 'i:1772412217;', 1772412217);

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
(1, 'hamza', '03051517166', 'percentage', 10.00, 'active', '2026-03-10 14:27:20', '2026-03-10 14:27:20', NULL);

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
(1, 1, 'Office Stationery', NULL, 2500.00, 'Cash', '2026-02-02 00:00:00', NULL, NULL, 1, 'Approved', NULL, NULL, '2026-03-02 00:44:36', '2026-03-02 00:44:36', NULL),
(2, 1, 'New Microscope', NULL, 85000.00, 'Cash', '2026-02-02 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-02 00:45:52', '2026-03-02 00:45:16', '2026-03-02 00:45:52', NULL),
(3, 8, 'june internet bill', 'this is the bill of net of june', 6000.00, 'Cash', '2026-03-03 00:00:00', NULL, NULL, 1, 'Approved', 1, '2026-03-03 18:32:35', '2026-03-03 18:28:57', '2026-03-03 18:32:35', NULL);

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
(1, 'Rent', 'Monthly facility leasing expenses', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(2, 'Utilities', 'Electricity, water, gas, and internet bills', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(3, 'Reagents & Supplies', 'Laboratory testing kits and chemicals', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(4, 'Salaries', 'Payroll for staff and doctors', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(5, 'Maintenance', 'Equipment repair and facility upkeep', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(6, 'Marketing', 'Advertising and promotional costs', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(7, 'Office Supplies', 'Stationery and administrative materials', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL),
(8, 'Other', 'Miscellaneous laboratory expenses', 1, '2026-03-01 18:56:31', '2026-03-01 18:56:31', NULL);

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
(2, 1, 1, 'REP-2026-00001', '2026-03-10', 'Completed', NULL, NULL, NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-10 14:35:01', '2026-03-10 14:35:28', NULL, NULL, NULL),
(3, 1, 3, 'REP-2026-00002', '2026-03-10', 'Completed', '65soXVOsC8IPYivKvijl4zvCojxGK79Pl7PZETsO2BXICORXubfbzd4uedxX3yEH', 'lab_report_3.svg', NULL, 0.00, 0.00, 'Unpaid', 1, '2026-03-10 14:43:15', '2026-03-10 17:49:58', 1, '2026-03-10 17:49:58', 'lab-reports/2026/03/Report_REP-2026-00002_20260310_224958.pdf');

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
(35, '2026_03_02_180000_add_cnic_and_marital_status_to_patients_table', 2),
(36, '2026_03_02_194900_add_new_fields_to_patients_table', 2),
(37, '2026_03_04_190000_create_doctors_table', 2),
(38, '2026_03_04_190001_create_doctor_commissions_table', 2),
(39, '2026_03_04_190002_add_doctor_id_to_patients_table', 2),
(40, '2026_03_09_140000_create_reagents_table', 2),
(41, '2026_03_09_143503_create_reagent_batches_table', 3),
(42, '2026_03_09_150631_add_active_and_description_to_reagents_table', 4),
(43, '2026_03_09_150643_add_purchase_and_invoice_to_reagent_batches_table', 4),
(44, '2026_03_09_150651_create_stock_movements_table', 4),
(45, '2026_03_10_230000_create_backups_table', 5),
(46, '2026_03_11_000000_create_sms_notifications_table', 6),
(47, '2026_03_11_010000_create_appointments_table', 7),
(48, '2026_03_11_020000_add_portal_fields_to_patients_table', 8),
(49, '2026_03_11_020001_create_patient_password_reset_tokens_table', 8),
(50, '2026_03_11_020002_create_patient_notifications_table', 8),
(51, '2026_03_11_020000_add_qr_verification_to_reports_table', 9);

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
  `registration_date` date NOT NULL DEFAULT '2026-03-01',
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
(1, 'LAB-2026-00001', 'Muhammad adeel', 22, 'Male', 'B+', 'Single', '03198509625', 'adeel@gmail.com', '$2y$12$AebtV7o.k7ugCu6fwvQwJ.oPQpOYFfqtDbz07AJ6FRi.3dSJIiBEe', NULL, 1, NULL, NULL, 'garha more vehari', '2026-03-10', '', NULL, NULL, 1, '2026-03-10 14:22:42', '2026-03-10 17:26:35', NULL),
(2, 'LAB-2026-00002', 'muhammad asim', 20, 'Male', 'B+', 'Single', '03051517166', NULL, NULL, NULL, 0, NULL, NULL, '166 E/B vehari', '2026-03-10', '', 1, NULL, 1, '2026-03-10 14:28:29', '2026-03-10 14:28:29', NULL);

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
(1, 1, '2026-03-10', 'Initial registration visit.', 1, '2026-03-10 14:22:42', '2026-03-10 14:22:42'),
(2, 2, '2026-03-10', 'Initial registration visit.', 1, '2026-03-10 14:28:29', '2026-03-10 14:28:29'),
(3, 1, '2026-03-10', NULL, 1, '2026-03-10 14:30:51', '2026-03-10 14:30:51'),
(4, 1, '2026-03-10', NULL, 1, '2026-03-10 14:31:15', '2026-03-10 14:31:15'),
(5, 1, '2026-03-09', NULL, 1, '2026-03-10 14:31:56', '2026-03-10 14:31:56');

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
(1, 'Blood Collection Tubes (EDTA)', 'INV-101', 'Consumable', 495.00, 'Pieces', 200.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(2, 'Microscope Slides', 'INV-104', 'Consumable', 534.00, 'Pieces', 100.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(3, 'Normal Saline 0.9%', 'INV-106', 'Chemical', 369.00, 'Bottles', 20.00, NULL, 'Normal', 1, 'Pharma Solutions', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(4, 'Petri Dishes', 'INV-107', 'Glassware', 420.00, 'Pieces', 50.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(5, 'Nitrile Gloves (M)', 'INV-110', 'PPE', 294.00, 'Boxes', 10.00, NULL, 'Normal', 1, 'SafeHands Ltd.', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(6, 'Alcohol Swabs', 'INV-111', 'Consumable', 524.00, 'Pieces', 100.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(7, 'Glucose Reagent Kit', 'INV-102', 'Reagent', 552.00, 'Kits', 10.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 14:46:07', '2026-03-09 14:17:17', '2026-03-09 14:46:07'),
(8, 'Disposable Syringes (5ml)', 'INV-103', 'Consumable', 163.00, 'Pieces', 200.00, NULL, 'Low', 1, 'MedSupply Pakistan', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(9, 'Urine Test Strips', 'INV-105', 'Reagent', 278.00, 'Boxes', 20.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(10, 'CBC Reagent Pack', 'INV-108', 'Reagent', 185.00, 'Packs', 15.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(11, 'Centrifuge Tubes (15ml)', 'INV-112', 'Consumable', 346.00, 'Pieces', 50.00, NULL, 'Normal', 1, 'LabEquip Co.', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(12, 'Liver Function Test Kit', 'INV-109', 'Reagent', 146.00, 'Kits', 10.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(13, 'HbA1c Reagent', 'INV-113', 'Reagent', 285.00, 'Kits', 8.00, NULL, 'Normal', 1, 'BioLab Reagents', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(14, 'Thyroid Test Kit (TSH)', 'INV-114', 'Reagent', 544.00, 'Kits', 5.00, NULL, 'Normal', 1, 'DiagnostiChem', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(15, 'Blood Culture Bottles', 'INV-115', 'Consumable', 367.00, 'Bottles', 20.00, NULL, 'Normal', 1, 'MedSupply Pakistan', NULL, '2026-03-09 14:46:08', '2026-03-09 14:17:17', '2026-03-09 14:46:08'),
(16, 'Auto Test Reagent', 'ATR-001', 'Chemical', 100100.00, 'ml', 10.00, 'Automated browser test reagent', 'Normal', 0, NULL, NULL, '2026-03-09 15:31:12', '2026-03-09 15:26:24', '2026-03-09 15:35:48'),
(17, 'tikaaaa', 'inv-01111', 'Reagent', 1234.00, 'Pieces', 100.00, 'e4rtfghkgfh  serjgmv gdrtfjgm btfjg bdrtfyghm', 'Normal', 1, 'muhammad adeel', '4ey5rthb de45rthb', '2026-03-10 00:11:00', '2026-03-10 00:11:00', '2026-03-10 00:11:46');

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
(1, 1, 'B-ADAFPK', NULL, '2025-03-09', '2026-02-04', 14.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Expired', '2026-03-09 14:45:44', '2026-03-09 14:45:44'),
(2, 1, 'B-0HCHHZ', NULL, '2025-03-09', '2026-02-15', 21.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Expired', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(3, 1, 'B-9ZQBLE', NULL, '2026-02-27', '2026-07-09', 495.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(4, 2, 'B-R5X8MQ', NULL, '2025-09-09', '2026-03-11', 82.00, 'Pieces', 'LabEquip Co.', NULL, 'Critical', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(5, 2, 'B-5I7MQM', NULL, '2026-02-27', '2026-06-09', 452.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(6, 3, 'B-BF8XWP', NULL, '2025-12-09', '2026-03-30', 107.00, 'Bottles', 'Pharma Solutions', NULL, 'Expiring Soon', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(7, 3, 'B-WBVEW7', NULL, '2026-02-27', '2026-07-09', 262.00, 'Bottles', 'Pharma Solutions', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(8, 4, 'B-UUO6GE', NULL, '2026-02-27', '2026-11-09', 420.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(9, 5, 'B-S4SIFX', NULL, '2025-03-09', '2026-02-11', 42.00, 'Boxes', 'SafeHands Ltd.', NULL, 'Expired', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(10, 5, 'B-4RR8R7', NULL, '2026-02-27', '2026-11-09', 294.00, 'Boxes', 'SafeHands Ltd.', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(11, 6, 'B-IWWYA7', NULL, '2025-09-09', '2026-03-10', 42.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Critical', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(12, 6, 'B-OVHSY8', NULL, '2026-02-27', '2026-10-09', 482.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(13, 7, 'B-Q6QB1T', NULL, '2025-12-09', '2026-03-31', 63.00, 'Kits', 'BioLab Reagents', NULL, 'Expiring Soon', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(14, 7, 'B-HQNWXG', NULL, '2026-02-27', '2026-09-09', 489.00, 'Kits', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(15, 8, 'B-UMLIQX', NULL, '2026-02-27', '2026-07-09', 163.00, 'Pieces', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 14:46:07', '2026-03-09 14:46:07'),
(16, 9, 'B-KJ0LMK', NULL, '2025-03-09', '2026-02-13', 39.00, 'Boxes', 'DiagnostiChem', NULL, 'Expired', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(17, 9, 'B-1IBQZV', NULL, '2026-02-27', '2026-09-09', 278.00, 'Boxes', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(18, 10, 'B-2KXXJF', NULL, '2025-09-09', '2026-03-12', 39.00, 'Packs', 'BioLab Reagents', NULL, 'Critical', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(19, 10, 'B-8PLLJE', NULL, '2026-02-27', '2027-02-09', 146.00, 'Packs', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(20, 11, 'B-HXNZK8', NULL, '2025-12-09', '2026-03-19', 70.00, 'Pieces', 'LabEquip Co.', NULL, 'Expiring Soon', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(21, 11, 'B-XGCWPH', NULL, '2026-02-27', '2026-11-09', 276.00, 'Pieces', 'LabEquip Co.', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(22, 12, 'B-WRIL3O', NULL, '2026-02-27', '2027-01-09', 146.00, 'Kits', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(23, 13, 'B-7VLR37', NULL, '2025-03-09', '2026-02-26', 12.00, 'Kits', 'BioLab Reagents', NULL, 'Expired', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(24, 13, 'B-9VZSFY', NULL, '2026-02-27', '2027-01-09', 285.00, 'Kits', 'BioLab Reagents', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(25, 14, 'B-LJUXPF', NULL, '2025-09-09', '2026-03-12', 72.00, 'Kits', 'DiagnostiChem', NULL, 'Critical', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(26, 14, 'B-5OP9XS', NULL, '2026-02-27', '2027-01-09', 472.00, 'Kits', 'DiagnostiChem', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(27, 15, 'B-FSKSBP', NULL, '2025-12-09', '2026-03-18', 123.00, 'Bottles', 'MedSupply Pakistan', NULL, 'Expiring Soon', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(28, 15, 'B-EY1JHB', NULL, '2026-02-27', '2026-10-09', 244.00, 'Bottles', 'MedSupply Pakistan', NULL, 'Valid', '2026-03-09 14:46:08', '2026-03-09 14:46:08'),
(29, 16, 'B-SUB-001', '2026-03-01', '2027-01-01', '2027-01-01', 100055.00, 'mlml', 'Test Supplier', 'INV-TEST-001', 'Valid', '2026-03-09 15:31:12', '2026-03-09 15:34:18');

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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_results`
--

INSERT INTO `report_results` (`id`, `lab_report_id`, `test_id`, `test_component_name`, `result_value`, `unit`, `normal_range`, `normal_range_min`, `normal_range_max`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 'complete health packages', '20', NULL, '10.00 - 50.00', 10.00, 50.00, '2026-03-10 14:35:21', '2026-03-10 14:35:21'),
(4, 3, 1, 'complete health packages', '20', NULL, '10.00 - 50.00', 10.00, 50.00, '2026-03-10 14:43:19', '2026-03-10 14:43:19');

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
(1, 'Admin', '2026-03-01 18:54:21', '2026-03-01 18:54:21'),
(2, 'Receptionist', '2026-03-01 18:54:21', '2026-03-01 18:54:21'),
(3, 'Technician', '2026-03-01 18:54:21', '2026-03-01 18:54:21');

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
('10zQqHwWnh52CWvh3tx7vzHpPs3cqXTjaICSA9Kl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSUZmMWY5RzBrcUgxTmVSSFV3VnNOeEFvcEdaTHBtYWdZMFJzSEFlUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWFnZW50cy8xL2VkaXQiO3M6NToicm91dGUiO3M6MTM6InJlYWdlbnRzLmVkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1773067708),
('DNUNPXY7PkxPNQGohA2jEomGtXuQScaTJtPBm8VB', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibEQ2VFZtMDZTaVBjY1hlT3RkbWFWbkc4U0xyVnI3a1lSRDA1Yjg5RiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMwOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvcmVhZ2VudHMiO3M6NToicm91dGUiO3M6MTQ6InJlYWdlbnRzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1773070645);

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
(1, 1, '03198509625', 'Test SMS from LabSys', 'failed', 'SSL peer certificate or SSH remote key was not OK', NULL, '2026-03-10 14:39:46', '2026-03-10 14:39:47'),
(2, 1, '03198509625', 'Dear Muhammad adeel, your lab report #TEST-001 is ready. Please collect it from the lab or check online.', 'failed', 'SSL peer certificate or SSH remote key was not OK', NULL, '2026-03-10 14:39:47', '2026-03-10 14:39:48'),
(3, 1, '03198509625', 'Dear Muhammad adeel, your lab report #TEST-001 is ready. Please collect it from the lab or check online.', 'failed', 'SSL peer certificate or SSH remote key was not OK', NULL, '2026-03-10 14:39:48', '2026-03-10 14:39:48'),
(4, 1, '03198509625', 'Test: LabSys SMS working!', 'failed', '[HTTP 400] Unable to create record: The \'To\' number 03198509625 is not a valid phone number.', NULL, '2026-03-10 14:40:56', '2026-03-10 14:40:58'),
(5, 1, '03198509625', 'Test: LabSys SMS working!', 'sent', 'SID: SM99d74ca32bf275c13246ce0d8592fe03 | Status: accepted', '2026-03-10 14:41:53', '2026-03-10 14:41:52', '2026-03-10 14:41:53'),
(6, 1, '03198509625', 'Dear Muhammad adeel, your lab report #REP-2026-00002 is ready. Please collect it from the lab or check online.', 'sent', 'SID: SM46c8ad78621048a8ff87eaed4413d430 | Status: accepted', '2026-03-10 14:43:23', '2026-03-10 14:43:22', '2026-03-10 14:43:23'),
(7, 1, '03198509625', 'Dear Muhammad adeel, your lab report #REP-2026-00002 is ready. Please collect it from the lab or check online.', 'sent', 'SID: SMd05bc6207a34a1d5287b9a61df6c8ac3 | Status: accepted', '2026-03-10 14:43:24', '2026-03-10 14:43:23', '2026-03-10 14:43:24'),
(8, 1, '03198509625', 'Dear Muhammad adeel, your appointment on Mar 11, 2026 at 02:00 PM has been confirmed. Please arrive 10 minutes early.', 'failed', '[HTTP 429] Unable to create record: Account ACe7f6e74f8d6c3f4288fea4d03aec602a exceeded the 5 daily messages limit', NULL, '2026-03-10 15:57:56', '2026-03-10 15:57:57');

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
(1, 16, 29, 1, 'Stock In', 100100.00, 'Invoice: INV-TEST-001', '2026-03-09 15:31:12', '2026-03-09 15:31:12'),
(2, 16, 29, 1, 'Usage', -25.00, 'Daily Usage Test', '2026-03-09 15:32:00', '2026-03-09 15:32:00'),
(3, 16, 29, 1, 'Adjustment', -10.00, 'Correction', '2026-03-09 15:33:14', '2026-03-09 15:33:14'),
(4, 16, 29, 1, 'Adjustment', -10.00, 'Correction', '2026-03-09 15:34:18', '2026-03-09 15:34:18');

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
(1, 1, 'complete health packages', 'CBC', 500.00, NULL, 1, '2026-03-10 14:24:24', '2026-03-10 14:24:24', NULL);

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
(1, 'hemato', NULL, '2026-03-10 14:24:05', '2026-03-10 14:24:05');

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
(1, 'Admin User', 'admin', 'admin@labsys.com', '$2y$12$4TfAv2c50CrNqF3bN8HMyuUg5lbBbeQ9BztSCVWptzUZe9b/EEBlS', 1, 1, 0, 0, NULL, NULL, NULL, '2026-03-01 18:54:58', '2026-03-10 00:07:50');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `backups`
--
ALTER TABLE `backups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cash_entries`
--
ALTER TABLE `cash_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `daily_sales_reports`
--
ALTER TABLE `daily_sales_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctor_commissions`
--
ALTER TABLE `doctor_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `package_test`
--
ALTER TABLE `package_test`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patient_notifications`
--
ALTER TABLE `patient_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reagents`
--
ALTER TABLE `reagents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `reagent_batches`
--
ALTER TABLE `reagent_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report_results`
--
ALTER TABLE `report_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `test_categories`
--
ALTER TABLE `test_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `test_components`
--
ALTER TABLE `test_components`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
