<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    $_SESSION['message'] = 'Admin access required.';
    header('Location: ../login.php');
    exit;
}

$user_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($user_id > 0) {
    db_execute("DELETE FROM users WHERE id = ?", [$user_id]);
    $_SESSION['message'] = 'User deleted successfully.';
}

header('Location: users.php');
exit;