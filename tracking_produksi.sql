-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for tracking_produksi
CREATE DATABASE IF NOT EXISTS `tracking_produksi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `tracking_produksi`;

-- Dumping structure for table tracking_produksi.komentar
CREATE TABLE IF NOT EXISTS `komentar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahapan_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `komentar` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_seen_admin` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `tahapan_id` (`tahapan_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`tahapan_id`) REFERENCES `produksi_tahapan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `komentar_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.komentar: ~5 rows (approximately)
INSERT INTO `komentar` (`id`, `tahapan_id`, `user_id`, `komentar`, `created_at`, `is_seen_admin`) VALUES
	(1, 1, 2, 'kurang rapih', '2025-06-23 12:14:23', 0),
	(2, 2, 2, 'boleee', '2025-06-23 12:14:32', 0),
	(3, 1, 2, 'test', '2025-06-23 12:14:52', 0),
	(4, 1, 1, 'hmm', '2025-06-23 12:33:50', 1),
	(5, 1, 1, 'beklah', '2025-06-23 12:37:13', 1),
	(6, 2, 1, 'nice', '2025-06-23 12:37:37', 1),
	(7, 3, 2, 'kurang rapih', '2025-06-24 05:34:16', 0),
	(8, 6, 2, 'test', '2025-08-21 08:31:58', 0),
	(9, 6, 1, 'okee', '2025-08-21 08:32:16', 1);

-- Dumping structure for table tracking_produksi.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `ukuran` varchar(100) DEFAULT NULL,
  `bahan` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `file_desain` varchar(255) DEFAULT NULL,
  `status` enum('menunggu_review','menunggu_konfirmasi_desain','menunggu_dp','produksi','menunggu_pelunasan','dikirim','selesai') DEFAULT 'menunggu_review',
  `metode_pengiriman` enum('kirim','ambil') DEFAULT NULL COMMENT 'Metode pengiriman: dikirim atau diambil di tempat',
  `alamat_pengiriman` text COMMENT 'Alamat pengiriman jika metode kirim dipilih',
  `bukti_pengiriman` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.orders: ~7 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `ukuran`, `bahan`, `deskripsi`, `file_desain`, `status`, `metode_pengiriman`, `alamat_pengiriman`, `bukti_pengiriman`, `created_at`) VALUES
	(1, 2, 'L', 'Cotton', 'test', '1750608667_Bukti PRAUPS Abi.jpg', 'selesai', NULL, NULL, NULL, '2025-06-22 16:11:07'),
	(2, 2, 'M', 'Cotton', 'test', '1750742760_WhatsApp Image 2025-06-21 at 11.31.16_303b34ae.jpg', 'menunggu_dp', NULL, NULL, NULL, '2025-06-24 05:26:00'),
	(3, 2, 'y', 'j', 'h', '1750742968_WhatsApp Image 2025-06-21 at 11.31.16_303b34ae.jpg', 'selesai', NULL, NULL, NULL, '2025-06-24 05:29:28'),
	(4, 2, 'jfv', 'fvn', 'rltkn', '1750743543_WhatsApp Image 2025-06-21 at 11.33.23_3251d73a.jpg', 'selesai', NULL, NULL, NULL, '2025-06-24 05:39:03'),
	(5, 2, 'K', 'erif', 'peofp3jfo4', '1750753781_danisya.png', 'menunggu_dp', NULL, NULL, NULL, '2025-06-24 08:29:41'),
	(6, 2, 'M', 'Cotton', 'uyfi', '1755764906_WhatsApp Image 2025-08-19 at 15.52.58_13ae4b65.jpg', 'selesai', NULL, NULL, NULL, '2025-08-21 08:28:26'),
	(7, 2, 'L', 'Cotton', 'yuuyfy', '1755765274_WhatsApp Image 2025-08-19 at 15.52.56_3d00ef2a.jpg', 'selesai', 'kirim', 'uyfyfiikln', '1755768752_WhatsApp Image 2025-08-19 at 15.52.58_b64d4b75.jpg', '2025-08-21 08:34:34');

-- Dumping structure for table tracking_produksi.order_comments
CREATE TABLE IF NOT EXISTS `order_comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `komentar` text,
  `created_at` datetime DEFAULT NULL,
  `design_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `order_comments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `order_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.order_comments: ~7 rows (approximately)
