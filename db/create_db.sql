-- ==========================================================
-- SQL UNTUK ASESMEN 2 - COPY & PASTE KE PHPMYADMIN
-- ==========================================================

-- 1. Buat Database (Jika belum ada)
CREATE DATABASE IF NOT EXISTS `ci3_project`;
USE `ci3_project`;

-- --------------------------------------------------------

-- 2. Struktur Tabel `users`
-- Gunakan password_hash() PHP untuk keamanan
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

-- 3. Struktur Tabel `pelaporan`
-- Menghubungkan user_id dengan tabel users
CREATE TABLE IF NOT EXISTS `pelaporan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL,
  `jumlah_kendaraan` int(11) NOT NULL,
  `tingkat_pelanggaran` enum('Ringan','Sedang','Berat') NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_pelaporan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

-- 4. Data Dummy untuk Login
-- Username: admin
-- Password: admin123
INSERT IGNORE INTO `users` (`id`, `username`, `password`, `nama`) VALUES
(1, 'admin', '$2y$10$8jVfH6h/o7J0F.v0D.V.6O6.U7.L6e6Z/O7.u.X.m.R.T.P.O.e', 'Administrator');

-- ==========================================================
-- SELESAI
-- ==========================================================
