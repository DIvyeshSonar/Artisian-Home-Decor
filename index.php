<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session at the very beginning
session_start();

// Include database connection
require_once 'config/database.php';

// Include image helper
require_once 'includes/image_helper.php';

// Initialize products array
$products = [];

// Get all products from database
try {
    // Check if tables exist
    $tablesExist = $pdo->query("SHOW TABLES LIKE 'products'")->rowCount() > 0 && 
                  $pdo->query("SHOW TABLES LIKE 'categories'")->rowCount() > 0;
    
    if (!$tablesExist) {
        throw new PDOException("Required database tables do not exist");
    }
    
    // Get all active products with their category names
    $query = "
        SELECT 
            p.product_id as id,
            p.name,
            p.description,
            p.price,
            p.compare_price,
            p.stock_quantity,
            p.sku,
            p.barcode,
            p.created_at,
            c.name as category_name,
            (SELECT image_url FROM product_images WHERE product_id = p.product_id AND is_primary = 1 LIMIT 1) as image_url
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        WHERE p.is_active = 1
        ORDER BY p.created_at DESC
        LIMIT 12
    ";
    
    $stmt = $pdo->query($query);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Debug: Uncomment to see the products data
    // echo '<pre>'; print_r($products); echo '</pre>';
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $error_message = "Error loading products. Please try again later.";
    // Debug: Log that an error occurred
    error_log("Error fetching products: " . $e->getMessage());
}

// Debug: Check if any products were found
if (empty($products)) {
    error_log("No active products found in the database");
} else {
    error_log("Found " . count($products) . " active products");
}

require_once 'includes/header.php';
?>

<!-- Hero Slider -->
<section class="hero-slider mb-5">
    <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="hero-content">
                                <span class="badge bg-primary mb-3">New Collection</span>
                                <h1>Elegant Home Decor for Modern Living</h1>
                                <p class="lead">Discover our exclusive collection of handcrafted home decor pieces that bring elegance to every corner of your home.</p>
                                <a href="products.php?collection=spring-2023" class="btn btn-primary btn-lg me-2">Shop Now</a>
                                <a href="#featured" class="btn btn-outline-dark btn-lg">Explore</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img src="assets/images/hero-1.jpg" class="d-block w-100" alt="Elegant Home Decor">
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="hero-content">
                                <span class="badge bg-success mb-3">Limited Time</span>
                                <h1>Summer Sale Up to 50% Off</h1>
                                <p class="lead">Don't miss our biggest sale of the season. Limited time offers on selected items.</p>
                                <div class="sale-countdown mb-4">
                                    <div class="countdown-timer" data-end-date="2023-08-31T23:59:59">
                                        <div class="countdown-item">
                                            <span class="days">00</span>
                                            <span class="countdown-label">Days</span>
                                        </div>
                                        <div class="countdown-item">
                                            <span class="hours">00</span>
                                            <span class="countdown-label">Hours</span>
                                        </div>
                                        <div class="countdown-item">
                                            <span class="minutes">00</span>
                                            <span class="countdown-label">Mins</span>
                                        </div>
                                        <div class="countdown-item">
                                            <span class="seconds">00</span>
                                            <span class="countdown-label">Secs</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="products.php?on_sale=1" class="btn btn-primary btn-lg">Shop Sale</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img src="assets/images/hero-2.jpg" class="d-block w-100" alt="Summer Sale">
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="hero-content">
                                <span class="badge bg-warning text-dark mb-3">Best Sellers</span>
                                <h1>Handcrafted with Love</h1>
                                <p class="lead">Each piece in our collection is carefully crafted by skilled artisans using traditional techniques.</p>
                                <a href="#featured" class="btn btn-primary btn-lg me-2">Shop Best Sellers</a>
                                <a href="about.php" class="btn btn-outline-dark btn-lg">Our Story</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img src="assets/images/hero-3.jpg" class="d-block w-100" alt="Handcrafted Decor">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Promo Banners -->
