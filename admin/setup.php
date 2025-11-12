<?php
require_once '../config/database.php';

// Create admin user if not exists
function createAdminUser($pdo) {
    $username = 'admin';
    $email = 'admin@artisanhomedecor.com';
    $password = 'Admin@1234';
    
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    
    if ($stmt->rowCount() === 0) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, is_admin, created_at) VALUES (?, ?, ?, 1, NOW())");
        $stmt->execute([$username, $email, $hashedPassword]);
        
        echo "<div class='alert alert-success'>Admin user created successfully!</div>";
        echo "<p>Username: <strong>admin</strong></p>";
        echo "<p>Password: <strong>Admin@1234</strong></p>";
    } else {
        echo "<div class='alert alert-info'>Admin user already exists.</div>";
    }
}

// Check if database connection is successful
if ($pdo) {
    try {
        // Create users table if not exists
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
        
        echo "<div class='alert alert-success'>Database tables created successfully!</div>";
        
        // Create admin user
        createAdminUser($pdo);
        
    } catch (PDOException $e) {
        die("<div class='alert alert-danger'>Error creating database tables: " . $e->getMessage() . "</div>");
    }
} else {
    echo "<div class='alert alert-danger'>Could not connect to the database. Please check your database configuration.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Artisan Home Decor Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .setup-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo i {
            font-size: 3rem;
            color: #0d6efd;
        }
        .btn-setup {
            padding: 10px 30px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="setup-container">
            <div class="logo">
                <i class="fas fa-home"></i>
                <h1 class="h3 mt-3">Artisan Home Decor - Setup</h1>
            </div>
            
            <div class="alert alert-info">
                <h4 class="alert-heading">Setup Complete!</h4>
                <p>The database tables have been created and the admin user has been set up.</p>
                <hr>
                <p class="mb-0">You can now <a href="login.php" class="alert-link">login to the admin panel</a> using the credentials above.</p>
            </div>
            
            <div class="text-center mt-4">
                <a href="login.php" class="btn btn-primary btn-setup">
                    <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
