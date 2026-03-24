<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'] ?? null;
$user = get_user_by_id($user_id);
?>

<main class="container profile-wrapper">
    <div class="profile-card-elevated">
        <div class="profile-top">
            <div class="avatar-wrapper">
                <img src="<?php echo !empty($user['profile_pic']) ? 'uploads/profile/' . htmlspecialchars($user['profile_pic']) : 'assets/images/default-avatar.png'; ?>" alt="Profile Image" class="avatar-img">
            </div>
            <div class="profile-meta">
                <h2><?php echo strtoupper(htmlspecialchars($user['name'] ?? 'No Name')); ?></h2>
                <p><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                <a href="myprofile.php" class="edit-btn">✏️ Edit Profile</a>
            </div>
        </div>

        <div class="profile-details">
            <h3>📦 Shipping Information</h3>
            <div class="info-grid">
                <div><strong>Address:</strong> <span><?php echo htmlspecialchars($user['address'] ?? ''); ?></span></div>
                <div><strong>City:</strong> <span><?php echo htmlspecialchars($user['city'] ?? ''); ?></span></div>
                <div><strong>State:</strong> <span><?php echo htmlspecialchars($user['state'] ?? ''); ?></span></div>
                <div><strong>ZIP Code:</strong> <span><?php echo htmlspecialchars($user['zip'] ?? ''); ?></span></div>
                <div><strong>Country:</strong> <span><?php echo htmlspecialchars($user['country'] ?? ''); ?></span></div>
            </div>
        </div>
    </div>
</main>

<style>
body {
    background-color: #f7f9fb;
}

.profile-wrapper {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

.profile-card-elevated {
    background: white;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}

.profile-top {
    display: flex;
    align-items: center;
    gap: 25px;
    border-bottom: 1px solid #eee;
    padding-bottom: 25px;
    margin-bottom: 30px;
}

.avatar-wrapper {
    flex-shrink: 0;
}

.avatar-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #007bff;
}

.profile-meta h2 {
    margin: 0;
    font-size: 28px;
    font-weight: bold;
    color: #333;
}

.profile-meta p {
    color: #666;
    margin: 8px 0;
}

.edit-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 14px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.edit-btn:hover {
    background-color: #0056b3;
}

.profile-details h3 {
    font-size: 22px;
    margin-bottom: 20px;
    color: #444;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.info-grid div {
    background: #f2f4f8;
    padding: 15px;
    border-radius: 8px;
    font-size: 15px;
    color: #333;
}
</style>

<?php require_once 'includes/footer.php'; ?>