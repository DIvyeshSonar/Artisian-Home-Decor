<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection and image helper
require_once 'config/database.php';
require_once 'includes/image_helper.php';

// Create products directory if it doesn't exist
$products_dir = __DIR__ . '/assets/images/products';
if (!file_exists($products_dir)) {
    if (!mkdir($products_dir, 0755, true)) {
        die("Failed to create products directory: $products_dir");
    }
    echo "<div class='alert alert-success'>Created products directory: $products_dir</div>";
}

// Get products table structure
try {
    // Check if products table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() == 0) {
        die("The 'products' table does not exist in the database.");
    }
    
    // Get table structure
    $stmt = $pdo->query("SHOW COLUMNS FROM products");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<div class='container mt-4'>";
    echo "<h2>Products Table Structure</h2>";
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
    
    // Get sample product data with image URLs
    $stmt = $pdo->query("SELECT product_id, name, image_url, price, created_at FROM products ORDER BY product_id LIMIT 10");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2 class='mt-4'>Sample Product Data</h2>";
    echo "<div class='table-responsive'>
            <table class='table table-bordered table-striped'>
            <thead class='table-dark'>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image URL</th>
                    <th>Status</th>
                    <th>Preview</th>
                </tr>
            </thead>
            <tbody>";
    
    foreach ($products as $product) {
        $image_url = $product['image_url'] ?? '';
        $full_path = getProductImage($image_url, true);
        $web_url = getProductImage($image_url, false);
        
        $status = [];
        $debug_info = [];
        
        // Get all possible paths that might work
        $possible_paths = [
            'Original URL' => $image_url,
            'Full Path' => $full_path,
            'Web URL' => $web_url,
            'DOCUMENT_ROOT' => $_SERVER['DOCUMENT_ROOT'],
            'Script Dir' => __DIR__,
            'Products Dir' => $products_dir
        ];
        
        if (empty($image_url)) {
            $status[] = "<span class='text-warning'>No image URL in database</span>";
            $image_html = "<span class='text-muted'>No image</span>";
        } else {
            $status[] = file_exists($full_path) ? "<span class='text-success'>File exists</span>" : "<span class='text-danger'>File not found</span>";
            $status[] = is_readable($full_path) ? "<span class='text-success'>Readable</span>" : "<span class='text-danger'>Not readable</span>";
            
            if (file_exists($full_path) && is_readable($full_path)) {
                $image_size = @getimagesize($full_path);
                if ($image_size === false) {
                    $status[] = "<span class='text-danger'>Not a valid image file</span>";
                    $image_html = "<span class='text-danger'>Invalid image file</span>";
                } else {
                    $status[] = "Dimensions: " . ($image_size ? "{$image_size[0]}x{$image_size[1]}px" : "Unknown");
                    $status[] = "Size: " . round(filesize($full_path) / 1024, 2) . " KB";
                    $image_html = "<img src='$web_url' style='max-width: 100px; max-height: 100px;' class='img-thumbnail'>";
                }
            } else {
                $image_html = "<span class='text-danger'>Image not found or not readable</span>";
                
                // Try to find the file manually
                $found = false;
                $search_dirs = [
                    $products_dir,
                    __DIR__ . '/assets/images',
                    __DIR__ . '/images',
                    $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products',
                    $_SERVER['DOCUMENT_ROOT'] . '/assets/images/products',
                    dirname($_SERVER['DOCUMENT_ROOT']) . '/project/assets/images/products'
                ];
                
                foreach ($search_dirs as $dir) {
                    if (file_exists($dir . '/' . basename($image_url))) {
                        $found_path = $dir . '/' . basename($image_url);
                        $status[] = "<span class='text-success'>Found at: " . htmlspecialchars($found_path) . "</span>";
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $status[] = "<span class='text-danger'>Could not locate image in any standard directory</span>";
                }
            }
        }
        
        // Display the product row
        echo "<tr>";
        echo "<td>" . htmlspecialchars($product['product_id']) . "</td>";
        echo "<td>" . htmlspecialchars($product['name']) . "</td>";
        echo "<td>$" . number_format($product['price'], 2) . "</td>";
        echo "<td>" . htmlspecialchars($image_url) . "<br>
                 <small class='text-muted'>Full Path: " . htmlspecialchars($full_path) . "</small><br>
                 <small class='text-muted'>Web URL: " . htmlspecialchars($web_url) . "</small></td>";
        echo "<td>" . implode("<br>", $status) . "</td>";
        echo "<td>" . $image_html . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody></table></div>";
    
    // Show directory permissions
    echo "<h3 class='mt-4'>Directory Permissions</h3>";
    echo "<ul>";
    $dirs_to_check = [
        'Root' => __DIR__,
        'Images' => __DIR__ . '/assets/images',
        'Products' => __DIR__ . '/assets/images/products'
    ];
    
    foreach ($dirs_to_check as $name => $dir) {
        $exists = file_exists($dir);
        $writable = is_writable($dir);
        $readable = is_readable($dir);
        
        echo "<li><strong>$name</strong> ($dir): ";
        echo $exists ? "Exists" : "<span class='text-danger'>Does not exist</span>";
        if ($exists) {
            echo ", " . ($readable ? "Readable" : "<span class='text-danger'>Not readable</span>");
            echo ", " . ($writable ? "Writable" : "<span class='text-danger'>Not writable</span>");
        }
        echo "</li>";
    }
    echo "</ul>";
    
    echo "</div>"; // Close container
    
} catch (PDOException $e) {
    echo "<div class='container mt-4'>";
    echo "<div class='alert alert-danger'><strong>Database Error:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Images Debug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .table img { max-width: 100px; max-height: 100px; }
        .alert { margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="my-4">Product Images Debug</h1>
        <?php 
        // Show any PHP errors that might have occurred
        if (error_get_last()) {
            echo '<div class="alert alert-warning">';
            echo '<h4>PHP Errors:</h4><pre>';
            print_r(error_get_last());
            echo '</pre></div>';
        }
        ?>
    </div>
</body>
</html>
