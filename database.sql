-- =========================================================================
-- NIZALIST - Database Schema
-- PHP Version: 8.3
-- =========================================================================
-- Jalankan file SQL ini di phpMyAdmin atau MySQL CLI untuk membuat
-- database dan tabel yang dibutuhkan oleh aplikasi Nizalist.
-- =========================================================================

-- Buat database (jika belum ada)
CREATE DATABASE IF NOT EXISTS `nizalist`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `nizalist`;

-- -------------------------------------------------------------------------
-- Tabel: users
-- Menyimpan data pengguna aplikasi untuk sistem autentikasi.
-- -------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `username`    VARCHAR(50)     NOT NULL,
    `email`       VARCHAR(100)    NOT NULL,
    `password`    VARCHAR(255)    NOT NULL COMMENT 'Hash bcrypt dari password_plain',
    `full_name`   VARCHAR(100)    NOT NULL DEFAULT '',
    `role`        ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- Data awal: user default (Admin)
-- Password default: admin123 (di-hash dengan bcrypt)
-- PENTING: Ganti password ini segera setelah login pertama kali!
-- -------------------------------------------------------------------------
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`, `is_active`)
VALUES (
    'admin',
    'admin@nizalist.local',
    '$2y$12$xeSL1gLwt4aqou3IC7CWAOdbzrKdgeQ75Vo5q.aanxSnYz8GYYsbS',
    'Administrator Nizalist',
    'admin',
    1
);
