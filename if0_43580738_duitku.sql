-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql111.infinityfree.com
-- Generation Time: Dec 02, 2026 at 02:24 AM
-- Server version: 11.4.14-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43580738_duitku`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `icon` varchar(30) DEFAULT NULL,
  `color` varchar(20) DEFAULT 'sage',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `user_id`, `name`, `type`, `icon`, `color`, `created_at`, `updated_at`) VALUES
(11, 2, 'Gaji', 'income', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(12, 2, 'Bonus', 'income', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(13, 2, 'Investasi', 'income', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(14, 2, 'Hadiah', 'income', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(15, 2, 'Makanan', 'expense', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(16, 2, 'Transportasi', 'expense', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(17, 2, 'Belanja', 'expense', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(18, 2, 'Tagihan', 'expense', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(19, 2, 'Kesehatan', 'expense', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(20, 2, 'Hiburan', 'expense', NULL, 'sage', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(21, 3, 'Gaji', 'income', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(22, 3, 'Bonus', 'income', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(23, 3, 'Investasi', 'income', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(24, 3, 'Hadiah', 'income', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(25, 3, 'Makanan', 'expense', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(26, 3, 'Transportasi', 'expense', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(27, 3, 'Belanja', 'expense', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(28, 3, 'Tagihan', 'expense', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(29, 3, 'Kesehatan', 'expense', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(30, 3, 'Hiburan', 'expense', NULL, 'sage', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(31, 4, 'Gaji', 'income', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(32, 4, 'Bonus', 'income', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(33, 4, 'Investasi', 'income', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(34, 4, 'Hadiah', 'income', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(35, 4, 'Makanan', 'expense', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(36, 4, 'Transportasi', 'expense', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(37, 4, 'Belanja', 'expense', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(38, 4, 'Tagihan', 'expense', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(39, 4, 'Kesehatan', 'expense', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(40, 4, 'Hiburan', 'expense', NULL, 'sage', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(41, 5, 'Gaji', 'income', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(42, 5, 'Bonus', 'income', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(43, 5, 'Investasi', 'income', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(44, 5, 'Hadiah', 'income', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(45, 5, 'Makanan', 'expense', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(46, 5, 'Transportasi', 'expense', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(47, 5, 'Belanja', 'expense', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(48, 5, 'Tagihan', 'expense', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(49, 5, 'Kesehatan', 'expense', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(50, 5, 'Hiburan', 'expense', NULL, 'sage', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(51, 6, 'Gaji', 'income', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(52, 6, 'Bonus', 'income', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(53, 6, 'Investasi', 'income', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(54, 6, 'Hadiah', 'income', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(55, 6, 'Makanan', 'expense', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(56, 6, 'Transportasi', 'expense', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(57, 6, 'Belanja', 'expense', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(58, 6, 'Tagihan', 'expense', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(59, 6, 'Kesehatan', 'expense', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(60, 6, 'Hiburan', 'expense', NULL, 'sage', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(61, 7, 'Gaji', 'income', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(62, 7, 'Bonus', 'income', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(63, 7, 'Investasi', 'income', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(64, 7, 'Hadiah', 'income', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(65, 7, 'Makanan', 'expense', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(66, 7, 'Transportasi', 'expense', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(67, 7, 'Belanja', 'expense', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(68, 7, 'Tagihan', 'expense', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(69, 7, 'Kesehatan', 'expense', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34'),
(70, 7, 'Hiburan', 'expense', NULL, 'sage', '2026-12-02 05:09:34', '2026-12-02 05:09:34');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('income','expense') NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `transaction_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `category_id`, `type`, `title`, `description`, `amount`, `transaction_date`, `created_at`, `updated_at`) VALUES
(5, 2, 11, 'income', 'Gaji Suami', NULL, '22000000.00', '2026-12-01', '2026-12-01 14:34:57', '2026-12-01 14:34:57'),
(6, 4, 40, 'expense', 'Open BO', NULL, '1000000.00', '2026-12-01', '2026-12-01 16:14:32', '2026-12-01 16:14:32'),
(7, 2, NULL, 'income', 'Beli makan', NULL, '2000000.00', '2026-12-01', '2026-12-01 16:23:54', '2026-12-01 16:23:54'),
(8, 7, 61, 'income', 'Gaji Suami', NULL, '5000000.00', '2026-11-26', '2026-12-02 05:11:07', '2026-12-02 05:17:03'),
(9, 7, 70, 'expense', 'beli rokok', NULL, '500000.00', '2026-12-02', '2026-12-02 05:14:35', '2026-12-02 05:17:18'),
(10, 7, 67, 'expense', 'Pempes Danial', NULL, '700000.00', '2026-12-02', '2026-12-02 05:48:37', '2026-12-02 05:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password_hash`, `created_at`, `updated_at`) VALUES
(2, 'Fahmi', 'Fahmi', 'fahmymohamdz@gmail.com', '$2y$12$/ahQhXahG8uRAT9K8lcl.eD6DfyVY4w/5wnrKQA3/xoui8wRtl4ye', '2026-12-01 14:33:50', '2026-12-01 14:33:50'),
(3, 'ferro', 'ferro daffa', 'ferrodaffa15@gmail.com', '$2y$12$zi/pswRp6s9ad0usvRXO1urzIYsLH7RkKoJZa657UUAJgj.s9/f66', '2026-12-01 16:12:05', '2026-12-01 16:12:05'),
(4, 'Augustine Firdausika Falya', 'augustinefirdausika', 'augustinefirdausikafalya@gmail.com', '$2y$12$kaAqhbDL7oJ6HnPxSTXFFuOOseRh0h1jTZJBZdvfOCUHpEUuGMS9u', '2026-12-01 16:12:16', '2026-12-01 16:12:16'),
(5, 'agus ardiyansyah', 'agus', 'agusardiansyah289@gmail.com', '$2y$12$GwZJRPHXFqf/6PXxTLPCXeK2IN59x6SsDxrmaiW6F7Az/yG0M2B3e', '2026-12-01 16:21:04', '2026-12-01 16:21:04'),
(6, 'IZI ANANDA ARAFI', 'Araffi', 'iziananda5@gmail.com', '$2y$12$6qGtEJznouPjoomLOEwu8uwtl8rHncasNBCXp.J8DDa/DT9Z9CcvO', '2026-12-02 01:34:21', '2026-12-02 01:34:21'),
(7, 'Aing Maung', 'aing', 'aingmaung@gmail.com', '$2y$12$s8pYgRXoJR3iPvJfRIt1buqNsqt76yq6IK4IIBd/8m3Csql/HaL02', '2026-12-02 05:09:34', '2026-12-02 05:09:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categories_user_name_type` (`user_id`,`name`,`type`),
  ADD UNIQUE KEY `uq_categories_user_id_id` (`user_id`,`id`),
  ADD KEY `idx_categories_user_type` (`user_id`,`type`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_token_hash` (`token_hash`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_transactions_user_date` (`user_id`,`transaction_date`),
  ADD KEY `idx_transactions_user_type_date` (`user_id`,`type`,`transaction_date`),
  ADD KEY `idx_transactions_category` (`user_id`,`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_category_owner` FOREIGN KEY (`user_id`,`category_id`) REFERENCES `categories` (`user_id`, `id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transactions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
