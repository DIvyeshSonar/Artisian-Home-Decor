<?php
/**
 * Get the correct image path for a product
 * @param string $image_url The image URL from the database
 * @param bool $return_path Whether to return the filesystem path (true) or web URL (false)
 * @return string The correct image path or placeholder if not found
 */
function getProductImage($image_url, $return_path = false) {
    $base_url = '/project';
    $placeholder = $base_url . '/assets/images/placeholder.jpg';
    
    // Debug: Log the incoming image URL
    error_log("Processing image URL: " . $image_url);
    
    // If no image URL, return placeholder
    if (empty($image_url)) {
        $placeholder_path = $return_path ? __DIR__ . '/..' . $placeholder : $placeholder;
        error_log("No image URL provided, using placeholder: " . $placeholder_path);
        return $placeholder_path;
    }
    
    // Clean up the image URL
    $image_url = ltrim($image_url, '/');
    
    // Check if the URL is already a full URL (starts with http)
    if (strpos($image_url, 'http') === 0) {
        return $return_path ? $image_url : $image_url;
    }
    
    // Define possible base paths
    $base_paths = [
        __DIR__ . '/..',                    // project root relative to includes directory
        $_SERVER['DOCUMENT_ROOT'] ?? ''     // document root from server
    ];
    
    // Try different path combinations
    $possible_paths = [];
    
    // Original path as is
    $possible_paths[] = $image_url;
    
    // If path doesn't start with project, try adding it
    if (strpos($image_url, 'project/') !== 0) {
        $possible_paths[] = 'project/' . $image_url;
    }
    
    // If path doesn't have assets/, try adding it
    if (strpos($image_url, 'assets/') !== 0) {
        $possible_paths[] = 'assets/images/products/' . $image_url;
        $possible_paths[] = 'project/assets/images/products/' . $image_url;
    }
    
    // Check each possible path
    foreach ($possible_paths as $path) {
        // Try with document root first
        foreach ($base_paths as $base) {
            $full_path = rtrim($base, '/\\') . '/' . ltrim($path, '/');
            
            // Normalize path for Windows
            $full_path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $full_path);
            
            if (file_exists($full_path) && is_readable($full_path)) {
                if ($return_path) {
                    return $full_path;
                } else {
                    // Convert back to URL
                    $web_path = str_replace(
                        str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $_SERVER['DOCUMENT_ROOT'] ?? ''), 
                        '', 
                        $full_path
                    );
                    $web_path = str_replace(DIRECTORY_SEPARATOR, '/', $web_path);
                    return '/' . ltrim($web_path, '/');
                }
            }
        }
    }
    
    // If we get here, the image wasn't found - log it and return the placeholder
    $placeholder_full = __DIR__ . '/..' . $placeholder;
    error_log("Image not found: " . $image_url . ". Tried paths: " . implode(", ", $possible_paths));
    
    return $return_path ? $placeholder_full : $placeholder;
}

/**
 * Get image HTML with proper error handling
 * @param string $image_url The image URL from the database
 * @param string $alt Alt text for the image
 * @param string $class CSS class for the image
 * @param string $style Inline styles for the image
 * @return string HTML img tag
 */
function getProductImageHtml($image_url, $alt = '', $class = '', $style = '') {
    $src = getProductImage($image_url);
    $alt = htmlspecialchars($alt);
    $class = htmlspecialchars($class);
    $style = htmlspecialchars($style);
    
    return "<img src=\"$src\" alt=\"$alt\" class=\"$class\" style=\"$style\" 
            onerror=\"this.onerror=null; this.src='$src'; this.alt='Image not available'\">";
}
?>
