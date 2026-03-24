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
$user = db_fetch_row("SELECT * FROM users WHERE id = ?", [$user_id]);

if (!$user) {
    $_SESSION['message'] = 'User not found.';
    header('Location: users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    db_execute("UPDATE users SET username=?, email=?, role=? WHERE id=?", [$username, $email, $role, $user_id]);
    $_SESSION['message'] = 'User updated successfully.';
    header("Location: users.php");
    exit;
}

require_once 'includes/header.php';
?>

<div class="admin-content">
    <h1>Edit User</h1>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        <label>Role:</label>
        <select name="role">
            <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="users.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>