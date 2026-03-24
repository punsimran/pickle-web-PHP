<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Admin login required.';
    header('Location: ../login.php');
    exit;
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    db_delete("DELETE FROM coupons WHERE id = ?", [$id]);
    $_SESSION['message'] = 'Coupon deleted successfully!';
    header('Location: coupons.php');
    exit;
}

// If it's edit
$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['message'] = 'Invalid coupon ID.';
    header('Location: coupons.php');
    exit;
}

$coupon = db_fetch_row("SELECT * FROM coupons WHERE id = ?", [$id]);
if (!$coupon) {
    $_SESSION['message'] = 'Coupon not found.';
    header('Location: coupons.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code']);
    $amount = (float) $_POST['amount'];
    $type = $_POST['type'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($code && $amount && in_array($type, ['flat', 'percent'])) {
        db_update("UPDATE coupons SET code = ?, amount = ?, type = ?, is_active = ? WHERE id = ?", [$code, $amount, $type, $is_active, $id]);
        $_SESSION['message'] = 'Coupon updated successfully!';
        header('Location: coupons.php');
        exit;
    } else {
        $error = 'Please fill all fields correctly.';
    }
}

require_once 'includes/header.php';
?>

<div class="admin-content">
    <h1>Edit Coupon</h1>

    <?php if (!empty($error)): ?>
        <p class="text-error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Coupon Code</label>
        <input type="text" name="code" value="<?php echo htmlspecialchars($coupon['code']); ?>" required>

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" value="<?php echo $coupon['amount']; ?>" required>

        <label>Type</label>
        <select name="type" required>
            <option value="flat" <?php if ($coupon['type'] === 'flat') echo 'selected'; ?>>Flat</option>
            <option value="percent" <?php if ($coupon['type'] === 'percent') echo 'selected'; ?>>Percent</option>
        </select>

        <label>
            <input type="checkbox" name="is_active" <?php if ($coupon['is_active']) echo 'checked'; ?>>
            Active
        </label>

        <button type="submit" class="btn btn-primary">Update Coupon</button>
        <a href="?delete=<?php echo $coupon['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this coupon?');">Delete Coupon</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>