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
            // Get all categories or single category
            if (isset($_GET['id'])) {
                // Get single category
                $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $category = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($category) {
                    // Get product count for this category
                    $stmt = $pdo->prepare("SELECT COUNT(*) as product_count FROM products WHERE category_id = ?");
                    $stmt->execute([$category['id']]);
                    $count = $stmt->fetch(PDO::FETCH_ASSOC);
                    $category['product_count'] = $count['product_count'];
                    
                    jsonResponse($category);
                } else {
                    jsonResponse(null, 404, 'Category not found');
                }
            } else {
                // Get all categories with product counts
                $query = "
                    SELECT c.*, COUNT(p.id) as product_count 
                    FROM categories c
                    LEFT JOIN products p ON c.id = p.category_id
                    GROUP BY c.id
                    ORDER BY c.name
                ";
                
                $stmt = $pdo->query($query);
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                jsonResponse($categories);
            }
            break;
            
        case 'POST':
            // Create new category (admin only)
            $token = verifyToken();
            // Verify admin role here
            
            $data = getRequestData();
            
            // Validate input
            if (empty($data['name'])) {
                jsonResponse(null, 400, 'Category name is required');
            }
            
            // Check if category already exists
            $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
            $stmt->execute([$data['name']]);
            if ($stmt->fetch()) {
                jsonResponse(null, 400, 'Category already exists');
            }
            
            // Insert category
            $stmt = $pdo->prepare("
                INSERT INTO categories (name, description, created_at)
                VALUES (?, ?, NOW())
            ");
            
            $stmt->execute([
                $data['name'],
                $data['description'] ?? null
            ]);
            
            $categoryId = $pdo->lastInsertId();
            
            // Get the created category
            $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$categoryId]);
            $category = $stmt->fetch(PDO::FETCH_ASSOC);
            
            jsonResponse($category, 201, 'Category created successfully');
            break;
            
        case 'PUT':
            // Update category (admin only)
            $token = verifyToken();
            // Verify admin role here
            
            if (!isset($_GET['id'])) {
                jsonResponse(null, 400, 'Category ID is required');
            }
            
            $data = getRequestData();
            
            // Check if category exists
            $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $category = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$category) {
                jsonResponse(null, 404, 'Category not found');
            }
            
            // Check if new name already exists
            if (!empty($data['name']) && $data['name'] !== $category['name']) {
                $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
                $stmt->execute([$data['name'], $_GET['id']]);
                if ($stmt->fetch()) {
                    jsonResponse(null, 400, 'Category name already exists');
                }
            }
            
            // Update category
            $stmt = $pdo->prepare("
                UPDATE categories 
                SET name = ?, 
                    description = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['name'] ?? $category['name'],
                $data['description'] ?? $category['description'],
                $_GET['id']
            ]);
            
            // Get the updated category
            $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $updatedCategory = $stmt->fetch(PDO::FETCH_ASSOC);
            
            jsonResponse($updatedCategory, 200, 'Category updated successfully');
            break;
            
        case 'DELETE':
            // Delete category (admin only)
            $token = verifyToken();
            // Verify admin role here
            
            if (!isset($_GET['id'])) {
                jsonResponse(null, 400, 'Category ID is required');
            }
            
            // Check if category exists
            $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $category = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$category) {
                jsonResponse(null, 404, 'Category not found');
            }
            
            // Check if category has products
            $stmt = $pdo->prepare("SELECT COUNT(*) as product_count FROM products WHERE category_id = ?");
            $stmt->execute([$_GET['id']]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['product_count'] > 0) {
                jsonResponse(null, 400, 'Cannot delete category with products. Please remove or reassign products first.');
            }
            
            // Delete category
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            
            jsonResponse(null, 200, 'Category deleted successfully');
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
