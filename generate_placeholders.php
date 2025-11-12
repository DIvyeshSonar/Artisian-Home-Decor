<?php
// Create placeholder images
$images = [
    'hero-2.jpg' => [1200, 600],
    'categories/wall-decor.jpg' => 400,
    'categories/table-decor.jpg' => 400,
    'categories/lighting.jpg' => 400,
    'categories/furniture.jpg' => 400,
    'categories/textiles.jpg' => 400,
    'categories/garden.jpg' => 400,
    'summer-sale.jpg' => [1200, 400],
    'testimonials/user1.jpg' => 150,
    'testimonials/user2.jpg' => 150,
    'testimonials/user3.jpg' => 150,
    'testimonials/user4.jpg' => 150,
    'instagram/instagram-1.jpg' => 300,
    'instagram/instagram-2.jpg' => 300,
    'instagram/instagram-3.jpg' => 300,
    'instagram/instagram-4.jpg' => 300,
    'instagram/instagram-5.jpg' => 300,
    'instagram/instagram-6.jpg' => 300,
];

foreach ($images as $path => $size) {
    $width = is_array($size) ? $size[0] : $size;
    $height = is_array($size) ? $size[1] : $size;
    
    // Create a blank image
    $image = imagecreatetruecolor($width, $height);
    
    // Fill with a light gray background
    $bgColor = imagecolorallocate($image, 240, 240, 240);
    imagefill($image, 0, 0, $bgColor);
    
    // Add text
    $textColor = imagecolorallocate($image, 150, 150, 150);
    $text = $width . 'x' . $height;
    $fontSize = min($width, $height) / 10;
    $font = 5; // Built-in font
    
    // Center text
    $textWidth = imagefontwidth($font) * strlen($text);
    $textHeight = imagefontheight($font);
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2;
    
    imagestring($image, $font, $x, $y, $text, $textColor);
    
    // Save the image
    $fullPath = 'assets/images/' . $path;
    imagejpeg($image, $fullPath, 80);
    imagedestroy($image);
    
    echo "Created: $fullPath\n";
}

echo "All placeholder images have been created.\n";
?>
