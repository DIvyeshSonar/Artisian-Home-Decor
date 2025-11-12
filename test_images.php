<?php
require_once 'config/database.php';

echo "<h2>Testing Product Images</h2>";

// Get first 5 products with images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL LIMIT 5");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($products)) {
    die("No products found with images in the database.");
}

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Product</th><th>Stored Path</th><th>Test Image</th><th>File Exists</th></tr>";

foreach ($products as $product) {
    $image_path = $product['image_url'];
    $test_paths = [
        $image_path,
        '/project/' . ltrim($image_path, '/'),
        '/project/assets/images/products/' . basename($image_path),
        'assets/images/products/' . basename($image_path)
    ];
    
    $found = false;
    $found_path = '';
    
    foreach ($test_paths as $path) {
        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($path, '/');
        if (file_exists($full_path)) {
            $found = true;
            $found_path = $path;
            break;
        }
    }
    
    echo "<tr>";
    echo "<td>{$product['product_id']}</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($image_path) . "</td>";
    
    if ($found) {
        $web_path = '/' . ltrim($found_path, '/');
        echo "<td><img src='$web_path' style='max-height: 100px;' onerror='this.onerror=null; this.src=\"/project/assets/images/placeholder.jpg\"'></td>";
        echo "<td>✅ Found at: " . htmlspecialchars($found_path) . "</td>";
    } else {
        echo "<td>❌ Not found</td>";
        echo "<td>Tried paths:<br>" . implode("<br>", array_map('htmlspecialchars', $test_paths)) . "</td>";
    }
    
    echo "</tr>";
}

echo "</table>";

// Show server information
echo "<h3>Server Information</h3>";
echo "<pre>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "Current Directory: " . __DIR__ . "\n";

echo "\nChecking products directory...\n";
$products_dir = $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/';
if (is_dir($products_dir)) {
    $files = scandir($products_dir);
    echo "Found " . (count($files) - 2) . " files in products directory\n";
    echo "Sample files: " . implode(", ", array_slice($files, 0, 5)) . "...";
} else {
    echo "Products directory not found at: $products_dir";
}

echo "</pre>";
?>
