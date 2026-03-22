<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Database.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    setFlash('error', 'Invalid verification link.');
    redirect('/auth/login.php');
}

$db = Database::getInstance();
$stmt = $db->prepare("SELECT id FROM users WHERE verification_token = ? AND verified = 0");
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Mark user as verified
    $stmt = $db->prepare("UPDATE users SET verified = 1, verification_token = NULL WHERE id = ?");
    $stmt->execute([$user['id']]);

    setFlash('success', 'Email verified successfully! You can now login.');
    redirect('/auth/login.php');
} else {
    setFlash('error', 'Invalid or expired verification link.');
    redirect('/auth/login.php');
}