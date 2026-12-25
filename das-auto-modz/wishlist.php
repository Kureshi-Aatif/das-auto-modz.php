<?php
/**
 * DAS AUTO MODZ - Wishlist Management
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'My Wishlist | DAS AUTO MODZ';
$user = currentUser();

// If action is requested via GET or POST
$action = $_REQUEST['action'] ?? '';
$productId = (int)($_REQUEST['product_id'] ?? 0);

if ($action === 'add' && $productId > 0) {
    if (!$user) {
        setFlashMessage('info', 'Please sign in to save modifications to your wishlist.');
        header('Location: login.php?redirect=' . urlencode('wishlist.php?action=add&product_id=' . $productId));
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (:uid, :pid)");
        $stmt->execute([':uid' => $user['id'], ':pid' => $productId]);
        setFlashMessage('success', 'Modification added to your wishlist.');
    } catch (PDOException $e) {
        setFlashMessage('error', 'Could not update wishlist.');
    }

    // Redirect back to referring page or wishlist
    $referer = $_SERVER['HTTP_REFERER'] ?? 'wishlist.php';
    header('Location: ' . $referer);
    exit;
}

if ($action === 'remove' && $productId > 0 && $user) {
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = :uid AND product_id = :pid");
    $stmt->execute([':uid' => $user['id'], ':pid' => $productId]);
    setFlashMessage('warning', 'Item removed from your wishlist.');
    header('Location: wishlist.php');
    exit;
}

// Fetch wishlist items
$wishlistItems = [];
if ($user) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug, w.created_at AS saved_at
        FROM wishlist w
        JOIN products p ON w.product_id = p.id
        JOIN categories c ON p.category_id = c.id
        WHERE w.user_id = :uid
        ORDER BY w.id DESC
    ");
    $stmt->execute([':uid' => $user['id']]);
    $wishlistItems = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container page-content">
    <div class="section-header">
        <div class="section-title-wrap">
            <span class="section-tag">SAVED MODIFICATIONS</span>
            <h1 class="page-title">MY WISHLIST</h1>
            <p class="section-subtitle">Keep track of your dream performance upgrades and styling components</p>
        </div>
        <div>
            <a href="products.php" class="btn btn-secondary btn-sm">Explore More Parts &rarr;</a>
        </div>
    </div>

    <?php if (!$user): ?>
        <div class="empty-state-card">
            <div class="empty-state-icon">&#128274;</div>
            <h3>Sign In to View Your Wishlist</h3>
            <p>Save your favorite performance mods across devices by logging into your DAS AUTO MODZ account.</p>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center;">
                <a href="login.php?redirect=wishlist.php" class="btn btn-primary">Sign In</a>
                <a href="register.php" class="btn btn-secondary">Create Account</a>
            </div>
        </div>
    <?php elseif (empty($wishlistItems)): ?>
        <div class="empty-state-card">
            <div class="empty-state-icon">&#128156;</div>
            <h3>Your Wishlist is Empty</h3>
            <p>Browse our curated catalog of wheels, titanium exhausts, spoilers, and performance parts to save your build list.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top: 1.5rem;">Browse Modifications</a>
        </div>
    <?php else: ?>
        <div class="grid-products">
            <?php foreach ($wishlistItems as $item): ?>
                <article class="product-card">
                    <div class="product-image-container">
                        <img src="<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['name']) ?>" class="product-card-img" onerror="this.src='images/products/placeholder.svg'">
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

                        <?php if (!empty($item['compatible_cars'])): ?>
                            <div class="compat-snippet">
                                <span class="compat-icon">&#10003;</span>
                                <span class="compat-text"><?= sanitize(substr($item['compatible_cars'], 0, 42)) ?><?= strlen($item['compatible_cars']) > 42 ? '...' : '' ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="product-price-row">
                            <div class="product-price"><?= formatPrice($item['price']) ?></div>
                            <div style="display: flex; gap: 0.5rem;">
                                <form action="cart.php" method="POST" style="margin: 0;">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm" title="Add to Cart">&#128722;</button>
                                </form>
                                <a href="wishlist.php?action=remove&product_id=<?= (int)$item['id'] ?>" class="btn btn-outline-danger btn-sm" title="Remove from Wishlist" onclick="return confirm('Remove this item from your wishlist?');">&#10005;</a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
