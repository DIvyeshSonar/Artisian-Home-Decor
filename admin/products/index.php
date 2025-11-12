<?php
require_once '../../config/database.php';
require_once '../includes/auth.php';

// Handle product deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $product_id = (int)$_GET['delete'];
        
        // First, delete product images
        $stmt = $pdo->prepare("DELETE FROM product_images WHERE product_id = ?");
        $stmt->execute([$product_id]);
        
        // Then delete the product
        $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
        
        $_SESSION['success'] = "Product deleted successfully!";
    } catch (PDOException $e) {
        error_log("Error deleting product: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting product. Please try again.";
    }
    
    header('Location: index.php');
    exit;
}

// Fetch all products with category names
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.created_at DESC
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="../../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Products</h1>
                    <a href="add.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Product
                    </a>
                </div>

                <?php if (isset($_GET['added'])): ?>
                    <div class="alert alert-success">Product added successfully!</div>
                <?php endif; ?>
                
                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success">Product updated successfully!</div>
                <?php endif; ?>
                
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success">Product deleted successfully!</div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?php echo $product['product_id']; ?></td>
                                            <td>
                                                <?php 
                                                $image_path = '';
                                                $image_url = $product['image_url'] ?? '';
                                                
                                                // If no image URL, use placeholder
                                                if (empty($image_url)) {
                                                    $image_path = $base_url . 'assets/images/placeholder.jpg';
                                                } else {
                                                    // Clean up the path - remove any leading slashes or project references
                                                    $image_url = ltrim(str_replace('/project', '', $image_url), '/');
                                                    
                                                    // Define possible image locations in order of preference
                                                    $possible_paths = [
                                                        // Try with project prefix
                                                        $base_url . 'assets/images/products/' . basename($image_url),
                                                        
                                                        // Try with just the filename in the products directory
                                                        $base_url . $image_url,
                                                        
                                                        // Try with assets prefix
                                                        $base_url . 'assets/' . ltrim($image_url, '/'),
                                                        
                                                        // Try the original path as is (in case it's already absolute)
                                                        $image_url
                                                    ];
                                                    
                                                    // Remove empty paths and duplicates while preserving order
                                                    $possible_paths = array_values(array_filter(array_unique($possible_paths)));
                                                    
                                                    // Find the first valid image path
                                                    foreach ($possible_paths as $path) {
                                                        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($path, '/');
                                                        $full_path = str_replace('//', '/', $full_path);
                                                        
                                                        if (file_exists($full_path) && is_readable($full_path)) {
                                                            $image_path = $path;
                                                            break;
                                                        }
                                                    }
                                                    
                                                    // If no valid path found, use placeholder
                                                    if (empty($image_path)) {
                                                        $image_path = $base_url . 'assets/images/placeholder.jpg';
                                                    }
                                                }
                                                
                                                // Ensure the image path is web-accessible
                                                $final_image_path = $image_path;
                                                
                                                // If the path is relative, make it absolute
                                                if (strpos($final_image_path, 'http') !== 0 && strpos($final_image_path, '/') !== 0) {
                                                    $final_image_path = $base_url . ltrim($final_image_path, '/');
                                                }
                                                
                                                // Clean up the path
                                                $final_image_path = str_replace('//', '/', $final_image_path);
                                                
                                                // Verify the file exists and is readable
                                                $full_path = $_SERVER['DOCUMENT_ROOT'] . parse_url($final_image_path, PHP_URL_PATH);
                                                if (!file_exists($full_path) || !is_readable($full_path)) {
                                                    $final_image_path = $base_url . 'assets/images/placeholder.jpg';
                                                } else {
                                                    // Ensure the path is web-accessible
                                                    $final_image_path = '/' . ltrim(parse_url($final_image_path, PHP_URL_PATH), '/');
                                                }
                                                ?>
                                                
                                                <?php if (!empty($final_image_path)): ?>
                                                    <img src="<?php echo htmlspecialchars($final_image_path); ?>" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                         style="width: 50px; height: 50px; object-fit: cover;"
                                                         onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg';">
                                                <?php else: ?>
                                                    <div style="width: 50px; height: 50px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;"
                                                         title="Image not found: <?php echo htmlspecialchars($image_url); ?>">
                                                        <i class="bi bi-image" style="font-size: 1.5rem; color: #6c757d;"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($product['name']); ?>
                                                <?php if (!empty($product['category_name'])): ?>
                                                    <div class="text-muted small"><?php echo htmlspecialchars($product['category_name']); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                $<?php echo number_format($product['price'], 2); ?>
                                                <?php if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']): ?>
                                                    <div class="text-muted small text-decoration-line-through">
                                                        $<?php echo number_format($product['compare_price'], 2); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($product['stock_quantity'] > 0): ?>
                                                    <span class="text-success"><?php echo $product['stock_quantity']; ?> in stock</span>
                                                <?php else: ?>
                                                    <span class="text-danger">Out of stock</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($product['is_featured']): ?>
                                                    <span class="badge bg-success">Featured</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $product['product_id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Edit Product">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="index.php?delete=<?php echo $product['product_id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   title="Delete Product"
                                                   onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                                <a href="../../product.php?id=<?php echo $product['product_id']; ?>" 
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="View Product"
                                                   target="_blank">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
