<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; // Default XAMPP password is empty
$db_name = 'artisan_home_decor';

try {
    // Create connection without selecting a database
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop the database if it exists
    $pdo->exec("DROP DATABASE IF EXISTS `$db_name`");
    echo "<p>✅ Database '$db_name' dropped successfully (if it existed).</p>";
    
    // Create the database
    $pdo->exec("CREATE DATABASE `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✅ Database '$db_name' created successfully.</p>";
    
    // Select the database
    $pdo->exec("USE `$db_name`");
    
    echo "<h2>✅ Database reset completed successfully!</h2>";
    echo "<p>You can now proceed with the setup:</p>";
    echo "<ul>";
    echo "<li><a href='setup.php'>Run Database Setup</a></li>";
    echo "<li><a href='sample-data.php'>Load Sample Data</a> (Run after setup)</li>";
    echo "<li><a href='index.php'>Go to Admin Dashboard</a></li>";
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<h2>❌ Error resetting database:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Please make sure your MySQL server is running and the database user has proper permissions.</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Database</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .btn {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
        }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Database Reset Tool</h1>
    <p>This tool will reset your database by dropping and recreating it.</p>
    
    <div class="actions">
        <a href="?reset=1" class="btn" onclick="return confirm('WARNING: This will delete all data in the database. Are you sure?')">
            Reset Database Now
        </a>
        <a href="setup.php" class="btn">Run Setup</a>
        <a href="index.php" class="btn">Back to Admin</a>
    </div>
</body>
</html>
