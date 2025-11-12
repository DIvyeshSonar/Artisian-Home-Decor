<?php
// Configuration
$baseUrl = 'https://source.unsplash.com/featured/';
$categories = [
    'wall-decor' => ['art', 'painting', 'wall-art'],
    'table-decor' => ['decor', 'centerpiece', 'table-setting'],
    'lighting' => ['lamp', 'lighting', 'chandelier'],
    'furniture' => ['furniture', 'sofa', 'chair'],
    'textiles' => ['textile', 'fabric', 'pillow'],
    'garden' => ['garden', 'plants', 'outdoor']
];

// Create directories if they don't exist
$dirs = [
    'assets/images/categories',
    'assets/images/testimonials',
    'assets/images/instagram'
];

foreach ($dirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Function to download image
function downloadImage($url, $path) {
    $ch = curl_init($url);
    $fp = fopen($path, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_exec($ch);
    curl_close($ch);
    fclose($fp);
}

// Generate hero image
echo "Downloading hero image...\n";
$heroUrl = 'https://images.unsplash.com/photo-1616486338815-3d985aa15b4f?w=1200&h=600&fit=crop';
downloadImage($heroUrl, 'assets/images/hero-2.jpg');

// Generate category images
echo "Downloading category images...\n";
foreach ($categories as $category => $keywords) {
    $url = $baseUrl . '400x400/?' . urlencode(implode(',', $keywords));
    downloadImage($url, "assets/images/categories/{$category}.jpg");
    echo "Created: assets/images/categories/{$category}.jpg\n";
    
    // Also create instagram versions
    $instaUrl = $baseUrl . '300x300/?' . urlencode(implode(',', $keywords));
    downloadImage($instaUrl, "assets/images/instagram/instagram-{$category}.jpg");
    echo "Created: assets/images/instagram/instagram-{$category}.jpg\n";
}

// Generate testimonial images
echo "Downloading testimonial images...\n";
for ($i = 1; $i <= 4; $i++) {
    $url = 'https://i.pravatar.cc/150?img=' . rand(1, 70);
    downloadImage($url, "assets/images/testimonials/user{$i}.jpg");
    echo "Created: assets/images/testimonials/user{$i}.jpg\n";
}

// Generate sale banner
echo "Downloading sale banner...\n";
$saleUrl = 'https://images.unsplash.com/photo-1607082349566-187342175e2f?w=1200&h=400&fit=crop';
downloadImage($saleUrl, 'assets/images/summer-sale.jpg');

echo "\nAll placeholder images have been created successfully!\n";
?>
