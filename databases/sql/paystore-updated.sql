-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 26, 2023 at 12:05 AM
-- Server version: 10.5.13-MariaDB-cll-lve
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u665191906_paystore_FS`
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
  `description` varchar(1000) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `activity_id`, `user_id`, `role`, `description`, `created_at`, `updated_at`) VALUES
(1, 'cf5b60522777d85fe639f5e033107b88', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Ryzen (CPU Unit), \r\n                Quantity : 1, \r\n                Price : 15000.00,\r\n                Markup Percentage : 15000.00', '2022-12-10 09:08:58 pm', '2022-12-10 09:08:58 pm'),
(2, '1a61b377d831bba5e848a9185c70d410', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Ryzen (CPU Unit), \r\n                Quantity : 1, \r\n                Price : 15000.00,\r\n                Markup Percentage : 1', '2022-12-10 09:10:15 pm', '2022-12-10 09:10:15 pm'),
(3, 'd10ccb0e54c281c5f01ba1171a05116a', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Ryzen (CPU Unit), \r\n                Quantity : 1, \r\n                Price : 15.000,00,\r\n                Markup Percentage : ', '2022-12-10 09:13:09 pm', '2022-12-10 09:13:09 pm'),
(4, 'f328679b1cf7d2a4bfcbb0d8332f32df', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Philips (Monitor (LED)), \r\n                Quantity : 1, \r\n                Price : 5.000,00,\r\n                Markup Percentage : %\r\n                Total Amount of : 5.000,00)', '2022-12-10 09:14:27 pm', '2022-12-10 09:14:27 pm'),
(5, 'c3e1207e8a1ddaa723b0d75b92925087', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : CPU Unit (Brand name : Ryzen),\r\n                Quantity : 1, \r\n                Price : 15,000.00,\r\n                Markup Percentage : 0%\r\n                Total Amount of : 15,000.00)', '2022-12-10 09:19:36 pm', '2022-12-10 09:19:36 pm'),
(6, 'ece49f5cc7f500b2cce2779a1795b49b', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Monitor (LED) (Brand name : Philips),\r\n                Quantity : 1, \r\n                Price : 5,000.00,\r\n                Markup Percentage : 0%\r\n                Total Amount of : 5,050.00)', '2022-12-10 09:19:50 pm', '2022-12-10 09:19:50 pm'),
(7, 'b947fbb8fb15c73e1f06fc7aa9f76a47', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : CPU Unit (Brand name : Ryzen),\r\n                Quantity : 1, \r\n                Price : 15,000.00,\r\n                Markup Percentage : 2%\r\n                Total Amount of : 15,300.00)', '2022-12-10 09:23:56 pm', '2022-12-10 09:23:56 pm'),
(8, '03328c961d2b3507868ca4b959bf4636', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-11 08:11:36 am', '2022-12-11 08:11:36 am'),
(9, '84854b08ff5d9418871c11bae18643e8', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-11 09:39:19 am', '2022-12-11 09:39:19 am'),
(10, '246ed66b89a1295faa754bc02272572e', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Stock has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : CPU Unit, Brand Name : Ryzen, quantity of : 1) data, with\r\n                \r\n                price of : ₱ 15000.00 and total amount of ₱ 15000.00', '2022-12-11 09:40:08 am', '2022-12-11 09:40:08 am'),
(11, '7792e4647e35597d3f45904d77daebc9', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2022-12-11 10:16:47 am', '2022-12-11 10:16:47 am'),
(12, '25b0118aadde82ef38c911c181a9c8a2', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-11 05:55:24 pm', '2022-12-11 05:55:24 pm'),
(13, 'e7e8822f570bc04863028cd0abc1d2ff', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Rollup Banner has been added by, Marga(Credit & Control)', '2022-12-11 05:56:37 pm', '2022-12-11 05:56:37 pm'),
(14, 'ba6920e198eb34b53dfd868c1fedb84d', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-12 09:55:58 am', '2022-12-12 09:55:58 am'),
(15, '57ee4599ad6953d53b95f6e0a64529db', '91407795a68d9706ec34f316b4ac0c21', '1', 'Client PJ Sager requirements has been updated by Rhedx Delfin(Admin (Documentation))', '2022-12-12 09:56:29 am', '2022-12-12 09:56:29 am'),
(16, '47f30b08594d680474721279bbf97e5c', '91407795a68d9706ec34f316b4ac0c21', '1', 'Client PJ Sager contract has been updated by Rhedx Delfin(Admin (Documentation))', '2022-12-12 09:56:47 am', '2022-12-12 09:56:47 am'),
(17, '16d4aff3a87873ba40b3d5730b7dbab4', '91407795a68d9706ec34f316b4ac0c21', '1', 'TEST DUMMY ACCT 2 details has been updated by Rhedx Delfin(Admin (Documentation))', '2022-12-12 09:57:15 am', '2022-12-12 09:57:15 am'),
(18, '6cedf0d72aa1c8fbe6e36330a263741a', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-12 01:38:46 pm', '2022-12-12 01:38:46 pm'),
(19, '99e3e080f79a0c79cabc84cc5f0daaed', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-12 02:01:03 pm', '2022-12-12 02:01:03 pm'),
(20, '8d7698e40adbe6b31ddce83deb1c2f8b', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged out', '2022-12-12 02:01:14 pm', '2022-12-12 02:01:14 pm'),
(21, '0aff31c812d1b68dd5739815557f73d9', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-12 02:03:14 pm', '2022-12-12 02:03:14 pm'),
(22, '9c02eb176c490149fc2d059fe3d3078d', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : CPU Unit (Brand name : Ryzen),\r\n                Quantity : 1, \r\n                Price : 15,000.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )', '2022-12-12 02:36:25 pm', '2022-12-12 02:36:25 pm'),
(23, '081ee3ea09ee72098a8d1b2520082964', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : CPU Unit (Brand name : Ryzen),\r\n                Quantity : 1, \r\n                Price : 15,000.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )', '2022-12-12 02:36:35 pm', '2022-12-12 02:36:35 pm'),
(24, 'bb6b65fadfd7271d6e01d433511545c3', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : CPU Unit (Brand name : Ryzen),\r\n                Quantity : 1, \r\n                Price : 15,000.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )', '2022-12-12 02:37:05 pm', '2022-12-12 02:37:05 pm'),
(25, '51d955e2f8d015df2b0c60edd524f067', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Stock has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : CPU Unit, Brand Name : Ryzen, quantity of : 1) data, with\r\n                \r\n                price of : ₱ 15000.00 and total amount of ₱ 15000.00', '2022-12-12 02:38:38 pm', '2022-12-12 02:38:38 pm'),
(26, 'd2c380a9a9a80c812e7ae9def3a9e597', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : CPU Unit (Brand name : Ryzen),\r\n                Quantity : 1, \r\n                Price : 15,000.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )', '2022-12-12 02:40:24 pm', '2022-12-12 02:40:24 pm'),
(27, '10dba1c887eb8e399970fab71ec34ec6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'BRAND X COMPUTER SHOP (supplier) has been added by, Marga(Credit & Control)', '2022-12-12 02:42:15 pm', '2022-12-12 02:42:15 pm'),
(28, 'c724328b645fc8a5bfad281b8c0e551c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Speaker, Brand Name : 4TECH, quantity of : 5) Wireless Speaker, with\r\n                \r\n                price of : ₱ 600.00 and total amount of ₱ 3000.00', '2022-12-12 02:43:55 pm', '2022-12-12 02:43:55 pm'),
(29, '5fbb0752b1bd95003486e10e0ef72c86', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Tarpaulin has been added by, Marga(Credit & Control)', '2022-12-12 02:44:40 pm', '2022-12-12 02:44:40 pm'),
(30, '00a6bab9d7433439d2c9bf0d7d9e3f61', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Tarpaulin has been successfully deleted by Marga(Credit & Control)', '2022-12-12 02:46:07 pm', '2022-12-12 02:46:07 pm'),
(31, '6977dcee89010ea42f8a7544bec8468e', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Flyers has been added by, Marga(Credit & Control)', '2022-12-12 02:46:25 pm', '2022-12-12 02:46:25 pm'),
(32, '7b4ff33741253a811563ddfa2bd46ae6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Speaker (Brand name : 4TECH),\r\n                Quantity : 1, \r\n                Price : 600.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )', '2022-12-12 02:47:29 pm', '2022-12-12 02:47:29 pm'),
(33, '776e80ab1b4db1c77e7f7d31a8b49a5b', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-12 03:08:21 pm', '2022-12-12 03:08:21 pm'),
(34, '7548aa50f70cb6b13c541775db555985', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Office Chair has been added by, Marga(Credit & Control)', '2022-12-12 03:14:42 pm', '2022-12-12 03:14:42 pm'),
(35, '8deaf2f6d80edd35d835e4d7112fd4b6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-13 08:14:35 am', '2022-12-13 08:14:35 am'),
(36, 'd44fe5f197ec20be4797ad9384d92b03', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-13 08:38:54 am', '2022-12-13 08:38:54 am'),
(37, 'de1492e4854bd3b2640f0ab545bd928f', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item Bond paper (A4) has been added by, Marga(Credit & Control)', '2022-12-13 09:12:46 am', '2022-12-13 09:12:46 am'),
(38, '3979cc9474d2708900552c679061ad4c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Bond paper (A4), Brand Name : Brand X, quantity of : 5) 100 pages, with\r\n                \r\n                price of : ₱ 300.00 and total amount of ₱ 1500.00', '2022-12-13 09:14:42 am', '2022-12-13 09:14:42 am'),
(39, '42b2115142389040a43d2dc6e1f4a85c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Bond paper (A4) (Brand name : Brand X),\r\n                Quantity : 1, \r\n                Price : 300.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : 315.00)', '2022-12-13 09:16:06 am', '2022-12-13 09:16:06 am'),
(40, 'f484c5022a1e47a6caf9e0a1eadc0eed', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-13 11:40:55 am', '2022-12-13 11:40:55 am'),
(41, '4f2061dc7c53380e15f6efacb87c0904', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-13 05:08:42 pm', '2022-12-13 05:08:42 pm'),
(42, '9fd9156a0a0164dc94de7046a5be5587', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged out', '2022-12-13 05:09:36 pm', '2022-12-13 05:09:36 pm'),
(43, 'd454f0002150428660e41190da2afa28', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2022-12-13 05:16:32 pm', '2022-12-13 05:16:32 pm'),
(44, '27492304b02e64a3e843a62326003c1d', '91407795a68d9706ec34f316b4ac0c21', '1', 'Client PJ Sager contract has been updated by Rhedx Delfin(Admin (Documentation))', '2022-12-13 05:41:08 pm', '2022-12-13 05:41:08 pm'),
(45, '332b6de3af896d1b56cbf90f991f0077', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-14 08:17:37 am', '2022-12-14 08:17:37 am'),
(46, '37f066597d92b509e88ac2b4d57be01d', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-14 04:34:22 pm', '2022-12-14 04:34:22 pm'),
(47, 'de1272e7dd27fdab10c7deecd5240f33', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2022-12-14 04:35:32 pm', '2022-12-14 04:35:32 pm'),
(48, '7770318927e6fe4cba3b77b28bd44fc3', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-15 04:36:34 pm', '2022-12-15 04:36:34 pm'),
(49, '4a5e3dc4b98a2dddacd70d397c2f9f6f', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2022-12-19 09:09:57 am', '2022-12-19 09:09:57 am'),
(50, '01f48e553625e8e2291164c876d9a215', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-09 08:41:47 am', '2023-01-09 08:41:47 am'),
(51, '7ed78afcbb2ab2661e35b09a6573ae7e', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'BRAND X COMPUTER SHOP (supplier) has been deleted by, Marga(Credit & Control)', '2023-01-09 10:03:08 am', '2023-01-09 10:03:08 am'),
(52, '63c05c67cabf0017a1494672b27b5dc6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Phil Corp (supplier) has been added by, Marga(Credit & Control)', '2023-01-09 10:23:23 am', '2023-01-09 10:23:23 am'),
(53, '26933f941d24de583922eea47048259c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item POS Thermal Paper has been added by, Marga(Credit & Control)', '2023-01-09 10:24:24 am', '2023-01-09 10:24:24 am'),
(54, '716b1d4c49aa444d5cfe344fb7965a66', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Item A6 Receipt has been added by, Marga(Credit & Control)', '2023-01-09 10:26:56 am', '2023-01-09 10:26:56 am'),
(55, '34a2d907bd594c352a015772bbdae5d1', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory Brand X (Bond paper (A4)) has been successfully deleted by Marga(Credit & Control)', '2023-01-09 11:28:06 am', '2023-01-09 11:28:06 am'),
(56, '3bfc3a9b4490dc648b5169a700027467', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory Ryzen (CPU Unit) has been successfully deleted by Marga(Credit & Control)', '2023-01-09 11:28:13 am', '2023-01-09 11:28:13 am'),
(57, 'f196fcddcdd9224dfa1ed57f5aba9101', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory Alias Keyboard (Keyboard) has been successfully deleted by Marga(Credit & Control)', '2023-01-09 11:28:18 am', '2023-01-09 11:28:18 am'),
(58, '0cd7421de99b86e9a5ef50a5521e1dba', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory Philips (Monitor (LED)) has been successfully deleted by Marga(Credit & Control)', '2023-01-09 11:28:27 am', '2023-01-09 11:28:27 am'),
(59, 'c04944b84215eeecc2fc4cc8fb2d8091', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : POS Thermal Paper, Brand Name : Brand X, quantity of : 76) 4pcs per roll, with\r\n                \r\n                price of : ₱ 40.00 and total amount of ₱ 3040.00', '2023-01-09 01:36:28 pm', '2023-01-09 01:36:28 pm'),
(60, '9659238f4a9de2677e30bcd4d16f7c18', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been updated by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : POS Thermal Paper, Brand Name : Brand X, quantity of : 76) 4pcs. per roll, with\r\n                \r\n                price of : ₱ 40.00 and total amount of ₱ 3040.00 Remarks : ', '2023-01-09 01:42:00 pm', '2023-01-09 01:42:00 pm'),
(61, '5f0215619453043942accb03a40dd9bc', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-09 03:58:19 pm', '2023-01-09 03:58:19 pm'),
(62, 'e08919f830d4cf43202eb4b707058ad6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Mouse, Brand Name : Brand X, quantity of : 6) USB Type, with\r\n                \r\n                price of : ₱ 150.00 and total amount of ₱ 900.00', '2023-01-09 04:18:41 pm', '2023-01-09 04:18:41 pm'),
(63, 'ad0d8fd30d70fef06ef103053a8148c8', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : POS Thermal Paper (Brand name : Brand X),\r\n                Quantity : 10, \r\n                Price : 40.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : 420.00)', '2023-01-09 04:25:01 pm', '2023-01-09 04:25:01 pm'),
(64, '6aa170e140bd5cdb0b36c043bb24b758', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-10 08:24:09 am', '2023-01-10 08:24:09 am'),
(65, 'dae49344b558427c8f681acfd718e4a9', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-11 08:00:22 am', '2023-01-11 08:00:22 am'),
(66, 'be3a995e965f2286af88956375ce98aa', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Expenses has been deleted by, Marga(Credit & Control)\r\n                \r\n                with (Expense Type : Voucher, Receipt No. : INVC - 000001) data, with\r\n                \r\n                amount of : 1000 and total amount of 2000.00', '2023-01-11 08:43:20 am', '2023-01-11 08:43:20 am'),
(67, '1c0e8b6528e973af1a190211bba85959', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Expenses has been added by, Marga(Credit & Control)\r\n                \r\n                    with (Expense Type : Voucher, Invoice No. : INVC - 000001) Voucher, with\r\n                    \r\n                    amount of : 1000 and total amount of 2000.00', '2023-01-11 08:44:14 am', '2023-01-11 08:44:14 am'),
(68, '1b4c67687609eebe80ad989345871873', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Mouse (Brand name : Brand X),\r\n                Quantity : 1, \r\n                Price : 150.00,\r\n                Markup Percentage : 2%\r\n                Total Amount of : 153.00)', '2023-01-11 01:43:55 pm', '2023-01-11 01:43:55 pm'),
(69, '21a6a03f313e8d8e3ea27e7ca25cbf66', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-12 08:25:18 am', '2023-01-12 08:25:18 am'),
(70, '1a7584a77317aad88bf53d896f154112', '91407795a68d9706ec34f316b4ac0c21', '1', 'Rhedx Delfin Admin (Documentation) has been logged in', '2023-01-13 02:45:27 pm', '2023-01-13 02:45:27 pm'),
(71, 'f3002dd970737e2c3d8e5fd0b0be5976', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-16 01:03:46 pm', '2023-01-16 01:03:46 pm'),
(72, '8534f4b6c1362f22be98a9d220bd6605', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : Vergel Ivan Dumlao Borja)\r\n                (Availed Item : Mouse (Brand name : Brand X),\r\n                Quantity : 1, \r\n                Price : 150.00,\r\n                Markup Percentage : 2%\r\n                Total Amount of : 153.00)\r\n                Remarks : Has been delivered ', '2023-01-16 01:04:59 pm', '2023-01-16 01:04:59 pm'),
(73, 'ee4d614c62515c2cb247603f62abe524', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Equipment Mouse (Brand name : Brand X) \r\n                has been returned by : \r\n                (Client Name : Vergel Ivan Dumlao Borja)\r\n                Quantity : 1, \r\n                Price : 150.00,\r\n                Markup Percentage : 2%\r\n                Total Amount of : 153.00)\r\n                Remarks : Merchant is returning the item because he received it damage and requesting for a replacement ASAP., processed by Marga(Credit & Control)', '2023-01-16 01:07:20 pm', '2023-01-16 01:07:20 pm'),
(74, 'c0938500f58a8bacbb03f325f880be6a', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been added by Marga(Credit & Control)\r\n                (Equiment : Mouse (Brand name : Brand X),\r\n                Quantity : 1, \r\n                Price : 150.00,\r\n                Markup Percentage : 2%\r\n                Total Amount of : 153.00)', '2023-01-16 01:16:01 pm', '2023-01-16 01:16:01 pm'),
(75, 'c172a40d7d1cd9fed64b6f901b65d4c6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Flyers, Brand Name : Brand X, quantity of : 300) Per Bundle (50pcs. Flyers), with\r\n                \r\n                price of : ₱ 100.00 and total amount of ₱ 30000.00', '2023-01-16 01:25:30 pm', '2023-01-16 01:25:30 pm'),
(76, 'b8e279063a8c585d5cfa86a58cfe8a10', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-16 02:08:03 pm', '2023-01-16 02:08:03 pm'),
(77, '536d87890ebe9ac82b6329cd322340b6', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-16 02:08:44 pm', '2023-01-16 02:08:44 pm'),
(78, '1cef2c0b932cb9f32612de45a661f6a9', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Inventory has been added by, Marga(Credit & Control)\r\n                    \r\n                with (Equipment : Coupon Bond, Brand Name : Brand X, quantity of : 10) Per Bundle, with\r\n                \r\n                price of : ₱ 120.00 and total amount of ₱ 1200.00', '2023-01-16 03:13:44 pm', '2023-01-16 03:13:44 pm'),
(79, '641e2a7a6abf1fdb8c7eb8a881e5e20d', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-16 10:40:40 pm', '2023-01-16 10:40:40 pm'),
(80, 'dfbd231e7ed49cc7184cdc3fce5fe9f2', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : Vergel Ivan Dumlao Borja)\r\n                (Availed Item : Mouse (Brand name : Brand X),\r\n                Quantity : 1, \r\n                Price : 150.00,\r\n                Markup Percentage : 2%\r\n                Total Amount of : 153.00)\r\n                Remarks : Has been delivered', '2023-01-17 09:20:36 am', '2023-01-17 09:20:36 am'),
(81, '9961c211e19542e7b6f961809a9f28c0', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : Jeniffer Tolentino Shieller)\r\n                (Availed Item : POS Thermal Paper (Brand name : Brand X),\r\n                Quantity : 10, \r\n                Price : 40.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : 420.00)\r\n                Remarks : Has been delivered', '2023-01-17 09:20:57 am', '2023-01-17 09:20:57 am'),
(82, 'c4c5afede6baff3338f8b33351538d58', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : TEST DUMMY ACCT 2)\r\n                (Availed Item : Speaker (Brand name : 4TECH),\r\n                Quantity : 1, \r\n                Price : 600.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )\r\n                Remarks : Has been delivered', '2023-01-17 09:21:15 am', '2023-01-17 09:21:15 am'),
(83, 'a8b95243b593058b93d858e1d0ce139d', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : TEST DUMMY ACCT 2)\r\n                (Availed Item : Speaker (Brand name : 4TECH),\r\n                Quantity : 1, \r\n                Price : 600.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )\r\n                Remarks : Has been delivered', '2023-01-17 09:21:27 am', '2023-01-17 09:21:27 am'),
(84, '57d8332f9ab43aaf0dd33d2e19d66e72', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : TEST DUMMY ACCT 2)\r\n                (Availed Item : Speaker (Brand name : 4TECH),\r\n                Quantity : 1, \r\n                Price : 600.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )\r\n                Remarks : Has been delivered', '2023-01-17 09:21:31 am', '2023-01-17 09:21:31 am'),
(85, '39b25eab3a922dcae98126ed76992e31', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Transaction has been marked as delivered by Marga(Credit & Control)\r\n                (Client Name : TEST DUMMY ACCT 2)\r\n                (Availed Item : Speaker (Brand name : 4TECH),\r\n                Quantity : 1, \r\n                Price : 600.00,\r\n                Markup Percentage : 5%\r\n                Total Amount of : )\r\n                Remarks : Has been delivered', '2023-01-17 09:21:37 am', '2023-01-17 09:21:37 am'),
(86, 'eadc29482b51c6bce14c8ded8995a6cf', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-17 09:39:26 am', '2023-01-17 09:39:26 am'),
(87, '47de4db37f33e4decf31307e19809120', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-18 07:29:46 am', '2023-01-18 07:29:46 am'),
(88, 'bd4bf33878781efae855e01a96b30429', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-18 08:28:27 am', '2023-01-18 08:28:27 am'),
(89, '0f593bc3af15b09237cb0fd1fedb2981', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-18 10:26:19 am', '2023-01-18 10:26:19 am'),
(90, '104b97a83ad512cb7038931dbeb3c3a4', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-20 08:49:15 am', '2023-01-20 08:49:15 am'),
(91, '19d7c50b7279cff60f1d58dde4a4e9fe', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-20 09:09:32 am', '2023-01-20 09:09:32 am'),
(92, '845a7925393a38884d8dc5c13cbeb48c', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-20 01:30:02 pm', '2023-01-20 01:30:02 pm'),
(93, '3c4d99f09f3bdeb97bf79d3406b76485', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-21 08:27:25 am', '2023-01-21 08:27:25 am'),
(94, '13fe6bc979e86165fe192066d527d364', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged out', '2023-01-21 03:14:25 pm', '2023-01-21 03:14:25 pm'),
(95, 'c8032004da563aea400592e2378e3906', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-21 03:15:15 pm', '2023-01-21 03:15:15 pm'),
(96, 'ddc3f5cd0bce6ad55e1f118bcd5a821f', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-23 07:34:57 am', '2023-01-23 07:34:57 am'),
(97, '364530eaaf863a2c62cd8baa297006a4', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-23 08:36:04 am', '2023-01-23 08:36:04 am'),
(98, 'b5765d6e5a7805694c7480d27ccd30c1', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-24 09:59:18 am', '2023-01-24 09:59:18 am'),
(99, 'b538db80796edfb295935b6852c97b91', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-28 08:41:56 am', '2023-01-28 08:41:56 am'),
(100, '628aeed75d23b176236c6efb6e2f2674', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-30 12:59:17 pm', '2023-01-30 12:59:17 pm'),
(101, '90e1d049a7927a117fdc5c32c439a4b8', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-01-31 09:38:31 am', '2023-01-31 09:38:31 am'),
(102, 'c1c79fc017beee60278df32e965f889d', 'd4c143f004d88b7286e6f999dea9d0d7', '3', 'Marga Credit & Control has been logged in', '2023-02-06 02:58:47 pm', '2023-02-06 02:58:47 pm');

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
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', 'AC-D5FA52A7', 'Mylene Cas', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am'),
(3, '274b63ef801c5de1ad576b19d7f7dc90', 'AC-FA6FBF7C', 'Billy', '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am'),
(4, '927230002c7d18085511ed01563413da', 'AC-262E5B95', 'Joisse Geean Caranto', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(5, '5fd2f71a67d41a1119a749381017e8bd', 'AC-7E57EBBD', 'Joisse Geean Caranto', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(6, '19a095927df1c9861b29bf6eb32910ce', 'AC-9C2A25E9', 'Lheneil Velasco', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am'),
(7, '1228542000bbdd09e0eea12b5a08cd8c', '00000', 'Joisse Geean Caranto', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(8, '55a560e0f37732c052c405369f810970', 'AC-22343334', 'n/a', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', '4478ed95362bae2cde464eca4a866901', 'SILVER PRO (3Y)', '3', '150000.00', '150000.00', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am'),
(3, '274b63ef801c5de1ad576b19d7f7dc90', '56fe6848f647f578808366b84cb3719e', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am'),
(4, '927230002c7d18085511ed01563413da', '5e9d35b648b452269249b7ff1735dc10', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(5, '5fd2f71a67d41a1119a749381017e8bd', 'fb3f6ac4d0588c6366d7910e81c53700', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(6, '19a095927df1c9861b29bf6eb32910ce', 'f7b098ac0a235f00025bee32c659371e', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am'),
(7, '1228542000bbdd09e0eea12b5a08cd8c', 'd2a3a900bc32129aac0d1183c87dc1c7', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(8, '55a560e0f37732c052c405369f810970', '71ff70b65ec903248ae1a4498ee0412c', 'eb9efd8c8e3f5de0cbce8c6db555dd62', 'ATM WITHDRAWAL (LT)', 'Life Time', '30000.00', '30000.00', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', 'PJ Sager', '1995-12-09', '26', 'Villasis, Pangasinan', 'Filipino', 'Villasis, Pangasinan', 'Villasis, Pangasinan', '2428', '27', '09178854677', 'sagerpj311@gmail.com', '0', '0', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am'),
(3, '274b63ef801c5de1ad576b19d7f7dc90', '56fe6848f647f578808366b84cb3719e', 'TEST DUMMY ACCT 2', '1996-02-29', '26', 'Urdaneta city', 'Filipino', 'BRGY DILAN PAURIDO', ' Scope of Franchise Operations.       The Franchisee agrees at all times to faithfully, honestly and diligently perform the Franchisee’s obligations hereunder, and to continuously exert best efforts to promote the ROCKY MOUNTAIN CHOCOLATE FACTORY Store. T', NULL, '24', '12345678910', 'Rheddelfin.ocs@gmail.com', '2', NULL, '2022-12-12 09:55:23 am', NULL),
(4, '927230002c7d18085511ed01563413da', '5e9d35b648b452269249b7ff1735dc10', 'Jeniffer Tolentino Shieller', '1979-11-12', '43', 'Taguig City', 'Filipino', 'Blk. 10-Lot 8 2nd St. Morningsun Subdivision Brgy. San Miguel, Taguig City', 'Blk. 10-Lot 8 2nd St. Morningsun Subdivision Brgy. San Miguel, Taguig City', '1632', '43', '09284148142', 'jenysolinap@yahoo.com', '4', '2', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(5, '5fd2f71a67d41a1119a749381017e8bd', 'fb3f6ac4d0588c6366d7910e81c53700', 'Jennifer Cabrera Dirain', '1988-05-05', '34', 'Camarines Sur', 'Filipino', 'Purok 3 Headquarters 9IB Brgy. Kabuluan Santa Elena Camarines Norte', 'Zone 8 Camp Weene Martillana Brgy. San Jose Pili Camarines Sur', '4418', '34', '09121557798', 'dirainjean@gmail.com', '4', '2', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(6, '19a095927df1c9861b29bf6eb32910ce', 'f7b098ac0a235f00025bee32c659371e', 'Saraq Diaz Arquion', '1975-03-01', '47', 'Agusan Del Norte', 'Filipino', 'P5 Brgy. Sto. Nino Magallanes, Agusan Del Norte', 'P5 Brgy. Sto. Nino Magallanes, Agusan Del Norte', '8604', '47', '09171208631', 'sarquion@gmail.com', '4', '12', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am'),
(7, '1228542000bbdd09e0eea12b5a08cd8c', 'd2a3a900bc32129aac0d1183c87dc1c7', 'Cyrelle Amor Escaña ', '1990-01-31', '32', 'Davao Occidental', 'Filipino', 'Caburan Small, Jose Abad Santos Davao Occidental', 'Caburan Small, Jose Abad Santos Davao Occidental', '8014', '32', '09059127752', 'cyrelleamorescana@gmail.com', '4', '1', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(8, '55a560e0f37732c052c405369f810970', '71ff70b65ec903248ae1a4498ee0412c', 'Vergel Ivan Dumlao Borja', '1984-11-16', '38', 'Gattaran Cagayan', 'Filipino', 'Zone 1 Calaoagan Dackel Gattaran Cagayan', 'Zone 1 Calaoagan Dackel Gattaran Cagayan', '3508', '38', '09664551602', 'vercham_foodhouse@outlook.com', '1', '1', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
(2, '7fd1398226513a6c9bffd4bbf111df1b', 'c68c970c6452ae7d122c08ec9b4b1bcd', '2022-12-09', '2025-12-09', '3Y', '2025-12-09', 'data', '1', '1', '1', '0', '1', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am', '2022-12-13 05:41:08 pm'),
(3, '56fe6848f647f578808366b84cb3719e', '274b63ef801c5de1ad576b19d7f7dc90', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am'),
(4, '5e9d35b648b452269249b7ff1735dc10', '927230002c7d18085511ed01563413da', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(5, 'fb3f6ac4d0588c6366d7910e81c53700', '5fd2f71a67d41a1119a749381017e8bd', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(6, 'f7b098ac0a235f00025bee32c659371e', '19a095927df1c9861b29bf6eb32910ce', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am'),
(7, 'd2a3a900bc32129aac0d1183c87dc1c7', '1228542000bbdd09e0eea12b5a08cd8c', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(8, '71ff70b65ec903248ae1a4498ee0412c', '55a560e0f37732c052c405369f810970', NULL, NULL, NULL, NULL, NULL, '0', '1', '0', '0', '0', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
(2, NULL, 'INVC - 000001', '1', 'Voucher', '2', '1000', '2000.00', 'Marga Louise', '2022-12-09', '2023-01-11 08:44:14 am', '2023-01-11 08:44:14 am');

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
(2, '5fd2f71a67d41a1119a749381017e8bd', 'fb3f6ac4d0588c6366d7910e81c53700', '5006 182 952462, ', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(3, '19a095927df1c9861b29bf6eb32910ce', 'f7b098ac0a235f00025bee32c659371e', '3006 251 814159, ', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am');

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
  `remarks` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory_stocks`
