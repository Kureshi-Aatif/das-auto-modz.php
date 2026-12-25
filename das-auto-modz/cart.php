<?php
/**
 * DAS AUTO MODZ - Shopping Cart Management
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = $pdo ?? getDBConnection();

$pageTitle = 'Build Cart | DAS AUTO MODZ';
$userId = $_SESSION['user_id'] ?? null;
$sessionId = session_id();

// Handle POST cart modifications
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    if ($action === 'add' && $productId > 0) {
        $selectedCar = trim($_POST['selected_car'] ?? '');
        if (!empty($selectedCar)) {
            $_SESSION['cart_vehicles'][$productId] = $selectedCar;
        }

        // Check if item already exists in cart for this user/session
        if ($userId) {
            $checkStmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = :uid AND product_id = :pid");
            $checkStmt->execute([':uid' => $userId, ':pid' => $productId]);
        } else {
            $checkStmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE session_id = :sid AND product_id = :pid AND user_id IS NULL");
            $checkStmt->execute([':sid' => $sessionId, ':pid' => $productId]);
        }
        $existing = $checkStmt->fetch();

        if ($existing) {
            $newQty = $existing['quantity'] + $quantity;
            $updateStmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE id = :id");
            $updateStmt->execute([':qty' => $newQty, ':id' => $existing['id']]);
        } else {
            $insertStmt = $pdo->prepare("
                INSERT INTO cart (user_id, session_id, product_id, quantity)
                VALUES (:uid, :sid, :pid, :qty)
            ");
            $insertStmt->execute([
                ':uid' => $userId,
                ':sid' => $sessionId,
                ':pid' => $productId,
                ':qty' => $quantity
            ]);
        }
        setFlashMessage('success', 'Performance component added to your cart.');
        header('Location: cart.php');
        exit;
    }

    if ($action === 'update' && $productId > 0) {
        if ($userId) {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE user_id = :uid AND product_id = :pid");
            $stmt->execute([':qty' => $quantity, ':uid' => $userId, ':pid' => $productId]);
        } else {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE session_id = :sid AND product_id = :pid");
            $stmt->execute([':qty' => $quantity, ':sid' => $sessionId, ':pid' => $productId]);
        }
        setFlashMessage('info', 'Cart updated.');
        header('Location: cart.php');
        exit;
    }

    if ($action === 'remove' && $productId > 0) {
        if ($userId) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid AND product_id = :pid");
            $stmt->execute([':uid' => $userId, ':pid' => $productId]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = :sid AND product_id = :pid");
            $stmt->execute([':sid' => $sessionId, ':pid' => $productId]);
        }
        setFlashMessage('warning', 'Item removed from your cart.');
        header('Location: cart.php');
        exit;
    }
}

// Fetch all cart items joined with products
if ($userId) {
    $cartQuery = $pdo->prepare("
        SELECT c.id AS cart_id, c.quantity, p.*, cat.name AS category_name
        FROM cart c
        JOIN products p ON c.product_id = p.id
        JOIN categories cat ON p.category_id = cat.id
        WHERE c.user_id = :uid
        ORDER BY c.id DESC
    ");
    $cartQuery->execute([':uid' => $userId]);
} else {
    $cartQuery = $pdo->prepare("
        SELECT c.id AS cart_id, c.quantity, p.*, cat.name AS category_name
        FROM cart c
        JOIN products p ON c.product_id = p.id
        JOIN categories cat ON p.category_id = cat.id
        WHERE c.session_id = :sid AND c.user_id IS NULL
        ORDER BY c.id DESC
    ");
    $cartQuery->execute([':sid' => $sessionId]);
}

$cartItems = $cartQuery->fetchAll();

// Calculate subtotal
$subtotal = 0.0;
foreach ($cartItems as $item) {
    $subtotal += (float)$item['price'] * (int)$item['quantity'];
}

$estimatedTax = $subtotal * 0.05; // 5% estimated tax
$grandTotal = $subtotal + $estimatedTax;

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Build Modification Cart</h1>
            <p class="section-subtitle">Real-time cart state stored in MySQL <code>cart</code> table</p>
        </div>
        <a href="products.php" class="btn btn-secondary btn-sm">&larr; Continue Modding</a>
    </div>

    <?php if (empty($cartItems)): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px dashed var(--border-color); margin-bottom: 3rem;">
            <h3>Your Build Cart is Empty</h3>
            <p style="margin: 1rem 0 1.5rem; color: var(--text-muted);">
                Select from our catalog of forged wheels, turbochargers, titanium exhausts, and coilovers.
            </p>
            <a href="products.php" class="btn btn-primary">Discover Modifications</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: 2.2fr 1fr; gap: 2.5rem; align-items: flex-start; margin-bottom: 4rem;">
            <!-- Cart Items Table -->
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Part / Description</th>
                            <th>Unit Price</th>
                            <th style="width: 140px;">Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): 
                            $lineSubtotal = (float)$item['price'] * (int)$item['quantity'];
                        ?>
                            <tr>
                                <td>
                                    <div style="display: flex; gap: 1rem; align-items: center;">
                                        <img src="<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['name']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color);" onerror="this.src='images/products/placeholder.svg'">
                                        <div>
                                            <div style="font-size: 0.75rem; color: var(--color-red); text-transform: uppercase; font-weight: 600;">
                                                <?= sanitize($item['category_name']) ?>
                                            </div>
                                            <strong>
                                                <a href="product.php?id=<?= (int)$item['id'] ?>"><?= sanitize($item['name']) ?></a>
                                            </strong>
                                            <?php if (!empty($_SESSION['cart_vehicles'][$item['id']])): ?>
                                                <div style="font-size: 0.8rem; color: #00d26a; margin-top: 0.25rem;">
                                                    &#10003; Selected Vehicle: <strong><?= sanitize($_SESSION['cart_vehicles'][$item['id']]) ?></strong>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= formatPrice($item['price']) ?></td>
                                <td>
                                    <form method="POST" action="cart.php" style="display: flex; gap: 0.3rem;">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                        <input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="1" max="50" class="form-control" style="padding: 0.3rem 0.5rem; width: 60px;">
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Update Quantity">&#8635;</button>
                                    </form>
                                </td>
                                <td style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700;">
                                    <?= formatPrice($lineSubtotal) ?>
                                </td>
                                <td>
                                    <form method="POST" action="cart.php">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                        <button type="submit" class="btn btn-secondary btn-sm" style="color: var(--color-red); font-size: 0.8rem;" title="Remove Item">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Order Summary Card -->
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.75rem;">
                <h3 style="font-size: 1.3rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                    Summary Breakdown
                </h3>

                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--text-secondary); font-size: 0.95rem;">
                    <span>Parts Subtotal:</span>
                    <strong style="color: #fff;"><?= formatPrice($subtotal) ?></strong>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--text-secondary); font-size: 0.95rem;">
                    <span>Estimated Tax (5%):</span>
                    <strong style="color: #fff;"><?= formatPrice($estimatedTax) ?></strong>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; color: var(--text-secondary); font-size: 0.95rem;">
                    <span>Ground Freight:</span>
                    <strong style="color: var(--color-green);">FREE FREIGHT</strong>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; margin-bottom: 1.75rem; display: flex; justify-content: space-between; align-items: baseline;">
                    <span style="font-family: var(--font-heading); font-size: 1.2rem; text-transform: uppercase;">Total Build:</span>
                    <span style="font-family: var(--font-heading); font-size: 2rem; font-weight: 700; color: #fff;"><?= formatPrice($grandTotal) ?></span>
                </div>

                <a href="checkout.php" class="btn btn-primary btn-lg" style="width: 100%;">
                    Proceed to Checkout &rarr;
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
