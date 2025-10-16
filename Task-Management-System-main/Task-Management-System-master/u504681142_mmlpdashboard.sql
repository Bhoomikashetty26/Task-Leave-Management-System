-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 24, 2025 at 12:33 PM
-- Server version: 10.11.10-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u504681142_mmlpdashboard`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--
DROP TABLE IF EXISTS cache_locks;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data`
--

CREATE TABLE `data` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `form_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`form_data`)),
  `is_submitted` tinyint(1) NOT NULL DEFAULT 0,
  `comments` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `form_type` varchar(255) DEFAULT NULL,
  `user_type` varchar(255) DEFAULT NULL,
  `website_type` varchar(255) DEFAULT NULL,
  `user_message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data`
--

INSERT INTO `data` (`id`, `session_id`, `form_data`, `is_submitted`, `comments`, `status`, `created_at`, `updated_at`, `form_type`, `user_type`, `website_type`, `user_message`) VALUES
(1, 'f1rz23nwe', '{\"phone\":\"7410857458\"}', 0, NULL, 'Pending', '2025-02-10 07:28:22', NULL, NULL, NULL, NULL, NULL),
(2, '4wmkdx1f9', '{\"phone\":\"9867564566\"}', 0, NULL, 'Pending', '2025-02-10 07:28:49', NULL, NULL, NULL, NULL, NULL),
(4, 'k6hohbm66', '{\"name\":\"Berijsh\",\"phone\":\"9935213148\",\"email\":\"berijshkumar327@gmail.com\"}', 1, NULL, 'Lost', '2025-02-10 11:14:45', '2025-02-17 05:04:20', NULL, NULL, NULL, NULL),
(6, 'm2bo5fqx2', '{\"name\":\"Kiccha\",\"phone\":null,\"email\":\"8904140203 kiran\"}', 0, NULL, 'Pending', '2025-02-11 11:19:24', NULL, NULL, NULL, NULL, NULL),
(7, '65r2af74r', '{\"name\":\"Rajesh M\",\"phone\":\"8904196930\",\"email\":\"shivabankdvg@gmail.com\"}', 1, 'Internal discusiion is going on and collecting the competitor quotation', 'Tech Qualified', '2025-02-11 21:52:58', '2025-02-19 04:44:15', NULL, NULL, NULL, NULL),
(8, 'm7vl0ft69', '{\"name\":\"Syed Ismail\",\"phone\":\"7975783338\",\"email\":\"ismailsyed23234@gmail.com\"}', 1, 'garage person', 'Lost', '2025-02-12 06:19:29', '2025-02-17 05:04:49', NULL, NULL, NULL, NULL),
(9, 'lj9v7zxda', '{\"name\":\"HEENA KOUSER\",\"phone\":\"9019228625\",\"email\":\"inayathsdl123@gmail.com\"}', 1, NULL, 'Lost', '2025-02-12 06:23:08', '2025-02-17 05:05:08', NULL, NULL, NULL, NULL),
(11, 'cy45dluze', '{\"name\":\"Ramjee\",\"phone\":\"7489546510\",\"email\":\"ramjeechaturvedi74@gmail.com\"}', 1, 'Job', 'Lost', '2025-02-12 23:27:29', '2025-02-17 05:05:49', NULL, NULL, NULL, NULL),
(12, 'go7n26n8y', '{\"name\":\"M.Monika\",\"phone\":\"7673990134\",\"email\":\"monikaramachandra12@gmail.com\"}', 1, NULL, 'RNR', '2025-02-12 23:39:01', '2025-02-17 05:06:07', NULL, NULL, NULL, NULL),
(26, '64dsokior', '{\"name\":\"Komal singh\",\"phone\":\"7017287334\",\"email\":\"komalsingh963422@gmail.com\"}', 1, NULL, 'RNR', '2025-02-14 01:18:57', '2025-02-17 05:03:10', NULL, NULL, NULL, NULL),
(28, 'weaknkj5l', '{\"name\":\"Dattukopte\",\"phone\":\"6361111960\"}', 1, 'disconnected / no clarity- NSD', 'Lost', '2025-02-14 11:25:57', '2025-02-17 10:12:33', NULL, NULL, NULL, NULL),
(29, 'umflogrh4', '{\"name\":\"Gous\",\"phone\":\"6363169570\",\"email\":null}', 1, 'Not enquired - NSD', 'Lost', '2025-02-14 16:13:00', '2025-02-17 10:12:27', NULL, NULL, NULL, NULL),
(30, '0lnz4qogl', '{\"name\":\"Shivaraju\",\"phone\":\"8217540547\",\"email\":\"renukashivaraju30@gmai.com\"}', 1, 'He is Coolie person', 'Lost', '2025-02-15 03:39:24', '2025-02-17 10:11:42', NULL, NULL, NULL, NULL),
(32, '6spqz21wv', '{\"name\":\"Ravikumarg\",\"phone\":\"8884979517\",\"email\":\"ravimkt3@gmail.com\"}', 1, 'Looking for personal loan', 'Lost', '2025-02-15 05:13:16', '2025-02-17 10:06:47', NULL, NULL, NULL, NULL),
(37, '29b4j0dj4', '{\"name\":\"C Suresha\",\"phone\":\"8497011833\",\"email\":\"sureshakgk1969@gmail.com\"}', 1, 'Looking for personal loan', 'Lost', '2025-02-15 07:47:28', '2025-02-17 04:52:12', NULL, NULL, NULL, NULL),
(44, 'bie3y6b4u', '{\"name\":\"Dr Narendra\",\"phone\":\"6362219553\",\"email\":\"narendraprabhu620@gmail.com\"}', 1, 'Website Enquiry', 'Sales Qualified', '2025-02-16 15:32:25', '2025-02-17 08:12:25', NULL, NULL, NULL, NULL),
(47, '21uytoic2', '{\"name\":\"Girish\",\"phone\":\"9591430042\",\"email\":\"sindhubs284@gmail.com\"}', 1, '8th Standard Student', 'Lost', '2025-02-17 07:56:42', '2025-02-17 08:11:23', NULL, NULL, NULL, NULL),
(48, 'dguywz7rp', '{\"name\":\"Sainath\",\"phone\":\"6361555711\",\"email\":\"mammasai659@gmail.com\"}', 1, 'Website enqury - Travel Agency', 'Sales Qualified', '2025-02-17 08:41:24', '2025-02-17 09:30:01', NULL, NULL, NULL, NULL),
(49, 'cwrbsu1iw', '{\"name\":\"Uday Kumar Ashok sheaegar\",\"phone\":\"767683687\",\"email\":\"udaykumarashoksheaegar@gmail.co\"}', 1, 'email sent & only 9 number', 'Lost', '2025-02-17 08:52:51', '2025-02-17 09:15:37', NULL, NULL, NULL, NULL),
(52, 'lvubnf7n0', '{\"name\":\"Raghavendra L\",\"phone\":\"9740536765\",\"email\":\"raghavendral0@gmail.con\"}', 1, 'Searched Money fair', 'Lost', '2025-02-17 09:59:00', '2025-02-17 10:30:08', NULL, NULL, NULL, NULL),
(53, '5q8jc6zlg', '{\"name\":\"Yaseen\",\"phone\":\"9740605631\",\"email\":\"yaseenpasha331@gmail.com\"}', 1, NULL, 'Lost', '2025-02-17 10:55:35', '2025-02-18 04:07:13', NULL, NULL, NULL, NULL),
(54, '3fdwhf0p9', '{\"name\":\"Srinivas\",\"phone\":\"7483737061\",\"email\":\"srinivaskrishna77777@gmail.com\"}', 1, NULL, 'RNR', '2025-02-17 14:40:12', '2025-02-18 04:07:01', NULL, NULL, NULL, NULL),
(55, 'cec2gr0rm', '{\"name\":\"Mithukatta\",\"phone\":\"9880730597\",\"email\":\"mithukatti123@gmail.com\"}', 1, 'Nothing is required', 'Lost', '2025-02-18 14:51:40', '2025-02-19 05:17:48', NULL, NULL, NULL, NULL),
(60, 'aph0mq9gt', '{\"phone\":null}', 0, NULL, 'Pending', '2025-02-19 03:44:14', '2025-02-19 03:44:20', NULL, NULL, NULL, NULL),
(67, 'wh8r1l1bk', '{\"name\":\"contact111\",\"phone\":\"7847874878\",\"email\":\"test2@gmail.com\",\"user_type\":\"Company\",\"website_type\":\"Corporate Website\",\"user_message\":\"asdw\"}', 1, NULL, 'Pending', '2025-02-19 04:50:43', '2025-02-19 04:50:43', NULL, NULL, NULL, NULL),
(68, 'azsuhedd8', '{\"name\":\"contact2\",\"phone\":\"7847874878\",\"email\":\"contct2@gmail.com\",\"user_type\":\"Company\",\"website_type\":\"Corporate Website\",\"user_message\":\"asdasd\"}', 1, NULL, 'Pending', '2025-02-19 04:53:43', '2025-02-19 04:54:38', NULL, NULL, NULL, NULL),
(71, '2a9vf7czb', '{\"name\":\"now\",\"phone\":\"9787897897\"}', 0, NULL, 'Pending', '2025-02-19 05:14:02', '2025-02-19 05:14:06', NULL, NULL, NULL, NULL),
(72, 'enqldlt7c', '{\"name\":\"nowsubmit\",\"phone\":\"8768734683\",\"email\":\"nowsubmit@gmail.com\"}', 1, NULL, 'Pending', '2025-02-19 05:14:13', '2025-02-19 05:14:29', NULL, NULL, NULL, NULL),
(73, 'sn28nzq45', '{\"name\":\"connow\",\"phone\":\"7847874878\",\"email\":\"connow@gmail.com\",\"user_type\":\"Company\",\"website_type\":\"Corporate Website\"}', 0, NULL, 'Pending', '2025-02-19 05:14:41', '2025-02-19 05:14:56', NULL, NULL, NULL, NULL),
(74, '5s8oe5ki0', '{\"name\":\"connowsub\",\"phone\":\"7847874878\",\"email\":\"connowsub@gmail.com\",\"user_type\":\"Company\",\"website_type\":\"ERP\\/CRM\",\"user_message\":\"epr epr crm\"}', 1, NULL, 'Sales Qualified', '2025-02-19 05:15:03', '2025-02-24 11:59:21', NULL, NULL, NULL, NULL),
(75, 'iu3yxqemv', '{\"name\":\"bothno\",\"phone\":\"7847874878\",\"email\":\"bothno\"}', 0, NULL, 'Pending', '2025-02-19 05:16:12', '2025-02-19 05:16:27', NULL, NULL, NULL, NULL),
(76, 'x8njynlvx', '{\"name\":\"bothnocon\",\"phone\":\"8768734683\",\"user_type\":\"Company\"}', 0, NULL, 'Pending', '2025-02-19 05:16:32', '2025-02-19 05:16:38', NULL, NULL, NULL, NULL),
(77, 'xhfzxmzvk', '{\"name\":\"akash\",\"phone\":\"8768734683\"}', 0, NULL, 'Pending', '2025-02-19 07:29:30', '2025-02-19 07:29:34', NULL, NULL, NULL, NULL),
(78, 'j3cu7alzu', '{\"name\":\"akashcontact\",\"phone\":\"7847874878\"}', 0, NULL, 'Pending', '2025-02-19 07:29:39', '2025-02-19 07:29:44', NULL, NULL, NULL, NULL),
(79, 'tdkpvhkhk', '{\"name\":\"abhishek\"}', 0, NULL, 'Pending', '2025-02-19 23:38:30', '2025-02-19 23:38:30', NULL, NULL, NULL, NULL),
(80, '6tunyj29n', '{\"name\":\"abhishek\"}', 0, NULL, 'Pending', '2025-02-19 23:43:03', '2025-02-19 23:43:03', NULL, NULL, NULL, NULL),
(81, 'nx9htbcg', '{\"name\":\"abhishek\"}', 1, 'abishek', 'RNR', '2025-02-19 23:48:11', '2025-02-20 01:22:32', NULL, NULL, NULL, NULL),
(83, '4wnkonybv', '{\"name\":\"STEVE RICHI\",\"phone\":\"9148397148\",\"email\":\"steverichi909@gmail.com\"}', 1, NULL, 'Pending', '2025-02-20 09:23:44', '2025-02-20 09:23:47', NULL, NULL, NULL, NULL),
(84, 'jh359lxsx', '{\"name\":\"STEVE RICHI\",\"phone\":\"9148397148\",\"email\":\"steverichi909@gmail.com\",\"user_type\":\"Individual\",\"website_type\":\"E-Commerce\",\"user_message\":\"thanks\"}', 1, NULL, 'Pending', '2025-02-20 09:23:55', '2025-02-20 09:24:12', NULL, NULL, NULL, NULL),
(85, 'oqldodc6z', '{\"name\":\"STEVE RICHI\",\"phone\":\"9148397148\"}', 0, NULL, 'Pending', '2025-02-20 09:25:55', '2025-02-20 09:25:58', NULL, NULL, NULL, NULL),
(86, 'oh796108g', '{\"name\":\"STEVE RICHI\"}', 0, NULL, 'Pending', '2025-02-20 09:26:24', '2025-02-20 09:26:24', NULL, NULL, NULL, NULL),
(87, 'kq6ompi3q', '{\"email\":\"steverichi909@gmail.com\"}', 0, NULL, 'Pending', '2025-02-20 09:26:39', '2025-02-20 09:26:39', NULL, NULL, NULL, NULL),
(88, 'pf7q6axq5', '{\"name\":\"STEVE RICHI\",\"phone\":\"9148397148\",\"user_type\":\"Individual\",\"website_type\":\"E-Commerce\"}', 1, NULL, 'Pending', '2025-02-20 09:26:45', '2025-02-20 09:31:12', NULL, NULL, NULL, NULL),
(89, 'kfiicvizs', '{\"name\":\"STEVE RICHI\"}', 1, NULL, 'Pending', '2025-02-20 09:27:39', '2025-02-24 11:43:35', NULL, NULL, NULL, NULL),
(90, 'n78rk9dgb', '{\"name\":\"power\",\"phone\":\"9482486718\",\"email\":\"admin@gmail.com\"}', 1, NULL, 'Pending', '2025-02-21 11:36:22', '2025-02-21 11:36:28', NULL, NULL, NULL, NULL),
(91, 'cja9qt924', '{\"name\":\"test\",\"phone\":\"6523456789\",\"email\":\"admin@gmail.com\"}', 1, NULL, 'Pending', '2025-02-21 11:36:38', '2025-02-21 11:44:47', NULL, NULL, NULL, NULL),
(92, 'yttjhd4gv', '{\"name\":\"rash\",\"phone\":\"6482486718\",\"email\":\"rashh5204@gmai\"}', 1, NULL, 'Pending', '2025-02-21 11:52:53', '2025-02-21 11:53:30', NULL, NULL, NULL, NULL),
(93, 'kgp7ndq2y', '{\"name\":\"test\",\"phone\":\"9822345678\",\"email\":\"admin@gmail\",\"user_type\":\"Individual\",\"website_type\":\"Others\",\"user_message\":\"test\"}', 1, NULL, 'Pending', '2025-02-21 11:54:49', '2025-02-21 11:56:53', NULL, NULL, NULL, NULL),
(94, 'b3l35jm66', '{\"name\":\"test\",\"phone\":\"9482486718\",\"email\":\"admin@gmail\",\"user_type\":\"individual\",\"website_type\":\"Others\",\"user_message\":\"test\"}', 1, NULL, 'Tech Qualified', '2025-02-21 11:57:54', '2025-02-24 09:00:51', NULL, NULL, NULL, NULL),
(95, '95kkactgf', '{\"name\":\"test\",\"phone\":\"9482486718\",\"email\":\"rashh5204@gmail.com\",\"user_type\":\"Individual\",\"website_type\":\"Corporate Website\",\"user_message\":\"test\"}', 1, NULL, 'Sales Qualified', '2025-02-21 12:01:10', '2025-02-24 09:00:39', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--
DROP TABLE IF EXISTS failed_jobs;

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

CREATE TABLE `migration` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migration` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_02_07_064838_create_form_entries_table', 1),
(5, '2025_02_07_074557_create_temporary_form_data_table', 2),
(6, '2025_02_07_090515_create_data_table', 3),
(7, '2025_02_10_072456_add_is_submitted_to_data_table', 4),
(8, '2025_02_12_073922_add_comments_and_status_to_data_table', 5),
(9, '2025_02_19_071307_add_columns_to_data_table', 6);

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
('l37CtWkMRfylTR3tnkOaQAEssYAoWUu6Wr4quiLi', NULL, '2409:40c4:30a1:dd9d:a548:5dc7:9c6f:4e9b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSDhqYk9RVkRYR3NTcVZtaGJlbVhPUjRwb25PRGdLY1JBbGZCWjZrRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vbW1scGRhc2hib2FyZC53ZWJzaXRlc2NoZWNrdXAuaW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjUwOiJodHRwczovL21tbHBkYXNoYm9hcmQud2Vic2l0ZXNjaGVja3VwLmluL2Rhc2hib2FyZCI7fX0=', 1740399910);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `user` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$12$6.rVQkFltvrrvyeVypLJjOMno9OXuhI7hhimI0uz1xwB7Z63I6mAG', NULL, NULL, '2025-02-11 23:57:08'),
(2, 'Abhi', 'abhishek.metromindz@gmail.com', NULL, '$2y$12$X1jkEjTdUeliClzlq2bCu.HajDAh0jjl9EnIaooAD0HtIMnyGSZIe', NULL, NULL, '2025-02-13 05:16:15'),
(3, 'Sharath', 'sharath@metromindz.com', NULL, '$2y$12$1PEPnIXyaOUOKliIVvwfOeRsyAZsSvCt9.FtJfUrXcnrWX0jAqXKq', NULL, NULL, '2025-02-18 12:34:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `data`
--
ALTER TABLE `data`
  ADD PRIMARY KEY (`id`);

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
ALTER TABLE `migration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data`
--
ALTER TABLE `data`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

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
ALTER TABLE `migration`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
