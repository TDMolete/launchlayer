<?php
require_once '../includes/config.php';  // correct path from pages/ folder

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            $error = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address.';
        } else {
            $to = ADMIN_EMAIL;
            $subject = "Contact Form Submission from $name";
            $body = "<h3>New Contact Message</h3>
                     <p><strong>Name:</strong> $name</p>
                     <p><strong>Email:</strong> $email</p>
                     <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>";
            if (sendMail($to, $subject, $body)) {
                $success = "Thank you! We'll get back to you soon.";
            } else {
                $error = "Failed to send message. Please try again later.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="contact-container">
            <div class="contact-card">
                <h1>Get in Touch</h1>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error"><?= $error ?></div>
                <?php endif; ?>
                <form method="post" class="auth-form">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary btn-block">Send Message</button>
                </form>
                <div class="contact-details">
                    <p><i class="fas fa-phone-alt"></i> +27 12 345 6789</p>
                    <p><i class="fas fa-envelope"></i> hello@launchlayer.co.za</p>
                    <p><i class="fab fa-whatsapp"></i> WhatsApp: 072 123 4567</p>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>