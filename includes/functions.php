<?php
// Input sanitization function
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin');
}

// Generate secure password hash
function generate_password_hash($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Generate random token
function generate_token($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

// Format price
function format_price($price) {
    return '$' . number_format($price, 2);
}

// Get cart total items
function get_cart_items_count() {
    if (!is_logged_in()) {
        return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
    } else {
        global $conn;
        $user_id = $_SESSION['user_id'];
        $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
        $result = db_query($query, [$user_id], 's');
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ? $row['total'] : 0;
    }
}

// Get cart items
function get_cart_items() {
    global $conn;
    
    if (!is_logged_in()) {
        // Guest cart from session
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            return [];
        }
        
        $cart_items = [];
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $query = "SELECT * FROM products WHERE id = ?";
            $result = db_query($query, [$product_id], 'i');
            
            if ($product = mysqli_fetch_assoc($result)) {
                $product['quantity'] = $quantity;
                $product['total'] = $quantity * $product['price'];
                $cart_items[] = $product;
            }
        }
        
        return $cart_items;
    } else {
        // Logged-in user cart from database
        $user_id = $_SESSION['user_id'];
        $query = "SELECT c.*, p.name, p.price, p.image, p.stock, (c.quantity * p.price) as total 
                  FROM cart c
                  JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = ?";
        
        return db_fetch_all($query, [$user_id], 'i');
    }
}

// Calculate cart total
function calculate_cart_total($apply_coupon = true) {
    $cart_items = get_cart_items();
    $total = 0;

    foreach ($cart_items as $item) {
        $total += $item['total'];
    }

    if ($apply_coupon && isset($_SESSION['coupon'])) {
    if (isset($_SESSION['coupon']['discount']) && isset($_SESSION['coupon']['type'])) {
        $discount = $_SESSION['coupon']['discount']; // % or fixed
        $type = $_SESSION['coupon']['type'];
        if ($type === 'percentage') {
            $total -= $total * ($discount / 100);
        } else {
            $total -= $discount;
        }
    } else {
        // Optional: handle missing keys, e.g., log or reset coupon
        unset($_SESSION['coupon']);
    }
    }


    return max($total, 0);
}
// Add item to cart
function add_to_cart($product_id, $quantity = 1) {
    global $conn;
    
    // Check if product exists and is in stock
    $product_query = "SELECT * FROM products WHERE id = ? AND stock >= ?";
    $product = db_fetch_row($product_query, [$product_id, $quantity], 'ii');
    
    if (!$product) {
        return false;
    }
    
    if (!is_logged_in()) {
        // Guest cart in session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    } else {
        // Logged-in user cart in database
        $user_id = $_SESSION['user_id'];
        
        // Check if product already in cart
        $cart_query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $cart_item = db_fetch_row($cart_query, [$user_id, $product_id], 'ii');
        
        if ($cart_item) {
            // Update quantity
            $update_query = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
            db_update($update_query, [$quantity, $user_id, $product_id], 'iii');
        } else {
            // Insert new cart item
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
            db_insert($insert_query, [$user_id, $product_id, $quantity], 'iii');
        }
    }
    
    return true;
}
function get_user_by_id($id) {
    $result = db_query("SELECT * FROM users WHERE id = ?", [$id], 'i');
    return mysqli_fetch_assoc($result);
}

// Get coupon by code
function get_coupon_by_code($code) {
    $query = "SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW())";
    return db_fetch_row($query, [$code], 's');
}

// Apply coupon and store in session
function apply_coupon($code) {
    $coupon = get_coupon_by_code($code);
    if (!$coupon) return false;

    $cart_total = calculate_cart_total();
    if ($cart_total < $coupon['min_purchase']) return false;

    $_SESSION['applied_coupon'] = $coupon;
    return true;
}

// Remove coupon
function remove_coupon() {
    unset($_SESSION['applied_coupon']);
}

// Calculate total discount from applied coupon
function get_coupon_discount() {
    if (!isset($_SESSION['applied_coupon'])) return 0;

    $coupon = $_SESSION['applied_coupon'];
    $cart_total = calculate_cart_total();

    if ($coupon['discount_type'] === 'fixed') {
        return min($coupon['discount_value'], $cart_total);
    } elseif ($coupon['discount_type'] === 'percentage') {
        return round($cart_total * ($coupon['discount_value'] / 100), 2);
    }

    return 0;
}

// Final total after discount
function calculate_total_with_coupon() {
    $total = calculate_cart_total();
    $discount = get_coupon_discount();
    return max($total - $discount, 0);
}
// Update cart item quantity
function update_cart_item($product_id, $quantity) {
    global $conn;
    
    if ($quantity <= 0) {
        return remove_from_cart($product_id);
    }
    
    // Check if product exists and is in stock
    $product_query = "SELECT * FROM products WHERE id = ? AND stock >= ?";
    $product = db_fetch_row($product_query, [$product_id, $quantity], 'ii');
    
    if (!$product) {
        return false;
    }
    
    if (!is_logged_in()) {
        // Guest cart in session
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    } else {
        // Logged-in user cart in database
        $user_id = $_SESSION['user_id'];
        $update_query = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
        db_update($update_query, [$quantity, $user_id, $product_id], 'iii');
    }
    
    return true;
}

