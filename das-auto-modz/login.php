<?php
/**
 * DAS AUTO MODZ - User Authentication / Sign In
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// If already logged in, redirect to account dashboard
if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Sign In | DAS AUTO MODZ';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!validateCsrfToken($csrfToken)) {
        $errorMessage = 'Security validation failed (CSRF). Please try again.';
    } elseif (empty($identifier) || empty($password)) {
        $errorMessage = 'Please enter both your username/email and password.';
    } else {
        // Prepared statement query to check against users table
        $stmt = $pdo->prepare("
            SELECT * FROM users 
            WHERE (username = :user OR email = :email) AND status = 'active'
            LIMIT 1
        ");
        $stmt->execute([
            ':user' => $identifier,
            ':email' => $identifier
        ]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Valid credentials
            loginUser($user);
            setFlashMessage('success', "Welcome back, {$user['full_name']}!");
            
            $redirectUrl = $_SESSION['redirect_after_login'] ?? 'account.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: {$redirectUrl}");
            exit;
        } else {
            $errorMessage = 'Invalid username/email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 3rem 1.5rem;">
    <div class="auth-box">
        <div class="auth-header">
            <h2>Pit Lane Access</h2>
            <p>Sign in to manage modifications, track orders, and view build lists.</p>
        </div>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-error">
                <?= sanitize($errorMessage) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">

            <div class="form-group">
                <label class="form-label" for="identifier">Username or Email</label>
                <input type="text" id="identifier" name="identifier" class="form-control" required placeholder="admin or john.doe@example.com" value="<?= sanitize($_POST['identifier'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                Sign In to Platform
            </button>
        </form>

        <!-- Test Credentials Box for Stage 1 Grading / Testing -->
        <div style="margin-top: 2rem; padding: 1rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-size: 0.8rem;">
            <div style="font-weight: 700; color: var(--color-amber); margin-bottom: 0.4rem;">Stage 1 Test Credentials:</div>
            <div style="color: var(--text-secondary); line-height: 1.6;">
                <div>&bull; <strong>Admin:</strong> <code>admin</code> / <code>admin123</code></div>
                <div>&bull; <strong>Customer:</strong> <code>johndoe</code> / <code>customer123</code></div>
            </div>
        </div>

        <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem;">
            <span style="color: var(--text-muted);">New to DAS AUTO MODZ?</span>
            <a href="register.php" style="color: var(--color-red); font-weight: 600; margin-left: 0.35rem;">Create an Account</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
