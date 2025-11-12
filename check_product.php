<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config/database.php';

// Get product ID from URL or use 2 as default
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 2;

try {
    // Get product details
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        die("Product not found");
    }
    
    // List all files in the products directory
    $products_dir = __DIR__ . '/assets/images/products/';
    $image_files = [];
    if (is_dir($products_dir)) {
        $files = scandir($products_dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..' && !is_dir($products_dir . $file)) {
                $image_files[] = $file;
            }
        }
    }
    
    // Check if the image exists in the directory
    $image_url = $product['image_url'] ?? '';
    $image_exists = false;
    $full_image_path = '';
    
    if (!empty($image_url)) {
        $image_file = basename($image_url);
        $full_image_path = $products_dir . $image_file;
        $image_exists = file_exists($full_image_path) && is_readable($full_image_path);
    }
    
    // Try to find the image by product ID
    $found_images = [];
    foreach ($image_files as $file) {
        if (strpos($file, (string)$product_id) !== false) {
            $found_images[] = $file;
        }
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Image Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Product Image Check</h1>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Product Details</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>ID:</strong> <?php echo $product['product_id']; ?></p>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($product['name']); ?></p>
                        <p><strong>Image URL in DB:</strong> <?php echo htmlspecialchars($image_url); ?></p>
                        <p><strong>Image exists:</strong> 
                            <?php if ($image_exists): ?>
                                <span class="text-success">Yes (<?php echo htmlspecialchars($full_image_path); ?>)</span>
                            <?php else: ?>
                                <span class="text-danger">No</span>
                            <?php endif; ?>
                        </p>
                        
                        <h4 class="mt-4">Found Images for Product ID <?php echo $product_id; ?>:</h4>
                        <ul>
                            <?php foreach ($found_images as $img): ?>
                                <li>
                                    <?php echo htmlspecialchars($img); ?> 
                                    <a href="/project/assets/images/products/<?php echo urlencode($img); ?>" target="_blank">View</a>
                                </li>
                            <?php endforeach; ?>
                            <?php if (empty($found_images)): ?>
                                <li class="text-muted">No matching images found</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>All Images in Products Directory</h3>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                        <ul class="list-unstyled">
                            <?php foreach ($image_files as $file): ?>
                                <li class="mb-2">
                                    <div class="d-flex align-items-center">
                                        <a href="/project/assets/images/products/<?php echo urlencode($file); ?>" target="_blank" class="me-2">
                                            <?php echo htmlspecialchars($file); ?>
                                        </a>
                                        <span class="badge bg-secondary">
                                            <?php 
                                                $size = filesize($products_dir . $file);
                                                echo round($size / 1024, 1) . ' KB'; 
                                            ?>
                                        </span>
                                    </div>
                                    <img src="/project/assets/images/products/<?php echo urlencode($file); ?>" 
                                         style="max-width: 100px; max-height: 100px; object-fit: cover; border: 1px solid #ddd;"
                                         onerror="this.style.display='none'">
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
