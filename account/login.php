<?php
session_start();
$pageTitle = 'Login - Artisan Home Decor';
$error = '';
$success = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: /project/account/');
    exit();
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Basic validation
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // In a real application, you would validate against a database
        // This is a simplified example
        if ($email === 'demo@example.com' && $password === 'password') {
            // Set session variables
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Demo User';
            $_SESSION['user_email'] = 'demo@example.com';
            
            // Set remember me cookie (30 days)
            if ($remember) {
                $cookieValue = base64_encode($email . ':' . md5($password));
                setcookie('remember_me', $cookieValue, time() + (86400 * 30), '/');
            }
            
            // Redirect to account page
            header('Location: /project/account/');
            exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

// Include header
include_once '../includes/header.php';
?>

<!-- Login Section -->
<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/project/">Home</a></li>
                        <li class="breadcrumb-item"><a href="/project/account/">My Account</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Login</li>
                    </ol>
                </nav>
                
                <div class="card shadow-sm border-0">
                    <div class="row g-0">
                        <!-- Login Form -->
                        <div class="col-lg-6 p-4">
                            <div class="p-3">
                                <h2 class="h4 mb-4">Login</h2>
                                
                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>
                                
                                <?php if ($success): ?>
                                    <div class="alert alert-success"><?= $success ?></div>
                                <?php endif; ?>
                                
                                <form action="/project/account/login.php" method="POST" class="needs-validation" novalidate>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                            <div class="invalid-feedback">
                                                Please enter a valid email address.
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <i class="far fa-eye"></i>
                                            </button>
                                            <div class="invalid-feedback">
                                                Please enter your password.
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                            <label class="form-check-label" for="remember">
                                                Remember me
                                            </label>
                                        </div>
                                        <a href="/project/account/forgot-password.php" class="text-decoration-none small">Forgot password?</a>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Sign In</button>
                                    
                                    <div class="text-center">
                                        <p class="mb-0">Don't have an account? 
                                            <a href="/project/account/register.php" class="text-primary text-decoration-none fw-bold">Create one</a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Login Benefits -->
                        <div class="col-lg-6 bg-light p-4 d-none d-lg-block">
                            <div class="p-3">
                                <h3 class="h5 mb-4">New Customer?</h3>
                                <p class="mb-4">Create an account with us and you'll be able to:</p>
                                
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0 text-primary me-3">
                                                <i class="fas fa-check-circle fa-lg"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">Track Orders</h6>
                                                <small class="text-muted">Check the status of your orders</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0 text-primary me-3">
                                                <i class="fas fa-check-circle fa-lg"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">Wishlist</h6>
                                                <small class="text-muted">Save your favorite items</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0 text-primary me-3">
                                                <i class="fas fa-check-circle fa-lg"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">Exclusive Offers</h6>
                                                <small class="text-muted">Get access to special deals</small>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                                
                                <a href="/project/account/register.php" class="btn btn-outline-primary w-100 mt-4">Create Account</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Social Login -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body text-center p-4">
                        <h3 class="h5 mb-3">Or sign in with</h3>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 40px; height: 40px; line-height: 28px;">
                                <i class="fab fa-google"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 40px; height: 40px; line-height: 28px;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 40px; height: 40px; line-height: 28px;">
                                <i class="fab fa-apple"></i>
                            </a>
                        </div>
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
            
            form.classList.add('was-validated')
        }, false)
    })
})()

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
