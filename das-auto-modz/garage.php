<?php
/**
 * DAS AUTO MODZ - Virtual Garage & Vehicle Workspace
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'My Garage | DAS AUTO MODZ';
$carMatrix = getCarBrandsAndModels();

// Handle car selection in session
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_garage_car'])) {
    $brand = trim($_POST['garage_brand'] ?? '');
    $model = trim($_POST['garage_model'] ?? '');

    if (!empty($brand) && !empty($model)) {
        $_SESSION['garage_car'] = [
            'brand' => $brand,
            'model' => $model,
            'display' => $brand . ' ' . $model
        ];
        setFlashMessage('success', 'Your ride (' . $brand . ' ' . $model . ') is parked in your garage.');
    } elseif (isset($_POST['clear_garage'])) {
        unset($_SESSION['garage_car']);
        setFlashMessage('info', 'Garage vehicle cleared.');
    }
    header('Location: garage.php');
    exit;
}

$garageCar = $_SESSION['garage_car'] ?? null;
$compatibleParts = [];

if ($garageCar) {
    $modelQuery = '%' . $garageCar['model'] . '%';
    $brandQuery = '%' . $garageCar['brand'] . '%';

    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.compatible_cars LIKE :mod
           OR p.compatible_cars LIKE :brd
           OR p.compatible_cars LIKE '%Universal Fit%'
        ORDER BY p.id ASC
    ");
    $stmt->execute([':mod' => $modelQuery, ':brd' => $brandQuery]);
    $compatibleParts = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-content">
    <div class="section-header">
        <div class="section-title-wrap">
            <span class="section-tag">PERSONAL BUILD GARAGE</span>
            <h1 class="page-title">MY GARAGE</h1>
            <p class="section-subtitle">Park your car here to personalize your parts catalog and filter 100% compatible mods</p>
        </div>
    </div>

    <!-- Garage Status Card -->
    <?php if ($garageCar): ?>
        <div class="garage-active-banner">
            <div class="garage-car-info">
                <div class="garage-icon">&#127950;</div>
                <div>
                    <span class="garage-label">CURRENT ACTIVE RIDE</span>
                    <h2 class="garage-car-title"><?= sanitize($garageCar['display']) ?></h2>
                    <p class="garage-car-sub">All catalog views are synchronized for your specific chassis fitment.</p>
                </div>
            </div>
            <div class="garage-actions">
                <form method="POST" action="garage.php" style="margin: 0;">
                    <input type="hidden" name="set_garage_car" value="1">
                    <input type="hidden" name="clear_garage" value="1">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Switch Car</button>
                </form>
                <a href="product.php" class="btn btn-primary btn-sm">Shop Matching Mods &rarr;</a>
            </div>
        </div>

        <div class="section-header" style="margin: 2.5rem 0 1.5rem;">
            <div class="section-title-wrap">
                <h2>Mods Compatible with <?= sanitize($garageCar['display']) ?></h2>
                <p class="section-subtitle">Showing <?= count($compatibleParts) ?> modification(s) engineered for your build</p>
            </div>
        </div>

        <div class="grid-products">
            <?php foreach ($compatibleParts as $item): ?>
                <article class="product-card">
                    <div class="product-image-container">
                        <img src="<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['name']) ?>" class="product-card-img" onerror="this.src='images/products/placeholder.svg'">
                        <span class="badge-verified">&#10003; FITS YOUR CAR</span>
                    </div>

                    <div class="product-content">
                        <div class="product-category-tag"><?= sanitize($item['category_name']) ?></div>
                        <h3 class="product-title">
                            <a href="product.php?id=<?= (int)$item['id'] ?>"><?= sanitize($item['name']) ?></a>
                        </h3>

                        <div class="product-meta">
                            <?= renderRatingStars($item['rating']) ?>
                            <span class="badge badge-<?= sanitize($item['status']) ?>">
                                <?= str_replace('_', ' ', sanitize($item['status'])) ?>
                            </span>
                        </div>

                        <p class="product-snippet">
                            <?= sanitize(substr($item['description'], 0, 110)) ?>...
                        </p>

                        <div class="product-price-row">
                            <div class="product-price"><?= formatPrice($item['price']) ?></div>
                            <form action="cart.php" method="POST" style="margin: 0;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <input type="hidden" name="selected_car" value="<?= sanitize($garageCar['display']) ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <!-- Setup Car in Garage -->
        <div class="empty-state-card" style="max-width: 650px; margin: 0 auto;">
            <div class="empty-state-icon">&#128663;</div>
            <h2>Park Your Car In The Garage</h2>
            <p>Select your vehicle platform below. We will automatically highlight every modification compatible with your chassis.</p>

            <form method="POST" action="garage.php" style="margin-top: 2rem; text-align: left;">
                <input type="hidden" name="set_garage_car" value="1">

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label">Select Car Brand</label>
                    <select name="garage_brand" id="gBrandSelect" class="form-control" onchange="updateGarageModel()" required>
                        <option value="">-- Choose Manufacturer --</option>
                        <?php foreach ($carMatrix as $brandName => $models): ?>
                            <option value="<?= sanitize($brandName) ?>"><?= sanitize($brandName) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 1.75rem;">
                    <label class="form-label">Select Model</label>
                    <select name="garage_model" id="gModelSelect" class="form-control" required>
                        <option value="">-- Select Model --</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    Save Car to Garage
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<script>
const CAR_DATA = <?= json_encode($carMatrix) ?>;

function updateGarageModel() {
    const brandSelect = document.getElementById('gBrandSelect');
    const modelSelect = document.getElementById('gModelSelect');
    const selected = brandSelect.value;
    
    modelSelect.innerHTML = '<option value="">-- Select Model --</option>';
    
    if (selected && CAR_DATA[selected]) {
        CAR_DATA[selected].forEach(model => {
            const opt = document.createElement('option');
            opt.value = model;
            opt.textContent = model;
            modelSelect.appendChild(opt);
        });
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
