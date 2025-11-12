<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create products directory if it doesn't exist
$productsDir = __DIR__ . '/assets/images/products';
if (!file_exists($productsDir)) {
    mkdir($productsDir, 0777, true);
    echo "Created products directory: $productsDir<br>";
}

// Function to download file using cURL
function downloadFile($url, $path) {
    $ch = curl_init($url);
    $fp = fopen($path, 'wb');
    
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    curl_close($ch);
    fclose($fp);
    
    return $result && $httpCode == 200;
}

// Sample product images with alternative sources
$images = [
    'bohemian-tapestry.jpg' => [
        'https://images.unsplash.com/photo-1578991624414-276ef23a534c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://source.unsplash.com/800x600/?tapestry,bohemian'
    ],
    'wooden-bowl.jpg' => [
        'https://images.unsplash.com/photo-1605000797499-95a51c5269ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://source.unsplash.com/800x600/?wooden,bowl,decor'
    ],
    'rattan-pendant.jpg' => [
        'https://images.unsplash.com/photo-1600607687939-ce428edc4e3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://source.unsplash.com/800x600/?pendant,light,decor'
    ],
    'linen-throw.jpg' => [
        'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://source.unsplash.com/800x600/?linen,throw,blanket'
    ],
    'minimalist-print.jpg' => [
        'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://source.unsplash.com/800x600/?minimalist,art,print'
    ],
    'ceramic-vases.jpg' => [
        'https://images.unsplash.com/photo-1580637250481-b78db3e6f84b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://source.unsplash.com/800x600/?ceramic,vase,decor'
    ]
];

// Download each image
foreach ($images as $filename => $sources) {
    $filepath = $productsDir . '/' . $filename;
    
    // Skip if file already exists
    if (file_exists($filepath)) {
        echo "File already exists: $filename<br>";
        continue;
    }
    
    $downloaded = false;
    
    // Try each source until one works
    foreach ($sources as $source) {
        echo "Trying to download $filename from $source...<br>";
        
        // Try cURL first
        if (function_exists('curl_version')) {
            if (downloadFile($source, $filepath) && filesize($filepath) > 0) {
                echo "Downloaded (cURL): $filename<br>";
                $downloaded = true;
                break;
            }
        }
        
        // Fallback to file_get_contents with context
        $context = stream_context_create([
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            'http' => ['ignore_errors' => true]
        ]);
        
        $imageData = @file_get_contents($source, false, $context);
        if ($imageData !== false && !empty($imageData)) {
            file_put_contents($filepath, $imageData);
            if (filesize($filepath) > 0) {
                echo "Downloaded (file_get_contents): $filename<br>";
                $downloaded = true;
                break;
            }
        }
    }
    
    if (!$downloaded) {
        echo "<span style='color: red;'>Failed to download: $filename (tried " . count($sources) . " sources)</span><br>";
    }
}

// Update image paths in the database
try {
    require_once 'config/database.php';
    
    // First, check if the table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'products'")->rowCount() > 0;
    
    if (!$tableExists) {
        throw new Exception("The 'products' table does not exist in the database.");
    }
    
    // Get all products to update
    $products = $pdo->query("SELECT id, name FROM products")->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($products)) {
        echo "<br>No products found in the database to update.<br>";
    } else {
        $updateStmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE id = ?");
        $updated = 0;
        
        foreach ($products as $product) {
            $imageName = '';
            $productName = strtolower($product['name']);
            
            // Determine which image to use based on product name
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
                // Default image if no match
                $imageName = 'products/wooden-bowl.jpg';
            }
            
            // Check if the file exists before updating the database
            if (file_exists(__DIR__ . '/assets/images/' . $imageName)) {
                $updateStmt->execute([$imageName, $product['id']]);
                $updated += $updateStmt->rowCount();
            }
        }
        
        echo "<br>Updated $updated product image paths in the database.<br>";
    }
    
} catch (Exception $e) {
    echo "<br>Error: " . $e->getMessage() . "<br>";
}
?>

<h2>Product Images Setup Complete</h2>
<p>You can now view the products with images on the <a href="index.php">homepage</a>.</p>

<?php
// Display directory contents for debugging
echo "<h3>Downloaded Images:</h3>";
$files = glob($productsDir . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
if (!empty($files)) {
    echo "<ul>";
    foreach ($files as $file) {
        $filename = basename($file);
        $filesize = round(filesize($file) / 1024, 2) . ' KB';
        echo "<li>$filename ($filesize)</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No images found in $productsDir</p>";
}
?>
