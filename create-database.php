<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbName = trim($_POST['dbname']);
    
    if (empty($dbName)) {
        die('Database name cannot be empty');
    }
    
    try {
        $pdo = new PDO('mysql:host=localhost', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        // Update config file
        $configFile = __DIR__ . '/config/database.php';
        $config = file_get_contents($configFile);
        $config = preg_replace(
            "/'dbname'\s*=>\s*'[^']*'/", 
            "'dbname' => '" . addslashes($dbName) . "'", 
            $config
        );
        file_put_contents($configFile, $config);
        
        header('Location: use-database.php?db=' . urlencode($dbName));
        exit;
        
    } catch (PDOException $e) {
        die('Error: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create New Database</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        .back-link { display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
    <h1>Create New Database</h1>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="dbname">Database Name:</label>
            <input type="text" id="dbname" name="dbname" value="artisan_home_decor" required>
            <p><small>Use only letters, numbers, and underscores. Recommended: artisan_home_decor</small></p>
        </div>
        
        <div class="form-group">
            <button type="submit">Create Database</button>
            <a href="list-databases.php" class="back-link">← Back to Database List</a>
        </div>
    </form>
</body>
</html>
