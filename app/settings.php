<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Database.php';
$auth = new Auth();
$auth->requireLogin();
$user = $auth->getUser();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'])) {
        setFlash('error', 'Invalid CSRF');
    } else if (isset($_POST['new_password']) && strlen($_POST['new_password']) >= 6) {
        try {
            $db = Database::getInstance();
            $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hash, $_SESSION['user_id']]);
            setFlash('success', 'Password updated successfully.');
        } catch (Exception $e) {
            log_error('Password update failed', ['user_id' => $_SESSION['user_id'], 'error' => $e->getMessage()]);
            setFlash('error', 'Update failed');
        }
    }
    redirect('/app/settings.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Settings – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main class="container">
        <h1>Settings</h1>
        <?php if ($success = getFlash('success')): ?>
            <?php foreach ($success as $msg): ?>
                <div class="alert success"><?= htmlspecialchars($msg) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if ($errors = getFlash('error')): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        <form method="post">
            <?= csrf_token_input(); ?>
            <h3>Change Password</h3>
            <input type="password" name="new_password" placeholder="New Password (6+ chars)" required><br>
            <button type="submit">Update Password</button>
        </form>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>

