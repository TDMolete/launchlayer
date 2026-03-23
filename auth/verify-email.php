<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$token = $_GET['token'] ?? '';
$valid = false;
$message = '';
$error = '';

if (empty($token)) {
    $error = 'Invalid or missing reset token.';
} else {
    $valid = $auth->verifyResetToken($token);
    if (!$valid) {
        $error = 'Invalid or expired reset link. Please request a new one.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $reset = $auth->resetPassword($token, $password);
        if ($reset) {
            $message = 'Your password has been reset. You can now <a href="login.php">login</a> with your new password.';
        } else {
            $error = 'Failed to reset password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.8rem;
        }
        .strength-bar {
            height: 4px;
            background: var(--border-soft);
            border-radius: var(--radius-sm);
            margin-top: 0.25rem;
            transition: width 0.3s;
        }
        .strength-bar.weak { width: 33%; background: #ef4444; }
        .strength-bar.medium { width: 66%; background: #ff8c42; }
        .strength-bar.strong { width: 100%; background: var(--primary-green); }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-container">
                <div class="auth-card glass-card">
                    <h1>Reset Password</h1>

                    <?php if ($message): ?>
                        <div class="alert alert-success"><?= $message ?></div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-error"><?= $error ?></div>
                    <?php endif; ?>

                    <?php if ($valid && !$message): ?>
                        <form method="post" class="auth-form">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" id="password" name="password" required>
                                <div id="passwordStrength" class="password-strength"></div>
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn-primary btn-block">Reset Password</button>
                        </form>
                    <?php elseif (!$valid): ?>
                        <div class="auth-links">
                            <p><a href="forgot-password.php">Request a new reset link</a></p>
                            <p><a href="login.php">Back to Login</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
    <script>
        // Password strength meter (same as in register)
        const passwordInput = document.getElementById('password');
        const strengthDiv = document.getElementById('passwordStrength');
        const strengthBar = document.getElementById('strengthBar');

        function checkPasswordStrength(password) {
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            return Math.min(strength, 3);
        }

        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const strength = checkPasswordStrength(this.value);
                let text = '';
                let barClass = '';
                switch(strength) {
                    case 0: text = 'Very weak'; barClass = 'weak'; break;
                    case 1: text = 'Weak'; barClass = 'weak'; break;
                    case 2: text = 'Medium'; barClass = 'medium'; break;
                    case 3: text = 'Strong'; barClass = 'strong'; break;
                }
                strengthDiv.textContent = text;
                strengthBar.className = 'strength-bar ' + barClass;
            });
        }
    </script>
</body>
</html>