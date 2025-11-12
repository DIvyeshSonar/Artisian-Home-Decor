<?php
if (isset($_GET['db'])) {
    $dbName = $_GET['db'];
    
    // Test the database connection
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Update config file
        $configFile = __DIR__ . '/config/database.php';
        $config = file_get_contents($configFile);
        $config = preg_replace(
            "/'dbname'\s*=>\s*'[^']*'/", 
            "'dbname' => '" . addslashes($dbName) . "'", 
            $config
        );
        file_put_contents($configFile, $config);
        
        // Success message
        $success = true;
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
} else {
    header('Location: list-databases.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Configuration Updated</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; text-align: center; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover { background: #218838; }
    </style>
</head>
<body>
    <?php if (isset($success)): ?>
        <div class="success">
            <h2>✓ Database Configured Successfully!</h2>
            <p>Database <strong><?php echo htmlspecialchars($dbName); ?></strong> is now set as the default database.</p>
        </div>
        
        <p>You can now proceed to the admin setup page to create the necessary tables and admin user.</p>
        
        <a href="admin/manual-setup.php" class="btn">Continue to Admin Setup</a>
        
    <?php else: ?>
        <div class="error">
            <h2>Error Configuring Database</h2>
            <p><?php echo htmlspecialchars($error); ?></p>
        </div>
        
        <p>Please check your database credentials and try again.</p>
        
        <a href="list-databases.php" class="btn">Back to Database List</a>
    <?php endif; ?>
</body>
</html>
