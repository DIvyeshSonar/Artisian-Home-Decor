<?php
require_once 'config/database.php';

try {
    // Check if image_url column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'image_url'");
    $columnExists = $stmt->rowCount() > 0;
    
    if (!$columnExists) {
        // Add image_url column if it doesn't exist
        $pdo->exec("ALTER TABLE products ADD COLUMN image_url VARCHAR(255) DEFAULT NULL AFTER description");
        echo "Added image_url column to products table.\n";
    } else {
        echo "image_url column already exists in products table.\n";
    }
    
    echo "Products table structure is now up to date.\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}

echo "<p><a href='admin/products/'>Go to Products</a></p>";
?>
