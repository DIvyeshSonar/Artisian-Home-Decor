<?php
// Start session and include database connection
session_start();
require_once '../config/database.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data and sanitize
        $name = trim($_POST['name']);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $description = trim($_POST['description']);
        $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $compare_price = !empty($_POST['sale_price']) ? 
            filter_var($_POST['sale_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
        $cost_per_item = !empty($_POST['cost_price']) ? 
            filter_var($_POST['cost_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
        $stock_quantity = intval($_POST['quantity']);
        $category_id = intval($_POST['category_id']);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle file upload for product image
        $image_url = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/products/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_url = 'uploads/products/' . $file_name;
            }
        }
        
        // Prepare and execute the SQL query
        $stmt = $pdo->prepare("
            INSERT INTO products 
            (name, slug, description, price, compare_price, cost_per_item, 
             stock_quantity, category_id, image_url, is_featured, is_active, created_at, updated_at) 
            VALUES 
            (:name, :slug, :description, :price, :compare_price, :cost_per_item, 
             :stock_quantity, :category_id, :image_url, :is_featured, :is_active, NOW(), NOW())
        
        ");
        
        $stmt->execute([
            ':name' => $name,
            ':slug' => $slug,
            ':description' => $description,
            ':price' => $price,
            ':sale_price' => $sale_price,
            ':cost_price' => $cost_price,
            ':quantity' => $quantity,
            ':category_id' => $category_id,
            ':image_url' => $image_url,
            ':is_featured' => $is_featured,
            ':is_active' => $is_active
        ]);
        
        // Get the ID of the newly created product
        $product_id = $pdo->lastInsertId();
        
        // Redirect to product list with success message
        $_SESSION['success'] = "Product added successfully!";
        header('Location: products.php');
        exit();
        
    } catch (PDOException $e) {
        // Log the error
        error_log("Error adding product: " . $e->getMessage());
        
        // Store form data in session to repopulate the form
        $_SESSION['form_data'] = $_POST;
        
        // Redirect back to the form with error message
        $_SESSION['error'] = "Error adding product: " . $e->getMessage();
        header('Location: add-product.php');
        exit();
    }
} else {
    // If not a POST request, redirect to the form
    header('Location: add-product.php');
    exit();
}
