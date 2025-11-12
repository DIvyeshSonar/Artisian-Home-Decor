<?php
require_once 'config/database.php';

// Check if product ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$product_id = (int)$_GET['id'];
$product = null;
$related_products = [];

try {
    // Get product details
    // Get product details with category name
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.category_id 
                          WHERE p.product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug: Log the retrieved product data
    error_log("Product data: " . print_r($product, true));
    
    if (!$product) {
        // Product not found
        header('Location: products.php');
        exit();
    }
    
    // Get related products (same category, excluding current product)
    $stmt = $pdo->prepare("SELECT * FROM products 
                          WHERE category_id = ? AND product_id != ? 
                          AND is_active = 1 
                          ORDER BY RAND() LIMIT 4");
    $stmt->execute([$product['category_id'], $product_id]);
    $related_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php else: ?>
        <!-- Product Details -->
        <div class="row mb-5">
            <div class="col-md-6">
                <?php
                // Get the product ID
                $product_id = $product['product_id'];
                
                // Define possible image filenames to check
                $possible_filenames = [
                    $product_id . '.jpg',
                    'product_' . $product_id . '.jpg',
                    'product_' . dechex($product_id) . '.jpg',
                    'product_' . md5($product_id) . '.jpg',
                    'product_' . $product_id . '_' . md5($product['name']) . '.jpg',
                    basename($product['image_url'] ?? ''), // Try the original filename from database
                    'product_' . $product_id . '_1.jpg',
                    $product_id . '_1.jpg'
                ];
                
                // Remove empty filenames
                $possible_filenames = array_filter($possible_filenames);
                
                // Check each possible filename
                $display_image = '';
                $products_dir = '/project/assets/images/products/';
                
                foreach ($possible_filenames as $filename) {
                    $full_path = $_SERVER['DOCUMENT_ROOT'] . $products_dir . $filename;
                    if (file_exists($full_path) && is_readable($full_path)) {
                        $display_image = $products_dir . $filename;
                        break;
                    }
                }
                
                // If no image found, use placeholder
                if (empty($display_image)) {
                    $display_image = '/project/assets/images/placeholder.jpg';
                }
                
                // Set the image source
                $img_src = $display_image;
                
                // Ensure the path is URL encoded and clean
                $img_src = htmlspecialchars($img_src);
                $img_alt = htmlspecialchars($product['name']);
                
                // Debug: Log the final image source
                error_log("Product Page - Final image source for product ID {$product['product_id']}: $img_src");
                ?>
                <div class="product-image-container mb-4">
                    <img src="<?php echo $img_src; ?>" 
                         class="img-fluid rounded" 
                         alt="<?php echo $img_alt; ?>"
                         onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg'"
                         data-product-id="<?php echo $product['product_id']; ?>">
                </div>
                <div class="d-flex justify-content-center gap-2">
                    <!-- Add to Wishlist Form -->
                    <form method="post" action="/project/account/wishlist.php" class="d-inline">
                        <input type="hidden" name="add_to_wishlist" value="1">
                        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                        <button type="submit" class="btn btn-outline-secondary">
                            <i class="fas fa-heart"></i> Add to Wishlist
                        </button>
                    </form>
                    
                    <!-- Add to Cart Form -->
                    <form method="post" action="/project/cart.php" class="d-inline">
                        <input type="hidden" name="add_to_cart" value="1">
                        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                        <?php if (!empty($product['category_name'])): ?>
                            <li class="breadcrumb-item">
                                <a href="products.php?category=<?php echo urlencode(strtolower($product['category_name'])); ?>">
                                    <?php echo htmlspecialchars($product['category_name']); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </li>
                    </ol>
                </nav>
                
                <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="text-warning me-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star<?php echo ($i < 4) ? '' : '-half-alt'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="text-muted">(24 reviews)</span>
                </div>
                
                <h3 class="text-primary mb-4">$<?php echo number_format($product['price'], 2); ?></h3>
                
                <div class="mb-4">
                    <h5>Description</h5>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div class="mb-4">
                    <h5>Product Details</h5>
                    <ul class="list-unstyled">
                        <li><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></li>
                        <li><strong>Availability:</strong> 
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <span class="text-success">In Stock (<?php echo $product['stock_quantity']; ?> available)</span>
                            <?php else: ?>
                                <span class="text-danger">Out of Stock</span>
                            <?php endif; ?>
                        </li>
                        <li><strong>SKU:</strong> ART-<?php echo str_pad($product['product_id'], 4, '0', STR_PAD_LEFT); ?></li>
                    </ul>
                </div>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="me-3">
                        <label for="quantity" class="form-label">Quantity:</label>
                        <select class="form-select" id="quantity" style="width: 80px;">
                            <?php for ($i = 1; $i <= ($product['stock_quantity'] > 10 ? 10 : $product['stock_quantity']); $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary btn-lg" 
                            onclick="addToCart(<?php echo $product['product_id']; ?>, document.getElementById('quantity').value)"
                            <?php echo ($product['stock_quantity'] <= 0) ? 'disabled' : ''; ?>>
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-secondary">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-outline-secondary">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-outline-secondary">
                        <i class="fab fa-pinterest"></i>
                    </a>
                    <a href="#" class="btn btn-outline-secondary">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Product Tabs -->
        <div class="row mb-5">
            <div class="col-12">
                <ul class="nav nav-tabs" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" 
                                data-bs-target="#description" type="button" role="tab">
                            Description
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="additional-info-tab" data-bs-toggle="tab" 
                                data-bs-target="#additional-info" type="button" role="tab">
                            Additional Information
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                                data-bs-target="#reviews" type="button" role="tab">
                            Reviews (24)
                        </button>
                    </li>
                </ul>
                <div class="tab-content p-3 border border-top-0 rounded-bottom" id="productTabsContent">
                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                        <h4>Product Description</h4>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                    <div class="tab-pane fade" id="additional-info" role="tabpanel">
                        <h4>Additional Information</h4>
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th>Weight</th>
                                    <td>1.5 kg</td>
                                </tr>
                                <tr>
                                    <th>Dimensions</th>
                                    <td>30 × 20 × 10 cm</td>
                                </tr>
                                <tr>
                                    <th>Materials</th>
                                    <td>Wood, Metal, Fabric</td>
                                </tr>
                                <tr>
                                    <th>Care Instructions</th>
                                    <td>Wipe clean with a dry cloth. Do not use harsh chemicals.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="reviews" role="tabpanel">
                        <h4>Customer Reviews</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center mb-4">
                                    <div class="display-4 fw-bold">4.8</div>
                                    <div class="text-warning mb-2">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-muted">Based on 24 reviews</p>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>5 star</span>
                                        <span>20</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>4 star</span>
                                        <span>3</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>3 star</span>
                                        <span>1</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: 5%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>2 star</span>
                                        <span>0</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>1 star</span>
                                        <span>0</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: 0%"></div>
                                    </div>
                                </div>
                                
                                <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    Write a Review
                                </button>
                            </div>
                            <div class="col-md-8">
                                <div class="review-list">
                                    <!-- Sample Review 1 -->
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between mb-2">
                                                <div>
                                                    <h5 class="card-title mb-0">Sarah Johnson</h5>
                                                    <div class="text-warning">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                    </div>
                                                </div>
                                                <small class="text-muted">2 days ago</small>
                                            </div>
                                            <h6 class="text-primary">Beautiful and High Quality</h6>
                                            <p class="card-text">This product exceeded my expectations! The quality is outstanding and it looks even better in person than in the photos. I've received so many compliments on it already.</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Sample Review 2 -->
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between mb-2">
                                                <div>
                                                    <h5 class="card-title mb-0">Michael Chen</h5>
                                                    <div class="text-warning">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                    </div>
                                                </div>
                                                <small class="text-muted">1 week ago</small>
                                            </div>
                                            <h6 class="text-primary">Great Product</h6>
                                            <p class="card-text">Very happy with this purchase. The quality is good and it was well-packaged. The only reason I'm not giving 5 stars is that it was a bit smaller than I expected.</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Load More Button -->
                                    <div class="text-center mt-4">
                                        <button class="btn btn-outline-primary">Load More Reviews</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
            <div class="row">
                <div class="col-12">
                    <h3 class="mb-4">You May Also Like</h3>
                    <div class="row">
                        <?php foreach ($related_products as $related): ?>
                            <div class="col-md-3 mb-4">
                                <div class="card h-100">
                                    <img src="<?php echo htmlspecialchars($related['image_url'] ?? '/project/assets/images/placeholder.jpg'); ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <a href="product.php?id=<?php echo $related['id']; ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($related['name']); ?>
                                            </a>
                                        </h5>
                                        <p class="card-text text-muted small">
                                            <?php echo substr(htmlspecialchars($related['description']), 0, 80); ?>...
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 mb-0">$<?php echo number_format($related['price'], 2); ?></span>
                                            <a href="product.php?id=<?php echo $related['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Write a Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="reviewForm">
                    <div class="mb-3">
                        <label class="form-label">Your Rating</label>
                        <div class="rating-stars">
                            <input type="radio" id="star5" name="rating" value="5" class="d-none">
                            <label for="star5" class="star"><i class="far fa-star"></i></label>
                            
                            <input type="radio" id="star4" name="rating" value="4" class="d-none">
                            <label for="star4" class="star"><i class="far fa-star"></i></label>
                            
                            <input type="radio" id="star3" name="rating" value="3" class="d-none" checked>
                            <label for="star3" class="star"><i class="far fa-star"></i></label>
                            
                            <input type="radio" id="star2" name="rating" value="2" class="d-none">
                            <label for="star2" class="star"><i class="far fa-star"></i></label>
                            
                            <input type="radio" id="star1" name="rating" value="1" class="d-none">
                            <label for="star1" class="star"><i class="far fa-star"></i></label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reviewTitle" class="form-label">Review Title</label>
                        <input type="text" class="form-control" id="reviewTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="reviewText" class="form-label">Your Review</label>
                        <textarea class="form-control" id="reviewText" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="reviewerName" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="reviewerName" required>
                    </div>
                    <div class="mb-3">
                        <label for="reviewerEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="reviewerEmail" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="saveInfo">
                        <label class="form-check-label" for="saveInfo">
                            Save my name and email for future reviews
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="reviewForm" class="btn btn-primary">Submit Review</button>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize star rating
const stars = document.querySelectorAll('.rating-stars .star');
const starInputs = document.querySelectorAll('.rating-stars input[type="radio"]');

stars.forEach((star, index) => {
    star.addEventListener('click', () => {
        // Update star icons
        stars.forEach((s, i) => {
            if (i <= index) {
                s.innerHTML = '<i class="fas fa-star"></i>';
            } else {
                s.innerHTML = '<i class="far fa-star"></i>';
            }
        });
    });
});

// Add to cart function
function addToCart(productId, quantity = 1) {
    // In a real application, this would make an AJAX call to add the item to the cart
    console.log(`Adding ${quantity} of product ${productId} to cart`);
    
    // Show a temporary alert (in a real app, you'd update the cart counter)
    const alert = document.createElement('div');
    alert.className = 'alert alert-success position-fixed top-0 end-0 m-3';
    alert.style.zIndex = '1100';
    alert.textContent = 'Item added to cart!';
    document.body.appendChild(alert);
    
    // Remove the alert after 3 seconds
    setTimeout(() => {
        alert.remove();
    }, 3000);
}
</script>

<?php require_once 'includes/footer.php'; ?>
