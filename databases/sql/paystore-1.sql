-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2022 at 12:04 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `paystore`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(155) NOT NULL,
  `activity_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `activity_id`, `user_id`, `role`, `description`, `created_at`, `updated_at`) VALUES
(1, 'cbcb3ad83d8e08a4c2d2e78a588c3174', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2022-12-09 01:00:59 am', '2022-12-09 01:00:59 am'),
(2, 'f9143c71cfdc2d772e63277676b626b2', 'ee61e766467546320854c3446ccde3d4', '0', 'Client PJ Sager payment has been confirmed by Mylene Cas(Admin (Main))', '2022-12-09 01:01:25 am', '2022-12-09 01:01:25 am'),
(3, '8e82b551188158b713ca6ec9d868e1de', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-09 01:02:07 am', '2022-12-09 01:02:07 am'),
(4, 'd07e3f96770e8981e23382e8011dfea6', '91407795a68d9706ec34f316b4ac0c21', '1', 'Client PJ Sager authorized personnel representative has been added by Rhedx Delfin(Admin (Documentation))', '2022-12-09 01:02:46 am', '2022-12-09 01:02:46 am'),
(5, '79bb2576680922f935a8ce55370d11b3', '91407795a68d9706ec34f316b4ac0c21', '1', 'Client PJ Sager requirements has been updated by Rhedx Delfin(Admin (Documentation))', '2022-12-09 01:03:10 am', '2022-12-09 01:03:10 am'),
(6, '7b392952431c87ddac5a5eabd6919f8d', '91407795a68d9706ec34f316b4ac0c21', '1', 'Client PJ Sager contract has been updated by Rhedx Delfin(Admin (Documentation))', '2022-12-09 01:03:46 am', '2022-12-09 01:03:46 am'),
(7, 'c581f84bb126fc08c1e74e03cbcfae6f', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged out', '2022-12-09 01:04:00 am', '2022-12-09 01:04:00 am'),
(8, 'abf4f2bb7683162801d3dc97e9f4158a', 'ee61e766467546320854c3446ccde3d4', '0', 'Client PJ Sager has been approved by Mylene Cas(Admin (Main))', '2022-12-09 01:04:22 am', '2022-12-09 01:04:22 am'),
(9, '1f2c3276986f1c6b75d04305d5d51cfc', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-09 01:05:38 am', '2022-12-09 01:05:38 am'),
(10, '944e40e11c766db7621fe0a313b4c655', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged out', '2022-12-09 01:06:18 am', '2022-12-09 01:06:18 am'),
(11, '5a168664a4e0d79d451bf99211203551', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-09 01:06:30 am', '2022-12-09 01:06:30 am'),
(12, '09b58191e0f0b66e1dda67f953ec5186', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Expenses has been added by, Marga(Credit & Control)\r\n                \r\n                    with (Expense Type : Voucher, Invoice No. : INVC - 000001) data, with\r\n                    \r\n                    amount of : 1000 and total amount of 2000.00', '2022-12-09 01:06:53 am', '2022-12-09 01:06:53 am'),
(13, '16e9a9b8c09b73fb897a518716240a37', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2022-12-09 01:13:43 am', '2022-12-09 01:13:43 am'),
(14, 'c6f1a7ee2b1a5b37965df11376f10e97', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-09 01:15:15 am', '2022-12-09 01:15:15 am'),
(15, 'b1559f3a995f442edc9372cde30c8d62', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Monitor (LED), Brand Name : Philips, quantity of : 1) data, with\r\n                \r\n                price of : ₱ 5000 and total amount of ₱ 5000.', '2022-12-09 01:17:56 am', '2022-12-09 01:17:56 am'),
(16, '778096f1529a48b84a36b3e740f98e91', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'June Genebeso Igat (supplier) has been updated by, Marga(Credit & Control)', '2022-12-09 01:19:39 am', '2022-12-09 01:19:39 am'),
(17, '8cb97ea693ec24a5cc6b5dae19746843', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'June Genebeso Igat (supplier) has been updated by, Marga(Credit & Control)', '2022-12-09 01:19:46 am', '2022-12-09 01:19:46 am'),
(18, '9862a7886e3fde202edcdb8e03679d2c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2022-12-09 02:23:36 am', '2022-12-09 02:23:36 am'),
(19, '52f489b7d2c32af02ada2abeeced2c3f', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-09 02:28:05 am', '2022-12-09 02:28:05 am'),
(20, '8a79088bd1869ab907c9a5be2721283e', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Stock has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Monitor (LED), Brand Name : Philips, quantity of : 3) data, with\r\n                \r\n                price of : ₱ 5000.00 and total amount of ₱ 15000.', '2022-12-09 04:23:33 am', '2022-12-09 04:23:33 am'),
(21, '0a0d96d70636993047b422832af7d8df', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Keyboard, Brand Name : Alias Keyboard, quantity of : 1) data, with\r\n                \r\n                price of : ₱ 500 and total amount of ₱ 500.', '2022-12-09 05:09:00 am', '2022-12-09 05:09:00 am'),
(22, '46a0a97521c2f003812774b376552872', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Stock has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Keyboard, Brand Name : Alias Keyboard, quantity of : 2) data, with\r\n                \r\n                price of : ₱ 500.00 and total amount of ₱ 1000.', '2022-12-09 05:09:12 am', '2022-12-09 05:09:12 am'),
(23, '52aad0a60b97d5740326810d8bc51b45', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : CPU Unit, Brand Name : Ryzen, quantity of : 1) data, with\r\n                \r\n                price of : ₱ 15000 and total amount of ₱ 15000.00', '2022-12-09 05:17:53 am', '2022-12-09 05:17:53 am'),
(24, '199e569e9dc47a828e8c681fdd79f2c2', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2022-12-09 05:48:36 am', '2022-12-09 05:48:36 am'),
(25, '8ad925a3701c07dd9a2a8ca2fa9b16b8', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-09 05:55:53 am', '2022-12-09 05:55:53 am'),
(26, '342084c7c67d7ef42dcb9ee16e3bd890', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item data has been successfully added', '2022-12-09 06:41:22 am', '2022-12-09 06:41:22 am'),
(27, '09eba921302fc8a2e5f5a7b185fa5ac9', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item data has been added by, Marga(Credit & Control)', '2022-12-09 06:43:51 am', '2022-12-09 06:43:51 am'),
(28, '638e4e04838450637b1d224545c8777c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item ID Lace has been added by, Marga(Credit & Control)', '2022-12-09 06:50:09 am', '2022-12-09 06:50:09 am'),
(29, 'e3bd8ba27157e5e35492c735e65fd6cf', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item ID Lace has been successfully deleted by Marga(Credit & Control)', '2022-12-09 06:58:56 am', '2022-12-09 06:58:56 am'),
(30, 'dfeb28f19a4145532adb227800fec858', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item ID Lace has been successfully deleted by Marga(Credit & Control)', '2022-12-09 06:59:10 am', '2022-12-09 06:59:10 am'),
(31, 'cb7dea804261920570a04ed196599773', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item ID Lace has been successfully deleted by Marga(Credit & Control)', '2022-12-09 07:01:06 am', '2022-12-09 07:01:06 am'),
(32, '83d52fa7b063a5e0567f0b5121c7c719', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Signage has been successfully deleted by Marga(Credit & Control)', '2022-12-09 07:01:12 am', '2022-12-09 07:01:12 am'),
(33, 'd731f6f7850b454f9c745dfc4fd5091c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Signage has been added by, Marga(Credit & Control)', '2022-12-09 07:01:31 am', '2022-12-09 07:01:31 am');

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `agent_code` varchar(255) DEFAULT NULL,
  `agent_name` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`id`, `client_id`, `agent_code`, `agent_name`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', 'AC-3DD59FAD', 'TEST', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am'),
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', 'AC-D5FA52A7', 'Mylene Cas', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `approved_applications`
--

CREATE TABLE `approved_applications` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `application_remarks` varchar(255) DEFAULT NULL,
  `date_time_approval` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `approved_applications`
--

INSERT INTO `approved_applications` (`id`, `client_id`, `contract_id`, `application_remarks`, `date_time_approval`, `created_at`, `updated_at`) VALUES
(1, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', 'data', '2022-12-09 01:04:22 am', '2022-12-09 01:04:22 am', '2022-12-09 01:04:22 am');

-- --------------------------------------------------------

--
-- Table structure for table `authorized_representatives`
--

CREATE TABLE `authorized_representatives` (
  `id` int(155) NOT NULL,
  `client_ARID` varchar(255) DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `personnel_name` varchar(255) DEFAULT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `authorized_representatives`
--

INSERT INTO `authorized_representatives` (`id`, `client_ARID`, `client_id`, `personnel_name`, `contact_no`, `position`, `created_at`, `updated_at`) VALUES
(1, 'bb54148d99de3ae9c6a96319ece2b520', 'c68c970c6452ae7d122c08ec9b4b1bcd', 'data', '09178856744', 'data', '2022-12-09 01:02:46 am', '2022-12-09 01:02:46 am');

-- --------------------------------------------------------

--
-- Table structure for table `authorized_representative_ids`
--

CREATE TABLE `authorized_representative_ids` (
  `id` int(155) NOT NULL,
  `client_ARID` varchar(255) DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `authorized_representative_ids`
--

INSERT INTO `authorized_representative_ids` (`id`, `client_ARID`, `client_id`, `image`, `created_at`, `updated_at`) VALUES
(1, 'bb54148d99de3ae9c6a96319ece2b520', 'c68c970c6452ae7d122c08ec9b4b1bcd', '45704403_2077597232297412_1134303950955085824_n.jpg', '2022-12-09 01:02:46 am', '2022-12-09 01:02:46 am');

-- --------------------------------------------------------

--
-- Table structure for table `availed_packages`
--

CREATE TABLE `availed_packages` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `package_category_id` varchar(255) DEFAULT NULL,
  `package_name` varchar(255) DEFAULT NULL,
  `years_of_term` varchar(255) DEFAULT NULL,
  `package_price` varchar(255) DEFAULT NULL,
  `amount_paid` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `availed_packages`
--

INSERT INTO `availed_packages` (`id`, `client_id`, `contract_id`, `package_category_id`, `package_name`, `years_of_term`, `package_price`, `amount_paid`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', 'b6bfa38839ff5755b535c04adfad2988', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am'),
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', '4478ed95362bae2cde464eca4a866901', 'SILVER PRO (3Y)', '3', '150000.00', '150000.00', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `bdo_bank_transfers`
--

CREATE TABLE `bdo_bank_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `bdo_reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `bpi_bank_transfers`
--

CREATE TABLE `bpi_bank_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `bpi_reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `cebuana_transfers`
--

CREATE TABLE `cebuana_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `control_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `name_of_franchisee` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `age` varchar(255) DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) DEFAULT NULL,
  `present_address` varchar(255) DEFAULT NULL,
  `permanent_address` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `years_of_residency` varchar(255) DEFAULT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `primary_id` varchar(255) DEFAULT NULL,
  `secondary_id` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_id`, `contract_id`, `name_of_franchisee`, `date_of_birth`, `age`, `place_of_birth`, `nationality`, `present_address`, `permanent_address`, `zip_code`, `years_of_residency`, `contact_no`, `email_address`, `primary_id`, `secondary_id`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', 'b6bfa38839ff5755b535c04adfad2988', 'TEST DUMMY ACCT', '1991-03-07', '31', 'Pangasinan', 'Filipino', 'Alexander St brgy Poblacion Urdaneta City Pangasinan', 'Alexander St brgy Poblacion Urdaneta City Pangasinan', '2428', '10', '09493449156', 'RHEDDELFIN.TRIPPYTIX@GMAIL.COM', '2', '17', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am'),
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', 'PJ Sager', '1995-12-09', '26', 'Villasis, Pangasinan', 'Filipino', 'Villasis, Pangasinan', 'Villasis, Pangasinan', '2428', '27', '09178854677', 'sagerpj311@gmail.com', '0', '0', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `contracts`
--

