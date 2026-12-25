<?php
/**
 * DAS AUTO MODZ - User Account Dashboard
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

requireLogin();

$currentUser = currentUser();
$pageTitle = 'My Account | DAS AUTO MODZ';

// Fetch fresh profile from users table
$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$userStmt->execute([':id' => $currentUser['id']]);
$userProfile = $userStmt->fetch();

// Fetch user orders
$orderStmt = $pdo->prepare("
    SELECT * FROM orders 
    WHERE user_id = :uid 
    ORDER BY id DESC 
    LIMIT 5
");
$orderStmt->execute([':uid' => $currentUser['id']]);
$userOrders = $orderStmt->fetchAll();

// Fetch wishlist items
$wishlistStmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, w.created_at AS added_at
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE w.user_id = :uid
    ORDER BY w.id DESC
");
$wishlistStmt->execute([':uid' => $currentUser['id']]);
$wishlistItems = $wishlistStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem;">
    <!-- Profile Header Banner -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <h1 style="font-size: 2.2rem; margin: 0;"><?= sanitize($userProfile['full_name']) ?></h1>
                <span class="badge <?= $userProfile['role'] === 'admin' ? 'badge-low_stock' : 'badge-in_stock' ?>">
                    <?= strtoupper(sanitize($userProfile['role'])) ?>
                </span>
            </div>
            <p style="margin: 0; color: var(--text-muted);">
                Username: <strong><?= sanitize($userProfile['username']) ?></strong> &bull; 
                Email: <strong><?= sanitize($userProfile['email']) ?></strong> &bull; 
                Member since <?= date('M Y', strtotime($userProfile['created_at'])) ?>
            </p>
        </div>

        <div style="display: flex; gap: 1rem;">
            <a href="orders.php" class="btn btn-secondary btn-sm">All Orders</a>
            <a href="logout.php" class="btn btn-outline-primary btn-sm">Sign Out</a>
        </div>
    </div>

    <!-- Account Details Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: flex-start; margin-bottom: 3rem;">
        <!-- Left: Recent Orders -->
        <div>
            <div class="section-header">
                <div class="section-title-wrap">
                    <h3>Recent Build Orders</h3>
                    <p class="section-subtitle">Queried from <code>orders</code> table</p>
                </div>
                <a href="orders.php" class="btn btn-secondary btn-sm">View All</a>
            </div>

            <?php if (empty($userOrders)): ?>
                <div style="background: var(--bg-card); border: 1px dashed var(--border-color); padding: 2rem; text-align: center; border-radius: var(--radius-md);">
                    <p>No orders placed yet.</p>
                    <a href="products.php" class="btn btn-primary btn-sm" style="margin-top: 1rem;">Browse Modifications</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($userOrders as $order): ?>
                                <tr>
                                    <td><strong><?= sanitize($order['order_number']) ?></strong></td>
                                    <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                    <td><?= formatPrice($order['total_amount']) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $order['status'] === 'completed' ? 'in_stock' : ($order['status'] === 'processing' ? 'low_stock' : 'out_of_stock') ?>">
                                            <?= strtoupper(sanitize($order['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= strtoupper(sanitize($order['payment_status'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- Saved Wishlist Items -->
            <div style="margin-top: 3rem;">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <h3>Saved Wishlist Mods</h3>
                        <p class="section-subtitle">Queried from <code>wishlist</code> table</p>
                    </div>
                </div>

                <?php if (empty($wishlistItems)): ?>
                    <div style="background: var(--bg-card); border: 1px dashed var(--border-color); padding: 2rem; text-align: center; border-radius: var(--radius-md);">
                        <p>Your wishlist is currently empty.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($wishlistItems as $wItem): ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; gap: 0.85rem; align-items: center;">
                                                <img src="<?= sanitize($wItem['image_path']) ?>" alt="<?= sanitize($wItem['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color);" onerror="this.src='images/products/placeholder.svg'">
                                                <div>
                                                    <strong><?= sanitize($wItem['name']) ?></strong>
                                                    <div style="font-size: 0.75rem; color: #00d26a;"><?= sanitize($wItem['compatible_cars'] ?? 'Universal Fit') ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= sanitize($wItem['category_name']) ?></td>
                                        <td><?= formatPrice($wItem['price']) ?></td>
                                        <td>
                                            <a href="product.php?id=<?= (int)$wItem['id'] ?>" class="btn btn-primary btn-sm">Inspect</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Profile Quick Info -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem;">
            <h4 style="margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Security & Role Info</h4>
            <div style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.8;">
                <div>User ID: <code>#<?= (int)$userProfile['id'] ?></code></div>
                <div>Account Role: <strong><?= sanitize($userProfile['role']) ?></strong></div>
                <div>Status: <span style="color: var(--color-green); font-weight: bold;"><?= strtoupper(sanitize($userProfile['status'])) ?></span></div>
                <div>Phone: <?= sanitize($userProfile['phone'] ?? 'Not set') ?></div>
                <div>Password Encryption: <strong>BCRYPT (Cost 10)</strong></div>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                <h5 style="margin-bottom: 0.5rem;">Database Schema Test</h5>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1rem;">
                    Stage 1 successfully links <code>users</code> &rarr; <code>orders</code> &rarr; <code>wishlist</code> via foreign keys.
                </p>
                <a href="products.php" class="btn btn-primary btn-sm" style="width: 100%;">Add More Mods</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