<section class="promo-banners mb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="promo-card bg-light p-4 text-center h-100">
                    <div class="promo-icon mb-3">
                        <i class="fas fa-truck fa-3x text-primary"></i>
                    </div>
                    <h3>Free Shipping</h3>
                    <p class="mb-0">On all orders over $50</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="promo-card bg-light p-4 text-center h-100">
                    <div class="promo-icon mb-3">
                        <i class="fas fa-undo fa-3x text-primary"></i>
                    </div>
                    <h3>Easy Returns</h3>
                    <p class="mb-0">30-day return policy</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="promo-card bg-light p-4 text-center h-100">
                    <div class="promo-icon mb-3">
                        <i class="fas fa-lock fa-3x text-primary"></i>
                    </div>
                    <h3>Secure Checkout</h3>
                    <p class="mb-0">100% secure payment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="products" class="products-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Our Products</h2>
            <p class="lead text-muted">Discover our latest collection of handcrafted home decor</p>
        </div>
        
        <div class="row">
            <?php if (!empty($products)): ?>
                <?php 
                foreach ($products as $product): 
                    // Prepare variables
                    $product_id = $product['id'] ?? 0;
                    $product_name = htmlspecialchars($product['name'] ?? 'Product');
                    $category_name = htmlspecialchars($product['category_name'] ?? 'Uncategorized');
                    $price = number_format((float)($product['price'] ?? 0), 2);
                    $compare_price = isset($product['compare_price']) ? (float)$product['compare_price'] : 0;
                    $in_stock = ($product['stock_quantity'] ?? 0) > 0;
                    // Get product ID and find matching images
                    $product_id = $product['id'] ?? 0;  // Changed from $product['product_id'] to $product['id']
                    $products_dir = '/project/assets/images/products/';
                    $image_src = '';
                    
                    // List of possible image filenames to check
                    $possible_filenames = [];
                    
                    // Only add numeric-based filenames if we have a valid product ID
                    if ($product_id > 0) {
                        // Get all image files in the products directory
                        $image_files = [];
                        $products_dir_path = $_SERVER['DOCUMENT_ROOT'] . $products_dir;
                        
                        if (is_dir($products_dir_path)) {
                            $files = scandir($products_dir_path);
                            $image_files = array_filter($files, function($file) use ($product_id) {
                                // Check if filename contains the product ID
                                return strpos($file, (string)$product_id) !== false && 
                                       in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']);
                            });
                            
                            // If we found matching files, use them
                            if (!empty($image_files)) {
                                $possible_filenames = array_values($image_files);
                            } else {
                                // Fallback to common patterns if no direct match
                                $possible_filenames = [
                                    $product_id . '.jpg',
                                    'product_' . $product_id . '.jpg',
                                    $product_id . '.jpeg',
                                    'product_' . $product_id . '.jpeg',
                                    $product_id . '.png',
                                    'product_' . $product_id . '.png'
                                ];
                            }
                        }
                    }
                    
                    // Add the original image URL if it exists and not already in the list
                    if (!empty($product['image_url'])) {
                        $url_filename = basename($product['image_url']);
                        if (!in_array($url_filename, $possible_filenames)) {
                            $possible_filenames[] = $url_filename;
                        }
                    }
                    
                    // Remove empty filenames
                    $possible_filenames = array_filter($possible_filenames);
                    
                    // Check each possible filename
                    foreach ($possible_filenames as $filename) {
                        $full_path = $_SERVER['DOCUMENT_ROOT'] . $products_dir . $filename;
                        if (file_exists($full_path) && is_readable($full_path)) {
                            $image_src = $products_dir . $filename;
                            break;
                        }
                    }
                    
                    // If no image found, use placeholder
                    if (empty($image_src)) {
                        $image_src = '/project/assets/images/placeholder.jpg';
                    }
                    
                    $is_new = strtotime($product['created_at'] ?? '') > strtotime('-7 days');
                ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <div class="position-relative">
                                <?php if ($is_new): ?>
                                    <span class="badge bg-success position-absolute top-0 start-0 m-2">New</span>
                                <?php endif; ?>
                                
                                <a href="product-details.php?id=<?php echo $product_id; ?>" class="d-block">
                                    <div style="height: 200px; overflow: hidden; position: relative; background: #f8f9fa;">
                                        <?php 
                                        // Debug: Log the image source
                                        error_log("Product ID {$product_id} - Using image: " . $image_src);
                                        ?>
                                        
                                        <!-- Display the image with error handling -->
                                        <img src="<?php echo htmlspecialchars($image_src); ?>" 
                                             class="card-img-top h-100 w-100" 
                                             alt="<?php echo $product_name; ?>"
                                             style="object-fit: cover;"
                                             onerror="this.onerror=null; this.src='/project/assets/images/placeholder.jpg';">
                                        
                                        <!-- Debug overlay -->
                                        <div style="position: absolute; top: 0; left: 0; background: rgba(0,0,0,0.5); color: white; padding: 2px 5px; font-size: 10px;">
                                            ID: <?php echo $product_id; ?>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="card-body pt-4">
                                <div class="product-category text-muted small mb-1">
                                    <?php echo $category_name; ?>
                                </div>
                                <h3 class="h6 mb-1">
                                    <a href="product-details.php?id=<?php echo $product_id; ?>" class="text-dark text-decoration-none">
                                        <?php echo $product_name; ?>
                                    </a>
                                </h3>
                                
                                <div class="product-price mb-2">
                                    <?php if ($compare_price > 0 && $compare_price > $product['price']): ?>
                                        <span class="text-muted text-decoration-line-through me-2 small">
                                            $<?php echo number_format($compare_price, 2); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="fw-bold text-primary">$<?php echo $price; ?></span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="stock-status small">
                                        <?php if ($in_stock): ?>
                                            <span class="text-success"><i class="fas fa-check-circle me-1"></i> In Stock</span>
                                        <?php else: ?>
                                            <span class="text-danger"><i class="fas fa-times-circle me-1"></i> Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary add-to-cart" 
                                            <?php echo !$in_stock ? 'disabled' : ''; ?>
                                            data-product-id="<?php echo $product_id; ?>">
                                        <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info mb-0 text-center">No products available at the moment. Please check back later.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- Summer Sale Banner -->