CREATE TABLE `contracts` (
  `id` int(155) NOT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `start_contract` date DEFAULT NULL,
  `end_contract` date DEFAULT NULL,
  `term` varchar(255) DEFAULT NULL,
  `date_of_termination` date DEFAULT NULL,
  `contract_remarks` varchar(255) DEFAULT NULL,
  `contract_status` varchar(255) DEFAULT NULL,
  `application_type` varchar(255) DEFAULT NULL,
  `application_status` varchar(255) DEFAULT NULL,
  `account_status` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) DEFAULT NULL,
  `date_time_application` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contracts`
--

INSERT INTO `contracts` (`id`, `contract_id`, `client_id`, `start_contract`, `end_contract`, `term`, `date_of_termination`, `contract_remarks`, `contract_status`, `application_type`, `application_status`, `account_status`, `payment_status`, `date_time_application`, `created_at`, `updated_at`) VALUES
(1, 'b6bfa38839ff5755b535c04adfad2988', 'fe600b6bb2e27fa35b38efab77764171', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am'),
(2, '7fd1398226513a6c9bffd4bbf111df1b', 'c68c970c6452ae7d122c08ec9b4b1bcd', '2022-12-09', '2025-12-09', '3Y', '2025-12-09', 'data', '1', '1', '1', '0', '1', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am', '2022-12-09 01:04:22 am');

-- --------------------------------------------------------

--
-- Table structure for table `declined_applications`
--

CREATE TABLE `declined_applications` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `application_remarks` varchar(255) DEFAULT NULL,
  `date_time_declined` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `disapproved_applications`
--

CREATE TABLE `disapproved_applications` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) NOT NULL,
  `application_remarks` varchar(255) DEFAULT NULL,
  `date_time_disapproved` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tin_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_expense` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_expense` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `tin_no`, `invoice_no`, `type_expense`, `description`, `quantity`, `amount`, `total_amount`, `requested_by`, `date_expense`, `created_at`, `updated_at`) VALUES
(1, NULL, 'INVC - 000001', '1', 'data', '2', '1000', '2000.00', 'data', '2022-12-09', '2022-12-09 01:06:53 am', '2022-12-09 01:06:53 am');

-- --------------------------------------------------------

--
-- Table structure for table `gcash_transfers`
--

CREATE TABLE `gcash_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `gcash_reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gcash_transfers`
--

