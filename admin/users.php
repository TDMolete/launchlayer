<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->requireAdmin();

$db = Database::getInstance();

// Handle delete request
if (isset($_GET['delete'])) {
    $userId = (int)$_GET['delete'];
    $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if ($user && $user['role'] === 'customer') {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        set_flash('success', 'User deleted successfully.');
    } else {
        set_flash('error', 'Cannot delete admin accounts.');
    }
    redirect('/admin/users.php');
}

// Handle edit submission (from modal)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $userId = (int)$_POST['user_id'];
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $role = $_POST['role'];
    $verified = isset($_POST['verified']) ? 1 : 0;

    $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, role = ?, verified = ? WHERE id = ?");
    $stmt->execute([$name, $email, $role, $verified, $userId]);
    set_flash('success', 'User updated.');
    redirect('/admin/users.php');
}

// Fetch all users
$users = $db->query("SELECT id, name, email, role, verified, created_at FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: var(--space-xl);
            max-width: 500px;
            width: 90%;
            box-shadow: var(--shadow-hover);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-lg);
        }
        .modal-header h2 {
            margin: 0;
        }
        .close-modal {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Manage Users</h1>
            <?= display_flash() ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Verified</th><th>Joined</th><th>Actions</th> </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr data-user-id="<?= $user['id'] ?>">
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= ucfirst($user['role']) ?></td>
                            <td><?= $user['verified'] ? 'Yes' : 'No' ?></td>
                            <td><?= format_date($user['created_at']) ?></td>
                            <td>
                                <button class="btn-small edit-user" data-id="<?= $user['id'] ?>" data-name="<?= htmlspecialchars($user['name']) ?>" data-email="<?= htmlspecialchars($user['email']) ?>" data-role="<?= $user['role'] ?>" data-verified="<?= $user['verified'] ?>">Edit</button>
                                <?php if ($user['role'] === 'customer'): ?>
                                    <a href="?delete=<?= $user['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                 </table>
            </div>
        </main>
    </div>

    <!-- Edit User Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit User</h2>
                <span class="close-modal">&times;</span>
            </div>
            <form method="post">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="edit_role">
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group checkbox">
                    <label>
                        <input type="checkbox" name="verified" id="edit_verified"> Verified
                    </label>
                </div>
                <button type="submit" name="edit_user" class="btn-primary">Update User</button>
            </form>
        </div>
    </div>

    <script>
        // Modal handling
        const modal = document.getElementById('editModal');
        const closeBtn = document.querySelector('.close-modal');
        const editButtons = document.querySelectorAll('.edit-user');

        function openModal(userId, name, email, role, verified) {
            document.getElementById('edit_user_id').value = userId;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_verified').checked = verified === '1';
            modal.classList.add('active');
        }

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const userId = btn.dataset.id;
                const name = btn.dataset.name;
                const email = btn.dataset.email;
                const role = btn.dataset.role;
                const verified = btn.dataset.verified;
                openModal(userId, name, email, role, verified);
            });
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.remove('active');
        });
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    </script>
</body>
</html>