<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config/database.php';

try {
    // Check if tables exist
    $tables = [
        'products' => false,
        'categories' => false,
        'product_images' => false
    ];
    
    foreach ($tables as $table => &$exists) {
        try {
            $result = $pdo->query("SHOW TABLES LIKE '$table'");
            $exists = $result->rowCount() > 0;
        } catch (PDOException $e) {
            $exists = false;
        }
    }
    
    // Get product count
    $productCount = 0;
    if ($tables['products']) {
        $stmt = $pdo->query('SELECT COUNT(*) as count FROM products');
        $productCount = $stmt->fetch()['count'];
    }
    
    // Get sample products
    $sampleProducts = [];
    if ($tables['products']) {
        $stmt = $pdo->query('SELECT p.*, c.name as category_name, 
                           (SELECT image_url FROM product_images WHERE product_id = p.product_id AND is_primary = 1 LIMIT 1) as image_url 
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.category_id 
                           LIMIT 3');
        $sampleProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
} catch (PDOException $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Check</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        .success { color: green; }
        .error { color: red; }
        .info { background: #f4f4f4; padding: 10px; margin: 10px 0; border-left: 4px solid #ccc; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Database Connection Check</h1>
    
    <div class="info">
        <h3>Database Connection:</h3>
        <?php if (isset($pdo)): ?>
            <p class="success">✓ Successfully connected to database: <?php echo DB_NAME; ?></p>
        <?php else: ?>
            <p class="error">✗ Failed to connect to database</p>
        <?php endif; ?>
    </div>
    
    <div class="info">
        <h3>Tables Status:</h3>
        <ul>
            <?php foreach ($tables as $table => $exists): ?>
                <li><?php echo $table; ?>: 
                    <?php if ($exists): ?>
                        <span class="success">✓ Exists</span>
                    <?php else: ?>
                        <span class="error">✗ Missing</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <div class="info">
        <h3>Products:</h3>
        <?php if (isset($error)): ?>
            <p class="error">Error: <?php echo htmlspecialchars($error); ?></p>
        <?php elseif ($productCount > 0): ?>
            <p>Total products: <?php echo $productCount; ?></p>
            
            <h4>Sample Products:</h4>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                </tr>
                <?php foreach ($sampleProducts as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['product_id']); ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                        <td><?php echo $product['stock_quantity']; ?></td>
                        <td>
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" style="max-width: 50px; max-height: 50px;">
                            <?php else: ?>
                                No image
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="error">No products found in the database.</p>
        <?php endif; ?>
    </div>
    
    <div class="info">
        <h3>Next Steps:</h3>
        <?php if (!$tables['products'] || $productCount === 0): ?>
            <p>1. Run the database setup script: <a href="setup_database.php" target="_blank">setup_database.php</a></p>
        <?php endif; ?>
        <p>2. Check the main page: <a href="index.php" target="_blank">View Website</a></p>
        <p>3. Check the admin panel: <a href="admin/" target="_blank">Admin Panel</a></p>
    </div>
</body>
</html>
