<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Artisan Home Decor - Clean Database Setup</h2>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .success { color: green; }
    .error { color: red; }
    .info { background: #f4f4f4; padding: 10px; margin: 10px 0; border-left: 4px solid #ccc; }
</style>";

// Database configuration
$db_name = 'artisan_home_decor';
$db_user = 'root';
$db_pass = '';
$db_host = 'localhost';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p class='success'>✓ Connected to MySQL server</p>";
    
    // Drop database if exists
    try {
        $pdo->exec("DROP DATABASE IF EXISTS `$db_name`");
        echo "<p class='info'>Dropped existing database</p>";
    } catch (PDOException $e) {
        echo "<p class='info'>No existing database to drop</p>";
    }
    
    // Create new database
    $pdo->exec("CREATE DATABASE `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$db_name`");
    echo "<p class='success'>✓ Created database '$db_name'</p>";
    
    // Create categories table
    $pdo->exec("
        CREATE TABLE `categories` (
            `category_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(120) NOT NULL,
            `description` TEXT,
            `image` VARCHAR(255) DEFAULT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT '1',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`category_id`),
            UNIQUE KEY `slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "<p class='success'>✓ Created 'categories' table</p>";
    
    // Create products table without foreign key first
    $pdo->exec("
        CREATE TABLE `products` (
            `product_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL,
            `description` TEXT,
            `price` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
            `compare_price` DECIMAL(10,2) DEFAULT NULL,
            `cost_per_item` DECIMAL(10,2) DEFAULT NULL,
            `sku` VARCHAR(100) DEFAULT NULL,
            `barcode` VARCHAR(100) DEFAULT NULL,
            `stock_quantity` INT NOT NULL DEFAULT '0',
            `category_id` INT UNSIGNED DEFAULT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT '1',
            `is_featured` TINYINT(1) NOT NULL DEFAULT '0',
            `is_bestseller` TINYINT(1) NOT NULL DEFAULT '0',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`product_id`),
            UNIQUE KEY `slug` (`slug`),
            UNIQUE KEY `sku` (`sku`),
            KEY `category_id` (`category_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "<p class='success'>✓ Created 'products' table</p>";
    
    // Create product_images table without foreign key first
    $pdo->exec("
        CREATE TABLE `product_images` (
            `image_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `product_id` INT UNSIGNED NOT NULL,
            `image_url` VARCHAR(255) NOT NULL,
            `is_primary` TINYINT(1) NOT NULL DEFAULT '0',
            `sort_order` INT NOT NULL DEFAULT '0',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`image_id`),
            KEY `product_id` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "<p class='success'>✓ Created 'product_images' table</p>";
    
    // Create users table
    $pdo->exec("
        CREATE TABLE `users` (
            `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `username` VARCHAR(50) NOT NULL,
            `email` VARCHAR(100) NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `first_name` VARCHAR(50) DEFAULT NULL,
            `last_name` VARCHAR(50) DEFAULT NULL,
            `phone` VARCHAR(20) DEFAULT NULL,
            `address` TEXT,
            `is_admin` TINYINT(1) NOT NULL DEFAULT '0',
            `is_active` TINYINT(1) NOT NULL DEFAULT '1',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`user_id`),
            UNIQUE KEY `username` (`username`),
            UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "<p class='success'>✓ Created 'users' table</p>";
    
    // Add foreign key to products table
    $pdo->exec("
        ALTER TABLE `products`
        ADD CONSTRAINT `fk_products_category`
        FOREIGN KEY (`category_id`) 
        REFERENCES `categories` (`category_id`)
        ON DELETE SET NULL
        ON UPDATE CASCADE;
    ");
    echo "<p class='success'>✓ Added foreign key to 'products' table</p>";
    
    // Add foreign key to product_images table
    $pdo->exec("
        ALTER TABLE `product_images`
        ADD CONSTRAINT `fk_product_images_product`
        FOREIGN KEY (`product_id`) 
        REFERENCES `products` (`product_id`) 
        ON DELETE CASCADE
        ON UPDATE CASCADE;
    ");
    echo "<p class='success'>✓ Added foreign key to 'product_images' table</p>";
    
    // Add sample categories
    $categories = [
        ['Furniture', 'furniture', 'Handcrafted furniture for your home', 'furniture.jpg'],
        ['Home Decor', 'home-decor', 'Beautiful decor items to enhance your space', 'decor.jpg'],
        ['Lighting', 'lighting', 'Elegant lighting solutions', 'lighting.jpg']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image) VALUES (?, ?, ?, ?)");
    foreach ($categories as $category) {
        $stmt->execute($category);
    }
    echo "<p class='success'>✓ Added sample categories</p>";
    
    // Add admin user
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("
        INSERT INTO users (username, email, password, first_name, last_name, is_admin, is_active)
        VALUES ('admin', 'admin@artisanhomedecor.com', '$hashedPassword', 'Admin', 'User', 1, 1)
    ");
    echo "<p class='success'>✓ Added admin user (username: admin, password: admin123)</p>";
    
    // Add sample products
    $products = [
        [
            'Handcrafted Wooden Coffee Table', 
            'handcrafted-wooden-coffee-table',
            'Beautifully crafted wooden coffee table made from reclaimed oak. Perfect for any living space.',
            249.99,
            299.99,
            199.99,
            'AHD-FUR-001',
            '123456789012',
            10,
            1, // category_id (Furniture)
            1, // is_featured
            1  // is_bestseller
        ],
        [
            'Ceramic Vase Set',
            'ceramic-vase-set',
            'Set of 3 ceramic vases in different sizes. Hand-painted with traditional patterns.',
            89.99,
            119.99,
            69.99,
            'AHD-DEC-001',
            '123456789013',
            25,
            2, // category_id (Home Decor)
            1, // is_featured
            0  // is_bestseller
        ]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO products 
        (name, slug, description, price, compare_price, cost_per_item, sku, barcode, stock_quantity, category_id, is_featured, is_bestseller)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    
    ");
    
    foreach ($products as $product) {
        $stmt->execute($product);
    }
    echo "<p class='success'>✓ Added sample products</p>";
    
    // Add product images
    $productImages = [
        [1, 'assets/images/products/coffee-table-1.jpg', 1, 0],
        [1, 'assets/images/products/coffee-table-2.jpg', 0, 1],
        [2, 'assets/images/products/vase-set-1.jpg', 1, 0],
        [2, 'assets/images/products/vase-set-2.jpg', 0, 1]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO product_images (product_id, image_url, is_primary, sort_order)
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($productImages as $image) {
        $stmt->execute($image);
    }
    echo "<p class='success'>✓ Added product images</p>";
    
    // Create assets directory if it doesn't exist
    if (!file_exists('assets/images/products')) {
        mkdir('assets/images/products', 0777, true);
        echo "<p class='success'>✓ Created assets directory</p>";
    }
    
    // Update database configuration
    $configContent = '<?php
// Database configuration
define("DB_HOST", "localhost");
define("DB_NAME", "' . $db_name . '");
define("DB_USER", "' . $db_user . '");
define("DB_PASS", "' . $db_pass . '");

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}';

    file_put_contents('config/database.php', $configContent);
    echo "<p class='success'>✓ Updated database configuration</p>";
    
    echo "<div style='background-color: #e8f5e9; padding: 15px; margin: 15px 0; border-left: 4px solid #4caf50;'>";
    echo "<h3>Setup Complete!</h3>";
    echo "<p>Your Artisan Home Decor database has been set up successfully.</p>";
    echo "<p><a href='index.php' style='background: #4caf50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 5px;'>Go to Website</a> ";
    echo "<a href='admin/' style='background: #2196f3; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 5px;'>Go to Admin Panel</a></p>";
    echo "<p>Admin Login Details:</p>";
    echo "<ul>";
    echo "<li>Username: admin</li>";
    echo "<li>Password: admin123</li>";
    echo "</ul>";
    echo "<p style='color: #d32f2f;'><strong>Important:</strong> Please change the default admin password immediately after logging in!</p>";
    echo "</div>";
    
} catch(PDOException $e) {
    echo "<div style='background-color: #ffebee; padding: 15px; margin: 15px 0; border-left: 4px solid #f44336;'>";
    echo "<h3>Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Please check your MySQL server is running and the database user has proper permissions.</p>";
    echo "</div>";
}
?>
