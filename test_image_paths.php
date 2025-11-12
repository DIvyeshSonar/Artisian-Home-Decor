<?php
require_once 'config/database.php';

// Get all products with images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL LIMIT 5");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Testing Image Paths</h2>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Product</th><th>Stored Path</th><th>Test Image</th><th>File Info</th></tr>";

foreach ($products as $product) {
    $image_path = $product['image_url'];
    
    // Try different possible paths
    $test_paths = [
        $image_path,
        ltrim($image_path, '/'),
        'assets/images/products/' . basename($image_path),
        '/project/assets/images/products/' . basename($image_path),
        'project/assets/images/products/' . basename($image_path),
        $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($image_path, '/')
    ];
    
    echo "<tr>";
    echo "<td>" . $product['product_id'] . "</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($image_path) . "</td>";
    
    $found = false;
    foreach ($test_paths as $path) {
        $full_path = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($path, '/'));
        $web_path = '/' . ltrim($path, '/');
        
        if (file_exists($full_path)) {
            echo "<td><img src='$web_path' style='max-height: 100px;' onerror='this.onerror=null; this.src=\"/project/assets/images/placeholder.jpg\"'></td>";
            echo "<td>✅ Found at: " . htmlspecialchars($path) . "<br>";
            echo "Full path: " . htmlspecialchars($full_path) . "<br>";
            echo "Web path: " . htmlspecialchars($web_path) . "</td>";
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        echo "<td>❌ Not found</td>";
        echo "<td><pre>" . htmlspecialchars(print_r($test_paths, true)) . "</pre></td>";
    }
    
    echo "</tr>";
}

echo "</table>";

// Check directory permissions
$products_dir = $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/';
echo "<h3>Directory Check</h3>";
echo "<p>Checking: " . htmlspecialchars($products_dir) . "</p>";

if (is_dir($products_dir)) {
    echo "<p>✅ Directory exists</p>";
    echo "<p>Is readable: " . (is_readable($products_dir) ? '✅ Yes' : '❌ No') . "</p>";
    
    $files = scandir($products_dir);
    echo "<p>Found " . (count($files) - 2) . " files in directory</p>";
    
    // Show first 5 files
    echo "<h4>Sample files:</h4><ul>";
    $count = 0;
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $full_path = $products_dir . $file;
            echo "<li>" . htmlspecialchars($file) . " - " . 
                 (is_readable($full_path) ? '✅ Readable' : '❌ Not readable') . 
                 "</li>";
            $count++;
            if ($count >= 5) break;
        }
    }
    echo "</ul>";
} else {
    echo "<p>❌ Directory does not exist or is not accessible</p>";
}
?>
