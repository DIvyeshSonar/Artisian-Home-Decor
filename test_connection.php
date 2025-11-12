<?php
// Include database configuration
require_once 'config/database.php';

echo "<h2>Testing Database Connection</h2>";

try {
    // Test connection
    echo "<p>Attempting to connect to database...</p>";
    
    // Check if connection was successful
    if ($pdo) {
        echo "<p style='color: green;'>✅ Successfully connected to database: " . DB_NAME . "</p>";
        
        // Test query
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h3>Tables in database:</h3>";
        if (count($tables) > 0) {
            echo "<ul>";
            foreach ($tables as $table) {
                echo "<li>" . htmlspecialchars($table) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No tables found in the database. Did you import the database schema?</p>";
        }
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Connection failed: " . $e->getMessage() . "</p>";
    
    // Show connection details for debugging
    echo "<h3>Connection Details:</h3>";
    echo "<ul>";
    echo "<li>Host: " . DB_SERVER . "</li>";
    echo "<li>Database: " . DB_NAME . "</li>";
    echo "<li>Username: " . DB_USERNAME . "</li>";
    echo "</ul>";
    
    // Common solutions
    echo "<h3>Common Solutions:</h3>";
    echo "<ol>";
    echo "<li>Make sure MySQL is running in XAMPP</li>";
    echo "<li>Verify the database name is correct</li>";
    echo "<li>Check if the database user has proper permissions</li>";
    echo "<li>If using XAMPP, the default password is usually empty (''), not 'root'</li>";
    echo "</ol>";
}
?>
