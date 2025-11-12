<?php
require_once 'config/database.php';

// Function to find the correct image path
function findImagePath($image_url) {
    if (empty($image_url)) return null;
    
    $possible_paths = [
        $image_url,
        ltrim($image_url, '/'),
        'assets/images/products/' . basename($image_url),
        '/project/assets/images/products/' . basename($image_url),
        'project/assets/images/products/' . basename($image_url)
    ];
    
    foreach ($possible_paths as $path) {
        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($path, '/');
        if (file_exists($full_path)) {
            return $path;
        }
    }
    
    return null;
}

// Get all products with images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($products)) {
    die("No products found with images in the database.");
}

echo "<h2>Fixing Image Paths</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Product</th><th>Current Path</th><th>Status</th><th>New Path</th></tr>";

$updated = 0;
foreach ($products as $product) {
    $current_path = $product['image_url'];
    $new_path = findImagePath($current_path);
    
    // If we couldn't find the image, use a placeholder
    if ($new_path === null) {
        $new_path = 'assets/images/placeholder.jpg';
        $status = "❌ Not found, using placeholder";
    } else {
        // Only update if the path is different
        if ($current_path !== $new_path) {
            $update = $pdo->prepare("UPDATE products SET image_url = ? WHERE product_id = ?");
            if ($update->execute([$new_path, $product['product_id']])) {
                $status = "✅ Updated";
                $updated++;
            } else {
                $status = "❌ Update failed";
            }
        } else {
            $status = "✔️ Path is correct";
        }
    }
    
    echo "<tr>";
    echo "<td>{$product['product_id']}</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($current_path) . "</td>";
    echo "<td>$status</td>";
    echo "<td>" . htmlspecialchars($new_path) . "</td>";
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
