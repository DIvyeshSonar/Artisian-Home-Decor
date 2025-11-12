<?php
require_once 'config/database.php';

echo "<h2>Updating Image Paths in Database</h2>";

// Get all products with images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($products)) {
    die("No products found with images in the database.");
}

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Product</th><th>Old Path</th><th>New Path</th><th>Status</th></tr>";

$updated = 0;
foreach ($products as $product) {
    $old_path = $product['image_url'];
    $filename = basename($old_path);
    $new_path = 'assets/images/products/' . $filename;
    
    // Update the path in the database
    $update = $pdo->prepare("UPDATE products SET image_url = ? WHERE product_id = ?");
    $result = $update->execute([$new_path, $product['product_id']]);
    
    $status = $result ? "✅ Updated" : "❌ Failed";
    if ($result) $updated++;
    
    echo "<tr>";
    echo "<td>{$product['product_id']}</td>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>" . htmlspecialchars($old_path) . "</td>";
    echo "<td>" . htmlspecialchars($new_path) . "</td>";
    echo "<td>$status</td>";
    echo "</tr>";
}

echo "</table>";
echo "<h3>Update Complete</h3>";
echo "Updated $updated out of " . count($products) . " product image paths.";
?>
