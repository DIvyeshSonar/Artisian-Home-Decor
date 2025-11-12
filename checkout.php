<?php
session_start();
require_once 'config/database.php';
require_once 'includes/cart_functions.php';

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit();
}

// Get cart items
$cartItems = getCartItems($pdo);

// Redirect to cart if cart is empty
if (empty($cartItems)) {
    header('Location: cart.php');
    exit();
}

// Calculate totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['total'];
}

$shipping = $subtotal > 0 ? 5.99 : 0; // Flat rate shipping
$total = $subtotal + $shipping;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process the order here (you'll need to implement this)
    // For now, we'll just clear the cart and redirect to a thank you page
    
    // Clear the cart
    $_SESSION['cart'] = [];
    
    // Redirect to thank you page
    header('Location: order-confirmation.php');
    exit();
}

$pageTitle = 'Checkout - Artisan Home Decor';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Checkout</h1>
            
            <!-- Checkout Steps -->
            <div class="checkout-steps mb-5">
                <div class="d-flex justify-content-between">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <div class="step-label">Cart</div>
                    </div>
                    <div class="step active">
                        <div class="step-number">2</div>
                        <div class="step-label">Checkout</div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Billing Information</h5>
                            <form method="post" id="checkoutForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address *</label>
                                    <input type="text" class="form-control" id="address" name="address" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="city" class="form-label">City *</label>
                                        <input type="text" class="form-control" id="city" name="city" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="postalCode" class="form-label">Postal Code *</label>
                                        <input type="text" class="form-control" id="postalCode" name="postal_code" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country *</label>
                                    <select class="form-select" id="country" name="country" required>
                                        <option value="">Select Country</option>
                                        <option value="USA">United States</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="CA">Canada</option>
                                        <option value="AU">Australia</option>
                                        <option value="IN">India</option>
                                        <!-- Add more countries as needed -->
                                    </select>
                                </div>
                                
                                <h5 class="card-title mb-4">Payment Information</h5>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="creditCard" value="credit_card" checked>
                                        <label class="form-check-label" for="creditCard">
                                            Credit Card
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                        <label class="form-check-label" for="paypal">
                                            PayPal
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                                        <label class="form-check-label" for="cod">
                                            Cash on Delivery
                                        </label>
                                    </div>
                                </div>
                                
                                <div id="creditCardFields">
                                    <div class="mb-3">
                                        <label for="cardNumber" class="form-label">Card Number *</label>
                                        <input type="text" class="form-control" id="cardNumber" name="card_number" placeholder="1234 5678 9012 3456">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="expiryDate" class="form-label">Expiry Date *</label>
                                            <input type="text" class="form-control" id="expiryDate" name="expiry_date" placeholder="MM/YY">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="cvv" class="form-label">CVV *</label>
                                            <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> *
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    Place Order
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Order Summary</h5>
                            <div class="order-items">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="d-flex justify-content-between mb-3">
                                        <div class="d-flex">
                                            <img src="/project/<?= htmlspecialchars($item['image']) ?>" 
                                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover;" class="me-3">
                                            <div>
                                                <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                                <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold">$<?= number_format($item['total'], 2) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>$<?= number_format($subtotal, 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>$<?= number_format($shipping, 2) ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total:</span>
                                <span>$<?= number_format($total, 2) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title mb-3">Need Help?</h6>
                            <p class="small text-muted">
                                <i class="fas fa-phone-alt me-2"></i> +1 (555) 123-4567<br>
                                <i class="fas fa-envelope me-2"></i> support@artisanhomedecor.com
                            </p>
                            <p class="small text-muted mb-0">
                                Our customer service is available 24/7 to assist you with any questions about your order.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms and Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>1. Order Acceptance</h6>
                <p>Your order is an offer to us to buy the product(s) in your order. When you place an order to purchase a product, we will send you an email confirming receipt of your order and containing the details of your order. Your order represents an offer to us to purchase a product which is accepted by us when we send email confirmation to you that we've dispatched that product to you.</p>
                
                <h6>2. Pricing and Availability</h6>
                <p>All prices are in USD and are inclusive of all taxes. We list availability information for products sold by us on the website. Beyond what we say on that page or otherwise on the website, we cannot be more specific about availability.</p>
                
                <h6>3. Returns and Refunds</h6>
                <p>We accept returns within 30 days of purchase for a full refund. The item must be in its original condition and packaging. Shipping costs are non-refundable.</p>
                
                <h6>4. Privacy Policy</h6>
                <p>We respect your privacy and are committed to protecting it. Our Privacy Policy explains how we collect, use, and safeguard your personal information.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-steps {
    margin-bottom: 2rem;
}

.step {
    text-align: center;
    position: relative;
    flex: 1;
}

.step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 15px;
    left: 50%;
    right: -50%;
    height: 2px;
    background-color: #dee2e6;
    z-index: 1;
}

.step.active .step-number {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

.step.active .step-label {
    color: #0d6efd;
    font-weight: 500;
}

.step.completed .step-number {
    background-color: #198754;
    color: white;
    border-color: #198754;
}

.step.completed .step-label {
    color: #198754;
    font-weight: 500;
}

.step-number {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background-color: #f8f9fa;
    border: 2px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    position: relative;
    z-index: 2;
}

.step-label {
    font-size: 0.875rem;
    color: #6c757d;
}

#creditCardFields {
    display: none;
    margin-top: 1rem;
    padding: 1rem;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}

#creditCard:checked ~ #creditCardFields {
    display: block;
}

.form-check-input:checked[type="radio"] ~ #creditCardFields {
    display: block;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
    .checkout-steps {
        overflow-x: auto;
    }
    
    .step {
        min-width: 100px;
    }
    
    .step:not(:last-child)::after {
        right: -30%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle credit card fields based on payment method selection
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const creditCardFields = document.getElementById('creditCardFields');
    
    function toggleCreditCardFields() {
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
        if (selectedMethod === 'credit_card') {
            creditCardFields.style.display = 'block';
        } else {
            creditCardFields.style.display = 'none';
        }
    }
    
    paymentMethods.forEach(method => {
        method.addEventListener('change', toggleCreditCardFields);
    });
    
    // Initialize to show/hide based on default selection
    toggleCreditCardFields();
    
    // Form validation
    const form = document.getElementById('checkoutForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const terms = document.getElementById('terms');
            if (!terms.checked) {
                e.preventDefault();
                alert('Please agree to the Terms and Conditions');
                return false;
            }
            
            // Add any additional form validation here
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
            if (selectedMethod === 'credit_card') {
                // Basic credit card validation
                const cardNumber = document.getElementById('cardNumber').value.replace(/\s+/g, '');
                const expiryDate = document.getElementById('expiryDate').value;
                const cvv = document.getElementById('cvv').value;
                
                if (!/^\d{13,19}$/.test(cardNumber)) {
                    e.preventDefault();
                    alert('Please enter a valid card number');
                    return false;
                }
                
                if (!/^\d{2}\/\d{2}$/.test(expiryDate)) {
                    e.preventDefault();
                    alert('Please enter a valid expiry date (MM/YY)');
                    return false;
                }
                
                if (!/^\d{3,4}$/.test(cvv)) {
                    e.preventDefault();
                    alert('Please enter a valid CVV');
                    return false;
                }
            }
            
            // If all validations pass, the form will submit
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
