<?php
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';

$sub = new Subscription();

// Get package ID from URL
$packageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$packageId) {
    set_flash('error', 'No package selected.');
    redirect('/billing/plans.php');
}

$package = $sub->getPackage($packageId);
if (!$package) {
    set_flash('error', 'Package not found.');
    redirect('/billing/plans.php');
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
    $pricingType = $_POST['pricing_type'] ?? 'once_off';
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = [
        'package_id' => $packageId,
        'pricing_type' => $pricingType
    ];
    set_flash('success', 'Package added to cart!');
    // Proceed to specification wizard
    redirect('/billing/specify.php');
}

$onceOff = $package['price'];
$monthly = $package['monthly_price'] ?? ($onceOff * 0.10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subscribe – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .subscribe-container {
            max-width: 600px;
            margin: 2rem auto;
        }
        .package-detail {
            text-align: center;
            margin-bottom: var(--space-xl);
        }
        .package-name {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-green);
        }
        .pricing-options {
            display: flex;
            gap: var(--space-md);
            justify-content: center;
            margin-bottom: var(--space-xl);
        }
        .pricing-option {
            flex: 1;
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: var(--space-lg);
            text-align: center;
            cursor: pointer;
            transition: all var(--transition-fast);
            border: 1px solid var(--border-soft);
        }
        .pricing-option.selected {
            border: 2px solid var(--primary-green);
            background: rgba(29,191,115,0.05);
        }
        .pricing-option input {
            display: none;
        }
        .option-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-green);
            margin: var(--space-sm) 0;
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="subscribe-container">
                <div class="card">
                    <div class="package-detail">
                        <h1>Subscribe to</h1>
                        <div class="package-name"><?= htmlspecialchars($package['industry_name'] . ' – ' . $package['tier']) ?></div>
                    </div>

                    <form method="post">
                        <div class="pricing-options">
                            <label class="pricing-option" id="option-onceoff">
                                <input type="radio" name="pricing_type" value="once_off" checked>
                                <strong>One-time Payment</strong>
                                <div class="option-price"><?= format_price($onceOff) ?></div>
                                <small>One-time payment, lifetime access</small>
                            </label>
                            <label class="pricing-option" id="option-monthly">
                                <input type="radio" name="pricing_type" value="subscription">
                                <strong>Monthly Subscription</strong>
                                <div class="option-price"><?= format_price($monthly) ?><small>/month</small></div>
                                <small>Billed monthly, cancel anytime</small>
                            </label>
                        </div>

                        <div class="form-group">
                            <button type="submit" name="subscribe" class="btn-primary btn-block">Continue →</button>
                        </div>
                    </form>

                    <div class="legal-note text-center">
                        <small>By subscribing, you agree to our <a href="/pages/terms.php">Terms of Service</a> and <a href="/pages/privacy.php">Privacy Policy</a>.</small>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>

    <script>
        // Highlight selected pricing option
        const options = document.querySelectorAll('.pricing-option');
        options.forEach(opt => {
            const radio = opt.querySelector('input');
            radio.addEventListener('change', () => {
                options.forEach(o => o.classList.remove('selected'));
                if (radio.checked) opt.classList.add('selected');
            });
            // Set initial selected
            if (radio.checked) opt.classList.add('selected');
        });
    </script>
</body>
</html>