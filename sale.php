<?php
$page_title = "Sale - Artisan Home Decor";
$page_description = "Discover amazing deals on handcrafted home decor and furniture.";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="py-5 bg-danger bg-opacity-10">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sale</li>
                    </ol>
                </nav>
                <h1 class="fw-bold mb-3">Sale</h1>
                <p class="lead">Limited time offers on selected items. Shop now before they're gone!</p>
                <div class="sale-countdown bg-white p-3 rounded-3 shadow-sm d-inline-block">
                    <div class="d-flex align-items-center">
                        <div class="text-center me-3">
                            <div class="fw-bold fs-4" id="sale-days">07</div>
                            <div class="small text-muted">Days</div>
                        </div>
                        <div class="text-center me-3">
                            <div class="fw-bold fs-4" id="sale-hours">23</div>
                            <div class="small text-muted">Hours</div>
                        </div>
                        <div class="text-center me-3">
                            <div class="fw-bold fs-4" id="sale-minutes">45</div>
                            <div class="small text-muted">Mins</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold fs-4" id="sale-seconds">12</div>
                            <div class="small text-muted">Secs</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/800x500" alt="Sale" class="img-fluid rounded-3">
            </div>
        </div>
    </div>
</section>

<!-- Featured Deals -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold mb-0">Featured Deals</h2>
            <div class="d-flex align-items-center">
                <span class="me-2">Sort by:</span>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option>% Off - High to Low</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Most Popular</option>
                </select>
            </div>
        </div>

        <div class="row g-4">
            <?php
            // Sample sale items data
            $sale_items = [
                [
                    'id' => 301,
                    'name' => 'Leather Recliner Sofa',
                    'price' => 899.99,
                    'original_price' => 1299.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Sofas',
                    'discount' => 31,
                    'rating' => 4.7,
                    'stock' => 5
                ],
                [
                    'id' => 302,
                    'name' => 'Rustic Dining Table Set',
                    'price' => 749.99,
                    'original_price' => 999.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Dining',
                    'discount' => 25,
                    'rating' => 4.8,
                    'stock' => 3
                ],
                [
                    'id' => 303,
                    'name' => 'Velvet Sectional Sofa',
                    'price' => 1599.99,
                    'original_price' => 1999.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Sofas',
                    'discount' => 20,
                    'rating' => 4.9,
                    'stock' => 2
                ],
                [
                    'id' => 304,
                    'name' => 'Industrial Bookshelf',
                    'price' => 299.99,
                    'original_price' => 399.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Storage',
                    'discount' => 25,
                    'rating' => 4.6,
                    'stock' => 7
                ],
                [
                    'id' => 305,
                    'name' => 'Marble Coffee Table',
                    'price' => 449.99,
                    'original_price' => 599.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Tables',
                    'discount' => 25,
                    'rating' => 4.7,
                    'stock' => 4
                ],
                [
                    'id' => 306,
                    'name' => 'Upholstered Bed Frame',
                    'price' => 699.99,
                    'original_price' => 899.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Beds',
                    'discount' => 22,
                    'rating' => 4.8,
                    'stock' => 1
                ],
                [
                    'id' => 307,
                    'name' => 'Mid-Century Credenza',
                    'price' => 799.99,
                    'original_price' => 1099.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Storage',
                    'discount' => 27,
                    'rating' => 4.9,
                    'stock' => 2
                ],
                [
                    'id' => 308,
                    'name' => 'Velvet Armchair',
                    'price' => 349.99,
                    'original_price' => 499.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Chairs',
                    'discount' => 30,
                    'rating' => 4.7,
                    'stock' => 0
                ]
            ];

            foreach ($sale_items as $item) {
                echo '<div class="col-md-6 col-lg-4 col-xl-3">';
                echo '    <div class="card product-card h-100 border-0 shadow-sm position-relative">';
                echo '        <div class="position-relative">';
                echo '            <img src="' . $item['image'] . '" class="card-img-top" alt="' . $item['name'] . '">';
                echo '            <div class="product-badges">';
                echo '                <span class="badge bg-danger">' . $item['discount'] . '% OFF</span>';
                if ($item['stock'] > 0 && $item['stock'] <= 5) {
                    echo '                <span class="badge bg-warning text-dark">Only ' . $item['stock'] . ' left</span>';
                }
                if ($item['stock'] === 0) {
                    echo '                <span class="badge bg-secondary">Out of Stock</span>';
                }
                echo '            </div>';
                echo '            <div class="product-actions">';
                echo '                <button class="btn btn-sm btn-outline-secondary rounded-circle me-2" title="Add to Wishlist"><i class="far fa-heart"></i></button>';
                echo '                <button class="btn btn-sm btn-outline-primary rounded-circle" title="Quick View"><i class="fas fa-eye"></i></button>';
                echo '            </div>';
                echo '        </div>';
                echo '        <div class="card-body text-center">';
                echo '            <span class="badge bg-light text-dark mb-2">' . $item['category'] . '</span>';
                echo '            <h5 class="card-title"><a href="product.php?id=' . $item['id'] . '" class="text-decoration-none text-dark">' . $item['name'] . '</a></h5>';
                echo '            <div class="rating mb-2">';
                for ($i = 1; $i <= 5; $i++) {
                    $starClass = $i <= floor($item['rating']) ? 'fas fa-star text-warning' : 'far fa-star';
                    echo '<i class="' . $starClass . '"></i>';
                }
                echo '                <span class="small ms-1">(' . $item['rating'] . ')</span>';
                echo '            </div>';
                echo '            <p class="h5 text-primary mb-0">$' . number_format($item['price'], 2) . ' <small class="text-muted text-decoration-line-through">$' . number_format($item['original_price'], 2) . '</small></p>';
                echo '            <div class="d-grid gap-2 mt-3">';
                if ($item['stock'] > 0) {
                    echo '                <button class="btn btn-danger" onclick="addToCart(' . $item['id'] . ', 1)">
                                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                        </button>';
                } else {
                    echo '                <button class="btn btn-outline-secondary" disabled>Out of Stock</button>';
                }
                echo '            </div>';
                echo '        </div>';
                echo '    </div>';
                echo '</div>';
            }
            ?>
        </div>
        
        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</section>

