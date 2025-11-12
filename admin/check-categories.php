<?php
require_once '../config/database.php';

header('Content-Type: text/plain');
echo "Checking categories...\n\n";

try {
    // Check if categories table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'categories'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Categories table exists\n";
        
        // Get count of categories
        $count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        echo "📊 Total categories: " . $count . "\n\n";
        
        // List all categories
        if ($count > 0) {
            echo "📋 Category List:\n";
            $categories = $pdo->query("SELECT id, name, is_active FROM categories")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($categories as $cat) {
                echo "- ID: " . $cat['id'] . ", Name: " . $cat['name'] . 
                     ", Status: " . ($cat['is_active'] ? 'Active' : 'Inactive') . "\n";
            }
        } else {
            echo "❌ No categories found in the database.\n";
            echo "   Run the sample data script to add categories: http://localhost/project/admin/sample-data.php\n";
        }
    } else {
        echo "❌ Categories table does not exist.\n";
        echo "   Run the database setup script: http://localhost/project/admin/setup-database.php\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
}

echo "\nCheck complete.\n";
