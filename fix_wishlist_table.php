<?php
// Fix wishlist table with correct schema
require_once 'config/database.php';

echo "<h2>Fixing Wishlist Table</h2>";

try {
    // Drop the existing table if it exists
    $pdo->exec("DROP TABLE IF EXISTS wishlist");
    echo "<p>Dropped existing wishlist table (if it existed).</p>";
    
    // Create the wishlist table with correct schema
    $createTableSQL = "
    CREATE TABLE wishlist (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        product_id INT UNSIGNED NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
        UNIQUE KEY unique_wishlist (user_id, product_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $pdo->exec($createTableSQL);
    echo "<p>Successfully created wishlist table.</p>";
    
    // Verify the table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'wishlist'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Wishlist table verified and ready to use.</p>";
    } else {
        echo "<p style='color: red;'>Error: Wishlist table was not created.</p>";
    }
    
} catch(PDOException $e) {
    echo "<div style='color: red; padding: 10px; border: 1px solid #f00; margin: 10px 0;'>";
    echo "<h3>Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . print_r($pdo->errorInfo(), true) . "</pre>";
    echo "</div>";
}

echo "<p><a href='index.php' class='btn btn-primary'>Return to Home</a></p>";
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .success { color: green; }
    .error { color: red; }
</style>
