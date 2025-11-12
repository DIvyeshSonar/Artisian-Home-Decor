<?php
// admin/setup-admin.php
require_once '../config/database.php';

// Check if users table exists, if not create it
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            is_admin TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
} catch (PDOException $e) {
    die("Error creating users table: " . $e->getMessage());
}

// Default admin credentials
$username = 'admin';
$password = 'Admin@1234'; // Strong password with uppercase, lowercase, number and special char
$email = 'admin@artisanhomedecor.com';

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert admin user
try {
    // First, check if admin user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        // Update existing admin user
        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = ?, email = ?, is_admin = 1 
            WHERE username = ?
        
```php
        ");
        $stmt->execute([$hashedPassword, $email, $username]);
        $message = "Admin user updated successfully!";
    } else {
        // Insert new admin user
        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, email, is_admin) 
            VALUES (?, ?, ?, 1)
        
```php
        ");
        $stmt->execute([$username, $hashedPassword, $email]);
        $message = "Admin user created successfully!";
    }
    
    // Display success message
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Admin Setup - Artisan Home Decor</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">'
        <style>
            body { padding: 20px; }
            .success-box { 
                max-width: 600px; 
                margin: 50px auto; 
                padding: 20px; 
                border: 1px solid #198754;
                border-radius: 5px;
                background-color: #f8fff9;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='success-box'>
                <h2 class='text-success'>Setup Complete!</h2>
                <p>$message</p>
                <div class='alert alert-info'>
                    <strong>Admin Credentials:</strong><br>
                    Username: <strong>$username</strong><br>
                    Password: <strong>$password</strong>
                </div>
                <div class='alert alert-warning'>
                    <strong>Important:</strong> Please delete or rename this file after setup!
                </div>
                <a href='login.php' class='btn btn-primary'>Go to Login</a>
            </div>
        </div>
    </body>
    </html>";
    
} catch (PDOException $e) {
    die("<div style='color:red;padding:20px;font-family:Arial;'>Error: " . $e->getMessage() . "</div>");
}
?>
