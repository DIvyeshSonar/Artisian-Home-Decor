<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';

// Check if product ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = (int)$_GET['id'];

// Fetch product data
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    WHERE p.product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php');
    exit;
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and process form data
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $compare_price = !empty($_POST['compare_price']) ? (float)$_POST['compare_price'] : null;
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $current_image = $product['image_url'];
    
    // Validate inputs
    if (empty($name)) {
        $errors[] = 'Product name is required';
    }
    
    if ($price <= 0) {
        $errors[] = 'Price must be greater than 0';
    }
    
    // Handle file upload if a new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Define the upload directory relative to the document root
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/project/assets/images/products/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            if (!mkdir($upload_dir, 0777, true)) {
                $errors[] = 'Failed to create upload directory: ' . $upload_dir;
                error_log('Failed to create directory: ' . $upload_dir);
            } else {
                // Set proper permissions
                chmod($upload_dir, 0777);
            }
        }
        
        // Check if directory is writable
        if (!is_writable($upload_dir)) {
            $errors[] = 'Upload directory is not writable: ' . $upload_dir . ' (Current permissions: ' . substr(sprintf('%o', fileperms($upload_dir)), -4) . ')';
            error_log('Directory not writable: ' . $upload_dir . ' (Permissions: ' . substr(sprintf('%o', fileperms($upload_dir)), -4) . ')' );
        } else {
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($file_extension, $allowed_extensions)) {
                $errors[] = 'Only JPG, JPEG, PNG & GIF files are allowed';
            } else {
                $file_name = 'product_' . uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    // Verify the file was actually uploaded and set proper permissions
                    if (file_exists($target_path)) {
                        chmod($target_path, 0644);
                        
                        // Delete old image if it exists and is not the default placeholder
                        if (!empty($current_image) && strpos($current_image, 'placeholder') === false) {
                            $old_image_path = $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($current_image, '/');
                            if (file_exists($old_image_path)) {
                                @unlink($old_image_path);
                            }
                        }
                        
                        $current_image = 'assets/images/products/' . $file_name;
                        
                        // Verify the image can be read
                        if (!is_readable($target_path)) {
                            $errors[] = 'Uploaded file is not readable';
                            error_log('Uploaded file is not readable: ' . $target_path);
                        }
                    } else {
                        $errors[] = 'File upload verification failed';
                        error_log('File upload verification failed: ' . $target_path);
                    }
                } else {
                    $error_message = 'Failed to upload image. ';
                    $error_message .= 'Error: ' . $_FILES['image']['error'];
                    $error_message .= ' (Temporary file: ' . $_FILES['image']['tmp_name'] . ')';
                    $errors[] = $error_message;
                    error_log($error_message);
                }
            }
        }
    }
    
    // If no errors, update the product
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE products 
                SET name = ?, 
                    description = ?, 
                    price = ?, 
                    compare_price = ?, 
                    image_url = ?, 
                    category_id = ?, 
                    stock_quantity = ?, 
                    is_featured = ?,
                    updated_at = NOW()
                WHERE product_id = ?
            ");
            
            $stmt->execute([
                $name,
                $description,
                $price,
                $compare_price,
                $current_image,
                $category_id ?: null,
                $stock_quantity,
                $is_featured,
                $product_id
            ]);
            
            $success = true;
            // Refresh product data
            $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.category_id 
                WHERE p.product_id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            header('Location: index.php?updated=1');
            exit;
            
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="../../assets/css/admin.css" rel="stylesheet">
    <style>
        #imagePreview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Edit Product</h1>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Products
                    </a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" required 
                                               value="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="5"><?php 
                                            echo htmlspecialchars($product['description']); 
                                        ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Price *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" step="0.01" class="form-control" id="price" 
                                                           name="price" required 
                                                           value="<?php echo number_format($product['price'], 2, '.', ''); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="compare_price" class="form-label">Compare at Price</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" step="0.01" class="form-control" 
                                                           id="compare_price" name="compare_price" 
                                                           value="<?php echo isset($product['compare_price']) ? number_format($product['compare_price'], 2, '.', '') : ''; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="category_id" class="form-label">Category</label>
                                                <select class="form-select" id="category_id" name="category_id">
                                                    <option value="">-- Select Category --</option>
                                                    <?php foreach ($categories as $category): ?>
                                                        <option value="<?php echo $category['category_id']; ?>"
                                                            <?php echo ($product['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($category['name']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="stock_quantity" class="form-label">Stock Quantity</label>
                                                <input type="number" class="form-control" id="stock_quantity" 
                                                       name="stock_quantity" min="0" 
                                                       value="<?php echo $product['stock_quantity']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" id="is_featured" 
                                                   name="is_featured" value="1" 
                                                   <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="is_featured">Featured Product</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            Product Image
                                        </div>
                                        <div class="card-body text-center">
                                            <div class="mb-3">
                                                <label for="image" class="form-label">Product Image</label>
                                                <?php 
                                                $image_path = '';
                                                $image_url = $product['image_url'] ?? '';
                                                
                                                if (!empty($image_url)) {
                                                    // Define possible locations where the image might be
                                                    $possible_paths = [
                                                        '../../' . ltrim($image_url, '/'),
                                                        $image_url,
                                                        '../../assets/images/products/' . basename($image_url),
                                                        '/project/' . ltrim($image_url, '/')
                                                    ];
                                                    
                                                    // Check each possible path
                                                    foreach ($possible_paths as $path) {
                                                        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/project/' . ltrim($path, '/');
                                                        if (file_exists($full_path)) {
                                                            $image_path = $path;
                                                            break;
                                                        }
                                                    }
                                                }
                                                ?>
                                                <?php 
                                                $image_found = false;
                                                if (!empty($image_path)) {
                                                    // Normalize path separators for Windows
                                                    $image_path = str_replace('\\', '/', $image_path);
                                                    // Check if file exists using the resolved path
                                                    if (file_exists($image_path)) {
                                                        $image_found = true;
                                                    } else {
                                                        // Try with document root
                                                        $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
                                                        $full_path = $doc_root . '/project/' . ltrim($image_path, '/');
                                                        if (file_exists($full_path)) {
                                                            $image_path = str_replace($doc_root, '', $full_path);
                                                            $image_found = true;
                                                        }
                                                    }
                                                }
                                                
                                                if ($image_found): 
                                                    // Make sure the path is web-accessible
                                                    $web_path = preg_replace('#^(\.\./)+#', '/project/', $image_path);
                                                    $web_path = str_replace('//', '/', $web_path);
                                                ?>
                                                    <div class="mb-2">
                                                        <img src="<?php echo htmlspecialchars($web_path); ?>" 
                                                             alt="Current Image" 
                                                             class="img-thumbnail" 
                                                             style="max-height: 200px; width: auto;"
                                                             onerror="this.onerror=null; this.src='../../assets/images/placeholder.jpg';">
                                                        <div class="small text-muted mt-1"><?php echo basename($web_path); ?></div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="alert alert-warning small">
                                                        <i class="bi bi-exclamation-triangle"></i> 
                                                        <?php if (!empty($product['image_url'])): ?>
                                                            Could not locate image: <?php echo htmlspecialchars($product['image_url']); ?>
                                                        <?php else: ?>
                                                            No image uploaded for this product.
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <input type="file" class="form-control mt-2" id="image" name="image" accept="image/*">
                                                <div class="form-text">Leave empty to keep current image. Max size: 2MB</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid gap-2 mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Update Product
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                
                reader.readAsDataURL(file);
            } else {
                // If no file is selected, keep the current image
                preview.src = '../../<?php echo htmlspecialchars($product['image_url']); ?>';
            }
        }
    </script>
</body>
</html>