// Remove item from cart
function remove_from_cart($product_id) {
    global $conn;
    
    if (!is_logged_in()) {
        // Guest cart in session
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
    } else {
        // Logged-in user cart in database
        $user_id = $_SESSION['user_id'];
        $delete_query = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
        db_delete($delete_query, [$user_id, $product_id], 'ii');
    }
    
    return true;
}

// Clear cart
function clear_cart() {
    global $conn;
    
    if (!is_logged_in()) {
        // Guest cart in session
        $_SESSION['cart'] = [];
    } else {
        // Logged-in user cart in database
        $user_id = $_SESSION['user_id'];
        $delete_query = "DELETE FROM cart WHERE user_id = ?";
        db_delete($delete_query, [$user_id], 'i');
    }
    
    return true;
}

// Sync guest cart with user cart after login
function sync_cart() {
    global $conn;
    
    if (!is_logged_in() || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return;
    }
    
    $user_id = $_SESSION['user_id'];
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        // Check if product already in cart
        $cart_query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $cart_item = db_fetch_row($cart_query, [$user_id, $product_id], 'ii');
        
        if ($cart_item) {
            // Update quantity
            $update_query = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
            db_update($update_query, [$quantity, $user_id, $product_id], 'iii');
        } else {
            // Insert new cart item
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
            db_insert($insert_query, [$user_id, $product_id, $quantity], 'iii');
        }
    }
    
    // Clear session cart
    $_SESSION['cart'] = [];
}

// Get categories
function get_categories() {
    $query = "SELECT * FROM categories ORDER BY name";
    return db_fetch_all($query);
}

// Get products with optional filtering
function get_products($category_id = null, $search = null, $sort = 'name', $order = 'ASC', $limit = null, $offset = 0, $min_price = null, $max_price = null) {
    $params = [];
    $types = '';
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            JOIN categories c ON p.category_id = c.id WHERE 1=1";

    if ($category_id) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_id;
        $types .= 'i';
    }

    if ($search) {
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= 'ss';
    }

    if ($min_price !== null) {
        $sql .= " AND p.price >= ?";
        $params[] = $min_price;
        $types .= 'd';
    }

    if ($max_price !== null) {
        $sql .= " AND p.price <= ?";
        $params[] = $max_price;
        $types .= 'd';
    }

    $allowed_sorts = ['name', 'price', 'created_at'];
    $allowed_orders = ['ASC', 'DESC'];

    $sort = in_array($sort, $allowed_sorts) ? $sort : 'name';
    $order = in_array($order, $allowed_orders) ? $order : 'ASC';

    $sql .= " ORDER BY p.$sort $order";

    if ($limit !== null) {
        $sql .= " LIMIT ?, ?";
        $params[] = $offset;
        $params[] = $limit;
        $types .= 'ii';
    }

    return db_fetch_all($sql, $params, $types);
}

// Get product by ID
function get_product($id) {
    $query = "SELECT p.*, c.name as category_name FROM products p 
              JOIN categories c ON p.category_id = c.id 
              WHERE p.id = ?";
    return db_fetch_row($query, [$id], 'i');
}

// Get related products
function get_related_products($product_id, $category_id, $limit = 4) {
    $query = "SELECT p.*, c.name as category_name FROM products p 
              JOIN categories c ON p.category_id = c.id 
              WHERE p.id != ? AND p.category_id = ? 
              ORDER BY RAND() LIMIT ?";
    return db_fetch_all($query, [$product_id, $category_id, $limit], 'iii');
}

// Create order
function create_order($user_id, $address, $city, $state, $zip, $country, $payment_method) {
    global $conn;
    
    // Get cart items
    $cart_items = get_cart_items();
    
    if (empty($cart_items)) {
        return false;
    }
    
    // Calculate total
    $total = calculate_cart_total();
    
    // Begin transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Create order
       $coupon_code = isset($_SESSION['applied_coupon']) ? $_SESSION['applied_coupon']['code'] : null;

        $order_query = "INSERT INTO orders (user_id, total_amount, address, city, state, zip, country, payment_method, status, coupon_code) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)";
        $order_id = db_insert($order_query, [$user_id, $total, $address, $city, $state, $zip, $country, $payment_method, $coupon_code], 'idsssssss');
        // Insert order items
        foreach ($cart_items as $item) {
            $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                          VALUES (?, ?, ?, ?)";
            db_insert($item_query, [$order_id, $item['id'], $item['quantity'], $item['price']], 'iiid');
            
            // Update product stock
            $stock_query = "UPDATE products SET stock = stock - ? WHERE id = ?";
            db_update($stock_query, [$item['quantity'], $item['id']], 'ii');
        }
        
        // Clear cart
        clear_cart();
        
        // Commit transaction
        mysqli_commit($conn);
        
        return $order_id;
    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($conn);
        return false;
    }
}
function get_order_by_id($order_id) {
    return db_fetch_row("SELECT * FROM orders WHERE id = ?", [$order_id]);
}

