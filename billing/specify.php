<?php
// billing/specify.php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->requireLogin(); // must be logged in

// If no cart, redirect to cart
if (empty($_SESSION['cart'])) {
    set_flash('error', 'Your cart is empty. Please add a package first.');
    redirect('/billing/cart.php');
}

// Initialize session storage for specs if not exists
if (!isset($_SESSION['specs'])) {
    $_SESSION['specs'] = [];
}

// Get current step from GET, default 1
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
if ($step < 1) $step = 1;
if ($step > 5) $step = 5;

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request.');
        redirect('/billing/specify.php?step=' . $step);
    }

    // Determine which step we're saving
    $action = $_POST['action'] ?? '';

    // Step 1: Business Identity
    if ($action === 'step1') {
        $_SESSION['specs']['business_name'] = sanitize($_POST['business_name'] ?? '');
        $_SESSION['specs']['slogan'] = sanitize($_POST['slogan'] ?? '');
        // Logo upload would be handled later; we'll just store a placeholder
        $_SESSION['specs']['logo_description'] = sanitize($_POST['logo_description'] ?? '');
        $_SESSION['specs']['logo_file'] = $_FILES['logo'] ?? null; // not stored yet
        $step = 2;
        redirect('/billing/specify.php?step=' . $step);
    }

    // Step 2: Design Preferences
    if ($action === 'step2') {
        $_SESSION['specs']['primary_color'] = sanitize($_POST['primary_color'] ?? '#1DBF73');
        $_SESSION['specs']['secondary_color'] = sanitize($_POST['secondary_color'] ?? '#ffffff');
        $_SESSION['specs']['accent_color'] = sanitize($_POST['accent_color'] ?? '#ff8c42');
        $_SESSION['specs']['font_preference'] = sanitize($_POST['font_preference'] ?? 'Modern');
        $_SESSION['specs']['layout_style'] = sanitize($_POST['layout_style'] ?? 'Minimal');
        $step = 3;
        redirect('/billing/specify.php?step=' . $step);
    }

    // Step 3: Content Planning
    if ($action === 'step3') {
        // This could be a free‑form description or structured pages
        $_SESSION['specs']['pages'] = isset($_POST['pages']) ? $_POST['pages'] : [];
        if (is_array($_SESSION['specs']['pages'])) {
            $_SESSION['specs']['pages'] = array_map('sanitize', $_SESSION['specs']['pages']);
        }
        $_SESSION['specs']['content_notes'] = sanitize($_POST['content_notes'] ?? '');
        $_SESSION['specs']['examples'] = sanitize($_POST['examples'] ?? '');
        $step = 4;
        redirect('/billing/specify.php?step=' . $step);
    }

    // Step 4: Additional Features
    if ($action === 'step4') {
        $_SESSION['specs']['features'] = isset($_POST['features']) ? $_POST['features'] : [];
        if (is_array($_SESSION['specs']['features'])) {
            $_SESSION['specs']['features'] = array_map('sanitize', $_SESSION['specs']['features']);
        }
        $_SESSION['specs']['custom_requirements'] = sanitize($_POST['custom_requirements'] ?? '');
        $step = 5;
        redirect('/billing/specify.php?step=' . $step);
    }

    // Step 5: Confirmation & Save
    if ($action === 'step5') {
        // Final validation (optional)
        $_SESSION['specs']['confirmed'] = true;
        // Proceed to checkout
        redirect('/billing/checkout.php');
    }
}

