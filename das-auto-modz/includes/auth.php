<?php
/**
 * DAS AUTO MODZ - Authentication & Session Management
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

// Initialize secure session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400 * 7, // 7 days
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax'
    ]);
}

/**
 * Checks if a user is currently authenticated in the active session.
 */
function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Returns the currently authenticated user's session data.
 */
function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'        => $_SESSION['user_id'] ?? null,
        'username'  => $_SESSION['username'] ?? '',
        'email'     => $_SESSION['email'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
        'role'      => $_SESSION['role'] ?? 'customer'
    ];
}

/**
 * Checks if the authenticated user has an administrative role.
 */
function isAdmin(): bool
{
    return isLoggedIn() && (($_SESSION['role'] ?? '') === 'admin');
}

/**
 * Enforces authentication. Redirects to login page if user is not authenticated.
 */
function requireLogin(string $redirect = 'login.php'): void
{
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        header("Location: {$redirect}");
        exit;
    }
}

/**
 * Enforces admin access. Redirects or aborts if user is not an administrator.
 */
function requireAdmin(string $redirect = 'index.php'): void
{
    requireLogin();
    if (!isAdmin()) {
        header("Location: {$redirect}");
        exit;
    }
}

/**
 * Logs in a user by populating session variables.
 */
function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']   = (int)$user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['email']     = $user['email'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role']      = $user['role'] ?? 'customer';
}

/**
 * Logs out the current user and clears session state.
 */
function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Generates or retrieves a CSRF protection token.
 */
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates a submitted CSRF token.
 */
function validateCsrfToken(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
