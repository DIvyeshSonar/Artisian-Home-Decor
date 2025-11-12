<!-- Sidebar -->
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                   href="index.php">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['products.php', 'add-product.php', 'edit-product.php']) ? 'active' : ''; ?>" 
                   href="products.php">
                    <i class="fas fa-box me-2"></i>
                    Products
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['categories.php', 'add-category.php', 'edit-category.php']) ? 'active' : ''; ?>" 
                   href="categories.php">
                    <i class="fas fa-tags me-2"></i>
                    Categories
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['orders.php', 'order-details.php']) ? 'active' : ''; ?>" 
                   href="orders.php">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Orders
                    <span class="badge bg-danger rounded-pill ms-2">3</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['customers.php', 'customer-details.php']) ? 'active' : ''; ?>" 
                   href="customers.php">
                    <i class="fas fa-users me-2"></i>
                    Customers
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['reviews.php']) ? 'active' : ''; ?>" 
                   href="reviews.php">
                    <i class="fas fa-star me-2"></i>
                    Reviews
                    <span class="badge bg-warning text-dark rounded-pill ms-2">5</span>
                </a>
            </li>
            
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>Content</span>
            </h6>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['pages.php', 'add-page.php', 'edit-page.php']) ? 'active' : ''; ?>" 
                   href="pages.php">
                    <i class="far fa-file-alt me-2"></i>
                    Pages
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['media.php']) ? 'active' : ''; ?>" 
                   href="media.php">
                    <i class="far fa-images me-2"></i>
                    Media Library
                </a>
            </li>
            
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>Administration</span>
            </h6>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['users.php', 'add-user.php', 'edit-user.php']) ? 'active' : ''; ?>" 
                   href="users.php">
                    <i class="fas fa-user-shield me-2"></i>
                    Users
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['settings.php']) ? 'active' : ''; ?>" 
                   href="settings.php">
                    <i class="fas fa-cog me-2"></i>
                    Settings
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['backup.php']) ? 'active' : ''; ?>" 
                   href="backup.php">
                    <i class="fas fa-database me-2"></i>
                    Backup
                </a>
            </li>
            
            <li class="nav-item mt-4">
                <a class="nav-link" href="../index.php" target="_blank">
                    <i class="fas fa-external-link-alt me-2"></i>
                    View Website
                </a>
            </li>
        </ul>
        
        <div class="text-center mt-4 px-3">
            <div class="text-muted small">
                <div>Artisan Home Decor</div>
                <div>v1.0.0</div>
            </div>
        </div>
    </div>
</nav>
