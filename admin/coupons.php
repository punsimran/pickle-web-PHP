<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Admin login required.';
    header('Location: ../login.php');
    exit;
}

$coupons = db_fetch_all("SELECT * FROM coupons ORDER BY created_at DESC");

require_once 'includes/header.php';
?>

<div class="admin-content">
    <h1>All Coupons</h1>
    <a href="coupons_add.php" class="btn btn-primary" style="margin-bottom: 15px;">➕ Add New Coupon</a>

    <?php if (empty($coupons)): ?>
        <p>No coupons found.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($coupons as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['code']); ?></td>
                        <td>
                            <?php 
                                echo $c['type'] === 'percent' 
                                    ? $c['amount'] . '%' 
                                    : format_price($c['amount']);
                            ?>
                        </td>
                        <td><?php echo ucfirst($c['type']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $c['is_active'] ? 'active' : 'inactive'; ?>">
                                <?php echo $c['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($c['created_at'])); ?></td>
                        <td>
                            <a href="coupons_edit.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>