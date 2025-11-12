<?php
// Set the content-type
header('Content-Type: image/jpeg');

// Create a 800x600 image
$width = 800;
$height = 600;
$image = imagecreatetruecolor($width, $height);

// Set background color (light gray)
$bgColor = imagecolorallocate($image, 245, 245, 245);
imagefill($image, 0, 0, $bgColor);

// Set text color (dark gray)
$textColor = imagecolorallocate($image, 120, 120, 120);

// Add text
$text = "Image Not Available";
$fontSize = 5;
$font = 5; // Built-in font

// Calculate text position to center it
$textWidth = imagefontwidth($fontSize) * strlen($text);
$textX = ($width - $textWidth) / 2;
$textY = $height / 2;

// Add the text to the image
imagestring($image, $font, $textX, $textY, $text, $textColor);

// Output the image
imagejpeg($image, __DIR__ . '/assets/images/placeholder.jpg');

// Free up memory
imagedestroy($image);

echo 'Placeholder image created successfully at: ' . __DIR__ . '/assets/images/placeholder.jpg';
?>