// Load existing data (if any)
$specs = $_SESSION['specs'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Website Specifications – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <style>
        .wizard-steps {
            display: flex;
            justify-content: space-between;
            margin: var(--space-lg) 0;
            flex-wrap: wrap;
            gap: var(--space-sm);
        }
        .step-indicator {
            flex: 1;
            text-align: center;
            padding: var(--space-sm);
            background: var(--bg-white);
            border-radius: var(--radius-md);
            color: var(--text-muted);
            transition: all var(--transition-fast);
        }
        .step-indicator.active {
            background: var(--primary-green);
            color: white;
        }
        .step-indicator.completed {
            background: var(--primary-green-light);
            color: white;
        }
        .step-content {
            display: none;
        }
        .step-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-group.color-input {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }
        .form-group.color-input input[type="color"] {
            width: 50px;
            height: 40px;
            padding: 0;
            border: none;
            background: transparent;
        }
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-sm);
            margin-top: var(--space-xs);
        }
        .checkbox-group label {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            background: var(--bg-white);
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            border: 1px solid var(--border-soft);
            cursor: pointer;
        }
        .checkbox-group input {
            width: auto;
            margin-right: 0.25rem;
        }
        .step-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: var(--space-xl);
        }
        .btn-outline-secondary {
            background: transparent;
            border: 1px solid var(--border-soft);
            color: var(--text-dark);
        }
        .btn-outline-secondary:hover {
            border-color: var(--primary-green);
            color: var(--primary-green);
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Website Specifications</h1>
            <p>Please provide details about your website. This helps us understand your needs and build exactly what you want.</p>

            <!-- Step indicators -->
            <div class="wizard-steps">
                <div class="step-indicator <?= $step >= 1 ? ($step > 1 ? 'completed' : 'active') : '' ?>">1. Business Identity</div>
                <div class="step-indicator <?= $step >= 2 ? ($step > 2 ? 'completed' : 'active') : '' ?>">2. Design Preferences</div>
                <div class="step-indicator <?= $step >= 3 ? ($step > 3 ? 'completed' : 'active') : '' ?>">3. Content Planning</div>
                <div class="step-indicator <?= $step >= 4 ? ($step > 4 ? 'completed' : 'active') : '' ?>">4. Additional Features</div>
                <div class="step-indicator <?= $step >= 5 ? 'active' : '' ?>">5. Confirmation</div>
            </div>

            <!-- Step 1: Business Identity -->
            <div id="step1" class="step-content <?= $step == 1 ? 'active' : '' ?>">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="step1">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Business/Website Name *</label>
                        <input type="text" name="business_name" value="<?= htmlspecialchars($specs['business_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Slogan / Tagline</label>
                        <input type="text" name="slogan" value="<?= htmlspecialchars($specs['slogan'] ?? '') ?>" placeholder="e.g., 'Innovative Solutions for Modern Business'">
                    </div>
                    <div class="form-group">
                        <label>Logo (upload or describe)</label>
                        <input type="file" name="logo" accept="image/*">
                        <textarea name="logo_description" rows="2" placeholder="If you don't have a logo, describe what you'd like: style, colors, etc."><?= htmlspecialchars($specs['logo_description'] ?? '') ?></textarea>
                    </div>
                    <div class="step-buttons">
                        <button type="submit" class="btn-primary">Next Step →</button>
                    </div>
                </form>
            </div>

            <!-- Step 2: Design Preferences -->
            <div id="step2" class="step-content <?= $step == 2 ? 'active' : '' ?>">
                <form method="post">
                    <input type="hidden" name="action" value="step2">
                    <?= csrf_field() ?>
                    <div class="form-group color-input">
                        <label>Primary Color</label>
                        <input type="color" name="primary_color" value="<?= htmlspecialchars($specs['primary_color'] ?? '#1DBF73') ?>">
                        <span class="color-preview"></span>
                    </div>
                    <div class="form-group color-input">
                        <label>Secondary Color</label>
                        <input type="color" name="secondary_color" value="<?= htmlspecialchars($specs['secondary_color'] ?? '#ffffff') ?>">
                    </div>
                    <div class="form-group color-input">
                        <label>Accent Color</label>
                        <input type="color" name="accent_color" value="<?= htmlspecialchars($specs['accent_color'] ?? '#ff8c42') ?>">
                    </div>
                    <div class="form-group">
                        <label>Font Preference</label>
                        <select name="font_preference">
                            <option value="Modern" <?= ($specs['font_preference'] ?? '') == 'Modern' ? 'selected' : '' ?>>Modern (Inter, Poppins)</option>
                            <option value="Classic" <?= ($specs['font_preference'] ?? '') == 'Classic' ? 'selected' : '' ?>>Classic (Georgia, Times)</option>
                            <option value="Minimal" <?= ($specs['font_preference'] ?? '') == 'Minimal' ? 'selected' : '' ?>>Minimal (Helvetica, Arial)</option>
                            <option value="Creative" <?= ($specs['font_preference'] ?? '') == 'Creative' ? 'selected' : '' ?>>Creative (custom)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Layout Style</label>
                        <select name="layout_style">
                            <option value="Minimal" <?= ($specs['layout_style'] ?? '') == 'Minimal' ? 'selected' : '' ?>>Minimal</option>
                            <option value="Corporate" <?= ($specs['layout_style'] ?? '') == 'Corporate' ? 'selected' : '' ?>>Corporate</option>
                            <option value="Modern" <?= ($specs['layout_style'] ?? '') == 'Modern' ? 'selected' : '' ?>>Modern</option>
                            <option value="Bold" <?= ($specs['layout_style'] ?? '') == 'Bold' ? 'selected' : '' ?>>Bold</option>
                        </select>
                    </div>
                    <div class="step-buttons">
                        <a href="?step=1" class="btn-outline-secondary">← Previous</a>
                        <button type="submit" class="btn-primary">Next Step →</button>
                    </div>
                </form>
            </div>

            <!-- Step 3: Content Planning -->
            <div id="step3" class="step-content <?= $step == 3 ? 'active' : '' ?>">
                <form method="post">
                    <input type="hidden" name="action" value="step3">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Pages you need (select all that apply)</label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="pages[]" value="Home" <?= in_array('Home', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Home</label>
                            <label><input type="checkbox" name="pages[]" value="About" <?= in_array('About', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> About</label>
                            <label><input type="checkbox" name="pages[]" value="Services" <?= in_array('Services', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Services</label>
                            <label><input type="checkbox" name="pages[]" value="Products" <?= in_array('Products', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Products</label>
                            <label><input type="checkbox" name="pages[]" value="Blog" <?= in_array('Blog', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Blog</label>
                            <label><input type="checkbox" name="pages[]" value="Contact" <?= in_array('Contact', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Contact</label>
                            <label><input type="checkbox" name="pages[]" value="Portfolio" <?= in_array('Portfolio', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Portfolio</label>
                            <label><input type="checkbox" name="pages[]" value="Other" <?= in_array('Other', (array)($specs['pages'] ?? [])) ? 'checked' : '' ?>> Other</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Content notes / key messages</label>
                        <textarea name="content_notes" rows="4" placeholder="What should your website say? Write a brief description of your business, products, services, etc."><?= htmlspecialchars($specs['content_notes'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Examples of websites you like (URLs)</label>
                        <input type="text" name="examples" value="<?= htmlspecialchars($specs['examples'] ?? '') ?>" placeholder="https://example.com, https://another.com">
                    </div>
                    <div class="step-buttons">
                        <a href="?step=2" class="btn-outline-secondary">← Previous</a>
                        <button type="submit" class="btn-primary">Next Step →</button>
                    </div>
                </form>
            </div>

            <!-- Step 4: Additional Features -->
            <div id="step4" class="step-content <?= $step == 4 ? 'active' : '' ?>">
                <form method="post">
                    <input type="hidden" name="action" value="step4">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Additional Features (select any that apply)</label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="features[]" value="WhatsApp Integration" <?= in_array('WhatsApp Integration', (array)($specs['features'] ?? [])) ? 'checked' : '' ?>> WhatsApp Integration</label>
                            <label><input type="checkbox" name="features[]" value="Booking System" <?= in_array('Booking System', (array)($specs['features'] ?? [])) ? 'checked' : '' ?>> Booking System</label>
                            <label><input type="checkbox" name="features[]" value="E‑commerce" <?= in_array('E‑commerce', (array)($specs['features'] ?? [])) ? 'checked' : '' ?>> E‑commerce</label>
                            <label><input type="checkbox" name="features[]" value="SEO Tools" <?= in_array('SEO Tools', (array)($specs['features'] ?? [])) ? 'checked' : '' ?>> SEO Tools</label>
                            <label><input type="checkbox" name="features[]" value="Analytics Dashboard" <?= in_array('Analytics Dashboard', (array)($specs['features'] ?? [])) ? 'checked' : '' ?>> Analytics Dashboard</label>
                            <label><input type="checkbox" name="features[]" value="Multi‑language" <?= in_array('Multi‑language', (array)($specs['features'] ?? [])) ? 'checked' : '' ?>> Multi‑language</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Any other custom requirements?</label>
                        <textarea name="custom_requirements" rows="4" placeholder="Let us know anything else we should consider."><?= htmlspecialchars($specs['custom_requirements'] ?? '') ?></textarea>
                    </div>
                    <div class="step-buttons">
                        <a href="?step=3" class="btn-outline-secondary">← Previous</a>
                        <button type="submit" class="btn-primary">Review & Submit →</button>
                    </div>
                </form>
            </div>

            <!-- Step 5: Confirmation -->
            <div id="step5" class="step-content <?= $step == 5 ? 'active' : '' ?>">
                <div class="card">
                    <h2>Review Your Specifications</h2>
                    <div class="specs-summary">
                        <h3>Business Identity</h3>
                        <p><strong>Business Name:</strong> <?= htmlspecialchars($specs['business_name'] ?? '—') ?></p>
                        <p><strong>Slogan:</strong> <?= htmlspecialchars($specs['slogan'] ?? '—') ?></p>
                        <p><strong>Logo:</strong> <?= !empty($specs['logo_file']['name']) ? 'Uploaded' : ($specs['logo_description'] ? 'Description given' : 'Not provided') ?></p>
                        <h3>Design Preferences</h3>
                        <p><strong>Primary Color:</strong> <span style="display:inline-block; width:20px; height:20px; background:<?= htmlspecialchars($specs['primary_color'] ?? '#1DBF73') ?>; border:1px solid #ccc;"></span> <?= htmlspecialchars($specs['primary_color'] ?? '#1DBF73') ?></p>
                        <p><strong>Font:</strong> <?= htmlspecialchars($specs['font_preference'] ?? '—') ?></p>
                        <p><strong>Layout:</strong> <?= htmlspecialchars($specs['layout_style'] ?? '—') ?></p>
                        <h3>Content Planning</h3>
                        <p><strong>Pages:</strong> <?= implode(', ', (array)($specs['pages'] ?? [])) ?: '—' ?></p>
                        <p><strong>Content Notes:</strong> <?= nl2br(htmlspecialchars($specs['content_notes'] ?? '—')) ?></p>
                        <p><strong>Examples:</strong> <?= htmlspecialchars($specs['examples'] ?? '—') ?></p>
                        <h3>Additional Features</h3>
                        <p><strong>Selected:</strong> <?= implode(', ', (array)($specs['features'] ?? [])) ?: '—' ?></p>
                        <p><strong>Custom Requirements:</strong> <?= nl2br(htmlspecialchars($specs['custom_requirements'] ?? '—')) ?></p>
                    </div>
                    <form method="post">
                        <input type="hidden" name="action" value="step5">
                        <?= csrf_field() ?>
                        <div class="step-buttons">
                            <a href="?step=4" class="btn-outline-secondary">← Edit</a>
                            <button type="submit" class="btn-primary">Confirm & Proceed to Checkout</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>