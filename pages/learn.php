<?php
require_once '../includes/config.php';

// Service definitions
$services = [
    'webapp' => [
        'title' => 'Web App Development',
        'icon' => 'fas fa-code',
        'hero' => 'Custom Web Applications Tailored to Your Business',
        'description' => 'We build scalable, secure, and feature‑rich web applications that automate processes, engage users, and drive growth.',
        'features' => [
            'Custom development with modern frameworks',
            'Responsive design for all devices',
            'Secure authentication & user management',
            'Database integration & real‑time updates',
            'API development for third‑party integrations'
        ],
        'benefits' => [
            'Streamline operations and reduce manual work',
            'Improve customer experience with intuitive interfaces',
            'Scale easily as your business grows',
            'Get a competitive edge with unique features'
        ],
        'cta' => 'Start Your Web App Project'
    ],
    'websites' => [
        'title' => 'Business Websites',
        'icon' => 'fas fa-globe',
        'hero' => 'Professional Websites That Convert Visitors to Customers',
        'description' => 'Our business websites are designed to make a strong first impression, communicate your value, and turn visitors into leads.',
        'features' => [
            'Mobile‑first responsive design',
            'SEO‑optimised structure',
            'Fast loading performance',
            'Lead capture forms & calls‑to‑action',
            'Easy content management (CMS)'
        ],
        'benefits' => [
            'Increase brand credibility and trust',
            'Generate more leads and enquiries',
            'Showcase products or services effectively',
            'Gain insights with built‑in analytics'
        ],
        'cta' => 'Get Your Business Website'
    ],
    'ecommerce' => [
        'title' => 'E‑commerce Systems',
        'icon' => 'fas fa-shopping-cart',
        'hero' => 'Online Stores with Secure Payments & Inventory Management',
        'description' => 'Launch a fully functional online store that makes selling easy. We integrate secure payment gateways and provide inventory tools.',
        'features' => [
            'Product catalog with categories and filters',
            'Secure checkout with PayFast integration',
            'Inventory tracking and order management',
            'Customer accounts and order history',
            'Mobile‑optimised shopping experience'
        ],
        'benefits' => [
            'Sell 24/7 without limitations',
            'Reach customers across South Africa and beyond',
            'Simplify order processing and fulfilment',
            'Increase revenue with up‑selling features'
        ],
        'cta' => 'Start Selling Online'
    ],
    'payment' => [
        'title' => 'Payment Gateway Integration',
        'icon' => 'fas fa-credit-card',
        'hero' => 'Seamless Payment Gateway Integration',
        'description' => 'We integrate trusted South African payment gateways like PayFast, so you can accept payments securely and effortlessly.',
        'features' => [
            'PayFast integration (sandbox & live)',
            'Subscription and recurring billing support',
            'PCI‑compliant security practices',
            'Custom checkout flows',
            'Payment status webhooks and notifications'
        ],
        'benefits' => [
            'Accept payments instantly',
            'Reduce cart abandonment with smooth checkout',
            'Offer multiple payment options',
            'Automate billing for subscriptions'
        ],
        'cta' => 'Integrate Payments'
    ],
    'automation' => [
        'title' => 'Automation & Dashboards',
        'icon' => 'fas fa-chart-line',
        'hero' => 'Smart Dashboards to Monitor Performance & Automate Workflows',
        'description' => 'Gain real‑time insights and automate repetitive tasks with custom dashboards and automation tools.',
        'features' => [
            'Real‑time analytics dashboards',
            'Automated reporting (email/SMS)',
            'Workflow automation (e.g., lead follow‑ups)',
            'Integration with third‑party APIs',
            'Custom alerts and notifications'
        ],
        'benefits' => [
            'Make data‑driven decisions faster',
            'Save time by automating routine tasks',
            'Monitor key metrics at a glance',
            'Improve efficiency and productivity'
        ],
        'cta' => 'Build Your Dashboard'
    ],
    'support' => [
        'title' => 'Maintenance & Support',
        'icon' => 'fas fa-headset',
        'hero' => '24/7 Support & Regular Updates to Keep Your Site Running Smoothly',
        'description' => 'We provide ongoing maintenance, security updates, and dedicated support to ensure your website remains secure and up‑to‑date.',
        'features' => [
            '24/7 support via WhatsApp and email',
            'Regular security patches and updates',
            'Performance monitoring and optimisation',
            'Backup and disaster recovery',
            'Content updates and minor changes'
        ],
        'benefits' => [
            'Peace of mind with reliable support',
            'Always‑updated, secure website',
            'Focus on your business, not technical issues',
            'Fast response times for urgent fixes'
        ],
        'cta' => 'Get Support Plan'
    ]
];

