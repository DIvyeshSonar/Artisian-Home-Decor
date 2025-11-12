<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config/database.php';

// Function to check if file exists with multiple possible paths
function findImage($image_path) {
    $possible_paths = [
        $image_path,
        ltrim($image_path, '/'),
        'assets/images/' . basename($image_path),
        'assets/images/products/' . basename($image_path),
        'images/' . basename($image_path),
        'uploads/' . basename($image_path),
        __DIR__ . '/' . ltrim($image_path, '/'),
        __DIR__ . '/assets/images/' . basename($image_path),
        __DIR__ . '/assets/images/products/' . basename($image_path),
    ];
    
    foreach ($possible_paths as $path) {
        if (file_exists($path)) {
            return [
                'found' => true,
                'path' => $path,
                'web_path' => str_replace('\\', '/', str_replace(realpath($_SERVER['DOCUMENT_ROOT']), '', realpath($path)))
            ];
        }
    }
    
    return ['found' => false, 'path' => $image_path];
}

// Get all products with their images
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Debugger</title>
    <link href="/project/assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .image-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .image-container img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .card {
            margin-bottom: 30px;
            height: 100%;
        }
        .card-body {
            padding: 15px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">Product Images Debugger</h1>
        <div class="row">
            <?php foreach ($products as $product): 
                $image_info = findImage($product['image_url']);
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text">
                                <strong>Product ID:</strong> <?= $product['product_id'] ?><br>
                                <strong>Original Path:</strong> <?= htmlspecialchars($product['image_url']) ?><br>
                                <strong>Status:</strong> 
                                <?php if ($image_info['found']): ?>
                                    <span class="text-success">Found</span>
                                <?php else: ?>
                                    <span class="text-danger">Not Found</span>
                                <?php endif; ?>
                                <?php if (isset($image_info['web_path'])): ?>
                                    <br><strong>Resolved Path:</strong> <?= htmlspecialchars($image_info['web_path']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="image-container">
                            <?php if ($image_info['found']): ?>
                                <img src="<?= $image_info['web_path'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid">
                            <?php else: ?>
                                <div class="text-center text-muted">
                                    <i class="fas fa-image fa-4x mb-2 d-block"></i>
                                    Image not found
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="/project/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
