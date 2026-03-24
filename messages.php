<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$messages = db_fetch_all("SELECT * FROM messages WHERE user_id = ? ORDER BY created_at DESC", [$_SESSION['user_id']], 'i');

require_once 'includes/header.php';
?>

<main class="container">
    <h1>Your Messages</h1>
    <?php if (empty($messages)): ?>
        <p>No messages yet.</p>
    <?php else: ?>
        <ul class="message-list">
            <?php foreach ($messages as $msg): ?>
                <li>
                    <strong><?php echo htmlspecialchars($msg['subject']); ?></strong>
                    <p><?php echo nl2br(htmlspecialchars($msg['content'])); ?></p>
                    <small><?php echo $msg['created_at']; ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>