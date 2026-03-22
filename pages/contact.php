<?php
require_once '../includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && $message) {
        // Send email (using your mail helper)
        $to = ADMIN_EMAIL;
        $subject = "Contact Form Submission from $name";
        $body = "<h3>New Contact Message</h3>
                 <p><strong>Name:</strong> $name</p>
                 <p><strong>Email:</strong> $email</p>
                 <p><strong>Message:</strong><br>$message</p>";
        if (sendMail($to, $subject, $body)) {
            $success = "Thank you! We'll get back to you soon.";
        } else {
            $error = "Failed to send. Please try again later.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 600px; margin: 2rem auto;">
                <h1>Contact Us</h1>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error"><?= $error ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary btn-block">Send Message</button>
                </form>
                <div class="auth-links" style="margin-top: 1rem;">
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