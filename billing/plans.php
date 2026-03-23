<?php
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';

$sub = new Subscription();

// Get selected industry ID from URL
$industryId = isset($_GET['industry']) ? (int)$_GET['industry'] : 0;
$industries = $sub->getAllIndustries();

$packages = [];
$selectedIndustry = null;
if ($industryId) {
    $packages = $sub->getPackagesByIndustry($industryId);
    $selectedIndustry = $sub->getIndustry($industryId);
}

// Process add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $packageId = (int)$_POST['package_id'];
    $pricingType = $_POST['pricing_type'] ?? 'once_off';
    if ($packageId) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][] = ['package_id' => $packageId, 'pricing_type' => $pricingType];
        set_flash('success', 'Package added to cart!');
        redirect('/billing/cart.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Plans – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .industry-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--space-lg);
            margin: var(--space-xl) 0;
        }
        .industry-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: var(--space-lg);
            text-align: center;
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            box-shadow: var(--shadow-soft);
        }
        .industry-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .industry-card i {
            font-size: 2rem;
            color: var(--primary-green);
            margin-bottom: var(--space-sm);
        }
        .industry-card h3 {
            margin-bottom: var(--space-xs);
        }
        .industry-card p {
            color: var(--text-muted);
            margin-bottom: var(--space-md);
        }
        .pricing-toggle {
            text-align: center;
            margin-bottom: var(--space-xl);
        }
        .toggle-btn {
            background: var(--bg-white);
            border: 1px solid var(--border-soft);
            padding: 0.5rem 1.5rem;
            margin: 0 0.5rem;
            border-radius: var(--radius-full);
            cursor: pointer;
            transition: all var(--transition-fast);
        }
        .toggle-btn.active,
        .toggle-btn:hover {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--space-xl);
            margin: var(--space-xl) 0;
        }
        .package-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            box-shadow: var(--shadow-soft);
            display: flex;
            flex-direction: column;
        }
        .package-card.featured {
            border: 2px solid var(--primary-green);
            transform: scale(1.02);
        }
        .package-header {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-dark));
            padding: var(--space-lg);
            text-align: center;
            color: white;
        }
        .package-header h3 {
            margin-bottom: var(--space-xs);
        }
        .package-price {
            font-size: 2rem;
            font-weight: 700;
        }
        .package-price span {
            font-size: 1rem;
            font-weight: normal;
        }
        .package-body {
            padding: var(--space-lg);
            flex: 1;
        }
        .package-body ul {
            list-style: none;
            margin: var(--space-md) 0;
        }
        .package-body li {
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-dark);
        }
        .package-body li i {
            color: var(--primary-green);
            width: 1.2rem;
        }
        .package-footer {
            padding: var(--space-lg);
            border-top: 1px solid var(--border-soft);
            text-align: center;
        }
        @media (max-width: 768px) {
            .package-card.featured {
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Select Your Industry</h1>
            <div class="industry-grid">
                <?php foreach ($industries as $industry): ?>
                    <div class="industry-card">
                        <i class="fas fa-building"></i>
                        <h3><?= htmlspecialchars($industry['name']) ?></h3>
                        <p><?= htmlspecialchars($industry['description']) ?></p>
                        <a href="?industry=<?= $industry['id'] ?>" class="btn-outline">View Packages</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($packages): ?>
                <h2>Packages for <?= htmlspecialchars($selectedIndustry['name']) ?></h2>
                <div class="pricing-toggle">
                    <button class="toggle-btn active" data-type="once_off">Once-off</button>
                    <button class="toggle-btn" data-type="subscription">Monthly</button>
                </div>
                <div class="pricing-grid">
                    <?php foreach ($packages as $index => $package):
                        $onceOff = $package['price'];
                        $monthly = $package['monthly_price'] ?? ($onceOff * 0.10);
                    ?>
                        <div class="package-card <?= $index === 1 ? 'featured' : '' ?>">
                            <div class="package-header">
                                <h3><?= htmlspecialchars($package['tier']) ?></h3>
                                <div class="package-price">
                                    <span class="price-onceoff"><?= format_price($onceOff) ?></span>
                                    <span class="price-monthly" style="display: none;"><?= format_price($monthly) ?></span>
                                    <span class="price-period"> / once-off</span>
                                </div>
                            </div>
                            <div class="package-body">
                                <ul>
                                    <?php $features = json_decode($package['features'], true); ?>
                                    <?php if (is_array($features)): ?>
                                        <?php foreach ($features as $key => $val): ?>
                                            <li><i class="fas fa-check-circle"></i> <?= ucfirst(str_replace('_', ' ', $key)) ?>: <?= $val ?></li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <div class="package-footer">
                                <form method="post">
                                    <input type="hidden" name="package_id" value="<?= $package['id'] ?>">
                                    <input type="hidden" name="pricing_type" class="pricing-type-input" value="once_off">
                                    <button type="submit" name="add_to_cart" class="btn-primary">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>

    <script>
        // Pricing toggle
        const toggleBtns = document.querySelectorAll('.toggle-btn');
        const onceOffSpans = document.querySelectorAll('.price-onceoff');
        const monthlySpans = document.querySelectorAll('.price-monthly');
        const periodSpans = document.querySelectorAll('.price-period');
        const pricingInputs = document.querySelectorAll('.pricing-type-input');

        function updatePricing(plan) {
            onceOffSpans.forEach(span => span.style.display = plan === 'once_off' ? 'inline' : 'none');
            monthlySpans.forEach(span => span.style.display = plan === 'subscription' ? 'inline' : 'none');
            periodSpans.forEach(span => span.textContent = plan === 'once_off' ? ' / once-off' : ' / month');
            pricingInputs.forEach(input => input.value = plan === 'once_off' ? 'once_off' : 'subscription');
        }

        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                toggleBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                updatePricing(btn.dataset.type);
            });
        });

        // Initial state
        updatePricing('once_off');
    </script>
</body>
</html>