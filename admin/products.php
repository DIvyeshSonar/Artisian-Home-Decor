<?php
// Start session and include database connection
session_start();
require_once '../config/database.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit();
}

// Handle product deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $product_id = intval($_GET['delete']);
        
        // First, check if the product exists
        $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        
        if ($stmt->rowCount() === 0) {
            $_SESSION['error'] = "Product not found or already deleted.";
        } else {
            // If product exists, proceed with deletion
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['success'] = "Product deleted successfully!";
            } else {
                $_SESSION['error'] = "No product was deleted. Please try again.";
            }
        }
        
        header('Location: products.php');
        exit();
    } catch (PDOException $e) {
        error_log("Error deleting product: " . $e->getMessage());
        $_SESSION['error'] = "An error occurred while deleting the product. Please try again.";
        header('Location: products.php');
        exit();
    }
}

// Handle product status toggle
if (isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])) {
    try {
        $product_id = intval($_GET['toggle_status']);
        $stmt = $pdo->prepare("UPDATE products SET is_active = 1 - is_active WHERE id = ?");
        $stmt->execute([$product_id]);
        
        // Get the updated status using a prepared statement
        $stmt = $pdo->prepare("SELECT is_active FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $status = $stmt->fetchColumn();
        
        $_SESSION['success'] = "Product status updated successfully!";
        header('Location: products.php');
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error updating product status: " . $e->getMessage();
    }
}

// Get all products with category name
$products = [];
try {
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              ORDER BY p.created_at DESC";
    $products = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error loading products: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Products</h2>
            <a href="add-product.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Product
            </a>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <?php if (!empty($products)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= $product['id'] ?></td>
                                        <td>
                                            <img src="<?= !empty($product['image_url']) ? '../' . $product['image_url'] : 'https://via.placeholder.com/50' ?>" 
                                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                                            <?php if ($product['is_featured']): ?>
                                                <span class="badge bg-warning text-dark">Featured</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>
                                        <td>
                                            <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
                                                <span class="text-decoration-line-through text-muted">$<?= number_format($product['price'], 2) ?></span>
                                                <span class="text-danger fw-bold">$<?= number_format($product['sale_price'], 2) ?></span>
                                            <?php else: ?>
                                                $<?= number_format($product['price'], 2) ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $product['quantity'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
                                                <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="edit-product.php?id=<?= $product['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?toggle_status=<?= $product['id'] ?>" 
                                                   class="btn btn-sm btn-outline-<?= $product['is_active'] ? 'warning' : 'success' ?>" 
                                                   title="<?= $product['is_active'] ? 'Deactivate' : 'Activate' ?>"
                                                   onclick="return confirm('Are you sure you want to <?= $product['is_active'] ? 'deactivate' : 'activate' ?> this product?')">
                                                    <i class="bi bi-<?= $product['is_active'] ? 'x-circle' : 'check-circle' ?>"></i>
                                                </a>
                                                <a href="?delete=<?= $product['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   title="Delete"
                                                   onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        No products found. <a href="add-product.php" class="alert-link">Add your first product</a>.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
