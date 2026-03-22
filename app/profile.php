<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Database.php';
$auth = new Auth();
$auth->requireLogin();
$user = $auth->getUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'])) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid CSRF token']);
        exit;
    }
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    try {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->execute([$name, $email, $_SESSION['user_id']]);
        $_SESSION['user_name'] = $name; // Update session
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        log_error('Profile update failed', ['user_id' => $_SESSION['user_id'], 'error' => $e->getMessage()]);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Update failed']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main class="container">
        <h1>Profile</h1>
        <form method="post">
            <?= csrf_token_input(); ?>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>
            <button type="submit">Update Profile</button>
        </form>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>

