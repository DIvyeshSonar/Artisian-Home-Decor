<?php
require_once 'config/database.php';

// Get all products with their image paths
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Define the base paths
$doc_root = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
$project_root = $doc_root . '/project';

// Function to check if a file exists and is readable
function checkFile($path) {
    $exists = file_exists($path);
    $readable = $exists ? is_readable($path) : false;
    $size = $exists ? filesize($path) : 0;
    return [
        'exists' => $exists,
        'readable' => $readable,
        'size' => $size,
        'path' => $path
    ];
}

// Check each product's image
foreach ($products as &$product) {
    $image_url = $product['image_url'] ?? '';
    $product['debug'] = [
        'original_url' => $image_url,
        'checks' => []
    ];
    
    if (empty($image_url)) {
        $product['debug']['status'] = 'No image URL in database';
        continue;
    }
    
    // Define possible paths to check
    $paths_to_check = [
        'original' => $image_url,
        'no_leading_slash' => ltrim($image_url, '/'),
        'with_project' => '/project/' . ltrim($image_url, '/'),
        'products_dir' => 'assets/images/products/' . basename($image_url),
        'full_products' => '/project/assets/images/products/' . basename($image_url),
        'images_dir' => 'assets/images/' . basename($image_url),
        'full_images' => '/project/assets/images/' . basename($image_url)
    ];
    
    // Check each path
    foreach ($paths_to_check as $type => $path) {
        if (empty($path)) continue;
        
        // Clean up the path
        $path = str_replace('//', '/', $path);
        
        // Determine full system path
        if (strpos($path, '/') === 0) {
            $full_path = $doc_root . $path;
        } else {
            $full_path = $project_root . '/' . ltrim($path, '/');
        }
        
        // Normalize path for Windows
        $full_path = str_replace('\\', '/', $full_path);
        
        // Check file
        $product['debug']['checks'][$type] = [
            'web_path' => $path,
            'system_path' => $full_path,
            'check' => checkFile($full_path)
        ];
        
        // If we found a valid file, note it
        if ($product['debug']['checks'][$type]['check']['exists'] && 
            $product['debug']['checks'][$type]['check']['readable']) {
            $product['debug']['status'] = "Found valid image via: $type";
            $product['debug']['valid_path'] = $path;
        }
    }
    
    if (!isset($product['debug']['status'])) {
        $product['debug']['status'] = 'Could not locate valid image path';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Path Debugger</title>
    <link href="/project/assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { margin-bottom: 20px; }
        .found { background-color: #d4edda !important; }
        .not-found { background-color: #f8d7da !important; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; }
        .path { font-family: monospace; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1>Image Path Debugger</h1>
        <p class="text-muted">Document Root: <?php echo htmlspecialchars($doc_root); ?></p>
        <p class="text-muted">Project Root: <?php echo htmlspecialchars($project_root); ?></p>
        
        <?php foreach ($products as $product): ?>
            <div class="card <?php echo isset($product['debug']['valid_path']) ? 'found' : 'not-found'; ?>">
                <div class="card-header">
                    <h5><?php echo htmlspecialchars($product['name']); ?> (ID: <?php echo $product['product_id']; ?>)</h5>
                    <div><strong>Status:</strong> <?php echo htmlspecialchars($product['debug']['status']); ?></div>
                    <?php if (isset($product['debug']['valid_path'])): ?>
                        <div><strong>Valid Path:</strong> <span class="path"><?php echo htmlspecialchars($product['debug']['valid_path']); ?></span></div>
                        <img src="<?php echo htmlspecialchars($product['debug']['valid_path']); ?>" style="max-width: 200px; max-height: 150px; margin-top: 10px;" 
                             onerror="this.onerror=null; this.style.display='none';">
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <h6>Original URL in Database:</h6>
                    <pre><?php echo htmlspecialchars($product['debug']['original_url']); ?></pre>
                    
                    <h6>Path Checks:</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Web Path</th>
                                <th>System Path</th>
                                <th>Exists</th>
                                <th>Readable</th>
                                <th>Size</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($product['debug']['checks'] as $type => $check): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($type); ?></td>
                                    <td class="path"><?php echo htmlspecialchars($check['web_path']); ?></td>
                                    <td class="path"><?php echo htmlspecialchars($check['system_path']); ?></td>
                                    <td class="text-<?php echo $check['check']['exists'] ? 'success' : 'danger'; ?>">
                                        <?php echo $check['check']['exists'] ? 'Yes' : 'No'; ?>
                                    </td>
                                    <td class="text-<?php echo $check['check']['readable'] ? 'success' : 'danger'; ?>">
                                        <?php echo $check['check']['readable'] ? 'Yes' : 'No'; ?>
                                    </td>
                                    <td><?php echo $check['check']['size']; ?> bytes</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <h6>Raw Debug Data:</h6>
                    <pre><?php echo htmlspecialchars(print_r($product['debug'], true)); ?></pre>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
