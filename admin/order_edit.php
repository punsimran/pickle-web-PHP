<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Ensure admin is logged in
if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Admin login required.';
    header('Location: ../login.php');
    exit;
}

// Get order ID
$order_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($order_id <= 0) {
    $_SESSION['message'] = 'Invalid order ID.';
    header('Location: orders.php');
    exit;
}

// Fetch order
$order = db_fetch_row("SELECT * FROM orders WHERE id = ?", [$order_id]);
if (!$order) {
    $_SESSION['message'] = 'Order not found.';
    header('Location: orders.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? $order['status'];
    db_update("UPDATE orders SET status = ? WHERE id = ?", [$status, $order_id]);

    $_SESSION['message'] = 'Order status updated successfully!';
    header("Location: order.php?id=$order_id");
    exit;
}

require_once 'includes/header.php';
?>

<div class="admin-content">
    <h1>Edit Order #<?php echo $order['id']; ?></h1>

    <form method="POST">
        <label for="status">Order Status</label>
        <select name="status" id="status" class="form-control">
            <?php
            $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            foreach ($statuses as $s):
                $selected = ($order['status'] === $s) ? 'selected' : '';
                echo '<option value="' . $s . '" ' . $selected . '>' . ucfirst($s) . '</option>';
            endforeach;

            ?>
        </select>

        <button type="submit" class="btn btn-primary mt-2">Update Status</button>
        <a href="order.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary mt-2">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>