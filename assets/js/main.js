/**
 * Main JavaScript File
 * This file contains all the custom JavaScript for the Artisan Home Decor website
 */

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded and parsed');
    
    // Check if jQuery is loaded
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded!');
    } else {
        console.log('jQuery version:', jQuery.fn.jquery);
        
        // Your jQuery code here
        $(document).ready(function() {
            console.log('jQuery is ready!');
            
            // Initialize tooltips
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
            
            // Add your custom JavaScript here
            
        });
    }
});

// Global functions
function showAlert(message, type = 'info') {
    // Implementation for showing alerts
    console.log(`[${type.toUpperCase()}] ${message}`);
}

// Export functions if using modules
// export { showAlert };