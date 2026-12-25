<?php
/**
 * DAS AUTO MODZ - Core Utility & Helper Functions
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

/**
 * Returns the base URL of the project.
 */
function getBaseUrl(): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Auto-detect script path
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = rtrim($protocol . $host . $scriptDir, '/');
    
    return $base;
}

/**
 * Escapes HTML output to prevent XSS attacks.
 */
function sanitize(mixed $data): string
{
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Formats a decimal number as currency.
 */
function formatPrice(float|string $price): string
{
    return '$' . number_format((float)$price, 2);
}

/**
 * Renders HTML star icons for ratings.
 */
function renderRatingStars(float|string $rating): string
{
    $rating = (float)$rating;
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

    $html = '<div class="star-rating" title="' . number_format($rating, 1) . ' out of 5 stars">';
    for ($i = 0; $i < $fullStars; $i++) {
        $html .= '<span class="star full">&#9733;</span>';
    }
    if ($halfStar) {
        $html .= '<span class="star half">&#9733;</span>';
    }
    for ($i = 0; $i < $emptyStars; $i++) {
        $html .= '<span class="star empty">&#9734;</span>';
    }
    $html .= ' <span class="rating-number">(' . number_format($rating, 1) . ')</span>';
    $html .= '</div>';

    return $html;
}

/**
 * Sets a session flash message.
 */
function setFlashMessage(string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash_messages'][] = [
        'type' => in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info',
        'text' => $message
    ];
}

/**
 * Displays and clears all session flash messages.
 */
function displayFlashMessages(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['flash_messages'])) {
        return '';
    }

    $html = '<div class="flash-messages-container">';
    foreach ($_SESSION['flash_messages'] as $msg) {
        $type = sanitize($msg['type']);
        $text = sanitize($msg['text']);
        $html .= "<div class=\"alert alert-{$type}\" role=\"alert\">{$text}</div>";
    }
    $html .= '</div>';

    unset($_SESSION['flash_messages']);
    return $html;
}

/**
 * Helper to fetch all active categories from DB using prepared statements.
 */
function getAllCategories(PDO $pdo): array
{
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Helper to fetch featured products from DB using prepared statements.
 */
function getFeaturedProducts(PDO $pdo, int $limit = 8): array
{
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.featured = 1 AND p.status != 'discontinued'
        ORDER BY p.id ASC
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Helper to get count of items in user cart.
 */
function getCartCount(PDO $pdo): int
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = session_id();

    if ($userId) {
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
    } else {
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE session_id = :session_id AND user_id IS NULL");
        $stmt->execute([':session_id' => $sessionId]);
    }

    return (int)$stmt->fetchColumn();
}

/**
 * Returns supported car brands and their models matrix.
 */
function getCarBrandsAndModels(): array
{
    return [
        'BMW' => ['3 Series', '5 Series', 'M3', 'M4'],
        'Audi' => ['A4', 'A5', 'RS5', 'R8'],
        'Mercedes-Benz' => ['C-Class', 'E-Class', 'C63', 'AMG GT'],
        'Porsche' => ['911', 'Cayman', 'Panamera'],
        'Toyota' => ['Supra', 'GR86', 'Camry'],
        'Nissan' => ['GT-R', '370Z'],
        'Honda' => ['Civic', 'Integra'],
        'Ford' => ['Mustang', 'Focus'],
        'Volkswagen' => ['Golf GTI', 'Golf R'],
        'Lamborghini' => ['Huracan', 'Urus']
    ];
}

/**
 * Checks if a vehicle is universal fit.
 */
function isUniversalFit(?string $compatibleCars): bool
{
    if (empty($compatibleCars)) {
        return false;
    }
    return stripos($compatibleCars, 'Universal') !== false;
}

/**
 * Evaluates vehicle compatibility with a product.
 */
function checkVehicleCompatibility(?string $compatibleCars, string $brand, string $model): bool
{
    if (empty($compatibleCars)) {
        return false;
    }
    if (isUniversalFit($compatibleCars)) {
        return true;
    }

    $brand = trim($brand);
    $model = trim($model);
    $fullVehicle = trim($brand . ' ' . $model);

    // Exact or partial case-insensitive matching
    if (!empty($fullVehicle) && stripos($compatibleCars, $fullVehicle) !== false) {
        return true;
    }

    // Model name specific matching (e.g. "Golf R", "Supra", "M4")
    if (!empty($model) && stripos($compatibleCars, $model) !== false) {
        return true;
    }

    return false;
}

