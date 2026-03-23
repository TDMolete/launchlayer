<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();

if ($auth->isLoggedIn()) {
    if ($auth->isAdmin()) redirect('/admin/index.php');
    else redirect('/app/dashboard.php');
}

$error = get_flash('error');
$success = get_flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('/auth/login.php');
    }

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (empty($email) || empty($password)) {
        set_flash('error', 'Please enter email and password.');
        redirect('/auth/login.php');
    }

    if ($auth->login($email, $password, $remember)) {
        if ($auth->isAdmin()) redirect('/admin/index.php');
        else redirect('/app/dashboard.php');
    } else {
        set_flash('error', 'Invalid email or password.');
        redirect('/auth/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Split screen container */
        .split-screen {
            display: flex;
            min-height: calc(100vh - 160px); /* account for header + footer */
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
            max-width: 480px;
            width: 100%;
        }
        .social-buttons {
            display: flex;
            gap: var(--space-sm);
            margin-top: var(--space-lg);
        }
        .social-btn {
            flex: 1;
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-full);
            padding: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: var(--white);
            transition: var(--transition-fast);
            text-decoration: none;
        }
        .social-btn:hover {
            background: rgba(255,255,255,0.2);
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
                <!-- Left side: login form -->
                <div class="auth-left">
                    <div class="auth-card glass-card">
                        <div class="logo" style="text-align: center; margin-bottom: var(--space-lg);">
                            <a href="/" class="logo-link"><?= SITE_NAME ?></a>
                        </div>
                        <h1>Welcome Back</h1>
                        <p>Sign in to your account to continue.</p>
                        <?php if ($error): ?>
                            <div class="alert alert-error"><?= $error ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>
                        <form method="post" class="auth-form">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                                <input type="email" id="email" name="email" required autofocus>
                            </div>
                            <div class="form-group">
                                <label for="password"><i class="fas fa-lock"></i> Password</label>
                                <input type="password" id="password" name="password" required>
                                <a href="forgot-password.php" class="forgot-link" style="font-size: 0.8rem; float: right;">Forgot password?</a>
                            </div>
                            <div class="form-group checkbox">
                                <label>
                                    <input type="checkbox" name="remember"> Remember me
                                </label>
                            </div>
                            <button type="submit" class="btn-primary btn-block">Login</button>
                        </form>
                        <div class="social-buttons">
                            <a href="#" class="social-btn"><i class="fab fa-google"></i> Google</a>
                            <a href="#" class="social-btn"><i class="fab fa-facebook"></i> Facebook</a>
                        </div>
                        <div class="auth-links">
                            <p>Don't have an account? <a href="register.php">Register</a></p>
                        </div>
                    </div>
                </div>

                <!-- Right side: rotating content slider -->
                <div class="auth-right">
                    <div class="slider-container">
                        <!-- Slide 1: Platform Overview -->
                        <div class="slider-slide active">
                            <i class="fas fa-rocket" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Launch Your Digital Journey</h2>
                            <p>Get a professional website, e-commerce store, or web app tailored to your business needs.</p>
                            <ul style="text-align: left; margin-top: 1.5rem;">
                                <li><i class="fas fa-check-circle"></i> No coding required</li>
                                <li><i class="fas fa-check-circle"></i> 14-day money-back guarantee</li>
                                <li><i class="fas fa-check-circle"></i> 24/7 support</li>
                            </ul>
                        </div>
                        <!-- Slide 2: Services Promotion -->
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
                        <!-- Slide 3: Client Success -->
                        <div class="slider-slide">
                            <i class="fas fa-quote-left" style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;"></i>
                            <p>"LaunchLayer transformed our online presence. Sales increased by 40% in the first month!"</p>
                            <h4>Thabo M.</h4>
                            <small>Spaza Shop Owner</small>
                        </div>
                        <!-- Slide 4: Feature Highlight -->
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
                        <!-- Slide 5: Security Assurance -->
                        <div class="slider-slide">
                            <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Secure & Compliant</h2>
                            <p>Your data is protected with SSL encryption and secure payment gateways.</p>
                            <div>✔️ POPIA compliant</div>
                            <div>✔️ PCI-DSS ready</div>
                        </div>
                        <!-- Slide 6: Industry Coverage -->
                        <div class="slider-slide">
                            <i class="fas fa-building" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                            <h2>Trusted by South African SMEs</h2>
                            <div class="industries-grid" style="display: flex; flex-wrap: wrap; gap: 0.8rem; justify-content: center;">
                                <span>Startups</span> <span>Retail</span> <span>Restaurants</span> <span>Freelancers</span> <span>Real Estate</span> <span>Education</span>
                            </div>
                        </div>
                        <!-- Slide 7: Promotional CTA -->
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
        // Rotating slider logic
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
    </script>
</body>
</html>