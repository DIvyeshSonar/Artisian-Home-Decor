<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Check if the categories table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'categories'")->rowCount() > 0;
    
    if (!$tableExists) {
        // Create categories table if it doesn't exist
        $pdo->exec("
            CREATE TABLE `categories` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `name` varchar(255) NOT NULL,
                `slug` varchar(255) NOT NULL,
                `description` text DEFAULT NULL,
                `image_url` varchar(255) DEFAULT NULL,
                `parent_id` int(11) DEFAULT NULL,
                `is_active` tinyint(1) DEFAULT 1,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                PRIMARY KEY (`id`),
                UNIQUE KEY `slug` (`slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
        echo "Created categories table.\n";
    } else {
        // Add missing columns if they don't exist
        $columns = [
            'name' => "ADD COLUMN `name` varchar(255) NOT NULL AFTER `id`",
            'slug' => "ADD COLUMN `slug` varchar(255) NOT NULL AFTER `name`",
            'description' => "ADD COLUMN `description` text DEFAULT NULL AFTER `slug`",
            'image_url' => "ADD COLUMN `image_url` varchar(255) DEFAULT NULL AFTER `description`",
            'parent_id' => "ADD COLUMN `parent_id` int(11) DEFAULT NULL AFTER `image_url`",
            'is_active' => "ADD COLUMN `is_active` tinyint(1) DEFAULT 1 AFTER `parent_id`",
            'created_at' => "ADD COLUMN `created_at` timestamp NOT NULL DEFAULT current_timestamp() AFTER `is_active`",
            'updated_at' => "ADD COLUMN `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`"
        ];

        // Check which columns exist and which need to be added
        $result = $pdo->query("DESCRIBE `categories`");
        $existingColumns = [];
        while ($row = $result->fetch(PDO::FETCH_COLUMN)) {
            $existingColumns[] = $row;
        }

        $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
        
        foreach ($columns as $column => $alterSql) {
            if (!in_array($column, $existingColumns)) {
                try {
                    $pdo->exec("ALTER TABLE `categories` " . $alterSql);
                    echo "Added column: $column\n";
                } catch (PDOException $e) {
                    echo "Error adding column $column: " . $e->getMessage() . "\n";
                }
            }
        }

        // Add unique index for slug if it doesn't exist
        $indexes = $pdo->query("SHOW INDEX FROM `categories` WHERE Key_name = 'slug'")->fetchAll();
        if (empty($indexes)) {
            try {
                $pdo->exec("ALTER TABLE `categories` ADD UNIQUE KEY `slug` (`slug`)");
                echo "Added unique index for slug column.\n";
            } catch (PDOException $e) {
                echo "Error adding slug index: " . $e->getMessage() . "\n";
            }
        }

        $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    }

    echo "Categories table is up to date.\n";
    echo "<p><a href='index.php'>Go to Dashboard</a></p>";

} catch (PDOException $e) {
    die("<h2>Error updating categories table:</h2><p>" . $e->getMessage() . "</p>");
}
?>
