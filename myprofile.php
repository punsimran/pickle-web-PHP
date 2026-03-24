<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'] ?? null;
$user = get_user_by_id($user_id); // fetch current user info
?>

<main class="profile-container">
    <h1 class="profile-heading">Complete Your Profile</h1>

    <form action="profile_update.php" method="POST" enctype="multipart/form-data" class="profile-form">
        <div class="step-box">
            <h2>Step 1: Personal Info</h2>
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>

            <label>Profile Picture</label>
            <input type="file" name="profile_pic" accept="image/*">
            <?php if (!empty($user['profile_pic'])): ?>
                <img src="uploads/profile/<?php echo $user['profile_pic']; ?>" width="100" style="margin-top:10px; border-radius: 8px;">
            <?php endif; ?>
        </div>

        <div class="step-box">
            <h2>Step 2: Shipping Info</h2>
            <label>Address</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>

            <label>City</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" required>

            <label>State</label>
            <input type="text" name="state" value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>" required>

            <label>ZIP</label>
            <input type="text" name="zip" value="<?php echo htmlspecialchars($user['zip'] ?? ''); ?>" required>

            <label>Country</label>
            <input type="text" name="country" value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>" required>
        </div>

        <button type="submit" class="btn-primary">Save Profile</button>
    </form>
</main>

<style>
.profile-container {
    max-width: 700px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', sans-serif;
}

.profile-heading {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
}

.step-box {
    margin-bottom: 30px;
}

.step-box h2 {
    margin-bottom: 20px;
    color: #2980b9;
}

label {
    font-weight: 600;
    display: block;
    margin-bottom: 5px;
    color: #333;
}

input[type="text"],
input[type="email"],
input[type="file"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
}

.btn-primary {
    width: 100%;
    padding: 15px;
    background-color: #27ae60;
    color: white;
    border: none;
    font-size: 18px;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
}
</style>

<?php require_once 'includes/footer.php'; ?>