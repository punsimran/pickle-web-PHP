<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'You must be logged in as an admin to access this page.';
    $_SESSION['message_type'] = 'error';
    $_SESSION['redirect_after_login'] = 'admin/index.php';
    header('Location: ../login.php');
    exit;
}

// Fetch dashboard stats
$stats = [
    'orders' => db_fetch_row("SELECT COUNT(*) as count FROM orders")['count'],
    'products' => db_fetch_row("SELECT COUNT(*) as count FROM products")['count'],
    'users' => db_fetch_row("SELECT COUNT(*) as count FROM users")['count'],
    'revenue' => db_fetch_row("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'")['total'] ?? 0
];

// Fetch recent orders
$recent_orders = db_fetch_all("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Fetch low stock pickles (products)
$low_stock_products = db_fetch_all("
    SELECT * FROM products 
    WHERE stock <= 10 
    ORDER BY stock ASC 
    LIMIT 5
");

require_once 'includes/header.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Pickle Dashboard</h1>
        <div class="admin-user">
            <span>Welcome, <?php echo $_SESSION['username']; ?></span>
        </div>
    </div>

    <div class="admin-stats">
        <?php foreach ([
            ['Orders', $stats['orders'], 'orders.php', 'shopping-cart'],
            ['Pickle Products', $stats['products'], 'products.php', 'box'],
            ['Users', $stats['users'], 'users.php', 'users'],
            ['Revenue', format_price($stats['revenue']), 'orders.php', 'dollar-sign']
        ] as [$label, $value, $link, $icon]): ?>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-<?php echo $icon; ?>"></i></div>
                <div class="stat-content">
                    <h3><?php echo $label; ?></h3>
                    <div class="stat-value"><?php echo $value; ?></div>
                    <a href="<?php echo $link; ?>" class="stat-link">View</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="admin-cards">
        <div class="admin-card">
            <h2>Recent Orders</h2>
            <?php if (empty($recent_orders)): ?>
                <p>No recent orders yet.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo format_price($order['total_amount']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="order.php?id=<?php echo $order['id']; ?>" class="action-btn view"><i class="fas fa-eye"></i></a>
                                    <a href="order_edit.php?id=<?php echo $order['id']; ?>" class="action-btn edit"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="view-all">
                    <a href="orders.php" class="btn btn-sm btn-outline">View All</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="admin-card">
            <h2>Low Stock Pickles</h2>
            <?php if (empty($low_stock_products)): ?>
                <p>All pickles are well-stocked!</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($low_stock_products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>
                                    <span class="<?php echo $product['stock'] <= 5 ? 'text-error' : 'text-warning'; ?>">
                                        <?php echo $product['stock']; ?> left
                                    </span>
                                </td>
                                <td><?php echo format_price($product['price']); ?></td>
                                <td>
                                    <a href="product_edit.php?id=<?php echo $product['id']; ?>" class="action-btn edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="view-all">
                    <a href="products.php" class="btn btn-sm btn-outline">View All Pickles</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>