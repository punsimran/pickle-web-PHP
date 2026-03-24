<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'You must be logged in as an admin to access this page.';
    $_SESSION['message_type'] = 'error';
    $_SESSION['redirect_after_login'] = 'admin/products.php';
    header('Location: ../login.php');
    exit;
}

// Fetch all pickle products
$products = db_fetch_all("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");

require_once 'includes/header.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Manage Pickles</h1>
        <a href="product_add.php" class="btn btn-primary">Add New Pickle</a>
    </div>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert <?php echo !empty($_SESSION['message_type']) ? htmlspecialchars($_SESSION['message_type']) : ''; ?>">
            <?php 
                echo htmlspecialchars($_SESSION['message']); 
                unset($_SESSION['message'], $_SESSION['message_type']); 
            ?>
        </div>
    <?php endif; ?>



    <div class="admin-card">
        <?php if (empty($products)): ?>
            <p>No pickle products found.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><img src="../assets/images/products/<?php echo $product['image']; ?>" width="50"></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td><?php echo format_price($product['price']); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                            <td>
                                <a href="product_edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                <a href="product_delete.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this pickle?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>