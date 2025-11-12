<?php
session_start();
require_once 'config/database.php';
require_once 'includes/cart_functions.php';

// Get cart items with product details
$cartItems = getCartItems($pdo);
$cartCount = getCartCount();
$subtotal = 0;

// Calculate subtotal
foreach ($cartItems as $item) {
    $subtotal += $item['total'];
}
?>

<?php if (empty($cartItems)): ?>
    <div class="dropdown-item text-center py-3">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-2"></i>
        <p class="mb-0">Your cart is empty</p>
    </div>
<?php else: ?>
    <div class="dropdown-header">
        <div class="d-flex justify-content-between align-items-center">
            <span>Your Cart (<?php echo $cartCount; ?>)</span>
            <a href="cart.php" class="text-primary small">View All</a>
        </div>
    </div>
    
    <div class="dropdown-divider"></div>
    
    <div class="dropdown-cart-items" style="max-height: 300px; overflow-y: auto;">
        <?php foreach ($cartItems as $item): ?>
            <div class="dropdown-item py-2">
                <div class="d-flex align-items-center">
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                         class="rounded me-2" 
                         style="width: 50px; height: 50px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                        <small class="text-muted">
                            <?php echo $item['quantity']; ?> x $<?php echo number_format($item['price'], 2); ?>
                        </small>
                    </div>
                    <div class="ms-2">
                        <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                           class="text-danger" 
                           onclick="return confirm('Remove this item from cart?')">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="dropdown-divider my-0"></div>
        <?php endforeach; ?>
    </div>
    
    <div class="dropdown-footer p-3">
        <div class="d-flex justify-content-between mb-2">
            <span>Subtotal:</span>
            <strong>$<?php echo number_format($subtotal, 2); ?></strong>
        </div>
        <div class="d-grid gap-2">
            <a href="cart.php" class="btn btn-primary btn-sm">View Cart</a>
            <a href="checkout.php" class="btn btn-success btn-sm">Checkout</a>
        </div>
    </div>
<?php endif; ?>
