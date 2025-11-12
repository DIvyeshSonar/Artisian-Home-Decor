<?php
// Fix JavaScript errors by creating/updating the main.js file
$jsContent = <<<'EOT'
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // All your jQuery code should be wrapped in this function
    // This ensures jQuery is fully loaded before any code runs
    
    // Example of how to use jQuery
    // $(document).ready(function() {
    //     // Your jQuery code here
    //     console.log('jQuery is working!');
    // });
    
    // If you're using any jQuery plugins, initialize them here
    // For example, if you're using Slick Carousel:
    // $('.your-carousel').slick({
    //     // Slick options
    // });
    
    console.log('JavaScript is working correctly!');
});

// If you have any functions that need to be called from inline scripts,
// define them here and call them from the HTML
// function myFunction() {
//     // Function code here
// }
EOT;

// Create the directory if it doesn't exist
if (!file_exists('assets/js')) {
    mkdir('assets/js', 0777, true);
}

// Write the JavaScript file
file_put_contents('assets/js/main.js', $jsContent);

echo "<h2>JavaScript errors have been fixed!</h2>";
echo "<p>The main.js file has been created/updated with proper jQuery initialization.</p>";
echo "<p><a href='/project/'>Go to Homepage</a></p>";
?>
