<?php
require_once 'includes/auth.php';
require_once '../config/database.php';

// Set page title
$page_title = 'Dashboard';

// Get counts for dashboard
$stats = [
    'total_products' => 0,
    'total_orders' => 0,
    'total_categories' => 0,
    'total_users' => 0,
    'recent_orders' => [],
    'recent_products' => [],
    'low_stock_products' => []
];

try {
    // Get product count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $stats['total_products'] = $stmt->fetch()['count'];
    
    // Get order count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
    $stats['total_orders'] = $stmt->fetch()['count'];
    
    // Get category count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $stats['total_categories'] = $stmt->fetch()['count'];
    
    // Get user count (non-admin)
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 0");
    $stats['total_users'] = $stmt->fetch()['count'];
    
    // Get recent orders
    $stmt = $pdo->query("SELECT o.*, u.username 
                         FROM orders o 
                         LEFT JOIN users u ON o.user_id = u.id 
                         ORDER BY o.created_at DESC 
                         LIMIT 5");
    $stats['recent_orders'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get recent products
    $stmt = $pdo->query("SELECT p.*, c.name as category_name, COALESCE(p.stock_quantity, 0) as stock_quantity 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         ORDER BY p.created_at DESC 
                         LIMIT 5");
    $stats['recent_products'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get low stock products
    $stmt = $pdo->query("SELECT p.*, c.name as category_name, COALESCE(p.stock_quantity, 0) as stock_quantity 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         WHERE p.stock_quantity <= 10 
                         ORDER BY p.stock_quantity ASC 
                         LIMIT 10");
    $stats['low_stock_products'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log('Dashboard error: ' . $e->getMessage());
    $error = 'Error loading dashboard data. Please try again later.';
    $error = "Database error: " . $e->getMessage();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="products/add.php" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-plus"></i> Add Product
                        </a>
                        <a href="orders/" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-shopping-cart"></i> View Orders
                        </a>
                    </div>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Total Products</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_products']); ?></h2>
                                </div>
                                <i class="fas fa-box fa-3x opacity-50"></i>
                            </div>
                            <a href="products/" class="text-white small mt-2 d-block">View all products <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Total Orders</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_orders']); ?></h2>
                                </div>
                                <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                            </div>
                            <a href="orders/" class="text-white small mt-2 d-block">View all orders <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Categories</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_categories']); ?></h2>
                                </div>
                                <i class="fas fa-tags fa-3x opacity-50"></i>
                            </div>
                            <a href="categories/" class="text-white small mt-2 d-block">Manage categories <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Customers</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_users']); ?></h2>
                                </div>
                                <i class="fas fa-users fa-3x opacity-50"></i>
                            </div>
                            <a href="customers/" class="text-white small mt-2 d-block">View customers <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <!-- Recent Orders -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Orders</h5>
                            <a href="orders/" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($stats['recent_orders'])): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($stats['recent_orders'] as $order): ?>
                                        <a href="orders/view.php?id=<?php echo $order['id']; ?>" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">Order #<?php echo $order['id']; ?></h6>
                                                <small><?php echo date('M d, Y', strtotime($order['created_at'])); ?></small>
                                            </div>
                                            <p class="mb-1"><?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></p>
                                            <small class="text-muted">$<?php echo number_format($order['total_amount'], 2); ?></small>
                                            <span class="badge bg-<?php 
                                                echo $order['status'] === 'completed' ? 'success' : 
                                                    ($order['status'] === 'processing' ? 'primary' : 'secondary'); 
                                            ?> float-end">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="p-3 text-center text-muted">
                                    <i class="fas fa-inbox fa-3x mb-2"></i>
                                    <p class="mb-0">No recent orders found</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Products -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Low Stock Alert</h5>
                            <span class="badge bg-danger"><?php echo count($stats['low_stock_products']); ?> items</span>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($stats['low_stock_products'])): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($stats['low_stock_products'] as $product): ?>
                                        <a href="products/edit.php?id=<?php echo $product['id']; ?>" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($product['name']); ?></h6>
                                                <span class="badge bg-<?php echo $product['stock_quantity'] <= 2 ? 'danger' : 'warning' ?>">
                                                    <?php echo $product['stock_quantity']; ?> left
                                                </span>
                                            </div>
                                            <p class="mb-1 small text-muted">
                                                <?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                                            </p>
                                            <div class="progress" style="height: 5px;">
                                                <?php 
                                                    $stock_percent = min(100, ($product['stock_quantity'] / 10) * 100);
                                                    $bg_class = $product['stock_quantity'] <= 2 ? 'bg-danger' : 'bg-warning';
                                                ?>
                                                <div class="progress-bar <?php echo $bg_class; ?>" role="progressbar" 
                                                     style="width: <?php echo $stock_percent; ?>%" 
                                                     aria-valuenow="<?php echo $product['stock_quantity']; ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="10">
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="p-3 text-center text-muted">
                                    <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                                    <p class="mb-0">All products have sufficient stock</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Products -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recently Added Products</h5>
                    <a href="products/" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($stats['recent_products'])): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['recent_products'] as $product): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($product['image_url'])): ?>
                                                        <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" 
                                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                             class="img-thumbnail me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    <div>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($product['name']); ?></h6>
                                                        <small class="text-muted">SKU: <?php echo $product['sku'] ?? 'N/A'; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $product['stock_quantity'] > 10 ? 'success' : 
                                                        ($product['stock_quantity'] > 0 ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo $product['stock_quantity']; ?> in stock
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($product['is_featured']): ?>
                                                    <span class="badge bg-primary me-1">Featured</span>
                                                <?php endif; ?>
                                                <?php if ($product['is_new']): ?>
                                                    <span class="badge bg-success">New</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="products/edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="products/" class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this product?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No products found. Add your first product to get started.</p>
                            <a href="products/add.php" class="btn btn-primary mt-3">
                                <i class="fas fa-plus me-1"></i> Add Product
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php include 'includes/footer.php'; ?>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-0">Total Products</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_products']); ?></h2>
                                </div>
                                <i class="fas fa-boxes fa-3x opacity-50"></i>
                            </div>
                            <div class="mt-3">
                                <a href="products.php" class="text-white">View all products <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-0">Total Orders</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_orders']); ?></h2>
                                </div>
                                <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                            </div>
                            <div class="mt-3">
                                <a href="orders.php" class="text-white">View all orders <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-0">Categories</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_categories']); ?></h2>
                                </div>
                                <i class="fas fa-tags fa-3x opacity-50"></i>
                            </div>
                            <div class="mt-3">
                                <a href="categories.php" class="text-white">Manage categories <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-0">Customers</h6>
                                    <h2 class="mb-0"><?php echo number_format($stats['total_users']); ?></h2>
                                </div>
                                <i class="fas fa-users fa-3x opacity-50"></i>
                            </div>
                            <div class="mt-3">
                                <a href="users.php" class="text-white">View all users <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Recent Orders -->
                <div class="col-md-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Recent Orders</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($stats['recent_orders'])): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>Date</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($stats['recent_orders'] as $order): ?>
                                                <tr>
                                                    <td>#<?php echo $order['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php 
                                                            switch(strtolower($order['status'])) {
                                                                case 'completed':
                                                                    echo 'success';
                                                                    break;
                                                                case 'processing':
                                                                    echo 'primary';
                                                                    break;
                                                                case 'pending':
                                                                    echo 'warning';
                                                                    break;
                                                                case 'cancelled':
                                                                    echo 'danger';
                                                                    break;
                                                                default:
                                                                    echo 'secondary';
                                                            }
                                                        ?>">
                                                            <?php echo ucfirst($order['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-end">
                                    <a href="orders.php" class="btn btn-sm btn-outline-primary">View All Orders</a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info mb-0">No recent orders found.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Low Stock Products -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Low Stock Alert</h5>
                            <span class="badge bg-danger"><?php echo count($stats['low_stock_products']); ?> items</span>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($stats['low_stock_products'])): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($stats['low_stock_products'] as $product): ?>
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($product['name']); ?></h6>
                                                    <small class="text-muted">SKU: ART-<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></small>
                                                </div>
                                                <span class="badge bg-<?php echo $product['stock_quantity'] == 0 ? 'danger' : 'warning' ?>" 
                                                      data-bs-toggle="tooltip" 
                                                      title="Current stock: <?php echo $product['stock_quantity']; ?>">
                                                    <?php echo $product['stock_quantity']; ?> left
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-3">
                                    <a href="products.php?filter=low_stock" class="btn btn-sm btn-outline-danger w-100">
                                        View All Low Stock Items
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success mb-0">
                                    <i class="fas fa-check-circle me-2"></i> All products are well-stocked.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="add-product.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i> Add New Product
                                </a>
                                <a href="add-category.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-tag me-2"></i> Add New Category
                                </a>
                                <a href="settings.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-cog me-2"></i> Store Settings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php 
                        // Sample activity data - in a real app, this would come from a database
                        $activities = [
                            ['icon' => 'shopping-cart', 'color' => 'primary', 'text' => 'New order #1042 placed by John Doe', 'time' => '2 minutes ago'],
                            ['icon' => 'user', 'color' => 'success', 'text' => 'New user registered: jane_doe', 'time' => '1 hour ago'],
                            ['icon' => 'comment', 'color' => 'info', 'text' => 'New review received for "Wooden Wall Art"', 'time' => '3 hours ago'],
                            ['icon' => 'box', 'color' => 'warning', 'text' => 'Product "Ceramic Vase" is low in stock (3 left)', 'time' => '5 hours ago'],
                            ['icon' => 'credit-card', 'color' => 'success', 'text' => 'Payment received for order #1041', 'time' => '1 day ago']
                        ];
                        
                        foreach ($activities as $activity): ?>
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-<?php echo $activity['color']; ?> bg-opacity-10 text-<?php echo $activity['color']; ?> rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-<?php echo $activity['icon']; ?> fa-fw"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="mb-0"><?php echo $activity['text']; ?></p>
                                    <small class="text-muted"><?php echo $activity['time']; ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Enable tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Sample chart for sales (you would replace this with actual data)
var ctx = document.getElementById('salesChart');
if (ctx) {
    var salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Sales ($)',
                data: [12000, 19000, 15000, 25000, 22000, 30000],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderWidth: 2,
                pointBackgroundColor: '#4e73df',
                pointBorderColor: '#fff',
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#4e73df',
                pointHoverBorderColor: '#fff',
                pointHitRadius: 10,
                pointBorderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#4e73df',
                    titleFont: { size: 12, weight: 'normal' },
                    bodyFont: { size: 14, weight: 'bold' },
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return '$' + context.raw.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        },
                        maxTicksLimit: 5
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }
            }
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
