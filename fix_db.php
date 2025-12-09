<?php
require_once __DIR__ . '/db/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create orders table
    $sql1 = "CREATE TABLE IF NOT EXISTS `orders` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($sql1);
    echo "Orders table created or already exists.<br>";

    // Create order_items table
    $sql2 = "CREATE TABLE IF NOT EXISTS `order_items` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($sql2);
    echo "Order_items table created or already exists.<br>";

    echo "Fix completed successfully.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
