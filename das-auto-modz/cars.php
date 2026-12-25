<?php
/**
 * DAS AUTO MODZ - Vehicle Platforms & Fitment Showcase
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Compatible Vehicles & Platforms | DAS AUTO MODZ';
$carMatrix = getCarBrandsAndModels();

$selectedBrand = trim($_GET['brand'] ?? '');
$selectedModel = trim($_GET['model'] ?? '');

$queryVehicle = trim($selectedBrand . ' ' . $selectedModel);
$matchingProducts = [];

if (!empty($selectedBrand)) {
    // Search for products compatible with this brand/model or Universal Fit
    $term = !empty($selectedModel) ? "%{$selectedModel}%" : "%{$selectedBrand}%";
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.compatible_cars LIKE :term 
           OR p.compatible_cars LIKE '%Universal Fit%'
        ORDER BY p.id ASC
    ");
    $stmt->execute([':term' => $term]);
    $matchingProducts = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-content">
    <div class="section-header">
        <div class="section-title-wrap">
            <span class="section-tag">VEHICLE PLATFORMS</span>
            <h1 class="page-title">BROWSE BY VEHICLE</h1>
            <p class="section-subtitle">Select your manufacturer and model to discover compatible aftermarket modifications</p>
        </div>
    </div>

    <!-- Vehicle Selector Filter Strip -->
    <div class="car-filter-box">
        <form method="GET" action="cars.php" class="car-filter-form">
            <div class="form-group">
                <label class="form-label">Manufacturer / Brand</label>
                <select name="brand" id="brandSelect" class="form-control" onchange="updateModelDropdown()">
                    <option value="">-- Choose Brand --</option>
                    <?php foreach ($carMatrix as $brandName => $models): ?>
                        <option value="<?= sanitize($brandName) ?>" <?= $selectedBrand === $brandName ? 'selected' : '' ?>>
                            <?= sanitize($brandName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Model</label>
                <select name="model" id="modelSelect" class="form-control">
                    <option value="">-- All Models --</option>
                    <?php if (!empty($selectedBrand) && isset($carMatrix[$selectedBrand])): ?>
                        <?php foreach ($carMatrix[$selectedBrand] as $mod): ?>
                            <option value="<?= sanitize($mod) ?>" <?= $selectedModel === $mod ? 'selected' : '' ?>>
                                <?= sanitize($mod) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group align-end">
                <button type="submit" class="btn btn-primary">Find Compatible Parts</button>
                <?php if ($selectedBrand): ?>
                    <a href="cars.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Quick Brand Pills -->
    <div class="brand-pills-row">
        <?php foreach (array_keys($carMatrix) as $brandName): ?>
            <a href="cars.php?brand=<?= urlencode($brandName) ?>" class="brand-pill <?= $selectedBrand === $brandName ? 'active' : '' ?>">
                <?= sanitize($brandName) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($selectedBrand)): ?>
        <div class="results-header" style="margin: 2.5rem 0 1.5rem;">
            <h2>
                Mods for <span class="highlight-red"><?= sanitize($selectedBrand) ?><?= $selectedModel ? ' ' . sanitize($selectedModel) : '' ?></span>
            </h2>
            <p class="section-subtitle">
                Found <?= count($matchingProducts) ?> component(s) verified for your chassis or Universal Fit.
            </p>
        </div>

        <?php if (empty($matchingProducts)): ?>
            <div class="empty-state-card">
                <h3>No Specific Upgrades Listed</h3>
                <p>We are constantly expanding our catalog for <?= sanitize($selectedBrand) ?>. You can also view universal fitment parts.</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">View All Modifications</a>
            </div>
        <?php else: ?>
            <div class="grid-products">
                <?php foreach ($matchingProducts as $item): ?>
                    <article class="product-card">
                        <div class="product-image-container">
                            <img src="<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['name']) ?>" class="product-card-img" onerror="this.src='images/products/placeholder.svg'">
                            <?php if (stripos($item['compatible_cars'] ?? '', 'Universal') !== false): ?>
                                <span class="badge-universal">UNIVERSAL FIT</span>
                            <?php else: ?>
                                <span class="badge-verified">VERIFIED FIT</span>
                            <?php endif; ?>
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
                                <a href="product.php?id=<?= (int)$item['id'] ?>&brand=<?= urlencode($selectedBrand) ?>&model=<?= urlencode($selectedModel) ?>" class="btn btn-primary btn-sm">
                                    Check &amp; Fit
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- Brand Platform Overview Grid -->
        <div class="grid-brand-cards" style="margin-top: 2rem;">
            <?php foreach ($carMatrix as $bName => $models): 
                $slug = strtolower(str_replace([' ', '-'], ['-', '-'], $bName));
            ?>
                <div class="brand-card">
                    <div class="brand-card-top">
                        <h3 class="brand-card-name"><?= sanitize($bName) ?></h3>
                        <span class="brand-card-badge"><?= count($models) ?> Models</span>
                    </div>
                    <div class="brand-models-list">
                        <?php foreach ($models as $m): ?>
                            <a href="cars.php?brand=<?= urlencode($bName) ?>&model=<?= urlencode($m) ?>" class="model-tag">
                                <?= sanitize($m) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="brand-card-footer">
                        <a href="cars.php?brand=<?= urlencode($bName) ?>" class="btn btn-outline-primary btn-sm" style="width: 100%; text-align: center;">
                            View <?= sanitize($bName) ?> Parts &rarr;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
const CAR_DATA = <?= json_encode($carMatrix) ?>;

function updateModelDropdown() {
    const brandSelect = document.getElementById('brandSelect');
    const modelSelect = document.getElementById('modelSelect');
    const selected = brandSelect.value;
    
    modelSelect.innerHTML = '<option value="">-- All Models --</option>';
    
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
