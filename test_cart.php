<?php
session_start();
require_once 'config/database.php';
require_once 'includes/cart_functions.php';

// Test product data - replace with actual product IDs from your database
$testProducts = [
    ['id' => 1, 'name' => 'Test Product 1', 'price' => 19.99],
    ['id' => 2, 'name' => 'Test Product 2', 'price' => 29.99]
];

// Add test products to database if they don't exist
try {
    $stmt = $pdo->query("SELECT id FROM products WHERE id IN (1,2)");
    $existingIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($testProducts as $product) {
        if (!in_array($product['id'], $existingIds)) {
            $stmt = $pdo->prepare("INSERT INTO products (id, name, price, description, quantity) VALUES (?, ?, ?, 'Test product', 10)");
            $stmt->execute([$product['id'], $product['name'], $product['price']]);
        }
    }
} catch (PDOException $e) {
    die("Error setting up test products: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Test Shopping Cart</h1>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <h3>Test Products</h3>
                <?php foreach ($testProducts as $product): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text">$<?= number_format($product['price'], 2) ?></p>
                            <form method="post" action="cart.php" class="d-inline">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="number" name="quantity" value="1" min="1" class="form-control d-inline-block" style="width: 80px;">
                                <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="col-md-6">
                <h3>Cart Contents</h3>
                <?php
                // Get cart items
                $cartItems = getCartItems($pdo);
                
                if (empty($cartItems)) {
                    echo '<div class="alert alert-info">Your cart is empty</div>';
                } else {
                    echo '<ul class="list-group">';
                    foreach ($cartItems as $item) {
                        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                        echo htmlspecialchars($item['name']) . ' x ' . $item['quantity'];
                        echo ' <span class="badge bg-primary rounded-pill">$' . number_format($item['total'], 2) . '</span>';
                        echo '</li>';
                    }
                    echo '</ul>';
                    
                    $total = getCartTotal($pdo);
                    echo '<div class="mt-3"><strong>Total: $' . number_format($total, 2) . '</strong></div>';
                    
                    if (!empty($cartItems)) {
                        echo '<a href="cart.php" class="btn btn-success mt-3">View Full Cart</a>';
                    }
                }
                ?>
                
                <div class="mt-4">
                    <h4>Debug Info</h4>
                    <pre>Session: <?= print_r($_SESSION, true) ?></pre>
                    <pre>Cart Items: <?= print_r($cartItems, true) ?></pre>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
