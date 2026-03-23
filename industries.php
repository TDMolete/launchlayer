<?php
// industries.php - Full industry catalog with packages
require_once 'includes/config.php';
require_once 'includes/classes/Subscription.php';

$sub = new Subscription();

// Get all categories with their industries
$categories = $sub->getAllCategories();
$industriesByCategory = [];
foreach ($categories as $cat) {
    $industriesByCategory[$cat['id']] = [
        'category' => $cat,
        'industries' => $sub->getIndustriesByCategory($cat['id'])
    ];
}

// Process add to cart (now redirects to specify.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $packageId = (int)$_POST['package_id'];
    $pricingType = $_POST['pricing_type'] ?? 'once_off';
    if ($packageId) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][] = ['package_id' => $packageId, 'pricing_type' => $pricingType];
        set_flash('success', 'Package added to cart!');
        redirect('/billing/specify.php'); // Go to specification wizard
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Industries – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .pricing-switch {
            text-align: center;
            margin-bottom: var(--space-xl);
        }
        .pricing-switch .toggle-btn {
            background: var(--bg-white);
            border: 1px solid var(--border-soft);
            padding: 0.5rem 1.5rem;
            margin: 0 0.5rem;
            border-radius: var(--radius-full);
            cursor: pointer;
            transition: all var(--transition-fast);
        }
        .pricing-switch .toggle-btn.active,
        .pricing-switch .toggle-btn:hover {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        .category-section {
            margin-bottom: var(--space-2xl);
        }
        .category-title {
            font-size: 1.75rem;
            margin-bottom: var(--space-lg);
            border-left: 4px solid var(--primary-green);
            padding-left: var(--space-md);
        }
        .industry-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: var(--space-lg);
            margin-bottom: var(--space-xl);
        }
        .industry-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
        }
        .industry-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .industry-header {
            padding: var(--space-lg);
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-dark));
            color: white;
        }
        .industry-header h3 {
            margin-bottom: var(--space-xs);
            color: white;
        }
        .industry-header p {
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .packages-list {
            padding: var(--space-lg);
        }
        .package-item {
            border-bottom: 1px solid var(--border-soft);
            padding: var(--space-md) 0;
        }
        .package-item:last-child {
            border-bottom: none;
        }
        .package-name {
            font-weight: 600;
            margin-bottom: var(--space-xs);
        }
        .package-prices {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: var(--space-sm);
        }
        .price-onceoff, .price-monthly {
            font-size: 1.25rem;
            font-weight: bold;
            color: var(--primary-green);
        }
        .price-period {
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        .package-actions form {
            margin: 0;
        }
        @media (max-width: 768px) {
            .industry-grid {
                grid-template-columns: 1fr;
            }
            .package-prices {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--space-sm);
            }
        }
    </style>
</head>
<body>
    <?php include 'assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Industries We Serve</h1>
            <p class="section-subtitle">Tailored solutions for your industry</p>

            <!-- Pricing toggle -->
            <div class="pricing-switch">
                <button class="toggle-btn active" data-type="once_off">One-time Payment</button>
                <button class="toggle-btn" data-type="subscription">Monthly Subscription</button>
            </div>

            <?php foreach ($industriesByCategory as $catId => $data): ?>
                <?php if (empty($data['industries'])) continue; ?>
                <div class="category-section">
                    <h2 class="category-title"><?= htmlspecialchars($data['category']['name']) ?></h2>
                    <div class="industry-grid">
                        <?php foreach ($data['industries'] as $industry): ?>
                            <?php $packages = $sub->getPackagesByIndustry($industry['id']); ?>
                            <div class="industry-card">
                                <div class="industry-header">
                                    <h3><?= htmlspecialchars($industry['name']) ?></h3>
                                    <p><?= htmlspecialchars($industry['description']) ?></p>
                                </div>
                                <div class="packages-list">
                                    <?php foreach ($packages as $pkg): ?>
                                        <?php
                                        $onceOff = $pkg['price'];
                                        $monthly = $pkg['monthly_price'] ?? ($onceOff * 0.10);
                                        ?>
                                        <div class="package-item" data-package-id="<?= $pkg['id'] ?>">
                                            <div class="package-name"><?= htmlspecialchars($pkg['tier']) ?></div>
                                            <div class="package-prices">
                                                <div>
                                                    <span class="price-onceoff"><?= format_price($onceOff) ?></span>
                                                    <span class="price-monthly" style="display: none;"><?= format_price($monthly) ?></span>
                                                    <span class="price-period"> / once-off</span>
                                                </div>
                                                <div class="package-actions">
                                                    <form method="post" class="add-to-cart-form">
                                                        <input type="hidden" name="package_id" value="<?= $pkg['id'] ?>">
                                                        <input type="hidden" name="pricing_type" class="pricing-type-input" value="once_off">
                                                        <button type="submit" name="add_to_cart" class="btn-small">Select</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <?php include 'assets/footer.php'; ?>

    <script>
        // Pricing toggle: switch between once-off and monthly displays
        const toggleBtns = document.querySelectorAll('.toggle-btn');
        const priceOnceOffSpans = document.querySelectorAll('.price-onceoff');
        const priceMonthlySpans = document.querySelectorAll('.price-monthly');
        const pricePeriodSpans = document.querySelectorAll('.price-period');
        const pricingInputs = document.querySelectorAll('.pricing-type-input');

        function updatePricing(plan) {
            priceOnceOffSpans.forEach(span => span.style.display = plan === 'once_off' ? 'inline' : 'none');
            priceMonthlySpans.forEach(span => span.style.display = plan === 'subscription' ? 'inline' : 'none');
            pricePeriodSpans.forEach(span => span.textContent = plan === 'once_off' ? ' / once-off' : ' / month');
            pricingInputs.forEach(input => input.value = plan === 'once_off' ? 'once_off' : 'subscription');
        }

        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                toggleBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                updatePricing(btn.dataset.type);
            });
        });

        // Set initial state (once-off)
        updatePricing('once_off');
    </script>
</body>
</html>