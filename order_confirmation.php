<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Redirect if order ID is missing
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = 'Invalid order ID.';
    $_SESSION['message_type'] = 'error';
    header('Location: shop.php');
    exit;
}

$order_id = (int) $_GET['id'];

// Fetch order info
$order = get_order_by_id($order_id);
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    $_SESSION['message'] = 'You do not have permission to view this order.';
    $_SESSION['message_type'] = 'error';
    header('Location: shop.php');
    exit;
}

// Fetch ordered items
$order_items = get_order_items($order_id);
?>

<main class="container">
    <div class="order-confirmation">
        <h1>Thank You for Your Order!</h1>
        <p>Your order has been successfully placed. Below are your order details.</p>

        <section class="order-info">
            <h2>Order #<?php echo $order['id']; ?></h2>
            <p><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
            <p><strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
        </section>

        <section class="shipping-info">
            <h2>Shipping Address</h2>
            <p>
                <?php echo htmlspecialchars($order['address']); ?><br>
                <?php echo htmlspecialchars($order['city']); ?>, 
                <?php echo htmlspecialchars($order['state']); ?>, 
                <?php echo htmlspecialchars($order['zip']); ?><br>
                <?php echo htmlspecialchars($order['country']); ?>
            </p>
        </section>

        <section class="ordered-items">
            <h2>Items Ordered</h2>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo format_price($item['price']); ?></td>
                            <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <?php
    // Calculate subtotal
        $subtotal = 0;
        foreach ($order_items as $item) {
            $subtotal += $item['quantity'] * $item['price'];
        }

    // Calculate discount if coupon applied
        $discount = 0;
        if (!empty($order['coupon_code'])) {
            $coupon = db_fetch_row("SELECT * FROM coupons WHERE code = ?", [$order['coupon_code']]);
            if ($coupon) {
                if ($coupon['type'] === 'percent') {
                    $discount = ($subtotal * $coupon['amount']) / 100;
                } else {
                    $discount = $coupon['amount'];
                }
            }
        }

        // Shipping (if any)
        $shipping = 0;
        $total = max($subtotal - $discount + $shipping, 0);
        ?>

        <section class="order-summary">
            <h2>Order Summary</h2>
            <p><strong>Subtotal:</strong> <?php echo format_price($subtotal); ?></p>
            <p><strong>Discount:</strong> <?php echo format_price($discount); ?></p>
            <p><strong>Shipping:</strong> <?php echo $shipping > 0 ? format_price($shipping) : 'Free'; ?></p>
            <p class="grand-total"><strong>Total Paid:</strong> <?php echo format_price($total); ?></p>
        </section>

        <div class="confirmation-actions">
            <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
