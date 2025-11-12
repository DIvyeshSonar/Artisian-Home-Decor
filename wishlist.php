<?php
session_start();
require_once 'config/database.php';

$pageTitle = 'My Wishlist';
$wishlistItems = [];
$error = '';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

try {
    // Get wishlist items with product details
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM wishlist w
        JOIN products p ON w.product_id = p.product_id
        LEFT JOIN categories c ON p.category_id = c.category_id
        WHERE w.user_id = ?
        ORDER BY w.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $wishlistItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error = 'Error fetching wishlist: ' . $e->getMessage();
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/project">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">My Wishlist</li>
                </ol>
            </nav>
            
            <h1 class="mb-4">My Wishlist</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php elseif (empty($wishlistItems)): ?>
                <div class="text-center py-5">
                    <i class="far fa-heart fa-4x text-muted mb-3"></i>
                    <h3>Your wishlist is empty</h3>
                    <p class="text-muted">You haven't added any items to your wishlist yet.</p>
                    <a href="/project/products.php" class="btn btn-primary">Browse Products</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 100px;">Product</th>
                                <th>Details</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($wishlistItems as $item): ?>
                                <tr class="align-middle">
                                    <td>
                                        <a href="product.php?id=<?php echo $item['id']; ?>">
                                            <img src="<?php echo htmlspecialchars($item['image_url'] ?? '/project/assets/images/placeholder.jpg'); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                 class="img-fluid" style="max-height: 80px;">
                                        </a>
                                    </td>
                                    <td>
                                        <h6 class="mb-1">
                                            <a href="product.php?id=<?php echo $item['id']; ?>" class="text-dark">
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </a>
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            <?php echo htmlspecialchars($item['category_name'] ?? 'Uncategorized'); ?>
                                        </p>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold">$<?php echo number_format($item['price'], 2); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" 
                                                    onclick="addToCart(<?php echo $item['id']; ?>, 1)">
                                                <i class="fas fa-cart-plus"></i> Add to Cart
                                            </button>
                                            <button class="btn btn-outline-danger" 
                                                    onclick="toggleWishlist(<?php echo $item['id']; ?>); $(this).closest('tr').fadeOut();">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="/project/products.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                    <a href="/project/cart.php" class="btn btn-primary">
                        View Cart <i class="fas fa-shopping-cart ms-2"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
