<?php
// Include database connection
require_once 'config/database.php';

// Sample products data
$products = [
    [
        'category_id' => 1, // Wall Decor
        'name' => 'Bohemian Tapestry Wall Hanging',
        'description' => 'Handwoven macramé wall hanging with wooden beads and tassels, perfect for adding boho chic to any room.',
        'price' => 49.99,
        'image_url' => 'products/bohemian-tapestry.jpg',
        'stock_quantity' => 25,
        'is_featured' => 1
    ],
    [
        'category_id' => 2, // Table Decor
        'name' => 'Rustic Wooden Centerpiece Bowl',
        'description' => 'Handcrafted wooden bowl made from reclaimed teak, perfect for centerpieces or fruit display.',
        'price' => 34.99,
        'image_url' => 'products/wooden-bowl.jpg',
        'stock_quantity' => 18,
        'is_featured' => 1
    ],
    [
        'category_id' => 3, // Lighting
        'name' => 'Rattan Pendant Light',
        'description' => 'Handwoven rattan pendant light with Edison bulb, creates beautiful light patterns.',
        'price' => 89.99,
        'image_url' => 'products/rattan-pendant.jpg',
        'stock_quantity' => 12,
        'is_featured' => 1
    ],
    [
        'category_id' => 4, // Textiles
        'name' => 'Linen Throw Blanket',
        'description' => 'Luxurious 100% linen throw blanket, perfect for sofas or beds, available in multiple colors.',
        'price' => 59.99,
        'image_url' => 'products/linen-throw.jpg',
        'stock_quantity' => 30,
        'is_featured' => 1
    ],
    [
        'category_id' => 1, // Wall Decor
        'name' => 'Minimalist Black and White Art Print',
        'description' => 'High-quality art print with minimalist black and white geometric design, comes framed.',
        'price' => 29.99,
        'image_url' => 'products/minimalist-print.jpg',
        'stock_quantity' => 20,
        'is_featured' => 0
    ],
    [
        'category_id' => 2, // Table Decor
        'name' => 'Ceramic Vase Set',
        'description' => 'Set of 3 ceramic vases in varying heights, hand-glazed in neutral tones.',
        'price' => 45.99,
        'image_url' => 'products/ceramic-vases.jpg',
        'stock_quantity' => 15,
        'is_featured' => 1
    ]
];

try {
    // Prepare SQL statement
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, image_url, stock_quantity, is_featured) 
                          VALUES (:category_id, :name, :description, :price, :image_url, :stock_quantity, :is_featured)");
    
    $added = 0;
    
    // Insert each product
    foreach ($products as $product) {
        // Check if product already exists
        $check = $pdo->prepare("SELECT id FROM products WHERE name = ?");
        $check->execute([$product['name']]);
        
        if (!$check->fetch()) {
            $stmt->execute([
                ':category_id' => $product['category_id'],
                ':name' => $product['name'],
                ':description' => $product['description'],
                ':price' => $product['price'],
                ':image_url' => $product['image_url'],
                ':stock_quantity' => $product['stock_quantity'],
                ':is_featured' => $product['is_featured']
            ]);
            $added++;
        }
    }
    
    echo "Successfully added $added new products to the database.";
    
} catch (PDOException $e) {
    die("Error adding products: " . $e->getMessage());
}

// Create products directory if it doesn't exist
$productsDir = __DIR__ . '/assets/images/products';
if (!file_exists($productsDir)) {
    mkdir($productsDir, 0777, true);
    echo "Created products directory: $productsDir";
}
?>

<h2>Sample Products Added Successfully</h2>
<p>We've added $added new products to your store. You can now view them on the <a href="index.php">homepage</a>.</p>
<p>Note: The product images are referenced but not included. Please add the actual image files to the <code>assets/images/products/</code> directory.</p>