<section class="summer-sale-banner py-5 my-5 bg-white">
    <div class="container">
        <div class="bg-white text-dark rounded-4 overflow-hidden shadow-sm border">
            <div class="row g-0 align-items-center">
                <!-- Main Content -->
                <div class="col-12 p-4 p-lg-5 text-center">
                    <div class="mb-4">
                        <span class="badge bg-primary text-white px-4 py-2 fw-medium mb-3">Limited Time Offer</span>
                        <h2 class="display-4 fw-bold text-dark mb-3">Summer Clearance Sale</h2>
                        <div class="display-1 fw-bold text-primary mb-4">Up to 50% Off</div>
                        <p class="lead mb-4">Transform your home with our exclusive summer collection. Shop now and enjoy massive discounts on premium home decor items!</p>
                        
                        <!-- Countdown Timer -->
                        <div class="sale-countdown bg-light p-4 rounded-3 mb-4 mx-auto" style="max-width: 600px;">
                            <h4 class="text-uppercase mb-3">Hurry! Sale Ends In:</h4>
                            <div class="countdown-timer d-flex justify-content-center" data-end-date="2025-12-31T23:59:59">
                                <div class="countdown-item text-center mx-2">
                                    <div class="countdown-value bg-primary text-white rounded-3 p-3 mb-2 fw-bold display-6">00</div>
                                    <span class="countdown-label small text-uppercase fw-bold">Days</span>
                                </div>
                                <div class="countdown-item text-center mx-2">
                                    <div class="countdown-value bg-primary text-white rounded-3 p-3 mb-2 fw-bold display-6">00</div>
                                    <span class="countdown-label small text-uppercase fw-bold">Hours</span>
                                </div>
                                <div class="countdown-item text-center mx-2">
                                    <div class="countdown-value bg-primary text-white rounded-3 p-3 mb-2 fw-bold display-6">00</div>
                                    <span class="countdown-label small text-uppercase fw-bold">Mins</span>
                                </div>
                                <div class="countdown-item text-center mx-2">
                                    <div class="countdown-value bg-primary text-white rounded-3 p-3 mb-2 fw-bold display-6">00</div>
                                    <span class="countdown-label small text-uppercase fw-bold">Secs</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Featured Categories -->
                        <div class="row g-4 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <i class="fas fa-couch fa-2x text-primary mb-2"></i>
                                    <h5 class="mb-0">Furniture</h5>
                                    <p class="small text-muted mb-0">Up to 50% off</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <i class="fas fa-lightbulb fa-2x text-primary mb-2"></i>
                                    <h5 class="mb-0">Lighting</h5>
                                    <p class="small text-muted mb-0">Up to 40% off</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <i class="fas fa-rug fa-2x text-primary mb-2"></i>
                                    <h5 class="mb-0">Rugs</h5>
                                    <p class="small text-muted mb-0">Up to 45% off</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <i class="fas fa-paint-roller fa-2x text-primary mb-2"></i>
                                    <h5 class="mb-0">Wall Art</h5>
                                    <p class="small text-muted mb-0">Up to 35% off</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- CTA Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                            <a href="products.php?on_sale=1" class="btn btn-primary btn-lg px-5">
                                Shop Now <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="#featured" class="btn btn-outline-dark btn-lg px-4">
                                View All Deals
                            </a>
                        </div>
                        
                        <!-- Benefits -->
                        <div class="d-flex flex-wrap justify-content-center gap-4 text-muted">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-truck text-success me-2"></i>
                                <span>Free Shipping Over $50</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-undo text-success me-2"></i>
                                <span>30-Day Returns</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-lock text-success me-2"></i>
                                <span>Secure Checkout</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="testimonial-rating text-warning mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="mb-4">"I was skeptical about ordering furniture online, but the team went above and beyond to ensure I was completely satisfied. The craftsmanship is outstanding!"</p>
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" class="rounded-circle" width="60" height="60" alt="Michael Chen">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 fw-bold">Michael Chen</h6>
                            <span class="text-muted small">Homeowner, CA</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6 mx-auto">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="testimonial-rating text-warning mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                    <p class="mb-4">"Beautiful designs and great customer service. The only reason for 4 stars is that I wish there were more color options available for the sofa I purchased."</p>
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" class="rounded-circle" width="60" height="60" alt="Emily Rodriguez">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 fw-bold">Emily Rodriguez</h6>
                            <span class="text-muted small">Frequent Shopper, TX</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-primary px-4">View More Testimonials</a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section py-5 bg-gradient-primary text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <i class="fas fa-envelope-open-text display-1 text-white-50 opacity-25"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3 position-relative">Stay Updated</h2>
                    <p class="lead mb-4 position-relative">Subscribe to our newsletter for exclusive offers, new arrivals, and design inspiration</p>
                    
                    <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
                        <div class="card-body p-4 p-md-5">
                            <form class="newsletter-form needs-validation" novalidate>
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <div class="form-floating">
                                            <input type="email" class="form-control form-control-lg" id="newsletterEmail" placeholder="name@example.com" required>
                                            <label for="newsletterEmail">Your email address</label>
                                            <div class="invalid-feedback text-start">Please enter a valid email address.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-grid">
                                        <button class="btn btn-dark btn-lg h-100" type="submit">
                                            <span class="d-none d-md-inline">Subscribe</span>
                                            <i class="fas fa-paper-plane ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-check mt-3 text-start">
                                    <input class="form-check-input" type="checkbox" id="newsletterTerms" required>
                                    <label class="form-check-label small" for="newsletterTerms">
                                        I agree to receive marketing emails in accordance with our <a href="/privacy" class="text-white-50 text-decoration-underline">Privacy Policy</a>
                                    </label>
                                    <div class="invalid-feedback">You must agree before subscribing.</div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-center gap-4 mt-4">
                        <div class="text-center">
                            <div class="h4 mb-1 fw-bold">10K+</div>
                            <div class="small">Happy Subscribers</div>
                        </div>
                        <div class="vr text-white-50"></div>
                        <div class="text-center">
                            <div class="h4 mb-1 fw-bold">24/7</div>
                            <div class="small">Customer Support</div>
                        </div>
                        <div class="vr text-white-50 d-none d-md-block"></div>
                        <div class="text-center d-none d-md-block">
                            <div class="h4 mb-1 fw-bold">100%</div>
                            <div class="small">Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Badges -->
