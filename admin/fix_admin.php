<?php
require_once __DIR__ . '/../config/database.php';

// Default admin credentials
$username = 'admin';
$password = 'Admin@1234';
$email = 'admin@artisanhomedecor.com';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password = ?, email = ?, is_admin = 1 WHERE username = ?");
        $stmt->execute([$hashedPassword, $email, $username]);
        echo "Admin user updated successfully!\n";
    } else {
        // Create new admin
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, is_admin) VALUES (?, ?, ?, 1)");
        $stmt->execute([$username, $hashedPassword, $email]);
        echo "Admin user created successfully!\n";
    }
    
    echo "You can now login with:\n";
    echo "Username: admin\n";
    echo "Password: Admin@1234\n";
    echo "\nPlease change this password after first login.\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
