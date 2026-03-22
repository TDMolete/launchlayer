<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireAdmin();

$sub = new Subscription();
$db = Database::getInstance();

// Handle delete
if (isset($_GET['delete'])) {
    $packageId = (int)$_GET['delete'];
    $sub->deletePackage($packageId);
    set_flash('success', 'Package deleted.');
    redirect('/admin/plans.php');
}

// Handle create/edit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $industryId = (int)$_POST['industry_id'];
    $tier = $_POST['tier'];
    $price = (float)$_POST['price'];
    $features = $_POST['features']; // expects JSON string
    $outcomes = $_POST['outcomes'];

    if ($id > 0) {
        $sub->updatePackage($id, $industryId, $tier, $price, $features, $outcomes);
        set_flash('success', 'Package updated.');
    } else {
        $sub->createPackage($industryId, $tier, $price, $features, $outcomes);
        set_flash('success', 'Package added.');
    }
    redirect('/admin/plans.php');
}

// Get all packages with industry names
$packages = $db->query("SELECT p.*, i.name as industry_name FROM pricing_packages p JOIN industries i ON p.industry_id = i.id ORDER BY p.id DESC")->fetchAll(PDO::FETCH_ASSOC);
$industries = $sub->getAllIndustries();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Plans – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Manage Plans</h1>
            <?= display_flash() ?>

            <h2>Existing Packages</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Industry</th><th>Tier</th><th>Price</th><th>Actions</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($packages as $pkg): ?>
                            <tr>
                                <td><?= $pkg['id'] ?></td>
                                <td><?= htmlspecialchars($pkg['industry_name']) ?></td>
                                <td><?= $pkg['tier'] ?></td>
                                <td><?= format_price($pkg['price']) ?></td>
                                <td>
                                    <a href="edit-package.php?id=<?= $pkg['id'] ?>" class="btn-small">Edit</a>
                                    <a href="?delete=<?= $pkg['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Delete this package?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h2>Add New Package</h2>
            <form method="post" class="admin-form">
                <div class="form-group">
                    <label>Industry</label>
                    <select name="industry_id" required>
                        <?php foreach ($industries as $ind): ?>
                            <option value="<?= $ind['id'] ?>"><?= htmlspecialchars($ind['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tier</label>
                    <select name="tier" required>
                        <option>Basic</option>
                        <option>Standard</option>
                        <option>Pro</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (ZAR)</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Features (JSON format)</label>
                    <textarea name="features" rows="4" placeholder='{"pages":"5","whatsapp":true}' required></textarea>
                    <small>Enter valid JSON.</small>
                </div>
                <div class="form-group">
                    <label>Outcomes</label>
                    <textarea name="outcomes" rows="3" placeholder="Describe the benefits..."></textarea>
                </div>
                <button type="submit" class="btn-primary">Add Package</button>
            </form>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>