<section class="trust-badges mb-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-sm-4 col-md-2">
                <div class="trust-badge text-center">
                    <div class="trust-icon mb-2">
                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                    </div>
                    <div class="trust-text small">Secure Payments</div>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <div class="trust-badge text-center">
                    <div class="trust-icon mb-2">
                        <i class="fas fa-truck fa-2x text-primary"></i>
                    </div>
                    <div class="trust-text small">Free Shipping Over $50</div>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <div class="trust-badge text-center">
                    <div class="trust-icon mb-2">
                        <i class="fas fa-undo fa-2x text-primary"></i>
                    </div>
                    <div class="trust-text small">30-Day Returns</div>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <div class="trust-badge text-center">
                    <div class="trust-icon mb-2">
                        <i class="fas fa-headset fa-2x text-primary"></i>
                    </div>
                    <div class="trust-text small">24/7 Support</div>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <div class="trust-badge text-center">
                    <div class="trust-icon mb-2">
                        <i class="fas fa-award fa-2x text-primary"></i>
                    </div>
                    <div class="trust-text small">Quality Guaranteed</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick View Modal -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-6">
                        <div class="quick-view-gallery">
                            <div class="quick-view-main-img">
                                <img src="" alt="Product" class="img-fluid" id="quickViewMainImg">
                            </div>
                            <div class="quick-view-thumbnails">
                                <!-- Thumbnails will be added via JavaScript -->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 p-4">
                        <div class="product-details">
                            <h2 class="h4 mb-2" id="quickViewTitle">Product Title</h2>
                            <div class="product-rating mb-3">
                                <div class="stars">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <a href="#reviews" class="ms-2 small">(24 reviews)</a>
                            </div>
                            
                            <div class="product-price mb-4">
                                <span class="h4 text-primary me-2" id="quickViewPrice">$129.99</span>
                                <del class="text-muted" id="quickViewOldPrice">$149.99</del>
                                <span class="badge bg-danger ms-2" id="quickViewDiscount">-15%</span>
                            </div>
                            
                            <p class="text-muted mb-4" id="quickViewDescription">Product description will be loaded here...</p>
                            
                            <form class="mb-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Color</label>
                                        <div class="color-options d-flex">
                                            <div class="form-check me-2">
                                                <input class="form-check-input" type="radio" name="color" id="colorBlack" checked>
                                                <label class="form-check-label color-option color-black" for="colorBlack" title="Black"></label>
                                            </div>
                                            <div class="form-check me-2">
                                                <input class="form-check-input" type="radio" name="color" id="colorWhite">
                                                <label class="form-check-label color-option color-white" for="colorWhite" title="White"></label>
                                            </div>
                                            <div class="form-check me-2">
                                                <input class="form-check-input" type="radio" name="color" id="colorBlue">
                                                <label class="form-check-label color-option color-blue" for="colorBlue" title="Blue"></label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="quantity" class="form-label">Quantity</label>
                                        <div class="input-group quantity-selector" style="max-width: 150px;">
                                            <button class="btn btn-outline-secondary" type="button" id="decrementQty">-</button>
                                            <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="10">
                                            <button class="btn btn-outline-secondary" type="button" id="incrementQty">+</button>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-2">
                                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-lg w-100">
                                            <i class="far fa-heart me-2"></i>Add to Wishlist
                                        </button>
                                    </div>
                                </div>
                            </form>
                            
                            <div class="product-meta">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="text-muted me-2">SKU:</span>
                                    <span id="quickViewSku">N/A</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="text-muted me-2">Category:</span>
                                    <a href="#" class="text-decoration-none" id="quickViewCategory">Home Decor</a>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="text-muted me-2">Share:</span>
                                    <div class="social-share">
                                        <a href="#" class="me-2"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="me-2"><i class="fab fa-pinterest"></i></a>
                                        <a href="#" class="me-2"><i class="fab fa-whatsapp"></i></a>
                                        <a href="#" class="me-2"><i class="far fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add to Cart Success Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="addToCartToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <strong class="me-auto">Success!</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle text-success me-2"></i>
                <span>Product has been added to your cart!</span>
            </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-2">
                <a href="cart.php" class="btn btn-sm btn-outline-light me-md-2">View Cart</a>
                <a href="checkout.php" class="btn btn-sm btn-light">Checkout</a>
            </div>
        </div>
    </div>
