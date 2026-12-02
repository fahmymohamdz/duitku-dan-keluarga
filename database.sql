
-- =========================================================
-- DuitKu Database
-- Hosting: InfinityFree
-- Database: if0_43580738_duitku
-- Engine: MariaDB / MySQL
-- Charset: utf8mb4
--
-- Catatan:
-- Pilih database dari phpMyAdmin sebelum import.
-- Tidak perlu CREATE DATABASE atau USE.
-- =========================================================

-- ---------------------------------------------------------
-- 1. USERS
-- Satu baris untuk setiap akun pengguna.
-- Password disimpan menggunakan password_hash() dari PHP.
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 2. CATEGORIES
-- Kategori dimiliki oleh user tertentu.
-- type: income = pemasukan, expense = pengeluaran.
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `type` ENUM('income','expense') NOT NULL,
  `icon` VARCHAR(30) DEFAULT NULL,
  `color` VARCHAR(20) DEFAULT 'sage',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_user_name_type` (`user_id`, `name`, `type`),
  UNIQUE KEY `uq_categories_user_id_id` (`user_id`, `id`),
  KEY `idx_categories_user_type` (`user_id`, `type`),
  CONSTRAINT `fk_categories_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 3. TRANSACTIONS
-- Setiap transaksi dimiliki user dan memakai kategori
-- milik user yang sama.
-- type: income = pemasukan, expense = pengeluaran.
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS `transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `category_id` BIGINT UNSIGNED DEFAULT NULL,
  `type` ENUM('income','expense') NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `amount` DECIMAL(15,2) NOT NULL,
  `transaction_date` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_transactions_user_date` (`user_id`, `transaction_date`),
  KEY `idx_transactions_user_type_date` (`user_id`, `type`, `transaction_date`),
  KEY `idx_transactions_category` (`user_id`, `category_id`),
  CONSTRAINT `chk_transactions_amount_positive` CHECK (`amount` > 0),
  CONSTRAINT `fk_transactions_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_transactions_category_owner`
    FOREIGN KEY (`user_id`, `category_id`)
    REFERENCES `categories` (`user_id`, `id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 4. PASSWORD RESETS
-- Menyimpan token reset password dalam bentuk hash.
-- Token memiliki masa berlaku dan hanya dapat digunakan sekali.
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_token_hash` (`token_hash`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_password_resets_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- CATATAN
-- 1. Tidak ada akun demo yang dibuat otomatis.
-- 2. Akun dibuat melalui halaman Register.
-- 3. Password disimpan menggunakan password_hash() dari PHP.
-- 4. PHP membuat kategori awal setelah registrasi.
-- 5. Token reset password disimpan dalam bentuk SHA-256 hash.
-- 6. CREATE TABLE IF NOT EXISTS tidak menghapus tabel lama.
-- ---------------------------------------------------------
