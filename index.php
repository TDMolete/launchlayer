<?php
// index.php - LaunchLayer Digital Homepage
require_once 'includes/config.php';
require_once 'includes/classes/Subscription.php';

$sub = new Subscription();
$industries = $sub->getAllIndustries(); // For "Who We Serve" section

// Sample portfolio items (in production, fetch from DB)
$portfolio = [
    ['title' => 'Fashion Store', 'category' => 'ecommerce', 'image' => 'assets/images/portfolio/fashion.jpg'],
    ['title' => 'Restaurant Booking', 'category' => 'webapp', 'image' => 'assets/images/portfolio/restaurant.jpg'],
    ['title' => 'Real Estate Portal', 'category' => 'websites', 'image' => 'assets/images/portfolio/realestate.jpg'],
    ['title' => 'Logistics Dashboard', 'category' => 'webapp', 'image' => 'assets/images/portfolio/logistics.jpg'],
    ['title' => 'Spa & Wellness', 'category' => 'websites', 'image' => 'assets/images/portfolio/spa.jpg'],
    ['title' => 'E-commerce Store', 'category' => 'ecommerce', 'image' => 'assets/images/portfolio/ecommerce.jpg'],
];

$testimonials = [
    ['name' => 'Thabo M.', 'business' => 'Spaza Shop', 'text' => 'LaunchLayer transformed our online presence. Sales increased by 40%!', 'rating' => 5],
    ['name' => 'Lerato K.', 'business' => 'Restaurant Owner', 'text' => 'Professional, fast, and truly understands local business needs.', 'rating' => 5],
    ['name' => 'Siya N.', 'business' => 'Real Estate Agent', 'text' => 'The automation tools are a game-changer. Highly recommend!', 'rating' => 5],
];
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
    <meta property="og:title" content="<?= SITE_NAME ?>">
    <meta property="og:description" content="Launch your business online with custom website packages tailored for South African SMEs.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= url() ?>">
    <meta property="og:image" content="<?= asset('images/og-image.jpg') ?>">
    <link rel="canonical" href="<?= url() ?>">
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Additional homepage-specific overrides (if needed) */
        /* The main CSS already covers everything; this block is empty */
    </style>
