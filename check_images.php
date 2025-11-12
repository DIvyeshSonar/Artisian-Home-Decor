<?php
require_once 'config/database.php';

// Get all products with their image paths
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Product Images Diagnostic</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Product Name</th><th>Stored Path</th><th>File Exists</th><th>Image</th></tr>";

foreach ($products as $product) {
    $image_path = $product['image_url'];
    
    // Try different possible paths
    $possible_paths = [
        $image_path,
        ltrim($image_path, '/'),
        'assets/images/products/' . basename($image_path),
        '/project/' . ltrim($image_path, '/'),
        'project/' . ltrim($image_path, '/')
    ];
    
    $found = false;
    $found_path = '';
    
    foreach ($possible_paths as $path) {
        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($path, '/');
        if (file_exists($full_path)) {
            $found = true;
            $found_path = $path;
            break;
        }
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($product['product_id']) . "</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($image_path) . "</td>";
    echo "<td>" . ($found ? '✅' : '❌') . " " . htmlspecialchars($found_path) . "</td>";
    
    if ($found) {
        $web_path = '/' . ltrim($found_path, '/');
        echo "<td><img src='" . htmlspecialchars($web_path) . "' style='max-height: 50px;' onerror='this.onerror=null; this.src=\"/project/assets/images/placeholder.jpg\"'></td>";
    } else {
        echo "<td>Not found</td>";
    }
    
    echo "</tr>";
}

echo "</table>";
?>
