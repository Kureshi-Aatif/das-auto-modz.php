<?php
/**
 * DAS AUTO MODZ - User Registration
 * Stage 1: Foundation & Project Structure
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Create Account | DAS AUTO MODZ';
$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!validateCsrfToken($csrfToken)) {
        $errorMessage = 'CSRF validation failed. Please refresh and try again.';
    } elseif (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        $errorMessage = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please provide a valid email address.';
    } elseif (strlen($password) < 6) {
        $errorMessage = 'Password must be at least 6 characters in length.';
    } elseif ($password !== $confirmPassword) {
        $errorMessage = 'Passwords do not match.';
    } else {
        // Check uniqueness using prepared statement
        $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
        $checkStmt->execute([':username' => $username, ':email' => $email]);
        
        if ($checkStmt->fetch()) {
            $errorMessage = 'Username or email is already registered.';
        } else {
            // Hash password and insert using prepared statements
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $insertStmt = $pdo->prepare("
                INSERT INTO users (username, email, password_hash, full_name, phone, role, status)
                VALUES (:username, :email, :password_hash, :full_name, :phone, 'customer', 'active')
            ");

            try {
                $insertStmt->execute([
                    ':username'      => $username,
                    ':email'         => $email,
                    ':password_hash' => $passwordHash,
                    ':full_name'     => $fullName,
                    ':phone'         => $phone ?: null
                ]);

                $newUserId = (int)$pdo->lastInsertId();
                loginUser([
                    'id'        => $newUserId,
                    'username'  => $username,
                    'email'     => $email,
                    'full_name' => $fullName,
                    'role'      => 'customer'
                ]);

                setFlashMessage('success', 'Account registered successfully! Welcome to DAS AUTO MODZ.');
                header('Location: account.php');
                exit;
            } catch (PDOException $e) {
                $errorMessage = 'Database registration error: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 3rem 1.5rem;">
    <div class="auth-box" style="max-width: 540px;">
        <div class="auth-header">
            <h2>Driver Registration</h2>
            <p>Join the performance modification community.</p>
        </div>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-error"><?= sanitize($errorMessage) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">

            <div class="form-group">
                <label class="form-label" for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" required value="<?= sanitize($_POST['full_name'] ?? '') ?>" placeholder="e.g. Alex Henderson">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="username">Username *</label>
                    <input type="text" id="username" name="username" class="form-control" required value="<?= sanitize($_POST['username'] ?? '') ?>" placeholder="alex_turbo">
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="<?= sanitize($_POST['phone'] ?? '') ?>" placeholder="+1 (555) 000-0000">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" required value="<?= sanitize($_POST['email'] ?? '') ?>" placeholder="alex@example.com">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Min. 6 chars">
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Repeat password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                Create Member Account
            </button>
        </form>

        <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem;">
            <span style="color: var(--text-muted);">Already have an account?</span>
            <a href="login.php" style="color: var(--color-red); font-weight: 600; margin-left: 0.35rem;">Sign In</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
