<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: shop.php');
    exit;
}

// Get action
$action = isset($_POST['action']) ? sanitize_input($_POST['action']) : '';

// Process based on action
switch ($action) {
    case 'add':
        // Add item to cart
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if ($product_id && $quantity > 0) {
            if (add_to_cart($product_id, $quantity)) {
                $_SESSION['message'] = 'Product added to cart successfully.';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to add product to cart. Product may be out of stock.';
                $_SESSION['message_type'] = 'error';
            }
        }
        
        // Redirect back to product page or shop page
        $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'shop.php';
        header("Location: $redirect");
        break;
        
    case 'update':
        // Update cart item quantity
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
        
        if ($product_id) {
            if ($quantity <= 0) {
                remove_from_cart($product_id);
                $_SESSION['message'] = 'Product removed from cart.';
                $_SESSION['message_type'] = 'info';
            } else {
                if (update_cart_item($product_id, $quantity)) {
                    $_SESSION['message'] = 'Cart updated successfully.';
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = 'Failed to update cart. Product may be out of stock.';
                    $_SESSION['message_type'] = 'error';
                }
            }
        }
        
        header('Location: cart.php');
        break;
        
    case 'remove':
        // Remove item from cart
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        
        if ($product_id) {
            remove_from_cart($product_id);
            $_SESSION['message'] = 'Product removed from cart.';
            $_SESSION['message_type'] = 'info';
        }
        
        header('Location: cart.php');
        break;
        
    case 'clear':
        // Clear entire cart
        clear_cart();
        $_SESSION['message'] = 'Cart cleared successfully.';
        $_SESSION['message_type'] = 'info';
        
        header('Location: cart.php');
        break;
        
    case 'apply_coupon':
        // Apply coupon code
        $coupon_code = isset($_POST['coupon_code']) ? sanitize_input($_POST['coupon_code']) : '';
        
        if ($coupon_code) {
            // Check if coupon exists and is valid
            $coupon_query = "SELECT * FROM coupons WHERE code = ? AND status = 'active' AND expires_at > NOW()";
            $coupon = db_fetch_row($coupon_query, [$coupon_code], 's');
            
            if ($coupon) {
                // Check if minimum purchase requirement is met
                $cart_total = calculate_cart_total();
                
                if ($cart_total >= $coupon['min_purchase']) {
                    // Calculate discount amount
                    $discount_amount = 0;
                    
                    if ($coupon['type'] === 'percentage') {
                        $discount_amount = $cart_total * ($coupon['value'] / 100);
                        if (isset($coupon['max_discount']) && $discount_amount > $coupon['max_discount']) {
                            $discount_amount = $coupon['max_discount'];
                        }
                    } else {
                        $discount_amount = $coupon['value'];
                        if ($discount_amount > $cart_total) {
                            $discount_amount = $cart_total;
                        }
                    }
                    
                    // Apply coupon
                    $_SESSION['coupon'] = [
                        'code' => $coupon_code,
                        'amount' => $discount_amount,
                        'type' => $coupon['type'],
                        'value' => $coupon['value']
                    ];
                    
                    $_SESSION['message'] = 'Coupon applied successfully.';
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = "This coupon requires a minimum purchase of " . format_price($coupon['min_purchase']) . ".";
                    $_SESSION['message_type'] = 'error';
                }
            } else {
                $_SESSION['message'] = 'Invalid or expired coupon code.';
                $_SESSION['message_type'] = 'error';
            }
        } else {
            $_SESSION['message'] = 'Please enter a coupon code.';
            $_SESSION['message_type'] = 'error';
        }
        
        header('Location: cart.php');
        break;
        
    case 'remove_coupon':
        // Remove applied coupon
        if (isset($_SESSION['coupon'])) {
            unset($_SESSION['coupon']);
            $_SESSION['message'] = 'Coupon removed.';
            $_SESSION['message_type'] = 'info';
        }
        
        header('Location: cart.php');
        break;
        
    default:
        // Invalid action
        header('Location: shop.php');
        break;
}
?>