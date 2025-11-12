<?php
require_once '../config/database.php';

try {
    // Enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    
    // Drop tables if they exist
    $tables = ['order_items', 'orders', 'products', 'categories', 'users'];
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
    }
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `first_name` VARCHAR(50),
            `last_name` VARCHAR(50),
            `phone` VARCHAR(20),
            `address` TEXT,
            `is_admin` TINYINT(1) DEFAULT 0,
            `is_active` TINYINT(1) DEFAULT 1,
            `last_login` DATETIME,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    // Create categories table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `categories` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(100) NOT NULL UNIQUE,
            `description` TEXT,
            `image_url` VARCHAR(255),
            `parent_id` INT DEFAULT NULL,
            `is_active` TINYINT(1) DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    // Create products table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `products` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL UNIQUE,
            `sku` VARCHAR(50) UNIQUE,
            `description` TEXT,
            `price` DECIMAL(10,2) NOT NULL,
            `sale_price` DECIMAL(10,2),
            `cost_price` DECIMAL(10,2),
            `quantity` INT NOT NULL DEFAULT 0,
            `category_id` INT,
            `image_url` VARCHAR(255),
            `gallery` TEXT,
            `is_featured` TINYINT(1) DEFAULT 0,
            `is_new` TINYINT(1) DEFAULT 1,
            `is_active` TINYINT(1) DEFAULT 1,
            `meta_title` VARCHAR(255),
            `meta_description` TEXT,
            `meta_keywords` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    // Create orders table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `orders` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_number` VARCHAR(50) NOT NULL UNIQUE,
            `user_id` INT,
            `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
            `subtotal` DECIMAL(10,2) NOT NULL,
            `tax_amount` DECIMAL(10,2) DEFAULT 0,
            `shipping_amount` DECIMAL(10,2) DEFAULT 0,
            `total_amount` DECIMAL(10,2) NOT NULL,
            `payment_method` VARCHAR(50),
            `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
            `shipping_method` VARCHAR(50),
            `shipping_tracking` VARCHAR(100),
            `billing_address` TEXT,
            `shipping_address` TEXT,
            `customer_note` TEXT,
            `admin_note` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    // Create order_items table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `order_items` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT NOT NULL,
            `product_id` INT,
            `product_name` VARCHAR(255) NOT NULL,
            `product_price` DECIMAL(10,2) NOT NULL,
            `quantity` INT NOT NULL,
            `total_price` DECIMAL(10,2) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    // Create admin user
    $username = 'admin';
    $email = 'admin@example.com';
    $password = password_hash('Admin@1234', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO `users` (username, email, password, is_admin) VALUES (?, ?, ?, 1)");
    $stmt->execute([$username, $email, $password]);
    
    echo "<h2>Database setup completed successfully!</h2>";
    echo "<p>Admin user created:</p>";
    echo "<ul>";
    echo "<li>Username: admin</li>";
    echo "<li>Password: Admin@1234</li>";
    echo "</ul>";
    echo "<p><a href='login.php'>Go to Admin Login</a></p>";
    
} catch (PDOException $e) {
    die("<h2>Error setting up database:</h2><p>" . $e->getMessage() . "</p>");
}
?>
