<?php
require_once 'includes/config.php';
require_once 'includes/classes/Subscription.php';
require_once 'includes/classes/Auth.php';

$sub = new Subscription();
$industries = $sub->getAllIndustries();

// Get featured packages (first 3)
$allPackages = $sub->getAllPackages();
$featuredPackages = array_slice($allPackages, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= SITE_NAME ?> – Launch Your Business Online With Confidence</title>
    <meta name="description" content="Professional website packages for South African SMEs. From township startups to established enterprises, we build your digital presence.">
    <meta name="keywords" content="website design, South Africa, digital agency, SME, business website, LaunchLayer">
    <meta name="author" content="<?= SITE_NAME ?>">
    <link rel="canonical" href="<?= url() ?>">
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'assets/header.php'; ?>

    <main>
        <!-- Flash Messages (if any) -->
        <?= display_flash() ?>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Launch Your Business Online With Confidence</h1>
                    <p>South Africa's trusted digital partner for SMEs. Get a professional website that drives real results, from R2,999.</p>
                    <div class="hero-buttons">
                        <a href="<?= url('billing/plans.php') ?>" class="btn-primary">Get Started</a>
                        <a href="#industries" class="btn-secondary">Explore Industries</a>
                    </div>
                    <div class="stats">
                        <div class="stat-item"><h3>150+</h3><p>Websites Launched</p></div>
                        <div class="stat-item"><h3>98%</h3><p>Client Satisfaction</p></div>
                        <div class="stat-item"><h3>24h</h3><p>Support Response</p></div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="floating-card">
                        <i class="fas fa-chart-line"></i> <strong>+35%</strong> Avg. Growth
                    </div>
                    <div class="floating-card">
                        <i class="fas fa-mobile-alt"></i> Mobile-First Design
                    </div>
                </div>
            </div>
        </section>

        <!-- Industries Section -->
        <section id="industries">
            <div class="container">
                <h2 class="section-title">Built For South African Businesses</h2>
                <div class="grid-4">
                    <?php foreach ($industries as $industry): ?>
                        <div class="industry-card">
                            <i class="fas fa-building"></i>
                            <h3><?= htmlspecialchars($industry['name']) ?></h3>
                            <p><?= htmlspecialchars($industry['description']) ?></p>
                            <a href="<?= url('billing/plans.php?industry=' . $industry['id']) ?>" class="btn-outline">View Packages</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Featured Packages -->
        <section>
            <div class="container">
                <h2 class="section-title">Popular Packages</h2>
                <div class="grid-3">
                    <?php foreach ($featuredPackages as $package): ?>
                        <div class="package-card">
                            <div class="package-badge"><?= $package['tier'] ?></div>
                            <h3><?= htmlspecialchars($package['industry_name']) ?></h3>
                            <div class="price"><?= format_price($package['price']) ?></div>
                            <ul class="features-list">
                                <?php $features = json_decode($package['features'], true); ?>
                                <?php if (is_array($features)): ?>
                                    <?php foreach ($features as $key => $val): ?>
                                        <li><i class="fas fa-check-circle"></i> <?= ucfirst(str_replace('_', ' ', $key)) ?>: <?= $val ?></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                            <a href="<?= url('billing/plans.php?industry=' . $package['industry_id']) ?>" class="btn-card">Learn More</a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center">
                    <a href="<?= url('billing/plans.php') ?>" class="btn-primary">View All Packages</a>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section>
            <div class="container">
                <div class="why-us glass">
                    <div class="grid-2">
                        <div>
                            <h2 class="section-title" style="text-align:left">Why Choose Us</h2>
                            <ul class="features-list">
                                <li><i class="fas fa-check-circle"></i> Mobile-first websites that load in seconds</li>
                                <li><i class="fas fa-check-circle"></i> SEO ready with local South African keywords</li>
                                <li><i class="fas fa-check-circle"></i> WhatsApp integration for instant customer connection</li>
                                <li><i class="fas fa-check-circle"></i> Fast delivery – launch in 2 weeks or less</li>
                                <li><i class="fas fa-check-circle"></i> Modern UI/UX that converts visitors to customers</li>
                                <li><i class="fas fa-check-circle"></i> Built specifically for SA SMEs and townships</li>
                            </ul>
                        </div>
                        <div>
                            <img src="https://placehold.co/600x400/7bc5f5/white?text=Modern+Design" alt="Why choose us illustration" style="width:100%; border-radius:1.5rem;">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section>
            <div class="container">
                <h2 class="section-title">How We Work</h2>
                <div class="process-steps">
                    <div class="step"><div class="step-number">1</div><h3>Choose Industry</h3><p>Select your business type</p></div>
                    <div class="step"><div class="step-number">2</div><h3>Select Package</h3><p>Pick the right tier</p></div>
                    <div class="step"><div class="step-number">3</div><h3>We Build</h3><p>Our experts craft your site</p></div>
                    <div class="step"><div class="step-number">4</div><h3>You Launch</h3><p>Go live & grow online</p></div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section>
            <div class="container">
                <h2 class="section-title">What Our Clients Say</h2>
                <div class="testimonial-slider">
                    <div class="testimonial-track" id="testimonialTrack">
                        <div class="testimonial-card glass">
                            <i class="fas fa-star" style="color:#ff9a3c;"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <p>"LaunchLayer transformed our online presence. Sales increased by 40% in the first month!"</p>
                            <h4>Thabo M.</h4>
                            <small>Spaza Shop Owner</small>
                        </div>
                        <div class="testimonial-card glass">
                            <i class="fas fa-star" style="color:#ff9a3c;"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <p>"Professional, fast, and truly understands local business needs. Highly recommended."</p>
                            <h4>Lerato K.</h4>
                            <small>Restaurant Owner</small>
                        </div>
                        <div class="testimonial-card glass">
                            <i class="fas fa-star" style="color:#ff9a3c;"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <p>"Our new website attracts more clients than ever. The automation tools are a game-changer."</p>
                            <h4>Siya N.</h4>
                            <small>Real Estate Agent</small>
                        </div>
                    </div>
                    <div class="slider-nav">
                        <button id="prevBtn"><i class="fas fa-chevron-left"></i></button>
                        <button id="nextBtn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section>
            <div class="container">
                <div class="cta">
                    <h2>Your Business Deserves a Professional Website</h2>
                    <a href="<?= url('billing/plans.php') ?>" class="btn-primary" style="margin-top:1rem; display:inline-block;">Start Your Project</a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'assets/footer.php'; ?>

    <?= js('main.js') ?>
    <?= js('billing.js') ?>
</body>
</html>