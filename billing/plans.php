<?php
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';

$sub = new Subscription();
$industryId = isset($_GET['industry']) ? (int)$_GET['industry'] : 0;
$industries = $sub->getAllIndustries();

$packages = [];
$selectedIndustry = null;
if ($industryId) {
    $packages = $sub->getPackagesByIndustry($industryId);
    foreach ($industries as $ind) {
        if ($ind['id'] == $industryId) {
            $selectedIndustry = $ind;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $packageId = (int)$_POST['package_id'];
    if ($packageId) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][] = $packageId;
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
                <div class="pricing-grid">
                    <?php foreach ($packages as $index => $package): ?>
                        <div class="package-card <?= $index === 1 ? 'featured' : '' ?>">
                            <div class="package-header">
                                <h3><?= $package['tier'] ?></h3>
                                <div class="package-price"><?= format_price($package['price']) ?><span> / once-off</span></div>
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
                                    <button type="submit" name="add_to_cart" class="btn-primary">Select Package</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>