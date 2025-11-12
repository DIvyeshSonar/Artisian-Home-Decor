<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set content type to JSON
header('Content-Type: application/json');

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'cartCount' => 0
];

try {
    // Include required files
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/includes/cart_functions.php';

    // Check if required data is present
    if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
        throw new Exception('Invalid product ID');
    }

    // Get and validate input
    $productId = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

    // Initialize cart in session if not exists
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add to cart
    if (addToCart($productId, $quantity)) {
        $response['success'] = true;
        $response['message'] = 'Product added to cart successfully';
        $response['cartCount'] = getCartCount();
    } else {
        throw new Exception('Failed to add product to cart');
    }
} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
    
    // Log the error
    error_log('Cart Error: ' . $e->getMessage());
    error_log('Stack Trace: ' . $e->getTraceAsString());
}

// Ensure we're sending valid JSON
header_remove('X-Powered-By');
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// Terminate the script to prevent any accidental output
exit();
