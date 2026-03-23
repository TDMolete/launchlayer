<?php
require_once '../includes/config.php';

// Service definitions (could be moved to a config file)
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
    // ... (other services as before)
];

$serviceKey = $_GET['service'] ?? '';
if (!array_key_exists($serviceKey, $services)) {
    $serviceKey = 'webapp';
}
$service = $services[$serviceKey];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($service['title']) ?> – <?= SITE_NAME ?></title>
    <meta name="description" content="<?= htmlspecialchars($service['description']) ?>">
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .breadcrumb {
            padding: var(--space-sm) 0;
            background: var(--bg-glass);
            backdrop-filter: blur(4px);
            margin-bottom: var(--space-lg);
            border-radius: var(--radius-md);
        }
        .breadcrumb a {
            color: var(--primary-green);
            text-decoration: none;
        }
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
        .quote-form {
            background: var(--bg-glass);
            backdrop-filter: blur(8px);
            border-radius: var(--radius-lg);
            padding: var(--space-xl);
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
        @media (max-width: 768px) {
            .quote-form {
                padding: var(--space-lg);
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="/">Home</a> / <a href="pages/learn.php">Learn</a> / <?= htmlspecialchars($service['title']) ?>
            </div>

            <div class="service-hero">
                <i class="<?= $service['icon'] ?>"></i>
                <h1><?= htmlspecialchars($service['hero']) ?></h1>
                <p class="service-description"><?= htmlspecialchars($service['description']) ?></p>
                <a href="launchlayer/billing/plans.php" class="btn-primary"><?= $service['cta'] ?></a>
            </div>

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

            <!-- Quote Request Form -->
            <div class="quote-form">
                <h2>Request a Quote</h2>
                <p>Tell us about your project and we'll get back to you within 24 hours.</p>
                <form method="post" action="pages/contact.php" class="auth-form">
                    <input type="hidden" name="service" value="<?= $serviceKey ?>">
                    <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" name="name" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" name="email" id="email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Project Details *</label>
                        <textarea name="message" id="message" rows="4" required></textarea>
                    </div>
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-primary">Send Request</button>
                </form>
            </div>

            <!-- Related Services -->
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