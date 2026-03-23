<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->requireLogin();

if ($auth->isAdmin()) redirect('/admin/index.php');

// List of available integrations (example)
$integrations = [
    'whatsapp' => ['name' => 'WhatsApp Business', 'icon' => 'fab fa-whatsapp', 'enabled' => false],
    'instagram' => ['name' => 'Instagram', 'icon' => 'fab fa-instagram', 'enabled' => false],
    'facebook' => ['name' => 'Facebook', 'icon' => 'fab fa-facebook', 'enabled' => false],
    'google_analytics' => ['name' => 'Google Analytics', 'icon' => 'fab fa-google', 'enabled' => false],
    'mailchimp' => ['name' => 'Mailchimp', 'icon' => 'fas fa-envelope', 'enabled' => false],
    'payfast' => ['name' => 'PayFast', 'icon' => 'fas fa-credit-card', 'enabled' => true],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would save integration settings here
    set_flash('success', 'Integration settings saved (demo).');
    redirect('/app/integrations.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Integrations – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Integrations</h1>
            <?= display_flash() ?>
            <p>Connect your website to third‑party services to extend functionality.</p>

            <div class="grid-3">
                <?php foreach ($integrations as $key => $integration): ?>
                    <div class="card integration-card">
                        <i class="<?= $integration['icon'] ?>" style="font-size: 2rem; color: var(--primary-green);"></i>
                        <h3><?= $integration['name'] ?></h3>
                        <p class="integration-status">
                            <?php if ($integration['enabled']): ?>
                                <span class="badge badge-success">Connected</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Not connected</span>
                            <?php endif; ?>
                        </p>
                        <form method="post">
                            <input type="hidden" name="integration" value="<?= $key ?>">
                            <button type="submit" class="btn-small btn-outline">Configure</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>