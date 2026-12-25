<?php
/**
 * DAS AUTO MODZ - Header Template
 * Tagline: MOD YOUR RIDE.
 */

declare(strict_types=1);

if (!defined('DB_HOST')) {
    require_once __DIR__ . '/../config/database.php';
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'DAS AUTO MODZ | MOD YOUR RIDE.';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$user = currentUser();
$cartItemCount = isset($pdo) ? getCartCount($pdo) : 0;

$wishlistCount = 0;
if ($user && isset($pdo)) {
    try {
        $wStmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = :uid");
        $wStmt->execute([':uid' => $user['id']]);
        $wishlistCount = (int)$wStmt->fetchColumn();
    } catch (PDOException $e) {
        $wishlistCount = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DAS AUTO MODZ - MOD YOUR RIDE. Performance parts. Aggressive styling. Built around your car.">
    <title><?= sanitize($pageTitle) ?></title>
    
    <!-- Google Fonts for Motorsport Automotive Aesthetic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Teko:wght@500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="site-body">
    <!-- Top Automotive Announcement Bar -->
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-info">
                <span class="badge-accent">DAS AUTO MODZ</span>
                <span class="top-tagline">MOD YOUR RIDE. Track Engineered Aftermarket Components</span>
            </div>
            <div class="top-links">
                <?php if (isset($_SESSION['garage_car'])): ?>
                    <span class="garage-pill-top">&#127950; Ride: <strong><?= sanitize($_SESSION['garage_car']['display']) ?></strong></span>
                    <span class="divider">|</span>
                <?php endif; ?>
                <a href="support.php">Support</a>
                <span class="divider">|</span>
                <?php if ($user): ?>
                    <span>Welcome, <strong><?= sanitize($user['username']) ?></strong></span>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge-admin">ADMIN</span>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php">Track Order</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="main-header">
        <div class="container header-content">
            <!-- Brand Logo with Tagline -->
            <a href="index.php" class="brand-logo" title="DAS AUTO MODZ - MOD YOUR RIDE.">
                <div class="brand-text-row">
                    <span class="logo-red">DAS</span>
                    <span class="logo-white">AUTO</span>
                    <span class="logo-red">MODZ</span>
                </div>
                <span class="logo-tagline">MOD YOUR RIDE.</span>
            </a>

            <!-- Mobile Hamburger Toggle -->
            <button class="mobile-toggle" id="mobileMenuBtn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Navigation Menu -->
            <nav class="nav-menu" id="navMenu">
                <ul class="nav-links">
                    <li>
                        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">HOME</a>
                    </li>
                    <li>
                        <a href="products.php" class="<?= $currentPage === 'products.php' ? 'active' : '' ?>">SHOP MODS</a>
                    </li>
                    <li>
                        <a href="cars.php" class="<?= $currentPage === 'cars.php' ? 'active' : '' ?>">CARS</a>
                    </li>
                    <li>
                        <a href="garage.php" class="<?= $currentPage === 'garage.php' ? 'active' : '' ?>">GARAGE</a>
                    </li>
                    <li>
                        <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">ABOUT</a>
                    </li>
                    <li>
                        <a href="support.php" class="<?= $currentPage === 'support.php' ? 'active' : '' ?>">SUPPORT</a>
                    </li>
                </ul>

                <!-- Right Navigation Actions: SEARCH, WISHLIST, CART, ACCOUNT -->
                <div class="nav-actions">
                    <!-- 1. SEARCH -->
                    <div class="nav-search-wrap">
                        <form action="products.php" method="GET" class="nav-search-form" id="navSearchForm">
                            <input type="text" name="q" placeholder="Search mods..." class="nav-search-input" id="navSearchInput">
                            <button type="submit" class="action-btn search-submit-btn" title="Search">
                                <span class="action-icon">&#128269;</span>
                                <span class="action-label">SEARCH</span>
                            </button>
                        </form>
                    </div>

                    <!-- 2. WISHLIST -->
                    <a href="wishlist.php" class="action-btn wishlist-btn <?= $currentPage === 'wishlist.php' ? 'active' : '' ?>" title="Saved Wishlist">
                        <span class="action-icon">&#128156;</span>
                        <span class="action-label">WISHLIST</span>
                        <?php if ($wishlistCount > 0): ?>
                            <span class="nav-badge"><?= $wishlistCount ?></span>
                        <?php endif; ?>
                    </a>

                    <!-- 3. CART -->
                    <a href="cart.php" class="action-btn cart-btn <?= $currentPage === 'cart.php' ? 'active' : '' ?>" title="View Build Cart">
                        <span class="action-icon">&#128722;</span>
                        <span class="action-label">CART</span>
                        <span class="cart-badge" id="cartCountBadge"><?= $cartItemCount ?></span>
                    </a>

                    <!-- 4. ACCOUNT -->
                    <?php if ($user): ?>
                        <div class="user-dropdown">
                            <a href="account.php" class="action-btn account-btn <?= $currentPage === 'account.php' ? 'active' : '' ?>">
                                <span class="action-icon">&#128100;</span>
                                <span class="action-label"><?= strtoupper(sanitize($user['username'])) ?></span>
                            </a>
                            <div class="dropdown-content">
                                <a href="account.php">My Account</a>
                                <a href="garage.php">My Garage</a>
                                <a href="wishlist.php">Saved Wishlist</a>
                                <a href="orders.php">Order History</a>
                                <div class="dropdown-divider"></div>
                                <a href="logout.php" class="text-danger">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="user-dropdown">
                            <a href="login.php" class="action-btn account-btn <?= in_array($currentPage, ['login.php', 'register.php']) ? 'active' : '' ?>">
                                <span class="action-icon">&#128100;</span>
                                <span class="action-label">ACCOUNT</span>
                            </a>
                            <div class="dropdown-content">
                                <a href="login.php">Sign In</a>
                                <a href="register.php">Register</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- Global Flash Messages -->
    <div class="container flash-container-wrap">
        <?= displayFlashMessages() ?>
    </div>

    <!-- Main Page Content Container Begins -->
    <main class="main-wrapper">
