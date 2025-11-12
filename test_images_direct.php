<?php
// Get all product images from the database
require_once 'config/database.php';
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products WHERE image_url IS NOT NULL LIMIT 5");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Image Test</title>
    <style>
        .image-container {
            margin: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: inline-block;
            text-align: center;
        }
        .image-container img {
            max-width: 200px;
            max-height: 200px;
            border: 1px solid #eee;
        }
        .path-info {
            font-family: monospace;
            background: #f5f5f5;
            padding: 5px;
            margin: 5px 0;
            font-size: 12px;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <h1>Direct Image Test</h1>
    <p>This page tests image loading with direct paths.</p>
    
    <h2>Test 1: Direct Image Links</h2>
    <?php foreach ($products as $product): 
        $direct_path = '/project/' . ltrim($product['image_url'], '/');
    ?>
    <div class="image-container">
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <div class="path-info">Path: <?php echo htmlspecialchars($direct_path); ?></div>
        <img src="<?php echo htmlspecialchars($direct_path); ?>" 
             alt="<?php echo htmlspecialchars($product['name']); ?>"
             onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg';">
        <div><a href="<?php echo htmlspecialchars($direct_path); ?>" target="_blank">Open in new tab</a></div>
    </div>
    <?php endforeach; ?>
    
    <h2>Test 2: Hardcoded Paths</h2>
    <div class="image-container">
        <h3>Test Image 1</h3>
        <div class="path-info">Path: /project/assets/images/products/product_6911f113b7296.jpg</div>
        <img src="/project/assets/images/products/product_6911f113b7296.jpg" 
             alt="Test Image 1"
             onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg';">
        <div><a href="/project/assets/images/products/product_6911f113b7296.jpg" target="_blank">Open in new tab</a></div>
    </div>
    
    <div class="image-container">
        <h3>Test Image 2</h3>
        <div class="path-info">Path: /project/assets/images/products/product_6911f0c2d0f0f.jpg</div>
        <img src="/project/assets/images/products/product_6911f0c2d0f0f.jpg" 
             alt="Test Image 2"
             onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg';">
        <div><a href="/project/assets/images/products/product_6911f0c2d0f0f.jpg" target="_blank">Open in new tab</a></div>
    </div>
    
    <h2>Test 3: Placeholder Image</h2>
    <div class="image-container">
        <h3>Placeholder</h3>
        <div class="path-info">Path: /project/assets/images/placeholder.jpg</div>
        <img src="/project/assets/images/placeholder.jpg" 
             alt="Placeholder Image">
        <div><a href="/project/assets/images/placeholder.jpg" target="_blank">Open in new tab</a></div>
    </div>
    
    <h2>Debug Information</h2>
    <div class="path-info">
        Document Root: <?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT']); ?>
    </div>
</body>
</html>
