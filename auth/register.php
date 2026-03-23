<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$sub = new Subscription();

if ($auth->isLoggedIn()) {
    if ($auth->isAdmin()) redirect('/admin/index.php');
    else redirect('/app/dashboard.php');
}

$error = get_flash('error');
$industries = $sub->getAllIndustries();  // all existing industries

// Add "Other" option at the end
$industries[] = ['id' => 0, 'name' => 'Other', 'description' => 'Industry not listed'];

// Define packages (Basic, Standard, Pro) – these are the only tiers we offer
$packageTiers = ['Basic', 'Standard', 'Pro'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('/auth/register.php');
    }

    $name = sanitize($_POST['name'] ?? '');
    $business = sanitize($_POST['business_name'] ?? '');
    $regNo = sanitize($_POST['business_reg_no'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $industry = (int)($_POST['industry'] ?? 0);
    $packageTier = $_POST['package'] ?? ''; // e.g., 'Basic', 'Standard', 'Pro'
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);

    if (!$terms) {
        set_flash('error', 'You must agree to the Terms & Conditions.');
        redirect('/auth/register.php');
    }

    if (empty($name) || empty($email) || empty($password) || empty($packageTier)) {
        set_flash('error', 'All required fields must be filled.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Invalid email format.');
    } elseif (strlen($password) < 6) {
        set_flash('error', 'Password must be at least 6 characters.');
    } elseif ($password !== $confirm) {
        set_flash('error', 'Passwords do not match.');
    } else {
        // For package, we need to find a package ID (or just store the tier name). 
        // The original `Auth::register` expects a `package_id` (foreign key to `pricing_packages`).
        // Since we only have tiers, we'll either store the tier name in a separate column or find the ID.
        // To keep simple, let's store the package tier name directly (we'll need to add a column).
        // But for consistency, we'll find the package ID for the given tier (any industry, maybe the first package of that tier?).
        // However, the user hasn't selected an industry yet – so we can't associate a specific package.
        // Better approach: store the selected package tier and later assign a package when they buy.
        // Let's add a `package_tier` column to users (or just ignore the package for now and let them choose later).
        // I'll assume we store package tier as a string for now and later handle in the dashboard.
        // But the `Auth::register` method currently doesn't have a field for `package_tier`. We'll add it.

        // We'll extend the extra array with the new fields.
        $extra = [
            'business_name' => $business,
            'business_reg_no' => $regNo,
            'industry_id' => $industry == 0 ? null : $industry, // null for "Other"
            'package_tier' => $packageTier
        ];
        $userId = $auth->register($name, $email, $password, 'customer', $extra);
        if ($userId) {
            $auth->login($email, $password);
            set_flash('success', 'Registration successful! Welcome.');
            redirect('/app/dashboard.php');
        } else {
            set_flash('error', 'Email already registered. Please login.');
        }
    }
    redirect('/auth/register.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    /* Register Page Enhancements */
    .split-screen {
        gap: var(--space-xl);
    }
    .auth-left, .auth-right {
        transition: all var(--transition-fast);
    }
    .auth-left {
        background: linear-gradient(135deg, rgba(29,191,115,0.05), rgba(255,140,66,0.03));
        backdrop-filter: blur(2px);
    }
    .register-card {
        max-width: 540px;
        width: 100%;
        margin: 0 auto;
    }
    .register-card h2 {
        font-size: 1.75rem;
        margin-bottom: var(--space-sm);
    }
    .register-card > p {
        text-align: center;
        margin-bottom: var(--space-lg);
    }
    .auth-form .form-group {
        margin-bottom: var(--space-md);
    }
    .auth-form input,
    .auth-form select,
    .auth-form textarea {
        background: rgba(255,255,255,0.9);
        border: 1px solid var(--border-soft);
        transition: all 0.2s;
    }
    .auth-form input:focus,
    .auth-form select:focus,
    .auth-form textarea:focus {
        border-color: var(--primary-green);
        box-shadow: 0 0 0 3px rgba(29,191,115,0.1);
        background: white;
    }
    /* Password strength meter */
    .password-strength {
        font-size: 0.7rem;
        margin-top: 0.25rem;
        color: var(--text-muted);
    }
    .strength-bar {
        height: 3px;
        background: var(--border-soft);
        border-radius: var(--radius-sm);
        margin-top: 0.25rem;
        transition: width 0.2s, background 0.2s;
    }
    .strength-bar.weak {
        width: 33%;
        background: #ef4444;
    }
    .strength-bar.medium {
        width: 66%;
        background: var(--accent-orange);
    }
    .strength-bar.strong {
        width: 100%;
        background: var(--primary-green);
    }
    /* Checkbox */
    .auth-form .checkbox {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: var(--space-md) 0;
    }
    .auth-form .checkbox input {
        width: auto;
        margin: 0;
    }
    /* Buttons */
    .btn-block {
        width: 100%;
        margin-top: var(--space-sm);
    }
    /* Promo cards */
    .promo-cards {
        display: flex;
        gap: var(--space-md);
        overflow-x: auto;
        padding: var(--space-sm) 0;
        scrollbar-width: thin;
    }
    .promo-card {
        min-width: 180px;
        background: rgba(255,255,255,0.9);
        border-radius: var(--radius-md);
        padding: var(--space-md);
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: default;
    }
    .promo-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }
    .promo-card i {
        font-size: 1.5rem;
        color: var(--primary-green);
        margin-bottom: var(--space-xs);
    }
    .promo-card h4 {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    .promo-card p {
        font-size: 0.8rem;
        margin-bottom: 0;
    }
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .split-screen {
            gap: var(--space-lg);
        }
        .auth-left, .auth-right {
            padding: var(--space-lg);
        }
    }
    @media (max-width: 768px) {
        .split-screen {
            flex-direction: column;
        }
        .auth-left {
            margin-bottom: var(--space-lg);
        }
        .register-card {
            max-width: 100%;
        }
        .promo-cards {
            flex-wrap: wrap;
            justify-content: center;
        }
        .promo-card {
            min-width: 150px;
        }
    }
</style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="split-screen">
                <!-- Left: marketing content -->
                <div class="auth-left">
                    <div class="register-card">
                        <h1>Launch Your Website Today</h1>
                        <p>Join hundreds of South African businesses that have launched their digital presence with LaunchLayer.</p>
                        <ul class="benefits" style="list-style: none; margin: var(--space-lg) 0;">
                            <li><i class="fas fa-check-circle" style="color: var(--primary-green);"></i> Professional website in 2 weeks</li>
                            <li><i class="fas fa-check-circle" style="color: var(--primary-green);"></i> Choose from tailored packages</li>
                            <li><i class="fas fa-check-circle" style="color: var(--primary-green);"></i> 24/7 local support</li>
                            <li><i class="fas fa-check-circle" style="color: var(--primary-green);"></i> No hidden fees – transparent pricing</li>
                        </ul>
                        <div class="dashboard-preview" style="background: var(--bg-white); border-radius: var(--radius-md); padding: var(--space-md); text-align: center;">
                            <i class="fas fa-chart-simple" style="font-size: 3rem; color: var(--primary-green);"></i>
                            <p>Track your website performance</p>
                        </div>
                    </div>
                </div>

                <!-- Right: registration form -->
                <div class="auth-right">
                    <div class="register-card glass-card">
                        <h2>Create Your Account</h2>
                        <p>Already have an account? <a href="login.php">Log in</a></p>
                        <?php if ($error): ?>
                            <div class="alert alert-error"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="post" id="registerForm" class="auth-form">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="business_name">Business Name</label>
                                <input type="text" id="business_name" name="business_name">
                            </div>
                            <div class="form-group">
                                <label for="business_reg_no">Registered Business No.</label>
                                <input type="text" id="business_reg_no" name="business_reg_no">
                            </div>
                            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                                <div class="form-group">
                                    <label for="email">Registered Email *</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="industry">Industry</label>
                                    <select id="industry" name="industry">
                                        <option value="0">Select your industry (optional)</option>
                                        <?php foreach ($industries as $ind): ?>
                                            <option value="<?= $ind['id'] ?>"><?= htmlspecialchars($ind['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="package">Package *</label>
                                <select id="package" name="package" required>
                                    <option value="">Select a package</option>
                                    <?php foreach ($packageTiers as $tier): ?>
                                        <option value="<?= $tier ?>"><?= $tier ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="password">Password *</label>
                                <input type="password" id="password" name="password" required>
                                <div id="passwordStrength" class="password-strength"></div>
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password *</label>
                                <input type="password" id="confirm_password" name="confirm_password" required>
                            </div>
                            <div class="form-group checkbox">
                                <label>
                                    <input type="checkbox" name="terms" required> I agree to the <a href="/pages/terms.php" target="_blank">Terms & Conditions</a> and <a href="/pages/privacy.php" target="_blank">Privacy Policy</a>.
                                </label>
                            </div>
                            <button type="submit" class="btn-primary btn-block">Create Account</button>
                        </form>

                        <div class="promo-cards">
                            <div class="promo-card">
                                <i class="fas fa-tag" style="color: var(--primary-green);"></i>
                                <h4>Starter from R2,999</h4>
                                <p>Perfect for new businesses.</p>
                            </div>
                            <div class="promo-card">
                                <i class="fas fa-chart-line" style="color: var(--primary-green);"></i>
                                <h4>Analytics Dashboard</h4>
                                <p>Track your growth in real time.</p>
                            </div>
                            <div class="promo-card">
                                <i class="fab fa-whatsapp" style="color: var(--primary-green);"></i>
                                <h4>WhatsApp Support</h4>
                                <p>Get help instantly.</p>
                            </div>
                            <div class="promo-card">
                                <i class="fas fa-shield-alt" style="color: var(--primary-green);"></i>
                                <h4>Secure Payments</h4>
                                <p>PayFast integration.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
    <script>
        // Password strength meter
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

        // Real-time validation for password confirmation
        const confirmInput = document.getElementById('confirm_password');
        function validateConfirm() {
            if (confirmInput.value !== passwordInput.value) {
                confirmInput.setCustomValidity('Passwords do not match');
            } else {
                confirmInput.setCustomValidity('');
            }
        }
        passwordInput.addEventListener('change', validateConfirm);
        confirmInput.addEventListener('input', validateConfirm);
    </script>
</body>
</html>