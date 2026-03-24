<?php
// Prevent direct access to this file
if (!defined('SITE_NAME')) {
    require_once '../../includes/config.php';
    require_once '../../includes/db.php';
    require_once '../../includes/functions.php';
}

// Check if user is admin, if not redirect to login
if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'You must be logged in as an admin to access this page.';
    $_SESSION['message_type'] = 'error';
    $_SESSION['redirect_after_login'] = 'admin/index.php';
    header('Location: ../login.php');
    exit;
}

// Get current page for active menu item
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $_SESSION['theme']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <div class="admin-sidebar">
            <h1><?php echo SITE_NAME; ?> Admin</h1>
            
            <nav class="admin-menu">
                <ul>
                    <li>
                        <a href="index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="products.php" class="<?php echo $current_page === 'products.php' || $current_page === 'product_edit.php' || $current_page === 'product_add.php' ? 'active' : ''; ?>">
                            <i class="fas fa-box"></i> Products
                        </a>
                    </li>
                    <!-- <li>
                        <a href="categories.php" class="<?php echo $current_page === 'categories.php' || $current_page === 'category_edit.php' || $current_page === 'category_add.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tags"></i> Categories
                        </a>
                    </li> -->
                    <li>
                        <a href="orders.php" class="<?php echo $current_page === 'orders.php' || $current_page === 'order.php' || $current_page === 'order_edit.php' ? 'active' : ''; ?>">
                            <i class="fas fa-shopping-cart"></i> Orders
                        </a>
                    </li>
                    <li>
                        <a href="users.php" class="<?php echo $current_page === 'users.php' || $current_page === 'user_edit.php' || $current_page === 'user_add.php' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </li>
                    <li>
                        <a href="coupons.php" class="<?php echo $current_page === 'coupons.php' || $current_page === 'coupon_edit.php' || $current_page === 'coupon_add.php' ? 'active' : ''; ?>">
                            <i class="fas fa-ticket-alt"></i> Coupons
                        </a>
                    </li>
                </ul>
                
                <div class="admin-menu-footer">
                    <ul>
                        <li>
                            <a href="../index.php">
                                <i class="fas fa-store"></i> View Store
                            </a>
                        </li>
                        <li>
                            <a href="../logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>