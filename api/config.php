<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once __DIR__ . '/../config/database.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Helper function to send JSON response
function jsonResponse($data = null, $statusCode = 200, $message = '') {
    http_response_code($statusCode);
    echo json_encode([
        'status' => $statusCode >= 200 && $statusCode < 300 ? 'success' : 'error',
        'message' => $message,
        'data' => $data
    ]);
    exit();
}

// Get request data
function getRequestData() {
    $data = file_get_contents('php://input');
    return json_decode($data, true);
}

// Verify JWT token (you'll need to implement JWT)
function verifyToken() {
    $headers = getallheaders();
    $token = '';
    
    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
        }
    }
    
    if (empty($token)) {
        jsonResponse(null, 401, 'Authorization token is required');
    }
    
    // Verify token logic here (you'll need to implement JWT verification)
    // For now, we'll just return the token
    return $token;
}
?>