INSERT INTO `gcash_transfers` (`id`, `client_id`, `contract_id`, `gcash_reference_no`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', 'b6bfa38839ff5755b535c04adfad2988', 'RF-12345678910, ', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_stocks`
--

CREATE TABLE `inventory_stocks` (
  `id` int(155) NOT NULL,
  `inventory_id` varchar(255) DEFAULT NULL,
  `item_id` varchar(255) DEFAULT NULL,
  `supplier_id` varchar(255) DEFAULT NULL,
  `brand_name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `total_price` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory_stocks`
--

INSERT INTO `inventory_stocks` (`id`, `inventory_id`, `item_id`, `supplier_id`, `brand_name`, `description`, `quantity`, `price`, `total_price`, `date`, `created_at`, `updated_at`) VALUES
(2, '6979b16462e1b9262aa70390b368a30a', '235BACD9FE', 'fecfea2dbbee632bc8c1ea2024835475', 'Philips', 'data', '4', '5000.00', '20000.00', '2022-12-09', '2022-12-09 01:17:56 am', '2022-12-09 04:23:33 am'),
(3, '567282b42093b6804c5351b990194277', '57130E228C', 'fecfea2dbbee632bc8c1ea2024835475', 'Alias Keyboard', 'data', '3', '500.00', '1500.00', '2022-12-09', '2022-12-09 05:09:00 am', '2022-12-09 05:09:12 am'),
(4, 'c7b442872d9dc0b7808998568ee155ca', 'CABF67B0BE', 'fecfea2dbbee632bc8c1ea2024835475', 'Ryzen', 'data', '1', '15000.00', '15000.00', '2022-12-09', '2022-12-09 05:17:53 am', '2022-12-09 05:17:53 am');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(155) NOT NULL,
  `item_id` varchar(255) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `item_id`, `item_name`, `created_at`, `updated_at`) VALUES
(1, 'CABF67B0BE', 'CPU Unit', '2022-05-03 02:32:05pm', NULL),
(2, '235BACD9FE', 'Monitor (LED)', '2022-05-03 02:32:05pm', NULL),
(3, 'A49874F26F', 'Mouse', '2022-05-03 02:32:05pm', NULL),
(4, '57130E228C', 'Keyboard', '2022-05-03 02:32:05pm', NULL),
(5, '31E218852E', 'Headset', '2022-05-03 02:32:05pm', NULL),
(6, '0D1ED96F7E', 'Speaker', '2022-05-03 02:32:05pm', NULL),
(7, 'EBE31693E6', 'Automatic Voltage Regulator (AVR)', '2022-05-03 02:32:05pm', NULL),
(8, 'FDBB227980', 'Printer', '2022-05-03 02:32:05pm', NULL),
(9, 'EAD382C4AD', 'Coupon Bond', '2022-05-03 02:32:05pm', NULL),
(10, 'D3C6ADD990', 'Photopaper', '2022-05-03 02:32:05pm', NULL),
(11, '0DA806A676', 'Tarpaulin', '2022-05-03 02:32:05pm', NULL),
(14, '38F06CA245', 'Signage', '2022-12-09 07:01:31 am', '2022-12-09 07:01:31 am');

-- --------------------------------------------------------

--
-- Table structure for table `metro_bank_transfers`
--

CREATE TABLE `metro_bank_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `metrobank_reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `over_counter_transfers`
--

CREATE TABLE `over_counter_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `over_counter_transfers`
--

INSERT INTO `over_counter_transfers` (`id`, `client_id`, `contract_id`, `reference_no`, `created_at`, `updated_at`) VALUES
(1, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', 'RFID38427', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(155) NOT NULL,
  `package_id` varchar(255) DEFAULT NULL,
  `package_image` varchar(255) DEFAULT NULL,
  `package_title` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `package_id`, `package_image`, `package_title`, `created_at`, `updated_at`) VALUES
(1, '19bf91010142a720a6e25629561ec994', 'premium-account.jpg', 'PREMIUM ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(2, '7388a7289fbea7a12e989b874ec33d3e', 'silver-account.jpg', 'SILVER ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(3, '14f062e97b569fb5b97177dafa484f73', 'gold-account.jpg', 'GOLD ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(4, 'acac717515efbc306e99037dbdfd5690', 'atm-withdrawal.jpg', 'ATM WITHDRAWAL', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(5, 'bbc0e6b9e49ffad6faee00e31ce9676f', 'credit-swiper.jpg', 'CREDIT SWIPER', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

-- --------------------------------------------------------

--
-- Table structure for table `package_categories`
--

CREATE TABLE `package_categories` (
  `id` int(155) NOT NULL,
  `package_id` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `package_name` varchar(255) DEFAULT NULL,
  `package_type` varchar(255) DEFAULT NULL,
  `service_offers` varchar(1000) DEFAULT NULL,
  `package_inclusions` varchar(1000) DEFAULT NULL,
  `package_price` varchar(255) DEFAULT NULL,
  `renewal_upgrade_descriptions` varchar(1000) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `package_categories`
--

INSERT INTO `package_categories` (`id`, `package_id`, `category_id`, `package_name`, `package_type`, `service_offers`, `package_inclusions`, `package_price`, `renewal_upgrade_descriptions`, `created_at`, `updated_at`) VALUES
(1, '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'PREMIUM LITE', 'LT', 'Airline Booking (Domestic & International), Holiday Package, Hotel Booking, Car Rentals, Ferry Booking, Travel Insurance, Passport & Visa Processing, NBI Appointment, Apostille Assistance, Bus Booking, Hotel Helpline Booking, Itinerary Helpline Booking, Flying Helpline Ticket, PSA Assistance,', 'Lifetime Franchise, 1K E-wallet Fund, 1 Tarpaulin (Soft copy), Manual Guideline (Soft copy), Free Business Logo Layout with GIF, Portal Logo, Certificate of Affiliation, Bus Booking, Unlimited Training, 24/7 Customer Support,', '14990', 'to Silver PRO (3 Years) <i class=\"ri-arrow-right-line\"></i> ₱ 135,000.00 | to Silver PRO (5 Years) <i class=\"ri-arrow-right-line\"></i> ₱ 215,000.00 | to Silver PRO (Life Time) <i class=\"ri-arrow-right-line\"></i> ₱ 290,000.00', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(2, '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'PREMIUM PRO', 'LT', 'Airline Booking (Domestic & International), Holiday Package, Hotel Booking, Car Rentals, Ferry Booking, Travel Insurance, Passport & Visa Processing, NBI Appointment, Apostille Assistance, Bus Booking, Hotel Helpline Booking, Itinerary Helpline Booking, Flying Helpline Ticket, PSA Assistance,', 'Lifetime Franchise, 1K E-wallet Fund, 1 Tarpaulin (Soft copy), Manual Guideline (Soft copy), Free Business Logo Layout with GIF, Portal Logo, Certificate of Affiliation, Bus Booking, Unlimited Training, 24/7 Customer Support,', '30000', 'to Silver PRO (3 Years) <i class=\"ri-arrow-right-line\"></i> ₱ 135,000.00 | to Silver PRO (5 Years) <i class=\"ri-arrow-right-line\"></i> ₱ 215,000.00 | to Silver PRO (Life Time) <i class=\"ri-arrow-right-line\"></i> ₱ 290,000.00', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(3, '7388a7289fbea7a12e989b874ec33d3e', '0f816d2258620e0b32438b4737da42b4', 'SILVER LITE', '3Y', 'Remittances, Bills Payment, E-loading, ATM Withdrawal (Optional),', '3 Pcs Office Posters\n1 Flash Drive (jingle & layouts),\n1 Pad A6 Receipt Paper\n1 Pad Fill up form, 1 Staff Uniform, 1 ID Lace, 1 GCASH Scan-to-pay Standee, 1 Manual Guideline Handbook, Free Business Logo Layout with GIF portal logo, 3 Years Franchise,', '100000', 'Renewable <i class=\"ri-arrow-right-line\"></i> ₱ 75,000.00 | Upgrade to Silver LITE (5 Years) <i class=\"ri-arrow-right-line\"></i> ₱ 100,000.00 |\nUpgrade to Silver LITE (Life Time) <i class=\"ri-arrow-right-line\"></i> ₱ 230,000.00', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(4, '7388a7289fbea7a12e989b874ec33d3e', '380070fab67a3bbf160c905908a56c2e', 'SILVER LITE', '5Y', 'Remittances, Bills Payment, E-loading, ATM Withdrawal (Optional),', '3 Pcs Office Posters, 1 Flash Drive (jingle & layouts), 1 Pad A6 Receipt Paper, 1 Pad Fill up form, 1 Staff Uniform, 1 ID Lace, 1 GCASH Scan-to-pay Standee, 1 Manual Guideline Handbook, Free Business Logo Layout with GIF portal logo, 5 Years Franchise,', '150000', 'Renewable <i class=\"ri-arrow-right-line\"></i> ₱ 100,000.00 | Upgrade to Silver LITE (Life Time) <i class=\"ri-arrow-right-line\"></i> ₱ 230,000.00', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(5, '7388a7289fbea7a12e989b874ec33d3e', '63031a8edcd2e78e0f2c90cc83ed26b8', 'SILVER LITE', 'LT', 'Remittances, Bills Payment, E-loading, ATM Withdrawal (Optional),', '3 Pcs Office Posters, 1 Flash Drive (jingle & layouts), 1 Pad A6 Receipt Paper, 1 Pad Fill up form, 1 Staff Uniform, 1 ID Lace, 1 GCASH Scan-to-pay Standee, 1 Manual Guideline Handbook, Free Business Logo Layout with GIF portal logo, Life Time Franchise,', '288000', 'Upgrade to GOLD <i class=\"ri-arrow-right-line\"></i> (Not available yet)', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(6, '7388a7289fbea7a12e989b874ec33d3e', '4478ed95362bae2cde464eca4a866901', 'SILVER PRO', '3Y', 'Remittance, Bills Payment, Airline Ticketing, E Loading, Money Transfer, Bank Deposit, Holiday Package, Airline Booking (Domestic & International), Hotel Bookings, Car Rentals, Ferry Booking, Travel Insurance, Visa Processing, NBI Appointment, Apostille Helpline, Bus Booking, PSA Assistance, ATM Withdrawal (Optional),', '(1) Free Computer Set, (1) Free 3 in 1 Printer w/ Ink Set, 3 pcs Office Posters, 2 pcs Staff Uniform, 2 pcs ID Lace, 3 Pads Fill up forms, 3 Pads A6 Receipt Paper, 1 Paystore Banner, 50 pcs Marketing Flyers, Manual Guideline Handbook, 1 Flash Drive (jingle & layouts), 1 Grand Opening Banner, 1 GCASH Scan-to-pay Standee, Free AMLA Certification, Free Certificate of Affiliation, Free Business Logo Layout with GIF portal logo, 24/7 Customer Support, 3 Years Franchise,', '150000', 'Renewable <i class=\"ri-arrow-right-line\"></i> ₱ 80,000.00 | Upgrade to Silver Pro (5 Years) <i class=\"ri-arrow-right-line\"></i> ₱ 150,000.00, | Upgrade to Silver Pro (Life Time) <i class=\"ri-arrow-right-line\"></i> ₱ 250,000.00 | to GOLD <i class=\"ri-arrow-right-line\"></i> (Not available yet)', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(7, '7388a7289fbea7a12e989b874ec33d3e', '8995f453b4f54a059f9c006de18b9ee7', 'SILVER PRO', '5Y', 'Remittance, Bills Payment, Airline Ticketing, E Loading, Money Transfer, Bank Deposit, Holiday Package, Airline Booking (Domestic & International), Hotel Bookings, Car Rentals, Ferry Booking, Travel Insurance, Visa Processing, NBI Appointment, Apostille Helpline, Bus Booking, PSA Assistance, ATM Withdrawal (Optional),', '10k E-wallet Fund, (1) Computer Set, (1) Free 3 in 1 Printer w/ Ink Set, 3 pcs Office Posters, 2 pcs Staff Uniform,2 pcs ID Lace, 3 Pads Fill up forms, 3 Pads A6 Receipt Paper, 1 Paystore Banner, 50 pcs Marketing Flyers, Manual Guideline Handbook, 1 Flash Drive (jingle & layouts), 1 Grand Opening Banner, 1 GCASH Scan-to-pay Standee, Free AMLA Certification, Free Certificate of Affiliation, Free Business Logo Layout with GIF portal logo, 24/7 Customer Support, 5 Years Franchise,', '230000', 'Renewable <i class=\"ri-arrow-right-line\"></i> ₱ 150,000.00 | Upgrade to Silver PRO (Life Time) <i class=\"ri-arrow-right-line\"></i> ₱ 250,000.00 | Upgrade to GOLD <i class=\"ri-arrow-right-line\"></i> (Not available yet)', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(8, '7388a7289fbea7a12e989b874ec33d3e', '2e8e3730e6c5d75f64793df89a6bba45', 'SILVER PRO', 'LT', 'Remittance, Bills Payment, Airline Ticketing, E Loading, Money Transfer, Bank Deposit, Holiday Package, Airline Booking (Domestic & International), Hotel Bookings, Car Rentals, Ferry Booking, Travel Insurance, Visa Processing, NBI Appointment, Apostille Helpline, Bus Booking, PSA Assistance, ATM Withdrawal (Optional),', '10k E-wallet Fund, (1) Computer Set, (1) Free 3 in 1 Printer w/ Ink Set, 3 pcs Office Posters, 2 pcs Staff Uniform,2 pcs ID Lace, 3 Pads Fill up forms, 3 Pads A6 Receipt Paper, 1 Paystore Banner, 50 pcs Marketing Flyers, Manual Guideline Handbook, 1 Flash Drive (jingle & layouts), 1 Grand Opening Banner, 1 GCASH Scan-to-pay Standee, Free AMLA Certification, Free Certificate of Affiliation, Free Business Logo Layout with GIF portal logo, 24/7 Customer Support, Life Time Franchise,', '305000', 'Upgrade to GOLD <i class=\"ri-arrow-right-line\"></i> (Not available yet)', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(10, '14f062e97b569fb5b97177dafa484f73', '095dd2c465a22e5255a3475dc8deb056', 'GOLD', 'NOT AVAILABLE', NULL, NULL, NULL, NULL, '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(11, 'acac717515efbc306e99037dbdfd5690', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL', 'LT', 'Cashout (Withdrawal), Balance Inquiry (optional to franchisee for Extra Income), Cash Advance for Credit Holders,', '(1) pc. Unit of Wireless Portable Machine, (5) pcs. Thermal Paper, 1 Year Device Warranty (Replacement), Free Training & Technical Assistance, Free Shipping Nationwide,', '30000', 'No Monthly Quota | No Monthly Fees | Unlimited Transactions per day | Easy to use | Life Time Use', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'),
(12, 'bbc0e6b9e49ffad6faee00e31ce9676f', '8507aaa0eda960dd4fa94167fab16a82', 'CREDIT SWIPER', 'LT', 'Cashout (Withdrawal), Balance Inquiry (optional to franchisee for Extra Income), Cash Advance for Credit Holders,', '(1) pc. Unit of Wireless Portable Machine, (3) pcs. Thermal Paper, 1 Year Device Warranty (Replacement) , Free Training & Technical Assistance, Free Shipping Nationwide,', '25000', 'No Monthly Quota | No Monthly Fees | Unlimited Transactions per day | Easy to use | Life Time Use', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

-- --------------------------------------------------------

--
-- Table structure for table `paymaya_transfers`
--

CREATE TABLE `paymaya_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `paymaya_reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payment_slips`
--

CREATE TABLE `payment_slips` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `payment_slip` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment_slips`
--

INSERT INTO `payment_slips` (`id`, `client_id`, `contract_id`, `payment_slip`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', 'b6bfa38839ff5755b535c04adfad2988', '311886435_546967650591447_3676930746793735506_n.png', '2022-12-01 10:26:12 am', '2022-12-01 10:26:12 am'),
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', '20160428-mar-roxas-receipt.jpg', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `paypal_transfers`
--

CREATE TABLE `paypal_transfers` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `paypal_reference_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `request_for_cancellations`
--

CREATE TABLE `request_for_cancellations` (
  `id` int(155) NOT NULL,
  `request_form_id` varchar(255) DEFAULT NULL,
  `requested_by` varchar(255) DEFAULT NULL,
  `response_id` varchar(255) DEFAULT NULL,
  `request_id` varchar(255) DEFAULT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `refund_amount` varchar(255) DEFAULT NULL,
  `request_remarks` varchar(255) DEFAULT NULL,
  `date_process` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `requirements`
--

CREATE TABLE `requirements` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `valid_ids` varchar(255) DEFAULT NULL,
  `brgy_clearance` varchar(255) DEFAULT NULL,
  `dti` varchar(255) DEFAULT NULL,
  `vicinity_map` varchar(255) DEFAULT NULL,
  `picture_business` varchar(255) DEFAULT NULL,
  `mayors_permit` varchar(255) DEFAULT NULL,
  `MP_new` varchar(255) DEFAULT NULL,
  `MP_ex` varchar(255) DEFAULT NULL,
  `active_bank_account` varchar(255) DEFAULT NULL,
  `bir_permit` varchar(255) DEFAULT NULL,
  `BP_new` varchar(255) DEFAULT NULL,
  `BP_ex` varchar(255) DEFAULT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `office_address` varchar(255) DEFAULT NULL,
  `requirements_remarks` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `requirements`
--

INSERT INTO `requirements` (`id`, `client_id`, `valid_ids`, `brgy_clearance`, `dti`, `vicinity_map`, `picture_business`, `mayors_permit`, `MP_new`, `MP_ex`, `active_bank_account`, `bir_permit`, `BP_new`, `BP_ex`, `owner_name`, `company_name`, `company_email`, `office_address`, `requirements_remarks`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am'),
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '1', '1', NULL, '1', '1', '1', '1', '0', NULL, '1', '0', '1', 'data', 'data', 'data@yahoo.com', 'data', 'data', '2022-12-09 12:55:40 am', '2022-12-09 01:03:10 am');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(155) NOT NULL,
  `supplier_id` varchar(255) DEFAULT NULL,
  `supplier_name` varchar(255) DEFAULT NULL,
  `supplier_company` varchar(255) DEFAULT NULL,
  `supplier_address` varchar(255) DEFAULT NULL,
  `supplier_email` varchar(255) DEFAULT NULL,
  `supplier_contact_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_id`, `supplier_name`, `supplier_company`, `supplier_address`, `supplier_email`, `supplier_contact_no`, `created_at`, `updated_at`) VALUES
(1, 'fecfea2dbbee632bc8c1ea2024835475', 'June Genebeso Igat', 'Emperor Prints', 'Blk. 12 Pamasawata III C3 Road Dagat  Dagatan Caloocan City, Metro Manila', 'emperorprints1997@gmail.com', '09456720086', '2022-12-05 09:37:55 am', '2022-12-09 01:19:46 am');

-- --------------------------------------------------------

--
-- Table structure for table `surveys`
--

CREATE TABLE `surveys` (
  `id` int(155) NOT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `question_a` varchar(255) DEFAULT NULL,
  `question_b` varchar(255) DEFAULT NULL,
  `question_c` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `surveys`
--

INSERT INTO `surveys` (`id`, `client_id`, `question_a`, `question_b`, `question_c`, `created_at`, `updated_at`) VALUES
(1, 'fe600b6bb2e27fa35b38efab77764171', 'Friend/Relative', '', '', '2022-12-01 10:26:11 am', '2022-12-01 10:26:11 am'),
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', 'Referral', 'data', 'data', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(155) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `inventory_id` varchar(255) DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `equipment` varchar(255) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `total_price` varchar(255) DEFAULT NULL,
  `added_tax` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `date_transaction` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(155) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `user_profile` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `plain` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `role`, `user_profile`, `name`, `email`, `password`, `plain`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ee61e766467546320854c3446ccde3d4', '0', '298567100_3230769807240384_2118980025988741065_n.jpg', 'Mylene Cas', 'mylenecaschuan@yahoo.com', '3412724ff13da750fc19e1624153d9a3', 'admin2022!', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am'),
(2, 'a4bc599397f98522299af26c057ee71f', '2', NULL, 'Billy Ragasa', 'billy@paystorecenter.com', '0a44e167585daafd3bd6f09fb8c02c17', 'Paystore123', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am'),
(3, 'd4c143f004d88b7286e6f999dea9d0d7', '3', NULL, 'Marga', 'marga@paystorecenter.com', 'f93aac1b243c9ae234f2e3278da9821b', 'creditcontrol2022', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am'),
(4, '91407795a68d9706ec34f316b4ac0c21', '1', NULL, 'Rhedx Delfin', 'rhedx@paystorecenter.com', '0cc69ed1622b6bff4609c3d153da4745', '5nyh8svs', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approved_applications`
--
ALTER TABLE `approved_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authorized_representatives`
--
ALTER TABLE `authorized_representatives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authorized_representative_ids`
--
ALTER TABLE `authorized_representative_ids`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `availed_packages`
--
ALTER TABLE `availed_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bdo_bank_transfers`
--
ALTER TABLE `bdo_bank_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bpi_bank_transfers`
--
ALTER TABLE `bpi_bank_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cebuana_transfers`
--
ALTER TABLE `cebuana_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contracts`
--
ALTER TABLE `contracts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `declined_applications`
--
ALTER TABLE `declined_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disapproved_applications`
--
ALTER TABLE `disapproved_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gcash_transfers`
--
ALTER TABLE `gcash_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `metro_bank_transfers`
--
ALTER TABLE `metro_bank_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `over_counter_transfers`
--
ALTER TABLE `over_counter_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package_categories`
--
ALTER TABLE `package_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paymaya_transfers`
--
ALTER TABLE `paymaya_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_slips`
--
ALTER TABLE `payment_slips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paypal_transfers`
--
ALTER TABLE `paypal_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request_for_cancellations`
--
ALTER TABLE `request_for_cancellations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requirements`
--
ALTER TABLE `requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surveys`
--
ALTER TABLE `surveys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `approved_applications`
--
ALTER TABLE `approved_applications`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authorized_representatives`
--
ALTER TABLE `authorized_representatives`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authorized_representative_ids`
--
ALTER TABLE `authorized_representative_ids`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `availed_packages`
--
ALTER TABLE `availed_packages`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bdo_bank_transfers`
--
ALTER TABLE `bdo_bank_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bpi_bank_transfers`
--
ALTER TABLE `bpi_bank_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cebuana_transfers`
--
ALTER TABLE `cebuana_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contracts`
--
ALTER TABLE `contracts`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `declined_applications`
--
ALTER TABLE `declined_applications`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `disapproved_applications`
--
ALTER TABLE `disapproved_applications`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gcash_transfers`
--
ALTER TABLE `gcash_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `metro_bank_transfers`
--
ALTER TABLE `metro_bank_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `over_counter_transfers`
--
ALTER TABLE `over_counter_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `package_categories`
--
ALTER TABLE `package_categories`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `paymaya_transfers`
--
ALTER TABLE `paymaya_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_slips`
--
ALTER TABLE `payment_slips`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `paypal_transfers`
--
ALTER TABLE `paypal_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `request_for_cancellations`
--
ALTER TABLE `request_for_cancellations`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requirements`
--
ALTER TABLE `requirements`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surveys`
--
ALTER TABLE `surveys`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
