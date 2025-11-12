<?php
session_start();
$pageTitle = 'Create Account - Artisan Home Decor';
$error = '';
$success = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: /project/account/');
    exit();
}

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $agree = isset($_POST['terms']);
    
    // Basic validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (!$agree) {
        $error = 'You must agree to the terms and conditions.';
    } else {
        // In a real application, you would:
        // 1. Check if email already exists
        // 2. Hash the password
        // 3. Save to database
        // 4. Send welcome email
        
        // For demo purposes, we'll just log the user in
        $_SESSION['user_id'] = 2; // New user ID
        $_SESSION['user_name'] = $firstName . ' ' . $lastName;
        $_SESSION['user_email'] = $email;
        
        // Set success message
        $success = 'Registration successful! Welcome to Artisan Home Decor.';
        
        // Redirect to account page after 2 seconds
        header('Refresh: 2; URL=/project/account/');
    }
}

// Include header
include_once '../includes/header.php';
?>

<!-- Registration Section -->
<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/project/">Home</a></li>
                        <li class="breadcrumb-item"><a href="/project/account/">My Account</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create Account</li>
                    </ol>
                </nav>
                
                <div class="card shadow-sm border-0">
                    <div class="row g-0">
                        <!-- Registration Form -->
                        <div class="col-lg-7 p-4">
                            <div class="p-3">
                                <h2 class="h4 mb-4">Create an Account</h2>
                                
                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>
                                
                                <?php if ($success): ?>
                                    <div class="alert alert-success"><?= $success ?></div>
                                <?php endif; ?>
                                
                                <form action="/project/account/register.php" method="POST" class="needs-validation" novalidate>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                                            <div class="invalid-feedback">
                                                Please enter your first name.
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                                            <div class="invalid-feedback">
                                                Please enter your last name.
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                            <div class="invalid-feedback">
                                                Please enter a valid email address.
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                                <div class="invalid-feedback">
                                                    Password must be at least 8 characters long.
                                                </div>
                                            </div>
                                            <div class="form-text">At least 8 characters</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                                <div class="invalid-feedback">
                                                    Passwords must match.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" checked>
                                            <label class="form-check-label" for="newsletter">
                                                Subscribe to our newsletter
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                            <label class="form-check-label" for="terms">
                                                I agree to the <a href="/project/terms.php" class="text-decoration-none">Terms & Conditions</a> and 
                                                <a href="/project/privacy.php" class="text-decoration-none">Privacy Policy</a> <span class="text-danger">*</span>
                                            </label>
                                            <div class="invalid-feedback">
                                                You must agree to the terms and conditions.
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Create Account</button>
                                    
                                    <div class="text-center">
                                        <p class="mb-0">Already have an account? 
                                            <a href="/project/account/login.php" class="text-primary text-decoration-none fw-bold">Sign In</a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Registration Benefits -->
                        <div class="col-lg-5 bg-light p-4 d-none d-lg-block">
                            <div class="p-3">
                                <h3 class="h5 mb-4">Benefits of Creating an Account</h3>
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="flex-shrink-0 text-primary me-3 mt-1">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Exclusive Member Benefits</h6>
                                        <p class="small text-muted mb-0">Get access to special discounts, early access to sales, and member-only offers.</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="flex-shrink-0 text-primary me-3 mt-1">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Faster Checkout</h6>
                                        <p class="small text-muted mb-0">Save your shipping and payment details for a quicker checkout experience.</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="flex-shrink-0 text-primary me-3 mt-1">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Wishlist & Save</h6>
                                        <p class="small text-muted mb-0">Save your favorite items to your wishlist and get notified when they go on sale.</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 text-primary me-3 mt-1">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Order History</h6>
                                        <p class="small text-muted mb-0">Easily track and manage all your orders in one place.</p>
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <div class="text-center">
                                    <p class="small text-muted">By creating an account, you agree to our <a href="/project/terms.php" class="text-decoration-none">Terms of Service</a> and <a href="/project/privacy.php" class="text-decoration-none">Privacy Policy</a>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Security Info -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body text-center p-4">
                        <div class="d-flex justify-content-center align-items-center gap-3 mb-3">
                            <i class="fas fa-lock fa-2x text-primary"></i>
                            <h3 class="h5 mb-0">Secure & Private</h3>
                        </div>
                        <p class="text-muted small mb-0">Your information is protected by 256-bit SSL encryption. We never store your credit card details.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Form validation
(function () {
    'use strict'
    
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')
    
    // Loop over them and prevent submission
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            
            // Custom validation for password match
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Passwords do not match");
                confirmPassword.classList.add('is-invalid');
                event.preventDefault();
                event.stopPropagation();
            } else {
                confirmPassword.setCustomValidity('');
                confirmPassword.classList.remove('is-invalid');
            }
            
            form.classList.add('was-validated');
        }, false);
        
        // Real-time password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        
        if (password && confirmPassword) {
            [password, confirmPassword].forEach(field => {
                field.addEventListener('input', function() {
                    if (password.value !== confirmPassword.value) {
                        confirmPassword.setCustomValidity("Passwords do not match");
                        confirmPassword.classList.add('is-invalid');
                    } else {
                        confirmPassword.setCustomValidity('');
                        confirmPassword.classList.remove('is-invalid');
                    }
                });
            });
        }
    });
})();

// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function() {
        const input = this.previousElementSibling;
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
});
</script>

<?php
// Include footer
include_once '../includes/footer.php';
?>
