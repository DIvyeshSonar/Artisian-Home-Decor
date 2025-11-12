<?php
session_start();
require_once 'config/database.php';
require_once 'includes/cart_functions.php';

header('Content-Type: application/json');

$response = [
    'success' => true,
    'count' => getCartCount()
];

echo json_encode($response);
