<?php
// auth/register.php – Redesigned to match login.php layout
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
$industries = $sub->getAllIndustries();
$industries[] = ['id' => 0, 'name' => 'Other'];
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
    $packageTier = sanitize($_POST['package'] ?? '');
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
        $extra = [
            'business_name' => $business,
            'business_reg_no' => $regNo,
            'industry_id' => $industry == 0 ? null : $industry,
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
        .split-screen {
            display: flex;
            min-height: calc(100vh - 160px);
            margin: 2rem 0;
        }
        .auth-left, .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--space-xl);
        }
        .auth-left {
            background: linear-gradient(135deg, rgba(79,195,247,0.1), rgba(255,138,61,0.05));
            border-radius: var(--radius-xl);
        }
        .auth-card {
            max-width: 500px;
            width: 100%;
        }
        .slider-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            height: 500px;
            margin: 0 auto;
        }
        .slider-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease;
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
            text-align: center;
        }
        .slider-slide.active {
            opacity: 1;
            position: relative;
        }
        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            z-index: 10;
        }
        .slider-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: var(--transition-fast);
        }
        .slider-dot.active {
            background: var(--primary);
            transform: scale(1.2);
        }
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        .strength-bar {
            height: 4px;
            background: var(--border-soft);
            border-radius: var(--radius-sm);
            margin-top: 0.25rem;
            transition: width 0.3s;
        }
        .strength-bar.weak { width: 33%; background: #ef4444; }
        .strength-bar.medium { width: 66%; background: var(--accent-orange); }
        .strength-bar.strong { width: 100%; background: var(--primary-green); }
        @media (max-width: 992px) {
            .split-screen {
                flex-direction: column;
                min-height: auto;
            }
            .auth-left, .auth-right {
                padding: var(--space-lg);
            }
            .slider-container {
                max-width: 100%;
                height: auto;
                min-height: 400px;
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="split-screen">
                <!-- Left side: registration form -->
                <div class="auth-left">
                    <div class="auth-card glass-card">
                        <div class="logo" style="text-align: center; margin-bottom: var(--space-lg);">
                            <a href="/" class="logo-link"><?= SITE_NAME ?></a>
                        </div>
                        <h1>Create Your Account</h1>
                        <p>Join LaunchLayer and start your digital journey.</p>
                        <?php if ($error): ?>
                            <div class="alert alert-error"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="post" class="auth-form">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required autofocus>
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
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="industry">Industry</label>
                                    <select id="industry" name="industry">
                                        <option value="0">Select industry (optional)</option>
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
                        <div class="auth-links">
                            <p>Already have an account? <a href="login.php">Login</a></p>
                        </div>
                    </div>
                </div>

                <!-- Right side: rotating content slider -->
                <div class="auth-right">
                    <div class="slider-container">
                        <div class="slider-slide active">
                            <i class="fas fa-rocket" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Launch Your Digital Journey</h2>
                            <p>Get a professional website, e‑commerce store, or web app tailored to your business needs.</p>
                            <ul style="text-align: left; margin-top: 1.5rem;">
                                <li><i class="fas fa-check-circle"></i> No coding required</li>
                                <li><i class="fas fa-check-circle"></i> 14-day money-back guarantee</li>
                                <li><i class="fas fa-check-circle"></i> 24/7 support</li>
                            </ul>
                        </div>
                        <div class="slider-slide">
                            <i class="fas fa-globe" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Our Services</h2>
                            <div class="services-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                                <div><i class="fas fa-code"></i> Websites</div>
                                <div><i class="fas fa-mobile-alt"></i> Web Apps</div>
                                <div><i class="fas fa-shopping-cart"></i> E-commerce</div>
                                <div><i class="fas fa-robot"></i> Automation</div>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <i class="fas fa-quote-left" style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;"></i>
                            <p>"LaunchLayer transformed our online presence. Sales increased by 40% in the first month!"</p>
                            <h4>Thabo M.</h4>
                            <small>Spaza Shop Owner</small>
                        </div>
                        <div class="slider-slide">
                            <i class="fas fa-chart-line" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Smart Dashboard Analytics</h2>
                            <p>Track visitor behaviour, sales, and performance all from one intuitive dashboard.</p>
                            <ul>
                                <li>Real-time metrics</li>
                                <li>Customer insights</li>
                                <li>Automated reports</li>
                            </ul>
                        </div>
                        <div class="slider-slide">
                            <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Secure & Compliant</h2>
                            <p>Your data is protected with SSL encryption and secure payment gateways.</p>
                            <div>✔️ POPIA compliant</div>
                            <div>✔️ PCI-DSS ready</div>
                        </div>
                        <div class="slider-slide">
                            <i class="fas fa-building" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Trusted by South African SMEs</h2>
                            <div class="industries-grid" style="display: flex; flex-wrap: wrap; gap: 0.8rem; justify-content: center;">
                                <span>Startups</span> <span>Retail</span> <span>Restaurants</span> <span>Freelancers</span> <span>Real Estate</span> <span>Education</span>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <i class="fas fa-hand-peace" style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;"></i>
                            <h2>Ready to grow your business?</h2>
                            <a href="register.php" class="btn-primary" style="margin-top: 1rem;">Get Started Today</a>
                        </div>
                        <div class="slider-dots"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
    <script>
        // Rotating slider logic (same as login)
        const slides = document.querySelectorAll('.slider-slide');
        const dotsContainer = document.querySelector('.slider-dots');
        let currentSlide = 0;
        let interval;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
            updateDots(index);
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function updateDots(index) {
            const dots = document.querySelectorAll('.slider-dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        // Create dots
        slides.forEach((_, i) => {
            const dot = document.createElement('div');
            dot.classList.add('slider-dot');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => {
                clearInterval(interval);
                currentSlide = i;
                showSlide(currentSlide);
                startAutoSlide();
            });
            dotsContainer.appendChild(dot);
        });

        function startAutoSlide() {
            interval = setInterval(nextSlide, 5000);
        }
        startAutoSlide();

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