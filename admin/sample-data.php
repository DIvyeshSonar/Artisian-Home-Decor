<?php
require_once '../config/database.php';

// Check if admin is logged in
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit();
}

try {
    // First, let's update the categories table structure if needed
    try {
        $pdo->exec("
            ALTER TABLE `categories` 
            ADD COLUMN IF NOT EXISTS `slug` VARCHAR(100) AFTER `name`,
            ADD COLUMN IF NOT EXISTS `image_url` VARCHAR(255) AFTER `description`,
            ADD COLUMN IF NOT EXISTS `parent_id` INT DEFAULT NULL AFTER `image_url`,
            ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1 AFTER `parent_id`,
            ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`
        ");
    } catch (PDOException $e) {
        // Ignore if columns already exist
        if (strpos($e->getMessage(), 'duplicate') === false) {
            throw $e;
        }
    }

    // First, ensure the categories table has the correct structure
    require_once 'fix-categories.php';
    
    // Sample categories with all required fields
    $categories = [
        [
            'name' => 'Furniture',
            'slug' => 'furniture',
            'description' => 'Stylish and comfortable furniture for your home',
            'image_url' => 'furniture.jpg',
            'parent_id' => null,
            'is_active' => 1
        ],
        [
            'name' => 'Home Decor',
            'slug' => 'home-decor',
            'description' => 'Beautiful decor items to enhance your living space',
            'image_url' => 'home-decor.jpg',
            'parent_id' => null,
            'is_active' => 1
        ],
        [
            'name' => 'Lighting',
            'slug' => 'lighting',
            'description' => 'Modern and elegant lighting solutions',
            'image_url' => 'lighting.jpg',
            'parent_id' => null,
            'is_active' => 1
        ],
        [
            'name' => 'Kitchen & Dining',
            'slug' => 'kitchen-dining',
            'description' => 'Essential items for your kitchen and dining area',
            'image_url' => 'kitchen-dining.jpg',
            'parent_id' => null,
            'is_active' => 1
        ],
        [
            'name' => 'Bedroom',
            'slug' => 'bedroom',
            'description' => 'Comfortable and cozy bedroom essentials',
            'image_url' => 'bedroom.jpg',
            'parent_id' => null,
            'is_active' => 1
        ]
    ];

    $categoryIds = [];
    
    // Clear existing categories to avoid duplicates
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    $pdo->exec("TRUNCATE TABLE categories");
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    
    $stmt = $pdo->prepare("
        INSERT INTO categories 
        (name, slug, description, image_url, parent_id, is_active, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    
    foreach ($categories as $category) {
        $stmt->execute([
            $category['name'],
            $category['slug'],
            $category['description'],
            $category['image_url'],
            $category['parent_id'],
            $category['is_active']
        ]);
        $categoryIds[] = $pdo->lastInsertId();
    }

    // First, update products table structure if needed
    try {
        // First, drop the foreign key constraint if it exists
        try {
            $pdo->exec("ALTER TABLE `products` DROP FOREIGN KEY `fk_product_category`");
        } catch (PDOException $e) {
            // Ignore if constraint doesn't exist
            if (strpos($e->getMessage(), 'check that it exists') === false) {
                throw $e;
            }
        }

        // Add or modify columns
        $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
        $pdo->exec("\n            ALTER TABLE `products`\n            ADD COLUMN IF NOT EXISTS `slug` VARCHAR(255) AFTER `name`,\n            ADD COLUMN IF NOT EXISTS `sku` VARCHAR(50) AFTER `slug`,\n            ADD COLUMN IF NOT EXISTS `sale_price` DECIMAL(10,2) AFTER `price`,\n            ADD COLUMN IF NOT EXISTS `cost_price` DECIMAL(10,2) AFTER `sale_price`,\n            ADD COLUMN IF NOT EXISTS `quantity` INT(11) DEFAULT 0 AFTER `cost_price`,\n            MODIFY COLUMN IF EXISTS `category_id` INT(11) NULL,\n            ADD COLUMN IF NOT EXISTS `category_id` INT(11) NULL AFTER `quantity`,\n            ADD COLUMN IF NOT EXISTS `image_url` VARCHAR(255) AFTER `category_id`,\n            ADD COLUMN IF NOT EXISTS `is_featured` TINYINT(1) DEFAULT 0 AFTER `image_url`,\n            ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1 AFTER `is_featured`,\n            ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `is_active`,\n            ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`\n        ");

        // Add the foreign key constraint back
        $pdo->exec("\n            ALTER TABLE `products`\n            ADD CONSTRAINT `fk_product_category` \n            FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) \n            ON DELETE SET NULL\n        ");
        
        $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    } catch (PDOException $e) {
        // Ignore if columns already exist
        if (strpos($e->getMessage(), 'duplicate') === false && 
            strpos($e->getMessage(), 'already exists') === false) {
            throw $e;
        }
    }

    // Sample products - we'll use the first 5 categories we just created
    $products = [
        [
            'name' => 'Modern Sofa',
            'slug' => 'modern-sofa',
            'sku' => 'SOFA001',
            'description' => 'A comfortable modern sofa for your living room',
            'price' => 499.99,
            'sale_price' => 449.99,
            'cost_price' => 299.99,
            'quantity' => 10,
            'category_id' => $categoryIds[0] ?? null, // Furniture
            'image_url' => 'sofa.jpg',
            'is_featured' => 1,
            'is_active' => 1
        ],
        [
            'name' => 'Coffee Table',
            'slug' => 'coffee-table',
            'sku' => 'TAB001',
            'description' => 'Elegant coffee table with glass top',
            'price' => 199.99,
            'sale_price' => 179.99,
            'cost_price' => 99.99,
            'quantity' => 15,
            'category_id' => $categoryIds[0] ?? null, // Furniture
            'image_url' => 'coffee-table.jpg',
            'is_featured' => 0,
            'is_active' => 1
        ],
        [
            'name' => 'Floor Lamp',
            'slug' => 'floor-lamp',
            'sku' => 'LAMP001',
            'description' => 'Tall floor lamp with adjustable head',
            'price' => 129.99,
            'sale_price' => 99.99,
            'cost_price' => 59.99,
            'quantity' => 20,
            'category_id' => $categoryIds[2] ?? null, // Lighting
            'image_url' => 'floor-lamp.jpg',
            'is_featured' => 1,
            'is_active' => 1
        ],
        [
            'name' => 'Wall Art',
            'slug' => 'wall-art',
            'sku' => 'ART001',
            'description' => 'Abstract wall art painting',
            'price' => 149.99,
            'sale_price' => 129.99,
            'cost_price' => 79.99,
            'quantity' => 20,
            'category_id' => $categoryIds[1] ?? null, // Home Decor
            'image_url' => 'wall-art.jpg',
            'is_featured' => 0,
            'is_active' => 1
        ],
        [
            'name' => 'Bed Frame',
            'slug' => 'bed-frame',
            'sku' => 'BED001',
            'description' => 'Queen size wooden bed frame',
            'price' => 499.99,
            'sale_price' => 449.99,
            'cost_price' => 299.99,
            'quantity' => 6,
            'category_id' => $categoryIds[4] ?? null, // Bedroom
            'image_url' => 'bed-frame.jpg',
            'is_featured' => 1,
            'is_active' => 1
        ]
    ];
    
    // Only proceed if we have valid category IDs
    if (empty($categoryIds)) {
        throw new Exception("No valid categories found. Please ensure the categories were created successfully.");
    }

    // Clear existing products to avoid duplicates
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    
    // First, remove foreign key constraints if they exist
    try {
        $pdo->exec("ALTER TABLE `products` DROP FOREIGN KEY IF EXISTS `products_ibfk_1`");
        $pdo->exec("ALTER TABLE `products` DROP FOREIGN KEY IF EXISTS `fk_product_category`");
    } catch (PDOException $e) {
        // Ignore if constraint doesn't exist
        if (strpos($e->getMessage(), 'check that it exists') === false) {
            throw $e;
        }
    }
    
    // Truncate products table
    $pdo->exec("TRUNCATE TABLE products");
    
    // Recreate the foreign key constraint after truncate
    try {
        $pdo->exec("\n            ALTER TABLE `products`\n            MODIFY COLUMN `category_id` INT(11) NULL,\n            ADD CONSTRAINT `fk_product_category` \n            FOREIGN KEY (`category_id`) \n            REFERENCES `categories` (`id`) \n            ON DELETE SET NULL\n        ");
    } catch (PDOException $e) {
        // Ignore if constraints already exist
        if (strpos($e->getMessage(), 'duplicate') === false && 
            strpos($e->getMessage(), 'already exists') === false) {
            throw $e;
        }
    }
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");

    $productStmt = $pdo->prepare("\n        INSERT INTO products \n        (name, slug, sku, description, price, sale_price, cost_price, quantity, category_id, image_url, is_featured, is_active, created_at, updated_at) \n        VALUES (:name, :slug, :sku, :description, :price, :sale_price, :cost_price, :quantity, :category_id, :image_url, :is_featured, :is_active, NOW(), NOW())\n    ");

    foreach ($products as $product) {
        try {
            $productStmt->execute([
                ':name' => $product['name'],
                ':slug' => $product['slug'],
                ':sku' => $product['sku'],
                ':description' => $product['description'],
                ':price' => $product['price'],
                ':sale_price' => $product['sale_price'],
                ':cost_price' => $product['cost_price'],
                ':quantity' => $product['quantity'],
                ':category_id' => $product['category_id'],
                ':image_url' => $product['image_url'],
                ':is_featured' => $product['is_featured'],
                ':is_active' => $product['is_active']
            ]);
        } catch (PDOException $e) {
            // Log the error but continue with other products
            error_log("Error inserting product " . $product['name'] . ": " . $e->getMessage());
            continue;
        }
    }

    // First, update users table structure if needed
    try {
        $pdo->exec("
            ALTER TABLE `users`
            ADD COLUMN IF NOT EXISTS `first_name` VARCHAR(50) AFTER `email`,
            ADD COLUMN IF NOT EXISTS `last_name` VARCHAR(50) AFTER `first_name`,
            ADD COLUMN IF NOT EXISTS `phone` VARCHAR(20) AFTER `last_name`,
            ADD COLUMN IF NOT EXISTS `address` TEXT AFTER `phone`,
            ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1 AFTER `is_admin`,
            ADD COLUMN IF NOT EXISTS `last_login` DATETIME AFTER `is_active`,
            ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`
        ");
    } catch (PDOException $e) {
        // Ignore if columns already exist
        if (strpos($e->getMessage(), 'duplicate') === false) {
            throw $e;
        }
    }

    // Create sample customers (non-admin users)
    $customers = [
        ['john_doe', 'john@example.com', password_hash('password123', PASSWORD_DEFAULT), 'John', 'Doe', '123-456-7890', '123 Main St, Anytown, USA'],
        ['jane_smith', 'jane@example.com', password_hash('password123', PASSWORD_DEFAULT), 'Jane', 'Smith', '987-654-3210', '456 Oak Ave, Somewhere, USA']
    ];

    // First, clear existing non-admin users to avoid duplicates
    $pdo->exec("DELETE FROM users WHERE is_admin = 0");

    $userStmt = $pdo->prepare("
        INSERT INTO users 
        (username, email, password, first_name, last_name, phone, address, is_admin, is_active, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 0, 1, NOW(), NOW())
    ");

    $customerIds = [];
    foreach ($customers as $customer) {
        $userStmt->execute($customer);
        $customerIds[] = $pdo->lastInsertId();
    }

    // First, update orders and order_items tables if needed
    try {
        $pdo->exec("
            -- Orders table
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
            
            -- Order items table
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
    } catch (PDOException $e) {
        // Ignore if tables already exist
        if (strpos($e->getMessage(), 'already exists') === false) {
            throw $e;
        }
    }

    // Clear existing orders and order items
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    
    // First, remove foreign key constraints for order_items
    try {
        $pdo->exec("ALTER TABLE `order_items` DROP FOREIGN KEY `order_items_ibfk_1`");
    } catch (PDOException $e) {
        // Ignore if constraint doesn't exist
        if (strpos($e->getMessage(), 'check that it exists') === false) {
            throw $e;
        }
    }
    
    try {
        $pdo->exec("ALTER TABLE `order_items` DROP FOREIGN KEY `order_items_ibfk_2`");
    } catch (PDOException $e) {
        // Ignore if constraint doesn't exist
        if (strpos($e->getMessage(), 'check that it exists') === false) {
            throw $e;
        }
    }
    
    // Clear tables
    $pdo->exec("TRUNCATE TABLE order_items");
    $pdo->exec("TRUNCATE TABLE orders");
    
    // Recreate foreign key constraints
    try {
        $pdo->exec("
            ALTER TABLE `order_items`
            ADD CONSTRAINT `fk_order_items_order`
            FOREIGN KEY (`order_id`) 
            REFERENCES `orders` (`id`) 
            ON DELETE CASCADE
        ");
        
        $pdo->exec("
            ALTER TABLE `order_items`
            ADD CONSTRAINT `fk_order_items_product`
            FOREIGN KEY (`product_id`) 
            REFERENCES `products` (`id`) 
            ON DELETE SET NULL
        ");
    } catch (PDOException $e) {
        // Ignore if constraints already exist
        if (strpos($e->getMessage(), 'duplicate') === false) {
            throw $e;
        }
    }
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");

    // Create sample orders
    $orderStmt = $pdo->prepare("
        INSERT INTO orders 
        (order_number, user_id, status, subtotal, tax_amount, shipping_amount, total_amount, 
         payment_method, payment_status, shipping_method, billing_address, shipping_address, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");

    $orderItemStmt = $pdo->prepare("
        INSERT INTO order_items 
        (order_id, product_id, product_name, product_price, quantity, total_price, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    // Get some product IDs for the orders
    $productIds = [];
    $stmt = $pdo->query("SELECT id, name, price FROM products LIMIT 5");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $productIds[] = $row;
    }

    if (count($productIds) >= 3 && !empty($customerIds)) {
        // Order 1
        $orderNumber = 'ORD' . time() . '01';
        $billingAddress = $customers[0][6]; // Using the address from the first customer
        
        $orderStmt->execute([
            $orderNumber, 
            $customerIds[0], 
            'delivered', 
            $productIds[0]['price'] + ($productIds[1]['price'] * 2), // subtotal
            ($productIds[0]['price'] + ($productIds[1]['price'] * 2)) * 0.1, // 10% tax
            0, // shipping amount
            ($productIds[0]['price'] + ($productIds[1]['price'] * 2)) * 1.1, // total (subtotal + tax)
            'credit_card',
            'paid',
            'standard',
            $billingAddress,
            $billingAddress
        ]);
        $orderId = $pdo->lastInsertId();
        
        // Order 1 items
        $orderItemStmt->execute([
            $orderId, 
            $productIds[0]['id'], 
            $productIds[0]['name'], 
            $productIds[0]['price'], 
            1, // quantity
            $productIds[0]['price'] * 1 // total price
        ]);
        
        $orderItemStmt->execute([
            $orderId, 
            $productIds[1]['id'], 
            $productIds[1]['name'], 
            $productIds[1]['price'], 
            2, // quantity
            $productIds[1]['price'] * 2 // total price
        ]);

        // Order 2
        $orderNumber = 'ORD' . time() . '02';
        $billingAddress = $customers[1][6]; // Using the address from the second customer
        
        $orderStmt->execute([
            $orderNumber, 
            $customerIds[1], 
            'processing', 
            $productIds[2]['price'] + $productIds[3]['price'], // subtotal
            ($productIds[2]['price'] + $productIds[3]['price']) * 0.1, // 10% tax
            15.00, // shipping amount
            ($productIds[2]['price'] + $productIds[3]['price']) * 1.1 + 15.00, // total (subtotal + tax + shipping)
            'paypal',
            'paid',
            'express',
            $billingAddress,
            $billingAddress
        ]);
        $orderId = $pdo->lastInsertId();
        
        // Order 2 items
        $orderItemStmt->execute([
            $orderId, 
            $productIds[2]['id'], 
            $productIds[2]['name'], 
            $productIds[2]['price'], 
            1, // quantity
            $productIds[2]['price'] * 1 // total price
        ]);
        
        $orderItemStmt->execute([
            $orderId, 
            $productIds[3]['id'], 
            $productIds[3]['name'], 
            $productIds[3]['price'], 
            1, // quantity
            $productIds[3]['price'] * 1 // total price
        ]);
    }

    echo "<h2>Sample data has been successfully loaded!</h2>";
    echo "<p><a href='index.php'>Go to Dashboard</a></p>";

} catch (PDOException $e) {
    die("<h2>Error loading sample data:</h2><p>" . $e->getMessage() . "</p>");
}
?>
