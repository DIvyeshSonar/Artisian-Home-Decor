<?php
// Configuration
$images = [
    // Hero Image
    'hero-2.jpg' => 'https://images.unsplash.com/photo-1616486338815-3d985aa15b4f?w=1200&h=600&fit=crop',
    
    // Category Images
    'categories/wall-decor.jpg' => 'https://images.unsplash.com/photo-1578303512597-81e6cc155b3e?w=800&h=800&fit=crop',
    'categories/table-decor.jpg' => 'https://images.unsplash.com/photo-1605774337664-7a846e9cdf17?w=800&h=800&fit=crop',
    'categories/lighting.jpg' => 'https://images.unsplash.com/photo-1513506003900-6f5150e4fc28?w=800&h=800&fit=crop',
    'categories/furniture.jpg' => 'https://images.unsplash.com/photo-1555041463-a586c61ea9bc?w=800&h=800&fit=crop',
    'categories/textiles.jpg' => 'https://images.unsplash.com/photo-1556906781-9d26b4fcc868?w=800&h=800&fit=crop',
    'categories/garden.jpg' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=800&h=800&fit=crop',
    
    // Instagram Images
    'instagram/instagram-1.jpg' => 'https://images.unsplash.com/photo-1556228453-efd6d1f6f2e1?w=600&h=600&fit=crop',
    'instagram/instagram-2.jpg' => 'https://images.unsplash.com/photo-1556906781-9d26b4fcc868?w=600&h=600&fit=crop',
    'instagram/instagram-3.jpg' => 'https://images.unsplash.com/photo-1556906781-9d26b4fcc868?w=600&h=600&fit=crop',
    'instagram/instagram-4.jpg' => 'https://images.unsplash.com/photo-1556228453-efd6d1f6f2e1?w=600&h=600&fit=crop',
    'instagram/instagram-5.jpg' => 'https://images.unsplash.com/photo-1556906781-9d26b4fcc868?w=600&h=600&fit=crop',
    'instagram/instagram-6.jpg' => 'https://images.unsplash.com/photo-1556228453-efd6d1f6f2e1?w=600&h=600&fit=crop',
    
    // Sale Banner
    'summer-sale.jpg' => 'https://images.unsplash.com/photo-1607082349566-187342175e2f?w=1200&h=400&fit=crop'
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

// Download function
function downloadImage($url, $path) {
    $ch = curl_init($url);
    $fp = fopen($path, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    fclose($fp);
    return $httpCode == 200;
}

// Download all images
echo "Starting image download...\n";
foreach ($images as $path => $url) {
    $fullPath = 'assets/images/' . $path;
    echo "Downloading $fullPath... ";
    if (downloadImage($url, $fullPath)) {
        echo "[OK]\n";
    } else {
        echo "[FAILED]\n";
    }
}

// Download testimonial images
for ($i = 1; $i <= 4; $i++) {
    $url = "https://i.pravatar.cc/800?img=" . rand(1, 70);
    $path = "assets/images/testimonials/user{$i}.jpg";
    echo "Downloading $path... ";
    if (downloadImage($url, $path)) {
        echo "[OK]\n";
    } else {
        echo "[FAILED]\n";
    }
}

echo "\nAll images have been downloaded!\n";
?>
