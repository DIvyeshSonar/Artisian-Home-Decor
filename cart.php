<?php
session_start();
require_once 'config/database.php';
require_once 'includes/cart_functions.php';

// Handle add to cart action
if (isset($_POST['add_to_cart']) && isset($_POST['product_id'])) {
    $productId = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check if product already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $productId) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    // If not found, add new item
    if (!$found) {
        $_SESSION['cart'][] = [
            'product_id' => $productId,
            'quantity' => $quantity
        ];
    }
    
    // Set success message
    $_SESSION['success'] = 'Product added to cart successfully!';
    
    // Redirect back to previous page or cart page
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
    header('Location: ' . $redirect);
    exit();
}

// Handle update cart action
if (isset($_POST['update_cart']) && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $quantity) {
        $id = (int)$id;
        $quantity = max(0, (int)$quantity);
        
        if ($quantity > 0) {
            // Update quantity
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['product_id'] === $id) {
                    $item['quantity'] = $quantity;
                    break;
                }
            }
        } else {
            // Remove item if quantity is 0
            removeFromCart($id);
        }
    }
    
    // Redirect to prevent form resubmission
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Handle remove item action
if (isset($_GET['remove'])) {
    $productId = (int)$_GET['remove'];
    removeFromCart($productId);
    
    // Redirect to prevent duplicate removals
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit();
}

// Get cart items with product details
$cartItems = getCartItems($pdo);

// Debug: Log cart items
error_log('Cart items: ' . print_r($cartItems, true));

// Calculate cart totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['total'];
}

// Calculate shipping (example: $5.99 flat rate)
$shipping = $subtotal > 0 ? 5.99 : 0;
$total = $subtotal + $shipping;

$pageTitle = 'Shopping Cart';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Shopping Cart</h1>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (empty($cartItems)): ?>
                <div class="alert alert-info">
                    Your shopping cart is empty. <a href="products.php" class="alert-link">Continue shopping</a>.
                </div>
            <?php endif; ?>
            
            <?php if (empty($cartItems)): ?>
                <div class="alert alert-info">
                    Your cart is empty. <a href="/project/shop.php" class="alert-link">Continue shopping</a>
                </div>
            <?php else: ?>
                <form method="post" action="cart.php">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="/project/<?= htmlspecialchars($item['image']) ?>" 
                                                     alt="<?= htmlspecialchars($item['name']) ?>" 
                                                     style="width: 80px; height: 80px; object-fit: cover;" class="me-3">
                                                <div>
                                                    <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                                    <?php if (isset($item['stock']) && $item['quantity'] > $item['stock']): ?>
                                                        <div class="text-danger small">Only <?= $item['stock'] ?> available</div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>$<?= number_format($item['price'], 2) ?></td>
                                        <td>
                                            <input type="number" 
                                                   name="quantities[<?= $item['id'] ?>]" 
                                                   value="<?= $item['quantity'] ?>" 
                                                   min="1" 
                                                   <?php if (isset($item['stock']) && is_numeric($item['stock'])): ?>
                                                   max="<?= $item['stock'] ?>" 
                                                   <?php endif; ?>
                                                   class="form-control" 
                                                   style="width: 80px;">
                                        </td>
                                        <td>$<?= number_format($item['total'], 2) ?></td>
                                        <td>
                                            <a href="?remove=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger">
                                                <i class="far fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-end">
                                        <a href="/project/shop.php" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-arrow-left me-1"></i> Continue Shopping
                                        </a>
                                        <button type="submit" name="update_cart" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-sync-alt me-1"></i> Update Cart
                                        </button>
                                        <a href="/project/checkout.php" class="btn btn-primary">
                                            Proceed to Checkout <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </form>

                <div class="row justify-content-end mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Order Summary</h5>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>$<?= number_format($subtotal, 2) ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span>$<?= number_format($shipping, 2) ?></span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total:</span>
                                    <span>$<?= number_format($total, 2) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
