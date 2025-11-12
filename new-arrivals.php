<?php
$page_title = "New Arrivals - Artisan Home Decor";
$page_description = "Discover our latest handcrafted home decor and furniture pieces.";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">New Arrivals</li>
                    </ol>
                </nav>
                <h1 class="fw-bold mb-3">New Arrivals</h1>
                <p class="lead">Discover our latest collection of handcrafted home decor and furniture pieces.</p>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/800x500" alt="New Arrivals" class="img-fluid rounded-3">
            </div>
        </div>
    </div>
</section>

<!-- New Arrivals Grid -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold mb-0">Just Added</h2>
            <div class="d-flex align-items-center">
                <span class="me-2">Sort by:</span>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option>Newest First</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Most Popular</option>
                </select>
            </div>
            </div>
        </div>

        <div class="row g-4">
            <?php
            // Sample new arrivals data - in a real app, this would come from a database
            // with a 'date_added' column to sort by
            $new_arrivals = [
                [
                    'id' => 201,
                    'name' => 'Minimalist Oak Coffee Table',
                    'price' => 349.99,
                    'original_price' => 399.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Tables',
                    'is_new' => true,
                    'is_sale' => true,
                    'rating' => 4.8
                ],
                [
                    'id' => 202,
                    'name' => 'Ceramic Table Lamp',
                    'price' => 89.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Lighting',
                    'is_new' => true,
                    'rating' => 4.5
                ],
                [
                    'id' => 203,
                    'name' => 'Linen Throw Pillow Set',
                    'price' => 69.99,
                    'original_price' => 89.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Home Decor',
                    'is_new' => true,
                    'is_sale' => true,
                    'rating' => 4.7
                ],
                [
                    'id' => 204,
                    'name' => 'Mid-Century Armchair',
                    'price' => 429.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Chairs',
                    'is_new' => true,
                    'rating' => 4.9
                ],
                [
                    'id' => 205,
                    'name' => 'Geometric Wall Art',
                    'price' => 149.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Wall Decor',
                    'is_new' => true,
                    'rating' => 4.6
                ],
                [
                    'id' => 206,
                    'name' => 'Marble & Wood Side Table',
                    'price' => 199.99,
                    'original_price' => 249.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Tables',
                    'is_new' => true,
                    'is_sale' => true,
                    'rating' => 4.8
                ],
                [
                    'id' => 207,
                    'name' => 'Velvet Sofa',
                    'price' => 1299.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Sofas',
                    'is_new' => true,
                    'rating' => 5.0
                ],
                [
                    'id' => 208,
                    'name' => 'Rattan Pendant Light',
                    'price' => 159.99,
                    'image' => 'https://via.placeholder.com/400x300',
                    'category' => 'Lighting',
                    'is_new' => true,
                    'rating' => 4.7
                ]
            ];

            foreach ($new_arrivals as $item) {
                echo '<div class="col-md-6 col-lg-4 col-xl-3">';
                echo '    <div class="card product-card h-100 border-0 shadow-sm">';
                echo '        <div class="position-relative">';
                echo '            <img src="' . $item['image'] . '" class="card-img-top" alt="' . $item['name'] . '">';
                echo '            <div class="product-badges">';
                if ($item['is_new']) {
                    echo '                <span class="badge bg-success">New</span>';
                }
                if (isset($item['is_sale']) && $item['is_sale']) {
                    $discount = round((($item['original_price'] - $item['price']) / $item['original_price']) * 100);
                    echo '                <span class="badge bg-danger">' . $discount . '% Off</span>';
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
                if (isset($item['original_price'])) {
                    echo '            <p class="h5 text-primary mb-0">$' . number_format($item['price'], 2) . ' <small class="text-muted text-decoration-line-through">$' . number_format($item['original_price'], 2) . '</small></p>';
                } else {
                    echo '            <p class="h5 text-primary mb-0">$' . number_format($item['price'], 2) . '</p>';
                }
                echo '            <button class="btn btn-outline-primary w-100 mt-3">Add to Cart</button>';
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
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</section>

<!-- Categories -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Shop by Category</h2>
                <p class="lead text-muted">Browse our newest items by category</p>
            </div>
        </div>
        
        <div class="row g-4
            <div class="col-6 col-md-3">
                <a href="shop/category/furniture.php" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/400x300" class="card-img" alt="Furniture">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h3 class="text-white mb-0">Furniture</h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-3">
                <a href="shop/category/lighting.php" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/400x300" class="card-img" alt="Lighting">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h3 class="text-white mb-0">Lighting</h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-3">
                <a href="shop/category/home-decor.php" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/400x300" class="card-img" alt="Home Decor">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h3 class="text-white mb-0">Home Decor</h3>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-6 col-md-3">
                <a href="shop/category/rugs.php" class="text-decoration-none">
                    <div class="card category-card border-0 rounded-3 overflow-hidden shadow-sm">
                        <img src="https://via.placeholder.com/400x300" class="card-img" alt="Rugs">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h3 class="text-white mb-0">Rugs</h3>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="p-4 p-lg-5 bg-light rounded-3">
                    <h3 class="fw-bold mb-3">Get the Latest Updates</h3>
                    <p class="text-muted mb-4">Be the first to know about new arrivals, exclusive offers, and design inspiration.</p>
                    <form class="row g-2 justify-content-center">
                        <div class="col-md-8">
                            <input type="email" class="form-control form-control-lg" placeholder="Enter your email">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-primary btn-lg w-100">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<style>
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
}

.category-card:hover .category-overlay {
    opacity: 1;
}

.rating {
    color: #ffc107;
    font-size: 0.9rem;
}
</style>