INSERT INTO `order_comments` (`id`, `order_id`, `user_id`, `komentar`, `created_at`, `design_id`) VALUES
	(1, 5, 2, 'test', '2025-06-24 15:40:24', NULL),
	(2, 5, 2, 'masih jelek', '2025-06-24 15:42:51', NULL),
	(3, 5, 1, 'sek', '2025-06-24 15:48:50', NULL),
	(4, 5, 1, 'test', '2025-06-24 16:05:39', 6),
	(5, 5, 1, 'resr', '2025-06-24 16:05:45', 5),
	(6, 5, 2, 'bagus', '2025-06-24 16:12:59', NULL),
	(7, 5, 2, 'bagus', '2025-06-24 16:15:12', 7),
	(8, 5, 1, 'okeh', '2025-06-24 16:15:25', 7),
	(9, 6, 2, 'kurang rapih', '2025-08-21 15:29:41', 8),
	(10, 6, 1, 'okeee', '2025-08-21 15:30:18', 8);

-- Dumping structure for table tracking_produksi.order_designs
CREATE TABLE IF NOT EXISTS `order_designs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `file_desain_admin` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `approved_by_user` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_designs_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.order_designs: ~7 rows (approximately)
INSERT INTO `order_designs` (`id`, `order_id`, `file_desain_admin`, `deskripsi`, `approved_by_user`, `created_at`) VALUES
	(1, 1, '1750609921_WhatsApp Image 2025-06-21 at 11.31.16_303b34ae.jpg', 'test', 1, '2025-06-22 16:32:01'),
	(2, 2, '1750742887_55595a16-d035-4603-ab1b-e46c8b4d4269.png', 'test', 1, '2025-06-24 05:28:07'),
	(3, 3, '1750743047_WhatsApp Image 2025-06-21 at 11.33.23_3251d73a.jpg', 'test', 1, '2025-06-24 05:30:47'),
	(4, 4, '1750743622_WhatsApp Image 2025-06-21 at 11.33.23_3251d73a.jpg', 'efpvfvn', 1, '2025-06-24 05:40:22'),
	(5, 5, '1750753803_Screenshot 2024-10-01 171217.png', 'iohefoejfpoje', 1, '2025-06-24 08:30:03'),
	(6, 5, '1750755426_danisya.png', 'iuwefowehfpewhfpoe', 1, '2025-06-24 08:57:06'),
	(7, 5, '1750755966_Screenshot 2024-10-01 171217.png', 'eywgfwlfheo', 1, '2025-06-24 09:06:06'),
	(8, 6, '1755764952_WhatsApp Image 2025-08-19 at 15.52.58_561248af.jpg', 'yfyfii', 1, '2025-08-21 08:29:12'),
	(9, 6, '1755764999_WhatsApp Image 2025-08-19 at 15.52.56_3d00ef2a.jpg', 'igiugo', 1, '2025-08-21 08:29:59'),
	(10, 7, '1755765287_WhatsApp Image 2025-08-19 at 15.52.58_561248af.jpg', 'igi', 1, '2025-08-21 08:34:47');

-- Dumping structure for table tracking_produksi.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `jenis` enum('dp','pelunasan') DEFAULT NULL,
  `metode` varchar(100) DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `verified` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.payments: ~11 rows (approximately)
INSERT INTO `payments` (`id`, `order_id`, `jenis`, `metode`, `bukti_transfer`, `verified`, `created_at`) VALUES
	(1, 1, 'dp', 'qris', '1750610873_WhatsApp Image 2025-06-21 at 11.33.23_3251d73a.jpg', 1, '2025-06-22 16:47:53'),
	(2, 1, 'pelunasan', 'manual', '1750685759_Bukti PRAUPS Abi.jpg', 0, '2025-06-23 13:35:59'),
	(3, 3, 'dp', 'transfer', '1750743140_OIP.jpeg', 1, '2025-06-24 05:32:20'),
	(4, 3, 'pelunasan', 'manual', '1750743310_Bukti PRAUPS Abi.jpg', 0, '2025-06-24 05:35:10'),
	(5, 4, 'dp', 'qris', '1750743710_logo-desa-sumedang.png', 1, '2025-06-24 05:41:50'),
	(6, 5, 'dp', 'transfer', '1750756617_danisya.png', 0, '2025-06-24 09:16:57'),
	(7, 4, 'pelunasan', 'manual', '1755764315_WhatsApp Image 2025-08-19 at 15.52.58_13ae4b65.jpg', 0, '2025-08-21 08:18:35'),
	(8, 6, 'dp', 'transfer', '1755765043_WhatsApp Image 2025-08-19 at 15.52.58_b64d4b75.jpg', 1, '2025-08-21 08:30:43'),
	(9, 6, 'pelunasan', 'manual', '1755765178_WhatsApp Image 2025-08-19 at 15.42.30_3fc44c02.jpg', 0, '2025-08-21 08:32:58'),
	(10, 7, 'dp', 'qris', '1755765307_WhatsApp Image 2025-08-19 at 15.52.58_b64d4b75.jpg', 1, '2025-08-21 08:35:07'),
	(11, 7, 'pelunasan', 'manual', '1755767206_WhatsApp Image 2025-08-19 at 15.52.58_13ae4b65.jpg', 1, '2025-08-21 09:06:46');

-- Dumping structure for table tracking_produksi.produksi_progress
CREATE TABLE IF NOT EXISTS `produksi_progress` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahapan_id` int DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tahapan_id` (`tahapan_id`),
  CONSTRAINT `produksi_progress_ibfk_1` FOREIGN KEY (`tahapan_id`) REFERENCES `produksi_tahapan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.produksi_progress: ~4 rows (approximately)
