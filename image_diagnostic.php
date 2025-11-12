<?php
require_once 'config/database.php';

// Get all products with their image paths
$stmt = $pdo->query("SELECT product_id, name, image_url FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Diagnostic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .image-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
        .status-success {
            color: green;
        }
        .status-error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4">Image Diagnostic</h1>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Image URL</th>
                        <th>Status</th>
                        <th>Preview</th>
                        <th>Full Path</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): 
                        $image_url = $product['image_url'] ?? '';
                        $full_path = '';
                        $status = '';
                        $status_class = '';
                        
                        if (empty($image_url)) {
                            $status = 'No image URL';
                            $status_class = 'status-error';
                            $image_path = '/project/assets/images/placeholder.jpg';
                        } else {
                            // Try to find the image in common locations
                            $possible_paths = [
                                '/project/' . ltrim($image_url, '/'),
                                '/project/assets/images/products/' . basename($image_url),
                                $image_url,
                                '/project/' . basename($image_url),
                                '/project/assets/images/' . basename($image_url)
                            ];
                            
                            $found = false;
                            foreach ($possible_paths as $path) {
                                $path = '/' . ltrim($path, '/');
                                $full_path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . $path;
                                $full_path = str_replace('//', '/', $full_path);
                                
                                if (file_exists($full_path) && is_readable($full_path)) {
                                    $image_path = $path;
                                    $status = 'Found';
                                    $status_class = 'status-success';
                                    $found = true;
                                    break;
                                }
                            }
                            
                            if (!$found) {
                                $status = 'Not found';
                                $status_class = 'status-error';
                                $image_path = '/project/assets/images/placeholder.jpg';
                                $full_path = 'Not found in any location';
                            }
                        }
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['product_id']); ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><code><?php echo htmlspecialchars($image_url); ?></code></td>
                        <td class="<?php echo $status_class; ?>"><?php echo $status; ?></td>
                        <td>
                            <img src="<?php echo $image_path; ?>" 
                                 class="image-preview" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>
                                 onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg'">
                        </td>
                        <td><small><?php echo htmlspecialchars($full_path); ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Common Image Directories</h5>
            </div>
            <div class="card-body">
                <?php
                $directories = [
                    '/project/assets/images/',
                    '/project/assets/images/products/',
                    '/project/uploads/'
                ];
                
                foreach ($directories as $dir) {
                    $full_dir = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . $dir;
                    echo "<h6>Directory: $dir</h6>";
                    
                    if (is_dir($full_dir)) {
                        $files = scandir($full_dir);
                        echo "<div class='mb-3' style='max-height: 200px; overflow-y: auto;'>";
                        foreach ($files as $file) {
                            if ($file !== '.' && $file !== '..') {
                                echo "<div>$file</div>";
                            }
                        }
                        echo "</div>";
                    } else {
                        echo "<div class='text-danger'>Directory does not exist</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
