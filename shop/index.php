<?php
$page_title = "Shop - Artisan Home Decor";
$page_description = "Browse our collection of handcrafted home decor items, furniture, and accessories.";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-3">Shop Our Collection</h1>
                <p class="lead mb-4">Discover unique, handcrafted home decor items that tell a story.</p>
                <a href="#featured" class="btn btn-primary btn-lg">Shop Now</a>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/800x500" alt="Featured Products" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Shop by Category -->
<section id="categories" class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="fw-bold">Shop by Category</h2>
            <p class="text-muted">Explore our curated collections</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="Furniture">
                    <div class="card-body text-center">
                        <h5 class="card-title">Furniture</h5>
                        <p class="card-text">Handcrafted pieces for every room</p>
                        <a href="category/furniture.php" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="Lighting">
                    <div class="card-body text-center">
                        <h5 class="card-title">Lighting</h5>
                        <p class="card-text">Illuminate your space in style</p>
                        <a href="category/lighting.php" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="Decor">
                    <div class="card-body text-center">
                        <h5 class="card-title">Home Decor</h5>
                        <p class="card-text">Unique accents for your home</p>
                        <a href="category/decor.php" class="btn btn-outline-primary">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="featured" class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="fw-bold">Featured Products</h2>
            <p class="text-muted">Handpicked just for you</p>
        </div>
        <div class="row g-4">
            <?php
            // Sample product data - in a real app, this would come from a database
            $products = [
                [
                    'id' => 1,
                    'name' => 'Handcrafted Wooden Chair',
                    'price' => 199.99,
                    'image' => 'https://images.unsplash.com/photo-1762770663487-6c03bb94fe84?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1974',
                    'category' => 'Furniture',
                    'rating' => 4.5
                ],
                [
                    'id' => 2,
                    'name' => 'Ceramic Table Lamp',
                    'price' => 89.99,
                    'image' => 'https://via.placeholder.com/300x300',
                    'category' => 'Lighting',
                    'rating' => 4.2
                ],
                [
                    'id' => 3,
                    'name' => 'Linen Throw Pillow',
                    'price' => 39.99,
                    'image' => 'https://via.placeholder.com/300x300',
                    'category' => 'Textiles',
                    'rating' => 4.8
                ],
                [
                    'id' => 4,
                    'name' => 'Abstract Wall Art',
                    'price' => 149.99,
                    'image' => 'https://via.placeholder.com/300x300',
                    'category' => 'Wall Decor',
                    'rating' => 4.7
                ]
            ];

            foreach ($products as $product) {
                echo '<div class="col-md-6 col-lg-3">';
                echo '    <div class="card product-card h-100 border-0 shadow-sm">';
                echo '        <div class="position-relative">';
                echo '            <img src="' . $product['image'] . '" class="card-img-top" alt="' . $product['name'] . '">';
                echo '            <div class="product-actions">';
                echo '                <button class="btn btn-sm btn-outline-secondary rounded-circle me-2" title="Add to Wishlist"><i class="far fa-heart"></i></button>';
                echo '                <button class="btn btn-sm btn-outline-primary rounded-circle" title="Quick View"><i class="fas fa-eye"></i></button>';
                echo '            </div>';
                echo '        </div>';
                echo '        <div class="card-body text-center">';
                echo '            <span class="badge bg-light text-dark mb-2">' . $product['category'] . '</span>';
                echo '            <h5 class="card-title"><a href="product.php?id=' . $product['id'] . '" class="text-decoration-none text-dark">' . $product['name'] . '</a></h5>';
                echo '            <div class="rating mb-2">';
                for ($i = 1; $i <= 5; $i++) {
                    $starClass = $i <= floor($product['rating']) ? 'fas fa-star text-warning' : 'far fa-star';
                    echo '<i class="' . $starClass . '"></i>';
                }
                echo '                <span class="small ms-1">(' . $product['rating'] . ')</span>';
                echo '            </div>';
                echo '            <p class="h5 text-primary mb-3">$' . number_format($product['price'], 2) . '</p>';
                echo '            <button class="btn btn-outline-primary w-100">Add to Cart</button>';
                echo '        </div>';
                echo '    </div>';
                echo '</div>';
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Shop by Room -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="fw-bold">Shop by Room</h2>
            <p class="text-muted">Find the perfect pieces for every space</p>
        </div>
        <div class="row g-4">
            <div class="col-6 col-md-4 col-lg-2">
                <a href="room/living-room.php" class="text-decoration-none">
                    <div class="card border-0 text-center h-100">
                        <div class="p-3">
                            <i class="fas fa-couch fa-3x mb-3 text-primary"></i>
                            <h6 class="mb-0">Living Room</h6>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="room/bedroom.php" class="text-decoration-none">
                    <div class="card border-0 text-center h-100">
                        <div class="p-3">
                            <i class="fas fa-bed fa-3x mb-3 text-primary"></i>
                            <h6 class="mb-0">Bedroom</h6>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="room/dining-room.php" class="text-decoration-none">
                    <div class="card border-0 text-center h-100">
                        <div class="p-3">
                            <i class="fas fa-utensils fa-3x mb-3 text-primary"></i>
                            <h6 class="mb-0">Dining Room</h6>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="room/kitchen.php" class="text-decoration-none">
                    <div class="card border-0 text-center h-100">
                        <div class="p-3">
                            <i class="fas fa-utensils fa-3x mb-3 text-primary"></i>
                            <h6 class="mb-0">Kitchen</h6>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="room/home-office.php" class="text-decoration-none">
                    <div class="card border-0 text-center h-100">
                        <div class="p-3">
                            <i class="fas fa-laptop-house fa-3x mb-3 text-primary"></i>
                            <h6 class="mb-0">Home Office</h6>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="room/outdoor.php" class="text-decoration-none">
                    <div class="card border-0 text-center h-100">
                        <div class="p-3">
                            <i class="fas fa-umbrella-beach fa-3x mb-3 text-primary"></i>
                            <h6 class="mb-0">Outdoor</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Customers Say</h2>
            <p class="text-muted">Don't just take our word for it</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"The quality of the furniture exceeded my expectations. It's even more beautiful in person!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="https://via.placeholder.com/50" class="rounded-circle me-2" alt="Customer" width="40">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">Verified Buyer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="far fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"Excellent customer service and fast shipping. Will definitely shop here again!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="https://via.placeholder.com/50" class="rounded-circle me-2" alt="Customer" width="40">
                            <div>
                                <h6 class="mb-0">Michael Chen</h6>
                                <small class="text-muted">Interior Designer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="card-text">"Beautiful, unique pieces that make my home feel special. Worth every penny!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="https://via.placeholder.com/50" class="rounded-circle me-2" alt="Customer" width="40">
                            <div>
                                <h6 class="mb-0">Emily Rodriguez</h6>
                                <small class="text-muted">Homeowner</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h3 class="fw-bold mb-2">Stay Updated</h3>
                <p class="mb-0">Subscribe to our newsletter for the latest products and exclusive offers.</p>
            </div>
            <div class="col-lg-6">
                <form class="row g-2">
                    <div class="col">
                        <input type="email" class="form-control form-control-lg" placeholder="Your email address">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-light btn-lg">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
