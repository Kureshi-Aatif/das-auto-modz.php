<?php
/**
 * DAS AUTO MODZ - Checkout & Order Processing
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Checkout | DAS AUTO MODZ';
$userId = $_SESSION['user_id'] ?? null;
$sessionId = session_id();

// Fetch cart items to check if cart is empty
if ($userId) {
    $cartStmt = $pdo->prepare("
        SELECT c.quantity, p.* 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = :uid
    ");
    $cartStmt->execute([':uid' => $userId]);
} else {
    $cartStmt = $pdo->prepare("
        SELECT c.quantity, p.* 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.session_id = :sid AND c.user_id IS NULL
    ");
    $cartStmt->execute([':sid' => $sessionId]);
}
$cartItems = $cartStmt->fetchAll();

if (empty($cartItems)) {
    setFlashMessage('warning', 'Your cart is empty. Please select products before proceeding to checkout.');
    header('Location: products.php');
    exit;
}

// Calculate totals
$subtotal = 0.0;
foreach ($cartItems as $item) {
    $subtotal += (float)$item['price'] * (int)$item['quantity'];
}
$tax = $subtotal * 0.05;
$shipping = 0.0;
$total = $subtotal + $tax + $shipping;

$errorMessage = '';

// Handle Order Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingName = trim($_POST['shipping_name'] ?? '');
    $shippingEmail = trim($_POST['shipping_email'] ?? '');
    $shippingPhone = trim($_POST['shipping_phone'] ?? '');
    $shippingAddress = trim($_POST['shipping_address'] ?? '');
    $shippingCity = trim($_POST['shipping_city'] ?? '');
    $shippingPostalCode = trim($_POST['shipping_postal_code'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? 'cash_on_delivery';
    $notes = trim($_POST['notes'] ?? '');

    if (empty($shippingName) || empty($shippingEmail) || empty($shippingAddress) || empty($shippingCity) || empty($shippingPostalCode)) {
        $errorMessage = 'Please complete all required shipping fields.';
    } else {
        $orderNumber = 'DAM-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        try {
            // Use Database Transaction for Data Consistency
            $pdo->beginTransaction();

            // 1. Insert into orders table
            $orderInsert = $pdo->prepare("
                INSERT INTO orders (
                    order_number, user_id, total_amount, tax_amount, shipping_cost, 
                    status, payment_method, payment_status, shipping_full_name, 
                    shipping_email, shipping_phone, shipping_address, shipping_city, 
                    shipping_postal_code, notes
                ) VALUES (
                    :order_number, :user_id, :total_amount, :tax_amount, :shipping_cost,
                    'processing', :payment_method, 'paid', :shipping_name,
                    :shipping_email, :shipping_phone, :shipping_address, :shipping_city,
                    :shipping_postal_code, :notes
                )
            ");
            $orderInsert->execute([
                ':order_number'        => $orderNumber,
                ':user_id'             => $userId,
                ':total_amount'        => $total,
                ':tax_amount'          => $tax,
                ':shipping_cost'       => $shipping,
                ':payment_method'      => $paymentMethod,
                ':shipping_name'       => $shippingName,
                ':shipping_email'      => $shippingEmail,
                ':shipping_phone'      => $shippingPhone,
                ':shipping_address'    => $shippingAddress,
                ':shipping_city'       => $shippingCity,
                ':shipping_postal_code'=> $shippingPostalCode,
                ':notes'               => $notes ?: null
            ]);
            $orderId = (int)$pdo->lastInsertId();

            // 2. Insert items into order_items table
            $itemInsert = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal)
                VALUES (:oid, :pid, :pname, :pprice, :pqty, :psub)
            ");
            foreach ($cartItems as $item) {
                $lineSub = (float)$item['price'] * (int)$item['quantity'];
                $itemInsert->execute([
                    ':oid'    => $orderId,
                    ':pid'    => $item['id'],
                    ':pname'  => $item['name'],
                    ':pprice' => $item['price'],
                    ':pqty'   => $item['quantity'],
                    ':psub'   => $lineSub
                ]);
            }

            // 3. Clear the cart
            if ($userId) {
                $clearCart = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid");
                $clearCart->execute([':uid' => $userId]);
            } else {
                $clearCart = $pdo->prepare("DELETE FROM cart WHERE session_id = :sid");
                $clearCart->execute([':sid' => $sessionId]);
            }

            $pdo->commit();

            setFlashMessage('success', "Order placed successfully! Reference ID: {$orderNumber}");
            if ($userId) {
                header('Location: orders.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errorMessage = 'Database Order Placement Error: ' . $e->getMessage();
        }
    }
}

$currentUser = currentUser();
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 2.5rem;">
    <div class="section-header">
        <div class="section-title-wrap">
            <h1>Secure Build Checkout</h1>
            <p class="section-subtitle">Transactional order placement using MySQL ACID transactions</p>
        </div>
        <a href="cart.php" class="btn btn-secondary btn-sm">&larr; Return to Cart</a>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-error"><?= sanitize($errorMessage) ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1.8fr 1.2fr; gap: 3rem; align-items: flex-start; margin-bottom: 4rem;">
        <!-- Shipping Form -->
        <form method="POST" action="checkout.php" style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem;">
            <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                1. Delivery & Garage Location
            </h3>

            <div class="form-group">
                <label class="form-label" for="shipping_name">Full Name *</label>
                <input type="text" id="shipping_name" name="shipping_name" class="form-control" required value="<?= sanitize($currentUser['full_name'] ?? '') ?>" placeholder="e.g. Marcus Wright">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="shipping_email">Email Address *</label>
                    <input type="email" id="shipping_email" name="shipping_email" class="form-control" required value="<?= sanitize($currentUser['email'] ?? '') ?>" placeholder="marcus@example.com">
                </div>

                <div class="form-group">
                    <label class="form-label" for="shipping_phone">Contact Phone *</label>
                    <input type="text" id="shipping_phone" name="shipping_phone" class="form-control" required placeholder="+1 (555) 019-2834">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="shipping_address">Delivery Address *</label>
                <textarea id="shipping_address" name="shipping_address" class="form-control" required style="min-height: 80px;" placeholder="Street address, unit, building..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="shipping_city">City / Region *</label>
                    <input type="text" id="shipping_city" name="shipping_city" class="form-control" required placeholder="Los Angeles">
                </div>

                <div class="form-group">
                    <label class="form-label" for="shipping_postal_code">Postal / ZIP Code *</label>
                    <input type="text" id="shipping_postal_code" name="shipping_postal_code" class="form-control" required placeholder="90001">
                </div>
            </div>

            <h3 style="margin: 2rem 0 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                2. Payment Method
            </h3>

            <div class="form-group">
                <label class="form-label">Select Payment</label>
                <select name="payment_method" class="form-control">
                    <option value="cash_on_delivery">Cash on Delivery / Workshop Pickup</option>
                    <option value="credit_card">Direct Card Payment (Simulation)</option>
                    <option value="bank_transfer">Wire Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes">Special Fitment or Delivery Instructions</label>
                <textarea id="notes" name="notes" class="form-control" style="min-height: 70px;" placeholder="e.g. Call before delivery, parts need liftgate freight..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1rem;">
                Confirm & Place Build Order
            </button>
        </form>

        <!-- Order Summary Side Card -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.75rem;">
            <h3 style="font-size: 1.3rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                Order Summary (<?= count($cartItems) ?> Items)
            </h3>

            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem;">
                <?php foreach ($cartItems as $cItem): ?>
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; border-bottom: 1px solid rgba(255,255,255,0.04); padding-bottom: 0.5rem;">
                        <div>
                            <strong><?= sanitize($cItem['name']) ?></strong>
                            <div style="color: var(--text-muted);">Qty: <?= (int)$cItem['quantity'] ?> &times; <?= formatPrice($cItem['price']) ?></div>
                        </div>
                        <span style="font-weight: 600;"><?= formatPrice((float)$cItem['price'] * (int)$cItem['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">
                <span>Subtotal:</span>
                <span><?= formatPrice($subtotal) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">
                <span>Tax (5%):</span>
                <span><?= formatPrice($tax) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--color-green); font-size: 0.9rem;">
                <span>Shipping:</span>
                <span>FREE</span>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; font-size: 1.5rem; font-family: var(--font-heading); font-weight: 700;">
                <span>Total:</span>
                <span><?= formatPrice($total) ?></span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
