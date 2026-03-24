<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Admin login required.';
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code']);
    $amount = (float) $_POST['amount'];
    $type = $_POST['type'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($code && $amount && in_array($type, ['flat', 'percent'])) {
        db_query("INSERT INTO coupons (code, amount, type, is_active, created_at) VALUES (?, ?, ?, ?, NOW())", [$code, $amount, $type, $is_active]);
        $_SESSION['message'] = 'Coupon added successfully!';
        header('Location: coupons.php');
        exit;
    } else {
        $error = 'Please fill all fields correctly.';
    }
}

require_once 'includes/header.php';
?>

<div class="admin-content">
    <h1>Add New Coupon</h1>

    <?php if (!empty($error)): ?>
        <p class="text-error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Coupon Code</label>
        <input type="text" name="code" required>

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" required>

        <label>Type</label>
        <select name="type" required>
            <option value="flat">Flat</option>
            <option value="percent">Percent</option>
        </select>

        <label>
            <input type="checkbox" name="is_active" checked>
            Active
        </label>

        <button type="submit" class="btn btn-primary">Add Coupon</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>