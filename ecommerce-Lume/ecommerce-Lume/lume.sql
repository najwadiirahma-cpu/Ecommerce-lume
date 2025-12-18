-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.28-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.5.0.6677
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for jewellery_shop
CREATE DATABASE IF NOT EXISTS `jewellery_shop` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `jewellery_shop`;

-- 1. USERS (Independent)
-- Dumping structure for table jewellery_shop.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.users: ~4 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `created_at`) VALUES
	(1, 'Najwa Sabila Dira', 'najwa@gmail.com', 'najwa123', '087742856903', '2025-12-09 14:46:47'),
	(2, 'Jesika', 'jesika@gmail.com', 'jesika123', '089873267627', '2025-12-10 02:38:49'),
	(3, 'Reyno Irsan', 'rey@gmail.com', 'reyno123', '081245576658', '2025-12-17 14:12:53'),
	(4, 'Nadin Amizah', 'nadin@gmail.com', 'nadin123', '08564355467', '2025-12-17 14:33:31');


-- 2. ADMINS (Independent)
-- Dumping structure for table jewellery_shop.admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.admins: ~0 rows (approximately)
INSERT INTO `admins` (`id`, `name`, `password`) VALUES
	(1, 'admin', 'admin123');


-- 3. PRODUCTS (Independent)
-- Dumping structure for table jewellery_shop.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `category` enum('ring','bracelet','necklace','earring') DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sizes` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.products: ~5 rows (approximately)
INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `description`, `sizes`, `image`, `created_at`) VALUES
	(1, 'Lunar Gold Ring', 'ring', 385000.00, 8, 'Lunar Gold Ring menghadirkan keindahan modern dengan detail crafted precision. Menggunakan material emas berkualitas tinggi dan finishing mirror-polish, cincin ini menghadirkan kilau yang refined dan timeless. Dengan desain yang elegan namun tetap versatile, cincin ini ideal untuk gaya harian, hadiah spesial, maupun koleksi perhiasan eksklusif Anda.', NULL, 'https://i.pinimg.com/1200x/1a/3b/72/1a3b72452ab105ab178ee04a2f927440.jpg', '2025-12-09 16:24:26'),
	(2, 'Layered Pearl Necklace', 'necklace', 317000.00, 9, 'Layered Pearl Necklaces menghadirkan perpaduan keanggunan modern dan sentuhan klasik melalui susunan mutiara yang disusun secara bertingkat. Menggunakan mutiara sintetis premium dengan kilau natural dan rantai berkualitas tinggi, kalung ini menawarkan tampilan yang refined dan effortlessly chic. Dengan desain yang elegan namun tetap versatile, Layered Pearl Necklaces sangat ideal untuk pemakaian harian, acara spesial, maupun sebagai pelengkap koleksi perhiasan eksklusif Anda.', NULL, 'https://i.pinimg.com/1200x/2b/7d/8d/2b7d8d4ecf44f57b5d02a3fd41ae4c81.jpg', '2025-12-09 18:56:42'),
	(3, 'Hoop Flower Earrings', 'earring', 278000.00, 16, 'Hoop Flower Earrings memadukan desain hoop modern dengan sentuhan floral yang lembut dan feminin. Dibuat dengan detail yang presisi serta material berkualitas tinggi, anting ini memberikan kilau elegan dan kesan fresh pada setiap penampilan. Dengan tampilan yang stylish namun tetap timeless, Hoop Flower Earrings cocok untuk gaya harian, acara spesial, maupun sebagai tambahan statement piece dalam koleksi perhiasan Anda.', NULL, 'https://i.pinimg.com/1200x/1c/c9/19/1cc919b763a296da43f45aa96dfc6ff3.jpg', '2025-12-09 18:58:46'),
	(6, 'Classic Elegant Bracelet', 'bracelet', 279000.00, 15, 'Classic Elegant Bracelet menghadirkan pesona keanggunan yang sederhana namun berkelas. Menggunakan material emas berkualitas tinggi dengan sentuhan finishing halus, gelang ini memancarkan kilau yang lembut dan timeless. Desainnya yang clean dan refined membuatnya mudah dipadukan dengan berbagai gaya, mulai dari tampilan sehari-hari hingga acara formal. Sebagai aksesori yang subtle namun tetap standout, gelang ini menjadi pilihan sempurna untuk melengkapi koleksi perhiasan klasik Anda.', NULL, 'https://i.pinimg.com/1200x/33/a6/c5/33a6c54de246777e85089f9c80133334.jpg', '2025-12-09 19:17:42'),
	(7, 'Gold Twist Design Bracelet', 'bracelet', 435000.00, 8, 'Gold Twist Design Bracelet menampilkan sentuhan elegan melalui pola twist yang crafted dengan presisi tinggi. Terbuat dari material emas berkualitas dengan finishing halus yang memancarkan kilau refined, gelang ini menghadirkan karakter yang modern sekaligus timeless. Desainnya yang ramping namun tetap standout menjadikannya aksesori versatile untuk tampilan kasual hingga formal, serta pilihan ideal sebagai hadiah atau tambahan koleksi perhiasan mewah Anda.', NULL, 'https://i.pinimg.com/1200x/07/48/19/0748196203416cbc0c3eb337a2e83237.jpg', '2025-12-09 19:18:52'),
	(8, 'Green Pendent Bracelet', 'bracelet', 517000.00, 12, 'Green Pendant Bracelet menghadirkan sentuhan elegan melalui aksen liontin berwarna hijau yang menjadi fokus utama desainnya. Dipadukan dengan material berkualitas tinggi dan finishing yang polished, gelang ini memancarkan karakter refined serta nuansa fresh yang unik. Dengan tampilan yang lembut namun tetap standout, aksesori ini ideal untuk mempercantik gaya harian maupun melengkapi momen spesial, sekaligus menjadi pilihan sempurna bagi Anda yang menyukai perhiasan berestetika modern dan timeless.', '', 'https://i.pinimg.com/1200x/08/f8/b9/08f8b98471d3d33d63fe66cfa69055ab.jpg', '2025-12-09 19:22:33');


-- 4. ADDRESSES (Depends on USERS)
-- Dumping structure for table jewellery_shop.addresses
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `recipient_name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `is_default` tinyint(4) DEFAULT 0,
  `province` varchar(100) DEFAULT NULL,
  `regency` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.addresses: ~2 rows (approximately)
