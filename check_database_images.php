<?php
require_once 'config/database.php';

try {
    // Get all products with their image URLs
    $stmt = $pdo->query("SELECT product_id, name, image_url FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Product Images in Database</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Product Name</th><th>Image URL</th><th>Path Type</th><th>File Exists</th></tr>";
    
    foreach ($products as $product) {
        $image_url = $product['image_url'] ?? '';
        $path_type = '';
        $file_exists = 'No';
        $full_path = '';
        
        if (empty($image_url)) {
            $path_type = 'Empty';
        } else {
            // Check path type
            if (strpos($image_url, 'http') === 0) {
                $path_type = 'Absolute URL';
                $headers = @get_headers($image_url);
                $file_exists = ($headers && strpos($headers[0], '200')) ? 'Yes' : 'No';
            } else {
                // Handle relative paths
                $path_type = 'Relative Path';
                
                // Try different possible locations
                $possible_paths = [
                    $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($image_url, '/'),
                    $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/' . basename($image_url),
                    $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($image_url, '/')
                ];
                
                foreach ($possible_paths as $path) {
                    $path = str_replace('//', '/', $path);
                    if (file_exists($path) && is_file($path)) {
                        $file_exists = 'Yes';
                        $full_path = $path;
                        break;
                    }
                }
            }
        }
        
        echo "<tr>";
        echo "<td>" . htmlspecialchars($product['product_id']) . "</td>";
        echo "<td>" . htmlspecialchars($product['name']) . "</td>";
        echo "<td><small>" . htmlspecialchars($image_url) . "</small></td>";
        echo "<td>" . $path_type . "</td>";
        echo "<td>" . $file_exists . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Show database connection info (for debugging)
    echo "<h3>Database Connection Info</h3>";
    echo "<pre>";
    echo "Host: " . DB_HOST . "\n";
    echo "Database: " . DB_NAME . "\n";
    echo "Table: products\n";
    echo "</pre>";
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Database Error: " . $e->getMessage() . "</div>";
}
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    tr:hover { background-color: #f1f1f1; }
    small { color: #666; }
</style>
