<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Database.php';

$auth = new Auth();
$auth->requireAdmin();

$db = Database::getInstance();

// Handle delete if requested
if (isset($_GET['delete'])) {
    $userId = (int)$_GET['delete'];
    if ($userId != 1) { // prevent deleting the first admin (usually ID 1)
        $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");
        $stmt->execute([$userId]);
        set_flash('success', 'User deleted successfully.');
    } else {
        set_flash('error', 'Cannot delete the main admin account.');
    }
    redirect('/admin/users.php');
}

// Get all users (excluding admins or all)
$users = $db->query("SELECT id, name, email, role, verified, created_at FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Manage Users</h1>
            <?= display_flash() ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Verified</th><th>Joined</th><th>Actions</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= ucfirst($user['role']) ?></td>
                                <td><?= $user['verified'] ? 'Yes' : 'No' ?></td>
                                <td><?= format_date($user['created_at']) ?></td>
                                <td>
                                    <a href="edit-user.php?id=<?= $user['id'] ?>" class="btn-small">Edit</a>
                                    <?php if ($user['role'] === 'customer'): ?>
                                        <a href="?delete=<?= $user['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>