<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->requireAdmin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would save these to a settings table.
    // Here we'll just show a success message.
    $success = 'Settings saved (demo). In production, these would be stored in the database.';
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
            <h1>Admin Settings</h1>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <form method="post" class="admin-form">
                <div class="form-group">
                    <label>Site Name</label>
                    <input type="text" name="site_name" value="<?= SITE_NAME ?>">
                </div>
                <div class="form-group">
                    <label>Site URL</label>
                    <input type="text" name="site_url" value="<?= SITE_URL ?>">
                </div>
                <div class="form-group">
                    <label>Admin Email</label>
                    <input type="email" name="admin_email" value="<?= ADMIN_EMAIL ?>">
                </div>
                <div class="form-group">
                    <label>PayFast Sandbox Mode</label>
                    <select name="payfast_sandbox">
                        <option value="1" <?= PF_SANDBOX ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= !PF_SANDBOX ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Save Settings</button>
            </form>
        </main>
    </div>
</body>
</html>