<?php
require_once 'config/database.php';

try {
    // Sample product data
    $product = [
        'category_id' => 1, // Wall Decor
        'name' => 'Handcrafted Wooden Wall Art',
        'description' => 'Beautiful hand-carved wooden wall art featuring intricate designs, perfect for adding a rustic touch to any room.',
        'price' => 89.99,
        'image_url' => 'uploads/products/wooden_wall_art.jpg',
        'is_featured' => 1,
        'created_at' => date('Y-m-d H:i:s')
    ];

    // Prepare SQL statement
    $sql = "INSERT INTO products (category_id, name, description, price, image_url, is_featured, created_at) 
            VALUES (:category_id, :name, :description, :price, :image_url, :is_featured, :created_at)";
    
    $stmt = $pdo->prepare($sql);
    
    // Execute the statement
    if ($stmt->execute($product)) {
        $productId = $pdo->lastInsertId();
        echo "Product added successfully! Product ID: " . $productId . "<br>";
        echo "<a href='product.php?id=" . $productId . "'>View Product</a>";
    } else {
        echo "Error adding product";
    }
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
