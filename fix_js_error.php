<?php
// Path to your index.php file
$filePath = __DIR__ . '/index.php';

// Read the file content
$content = file_get_contents($filePath);

// Define the pattern to find the JavaScript code
$pattern = '/(<script>\s*\/\/ Document ready\s+\$\s*\(document\)\.ready\(function\(\$\) \{[\s\S]*?\}\);?\s*<\/script>)/m';

// The fixed JavaScript code
$fixedJs = <<<'EOT'
<script>
// Document ready
$(document).ready(function($) {
    // Initialize tooltips
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Initialize product carousel
    if ($('#productCarousel').length) {
        $('#productCarousel').carousel({
            interval: 5000
        });
    }

    // Add to cart functionality
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var productName = $(this).data('product-name');
        var productPrice = $(this).data('product-price');
        
        // Show success message
        var toast = new bootstrap.Toast(document.getElementById('addToCartToast'));
        $('#toastMessage').text(productName + ' added to cart!');
        toast.show();
        
        // Update cart count
        var cartCount = parseInt($('.cart-count').text()) || 0;
        $('.cart-count').text(cartCount + 1).removeClass('d-none');
    });

    // Quick view functionality
    $('.quick-view').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        // In a real application, you would fetch the product data via AJAX
        // For now, we'll just show the modal
        $('#quickViewModal').modal('show');
    });

    // Wishlist functionality
    $('.wishlist-btn').on('click', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var $icon = $(this).find('i');
        
        // Toggle wishlist icon
        if ($icon.hasClass('far')) {
            $icon.removeClass('far').addClass('fas text-danger');
            // Add to wishlist logic here
        } else {
            $icon.removeClass('fas text-danger').addClass('far');
            // Remove from wishlist logic here
        }
    });

    // Thumbnail click handler
    $(document).on('click', '.quick-view-thumbnails .thumbnail', function() {
        var newSrc = $(this).data('image');
        if (newSrc) {
            $('#quickViewMainImg').attr('src', newSrc);
            $('.quick-view-thumbnails .thumbnail').removeClass('active');
            $(this).addClass('active');
        }
    });

    // Newsletter subscription
    $('.newsletter-form').on('submit', function(e) {
        e.preventDefault();
        var email = $(this).find('input[type="email"]').val().trim();
        
        if (email) {
            // In a real application, you would send this to your server
            alert('Thank you for subscribing with ' + email);
            $(this).find('input[type="email"]').val('');
        }
    });

    // Initialize image zoom on product hover
    $('.product-thumb').hover(
        function() {
            $(this).find('img').addClass('zoomed');
        },
        function() {
            $(this).find('img').removeClass('zoomed');
        }
    );
});
</script>
EOT;

// Replace the old JavaScript code with the fixed version
$newContent = preg_replace($pattern, $fixedJs, $content, 1, $count);

if ($count > 0) {
    // Backup the original file
    $backupPath = $filePath . '.bak';
    if (!file_exists($backupPath)) {
        copy($filePath, $backupPath);
    }
    
    // Write the fixed content back to the file
    if (file_put_contents($filePath, $newContent) !== false) {
        echo "JavaScript error fixed successfully! A backup of your original file was created as 'index.php.bak'.";
    } else {
        echo "Error: Could not write to the file. Please check file permissions.";
    }
} else {
    echo "Error: Could not find the JavaScript code to fix.";
}
?>
