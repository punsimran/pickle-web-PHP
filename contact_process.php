<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())";
        $params = [$name, $email, $phone, $message];
        $types = 'ssss';

        if (db_query($sql, $params, $types)) {
            $_SESSION['contact_success'] = "✅ Your message has been received. We'll get back to you soon!";
        } else {
            $_SESSION['contact_success'] = "❌ There was an error submitting your message.";
        }
    } else {
        $_SESSION['contact_success'] = "⚠️ Please fill in all required fields.";
    }

    header("Location: contact.php");
    exit;
}
?>