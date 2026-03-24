<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    header("Location: ../login.php");
    exit;
}

$order_id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

if ($order_id && in_array($status, ['confirmed', 'shipped'])) {
    db_execute("UPDATE orders SET status = ? WHERE id = ?", [$status, $order_id]);

    // Fetch order and user
    $order = get_order_by_id($order_id);
    $user_id = $order['user_id'];

    // Compose message
    $subject = "Order #" . $order_id . " has been " . ucfirst($status);
    $content = "Dear user, your order #" . $order_id . " has been " . $status . ". Thank you for shopping with us!";

    // Insert message
    db_execute("INSERT INTO messages (user_id, order_id, subject, content) VALUES (?, ?, ?, ?)", 
               [$user_id, $order_id, $subject, $content]);

    $_SESSION['message'] = "Order updated and user notified.";
    header("Location: orders.php");
}