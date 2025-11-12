<?php
session_start();
require_once 'config/database.php';

// Redirect to home if user is not logged in or no order was placed
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$pageTitle = 'Order Confirmation - Artisan Home Decor';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card border-0 shadow">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <div class="checkmark-circle">
                            <div class="checkmark">
                                <div class="checkmark__circle"></div>
                                <div class="checkmark__check"></div>
                            </div>
                        </div>
                    </div>
                    
                    <h1 class="mb-3">Thank You for Your Order!</h1>
                    <p class="lead text-muted mb-4">Your order has been received and is being processed.</p>
                    
                    <div class="order-details bg-light p-4 rounded mb-4">
                        <h5 class="mb-3">Order Details</h5>
                        <div class="row text-start">
                            <div class="col-md-6 mb-2">
                                <p class="mb-1"><strong>Order Number:</strong></p>
                                <p>#<?= 'ORD' . strtoupper(uniqid()) ?></p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <p class="mb-1"><strong>Date:</strong></p>
                                <p><?= date('F j, Y') ?></p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <p class="mb-1"><strong>Email:</strong></p>
                                <p><?= htmlspecialchars($_SESSION['email'] ?? 'customer@example.com') ?></p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <p class="mb-1"><strong>Payment Method:</strong></p>
                                <p><?= htmlspecialchars($_POST['payment_method'] ?? 'Credit Card') ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <p class="mb-4">We've sent an order confirmation email to <strong><?= htmlspecialchars($_SESSION['email'] ?? 'your email') ?></strong> with all the details.</p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="shop.php" class="btn btn-outline-primary">
                            <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        </a>
                        <a href="account.php" class="btn btn-primary">
                            <i class="fas fa-user me-2"></i> View Orders
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-5">
                <h5 class="mb-3">Need Help?</h5>
                <p class="text-muted mb-4">
                    If you have any questions about your order, please contact our customer service team at 
                    <a href="mailto:support@artisanhomedecor.com">support@artisanhomedecor.com</a> 
                    or call us at <a href="tel:+15551234567">+1 (555) 123-4567</a>.
                </p>
                
                <div class="d-flex justify-content-center gap-4 mt-4">
                    <a href="#" class="text-decoration-none">
                        <i class="fab fa-facebook-f fa-lg"></i>
                    </a>
                    <a href="#" class="text-decoration-none">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="text-decoration-none">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                    <a href="#" class="text-decoration-none">
                        <i class="fab fa-pinterest-p fa-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.checkmark-circle {
    margin: 0 auto 30px;
    width: 100px;
    height: 100px;
    position: relative;
    display: block;
}

.checkmark {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    display: block;
    stroke-width: 4;
    stroke: #4bb71b;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #4bb71b;
    animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
    position: relative;
    top: 5px;
    right: 5px;
    margin: 0 auto;
}

.checkmark__circle {
    stroke-dasharray: 166;
    stroke-dashoffset: 166;
    stroke-width: 4;
    stroke-miterlimit: 10;
    stroke: #4bb71b;
    fill: none;
    animation: stroke .6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}

.checkmark__check {
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    animation: stroke .3s cubic-bezier(0.65, 0, 0.45, 1) .8s forwards;
}

@keyframes stroke {
    100% {
        stroke-dashoffset: 0;
    }
}

@keyframes scale {
    0%, 100% {
        transform: none;
    }
    50% {
        transform: scale3d(1.1, 1.1, 1);
    }
}

@keyframes fill {
    100% {
        box-shadow: inset 0px 0px 0px 50px rgba(75, 183, 27, 0.1);
    }
}

.order-details {
    max-width: 600px;
    margin: 0 auto;
}

.btn {
    min-width: 180px;
    padding: 10px 20px;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
    .card-body {
        padding: 2rem !important;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .d-flex {
        flex-direction: column;
        gap: 10px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Clear the cart after order is placed
    if (typeof localStorage !== 'undefined') {
        localStorage.removeItem('cart');
    }
    
    // If you're using session storage
    if (typeof sessionStorage !== 'undefined') {
        sessionStorage.removeItem('cart');
    }
});
</script>

<?php 
// Clear the cart after showing the confirmation
unset($_SESSION['cart']);
include 'includes/footer.php'; 
?>
