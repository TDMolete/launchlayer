<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
$auth = new Auth();
$auth->requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Integrations – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main class="container">
        <h1>Integrations</h1>
        <p>Connect WhatsApp, email marketing, or CRM systems.</p>
        <div class="integration-cards">
            <div class="card">
                <h3>WhatsApp Business</h3>
                <p>Connect your WhatsApp for lead notifications.</p>
                <button class="btn-primary">Connect</button>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>

