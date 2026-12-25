<?php
/**
 * DAS AUTO MODZ - Product Catalog (Shop Mods)
 * Tagline: MOD YOUR RIDE.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Shop Mods | DAS AUTO MODZ';

// Simple category definitions requested by user
$simpleCategories = [
    'all' => ['name' => 'ALL', 'slug' => 'all'],
    'wheels' => ['name' => 'WHEELS', 'slug' => 'wheels', 'db_slugs' => ['alloy-wheels']],
    'tyres' => ['name' => 'TYRES', 'slug' => 'tyres', 'db_slugs' => ['tyres']],
    'spoilers' => ['name' => 'SPOILERS', 'slug' => 'spoilers', 'db_slugs' => ['spoilers']],
    'wings' => ['name' => 'WINGS', 'slug' => 'wings', 'db_slugs' => ['wings']],
    'exhaust' => ['name' => 'EXHAUST', 'slug' => 'exhaust', 'db_slugs' => ['exhaust']],
    'lighting' => ['name' => 'LIGHTING', 'slug' => 'lighting', 'db_slugs' => ['lighting', 'headlights', 'tail-lights', 'led-lights']],
    'wraps' => ['name' => 'WRAPS', 'slug' => 'wraps', 'db_slugs' => ['car-wraps']],
    'turbo' => ['name' => 'TURBO', 'slug' => 'turbo', 'db_slugs' => ['turbo']],
    'performance' => ['name' => 'PERFORMANCE', 'slug' => 'performance', 'db_slugs' => ['performance']],
    'body-kits' => ['name' => 'BODY KITS', 'slug' => 'body-kits', 'db_slugs' => ['body-kits']],
    'suspension' => ['name' => 'SUSPENSION', 'slug' => 'suspension', 'db_slugs' => ['suspension']],
    'brakes' => ['name' => 'BRAKES', 'slug' => 'brakes', 'db_slugs' => ['brakes']],
    'interior' => ['name' => 'INTERIOR', 'slug' => 'interior', 'db_slugs' => ['interior']]
];

$selectedCategory = strtolower(trim($_GET['category'] ?? 'all'));
if (!array_key_exists($selectedCategory, $simpleCategories)) {
    // Check if it matches an exact DB slug like alloy-wheels or car-wraps
    foreach ($simpleCategories as $key => $data) {
        if (isset($data['db_slugs']) && in_array($selectedCategory, $data['db_slugs'], true)) {
            $selectedCategory = $key;
            break;
        }
    }
}

$searchKeyword = trim($_GET['q'] ?? '');
$sortBy = $_GET['sort'] ?? 'newest';

// Dynamic query construction
$sql = "
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.status != 'discontinued'
";
$params = [];

if ($selectedCategory !== 'all' && isset($simpleCategories[$selectedCategory]['db_slugs'])) {
    $dbSlugs = $simpleCategories[$selectedCategory]['db_slugs'];
    $placeholders = [];
    foreach ($dbSlugs as $i => $slugVal) {
        $ph = ":slug_{$i}";
        $placeholders[] = $ph;
        $params[$ph] = $slugVal;
    }
    $sql .= " AND c.slug IN (" . implode(',', $placeholders) . ")";
}

if (!empty($searchKeyword)) {
    $sql .= " AND (p.name LIKE :kw OR p.description LIKE :kw OR p.compatible_cars LIKE :kw)";
    $params[':kw'] = '%' . $searchKeyword . '%';
}

switch ($sortBy) {
    case 'price_asc':
        $sql .= " ORDER BY p.price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY p.price DESC";
        break;
    case 'rating':
        $sql .= " ORDER BY p.rating DESC";
        break;
    case 'newest':
    default:
        $sql .= " ORDER BY p.id DESC";
        break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-content">
    <!-- Page Header & Tagline -->
    <div class="section-header">
        <div class="section-title-wrap">
            <span class="section-tag">CATALOG</span>
            <h1 class="page-title">SHOP MODS</h1>
            <p class="section-subtitle">Aggressive aftermarket components. Precision engineered. Built around your car.</p>
        </div>
        <div class="header-action-meta">
            <span>Displaying <strong><?= count($products) ?></strong> Modification Upgrades</span>
        </div>
    </div>

    <!-- Category Pills Filter Strip -->
    <div class="category-pills-bar">
        <?php foreach ($simpleCategories as $key => $cat): ?>
            <a href="products.php?category=<?= urlencode($cat['slug']) ?><?= $searchKeyword ? '&q=' . urlencode($searchKeyword) : '' ?>" 
               class="cat-pill <?= $selectedCategory === $key ? 'active' : '' ?>">
                <?= sanitize($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="catalog-toolbar">
        <form method="GET" action="products.php" class="toolbar-form">
            <?php if ($selectedCategory !== 'all'): ?>
                <input type="hidden" name="category" value="<?= sanitize($selectedCategory) ?>">
            <?php endif; ?>

            <div class="search-input-group">
                <input type="text" name="q" value="<?= sanitize($searchKeyword) ?>" placeholder="Search wheels, exhaust, spoiler, M4..." class="form-control">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>

            <div class="sort-select-group">
                <label class="sort-label">Sort By:</label>
                <select name="sort" class="form-control sort-select" onchange="this.form.submit()">
                    <option value="newest" <?= $sortBy === 'newest' ? 'selected' : '' ?>>Latest Arrivals</option>
                    <option value="price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="rating" <?= $sortBy === 'rating' ? 'selected' : '' ?>>Highest Rated</option>
                </select>
            </div>

            <?php if ($selectedCategory !== 'all' || !empty($searchKeyword) || $sortBy !== 'newest'): ?>
                <a href="products.php" class="btn btn-secondary">Reset Filters</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="empty-state-card">
            <div class="empty-state-icon">&#128270;</div>
            <h3>No Modifications Found</h3>
            <p>We could not find any upgrades matching your criteria. Try resetting filters or searching with a different term.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top: 1.5rem;">View All Upgrades</a>
        </div>
    <?php else: ?>
        <div class="grid-products">
            <?php foreach ($products as $item): ?>
                <article class="product-card">
                    <div class="product-image-container">
                        <img src="<?= sanitize($item['image_path']) ?>" 
                             alt="<?= sanitize($item['name']) ?>" 
                             class="product-card-img" 
                             onerror="this.src='images/products/placeholder.svg'">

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

                        <p class="product-snippet">
                            <?= sanitize(substr($item['description'], 0, 110)) ?>...
                        </p>

                        <?php if (!empty($item['compatible_cars'])): ?>
                            <div class="compat-snippet">
                                <span class="compat-icon">&#128663;</span>
                                <span class="compat-text"><?= sanitize(substr($item['compatible_cars'], 0, 38)) ?><?= strlen($item['compatible_cars']) > 38 ? '...' : '' ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="product-price-row">
                            <div class="product-price"><?= formatPrice($item['price']) ?></div>
                            <div class="product-action-btns">
                                <a href="wishlist.php?action=add&product_id=<?= (int)$item['id'] ?>" class="btn-icon-action" title="Save to Wishlist">
                                    &#128156;
                                </a>
                                <form action="cart.php" method="POST" style="margin: 0; display: inline;">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm" title="Add to Cart">
                                        &#128722;
                                    </button>
                                </form>
                                <a href="product.php?id=<?= (int)$item['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
