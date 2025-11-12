<?php
// Start the session
session_start();

// Set page title
$page_title = 'Shop - Artisan Home Decor';

// Include header before any output
include 'includes/header.php';

// Sample products array
$products = [
    [
        'name' => 'Wooden Coffee Table',
        'price' => 199.99,
        'category' => 'Furniture',
        'image' => 'https://images.unsplash.com/photo-1555041463-a586c061d2cc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
        'description' => 'Handcrafted wooden coffee table with elegant design.'
    ],
    [
        'name' => 'Ceramic Vase Set',
        'price' => 59.99,
        'category' => 'Home Decor',
        'image' => 'https://images.unsplash.com/photo-1581578017427-5a4c3c2c3b4c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
        'description' => 'Set of 3 beautiful ceramic vases in different sizes.'
    ],
    [
        'name' => 'Modern Floor Lamp',
        'price' => 129.99,
        'category' => 'Lighting',
        'image' => 'https://images.unsplash.com/photo-1513506003902-ef0a6daa0a90?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
        'description' => 'Sleek and modern floor lamp with adjustable brightness.'
    ],
    [
        'name' => 'Cotton Throw Blanket',
        'price' => 49.99,
        'category' => 'Textiles',
        'image' => 'https://images.unsplash.com/photo-1576566588028-d60b4b1c1110?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
        'description' => 'Soft and cozy cotton throw blanket for your living room.'
    ],
    [
        'name' => 'Wall Art Canvas',
        'price' => 89.99,
        'category' => 'Wall Decor',
        'image' => 'https://images.unsplash.com/photo-1531913764164-f85c52d6e654?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
        'description' => 'Beautiful abstract wall art canvas for your home.'
    ],
    [
        'name' => 'Decorative Pillow Set',
        'price' => 39.99,
        'category' => 'Home Decor',
        'image' => 'https://images.unsplash.com/photo-1578852612716-854e0c9f1d1e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
        'description' => 'Set of 2 decorative throw pillows with elegant patterns.'
    ]
];
?>

<!-- Main Content -->
<main class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="fw-bold mb-3">Our Products</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/project/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Shop</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
                        <!-- Simple Category List -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action active">All Products</a>
                        <a href="#" class="list-group-item list-group-item-action">Furniture</a>
                        <a href="#" class="list-group-item list-group-item-action">Home Decor</a>
                        <a href="#" class="list-group-item list-group-item-action">Lighting</a>
                        <a href="#" class="list-group-item list-group-item-action">Textiles</a>
                        <a href="#" class="list-group-item list-group-item-action">Wall Decor</a>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 mb-0">Our Products</h2>
                    <div class="text-muted small">
                        Showing <?= count($products) ?> products
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="position-relative">
                                <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="position-absolute top-0 end-0 p-2">
                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm" title="Add to Wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title mb-1"><?= htmlspecialchars($product['name']) ?></h6>
                                <p class="text-muted small mb-2"><?= htmlspecialchars($product['category']) ?></p>
                                <p class="card-text small text-muted mb-2"><?= htmlspecialchars($product['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">$<?= number_format($product['price'], 2) ?></span>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <nav aria-label="Products pagination" class="mt-5">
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
        </div>
    </div>
</main>

<?php
// Include footer
include 'includes/footer.php';
?>

<!-- Simple JavaScript for basic interactions -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
    document.querySelectorAll('.btn-outline-primary').forEach(button => {
        button.addEventListener('click', function() {
            const productCard = this.closest('.card');
            const productName = productCard.querySelector('.card-title').textContent;
            const productPrice = productCard.querySelector('.text-primary').textContent;
            
            // Show a simple alert (you can replace this with your cart logic)
            alert(`Added ${productName} (${productPrice}) to cart`);
        });
    });

    // Wishlist functionality
    document.querySelectorAll('.btn-light.rounded-circle').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const icon = this.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-danger');
                // Here you would add to wishlist
            } else {
                icon.classList.remove('fas', 'text-danger');
                icon.classList.add('far');
                // Here you would remove from wishlist
            }
        });
    });
});
</script>
