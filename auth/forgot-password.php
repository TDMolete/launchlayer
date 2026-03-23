<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    if (empty($email)) {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        $result = $auth->requestPasswordReset($email);
        if ($result) {
            $message = 'If this email is registered, you will receive a password reset link shortly.';
        } else {
            // For security, we don't disclose whether email exists or not
            $message = 'If this email is registered, you will receive a password reset link shortly.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-container">
                <div class="auth-card glass-card">
                    <h1>Reset Your Password</h1>
                    <p>Enter your email address and we'll send you a link to reset your password.</p>

                    <?php if ($message): ?>
                        <div class="alert alert-success"><?= $message ?></div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-error"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="post" class="auth-form">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required autofocus>
                        </div>
                        <button type="submit" class="btn-primary btn-block">Send Reset Link</button>
                    </form>
                    <div class="auth-links">
                        <p><a href="login.php">Back to Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>