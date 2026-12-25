<?php
/**
 * DAS AUTO MODZ - Mod Finder System
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Build & Mod Finder | DAS AUTO MODZ';

// Filter criteria
$categoryFilter = (int)($_GET['category_id'] ?? 0);
$budgetFilter = (int)($_GET['budget'] ?? 0);
$buildGoal = $_GET['goal'] ?? '';

// Build prepared statement
$sql = "
    SELECT p.*, c.name AS category_name, c.slug AS category_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE 1=1
";
$params = [];

if ($categoryFilter > 0) {
    $sql .= " AND p.category_id = :cat_id";
    $params[':cat_id'] = $categoryFilter;
}

if ($budgetFilter > 0) {
    $sql .= " AND p.price <= :budget";
    $params[':budget'] = $budgetFilter;
}

if ($buildGoal === 'track') {
    $sql .= " AND (p.description LIKE '%track%' OR p.description LIKE '%race%' OR p.description LIKE '%downforce%')";
} elseif ($buildGoal === 'street') {
    $sql .= " AND (p.description LIKE '%street%' OR p.description LIKE '%daily%' OR p.price < 1000)";
} elseif ($buildGoal === 'aesthetic') {
    $sql .= " AND (c.slug IN ('car-wraps', 'spoilers', 'wings', 'headlights', 'tail-lights', 'led-lights', 'body-kits'))";
}

$sql .= " ORDER BY p.rating DESC, p.price ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$matchedProducts = $stmt->fetchAll();

$categories = getAllCategories($pdo);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Automotive Mod Finder</h1>
            <p class="section-subtitle">Match performance upgrades tailored to your build objective and budget</p>
        </div>
    </div>

    <!-- Mod Finder Form -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; margin-bottom: 3rem;">
        <form method="GET" action="mod-finder.php">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; align-items: flex-end;">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">1. Primary Build Goal</label>
                    <select name="goal" class="form-control">
                        <option value="">All Objectives</option>
                        <option value="track" <?= $buildGoal === 'track' ? 'selected' : '' ?>>Track Day / Time Attack</option>
                        <option value="street" <?= $buildGoal === 'street' ? 'selected' : '' ?>>Fast Street / Daily Driver</option>
                        <option value="aesthetic" <?= $buildGoal === 'aesthetic' ? 'selected' : '' ?>>Show Car / Aero &amp; Styling</option>
                    </select>
                </div>

                <div class="form-group" style="margin: 0;">
                    <label class="form-label">2. Target Component Group</label>
                    <select name="category_id" class="form-control">
                        <option value="0">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= $categoryFilter === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= sanitize($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin: 0;">
                    <label class="form-label">3. Max Budget Limit</label>
                    <select name="budget" class="form-control">
                        <option value="0">No Limit</option>
                        <option value="300" <?= $budgetFilter === 300 ? 'selected' : '' ?>>Under $300</option>
                        <option value="750" <?= $budgetFilter === 750 ? 'selected' : '' ?>>Under $750</option>
                        <option value="1500" <?= $budgetFilter === 1500 ? 'selected' : '' ?>>Under $1,500</option>
                        <option value="2500" <?= $budgetFilter === 2500 ? 'selected' : '' ?>>Under $2,500</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Run Mod Matcher &rarr;
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Section -->
    <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h3>Matched Recommendations (<?= count($matchedProducts) ?>)</h3>
        <?php if ($categoryFilter || $budgetFilter || $buildGoal): ?>
            <a href="mod-finder.php" class="btn btn-secondary btn-sm">Clear Criteria</a>
        <?php endif; ?>
    </div>

    <?php if (empty($matchedProducts)): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px dashed var(--border-color); margin-bottom: 3rem;">
            <h3>No Mods Matched Your Specifications</h3>
            <p style="margin: 1rem 0 1.5rem;">Try relaxing your budget ceiling or selecting a broader build objective.</p>
            <a href="mod-finder.php" class="btn btn-primary">Reset Mod Finder</a>
        </div>
    <?php else: ?>
        <div class="grid-products" style="margin-bottom: 4rem;">
            <?php foreach ($matchedProducts as $item): ?>
                <article class="product-card">
                    <div class="product-image-container">
                        <img src="<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['name']) ?>" class="product-card-img" onerror="this.src='images/products/placeholder.svg'">
                        <?php if (stripos($item['compatible_cars'] ?? '', 'Universal') !== false): ?>
                            <span class="badge-universal">UNIVERSAL FIT</span>
                        <?php else: ?>
                            <span class="badge-verified">VEHICLE SPECIFIC</span>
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

                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 0.8rem;">
                            <?= sanitize(substr($item['description'], 0, 110)) ?>...
                        </p>

                        <div class="product-price-row">
                            <div class="product-price"><?= formatPrice($item['price']) ?></div>
                            <a href="product.php?id=<?= (int)$item['id'] ?>" class="btn btn-primary btn-sm">Inspect</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
