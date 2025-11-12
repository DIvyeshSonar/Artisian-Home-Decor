<?php
require_once '../config/database.php';

try {
    // Add slug column to categories table if it doesn't exist
    $pdo->exec("
        ALTER TABLE `categories` 
        ADD COLUMN IF NOT EXISTS `slug` VARCHAR(100) AFTER `name`,
        ADD COLUMN IF NOT EXISTS `image_url` VARCHAR(255) AFTER `description`,
        ADD COLUMN IF NOT EXISTS `parent_id` INT DEFAULT NULL AFTER `image_url`,
        ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1 AFTER `parent_id`,
        ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
        ADD UNIQUE INDEX IF NOT EXISTS `idx_slug` (`slug`),
        ADD CONSTRAINT `fk_category_parent` FOREIGN KEY IF NOT EXISTS (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
    ");
    
    echo "<div class='alert alert-success'>Database updated successfully!</div>";
    echo "<p><a href='sample-data.php' class='btn btn-primary'>Proceed to Load Sample Data</a></p>";
    
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Error updating database: " . $e->getMessage() . "</div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Database - Artisan Home Decor Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0">Database Update</h2>
            </div>
            <div class="card-body">
                <?php if (isset($e)): ?>
                    <div class="alert alert-danger">
                        <h4>Error:</h4>
                        <p><?php echo $e->getMessage(); ?></p>
                        <pre><?php echo $e->getTraceAsString(); ?></pre>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
