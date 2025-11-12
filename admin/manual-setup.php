<?php
require_once '../config/database.php';

try {
    // Create users table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            is_admin TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    
    echo "<p style='color:green;'>✓ Users table created or already exists</p>";
    
    // Create admin user
    $username = 'admin';
    $password = 'Admin@1234';
    $email = 'admin@artisanhomedecor.com';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        // Update existing admin
        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = ?, email = ?, is_admin = 1 
            WHERE username = ?
        
```php
        ");
        $stmt->execute([$hashedPassword, $email, $username]);
        echo "<p style='color:green;'>✓ Admin user updated successfully!</p>";
    } else {
        // Insert new admin
        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, email, is_admin) 
            VALUES (?, ?, ?, 1)
        
```php
        ");
        $stmt->execute([$username, $hashedPassword, $email]);
        echo "<p style='color:green;'>✓ Admin user created successfully!</p>";
    }
    
    echo "<div style='background:#e9f7ef; padding:15px; border-radius:5px; margin:15px 0;'>
            <h3>Admin Login Details:</h3>
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> Admin@1234</p>
            <p><strong>Email:</strong> admin@artisanhomedecor.com</p>
          </div>";
    
    echo "<p><a href='login.php' style='display:inline-block; padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:4px;'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    
    // Show connection details for debugging
    $config = require '../config/database.php';
    $db = $config['database'];
    
    echo "<div style='background:#f8d7da; padding:15px; border-radius:5px; margin:15px 0;'>
            <h3>Database Connection Details:</h3>
            <p><strong>DB_SERVER:</strong> " . $db['host'] . "</p>
            <p><strong>DB_NAME:</strong> " . $db['dbname'] . "</p>
            <p><strong>DB_USERNAME:</strong> " . $db['username'] . "</p>
            <p><strong>DB_PASSWORD:</strong> " . (!empty($db['password']) ? '*****' : 'Not set') . "</p>
          </div>";
          
    // Try to connect to database
    try {
        $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4";
        $pdo = new PDO($dsn, $db['username'], $db['password']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color:green;'>✓ Successfully connected to the database!</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    };
}
?>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
    h1 { color: #333; }
    p { margin: 10px 0; }
</style>
