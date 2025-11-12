            </main>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="/project/assets/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom scripts for all pages -->
    <script>
        // Enable tooltips everywhere
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Enable popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
        
        // Auto-hide alerts after 5 seconds
        window.setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Active menu highlighting
        document.addEventListener('DOMContentLoaded', function() {
            var current = location.pathname.split('/').pop();
            var menuItems = document.querySelectorAll('.nav-link');
            
            menuItems.forEach(function(item) {
                var href = item.getAttribute('href');
                if (href === current) {
                    item.classList.add('active');
                    
                    // If it's a dropdown item, also highlight the parent
                    var parent = item.closest('.dropdown-menu');
                    if (parent) {
                        var dropdownToggle = parent.previousElementSibling;
                        if (dropdownToggle && dropdownToggle.classList.contains('dropdown-toggle')) {
                            dropdownToggle.classList.add('active');
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
