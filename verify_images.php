<?php
require_once 'config/database.php';

echo "<h2>Verifying and Fixing Image Paths</h2>";

// Get all products with images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($products)) {
    die("No products found with images in the database.");
}

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Product</th><th>Current Path</th><th>Status</th><th>New Path</th></tr>";

$updated = 0;
foreach ($products as $product) {
    $current_path = $product['image_url'];
    $filename = basename($current_path);
    $new_path = 'assets/images/products/' . $filename;
    $full_path = $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($new_path, '/');
    
    $status = '';
    $action = '';
    
    if (file_exists($full_path)) {
        $status = "✅ Exists";
        if ($current_path !== $new_path) {
            // Update the path in the database
            $update = $pdo->prepare("UPDATE products SET image_url = ? WHERE product_id = ?");
            if ($update->execute([$new_path, $product['product_id']])) {
                $action = "🔄 Updated to: $new_path";
                $updated++;
            } else {
                $action = "❌ Failed to update";
            }
        } else {
            $action = "✔️ Path is correct";
        }
    } else {
        $status = "❌ Not found";
        $action = "File not found: " . htmlspecialchars($filename);
    }
    
    echo "<tr>";
    echo "<td>{$product['product_id']}</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($current_path) . "</td>";
    echo "<td>$status</td>";
    echo "<td>$action</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Summary</h3>";
echo "Total products with images: " . count($products) . "<br>";
echo "Images paths updated: $updated<br>";

// Show sample of files in products directory
$products_dir = $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/';
if (is_dir($products_dir)) {
    $files = array_diff(scandir($products_dir), ['.', '..']);
    echo "<h3>Files in products directory:</h3>";
    echo "<pre>" . implode("\n", array_slice($files, 0, 20)) . (count($files) > 20 ? "\n...and " . (count($files) - 20) . " more" : "") . "</pre>";
} else {
    echo "<div style='color:red;'>Products directory not found at: " . htmlspecialchars($products_dir) . "</div>";
}
?>
