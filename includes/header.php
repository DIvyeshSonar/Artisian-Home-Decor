<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Discover handcrafted home decor items at Artisan Home Decor. Unique, high-quality products for every room in your home.">
    <meta name="keywords" content="home decor, artisan, handmade, furniture, wall art, lighting, textiles, home accessories">
    <meta name="author" content="Artisan Home Decor">
    <title>Artisan Home Decor - Handcrafted Home Accessories & Decor</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="favicon.ico">
    
    <!-- jQuery (required for Bootstrap and other plugins) -->
    <script src="/project/assets/js/jquery-3.6.0.min.js"></script>
    
    <!-- Preload Critical Resources -->
    <link rel="preload" href="/project/assets/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="/project/assets/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    
    <!-- Bootstrap CSS -->
    <link href="/project/assets/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/project/assets/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Slick Carousel -->
    <link rel="stylesheet" type="text/css" href="/project/assets/css/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="/project/assets/css/slick/slick-theme.css"/>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/project/assets/css/style.css">
    
    <!-- CSRF Token for AJAX -->
    <meta name="csrf-token" content="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
    
    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Artisan Home Decor",
        "url": "https://www.artisanhomedecor.com/",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "https://www.artisanhomedecor.com/search?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    
    <style>
        /* Summer Sale Banner Styles */
        .summer-sale-banner {
            position: relative;
            overflow: hidden;
        }
        
        .summer-sale-banner .bg-gradient-primary {
            background: linear-gradient(135deg, #4a6cf7 0%, #2541b2 100%) !important;
        }
        
        .summer-sale-banner .countdown-timer {
            max-width: 500px;
            margin: 0 auto;
        }
        
        .summer-sale-banner .countdown-item {
            flex: 1;
            margin: 0 5px;
        }
        
        .summer-sale-banner .countdown-value {
            min-width: 50px;
            display: inline-block;
            text-align: center;
        }
        
        .summer-sale-banner .countdown-label {
            display: block;
            text-transform: uppercase;
            font-size: 0.7rem;
            opacity: 0.8;
        }
        
        .summer-sale-banner .btn-outline-light:hover {
            color: var(--bs-primary) !important;
            background: var(--bs-white) !important;
        }
        
        .summer-sale-banner h2, 
        .summer-sale-banner h3 {
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .summer-sale-banner .benefits i {
            margin-right: 5px;
        }
        
        @media (max-width: 991.98px) {
            .summer-sale-banner .display-4 {
                font-size: 2.5rem;
            }
            
            .summer-sale-banner .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 1rem;
            }
            
            .summer-sale-banner .countdown-value {
                min-width: 40px;
                font-size: 1.25rem !important;
                padding: 0.25rem !important;
            }
        }
        
        @media (max-width: 575.98px) {
            .summer-sale-banner .display-4 {
                font-size: 2rem;
            }
            
            .summer-sale-banner .lead {
                font-size: 1rem;
            }
            
            .summer-sale-banner .btn {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .summer-sale-banner .d-flex.gap-3 {
                gap: 10px !important;
                flex-direction: column;
            }
        }
        
        :root {
            --primary-color: #8B5A2B;
            --secondary-color: #F5F5DC;
            --accent-color: #D4A76A;
            --dark-color: #2C1810;
            --light-color: #FFF8F0;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --font-heading: 'Playfair Display', serif;
            --font-body: 'Poppins', sans-serif;
        }
        
        body {
            font-family: var(--font-body);
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .navbar {
            padding: 5px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            background-color: #fff !important;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 2px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .navbar-dark .navbar-nav .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            padding: 8px 15px;
            position: relative;
        }
        
        .navbar-dark .navbar-nav .nav-link:hover,
        .navbar-dark .navbar-nav .nav-link.active {
            color: var(--primary-color);
        }
        
        .navbar-dark .navbar-nav .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 15px;
            background-color: var(--primary-color);
            transition: width 0.3s ease;
        }
        
        .navbar-dark .navbar-nav .nav-link:hover:after,
        .navbar-dark .navbar-nav .nav-link.active:after {
            width: calc(100% - 30px);
        }
        
        .navbar-brand {
            font-family: var(--font-heading);
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color) !important;
        }
        
        .search-form {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .search-form .form-control {
            border-radius: 50px;
            padding: 10px 20px;
            border: 1px solid #ddd;
            box-shadow: none;
        }
        
        .search-form .btn-search {
            position: absolute;
            right: 5px;
            top: 5px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
        }
        
        .user-actions .btn {
            margin-left: 10px;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .user-actions .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .user-actions .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Mega Menu */
        .mega-menu {
            position: static !important;
        }
        
        .mega-menu .dropdown-menu {
            width: 100%;
            left: 0;
            right: 0;
            padding: 20px;
            border-radius: 0;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 0;
            border-top: 3px solid var(--primary-color);
        }
        
        .mega-menu .mega-menu-content {
            display: flex;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .mega-menu .mega-menu-column {
            flex: 1;
            padding: 0 15px;
        }
        
        .mega-menu .mega-menu-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            font-family: var(--font-heading);
        }
        
        .mega-menu .mega-menu-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mega-menu .mega-menu-list li {
            margin-bottom: 8px;
        }
        
        .mega-menu .mega-menu-list a {
            color: #555;
            text-decoration: none;
            transition: all 0.3s ease;
            display: block;
            padding: 5px 0;
        }
        
        .mega-menu .mega-menu-list a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }
        
        .mega-menu .mega-menu-featured {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .mega-menu .mega-menu-featured img {
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .mega-menu .mega-menu-featured h5 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .mega-menu .mega-menu-featured .price {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 14px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .mega-menu .dropdown-menu {
                position: static !important;
                transform: none !important;
                width: 100%;
                margin-top: 0;
                box-shadow: none;
                border: 1px solid #eee;
                border-left: none;
                border-right: none;
            }
            
            .mega-menu .mega-menu-content {
                flex-direction: column;
            }
            
            .mega-menu .mega-menu-column {
                margin-bottom: 20px;
            }
            
            .search-form {
                margin: 15px 0;
            }
        }
        
        /* Top Bar */
        .top-bar {
            background-color: var(--dark-color);
            color: white;
            font-size: 14px;
            padding: 8px 0;
        }
        
        .top-bar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            transition: color 0.3s ease;
        }
        
        .top-bar a:hover {
            color: var(--accent-color);
        }
        
        .top-bar .social-icons a {
            font-size: 16px;
            margin-left: 12px;
        }
        
        /* Announcement Bar */
        .announcement-bar {
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            padding: 8px 0;
            font-size: 14px;
        }
        
        .announcement-bar a {
            color: white;
            text-decoration: underline;
            margin-left: 10px;
        }
        
        /* Mobile Menu Toggle */
        .navbar-toggler {
            border: none;
            padding: 0;
            width: 30px;
            height: 30px;
            position: relative;
            outline: none !important;
            box-shadow: none !important;
        }
        
        .navbar-toggler span {
            display: block;
            width: 25px;
            height: 2px;
            background-color: var(--dark-color);
            margin: 5px 0;
            transition: all 0.3s ease;
        }
        
        .navbar-toggler[aria-expanded="true"] span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .navbar-toggler[aria-expanded="true"] span:nth-child(2) {
            opacity: 0;
        }
        
        .navbar-toggler[aria-expanded="true"] span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="me-3"><i class="fas fa-phone-alt me-2"></i> +91 98453 67543</span>
                    <span><i class="fas fa-envelope me-2"></i> support@artisanhomedecor.com</span>
                </div>
                <div class="col-md-6 d-none d-md-flex justify-content-end">
                    <div class="social-links">
                        <a href="#" class="me-2" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-2" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-2" title="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#" class="me-2" title="Twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                    <div class="ms-3">
                        <a href="/project/account/login.php" class="text-white">Login</a>
                        <span class="mx-2">|</span>
                        <a href="/project/account/register.php" class="text-white">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Announcement Bar -->
    <div class="announcement-bar">
        <div class="container">
            <span>✨ Free Shipping on All Orders | <a href="/project/shop.php">Shop Now</a></span>
        </div>
    </div>
    
    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-1">
        <div class="container-fluid px-3 px-md-4">
            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Logo -->
            <a class="navbar-brand fw-bold text-primary me-4" href="/project/index.php">
                <i class="fas fa-home-heart me-2"></i>
                <span class="d-none d-sm-inline">Artisan</span> <span class="text-dark">Home Decor</span>
            </a>
            
            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Right Side Icons -->
            <div class="d-flex align-items-center order-lg-3 ms-auto">
                
                <?php
                // Check if user is logged in
                $isLoggedIn = isset($_SESSION['user_id']);
                
                // Initialize cart count
                $cartCount = 0;
                if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                    $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
                }
                
                // Initialize wishlist count (will be updated via JavaScript)
                $wishlistCount = 0;
                
                // Get user info if logged in
                $userName = 'Guest';
                if ($isLoggedIn) {
                    // Fetch user data from database if needed
                    // $stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
                    // $stmt->execute([$_SESSION['user_id']]);
                    // $user = $stmt->fetch();
                    // $userName = $user ? $user['name'] : 'My Account';
                    $userName = 'My Account';
                }
                ?>
                
                <!-- Wishlist -->
                <a href="/project/wishlist.php" class="btn btn-link text-dark position-relative me-2 wishlist-link" title="Wishlist">
                    <i class="far fa-heart fa-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger wishlist-count" 
                          style="font-size: 0.6rem; padding: 0.25rem 0.35rem; display: none;">0</span>
                </a>
                
                <!-- Cart -->
                <div class="dropdown me-3">
                    <a href="/project/cart.php" class="btn btn-link text-dark position-relative" title="Cart" id="cartDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary cart-count" 
                              style="font-size: 0.6rem; padding: 0.25rem 0.35rem; <?= $cartCount > 0 ? '' : 'display: none;' ?>">
                            <?= $cartCount ?>
                        </span>
                    </a>
                    <!-- Cart Dropdown -->
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg-end p-0 border-0 shadow" style="min-width: 300px;" aria-labelledby="cartDropdown">
                        <div class="dropdown-cart p-3" id="cart-dropdown">
                            <!-- Cart items will be loaded here via AJAX -->
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Account Dropdown -->
                <div class="dropdown">
                    <a href="#" class="btn btn-outline-secondary btn-sm dropdown-toggle d-none d-md-inline-flex align-items-center" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="far fa-user me-1"></i> 
                        <span class="d-none d-lg-inline"><?= $isLoggedIn ? 'Hi, ' . $userName : 'Account' ?></span>
                    </a>
                    <a href="<?= $isLoggedIn ? '/project/account/' : '/project/account/login.php' ?>" class="btn btn-link text-dark d-md-none" title="<?= $isLoggedIn ? 'My Account' : 'Login' ?>">
                        <i class="far fa-user fa-lg"></i>
                        <?php if ($wishlistCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.5rem; padding: 0.2rem 0.3rem;"><?= $wishlistCount ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-0 border-0 shadow" style="min-width: 280px;" aria-labelledby="accountDropdown">
                        <?php if ($isLoggedIn): ?>
                            <!-- User Profile Section -->
                            <div class="p-3 bg-light border-bottom">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avatar avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                            <?= strtoupper(substr($userName, 0, 1)) ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($userName) ?></h6>
                                        <p class="text-muted small mb-0"><?= $_SESSION['user_email'] ?? 'Premium Member' ?></p>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <a href="/project/account/" class="btn btn-sm btn-outline-primary">View Dashboard</a>
                                </div>
                            </div>
                            
                            <!-- Quick Links -->
                            <div class="p-3">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="/project/account/orders.php" class="d-flex flex-column align-items-center p-2 text-decoration-none text-center border rounded">
                                            <div class="bg-light p-2 rounded-circle mb-1">
                                                <i class="fas fa-box-open text-primary"></i>
                                            </div>
                                            <span class="small">My Orders</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="/project/account/wishlist.php" class="d-flex flex-column align-items-center p-2 text-decoration-none text-center border rounded position-relative">
                                            <div class="bg-light p-2 rounded-circle mb-1">
                                                <i class="far fa-heart text-primary"></i>
                                                <?php if ($wishlistCount > 0): ?>
                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.5rem; padding: 0.2rem 0.3rem;"><?= $wishlistCount ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="small">Wishlist</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="/project/account/addresses.php" class="d-flex flex-column align-items-center p-2 text-decoration-none text-center border rounded">
                                            <div class="bg-light p-2 rounded-circle mb-1">
                                                <i class="fas fa-map-marker-alt text-primary"></i>
                                            </div>
                                            <span class="small">Addresses</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="/project/account/settings.php" class="d-flex flex-column align-items-center p-2 text-decoration-none text-center border rounded">
                                            <div class="bg-light p-2 rounded-circle mb-1">
                                                <i class="fas fa-cog text-primary"></i>
                                            </div>
                                            <span class="small">Settings</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Account Actions -->
                            <div class="border-top p-3">
                                <a href="/project/account/logout.php" class="d-flex align-items-center text-decoration-none text-danger p-2 rounded">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    <span>Sign Out</span>
                                </a>
                            </div>
                            
                        <?php else: ?>
                            <!-- Guest User -->
                            <div class="p-4 text-center">
                                <div class="mb-3">
                                    <i class="fas fa-user-circle fa-3x text-muted mb-3"></i>
                                    <h6 class="mb-2">Welcome to Artisan Home Decor</h6>
                                    <p class="small text-muted mb-3">Sign in for a personalized shopping experience</p>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="/project/account/login.php" class="btn btn-primary">Sign In</a>
                                    <a href="/project/account/register.php" class="btn btn-outline-secondary">Create Account</a>
                                </div>
                                <div class="mt-3">
                                    <a href="/project/orders/guest.php" class="text-decoration-none small">
                                        <i class="fas fa-box-open me-1"></i> Track Your Order
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Main Navigation -->
            <div class="collapse navbar-collapse order-lg-1" id="navbarMain">
                
                <ul class="navbar-nav me-auto">
                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link" href="/project/index.php"><i class="fas fa-home me-1 d-md-none"></i> Home</a>
                    </li>
                    
                    <!-- Shop -->
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="#products" id="shopLink">
                            <i class="fas fa-store me-1 d-md-none"></i> Shop
                        </a>
                    </li>
                    
                    <!-- New Sale Section -->
                    <li class="nav-item">
                        <a class="nav-link text-danger fw-bold position-relative" href="/project/sale.php">
                            <i class="fas fa-tag me-1"></i> 
                            <span class="d-md-none">Sale</span>
                            <span class="d-none d-md-inline">Sale - Up to 50% Off</span>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.5rem; padding: 0.25rem 0.35rem;">
                                Hot
                            </span>
                        </a>
                    </li>
                </ul>
                
                <!-- Search Form (Desktop) -->
                <form class="d-none d-lg-block ms-3 me-0" style="min-width: 300px;">
                    <div class="input-group">
                        <input type="text" class="form-control border-end-0" placeholder="Search for products..." aria-label="Search">
                        <button class="btn btn-outline-primary border-start-0" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Add to Cart Toast -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="addToCartToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                Product added to cart!
            </div>
        </div>
    </div>

    <!-- Mobile Menu Bottom Bar -->
    <div class="d-lg-none fixed-bottom bg-white border-top py-2">
        <div class="container">
            <div class="row text-center">
                <div class="col">
                    <a href="/project/account/wishlist.php" class="text-dark d-flex flex-column align-items-center">
                        <i class="far fa-heart"></i>
                        <small>Wishlist</small>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                            3
                        </span>
                    </a>
                </div>
                <div class="col">
                    <a href="/project/cart.php" class="text-dark d-flex flex-column align-items-center">
                        <i class="fas fa-shopping-cart"></i>
                        <small>Cart</small>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                            2
                        </span>
                    </a>
                </div>
                <div class="col">
                    <a href="/project/account/login.php" class="text-dark d-flex flex-column align-items-center">
                        <i class="far fa-user"></i>
                        <small>Account</small>
                    </a>
                </div>
                <div class="col">
                    <a href="#" class="text-dark d-flex flex-column align-items-center" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch" aria-controls="offcanvasSearch">
                        <i class="fas fa-search"></i>
                        <small>Search</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Offcanvas Search -->
    <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasSearch" aria-labelledby="offcanvasSearchLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasSearchLabel">Search Products</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search for products..." aria-label="Search">
                <button class="btn btn-primary" type="submit">Search</button>
            </form>
            <div class="mt-3">
                <h6>Popular Searches</h6>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <a href="/project/search.php?q=sofa" class="badge bg-light text-dark text-decoration-none">Sofas</a>
                    <a href="/project/search.php?q=table" class="badge bg-light text-dark text-decoration-none">Tables</a>
                    <a href="/project/search.php?q=lighting" class="badge bg-light text-dark text-decoration-none">Lighting</a>
                    <a href="/project/search.php?q=wall+art" class="badge bg-light text-dark text-decoration-none">Wall Art</a>
                    <a href="/project/search.php?q=rugs" class="badge bg-light text-dark text-decoration-none">Rugs</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Breadcrumb -->
    <div class="bg-light py-2">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/project/index.php">Home</a></li>
                    <?php 
                    // This will be populated by individual pages
                    if (isset($page_title)) {
                        echo '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars($page_title) . '</li>';
                    }
                    ?>
                </ol>
            </nav>
        </div>
    </div>
    
    <!-- Main Content Container -->
    <div class="main-content py-4">
        <div class="container">
