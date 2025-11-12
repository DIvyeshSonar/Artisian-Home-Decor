<?php
require_once 'config/database.php';

try {
    // First, drop the existing table if it exists
    $pdo->exec("DROP TABLE IF EXISTS wishlist");
    
    $sql = "CREATE TABLE IF NOT EXISTS wishlist (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        product_id INT UNSIGNED NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
        UNIQUE KEY unique_wishlist (user_id, product_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($sql);
    echo "Wishlist table created successfully!<br>";
    
    // Verify the table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'wishlist'");
    if ($stmt->rowCount() > 0) {
        echo "Wishlist table verified and ready to use.";
    } else {
        echo "Error: Wishlist table was not created.";
    }
    
} catch(PDOException $e) {
    die("Error creating wishlist table: " . $e->getMessage());
}

echo "<p><a href='index.php'>Return to Home</a></p>";
?>
