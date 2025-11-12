<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Check if user is logged in and is admin
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

// Redirect to login if not logged in
function require_login() {
    if (!is_logged_in()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

// Login function with database verification
function login($username, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT user_id, username, password, is_admin FROM users WHERE username = ? AND is_admin = 1 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = (bool)$user['is_admin'];
            
            // Regenerate session ID for security
            session_regenerate_id(true);
            
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log('Login error: ' . $e->getMessage());
        return false;
    }
}

// Logout function
function logout() {
    // Unset all session variables
    $_SESSION = array();
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header('Location: login.php');
    exit;
}

// Check if user is trying to access login page while already logged in
if (basename($_SERVER['PHP_SELF']) === 'login.php' && is_logged_in()) {
    header('Location: index.php');
    exit;
}

// Require login for all admin pages except login.php and setup
$allowed_pages = ['login.php', 'setup-admin.php', 'test-db.php'];
if (!in_array(basename($_SERVER['PHP_SELF']), $allowed_pages)) {
    require_login();
}
