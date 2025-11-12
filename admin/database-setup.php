<?php
require_once '../config/database.php';

try {
    // Create tables
    $queries = [
        // Users table
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            is_admin TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
        
        // Categories table
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL UNIQUE,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
        
        // Products table
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            compare_price DECIMAL(10,2),
            category_id INT,
            image VARCHAR(255),
            stock_quantity INT DEFAULT 0,
            featured TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
        
        // Orders table
        "CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            total_amount DECIMAL(10,2) NOT NULL,
            status VARCHAR(50) DEFAULT 'pending',
            shipping_address TEXT,
            payment_method VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    ];
    
    // Execute all queries
    foreach ($queries as $query) {
        $pdo->exec($query);
    }
    
    // Create admin user if not exists
    $username = 'admin';
    $password = password_hash('Admin@1234', PASSWORD_DEFAULT);
    $email = 'admin@artisanhomedecor.com';
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() === 0) {
        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, email, is_admin) 
            VALUES (?, ?, ?, 1)
        
```php
        ");
        $stmt->execute([$username, $password, $email]);
        $adminCreated = true;
    } else {
        $adminCreated = false;
    }
    
    // Add sample categories if none exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    if ($stmt->fetch()['count'] == 0) {
        $categories = [
            ['name' => 'Home Decor', 'slug' => 'home-decor'],
            ['name' => 'Furniture', 'slug' => 'furniture'],
            ['name' => 'Lighting', 'slug' => 'lighting'],
            ['name' => 'Textiles', 'slug' => 'textiles']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        foreach ($categories as $category) {
            $stmt->execute([$category['name'], $category['slug']]);
        }
    }
    
    echo "<h2>Database Setup Complete!</h2>";
    if ($adminCreated) {
        echo "<div style='background:#d4edda; padding:15px; border-radius:5px; margin:15px 0;'>";
        echo "<h3>Admin User Created</h3>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> Admin@1234</p>";
        echo "<p><strong>Email:</strong> admin@artisanhomedecor.com</p>";
        echo "<p style='color:red;'>Please change this password after logging in!</p>";
        echo "</div>";
    }
    
    echo "<p>All database tables have been created and initialized.</p>";
    echo "<p><a href='login.php' style='display:inline-block; padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:4px;'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>Error Setting Up Database</h2>";
    echo "<div style='background:#f8d7da; padding:15px; border-radius:5px;'>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in <code>config/database.php</code></p>";
    echo "<p>Make sure the database exists and the user has proper permissions.</p>";
    echo "</div>";
}
?>

<style>
    body { 
        font-family: Arial, sans-serif; 
        padding: 20px; 
        line-height: 1.6;
        max-width: 800px;
        margin: 0 auto;
    }
    h2 { 
        color: #155724; 
        margin-bottom: 20px;
    }
    .success {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 4px;
        margin: 20px 0;
    }
    .error {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 4px;
        margin: 20px 0;
    }
    code {
        background: #f1f1f1;
        padding: 2px 5px;
        border-radius: 3px;
    }
    a {
        color: #0c5460;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
