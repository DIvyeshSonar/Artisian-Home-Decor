<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';

// Create connection without selecting a database
$pdo = new PDO("mysql:host=$host", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create database if not exists
$pdo->exec("CREATE DATABASE IF NOT EXISTS ecommerce_db");
$pdo->exec("USE ecommerce_db");

// Create tables
$queries = [
    "CREATE TABLE IF NOT EXISTS categories (
        category_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL UNIQUE,
        description TEXT,
        parent_id INT NULL,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (parent_id) REFERENCES categories(category_id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS products (
        product_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        compare_price DECIMAL(10,2),
        category_id INT,
        sku VARCHAR(100) UNIQUE,
        barcode VARCHAR(100),
        stock_quantity INT DEFAULT 0,
        is_featured BOOLEAN DEFAULT 0,
        is_active BOOLEAN DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "CREATE TABLE IF NOT EXISTS product_images (
        image_id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        image_url VARCHAR(255) NOT NULL,
        is_primary BOOLEAN DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($queries as $query) {
    try {
        $pdo->exec($query);
    } catch (PDOException $e) {
        die("Error creating tables: " . $e->getMessage());
    }
}

echo "Database and tables created successfully!<br>";

// Function to create a URL-friendly slug
function createSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string), '-'));
    return $slug . '-' . uniqid(); // Add unique ID to ensure uniqueness
}

// Clear existing data to avoid duplicates
$pdo->exec("TRUNCATE TABLE product_images");
$pdo->exec("TRUNCATE TABLE products");
$pdo->exec("TRUNCATE TABLE categories");

// Add sample categories with unique slugs
$categories = [
    ['Modern Furniture', 'modern-furniture', 'Contemporary furniture for modern homes', 'furniture-modern.jpg'],
    ['Vintage Lighting', 'vintage-lighting', 'Classic and retro lighting solutions', 'lighting-vintage.jpg'],
    ['Home Decor', 'home-decor', 'Stylish decor items for your home', 'decor-home.jpg']
];

$stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image) VALUES (?, ?, ?, ?)");
foreach ($categories as $category) {
    // Create unique slug by appending a random string
    $uniqueSlug = $category[1] . '-' . uniqid();
    $category[1] = $uniqueSlug;
    
    try {
        $stmt->execute($category);
    } catch (PDOException $e) {
        // If still duplicate, try again with a different slug
        $uniqueSlug = createSlug($category[0]);
        $category[1] = $uniqueSlug;
        $stmt->execute($category);
    }
}

// Add sample products
$products = [
    [
        'Wooden Coffee Table', 
        'A beautiful wooden coffee table for your living room', 
        199.99, 
        249.99, 
        1, // category_id
        'CT-' . uniqid(), // Unique SKU
        'BC' . rand(100000000, 999999999), // Random barcode
        10,
        1
    ],
    [
        'Modern Floor Lamp', 
        'Sleek and modern floor lamp with adjustable brightness', 
        89.99, 
        119.99, 
        2, // category_id
        'FL-' . uniqid(), // Unique SKU
        'BC' . rand(100000000, 999999999), // Random barcode
        15,
        1
    ],
    [
        'Decorative Vase Set', 
        'Set of 3 ceramic vases in different sizes', 
        49.99, 
        69.99, 
        3, // category_id
        'DV-' . uniqid(), // Unique SKU
        'BC' . rand(100000000, 999999999), // Random barcode
        20,
        1
    ]
];

$stmt = $pdo->prepare("
    INSERT IGNORE INTO products 
    (name, description, price, compare_price, category_id, sku, barcode, stock_quantity, is_active)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($products as $product) {
    try {
        $stmt->execute($product);
    } catch (PDOException $e) {
        // If there's an error (like duplicate SKU), generate a new one and try again
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            $product[5] = substr($product[5], 0, 3) . '-' . uniqid(); // Regenerate SKU
            $product[6] = 'BC' . rand(100000000, 999999999); // Regenerate barcode
            $stmt->execute($product);
        } else {
            throw $e; // Re-throw if it's a different error
        }
    }
}

// Add product images
$productImages = [
    [1, 'wooden-coffee-table.jpg', 1],
    [2, 'floor-lamp.jpg', 1],
    [3, 'vase-set.jpg', 1]
];

$stmt = $pdo->prepare("
    INSERT IGNORE INTO product_images (product_id, image_url, is_primary)
    VALUES (?, ?, ?)");

foreach ($productImages as $image) {
    try {
        $stmt->execute($image);
    } catch (PDOException $e) {
        // Skip if there's an error with image insertion
        continue;
    }
}

echo "Sample data added successfully!<br>";
echo "<a href='/project/'>Go to Homepage</a> or <a href='/project/admin/'>Go to Admin Panel</a>";
?>
