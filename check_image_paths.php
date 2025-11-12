<?php
require_once 'config/database.php';

// Get all products with their image paths
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h1>Product Image Paths</h1>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Name</th><th>Image Path</th><th>Exists</th><th>Preview</th></tr>";

foreach ($products as $product) {
    $image_path = $product['image_url'];
    $full_path = $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($image_path, '/');
    $full_path = str_replace('//', '/', $full_path);
    $exists = file_exists($full_path) ? 'Yes' : 'No';
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($product['product_id']) . "</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($image_path) . "</td>";
    echo "<td>" . $exists . "</td>";
    echo "<td>";
    if ($exists === 'Yes') {
        $web_path = '/' . ltrim($image_path, '/');
        echo "<img src='$web_path' style='max-width: 100px; max-height: 100px;'>";
    } else {
        echo "Not found";
    }
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>Document Root:</h2>";
echo "<pre>" . htmlspecialchars($_SERVER['DOCUMENT_ROOT']) . "</pre>";

echo "<h2>Project Root:</h2>";
echo "<pre>" . htmlspecialchars($_SERVER['DOCUMENT_ROOT'] . '/project/') . "</pre>";

echo "<h2>Images Directory:</h2>";
echo "<pre>" . htmlspecialchars($_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/') . "</pre>";

// List all files in the products directory
$image_dir = $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/';
if (is_dir($image_dir)) {
    echo "<h2>Files in products directory:</h2>";
    $files = scandir($image_dir);
    echo "<ul>";
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "<li>" . htmlspecialchars($file) . "</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p>Products directory not found: " . htmlspecialchars($image_dir) . "</p>";
}
?>
