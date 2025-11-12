<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$pageTitle = 'My Wishlist';

// Include header
include '../includes/header.php';

// Get wishlist items
try {
    $wishlistItems = [];
    if ($isLoggedIn) {
        $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                             FROM wishlist w 
                             JOIN products p ON w.product_id = p.id 
                             LEFT JOIN categories c ON p.category_id = c.id 
                             WHERE w.user_id = ?
                             ORDER BY w.added_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $wishlistItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $error = "Error loading wishlist: " . $e->getMessage();
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">My Wishlist</h1>
            
            <?php if (!$isLoggedIn): ?>
                <div class="alert alert-warning">
                    Please <a href="/project/account/login.php" class="alert-link">login</a> to view your wishlist.
                </div>
            <?php elseif (empty($wishlistItems)): ?>
                <div class="alert alert-info">
                    Your wishlist is empty. <a href="/project/shop.php" class="alert-link">Continue shopping</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Stock Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($wishlistItems as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="/project/<?= htmlspecialchars($item['image_url'] ?? 'assets/images/placeholder.jpg') ?>" 
                                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                                 style="width: 80px; height: 80px; object-fit: cover;" class="me-3">
                                            <div>
                                                <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($item['category_name'] ?? 'Uncategorized') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$<?= number_format($item['price'], 2) ?></td>
                                    <td>
                                        <?php if ($item['quantity'] > 0): ?>
                                            <span class="badge bg-success">In Stock</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Out of Stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="/project/product.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="?remove=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger">
                                                <i class="far fa-trash-alt"></i> Remove
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
