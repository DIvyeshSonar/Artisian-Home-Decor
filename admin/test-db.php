<?php
require_once '../config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    // Test database connection
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green;'>✓ Database connection successful!</p>";
    
    // Check if users table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount() > 0;
    
    if ($tableExists) {
        echo "<p style='color:green;'>✓ Users table exists</p>";
        
        // Check if admin user exists
        $stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin' LIMIT 1");
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin) {
            echo "<p style='color:green;'>✓ Admin user exists</p>";
            echo "<pre>" . print_r($admin, true) . "</pre>";
        } else {
            echo "<p style='color:red;'>✗ Admin user not found</p>";
        }
    } else {
        echo "<p style='color:red;'>✗ Users table does not exist</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>✗ Database Error: " . $e->getMessage() . "</p>";
}
?>

<h3>Create Admin User</h3>
<form action="setup-admin.php" method="post">
    <button type="submit" class="btn btn-primary">Create Admin User</button>
</form>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
    .btn:hover { background: #0056b3; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 4px; }
</style>
