<?php
/**
 * DAS AUTO MODZ - Orders Management & History
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Orders History | DAS AUTO MODZ';
$user = currentUser();

// Determine query based on user role (Admin sees all orders, Customer sees own orders)
if (isAdmin()) {
    $stmt = $pdo->query("
        SELECT o.*, u.username, u.email 
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.id DESC
    ");
    $orders = $stmt->fetchAll();
    $viewMode = 'Admin Overview (All Customer Orders)';
} elseif (isLoggedIn()) {
    $stmt = $pdo->prepare("
        SELECT * FROM orders 
        WHERE user_id = :uid 
        ORDER BY id DESC
    ");
    $stmt->execute([':uid' => $user['id']]);
    $orders = $stmt->fetchAll();
    $viewMode = 'Personal Order History';
} else {
    // If guest, redirect to login
    requireLogin('orders.php');
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Build Order Tracking</h1>
            <p class="section-subtitle"><?= $viewMode ?> &bull; Data from <code>orders</code> &amp; <code>order_items</code></p>
        </div>
        <div>
            <a href="products.php" class="btn btn-primary btn-sm">+ New Order</a>
        </div>
    </div>

    <?php if (empty($orders)): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px dashed var(--border-color);">
            <h3>No Orders Found</h3>
            <p style="margin: 1rem 0 1.5rem;">You have not placed any automotive modification orders yet.</p>
            <a href="products.php" class="btn btn-primary">Browse Performance Parts</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 4rem;">
            <?php foreach ($orders as $ord): 
                // Fetch associated order items using prepared statement
                $itemStmt = $pdo->prepare("
                    SELECT * FROM order_items 
                    WHERE order_id = :oid
                ");
                $itemStmt->execute([':oid' => $ord['id']]);
                $items = $itemStmt->fetchAll();
            ?>
                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); overflow: hidden;">
                    <!-- Order Top Row -->
                    <div style="background: #11141c; padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--border-color);">
                        <div>
                            <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Order Number:</span>
                            <strong style="font-size: 1.1rem; color: #fff; margin-left: 0.35rem; font-family: var(--font-heading);">
                                <?= sanitize($ord['order_number']) ?>
                            </strong>
                            <span style="margin-left: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                                <?= date('F j, Y - H:i', strtotime($ord['created_at'])) ?>
                            </span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span class="badge badge-<?= $ord['status'] === 'completed' ? 'in_stock' : ($ord['status'] === 'processing' ? 'low_stock' : 'out_of_stock') ?>">
                                <?= strtoupper(sanitize($ord['status'])) ?>
                            </span>
                            <span class="badge badge-in_stock">
                                <?= strtoupper(sanitize($ord['payment_status'])) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Order Content -->
                    <div style="padding: 1.5rem;">
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                            <div>
                                <h5 style="margin-bottom: 0.75rem; color: var(--text-secondary);">Ordered Upgrades</h5>
                                <table class="data-table" style="font-size: 0.85rem;">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items as $it): ?>
                                            <tr>
                                                <td><strong><?= sanitize($it['product_name']) ?></strong></td>
                                                <td><?= formatPrice($it['product_price']) ?></td>
                                                <td><?= (int)$it['quantity'] ?></td>
                                                <td><?= formatPrice($it['subtotal']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Shipping Details -->
                            <div style="background: var(--bg-surface); padding: 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); font-size: 0.85rem; color: var(--text-secondary);">
                                <h5 style="margin-bottom: 0.5rem; color: #fff;">Shipping Destination</h5>
                                <p style="margin-bottom: 0.35rem;"><strong>Recipient:</strong> <?= sanitize($ord['shipping_full_name']) ?></p>
                                <p style="margin-bottom: 0.35rem;"><strong>Address:</strong> <?= sanitize($ord['shipping_address']) ?>, <?= sanitize($ord['shipping_city']) ?> <?= sanitize($ord['shipping_postal_code']) ?></p>
                                <p style="margin-bottom: 0.75rem;"><strong>Contact:</strong> <?= sanitize($ord['shipping_phone']) ?> | <?= sanitize($ord['shipping_email']) ?></p>
                                
                                <div style="border-top: 1px solid var(--border-color); padding-top: 0.75rem; display: flex; justify-content: space-between; font-size: 1.1rem; color: #fff; font-family: var(--font-heading); font-weight: 700;">
                                    <span>Total Paid:</span>
                                    <span><?= formatPrice($ord['total_amount']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
