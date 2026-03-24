<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    $_SESSION['message'] = 'Please login to proceed with checkout.';
    $_SESSION['message_type'] = 'info';
    header('Location: login.php');
    exit;
}

// Redirect to shop if cart is empty
$cart_items = get_cart_items();
if (empty($cart_items)) {
    $_SESSION['message'] = 'Your cart is empty. Please add products before checkout.';
    $_SESSION['message_type'] = 'info';
    header('Location: shop.php');
    exit;
}

// Get user info
$user = get_user($_SESSION['user_id']);

// Calculate totals
$subtotal = calculate_cart_total();
$discount = isset($_SESSION['coupon']) ? $_SESSION['coupon']['amount'] : 0;
$shipping = 0; // Free shipping for now
$total = $subtotal - $discount + $shipping;

// Process checkout form
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    $city = sanitize_input($_POST['city']);
    $state = sanitize_input($_POST['state']);
    $zip = sanitize_input($_POST['zip']);
    $country = sanitize_input($_POST['country']);
    $payment_method = sanitize_input($_POST['payment_method']);
    
    // Basic validation
    if (empty($first_name)) $errors[] = 'First name is required.';
    if (empty($last_name)) $errors[] = 'Last name is required.';
    if (empty($email)) $errors[] = 'Email is required.';
    if (empty($phone)) $errors[] = 'Phone number is required.';
    if (empty($address)) $errors[] = 'Address is required.';
    if (empty($city)) $errors[] = 'City is required.';
    if (empty($state)) $errors[] = 'State is required.';
    if (empty($zip)) $errors[] = 'ZIP code is required.';
    if (empty($country)) $errors[] = 'Country is required.';
    if (empty($payment_method)) $errors[] = 'Payment method is required.';
    
    // If no errors, create order
    if (empty($errors)) {
        // Full address
        $full_address = $address;
        
        // Create order
        $order_id = create_order(
            $_SESSION['user_id'],
            $full_address,
            $city,
            $state,
            $zip,
            $country,
            $payment_method
        );
        
        if ($order_id) {
            // Clear any applied coupon
            if (isset($_SESSION['coupon'])) {
                unset($_SESSION['coupon']);
            }
            
            // Redirect to order confirmation
            header("Location: order_confirmation.php?id=$order_id");
            exit;
        } else {
            $errors[] = 'Failed to create order. Please try again.';
        }
    }
}

require_once 'includes/header.php';
?>

<main class="container">
    <h1>Checkout</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="checkout-layout">
        <div class="checkout-form">
            <form method="POST">
                <div class="form-section">
                    <h2>Contact Information</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo isset($user['first_name']) ? $user['first_name'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo isset($user['last_name']) ? $user['last_name'] : ''; ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo isset($user['phone']) ? $user['phone'] : ''; ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2>Shipping Address</h2>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" value="<?php echo isset($user['address']) ? $user['address'] : ''; ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" value="<?php echo isset($user['city']) ? $user['city'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="state">State/Province</label>
                            <input type="text" id="state" name="state" value="<?php echo isset($user['state']) ? $user['state'] : ''; ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="zip">ZIP/Postal Code</label>
                            <input type="text" id="zip" name="zip" value="<?php echo isset($user['zip']) ? $user['zip'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <select id="country" name="country" required>
                                <option value="">Select Country</option>
                                <option value="US" <?php echo (isset($user['country']) && $user['country'] === 'US') ? 'selected' : ''; ?>>United States</option>
                                <option value="CA" <?php echo (isset($user['country']) && $user['country'] === 'CA') ? 'selected' : ''; ?>>Canada</option>
                                <option value="UK" <?php echo (isset($user['country']) && $user['country'] === 'UK') ? 'selected' : ''; ?>>United Kingdom</option>
                                <option value="AU" <?php echo (isset($user['country']) && $user['country'] === 'AU') ? 'selected' : ''; ?>>Australia</option>
                                <!-- Add more countries as needed -->
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2>Payment Method</h2>
                    <div class="payment-methods-select">
                        <div class="payment-method">
                            <input type="radio" id="credit_card" name="payment_method" value="credit_card" checked>
                            <label for="credit_card">
                                <i class="far fa-credit-card"></i>
                                Credit Card
                            </label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" id="paypal" name="payment_method" value="paypal">
                            <label for="paypal">
                                <i class="fab fa-paypal"></i>
                                PayPal
                            </label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" id="bank_transfer" name="payment_method" value="bank_transfer">
                            <label for="bank_transfer">
                                <i class="fas fa-university"></i>
                                Bank Transfer
                            </label>
                        </div>
                    </div>
                    
                    <div id="credit_card_form" class="payment-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_number">Card Number</label>
                                <input type="text" id="card_number" placeholder="1234 5678 9012 3456">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_name">Name on Card</label>
                                <input type="text" id="card_name" placeholder="John Doe">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry">Expiry Date</label>
                                <input type="text" id="expiry" placeholder="MM/YY">
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" placeholder="123">
                            </div>
                        </div>
                    </div>
                    
                    <div id="paypal_form" class="payment-form" style="display: none;">
                        <p>You will be redirected to PayPal to complete your payment.</p>
                    </div>
                    
                    <div id="bank_transfer_form" class="payment-form" style="display: none;">
                        <p>Please use the following details to make a bank transfer:</p>
                        <ul>
                            <li><strong>Bank Name:</strong> Example Bank</li>
                            <li><strong>Account Name:</strong> <?php echo SITE_NAME; ?></li>
                            <li><strong>Account Number:</strong> 1234567890</li>
                            <li><strong>Sort Code:</strong> 12-34-56</li>
                            <li><strong>Reference:</strong> Your order number will be provided after checkout</li>
                        </ul>
                    </div>
                </div>
                
                <div class="form-actions">
                    <a href="cart.php" class="btn btn-outline">Back to Cart</a>
                    <button type="submit" class="btn btn-primary">Place Order</button>
                </div>
            </form>
        </div>
        
        <div class="checkout-summary">
            <h2>Order Summary</h2>
            <div class="order-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <!-- <div class="item-image">
                            <img src="assets/images/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        </div> -->
                        <div class="item-info">
                            <h3><?php echo $item['name']; ?></h3>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                            <p class="item-price"><?php echo format_price($item['total']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="order-totals">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span><?php echo format_price($subtotal); ?></span>
                </div>
                
                <?php if ($discount > 0): ?>
                    <div class="total-row discount">
                        <span>Discount</span>
                        <span>-<?php echo format_price($discount); ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="total-row">
                    <span>Shipping</span>
                    <span><?php echo $shipping > 0 ? format_price($shipping) : 'Free'; ?></span>
                </div>
                
                <div class="total-row grand-total">
                    <span>Total</span>
                    <span><?php echo format_price($total); ?></span>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>