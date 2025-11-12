<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config/database.php';

// Define the correct base URL for images
$baseUrl = '/project/assets/images/';

// Define the correct local path for images
$basePath = __DIR__ . '/assets/images/';

// Make sure the products directory exists
$productsDir = $basePath . 'products';
if (!file_exists($productsDir)) {
    mkdir($productsDir, 0777, true);
    echo "Created products directory: $productsDir<br>";
}

// List of product images to check/update
$productImages = [
    'bohemian-tapestry.jpg',
    'wooden-bowl.jpg',
    'rattan-pendant.jpg',
    'linen-throw.jpg',
    'minimalist-print.jpg',
    'ceramic-vases.jpg'
];

// Check which images exist and which are missing
echo "<h3>Checking image files:</h3>";
$missingImages = [];

foreach ($productImages as $image) {
    $localPath = $productsDir . '/' . $image;
    if (file_exists($localPath)) {
        $size = round(filesize($localPath) / 1024, 2) . ' KB';
        echo "Found: $image ($size)<br>";
    } else {
        echo "<span style='color: red;'>Missing: $image</span><br>";
        $missingImages[] = $image;
    }
}

// If there are missing images, provide download links
if (!empty($missingImages)) {
    echo "<h3>Download Missing Images:</h3>";
    echo "<p>Please download these images and save them to: $productsDir/</p>";
    echo "<ul>";
    foreach ($missingImages as $image) {
        $searchTerm = str_replace(['.jpg', '-'], ['', '+'], $image);
        $downloadLink = "https://source.unsplash.com/800x600/?" . urlencode($searchTerm);
        echo "<li><a href='$downloadLink' target='_blank'>Download $image</a></li>";
    }
    echo "</ul>";
}

// Update database with correct paths
try {
    // Check if products table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'products'")->rowCount() > 0;
    
    if (!$tableExists) {
        throw new Exception("The 'products' table does not exist in the database.");
    }
    
    // Get all products
    $products = $pdo->query("SELECT id, name, image_url FROM products")->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($products)) {
        echo "<p>No products found in the database.</p>";
    } else {
        echo "<h3>Updating Product Image Paths:</h3>";
        $updateStmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE id = ?");
        $updated = 0;
        
        foreach ($products as $product) {
            $imageName = '';
            $productName = strtolower($product['name']);
            
            // Map product names to image files
            if (strpos($productName, 'tapestry') !== false) {
                $imageName = 'products/bohemian-tapestry.jpg';
            } elseif (strpos($productName, 'wooden') !== false || strpos($productName, 'bowl') !== false) {
                $imageName = 'products/wooden-bowl.jpg';
            } elseif (strpos($productName, 'pendant') !== false || strpos($productName, 'light') !== false) {
                $imageName = 'products/rattan-pendant.jpg';
            } elseif (strpos($productName, 'linen') !== false || strpos($productName, 'throw') !== false) {
                $imageName = 'products/linen-throw.jpg';
            } elseif (strpos($productName, 'print') !== false || strpos($productName, 'art') !== false) {
                $imageName = 'products/minimalist-print.jpg';
            } elseif (strpos($productName, 'ceramic') !== false || strpos($productName, 'vase') !== false) {
                $imageName = 'products/ceramic-vases.jpg';
            } else {
                $imageName = 'products/wooden-bowl.jpg'; // Default image
            }
            
            // Only update if the path is different
            if ($product['image_url'] !== $imageName) {
                $updateStmt->execute([$imageName, $product['id']]);
                echo "Updated {$product['name']} with $imageName<br>";
                $updated++;
            }
        }
        
        echo "<p>Updated $updated product image paths in the database.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

<h3>Next Steps:</h3>
<ol>
    <li>Download any missing images using the links above</li>
    <li>Save them to: <code><?php echo $productsDir; ?>/</code></li>
    <li>Refresh this page to verify all images are found</li>
    <li>Visit the <a href="index.php">homepage</a> to see the changes</li>
</ol>

<h3>Current Directory Contents:</h3>
<pre>
<?php
// Show directory contents for debugging
function listFiles($dir, $prefix = '') {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            echo $prefix . $file . "/\n";
            listFiles($path, $prefix . '    ');
        } else {
            echo $prefix . $file . ' (' . round(filesize($path)/1024, 2) . ' KB)' . "\n";
        }
    }
}

listFiles($basePath);
?>
</pre>
