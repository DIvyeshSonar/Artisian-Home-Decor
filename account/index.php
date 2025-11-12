<?php
session_start();
$pageTitle = 'My Account - Artisan Home Decor';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /project/account/login.php');
    exit();
}

// Get user data (in a real app, this would come from a database)
$user = [
    'id' => $_SESSION['user_id'],
    'name' => $_SESSION['user_name'] ?? 'Guest User',
    'email' => $_SESSION['user_email'] ?? '',
    'join_date' => date('F Y', strtotime('-2 months')), // Example join date
    'orders_count' => 3, // Example data
    'wishlist_count' => 5 // Example data
];

// Include header
include_once '../includes/header.php';
?>

<!-- Account Dashboard -->
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/project/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">My Account</li>
            </ol>
        </nav>
        
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body text-center p-4">
                        <div class="avatar avatar-xl bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <h5 class="mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($user['email']) ?></p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="/project/account/settings.php" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-cog me-1"></i> Settings
                            </a>
                            <a href="/project/account/logout.php" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </a>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-0">
                        <div class="d-flex justify-content-between p-3 border-bottom">
                            <span class="small">Member since</span>
                            <span class="small fw-bold"><?= $user['join_date'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between p-3">
                            <a href="/project/account/orders.php" class="text-decoration-none text-dark small">
                                <i class="fas fa-box-open me-1"></i> <?= $user['orders_count'] ?> Orders
                            </a>
                            <a href="/project/account/wishlist.php" class="text-decoration-none text-dark small">
                                <i class="far fa-heart me-1"></i> <?= $user['wishlist_count'] ?> Wishlist
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="list-group shadow-sm">
                    <a href="/project/account/" class="list-group-item list-group-item-action active" aria-current="true">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    <a href="/project/account/orders.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-box-open me-2"></i> My Orders
                        <span class="badge bg-primary rounded-pill float-end"><?= $user['orders_count'] ?></span>
                    </a>
                    <a href="/project/account/wishlist.php" class="list-group-item list-group-item-action">
                        <i class="far fa-heart me-2"></i> My Wishlist
                        <span class="badge bg-primary rounded-pill float-end"><?= $user['wishlist_count'] ?></span>
                    </a>
                    <a href="/project/account/addresses.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-map-marker-alt me-2"></i> Addresses
                    </a>
                    <a href="/project/account/payment-methods.php" class="list-group-item list-group-item-action">
                        <i class="far fa-credit-card me-2"></i> Payment Methods
                    </a>
                    <a href="/project/account/reviews.php" class="list-group-item list-group-item-action">
                        <i class="far fa-star me-2"></i> My Reviews
                    </a>
                    <a href="/project/account/settings.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog me-2"></i> Account Settings
                    </a>
                    <a href="/project/account/logout.php" class="list-group-item list-group-item-action text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Dashboard</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</h6>
                            <p class="mb-0 small">From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.</p>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-shopping-bag text-primary fa-lg"></i>
                                        </div>
                                        <h6 class="mb-1">My Orders</h6>
                                        <p class="text-muted small mb-3">Track, return, or buy things again</p>
                                        <a href="/project/account/orders.php" class="btn btn-sm btn-outline-primary">View Orders</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="far fa-heart text-primary fa-lg"></i>
                                        </div>
                                        <h6 class="mb-1">My Wishlist</h6>
                                        <p class="text-muted small mb-3">View your saved items</p>
                                        <a href="/project/account/wishlist.php" class="btn btn-sm btn-outline-primary">View Wishlist</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center p-4">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-map-marker-alt text-primary fa-lg"></i>
                                        </div>
                                        <h6 class="mb-1">Address Book</h6>
                                        <p class="text-muted small mb-3">Manage your shipping addresses</p>
                                        <a href="/project/account/addresses.php" class="btn btn-sm btn-outline-primary">Manage Addresses</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="mb-3">Recent Orders</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#ORD-2023001</td>
                                        <td>Oct 15, 2023</td>
                                        <td>3 Items</td>
                                        <td>$249.99</td>
                                        <td><span class="badge bg-success">Delivered</span></td>
                                        <td class="text-end">
                                            <a href="/project/account/order-details.php?id=2023001" class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-2023002</td>
                                        <td>Oct 10, 2023</td>
                                        <td>1 Item</td>
                                        <td>$89.99</td>
                                        <td><span class="badge bg-warning">Shipped</span></td>
                                        <td class="text-end">
                                            <a href="/project/account/order-details.php?id=2023002" class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-2023003</td>
                                        <td>Oct 5, 2023</td>
                                        <td>2 Items</td>
                                        <td>$179.98</td>
                                        <td><span class="badge bg-danger">Cancelled</span></td>
                                        <td class="text-end">
                                            <a href="/project/account/order-details.php?id=2023003" class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-end mt-3">
                            <a href="/project/account/orders.php" class="btn btn-outline-primary">View All Orders</a>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white py-3">
                                <h6 class="mb-0">Account Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-user-circle fa-2x text-muted"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-1"><?= htmlspecialchars($user['name']) ?></h6>
                                        <p class="text-muted small mb-0"><?= htmlspecialchars($user['email']) ?></p>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <a href="/project/account/settings.php" class="btn btn-outline-secondary">Edit Account</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white py-3">
                                <h6 class="mb-0">Default Address</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-map-marker-alt fa-2x text-muted"></i>
                                    </div>
                                    <div class="ms-3">
                                        <p class="mb-1">123 Main St, Apt 4B<br>New York, NY 10001<br>United States</p>
                                        <a href="/project/account/addresses.php" class="btn btn-sm btn-outline-primary mt-2">Manage Addresses</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include_once '../includes/footer.php';
?>
