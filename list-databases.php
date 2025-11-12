<?php
// Connect to MySQL server without specifying a database
$pdo = new PDO('mysql:host=localhost', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get list of databases
$stmt = $pdo->query('SHOW DATABASES');
$databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html>
<head>
    <title>MySQL Databases</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .database { 
            background: #f5f5f5; 
            padding: 10px; 
            margin: 5px 0; 
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            padding: 5px 10px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn:hover { background: #218838; }
        .info { margin: 20px 0; padding: 10px; background: #e2f3ff; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Available Databases</h1>
    <div class="info">
        <h3>How to use:</h3>
        <ol>
            <li>Click "Create New Database" to create a new database (recommended: artisan_home_decor)</li>
            <li>Or click "Use This Database" to use an existing one</li>
            <li>After selecting a database, go back to <a href="admin/manual-setup.php">manual setup</a></li>
        </ol>
    </div>

    <a href="create-database.php" class="btn">Create New Database</a>
    
    <h2>Existing Databases:</h2>
    <?php foreach ($databases as $db): ?>
        <?php if (!in_array(strtolower($db), ['information_schema', 'mysql', 'performance_schema', 'phpmyadmin'])): ?>
            <div class="database">
                <?php echo htmlspecialchars($db); ?>
                <a href="use-database.php?db=<?php echo urlencode($db); ?>" class="btn">Use This Database</a>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</body>
</html>
