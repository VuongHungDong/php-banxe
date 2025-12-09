-- phpMyAdmin SQL Dump
-- Database: php_shop
-- Luxury Car Sales Website

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `php_shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `php_shop`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` enum('active','banned') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`fullname`, `email`, `password`, `phone`, `role`, `status`, `created_at`) VALUES
('Administrator', 'admin@luxurycars.com', '$2y$10$8tGlYK.F5gL5GQwXbTqXP.W4vFN4jTq9hPCKWYXV8fNp0L7nFGZKG', '0123456789', 'admin', 'active', NOW());

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample categories
INSERT INTO `categories` (`name`, `slug`, `description`, `image`, `status`, `created_at`) VALUES
('Sedan', 'sedan', 'Xe sedan hạng sang với thiết kế thanh lịch', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800', 'active', NOW()),
('SUV', 'suv', 'Xe SUV cao cấp đa dụng', 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800', 'active', NOW()),
('Sports', 'sports', 'Xe thể thao siêu sang', 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800', 'active', NOW()),
('Electric', 'electric', 'Xe điện thế hệ mới', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800', 'active', NOW()),
('Luxury', 'luxury', 'Xe siêu sang đẳng cấp', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800', 'active', NOW());

-- --------------------------------------------------------
-- Table structure for table `products`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `year` int(4) DEFAULT NULL,
  `price` decimal(20,0) NOT NULL DEFAULT 0,
  `sale_price` decimal(20,0) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 1,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `views` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample products
INSERT INTO `products` (`category_id`, `name`, `brand`, `model`, `year`, `price`, `sale_price`, `description`, `image`, `stock`, `featured`, `status`, `created_at`) VALUES
(1, 'Mercedes-Benz S-Class', 'Mercedes-Benz', 'S500 4MATIC', 2024, 7500000000, 7200000000, 'Chiếc sedan hạng sang đỉnh cao với nội thất xa hoa và công nghệ tiên tiến nhất.', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800', 3, 1, 'active', NOW()),
(1, 'BMW 7 Series', 'BMW', '740i xDrive', 2024, 6800000000, NULL, 'Sedan cao cấp với thiết kế thể thao và công nghệ lái tự động.', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800', 2, 1, 'active', NOW()),
(2, 'Range Rover', 'Land Rover', 'Autobiography', 2024, 12500000000, 11800000000, 'SUV siêu sang với khả năng off-road vượt trội.', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800', 2, 1, 'active', NOW()),
(2, 'Porsche Cayenne', 'Porsche', 'Turbo GT', 2024, 10500000000, NULL, 'SUV thể thao với hiệu suất đỉnh cao từ Porsche.', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800', 1, 0, 'active', NOW()),
(3, 'Lamborghini Huracán', 'Lamborghini', 'EVO Spyder', 2024, 25000000000, NULL, 'Siêu xe thể thao với động cơ V10 mạnh mẽ.', 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800', 1, 1, 'active', NOW()),
(3, 'Ferrari 296 GTB', 'Ferrari', '296 GTB', 2024, 22000000000, 21000000000, 'Siêu xe hybrid với thiết kế mang tính biểu tượng.', 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800', 1, 1, 'active', NOW()),
(4, 'Tesla Model S', 'Tesla', 'Plaid', 2024, 4500000000, NULL, 'Xe điện cao cấp với công nghệ tự lái tiên tiến.', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800', 5, 0, 'active', NOW()),
(4, 'Porsche Taycan', 'Porsche', 'Turbo S', 2024, 8900000000, 8500000000, 'Xe điện thể thao với hiệu suất Porsche đặc trưng.', 'https://images.unsplash.com/photo-1614200179396-2bdb77ebf81b?w=800', 2, 1, 'active', NOW()),
(5, 'Rolls-Royce Phantom', 'Rolls-Royce', 'Extended', 2024, 65000000000, NULL, 'Đỉnh cao của xe siêu sang, biểu tượng của sự thành đạt.', 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=800', 1, 1, 'active', NOW()),
(5, 'Bentley Flying Spur', 'Bentley', 'Mulliner', 2024, 28000000000, 26500000000, 'Sedan siêu sang với nội thất thủ công tinh xảo.', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800', 2, 0, 'active', NOW());

-- --------------------------------------------------------
-- Table structure for table `product_images`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `product_specs`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `product_specs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `spec_name` varchar(100) NOT NULL,
  `spec_value` varchar(255) NOT NULL,
  `spec_group` varchar(50) DEFAULT 'general',
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_specs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample specs
INSERT INTO `product_specs` (`product_id`, `spec_name`, `spec_value`, `spec_group`) VALUES
(1, 'Động cơ', 'V8 Twin-turbo 4.0L', 'engine'),
(1, 'Công suất', '496 HP', 'engine'),
(1, 'Mô-men xoắn', '700 Nm', 'engine'),
(1, 'Hộp số', 'Tự động 9 cấp', 'transmission'),
(1, 'Tăng tốc 0-100km/h', '4.9 giây', 'performance'),
(1, 'Tốc độ tối đa', '250 km/h', 'performance');

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `total_amount` decimal(20,0) NOT NULL DEFAULT 0,
  `payment_method` enum('bank','installment','cod') NOT NULL DEFAULT 'cod',
  `status` enum('pending','processing','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(20,0) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `settings`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(50) DEFAULT 'general',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_title', 'LuxuryCars - Showroom Xe Hơi Cao Cấp', 'general'),
('site_email', 'contact@luxurycars.com', 'contact'),
('site_phone', '1900 1234', 'contact'),
('site_address', '123 Đường ABC, Quận 1, TP.HCM', 'contact');

COMMIT;