</div>

<?php 
// Add JavaScript for enhanced functionality
?>
<script>
// Document ready
$(document).ready(function($) {
    // Initialize tooltips
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Initialize product carousel
    if ($('#productCarousel').length) {
        $('#productCarousel').carousel({
            interval: 5000
        });
    }

    // Add to cart functionality
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var productName = $(this).data('product-name');
        var productPrice = $(this).data('product-price');
        
        // Show success message
        var toast = new bootstrap.Toast(document.getElementById('addToCartToast'));
        $('#toastMessage').text(productName + ' added to cart!');
        toast.show();
        
        // Update cart count
        var cartCount = parseInt($('.cart-count').text()) || 0;
        $('.cart-count').text(cartCount + 1).removeClass('d-none');
    });

    // Quick view functionality
    $('.quick-view').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        
        // In a real application, you would fetch the product data via AJAX
        // For demo purposes, we'll use a placeholder
        $.get('api/product/' + productId)
            .done(function(data) {
                if (data) {
                    $('#quickViewTitle').text(data.name || 'Product');
                    $('#quickViewPrice').text('$' + (data.price || 0).toFixed(2));
                    
                    if (data.discount_price) {
                        $('#quickViewOldPrice').text('$' + (data.original_price || 0).toFixed(2)).show();
                        var discount = Math.round((1 - ((data.price || 0) / (data.original_price || 1))) * 100);
                        $('#quickViewDiscount').text('-' + discount + '%').show();
                    } else {
                        $('#quickViewOldPrice').hide();
                        $('#quickViewDiscount').hide();
                    }
                    
                    $('#quickViewDescription').text(data.description || 'No description available');
                    $('#quickViewSku').text(data.sku || 'N/A');
                    $('#quickViewCategory').text(data.category || 'Uncategorized');
                    
                    // Update main image
                    if (data.image_url) {
                        $('#quickViewMainImg').attr('src', data.image_url);
                    }
                    
                    // Update thumbnails
                    var thumbnails = '';
                    if (data.images && data.images.length > 0) {
                        data.images.forEach(function(image, index) {
                            var active = index === 0 ? 'active' : '';
                            thumbnails += '<div class="thumbnail ' + active + '" data-image="' + image + '">' +
                                         '<img src="' + image + '" class="img-fluid" alt="Thumbnail">' +
                                         '</div>';
                        });
                    }
                    $('.quick-view-thumbnails').html(thumbnails);
                    
                    // Show the modal
                    var quickViewModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
                    quickViewModal.show();
                }
            })
            .fail(function() {
                alert('Failed to load product details. Please try again.');
            });
    });

    // Wishlist functionality
    $('.wishlist-btn').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var $icon = $(this).find('i');
        
        // Toggle wishlist icon
        if ($icon.hasClass('far')) {
            $icon.removeClass('far').addClass('fas text-danger');
            // Add to wishlist logic here
        } else {
            $icon.removeClass('fas text-danger').addClass('far');
            // Remove from wishlist logic here
        }
    });

    // Thumbnail click handler
    $(document).on('click', '.quick-view-thumbnails .thumbnail', function() {
        var newSrc = $(this).data('image');
        if (newSrc) {
            $('#quickViewMainImg').attr('src', newSrc);
            $('.quick-view-thumbnails .thumbnail').removeClass('active');
            $(this).addClass('active');
        }
    });

    // Newsletter subscription
    $('.newsletter-form').on('submit', function(e) {
        e.preventDefault();
        var email = $(this).find('input[type="email"]').val().trim();
        
        if (email) {
            // In a real application, you would send this to your server
            alert('Thank you for subscribing with ' + email);
            $(this).find('input[type="email"]').val('');
        }
    });

    // Initialize image zoom on product hover
    $('.product-thumb').hover(
        function() {
            $(this).find('img').addClass('zoomed');
        },
        function() {
            $(this).find('img').removeClass('zoomed');
        }
    );
});
</script>

