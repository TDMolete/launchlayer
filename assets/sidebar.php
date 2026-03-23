<?php
// assets/sidebar.php – Dynamic sidebar with close button for mobile
if (!isset($_SESSION['user_id'])) return;

$role = $_SESSION['user_role'] ?? 'customer';
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';

// Load menu configuration
$menus = require __DIR__ . '/../config/menu.php';
$currentMenu = $menus[$role] ?? [];
?>
<aside class="sidebar">
    <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
        <i class="fas fa-times"></i>
    </button>
    <div class="sidebar-header">
        <div class="user-info">
            <div class="avatar">
                <?php $initial = strtoupper(substr($userName, 0, 1)); ?>
                <span class="avatar-placeholder"><?= $initial ?></span>
            </div>
            <div class="user-details">
                <h3><?= htmlspecialchars($userName) ?></h3>
                <p><?= htmlspecialchars($userEmail) ?></p>
            </div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <?php foreach ($currentMenu as $item): ?>
                <li>
                    <a href="<?= url($item['url']) ?>" class="<?= is_active_menu($item['active_pattern']) ? 'active' : '' ?>">
                        <i class="<?= $item['icon'] ?>"></i>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</aside>