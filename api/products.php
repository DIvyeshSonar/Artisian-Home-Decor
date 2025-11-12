<?php
require_once 'config.php';

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $request = explode("/", trim($_SERVER['PATH_INFO'],'/'));
    $endpoint = array_shift($request);
    
    // Get database connection
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    switch ($method) {
        case 'GET':
            // Get all products or single product
            if (isset($_GET['id'])) {
                // Get single product
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product) {
                    // Get category name
                    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
                    $stmt->execute([$product['category_id']]);
                    $category = $stmt->fetch(PDO::FETCH_ASSOC);
                    $product['category'] = $category ? $category['name'] : 'Uncategorized';
                    
                    jsonResponse($product);
                } else {
                    jsonResponse(null, 404, 'Product not found');
                }
            } else {
                // Get all products with filters
                $where = [];
                $params = [];
                
                // Apply filters
                if (isset($_GET['category_id'])) {
                    $where[] = "p.category_id = ?";
                    $params[] = $_GET['category_id'];
                }
                
                if (isset($_GET['is_featured'])) {
                    $where[] = "p.is_featured = ?";
                    $params[] = $_GET['is_featured'];
                }
                
                if (isset($_GET['search'])) {
                    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
                    $searchTerm = "%" . $_GET['search'] . "%";
                    $params[] = $searchTerm;
                    $params[] = $searchTerm;
                }
                
                // Build query
                $query = "SELECT p.*, c.name as category_name 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id";
                
                if (!empty($where)) {
                    $query .= " WHERE " . implode(" AND ", $where);
                }
                
                // Add sorting
                $sort = isset($_GET['sort']) ? $_GET['sort'] : 'p.created_at';
                $order = isset($_GET['order']) && strtoupper($_GET['order']) == 'ASC' ? 'ASC' : 'DESC';
                $query .= " ORDER BY $sort $order";
                
                // Add pagination
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
                $offset = ($page - 1) * $limit;
                $query .= " LIMIT $limit OFFSET $offset";
                
                // Execute query
                $stmt = $pdo->prepare($query);
                $stmt->execute($params);
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Get total count for pagination
                $countQuery = "SELECT COUNT(*) as total FROM products p";
                if (!empty($where)) {
                    $countQuery .= " WHERE " . implode(" AND ", $where);
                }
                $countStmt = $pdo->prepare($countQuery);
                $countStmt->execute($params);
                $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
                
                jsonResponse([
                    'products' => $products,
                    'pagination' => [
                        'total' => (int)$total,
                        'page' => $page,
                        'limit' => $limit,
                        'total_pages' => ceil($total / $limit)
                    ]
                ]);
            }
            break;
            
        case 'POST':
            // Create new product (admin only)
            $token = verifyToken();
            // Verify admin role here
            
            $data = getRequestData();
            
            // Validate input
            $required = ['name', 'description', 'price', 'category_id', 'stock_quantity'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    jsonResponse(null, 400, "$field is required");
                }
            }
            
            // Handle image upload
            $imageUrl = '';
            if (!empty($_FILES['image'])) {
                $targetDir = __DIR__ . "/../uploads/products/";
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES["image"]["name"]);
                $targetFile = $targetDir . $fileName;
                
                // Check if image file is a actual image or fake image
                $check = getimagesize($_FILES["image"]["tmp_name"]);
                if ($check === false) {
                    jsonResponse(null, 400, 'File is not an image');
                }
                
                // Check file size (5MB max)
                if ($_FILES["image"]["size"] > 5000000) {
                    jsonResponse(null, 400, 'File is too large. Max size is 5MB');
                }
                
                // Allow certain file formats
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                    jsonResponse(null, 400, 'Only JPG, JPEG, PNG & GIF files are allowed');
                }
                
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    $imageUrl = "/project/uploads/products/" . $fileName;
                } else {
                    jsonResponse(null, 500, 'Error uploading file');
                }
            } else if (!empty($data['image_url'])) {
                $imageUrl = $data['image_url'];
            } else {
                $imageUrl = '/project/assets/images/placeholder.jpg';
            }
            
            // Insert product
            $stmt = $pdo->prepare("
                INSERT INTO products 
                (name, description, price, category_id, stock_quantity, image_url, is_featured, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $data['name'],
                $data['description'],
                $data['price'],
                $data['category_id'],
                $data['stock_quantity'],
                $imageUrl,
                isset($data['is_featured']) ? 1 : 0
            ]);
            
            $productId = $pdo->lastInsertId();
            
            // Get the created product
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            jsonResponse($product, 201, 'Product created successfully');
            break;
            
        case 'PUT':
            // Update product (admin only)
            $token = verifyToken();
            // Verify admin role here
            
            if (!isset($_GET['id'])) {
                jsonResponse(null, 400, 'Product ID is required');
            }
            
            $data = getRequestData();
            
            // Get existing product
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$product) {
                jsonResponse(null, 404, 'Product not found');
            }
            
            // Handle image upload if new image is provided
            $imageUrl = $product['image_url'];
            if (!empty($_FILES['image'])) {
                $targetDir = __DIR__ . "/../uploads/products/";
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                
                $fileName = uniqid() . '_' . basename($_FILES["image"]["name"]);
                $targetFile = $targetDir . $fileName;
                
                // Check if image file is a actual image or fake image
                $check = getimagesize($_FILES["image"]["tmp_name"]);
                if ($check === false) {
                    jsonResponse(null, 400, 'File is not an image');
                }
                
                // Check file size (5MB max)
                if ($_FILES["image"]["size"] > 5000000) {
                    jsonResponse(null, 400, 'File is too large. Max size is 5MB');
                }
                
                // Allow certain file formats
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                    jsonResponse(null, 400, 'Only JPG, JPEG, PNG & GIF files are allowed');
                }
                
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    // Delete old image if it's not the default placeholder
                    if ($imageUrl && $imageUrl !== '/project/assets/images/placeholder.jpg') {
                        $oldImagePath = __DIR__ . '/..' . parse_url($imageUrl, PHP_URL_PATH);
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    $imageUrl = "/project/uploads/products/" . $fileName;
                } else {
                    jsonResponse(null, 500, 'Error uploading file');
                }
            } else if (!empty($data['image_url'])) {
                $imageUrl = $data['image_url'];
            }
            
            // Update product
            $stmt = $pdo->prepare("
                UPDATE products 
                SET name = ?, 
                    description = ?, 
                    price = ?, 
                    category_id = ?, 
                    stock_quantity = ?, 
                    image_url = ?, 
                    is_featured = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['name'] ?? $product['name'],
                $data['description'] ?? $product['description'],
                $data['price'] ?? $product['price'],
                $data['category_id'] ?? $product['category_id'],
                $data['stock_quantity'] ?? $product['stock_quantity'],
                $imageUrl,
                isset($data['is_featured']) ? 1 : 0,
                $_GET['id']
            ]);
            
            // Get the updated product
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $updatedProduct = $stmt->fetch(PDO::FETCH_ASSOC);
            
            jsonResponse($updatedProduct, 200, 'Product updated successfully');
            break;
            
        case 'DELETE':
            // Delete product (admin only)
            $token = verifyToken();
            // Verify admin role here
            
            if (!isset($_GET['id'])) {
                jsonResponse(null, 400, 'Product ID is required');
            }
            
            // Get product to delete image
            $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                // Delete image if it's not the default placeholder
                if ($product['image_url'] && $product['image_url'] !== '/project/assets/images/placeholder.jpg') {
                    $imagePath = __DIR__ . '/..' . parse_url($product['image_url'], PHP_URL_PATH);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
                
                // Delete product
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                
                jsonResponse(null, 200, 'Product deleted successfully');
            } else {
                jsonResponse(null, 404, 'Product not found');
            }
            break;
            
        default:
            jsonResponse(null, 405, 'Method not allowed');
    }
    
} catch (PDOException $e) {
    jsonResponse(null, 500, 'Database error: ' . $e->getMessage());
} catch (Exception $e) {
    jsonResponse(null, 500, 'Server error: ' . $e->getMessage());
}
?>
