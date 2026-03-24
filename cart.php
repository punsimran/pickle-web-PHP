<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
// session_start();

// Handle coupon apply/remove actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'apply_coupon') {
        $code = trim($_POST['coupon_code']);
        $coupon = db_fetch_row("SELECT * FROM coupons WHERE code = ? AND is_active = 1", [$code]);

        if ($coupon) {
            $_SESSION['coupon'] = $coupon;
            $_SESSION['message'] = "✅ Coupon applied: " . htmlspecialchars($code);
        } else {
            unset($_SESSION['coupon']);
            $_SESSION['message'] = "❌ Invalid or expired coupon.";
        }

        header("Location: cart.php");
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] === 'remove_coupon') {
        unset($_SESSION['coupon']);
        $_SESSION['message'] = "Coupon removed.";
        header("Location: cart.php");
        exit;
    }
}

require_once 'includes/header.php';

// Get cart items
$cart_items = get_cart_items();
$cart_total = calculate_cart_total();
?>

<main class="container">
    <h1>Shopping Cart</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Your cart is empty</h2>
            <p>You haven't added any items to your cart yet.</p>
            <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <div class="cart-header">
                    <div class="cart-product">Product</div>
                    <div class="cart-price">Price</div>
                    <div class="cart-quantity">Quantity</div>
                    <div class="cart-total">Total</div>
                    <div class="cart-remove">Remove</div>
                </div>

                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-product">
                            <div class="product-image">
                                <a href="product.php?id=<?php echo $item['id']; ?>">
                                    <img src="assets/images/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                </a>
                            </div>
                            <div class="product-info">
                                <h3>
                                    <a href="product.php?id=<?php echo $item['id']; ?>"><?php echo $item['name']; ?></a>
                                </h3>
                                <?php if (isset($item['color'])): ?>
                                    <p class="product-variant">Color: <?php echo $item['color']; ?></p>
                                <?php endif; ?>
                                <?php if (isset($item['size'])): ?>
                                    <p class="product-variant">Size: <?php echo $item['size']; ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="cart-price"><?php echo format_price($item['price']); ?></div>

                        <div class="cart-quantity">
                            <form action="cart_actions.php" method="POST" class="quantity-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <div class="quantity-controls">
                                    <button type="button" class="quantity-btn decrease">-</button>
                                    <input type="number"
                                        name="quantity"
                                        value="<?php echo htmlspecialchars($item['quantity']); ?>"
                                        min="1"
                                        max="<?php echo htmlspecialchars($item['stock'] ?? 99); ?>">
                                </div>
                                <button type="submit" class="update-btn">Update</button>
                            </form>
                        </div>

                        <div class="cart-total"><?php echo format_price($item['total']); ?></div>

                        <div class="cart-remove">
                            <form action="cart_actions.php" method="POST">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="remove-btn"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="cart-actions">
                    <div class="coupon">
                        <?php if (!isset($_SESSION['coupon'])): ?>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="action" value="apply_coupon">
                            <input type="text" name="coupon_code" placeholder="Coupon code">
                            <button type="submit" class="btn btn-outline">Apply Coupon</button>
                        </form>
                        <?php else: ?>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="action" value="remove_coupon">
                            <button type="submit" class="btn btn-danger">Remove Coupon</button>
                        </form>
                        <?php endif; ?>
                    </div>
                    <div class="update-cart">
                        <a href="shop.php" class="btn btn-outline">Continue Shopping</a>
                        <form action="cart_actions.php" method="POST" style="display: inline-block;">
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn btn-danger">Clear Cart</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="cart-summary">
                <h2>Cart Summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?php echo format_price($cart_total); ?></span>
                </div>

                <?php if (isset($_SESSION['coupon'])): ?>
                    <?php
                        $discount = ($_SESSION['coupon']['type'] === 'percent') 
                            ? ($cart_total * ($_SESSION['coupon']['amount'] / 100))
                            : $_SESSION['coupon']['amount'];
                    ?>
                    <div class="summary-row discount">
                        <span>Discount (<?php echo $_SESSION['coupon']['code']; ?>)</span>
                        <span>-<?php echo format_price($discount); ?></span>
                    </div>
                <?php else: ?>
                    <?php $discount = 0; ?>
                <?php endif; ?>

                <div class="summary-row">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span><?php echo format_price($cart_total - $discount); ?></span>
                </div>

                <div class="checkout-button">
                    <a href="checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                </div>

                <div class="payment-methods">
                    <p>We Accept:</p>
                    <div class="payment-icons">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-amex"></i>
                        <i class="fab fa-cc-paypal"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>