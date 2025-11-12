<?php
// Create hero directory if it doesn't exist
$heroDir = 'assets/images/hero';
if (!file_exists($heroDir)) {
    mkdir($heroDir, 0777, true);
}

// Hero images to download
$heroImages = [
    'hero-1.jpg' => 'https://images.unsplash.com/photo-1616486338815-3d985aa01bda?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80',
    'hero-3.jpg' => 'https://images.unsplash.com/photo-1565538810643-b5bdb714032a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80'
];

// Function to download image
function downloadImage($url, $path) {
    $ch = curl_init($url);
    $fp = fopen($path, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
    curl_exec($ch);
    curl_close($ch);
    fclose($fp);
}

// Download hero images
echo "<h2>Downloading Hero Images</h2>";
echo "<ul>";

foreach ($heroImages as $filename => $url) {
    $path = "$heroDir/$filename";
    
    if (!file_exists($path)) {
        downloadImage($url, $path);
        echo "<li>Downloaded: $path</li>";
    } else {
        echo "<li>Already exists: $path</li>";
    }
}

echo "</ul>";
echo "<h3>Hero images have been downloaded. <a href='/project/'>Go to Homepage</a></h3>";
?>