<!-- Main JavaScript Initialization -->
<script>
$(document).ready(function() {
    // Initialize carousels if owlCarousel is loaded
    if (typeof $.fn.owlCarousel === 'function') {
        $(".owl-carousel").owlCarousel({
            loop: true,
            margin: 20,
            nav: true,
            dots: false,
            responsive: {
                0: { items: 1 },
                576: { items: 2 },
                768: { items: 3 },
                992: { items: 4 },
                1200: { items: 5 }
            }
        });
    }

    // Countdown timer
    $('.countdown-timer').each(function() {
        var $timer = $(this);
        var endDate = $timer.data('end-date');
        var countDownDate = new Date(endDate).getTime();
        
        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;
            
            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            $timer.find('.days').text(days.toString().padStart(2, '0'));
            $timer.find('.hours').text(hours.toString().padStart(2, '0'));
            $timer.find('.minutes').text(minutes.toString().padStart(2, '0'));
            $timer.find('.seconds').text(seconds.toString().padStart(2, '0'));
            
            if (distance < 0) {
                clearInterval(x);
                $timer.html('<div class="text-center">Sale has ended!</div>');
            }
        }, 1000);
    });

    // Quantity selector
    $('.quantity-selector .btn').on('click', function() {
        var input = $(this).siblings('input');
        var currentVal = parseInt(input.val()) || 0;
        
        if ($(this).attr('id') === 'incrementQty') {
            var max = parseInt(input.attr('max')) || 10;
            if (currentVal < max) {
                input.val(currentVal + 1);
            }
        } else {
            var min = parseInt(input.attr('min')) || 1;
            if (currentVal > min) {
                input.val(currentVal - 1);
            }
        }
    });

    // Quick view modal
    $('.quick-view').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        
        // In a real application, you would fetch the product data via AJAX
        // For demo purposes, we'll use a placeholder
        $.get('api/product/' + productId)
            .done(function(data) {
                if (data) {
                    $('#quickViewTitle').text(data.name || 'Product');
                    $('#quickViewPrice').text('$' + (data.price || 0).toFixed(2));
                    
                    if (data.discount_price) {
                        $('#quickViewOldPrice').text('$' + (data.original_price || 0).toFixed(2)).show();
                        var discount = Math.round((1 - ((data.price || 0) / (data.original_price || 1))) * 100);
                        $('#quickViewDiscount').text('-' + discount + '%').show();
                    } else {
                        $('#quickViewOldPrice').hide();
                        $('#quickViewDiscount').hide();
                    }
                    
                    $('#quickViewDescription').text(data.description || 'No description available');
                    $('#quickViewSku').text(data.sku || 'N/A');
                    $('#quickViewCategory').text(data.category || 'Uncategorized');
                    
                    // Update main image
                    if (data.image_url) {
                        $('#quickViewMainImg').attr('src', data.image_url);
                    }
                    
                    // Update thumbnails
                    var thumbnails = '';
                    if (data.images && data.images.length > 0) {
                        data.images.forEach(function(image, index) {
                            var active = index === 0 ? 'active' : '';
                            thumbnails += '<div class="thumbnail ' + active + '" data-image="' + image + '">' +
                                         '<img src="' + image + '" class="img-fluid" alt="Thumbnail">' +
                                         '</div>';
                        });
                    }
                    $('.quick-view-thumbnails').html(thumbnails);
                    
                    // Show the modal
                    var quickViewModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
                    quickViewModal.show();
                }
            })
            .fail(function() {
                alert('Failed to load product details. Please try again.');
            });
    });

    // Initialize tooltips
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Initialize product carousel
    if ($('#productCarousel').length) {
        $('#productCarousel').carousel({
            interval: 5000
        });
    }

    // Add to cart functionality
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var productName = $(this).data('product-name');
        var productPrice = $(this).data('product-price');
        
        // Show success message
        var toast = new bootstrap.Toast(document.getElementById('addToCartToast'));
        $('#toastMessage').text(productName + ' added to cart!');
        toast.show();
        
        // Update cart count
        var cartCount = parseInt($('.cart-count').text()) || 0;
        $('.cart-count').text(cartCount + 1).removeClass('d-none');
    });

    // Quick view functionality
    $('.quick-view').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        // In a real application, you would fetch the product data via AJAX
        // For now, we'll just show the modal
        $('#quickViewModal').modal('show');
    });

    // Wishlist functionality
    $('.wishlist-btn').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var $icon = $(this).find('i');
        
        // Toggle wishlist icon
        if ($icon.hasClass('far')) {
            $icon.removeClass('far').addClass('fas text-danger');
            // Add to wishlist logic here
        } else {
            $icon.removeClass('fas text-danger').addClass('far');
            // Remove from wishlist logic here
        }
    });

    // Thumbnail click handler
    $(document).on('click', '.quick-view-thumbnails .thumbnail', function() {
        var newSrc = $(this).data('image');
        if (newSrc) {
            $('#quickViewMainImg').attr('src', newSrc);
            $('.quick-view-thumbnails .thumbnail').removeClass('active');
            $(this).addClass('active');
        }
    });

    // Newsletter subscription
    $('.newsletter-form').on('submit', function(e) {
        e.preventDefault();
        var email = $(this).find('input[type="email"]').val().trim();
        
        if (email) {
            // In a real application, you would send this to your server
            alert('Thank you for subscribing with ' + email);
            $(this).find('input[type="email"]').val('');
        }
    });

    // Initialize image zoom on product hover
    $('.product-thumb').hover(
        function() {
            $(this).find('img').addClass('zoomed');
        },
        function() {
            $(this).find('img').removeClass('zoomed');
        }
    );
});
</script>