// Get user orders
function get_user_orders($user_id) {
    $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    return db_fetch_all($query, [$user_id], 'i');
}

// Get order details
function get_order($order_id, $user_id = null) {
    $params = [$order_id];
    $types = 'i';
    
    $query = "SELECT * FROM orders WHERE id = ?";
    
    if ($user_id) {
        $query .= " AND user_id = ?";
        $params[] = $user_id;
        $types .= 'i';
    }
    
    return db_fetch_row($query, $params, $types);
}

// Get order items
function get_order_items($order_id) {
    return db_fetch_all("SELECT oi.*, p.name, p.image 
                         FROM order_items oi
                         JOIN products p ON oi.product_id = p.id
                         WHERE oi.order_id = ?", [$order_id]);
}
// Register user
function register_user($username, $email, $password) {
    // Check if username or email already exists
    $check_query = "SELECT * FROM users WHERE username = ? OR email = ?";
    $user = db_fetch_row($check_query, [$username, $email], 'ss');
    
    if ($user) {
        return false;
    }
    
    // Hash password
    $password_hash = generate_password_hash($password);
    
    // Insert user
    $insert_query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')";
    $user_id = db_insert($insert_query, [$username, $email, $password_hash], 'sss');
    
    return $user_id;
}

// Login user
function login_user($email, $password) {
    // Get user by email
    $query = "SELECT * FROM users WHERE email = ?";
    $user = db_fetch_row($query, [$email], 's');
    
    if (!$user || !verify_password($password, $user['password'])) {
        return false;
    }
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_role'] = $user['role'];
    
    // Sync cart
    sync_cart();
    
    return true;
}

// Logout user
function logout_user() {
    // Unset all session variables
    $_SESSION = [];
    
    // Destroy the session
    session_destroy();
    
    return true;
}

// Get user by ID
function get_user($user_id) {
    $query = "SELECT id, username, email, role, created_at FROM users WHERE id = ?";
    return db_fetch_row($query, [$user_id], 'i');
}

// Update user
function update_user($user_id, $username, $email) {
    $update_query = "UPDATE users SET username = ?, email = ? WHERE id = ?";
    return db_update($update_query, [$username, $email, $user_id], 'ssi');
}

// Update password
function update_password($user_id, $current_password, $new_password) {
    // Get user
    $query = "SELECT * FROM users WHERE id = ?";
    $user = db_fetch_row($query, [$user_id], 'i');
    
    if (!$user || !verify_password($current_password, $user['password'])) {
        return false;
    }
    
    // Hash new password
    $password_hash = generate_password_hash($new_password);
    
    // Update password
    $update_query = "UPDATE users SET password = ? WHERE id = ?";
    return db_update($update_query, [$password_hash, $user_id], 'si');
}


// Pagination function
function paginate($total_items, $items_per_page, $current_page, $url_pattern) {
    $total_pages = ceil($total_items / $items_per_page);
    
    if ($total_pages <= 1) {
        return '';
    }
    
    $pagination = '<div class="pagination">';
    
    // Previous page
    if ($current_page > 1) {
        $pagination .= '<a href="' . sprintf($url_pattern, $current_page - 1) . '" class="page-link">&laquo; Previous</a>';
    } else {
        $pagination .= '<span class="page-link disabled">&laquo; Previous</span>';
    }
    
    // Page numbers
    $start_page = max(1, $current_page - 2);
    $end_page = min($total_pages, $current_page + 2);
    
    if ($start_page > 1) {
        $pagination .= '<a href="' . sprintf($url_pattern, 1) . '" class="page-link">1</a>';
        if ($start_page > 2) {
            $pagination .= '<span class="page-link dots">...</span>';
        }
    }
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        if ($i == $current_page) {
            $pagination .= '<span class="page-link active">' . $i . '</span>';
        } else {
            $pagination .= '<a href="' . sprintf($url_pattern, $i) . '" class="page-link">' . $i . '</a>';
        }
    }
    
    if ($end_page < $total_pages) {
        if ($end_page < $total_pages - 1) {
            $pagination .= '<span class="page-link dots">...</span>';
        }
        $pagination .= '<a href="' . sprintf($url_pattern, $total_pages) . '" class="page-link">' . $total_pages . '</a>';
    }
    
    // Next page
    if ($current_page < $total_pages) {
        $pagination .= '<a href="' . sprintf($url_pattern, $current_page + 1) . '" class="page-link">Next &raquo;</a>';
    } else {
        $pagination .= '<span class="page-link disabled">Next &raquo;</span>';
    }
    
    $pagination .= '</div>';
    
    return $pagination;
}
?>