// Get requested service from URL
$serviceKey = $_GET['service'] ?? '';
if (!array_key_exists($serviceKey, $services)) {
    $serviceKey = 'webapp'; // fallback
}
$service = $services[$serviceKey];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($service['title']) ?> – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .service-hero {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-dark));
            color: white;
            padding: var(--space-2xl) 0;
            text-align: center;
            margin-bottom: var(--space-2xl);
        }
        .service-hero i {
            font-size: 4rem;
            margin-bottom: var(--space-md);
        }
        .service-hero h1 {
            color: white;
        }
        .service-description {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto var(--space-xl);
        }
        .feature-grid, .benefit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--space-lg);
            margin: var(--space-xl) 0;
        }
        .feature-card, .benefit-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: var(--space-lg);
            box-shadow: var(--shadow-soft);
            transition: transform var(--transition-fast);
        }
        .feature-card:hover, .benefit-card:hover {
            transform: translateY(-4px);
        }
        .feature-card i, .benefit-card i {
            font-size: 2rem;
            color: var(--primary-green);
            margin-bottom: var(--space-sm);
        }
        .cta-section {
            text-align: center;
            padding: var(--space-2xl) 0;
            background: var(--bg-cloud);
            border-radius: var(--radius-lg);
            margin-top: var(--space-2xl);
        }
        .related-services {
            margin-top: var(--space-2xl);
        }
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-md);
        }
        .related-item {
            text-align: center;
            padding: var(--space-md);
            background: var(--bg-white);
            border-radius: var(--radius-md);
            text-decoration: none;
            color: var(--text-dark);
            transition: transform var(--transition-fast);
        }
        .related-item:hover {
            transform: translateY(-2px);
        }
        .related-item i {
            font-size: 1.5rem;
            color: var(--primary-green);
            margin-bottom: var(--space-xs);
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="service-hero">
            <div class="container">
                <i class="<?= $service['icon'] ?>"></i>
                <h1><?= htmlspecialchars($service['hero']) ?></h1>
                <p class="service-description"><?= htmlspecialchars($service['description']) ?></p>
                <a href="billing/plans.php" class="btn-primary"><?= $service['cta'] ?></a>
            </div>
        </div>

        <div class="container">
            <div class="feature-grid">
                <?php foreach ($service['features'] as $feature): ?>
                    <div class="feature-card">
                        <i class="fas fa-check-circle"></i>
                        <h3><?= htmlspecialchars($feature) ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>

            <h2 class="section-title">Why Choose This Service</h2>
            <div class="benefit-grid">
                <?php foreach ($service['benefits'] as $benefit): ?>
                    <div class="benefit-card">
                        <i class="fas fa-star"></i>
                        <p><?= htmlspecialchars($benefit) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cta-section">
                <h2>Ready to get started?</h2>
                <p>Let’s discuss your project and find the best solution for your business.</p>
                <a href="billing/plans.php" class="btn-primary mt-3"><?= $service['cta'] ?></a>
                <a href="pages/contact.php" class="btn-secondary mt-3">Contact Us</a>
            </div>

            <div class="related-services">
                <h2 class="section-title">Explore Other Services</h2>
                <div class="related-grid">
                    <?php foreach ($services as $key => $s): ?>
                        <?php if ($key !== $serviceKey): ?>
                            <a href="?service=<?= $key ?>" class="related-item">
                                <i class="<?= $s['icon'] ?>"></i>
                                <h4><?= htmlspecialchars($s['title']) ?></h4>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>