</head>
<body>
    <?php include 'assets/header.php'; ?>

    <main>
        <!-- 1️⃣ HERO SECTION -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Launch Your Business Online With Confidence</h1>
                    <p>South Africa's trusted digital partner for SMEs. Get a professional website that drives real results, from R2,999.</p>
                    <div class="hero-buttons">
                        <a href="#pricing" class="btn-primary">Get Started</a>
                        <a href="#pricing" class="btn-secondary">View Pricing</a>
                    </div>
                    <div class="stats">
                        <div class="stat-item"><h3>150+</h3><p>Websites Launched</p></div>
                        <div class="stat-item"><h3>98%</h3><p>Client Satisfaction</p></div>
                        <div class="stat-item"><h3>24h</h3><p>Support Response</p></div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="floating-card"><i class="fas fa-chart-line"></i> +35% Avg. Growth</div>
                    <div class="floating-card"><i class="fas fa-mobile-alt"></i> Mobile-First Design</div>
                    <div class="floating-card"><i class="fas fa-shield-alt"></i> Secure Payments</div>
                </div>
                <div class="scroll-indicator"><i class="fas fa-chevron-down"></i></div>
            </div>
        </section>

        <!-- 2️⃣ CORE SERVICES OVERVIEW -->
        <section>
            <div class="container">
                <h2 class="section-title">Our Core Services</h2>
                <div class="grid-4">
                    <div class="card"><i class="fas fa-code"></i><h3>Web App Development</h3><p>Custom web applications tailored to your business needs.</p><a href="pages/learn.php" class="btn-outline">Learn More</a></div>
                    <div class="card"><i class="fas fa-globe"></i><h3>Business Websites</h3><p>Professional websites that convert visitors to customers.</p><a href="pages/learn.php" class="btn-outline">Learn More</a></div>
                    <div class="card"><i class="fas fa-shopping-cart"></i><h3>E-commerce Systems</h3><p>Online stores with secure payments and inventory management.</p><a href="pages/learn.php" class="btn-outline">Learn More</a></div>
                    <div class="card"><i class="fas fa-credit-card"></i><h3>Payment Gateway Integration</h3><p>Seamless integration with PayFast and other South African payment gateways.</p><a href="pages/learn.php" class="btn-outline">Learn More</a></div>
                    <div class="card"><i class="fas fa-chart-line"></i><h3>Automation & Dashboards</h3><p>Smart dashboards to monitor business performance and automate workflows.</p><a href="pages/learn.php" class="btn-outline">Learn More</a></div>
                    <div class="card"><i class="fas fa-headset"></i><h3>Maintenance & Support</h3><p>24/7 support and regular updates to keep your site running smoothly.</p><a href="pages/learn.php" class="btn-outline">Learn More</a></div>
                </div>
            </div>
        </section>

        <!-- 3️⃣ HOW IT WORKS -->
        <section>
            <div class="container">
                <h2 class="section-title">How We Work</h2>
                <div class="process-steps">
                    <div class="step"><div class="step-number">1</div><h3>Consultation</h3><p>We discuss your goals and requirements.</p></div>
                    <div class="step"><div class="step-number">2</div><h3>Planning & Design</h3><p>Our experts create wireframes and design mockups.</p></div>
                    <div class="step"><div class="step-number">3</div><h3>Development & Testing</h3><p>We build and rigorously test your website.</p></div>
                    <div class="step"><div class="step-number">4</div><h3>Launch & Support</h3><p>Your site goes live, and we provide ongoing support.</p></div>
                </div>
            </div>
        </section>

        <!-- 4️⃣ PRICING & PACKAGES (with toggle) -->
        <section id="pricing">
            <div class="container">
                <h2 class="section-title">Choose Your Package</h2>
                <div class="pricing-toggle">
                    <button class="toggle-btn active" data-plan="onceoff">Once-off</button>
                    <button class="toggle-btn" data-plan="monthly">Monthly</button>
                </div>
                <div class="pricing-grid" id="pricingGrid">
                    <?php
                    $packages = $sub->getAllPackages();
                    $displayPackages = array_slice($packages, 0, 4);
                    foreach ($displayPackages as $pkg):
                        $onceOff = $pkg['price'];
                        $monthly = $pkg['monthly_price'] ?? ($onceOff * 0.10);
                    ?>
                        <div class="package-card <?= $pkg['tier'] === 'Standard' ? 'featured' : '' ?>" data-package-id="<?= $pkg['id'] ?>" data-onceoff="<?= $onceOff ?>" data-monthly="<?= $monthly ?>">
                            <div class="package-header">
                                <h3><?= htmlspecialchars($pkg['tier']) ?></h3>
                                <div class="package-price">
                                    <span class="price-onceoff"><?= format_price($onceOff) ?></span>
                                    <span class="price-monthly" style="display: none;"><?= format_price($monthly) ?></span>
                                    <span class="price-period"> / once-off</span>
                                </div>
                            </div>
                            <div class="package-body">
                                <ul>
                                    <?php $features = json_decode($pkg['features'], true); ?>
                                    <?php if (is_array($features)): ?>
                                        <?php foreach ($features as $key => $val): ?>
                                            <li><i class="fas fa-check-circle"></i> <?= ucfirst(str_replace('_', ' ', $key)) ?>: <?= $val ?></li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <div class="package-footer">
                                <form method="post" action="billing/cart.php" class="add-to-cart-form">
                                    <input type="hidden" name="package_id" value="<?= $pkg['id'] ?>">
                                    <input type="hidden" name="pricing_type" value="once_off" class="pricing-type-input">
                                    <button type="submit" name="add_to_cart" class="btn-primary">Select</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 5️⃣ PROOF OF QUALITY (PORTFOLIO) -->
        <section>
            <div class="container">
                <h2 class="section-title">Our Recent Work</h2>
                <div class="portfolio-filters">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="websites">Websites</button>
                    <button class="filter-btn" data-filter="webapp">Web Apps</button>
                    <button class="filter-btn" data-filter="ecommerce">E-commerce</button>
                </div>
                <div class="portfolio-grid" id="portfolioGrid">
                    <?php foreach ($portfolio as $item): ?>
                        <div class="portfolio-item" data-category="<?= $item['category'] ?>">
                            <img src="<?= $item['image'] ?>" alt="<?= $item['title'] ?>" loading="lazy">
                            <div class="portfolio-overlay">
                                <h3><?= $item['title'] ?></h3>
                                <span class="category"><?= ucfirst($item['category']) ?></span>
                                <a href="#" class="btn-small">View Project</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 6️⃣ KEY FEATURES & TECHNOLOGIES -->
        <section>
            <div class="container">
                <h2 class="section-title">Why Choose Us</h2>
                <div class="grid-4">
                    <div class="card"><i class="fas fa-lock"></i><h3>Secure Payments</h3><p>PayFast integration with SSL encryption.</p></div>
                    <div class="card"><i class="fas fa-chart-pie"></i><h3>Analytics Dashboard</h3><p>Track performance with built-in analytics.</p></div>
                    <div class="card"><i class="fas fa-mobile-alt"></i><h3>Mobile Optimization</h3><p>Fully responsive on all devices.</p></div>
                    <div class="card"><i class="fas fa-search"></i><h3>SEO Foundation</h3><p>Optimised structure for search engines.</p></div>
                    <div class="card"><i class="fas fa-robot"></i><h3>Automation Tools</h3><p>Workflow automation to save time.</p></div>
                    <div class="card"><i class="fas fa-cloud-upload-alt"></i><h3>Cloud Backup</h3><p>Regular backups for peace of mind.</p></div>
                </div>
            </div>
        </section>

        <!-- 7️⃣ SOCIAL PROOF & TESTIMONIALS -->
        <section>
            <div class="container">
                <h2 class="section-title">What Our Clients Say</h2>
                <div class="testimonial-slider">
                    <div class="testimonial-track" id="testimonialTrack">
                        <?php foreach ($testimonials as $t): ?>
                            <div class="testimonial-card">
                                <div class="stars"><?= str_repeat('<i class="fas fa-star"></i>', $t['rating']) ?></div>
                                <p>"<?= $t['text'] ?>"</p>
                                <h4><?= $t['name'] ?></h4>
                                <small><?= $t['business'] ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="slider-nav">
                        <button id="prevBtn"><i class="fas fa-chevron-left"></i></button>
                        <button id="nextBtn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8️⃣ FAQ SECTION (Accordion) -->
        <section>
            <div class="container">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <div class="faq-grid">
                    <div class="faq-item"><div class="faq-question">What payment methods do you accept? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">We accept credit/debit cards via PayFast (South Africa's leading payment gateway). All payments are secure and processed instantly.</div></div>
                    <div class="faq-item"><div class="faq-question">How long does it take to build a website? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Most projects are completed within 2 weeks, depending on the package complexity. You'll receive regular updates throughout the process.</div></div>
                    <div class="faq-item"><div class="faq-question">Do you offer ongoing support? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Absolutely! All packages include 24/7 support via WhatsApp and email. We're here to help you every step of the way.</div></div>
                    <div class="faq-item"><div class="faq-question">Can I upgrade my package later? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Yes, you can upgrade anytime. Just contact our support team, and we'll handle the transition seamlessly.</div></div>
                    <div class="faq-item"><div class="faq-question">Is my data secure? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Yes, we use SSL encryption, secure authentication, and follow POPIA guidelines to protect your information.</div></div>
                </div>
            </div>
        </section>

        <!-- 9️⃣ MEET THE DEVELOPER / ABOUT US -->
        <section>
            <div class="container">
                <div class="about-preview glass-card">
                    <div class="grid-2">
                        <div><img src="assets/images/developer.jpg" alt="Developer" class="avatar"></div>
                        <div><h2>About <?= SITE_NAME ?></h2><p>We're a South African digital agency dedicated to helping businesses establish a powerful online presence. With tailored website packages, we empower township startups, SMEs, and growing companies to succeed in the digital economy.</p>
                        <a href="pages/about.php" class="btn-primary">Read More</a></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 1️⃣0️⃣ CALL TO ACTION -->
        <section>
            <div class="container">
                <div class="cta">
                    <h2>Ready to Launch Your Digital Presence?</h2>
                    <a href="#pricing" class="btn-primary">Start Your Project</a>
                </div>
            </div>
        </section>

        <!-- 1️⃣1️⃣ WHO WE SERVE -->
        <section>
            <div class="container">
                <h2 class="section-title">Who We Serve</h2>
                <div class="industry-grid">
                    <?php foreach ($industries as $industry): ?>
                        <div class="industry-card">
                            <i class="fas fa-building"></i>
                            <h3><?= htmlspecialchars($industry['name']) ?></h3>
                            <p><?= htmlspecialchars($industry['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 1️⃣2️⃣ TRUSTED BY (Logo Banner) -->
        <section>
            <div class="container">
                <h2 class="section-title">Trusted By</h2>
                <div class="logo-banner">
                    <div class="logo-slide">
                        <img src="assets/images/logo/payfast.png" alt="PayFast">
                        <img src="assets/images/logo/google.png" alt="Google">
                        <img src="assets/images/logo/facebook.png" alt="Facebook">
                        <img src="assets/images/logo/aws.png" alt="AWS">
                        <img src="assets/images/logo/wordpress.png" alt="WordPress">
                    </div>
                    <div class="logo-slide">
                        <img src="assets/images/logo/payfast.png" alt="PayFast">
                        <img src="assets/images/logo/google.png" alt="Google">
                        <img src="assets/images/logo/facebook.png" alt="Facebook">
                        <img src="assets/images/logo/aws.png" alt="AWS">
                        <img src="assets/images/logo/wordpress.png" alt="WordPress">
                    </div>
                </div>
            </div>
        </section>

        <!-- 1️⃣3️⃣ FEATURE SPOTLIGHT -->
        <section>
            <div class="container">
                <div class="feature-spotlight glass-card">
                    <div class="grid-2">
                        <div>
                            <h2>Smart Business Dashboard</h2>
                            <ul>
                                <li>Real-time analytics</li>
                                <li>Order management</li>
                                <li>Customer insights</li>
                                <li>Automated reporting</li>
                            </ul>
                            <a href="#" class="btn-primary">Learn More</a>
                        </div>
                        <div>
                            <img src="assets/images/dashboard-mockup.png" alt="Dashboard Preview">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 1️⃣4️⃣ TECHNOLOGY STACK -->
        <section>
            <div class="container">
                <h2 class="section-title">Technology Stack</h2>
                <div class="tech-grid">
                    <div class="tech-item"><i class="fab fa-html5"></i> HTML5</div>
                    <div class="tech-item"><i class="fab fa-css3-alt"></i> CSS3</div>
                    <div class="tech-item"><i class="fab fa-js"></i> JavaScript</div>
                    <div class="tech-item"><i class="fab fa-php"></i> PHP</div>
                    <div class="tech-item"><i class="fas fa-database"></i> MySQL</div>
                    <div class="tech-item"><i class="fas fa-credit-card"></i> PayFast</div>
                    <div class="tech-item"><i class="fab fa-whatsapp"></i> WhatsApp API</div>
                    <div class="tech-item"><i class="fab fa-facebook"></i> Social APIs</div>
                </div>
            </div>
        </section>

        <!-- 1️⃣5️⃣ MINI CASE STUDIES -->
        <section>
            <div class="container">
                <h2 class="section-title">Success Stories</h2>
                <div class="grid-3">
                    <div class="card"><h3>Fashion Store</h3>
                        <p>Problem: No online presence. Solution: E-commerce website. Result: 200% sales increase in 3 months.</p>
                        <span class="stat">+200% Sales</span>
                    </div>
                    <div class="card"><h3>Restaurant</h3>
                        <p>Problem: Manual bookings. Solution: Online reservation system. Result: 50% less admin time.</p>
                        <span class="stat">-50% Time</span>
                    </div>
                    <div class="card"><h3>Real Estate</h3>
                        <p>Problem: Lead management. Solution: CRM integration. Result: 40% more conversions.</p>
                        <span class="stat">+40% Leads</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 1️⃣6️⃣ SECURITY & COMPLIANCE -->
        <section>
            <div class="container">
                <div class="compliance-banner">
                    <i class="fas fa-shield-alt"></i> SSL Encryption &nbsp;|&nbsp;
                    <i class="fas fa-lock"></i> Secure Payments &nbsp;|&nbsp;
                    <i class="fas fa-database"></i> POPIA Compliant &nbsp;|&nbsp;
                    <i class="fas fa-cloud-upload-alt"></i> Daily Backups
                </div>
            </div>
        </section>
    </main>

    <?php include 'assets/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script>
        // Pricing toggle
        document.querySelectorAll('.toggle-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const plan = btn.dataset.plan;
                document.querySelectorAll('.package-price').forEach(priceDiv => {
                    const onceOffSpan = priceDiv.querySelector('.price-onceoff');
                    const monthlySpan = priceDiv.querySelector('.price-monthly');
                    const periodSpan = priceDiv.querySelector('.price-period');
                    const pricingTypeInput = priceDiv.closest('.package-card').querySelector('.pricing-type-input');

                    if (plan === 'onceoff') {
                        onceOffSpan.style.display = 'inline';
                        monthlySpan.style.display = 'none';
                        periodSpan.textContent = ' / once-off';
                        if (pricingTypeInput) pricingTypeInput.value = 'once_off';
                    } else {
                        onceOffSpan.style.display = 'none';
                        monthlySpan.style.display = 'inline';
                        periodSpan.textContent = ' / month';
                        if (pricingTypeInput) pricingTypeInput.value = 'subscription';
                    }
                });
            });
        });

        // Portfolio filter
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                portfolioItems.forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // FAQ accordion
        document.querySelectorAll('.faq-question').forEach(q => {
            q.addEventListener('click', () => {
                const item = q.closest('.faq-item');
                item.classList.toggle('active');
            });
        });

        // Testimonial slider
        const track = document.getElementById('testimonialTrack');
        if (track) {
            let currentIndex = 0;
            const slides = document.querySelectorAll('.testimonial-card');
            const total = slides.length;
            const nextBtn = document.getElementById('nextBtn');
            const prevBtn = document.getElementById('prevBtn');
            function updateSlider() { track.style.transform = `translateX(-${currentIndex * 100}%)`; }
            if (nextBtn) nextBtn.addEventListener('click', () => { currentIndex = (currentIndex + 1) % total; updateSlider(); });
            if (prevBtn) prevBtn.addEventListener('click', () => { currentIndex = (currentIndex - 1 + total) % total; updateSlider(); });
            setInterval(() => { currentIndex = (currentIndex + 1) % total; updateSlider(); }, 5000);
        }

        // Smooth scroll indicator
        const scrollIndicator = document.querySelector('.scroll-indicator');
        if (scrollIndicator) {
            scrollIndicator.addEventListener('click', () => window.scrollBy({ top: window.innerHeight, behavior: 'smooth' }));
        }
    </script>
</body>
</html>