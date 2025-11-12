<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config/database.php';

// Base URL for the website
$baseUrl = '/project/';

// Base path for images
$baseImagePath = __DIR__ . '/assets/images/';

// Direct CDN URLs for product images
$productImages = [
    'bohemian-tapestry.jpg' => 'https://cdn.pixabay.com/photo/2017/03/19/02/22/floor-2154122_1280.jpg',
    'wooden-bowl.jpg' => 'https://cdn.pixabay.com/photo/2019/07/13/13/42/wooden-bowl-4334499_1280.jpg',
    'rattan-pendant.jpg' => 'https://cdn.pixabay.com/photo/2016/11/22/23/44/pendant-lamp-1851263_1280.jpg',
    'linen-throw.jpg' => 'https://cdn.pixabay.com/photo/2017/01/27/16/09/people-2013447_1280.jpg',
    'minimalist-print.jpg' => 'https://cdn.pixabay.com/photo/2018/01/24/20/20/abstract-3104411_1280.jpg',
    'ceramic-vases.jpg' => 'https://cdn.pixabay.com/photo/2020/05/15/16/51/vases-5175227_1280.jpg'
];

// Ensure products directory exists
$productsDir = $baseImagePath . 'products';
if (!file_exists($productsDir)) {
    mkdir($productsDir, 0777, true);
    echo "Created products directory: $productsDir<br>";
}

// Function to download image
function downloadImage($url, $destination) {
    // Try file_get_contents first
    $context = stream_context_create([
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        'http' => [
            'header' => 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'ignore_errors' => true
        ]
    ]);
    
    $imageData = @file_get_contents($url, false, $context);
    
    if ($imageData !== false && !empty($imageData)) {
        if (file_put_contents($destination, $imageData)) {
            return true;
        }
    }
    
    // If file_get_contents fails, try cURL if available
    if (function_exists('curl_version')) {
        $ch = curl_init($url);
        $fp = fopen($destination, 'wb');
        
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
        
        if (curl_exec($ch)) {
            curl_close($ch);
            fclose($fp);
            return true;
        }
        
        curl_close($ch);
        fclose($fp);
        
        // If we got here, cURL also failed
        @unlink($destination); // Remove any partial download
    }
    
    return false;
}

// Download missing or corrupted images
echo "<h3>Checking and Downloading Product Images:</h3>";

foreach ($productImages as $filename => $sources) {
    $filepath = $productsDir . '/' . $filename;
    $needsDownload = true;
    
    // Check if file exists and is not corrupted
    if (file_exists($filepath)) {
        $filesize = filesize($filepath);
        if ($filesize > 1024) { // Assuming any valid image is > 1KB
            echo "✓ $filename exists and appears valid ($filesize bytes)<br>";
            $needsDownload = false;
        } else {
            echo "⚠ $filename exists but appears corrupted ($filesize bytes), replacing...<br>";
        }
    }
    
    if ($needsDownload) {
        echo "Downloading $filename... ";
        if (downloadImage($sources, $filepath)) {
            $size = filesize($filepath);
            if ($size > 1024) { // Verify the file size is reasonable
                echo "✓ Success ($size bytes)<br>";
            } else {
                // If file is too small, it might be an error page
                unlink($filepath); // Remove the small file
                echo "❌ Downloaded file too small, removing...<br>";
                // Try to use the direct URL instead
                $directUrl = $sources; // Use the direct URL as fallback
                echo "Using direct URL for $filename<br>";
                $productImages[$filename] = $directUrl; // Update to use direct URL
            }
        } else {
            echo "❌ Failed to download $filename, will use direct URL<br>";
        }
    }
}

// Update database with correct paths
try {
    echo "<h3>Updating Database Image Paths:</h3>";
    
    // Get all products
    $products = $pdo->query("SELECT id, name, image_url FROM products")->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($products)) {
        echo "No products found in the database.<br>";
    } else {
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
                $imageName = 'placeholder.jpg'; // Default fallback
            }
            
            // Check if we should use direct URL (if local file is missing or too small)
            $localPath = $baseImagePath . $imageName;
            $useDirectUrl = !file_exists($localPath) || filesize($localPath) < 1024;
            
            if ($useDirectUrl && isset($productImages[basename($imageName)])) {
                // Use direct URL from CDN
                $imageUrl = $productImages[basename($imageName)];
                echo "Using direct URL for {$product['name']}: $imageUrl<br>";
            } else {
                // Use local file
                $imageUrl = 'assets/images/' . $imageName;
            }
            
            if ($product['image_url'] !== $imageUrl) {
                $updateStmt->execute([$imageUrl, $product['id']]);
                echo "Updated {$product['name']} with $imageUrl<br>";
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
    <li>Check if the images are now visible on the <a href="<?php echo $baseUrl; ?>index.php">homepage</a></li>
    <li>If some images are still missing, try running this script again</li>
    <li>For any remaining issues, check the file permissions in the <code>assets/images/products/</code> directory</li>
</ol>

<h3>Current Product Images:</h3>
<ul>
<?php
$files = glob($productsDir . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
if (!empty($files)) {
    foreach ($files as $file) {
        $filename = basename($file);
        $filesize = round(filesize($file) / 1024, 2) . ' KB';
        echo "<li>$filename ($filesize) - <a href='$baseUrl/assets/images/products/$filename' target='_blank'>View</a></li>";
    }
} else {
    echo "<li>No product images found</li>";
}
?>
</ul>
