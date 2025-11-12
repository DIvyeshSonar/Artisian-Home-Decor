<?php
// Create images directory if it doesn't exist
$imageDir = 'assets/images';
if (!file_exists($imageDir)) {
    mkdir($imageDir, 0777, true);
}

// Hero images to download
$images = [
    'hero-1.jpg' => 'https://images.unsplash.com/photo-1616486338815-3d985aa01bda?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
    'hero-2.jpg' => 'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
    'hero-3.jpg' => 'https://images.unsplash.com/photo-1565538810643-b5bdb714032a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80'
];

foreach ($images as $filename => $url) {
    $filepath = $imageDir . '/' . $filename;
    
    // Download the image
    $imageData = @file_get_contents($url);
    
    if ($imageData !== false) {
        $result = file_put_contents($filepath, $imageData);
        if ($result !== false) {
            echo "Successfully downloaded $filename<br>";
        } else {
            echo "Failed to save $filename<br>";
        }
    } else {
        echo "Failed to download $filename from $url<br>";
    }
}

echo "<br>All done! <a href='index.php'>Go back to homepage</a>";
?>
