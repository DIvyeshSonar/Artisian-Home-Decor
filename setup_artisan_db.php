<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Artisan Home Decor - Database Setup</h2>";

// Database configuration
$db_name = 'artisan_home_decor';
$db_user = 'root';
$db_pass = '';
$db_host = 'localhost';

try {
    // Connect to MySQL server without selecting a database
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✓ Connected to MySQL server successfully</p>";
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✓ Database '$db_name' created or already exists</p>";
    
    // Select the database
    $pdo->exec("USE `$db_name`");
    
    // Create tables in the correct order to handle foreign key constraints
    $tables = [
        'categories' => [
            'sql' => "
                CREATE TABLE IF NOT EXISTS `categories` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ,
            'depends_on' => []
        ],
        'products' => [
            'sql' => "
                CREATE TABLE IF NOT EXISTS `products` (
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
                    UNIQUE KEY `sku` (`sku`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ,
            'depends_on' => ['categories']
        ],
        'product_images' => [
            'sql' => "
                CREATE TABLE IF NOT EXISTS `product_images` (
                    `image_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT UNSIGNED NOT NULL,
                    `image_url` VARCHAR(255) NOT NULL,
                    `is_primary` TINYINT(1) NOT NULL DEFAULT '0',
                    `sort_order` INT NOT NULL DEFAULT '0',
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`image_id`),
                    KEY `product_id` (`product_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ,
            'depends_on' => ['products']
        ],
        'users' => [
            'sql' => "
                CREATE TABLE IF NOT EXISTS `users` (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ,
            'depends_on' => []
        ]
    ];
    
    // Function to create tables in the correct order
    function createTables($pdo, $tables, &$created = []) {
        foreach ($tables as $tableName => $tableDef) {
            // Skip if already created
            if (in_array($tableName, $created)) {
                continue;
            }
            
            // Check if all dependencies are created
            $dependenciesMet = true;
            foreach ($tableDef['depends_on'] as $dependency) {
                if (!in_array($dependency, $created)) {
                    $dependenciesMet = false;
                    break;
                }
            }
            
            if ($dependenciesMet) {
                try {
                    $pdo->exec($tableDef['sql']);
                    $created[] = $tableName;
                    echo "<p>✓ Table '$tableName' created successfully</p>";
                    
                    // Try to create this table's foreign keys now
                    createTableForeignKeys($pdo, $tableName);
                    
                } catch (PDOException $e) {
                    echo "<p class='error'>✗ Error creating table '$tableName': " . $e->getMessage() . "</p>";
                }
            }
        }
        
        // If we still have tables to create but made progress in this iteration, try again
        if (count($created) < count($tables) && count($created) > 0) {
            createTables($pdo, $tables, $created);
        }
    }
    
    // Function to add foreign keys after tables are created
    function createTableForeignKeys($pdo, $tableName) {
        $foreignKeys = [
            'products' => [
                "ALTER TABLE `products` 
                 ADD CONSTRAINT `products_ibfk_1` 
                 FOREIGN KEY (`category_id`) 
                 REFERENCES `categories` (`category_id`) 
                 ON DELETE SET NULL;"
            ],
            'product_images' => [
                "ALTER TABLE `product_images` 
                 ADD CONSTRAINT `product_images_ibfk_1` 
                 FOREIGN KEY (`product_id`) 
                 REFERENCES `products` (`product_id`) 
                 ON DELETE CASCADE;"
            ]
        ];
        
        if (isset($foreignKeys[$tableName])) {
            foreach ($foreignKeys[$tableName] as $sql) {
                try {
                    $pdo->exec($sql);
                    echo "<p>✓ Added foreign key constraint to '$tableName'</p>";
                } catch (PDOException $e) {
                    echo "<p class='error'>✗ Error adding foreign key to '$tableName': " . $e->getMessage() . "</p>";
                }
            }
        }
    }
    
    // Create all tables first
    $createdTables = [];
    createTables($pdo, $tables, $createdTables);
    
    // Now add foreign keys
    echo "<h3>Adding foreign key constraints...</h3>";
    foreach ($createdTables as $table) {
        createTableForeignKeys($pdo, $table);
    }
    
    // Create tables
    foreach ($tables as $table => $sql) {
        $pdo->exec($sql);
        echo "<p>✓ Table '$table' created or already exists</p>";
    }
    
    // Check if admin user exists
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 1");
    $adminCount = $stmt->fetch()['count'];
    
    if ($adminCount == 0) {
        // Create admin user
        $username = 'admin';
        $email = 'admin@artisanhomedecor.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, first_name, last_name, is_admin) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, 'Admin', 'User', 1]);
        
        echo "<p>✓ Admin user created (username: admin, password: admin123)</p>";
        echo "<div style='background-color: #ffebee; padding: 10px; margin: 10px 0; border-left: 4px solid #f44336;'>";
        echo "<strong>IMPORTANT:</strong> Please change the default admin password immediately after logging in!";
        echo "</div>";
    }
    
    // Add sample categories if none exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $categoryCount = $stmt->fetch()['count'];
    
    if ($categoryCount == 0) {
        $categories = [
            ['Furniture', 'furniture', 'Handcrafted furniture for your home', 'furniture.jpg'],
            ['Home Decor', 'home-decor', 'Beautiful decor items to enhance your space', 'decor.jpg'],
            ['Lighting', 'lighting', 'Elegant lighting solutions', 'lighting.jpg'],
            ['Textiles', 'textiles', 'Luxurious fabrics and textiles', 'textiles.jpg'],
            ['Wall Art', 'wall-art', 'Unique wall decorations', 'wall-art.jpg']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image) VALUES (?, ?, ?, ?)");
        
        foreach ($categories as $category) {
            $stmt->execute($category);
        }
        
        echo "<p>✓ Added sample categories</p>";
    }
    
    // Add sample products if none exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $productCount = $stmt->fetch()['count'];
    
    if ($productCount == 0) {
        // Get category IDs
        $categories = $pdo->query("SELECT category_id, slug FROM categories")->fetchAll(PDO::FETCH_KEY_PAIR);
        
        $products = [
            [
                'name' => 'Handcrafted Wooden Coffee Table',
                'description' => 'Beautifully crafted wooden coffee table made from reclaimed oak. Perfect for any living space.',
                'price' => 249.99,
                'compare_price' => 299.99,
                'sku' => 'AHD-FUR-001',
                'barcode' => '123456789012',
                'stock_quantity' => 10,
                'category_id' => array_search('furniture', $categories),
                'is_featured' => 1,
                'is_bestseller' => 1,
                'images' => ['coffee-table-1.jpg', 'coffee-table-2.jpg']
            ],
            [
                'name' => 'Ceramic Vase Collection',
                'description' => 'Set of 3 ceramic vases in different sizes. Hand-painted with traditional patterns.',
                'price' => 89.99,
                'compare_price' => 119.99,
                'sku' => 'AHD-DEC-001',
                'barcode' => '123456789013',
                'stock_quantity' => 25,
                'category_id' => array_search('home-decor', $categories),
                'is_featured' => 1,
                'images' => ['vase-set-1.jpg', 'vase-set-2.jpg']
            ]
            // Add more sample products as needed
        ];
        
        $productStmt = $pdo->prepare("
            INSERT INTO products 
            (name, slug, description, price, compare_price, sku, barcode, stock_quantity, category_id, is_featured, is_bestseller)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $imageStmt = $pdo->prepare("
            INSERT INTO product_images (product_id, image_url, is_primary, sort_order)
            VALUES (?, ?, ?, ?)
        ");
        
        foreach ($products as $product) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $product['name']), '-'));
            
            $productStmt->execute([
                $product['name'],
                $slug,
                $product['description'],
                $product['price'],
                $product['compare_price'],
                $product['sku'],
                $product['barcode'],
                $product['stock_quantity'],
                $product['category_id'],
                $product['is_featured'] ?? 0,
                $product['is_bestseller'] ?? 0
            ]);
            
            $productId = $pdo->lastInsertId();
            
            // Add product images
            if (!empty($product['images'])) {
                foreach ($product['images'] as $index => $image) {
                    $imageStmt->execute([
                        $productId,
                        'assets/images/products/' . $image,
                        $index === 0 ? 1 : 0, // First image is primary
                        $index
                    ]);
                }
            }
        }
        
        echo "<p>✓ Added sample products</p>";
    }
    
    // Update config file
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
    echo "<p>✓ Updated database configuration</p>";
    
    echo "<div style='background-color: #e8f5e9; padding: 15px; margin: 15px 0; border-left: 4px solid #4caf50;'>";
    echo "<h3>Setup Complete!</h3>";
    echo "<p>Your Artisan Home Decor database has been set up successfully.</p>";
    echo "<p><a href='index.php' class='btn btn-primary'>Go to Website</a> ";
    echo "<a href='admin/' class='btn btn-secondary'>Go to Admin Panel</a></p>";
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

<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .btn { 
        display: inline-block; 
        padding: 8px 16px; 
        margin: 5px; 
        text-decoration: none; 
        border-radius: 4px; 
        font-weight: bold; 
    }
    .btn-primary { 
        background-color: #4caf50; 
        color: white; 
        border: 1px solid #45a049;
    }
    .btn-secondary { 
        background-color: #2196f3; 
        color: white; 
        border: 1px solid #0b7dda;
    }
    .btn:hover {
        opacity: 0.9;
    }
</style>
