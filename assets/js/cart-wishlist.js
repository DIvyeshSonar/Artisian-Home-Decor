// Function to add product to cart via AJAX
function addToCart(productId, quantity = 1) {
    if (!productId) return;
    
    // Show loading state
    const addButton = $(`[data-product-id="${productId}"].add-to-cart`);
    const originalText = addButton.html();
    addButton.html('<i class="fas fa-spinner fa-spin"></i> Adding...').prop('disabled', true);
    
    // Get CSRF token from meta tag
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    
    $.ajax({
        url: '/project/add_to_cart.php',
        type: 'POST',
        data: {
            product_id: productId,
            quantity: quantity,
            _token: csrfToken
        },
        success: function(response) {
            try {
                const result = typeof response === 'string' ? JSON.parse(response) : response;
                if (result.success) {
                    // Update cart count
                    $('.cart-count').text(result.cartCount || 0).show();
                    
                    // Show success message with toast
                    const toast = new bootstrap.Toast(document.getElementById('addToCartToast'));
                    const toastMessage = document.getElementById('toastMessage');
                    toastMessage.textContent = 'Product added to cart!';
                    toast.show();
                    
                    // Update cart dropdown
                    updateCartDropdown();
                } else {
                    alert('Error: ' + (result.message || 'Failed to add to cart'));
                }
            } catch (e) {
                console.error('Error parsing response:', e, response);
                alert('An error occurred. Please try again.');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            alert('Failed to add to cart. Please try again.');
        },
        complete: function() {
            // Restore button state
            addButton.html(originalText).prop('disabled', false);
        }
    });
}

// Handle click on Add to Cart buttons
document.addEventListener('click', function(e) {
    const addToCartBtn = e.target.closest('.add-to-cart');
    if (addToCartBtn) {
        e.preventDefault();
        const productId = addToCartBtn.getAttribute('data-product-id');
        if (productId) {
            addToCart(productId, 1);
        }
    }
});

// Function to add/remove product from wishlist via AJAX
function toggleWishlist(productId) {
    if (!productId) return;
    
    // Get CSRF token from meta tag
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    
    $.ajax({
        url: '/project/toggle_wishlist.php',
        type: 'POST',
        data: { 
            product_id: productId,
            _token: csrfToken
        },
        success: function(response) {
            try {
                const result = JSON.parse(response);
                if (result.success) {
                    // Update wishlist count
                    const wishlistCount = parseInt($('.wishlist-count').text()) || 0;
                    $('.wishlist-count').text(result.action === 'added' ? wishlistCount + 1 : Math.max(0, wishlistCount - 1));
                    
                    // Toggle button class
                    const $btn = $(`[onclick*="toggleWishlist(${productId})"]`);
                    $btn.toggleClass('btn-outline-danger btn-danger');
                    
                    // Show feedback
                    alert(result.action === 'added' ? 'Added to wishlist!' : 'Removed from wishlist');
                } else {
                    alert('Error: ' + (result.message || 'Failed to update wishlist'));
                    if (result.redirect) {
                        window.location.href = result.redirect;
                    }
                }
            } catch (e) {
                console.error('Error parsing response:', e, response);
                alert('An error occurred. Please try again.');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            alert('Please log in to use wishlist.');
            if (xhr.status === 401) {
                window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname);
            }
        }
    });
}

// Function to update cart dropdown
function updateCartDropdown() {
    $.get('/project/get_cart_dropdown.php', function(response) {
        $('#cart-dropdown').html(response);
    }).fail(function(xhr, status, error) {
        console.error('Failed to update cart dropdown:', status, error);
    });
}

// Initialize cart and wishlist functionality
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count on page load
    $.getJSON('/project/get_cart_count.php', function(data) {
        if (data && data.success) {
            const count = parseInt(data.count) || 0;
            $('.cart-count').text(count).toggle(count > 0);
        }
    });
    
    // Update wishlist count on page load if user is logged in
    if (typeof isUserLoggedIn !== 'undefined' && isUserLoggedIn) {
        $.getJSON('/project/get_wishlist_count.php', function(data) {
            if (data && data.success) {
                const count = parseInt(data.count) || 0;
                $('.wishlist-count').text(count).toggle(count > 0);
            }
        }).fail(function(xhr, status, error) {
            console.error('Error updating wishlist count:', error);
        });
    }
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
