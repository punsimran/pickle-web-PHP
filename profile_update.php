<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = 'Please log in first.';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$name = sanitize_input($_POST['name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$address = sanitize_input($_POST['address'] ?? '');
$city = sanitize_input($_POST['city'] ?? '');
$state = sanitize_input($_POST['state'] ?? '');
$zip = sanitize_input($_POST['zip'] ?? '');
$country = sanitize_input($_POST['country'] ?? '');

$profile_pic = '';
if (!empty($_FILES['profile_pic']['name'])) {
    $upload_dir = 'uploads/profile/';
    if (!is_dir($upload_dir)) mkdir($uploaddir, 0777, true);

    $filename = uniqid() . '' . basename($_FILES['profile_pic']['name']);
    $target = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
        $profile_pic = $filename;
    }
}

$fields = compact('name', 'email', 'address', 'city', 'state', 'zip', 'country');
if ($profile_pic) $fields['profile_pic'] = $profile_pic;

$set_clause = implode(', ', array_map(fn($key) => "$key = ?", array_keys($fields)));
$params = array_values($fields);
$params[] = $user_id;

$types = str_repeat('s', count($fields)) . 'i';
db_query("UPDATE users SET $set_clause WHERE id = ?", $params, $types);

$_SESSION['message'] = 'Profile updated successfully!';
header('Location: profile_view.php');
exit;