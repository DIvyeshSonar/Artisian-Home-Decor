<?php
$page_title = "Collections - Artisan Home Decor";
$page_description = "Explore our curated collections of handcrafted home decor and furniture.";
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
                        <li class="breadcrumb-item active" aria-current="page">Collections</li>
                    </ol>
                </nav>
                <h1 class="fw-bold mb-3">Our Collections</h1>
                <p class="lead">Discover handpicked selections of our finest home decor and furniture, curated to inspire your space.</p>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/800x500" alt="Collections" class="img-fluid rounded-3">
            </div>
        </div>
    </div>
</section>

<!-- Featured Collections -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-4">Featured Collections</h2>
                <p class="lead text-muted">Explore our most popular curated selections</p>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Collection 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card collection-card border-0 shadow-sm h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Modern Minimalist">
                        <div class="collection-overlay">
                            <a href="collection-modern-minimalist.php" class="btn btn-outline-light">View Collection</a>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="h4 mb-0">Modern Minimalist</h3>
                        <p class="text-muted mb-0">Sleek, clean, and uncluttered designs</p>
                    </div>
                </div>
            </div>
            
            <!-- Collection 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card collection-card border-0 shadow-sm h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Rustic Charm">
                        <div class="collection-overlay">
                            <a href="collection-rustic-charm.php" class="btn btn-outline-light">View Collection</a>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="h4 mb-0">Rustic Charm</h3>
                        <p class="text-muted mb-0">Earthy, natural, and full of character</p>
                    </div>
                </div>
            </div>
            
            <!-- Collection 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card collection-card border-0 shadow-sm h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Bohemian Dreams">
                        <div class="collection-overlay">
                            <a href="collection-bohemian-dreams.php" class="btn btn-outline-light">View Collection</a>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="h4 mb-0">Bohemian Dreams</h3>
                        <p class="text-muted mb-0">Eclectic, colorful, and free-spirited</p>
                    </div>
                </div>
            </div>
            
            <!-- Collection 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card collection-card border-0 shadow-sm h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Coastal Living">
                        <div class="collection-overlay">
                            <a href="collection-coastal-living.php" class="btn btn-outline-light">View Collection</a>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="h4 mb-0">Coastal Living</h3>
                        <p class="text-muted mb-0">Light, airy, and inspired by the sea</p>
                    </div>
                </div>
            </div>
            
            <!-- Collection 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card collection-card border-0 shadow-sm h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Industrial Edge">
                        <div class="collection-overlay">
                            <a href="collection-industrial-edge.php" class="btn btn-outline-light">View Collection</a>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="h4 mb-0">Industrial Edge</h3>
                        <p class="text-muted mb-0">Raw, urban, and full of character</p>
                    </div>
                </div>
            </div>
            
            <!-- Collection 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="card collection-card border-0 shadow-sm h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Scandinavian Simplicity">
                        <div class="collection-overlay">
                            <a href="collection-scandinavian.php" class="btn btn-outline-light">View Collection</a>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="h4 mb-0">Scandinavian Simplicity</h3>
                        <p class="text-muted mb-0">Minimal, functional, and beautiful</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Collection Types -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-4">Browse by Collection Type</h2>
                <p class="lead text-muted">Find the perfect style for your home</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 bg-white rounded-3 shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-couch fa-2x text-primary"></i>
                        </div>
                        <h3 class="h4">Furniture</h3>
                        <p class="text-muted">Handcrafted furniture pieces for every room in your home.</p>
                        <a href="shop/category/furniture.php" class="btn btn-outline-primary">Explore</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 bg-white rounded-3 shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-rug fa-2x text-primary"></i>
                        </div>
                        <h3 class="h4">Home Decor</h3>
                        <p class="text-muted">Decorative accents to personalize your space.</p>
                        <a href="shop/category/home-decor.php" class="btn btn-outline-primary">Explore</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 bg-white rounded-3 shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-lightbulb fa-2x text-primary"></i>
                        </div>
                        <h3 class="h4">Lighting</h3>
                        <p class="text-muted">Illuminate your home with our artisanal lighting.</p>
                        <a href="shop/category/lighting.php" class="btn btn-outline-primary">Explore</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="fw-bold mb-5">What Our Customers Say</h2>
                
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <!-- Testimonial 1 -->
                        <div class="carousel-item active">
                            <div class="testimonial-item">
                                <div class="mb-4">
                                    <i class="fas fa-quote-left fa-2x text-muted opacity-25"></i>
                                </div>
                                <p class="lead mb-4">"The quality of the furniture exceeded my expectations. The Modern Minimalist collection has transformed my living space into a serene retreat."</p>
                                <div class="d-flex justify-content-center align-items-center">
                                    <img src="https://via.placeholder.com/60" class="rounded-circle me-3" alt="Customer" width="60">
                                    <div class="text-start">
                                        <h6 class="mb-0">Sarah Johnson</h6>
                                        <small class="text-muted">Interior Designer, New York</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Testimonial 2 -->
                        <div class="carousel-item">
                            <div class="testimonial-item">
                                <div class="mb-4">
                                    <i class="fas fa-quote-left fa-2x text-muted opacity-25"></i>
                                </div>
                                <p class="lead mb-4">"I love how the Rustic Charm collection adds warmth and character to my home. The craftsmanship is exceptional and the pieces are truly unique."</p>
                                <div class="d-flex justify-content-center align-items-center">
                                    <img src="https://via.placeholder.com/60" class="rounded-circle me-3" alt="Customer" width="60">
                                    <div class="text-start">
                                        <h6 class="mb-0">Michael Chen</h6>
                                        <small class="text-muted">Homeowner, San Francisco</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3">Need Help Choosing?</h2>
                <p class="lead mb-4 mb-lg-0">Our design experts are here to help you find the perfect pieces for your space.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="contact.php" class="btn btn-light btn-lg px-4">Book a Consultation</a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h3 class="fw-bold mb-3">Stay Updated</h3>
                <p class="text-muted mb-4">Subscribe to our newsletter for the latest collections, exclusive offers, and design inspiration.</p>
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
</section>

<?php include 'includes/footer.php'; ?>

<style>
.collection-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.collection-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.collection-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.collection-card:hover .collection-overlay {
    opacity: 1;
}

.testimonial-item {
    padding: 2rem;
}

.carousel-control-prev,
.carousel-control-next {
    width: 5%;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: rgba(0,0,0,0.1);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    background-size: 50%;
}

.carousel-control-prev {
    left: -5%;
}

.carousel-control-next {
    right: -5%;
}
</style>
