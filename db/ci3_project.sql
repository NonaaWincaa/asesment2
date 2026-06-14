-- FINAL DATABASE SCHEMA FOR ASESMEN 2
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `pelaporan`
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

-- Sample User (password: admin123)
-- Only insert if it doesn't exist
INSERT IGNORE INTO `users` (`id`, `username`, `password`, `nama`) VALUES
(1, 'admin', '$2y$10$8jVfH6h/o7J0F.v0D.V.6O6.U7.L6e6Z/O7.u.X.m.R.T.P.O.e', 'Administrator');

COMMIT;