<!-- Categories on Sale -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Shop by Category</h2>
                <p class="lead text-muted">More deals in these categories</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-6 col-md-4 col-lg-2">
                <a href="sale.php?category=sofas" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/300x200" class="card-img" alt="Sofas">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h5 class="text-white mb-0">Sofas</h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-2">
                <a href="sale.php?category=chairs" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/300x200" class="card-img" alt="Chairs">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h5 class="text-white mb-0">Chairs</h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-2">
                <a href="sale.php?category=tables" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/300x200" class="card-img" alt="Tables">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h5 class="text-white mb-0">Tables</h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-2">
                <a href="sale.php?category=beds" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/300x200" class="card-img" alt="Beds">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h5 class="text-white mb-0">Beds</h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-2">
                <a href="sale.php?category=storage" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/300x200" class="card-img" alt="Storage">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h5 class="text-white mb-0">Storage</h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-2">
                <a href="sale.php?category=lighting" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/300x200" class="card-img" alt="Lighting">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h5 class="text-white mb-0">Lighting</h5>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-primary text-white p-4 p-lg-5 rounded-3">
                    <div class="row align-items-center">
                        <div class="col-lg-8 mb-4 mb-lg-0">
                            <h3 class="fw-bold mb-3">Get 15% Off Your First Order</h3>
                            <p class="mb-0">Subscribe to our newsletter and be the first to know about exclusive deals and new arrivals.</p>
                        </div>
                        <div class="col-lg-4">
                            <form>
                                <div class="input-group">
                                    <input type="email" class="form-control" placeholder="Your email">
                                    <button class="btn btn-light" type="submit">
                                        <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<style>
.sale-countdown {
    background: linear-gradient(135deg, #ff4d4d, #ff1a1a);
    color: white;
    border: none;
}

.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.product-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 2;
}

.product-badges .badge {
    margin-right: 5px;
    font-size: 0.7rem;
    padding: 0.35em 0.65em;
    display: block;
    margin-bottom: 5px;
}

.product-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 2;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-actions {
    opacity: 1;
}

.category-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.4);
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.category-card:hover .category-overlay {
    opacity: 1;
}

.rating {
    color: #ffc107;
    font-size: 0.9rem;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
    .sale-countdown {
        width: 100%;
    }
    
    .sale-countdown > div {
        width: 100%;
        justify-content: space-between;
    }
}
</style>

<script>
// Countdown timer for the sale
function updateCountdown() {
    // Set the date we're counting down to (7 days from now)
    const countDownDate = new Date();
    countDownDate.setDate(countDownDate.getDate() + 7);
    countDownDate.setHours(23, 59, 59, 999);
    
    // Update the countdown every 1 second
    const x = setInterval(function() {
        // Get today's date and time
        const now = new Date().getTime();
        
        // Find the distance between now and the countdown date
        const distance = countDownDate - now;
        
        // Time calculations for days, hours, minutes and seconds
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // Output the result in elements with corresponding ids
        document.getElementById("sale-days").innerHTML = days.toString().padStart(2, '0');
        document.getElementById("sale-hours").innerHTML = hours.toString().padStart(2, '0');
        document.getElementById("sale-minutes").innerHTML = minutes.toString().padStart(2, '0');
        document.getElementById("sale-seconds").innerHTML = seconds.toString().padStart(2, '0');
        
        // If the countdown is over, clear the interval
        if (distance < 0) {
            clearInterval(x);
            document.getElementById("sale-days").innerHTML = "00";
            document.getElementById("sale-hours").innerHTML = "00";
            document.getElementById("sale-minutes").innerHTML = "00";
            document.getElementById("sale-seconds").innerHTML = "00";
        }
    }, 1000);
}

// Start the countdown when the page loads
window.onload = updateCountdown;

// Function to add item to cart
function addToCart(productId, quantity) {
    // In a real application, this would make an AJAX call to add the item to the cart
    console.log(`Added ${quantity} of product ${productId} to cart`);
    
    // Show a toast notification
    const toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 end-0 m-3 p-3 bg-success text-white rounded-3';
    toast.style.zIndex = '1100';
    toast.role = 'alert';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>
            <div>Item added to cart!</div>
        </div>
    `;
    document.body.appendChild(toast);
    
    // Remove the toast after 3 seconds
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
