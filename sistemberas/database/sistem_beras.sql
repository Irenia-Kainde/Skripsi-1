-- ============================================================
-- Database: sistem_beras
-- Sistem Monitoring & Forecasting Pasokan Beras Kota Tomohon
-- Dinas Pangan Kota Tomohon
-- ============================================================

CREATE DATABASE IF NOT EXISTS `sistem_beras` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sistem_beras`;

-- ============================================================
-- Tabel: users
-- Menyimpan data pengguna sistem (admin & user)
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
    `flag_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Tabel: pasokan
-- Menyimpan data pasokan (supply) beras dari kios/sumber
-- ============================================================
CREATE TABLE IF NOT EXISTS `pasokan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_kios` VARCHAR(100) NOT NULL,
    `harian_mingguan` ENUM('Harian','Mingguan') NOT NULL DEFAULT 'Harian',
    `jumlah` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tgl_input` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `flag_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Tabel: permintaan
-- Menyimpan data permintaan/kebutuhan beras per wilayah/kios
-- ============================================================
CREATE TABLE IF NOT EXISTS `permintaan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_kios` VARCHAR(100) NOT NULL,
    `harian_mingguan` ENUM('Harian','Mingguan') NOT NULL DEFAULT 'Harian',
    `jumlah` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tgl_input` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `flag_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Data Awal: Admin Default
-- Username: admin | Password: admin
-- ============================================================
INSERT INTO `users` (`username`, `password`, `role`, `flag_active`) VALUES
('admin', 'admin', 'admin', 1);

-- ============================================================
-- (Opsional) Data Sampel Pasokan
-- ============================================================
INSERT INTO `pasokan` (`nama_kios`, `harian_mingguan`, `jumlah`) VALUES
('Kios Beras Jaya', 'Harian', 2.50),
('Kios Makmur Sejahtera', 'Mingguan', 15.00),
('Kios Pangan Utama', 'Harian', 3.75),
('Kios Tomohon Bersatu', 'Mingguan', 12.00),
('Kios Sumber Rezeki', 'Harian', 4.20);

-- ============================================================
-- (Opsional) Data Sampel Permintaan
-- ============================================================
INSERT INTO `permintaan` (`nama_kios`, `harian_mingguan`, `jumlah`) VALUES
('Kecamatan Tomohon Utara', 'Harian', 5.00),
('Kecamatan Tomohon Selatan', 'Mingguan', 20.00),
('Kecamatan Tomohon Tengah', 'Harian', 3.50),
('Kecamatan Tomohon Barat', 'Mingguan', 18.00),
('Kecamatan Tomohon Timur', 'Harian', 4.00);