--

INSERT INTO `inventory_stocks` (`id`, `inventory_id`, `item_id`, `supplier_id`, `brand_name`, `description`, `quantity`, `price`, `total_price`, `remarks`, `date`, `created_at`, `updated_at`) VALUES
(5, '9761f251b555aa7dab791d60ca998cce', '0D1ED96F7E', '5685254ce51d7ab7bef3e0e72fc1a1c1', '4TECH', 'Wireless Speaker', '4', '600.00', '2400.00', 'Supplier have lot of stocks', '2022-12-12', '2022-12-12 02:43:55 pm', '2022-12-12 02:43:55 pm'),
(7, 'c5f4ed8f694e064418a4976ab49c399c', '5BCA24BD1C', 'f553a465b347ef596d15b80c3c9ca2aa', 'Brand X', '4pcs. per roll', '66', '40.00', '3000.00', '', '2023-01-09', '2023-01-09 01:36:28 pm', '2023-01-09 01:42:00 pm'),
(8, 'd78683974eed711c4ae730cbf3912b11', 'A49874F26F', 'f553a465b347ef596d15b80c3c9ca2aa', 'Brand X', 'USB Type', '4', '150.00', '600.00', '', '2023-01-09', '2023-01-09 04:18:41 pm', '2023-01-09 04:18:41 pm'),
(9, '215df978ddd66fb99555496a88ab2928', '17BF87D914', 'fecfea2dbbee632bc8c1ea2024835475', 'Brand X', 'Per Bundle (50pcs. Flyers)', '300', '100.00', '30000.00', '', '2023-01-16', '2023-01-16 01:25:30 pm', '2023-01-16 01:25:30 pm'),
(10, '29df6f1ce09fe8731b59b2a2c6ba6a45', 'EAD382C4AD', 'fecfea2dbbee632bc8c1ea2024835475', 'Brand X', 'Per Bundle', '10', '120.00', '1200.00', '', '2023-01-16', '2023-01-16 03:13:44 pm', '2023-01-16 03:13:44 pm');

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
(14, '38F06CA245', 'Signage', '2022-12-09 07:01:31 am', '2022-12-09 07:01:31 am'),
(15, '4F7453D034', 'Rollup Banner', '2022-12-11 05:56:37 pm', '2022-12-11 05:56:37 pm'),
(17, '17BF87D914', 'Flyers', '2022-12-12 02:46:25 pm', '2022-12-12 02:46:25 pm'),
(18, '33DC15B407', 'Office Chair', '2022-12-12 03:14:42 pm', '2022-12-12 03:14:42 pm'),
(19, 'A3CD6651A9', 'Bond paper (A4)', '2022-12-13 09:12:46 am', '2022-12-13 09:12:46 am'),
(20, '5BCA24BD1C', 'POS Thermal Paper', '2023-01-09 10:24:24 am', '2023-01-09 10:24:24 am'),
(21, '67050D005C', 'A6 Receipt', '2023-01-09 10:26:56 am', '2023-01-09 10:26:56 am');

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
(1, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', 'RFID38427', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am'),
(2, '274b63ef801c5de1ad576b19d7f7dc90', '56fe6848f647f578808366b84cb3719e', 'RF-123456789', '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am'),
(3, '927230002c7d18085511ed01563413da', '5e9d35b648b452269249b7ff1735dc10', '00451', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(4, '1228542000bbdd09e0eea12b5a08cd8c', 'd2a3a900bc32129aac0d1183c87dc1c7', '00000-0000-01', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(5, '55a560e0f37732c052c405369f810970', '71ff70b65ec903248ae1a4498ee0412c', '00000-0000-02', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '7fd1398226513a6c9bffd4bbf111df1b', '20160428-mar-roxas-receipt.jpg', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am'),
(3, '274b63ef801c5de1ad576b19d7f7dc90', '56fe6848f647f578808366b84cb3719e', '311886435_546967650591447_3676930746793735506_n.png', '2022-12-12 09:55:24 am', '2022-12-12 09:55:24 am'),
(4, '927230002c7d18085511ed01563413da', '5e9d35b648b452269249b7ff1735dc10', 'Shieller.jpg', '2022-12-13 11:12:43 am', '2022-12-13 11:12:43 am'),
(5, '5fd2f71a67d41a1119a749381017e8bd', 'fb3f6ac4d0588c6366d7910e81c53700', 'Dirain.png', '2022-12-13 11:38:59 am', '2022-12-13 11:38:59 am'),
(6, '19a095927df1c9861b29bf6eb32910ce', 'f7b098ac0a235f00025bee32c659371e', 'Saraq (1).jpg', '2022-12-13 11:49:38 am', '2022-12-13 11:49:38 am'),
(7, '1228542000bbdd09e0eea12b5a08cd8c', 'd2a3a900bc32129aac0d1183c87dc1c7', 'black LOGO PAYSTORE - Copy.png', '2023-01-09 08:57:20 am', '2023-01-09 08:57:20 am'),
(8, '55a560e0f37732c052c405369f810970', '71ff70b65ec903248ae1a4498ee0412c', 'black LOGO PAYSTORE - Copy.png', '2023-01-09 09:47:47 am', '2023-01-09 09:47:47 am');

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
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', '1', '1', NULL, '1', '1', '1', '1', '0', NULL, '1', '0', '1', 'data', 'data', 'data@yahoo.com', 'data', 'data', '2022-12-09 12:55:40 am', '2022-12-12 09:56:29 am'),
(3, '274b63ef801c5de1ad576b19d7f7dc90', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am'),
(4, '927230002c7d18085511ed01563413da', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(5, '5fd2f71a67d41a1119a749381017e8bd', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(6, '19a095927df1c9861b29bf6eb32910ce', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am'),
(7, '1228542000bbdd09e0eea12b5a08cd8c', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(8, '55a560e0f37732c052c405369f810970', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
(1, 'fecfea2dbbee632bc8c1ea2024835475', 'June Genebeso Igat', 'Emperor Prints', 'Blk. 12 Pamasawata III C3 Road Dagat  Dagatan Caloocan City, Metro Manila', 'emperorprints1997@gmail.com', '09456720086', '2022-12-05 09:37:55 am', '2022-12-09 01:19:46 am'),
(3, 'f553a465b347ef596d15b80c3c9ca2aa', 'Phil Corp', 'Phil Corp', 'Makati City', 'philcorpmainoffice@gmail.com', '09169611985', '2023-01-09 10:23:23 am', '2023-01-09 10:23:23 am');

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
(2, 'c68c970c6452ae7d122c08ec9b4b1bcd', 'Referral', 'data', 'data', '2022-12-09 12:55:40 am', '2022-12-09 12:55:40 am'),
(3, '274b63ef801c5de1ad576b19d7f7dc90', 'Web', '', '', '2022-12-12 09:55:23 am', '2022-12-12 09:55:23 am'),
(4, '927230002c7d18085511ed01563413da', 'Referral', 'n/a', 'n/a', '2022-12-13 11:12:42 am', '2022-12-13 11:12:42 am'),
(5, '5fd2f71a67d41a1119a749381017e8bd', NULL, '', '', '2022-12-13 11:38:58 am', '2022-12-13 11:38:58 am'),
(6, '19a095927df1c9861b29bf6eb32910ce', 'Referral', 'n/a', 'n/a', '2022-12-13 11:49:37 am', '2022-12-13 11:49:37 am'),
(7, '1228542000bbdd09e0eea12b5a08cd8c', 'Referral', 'n/a', 'n/a', '2023-01-09 08:57:19 am', '2023-01-09 08:57:19 am'),
(8, '55a560e0f37732c052c405369f810970', 'Referral', 'n/a', 'n/a', '2023-01-09 09:47:45 am', '2023-01-09 09:47:45 am');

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
  `markup_total` varchar(255) DEFAULT NULL,
  `markup_value` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `date_transaction` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_id`, `inventory_id`, `client_id`, `equipment`, `quantity`, `price`, `total_price`, `markup_total`, `markup_value`, `remarks`, `date_transaction`, `status`, `created_at`, `updated_at`) VALUES
(1, '6be86a89a1768b2372759d5bdff3632b', 'c7b442872d9dc0b7808998568ee155ca', 'c68c970c6452ae7d122c08ec9b4b1bcd', 'c7b442872d9dc0b7808998568ee155ca', '1', '15000.00', '15000.00', '15750.00', '750', 'Ready for shipping', '2022-12-13', '0', '2022-12-12 02:36:25 pm', '2022-12-12 02:36:25 pm'),
(2, '828918e94fd97d6014ef34ecf650dc99', 'c7b442872d9dc0b7808998568ee155ca', 'c68c970c6452ae7d122c08ec9b4b1bcd', 'c7b442872d9dc0b7808998568ee155ca', '1', '15000.00', '15000.00', '15750.00', '750', 'Ready for shipping', '2022-12-13', '0', '2022-12-12 02:36:35 pm', '2022-12-12 02:36:35 pm'),
(3, '68721e0f62dcec7e0d3f299db9c91aa0', 'c7b442872d9dc0b7808998568ee155ca', 'c68c970c6452ae7d122c08ec9b4b1bcd', 'c7b442872d9dc0b7808998568ee155ca', '1', '15000.00', '15000.00', '15750.00', '750', 'Ready for shipping', '2022-12-13', '0', '2022-12-12 02:37:05 pm', '2022-12-12 02:37:05 pm'),
(4, '26b4de8282415ea5059cef7527d88ff2', 'c7b442872d9dc0b7808998568ee155ca', '274b63ef801c5de1ad576b19d7f7dc90', 'c7b442872d9dc0b7808998568ee155ca', '1', '15000.00', '15000.00', '15750.00', '750', 'Ready for Shipment', '2022-12-14', '0', '2022-12-12 02:40:24 pm', '2022-12-12 02:40:24 pm'),
(5, 'c0184eee2bda6e9c257fedfba00cc6a5', '9761f251b555aa7dab791d60ca998cce', '274b63ef801c5de1ad576b19d7f7dc90', '9761f251b555aa7dab791d60ca998cce', '1', '600.00', '600.00', '630.00', '30', 'Has been delivered', '2022-12-14', '1', '2022-12-12 02:47:29 pm', '2023-01-17 09:21:37 am'),
(6, '9fff6c451de6a5072dcd87108ac0ad50', 'f357c44e995a239d3076efe4d34db556', '274b63ef801c5de1ad576b19d7f7dc90', 'f357c44e995a239d3076efe4d34db556', '1', '300.00', '300.00', '315.00', '15', '', '2022-12-13', '0', '2022-12-13 09:16:06 am', '2022-12-13 09:16:06 am'),
(7, '71b636210aa191f2fc38e112208f6bd8', 'c5f4ed8f694e064418a4976ab49c399c', '927230002c7d18085511ed01563413da', 'c5f4ed8f694e064418a4976ab49c399c', '10', '40.00', '400', '420.00', '20', 'Has been delivered', '2023-01-09', '1', '2023-01-09 04:25:01 pm', '2023-01-17 09:20:57 am'),
(8, '8add160ee5b1dff34cb9f8f568f7a35c', 'd78683974eed711c4ae730cbf3912b11', '55a560e0f37732c052c405369f810970', 'd78683974eed711c4ae730cbf3912b11', '1', '150.00', '150.00', '153.00', '3', 'Merchant is returning the item because he received it damage and requesting for a replacement ASAP.', '2023-01-11', '3', '2023-01-11 01:43:55 pm', '2023-01-16 01:07:20 pm'),
(9, 'b2b5c00ba5c050a53b11d5715a9dd673', 'd78683974eed711c4ae730cbf3912b11', '55a560e0f37732c052c405369f810970', 'd78683974eed711c4ae730cbf3912b11', '1', '150.00', '150.00', '153.00', '3', 'Has been delivered', '2023-01-16', '1', '2023-01-16 01:16:01 pm', '2023-01-17 09:20:36 am');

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
(1, 'ee61e766467546320854c3446ccde3d4', '0', '298567100_3230769807240384_2118980025988741065_n.jpg', 'Mylene Cas', 'mylenecaschuan@yahoo.com', '3412724ff13da750fc19e1624153d9a3', 'admin2022!', '1', '2022-05-27 06:58:25 am', '2022-12-10 02:09:59 pm'),
(2, 'a4bc599397f98522299af26c057ee71f', '2', NULL, 'Billy Ragasa', 'billy@paystorecenter.com', '0a44e167585daafd3bd6f09fb8c02c17', 'Paystore123', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am'),
(3, 'd4c143f004d88b7286e6f999dea9d0d7', '3', NULL, 'Marga', 'marga@paystorecenter.com', 'f93aac1b243c9ae234f2e3278da9821b', 'creditcontrol2022', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am'),
(4, '91407795a68d9706ec34f316b4ac0c21', '1', NULL, 'Rhedx Delfin', 'rhedx@paystorecenter.com', '0cc69ed1622b6bff4609c3d153da4745', '5nyh8svs', '1', '2022-05-27 06:58:25 am', '2022-05-27 06:58:25 am'),
(5, 'a538b96bfa2bb9f00a63f9fd8111a285', '2', '45704403_2077597232297412_1134303950955085824_n.jpg', 'PJ Sager', 'sagerpj311@gmail.com', '2e1d96db45c5081719552ca2eda8f56c', 'sagerpj123', '1', '2022-12-09 02:35:56 pm', '2022-12-09 04:37:28 pm');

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
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contracts`
--
ALTER TABLE `contracts`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gcash_transfers`
--
ALTER TABLE `gcash_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `metro_bank_transfers`
--
ALTER TABLE `metro_bank_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `over_counter_transfers`
--
ALTER TABLE `over_counter_transfers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `surveys`
--
ALTER TABLE `surveys`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
