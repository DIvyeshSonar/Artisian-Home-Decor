<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';        // Default XAMPP username
$db_pass = '';            // Default XAMPP password is empty
$db_name = 'artisan_shop'; // You'll need to create this database

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    // Don't show database errors to users in production
    error_log("Database connection failed: " . $conn->connect_error);
    $db_connected = false;
} else {
    $db_connected = true;
    // Set charset to utf8mb4 for full Unicode support
    $conn->set_charset("utf8mb4");
}
?>
