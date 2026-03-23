<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->requireLogin();

if ($auth->isAdmin()) redirect('/admin/index.php');

$user = $auth->getUser();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Example: update notification preferences
    $notifications = isset($_POST['notifications']) ? 1 : 0;
    $db = Database::getInstance();
    $stmt = $db->prepare("UPDATE users SET notifications = ? WHERE id = ?");
    if ($stmt->execute([$notifications, $_SESSION['user_id']])) {
        $success = 'Settings saved.';
    } else {
        $error = 'Failed to save settings.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Settings</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <div class="card">
                <h2>Notification Preferences</h2>
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="form-group checkbox">
                        <label>
                            <input type="checkbox" name="notifications" <?= ($user['notifications'] ?? 1) ? 'checked' : '' ?>> Receive email notifications about orders and promotions
                        </label>
                    </div>
                    <button type="submit" class="btn-primary">Save Preferences</button>
                </form>
            </div>

            <div class="card">
                <h2>Account Information</h2>
                <p><strong>Account created:</strong> <?= format_date($user['created_at']) ?></p>
                <p><strong>Account type:</strong> <?= ucfirst($user['role']) ?></p>
            </div>
        </main>
    </div>
</body>
</html>