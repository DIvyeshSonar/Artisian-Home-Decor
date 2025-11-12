<?php
// Define the base path
$base_path = __DIR__ . '/assets/images';
$sub_dirs = ['products', 'categories', 'banners'];

// Create the main images directory if it doesn't exist
if (!file_exists($base_path)) {
    if (mkdir($base_path, 0755, true)) {
        echo "Created directory: $base_path<br>";
    } else {
        die("Failed to create directory: $base_path");
    }
}

// Create subdirectories
foreach ($sub_dirs as $dir) {
    $path = "$base_path/$dir";
    if (!file_exists($path)) {
        if (mkdir($path, 0755)) {
            echo "Created directory: $path<br>";
        } else {
            echo "Failed to create directory: $path<br>";
        }
    }
}

// Create a test file to verify permissions
$test_file = "$base_path/test.txt";
if (file_put_contents($test_file, 'test') !== false) {
    echo "Successfully created test file: $test_file<br>";
    unlink($test_file); // Clean up
} else {
    echo "Failed to create test file. Check directory permissions.<br>";
}

// Check if placeholder exists, if not create it
$placeholder_src = 'https://via.placeholder.com/300x200?text=No+Image+Available';
$placeholder_dest = "$base_path/placeholder.jpg";

if (!file_exists($placeholder_dest)) {
    $placeholder_content = @file_get_contents($placeholder_src);
    if ($placeholder_content !== false) {
        if (file_put_contents($placeholder_dest, $placeholder_content) !== false) {
            echo "Created placeholder image: $placeholder_dest<br>";
        } else {
            echo "Failed to save placeholder image. Check directory permissions.<br>";
        }
    } else {
        echo "Could not download placeholder image. Check your internet connection.<br>";
    }
} else {
    echo "Placeholder image already exists: $placeholder_dest<br>";
}

echo "<h3>Directory Structure:</h3>";
echo "<pre>";
function listDir($path, $level = 0) {
    $items = scandir($path);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        echo str_repeat('  ', $level) . "- $item" . (is_dir("$path/$item") ? "/" : "") . "<br>";
        if (is_dir("$path/$item")) {
            listDir("$path/$item", $level + 1);
        }
    }
}
listDir(__DIR__);
echo "</pre>";
?>
