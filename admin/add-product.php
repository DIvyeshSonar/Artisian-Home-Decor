<?php
// Start session and include database connection
session_start();
require_once '../config/database.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit();
}

// Get categories for the dropdown
$categories = [];
$error = null;
try {
    // First check if categories table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'categories'")->rowCount() > 0;
    
    if (!$tableExists) {
        $error = "The categories table does not exist. Please run the database setup script first.";
        error_log($error);
    } else {
        // Check if there are any active categories
        $count = $pdo->query("SELECT COUNT(*) FROM categories WHERE is_active = 1")->fetchColumn();
        
        if ($count == 0) {
            $error = "No active categories found. Please add categories first or activate existing ones.";
            error_log($error);
            
            // For debugging, get all categories regardless of status
            $stmt = $pdo->query("SELECT id, name, is_active FROM categories ORDER BY name");
            $allCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($allCategories) > 0) {
                $error .= " (Found " . count($allCategories) . " inactive categories in the database)";
            }
        } else {
            // Get active categories
            $stmt = $pdo->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name");
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
    error_log($error);
}

// Get form data from session if available
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.2/min/dropzone.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-4">
        <h2>Add New Product</h2>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <form action="save-product.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">Product Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($form_data['name'] ?? '') ?>" required>
                                <div class="invalid-feedback">Please enter a product name.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="4"><?= htmlspecialchars($form_data['description'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="price" class="form-label">Price *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="price" 
                                               name="price" value="<?= htmlspecialchars($form_data['price'] ?? '') ?>" required>
                                        <div class="invalid-feedback">Please enter a valid price.</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="sale_price" class="form-label">Sale Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="sale_price" 
                                               name="sale_price" value="<?= htmlspecialchars($form_data['sale_price'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="cost_price" class="form-label">Cost Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="cost_price" 
                                               name="cost_price" value="<?= htmlspecialchars($form_data['cost_price'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-warning">
                                        <?= $error ?>
                                        <div class="mt-2">
                                            <a href="categories.php" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="bi bi-tags"></i> Manage Categories
                                            </a>
                                            <a href="sample-data.php" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-database-add"></i> Load Sample Data
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <select class="form-select <?= !empty($error) ? 'is-invalid' : '' ?>" 
                                        id="category_id" 
                                        name="category_id" 
                                        <?= empty($categories) ? 'disabled' : 'required' ?>>
                                    <option value=""><?= empty($categories) ? 'No categories available' : 'Select a category' ?></option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>" 
                                            <?= (isset($form_data['category_id']) && $form_data['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">
                                    <?= !empty($error) ? $error : 'Please select a category' ?>
                                </div>
                            </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity *</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" 
                                           value="<?= htmlspecialchars($form_data['quantity'] ?? '0') ?>" required>
                                    <div class="invalid-feedback">Please enter a valid quantity.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">Product Image</div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <img id="image-preview" src="https://via.placeholder.com/300" 
                                     class="img-thumbnail" style="max-height: 200px;">
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Image</label>
                                <input class="form-control" type="file" id="image" name="image" accept="image/*">
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">Publish</div>
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                       value="1" <?= (isset($form_data['is_featured']) && $form_data['is_featured']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_featured">Featured Product</label>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" <?= !isset($form_data['is_active']) || $form_data['is_active'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Save Product</button>
                                <a href="products.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Form validation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
    </script>
</body>
</html>
