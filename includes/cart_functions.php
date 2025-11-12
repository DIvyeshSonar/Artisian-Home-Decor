<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Add a product to the shopping cart
 * 
 * @param int $productId The ID of the product to add
 * @param int $quantity The quantity to add
 * @return bool True on success, false on failure
 */
function addToCart($productId, $quantity = 1) {
    // Initialize cart if not exists or not an array
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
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
    
    return true;
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['product_id'] == $productId) {
                unset($_SESSION['cart'][$key]);
                // Re-index array to prevent issues
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                return true;
            }
        }
    }
    return false;
}

function getCartItems($pdo) {
    $cartItems = [];
    
    if (empty($_SESSION['cart'])) {
        return $cartItems;
    }
    
    $productIds = array_column($_SESSION['cart'], 'product_id');
    $placeholders = rtrim(str_repeat('?,', count($productIds)), ',');
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($productIds);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Create a map of product_id => product
        $productMap = [];
        foreach ($products as $product) {
            $productMap[$product['id']] = $product;
        }
        
        // Combine cart items with product data
        foreach ($_SESSION['cart'] as $cartItem) {
            $productId = $cartItem['product_id'];
            if (isset($productMap[$productId])) {
                $product = $productMap[$productId];
                $cartItems[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => !empty($product['image_url']) ? $product['image_url'] : 'assets/images/placeholder.jpg',
                    'quantity' => $cartItem['quantity'],
                    'total' => $product['price'] * $cartItem['quantity']
                ];
            }
        }
    } catch (PDOException $e) {
        error_log("Error getting cart items: " . $e->getMessage());
    }
    
    return $cartItems;
}

/**
 * Get the total number of items in the cart
 * 
 * @return int Total number of items in the cart
 */
function getCartCount() {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity']) && is_numeric($item['quantity'])) {
            $count += (int)$item['quantity'];
        }
    }
    
    return $count;
}

function getCartTotal($pdo) {
    $total = 0;
    $cartItems = getCartItems($pdo);
    
    foreach ($cartItems as $item) {
        $total += $item['total'];
    }
    
    return $total;
}
?>
