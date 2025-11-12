<?php
// Set the base URL for the project
define('BASE_URL', '/project');

// Ensure the base URL has a trailing slash
$base_url = rtrim(BASE_URL, '/') . '/';

// Include the image helper
require_once 'includes/image_helper.php';

require_once 'config/database.php';

// Initialize variables
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = 8;
$offset = ($page - 1) * $items_per_page;
$total_pages = 1; // Initialize with default value

// Build the base query
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.category_id 
        WHERE p.is_active = 1";
$params = [];

try {

// Add category filter if specified
if (!empty($category_filter)) {
    $sql .= " AND LOWER(c.name) = LOWER(?)";
    $params[] = $category_filter;
}

// Add search filter if specified
if (!empty($search_query)) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $search_term = "%$search_query%";
    $params[] = $search_term;
    $params[] = $search_term;
}

// Add sorting
switch ($sort_by) {
    case 'price_low':
        $sql .= " ORDER BY p.price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY p.price DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY p.name ASC";
        break;
    case 'name_desc':
        $sql .= " ORDER BY p.name DESC";
        break;
    default: // newest first
        $sql .= " ORDER BY p.created_at DESC";
}

// Get total count for pagination
$count_sql = str_replace("p.*, c.name as category_name", "COUNT(*) as total", $sql);
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_products = $stmt->fetchColumn();
$total_pages = ceil($total_products / $items_per_page);

// Add pagination to the query
$sql .= " LIMIT ? OFFSET ?";
$params[] = $items_per_page;
$params[] = $offset;

// Debug: Log the final SQL query
$debug_sql = $sql;
foreach ($params as $param) {
    $debug_sql = preg_replace('/\?/', "'" . $param . "'", $debug_sql, 1);
}
error_log("Products query: " . $debug_sql);

// Execute the query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Debug: Log the number of products found
error_log("Found " . count($products) . " products");

// Get all categories for filter
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

require_once 'includes/header.php';
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <!-- Search and Filter Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="products.php" method="get" class="row g-3">
                        <div class="col-md-5">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search products..." 
                                       value="<?php echo htmlspecialchars($search_query); ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo htmlspecialchars($category['name']); ?>"
                                        <?php echo ($category_filter == $category['name']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="newest" <?php echo ($sort_by == 'newest') ? 'selected' : ''; ?>>Newest First</option>
                                <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="name_asc" <?php echo ($sort_by == 'name_asc') ? 'selected' : ''; ?>>Name: A to Z</option>
                                <option value="name_desc" <?php echo ($sort_by == 'name_desc') ? 'selected' : ''; ?>>Name: Z to A</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <a href="products.php" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="row">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 product-card">
                                <?php if ($product['is_featured']): ?>
                                    <span class="badge bg-warning text-dark position-absolute" style="top: 10px; right: 10px;">Featured</span>
                                <?php endif; ?>
                                <?php 
                                // Get the image URL using the image helper
                                $image_url = getProductImage($product['image_url'] ?? '');
                                // Output the image directly with error handling
                                ?>
                                <img src="<?php echo htmlspecialchars($image_url); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.onerror=null; this.src='<?php echo BASE_URL; ?>/assets/images/placeholder.jpg';">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-info"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
                                        <div class="text-warning">
                                            <?php for ($i = 0; $i < 5; $i++): ?>
                                                <i class="fas fa-star<?php echo ($i < 4) ? '' : '-half-alt'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text text-muted small">
                                        <?php 
                                        $desc = strip_tags($product['description']);
                                        echo strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc;
                                        ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="h5 mb-0">$<?php echo number_format($product['price'], 2); ?></span>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="addToCart(<?php echo $product['id']; ?>, 1); return false;"
                                                    title="Add to Cart"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="toggleWishlist(<?php echo $product['id']; ?>); return false;"
                                                    title="Add to Wishlist"
                                                    data-bs-toggle="tooltip">
                                                <i class="far fa-heart"></i>
                                            </button>
                                            <a href="product.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-sm btn-outline-secondary"
                                               title="View Details"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">
                            No products found. Try adjusting your search or filter criteria.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php 
                                    $params = $_GET;
                                    $params['page'] = $page - 1;
                                    echo http_build_query($params);
                                ?>">Previous</a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php 
                                    $params = $_GET;
                                    $params['page'] = $i;
                                    echo http_build_query($params);
                                ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php 
                                    $params = $_GET;
                                    $params['page'] = $page + 1;
                                    echo http_build_query($params);
                                ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