<!-- About Us Section -->
<section class="about-section py-7 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="position-relative">
                    <!-- Main image with floating elements -->
                    <div class="position-relative rounded-4 overflow-hidden shadow-lg" style="transform: perspective(1000px) rotateY(-5deg);">
                        <img src="/project/assets/images/about-hero.jpg" alt="Our Workshop" class="img-fluid w-100">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-20"></div>
                        
                        <!-- Floating stats -->
                        <div class="position-absolute top-0 end-0 m-4">
                            <div class="bg-white p-3 rounded-4 shadow-sm text-center" style="width: 110px;">
                                <div class="h4 fw-bold text-primary mb-1">15+</div>
                                <div class="small text-muted">Years Experience</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 ps-lg-5">
                <h2 class="display-5 fw-bold mb-4">Crafting Beautiful Homes Since 2008</h2>
                <p class="lead text-muted mb-4">With over 15 years of experience in home decor, we bring you the finest selection of handcrafted pieces that transform houses into homes.</p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <div class="d-flex align-items-center me-4">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span>100% Satisfaction Guarantee</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span>Free Shipping Over $99</span>
                    </div>
                </div>
                <a href="/project/about.php" class="btn btn-primary btn-lg px-4">Our Story</a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="newsletter-box p-4 p-lg-5 rounded-3 shadow-sm" style="background: #fff; border: 1px solid rgba(0,0,0,0.05);">
                    <span class="d-block text-uppercase text-primary fw-bold mb-2">Stay Updated</span>
                    <h2 class="mb-4" style="color: #2c3e50;">Subscribe to Our Newsletter</h2>
                    <p class="lead mb-4" style="color: #6c757d;">Get the latest updates on new products, special offers, and design inspiration.</p>
                    
                    <form class="newsletter-form" id="newsletterForm" action="#" method="POST">
                        <div class="input-group input-group-lg">
                            <input type="email" name="email" class="form-control border-end-0" placeholder="Enter your email address" required style="border-color: #dee2e6;">
                            <button class="btn btn-primary px-4" type="submit" style="background: #8B5A2B; border-color: #7a4e24;">Subscribe</button>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="privacyPolicy" required>
                            <label class="form-check-label small text-muted" for="privacyPolicy">
                                I agree to the <a href="/project/privacy-policy.php" class="text-decoration-underline" style="color: #8B5A2B;">Privacy Policy</a>
                            </label>
                        </div>
                    </form>
                    
                    <div class="mt-4">
                        <p class="small text-muted mb-2">By subscribing, you agree to our <a href="/project/terms.php" class="text-decoration-underline" style="color: #8B5A2B;">Terms of Service</a></p>
                        <div class="social-links mt-4">
                            <a href="#" class="me-3" style="color: #8B5A2B;"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="me-3" style="color: #8B5A2B;"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="me-3" style="color: #8B5A2B;"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#" style="color: #8B5A2B;"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>