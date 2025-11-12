<?php
// Include the database configuration
require_once 'config/database.php';

try {
    // Test the connection by executing a simple query
    $stmt = $pdo->query('SELECT DATABASE() as dbname');
    $dbname = $stmt->fetch(PDO::FETCH_ASSOC)['dbname'];
    
    echo "<h2>✅ Database Connection Successful!</h2>";
    echo "<p>Connected to database: <strong>" . htmlspecialchars($dbname) . "</strong></p>";
    
    // Test if tables exist
    $tables = [
        'users', 'categories', 'products', 'orders', 'order_items', 
        'reviews', 'wishlist', 'cart', 'coupons', 'pages'
    ];
    
    echo "<h3>Checking tables:</h3><ul>";
    foreach ($tables as $table) {
        $tableExists = $pdo->query("SHOW TABLES LIKE '$table'")->rowCount() > 0;
        $status = $tableExists ? '✅' : '❌';
        echo "<li>$status Table: $table</li>";
    }
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<h2>❌ Connection failed</h2>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your database configuration in <code>config/database.php</code></p>";
    echo "<p>Make sure MySQL is running in XAMPP Control Panel</p>";
}

// Show PHP info for debugging
if (isset($_GET['phpinfo'])) {
    phpinfo();
}
?>

<div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
    <h3>Next Steps:</h3>
    <ol>
        <li>If you see errors, make sure:
            <ul>
                <li>MySQL is running in XAMPP Control Panel</li>
                <li>The database 'artisan_home_decor' exists in phpMyAdmin</li>
                <li>The username and password in config/database.php are correct</li>
            </ul>
        </li>
        <li>If tables are missing, import the database.sql file in phpMyAdmin</li>
        <li>For detailed PHP information, <a href="?phpinfo=1">click here</a></li>
    </ol>
</div>
