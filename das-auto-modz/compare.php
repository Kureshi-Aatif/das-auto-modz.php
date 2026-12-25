<?php
/**
 * DAS AUTO MODZ - Product Comparison Engine
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Side-by-Side Mod Comparison | DAS AUTO MODZ';

// Session-based comparison list
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['compare_ids'])) {
    $_SESSION['compare_ids'] = [1, 17]; // Defaults: Apex vs Volk wheels for demonstration
}

// Add item to comparison list
if (isset($_GET['add'])) {
    $addId = (int)$_GET['add'];
    if ($addId > 0 && !in_array($addId, $_SESSION['compare_ids'], true)) {
        if (count($_SESSION['compare_ids']) >= 4) {
            array_shift($_SESSION['compare_ids']); // Keep max 4
        }
        $_SESSION['compare_ids'][] = $addId;
    }
    header('Location: compare.php');
    exit;
}

// Remove item from comparison
if (isset($_GET['remove'])) {
    $remId = (int)$_GET['remove'];
    $_SESSION['compare_ids'] = array_values(array_filter($_SESSION['compare_ids'], fn($id) => $id !== $remId));
    header('Location: compare.php');
    exit;
}

// Clear all
if (isset($_GET['clear'])) {
    $_SESSION['compare_ids'] = [];
    header('Location: compare.php');
    exit;
}

// Fetch products in comparison list using prepared statement with placeholders
$comparedProducts = [];
if (!empty($_SESSION['compare_ids'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['compare_ids']), '?'));
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.id IN ({$placeholders})
    ");
    $stmt->execute($_SESSION['compare_ids']);
    $comparedProducts = $stmt->fetchAll();
}

// Fetch all products for selection dropdown
$allProducts = $pdo->query("SELECT id, name, price FROM products ORDER BY name ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Component Comparison Matrix</h1>
            <p class="section-subtitle">Side-by-side engineering comparison evaluated directly from MySQL specifications</p>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <form method="GET" action="compare.php" style="display: flex; gap: 0.5rem;">
                <select name="add" class="form-control" style="font-size: 0.85rem; max-width: 250px;">
                    <option value="">+ Add Mod to Compare</option>
                    <?php foreach ($allProducts as $p): ?>
                        <option value="<?= (int)$p['id'] ?>">
                            <?= sanitize($p['name']) ?> (<?= formatPrice($p['price']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Add</button>
            </form>
            <?php if (!empty($comparedProducts)): ?>
                <a href="compare.php?clear=1" class="btn btn-outline-primary btn-sm">Clear</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($comparedProducts)): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px dashed var(--border-color); margin-bottom: 3rem;">
            <h3>No Upgrades Selected for Comparison</h3>
            <p style="margin: 1rem 0 1.5rem;">Select products from the catalog to analyze technical specs side by side.</p>
            <a href="products.php" class="btn btn-primary">Browse Catalog</a>
        </div>
    <?php else: ?>
        <div class="table-responsive" style="margin-bottom: 4rem;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 20%; background: #0c0e12;">Parameter</th>
                        <?php foreach ($comparedProducts as $prod): ?>
                            <th style="text-align: center; min-width: 220px;">
                                <div style="margin-bottom: 0.5rem;">
                                    <a href="compare.php?remove=<?= (int)$prod['id'] ?>" style="color: var(--color-red); font-size: 0.75rem; text-transform: uppercase;">[Remove]</a>
                                </div>
                                <div style="margin-bottom: 0.75rem;">
                                    <img src="<?= sanitize($prod['image_path']) ?>" alt="<?= sanitize($prod['name']) ?>" style="width: 100px; height: 75px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color);" onerror="this.src='images/products/placeholder.svg'">
                                </div>
                                <div style="font-size: 1.1rem; color: #fff; margin-bottom: 0.25rem;">
                                    <a href="product.php?id=<?= (int)$prod['id'] ?>"><?= sanitize($prod['name']) ?></a>
                                </div>
                                <div style="color: var(--color-red); font-size: 0.75rem;">
                                    <?= sanitize($prod['category_name']) ?>
                                </div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Price</strong></td>
                        <?php foreach ($comparedProducts as $prod): ?>
                            <td style="text-align: center; font-size: 1.25rem; font-weight: 700; color: #fff;">
                                <?= formatPrice($prod['price']) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><strong>Customer Rating</strong></td>
                        <?php foreach ($comparedProducts as $prod): ?>
                            <td style="text-align: center;">
                                <?= renderRatingStars($prod['rating']) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><strong>Stock Status</strong></td>
                        <?php foreach ($comparedProducts as $prod): ?>
                            <td style="text-align: center;">
                                <span class="badge badge-<?= sanitize($prod['status']) ?>">
                                    <?= str_replace('_', ' ', sanitize($prod['status'])) ?> (<?= (int)$prod['stock'] ?>)
                                </span>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><strong>Specifications</strong></td>
                        <?php foreach ($comparedProducts as $prod): 
                            $specs = json_decode($prod['specifications'] ?? '{}', true) ?: [];
                        ?>
                            <td style="font-size: 0.85rem; line-height: 1.8;">
                                <?php foreach ($specs as $k => $v): ?>
                                    <div><strong><?= sanitize($k) ?>:</strong> <?= sanitize((string)$v) ?></div>
                                <?php endforeach; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><strong>Vehicle Fitment</strong></td>
                        <?php foreach ($comparedProducts as $prod): ?>
                            <td style="text-align: center; font-size: 0.85rem; color: #00d26a;">
                                <?= sanitize($prod['compatible_cars'] ?? 'Universal Fit') ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><strong>Action</strong></td>
                        <?php foreach ($comparedProducts as $prod): ?>
                            <td style="text-align: center;">
                                <a href="product.php?id=<?= (int)$prod['id'] ?>" class="btn btn-primary btn-sm">
                                    View Full Specs
                                </a>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
