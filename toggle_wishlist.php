<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => '',
    'action' => '',
    'redirect' => ''
];

try {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $response['redirect'] = 'login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']);
        throw new Exception('Please log in to manage your wishlist');
    }

    // Validate input
    if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
        throw new Exception('Invalid product ID');
    }

    $userId = $_SESSION['user_id'];
    $productId = (int)$_POST['product_id'];

    // Check if product exists
    $stmt = $pdo->prepare("SELECT product_id FROM products WHERE product_id = ?");
    $stmt->execute([$productId]);
    if (!$stmt->fetch()) {
        throw new Exception('Product not found');
    }

    // Check if product is already in wishlist
    $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    
    if ($stmt->fetch()) {
        // Remove from wishlist
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $response['action'] = 'removed';
    } else {
        // Add to wishlist
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$userId, $productId]);
        $response['action'] = 'added';
    }

    $response['success'] = true;
    $response['message'] = 'Wishlist updated successfully';

} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Database error: ' . $e->getMessage();
} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
