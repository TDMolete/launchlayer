<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireAdmin();

$sub = new Subscription();
$db = Database::getInstance();

// Handle delete request
if (isset($_GET['delete'])) {
    $packageId = (int)$_GET['delete'];
    $sub->deletePackage($packageId);
    set_flash('success', 'Package deleted.');
    redirect('/admin/plans.php');
}

// Handle add/edit submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $industryId = (int)$_POST['industry_id'];
    $tier = $_POST['tier'];
    $price = (float)$_POST['price'];
    $monthlyPrice = (float)($_POST['monthly_price'] ?? 0);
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

// Fetch all packages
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
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: var(--space-xl);
            max-width: 600px;
            width: 90%;
            box-shadow: var(--shadow-hover);
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-lg);
        }
        .modal-header h2 {
            margin: 0;
        }
        .close-modal {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
        }
        .admin-form {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Manage Plans</h1>
            <?= display_flash() ?>

            <h2>Existing Packages</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Industry</th><th>Tier</th><th>Price</th><th>Monthly</th><th>Actions</th> </thead>
                    <tbody>
                        <?php foreach ($packages as $pkg): ?>
                        <tr data-package-id="<?= $pkg['id'] ?>">
                            <td><?= $pkg['id'] ?></td>
                            <td><?= htmlspecialchars($pkg['industry_name']) ?></td>
                            <td><?= $pkg['tier'] ?></td>
                            <td><?= format_price($pkg['price']) ?></td>
                            <td><?= $pkg['monthly_price'] ? format_price($pkg['monthly_price']) : '—' ?></td>
                            <td>
                                <button class="btn-small edit-package" 
                                        data-id="<?= $pkg['id'] ?>"
                                        data-industry-id="<?= $pkg['industry_id'] ?>"
                                        data-tier="<?= htmlspecialchars($pkg['tier']) ?>"
                                        data-price="<?= $pkg['price'] ?>"
                                        data-monthly-price="<?= $pkg['monthly_price'] ?>"
                                        data-features="<?= htmlspecialchars($pkg['features']) ?>"
                                        data-outcomes="<?= htmlspecialchars($pkg['outcomes']) ?>">
                                    Edit
                                </button>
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
                    <label>Price (ZAR) – one-time</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Monthly Price (ZAR) – optional</label>
                    <input type="number" step="0.01" name="monthly_price">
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
        </main>
    </div>

    <!-- Edit Package Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Package</h2>
                <span class="close-modal">&times;</span>
            </div>
            <form method="post" class="admin-form">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Industry</label>
                    <select name="industry_id" id="edit_industry_id" required>
                        <?php foreach ($industries as $ind): ?>
                            <option value="<?= $ind['id'] ?>"><?= htmlspecialchars($ind['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tier</label>
                    <select name="tier" id="edit_tier" required>
                        <option>Basic</option>
                        <option>Standard</option>
                        <option>Pro</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (ZAR) – one-time</label>
                    <input type="number" step="0.01" name="price" id="edit_price" required>
                </div>
                <div class="form-group">
                    <label>Monthly Price (ZAR) – optional</label>
                    <input type="number" step="0.01" name="monthly_price" id="edit_monthly_price">
                </div>
                <div class="form-group">
                    <label>Features (JSON format)</label>
                    <textarea name="features" id="edit_features" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Outcomes</label>
                    <textarea name="outcomes" id="edit_outcomes" rows="3"></textarea>
                </div>
                <button type="submit" class="btn-primary">Update Package</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('editModal');
        const closeBtn = document.querySelector('.close-modal');
        const editButtons = document.querySelectorAll('.edit-package');

        function openModal(packageId, industryId, tier, price, monthlyPrice, features, outcomes) {
            document.getElementById('edit_id').value = packageId;
            document.getElementById('edit_industry_id').value = industryId;
            document.getElementById('edit_tier').value = tier;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_monthly_price').value = monthlyPrice || '';
            document.getElementById('edit_features').value = features;
            document.getElementById('edit_outcomes').value = outcomes;
            modal.classList.add('active');
        }

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const industryId = btn.dataset.industryId;
                const tier = btn.dataset.tier;
                const price = btn.dataset.price;
                const monthlyPrice = btn.dataset.monthlyPrice;
                const features = btn.dataset.features;
                const outcomes = btn.dataset.outcomes;
                openModal(id, industryId, tier, price, monthlyPrice, features, outcomes);
            });
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.remove('active');
        });
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    </script>
</body>
</html>