INSERT INTO `addresses` (`id`, `user_id`, `recipient_name`, `phone`, `address`, `postal_code`, `is_default`, `province`, `regency`, `district`) VALUES
	(1, 1, 'Najwa Sabila Dira Rahma ', '089076892190', 'Jl. Gardu', NULL, 0, 'SUMATERA UTARA', 'KABUPATEN DELI SERDANG', 'PERCUT SEI TUAN'),
	(2, 1, 'Najwa Sabila Dira Rahma', '089076892190', 'Jl. Jingga', NULL, 1, 'SUMATERA UTARA', 'KABUPATEN DELI SERDANG', 'Percut Sei Tuan'),
	(3, 3, 'Reyno Irsan', '084573635253', 'Jl. Mawar', NULL, 1, 'SUMATERA SELATAN', 'KABUPATEN OGAN ILIR', 'PEMULUTAN'),
	(4, 4, 'Nadin Amizah', '086745645243', 'Jl. Bulan', NULL, 1, 'DKI JAKARTA', 'KOTA JAKARTA SELATAN', 'SETIA BUDI');


-- 5. USER BANK ACCOUNTS (Depends on USERS)
-- Dumping structure for table jewellery_shop.user_bank_accounts
CREATE TABLE IF NOT EXISTS `user_bank_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `bank_name` enum('BCA','BRI','Mandiri','BNI','Dana','OVO','Gopay','ShopeePay') NOT NULL,
  `account_number` varchar(30) NOT NULL,
  `account_holder` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_bank_accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.user_bank_accounts: ~5 rows (approximately)
INSERT INTO `user_bank_accounts` (`id`, `user_id`, `bank_name`, `account_number`, `account_holder`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Mandiri', '9798768769875', 'Najwa Sabila', '2025-12-10 03:34:24', '2025-12-10 03:34:24'),
	(2, 1, 'BCA', '80987987', 'Najwa Sabila', '2025-12-17 07:16:38', '2025-12-17 07:16:38'),
	(3, 1, 'BCA', '897698687', 'Najwa', '2025-12-17 07:34:53', '2025-12-17 07:34:53'),
	(4, 4, 'Mandiri', '10876685761', 'Nadin Amizah', '2025-12-17 15:05:25', '2025-12-17 15:05:25'),
	(5, 4, 'OVO', '087656436437', 'Nadin Amizah', '2025-12-17 15:06:46', '2025-12-17 15:06:46'),
	(6, 4, 'BRI', '97765643465', 'Nadin Amizah', '2025-12-17 15:29:40', '2025-12-17 15:29:40'),
	(7, 4, 'BCA', '8686536233', 'Nadin Amizah', '2025-12-17 16:03:21', '2025-12-17 16:03:21');


-- 6. ORDERS (Depends on USERS, ADDRESSES)
-- Dumping structure for table jewellery_shop.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `address_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `payment_method` enum('BCA','BRI','Mandiri','BNI','Dana','OVO','Gopay','ShopeePay','COD') DEFAULT NULL,
  `shipping_method` enum('JNE','JNT','Sicepat','Anteraja') DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'menunggu_pembayaran',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `address_id` (`address_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.orders: ~14 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `total`, `payment_method`, `shipping_method`, `tracking_number`, `status`, `created_at`) VALUES
	(3, 1, 1, 385000.00, '', '', '7329BK7H7878', 'selesai', '2025-12-09 18:24:44'),
	(7, 1, 1, 450000.00, 'BCA', 'JNE', NULL, 'selesai', '2025-12-09 19:58:23'),
	(8, 1, 1, 294000.00, 'BRI', 'JNE', NULL, 'dikemas', '2025-12-10 02:42:19'),
	(9, 1, 1, 447000.00, 'OVO', 'Anteraja', '7329BK7H7878', 'selesai', '2025-12-10 02:42:48'),
	(10, 1, 1, 650000.00, 'Mandiri', 'Sicepat', '7329BK7H7878', 'dikemas', '2025-12-10 02:52:09'),
	(11, 1, 2, 834000.00, 'ShopeePay', 'JNT', '8665tr454', 'dikirim', '2025-12-10 03:11:41'),
	(12, 1, 2, 294000.00, 'Mandiri', 'Sicepat', '387456282', 'selesai', '2025-12-10 03:55:39'),
	(13, 1, 2, 332000.00, 'BNI', 'JNE', '798239893', 'selesai', '2025-12-17 07:14:01'),
	(18, 1, 2, 678000.00, 'Gopay', 'JNE', '7987536362', 'selesai', '2025-12-17 08:26:22'),
	(19, 1, 2, 610000.00, 'BRI', '', NULL, 'dikemas', '2025-12-17 10:52:25'),
	(20, 1, 2, 292000.00, 'BNI', '', NULL, 'dikemas', '2025-12-17 10:55:22'),
	(21, 1, 2, 401000.00, 'Dana', '', NULL, 'dikemas', '2025-12-17 10:58:20'),
	(22, 1, 2, 533000.00, 'BCA', '', '3563765645', 'selesai', '2025-12-17 11:04:08'),
	(23, 1, 2, 331000.00, 'ShopeePay', '', '785fyufd76', 'selesai', '2025-12-17 13:46:16'),
	(24, 3, 3, 401000.00, 'Mandiri', '', '6845756375486', 'selesai', '2025-12-17 14:23:22'),
	(25, 3, 3, 650000.00, 'COD', '', NULL, 'dikemas', '2025-12-17 14:26:53'),
	(26, 4, 4, 650000.00, 'Mandiri', '', '876875675', 'selesai', '2025-12-17 14:39:59'),
	(27, 4, 4, 292000.00, 'COD', '', '98865324', 'selesai', '2025-12-17 14:41:06'),
	(28, 4, 4, 884000.00, 'OVO', '', '076525656', 'selesai', '2025-12-17 15:00:38'),
	(29, 4, 4, 294000.00, 'COD', '', '645fgdfe4re', 'selesai', '2025-12-17 15:03:20'),
	(30, 4, 4, 401000.00, 'COD', '', '8ffe352', 'selesai', '2025-12-17 15:05:50'),
	(31, 4, 4, 331000.00, 'COD', '', '766drfd565', 'selesai', '2025-12-17 15:28:38'),
	(32, 4, 4, 293000.00, 'COD', '', '64dfgd6476', 'selesai', '2025-12-17 15:43:37'),
	(33, 4, 4, 292000.00, 'COD', '', '87463gf34', 'selesai', '2025-12-17 15:53:03');


-- 7. CART (Depends on USERS, PRODUCTS)
-- Dumping structure for table jewellery_shop.cart
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `size` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.cart: ~3 rows (approximately)
INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `size`) VALUES
	(9, 1, 2, 2, '40cm'),
	(10, 1, 1, 1, '14'),
	(12, 1, 6, 5, ''),
	(17, 3, 7, 1, ''),
	(25, 4, 6, 1, '');


-- 8. ORDER ITEMS (Depends on ORDERS, PRODUCTS)
-- Dumping structure for table jewellery_shop.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.order_items: ~15 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `price`, `quantity`, `size`) VALUES
	(2, 3, 1, 385000.00, 1, NULL),
	(4, 7, 7, 435000.00, 1, NULL),
	(5, 8, 6, 279000.00, 1, NULL),
	(6, 9, 7, 435000.00, 1, NULL),
	(7, 10, 2, 317000.00, 2, NULL),
	(8, 11, 7, 435000.00, 1, NULL),
	(9, 11, 1, 385000.00, 1, NULL),
	(10, 12, 3, 278000.00, 1, NULL),
	(11, 13, 2, 317000.00, 1, NULL),
	(12, 18, 1, 385000.00, 1, NULL),
	(13, 18, 3, 278000.00, 1, NULL),
	(14, 19, 2, 317000.00, 1, NULL),
	(15, 19, 3, 278000.00, 1, NULL),
	(16, 20, 3, 278000.00, 1, NULL),
	(17, 21, 1, 385000.00, 1, NULL),
	(18, 22, 8, 517000.00, 1, NULL),
	(19, 23, 2, 317000.00, 1, '45cm'),
	(20, 24, 1, 385000.00, 1, '16'),
	(21, 25, 2, 317000.00, 2, '45cm'),
	(22, 26, 2, 317000.00, 2, '45cm'),
	(23, 27, 3, 278000.00, 1, ''),
	(24, 28, 7, 435000.00, 2, ''),
	(25, 29, 3, 278000.00, 1, ''),
	(26, 30, 1, 385000.00, 1, '16'),
	(27, 31, 2, 317000.00, 1, '45cm'),
	(28, 32, 3, 278000.00, 1, ''),
	(29, 33, 3, 278000.00, 1, '');


-- 9. RETURNS (Depends on ORDERS, USERS)
-- Dumping structure for table jewellery_shop.returns
CREATE TABLE IF NOT EXISTS `returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_item_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `amount` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `returns_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table jewellery_shop.returns: ~4 rows (approximately)
INSERT INTO `returns` (`id`, `order_id`, `user_id`, `order_item_id`, `product_id`, `reason`, `video`, `amount`, `account_id`, `status`, `created_at`) VALUES
	(16, 9, 1, 6, 7, 'rusak', 'uploads/videos/1765957770_test_hardware_encoder.mp4', 435000, 1, 'pending', '2025-12-17 07:49:30'),
	(17, 13, 1, 11, 2, 'rusak', 'uploads/videos/1765958713_test_hardware_encoder.mp4', 317000, 2, 'approved', '2025-12-17 08:05:13'),
	(18, 7, 1, 4, 7, 'Kebesaran', 'uploads/videos/1765960176_test_hardware_encoder.mp4', 435000, 0, 'pending', '2025-12-17 08:29:36'),
	(19, 22, 1, 18, 8, 'kekecilan', 'uploads/videos/1765972130_test_hardware_encoder.mp4', 517000, 0, 'pending', '2025-12-17 11:48:50'),
	(25, 24, 3, 20, 1, 'kekecilan', 'uploads/videos/1765981537_20250507_160518.mp4', 385000, 0, 'pending', '2025-12-17 14:25:37'),
	(26, 26, 4, 22, 2, 'kebesaran', 'uploads/videos/1765983125_20250507_160518.mp4', 317000, 0, 'pending', '2025-12-17 14:52:05'),
	(27, 27, 4, 23, 3, 'kebesaran', 'uploads/videos/1765983355_20250507_160518.mp4', 278000, 0, 'pending', '2025-12-17 14:55:55'),
	(28, 28, 4, 24, 7, 'produk cacat', 'uploads/videos/1765983700_20250507_160518.mp4', 435000, 0, 'approved', '2025-12-17 15:01:40'),
	(29, 29, 4, 25, 3, 'barang cacat', 'uploads/videos/1765983925_Untitled design.mp4', 278000, 4, 'pending', '2025-12-17 15:05:25'),
	(30, 30, 4, 26, 1, 'rusak', 'uploads/videos/1765984006_OH.mp4', 385000, 5, 'pending', '2025-12-17 15:06:46'),
	(31, 31, 4, 27, 2, 'Kebesaran', 'uploads/videos/1765985380_ciwi2photomatics.mp4', 317000, 6, 'pending', '2025-12-17 15:29:40'),
	(32, 32, 4, 28, 3, 'barang cacat', 'uploads/videos/1765987401_ciwi2photomatics.mp4', 278000, 7, 'pending', '2025-12-17 16:03:21'),
	(33, 23, 1, 19, 2, 'kebesaran', '1765988920_20250507_160518.mp4', 317000, 2, 'pending', '2025-12-17 16:28:40'),
	(34, 18, 1, 12, 1, 'kebesaran', '1765989082_Snapinst.app_video_AQMsQV8ASVbw7zqQ3iNY497n5Hp2O8lVk5-3XI18Rm3E9txvj08RaPrr3IjfEGb0fkvXs6SHuto2pVesvrZqpVNIRgDpi6GIerQA5aA.mp4', 385000, 1, 'pending', '2025-12-17 16:31:22');


/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
