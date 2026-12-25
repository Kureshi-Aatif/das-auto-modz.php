<?php
/**
 * DAS AUTO MODZ - Product Detail & Car Compatibility Check
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$productId = (int)($_GET['id'] ?? 0);
$productSlug = trim($_GET['slug'] ?? '');

// Fetch product details
if ($productId > 0) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.id = :id
    ");
    $stmt->execute([':id' => $productId]);
} elseif (!empty($productSlug)) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.slug = :slug
    ");
    $stmt->execute([':slug' => $productSlug]);
} else {
    // Default to first product if none specified
    $stmt = $pdo->query("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        ORDER BY p.id ASC LIMIT 1
    ");
}

$product = $stmt->fetch();

if (!$product) {
    $pageTitle = 'Product Not Found | DAS AUTO MODZ';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container page-content" style="text-align: center; padding: 6rem 1.5rem;">';
    echo '<h2 class="page-title">MODIFICATION NOT FOUND</h2>';
    echo '<p style="margin: 1rem 0 2rem; color: var(--text-muted);">The requested component could not be located in our database.</p>';
    echo '<a href="products.php" class="btn btn-primary">Return to Catalog</a>';
    echo '</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = sanitize($product['name']) . ' | DAS AUTO MODZ';
$specifications = json_decode($product['specifications'] ?? '{}', true) ?: [];
$compatibleCars = $product['compatible_cars'] ?? '';
$isUniversal = isUniversalFit($compatibleCars);

// Car models matrix
$carMatrix = getCarBrandsAndModels();

// Pre-fill brand/model if passed from query or garage session
$prefilledBrand = trim($_GET['brand'] ?? ($_SESSION['garage_car']['brand'] ?? ''));
$prefilledModel = trim($_GET['model'] ?? ($_SESSION['garage_car']['model'] ?? ''));

// Fetch 3 related products
$relStmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = :cat_id AND p.id != :prod_id
    LIMIT 3
");
$relStmt->execute([
    ':cat_id' => $product['category_id'],
    ':prod_id' => $product['id']
]);
$relatedProducts = $relStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-content">
    <!-- Breadcrumbs -->
    <div class="breadcrumb-trail">
        <a href="index.php">Home</a>
        <span class="bc-sep">&gt;</span>
        <a href="products.php">Shop Mods</a>
        <span class="bc-sep">&gt;</span>
        <a href="products.php?category=<?= sanitize($product['category_slug']) ?>"><?= sanitize($product['category_name']) ?></a>
        <span class="bc-sep">&gt;</span>
        <span class="bc-current"><?= sanitize($product['name']) ?></span>
    </div>

    <!-- Product Layout Grid -->
    <div class="product-detail-grid">
        <!-- Left: Large Product Image -->
        <div class="product-gallery-pane">
            <div class="product-main-image-wrap">
                <?php if ($product['featured']): ?>
                    <span class="product-badge-featured">FEATURED UPGRADE</span>
                <?php endif; ?>

                <?php if ($isUniversal): ?>
                    <span class="badge-universal-tag">UNIVERSAL FIT</span>
                <?php endif; ?>

                <img src="<?= sanitize($product['image_path']) ?>" 
                     alt="<?= sanitize($product['name']) ?>" 
                     id="mainProductImage"
                     class="product-detail-img"
                     onerror="this.src='images/products/placeholder.svg'">
            </div>

            <div class="product-quick-specs-bar">
                <div class="spec-pill">
                    <span class="pill-label">ITEM ID</span>
                    <span class="pill-val">#<?= (int)$product['id'] ?></span>
                </div>
                <div class="spec-pill">
                    <span class="pill-label">SKU</span>
                    <span class="pill-val">DAM-<?= str_pad((string)$product['id'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="spec-pill">
                    <span class="pill-label">FITMENT</span>
                    <span class="pill-val"><?= $isUniversal ? 'Universal' : 'Vehicle Specific' ?></span>
                </div>
            </div>
        </div>

        <!-- Right: Details & Compatibility -->
        <div class="product-info-pane">
            <div class="product-category-eyebrow">
                <?= sanitize($product['category_name']) ?>
            </div>

            <h1 class="product-detail-title"><?= sanitize($product['name']) ?></h1>

            <div class="product-ratings-row">
                <?= renderRatingStars($product['rating']) ?>
                <span class="review-count-text">(<?= (int)$product['review_count'] ?> Verified Tuner Reviews)</span>
                <span class="stock-status-pill stock-<?= sanitize($product['status']) ?>">
                    &#9679; <?= strtoupper(str_replace('_', ' ', sanitize($product['status']))) ?> (<?= (int)$product['stock'] ?> in stock)
                </span>
            </div>

            <div class="product-price-display">
                <?= formatPrice($product['price']) ?>
            </div>

            <div class="product-short-desc">
                <?= nl2br(sanitize($product['description'])) ?>
            </div>

            <!-- UNIVERSAL FIT BANNER (if universal) -->
            <?php if ($isUniversal): ?>
                <div class="universal-fit-banner">
                    <span class="fit-check-icon">&#10003;</span>
                    <div>
                        <strong>Universal Fit</strong>
                        <p>This modification is engineered with standard multi-platform specifications to fit all vehicle platforms.</p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- SELECT YOUR CAR SECTION -->
            <div class="compatibility-checker-box">
                <div class="checker-header">
                    <span class="checker-icon">&#128663;</span>
                    <div>
                        <h3 class="checker-title">SELECT YOUR CAR</h3>
                        <p class="checker-sub">Verify compatibility with your exact vehicle before ordering</p>
                    </div>
                </div>

                <div class="checker-fields">
                    <div class="form-group">
                        <label class="form-label" for="carBrandSelect">Brand</label>
                        <select id="carBrandSelect" class="form-control checker-select" onchange="onBrandChange()">
                            <option value="">[ Select Brand ▼ ]</option>
                            <?php foreach ($carMatrix as $bName => $models): ?>
                                <option value="<?= sanitize($bName) ?>" <?= $prefilledBrand === $bName ? 'selected' : '' ?>>
                                    <?= sanitize($bName) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="carModelSelect">Model</label>
                        <select id="carModelSelect" class="form-control checker-select">
                            <option value="">[ Select Model ▼ ]</option>
                            <?php if (!empty($prefilledBrand) && isset($carMatrix[$prefilledBrand])): ?>
                                <?php foreach ($carMatrix[$prefilledBrand] as $m): ?>
                                    <option value="<?= sanitize($m) ?>" <?= $prefilledModel === $m ? 'selected' : '' ?>>
                                        <?= sanitize($m) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="checker-action-row">
                    <button type="button" class="btn btn-outline-primary" id="btnCheckFitment" onclick="runCompatibilityCheck()">
                        CHECK COMPATIBILITY
                    </button>
                    <?php if (!empty($compatibleCars)): ?>
                        <span class="listed-compat-hint" title="<?= sanitize($compatibleCars) ?>">
                            Supported: <?= sanitize(substr($compatibleCars, 0, 36)) ?><?= strlen($compatibleCars) > 36 ? '...' : '' ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- LIVE COMPATIBILITY FEEDBACK CONTAINER -->
                <div id="compatibilityResult" class="compatibility-result-box" style="display: none;"></div>
            </div>

            <!-- ADD TO CART & WISHLIST FORM -->
            <form action="cart.php" method="POST" id="addToCartForm" class="product-purchase-form">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input type="hidden" name="selected_car" id="selectedCarInput" value="<?= sanitize($prefilledBrand ? ($prefilledBrand . ' ' . $prefilledModel) : '') ?>">

                <div class="purchase-controls-row">
                    <div class="qty-field-wrap">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="productQty" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>" class="form-control qty-input">
                    </div>

                    <div class="btn-purchase-wrap">
                        <button type="submit" id="btnAddToCart" class="btn btn-primary btn-lg btn-add-cart">
                            &#128722; ADD TO CART
                        </button>
                    </div>

                    <div class="btn-wishlist-wrap">
                        <a href="wishlist.php?action=add&product_id=<?= (int)$product['id'] ?>" class="btn btn-secondary btn-lg btn-add-wishlist" title="Save to Wishlist">
                            &#128156; ADD TO WISHLIST
                        </a>
                    </div>
                </div>

                <!-- Incompatible Warning Blocker Message -->
                <div id="incompatibleCartNotice" class="incompatible-cart-notice" style="display: none;">
                    &#9888; <strong>Fitment Warning:</strong> This product is not verified for the selected vehicle. Add to Cart is disabled to prevent ordering incompatible parts.
                </div>
            </form>
        </div>
    </div>

    <!-- TECHNICAL SPECIFICATIONS TABLE -->
    <?php if (!empty($specifications)): ?>
        <div class="product-specs-section">
            <h2 class="section-title">Technical Specifications</h2>
            <div class="specs-table-wrap">
                <table class="data-table">
                    <tbody>
                        <?php foreach ($specifications as $key => $val): ?>
                            <tr>
                                <th style="width: 35%;"><?= sanitize($key) ?></th>
                                <td><?= sanitize((string)$val) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!empty($compatibleCars)): ?>
                            <tr>
                                <th>Verified Vehicle Fitment</th>
                                <td class="highlight-red"><strong><?= sanitize($compatibleCars) ?></strong></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- RELATED PRODUCTS -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="related-products-section" style="margin-top: 4rem;">
            <div class="section-header">
                <div class="section-title-wrap">
                    <span class="section-tag">COMPLEMENTARY UPGRADES</span>
                    <h2>Related Modifications</h2>
                </div>
                <a href="products.php?category=<?= sanitize($product['category_slug']) ?>" class="btn btn-secondary btn-sm">
                    View More <?= sanitize($product['category_name']) ?> &rarr;
                </a>
            </div>

            <div class="grid-products">
                <?php foreach ($relatedProducts as $relItem): ?>
                    <article class="product-card">
                        <div class="product-image-container">
                            <img src="<?= sanitize($relItem['image_path']) ?>" alt="<?= sanitize($relItem['name']) ?>" class="product-card-img" onerror="this.src='images/products/placeholder.svg'">
                        </div>

                        <div class="product-content">
                            <div class="product-category-tag"><?= sanitize($relItem['category_name']) ?></div>
                            <h3 class="product-title">
                                <a href="product.php?id=<?= (int)$relItem['id'] ?>"><?= sanitize($relItem['name']) ?></a>
                            </h3>

                            <div class="product-meta">
                                <?= renderRatingStars($relItem['rating']) ?>
                            </div>

                            <div class="product-price-row">
                                <div class="product-price"><?= formatPrice($relItem['price']) ?></div>
                                <a href="product.php?id=<?= (int)$relItem['id'] ?>" class="btn btn-primary btn-sm">View Product</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Car Models Matrix
const CAR_MATRIX = <?= json_encode($carMatrix) ?>;
const PRODUCT_COMPATIBLE_CARS = <?= json_encode($compatibleCars) ?>;
const IS_UNIVERSAL = <?= json_encode($isUniversal) ?>;

function onBrandChange() {
    const brandSelect = document.getElementById('carBrandSelect');
    const modelSelect = document.getElementById('carModelSelect');
    const selectedBrand = brandSelect.value;

    modelSelect.innerHTML = '<option value="">[ Select Model ▼ ]</option>';

    if (selectedBrand && CAR_MATRIX[selectedBrand]) {
        CAR_MATRIX[selectedBrand].forEach(m => {
            const opt = document.createElement('option');
            opt.value = m;
            opt.textContent = m;
            modelSelect.appendChild(opt);
        });
    }
    
    // Clear previous check result when brand changes
    document.getElementById('compatibilityResult').style.display = 'none';
    enableAddToCart();
}

function runCompatibilityCheck() {
    const brandSelect = document.getElementById('carBrandSelect');
    const modelSelect = document.getElementById('carModelSelect');
    const resultBox = document.getElementById('compatibilityResult');
    const selectedCarInput = document.getElementById('selectedCarInput');
    const brand = brandSelect.value.trim();
    const model = modelSelect.value.trim();

    if (!brand) {
        resultBox.style.display = 'block';
        resultBox.className = 'compatibility-result-box compat-warning';
        resultBox.innerHTML = '<strong>Please select a vehicle brand</strong> to check compatibility.';
        return;
    }

    const selectedCarText = model ? (brand + ' ' + model) : brand;
    selectedCarInput.value = selectedCarText;

    // Check universal fit
    if (IS_UNIVERSAL) {
        resultBox.style.display = 'block';
        resultBox.className = 'compatibility-result-box compat-success';
        resultBox.innerHTML = '<span class="result-icon">&#10003;</span> <div><strong>✓ Universal Fit</strong><br><span style="font-size:0.88rem; color:#00d26a;">Compatible with your selected car (' + escapeHtml(selectedCarText) + ')</span></div>';
        enableAddToCart();
        return;
    }

    // Check against listed compatible cars
    const compatStr = (PRODUCT_COMPATIBLE_CARS || '').toLowerCase();
    const targetBrand = brand.toLowerCase();
    const targetModel = model.toLowerCase();
    const targetFull = selectedCarText.toLowerCase();

    let isCompatible = false;

    if (compatStr.includes('universal')) {
        isCompatible = true;
    } else if (targetFull && compatStr.includes(targetFull)) {
        isCompatible = true;
    } else if (targetModel && targetModel.length >= 2 && compatStr.includes(targetModel)) {
        isCompatible = true;
    }

    resultBox.style.display = 'block';

    if (isCompatible) {
        resultBox.className = 'compatibility-result-box compat-success';
        resultBox.innerHTML = '<span class="result-icon">&#10003;</span> <div><strong>✓ Compatible with ' + escapeHtml(selectedCarText) + '</strong><br><span style="font-size:0.88rem; color:#00d26a;">Compatible with your selected car</span></div>';
        enableAddToCart();
    } else {
        resultBox.className = 'compatibility-result-box compat-error';
        resultBox.innerHTML = '<span class="result-icon">&#10005;</span> <div><strong>✕ This product is not listed as compatible with ' + escapeHtml(selectedCarText) + '.</strong><br><span style="font-size:0.88rem; color:#ff6b6b;">This product is not listed as compatible with this vehicle.</span></div>';
        disableAddToCart();
    }
}

function disableAddToCart() {
    const btn = document.getElementById('btnAddToCart');
    const notice = document.getElementById('incompatibleCartNotice');
    btn.disabled = true;
    btn.classList.add('btn-disabled');
    notice.style.display = 'block';
}

function enableAddToCart() {
    const btn = document.getElementById('btnAddToCart');
    const notice = document.getElementById('incompatibleCartNotice');
    btn.disabled = false;
    btn.classList.remove('btn-disabled');
    notice.style.display = 'none';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Auto-run if prefilled
window.addEventListener('DOMContentLoaded', () => {
    const brand = document.getElementById('carBrandSelect').value;
    const model = document.getElementById('carModelSelect').value;
    if (brand && model) {
        runCompatibilityCheck();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
