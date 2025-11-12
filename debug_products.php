<?php
// Include database connection
require_once 'config/database.php';

// Get all products with their images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Output HTML with debugging information
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Images Debug</title>
    <style>
        .product {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px;
            float: left;
            width: 300px;
        }
        .image-container {
            height: 200px;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        .image-container img {
            max-width: 100%;
            max-height: 100%;
        }
        .debug-info {
            font-family: monospace;
            font-size: 12px;
            background: #f0f0f0;
            padding: 5px;
            margin-top: 5px;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <h1>Product Images Debug</h1>
    <p>This page shows all products and their associated images with debug information.</p>
    
    <?php foreach ($products as $product): ?>
        <div class="product">
            <h3><?php echo htmlspecialchars($product['name']); ?> (ID: <?php echo $product['product_id']; ?>)</h3>
            <div class="image-container">
                <?php
                $image_path = $product['image_url'];
                $full_path = $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($image_path, '/');
                $exists = file_exists($full_path);
                
                // Try to find the image in common locations
                $found_path = null;
                $locations = [
                    $full_path,
                    $_SERVER['DOCUMENT_ROOT'] . '/project/uploads/products/' . basename($image_path),
                    $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/' . basename($image_path),
                    $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/' . basename($image_path)
                ];
                
                foreach ($locations as $loc) {
                    if (file_exists($loc)) {
                        $found_path = $loc;
                        $exists = true;
                        break;
                    }
                }
                
                if ($exists && $found_path) {
                    $web_path = str_replace($_SERVER['DOCUMENT_ROOT'], '', $found_path);
                    echo '<img src="' . htmlspecialchars($web_path) . '" alt="' . htmlspecialchars($product['name']) . '">';
                } else {
                    echo '<div style="color:red;text-align:center;">Image not found</div>';
                }
                ?>
            </div>
            <div class="debug-info">
                <strong>Database path:</strong> <?php echo htmlspecialchars($product['image_url']); ?><br>
                <strong>Full path:</strong> <?php echo htmlspecialchars($full_path); ?><br>
                <strong>Exists:</strong> <?php echo $exists ? 'Yes' : 'No'; ?><br>
                <?php if ($exists && $found_path): ?>
                <strong>Found at:</strong> <?php echo htmlspecialchars($found_path); ?><br>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</body>
</html>
