<?php
require_once 'config.php';
require_once 'db.php';
require_once 'functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
$cart_count = get_cart_items_count();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $_SESSION['theme']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TangyAchar</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-top">
                <!-- ✅ Modified Logo Section -->
                <div class="header-logo">
                    <a href="index.php">
                        <img src="assets/images/logo.png" alt="Logo" class="site-logo">
                    </a>
                </div>
                <div class="header-search">
                    <form action="shop.php" method="GET">
                        <input type="text" name="search" placeholder="Search products...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="header-actions">
                    <div class="theme-toggle">
                        <form method="POST">
                            <button type="submit" name="toggle_theme" class="theme-btn">
                                <?php if ($_SESSION['theme'] === 'light'): ?>
                                    <i class="fas fa-moon"></i>
                                <?php else: ?>
                                    <i class="fas fa-sun"></i>
                                <?php endif; ?>
                            </button>
                        </form>
                    </div>
                    <div class="cart-icon">
                        <a href="cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="cart-count"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="user-account">
                        <?php if (is_logged_in()): ?>
                            <div class="dropdown">
                                <button class="dropbtn">
                                    <i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                                </button>
                                <div class="dropdown-content">
                                    <?php
                                    $profile_url = 'login.php';
                                    if (is_logged_in()) {
                                        $user = get_user($_SESSION['user_id']);
                                        if (!empty($user['name']) && !empty($user['address']) && !empty($user['city'])) {
                                            $profile_url = 'profile_view.php'; // Profile is complete
                                        } else {
                                            $profile_url = 'myprofile.php'; // Profile is incomplete
                                        }
                                    }
                                    ?>

                                    <a href="<?php echo $profile_url; ?>">My Profile</a>
                                    <?php
                                    $orders_url = 'login.php'; // Default fallback

                                    if (is_logged_in()) {
                                        if (is_admin()) {
                                            $orders_url = 'admin/orders.php'; // Admin sees all orders
                                        } else {
                                            $orders_url = 'cart.php'; // Regular user sees their cart (or use 'user_orders.php' if built)
                                        }
                                    }
                                    ?>

                                    <a href="<?php echo $orders_url; ?>">My Orders</a>

                                    <?php if (is_admin()): ?>
                                        <a href="admin/index.php">Admin Panel</a>
                                    <?php endif; ?>

                                    <a href="logout.php">Logout</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="auth-buttons">
                                <a href="login.php" class="btn btn-sm">Login</a>
                                <a href="register.php" class="btn btn-sm btn-outline">Register</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                        <a href="index.php">Home</a>
                    </li>
                    <li class="<?php echo $current_page === 'shop.php' ? 'active' : ''; ?>">
                        <a href="shop.php">Shop</a>
                    </li>
                    <li class="dropdown">
                        <a href="shop.php">Categories</a>
                        <div class="dropdown-content">
                            <?php
                            $categories = get_categories();
                            foreach ($categories as $category) {
                                echo '<a href="shop.php?category=' . $category['id'] . '">' . $category['name'] . '</a>';
                            }
                            ?>
                        </div>
                    </li>
                    <li class="<?php echo $current_page === 'about.php' ? 'active' : ''; ?>">
                        <a href="aboutus.php">About Us</a>
                    </li>
                    <li class="<?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">
                        <a href="contact.php">Contact</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <?php if (isset($_SESSION['message'])): ?>
    <div class="message <?php echo htmlspecialchars($_SESSION['message'] ?? ''); ?>">
        <div class="container">
            <?php echo htmlspecialchars($_SESSION['message']); ?>
            <button class="close-message"><i class="fas fa-times"></i></button>
        </div>
    </div>
<?php 
    // Optionally clear the message so it doesn't persist on reload
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
endif; 
?>
