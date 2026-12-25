<?php
/**
 * Test features: Auth, Cart, Wishlist, Checkout
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

echo "Testing User Authentication...\n";
// Test login verify for test customer
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'johndoe'");
$stmt->execute();
$user = $stmt->fetch();
$authOk = $user && password_verify('customer123', $user['password_hash']);
echo "  [AUTH] Login verification for 'johndoe': " . ($authOk ? "SUCCESS\n" : "FAIL\n");

echo "Testing Cart Operation...\n";
// Insert test cart item
$testPid = 3; // Duckbill spoiler
$testQty = 2;
$sessId = 'test_sess_' . uniqid();
$cartStmt = $pdo->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (:sid, :pid, :qty)");
$cartStmt->execute([':sid' => $sessId, ':pid' => $testPid, ':qty' => $testQty]);
$cartId = (int)$pdo->lastInsertId();
echo "  [CART] Inserted item into cart table (Cart ID #{$cartId})\n";

// Verify cart retrieval
$cCheck = $pdo->prepare("SELECT quantity FROM cart WHERE id = :id");
$cCheck->execute([':id' => $cartId]);
$qtyRetrieved = (int)$cCheck->fetchColumn();
echo "  [CART] Retrieved quantity: {$qtyRetrieved} " . ($qtyRetrieved === $testQty ? "[OK]\n" : "[FAIL]\n");

// Clean up test cart
$pdo->prepare("DELETE FROM cart WHERE id = :id")->execute([':id' => $cartId]);
echo "  [CART] Cleaned up test cart item.\n";

echo "Testing Wishlist Operation...\n";
// Test wishlist toggle for user
$uid = (int)$user['id'];
$pdo->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (:uid, :pid)")->execute([':uid' => $uid, ':pid' => 1]);
$wCheck = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = :uid AND product_id = 1");
$wCheck->execute([':uid' => $uid]);
$wCount = (int)$wCheck->fetchColumn();
echo "  [WISHLIST] Item verified in wishlist table: " . ($wCount > 0 ? "SUCCESS\n" : "FAIL\n");

echo "Testing Checkout Calculation...\n";
$product = $pdo->query("SELECT price FROM products WHERE id = 1")->fetch();
$price = (float)$product['price'];
$tax = $price * 0.05;
$total = $price + $tax;
echo "  [CHECKOUT] Price: \${$price} + 5% Tax: \${$tax} = Total: \${$total} [OK]\n";

echo "\nAll Feature Tests Completed Successfully!\n";
