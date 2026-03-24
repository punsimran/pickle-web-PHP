<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Access denied.';
    header('Location: ../login.php');
    exit;
}

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    $_SESSION['message'] = 'No product specified.';
    header('Location: products.php');
    exit;
}

// Delete the product
$query = "DELETE FROM products WHERE id = ?";
db_delete($query, [$product_id]);

$_SESSION['message'] = 'Product deleted successfully.';
header('Location: products.php');
exit;