INSERT INTO `produksi_progress` (`id`, `tahapan_id`, `gambar`, `deskripsi`, `created_at`) VALUES
	(1, 1, '1750679422_bukti daftar pra uaps my unpam.jpg', 'test 123', '2025-06-23 11:50:23'),
	(2, 2, '1750679544_tagihan keuangan.jpg', 'efriuehfrhf', '2025-06-23 11:52:24'),
	(3, 3, '1750743242_Bukti PRAUPS Abi.jpg', 'test', '2025-06-24 05:34:02'),
	(4, 4, '1750743275_tagihan keuangan.jpg', 'test', '2025-06-24 05:34:35'),
	(5, 5, '1750743784_Bukti PRAUPS Abi.jpg', 'rovjrpv', '2025-06-24 05:43:04'),
	(6, 6, '1755765098_WhatsApp Image 2025-08-19 at 15.52.56_3d00ef2a.jpg', 'iugooh', '2025-08-21 08:31:38'),
	(7, 7, '1755765327_WhatsApp Image 2025-08-19 at 15.52.58_561248af.jpg', 'iugiug', '2025-08-21 08:35:27');

-- Dumping structure for table tracking_produksi.produksi_tahapan
CREATE TABLE IF NOT EXISTS `produksi_tahapan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `nama_tahap` varchar(100) DEFAULT NULL,
  `urutan` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `produksi_tahapan_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.produksi_tahapan: ~4 rows (approximately)
INSERT INTO `produksi_tahapan` (`id`, `order_id`, `nama_tahap`, `urutan`, `created_at`) VALUES
	(1, 1, 'test 1', 1, '2025-06-23 11:50:22'),
	(2, 1, 'finishing', 2, '2025-06-23 11:52:24'),
	(3, 3, 'test 1', 1, '2025-06-24 05:34:02'),
	(4, 3, 'finishing', 2, '2025-06-24 05:34:35'),
	(5, 4, 'test 1', 1, '2025-06-24 05:43:04'),
	(6, 6, 'test 1', 1, '2025-08-21 08:31:38'),
	(7, 7, 'iu', 1, '2025-08-21 08:35:27');

-- Dumping structure for table tracking_produksi.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table tracking_produksi.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
	(1, 'Administrator', 'admin@example.com', '$2y$10$.77JgE.73qJHCy4zOsLh2eEj3epQn.miL/4gyei3T9YxqDIeqgWvy', 'admin', '2025-06-21 00:32:26'),
	(2, 'user', 'user@example.com', '$2y$10$9yZ2WX6mNmU8WPDuKWvVWeHb7iL2d3A7KbZAumWRf0alquxX72Gt6', 'user', '2025-06-22 16:01:26');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
