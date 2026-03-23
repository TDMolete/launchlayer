<?php
// app/profile.php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

if ($auth->isAdmin()) redirect('/admin/index.php');

$sub = new Subscription();
$db = Database::getInstance();
$user = $auth->getUser(); // basic user info

// Fetch all industries for dropdown
$industries = $sub->getAllIndustries();
// Add "Other" option at the end
$industries[] = ['id' => 0, 'name' => 'Other'];

// Fetch additional user data (business fields, etc.)
$stmt = $db->prepare("SELECT business_name, business_reg_no, industry_id, package_tier, phone, 
                             public_description, public_address, public_website, public_social
                      FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$business = $stmt->fetch(PDO::FETCH_ASSOC);

// Initialize error/success messages
$error = '';
$success = '';

// Handle Business Information update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'business') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $businessName = sanitize($_POST['business_name'] ?? '');
        $businessRegNo = sanitize($_POST['business_reg_no'] ?? '');
        $industryId = (int)($_POST['industry'] ?? 0);
        $packageTier = sanitize($_POST['package_tier'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');

        // If industry is 0 (Other), set to NULL
        $industryId = $industryId == 0 ? null : $industryId;

        $stmt = $db->prepare("UPDATE users SET 
                              business_name = :business_name,
                              business_reg_no = :business_reg_no,
                              industry_id = :industry_id,
                              package_tier = :package_tier,
                              phone = :phone
                              WHERE id = :id");
        $result = $stmt->execute([
            'business_name' => $businessName,
            'business_reg_no' => $businessRegNo,
            'industry_id' => $industryId,
            'package_tier' => $packageTier,
            'phone' => $phone,
            'id' => $_SESSION['user_id']
        ]);

        if ($result) {
            $success = 'Business information updated successfully.';
            // Refresh data
            $stmt = $db->prepare("SELECT business_name, business_reg_no, industry_id, package_tier, phone FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $business = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = 'Failed to update business information.';
        }
    }
}

// Handle Public Business Info update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'public') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $description = sanitize($_POST['public_description'] ?? '');
        $address = sanitize($_POST['public_address'] ?? '');
        $website = sanitize($_POST['public_website'] ?? '');
        $social = sanitize($_POST['public_social'] ?? '');

        $stmt = $db->prepare("UPDATE users SET 
                              public_description = :description,
                              public_address = :address,
                              public_website = :website,
                              public_social = :social
                              WHERE id = :id");
        $result = $stmt->execute([
            'description' => $description,
            'address' => $address,
            'website' => $website,
            'social' => $social,
            'id' => $_SESSION['user_id']
        ]);

        if ($result) {
            $success = 'Public business information updated successfully.';
            // Refresh data
            $stmt = $db->prepare("SELECT public_description, public_address, public_website, public_social FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $business = array_merge($business, $stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $error = 'Failed to update public business information.';
        }
    }
}

// Handle Password Change (as before)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'password') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch();

        if (!password_verify($current, $row['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed, $_SESSION['user_id']])) {
                $success = 'Password changed successfully.';
            } else {
                $error = 'Failed to change password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>My Profile</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <div class="grid-2">
                <!-- Business Information Card -->
                <div class="card">
                    <h2>Business Information</h2>
                    <form method="post">
                        <input type="hidden" name="action" value="business">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label>Business Name</label>
                            <input type="text" name="business_name" value="<?= htmlspecialchars($business['business_name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Registration Number</label>
                            <input type="text" name="business_reg_no" value="<?= htmlspecialchars($business['business_reg_no'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Industry</label>
                            <select name="industry">
                                <option value="0">Select industry (optional)</option>
                                <?php foreach ($industries as $ind): ?>
                                    <option value="<?= $ind['id'] ?>" <?= ($business['industry_id'] == $ind['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($ind['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Package Tier</label>
                            <select name="package_tier">
                                <option value="">Select package</option>
                                <option value="Basic" <?= ($business['package_tier'] ?? '') == 'Basic' ? 'selected' : '' ?>>Basic</option>
                                <option value="Standard" <?= ($business['package_tier'] ?? '') == 'Standard' ? 'selected' : '' ?>>Standard</option>
                                <option value="Pro" <?= ($business['package_tier'] ?? '') == 'Pro' ? 'selected' : '' ?>>Pro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($business['phone'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn-primary">Update Business Info</button>
                    </form>
                </div>

                <!-- Public Business Info Card -->
                <div class="card">
                    <h2>Public Business Info</h2>
                    <p class="text-muted">This information will be displayed on your public profile.</p>
                    <form method="post">
                        <input type="hidden" name="action" value="public">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label>Business Description</label>
                            <textarea name="public_description" rows="3"><?= htmlspecialchars($business['public_description'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="public_address" value="<?= htmlspecialchars($business['public_address'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Website</label>
                            <input type="url" name="public_website" value="<?= htmlspecialchars($business['public_website'] ?? '') ?>" placeholder="https://">
                        </div>
                        <div class="form-group">
                            <label>Social Media Links</label>
                            <input type="text" name="public_social" value="<?= htmlspecialchars($business['public_social'] ?? '') ?>" placeholder="Instagram: @handle, Facebook: /page">
                        </div>
                        <button type="submit" class="btn-primary">Update Public Info</button>
                    </form>
                </div>
            </div>

            <!-- Password Change Card -->
            <div class="card mt-3">
                <h2>Change Password</h2>
                <form method="post">
                    <input type="hidden" name="action" value="password">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn-primary">Change Password</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>